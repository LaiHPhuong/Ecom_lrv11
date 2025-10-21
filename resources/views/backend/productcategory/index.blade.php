@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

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
                                data-model="ProductCategory" data-value="1">
                                Xuất bản tất cả
                            </a>
                        </li>
                        <li>
                            <a href="#" class="dropdown-item changeStatusAll" data-field="publish"
                                data-model="ProductCategory" data-value="0">
                                Hủy xuất bản tất cả
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card-body">
                <!-- FILTER -->
                @include('backend.productcategory.filter')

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

                                <th style="width:50px;text-align:center;">
                                    Hình ảnh
                                </th>

                                <th scope="col">
                                    Tiêu đề
                                </th>

                                <th scope="col" style="width:130px;text-align:center;">
                                    Ngày đăng
                                </th>
                                <th scope="col" style="width:130px;text-align:center;">
                                    Cập nhật cuối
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
                                            <span>
                                                <img
                                                    src="{{ isset($item->image) ? $item->image : 'build/img/no_image.jpg' }}">
                                            </span>
                                        </td>

                                        <td>
                                            <div class="name_title">
                                                <a href="{{ route('productcategory.edit', $item->id) }}"
                                                    class="text-info">
                                                    {{ str_repeat('|-----', $item->level > 0 ? $item->level - 1 : 0) . $item->name }}
                                                </a>
                                            </div>

                                            <i>
                                                Canonical: {{ $item->canonical }}
                                            </i>
                                        </td>

                                        <td>
                                            {{ convertDateTime($item->created_at) }}
                                        </td>
                                        <td>
                                            {{ convertDateTime($item->updated_at) }}
                                        </td>

                                        <td class="w100center js-switch-{{ $item->id }}">
                                            <input type="checkbox" class="js-switch status" value="{{ $item->publish }}"
                                                {{ $item->publish == 1 ? 'checked' : '' }} data-field="publish"
                                                data-model="ProductCategory" data-modelId="{{ $item->id }}">
                                        </td>
                                        <td class="w100center">
                                            <a href="{{ route('productcategory.edit', $item->id) }}"
                                                class="btn btn-info">
                                                <i class="ri-edit-2-line"></i>
                                            </a>
                                            <a href="{{ route('productcategory.destroy', $item->id) }}"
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
