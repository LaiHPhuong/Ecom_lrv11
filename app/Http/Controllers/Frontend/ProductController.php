<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Controllers\FeController;
use Illuminate\Http\Request;

use App\Repositories\Interfaces\ProductRepositoryInterface as ProductRepository;
use App\Repositories\Interfaces\ProductCategoryRepositoryInterface as ProductCategoryRepository;

use App\Repositories\Interfaces\AttributeCategoryRepositoryInterface as AttributeCategoryRepository;
use App\Repositories\Interfaces\AttributeRepositoryInterface as AttributeRepository;

use App\Services\Interfaces\ReviewServiceInterface as ReviewService;
use App\Repositories\Interfaces\ReviewRepositoryInterface  as ReviewRepository;

class ProductController extends FeController
{
    protected $productRepository;
    protected $productCategoryRepository;

    protected $attributeCategoryRepository;
    protected $attributeRepository;

    protected $reviewService;
    protected $reviewRepository;

    public function __construct(
        ProductRepository $productRepository,
        ProductCategoryRepository $productCategoryRepository,

        AttributeCategoryRepository $attributeCategoryRepository,
        AttributeRepository $attributeRepository,

        ReviewService $reviewService,
        ReviewRepository $reviewRepository,
    ){
        $this->productRepository = $productRepository;
        $this->productCategoryRepository = $productCategoryRepository;

        $this->attributeCategoryRepository = $attributeCategoryRepository;
        $this->attributeRepository = $attributeRepository;

        $this->reviewService = $reviewService;
        $this->reviewRepository = $reviewRepository;

        parent::__construct(
            
        );
    }

    public function index(string $canonical = '')
    {

        $data = $this->productRepository->getProductByCanonical(
            $canonical, $this->currentLanguageId, $this->defaultLanguageId
        );
        
        // Kiểm tra nếu không có dữ liệu thì trả về trang 404
        if (!$data) {
            abort(404, 'Không tìm thấy dữ liệu');
        }

        $productCategory = $this->productCategoryRepository->findByCondition(
            [
                ['product_categorys.id', '=', $data->product_category_id],
                ['product_categorys.publish', '=', '1']
            ],
            FALSE,
            [
                'withFallbackTranslation',
            ],
            
        );

        $breadcrumb = $this->productCategoryRepository->breadcrumb(
            $productCategory, 
            [
                'table' => 'product_categorys',
                'foreignkey' => 'product_category_id',
                'currentLanguageId' =>  $this->currentLanguageId,
                'defaultLanguageId' =>  $this->defaultLanguageId,
            ]
        );
        //dd($breadcrumb);

        //Sản phẩm liên quan
        $data->related = $this->productRepository->related($data, $this->currentLanguageId,5);

        $review = $this->configReview($data->id);
        //dd($review);

        //dd($data->toArray());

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

        ]);
        $config['js'] = array_merge($config['js'], [

        ]);

        return view('frontend.product.index',compact(
            'config',
            'system',
            'seo',

            'breadcrumb',
            'data',
            'review',
        ));
    }

    public function loadReview(Request $request)
    {
        $id = $request->input('id');
        $score = $request->input('star');
        $order = $request->input('order');
        $hasImg = $request->input('hasImg');

        // Điều kiện mặc định
        $condition = [
            ['product_id', '=', $id],
            ['publish', '=', 1],
            ['parent_id', '=', 0],
        ];

        // Lọc theo số sao
        if (!is_null($score) && $score!=0) {
            $condition[] = ['score', '=', $score];
        }

        // Lọc theo hình ảnh
        if ($hasImg == 1) {
            $condition[] = ['album', '!=', null];
        }

        // Sắp xếp kết quả
        $orderBy = [];
        if ($order == 1) {
            $orderBy[] = ['created_at', 'DESC'];
        } elseif ($order == 2) {
            $orderBy[] = ['score', 'DESC'];
        } elseif ($order == 3) {
            $orderBy[] = ['score', 'ASC'];
        }

        $reviewList = $this->reviewRepository->getReviewForProduct(
            $condition,
            ['replies'],
            $orderBy
        );
        
        //dd($reviewList);
        if ($request->ajax()) {
            $html = view('frontend.product.review.loadReview', compact(
                'reviewList'
            ))->render();

            return response(['html'=>$html]);
        }
    }

    public function configReview($id)
    {
        // reviewList khác all_review ở chỗ reviewList, 
        //lấy theo phân trang thì đếm số sao hoặc trung bình sao thì chỉ trên 1 trang được hiện thị

        // Lấy đánh giá sản phẩm
        $reviewList = $this->reviewRepository->getReviewForProduct(
            [
                ['product_id', '=', $id],
                ['publish', '=', 1],
                ['parent_id', '=', 0]
            ],
            ['replies']
        );

        $all_review =  $this->reviewRepository->getReviewForProduct(
            [
                ['product_id', '=', $id],
                ['publish', '=', 1],
                ['parent_id', '=', 0]
            ],
            [],
            [],
            TRUE
        );
        
        $imagesReivew = [];
        foreach ($all_review as $key => $val) {
            $album = json_decode($val->album,TRUE);
            if (is_array($album)) {
                foreach ($album as $image) {
                    $imagesReivew[] = [
                        'id' => $val->id,
                        'idImage' => generateUniqueId($val->id, $image), // mã hóa dạng crc32 dựa vào 2 dữ liệu
                        'name' => $val->fullname,
                        'description' => $val->description,
                        'image' => $image,
                        'score' => $val->score,
                    ];
                }
            }else{
                $imagesReivew[] = [
                    'id' => $val->id,
                    'idImage' => '', // mã hóa dạng crc32 dựa vào 2 dữ liệu
                    'name' => $val->fullname,
                    'description' => $val->description,
                    'image' => '',
                    'score' => $val->score,
                ];
            }
        }
        
        return $review = [
            'reviewList' => $reviewList,
            'totalReview' => $all_review->count(),
            'totalScore' => $all_review->count() > 0 ? number_format($all_review->sum('score') / $all_review->count(), 1) : 0,
            'score_5' => $all_review->where('score', 5)->count(),
            'score_4' => $all_review->where('score', 4)->count(),
            'score_3' => $all_review->where('score', 3)->count(),
            'score_2' => $all_review->where('score', 2)->count(),
            'score_1' => $all_review->where('score', 1)->count(),
            'imagesReivew' => $imagesReivew
        ];

    }

    public function createReview(Request $request)
    {
        $response = $this->reviewService->createAjax($request);
        return response()->json($response);
    }

    public function config()
    {
        return [
            'css' => [
                'frontend/owlcarousel/owl.carousel.min.css',
                'frontend/owlcarousel/owl.theme.default.min.css',
                'frontend/fancybox/fancybox.min.css',
                'frontend/css/product.css',
                'frontend/css/review.css',
            ],
            'js' => [
                'frontend/owlcarousel/owl.carousel.min.js',
                'frontend/fancybox/fancybox.min.js',
                'frontend/lhp-product.js',
                'frontend/lhp-cart.js',
                'frontend/lhp-review.js',
            ]
        ];
    }
}
