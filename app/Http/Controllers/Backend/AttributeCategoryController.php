<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\AttributeCategory;
use App\Services\Interfaces\AttributeCategoryServiceInterface as AttributeCategoryService;
use App\Repositories\Interfaces\AttributeCategoryRepositoryInterface as AttributeCategoryRepository;

use App\Http\Requests\AttributeCategory\StoreRequest;
use App\Http\Requests\AttributeCategory\UpdateRequest;

class AttributeCategoryController extends Controller
{
    protected $attributeCategoryService;
    protected $attributeCategoryRepository;

    public function __construct(
        AttributeCategoryService $attributeCategoryService,
        AttributeCategoryRepository $attributeCategoryRepository
    )
    {
        $this->attributeCategoryService = $attributeCategoryService;
        $this->attributeCategoryRepository = $attributeCategoryRepository;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }

    public function index(Request $request)
    {
        $this->authorize('modules','attributecategory.index');

        $data = $this->attributeCategoryService->paginate($request, $this->currentLanguageId);
        //$users = User::paginate(10);
        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['attributecategory']['index'];
        $template = 'backend.attributecategory.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function create()
    {
        $this->authorize('modules','attributecategory.create');

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] = config('define.backend_messages')['attributecategory']['create'];
        $template = 'backend.attributecategory.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
        ));
    }

    public function store(StoreRequest $request)
    {
        $this->authorize('modules','attributecategory.create');

        if ($this->attributeCategoryService->create($request, $this->currentLanguageId)) {
            toastr()->success('Thêm mới thành công');
            return redirect()->route('attributecategory.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('attributecategory.create');
        }
    }

    public function edit($id)
    {
        $this->authorize('modules','attributecategory.edit');

        $data = $this->attributeCategoryRepository->findById($id,['*'],['M_translations']);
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
        
        $config['seo'] = config('define.backend_messages')['attributecategory']['edit'];
        $template = 'backend.attributecategory.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'translations',
        ));
    }

    public function update($id, UpdateRequest $request)
    {
        $this->authorize('modules','attributecategory.edit');

        if ($this->attributeCategoryService->update($id, $request, $this->currentLanguageId)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('attributecategory.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('attributecategory.edit', $id);
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','attributecategory.del');

        $data = $this->attributeCategoryRepository->findById($id);
        if($data->rgt - $data->lft !== 1){
            toastr()->warning('Không thể xóa do vẫn còn danh mục con.');
            return redirect()->route('attributecategory.index');
        }else{
            if ($this->attributeCategoryService->delete($id)) {
                toastr()->success('Xóa thành công.');
                return redirect()->route('attributecategory.index');
            }else{
                toastr()->error('Xóa không thành công.');
                return redirect()->route('attributecategory.index');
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