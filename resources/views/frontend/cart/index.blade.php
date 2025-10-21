@extends('frontend.layout')

@section('content')
    <div class="cart_wrapper">
        <div class="container">

            <form action="{{ route('cart.store') }}" method="post">
                @csrf
                <!-- hiện tất cả lỗi validation trả về -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">

                    @if (count($carts) && !is_null($carts))
                        <div class="col-lg-6">
                            <div class="wrapper_thanhtoan mb-4">
                                <div class="th_wrpthanhtoan">
                                    Thông tin thanh toán
                                </div>

                                <div class="bd_wrpthanhtoan">
                                    <div class="grid1_wrpthanhtoan">
                                        <input class="form-control" type="text" name="fullname" placeholder="Họ và tên"
                                            value="{{ old('fullname') }}">
                                    </div>
                                    <div class="grid2_wrpthanhtoan">
                                        <input class="form-control" type="text" name="email" placeholder="Email"
                                            value="{{ old('email') }}">
                                        <input class="form-control" type="text" name="phone"
                                            placeholder="Số điện thoại" value="{{ old('phone') }}">
                                    </div>
                                    <div class="grid1_wrpthanhtoan">
                                        <input class="form-control" type="text" name="address"
                                            placeholder="Nhập vào địa chỉ: (Ví dụ: số nhà, tên đường,...)"
                                            value="{{ old('address') }}">
                                    </div>

                                    <div class="grid3_wrpthanhtoan">
                                        <select class="form-control provinces location" id="provinces" name="province_id"
                                            data-target="districts">
                                            <option value="0">[Thành Phố]</option>
                                            @if (isset($provinces))
                                                @foreach ($provinces as $val)
                                                    <option @if (old('province_id') == $val['id']) selected @endif
                                                        value="{{ $val['id'] }}">
                                                        {{ $val['name'] }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <select class="form-control districts location" id="districts" name="district_id"
                                            data-target="wards">
                                            <option value="0">[Quận/Huyện]</option>
                                        </select>
                                        <select class="form-control wards" id="wards" name="ward_id">
                                            <option value="0">[Phường/Xã]</option>
                                        </select>
                                    </div>
                                    <div class="grid1_wrpthanhtoan">
                                        <textarea class="form-control" rows="3" name="description"
                                            placeholder="Ghi chú thêm: (Ví dụ: Giao hàng trong giờ hành chính trước 5h30 chiều)">{{ old('description') }}</textarea>
                                    </div>

                                    <div class="anotheroption">
                                        <ul>
                                            <li>
                                                <div class="item_anotheroption">
                                                    <i class="i_select"></i>
                                                    <span>Gọi người khác nhận hàng (nếu có)</span>
                                                </div>

                                                <div class="input_anotheroption">
                                                    <div class="grid2_anotheroption">
                                                        <input class="form-control" type="text" name="fullname_recipient"
                                                            placeholder="Họ và tên người nhận">
                                                        <input class="form-control" type="text" name="phone_recipient"
                                                            placeholder="Số điện thoại người nhận">
                                                    </div>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="item_anotheroption active">
                                                    <i class="i_select"></i>
                                                    <span>Hướng dẫn sử dụng, giải đáp thắc mắc sản phẩm</span>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="item_anotheroption">
                                                    <i class="i_select"></i>
                                                    <span>Xuất hóa đơn công ty</span>
                                                </div>

                                                <div class="input_anotheroption">
                                                    <div class="grid1_anotheroption">
                                                        <input class="form-control" type="text" name="name_company"
                                                            placeholder="Tên công ty">
                                                        <input class="form-control" type="text" name="address_company"
                                                            placeholder="Địa chỉ công ty">
                                                        <input class="form-control" type="text" name="taxcode_company"
                                                            placeholder="Mã số thuế">
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>

                            <div class="wrapper_thanhtoan">
                                <div class="th_wrpthanhtoan">
                                    Phương thức thanh toán
                                </div>

                                <div class="bd_wrpthanhtoan">

                                    @foreach (config('define.method') as $key => $val)
                                        <label for="{{ $val['name'] }}" class="method_item">
                                            <input type="radio" name="method" value="{{ $val['name'] }}"
                                                id="{{ $val['name'] }}" {{ $key === 0 ? 'checked' : '' }}>
                                            <span class="image"><img src="{{ $val['image'] }}" alt=""></span>
                                            <span class="title">{{ $val['title'] }}</span>
                                        </label>
                                    @endforeach

                                </div>
                            </div>

                        </div>

                        <div class="col-lg-6">
                            <div id="resultUpdateCart">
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
                                                                $attr_canonical =
                                                                    $cart->options['attr_canonical'] ?? [];
                                                                $attributeParam = !empty($attr_canonical)
                                                                    ? '?attribute=' . implode(',', $attr_canonical)
                                                                    : '';
                                                                $canonical =
                                                                    write_url($canonical, 'Product', true) .
                                                                    $attributeParam;

                                                                $image = $cart->options['image'];
                                                                $price_old = $cart->options['price_old'];
                                                            @endphp

                                                            <a href="{{ $canonical }}" target="_blank">
                                                                <img src="{{ $image }}" class="">

                                                                <span class="cartitem_number">
                                                                    {{ $cart->qty }}
                                                                </span>
                                                            </a>

                                                            <div class="__delLC removeCartItem"
                                                                data-row-id="{{ $cart->rowId }}">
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
                                                                        <button type="button"
                                                                            class="btn-qty minus">-</button>
                                                                        <input type="text" class="input-qty"
                                                                            value="{{ $cart->qty }}">
                                                                        <button type="button"
                                                                            class="btn-qty plus">+</button>
                                                                        <input type="hidden" class="rowId"
                                                                            value="{{ $cart->rowId }}">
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
                                @if (session()->has('applied_coupon_codes'))
                                    @php
                                        $codes = array_column(session('applied_coupon_codes'), 'code'); // Lấy danh sách code
                                        $codeList = implode(',', $codes); // Nối thành chuỗi

                                        $applied = session('applied_coupon_codes');

                                        // Tính tổng discount
                                        foreach ($applied as $item) {
                                            $discountTotal +=
                                                ($item['discount'] ?? 0) + ($item['discountShipping'] ?? 0);
                                        }
                                    @endphp
                                @endif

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
                                                    <svg width="14" height="14" viewBox="0 0 14 14"
                                                        fill="none">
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
                                                                <rect width="14" height="14" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                    <span>Áp mã giảm giá ngay !</span>
                                                </p>
                                                <i class="fa fa-chevron-right"></i>
                                            </div>
                                        </div>

                                        <div class="inputCoupon">
                                            <input type="text" class="form-control input_coupon" name="input_coupon"
                                                value="" placeholder="Nhập mã giảm giá/ Phiếu mua hàng"
                                                maxlength="20">

                                            <button type="button" disabled="disabled"
                                                class="btn_coupon addCouponInput disabled">
                                                Áp dụng
                                                <span class="spinner-border spinner-border-sm ms-1 d-none " role="status"
                                                    aria-hidden="true"></span>
                                            </button>
                                        </div>

                                        <div class="resultCoupon">

                                            @if (session()->has('applied_coupon_codes'))
                                                @foreach (session()->get('applied_coupon_codes') as $key => $item)
                                                    <div class="code_resultCoupon">
                                                        <div class="div1_crC">
                                                            <img src="{{ asset('frontend/img/coupon_result.svg') }}">
                                                        </div>
                                                        <div class="div2_crC">
                                                            {{ $item['code'] }}
                                                        </div>
                                                        <div class="div3_crC removeCoupon" data-id="{{ $item['id'] }}"
                                                            data-code="{{ $item['code'] }}"
                                                            data-discount="{{ $item['discount'] }}">
                                                            <img src="{{ asset('frontend/img/coupon_delresult.svg') }}">
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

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
                                            @if (session()->has('applied_coupon_codes'))
                                                <p>Giảm giá đơn hàng</p>
                                                @foreach (session()->get('applied_coupon_codes') as $key => $item)
                                                    <div class="gridtotal">
                                                        <div>
                                                            <div
                                                                style="background: #ececec;display:grid;grid-template-columns: 30px 1fr;align-items: center;border-radius: 5px;overflow: hidden;">
                                                                <div style="height: 100%;text-align: center;">
                                                                    <img
                                                                        src="{{ asset('frontend/img/coupon_result_tt.svg') }}">
                                                                </div>
                                                                <div
                                                                    style="margin: 5px 0;padding: 0px 5px;font-size: 12px;text-align: center;color: #0d0d0d87;">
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
                                            <input type="text" name="input_shippingFee" class="input_shippingFee"
                                                value="30000">

                                            Mã coupon
                                            @if (session()->has('applied_coupon_codes'))
                                                <input type="text" name="input_selectedCoupon"
                                                    class="input_selectedCoupon" value="{{ $codeList }}">
                                            @else
                                                <input type="text" name="input_selectedCoupon"
                                                    class="input_selectedCoupon" value="">
                                            @endif

                                            Tổng giảm:
                                            <input type="text" name="input_discountTotal" class="input_discountTotal"
                                                value="{{ $discountTotal }}">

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
                                                <span class="spinner-border spinner-border-sm ms-1 d-none " role="status"
                                                    aria-hidden="true"></span>
                                            </button>
                                        @else
                                            <a href="{{ route('home.index') }}" class="continue_shopping">
                                                Tiếp tục mua hàng
                                            </a>
                                        @endif


                                    </div>
                                </div>

                            </div>

                        </div>
                    @else
                        <div class="col-lg-12">
                            <div class="cart_empty">
                                <h1 class="d-none">Giỏ hàng</h1>
                                <div>
                                    <img src="{{ asset('frontend/img/cart_empty_background.png') }}" class="img-fluid"
                                        width="298" height="152">
                                </div>
                                <h3>
                                    Hổng” có gì trong giỏ hết
                                </h3>
                                <p> Về trang cửa hàng để chọn mua sản phẩm bạn nhé!!</p>
                                <a href="/" title="Mua sắm ngay">Mua sắm ngay</a>
                            </div>
                        </div>
                    @endif

                </div>
            </form>

        </div>
    </div>

    <script>
        $(document).ready(function() {
            $(".provinces").select2();
            $(".districts").select2();
            $(".wards").select2();
        })

        var province_id = "{{ old('province_id') }}";
        var district_id = "{{ old('district_id') }}";
        var ward_id = "{{ old('ward_id') }}";
    </script>

    {{-- Model coupon --}}
    <div class="modal fade" id="openCoupon">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="position: relative;">
                    <button type="button" data-bs-dismiss="modal" aria-label="Close" class="btn"
                        style="background: #0d0d0d14;position: absolute;top: 50%;transform: translateY(-50%);">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="#0D0D0D"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15.8332 5.3415L14.6582 4.1665L9.99984 8.82484L5.3415 4.1665L4.1665 5.3415L8.82484 9.99984L4.1665 14.6582L5.3415 15.8332L9.99984 11.1748L14.6582 15.8332L15.8332 14.6582L11.1748 9.99984L15.8332 5.3415Z"
                                fill="#0D0D0D"></path>
                        </svg>
                    </button>

                    <div class="modal-title fs-5" style="text-align: center;display: block;width: 100%;">
                        Chọn mã khuyến mãi
                    </div>
                </div>
                <div class="modal-body">

                    <div class="listCouponModal">


                    </div>

                </div>
                <div class="modal-footer">

                    <div class="couponModalFooter"
                        style="width: 100%;margin: 0;display:flex;flex-shrink: 0;flex-wrap: wrap;align-items: center;justify-content: space-between;">

                    </div>

                </div>
            </div>
        </div>
    </div>


    {{-- Modal chi tiết mã giảm giá --}}
    <div class="modal fade" id="detailCouponModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="position: relative;">

                    <button type="button" class="btn backToCoupon"
                        style="background: #0d0d0d14;position: absolute;top: 50%;transform: translateY(-50%);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#0D0D0D"
                            xmlns="http://www.w3.org/2000/svg">
                            <g transform="rotate(90 12 12)">
                                <path
                                    d="M7.41 8.29492L12 12.8749L16.59 8.29492L18 9.70492L12 15.7049L6 9.70492L7.41 8.29492Z"
                                    fill="#0D0D0D" />
                            </g>
                        </svg>
                    </button>

                    <div class="modal-title fs-5" style="text-align: center;display: block;width: 100%;">
                        Chi tiết mã giảm giá
                    </div>
                </div>
                <div class="modal-body" id="detailCouponContent">
                    <!-- Nội dung sẽ được chèn động tại đây -->
                </div>
            </div>
        </div>
    </div>


@endsection
