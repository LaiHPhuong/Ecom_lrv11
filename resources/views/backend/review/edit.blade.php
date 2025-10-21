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

<form action="{{ route('review.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-8">
            <div class="card mb-3">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Họ tên</label>
                        <input type="text" name="fullname" placeholder="Họ tên"
                            value="{{ old('fullname', $data->fullname ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Số điện thoại</label>
                        <input type="text" name="phone" placeholder="Số điện thoại"
                            value="{{ old('phone', $data->phone ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="text" name="email" placeholder="Email"
                            value="{{ old('email', $data->email ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Điểm đánh giá</label>
                        <select class="form-select" name="score" style="width: 100px;">
                            @for ($i = 1; $i <= 5; $i++)
                                <option @if (old('score', $data->score ?? '1') == $i) selected @endif value="{{ $i }}">
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Mô tả</label>
                        <textarea name="description" rows="4" class="form-control" id="description">{{ old('description', $data->description ?? '') }}</textarea>
                    </div>

                </div>
            </div>

            {{-- Thư viện ảnh --}}
            <div class="card mb-3">
                <div class="card-body box_album">

                    @php
                        $album = json_decode($data->album);
                    @endphp
                    <div class="title">
                        <h5>
                            Thư viện ảnh
                        </h5>
                        <a href="" class="btn btn-info upload_picture">
                            <i class="fa fa-upload"></i> Chọn ảnh
                        </a>
                    </div>
                    <div class="click_upload_album {{ isset($album) ? 'hiddenAlbum' : '' }}">
                        <a href="" class="upload_picture">
                            <img src="build/img/icon_multipleImage.png">
                        </a>
                        <span class="note">
                            Sử dụng nút "Chọn ảnh" hoặc click vào đây để thêm hình ảnh
                        </span>
                        <input type="hidden" name="album" value="" class="form-control">
                    </div>

                    <div class="list_album {{ isset($album) ? '' : 'hiddenAlbum' }}">
                        <ul id="sortable" class="data-album sortui ui-sortable">

                            @if (isset($album))
                                @foreach ($album as $val)
                                    <li class="ui-state-default">
                                        <div class="thumb">
                                            <span class="img-scaledown">
                                                <img src="{{ $val }}" alt="{{ $val }}">
                                                <input type="hidden" name="album[]" value="{{ $val }}"
                                                    class="form-control">
                                            </span>
                                            <span class="delete_image">
                                                <i class="ri-delete-bin-line"></i>
                                            </span>
                                        </div>
                                    </li>
                                @endforeach
                            @endif

                        </ul>
                    </div>

                </div>
            </div>

        </div>

        <div class="col-xxl-4">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Đối tượng</label>
                        <input type="text" name="product_id" class="form-control"
                            value="{{ $data->M_products->name }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label>Trả lời cho</label>
                        <span class="notice">
                            (Nếu là bình luận gốc thì chọn nhóm ROOT)
                        </span>
                        <select class="form-control setupSelect2" name="parent_id">
                            <option value="0">
                                [ROOT]
                            </option>
                            @if ($review)
                                @foreach ($review as $key => $item)
                                    @include('backend.review.option', [
                                        'review' => $item,
                                        'prefix' => '',
                                    ])
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Tình trạng</label>
                        <select class="form-select" name="publish">
                            <option @if (old('publish', $data->publish ?? '') == '0') selected @endif value="0">
                                Chưa xuất bản
                            </option>
                            <option @if (old('publish', $data->publish ?? '') == '1') selected @endif value="1">
                                Đã xuất bản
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
