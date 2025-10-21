<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function __construct(
        

    ){
        // gọi các hàm set trong Controller
        parent::__construct(
            
        );
    }
    
    public function index()
    {
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        
        $config['seo'] =  config('define.backend_messages')['attribute']['edit'];
        $template = 'backend.dashboard.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
        ));
    }

    public function fileManager()
    {
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
            
            'backend/lhp-filemanager.js',
        ]);
        
        $config['seo'] =  config('define.backend_messages')['filemanager']['index'];
        $template = 'backend.dashboard.filemanager';
        return view('backend.home.layout', compact(
            'template',
            'config',
        ));
    }

    private function config_CSS_JS()
    {
        return [
            'css' => [
                
            ],
            'js' => [
                
            ],
            
        ];
    }
}