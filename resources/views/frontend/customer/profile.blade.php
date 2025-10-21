@extends('frontend.layout')

@section('content')
    <div class="profile_wrapper">
        <div class="container">
            <div class="row">

                <div class="col-lg-12">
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
                </div>

                <div class="col-lg-3">
                    <div class="cardProfile">
                        <div class="cardProfile_body" style="position: relative;">
                            <div class="profile_avt">
                                <img id="profileImage" src="{{ $customer->image }}">

                                <div class="editAvatar">
                                    <i class="fa fa-camera"></i>
                                </div>

                                <input id="fileInput" type="file" accept="image/*" style="display: none;">
                            </div>
                            <div class="profile_name">
                                {{ $customer->name }}
                            </div>

                            <div class="logout_customer">
                                <a href="{{ route('fe.customer.logout') }}" title="Đăng xuất">
                                    <i class="fa fa-sign-out"></i> Đăng xuất
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="cardProfile">
                        <div class="cardProfile_body">
                            <div class="title_cardProfile">
                                Thông tin chung
                            </div>
                            <div class="groupProfile">
                                <label class="form-label" for="Code">Mã khách hàng: </label>
                                <div>
                                    {{ $customer->code }}
                                </div>
                            </div>
                            <div class="groupProfile">
                                <label class="form-label" for="Email">Email: </label>
                                <div>
                                    {{ $customer->email }}
                                </div>
                            </div>
                            <div class="groupProfile">
                                <label class="form-label" for="Số Điện Thoại">Số Điện Thoại: </label>
                                <div>
                                    {{ $customer->phone }}
                                </div>
                            </div>
                            <div class="groupProfile">
                                <label class="form-label" for="Ngày đăng ký">Ngày đăng ký: </label>
                                <div>
                                    {{ convertDateTime($customer->created_at, 'd/m/Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="cardProfile">

                        <div class="cardProfile_header">
                            <ul class="nav nav-tabs-custom" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab"
                                        aria-selected="true">
                                        <i class="fa fa-home"></i>
                                        Thông tin cá nhân
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#changePassword" role="tab"
                                        aria-selected="false" tabindex="-1">
                                        <i class="fa fa-user"></i>
                                        Đổi mật khẩu
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#listOrder" role="tab"
                                        aria-selected="false" tabindex="-1">
                                        <i class="fa fa-shopping-cart"></i>
                                        Danh sách đơn hàng
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="cardProfile_body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="personalDetails" role="tabpanel">

                                    <form action="{{ route('fe.customer.profile.update') }}" method="POST"
                                        enctype="multipart/form-data" id="formUpdateProfile">
                                        @csrf

                                        <div class="row">
                                            <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="name">
                                                    Họ tên<span class="text-danger">*</span>
                                                </label>
                                                <input type="text" name="name" class="form-control" id="name"
                                                    value="{{ old('name', $customer->name ?? '') }}" placeholder="Họ tên">
                                            </div>

                                            <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="email">
                                                    Email<span class="text-danger">*</span>
                                                </label>
                                                <input type="text" name="email" class="form-control" id="email"
                                                    value="{{ $customer->email }}" placeholder="Email">
                                            </div>

                                            <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="phone">
                                                    Số điện thoại<span class="text-danger">*</span>
                                                </label>
                                                <input type="phone" name="phone" class="form-control" id="phone"
                                                    value="{{ $customer->phone }}" placeholder="Số điện thoại">
                                            </div>

                                            <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="brithday">
                                                    Ngày sinh
                                                </label>
                                                <input type="date" name="brithday" class="form-control"
                                                    id="brithday"
                                                    value="{{ old('brithday', $customer->brithday ? date('Y-m-d', strtotime($customer->brithday)) : '') }}"
                                                    placeholder="Ngày sinh">
                                            </div>

                                            <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="address">
                                                    Địa chỉ
                                                </label>
                                                <input type="text" name="address" class="form-control" id="address"
                                                    value="{{ $customer->address }}" placeholder="Địa chỉ">
                                            </div>

                                            <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="address">
                                                    Thành Phố
                                                </label>
                                                <select class="form-control provinces location" id="provinces"
                                                    name="province_id" data-target="districts">
                                                    <option value="0">[Chọn Thành Phố]</option>
                                                    @if (isset($provinces))
                                                        @foreach ($provinces as $val)
                                                            <option @if (old('province_id', $customer->province_id ?? '') == $val['id']) selected @endif
                                                                value="{{ $val['id'] }}">
                                                                {{ $val['name'] }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>

                                            <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="address">
                                                    Quận/Huyện
                                                </label>
                                                <select class="form-control districts location" id="districts"
                                                    name="district_id" data-target="wards">
                                                    <option value="0">[Chọn Quận/Huyện]</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="address">
                                                    Phường/Xã
                                                </label>
                                                <select class="form-control wards" id="wards" name="ward_id">
                                                    <option value="0">[Chọn Phường/Xã]</option>
                                                </select>
                                            </div>

                                            {{-- <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="gender">
                                                    Giới tính<span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control" name="gender">
                                                    <option value="">Chọn Giới tính</option>

                                                    <option value="1"
                                                        @if (old('gender', $customer->gender ?? '') == 1) selected @endif>
                                                        Nam
                                                    </option>
                                                    <option value="0"
                                                        @if (old('gender', $customer->gender ?? '') == 0) selected @endif>
                                                        Nữ
                                                    </option>

                                                </select>
                                            </div> 

                                            <div class="form-group col-md-3 mb-3">
                                                <label class="form-label" for="marries">Tình trạng hôn nhân</label>
                                                <select class="form-control" name="marries">
                                                    <option value="">Chọn Tình trạng hôn nhân</option>
                                                    <option value="0">
                                                        Độc thân
                                                    </option>
                                                    <option value="1">
                                                        Đã kết hôn
                                                    </option>
                                                </select>
                                            </div> --}}
                                        </div>

                                        <div class="row">
                                            <div class="col-12 text-end">
                                                <button type="submit" class="btn btn-primary">Cập nhật</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane " id="changePassword" role="tabpanel">

                                    <form action="{{ route('fe.customer.profile.password.recovery') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group col-lg-4">
                                                <div>
                                                    <label for="oldpasswordInput" class="form-label">
                                                        Mật khẩu cũ<span class="text-danger">*</span>
                                                    </label>
                                                    <input type="password" name="password" class="form-control"
                                                        id="oldpasswordInput" placeholder="Nhập Mật khẩu cũ">
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4">
                                                <div>
                                                    <label for="newpasswordInput" class="form-label">
                                                        Mật khẩu mới<span class="text-danger">*</span>
                                                    </label>
                                                    <input type="password" name="new_password" class="form-control"
                                                        id="password" placeholder="Nhập Mật khẩu mới">
                                                </div>
                                            </div>

                                            <div class="form-group col-lg-4 mb-3">
                                                <div>
                                                    <label for="confirm_password" class="form-label">
                                                        Xác nhận lại Mật khẩu<span class="text-danger">*</span>
                                                    </label>
                                                    <input type="password" name="re_new_password" class="form-control"
                                                        id="confirm_password" placeholder="Nhập Xác nhận lại Mật khẩu">
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="text-end">
                                                    <button type="submit" id="btnChangePassword"
                                                        class="btn btn-success">
                                                        Đổi mật khẩu
                                                    </button>
                                                </div>
                                            </div>

                                            @if (count($recentHistories) || isset($recentHistories))
                                                <div class="historyLogin">
                                                    <h5 class="th_historyLogin">
                                                        Lịch sử đăng nhập
                                                    </h5>

                                                    <ul class="list_history">
                                                        @foreach ($recentHistories as $history)
                                                            <li>
                                                                <div class="device">
                                                                    <div>
                                                                        @if ($history->device == 'desktop')
                                                                            <i class="fa fa-desktop"></i>
                                                                        @else
                                                                            <i class="fa fa-mobile"></i>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="info">
                                                                    <h6>
                                                                        {{ $history->os }} | {{ $history->browser }}
                                                                    </h6>
                                                                    <span>
                                                                        {{ $history->location }}
                                                                    </span>
                                                                </div>
                                                                <div class="login_at">
                                                                    {{ convertDateTime($history->login_at) }}
                                                                </div>
                                                            </li>
                                                        @endforeach
                                                    </ul>

                                                </div>
                                            @endif

                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane " id="listOrder" role="tabpanel">
                                    <div class="widthOrder_ table-responsive">
                                        <table class="table table-bordered nowrap align-middle no-footer"
                                            id="listOrderTable">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <strong>STT</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Mã đơn hàng</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Ngày đặt</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Họ tên</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Tổng tiền</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Trạng thái</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Hình thức thanh toán</strong>
                                                    </th>
                                                    <th>
                                                        <strong>Thao tác</strong>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (!empty($orders))
                                                    @foreach ($orders as $key => $item)
                                                        @php
                                                            $key++;
                                                        @endphp
                                                        <tr class="{{ $key % 2 == 0 ? 'odd' : 'even' }}">
                                                            <td>{{ $key }}</td>
                                                            <td>
                                                                {{ $item->code }}
                                                            </td>
                                                            <td>
                                                                {{ convertDateTime($item->created_at) }}
                                                            </td>
                                                            <td>
                                                                {{ $item->fullname }}
                                                            </td>
                                                            <td>
                                                                {{ convert_price($item->cart['cartTotal'] + $item->shipping - $item->discount_total, true) }}đ
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $status = $item->status;
                                                                    switch ($status) {
                                                                        case 'pending':
                                                                            echo 'Chờ thanh toán';
                                                                            break;
                                                                        case 'processing':
                                                                            echo 'Đang xử lý';
                                                                            break;
                                                                        case 'onhold':
                                                                            echo 'Tạm giữ';
                                                                            break;
                                                                        case 'completed':
                                                                            echo 'Đã hoàn thành';
                                                                            break;
                                                                        case 'cancelled':
                                                                            echo 'Đã hủy';
                                                                            break;
                                                                        case 'refunded':
                                                                            echo 'Đã hoàn lại tiền';
                                                                            break;
                                                                        case 'failed':
                                                                            echo 'Thất bại';
                                                                            break;
                                                                    }
                                                                @endphp
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $method = $item->method;
                                                                    switch ($method) {
                                                                        case 'method_cod':
                                                                            echo 'COD';
                                                                            break;
                                                                        case 'method_momo':
                                                                            echo 'MOMO';
                                                                            break;
                                                                        case 'method_vnpay':
                                                                            echo 'VNPAY';
                                                                            break;
                                                                        case 'method_paypal':
                                                                            echo 'PAYPAL';
                                                                            break;
                                                                        default:
                                                                            echo 'COD';
                                                                    }
                                                                @endphp
                                                            </td>
                                                            <td>
                                                                <a href="" class="btn btn-success view_detailOrder"
                                                                    data-id="{{ $item->id }}">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $(".provinces").select2();
            $(".districts").select2();
            $(".wards").select2();
        })

        var province_id = "{{ isset($customer->province_id) ? $customer->province_id : old('province_id') }}";
        var district_id = "{{ isset($customer->district_id) ? $customer->district_id : old('district_id') }}";
        var ward_id = "{{ isset($customer->ward_id) ? $customer->ward_id : old('ward_id') }}";
    </script>

    <!--datatable css-->
    <link href="{{ asset('frontend/bootstrap5/datatable/dataTables.bootstrap5.min.css') }}" rel="stylesheet"
        type="text/css" />
    <!--datatable responsive css-->
    <link href="{{ asset('frontend/bootstrap5/datatable/responsive.bootstrap.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('frontend/bootstrap5/datatable/buttons.dataTables.min.css') }}" rel="stylesheet"
        type="text/css" />

    <script src="{{ asset('frontend/bootstrap5/datatable/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('frontend/bootstrap5/datatable/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('frontend/bootstrap5/datatable/dataTables.responsive.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#listOrderTable').DataTable({
                //pageLength: 5,
                //lengthMenu: [5, 10, 25, 50, 100],
                language: {
                    // Thay đổi văn bản của nút Show entries
                    lengthMenu: "Hiển thị _MENU_ mục trên mỗi trang",

                    // Thay đổi văn bản của thanh tìm kiếm
                    search: "Tìm kiếm:",

                    // Thay đổi văn bản của thông báo hiển thị số lượng mục
                    info: "Hiển thị từ _START_ đến _END_ của _TOTAL_ mục",

                    // Thay đổi văn bản của thông báo khi không có dữ liệu
                    infoEmpty: "Hiển thị 0 đến 0 của 0 mục",

                    // Thay đổi văn bản của thông báo khi tìm kiếm không có kết quả
                    infoFiltered: "(lọc từ _MAX_ tổng số mục)",

                    // Thay đổi văn bản của nút Previous và Next
                    paginate: {
                        previous: "«", // Thay đổi văn bản nút Previous
                        next: "»" // Thay đổi văn bản nút Next
                    }
                }
            });
        })
    </script>

    <div class="opacity_popupDetailOrder"></div>
    <div class="popupDetailOrder"></div>

@endsection
