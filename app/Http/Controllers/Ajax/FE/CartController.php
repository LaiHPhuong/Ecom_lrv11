<?php

namespace App\Http\Controllers\Ajax\FE;

use App\Http\Controllers\FeController;
use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;

use App\Services\Interfaces\CartServiceInterface as CartService;


class CartController extends FeController
{
    protected $cartService;


    public function __construct(
        CartService $cartService,
    ){
        $this->cartService = $cartService;

        parent::__construct(
            
        );
    }

    public function create(Request $request){
        $flag = $this->cartService->create(
            $request, $this->currentLanguageId, $this->defaultLanguageId
        );

        $carts = Cart::instance('shopping')->content();
        $carts = $this->cartService->remakeCart($carts);
        $cartCaculate = $this->cartService->reCaculateCart();

        // Nếu có thêm giỏ hàng => xóa coupon
        session()->forget('applied_coupon_codes');

        // render lại html box mã khuyến mãi và thanh toán cuối
        $resultUpdateCart = view('frontend.cart.resultUpdateCart', compact(
            'carts',
            'cartCaculate',
        ))->render();

        return response()->json([
            'cart' => $cartCaculate,
            'messages' => 'Thêm sản phẩm vào giỏ hàng thành công',
            'resultUpdateCart' => $resultUpdateCart,
            'code' => ($flag) ? 10 : 11,
        ]); 
    }

    public function update(Request $request){
        $response = $this->cartService->update($request);

        $carts = Cart::instance('shopping')->content();
        $carts = $this->cartService->remakeCart($carts);
        $cartCaculate = $this->cartService->reCaculateCart();

        // Nếu có điều chỉnh đơn hàng: như tăng giảm số lượng => xóa coupon
        session()->forget('applied_coupon_codes');

        // render lại html box mã khuyến mãi và thanh toán cuối
        $resultUpdateCart = view('frontend.cart.resultUpdateCart', compact(
            'carts',
            'cartCaculate',
        ))->render();

        return response()->json([
            'response' => $response, 
            'messages' => 'Cập nhật số lượng thành công',
            'resultUpdateCart' => $resultUpdateCart,
            'code' => (!$response) ? 11 : 10,
        ]); 
    }

    public function delete(Request $request){
        $response = $this->cartService->delete($request);

        $carts = Cart::instance('shopping')->content();
        
        if(count($carts) && !is_null($carts)){
            $carts = $this->cartService->remakeCart($carts);
            $cartCaculate = $this->cartService->reCaculateCart();

            // render lại html box mã khuyến mãi và thanh toán cuối
            $resultUpdateCart = view('frontend.cart.resultUpdateCart', compact(
                'carts',
                'cartCaculate',
            ))->render();
        }else{
            $carts = [];
            $cartCaculate= [
                'cartTotal' => 0,
                'cartTotalItems' => 0,
            ];

            $resultUpdateCart = view('frontend.cart.resultUpdateCart', compact(
                'carts',
                'cartCaculate',
            ))->render();
        }
        
        // Nếu có thêm giỏ hàng => xóa coupon
        session()->forget('applied_coupon_codes');

        return response()->json([
            'response' => $response, 
            'messages' => 'Xóa sản phẩm khỏi giỏ hàng thành công',
            'resultUpdateCart' => $resultUpdateCart,
            'code' => (!$response) ? 11 : 10,
        ]);
    }

}