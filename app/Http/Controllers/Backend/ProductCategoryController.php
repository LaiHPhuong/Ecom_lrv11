<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\ProductCategory;
use App\Services\Interfaces\ProductCategoryServiceInterface as ProductCategoryService;
use App\Repositories\Interfaces\ProductCategoryRepositoryInterface as ProductCategoryRepository;

use App\Http\Requests\ProductCategory\StoreProductCategoryRequest;
use App\Http\Requests\ProductCategory\UpdateProductCategoryRequest;

use App\Classes\Nestedsetbie;

class ProductCategoryController extends Controller
{
    protected $productCategoryService;
    protected $productCategoryRepository;

    public function __construct(
        ProductCategoryService $productCategoryService,
        ProductCategoryRepository $productCategoryRepository
    )
    {
        $this->productCategoryService = $productCategoryService;
        $this->productCategoryRepository = $productCategoryRepository;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
        $this->initialize();
    }
    

    private function initialize(){
        $this->nestedset = new Nestedsetbie([
            'table' => 'product_categorys',
            'foreignkey' => 'product_category_id',
            'language_id' =>  $this->currentLanguageId,
        ]);
    } 

    public function index(Request $request)
    {
        $this->authorize('modules','productcategory.index');

        $data = $this->productCategoryService->paginate($request, $this->currentLanguageId);
        //$users = User::paginate(10);
        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['productcategory']['index'];
        $template = 'backend.productcategory.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function create()
    {
        $this->authorize('modules','productcategory.create');

        $dropdown = $this->nestedset->Dropdown();

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] = config('define.backend_messages')['productcategory']['create'];
        $template = 'backend.productcategory.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'dropdown',
        ));
    }

    public function store(StoreProductCategoryRequest $request)
    {
        $this->authorize('modules','productcategory.create');

        if ($this->productCategoryService->create($request, $this->currentLanguageId)) {
            toastr()->success('Thêm mới thành công');
            return redirect()->route('productcategory.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('productcategory.create');
        }
    }

    public function edit($id)
    {
        $this->authorize('modules','productcategory.edit');

        $dropdown = $this->nestedset->Dropdown();
        $data = $this->productCategoryRepository->findById($id,['*'],['M_translations']);
        $translations = $data->M_translations->keyBy('language_id');
        
        //dd($data);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        
        $config['seo'] = config('define.backend_messages')['productcategory']['edit'];
        $template = 'backend.productcategory.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'translations',
            'dropdown',
        ));
    }

    public function update($id, UpdateProductCategoryRequest $request)
    {
        $this->authorize('modules','productcategory.edit');

        if ($this->productCategoryService->update($id, $request, $this->currentLanguageId)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('productcategory.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('productcategory.edit', $id);
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','productcategory.del');

        $data = $this->productCategoryRepository->findById($id);
        if($data->rgt - $data->lft !== 1){
            toastr()->warning('Không thể xóa do vẫn còn danh mục con.');
            return redirect()->route('productcategory.index');
        }else{
            if ($this->productCategoryService->delete($id)) {
                toastr()->success('Xóa thành công.');
                return redirect()->route('productcategory.index');
            }else{
                toastr()->error('Xóa không thành công.');
                return redirect()->route('productcategory.index');
            }
        }
    }

    private function config_CSS_JS()
    {
        return [
            'css' => [
                'build/libs/switchery/switchery.css',
            ],
            'js' => [
                'build/libs/switchery/switchery.js',
            ],
            
        ];
    }
}