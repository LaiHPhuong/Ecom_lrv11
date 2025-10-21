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

<form action="{{ route('attribute.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-8">
            <div class="card mb-3">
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

                                <div class="mb-3">
                                    <label>Tiêu đề ({{ $item->code }})</label>
                                    <input type="text" name="translations[{{ $item->id }}][name]"
                                        value="{{ old('translations.' . $item->id . '.name', $translations[$item->id]->name ?? '') }}"
                                        class="form-control {{ $item->id == 1 ? 'name_seoPreview' : '' }} ">
                                </div>

                                <div class="mb-3">
                                    <label>Mô tả ({{ $item->code }})</label>
                                    <textarea name="translations[{{ $item->id }}][description]" rows="4" class="form-control ck-editor"
                                        id="description_{{ $item->code }}" data-height="200">{{ old('translations.' . $item->id . '.description', $translations[$item->id]->description ?? '') }}</textarea>
                                </div>

                            </div>
                        @endforeach
                    </div>

                </div>
            </div>

        </div>

        <div class="col-xxl-4">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Đường dẫn</label>
                        <input type="text" name="canonical" placeholder="canonical"
                            value="{{ old('canonical', $data->canonical ?? '') }}"
                            class="form-control canonical_seoPreview">
                    </div>

                    <div class="mb-3">
                        <label>
                            Danh mục
                        </label>
                        <select class="form-control setupSelect2" name="attribute_category_id">
                            <option value="0">Chọn thuộc tính</option>
                            @if ($dropdown)
                                @foreach ($dropdown as $key => $item)
                                    <option @if (old('attribute_category_id', $data->attribute_category_id ?? '') == $item->id) selected @endif
                                        value="{{ $item->id }}">
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Hình ảnh</label>
                        <span class="image image-target">
                            @if ($data->image)
                                <img src="{{ $data->image }}">
                            @else
                                <img src="build\img\image_upload.png">
                            @endif
                        </span>
                        <input class="form-control" type="hidden" name="image"
                            value="{{ old('image', $data->image ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label>Tình trạng</label>
                        <select class="form-select" name="publish">
                            <option @if (old('publish', $data->publish ?? '') == '1') selected @endif value="1">
                                Đã xuất bản
                            </option>
                            <option @if (old('publish', $data->publish ?? '') == '0') selected @endif value="0">
                                Chưa xuất bản
                            </option>
                        </select>
                    </div>

                    <button class="btn btn-info" name="send">
                        <i class="ri-edit-2-line"></i> Cập nhật
                    </button>

                </div>
            </div>
        </div>
    </div>
</form>
