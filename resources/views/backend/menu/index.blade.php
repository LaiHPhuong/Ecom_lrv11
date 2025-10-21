@include('backend.home.components.breadcrumb', [
    'title' => $config['seo']['title'],
    'breadcrumb' => $config['seo']['breadcrumb'],
])

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">

                <div class="row">
                    <div class="col-xxl-4">

                        <button class="btn btn-info createMenuGroup" data-bs-toggle="modal"
                            data-bs-target="#createMenuGroup">
                            <i class="ri-add-fill"></i> Thêm nhóm menu
                        </button>

                        <hr>

                        <ul class="listGroupMenu">
                            @if (count($menuGroup))
                                @foreach ($menuGroup as $key => $item)
                                    <li class="itemGroupMenu" data-menuGroupId="{{ $item->id }}">
                                        <div class="name_itemGroupMenu">
                                            {{ $item->name }}
                                        </div>
                                        <div class="edit_itemGroupMenu">
                                            <i class=" ri-pencil-line"></i>
                                        </div>
                                        <div class="del_itemGroupMenu">
                                            <i class="ri-delete-bin-line"></i>
                                        </div>
                                    </li>
                                @endforeach
                            @else
                                <div class="alert alert-danger">
                                    Chưa có nhóm menu
                                </div>
                            @endif

                        </ul>

                        {{-- Modal tạo nhóm menu --}}
                        <div class="modal fade" id="createMenuGroup" tabindex="-1"
                            aria-labelledby="exampleModalgridLabel">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="createMenuGroup">
                                            📑 THÊM MỚI NHÓM MENU
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <form class="form form_createMenuGroup" action="" method="post"
                                            enctype="multipart/form-data">
                                            <div class="result_success"></div>
                                            <div class="mb-3">
                                                <label>
                                                    Tên nhóm menu
                                                </label>
                                                <input type="text" name="name" placeholder="Tên vị trí hiển thị"
                                                    value="{{ old('name') }}" class="form-control name_seoPreview">
                                                <div class="error name"></div>
                                            </div>
                                            <div class="mb-3">
                                                <label>
                                                    Từ khóa
                                                </label>
                                                <input type="text" name="keyword" placeholder="Từ khóa"
                                                    value="{{ old('name') }}"
                                                    class="form-control canonical_seoPreview">
                                                <div class="error keyword"></div>
                                            </div>
                                            <div style="display: flex;justify-content: end;grid-gap: 10px;">
                                                <button type="button" class="btn btn-light"
                                                    data-bs-dismiss="modal">Đóng</button>
                                                <button type="submit" class="btn btn-info">Lưu lại</button>
                                            </div>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Modal xem nhóm menu --}}
                        <div class="modal fade" id="editMenuGroup" tabindex="-1"
                            aria-labelledby="exampleModalgridLabel">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">


                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-xxl-8">

                        <div id="resultMenu">
                        </div>



                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Loader -->
<div id="ajax-loader" class="ajax-loader d-none">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>
