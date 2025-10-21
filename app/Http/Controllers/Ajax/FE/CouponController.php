<?php

namespace App\Http\Controllers\Ajax\FE;

use App\Http\Controllers\FeController;
use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;

use App\Repositories\Interfaces\CouponRepositoryInterface as CouponRepository;

class CouponController extends FeController
{
    protected $couponRepository;

    public function __construct(
        CouponRepository $couponRepository,
    ){
        $this->couponRepository = $couponRepository;
        parent::__construct(
            
        );
    }

    public function list(Request $request)
    {
        $cartTotal = $request->input('cartTotal');
        $coupons = $this->couponRepository->getCouponCheckout();

        if (session()->has('applied_coupon_codes')){
            $appliedCoupons = session()->get('applied_coupon_codes');
            $appliedCodes = collect($appliedCoupons)->pluck('code')->toArray();
        }else{
            $appliedCodes = [];
        }

        $shippingFee = 30000; // Phí vận chuyển hiện tại
        $finalCoupons = [];

        // Lặp qua tất cả các mã giảm giá có thể áp dụng
        foreach ($coupons as $item) {
            // Kiểm tra giới hạn đơn hàng tối thiểu để áp mã
            $item->not_allowed = ($item->payment_limit > 0 && $cartTotal < $item->payment_limit) ? 1 : 0;

            // Đánh dấu mã đã chọn (từ session)
            $item->is_selected = in_array($item->code, $appliedCodes) ? 1 : 0;

            $discount = 0;
            $discountShipping = 0;

            // Nếu là mã giảm cho phí vận chuyển
            if ($item->type === 'shipping') {
                // Nếu phí ship > 0 và không bị hạn chế thì tính giảm
                if ($shippingFee > 0 && !$item->not_allowed) {
                    if ($item->is_free_shipping) {
                        $discountShipping = $shippingFee;
                    } elseif ($item->discount_type === 'percent') {
                        $calculated = round($shippingFee * $item->discount / 100);
                        $discountShipping = $item->max_discount ? min($calculated, $item->max_discount) : $calculated;
                    } elseif ($item->discount_type === 'fixed') {
                        $discountShipping = $item->discount;
                    }
                }
            }

            // Nếu là mã giảm cho đơn hàng hoặc đặc biệt
            elseif (in_array($item->type, ['order', 'special']) && !$item->not_allowed) {
                if ($item->discount_type === 'percent') {
                    $calculated = round($cartTotal * $item->discount / 100);
                    $discount = $item->max_discount ? min($calculated, $item->max_discount) : $calculated;
                } elseif ($item->discount_type === 'fixed') {
                    $discount = $item->discount;
                }
            }

            // Lưu giá trị giảm đã tính vào object
            $item->calculated_discount = $discount;
            $item->calculated_discount_shipping = $discountShipping;

            // Tổng mức giảm (để so sánh & sắp xếp)
            $item->total_discount_value = $discount + $discountShipping;

            $finalCoupons[] = $item;
        }

        $typePriority = ['shipping', 'order', 'special'];

        $sortedCoupons = collect();

        foreach ($typePriority as $type) {
            $group = collect($finalCoupons)->where('type', $type);

            if ($group->isEmpty()) continue;

            // Tìm giá trị giảm cao nhất trong nhóm
            $maxDiscount = $group->max('total_discount_value');

            // Gán class highlight cho mã có giảm cao nhất trong nhóm
            $group = $group->map(function ($item) use ($maxDiscount) {
                $item->highlight = ($item->total_discount_value == $maxDiscount) ? 'highlight' : '';
                return $item;
            });

            // Sắp xếp trong nhóm theo mức giảm
            $group = $group->sortByDesc('total_discount_value')->values();

            // Gộp vào danh sách cuối
            $sortedCoupons = $sortedCoupons->merge($group);
        }

        $coupons = $sortedCoupons->values();

        //dd($coupons);

        $htmlBody = view('frontend.cart.couponModalBody', compact('coupons'))->render();
        $htmlFooter = view('frontend.cart.couponModalFooter', compact('coupons'))->render();

        return response()->json([
            'htmlBody' => $htmlBody,
            'htmlFooter' => $htmlFooter,
        ]);
    }


    public function applycoupon(Request $request)
    {
        // Nếu không có mã, vẫn xóa
        if (empty($request->input('coupon'))) {
            session()->forget('applied_coupon_codes');

            return response()->json([
                'code' => 1,
                'message' => 'Đã bỏ toàn bộ mã giảm giá.'
            ]);
        }

        $cartTotal = $request->input('cartTotal');
        $couponCodes = explode(',', $request->input('coupon'));

        $coupons = $this->couponRepository->findByCondition(
            [
                ['publish' ,'=', 1],
            ],
            TRUE,
            [],
            ['id','DESC'],
            [
                'whereIn' => $couponCodes, 'whereInField' => 'code'
            ]
        );
        //dd($coupons);

        $totalDiscount = 0;
        $totalDiscountShipping = 0;

        $errors = [];
        $appliedCoupons = [];

        $shippingFee = 30000;

        foreach ($couponCodes as $code) {
            $coupon = $coupons->firstWhere('code', $code);

            if (!$coupon) {
                $errors['coupon'] = $code;
                $errors['message'] = "Mã $code không tồn tại.";
                continue;
            }

            // Check thời gian hợp lệ
            $now = now();
            if (
                ($coupon->startDate && $now->lt($coupon->startDate)) ||
                (!$coupon->neverEndDate && $coupon->endDate && $now->gt($coupon->endDate))
            ) {
                $errors['coupon'] = $code;
                $errors['message'] = "Mã $code hết hạn hoặc chưa đến thời gian sử dụng.";
                continue;
            }

            // Check số lượng
            if ($coupon->quantity_used >= $coupon->quantity) {
                $errors['coupon'] = $code;
                $errors['message'] = "Mã $code đã hết lượt sử dụng.";
                continue;
            }

            // Check điều kiện đơn hàng
            if ($cartTotal < $coupon->payment_limit) {
                $errors['coupon'] = $code;
                $errors['message'] = "Mã $code cần đơn hàng tối thiểu " . number_format($coupon->payment_limit) . "đ.";
                continue;
            }

            // Tính giảm giá
            // Nếu là mã giảm trên phí vận chuyển

            $discountOnOrder = 0;
            $discountOnShipping = 0;

            if ($coupon->type === 'shipping') {
                // Nếu phí ship đã = 0 thì bỏ qua không xử lý
                if ($shippingFee <= 0) {
                    continue;
                }

                if ($coupon->is_free_shipping) {
                    $discountOnShipping += $shippingFee;
                } elseif ($coupon->discount_type === 'percent') {
                    $discount = round($shippingFee * $coupon->discount / 100);
                    if ($coupon->max_discount > 0) {
                        $discount = min($discount, $coupon->max_discount);
                    }
                    $discountOnShipping += $discount;
                } elseif ($coupon->discount_type === 'fixed') {
                    $discountOnShipping += $coupon->discount;
                }

            } elseif (in_array($coupon->type, ['order', 'special'])) {
                if ($coupon->discount_type === 'percent') {
                    $discount = round($cartTotal * $coupon->discount / 100);
                    if ($coupon->max_discount > 0) {
                        $discount = min($discount, $coupon->max_discount);
                    }
                    $discountOnOrder += $discount;
                } elseif ($coupon->discount_type === 'fixed') {
                    $discountOnOrder += $coupon->discount;
                }
            }


            $totalDiscount += $discountOnOrder;
            $totalDiscountShipping += $discountOnShipping;

            $appliedCoupons[] = [
                'id' => $coupon->id,
                'type' => $coupon->type,
                'code' => $coupon->code,
                'discount' => $discountOnOrder,
                'discountShipping' => $discountOnShipping,
            ];
        }

        if (!empty($errors)) {
            return response()->json([
                'code' => 2,
                'coupon' => $errors['coupon'],
                'message' => $errors['message'],
            ]);
        }

        // Bạn có thể lưu session hoặc trả lại số tiền giảm
        session(['applied_coupon_codes' => $appliedCoupons]);

        $codes = array_column(session('applied_coupon_codes'), 'code'); // Lấy danh sách code
        $codeList = implode(',', $codes); // Nối thành chuỗi

        $htmlresultCoupon = view('frontend.cart.resultCoupon', compact('appliedCoupons'))->render();
        $htmlresultCoupontt = view('frontend.cart.resultCouponTT', compact('appliedCoupons'))->render();

        return response()->json([
            'code' => 1,
            'message' => 'Áp mã thành công! Tổng giảm: ' . number_format($totalDiscount) . 'đ',

            'coupon' => $codeList,

            'discountTotal' => $totalDiscount + $totalDiscountShipping,

            'htmlresultCoupon' => $htmlresultCoupon,
            'htmlresultCoupontt' => $htmlresultCoupontt,
        ]);
    }

}