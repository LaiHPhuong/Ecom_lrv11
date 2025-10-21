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
            </div>

            <div class="card-body">
                <!-- FILTER -->
                @include('backend.permission.filter')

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
                                <th scope="col">
                                    Tiêu đề
                                </th>
                                <th scope="col">
                                    Permission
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
                                            {{ $item->name }}
                                        </td>
                                        <td>
                                            {{ $item->permission }}
                                        </td>
                                        <td>
                                            <a href="{{ route('permission.edit', $item->id) }}" class="btn btn-info">
                                                <i class="ri-edit-2-line"></i>
                                            </a>
                                            <a href="{{ route('permission.destroy', $item->id) }}"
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

                {{ $data->links('pagination::bootstrap-5') }}

            </div>
        </div>
    </div>
</div>
