<form class="saveMenu" action="" method="post" enctype="multipart/form-data">
    @csrf
    <input type="text" value="{{ $menu_group_id }}" name="menu_group_id" class="d-none">

    <ul class="nav nav-pills arrow-navtabs nav-success bg-light mb-3" role="tablist">
        @foreach ($list_languages as $key => $item)
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $current_language->code == $item->code ? 'active' : '' }}" data-bs-toggle="tab"
                    href="#tab_{{ $item->code }}" role="tab" aria-selected="true">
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

                <button class="btn btn-success openMenuModel mb-3" data-languageid="{{ $item->id }}">
                    <i class="ri-add-fill"></i> Thêm menu
                </button>

                <div class="dd nestable2_{{ $item->id }}" id="nestable2">
                    <ol class="dd-list">

                        @php
                            // Lọc menu theo language_id hiện tại
                            $menusByLang = $menus->where('language_id', $item->id);

                            // Xây cây cha-con
                            $data = recursive_menu($menusByLang);

                            // Sinh HTML
                            $menuString = recursive_renderHtmlMenu($data, $item->id);
                        @endphp

                        {!! $menuString !!}

                    </ol>
                </div>

                <input type="hidden" name="menu_structure[{{ $item->id }}]"
                    class="menu_structure_input_{{ $item->id }}">

                @if (!count($menusByLang))
                    <div class="alert alert-danger mt-3">
                        Chưa có menu
                    </div>
                @endif

            </div>
        @endforeach
    </div>

    <button class="btn btn-success mt-3" name="send">
        <i class="ri-edit-2-line"></i> Cập nhật
    </button>
</form>

{{-- Modal xem menu --}}
<div class="modal fade" id="menuModel" tabindex="-1" aria-labelledby="exampleModalgridLabel">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">


        </div>
    </div>
</div>
