<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FeController;
use Illuminate\Http\Request;

use App\Repositories\Interfaces\ProductCategoryRepositoryInterface as ProductCategoryRepository;

use App\Services\Interfaces\ProductServiceInterface as ProductService;
use App\Repositories\Interfaces\ProductRepositoryInterface  as ProductRepository;

class ProductCategoryController extends FeController
{
    protected $productCategoryRepository;

    protected $productService;
    protected $productRepository;

    public function __construct(
        ProductCategoryRepository $productCategoryRepository,

        ProductService $productService,
        ProductRepository $productRepository,
    ){
        $this->productCategoryRepository = $productCategoryRepository;

        $this->productService = $productService;
        $this->productRepository = $productRepository;

        parent::__construct(
            
        );
    }

    public function index(string $canonical = '', Request $request, $page = null)
    {
        $data = $this->productCategoryRepository->getProductCategoryByCanonical(
            $canonical, $this->currentLanguageId, $this->defaultLanguageId
        );
        
        // Kiểm tra nếu không có dữ liệu thì trả về trang 404
        if (!$data) {
            abort(404, 'Không tìm thấy chuyên mục');
        }

        $breadcrumb = $this->productCategoryRepository->breadcrumb(
            $data, 
            [
                'table' => 'product_categorys',
                'foreignkey' => 'product_category_id',
                'currentLanguageId' =>  $this->currentLanguageId,
                'defaultLanguageId' =>  $this->defaultLanguageId,
            ]
        );

        $data->products = $this->productService->paginateFE(
            $request,
            $this->currentLanguageId,
            $data,
            ['path' => 'danh-muc-san-pham/' . $data->canonical],
            $page,
        );
        //dd(($data->products->toArray()));

        $data->filter = $this->filter($data->products);
        //dd($data->filter);

        //Cấu hình seo
        if(seo($data, 'ProductCategory')){
            $seo = seo($data, 'ProductCategory');
        }else{
            $seo = [
                'meta_title' => $this->system['seo_meta_title'],
                'meta_keyword' => $this->system['seo_meta_keyword'],
                'meta_description' => $this->system['seo_meta_description'],
                'meta_image' => $this->system['seo_meta_image'],
                'canonical' => config('app.url'),
            ];
        }

        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            'frontend/css/cat_product.css',
            'frontend/css/cat_filter.css',
        ]);
        $config['js'] = array_merge($config['js'], [
            'frontend/lhp-cart.js',
            'frontend/lhp-filter.js',
        ]);

        return view('frontend.productcategory.index',compact(
            'config',
            'system',
            'seo',

            'data',
            'breadcrumb',
        ));
    }

    public function filter($products)
    {
        $filters = [];

        foreach ($products as $product) {
            if (!empty($product->option_attributes)) {
                
                foreach ($product->option_attributes as $option) {
                    $option_id = $option['id'];
                    $option_name = $option['name'];
                    $option_canonical = $option['canonical'];

                    // Nếu filter nhóm này chưa tồn tại → khởi tạo
                    if (!isset($filters[$option_id])) {
                        $filters[$option_id] = [
                            'id' => $option_id,
                            'name' => $option_name,
                            'canonical' => $option_canonical,
                            'attributes' => []
                        ];
                    }

                    // Chuẩn hóa thuộc tính (một option có thể chứa mảng hoặc object)
                    $attrs = $this->is_assoc($option['attributes']) 
                        ? [$option['attributes']] 
                        : $option['attributes'];

                    foreach ($attrs as $attr) {
                        // Tránh duplicate → key theo attribute_id
                        if (!isset($filters[$option_id]['attributes'][$attr['id']])) {
                            $filters[$option_id]['attributes'][$attr['id']] = [
                                'id' => $attr['id'],
                                'name' => $attr['name'],
                                'canonical' => $attr['canonical'],
                                'image' => $attr['image'] ?? null,
                                'avtColor' => $attr['avtColor'] ?? null,
                            ];
                        }
                    }
                }
            }
        }

        return $filters;
    }

    // Check mảng kết hợp
    private function is_assoc(array $arr)
    {
        if ([] === $arr) return false;
        return array_keys($arr) !== range(0, count($arr) - 1);
    }

    public function filterProduct(Request $request)
    {
        //dd($request->input());
        // Khởi tạo mảng điều kiện
        $condition = [
            'whereBetween' => [],
            'whereInName' => [],
        ];
        // Xử lý các khoảng giá
        $filters = $request->input('filter', '');
        $filters = array_filter(explode(',', $filters));
        foreach ($filters as $filter) {
            if ($filter === 'duoi-trieu') {
                // Trường hợp đặc biệt < 1tr
                $condition['whereBetween'][] = [0, 1_000_000];

            } elseif (preg_match('/^tu-(\d+)-(\d+)-trieu$/', $filter, $matches)) {
                // Dạng "tu-x-y-trieu"
                $min = (int)$matches[1];
                $max = (int)$matches[2];
                $condition['whereBetween'][] = [$min * 1_000_000, $max * 1_000_000];

            } else {
                // Mọi thứ còn lại coi như filter theo thuộc tính (màu, size…)
                $condition['whereInName'][] = $filter;
            }
        }


        //dd($condition);
        $sort = $request->input('sort');
        $sortOptions = [
            'noi-bat' => ['id', 'desc'],
            'danh-gia-nhieu' => ['m_reviews_count', 'desc'],
            'gia-thap-cao' => ['price', 'asc'],
            'gia-cao-thap' => ['price', 'desc'],
        ];
        $orderBy = [];
        if (isset($sortOptions[$sort])) {
            $orderBy[] = [$sortOptions[$sort][0], $sortOptions[$sort][1]];
        }

        $canonical = $request->input('canonical');

        $productCategory = $this->productCategoryRepository->getProductCategoryByCanonical(
            $canonical, $this->currentLanguageId, $this->defaultLanguageId
        );

        $data_products = $this->productRepository->getProductFilterAjax(
            $productCategory,
            $condition,
            $orderBy,
            $this->currentLanguageId,
        );
        
        //dd($data_products);

        if ($request->ajax()) {
            $html = view('frontend.productcategory.result', compact(
                'data_products'
            ))->render();
            
            return response(['html'=>$html]);
        }
    }

    public function config(){
        return [
            'css' => [
                
            ],
            'js' => [
                //'frontend/lhp-cart.js',
            ]
        ];
    }
}
