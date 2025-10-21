@include(
'backend.home.components.breadcrumb', 
[
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb']
]
)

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

<form action="{{ route('user.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-8">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Họ tên</label>
                        <input type="text" name="name" placeholder="Họ tên"
                            value="{{ old('name', $data->name ?? '') }}" class="form-control">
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
        </div>

        <div class="col-xxl-4">
            <div class="card">
                <div class="card-body">

                    @php
                        $role_has = [];
                        if (isset($data)) {
                            foreach ($data->M_roles as $key => $value) {
                                $role_has[] = $value->id;
                            }
                        }
                    @endphp

                    <div class="mb-3">
                        <label>Vai trò</label>
                        <select multiple class="form-control setupSelect2 " name="role[]">
                            <option value="0">[Chọn vai trò]</option>
                            @foreach ($roles as $key => $role)
                                <option @if (is_array(old('role', isset($role_has) ? $role_has : [])) &&
                                            in_array($role->id, old('role', isset($role_has) ? $role_has : []))) selected @endif
                                        value="{{$role->id}}">
                                    {{$role->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @php
                        $permission_has = [];
                        if (isset($data)) {
                            foreach ($data->M_permissions as $key => $value) {
                                $permission_has[] = $value->id;
                            }
                        }
                    @endphp

                    <div class="mb-3">
                        <label>Quyền riêng</label>
                        <select multiple class="form-control setupSelect2 " name="permission[]">
                            <option value="0">[Chọn vai trò]</option>
                            @foreach ($permissions as $key => $per)
                                <option @if (is_array(old('permission', isset($permission_has) ? $permission_has : [])) &&
                                            in_array($per->id, old('permission', isset($permission_has) ? $permission_has : []))) selected @endif
                                        value="{{$per->id}}">
                                    {{$per->name}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3" style="width: 65%;">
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
