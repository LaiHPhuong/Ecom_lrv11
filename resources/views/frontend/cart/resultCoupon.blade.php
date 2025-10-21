@if (!empty($appliedCoupons))
    @foreach ($appliedCoupons as $key => $item)
        <div class="code_resultCoupon">
            <div class="div1_crC">
                <img src="{{ asset('frontend/img/coupon_result.svg') }}">
            </div>
            <div class="div2_crC">
                {{ $item['code'] }}
            </div>
            <div class="div3_crC removeCoupon" data-id="{{ $item['id'] }}" data-code="{{ $item['code'] }}"
                data-discount="{{ $item['discount'] }}">
                <img src="{{ asset('frontend/img/coupon_delresult.svg') }}">
            </div>
        </div>
    @endforeach
@endif
