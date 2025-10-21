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

<form action="{{ route('review.store') }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-8">
            <div class="card mb-3">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Họ tên</label>
                        <input type="text" name="fullname" placeholder="Họ tên" value="{{ old('fullname') }}"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Số điện thoại</label>
                        <input type="text" name="phone" placeholder="Số điện thoại" value="{{ old('phone') }}"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="text" name="email" placeholder="Email" value="{{ old('email') }}"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Điểm đánh giá</label>
                        <select class="form-select" name="score" style="width: 100px;">
                            @for ($i = 1; $i <= 5; $i++)
                                <option @if (old('score') == $i) selected @endif value="{{ $i }}">
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Mô tả</label>
                        <textarea name="description" rows="4" class="form-control" id="description">{{ old('description') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="card">
                <div class="card-body box_album">

                    <div class="title">
                        <h5>
                            Thư viện ảnh
                        </h5>
                        <a href="" class="btn btn-info upload_picture">
                            <i class="fa fa-upload"></i> Chọn ảnh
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

        </div>

        <div class="col-xxl-4">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Đối tượng sản phẩm</label>
                        <select class="form-control setupSelect2" name="product_id" id="objectReview">
                            <option value="0">
                                [Chọn sản phẩm]
                            </option>
                            @if ($product)
                                @foreach ($product as $key => $item)
                                    <option @if (old('product_id') == $item->id) selected @endif
                                        value="{{ $item->id }}">
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Trả lời cho</label>
                        <span class="notice">
                            (Nếu là bình luận gốc thì chọn nhóm ROOT)
                        </span>
                        <select class="form-control setupSelect2" name="parent_id" id="replyReview">
                            <option value="0">
                                [ROOT]
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Tình trạng</label>
                        <select class="form-select" name="publish">
                            <option value="1">
                                Đã xuất bản
                            </option>
                            <option selected value="0">
                                Chưa xuất bản
                            </option>
                        </select>
                    </div>

                    <button class="btn btn-success" name="send">
                        <i class="ri-add-fill"></i> Thêm mới
                    </button>

                </div>
            </div>
        </div>

    </div>
</form>
