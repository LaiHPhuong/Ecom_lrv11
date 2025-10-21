<span class="close_popupDetailOrder">
    <img src="{{ asset('frontend/img/close_rate.svg') }}">
</span>
<div class="product_order">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>
                        Sản phẩm
                    </th>
                    <th class="text-right">
                        Đơn giá
                    </th>
                    <th class="text-right">
                        Số lượng
                    </th>
                    <th class="text-right">
                        Thành tiền
                    </th>
                </tr>
            </thead>

            <tbody>
                @foreach ($data->M_products as $key => $item)
                    @php
                        $option = json_decode($item->pivot->option);
                    @endphp
                    <tr>
                        <td>
                            <a href="">

                                {{ $item->pivot->name_locale }}
                                @if ($item->pivot->uuid)
                                    |

                                    {{ $option->name }}
                                @endif

                            </a>
                        </td>

                        <td class="text-right">
                            {{ convert_price($item->pivot->price, true) }}đ
                        </td>

                        <td class="text-right">
                            {{ $item->pivot->quantity }}
                        </td>

                        <td class="text-right">
                            {{ convert_price($item->pivot->price * $item->pivot->quantity, true) }}đ
                        </td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot style="border-top: 1px solid #ddd;">
                <tr>
                    <td colspan="2">

                    </td>

                    <td class="text-right">
                        Tổng đơn
                    </td>

                    <td class="text-right">
                        {{ convert_price($data->cart['cartTotal'], true) }}đ
                    </td>
                </tr>
                <tr>
                    <td colspan="2">

                    </td>

                    <td class="text-right">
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

                    <td class="text-right">
                        -{{ convert_price($data->discount_total, true) }}đ
                    </td>
                </tr>
                <tr>
                    <td colspan="2">

                    </td>

                    <td class="text-right">
                        Phí giao hàng
                    </td>

                    <td class="text-right">
                        {{ convert_price($data->shipping, true) }}đ
                    </td>
                </tr>
                <tr style="color: #ff0000">
                    <td colspan="2">

                    </td>

                    <td class="text-right">
                        <strong>Tổng thanh toán</strong>
                    </td>

                    <td class="text-right">
                        <strong>
                            {{ convert_price($data->cart['cartTotal'] + $data->shipping - $data->discount_total, true) }}đ
                        </strong>
                    </td>
                </tr>
            </tfoot>

        </table>
    </div>
</div>
