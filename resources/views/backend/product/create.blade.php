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

<form action="{{ route('product.store') }}" method="post" enctype="multipart/form-data">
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
                                        value="{{ old('translations.' . $item->id . '.name') }}"
                                        class="form-control {{ $item->id == 1 ? 'name_seoPreview' : '' }}">
                                </div>

                                <div class="mb-3">
                                    <label>Mô tả ({{ $item->code }})</label>
                                    <textarea name="translations[{{ $item->id }}][description]" rows="4" class="form-control ck-editor"
                                        id="description_{{ $item->code }}" data-height="200">{{ old('translations.' . $item->id . '.description') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Nội dung ({{ $item->code }})</label>
                                    <br>
                                    <a href="" class="btn btn-info multipleUploadImageCkeditor"
                                        data-taget="ckContent_{{ $item->code }}">
                                        <i class="fa fa-upload"></i> Chọn nhiều ảnh
                                    </a>
                                    <textarea name="translations[{{ $item->id }}][content]" rows="4" class="form-control ck-editor"
                                        id="ckContent_{{ $item->code }}" data-height="300">{{ old('translations.' . $item->id . '.content') }}</textarea>
                                </div>
                            </div>
                        @endforeach

                    </div>

                </div>
            </div>

            {{-- Thư viện ảnh --}}
            <div class="card mb-3">
                <div class="card-body box_album">

                    <div class="title">
                        <h5>
                            Thư viện ảnh
                        </h5>
                        <a href="" class="btn btn-info upload_picture">
                            <i class="ri-upload-2-line"></i> Chọn ảnh
                        </a>
                    </div>

                    <div class="click_upload_album">
                        <a href="" class="upload_picture">
                            <img src="build/img/icon_multipleImage.png">
                        </a>
                        <span class="note">
                            Sử dụng nút "Chọn ảnh" hoặc click vào đây để thêm hình ảnh
                        </span>
                        <input type="hidden" name="album" value="" class="form-control">
                    </div>
                    <div class="list_album">
                        <ul id="sortable" class="list_album data-album sortui ui-sortable">

                        </ul>
                    </div>

                </div>
            </div>

            {{-- Sản phẩm biến thể --}}
            <div class="card mb-3">
                <div class="card-body box_album">
                    @include('backend.product.variant')
                </div>
            </div>

            {{-- Cấu hình SEO --}}
            <div class="card mb-3">
                <div class="card-body box_seo">

                    <h5>
                        Cấu hình seo
                    </h5>
                    <div class="mb-3">
                        <div class="flex_wrap">
                            <label>Meta title</label>
                            <span>0 ký tự</span>
                        </div>

                        <input type="text" name="meta_title" value="{{ old('meta_title') }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <div class="flex_wrap">
                            <label>Meta description</label>
                            <span>0 ký tự</span>
                        </div>
                        <textarea name="meta_description" rows="4" class="form-control meta_description">{{ old('meta_description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Meta keyword</label>
                        <input type="text" name="meta_keyword" value="{{ old('meta_keyword') }}"
                            class="form-control">
                    </div>

                </div>
            </div>

        </div>

        <div class="col-xxl-4">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Đường dẫn</label>
                        <input type="text" name="canonical" placeholder="canonical" value="{{ old('canonical') }}"
                            class="form-control canonical_seoPreview" id="canonical">
                    </div>

                    <div class="mb-3">
                        <label>
                            Danh mục
                        </label>
                        <select class="form-control setupSelect2" name="product_category_id">
                            @if ($dropdown)
                                @foreach ($dropdown as $key => $item)
                                    <option @if (old('product_category_id') == $key) selected @endif
                                        value="{{ $key }}">
                                        {{ $item }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>
                            Danh mục phụ
                        </label>
                        <select multiple class="form-control setupSelect2 setupSelect2category" name="category[]">
                            @if ($dropdown)
                                @foreach ($dropdown as $key => $item)
                                    <option @if (is_array(old('category')) && in_array($key, old('category'))) selected @endif
                                        value="{{ $key }}">
                                        {{ $item }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="col-6">
                                <label>Hình ảnh</label>
                                <span class="image image-target">
                                    <img src="build/img/image_upload.png" class="img-fluid" alt="Upload Image">
                                </span>
                                <input class="form-control" type="hidden" name="image" value="">
                            </div>

                            <div class="col-6">
                                <label>Icon (Ảnh 2)</label>
                                <span class="image image-target">
                                    <img src="build/img/image_upload.png" class="img-fluid" alt="Upload Icon">
                                </span>
                                <input class="form-control" type="hidden" name="icon" value="">
                            </div>
                        </div>
                    </div>

                    {{-- Giá --}}
                    <div class="mb-3">
                        <label>
                            Mã sản phẩm
                        </label>
                        <input type="text" name="code" placeholder="Mã sản phẩm"
                            value="{{ old('code') ? old('code') : time() }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>
                            Xuất xứ
                        </label>
                        <input type="text" name="made_in" placeholder="Xuất xứ" value="{{ old('made_in') }}"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="col-6">
                                <label>
                                    Giá niêm yết
                                </label>
                                <input type="text" name="price" placeholder="Giá niêm yết"
                                    value="{{ old('price') ? old('price') : '0' }}" class="form-control int">
                            </div>

                            <div class="col-6">
                                <label>
                                    Giá khuyến mãi
                                </label>
                                <input type="text" name="sale_price" placeholder="Giá khuyến mã"
                                    value="{{ old('sale_price') ? old('sale_price') : '0' }}"
                                    class="form-control int">
                            </div>
                        </div>
                    </div>

                    {{-- Tình trạng / theo dõi --}}
                    <div class="mb-3">
                        <div class="d-flex gap-2">
                            <div class="col-6">
                                <label>Tình trạng</label>
                                <select class="form-select w-100" name="publish">
                                    <option selected="" value="1">
                                        Đã xuất bản
                                    </option>
                                    <option value="0">
                                        Chưa xuất bản
                                    </option>
                                </select>
                            </div>

                            <div class="col-6">
                                <label>Theo dõi</label>
                                <select class="form-select w-100" name="follow">
                                    <option selected="" value="1">
                                        Theo dõi
                                    </option>
                                    <option value="2">
                                        Chặn
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Sắp xếp</label>
                        <input type="text" name="order" placeholder="Sắp xếp"
                            value="{{ old('order') ? old('order') : '0' }}" class="form-control">
                    </div>

                    <button class="btn btn-success" name="send">
                        <i class="ri-add-fill"></i> Thêm mới
                    </button>

                </div>
            </div>
        </div>

    </div>
</form>
