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
                                data-model="Review" data-value="1">
                                Xuất bản tất cả
                            </a>
                        </li>
                        <li>
                            <a href="#" class="dropdown-item changeStatusAll" data-field="publish"
                                data-model="Review" data-value="0">
                                Hủy xuất bản tất cả
                            </a>
                        </li>

                        {{-- if (Gate::denies('modules', 'review.create')) --}}
                        {{-- @if (Auth::user()->hasPermission('review.del')) --}}
                        <a href="#" class="dropdown-item deleteStatusAll" data-field="publish" data-model="Review"
                            data-value="0">
                            Xoá tất cả
                        </a>
                        {{-- @endif --}}
                    </ul>
                </div>
            </div>

            <div class="card-body">
                <!-- FILTER -->
                @include('backend.review.filter')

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
                                    Người gửi
                                </th>
                                <th scope="col">
                                    Nội dung
                                </th>
                                <th scope="col">
                                    Điểm
                                </th>
                                <th scope="col">
                                    Đối tượng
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
                                    @include('backend.review.row', [
                                        'review' => $item,
                                        'level' => 0,
                                    ])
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
