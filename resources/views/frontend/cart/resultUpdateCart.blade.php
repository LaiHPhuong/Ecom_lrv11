@php
    // render HTML / Cart / Session
@endphp

<div class="wrapper_thanhtoan mb-4">
    <div class="th_wrpthanhtoan">
        Giỏ hàng
    </div>

    <div class="bd_wrpthanhtoan">
        @if (count($carts) && !is_null($carts))
            <ul class="listingCart">
                @foreach ($carts as $keyCart => $cart)
                    <li class="item_listingCart">
                        <div class="__imgLC">

                            @php
                                $canonical = $cart->options['canonical'];
                                $attribute = $cart->options['attribute'] ?? [];
                                $attr_canonical = $cart->options['attr_canonical'] ?? [];
                                $attributeParam = !empty($attr_canonical)
                                    ? '?attribute=' . implode(',', $attr_canonical)
                                    : '';
                                $canonical = write_url($canonical, 'Product', true) . $attributeParam;

                                $image = $cart->options['image'];
                                $price_old = $cart->options['price_old'];
                            @endphp

                            <a href="{{ $canonical }}" target="_blank">
                                <img src="{{ $image }}" class="">

                                <span class="cartitem_number">
                                    {{ $cart->qty }}
                                </span>
                            </a>

                            <div class="__delLC removeCartItem" data-row-id="{{ $cart->rowId }}">
                                <span class="__iconLC"></span>
                                Xóa
                            </div>
                        </div>

                        <div class="__infoLC">
                            <div class="name__infoLC">
                                <a href="{{ $canonical }}" target="_blank">
                                    <h3>
                                        {{ $cart->name }}
                                    </h3>

                                    @if (!empty($cart->options['name']))
                                        <div>
                                            {{ $cart->options['name'] }}
                                        </div>
                                    @endif
                                </a>
                            </div>

                            <div class="price__infoLC">
                                @if ($price_old > $cart->price && $price_old != $cart->price)
                                    <div class="price_old">
                                        {{ convert_price($price_old, true) }}đ
                                    </div>
                                @endif

                                <div class="price">
                                    {{ convert_price($cart->price, true) }}đ
                                </div>

                                <div class="quantity">
                                    <div class="quantity_LC">
                                        <button type="button" class="btn-qty minus">-</button>
                                        <input type="text" class="input-qty" value="{{ $cart->qty }}">
                                        <button type="button" class="btn-qty plus">+</button>
                                        <input type="hidden" class="rowId" value="{{ $cart->rowId }}">
                                    </div>
                                </div>

                            </div>

                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

@php
    $shippingFee = 30000;
    $discountTotal = 0;
@endphp

<div class="wrapper_thanhtoan mb-4">
    <div class="th_wrpthanhtoan">
        Mã giảm giá
    </div>

    <div class="bd_wrpthanhtoan">
        <div class="selectCoupon" data-bs-toggle="modal" data-bs-target="#openCoupon">
            <div class="text_selectCoupon">
                <i class="fa fa-ticket"></i>
                Chọn mã
            </div>

            <div class="review_selectCoupon">
                <p>
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <g clip-path="url(#clip0_15389_36820)">
                            <path
                                d="M11.0835 5.25065L11.8127 3.64648L13.4168 2.91732L11.8127 2.18815L11.0835 0.583984L10.3543 2.18815L8.75016 2.91732L10.3543 3.64648L11.0835 5.25065Z"
                                fill="#075783"></path>
                            <path
                                d="M11.0835 8.75065L10.3543 10.3548L8.75016 11.084L10.3543 11.8132L11.0835 13.4173L11.8127 11.8132L13.4168 11.084L11.8127 10.3548L11.0835 8.75065Z"
                                fill="#075783"></path>
                            <path
                                d="M6.7085 5.54232L5.25016 2.33398L3.79183 5.54232L0.583496 7.00065L3.79183 8.45898L5.25016 11.6673L6.7085 8.45898L9.91683 7.00065L6.7085 5.54232ZM5.82766 7.57815L5.25016 8.84982L4.67266 7.57815L3.401 7.00065L4.67266 6.42315L5.25016 5.15148L5.82766 6.42315L7.09933 7.00065L5.82766 7.57815Z"
                                fill="#075783"></path>
                        </g>
                        <defs>
                            <clipPath id="clip0_15389_36820">
                                <rect width="14" height="14" fill="white"></rect>
                            </clipPath>
                        </defs>
                    </svg>
                    <span>Giảm giá 30,000₫</span>
                </p>
                <i class="fa fa-chevron-right"></i>
            </div>
        </div>

        <div class="inputCoupon">
            <input type="text" class="form-control input_coupon" name="input_coupon" value=""
                placeholder="Nhập mã giảm giá/ Phiếu mua hàng" maxlength="20">

            <button type="button" disabled="disabled" class="btn_coupon addCouponInput disabled">
                Áp dụng
                <span class="spinner-border spinner-border-sm ms-1 d-none " role="status" aria-hidden="true"></span>
            </button>
        </div>

        <div class="resultCoupon">

        </div>

    </div>
</div>

<div class="wrapper_thanhtoan mb-4">
    <div class="th_wrpthanhtoan">
        Tóm tắt đơn hàng
    </div>

    <div class="total_wrpthanhtoan tomtatdonhang">

        <div class="gridtotal">
            <strong>
                Tổng tiền hàng
            </strong>
            <strong class="finaltotal_price">
                {{ convert_price($cartCaculate['cartTotal'], true) }}đ
            </strong>
        </div>

        <div class="gridtotal">
            <span>
                Phí giao hàng
            </span>
            <span class="text_shipping">
                30.000đ
            </span>
        </div>

        <div class="coupon_tomtatdonhang">

        </div>


        <div class="gridtotal">
            <strong>
                Tổng thanh toán
            </strong>
            <strong class="finaltotal">
                {{ count($carts) && !is_null($carts) ? convert_price($cartCaculate['cartTotal'] + $shippingFee - $discountTotal, true) : 0 }}đ
            </strong>
        </div>

        {{-- ================================ --}}
        {{-- ================================ --}}
        {{-- ================================ --}}
        <div class="d-none">
            Tổng tiền hàng:
            <input type="text" name="input_cartTotal" class="input_cartTotal"
                value="{{ $cartCaculate['cartTotal'] }}">

            Phí ship:
            <input type="text" name="input_shippingFee" class="input_shippingFee" value="30000">

            Mã coupon
            <input type="text" name="input_selectedCoupon" class="input_selectedCoupon" value="">

            Tổng giảm:
            <input type="text" name="input_discountTotal" class="input_discountTotal" value="{{ $discountTotal }}">

            Tổng thanh toán:
            <input type="text" name="input_Total" class="input_Total"
                value="{{ count($carts) && !is_null($carts) ? $cartCaculate['cartTotal'] + $shippingFee - $discountTotal : 0 }}">
        </div>
        {{-- ================================ --}}
        {{-- ================================ --}}
        {{-- ================================ --}}

        <div class="security_policy_checkbox active">
            <i class="i_select"></i>
            <p class="text"> Tôi đồng ý với
                <a href="" target="_blank" class="link-policy">
                    Chính sách xử lý dữ liệu cá nhân
                </a>
                của chúng tôi
            </p>
        </div>

        @if (count($carts) && !is_null($carts))
            <button type="submit" value="create" name="create" class="submitorder">
                Thanh toán đơn hàng
                <span class="spinner-border spinner-border-sm ms-1 d-none " role="status" aria-hidden="true"></span>
            </button>
        @else
            <a href="{{ route('home.index') }}" class="continue_shopping">
                Tiếp tục mua hàng
            </a>
        @endif


    </div>
</div>
