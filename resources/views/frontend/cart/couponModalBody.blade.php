@if (!empty($coupons))
    <p>Ưu đãi của bạn</p>

    @foreach ($coupons as $key => $item)
        @php
            $type = $item->type;
            switch ($type) {
                case 'order':
                    $type = 'Đơn hàng';
                    break;
                case 'shipping':
                    $type = 'Phí vận chuyển';
                    break;
                case 'special':
                    //$type = 'Đặc biệt';
                    $type = 'Đơn hàng';
                    break;
            }
        @endphp

        <div class="applyCoupon itemCoupon {{ $item->not_allowed == 1 ? 'notAllowed' : '' }} {{ $item->is_selected == 1 ? 'selected' : '' }} {{ $item->highlight }}"
            id="{{ $item->code }}" data-type="{{ $item->type }}">
            <div class="_grid">
                <div class="img_itemCoupon">
                    <img src="{{ asset('frontend/img/coupon_bg.svg') }}">
                    <div class="_icon">
                        <img src="{{ asset('frontend/img/coupon_icon.svg') }}">
                        <p>
                            @if ($item->type == 'order')
                                Đơn hàng
                            @elseif ($item->type == 'shipping')
                                Phí vận chuyển
                            @elseif ($item->type == 'special')
                                Đặc biệt
                            @endif
                        </p>
                        <p>
                            Giảm: {{ convert_price($item->total_discount_value, true) }}đ
                        </p>
                    </div>
                </div>
                <div class="right_itemCoupon">
                    <div class="_flexcol">
                        <div class="info_itemCoupon">
                            <strong>
                                {{ $item->name }}
                            </strong>
                            <p>
                                @if ($item->payment_limit != 0)
                                    Đơn tối thiểu: {{ convert_price($item->payment_limit, true) }}đ
                                @elseif ($item->payment_limit == 0)
                                    Áp dụng mọi đơn hàng
                                @endif
                            </p>
                            <p>
                                HSD: {{ $item->neverEndDate == 'accept' ? 'không hết hạn' : $item->endDate }}
                            </p>
                        </div>
                        <div class="code_itemCoupon">
                            Mã: {{ $item->code }} <span class="readmoreCoupon">Chi tiết</span>
                        </div>
                    </div>

                    <div class="_icon">
                        <img src="{{ asset('frontend/img/coupon_plus.svg') }}"
                            class="nonechecked {{ $item->is_selected == 1 ? ' d-none' : '' }}">
                        <img src="{{ asset('frontend/img/coupon_checked.svg') }}"
                            class="checked {{ $item->is_selected == 1 ? '' : ' d-none' }}">
                    </div>
                </div>
            </div>

            <div class="detail_itemCoupon">
                <div class="_code">
                    <div class="th__detail_itemCoupon">Mã giảm giá</div>
                    <div class="copy__code">
                        <p>
                            {{ $item->code }}
                        </p>
                        <button>
                            <img src="{{ asset('frontend/img/coupon_coppy.svg') }}">
                        </button>
                    </div>
                </div>

                <div class="_flex2col">
                    <div class="th__detail_itemCoupon">Giá trị giảm</div>
                    <div class="div2">

                        @if ($item->is_free_shipping == 1)
                            <span style="color: #f06548;">
                                Miễn phí vận chuyển
                            </span>
                        @else
                            {{ convert_price($item->discount, true) }}{{ $item->discount_type == 'fixed' ? 'đ' : '%' }}
                            -
                            {{ $type }}

                            <br>
                            @if ($item->discount_type == 'percent')
                                Giảm tối đa: {{ convert_price($item->max_discount, true) }}đ
                            @endif
                        @endif

                    </div>
                </div>

                <div class="_applyperiod">
                    <div class="th__detail_itemCoupon">Thời gian áp dụng</div>
                    <div class="div2">
                        {{ $item->startDate }} -
                        {{ $item->neverEndDate == 'accept' ? 'không hết hạn' : $item->endDate }}
                    </div>
                </div>

                <div class="_detail">
                    <div class="th__detail_itemCoupon">Chi tiết</div>
                    <div class="div2">
                        {{ $item->description }}
                    </div>
                </div>

            </div>
        </div>
    @endforeach
@endif
