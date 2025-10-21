<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FeController;
use Illuminate\Http\Request;

use App\Repositories\Interfaces\PostRepositoryInterface as PostRepository;
use App\Repositories\Interfaces\PostCategoryRepositoryInterface as PostCategoryRepository;

class PostController extends FeController
{
    protected $postRepository;
    protected $postCategoryRepository;

    public function __construct(
        PostRepository $postRepository,
        PostCategoryRepository $postCategoryRepository,
    ){
        $this->postRepository = $postRepository;
        $this->postCategoryRepository = $postCategoryRepository;

        parent::__construct(
            
        );
    }

    public function index(string $canonical = ''){
        $data = $this->postRepository->getPostByCanonical(
            $canonical, $this->currentLanguageId, $this->defaultLanguageId
        );

        // Kiểm tra nếu không có dữ liệu thì trả về trang 404
        if (!$data) {
            abort(404, 'Không tìm thấy chuyên mục');
        }

        $postCategory = $this->postCategoryRepository->findByCondition(
            [
                ['post_categorys.id', '=', $data->post_category_id],
                ['post_categorys.publish', '=', '1']
            ],
            FALSE,
            [
                'withFallbackTranslation',
            ],
            
        );

        $breadcrumb = $this->postCategoryRepository->breadcrumb(
            $postCategory, 
            [
                'table' => 'post_categorys',
                'foreignkey' => 'post_category_id',
                'currentLanguageId' =>  $this->currentLanguageId,
                'defaultLanguageId' =>  $this->defaultLanguageId,
            ]
        );
       //dd($breadcrumb);

        //Bài viết liên quan
        $data->related = $this->postRepository->related($data, $this->currentLanguageId,3);

        //dd($data->related);

        //Cấu hình seo
        if(seo($data, 'Post')){
            $seo = seo($data, 'Post');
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
            'frontend/css/cat_post.css',
            'frontend/css/post.css'
        ]);
        $config['js'] = array_merge($config['js'], [
            
        ]);

        return view('frontend.post.index',compact(
            'config',
            'system',
            'seo',

            'breadcrumb',
            'data',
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
