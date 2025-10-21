<div class="modal-header">
    <h5 class="modal-title" id="editMenuGroup">
        📑 SỬA MENU
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    <div class="accordion" id="accordionExample" data-languageid="{{ $data['languageId'] }}">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"
                    aria-expanded="true" aria-controls="collapseOne">
                    LIÊN KẾT TỰ TẠO
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                data-bs-parent="#accordionExample">
                <div class="accordion-body editItemMenu">

                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="linktext" class="form-label">Tiêu đề</label>
                        </div>
                        <div class="col-lg-9">
                            <input name="linktext" type="text" class="form-control" id="linktext"
                                placeholder="Tiêu đề" value="{{ empty($data['model']) ? $data['name'] : '' }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <label for="link" class="form-label">Đường dẫn</label>
                        </div>
                        <div class="col-lg-9">
                            <input name="link" type="text" class="form-control" id="link"
                                placeholder="Đường dẫn" value="{{ empty($data['model']) ? $data['canonical'] : '' }}">
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-info add_menu">
                            <i class="ri-edit-2-line"></i> Cập nhật
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @foreach (config('define.backend_model')['model'] as $key => $val)
            <div class="accordion-item">
                <h2 class="accordion-header menu_model" id="accordionwithouticon_{{ $key }}"
                    data-model="{{ $key }}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#{{ $key }}" aria-expanded="false" aria-controls="{{ $key }}">
                        {{ $val }}
                    </button>
                </h2>
                <div id="{{ $key }}" class="accordion-collapse collapse"
                    aria-labelledby="accordionwithouticon_{{ $key }}" data-bs-parent="#accordionWithouticon"
                    style="">
                    <div class="accordion-body editItemMenu">

                        <form action="" method="get" data-model="{{ $key }}" class="form_searchModel">
                            <input type="text" name="Keyword" value=""
                                placeholder="Nhập 2 ký tự để tìm kiếm..." class="form-control searchModelMenu">
                        </form>

                        <div class="menuModel_list">

                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
