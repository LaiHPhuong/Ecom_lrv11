<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Review;
use App\Services\Interfaces\ReviewServiceInterface as ReviewService;
use App\Repositories\Interfaces\ReviewRepositoryInterface as ReviewRepository;

use App\Repositories\Interfaces\ProductRepositoryInterface as ProductRepository;

use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Requests\Review\UpdateReviewRequest;

use App\Classes\Nestedsetbie;

class ReviewController extends Controller
{
    protected $reviewService;
    protected $reviewRepository;

    protected $productRepository;

    public function __construct(
        ReviewService $reviewService,
        ReviewRepository $reviewRepository,

        ProductRepository $productRepository,
    )
    {
        $this->reviewService = $reviewService;
        $this->reviewRepository = $reviewRepository;

        $this->productRepository = $productRepository;

        // gọi các hàm set trong FeController
        parent::__construct(
            
        );
    }


    public function index(Request $request)
    {   
        //$this->authorize('modules','review.index');

        $data = $this->reviewService->paginate($request, $this->currentLanguageId);
        //dd($data);

        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['review']['index'];
        $template = 'backend.review.index';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function create()
    {
        //$this->authorize('modules','review.create');

        $product = $this->productRepository->allPublish(['M_translations']);
        $review = $this->reviewRepository->findByCondition(
            [
                ['parent_id' ,'=', '0'],
            ],
            TRUE,
            [
                'parent',
                'M_products' => fn($q) => $q->withFallbackTranslation(),
            ]
        );

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [

        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);

        $config['seo'] = config('define.backend_messages')['review']['create'];
        $template = 'backend.review.create';
        return view('backend.home.layout', compact(
            'template',
            'config',

            'product',
            'review',
        ));
    }

    public function store(StoreReviewRequest $request)
    {
        //$this->authorize('modules','review.create');
        
        if ($this->reviewService->create($request, $this->currentLanguageId)) {
            toastr()->success('Thêm mới thành công.');
            return redirect()->route('review.index');
        } else {
            toastr()->error('Thêm mới không thành công.');
            return redirect()->route('review.create');
        }
    }

    public function edit($id)
    {
        //$this->authorize('modules','review.edit');
        $data = $this->reviewRepository->findById($id);
        $review = $this->reviewRepository->findByCondition(
            [
                ['product_id' ,'=', $data->product_id],
                ['parent_id' ,'=', '0'],
            ],
            TRUE,
            [
                'parent',
                'M_products' => fn($q) => $q->withFallbackTranslation(),
            ]
        );

        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            
        ]);
        $config['js'] = array_merge($config['js'], [
            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
        ]);
        
        $config['seo'] =  config('define.backend_messages')['review']['edit'];
        $template = 'backend.review.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
            'review',
        ));
    }

    public function update($id, UpdateReviewRequest $request)
    {
        //$this->authorize('modules','review.edit');
        
        if ($this->reviewService->update($id, $request, $this->currentLanguageId)) {
            toastr()->success('Cập nhật thành công.');
            return redirect()->route('review.index');
        } else {
            toastr()->error('Cập nhật không thành công.');
            return redirect()->route('review.edit', $id);
        }
    }

    public function destroy($id)
    {
        //$this->authorize('modules','review.del');
        
        if ($this->reviewService->delete($id)) {
            toastr()->success('Xóa thành công.');
            return redirect()->route('review.index');
        }else{
            toastr()->error('Xóa không thành công.');
            return redirect()->route('review.index');
        }
    }

    public function options(Request $request)
    {
        $productId = $request->input('productId');

        $reviews = $this->reviewRepository->findByCondition(
            [
                ['product_id' ,'=', $productId],
                ['parent_id' ,'=', '0'],
            ],
            TRUE,
            [
                'parent',
                'M_products' => fn($q) => $q->withFallbackTranslation(),
            ]
        );

        $options = $this->buildOptions($reviews);

        //dd($options);

        return response()->json($options);
    }

    private function buildOptions($reviews, $prefix = '')
    {
        $result = [];
        foreach ($reviews as $review) {
            $result[] = [
                'id' => $review->id,
                'text' => $prefix . $review->fullname,
            ];
            if ($review->parent->count()) {
                $result = array_merge($result, $this->buildOptions($review->parent, $prefix . '--- '));
            }
        }
        return $result;
    }

    private function config_CSS_JS()
    {
        return [
            'css' => [
                'build/libs/switchery/switchery.css',
            ],
            'js' => [
                'build/libs/switchery/switchery.js',

                'backend/lhp-review.js',
            ],
            
        ];
    }
}