@if (!empty($menuGroup))
    <div class="modal-header">
        <h5 class="modal-title" id="editMenuGroup">
            📑 SỬA NHÓM MENU
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        <form class="form form_updateMenuGroup" action="" method="post" enctype="multipart/form-data">
            <div class="result_success"></div>
            <div class="mb-3">
                <label>
                    Tên nhóm menu
                </label>
                <input type="text" name="name" placeholder="Tên vị trí hiển thị" value="{{ $menuGroup->name }}"
                    class="form-control name_seoPreview">
                <div class="error name"></div>
            </div>
            <div class="mb-3">
                <label>
                    Từ khóa
                </label>
                <input type="text" name="keyword" placeholder="Từ khóa" value="{{ $menuGroup->keyword }}"
                    class="form-control canonical_seoPreview">
                <div class="error keyword"></div>
            </div>
            <div class="mb-3">
                <label>Tình trạng</label>
                <select class="form-select" name="publish">
                    <option @if (old('publish', $menuGroup->publish ?? '') == '1') selected @endif value="1">
                        Đã xuất bản
                    </option>
                    <option @if (old('publish', $menuGroup->publish ?? '') == '0') selected @endif value="0">
                        Chưa xuất bản
                    </option>
                </select>
            </div>
            <div style="display: flex;justify-content: end;grid-gap: 10px;">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-info">Lưu lại</button>
            </div>

            <input type="hidden" name="id" value="{{ $menuGroup->id }}">
        </form>
    </div>
@endif
