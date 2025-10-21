<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Product;
use App\Services\Interfaces\ProductServiceInterface as ProductService;
use App\Repositories\Interfaces\ProductRepositoryInterface as ProductRepository;

use App\Repositories\Interfaces\AttributeCategoryRepositoryInterface as AttributeCategoryRepository;
use App\Repositories\Interfaces\AttributeRepositoryInterface as AttributeRepository;

use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;

use App\Classes\Nestedsetbie;

class ProductController extends Controller
{
    protected $productService;
    protected $productRepository;

    protected $attributeCategoryRepository;
    protected $attributeRepository;

    public function __construct(
        ProductService $productService,
        ProductRepository $productRepository,

        AttributeCategoryRepository $attributeCategoryRepository,
        AttributeRepository $attributeRepository,
    )
    {
        $this->productService = $productService;
        $this->productRepository = $productRepository;
       
        $this->attributeCategoryRepository = $attributeCategoryRepository;
        $this->attributeRepository = $attributeRepository;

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
        $this->authorize('modules','product.index');

        $dropdown = $this->nestedset->Dropdown();
        $data = $this->productService->paginate($request, $this->currentLanguageId);
        //dd($data);

        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['product']['index'];
        $template = 'backend.product.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'dropdown',
        ));
    }

    public function create()
    {
        $this->authorize('modules','product.create');
        
        $dropdown = $this->nestedset->Dropdown();

        // lấy Loại thuộc tính theo ngôn ngữ mặc định
        $attributeCategory = $this->attributeCategoryRepository->getAllByLanguageDef($this->defaultLanguageId);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',

            'backend/lhp-variant.js',
        ]);

        $config['seo'] = config('define.backend_messages')['product']['create'];
        $template = 'backend.product.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'dropdown',
            'attributeCategory',
        ));
    }

    public function store(StoreProductRequest $request)
    {
        $this->authorize('modules','product.create');
        
        if ($this->productService->create($request, $this->currentLanguageId)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('product.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('product.create');
        }
    }

    public function edit($id)
    {
        $this->authorize('modules','product.edit');

        $dropdown = $this->nestedset->Dropdown();
        $data = $this->productRepository->findById($id,['*'],['M_translations']);
        $translations = $data->M_translations->keyBy('language_id');

        // lấy Loại thuộc tính theo ngôn ngữ mặc định
        $attributeCategory = $this->attributeCategoryRepository->getAllByLanguageDef($this->defaultLanguageId);

        //dd($data->attributeCategory);
        //dd($data->groupedAttribute);
        //dd($data->variant);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',

            'backend/lhp-variant.js',
        ]);
        
        $config['seo'] =  config('define.backend_messages')['product']['edit'];
        $template = 'backend.product.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'translations',
            'dropdown',
            'attributeCategory',
        ));
    }

    public function update($id, UpdateProductRequest $request)
    {
        $this->authorize('modules','product.edit');
        
        if ($this->productService->update($id, $request, $this->currentLanguageId)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('product.edit', $id);
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('product.edit', $id);
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','product.del');
        
        if ($this->productService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('product.index');
        }else{
            toastr()->error('Xóa không thành công.');
            return redirect()->route('product.index');
        }
    }

    public function trash(Request $request)
    {   
        $this->authorize('modules','product.index');

        $dropdown = $this->nestedset->Dropdown();
        $data = $this->productService->paginateTrash($request, $this->currentLanguageId);
        //dd($data);

        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['product']['index'];
        $template = 'backend.product.trash.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'dropdown',
        ));
    }

    public function restore($id)
    {
        if ($this->productService->restore($id)) {
            return redirect()->route('product.trash')->with('success', 'Khôi phục thành công.');
        }else{
            return redirect()->route('product.trash')->with('error', 'Khôi phục không thành công.');
        }
    }

    public function delete($id)
    {
        $this->authorize('modules','product.del');
        
        if ($this->productService->forceDelete($id)) {
            return redirect()->route('product.trash')->with('success', 'Xóa thành công.');
        }else{
            return redirect()->route('product.trash')->with('error', 'Xóa không thành công.');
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