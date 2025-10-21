<body onload="window.print();">
    <div id="page" class="page">
        <div class="header">
            <div class="logo">
                <img src="{{ $system['homepage_logo'] }}" style="width: 130px;">
            </div>
            <div class="company">{{ $system['homepage_company'] }}</div>
        </div>

        <div class="title">
            HÓA ĐƠN THANH TOÁN
            <br />
            -------oOo-------
        </div>

        <div class="thongtin_khachhang">
            <div class="title_kh"> THÔNG TIN KHÁCH HÀNG </div>
            <div class="info_kh">
                <span>Ngày đặt hàng:</span>
                {{ convertDateTime($data->created_at) }}
            </div>
            <div class="info_kh">
                <span>Mã đơn hàng:</span>
                {{ $data->code }}
            </div>
            <div class="info_kh">
                <span>Họ tên:</span>
                {{ $data->fullname }}
            </div>
            <div class="info_kh">
                <span>Địa chỉ giao hàng:</span>
                {{ $data->address }}
                <br>
                @if (isset($data->M_wards->name))
                    Phường/Xã: {{ $data->M_wards->name }},
                @else
                    ''
                @endif

                @if (isset($data->M_districts->name))
                    Quận/Huyện: {{ $data->M_districts->name }},
                @else
                    ''
                @endif

                @if (isset($data->M_provinces->name))
                    Tỉnh/Thành: {{ $data->M_provinces->name }}
                @else
                    ''
                @endif
            </div>
            <div class="info_kh">
                <span>Số điện thoại:</span>
                {{ $data->phone }}
            </div>
            <div class="info_kh">
                <span>Email:</span>
                {{ $data->email }}
            </div>
            <div class="info_kh">
                <span>Hình thức thanh toán:</span>
                @php
                    $method = $data->method;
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
            <div class="info_kh">
                <span>Ghi chú:</span>
                {{ $data->description }}
            </div>
        </div>

        <table class="TableData">
            <tr>
                <td colspan="5" style="font-size: 15px;font-weight: bold;color: red;padding: 10px;">
                    THÔNG TIN ĐƠN HÀNG
                </td>
            </tr>
            <tr>
                <th>Sản phẩm</th>
                <th>Đơn giá</th>
                <th style="width: 85px;">Số lượng</th>
                <th style="text-align: right;">Thành tiền</th>
            </tr>
            @foreach ($data->M_products as $key => $item)
                @php
                    $option = json_decode($item->pivot->option);
                @endphp
                <tr>
                    <td>
                        {{ $item->pivot->name_default }}

                        @if ($item->pivot->locale == config('app.locale'))
                            <span style="color: #000000;">
                                @if ($item->pivot->uuid)
                                    |

                                    {{ $option->name }}
                                @endif
                            </span>
                        @endif

                        @if ($item->pivot->locale != config('app.locale'))
                            <div style="color: #000000;">
                                (<span style="text-transform: uppercase;">
                                    {{ $item->pivot->locale }}:
                                </span>
                                {{ $item->pivot->name_locale }}
                                @if ($item->pivot->uuid)
                                    |

                                    {{ $option->name }}
                                @endif

                                )
                            </div>
                        @endif
                    </td>
                    <td>
                        {{ convert_price($item->pivot->price, true) }}đ
                    </td>
                    <td>
                        {{ $item->pivot->quantity }}
                    </td>
                    <td style="text-align: right;">
                        {{ convert_price($item->pivot->price * $item->pivot->quantity, true) }}đ
                    </td>
                </tr>
            @endforeach

            <tr>
                <td colspan="3" style="text-align: right;">Tổng đơn</td>
                <td style="text-align: right;">
                    {{ convert_price($data->cart['cartTotal'], true) }}
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right;">
                    Mã giảm giá
                    <br>
                    @if ($data->coupon)
                        <div
                            style="display: flex;align-items: center;justify-content: end;grid-gap: 10px;margin-top: 5px;">
                            @foreach ($data->coupon as $item)
                                <div
                                    style="background: #ececec;border-radius: 5px;padding: 5px 10px;font-size: 13px;text-align: center;color: #000000;">
                                    {{ $item['code'] }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                </td>
                <td style="text-align: right;">
                    -{{ convert_price($data->discount_total, true) }}đ
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right;">
                    Phí giao hàng
                </td>
                <td style="text-align: right;">
                    {{ convert_price($data->shipping, true) }}đ
                </td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right;">
                    Tổng thanh toán
                </td>
                <td style="text-align: right;">
                    <strong>
                        {{ convert_price($data->cart['cartTotal'] + $data->shipping - $data->discount_total, true) }}đ
                    </strong>
                </td>
            </tr>
        </table>

        <div class="infocompany">
            {{ $system['homepage_company'] }}
            <br>
            Địa chỉ: {{ $system['contact_address'] }} -
            Số điện thoại: <a href="tel:{{ $system['contact_phone'] }}">{{ $system['contact_phone'] }}</a> -
            Email: <a href="mailto:{{ $system['contact_email'] }}">{{ $system['contact_email'] }}</a>
        </div>

        <div class="thank">
            Chúng tôi đã ghi nhận đơn hàng của bạn, chúng tôi sẽ chuẩn bị hàng và giao cho nhà vận chuyển sớm nhất.<br>
            Cảm ơn bạn đã tin tưởng và ủng hộ.!
        </div>

    </div>

    <style type="text/css">
        * {
            box-sizing: border-box;
            -moz-box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #FAFAFA;
            font-size: 12pt;
            font-family: 'Poppins', sans-serif;
        }

        .page {
            width: 21cm;
            overflow: hidden;
            min-height: 297mm;
            padding: 1cm;
            margin-left: auto;
            margin-right: auto;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        @page {
            size: A4;
            margin: 0;
        }

        button {
            width: 100px;
            height: 24px;
        }

        .header {
            overflow: hidden;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            align-items: center;
            margin-bottom: 15px;
        }

        .logo {
            background-color: #FFFFFF;
            text-align: left;
        }

        .company {
            text-transform: uppercase;
            background-color: #FFFFFF;
            text-align: right;
            font-size: 16px;
        }

        .title {
            position: relative;
            margin-bottom: 20px;
            text-align: center;
            color: #3577f1;
            font-size: 24px;
        }

        .thongtin_khachhang {
            margin-bottom: 20px;
            border: 1px dashed #ccc;
            background: rgba(238, 238, 238, 0.4);
            word-break: break-all;
            padding: 10px;
            font-size: 14px;
        }

        .thongtin_khachhang .title_kh {
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 10px;
            color: red;
        }

        .thongtin_khachhang .info_kh {
            display: grid;
            grid-template-columns: 180px 1fr;
            align-items: start;
            margin-bottom: 10px;
        }

        .thongtin_khachhang span {
            font-weight: bold;
        }

        .TableData {
            background: #ffffff;
            font: 11px;
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            border: thin solid #d3d3d3;

            margin-bottom: 20px;
        }

        .TableData TH {
            background: rgba(0, 0, 255, 0.1);
            text-align: left;
            font-weight: bold;
            color: #000;
            border: solid 1px #ccc;
            height: 24px;

            padding: 10px;
            border: thin solid #d3d3d3;
        }

        .TableData TR {
            height: 24px;
            border: thin solid #d3d3d3;
        }

        .TableData TR TD {
            padding: 10px;
            border: thin solid #d3d3d3;
        }

        .TableData TR:hover {
            background: rgba(0, 0, 0, 0.05);
        }

        .infocompany {
            text-align: center;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .thank {
            text-align: center;
            color: #008000;
            font-size: 13px;
            line-height: 20px;
        }
    </style>
</body>
