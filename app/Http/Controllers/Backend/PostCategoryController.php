<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\PostCategory;
use App\Services\Interfaces\PostCategoryServiceInterface as PostCategoryService;
use App\Repositories\Interfaces\PostCategoryRepositoryInterface as PostCategoryRepository;

use App\Http\Requests\PostCategory\StorePostCategoryRequest;
use App\Http\Requests\PostCategory\UpdatePostCategoryRequest;

use App\Classes\Nestedsetbie;

class PostCategoryController extends Controller
{
    protected $postCategoryService;
    protected $postCategoryRepository;

    public function __construct(
        PostCategoryService $postCategoryService,
        PostCategoryRepository $postCategoryRepository
    )
    {
        $this->postCategoryService = $postCategoryService;
        $this->postCategoryRepository = $postCategoryRepository;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );

        $this->initialize();
    }
    

    private function initialize(){
        $this->nestedset = new Nestedsetbie([
            'table' => 'post_categorys',
            'foreignkey' => 'post_category_id',
            'language_id' =>  $this->currentLanguageId,
        ]);
    } 

    public function index(Request $request)
    {
        $this->authorize('modules','postcategory.index');

        $data = $this->postCategoryService->paginate($request, $this->currentLanguageId);

        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['postcategory']['index'];
        $template = 'backend.postcategory.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function create()
    {
        $this->authorize('modules','postcategory.create');

        $dropdown = $this->nestedset->Dropdown();

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] = config('define.backend_messages')['postcategory']['create'];
        $template = 'backend.postcategory.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'dropdown',
        ));
    }

    public function store(StorePostCategoryRequest $request)
    {
        $this->authorize('modules','postcategory.create');

        if ($this->postCategoryService->create($request, $this->currentLanguageId)) {
            toastr()->success('Thêm mới thành công');
            return redirect()->route('postcategory.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('postcategory.create');
        }
    }

    public function edit($id)
    {
        $this->authorize('modules','postcategory.edit');

        $dropdown = $this->nestedset->Dropdown();

        $data = $this->postCategoryRepository->findById($id,['*'],['M_translations']);
        $translations = $data->M_translations->keyBy('language_id');
        //dd($translations);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        
        $config['seo'] = config('define.backend_messages')['postcategory']['edit'];
        $template = 'backend.postcategory.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'translations',
            'dropdown',
        ));
    }

    public function update($id, UpdatePostCategoryRequest $request)
    {
        $this->authorize('modules','postcategory.edit');

        if ($this->postCategoryService->update($id, $request, $this->currentLanguageId)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('postcategory.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('postcategory.edit', $id);
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','postcategory.del');

        $data = $this->postCategoryRepository->findById($id);
        if($data->rgt - $data->lft !== 1){
            toastr()->warning('Không thể xóa do vẫn còn danh mục con.');
            return redirect()->route('postcategory.index');
        }else{
            if ($this->postCategoryService->delete($id)) {
                toastr()->success('Xóa thành công.');
                return redirect()->route('postcategory.index');
            }else{
                toastr()->error('Xóa không thành công.');
                return redirect()->route('postcategory.index');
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