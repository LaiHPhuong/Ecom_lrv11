@include(
'backend.home.components.breadcrumb', 
[
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb']
]
)

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">
                    Danh sách
                </h4>

                <div class="btn-group">
                    <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown"
                        data-bs-display="static" aria-expanded="true">
                        <i class="ri-settings-5-line"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-lg-end" data-bs-popper="static">
                        <li>
                            <a href="#" class="dropdown-item changeStatusAll" data-field="publish"
                                data-model="User" data-value="1">
                                Xuất bản tất cả
                            </a>
                        </li>
                        <li>
                            <a href="#" class="dropdown-item changeStatusAll" data-field="publish"
                                data-model="User" data-value="0">
                                Hủy xuất bản tất cả
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card-body">
                <!-- FILTER -->
                @include('backend.user.filter')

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
                                <th scope="col" class="w100center">
                                    Hình ảnh
                                </th>
                                <th scope="col">
                                    Họ tên
                                </th>
                                <th scope="col">
                                    Vai trò
                                </th>
                                <th scope="col">
                                    Quyền
                                </th>
                                <th scope="col" class="w100center">
                                    Trạng thái
                                </th>
                                <th scope="col" class="w100center">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @if (isset($users) && is_object($users))
                                @foreach ($users as $key => $item)
                                    <tr>
                                        <td style="width:50px;text-align:center;">
                                            <input type="checkbox" name="checkAll" value="{{ $item->id }}"
                                                class="input-checkbox checkBoxItem">
                                        </td>
                                        <td style="text-align:center;">
                                            {{ $item->id }}
                                        </td>
                                        <td>
                                            <span>
                                                <img
                                                    src="{{ isset($item->image) ? $item->image : 'build/img/no_image.jpg' }}">
                                            </span>
                                        </td>
                                        <td>
                                            <div class="name_title">
                                                <a href="{{ route('user.edit', $item->id) }}" class="text-info">
                                                    {{ $item->name }}
                                                </a>
                                            </div>

                                            Email: {{ $item->email }}
                                        </td>
                                        <td>
                                            <div class="gridRoleIndex">
                                                @foreach ($item->M_roles as $role)
                                                    <div>
                                                        {{$role->name}}
                                                     </div>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            <div class="gridPermissionIndex">
                                                @foreach ($item->permissions as $per)
                                                    <div>
                                                        {{$per->name}}
                                                     </div>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="w100center js-switch-{{ $item->id }}">
                                            <input type="checkbox" class="js-switch status"
                                                value="{{ $item->publish }}"
                                                {{ $item->publish == 1 ? 'checked' : '' }} data-field="publish"
                                                data-model="User" data-modelId="{{ $item->id }}">
                                        </td>
                                        <td>
                                            <a href="{{ route('user.edit', $item->id) }}" class="btn btn-info">
                                                <i class="ri-edit-2-line"></i>
                                            </a>
                                            {{-- <a href="{{ route('user.delete', $item->id) }}" class="btn btn-danger">
                                                <i class="ri-delete-bin-line"></i>
                                            </a> --}}
                                            <a href="{{ route('user.destroy', $item->id) }}"
                                                class="btn btn-danger confirmationDelete">
                                                <i class="ri-delete-bin-line"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

                {{ $users->links('pagination::bootstrap-5') }}

            </div>
        </div>
    </div>
</div>
