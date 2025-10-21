@php
    $canonical_filter = write_url($data->canonical, 'ProductCategory');
@endphp

<div class="filter_box">
    <div class="filter_item">
        <div class="filter_item__title">
            <span>Lọc theo giá</span>
            <div class="arrow_filter"></div>
        </div>

        <div class="filter_item__show">
            <div class="filter_item__scroll">
                <div class="filter_item__list">
                    <button class="btn_filter" data-type="price" data-alias="duoi-trieu" data-name="Dưới 1 triệu">
                        Dưới 1 triệu
                    </button>

                    <button class="btn_filter" data-type="price" data-alias="tu-3-6-trieu" data-name="Từ 3 - 6 triệu">
                        Từ 3 - 6 triệu
                    </button>

                    <button class="btn_filter" data-type="price" data-alias="tu-6-9-trieu" data-name="Từ 6 - 9 triệu">
                        Từ 6 - 9 triệu
                    </button>

                    <button class="btn_filter" data-type="price" data-alias="tu-9-15-trieu" data-name="Từ 9 - 15 triệu">
                        Từ 9 - 15 triệu
                    </button>

                    <button class="btn_filter" data-type="price" data-alias="tu-15-30-trieu"
                        data-name="Từ 15 - 30 triệu">
                        Từ 15 - 30 triệu
                    </button>

                    <button class="btn_filter" data-type="price" data-alias="tu-30-50-trieu"
                        data-name="Từ 30 - 50 triệu">
                        Từ 30 - 50 triệu
                    </button>

                    <button class="btn_filter" data-type="price" data-alias="tu-50-80-trieu"
                        data-name="Từ 50 - 80 triệu">
                        Từ 50 - 80 triệu
                    </button>

                    <button class="btn_filter" data-type="price" data-alias="tu-120-150-trieu"
                        data-name="Từ 120 - 150 Triệu">
                        Từ 120 - 150 Triệu
                    </button>
                </div>
            </div>

            <div class="filter_item__action">
                <button class="btn_closeFilter" data-alias="price">
                    Đóng
                </button>
                <button class="btn_readFilter" data-link="">
                    Kết quả
                </button>
            </div>
        </div>

        <div class="filter_item__count">

        </div>
    </div>

    {{-- {{ dd($data->filter) }} --}}
    @if (!is_null($data->filter))
        @foreach ($data->filter as $key => $val)
            @php
                $catName = $val['name'];
                $catCanonical = $val['canonical'];
                $attributes = $val['attributes'] ?? [];

                if (empty($attributes)) {
                    continue;
                }
            @endphp

            <div class="filter_item">
                <div class="filter_item__title">
                    <span>{{ $catName }}</span>
                    <div class="arrow_filter"></div>
                </div>

                @if (count($attributes))
                    <div class="filter_item__show">
                        <div class="filter_item__scroll">
                            <div class="filter_item__list">
                                @foreach ($attributes as $item)
                                    @php
                                        // Nếu $item là object
                                        $attrId = is_array($item) ? $item['id'] : $item->id;
                                        $attrName = is_array($item) ? $item['name'] : $item->name;
                                        $attrCanonical = is_array($item) ? $item['canonical'] : $item->canonical;
                                        $attrImage = is_array($item) ? $item['image'] ?? '' : $item->image ?? '';
                                    @endphp
                                    <button class="btn_filter btnFilter_img" data-type="{{ $catCanonical }}"
                                        data-alias="{{ $attrCanonical }}" data-name="{{ $attrName }}"
                                        data-attrId="{{ $attrId }}">

                                        @if ($catCanonical == 'mau-sac' && !empty($attrImage))
                                            <img src="{{ $attrImage }}">
                                        @endif
                                        {{ $attrName }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="filter_item__action">
                            <button class="btn_closeFilter" data-alias="{{ $catCanonical }}">
                                Đóng
                            </button>
                            <button class="btn_readFilter" data-link="">
                                Kết quả
                            </button>
                        </div>
                    </div>
                @endif

                <div class="filter_item__count">
                    {{-- Có thể hiển thị số lượng lựa chọn ở đây nếu cần --}}
                </div>
            </div>
        @endforeach
    @endif

</div>

<div class="choosedfilter" style="display: none;"></div>

<div class="popular_price">
    <div class="popular_price__title">
        Phổ biến:
    </div>
    <ul>
        <li>
            <a class="btn_catSortPrice" href="/#filter=tu-3-6-trieu"
                data-link="{{ $canonical_filter }}#filter=tu-3-6-trieu">Từ 3 - 6 triệu</a>
        </li>
        <li>
            <a class="btn_catSortPrice" href="/#filter=tu-6-9-trieu"
                data-link="{{ $canonical_filter }}#filter=tu-6-9-trieu">Từ 6 - 9 triệu</a>
        </li>
        <li>
            <a class="btn_catSortPrice" href="/#filter=tu-9-15-trieu"
                data-link="{{ $canonical_filter }}#filter=tu-9-15-trieu">Từ 9 - 15 triệu</a>
        </li>
        <li>
            <a class="btn_catSortPrice" href="/#filter=tu-15-30-trieu"
                data-link="{{ $canonical_filter }}#filter=tu-15-30-trieu">Từ 15 - 30 triệu</a>
        </li>
    </ul>
</div>

<div class="sort_box">
    <div class="sort_box__title">
        Sắp xếp theo:
    </div>
    <ul>
        <li>
            <button class="btn_catSort active" data-link="{{ $canonical_filter }}#sort=xem-nhieu" data-alias="noi-bat">
                <img src="{{ asset('frontend/img/iconsort_noibat.svg') }}">Nổi bật
            </button>
        </li>
        <li>
            <button class="btn_catSort" data-link="{{ $canonical_filter }}#sort=danh-gia-nhieu"
                data-alias="danh-gia-nhieu">
                <img src="{{ asset('frontend/img/iconsort_danhgia.svg') }}">Đánh giá nhiều
            </button>
        </li>
        <li>
            <button class="btn_catSort" data-link="{{ $canonical_filter }}#sort=gia-cao-thap"
                data-alias="gia-cao-thap">
                <img src="{{ asset('frontend/img/iconsort_giacaothap.svg') }}">Giá cao - thấp
            </button>
        </li>
        <li>
            <button class="btn_catSort" data-link="{{ $canonical_filter }}#sort=gia-thap-cao"
                data-alias="gia-thap-cao">
                <img src="{{ asset('frontend/img/iconsort_giathapcao.svg') }}">Giá thấp - cao
            </button>
        </li>
    </ul>
</div>

<div style="width: 500px;margin: 50px 0;background: #b1b1b1;padding: 20px; display:none;">
    <input class="form-control" type="text" name="cat_filter" id="cat_filter" value="">
    <input class="form-control" type="text" name="cat_filter" id="cat_filter_id" value="">
    <input class="form-control" type="text" name="cat_sort" id="cat_sort" value="">
    <input class="form-control" type="text" name="base_url" id="base_url" value="{{ $canonical_filter }}">
    <input class="form-control" type="text" name="link_all" id="link_all" value="{{ $canonical_filter }}">
    <input class="form-control" type="text" name="cat_canonical" id="cat_canonical"
        value="{{ $data->canonical }}">
    <input class="form-control" type="text" name="cat_page" id="cat_page" value="">
</div>

<div id="loading_box">
    <img src="{{ asset('frontend/img/load.gif') }}">
</div>
<!-- END Bộ lọc -->
