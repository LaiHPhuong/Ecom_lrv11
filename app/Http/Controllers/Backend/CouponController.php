<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//LHP controller
use App\Model\Coupon;
use App\Services\Interfaces\CouponServiceInterface as CouponService;
use App\Repositories\Interfaces\CouponRepositoryInterface as CouponRepository;

use App\Http\Requests\Coupon\StoreCouponRequest;
use App\Http\Requests\Coupon\UpdateCouponRequest;

class CouponController extends Controller
{
    protected $couponService;
    protected $couponRepository;
    
    protected $language;

    public function __construct(
        CouponService $couponService,
        CouponRepository $couponRepository,

    )
    {
        $this->couponService = $couponService;
        $this->couponRepository = $couponRepository;
   
    }

    public function index(Request $request)
    {   

        $data = $this->couponService->paginate($request);

        //$users = User::paginate(10);
        $config =  $this->config_CSS_JS();
        $config['seo'] = config('define.backend_messages')['coupon']['index'];
        $template = 'backend.coupon.index';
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
            'build/libs/datetimepicker-master/jquery.datetimepicker.min.css',
        ]);
        $config['js'] = array_merge($config['js'], [
            'build/libs/datetimepicker-master/jquery.datetimepicker.full.js',

            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
            'backend/lhp-coupon.js',
        ]);

        $config['seo'] = config('define.backend_messages')['coupon']['create'];
        $template = 'backend.coupon.create';
        return view('backend.home.layout', compact(
            'template',
            'config',
        ));
    }

    public function store(StoreCouponRequest $request)
    {
        //dd($request->input());
        if ($this->couponService->create($request)) {
            return redirect()->route('coupon.index')->with('success', 'Thêm mới thành công.');
        } else {
            return redirect()->route('coupon.create')->with('error', 'Thêm mới không thành công.');
        }
    }

    public function edit($id)
    {
        $data = $this->couponRepository->findById($id);
        
        //dd($data);
        
        $config =  $this->config_CSS_JS();
        // Thêm nhiều CSS và JS mới
        $config['css'] = array_merge($config['css'], [
            'build/libs/datetimepicker-master/jquery.datetimepicker.min.css',
        ]);
        $config['js'] = array_merge($config['js'], [
            'build/libs/datetimepicker-master/jquery.datetimepicker.full.js',

            'backend/ck/ckeditor/ckeditor.js',
            'backend/ck/ckfinder/ckfinder.js',
            'backend/lhp-coupon.js',
        ]);

        $config['seo'] = config('define.backend_messages')['coupon']['edit'];
        $template = 'backend.coupon.edit';
        return view('backend.home.layout', compact(
            'template',
            'config',
            'data',
        ));
    }

    public function update($id, UpdateCouponRequest $request)
    {   
        if ($this->couponService->update($id, $request)) {
            return redirect()->route('coupon.index')->with('success', 'Cập nhật thành công.');
        } else {
            return redirect()->route('coupon.edit', $id)->with('error', 'Cập nhật không thành công.');
        }
    }

    public function destroy($id)
    {
        $this->authorize('modules','coupon.del');
        
        if ($this->couponService->delete($id)) {
            return redirect()->route('coupon.index')->with('success', 'Xóa thành công.');
        }else{
            return redirect()->route('coupon.index')->with('error', 'Xóa không thành công.');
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