<form action="{{ route('permission.index') }}" method="get" enctype="multipart/form-data">

    <div class="box_filter">
        <div class="flex_boxfilter">
            @php
                $perpage = request('perpage') ?: old('perpage');
            @endphp
            <div class="div_setupSelect2">
                <select class="form-control setupSelect2" name="perpage">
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

                    @php
                        //Tìm kiếm sử dụng hàm kế thừa BaseRepository thêm vào UserRepository thêm orWhere
                    @endphp

                    <input type="text" name="keyword" value="{{ request('keyword') ?: old('keyword') }}"
                    placeholder="Nhập từ khóa tìm kiếm" class="form-control">

                    <button class="btn btn-primary">
                        <i class="ri-search-line"></i> Tìm kiếm
                    </button>
                </div>

                <a href="{{ route('permission.create') }}" class="btn btn-success">
                    <i class="ri-add-fill"></i> Thêm mới
                </a>
            </div>

        </div>
    </div>
</form>
