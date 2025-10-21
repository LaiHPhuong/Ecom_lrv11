<form action="{{ route('product.trash') }}" method="get" enctype="multipart/form-data">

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
                <a href="#" class="dropdown-item restoreAll" data-field="deleted_at" data-model="Product"
                    data-value="">
                    Khôi phục
                </a>

                <a href="#" class="dropdown-item trashForceDeleteAll" data-field="deleted_at" data-model="Product"
                    data-value="">
                    Xóa vĩnh viễn
                </a>
            </li>
        </ul>
    </div>

</div>
