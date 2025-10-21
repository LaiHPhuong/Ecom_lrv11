<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Language;
use App\Services\Interfaces\LanguageServiceInterface as LanguageService;
use App\Repositories\Interfaces\LanguageRepositoryInterface as LanguageRepository;

use App\Http\Requests\Language\StoreLanguageRequest;
use App\Http\Requests\Language\UpdateLanguageRequest;
use App\Http\Requests\Language\TranslateRequest;

use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    protected $languageService;
    protected $languageRepository;

    public function __construct(
        LanguageService $languageService,
        LanguageRepository $languageRepository
    )
    {
        $this->languageService = $languageService;
        $this->languageRepository = $languageRepository;

    }

    public function index(Request $request)
    {
        $data = $this->languageService->paginate($request);
        //$users = User::paginate(10);
        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['language']['index'];
        $template = 'backend.language.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function create()
    {
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] = config('define.backend_messages')['language']['create'];
        $template = 'backend.language.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
        ));
    }

    public function store(StoreLanguageRequest $request)
    {
        if ($this->languageService->create($request)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('language.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('language.create');
        }
    }

    public function edit($id)
    {
        $data = $this->languageRepository->findById($id);
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] =  config('define.backend_messages')['language']['edit'];
        $template = 'backend.language.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function update($id, UpdateLanguageRequest $request)
    {
        if ($this->languageService->update($id, $request)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('language.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('language.edit', $id);
        }
    }

    public function destroy($id)
    {
        if ($this->languageService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('language.index');
        }else{
            toastr()->error('Xóa không thành công.');
            return redirect()->route('language.index');
        }
    }

    private function config_CSS_JS()
    {
        return [
            'css' => [
                'build/libs/sweetalert2/sweetalert2.min.css',
                'build/libs/switchery/switchery.css',
            ],
            'js' => [
                'build/libs/sweetalert2/sweetalert2.min.js',
                'build/libs/switchery/switchery.js',
            ],
            
        ];
    }

}