<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FeController;
use Illuminate\Http\Request;

use App\Repositories\Interfaces\PostCategoryRepositoryInterface as PostCategoryRepository;

use App\Services\Interfaces\PostServiceInterface as PostService;

class PostCategoryController extends FeController
{
    protected $postCategoryRepository;

    protected $postService;


    public function __construct(
        PostCategoryRepository $postCategoryRepository,
        
        PostService $postService,
    ){
        $this->postCategoryRepository = $postCategoryRepository;

        $this->postService = $postService;

        parent::__construct(
            
        );
    }

    public function index(string $canonical = '', Request $request, $page = null)
    {
        $data = $this->postCategoryRepository->getPostCategoryByCanonical(
            $canonical, $this->currentLanguageId, $this->defaultLanguageId
        );

        //dd($data);

        // Kiểm tra nếu không có dữ liệu thì trả về trang 404
        if (!$data) {
            abort(404, 'Không tìm thấy chuyên mục');
        }

        $breadcrumb = $this->postCategoryRepository->breadcrumb(
            $data, 
            [
                'table' => 'post_categorys',
                'foreignkey' => 'post_category_id',
                'currentLanguageId' =>  $this->currentLanguageId,
                'defaultLanguageId' =>  $this->defaultLanguageId,
            ]
        );

        $allCatgory = $this->postCategoryRepository->allPublish();

        $data->post = $this->postService->paginateFE(
            $request,
            $this->currentLanguageId,
            $data,
            ['path' => 'chuyen-muc/' . $data->canonical],
            $page,
        );

        //dd(($data->post->toArray()));

        //Cấu hình seo
        if(seo($data, 'PostCategory')){
            $seo = seo($data, 'PostCategory');
        }else{
            $seo = [
                'meta_title' => $this->system['seo_meta_title'],
                'meta_keyword' => $this->system['seo_meta_keyword'],
                'meta_description' => $this->system['seo_meta_description'],
                'meta_image' => $this->system['seo_meta_image'],
                'canonical' => config('app.url'),
            ];
        }

        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            'frontend/css/cat_post.css'
        ]);
        $config['js'] = array_merge($config['js'], [

        ]);

        return view('frontend.postcategory.index',compact(
            'config',
            'system',
            'seo',

            'data',
            'breadcrumb',

            'allCatgory',
        ));

    }

    public function searchPost(Request $request, $page = null)
    {
        //dd($request->input());

        $keyword = $request->input('keyword');

        $data = $this->postService->paginateFE(
            $request,
            $this->currentLanguageId,
            null,
            ['path' => 'tim-kiem-bai-viet/'],
            $page,
        );

        // dd($data);

        $allCatgory = $this->postCategoryRepository->allPublish();

        $seo = [
            'meta_title' => 'Trang tìm kiếm bài viết',
            'meta_keyword' => '',
            'meta_description' => '',
            'meta_image' => '',
            'canonical' => write_url("thanh-toan"),
        ];
        
        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            'frontend/css/cat_post.css'
        ]);
        $config['js'] = array_merge($config['js'], [

        ]);

        return view('frontend.postcategory.search',compact(
            'config',
            'system',
            'seo',

            'data',
            'allCatgory',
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
