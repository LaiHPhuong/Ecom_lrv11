@include(
'backend.home.components.breadcrumb', 
[
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb']
]
)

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

<form action="{{ route('permission.store') }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-6">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label>Tên quyền</label>
                        <input type="text" name="name" placeholder="Tên quyền" value="{{ old('name') }}"
                            class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-6">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label>Permission</label>
                        <input type="text" name="permission" placeholder="post.index" value="{{ old('permission') }}"
                            class="form-control">
                    </div>

                    <button class="btn btn-success" name="send">
                        <i class="ri-add-fill"></i> Thêm mới
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
