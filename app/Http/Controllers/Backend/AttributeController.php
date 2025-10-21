<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Attribute;
use App\Services\Interfaces\AttributeServiceInterface as AttributeService;
use App\Repositories\Interfaces\AttributeRepositoryInterface as AttributeRepository;

use App\Repositories\Interfaces\AttributeCategoryRepositoryInterface as AttributeCategoryRepository;

use App\Http\Requests\Attribute\StoreRequest;
use App\Http\Requests\Attribute\UpdateRequest;

use App\Classes\Nestedsetbie;

class AttributeController extends Controller
{
    protected $attributeService;
    protected $attributeRepository;
    protected $attributeCategoryRepository;

    public function __construct(
        AttributeService $attributeService,
        AttributeRepository $attributeRepository,
        AttributeCategoryRepository $attributeCategoryRepository
    )
    {
        $this->attributeService = $attributeService;
        $this->attributeRepository = $attributeRepository;
        $this->attributeCategoryRepository = $attributeCategoryRepository;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }


    public function index(Request $request)
    {   
        $this->authorize('modules','attribute.index');

        $dropdown = $this->attributeCategoryRepository->allPublish(
            [
                'M_translations'
            ]
        );

        $data = $this->attributeService->paginate($request, $this->currentLanguageId);
        //dd($data);

        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['attribute']['index'];
        $template = 'backend.attribute.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'dropdown',
        ));
    }

    public function create()
    {
        $this->authorize('modules','attribute.create');
        
        $dropdown = $this->attributeCategoryRepository->allPublish(
            ['M_translations']
        );
        //dd($dropdown);

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] = config('define.backend_messages')['attribute']['create'];
        $template = 'backend.attribute.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'dropdown',
        ));
    }

    public function store(StoreRequest $request)
    {
        $this->authorize('modules','attribute.create');
        
        if ($this->attributeService->create($request, $this->currentLanguageId)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('attribute.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('attribute.create');
        }
    }

    public function edit($id)
    {
        $this->authorize('modules','attribute.edit');

        $dropdown = $this->attributeCategoryRepository->allPublish(
            ['M_translations']
        );
        $data = $this->attributeRepository->findById($id,['*'],['M_translations']);
        $translations = $data->M_translations->keyBy('language_id');

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        
        $config['seo'] =  config('define.backend_messages')['attribute']['edit'];
        $template = 'backend.attribute.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'translations',
            'dropdown',
        ));
    }

    public function update($id, UpdateRequest $request)
    {
        $this->authorize('modules','attribute.edit');
        
        if ($this->attributeService->update($id, $request, $this->currentLanguageId)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('attribute.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('attribute.edit', $id);
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','attribute.del');
        
        if ($this->attributeService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('attribute.index');
        }else{
            toastr()->error('Xóa không thành công.');
            return redirect()->route('attribute.index');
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