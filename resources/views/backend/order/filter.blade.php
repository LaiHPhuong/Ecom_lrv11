<form action="{{ route('order.index') }}" method="get" enctype="multipart/form-data">

    <div class="box_filter">
        <div class="flex_boxfilter">

            <div style="display: flex;grid-gap: 10px;">
                <div class="div_setupSelect2">
                    @php
                        $perpage = request('perpage') ?: old('perpage');
                    @endphp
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

                <div>
                    <input type="type" name="created_at" value="{{ request('created_at') ?: old('created_at') }}"
                        placeholder="Click chọn ngày" class="form-control rangepicker" style="width: max-content;">
                </div>

            </div>

            <div class="gridright_filter">
                <div class="search_action">
                    <div class="div_setupSelect2">
                        @php
                            $status = request('status') ?: old('status');
                        @endphp
                        <select class="form-control form-select setupSelect2" name="status">
                            <option value="">
                                [Chọn tình trạng]
                            </option>
                            @foreach (config('define.backend_model')['status_payment'] as $key => $val)
                                <option @if ($val['key'] == $status) selected @endif value="{{ $val['key'] }}">
                                    {{ $val['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="text" name="keyword" value="{{ request('keyword') ?: old('keyword') }}"
                        placeholder="Nhập từ khóa tìm kiếm" class="form-control">

                    <button class="btn btn-primary">
                        <i class="ri-search-line"></i> Tìm kiếm
                    </button>
                </div>

                {{-- @if (Auth::user()->hasPermission('order.create'))
                    <a href="{{ route('order.create') }}" class="btn btn-danger">
                        <i class="ri-add-fill"></i> Thêm mới
                    </a>
                @endif --}}
            </div>

        </div>
    </div>
</form>
