<form action="{{ route('attribute.index') }}" method="get" enctype="multipart/form-data">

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

            <div class="gridright_filter">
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
                            $attribute_id = request('attribute_id') ?: old('attribute_id');
                        @endphp
                        <select class="form-control form-select setupSelect2" name="attribute_id">
                            @if ($dropdown)
                                @foreach ($dropdown as $key => $item)
                                    <option @if ($attribute_id == $item->id) selected @endif
                                        value="{{ $item->id }}">
                                        {{ $item->name }}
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

                @if (Auth::user()->hasPermission('attribute.create'))
                    <a href="{{ route('attribute.create') }}" class="btn btn-success">
                        <i class="ri-add-fill"></i> Thêm mới
                    </a>
                @endif
            </div>

        </div>
    </div>
</form>
