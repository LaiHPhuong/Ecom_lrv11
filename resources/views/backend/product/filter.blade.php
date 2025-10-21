<form action="{{ route('product.index') }}" method="get" enctype="multipart/form-data">

    <div class="box_filter">
        <div class="flex_boxfilter">
            @php
                $perpage = request('perpage') ?: old('perpage');
            @endphp
            <div class="div_setupSelect2">
                <select class="form-control form-select setupSelect2" name="perpage">
                    <option {{ $perpage == 20 ? 'selected' : '' }} value="20">
                        20 bản ghi
                    </option>
                    <option {{ $perpage == 40 ? 'selected' : '' }} value="40">
                        40 bản ghi
                    </option>
                    <option {{ $perpage == 60 ? 'selected' : '' }} value="60">
                        60 bản ghi
                    </option>
                    <option {{ $perpage == 80 ? 'selected' : '' }} value="80">
                        80 bản ghi
                    </option>
                </select>
            </div>


            <div class="search_action">
                <div class="div_setupSelect2">
                    @php
                        $publish_filter = request('publish_filter') ?: old('publish_filter');
                    @endphp

                    <select class="form-control form-select setupSelect2" name="publish_filter">
                        <option value="-1">
                            Chọn tình trạng
                        </option>
                        <option {{ $publish_filter == 1 ? 'selected' : '' }} value="1">
                            Đã xuất bản
                        </option>
                        <option {{ $publish_filter == 2 ? 'selected' : '' }} value="2">
                            Chưa xuất bản
                        </option>
                    </select>
                </div>

                <div class="div_setupSelect2">
                    @php
                        $product_category_id = request('product_category_id') ?: old('product_category_id');
                    @endphp
                    <select class="form-control form-select setupSelect2" name="product_category_id">
                        @if ($dropdown)
                            @foreach ($dropdown as $key => $item)
                                <option @if ($product_category_id == $key) selected @endif value="{{ $key }}">
                                    {{ $item }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <input type="text" name="keyword" value="{{ request('keyword') ?: old('keyword') }}"
                    placeholder="Nhập từ khóa tìm kiếm" class="form-control">

                <button class="btn btn-primary">
                    <i class="ri-search-line"></i> Tìm kiếm
                </button>
            </div>

        </div>
    </div>
</form>

<div class="d-flex align-items-center justify-content-between mb-3">

    <div class="btn-group">
        <button type="button" class="btn btn-outline-secondary btn-border dropdown-toggle" data-bs-toggle="dropdown"
            data-bs-display="static" aria-expanded="true">
            Hành động
        </button>
        <ul class="dropdown-menu" data-bs-popper="static">
            <li>
                <a href="#" class="dropdown-item changeStatusAll" data-field="publish" data-model="Product"
                    data-value="1">
                    Xuất bản
                </a>
            </li>
            <li>
                <a href="#" class="dropdown-item changeStatusAll" data-field="publish" data-model="Product"
                    data-value="0">
                    Hủy xuất bản
                </a>
            </li>
            <li>
                @if (Auth::user()->hasPermission('product.del'))
                    <a href="#" class="dropdown-item deleteAll" data-field="deleted_at" data-model="Product"
                        data-value="{{ date('Y-m-d H:i:s') }}">
                        Bỏ vào thùng rác
                    </a>
                @endif
            </li>
        </ul>
    </div>

    <div>
        <a href="{{ route('product.trash') }}" class="btn btn-danger" target="_blank">
            <i class="ri-delete-bin-line"></i> Thùng rác
        </a>

        @if (Auth::user()->hasPermission('product.create'))
            <a href="{{ route('product.create') }}" class="btn btn-success">
                <i class="ri-add-fill"></i> Thêm mới
            </a>
        @endif
    </div>

</div>
