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

<form action="{{ route('customer.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-9">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Họ tên</label>
                        <input type="text" name="name" placeholder="Họ tên"
                            value="{{ old('name', $data->name ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Số điện thoại</label>
                        <input type="text" name="phone" placeholder="Số điện thoại"
                            value="{{ old('phone', $data->phone ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Địa chỉ</label>
                        <input type="text" name="address" placeholder="Địa chỉ"
                            value="{{ old('address', $data->address ?? '') }}" class="form-control">
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label>Tỉnh/Thành</label>
                                {{ old('province_id') }}
                                <select class="form-control provinces location" id="provinces" name="province_id"
                                    data-target="districts">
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
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label>Quận/Huyện</label>
                                <select class="form-control districts location" id="districts" name="district_id"
                                    data-target="wards">
                                    <option value="0">[Chọn Quận/Huyện]</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label>Phường/Xã</label>
                                <select class="form-control wards" id="wards" name="ward_id">
                                    <option value="0">[Chọn Phường/Xã]</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Ngày sinh</label>
                        <input type="date" name="brithday" placeholder="Ngày sinh"
                            value="{{ old('brithday', $data->brithday ? date('Y-m-d', strtotime($data->brithday)) : '') }}"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Tóm tắt</label>
                        <textarea name="description" rows="4" class="form-control ck-editor description" id="description">{{ $data->description }}</textarea>
                    </div>

                </div>
            </div>

            @if (!empty($data->M_orders))
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Mã đơn</th>
                                        <th>Ngày đặt</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                        <th>Chi tiết</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data->M_orders as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $item->code }}</td>
                                            <td>{{ convertDateTime($item->created_at) }}</td>
                                            <td>{{ convert_price($item->cart['cartTotal'] + $item->shipping - $item->discount_total, true) }}đ
                                            </td>
                                            <td>
                                                @php
                                                    $method = $item->method;
                                                    switch ($method) {
                                                        case 'method_cod':
                                                            $paymentMethod = 'COD';
                                                            break;
                                                        case 'method_momo':
                                                            $paymentMethod = 'MOMO';
                                                            break;
                                                        case 'method_vnpay':
                                                            $paymentMethod = 'VNPAY';
                                                            break;
                                                        case 'method_paypal':
                                                            $paymentMethod = 'PAYPAL';
                                                            break;
                                                        default:
                                                            $paymentMethod = 'COD';
                                                    }
                                                @endphp

                                                {{ $paymentMethod }}
                                            </td>
                                            <td>
                                                <a href="{{ route('order.edit', $item->id) }}"
                                                    class="btn btn-sm btn-primary w-100">
                                                    Xem
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-xxl-3">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Mã KH</label>
                        <input type="text" name="code" placeholder="Mã KH"
                            value="{{ old('code', $data->code ?? rand(0, 9999999999)) }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="text" name="email" placeholder="Email"
                            value="{{ old('email', $data->email ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Nhập lại Password</label>
                        <input type="password" name="re_password" placeholder="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Hình ảnh</label>
                        <span class="image image-target">
                            @if ($data->image)
                                <img src="{{ $data->image }}">
                            @else
                                <img src="build\img\image_upload.png">
                            @endif
                        </span>
                        <input class="form-control" type="hidden" name="image"
                            value="{{ old('image', $data->image ?? '') }}">
                    </div>



                    <button class="btn btn-info" name="send">
                        <i class="ri-edit-2-line"></i> Cập nhật
                    </button>

                </div>
            </div>


        </div>

    </div>
</form>

<script>
    $(document).ready(function() {
        $(".provinces").select2();
        $(".districts").select2();
        $(".wards").select2();
    })

    var province_id = "{{ isset($data->province_id) ? $data->province_id : old('province_id') }}";
    var district_id = "{{ isset($data->district_id) ? $data->province_id : old('district_id') }}";
    var ward_id = "{{ isset($data->ward_id) ? $data->province_id : old('ward_id') }}";
</script>
{{-- /// và khác 0 province_id --}}
