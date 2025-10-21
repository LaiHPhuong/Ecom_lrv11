<!DOCTYPE html>
<html>

<head>
    <style>
        .pagesuccess_wrapper {
            padding: 50px 0;
        }

        .width_pagesuccess {
            max-width: 800px;
            width: 100%;
            margin: auto;
        }

        .width_pagesuccess .back_home a:hover {
            background: #1c84c6;
        }

        .width_pagesuccess table {
            margin: 0;
            width: 100%;
        }

        .width_pagesuccess td,
        .width_pagesuccess th {
            border: 0;
        }

        .width_pagesuccess table tfoot {
            border-top: 1px solid #ddd;
        }

        .width_pagesuccess table thead tr th {
            background: #1c84c6;
            color: #fff;
        }

        .width_pagesuccess .t-left {
            text-align: left !important;
        }

        .width_pagesuccess .t-center {
            text-align: center !important;
        }

        .width_pagesuccess .t-right {
            text-align: right !important;
        }

        .table_pagesuccess {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 20px
        }

        .head_payment {
            margin-bottom: 20px;
        }

        .head_payment .code_payment {
            font-size: 1.5em;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .head_payment .create_payment {
            color: #ff0000;
        }

        .total_payment>* {
            font-size: 1.2em;
            font-weight: bold;
            color: #ff0000 !important;
        }

        .info_pagesuccess {
            margin-bottom: 20px;
        }

        .info_pagesuccess .__th {
            font-size: 1.5em;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .grid_info {
            display: flex;
            margin-bottom: 2px;
        }

        .grid_info div:nth-child(1) {
            width: 160px;
            margin-left: 10px
        }
    </style>
</head>

<body>
    <div class="pagesuccess_wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="width_pagesuccess">

                        <div class="info_pagesuccess">
                            <div class="__th" style="text-align: center;">
                                Thông tin đặt hàng
                                <br>
                                ******
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Họ tên: </strong>
                                </div>
                                <div>
                                    {{ $data['order']->fullname }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Số điện thoại: </strong>
                                </div>
                                <div>
                                    {{ $data['order']->phone }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Email: </strong>
                                </div>
                                <div>
                                    {{ $data['order']->email }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Địa chỉ: </strong>
                                </div>
                                <div>
                                    {{ $data['order']->address }}
                                    <br>
                                    <span>
                                        @if ($data['order']->ward_id)
                                            Phường/Xã: {{ $data['order']->M_wards->name }}<br>
                                        @endif
                                        @if ($data['order']->district_id)
                                            Quận/Huyện: {{ $data['order']->M_districts->name }}<br>
                                        @endif
                                        @if ($data['order']->province_id)
                                            Tỉnh/Thành phố: {{ $data['order']->M_provinces->name }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Ghi chú: </strong>
                                </div>
                                <div>
                                    {{ $data['order']->description }}
                                </div>
                            </div>

                            <div class="grid_info">
                                <div>
                                    <strong>Hình thức thanh toán: </strong>
                                </div>
                                <div>
                                    @php
                                        $method = $data['order']->method;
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

                        </div>

                        <div class="table_pagesuccess">

                            <div class="head_payment">
                                <div class="code_payment">
                                    Đơn hàng: #{{ $data['order']->code }}
                                </div>
                                <div class="create_payment">
                                    {{ convertDateTime($data['order']->created_at) }}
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
                                    @foreach ($data['carts'] as $key => $val)
                                        @php
                                            $name = $val->name;
                                            $qty = $val->qty;
                                            $price = convert_price($val->price, true);
                                            $price_old = convert_price($val->price_old, true);
                                            $subtotal = convert_price($val->price * $qty, true);
                                        @endphp
                                        <tr>
                                            <td class="t-left">{{ $name }}</td>
                                            <td class="t-center">{{ $qty }}</td>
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
                                            <strong>{{ convert_price($data['cartCaculate']['cartTotal'], true) }}đ</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="t-left" colspan="4">Mã giảm giá</td>
                                        <td class="t-right">
                                            <strong>
                                                -{{ convert_price($data['order']->discount_total, true) }}đ
                                            </strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="t-left" colspan="4">Phí giao hàng</td>
                                        <td class="t-right">
                                            <strong>
                                                {{ convert_price($data['order']->shipping, true) }}đ
                                            </strong>
                                        </td>
                                    </tr>
                                    <tr class="total_payment">
                                        <td class="t-left" colspan="4"><span>Tổng thanh toán</span></td>
                                        <td class="t-right">
                                            <strong>
                                                {{ convert_price($data['cartCaculate']['cartTotal'] + $data['order']->shipping - $data['order']->discount_total, true) }}đ
                                            </strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div style="margin:0;padding:0;margin-bottom:20px;line-height:18px">
                            Mọi thắc mắc về đơn hàng, bạn vui lòng liên hệ trực tiếp với chúng tôi để được tư vấn.
                            <br>
                            Trân trọng cám ơn quý khách,
                            <br>
                            Ban Quản Trị Website
                        </div>

                        <div style="text-align:left;border-top:1px dotted #555">
                            <p style="margin:0;padding:10px 0 0 0;margin-bottom:10px;line-height:18px">
                                Copyright © <?php echo date('Y'); ?>. All Right Reserved.<br> Thành Phố Hồ Chí Minh<br>
                            </p>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>
</body>

</html>
