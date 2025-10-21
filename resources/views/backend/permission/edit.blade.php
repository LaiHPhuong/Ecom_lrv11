@include(
'backend.home.components.breadcrumb', 
[
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb']
]
)

<form action="{{ route('permission.update', $data->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-xxl-6">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label>Tên quyền</label>
                        <input type="text" name="name" placeholder="Tên quyền"
                            value="{{ old('name', $data->name ?? '') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-6">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label>Permission</label>
                        <input type="text" name="permission" placeholder="post.index"
                            value="{{ old('name', $data->permission ?? '') }}" class="form-control">
                    </div>

                    <button class="btn btn-info" name="send">
                        <i class="ri-edit-2-line"></i> Cập nhật
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
