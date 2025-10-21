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

<form action="{{ route('role.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-9">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label>Tên vai trò</label>
                        <input type="text" name="name" placeholder="Tên vai trò"
                            value="{{ old('name', $data->name ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Tóm tắt</label>
                        <textarea name="description" rows="4" class="form-control ck-editor description" id="description"
                            data-height="200">{{ $data->description }}</textarea>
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

        <div class="coll-xxl-12">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Chọn quyền</label>

                        <div class="gridPremission" style="border-bottom: 1px solid #ddd;margin-bottom: 15px;">
                            <div class="itemPremission">
                                <input class="form-check-input check_all" type="checkbox" name="" data-target="input_index">
                                <h4>
                                    Tất cả danh sách
                                </h4>
                            </div>
        
                            <div class="itemPremission">
                                <input class="form-check-input check_all" type="checkbox" name="" data-target="input_create">
                                <h4>
                                    Tất cả thêm
                                </h4>
                            </div>
        
                            <div class="itemPremission">
                                <input class="form-check-input check_all" type="checkbox" name="" data-target="input_edit">
                                <h4>
                                    Tất cả sửa
                                </h4>
                            </div>
        
                            <div class="itemPremission">
                                <input class="form-check-input check_all" type="checkbox" name="" data-target="input_del">
                                <h4>
                                    Tất cả xóa
                                </h4>
                            </div>
                        </div>

                        <div class="gridPremission">

                            @foreach ($permissions as $permission)
                            <div class="itemPremission">
    
                                @php
                                    $key_permission = explode('.', $permission->permission);
                                @endphp
    
                                <input class="form-check-input inputPermission {{ isset($key_permission[1]) ? 'input_'.$key_permission[1] : 'Default Value' }}" 
                                    type="checkbox" 
                                    name="permission[]" 
                                    value="{{ $permission->id }}" 
                                    {{ collect($data->M_permissions)->contains('id', $permission->id) ? 'checked' : '' }}
                                >
    
                                {{-- tìm trong mối quan hệ collect với bảng permissions nếu id bảng permission = $permission->id thì checked --}}
                                <h4>
                                    {{ $permission->name }}
                                    <span>
                                        ({{ $permission->permission }})
                                    </span>
                                </h4>
                            </div>
                            @endforeach
    
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>
</form>

<script>

    $(document).ready(function() {

        // click chọn tất cả
        $('.check_all').on('click', function() {
            let isChecked = $(this).prop("checked");
            let target = $(this).attr('data-target'); 

            $("." + target).prop("checked", isChecked);
        });

        // click từng cái
        $('.inputPermission').on('click', function() {
            // Lấy class của checkbox hiện tại (ngoài inputPermission)
            let target = $(this).attr('class').split(' ').find(c => c.startsWith('input_'));
            //console.log(target);
            // Kiểm tra xem tất cả checkbox trong nhóm này đã được chọn hay chưa
            let allChecked = $("." + target + ":checked").length === $("." + target).length;

            // Cập nhật trạng thái của checkbox "Chọn tất cả" cho nhóm này
            $(".check_all[data-target='" + target + "']").prop("checked", allChecked);
        });

    });

</script>
