@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

<!-- hiện tất cả lỗi validation trả về -->
@if ($errors->any())
    <ul style="list-style: none;padding: 0;">
        @foreach ($errors->all() as $error)
            <li class="alert alert-danger" role="alert">
                {{ $error }}
            </li>
        @endforeach
    </ul>
@endif

<div class="row">
    <div class="col-xl-9">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h5 class="card-title flex-grow-1 mb-0">
                        <span class="editOrder" data-bs-toggle="modal" data-bs-target="#editOrder"
                            style="cursor: pointer;margin-right: 10px;color: #299cdb;">
                            <i class="ri-edit-2-line"></i>
                        </span>
                        <span>Đơn hàng</span>
                        <span style="color: #ff0000;">#{{ $data->code }}</span>
                    </h5>
                    <div class="flex-shrink-0">
                        <a href="{{ route('order.print', $data->id) }}" target="_blank" class="btn btn-success btn-sm">
                            <i class="ri-download-2-fill align-middle me-1"></i>
                            In hóa đơn
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive table-card">
                    <table class="table table-nowrap align-middle table-borderless mb-0">
                        <thead class="table-light text-muted">
                            <tr>
                                <th scope="col">Sản phẩm</th>
                                <th scope="col">Đơn giá</th>
                                <th scope="col">Số lượng</th>
                                <th scope="col" class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data->M_products as $key => $item)
                                @php
                                    $option = json_decode($item->pivot->option);
                                @endphp
                                <tr>
                                    <td>
                                        <h5 class="fs-15">
                                            <a href="{{ route('product.edit', $item->id) }}" class="link-primary">
                                                {{ $item->pivot->name_default }}

                                                @if ($item->pivot->locale == config('app.locale'))
                                                    <span style="color: #000000;">
                                                        @if ($item->pivot->uuid)
                                                            |

                                                            {{ $option->name }}
                                                        @endif
                                                    </span>
                                                @endif
                                            </a>
                                        </h5>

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
                                    <td class="fw-medium text-end">
                                        {{ convert_price($item->pivot->price * $item->pivot->quantity, true) }}đ
                                    </td>
                                </tr>
                            @endforeach

                            <tr class="border-top border-top-dashed">
                                <td colspan="3"></td>
                                <td colspan="2" class="fw-medium p-0">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td>Tổng đơn :</td>
                                                <td class="text-end">
                                                    {{ convert_price($data->cart['cartTotal'], true) }}đ
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    Mã giảm giá :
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
                                                <td class="text-end">
                                                    -{{ convert_price($data->discount_total, true) }}đ
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Phí giao hàng :</td>
                                                <td class="text-end">
                                                    {{ convert_price($data->shipping, true) }}đ
                                                </td>
                                            </tr>

                                            <tr class="border-top border-top-dashed">
                                                <th scope="row">Tổng thanh toán :</th>
                                                <th class="text-end">
                                                    <strong>
                                                        {{ convert_price($data->cart['cartTotal'] + $data->shipping - $data->discount_total, true) }}đ
                                                    </strong>
                                                </th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--end card-->

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-sticky-note-line align-middle me-1 text-muted"></i>
                    Ghi chú đơn hàng
                </h5>
            </div>
            <div class="card-body">
                {{ $data->description }}
            </div>
        </div>
    </div>
    <!--end col-->

    <div class="col-xl-3">

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-truck-fast-outline align-middle me-1 text-muted"></i>
                    Tình trạng đơn hàng
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <lord-icon src="https://cdn.lordicon.com/uetqnvvg.json" trigger="loop"
                        colors="primary:#405189,secondary:#0ab39c" style="width:80px;height:80px"></lord-icon>

                    <select class="form-select changeStatusOrder w-100" name="status" data-field="status"
                        data-model="Order" data-modelId="{{ $data->id }}">
                        @foreach (config('define.backend_model')['status_payment'] as $key => $val)
                            <option @if ($val['key'] == $data->status) selected @endif value="{{ $val['key'] }}">
                                {{ $val['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-secure-payment-line align-bottom me-1 text-muted"></i>
                    Thông tin đơn hàng
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Ngày đặt hàng :</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h5 class="mb-0" style="color: #ff0000;">
                            {{ convertDateTime($data->created_at) }}
                        </h5>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Họ tên:</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">
                            {{ $data->fullname }}
                        </h6>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Số điện thoại:</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">
                            {{ $data->phone }}
                        </h6>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Email:</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">
                            {{ $data->email }}
                        </h6>
                    </div>
                </div>
                <div class="d-flex align-items-center  mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Tổng đơn hàng:</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">
                            {{ convert_price($data->cart['cartTotal'] + $data->shipping - $data->discount_total, true) }}đ
                        </h6>
                    </div>
                </div>


                <h5 style="color: #ff0000;">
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
                </h5>

            </div>
        </div>
        <!--end card-->

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-map-pin-line align-middle me-1 text-muted"></i>
                    Địa chỉ giao hàng
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled vstack gap-2 fs-13 mb-0">
                    <li class="fw-medium fs-14">
                        {{ $data->address }}
                    </li>
                    <li>
                        Phường/Xã: {{ isset($data->M_wards->name) ? $data->M_wards->name : '' }}
                    </li>
                    <li>
                        Quận/Huyện: {{ isset($data->M_districts->name) ? $data->M_districts->name : '' }}
                    </li>
                    <li>
                        Tỉnh/TP: {{ isset($data->M_provinces->name) ? $data->M_provinces->name : '' }}
                    </li>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-user-add-line align-bottom me-1 text-muted"></i>
                    Người nhận hàng khác
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Họ tên người nhận:</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">
                            {{ $data->fullname_recipient ?? 'Trống' }}
                        </h6>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Số điện thoại người nhận:</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">
                            {{ $data->phone_recipient ?? 'Trống' }}
                        </h6>
                    </div>
                </div>
            </div>
        </div>
        <!--end card-->

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-building-line align-bottom me-1 text-muted"></i>
                    Xuất hóa đơn công ty
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Tên công ty:</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">
                            {{ $data->name_company ?? 'Trống' }}
                        </h6>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Địa chỉ công ty:</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">
                            {{ $data->address_company ?? 'Trống' }}
                        </h6>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-shrink-0">
                        <p class="text-muted mb-0">Mã số thuế:</p>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">
                            {{ $data->taxcode_company ?? 'Trống' }}
                        </h6>
                    </div>
                </div>
            </div>
        </div>
        <!--end card-->
        @if (!empty($data->M_customers))
            <div class="card">
                <div class="card-header">
                    <div class="d-flex">
                        <h5 class="card-title flex-grow-1 mb-0">Thông tin khách hàng</h5>
                        <div class="flex-shrink-0">
                            <a href="{{ route('customer.edit', $data->M_customers->id) }}" class="link-secondary">
                                Xem hồ sơ
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0 vstack gap-3">
                        <li>
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="{{ $data->M_customers->image }}" alt=""
                                        class="avatar-sm rounded">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fs-14 mb-1">
                                        {{ $data->M_customers->name }}
                                    </h6>
                                    <p class="text-muted mb-0">
                                        MKH: {{ $data->M_customers->code }}
                                    </p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <i class="ri-mail-line me-2 align-middle text-muted fs-16"></i>
                            {{ $data->M_customers->email }}
                        </li>
                        <li>
                            <i class="ri-phone-line me-2 align-middle text-muted fs-16"></i>
                            {{ $data->M_customers->phone }}
                        </li>
                    </ul>
                </div>
            </div>
        @endif

    </div>
    <!--end col-->
</div>

<div class="modal fade" id="editOrder" tabindex="-1" aria-labelledby="exampleModalgridLabel" aria-modal="true"
    role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editMenuGroup">
                    📑 Chỉnh sửa thông tin đơn hàng
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <form action="{{ route('order.update', $data->id) }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="col-4">
                                <label>
                                    Họ tên
                                </label>
                                <input type="text" name="fullname" placeholder="Họ tên"
                                    value="{{ old('fullname', $data->fullname ?? '') }}" class="form-control">
                            </div>

                            <div class="col-4">
                                <label>
                                    Số điện thoại
                                </label>
                                <input type="text" name="phone" placeholder="Số điện thoại"
                                    value="{{ old('phone', $data->phone ?? '') }}" class="form-control">
                            </div>

                            <div class="col-4">
                                <label>
                                    Email
                                </label>
                                <input type="text" name="email" placeholder="Email"
                                    value="{{ old('email', $data->email ?? '') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="col-12">
                                <label>
                                    Địa chỉ
                                </label>
                                <input type="text" name="address" placeholder="Địa chỉ"
                                    value="{{ old('address', $data->address ?? '') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="col-4">
                                <label>
                                    Tỉnh/TP
                                </label>
                                <select class="form-control form-select provinces location" id="provinces"
                                    name="province_id" data-target="districts">
                                    <option value="0">[Chọn Thành Phố]</option>
                                    @if (isset($province))
                                        @foreach ($province as $val)
                                            <option @if (old('province_id', $data->province_id ?? '') == $val['id']) selected @endif
                                                value="{{ $val['id'] }}">
                                                {{ $val['name'] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="col-4">
                                <label>
                                    Quận/Huyện:
                                </label>
                                <select class="form-control form-select districts location" id="districts"
                                    name="district_id" data-target="wards">
                                    <option value="0">[Chọn Quận/Huyện]</option>
                                </select>
                            </div>

                            <div class="col-4">
                                <label>
                                    Phường/Xã:
                                </label>
                                <select class="form-control form-select wards" id="wards" name="ward_id">
                                    <option value="0">[Chọn Phường/Xã]</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="col-12">
                                <label>
                                    Ghi chú
                                </label>
                                <textarea rows="4" name="description" placeholder="Ghi chú" class="form-control">{{ old('description', $data->description ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h5 class="fs-15 link-primary">
                        Người nhận hàng khác
                    </h5>
                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="col-6">
                                <label>
                                    Họ tên người nhận
                                </label>
                                <input type="text" name="fullname_recipient" placeholder="Họ tên người nhận"
                                    value="{{ old('fullname_recipient', $data->fullname_recipient ?? '') }}"
                                    class="form-control">
                            </div>

                            <div class="col-6">
                                <label>
                                    Số điện thoại người nhận
                                </label>
                                <input type="text" name="phone_recipient" placeholder="Số điện thoại người nhận"
                                    value="{{ old('phone_recipient', $data->phone_recipient ?? '') }}"
                                    class="form-control">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h5 class="fs-15 link-primary">
                        Xuất hóa đơn công ty
                    </h5>
                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="col-4">
                                <label>
                                    Tên công ty:
                                </label>
                                <input type="text" name="name_company" placeholder="Tên công ty:"
                                    value="{{ old('name_company', $data->name_company ?? '') }}"
                                    class="form-control">
                            </div>

                            <div class="col-4">
                                <label>
                                    Địa chỉ công ty:
                                </label>
                                <input type="text" name="address_company" placeholder="Địa chỉ công ty"
                                    value="{{ old('address_company', $data->address_company ?? '') }}"
                                    class="form-control">
                            </div>

                            <div class="col-4">
                                <label>
                                    Mã số thuế:
                                </label>
                                <input type="text" name="taxcode_company" placeholder="Mã số thuế"
                                    value="{{ old('taxcode_company', $taxcode_company->name ?? '') }}"
                                    class="form-control">
                            </div>
                        </div>
                    </div>

                    <button class="btn_upload btn btn-info" name="send">
                        <i class="ri-edit-2-line"></i> Cập nhật
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // $(".provinces").select2();
        // $(".districts").select2();
        // $(".wards").select2();

        $(document).ready(function() {
            $(".provinces").select2({
                dropdownParent: $('#editOrder')
            });
            $(".districts").select2({
                dropdownParent: $('#editOrder')
            });
            $(".wards").select2({
                dropdownParent: $('#editOrder')
            });
        });
    })

    var province_id = "{{ isset($data->province_id) ? $data->province_id : old('province_id') }}";
    var district_id = "{{ isset($data->district_id) ? $data->district_id : old('district_id') }}";
    var ward_id = "{{ isset($data->ward_id) ? $data->ward_id : old('ward_id') }}";
</script>
