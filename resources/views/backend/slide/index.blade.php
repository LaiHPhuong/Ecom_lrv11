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
                                data-model="Slide" data-value="1">
                                Xuất bản tất cả
                            </a>
                        </li>
                        <li>
                            <a href="#" class="dropdown-item changeStatusAll" data-field="publish"
                                data-model="Slide" data-value="0">
                                Hủy xuất bản tất cả
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card-body">
                <!-- FILTER -->
                @include('backend.slide.filter')

                <div class="">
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
                                    Từ khóa
                                </th>
                                <th scope="col" style="width: 15%;">
                                    Mô tả
                                </th>
                                <th scope="col" style="width: 40%;">
                                    Hình ảnh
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
                                            <div class="name_title">
                                                {{ $item->name }}
                                            </div>
                                        </td>
                                        <td>
                                            {{ $item->keyword }}
                                        </td>
                                        <td>
                                            {{ $item->description }}
                                        </td>
                                        <td>
                                            <ul class="sortui ui-sortable tableSlide_index" id="sortable">

                                                @php
                                                    $album = json_decode($item->album, true);
                                                @endphp

                                                @if (isset($album))
                                                    @foreach ($album['image'] as $key => $val)
                                                        <li class="ui-state-default">
                                                            <span class="image_slideindex">
                                                                <img src="{{ $val }}">
                                                            </span>
                                                            <div class="d-none">
                                                                <input type="text" name="slide[id][]"
                                                                    value="{{ $item->id }}">
                                                                <input type="text" name="slide[image][]"
                                                                    value="{{ $val }}">
                                                                <input type="text" name="slide[name][]"
                                                                    value="{{ $album['name'][$key] }}">
                                                                <input type="text" name="slide[description][]"
                                                                    value="{{ $album['description'][$key] }}">
                                                                <input type="text" name="slide[button][]"
                                                                    value="{{ $album['button'][$key] }}">
                                                                <input type="text" name="slide[url][]"
                                                                    value="{{ $album['url'][$key] }}">
                                                                <input type="text" name="slide[window][]"
                                                                    value="{{ $album['window'][$key] }}">
                                                            </div>
                                                        </li>
                                                    @endforeach
                                                @endif
                                            </ul>
                                        </td>

                                        <td>
                                            {{ convertDateTime($item->created_at) }}
                                        </td>
                                        <td>
                                            {{ convertDateTime($item->updated_at) }}
                                        </td>

                                        <td class="w100center js-switch-{{ $item->id }}">
                                            <input type="checkbox" class="js-switch status"
                                                value="{{ $item->publish }}"
                                                {{ $item->publish == 1 ? 'checked' : '' }} data-field="publish"
                                                data-model="Slide" data-modelId="{{ $item->id }}">
                                        </td>
                                        <td class="w100center">

                                            @if (Auth::user()->hasPermission('slide.edit'))
                                                <a href="{{ route('slide.edit', $item->id) }}" class="btn btn-info">
                                                    <i class="ri-edit-2-line"></i>
                                                </a>
                                            @endif

                                            @if (Auth::user()->hasPermission('slide.del'))
                                                <a href="{{ route('slide.destroy', $item->id) }}"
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
