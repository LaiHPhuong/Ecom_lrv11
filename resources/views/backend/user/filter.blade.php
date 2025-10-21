<form action="{{ route('user.index') }}" method="get" enctype="multipart/form-data">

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
                                Publish
                            </option>
                            <option {{ $publish_filter == 2 ? 'selected' : '' }} value="2">
                                UnPublish
                            </option>
                        </select>
                    </div>

                    <div class="div_setupSelect2">
                        @php
                            $user_category_id = request('user_category_id') ?: old('user_category_id');
                        @endphp
                        <select class="form-control form-select setupSelect2" name="user_category_id">
                            <option value="0">
                                Chọn nhóm thành viên
                            </option>
                            <option {{ $user_category_id == 1 ? 'selected' : '' }} value="1">
                                Quản trị viên
                            </option>
                            <option {{ $user_category_id == 2 ? 'selected' : '' }} value="2">
                                Thành viên
                            </option>
                        </select>
                    </div>

                    @php
                        //Tìm kiếm sử dụng hàm kế thừa BaseRepository thêm vào UserRepository thêm orWhere
                    @endphp

                    <input type="text" name="keyword" value="{{ request('keyword') ?: old('keyword') }}"
                        placeholder="Nhập từ khóa tìm kiếm" class="form-control">

                    <button class="btn btn-primary">
                        <i class="ri-search-line"></i> Tìm kiếm
                    </button>
                </div>

                <a href="{{ route('user.create') }}" class="btn btn-success">
                    <i class="ri-add-fill"></i> Thêm mới
                </a>

            </div>

        </div>
    </div>
</form>
