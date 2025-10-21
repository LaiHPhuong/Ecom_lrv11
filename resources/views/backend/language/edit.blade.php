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

<form action="{{ route('language.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-8">
            <div class="card mb-3">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Tiêu đề</label>
                        <input type="text" name="name" placeholder="Tiêu đề"
                            value="{{ old('name', $data->name ?? '') }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Code</label>
                        <input type="text" name="code" placeholder="code"
                            value="{{ old('code', $data->code ?? '') }}" class="form-control">
                    </div>

                </div>
            </div>

        </div>

        <div class="col-xxl-4">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3">
                        <label>Hình ảnh</label>
                        <span class="image image-target">
                            @if ($data->flag_icon)
                                <img src="{{ $data->flag_icon }}">
                            @else
                                <img src="build\img\image_upload.png">
                            @endif
                        </span>
                        <input class="form-control" type="hidden" name="flag_icon"
                            value="{{ old('flag_icon', $data->flag_icon ?? '') }}">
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
