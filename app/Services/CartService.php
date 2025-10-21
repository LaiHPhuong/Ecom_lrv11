<?php

namespace App\Services;

use App\Services\Interfaces\CartServiceInterface;

use App\Repositories\Interfaces\ProductRepositoryInterface as ProductRepository;
use App\Repositories\Interfaces\ProductVariantRepositoryInterface as ProductVariantRepository;

use App\Repositories\Interfaces\AttributeRepositoryInterface as AttributeRepository;

use App\Repositories\Interfaces\CouponRepositoryInterface as CouponRepository;

use App\Repositories\Interfaces\OrderRepositoryInterface as OrderRepository;

// sử dụng thư viện DB để lấy dữ liệu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// Password
use Illuminate\Support\Facades\Hash;

//sử dụng thư viện Carbon để format ngày tháng năm, fix timezone trong AppServiceProvider.php
use Illuminate\Support\Carbon;

//gọi thông tin tài khoản
use Illuminate\Support\Facades\Auth;

use App\Services\BaseService;

// sử dụng thư viện Cart : composer require anayarojo/shoppingcart
use Gloudemans\Shoppingcart\Facades\Cart;

// gửi mail
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderMail;

/**
 * Class CartService
 * @package App\Services
 */
class CartService extends BaseService implements CartServiceInterface
{
    protected $productRepository;
    protected $productVariantRepository;

    protected $couponRepository;

    protected $attributeRepository;

    protected $orderRepository;

    public function __construct(
        ProductRepository $productRepository,
        ProductVariantRepository $productVariantRepository,

        AttributeRepository $attributeRepository,
        
        CouponRepository $couponRepository,
        
        OrderRepository $orderRepository, 
    ){
        $this->productRepository = $productRepository;
        $this->productVariantRepository = $productVariantRepository;

        $this->couponRepository = $couponRepository;
        $this->attributeRepository = $attributeRepository;

        $this->orderRepository = $orderRepository;
    }

    // Thêm
    public function create($request, $currentLanguageId, $defaultLanguageId)
    {
        DB::beginTransaction();
        try {
            $payload = $request->input();
            // Tìm sản phẩm dựa vào request từ ajax
            $product = $this->productRepository->getProductWithFallbackById(
                $payload['id'], $currentLanguageId, $defaultLanguageId
            );
            //dd($product->toArray());

            $data = [
                'id' => $product->id,
                'name' => $product->name,
                'qty' => $payload['quantity'],
                'weight' => 0,
            ];
            if(isset($payload['attribute_id']) && count($payload['attribute_id'])){

                $attributeId = implode(',', $payload['attribute_id']);
                $variant = $this->productVariantRepository->findVariant($attributeId, $product->id, TRUE);
                //dd($variant);

                $data['id'] =  $product->id.'_'.$variant->uuid;
                $data['options'] = [
                    'name' => $variant->name,
                    'attribute' => $payload['attribute_id'],
                    'attr_canonical' => $payload['attribute_canonical'],
                    'canonical' => $product->canonical,

                    'image' => '',
                    'price_old' => '',
                ];
                if($variant->sale_price > 0 && $variant->sale_price < $variant->price){
                    $price_cart = $variant->sale_price;
                }else{
                    $price_cart = $variant->price;
                } 
                $data['price'] = $price_cart;

            }else{
                $data['options'] = [
                    'canonical' => $product->canonical,
                    'image' => '',
                    'price_old' => '',
                ];

                if($product->sale_price > 0 && $product->sale_price < $product->price){
                    $price_cart = $product->sale_price;
                }else{
                    $price_cart = $product->price;
                }
                $data['price'] = $price_cart;
            }
            
            Cart::instance('shopping')->add($data);

            return true;
        } catch (\Exception $e) {
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    // Cập nhật
    public function update($request)
    {
        try{
            $payload = $request->input();
            Cart::instance('shopping')->update($payload['rowId'], $payload['qty']);

            // gọi lại hàm tính tổng
            $cartCaculate = $this->reCaculateCart();
            // nếu có discount thì tính lại, chức năng chờ
            //$cartCaculate['cartTotal'] = $cartCaculate['cartTotal'] - $cartPromotion['discount'];

            $cartItem = Cart::instance('shopping')->get($payload['rowId']);
            $cartCaculate['cartItemSubTotal'] = $cartItem->qty * $cartItem->price;

            return $cartCaculate;
        }catch(\Exception $e ){
            echo $e->getMessage().$e->getCode();die();
            return false;
        }
    }

    // Xóa
    public function delete($request)
    {
        try{
            $payload = $request->input();
            Cart::instance('shopping')->remove($payload['rowId']);
            // gọi lại hàm tính tổng
            $cartCaculate = $this->reCaculateCart();

            return $cartCaculate;
        }catch(\Exception $e ){
            echo $e->getMessage().$e->getCode();die();
            return false;
        }
    }

    // dựa vào Cart => xác định sản phẩm thường hay biến thể => thêm option cần thiết (image/price_old)
    public function remakeCart($carts)
    {
        $cartId = $carts->pluck('id')->all(); // lấy id trong mảng carts
        $temp = []; // khởi tạo 1 mảng tạm để kiểm tra bình thường và sp biến thể
        $objects = []; // khởi tạo 1 mảng rỗng để lưu item thông tin sp
        if(count($cartId)){

            // lướt qua mảng để kiểm tra đâu là sp bình thường và sp biến thể
            foreach($cartId as $key => $val){
                $extract = explode('_', $val);
                if(count($extract) > 1){
                    $temp['variant'][] = $extract[1];
                }else{
                    $temp['product'][] = $extract[0];
                }
            }

            if(isset($temp['variant'])){
                $objects['variants'] = $this->productVariantRepository->findByCondition(
                    [
                        
                    ],
                    TRUE,
                    [
                        'M_products' => fn($q) => $q->withFallbackTranslation()
                    ],
                    ['id','DESC'],
                    ['whereIn' => $temp['variant'], 'whereInField' => 'uuid']
                )->keyBy('uuid');

                // set lại tên attribute theo ngôn ngữ
                $codes = $objects['variants']->pluck('code') // ["1,20", "20", "2,5,22"]
                ->flatMap(function ($code) {
                    return explode(',', $code); // ["1","20","20","2","5","22"]
                })
                ->unique()
                ->toArray();
                $objects['variants']['attribute'] = $this->attributeRepository ->findByCondition(
                    [
                        ['publish', '=', '1']
                    ],
                    TRUE,
                    [
                        'withFallbackTranslation',
                    ],
                    ['attributes.id','DESC'],
                    ['whereIn' => $codes, 'whereInField' => 'attributes.id']
                )->keyBy('id');
            }
            //dd($objects['variants']['attribute']->toArray());

            if(isset($temp['product'])){
                $objects['products'] = $this->productRepository->findByCondition(
                    [
                        ['publish', '=', '1']
                    ],
                    TRUE,
                    [
                        'withFallbackTranslation',
                    ],
                    ['products.id','DESC'],
                    ['whereIn' => $temp['product'], 'whereInField' => 'products.id']
                )->keyBy('id');
            }
            //dd($objects['products']->toArray());

            foreach($carts as $keyCart => $cart){
                $explode = explode('_', $cart->id);
                $objectId = $explode[1] ?? $explode[0];
                if (isset($objects['variants'][$objectId])) {
                    $variantImage = explode(',' ,$objects['variants'][$objectId]->album)[0] ?? null;

                    $cart->name = $objects['variants'][$objectId]->M_products->name;

                    $codes = explode(',', $objects['variants'][$objectId]->code); // ["1", "20"]

                    // lấy lại attribute theo đúng thứ tự trong $codes
                    $names = collect($codes)
                        ->map(function ($id) use ($objects) {
                            return optional($objects['variants']['attribute']->get($id))->name;
                        })
                        ->filter()
                        ->implode(', ');

                    $cart->options = $cart->options->merge([
                        'name'      => $names,
                        'image'     => $variantImage,
                        'price_old' => $objects['variants'][$objectId]->price,
                    ]);
                }elseif (isset($objects['products'][$objectId])) {
                    $cart->name = $objects['products'][$objectId]->name;

                    $cart->options = $cart->options->merge([
                        'image'     => $objects['products'][$objectId]->image,
                        'price_old' => $objects['products'][$objectId]->price,
                    ]);
                }
            }

            
        }
        //dd($carts);

        //dd($carts->toArray());
        return $carts;
    }

    public function reCaculateCart()
    {
        $carts = Cart::instance('shopping')->content();
        $total = 0;
        $totalItems = 0;
        foreach($carts as $cart){
            $total = $total + ($cart->price * $cart->qty);
            $totalItems = $totalItems + $cart->qty;
        }
        return [
            'cartTotal' => $total,
            'cartTotalItems' => $totalItems,
        ];
    }

    public function order($request, $system)
    {
        DB::beginTransaction();
        try{
            $payload = $request->except([
                '_token', 
                'create', 
                'input_coupon', 
                'input_cartTotal', 
                'input_selectedCoupon', 
                'input_Total', 
                'input_shippingFee', 
                'input_discountTotal'
            ]);
            
            $payload['code'] = time();

            $payload['coupon'] = session()->get('applied_coupon_codes', []);
            $payload['discount_total'] = $request->input('input_discountTotal') ?? 0;

            $payload['shipping'] = $request->input('input_shippingFee');

            $payload['cart'] = $this->reCaculateCart();

            $payload['status'] = 'processing';
            
            $payload['customer_id'] = NULL;

            //dd($payload);

            $order = $this->orderRepository->create($payload);
            
            // sau khi thêm mới => thêm vào bảng orders_product
            if($order->id > 0){
                $this->createOrderProduct($order);
                    
                //gửi mail
                //$this->sendMail($order, $system);

                //Xóa giỏ hàng
                Cart::instance('shopping')->destroy();

                //Xóa coupon
                if (session()->has('applied_coupon_codes')) {
                    //cập nhật số đã sử dụng
                    $coupons = session()->get('applied_coupon_codes');

                    foreach ($coupons as $couponData) {
                        $coupon_id = $couponData['id'];
                        $coupon = $this->couponRepository->findById($coupon_id);

                        if ($coupon) {
                            $updateData = [
                                'quantity_used' => $coupon->quantity_used + 1
                            ];
                            $this->couponRepository->update($coupon_id, $updateData);
                        }
                    }

                    // Xóa session sau khi cập nhật
                    session()->forget('applied_coupon_codes');
                }
            }
            

            DB::commit();
            return [
                'order' => $order,
                'flag' => TRUE,
            ];
        }catch(\Exception $e ){
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();die();
            return [
                'order' => null,
                'flag' => false,
            ];
        }

    }

    private function createOrderProduct($order){
        $carts = Cart::instance('shopping')->content();
        $carts = $this->remakeCart($carts);
        $temp = [];
        if(!is_null($carts)){
            foreach($carts as $key => $val){
                $extract = explode('_', $val->id);

                // Tìm tên sản phẩm mặc định vi
                $product = $this->productRepository->getProductByIdDefaultLanguage($extract[0]);

                $temp[] = [
                    'product_id' => $extract[0],
                    'uuid' => ($extract[1]) ?? null,
                    'quantity' => $val->qty,
                    'price_old' => $val->price_old,
                    'price' => $val->price,
                    'option' => json_encode($val->options),

                    'name_default' => $product->name,
                    'name_locale' => $val->name,
                    'locale' => config('app.locale'),
                ];
            }
        }

        $order->M_products()->sync($temp);
    }

    private function sendMail($order, $sytem){
        $to = $order->email;
        $cc = $sytem['contact_email'];
        $carts = Cart::instance('shopping')->content();
        $carts = $this->remakeCart($carts);
        $cartCaculate = $this->reCaculateCart();
        $data = [
            'order' => $order, 
            'carts' => $carts, 
            'cartCaculate' => $cartCaculate, 
        ];
        //dd($data);
        
        try {
            //Mail::to($to)->cc($cc)->send(new OrderMail($data));
        } catch (\Exception $e) {
            // Xử lý lỗi nếu cần hoặc chỉ cần bỏ qua
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }

    }

}