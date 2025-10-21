@if (!empty($appliedCoupons))
    <p>Giảm giá đơn hàng</p>
    @foreach ($appliedCoupons as $key => $item)
        <div class="gridtotal">
            <div>
                <div
                    style="background: #ececec;display:grid;grid-template-columns: 30px 1fr;align-items: center;border-radius: 5px;overflow: hidden;">
                    <div style="height: 100%;text-align: center;">
                        <img src="{{ asset('frontend/img/coupon_result_tt.svg') }}">
                    </div>
                    <div style="margin: 5px 0;padding: 0px 5px;font-size: 12px;text-align: center;color: #0d0d0d87;">
                        {{ $item['code'] }}
                    </div>
                </div>
            </div>
            <div>
                <span style="color: #0d0d0d87;">
                    @if ($item['type'] == 'shipping')
                        -{{ convert_price($item['discountShipping'], true) }}đ
                    @else
                        -{{ convert_price($item['discount'], true) }}đ
                    @endif
                </span>
            </div>
        </div>
    @endforeach
@endif
