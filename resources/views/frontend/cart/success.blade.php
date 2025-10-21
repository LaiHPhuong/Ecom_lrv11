@extends('frontend.layout')

@section('content')
    <div class="pagesuccess_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="width_pagesuccess">
                        <h1 class="__th">
                            Đặt hàng thành công
                        </h1>
                        <div class="back_home">
                            <a href="{{ route('home.index') }}">
                                Xem thêm các sản phẩm khác tại đây
                            </a>
                        </div>

                        <div class="info_pagesuccess">
                            <div class="__th">
                                Thông tin đặt hàng
                                <br>
                                ******
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Họ tên: </strong>
                                </div>
                                <div>
                                    {{ $order->fullname }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Số điện thoại: </strong>
                                </div>
                                <div>
                                    {{ $order->phone }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Email: </strong>
                                </div>
                                <div>
                                    {{ $order->email }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Địa chỉ: </strong>
                                </div>
                                <div>
                                    {{ $order->address }}
                                    <br>
                                    <span>
                                        @if ($order->ward_id)
                                            Phường/Xã: {{ $order->M_wards->name }}<br>
                                        @endif
                                        @if ($order->district_id)
                                            Quận/Huyện: {{ $order->M_districts->name }}<br>
                                        @endif
                                        @if ($order->province_id)
                                            Tỉnh/Thành phố: {{ $order->M_provinces->name }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Ghi chú: </strong>
                                </div>
                                <div>
                                    {{ $order->description }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Hình thức thanh toán: </strong>
                                </div>
                                <div>
                                    @php
                                        $method = $order->method;
                                        switch ($method) {
                                            case 'method_cod':
                                                echo 'Thanh toán khi nhận hàng(COD)';
                                                break;
                                            case 'method_momo':
                                                echo 'Thanh toán qua ví MOMO';
                                                break;
                                            case 'method_vnpay':
                                                echo 'Thanh toán qua ví điện tử VNPAY';
                                                break;
                                            case 'method_paypal':
                                                echo 'Thanh toán qua PAYPAL';
                                                break;
                                            default:
                                                echo 'Thanh toán khi nhận hàng(COD)';
                                        }
                                    @endphp

                                </div>
                            </div>

                            @if (isset($template))
                                @include($template)
                            @endif

                        </div>

                        <div class="table_pagesuccess">

                            <div class="head_payment">
                                <div class="code_payment">
                                    Đơn hàng: #{{ $order->code }}
                                </div>
                                <div class="create_payment">
                                    {{ convertDateTime($order->created_at) }}
                                </div>
                            </div>

                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="t-left">Tên sản phẩm</th>
                                        <th class="t-center">Số lượng</th>
                                        <th class="t-right">Giá niêm yết</th>
                                        <th class="t-right">Giá bán</th>
                                        <th class="t-right">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $carts = $order->M_products;
                                    @endphp
                                    @foreach ($carts as $key => $val)
                                        @php
                                            $name =
                                                $val->pivot->locale == config('app.locale')
                                                    ? $val->pivot->name_locale
                                                    : $val->pivot->name_default;

                                            $option = json_decode($val->pivot->option);
                                            $quantity = $val->pivot->quantity;
                                            $price = convert_price($val->pivot->price, true);
                                            $price_old = convert_price($val->pivot->price_old, true);
                                            $subtotal = convert_price($val->pivot->price * $quantity, true);
                                        @endphp
                                        <tr>
                                            <td class="t-left">

                                                {{ $name }}

                                                <div style="color: #1c84c6;">
                                                    @if ($val->pivot->uuid)
                                                        |
                                                        {{ $option->name }}
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="t-center">{{ $quantity }}</td>
                                            <td class="t-right">{{ $price_old }}đ</td>
                                            <td class="t-right">{{ $price }}đ</td>
                                            <td class="t-right"><strong>{{ $subtotal }}đ</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="t-left" colspan="4">Tổng đơn</td>
                                        <td class="t-right">
                                            <strong>{{ convert_price($order->cart['cartTotal'], true) }}đ</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="t-left" colspan="4">Mã giảm giá</td>
                                        <td class="t-right">
                                            <strong>-{{ convert_price($order->discount_total, true) }}đ</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="t-left" colspan="4">Phí giao hàng</td>
                                        <td class="t-right">
                                            <strong>
                                                {{ convert_price($order->shipping, true) }}đ
                                            </strong>
                                        </td>
                                    </tr>
                                    <tr class="total_payment">
                                        <td class="t-left" colspan="4"><span>Tổng thanh toán</span></td>
                                        <td class="t-right">
                                            <strong>
                                                {{ convert_price($order->cart['cartTotal'] + $order->shipping - $order->discount_total, true) }}đ
                                            </strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>

    {{-- <script>
        setTimeout(function() {
            var base = document.querySelector('base').getAttribute('href');
            window.location.href = base;
        }, 10000);
    </script> --}}
@endsection
