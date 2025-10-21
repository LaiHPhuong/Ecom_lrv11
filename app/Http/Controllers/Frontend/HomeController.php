<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FeController;
use Illuminate\Http\Request;

use App\Repositories\Interfaces\SlideRepositoryInterface as SlideRepository;

use App\Services\Interfaces\PostServiceInterface as PostService;


class HomeController extends FeController
{
    protected $slideRepository;

    protected $postService;

    public function __construct(
        SlideRepository $slideRepository,
        PostService $postService,

    ){
        $this->slideRepository = $slideRepository;
        $this->postService = $postService;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }

    public function index()
    {
        $slides = $this->slideRepository->getSlideByKeyword();
        
        $slide = [];
        foreach($slides as $key => $val){
            if(isset($val->album)){
                $slide[$val->keyword]['album'] = $val->album;
                $slide[$val->keyword]['setting'] = $val->setting;
            }else{
                $slide[$val->keyword]['album'] = '';
                $slide[$val->keyword]['setting'] = '';
            }
        }

        //dd($slide['new-arrival']);

        $banner = [];

        //Cấu hình seo
        $seo = [
            'meta_title' => $this->system['seo_meta_title'],
            'meta_keyword' => $this->system['seo_meta_keyword'],
            'meta_description' => $this->system['seo_meta_description'],
            'meta_image' => $this->system['seo_meta_image'],
            'canonical' => config('app.url'),
        ];

        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            
        ]);

        return view('frontend.home.index',compact(
            'config',
            'system',
            'seo',

            'banner'
        ));
    }   

    public function blogs(Request $request, $page = null){
        $page = $page ?? 1;
        $postCategory = [];
        $data = $this->postService->paginate_FE(
            $request,
            $postCategory,
            ['path' => 'blogs'],
            $page,
            FALSE
        );

        //dd($data);
        
        //Cấu hình seo
        $seo = [
            'meta_title' => $this->system['seo_meta_title'],
            'meta_keyword' => $this->system['seo_meta_keyword'],
            'meta_description' => $this->system['seo_meta_description'],
            'meta_image' => $this->system['seo_meta_image'],
            'canonical' => config('app.url'),
        ];

        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            
        ]);

        return view('frontend.home.blogs',compact(
            'config',
            'system',
            'seo',

            'data'
        ));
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
