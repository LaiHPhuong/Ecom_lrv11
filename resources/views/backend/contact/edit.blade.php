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

<form action="{{ route('contact.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-9">
            <div class="card">
                <div class="card-body">


                    <div class="mb-3">
                        <label>
                            Họ tên
                        </label>
                        <input type="text" name="fullname" placeholder="Họ tên"
                            value="{{ old('fullname', $data->fullname ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>
                            Số điện thoại
                        </label>
                        <input type="text" name="phone" placeholder="Số điện thoại"
                            value="{{ old('phone', $data->phone ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>
                            Email
                        </label>
                        <input type="text" name="email" placeholder="Email"
                            value="{{ old('email', $data->email ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>
                            Địa chỉ
                        </label>
                        <input type="text" name="address" placeholder="Địa chỉ"
                            value="{{ old('address', $data->address ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>
                            Nội dung
                        </label>
                        <textarea name="description" rows="4" class="form-control" id="description">{{ old('description', $data->description ?? '') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-xxl-3">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Tình trạng</label>

                        <select class="form-select" name="publish">
                            <option @if (old('publish', $data->publish ?? '') == '1') selected @endif value="1">
                                Đã xuất bản
                            </option>
                            <option @if (old('publish', $data->publish ?? '') == '0') selected @endif value="0">
                                Chưa xuất bản
                            </option>
                        </select>
                    </div>

                    <button class="btn btn-info" name="send">
                        <i class="ri-edit-2-line"></i> Cập nhật
                    </button>


                </div>
            </div>
        </div>
    </div>
</form>
