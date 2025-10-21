@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

<!-- hiện tất cả lỗi validation trả về -->
@if ($errors->any())
    <ul style="list-style: none;padding: 0;">
        @foreach ($errors->all() as $error)
            <li class="alert alert-danger" role="alert">
                {{ $error }}
            </li>
        @endforeach
    </ul>
@endif

<form action="{{ route('slide.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-9">
            <div class="card">
                <div class="card-body">

                    <ul class="nav nav-pills arrow-navtabs nav-success bg-light mb-3" role="tablist">
                        @foreach ($list_languages as $key => $item)
                            <li class="nav-item" role="presentation">
                                <a class="nav-link {{ $current_language->code == $item->code ? 'active' : '' }}"
                                    data-bs-toggle="tab" href="#tab_{{ $item->code }}" role="tab"
                                    aria-selected="true">
                                    <span class="d-block d-sm-none"><i class="mdi mdi-home-variant"></i></span>
                                    <span class="d-none d-sm-block">
                                        {{ $item->name }}
                                        <img src="{{ $item->image }}" style="max-width: 20px;margin-left: 5px;">
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        @foreach ($list_languages as $key => $item)
                            <div class="tab-pane {{ $current_language->code == $item->code ? 'active' : '' }} seoPreview"
                                id="tab_{{ $item->code }}" role="tabpanel">

                                <div class="wrapper_headslide">
                                    <h4>
                                        Danh sách slides
                                    </h4>
                                    <button class="btn btn-info addSlide" data-languageId="{{ $item->id }}">
                                        Thêm slide
                                    </button>
                                </div>

                                <div class="slide_list sortui ui-sortable" id="sortable">

                                    @php
                                        $slides =
                                            old('translations.' . $item->id) ??
                                            ($flattenedTranslations[$item->id] ?? []);
                                        //dd($slides);
                                        // echo '<pre>';
                                        // print_r($slides);
                                        // echo '</pre>';
                                    @endphp

                                    <div class="slide_notication {{ count($slides) > 0 ? 'd-none' : '' }}">
                                        Danh sách đang trống, nhấp vào <span>"Thêm slide"</span> để thêm slide.
                                    </div>

                                    @if (is_array($slides) && count($slides))
                                        @foreach ($slides['image'] as $key => $val)
                                            @php
                                                $window = isset($slides['window'][$key])
                                                    ? $slides['window'][$key]
                                                    : '0';
                                            @endphp
                                            <div class="ui-state-default" style="">
                                                <div class="slide_item" data-languageId="{{ $item->id }}">
                                                    <div class="img_slide">
                                                        <span class="span_image">
                                                            <img src="{{ $val }}">
                                                            <input type="hidden"
                                                                name="translations[{{ $item->id }}][image][]"
                                                                value="{{ $val }}">
                                                        </span>
                                                        <span class="deleteSlide">
                                                            <i class="mdi mdi-trash-can"></i>
                                                        </span>
                                                        <span class="selectSlide">Chọn ảnh</span>
                                                    </div>
                                                    <div>
                                                        <div class="mb-3">
                                                            <label>Tiêu đề</label>
                                                            <input class="form-control" type="text"
                                                                placeholder="Tiêu đề"
                                                                name="translations[{{ $item->id }}][name][]"
                                                                value="{{ $slides['name'][$key] }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Mô tả</label>
                                                            <textarea class="form-control" name="translations[{{ $item->id }}][description][]">{{ $slides['description'][$key] }}</textarea>
                                                        </div>
                                                        <div class="flex_url_checkbox">
                                                            <input class="form-control" type="text"
                                                                placeholder="Tiêu đề nút"
                                                                name="translations[{{ $item->id }}][button][]"
                                                                value="{{ $slides['button'][$key] }}">

                                                            <input class="form-control" type="text" placeholder="URL"
                                                                name="translations[{{ $item->id }}][url][]"
                                                                value="{{ $slides['url'][$key] }}">

                                                            <div class="flex_checkbox setValueCheckbox">
                                                                <label for="window">Mở trong tab mới</label>
                                                                <div class="img_setValueCheckbox">
                                                                    @if ($window == 1)
                                                                        <img src='build/img/checked.png'>
                                                                    @else
                                                                        <img src='build/img/unchecked.png'>
                                                                    @endif
                                                                    <input type="hidden"
                                                                        name="translations[{{ $item->id }}][window][]"
                                                                        value="{{ $window }}" id="window">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>

        <div class="col-xxl-3">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label>Tên slide<span style="color: red;">(*)<span></label>
                        <input class="form-control" type="text" placeholder="URL" name="name"
                            value="{{ old('name', $data->name) }}">
                    </div>

                    <div class="mb-3">
                        <label>Từ khóa<span style="color: red;">(*)<span></label>
                        <input class="form-control" type="text" placeholder="URL" name="keyword"
                            value="{{ old('keyword', $data->keyword) }}">
                    </div>

                    <div class="mb-3">
                        <label>Mô tả</label>
                        <textarea class="form-control" name="description">{{ old('description', $data->description) }}</textarea>
                    </div>

                    <div class="mb-3 grid_slide_setting">
                        <label>Trạng thái</label>
                        <select class="form-control" name="publish">
                            <option value="1" @if (old('publish', $data->publish ?? '') == '1') selected @endif>
                                Đã xuất bản
                            </option>
                            <option value="0" @if (old('publish', $data->publish ?? '') == '0') selected @endif>
                                Chưa xuất bản
                            </option>
                        </select>
                    </div>

                    <div class="mb-3 grid_slide_setting">
                        <label>Chiều rộng <i class="fa fa-info-circle" aria-hidden="true"></i></label>
                        <div class="setting_input">
                            <input class="form-control" type="text" name="setting[width]"
                                value="{{ old('setting.width', $data->setting['width']) }}">
                            <span class="px">px</span>
                        </div>
                    </div>

                    <div class="mb-3 grid_slide_setting">
                        <label>Chiều cao</label>
                        <div class="setting_input">
                            <input class="form-control" type="text" name="setting[height]"
                                value="{{ old('setting.height', $data->setting['height']) }}">
                            <span class="px">px</span>
                        </div>
                    </div>

                    <div class="mb-3 grid_slide_setting">
                        <label>Tự động chạy</label>
                        <select class="form-control" name="setting[autoplay]">
                            <option value="1" @if (old('setting.autoplay', $data->setting['autoplay'] ?? '') == '1') selected @endif>
                                Bật
                            </option>
                            <option value="0" @if (old('setting.autoplay', $data->setting['autoplay'] ?? '') == '0') selected @endif>
                                Tắt
                            </option>
                        </select>
                    </div>

                    <div class="mb-3 grid_slide_setting">
                        <label>Mũi tên</label>
                        <div class="setting_input">
                            <label>
                                <input type="radio" name="setting[arrow]" value="1"
                                    {{ old('setting.arrow', $data->setting['arrow']) == 1 ? 'checked' : 'checked' }}>
                                Hiện
                            </label>
                            <br>
                            <label>
                                <input type="radio" name="setting[arrow]" value="0"
                                    {{ old('setting.arrow', $data->setting['arrow']) == 0 ? 'checked' : '' }}>
                                Ẩn
                            </label>
                        </div>
                    </div>

                    <div class="mb-3 grid_slide_setting">
                        <label>Điều hướng</label>
                        <div class="setting_input">
                            <label>
                                <input type="radio" name="setting[navigate]" value="1"
                                    {{ old('setting.navigate', $data->setting['navigate']) == 1 ? 'checked' : 'checked' }}>
                                Dấu chấm
                            </label>
                            <br>
                            <label>
                                <input type="radio" name="setting[navigate]" value="0"
                                    {{ old('setting.navigate', $data->setting['navigate']) == 0 ? 'checked' : '' }}>
                                Ảnh thumbnail
                            </label>
                        </div>
                    </div>

                    <button class="btn btn-info" name="send">
                        <i class="fa fa-plus"></i> Cập nhật
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
