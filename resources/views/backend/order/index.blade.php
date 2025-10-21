@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <div class="card-title mb-0 flex-grow-1">
                    <h4>
                        Danh sách
                    </h4>

                    @if (isset($data) && is_object($data))
                        <div>
                            Có {{ $data->count() }} sản phẩm trong {{ $data->total() }} kết quả
                        </div>
                    @endif
                </div>

                <div class="btn-group">
                    <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown"
                        data-bs-display="static" aria-expanded="true">
                        <i class="mdi mdi-cog-outline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-lg-end" data-bs-popper="static">

                        @if (Auth::user()->hasPermission('order.del'))
                            <a href="#" class="dropdown-item deleteStatusAll" data-field="publish"
                                data-model="Order" data-value="0">
                                Xoá tất cả
                            </a>
                        @endif

                    </ul>
                </div>
            </div>

            <div class="card-body">
                <!-- FILTER -->
                @include('backend.order.filter')

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th scope="col" style="width:50px;text-align:center;">
                                    <input type="checkbox" name="checkAll" value="" class="form-check-input"
                                        id="checkAll">
                                </th>
                                <th scope="col" style="width:80px;text-align:center;">
                                    ID
                                </th>
                                <th class="w100center">
                                    Đơn hàng
                                </th>
                                <th>
                                    Thông tin
                                </th>
                                <th>
                                    Địa chỉ
                                </th>
                                <th class="w100center">
                                    PT thanh toán
                                </th>
                                <th scope="col" style="text-align: center;width: 180px;">
                                    Trạng thái
                                </th>
                                <th scope="col" class="w100center">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @if (isset($data) && is_object($data))
                                @foreach ($data as $key => $item)
                                    <tr>
                                        <td style="width:50px;text-align:center;">
                                            <input type="checkbox" name="checkAll" value="{{ $item->id }}"
                                                class="input-checkbox checkBoxItem">
                                        </td>
                                        <td style="text-align:center;">
                                            {{ $item->id }}
                                        </td>
                                        <td>
                                            <a href="{{ route('order.edit', $item->id) }}" class="text-info">
                                                <strong>Mã đơn: {{ $item->code }}</strong>
                                            </a>
                                            <div>Ngày tạo: {{ convertDateTime($item->created_at) }}</div>
                                            <div>
                                                Tổng đơn:
                                                {{ convert_price($item->cart['cartTotal'] + $item->shipping - $item->discount_total, true) }}đ
                                            </div>

                                        </td>
                                        <td>
                                            <strong>N:</strong> {{ $item->fullname }} <br>
                                            <strong>P:</strong> {{ $item->phone }} <br>
                                            <strong>E:</strong> {{ $item->email }} <br>
                                        </td>
                                        <td>
                                            <strong>A:</strong> {{ $item->address }} <br>
                                            Phường/Xã: {{ $item->M_wards->name ? $item->M_wards->name : '' }}<br>
                                            Quận/Huyện:
                                            {{ $item->M_districts->name ? $item->M_districts->name : '' }}<br>
                                            Tỉnh/Thành Phố:
                                            {{ $item->M_provinces->name ? $item->M_provinces->name : '' }}
                                        </td>
                                        <td style="text-align: center;">
                                            @php
                                                $method = $item->method;
                                                switch ($method) {
                                                    case 'method_cod':
                                                        $paymentMethod = 'frontend/img/method_cod.png';
                                                        break;
                                                    case 'method_momo':
                                                        $paymentMethod = 'frontend/img/method_momo.png';
                                                        break;
                                                    case 'method_vnpay':
                                                        $paymentMethod = 'frontend/img/method_vnpay.png';
                                                        break;
                                                    case 'method_paypal':
                                                        $paymentMethod = 'frontend/img/method_paypal.png';
                                                        break;
                                                    default:
                                                        $paymentMethod = 'backend/img/no_image.jpg';
                                                }
                                            @endphp
                                            <img src="{{ $paymentMethod }}" style="max-width: 50px;">
                                        </td>

                                        <td>
                                            <select class="form-control form-select changeStatusOrder w-100"
                                                name="status" data-field="status" data-model="Order"
                                                data-modelId="{{ $item->id }}">
                                                @foreach (config('define.backend_model')['status_payment'] as $key => $val)
                                                    <option @if ($val['key'] == $item->status) selected @endif
                                                        value="{{ $val['key'] }}">
                                                        {{ $val['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>

                                        <td class="w100center">

                                            @if (Auth::user()->hasPermission('order.edit'))
                                                <a href="{{ route('order.edit', $item->id) }}" class="btn btn-info">
                                                    <i class="ri-edit-2-line"></i>
                                                </a>
                                            @endif

                                            @if (Auth::user()->hasPermission('order.del'))
                                                <a href="{{ route('order.destroy', $item->id) }}"
                                                    class="btn btn-danger confirmationDelete">
                                                    <i class="ri-delete-bin-line"></i>
                                                </a>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

                {{ $data->links('pagination::bootstrap-5') }}

            </div>
        </div>
    </div>
</div>
