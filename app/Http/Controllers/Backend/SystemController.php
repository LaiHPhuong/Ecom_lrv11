<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\System;
use App\Services\Interfaces\SystemServiceInterface as SystemService;
use App\Repositories\Interfaces\SystemRepositoryInterface as SystemRepository;

use App\Classes\SystemConfig;
class SystemController extends Controller
{
    protected $systemLibrary;
    protected $systemService;
    protected $systemRepository;

    public function __construct(
        SystemConfig $systemLibrary,
        SystemService $systemService,
        SystemRepository $systemRepository
    )
    {
        $this->systemLibrary = $systemLibrary;
        $this->systemService = $systemService;
        $this->systemRepository = $systemRepository;
    }

    public function index(Request $request)
    {   
        //$this->authorize('modules','system.index');
        
        $system = $this->systemLibrary->config();
        $data_system = $this->systemRepository->findByCondition(
            [
                //
            ],TRUE
        );
        //dd($data_system);
        $data = [];
        if(is_array($data_system)){
            foreach($data_system as $key => $val){
                $data[$val['keyword']] = $val['content'];
            }
        }
        if(is_object($data_system)){
            foreach($data_system as $key => $val){
                $data[$val->{'keyword'}] = $val->{'content'};
            }
        }
        //dd($data);
        
        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['system']['index'];
        $template = 'backend.system.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'system',
            'data',
        ));
    }

    public function store(Request $request)
    {
        //$this->authorize('modules','system.save');
        
        if ($this->systemService->save($request)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('system.index');
        } else {
            toastr()->success('Cập nhật không thành công.');
            return redirect()->route('system.index');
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

                'backend/ck/ckeditor/ckeditor.js',
                'backend/ck/ckfinder/ckfinder.js',
            ],
        ];
    }
}