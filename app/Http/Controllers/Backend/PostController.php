<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Post;
use App\Services\Interfaces\PostServiceInterface as PostService;
use App\Repositories\Interfaces\PostRepositoryInterface as PostRepository;

use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;

use App\Classes\Nestedsetbie;
use App\Services\LanguageService;


use App\Excel\Exports\Post\PostExport;
use App\Excel\Imports\Post\PostImport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\Storage; // ✅ Thêm dòng này

class PostController extends Controller
{
    protected $postService;
    protected $postRepository;

    public function __construct(
        PostService $postService,
        PostRepository $postRepository
    )
    {
        $this->postService = $postService;
        $this->postRepository = $postRepository;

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
        $this->authorize('modules','post.index');

        $dropdown = $this->nestedset->Dropdown();
        $data = $this->postService->paginate($request, $this->currentLanguageId);
        //dd($data);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] = config('define.backend_messages')['post']['index'];
        $template = 'backend.post.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'dropdown',
        ));
    }

    public function create()
    {
        $this->authorize('modules','post.create');
        
        $dropdown = $this->nestedset->Dropdown();

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] = config('define.backend_messages')['post']['create'];
        $template = 'backend.post.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'dropdown',
        ));
    }

    public function store(StorePostRequest $request)
    {
        $this->authorize('modules','post.create');
        
        if ($this->postService->create($request, $this->currentLanguageId)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('post.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('post.create');
        }
    }

    public function edit($id)
    {
        $this->authorize('modules','post.edit');

        $dropdown = $this->nestedset->Dropdown();
        $data = $this->postRepository->findById($id,['*'],['M_translations']);
        $translations = $data->M_translations->keyBy('language_id');

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        
        $config['seo'] =  config('define.backend_messages')['post']['edit'];
        $template = 'backend.post.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'translations',
            'dropdown',
        ));
    }

    public function update($id, UpdatePostRequest $request)
    {
        $this->authorize('modules','post.edit');
        
        if ($this->postService->update($id, $request, $this->currentLanguageId)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('post.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('post.edit', $id);
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','post.del');
        
        if ($this->postService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('post.index');
        }else{
            toastr()->error('Xóa không thành công.');
            return redirect()->route('post.index');
        }
    }

    public function export(Request $request)
	{
        
	}

    public function import(Request $request)
    {
        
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