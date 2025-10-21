<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FEController;
use Illuminate\Http\Request;

use App\Repositories\Interfaces\ProvinceRepositoryInterface  as ProvinceRepository;
use App\Services\Interfaces\CartServiceInterface as CartService;

use App\Repositories\Interfaces\OrderRepositoryInterface  as OrderRepository;
use Gloudemans\Shoppingcart\Facades\Cart;

use App\Http\Requests\Cart\StoreCartRequest;

// Thanh Toán Online
//use App\Classes\Vnpay;
//use App\Classes\Momo;
//use App\Classes\Paypal;

class CartController extends FEController
{
    protected $provinceRepository;
    protected $cartService;

    protected $orderRepository;

    protected $vnpay;
    protected $momo;
    protected $paypal;

    public function __construct(
        ProvinceRepository $provinceRepository,
        CartService $cartService,
        
        OrderRepository $orderRepository,

        // Vnpay $vnpay,
        // Momo $momo,
        // Paypal $paypal,
    )
    {
        $this->provinceRepository = $provinceRepository;
        $this->cartService = $cartService;

        $this->orderRepository = $orderRepository;

        // $this->vnpay = $vnpay;
        // $this->momo = $momo;
        // $this->paypal = $paypal;

        // kế thừa FEController
        parent::__construct(
            
        );
    }

    public function index()
    {   
        $provinces = $this->provinceRepository->all();
        $carts = Cart::instance('shopping')->content();
        $carts = $this->cartService->remakeCart($carts);
        $cartCaculate = $this->cartService->reCaculateCart();

        //dd(session()->get('applied_coupon_codes'))
        //session()->forget('applied_coupon_codes');

        //Cart::instance('shopping')->destroy();

        //dd($carts);
        //dd($carts->toArray());

        $seo = [
            'meta_title' => 'Trang thanh toán đơn hàng',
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

        ]);
        $config['js'] = array_merge($config['js'], [
            //'frontend/lhp-blockdevtool.js'
        ]);
        
        return view('frontend.cart.index',compact(
            'config',
            'system',
            'seo',
            
            'provinces',
            'carts',
            'cartCaculate'
        ));
    }

    public function store(StoreCartRequest $request){
        $system = $this->system;
        $order = $this->cartService->order($request, $system);
        if($order['flag']){
            if($order['order']->method !== 'method_cod'){
                $response = $this->paymentMethod($order);
                if($response['errorCode'] == 0){
                    return redirect()->away($response['url']);
                }
            }
            return redirect()->route('cart.success', ['code' => $order['order']->code])->with('success','Đặt hàng thành công');
        }else{
            return redirect()->route('fe_cart.index')->with('error','Đặt hàng không thành công. Hãy thử lại');
        }
        
    }
    public function success($code){
        $order = $this->orderRepository->findByCondition([
            ['code', '=', $code],
        ], false, ['M_products']);
        
        
        $seo = [
            'meta_title' => 'Thanh toán đơn hàng thành công',
            'meta_keyword' => '',
            'meta_description' => '',
            'meta_image' => '',
            'canonical' => write_url('cart/success/'.$code),
        ];
        
        //thông tin chung
        $system = $this->system;
        // thêm css js vào site
        $config = $this->config();
        
        return view('frontend.cart.success',compact(
            'config',
            'system',
            'seo',
            
            'order',
        ));
    }

    public function paymentMethod($order){
        $classMethod = str_replace("method_", "", $order['order']->method);
        $response = $this->{$classMethod}->payment($order['order']);
        return $response;
    }


    public function config(){
        return [
            'css' => [
                'build/libs/select2/select2.min.css',
                'frontend/css/cart.css',
            ],
            'js' => [
                'build/libs/select2/select2.full.min.js',
                'backend/lhp-location.js',
                'frontend/lhp-cart.js',
            ]
        ];
    }


    
}