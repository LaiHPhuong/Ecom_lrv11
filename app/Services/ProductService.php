<?php

namespace App\Services;

use App\Services\Interfaces\ProductServiceInterface;

use App\Models\Product;

use App\Repositories\Interfaces\ProductRepositoryInterface as ProductRepository;
use App\Repositories\Interfaces\ProductVariantAttributeRepositoryInterface as ProductVariantAttributeRepository;

use App\Repositories\Interfaces\AttributeCategoryRepositoryInterface as AttributeCategoryRepository;
use App\Repositories\Interfaces\AttributeRepositoryInterface as AttributeRepository;

// sử dụng thư viện DB để lấy dữ liệu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// Password
use Illuminate\Support\Facades\Hash;

//sử dụng thư viện Carbon để format ngày tháng năm, fix timezone trong AppServiceProvider.php
use Illuminate\Support\Carbon;

//gọi thông tin tài khoản
use Illuminate\Support\Facades\Auth;

//sử dụng thư viện Uuid, để làm 1 mã không trùng nhau
use Ramsey\Uuid\Uuid;

use App\Services\BaseService;

//use App\Repositories\Interfaces\ActivityLogRepositoryInterface as ActivityLogRepository;

/**
 * Class ProductService
 * @package App\Services
 */
class ProductService extends BaseService implements ProductServiceInterface
{
    protected $productRepository;
    protected $productVariantAttributeRepository;

    protected $attributeCategoryRepository;
    protected $attributeRepository;

    //protected $activityLogRepository;

    public function __construct(
        ProductRepository $productRepository,
        ProductVariantAttributeRepository $productVariantAttributeRepository,

        AttributeCategoryRepository $attributeCategoryRepository,
        AttributeRepository $attributeRepository,

        //ActivityLogRepository $activityLogRepository,
     ){
        $this->productRepository = $productRepository;
        $this->productVariantAttributeRepository = $productVariantAttributeRepository;

        $this->attributeCategoryRepository = $attributeCategoryRepository;
        $this->attributeRepository = $attributeRepository;

        //$this->activityLogRepository = $activityLogRepository;
    }

    public function paginate($request, $languageId)
    {   
        //$select = ['*'];
        $select = $this->paginateSelect();
        $condition['keyword'] = addslashes($request->input('keyword'));
        $condition['publish_filter'] = $request->integer('publish_filter');
        $condition['where'] = [
            ['tb2.language_id' ,'=', $languageId],
            //[vân vân và mây mây],
        ];
        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 20;
        } 
        $extend = [
            'path' => 'product/index',
            'groupBy' => $this->paginateSelect()
        ];
        $data = $this->productRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'products.id' , 'DESC'
            ],
            [
                ['products_translations as tb2', 'tb2.product_id', '=' ,'products.id'],
                ['products_category_product as tb3', 'products.id', '=', 'tb3.product_id']
            ],
            [
                'M_products_category_product' => fn($q) => $q->withFallbackTranslation(),
                'M_product_variants.M_attributes' => fn($q) => $q->withFallbackTranslation()
            ],
            $this->whereRaw($request)
        );
        //dd($data->toArray());
        return $data;
    }

    // Thêm mới
    public function create($request, $languageId)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only([
                'product_category_id',
                
                'canonical',
                'view',
                'meta_title',
                'image',
                'icon',
                'album',
                'meta_title',
                'meta_description',
                'meta_keyword',
                'order',
                'publish',
                'follow',

                'code',
                'made_in',
                'price',
                'sale_price',
            ]);

            $payload['price'] = convert_price($payload['price']);
            $payload['sale_price'] = convert_price($payload['sale_price']);

            // Kiểm tra và xử lý album
            if (isset($payload['album']) && !empty($payload['album'])) {
                // Nếu album tồn tại và không rỗng, mã hóa nó thành JSON
                $payload['album'] = json_encode($payload['album']);
            } else {
                // Nếu không có album, gán giá trị null
                $payload['album'] = null;
            }

            // Làm mảng lưu Avt Màu Sắc của biển thể
            $avtColor = [];
            if($request->input('avtColor')){
                foreach($request->input('avtColor')['id'] as $key => $colorId){
                    $avtColor[$colorId] = [
                        'image' => $request->input('avtColor')['image'][$key],
                        'name' => $request->input('avtColor')['name'][$key]
                    ];
                }
            }
            $payload['avtColor'] = $avtColor;
            
            $payload['user_id'] = Auth::id();  

            // 1. Tạo bài viết chính
            $product = $this->productRepository->create($payload);
            
            if($product->id > 0){

                // 2. Lưu nội dung cho từng ngôn ngữ
                foreach ($request->translations as $languageId_key => $translation) {
                    if (!empty($translation['name']) ) {

                        $payloadTranslations=[
                            'name' => $translation['name'],
                            'description' => $translation['description'],
                            'content' => $translation['content'],

                            'product_id' => $product->id,
                            'language_id' => $languageId_key,
                        ];

                        $product->M_translations()->create($payloadTranslations);
                    }
                }

                $category = $this->category_request($request);
                //insert vào bảng products_category_product
                $product->M_products_category_product()->sync($category);

                // ✅ thêm biến thể
                $payloadVariant = $request->only(
                    ['variant', 'product_variant', 'attribute']
                );
                $variantsData = [];
                if(isset($payloadVariant['variant']['sku']) && count($payloadVariant['variant']['sku'])){
                    foreach($payloadVariant['variant']['sku'] as $key => $val){
                        $uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $product->id.', '.$payloadVariant['product_variant']['id'][$key]);
    
                        $variantsData[] = [
                            'product_id' => $product->id,

                            'name' => ($payloadVariant['product_variant']['name'][$key]) ?? '',
                            'code' => ($payloadVariant['product_variant']['id'][$key]) ?? '',
    
                            'price' => ($payloadVariant['variant']['price'][$key]) ? convert_price($payloadVariant['variant']['price'][$key]) : '',
                            'sale_price' => ($payloadVariant['variant']['saleprice'][$key]) ? convert_price($payloadVariant['variant']['saleprice'][$key]) : '0',
    
                            'album' => ($payloadVariant['variant']['album'][$key]) ?? '',
                            'quantity' => ($payloadVariant['variant']['quantity'][$key]) ?? '0',
    
                            'sku' => ($payloadVariant['variant']['sku'][$key]) ?? '',
                            'barcode' => ($payloadVariant['variant']['barcode'][$key]) ?? '',
                            'file' => ($payloadVariant['variant']['file'][$key]) ?? '',
                            'urlfile' => ($payloadVariant['variant']['urlfile'][$key]) ?? '',
                            
                            'uuid' => $uuid,
                        ];
                    }
                }
                // dd($variantsData);

                if(count($variantsData)){
                    $resultVariant = $product->M_product_variants()->createMany($variantsData);

                    $variantID = $resultVariant->pluck('id');
                    //dd($variantID);

                    //Gom các phần tử trong từ lại
                    $attributeCombines = $this->combineAttribute(array_values($payloadVariant['attribute']));
                    //dd($attributeCombines);

                    $variantAttribute = [];
                    if(count($variantID)){
                        foreach($variantID as $key => $val){

                            if(count($attributeCombines)){
                                foreach($attributeCombines[$key] as $keyAttr => $valAttrID){

                                        $variantAttribute[] = [
                                            'product_variant_id' => $val,
                                            'attribute_id' => $valAttrID,
                                        ];
                                    
                                }
                                
                            }
                            
                        }
                    }
                    //dd($variantAttribute);

                    $variantAttribute = $this->productVariantAttributeRepository->insert($variantAttribute);

                    //✅ không thể dùng sync vì attributeCombines và variantID là mảng 2 chiều✅

                    //$attributeCombines = [
                    //    [1, 20],  
                    //    [2, 20]
                    //];
                    //$variantID = [17, 18];

                    // Mảng chứa dữ liệu đã được chuyển đổi thành mảng 1 chiều
                    // $syncData = [];

                    // foreach ($variantID as $key => $productVariantId) {
                    //     // Lấy các attribute_id tương ứng từ $attributeCombines
                    //     $syncData[$productVariantId] = $attributeCombines[$key];
                    // }

                    // // $syncData bây giờ sẽ trông như sau:
                    // $syncData = [
                    //     17 => [1, 20],  // product_variant_id 17 sẽ có attribute_id là 1 và 20
                    //     18 => [2, 20],  // product_variant_id 18 sẽ có attribute_id là 2 và 20
                    // ];

                    // // Bây giờ bạn có thể sử dụng sync() với mảng 1 chiều
                    // $model->productVariants()->sync($syncData);

                    // ✅sử dung sync khi mảng 1 chiều và Model $model->relation()->sync([1, 2, 3]); ✅
                }

                // ghi log
                // $now = Carbon::now()->format('H:i:s');
                // $action = $now . " Thêm bài viết " . $insert->id;
                // $this->activityLogRepository->logInsert(Auth::id(),$action);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    // Cập nhật
    public function update($id, $request, $languageId)
    {
        DB::beginTransaction();
        try {
            //tìm dữ liệu dựa vào id trước
            $product = $this->productRepository->findById($id);
            
            $payload = $request->only([
                'product_category_id',
                
                'canonical',
                'view',
                'meta_title',
                'image',
                'icon',
                'album',
                'meta_title',
                'meta_description',
                'meta_keyword',
                'order',
                'publish',
                'follow',

                'code',
                'made_in',
                'price',
                'sale_price',
            ]);

            $payload['price'] = convert_price($payload['price']);
            $payload['sale_price'] = convert_price($payload['sale_price']);

            // Kiểm tra và xử lý album
            if (isset($payload['album']) && !empty($payload['album'])) {
                // Nếu album tồn tại và không rỗng, mã hóa nó thành JSON
                $payload['album'] = json_encode($payload['album']);
            } else {
                // Nếu không có album, gán giá trị null
                $payload['album'] = null;
            }

            $payload['user_id'] = Auth::id();

            // Làm mảng lưu Avt Màu Sắc của biển thể
            $avtColor = [];
            if($request->input('avtColor')){
                foreach($request->input('avtColor')['id'] as $key => $colorId){
                    $avtColor[$colorId] = [
                        'image' => $request->input('avtColor')['image'][$key],
                        'name' => $request->input('avtColor')['name'][$key]
                    ];
                }
            }
            $payload['avtColor'] = $avtColor;

            // 1. Cập nhật bài viết chính
            $update = $this->productRepository->update($id, $payload);

            if($update==TRUE){

                // 2. Lưu nội dung cho từng ngôn ngữ
                foreach ($request->translations as $languageId_key => $translation) {
                    // Nếu có nhập name => cập nhật hoặc thêm mới
                    if (!empty($translation['name']) ) {

                        $conditionTranslations = [
                            'product_id' => $id,
                            'language_id' => $languageId_key,
                        ];

                        $payloadTranslations=[
                            'name' => $translation['name'],
                            'description' => $translation['description'],
                            'content' => $translation['content'],
                        ];

                        $update->M_translations()->updateOrCreate(
                            $conditionTranslations, // Điều kiện tìm kiếm (key-value)
                            $payloadTranslations // Dữ liệu để cập nhật nếu tìm thấy bản ghi
                        );
                    } else {
                        // Nếu name rỗng => xóa luôn bản dịch của ngôn ngữ này (nếu có)
                        $update->M_translations()->where('language_id', $languageId_key)->delete();
                    }
                }

                $category = $this->category_request($request);
                //insert vào bảng products_category_product
                $product->M_products_category_product()->sync($category);

                // ✅ Xoá tất cả biến thể cũ và thuộc tính liên quan bằng Eloquent
                $product->M_product_variants->each(function ($variant) {
                    $variant->M_attributes()->detach(); // detach nếu là belongsToMany
                    $variant->delete();
                });

                // ✅ SỬA BIẾN THỂ
                $payloadVariant = $request->only(
                    ['variant', 'product_variant', 'attribute']
                );

                $variantsData = [];
                if(isset($payloadVariant['variant']['sku']) && count($payloadVariant['variant']['sku'])){
                    foreach($payloadVariant['variant']['sku'] as $key => $val){
                        $uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $product->id.', '.$payloadVariant['product_variant']['id'][$key]);
    
                        $variantsData[] = [
                            'product_id' => $product->id,

                            'name' => ($payloadVariant['product_variant']['name'][$key]) ?? '',
                            'code' => ($payloadVariant['product_variant']['id'][$key]) ?? '',
    
                            'price' => ($payloadVariant['variant']['price'][$key]) ? convert_price($payloadVariant['variant']['price'][$key]) : '',
                            'sale_price' => ($payloadVariant['variant']['saleprice'][$key]) ? convert_price($payloadVariant['variant']['saleprice'][$key]) : '0',
    
                            'album' => ($payloadVariant['variant']['album'][$key]) ?? '',
                            'quantity' => ($payloadVariant['variant']['quantity'][$key]) ?? '0',
    
                            'sku' => ($payloadVariant['variant']['sku'][$key]) ?? '',
                            'barcode' => ($payloadVariant['variant']['barcode'][$key]) ?? '',
                            'file' => ($payloadVariant['variant']['file'][$key]) ?? '',
                            'urlfile' => ($payloadVariant['variant']['urlfile'][$key]) ?? '',
                            
                            'uuid' => $uuid,
                        ];
                    }
                }
                //dd($variantsData);

                if(count($variantsData)){
                    $resultVariant = $product->M_product_variants()->createMany($variantsData);

                    $variantID = $resultVariant->pluck('id');
                    //dd($variantID);

                    //Gom các phần tử trong từ lại
                    $attributeCombines = $this->combineAttribute(array_values($payloadVariant['attribute']));
                    //dd($attributeCombines);

                    $variantAttribute = [];
                    if(count($variantID)){
                        foreach($variantID as $key => $val){

                            if(count($attributeCombines)){
                                foreach($attributeCombines[$key] as $keyAttr => $valAttrID){

                                        $variantAttribute[] = [
                                            'product_variant_id' => $val,
                                            'attribute_id' => $valAttrID,
                                        ];
                                    
                                }
                                
                            }
                            
                        }
                    }
                    //dd($variantAttribute);

                    //dd($variantID , $variantAttribute);

                    $variantAttribute = $this->productVariantAttributeRepository->insert($variantAttribute);
                }

                // ghi log
                // $now = Carbon::now()->format('H:i:s');
                // $action = $now . " Sửa bài viết " . $id;
                // $this->activityLogRepository->logInsert(Auth::id(),$action);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    private function combineAttribute(array $attributes): array
    {
        $result = [[]];

        foreach ($attributes as $attributeGroup) {
            $temp = [];
            foreach ($result as $combination) {
                foreach ($attributeGroup as $value) {
                    $temp[] = array_merge($combination, [$value]);
                }
            }
            $result = $temp;
        }

        return $result;

        // 0 => array:2 [
        //     0 => "1"
        //     1 => "9"
        // ]
        // 1 => array:2 [
        //     0 => "2"
        //     1 => "9"
        // ]
    }

    // Xóa
    public function delete($id)
    {
        DB::beginTransaction();
        try {
            // xóa mềm khai báo SoftDeletes trong UserModel
            //$delete = $this->productCatelogueRepository->forceDelete($id);
            $delete = $this->productRepository->delete($id);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    public function updateStatus($product = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $product['field'] => (($product['value']==1)?0:1)
            ];

            //$payload[$product['field']] = (($product['value']==1)?0:1);
            
            $update_Status = $this->productRepository->update($product['modelId'], $payload);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    public function updateStatusAll($product = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $product['field'] => $product['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->productRepository->updateByWhereIn('id',$product['id'], $payload);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    public function deleteAll($product = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $product['field'] => $product['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->productRepository->updateByWhereIn('id',$product['id'], $payload);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    private function paginateSelect()
    {
        return [
            'products.id',
            'products.image',
            'products.icon',
            'products.order',
            'products.publish',
            'products.canonical',
            'products.price',
            'products.sale_price',

            'tb2.name',
            'tb2.created_at',
            'tb2.updated_at',
        ];
    }

    private function category_request($request)
    {
        if($request->input('category') != null){
            return array_unique(array_merge($request->input('category'), [$request->input('product_category_id')]));
        }
        return [$request->input('product_category_id')];

        // [
        //     0 => "6"
        //     1 => "5"
        //     2 => "7"
        // ]
    }

    private function whereRaw($request)
    {
        $rawCondition = [];
        if($request->integer('product_category_id') > 0){
            $rawCondition['whereRaw'] = [
                [
                    'tb3.product_category_id IN (
                        SELECT id
                        FROM product_categorys
                        WHERE lft >= (SELECT lft FROM product_categorys as pc WHERE pc.id = ?)
                        AND rgt <= (SELECT rgt FROM product_categorys as pc WHERE pc.id = ?)
                    )',
                    [$request->integer('product_category_id'), $request->integer('product_category_id')]
                ]
            ];
        }
        return $rawCondition;
    }

    //============= ✅ ✅✅✅ ✅ =============//
    public function paginateTrash($request, $languageId)
    {   
        //$select = ['*'];
        $paginateSelect = [
            'products.id',
            'products.image',
            'products.icon',
            'products.order',
            'products.publish',
            'products.canonical',
            'products.price',
            'products.sale_price',
            'products.deleted_at',

            'tb2.name',
            'tb2.created_at',
            'tb2.updated_at',
        ];
        
        $select = $paginateSelect;
        $condition['keyword'] = addslashes($request->input('keyword'));
        $condition['publish_filter'] = $request->integer('publish_filter');
        $condition['where'] = [
            ['tb2.language_id' ,'=', $languageId],
            //[vân vân và mây mây],
        ];
        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 20;
        } 
        $extend = [
            'path' => 'product/trash',
            'groupBy' => $paginateSelect,
        ];
        $data = $this->productRepository->paginationTrash(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'products.id' , 'DESC'
            ],
            [
                ['products_translations as tb2', 'tb2.product_id', '=' ,'products.id'],
                ['products_category_product as tb3', 'products.id', '=', 'tb3.product_id']
            ],
            [
                'M_products_category_product' => fn($q) => $q->withFallbackTranslation(),
                'M_product_variants.M_attributes' => fn($q) => $q->withFallbackTranslation()
            ],
            $this->whereRaw($request)
        );
        //dd($data->toArray());
        return $data;
    }

    // Khôi phục sau khi xóa
    public function restore($id)
    {
        DB::beginTransaction();
        try {
            $this->productRepository->restore($id);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }
    
    public function restoreAll($product = [])
    {
        DB::beginTransaction();
        try {
            $this->productRepository->restoreAll($product['id']);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    // Xóa vĩnh viễn
    public function forceDelete($id)
    {
        DB::beginTransaction();
        try {
            $forceDelete = $this->productRepository->trashForceDelete($id);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    // Xóa vĩnh viễn tất cả
    public function trashForceDeleteAll($product = [])
    {
        DB::beginTransaction();
        try {
            $trashForceDeleteAll = $this->productRepository->trashForceDeleteAll($product['id']);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }


    //============= ✅ ✅✅✅ ✅ =============//
    //=============== FRONTEND =================//
    //============= ✅ ✅✅✅ ✅ =============//
    public function paginateFE($request, $languageId, $productCategory = null, $extend = [], $page = 1, $rawQuery = TRUE)
    {   

        $select = $this->paginateSelectFE();
        $condition = [
            'keyword' => addslashes($request->input('keyword')),
            'publish_filter' => $request->integer('publish_filter'),
            'where' => [
                ['tb2.language_id' ,'=', $languageId],
                ['products.publish' ,'=', 1],
            ]
        ];
        
        $perpage = 8;

        $extend = [
            'path' => $extend['path'],
            'groupBy' => $this->paginateSelectFE()
        ];

        if($rawQuery){
            $rawQuery = $this->whereRawFE($request, $productCategory);
        }else{
            $rawQuery = [];
        }
        
        //dd($rawQuery);
        
        $data = $this->productRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'products.id' , 'DESC'
            ],
            [
                ['products_translations as tb2', 'tb2.product_id', '=' ,'products.id'],
                ['products_category_product as tb3', 'products.id', '=', 'tb3.product_id']
            ],
            [
                'M_products_category_product' => fn($q) => $q->withFallbackTranslation(),
                'M_product_variants.M_attributes' => fn($q) => $q->withFallbackTranslation(),
            ],
            $this->whereRawFE($request, $productCategory)
        );

        //dd($data);
        return $data;
    }

    private function whereRawFE($request, $productCategory = null)
    {
        $rawCondition = [];
        if($request->integer('product_category_id') > 0 || !is_null($productCategory)){
            $catId = ($request->integer('product_category_id') > 0) ? $request->integer('product_category_id') : $productCategory->id;
            $rawCondition['whereRaw'] = [
                [
                    'tb3.product_category_id IN (
                        SELECT id
                        FROM product_categorys
                        WHERE lft >= (SELECT lft FROM product_categorys as pc WHERE pc.id = ?)
                        AND rgt <= (SELECT rgt FROM product_categorys as pc WHERE pc.id = ?)
                    )',
                    [$catId, $catId]
                ]
            ];
        }
        return $rawCondition;
    }

    private function paginateSelectFE()
    {
        return [
            'products.id',
            'products.canonical',
            'products.image',
            'products.price',
            'products.sale_price',
            //'products.user_id',

            'tb2.name',
            'tb2.description',
            'tb2.content',
            'tb2.created_at',
            'tb2.updated_at',

            // sẽ có 1 m_products_category_count tương ứng với relations M_products_category
        ];
    }

    public function builOption($data, $langId, $defaultLangId)
    {
        if(isset($data->groupedIdAttribute) && !is_null($data->groupedIdAttribute)){

            // lấy thông tin "DM thuộc tính" whereIn mảng id được truyền vào
            $attributeCategoryId = array_keys($data->groupedIdAttribute);
            
            $attrCategorys = $this->attributeCategoryRepository->getAttributeCategoryByWhereIn(
                $attributeCategoryId, $langId, $defaultLangId
            );

            // lấy thông tin "Thuộc tính" whereIn mảng id được truyền vào
            $attributeId = array_merge(...$data->groupedIdAttribute);

            $attributes = $this->attributeRepository->getAttributeByWhereIn(
                $attributeId, $langId, $defaultLangId
            );

            if(!is_null($attrCategorys)){
                foreach($attrCategorys as $key => $val){
                    $tempAttributes = [];
                    foreach($attributes as $attr){
                        if($val->id == $attr->attribute_category_id){

                            // Lấy ảnh đại diện cho thuộc tình là Màu sắc
                            if($val->id == 1){
                                // Kiểm tra xem $attr->id có tồn tại trong mảng avtColor không
                                if (isset($data->avtColor[$attr->id])) {
                                    // Gán chỉ image vào avtColor
                                    $attr->avtColor = $data->avtColor[$attr->id]['image'];
                                } else {
                                    $attr->avtColor = null; // Hoặc giá trị mặc định nếu không tìm thấy
                                }
                            }

                            $tempAttributes[] = $attr;
                        }
                    }
                    $val->attributes = $tempAttributes;
                }
            }
            //$data->optionAttributes = $attrCategorys; // sử dụng show nút chọn option theo từng attributeCategory
            //dd(json_encode($data->optionAttributes));
            
            // Tạo thêm attribute_ids là từng cặp attributes có dạng $variant->attribute_ids = [7, 10]; // Đỏ + Size S
            foreach ($data->M_product_variants as $vari) {
                $vari->attribute_ids = $vari->M_attributes()->pluck('attribute_id')->toArray();
            }
            //dd(json_encode($data->M_product_variants));

            // Có dạng => 3: { id: 3, name: 'Vàng', category_id: 1 },7: { id: 7, name: 'Đỏ', category_id: 1 },..
            // Để JS so sánh với $data->M_product_variants => kết qua cho phép chọn đúng sp biến thể
            $const_attributeMap = [];
            foreach ($attributes as $attribute) {
                $const_attributeMap[$attribute->id] = [
                    'id' => $attribute->id,
                    'name' => $attribute->name,
                    'category_id' => $attribute->attribute_category_id,
                ];
            }
            //$data->const_attributeMap = $const_attributeMap;
            //dd(json_encode($const_attributeMap));

            return [
                'optionAttributes'   => $attrCategorys,
                'const_attributeMap' => $const_attributeMap,
            ];
        }
    }
}