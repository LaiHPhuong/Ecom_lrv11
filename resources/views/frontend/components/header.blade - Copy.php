<h1>Header Component</h1>

{{-- class HomeController extends FeController
{
    public function __construct()
    {
        parent::__construct(); // gọi các hàm set trong FeController
        $this->initialize();
    }

    private function initialize()
    {
        $this->nestedset = new Nestedsetbie([
            'table' => 'post_categorys',
            'foreignkey' => 'post_category_id',
            'language_id' => $this->currentLanguageId,
        ]);
    }

    public function index(Request $request)
    {
        $this->authorize('modules','post.index');

        $dropdown = $this->nestedset->Dropdown();
        // ...
    }
} --}}


{{ __('frontend')['home'] }}

@if ($list_languages && count($list_languages) >= 2)
    <div class="language-selector">
        <button id="selected-lang">
            <img src="{{ $current_language->flag_icon }}" alt="Vietnamese">
            <span>{{ $current_language->name }}</span>
            <i class="arrow">⏷</i>
        </button>

        <ul id="lang-dropdown" class="hidden">
            @foreach ($list_languages->where('code', '!=', $current_language->code) as $item)
                <li>
                    <a href="{{ route('changeLanguage', $item->code) }}" data-lang="{{ $item->code }}">
                        <img src="{{ $item->flag_icon }}" alt="{{ $item->name }}"> {{ $item->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif

<style>
    .language-selector {
        position: relative;
        width: 150px;
    }

    .language-selector button {
        width: 100%;
        background: white;
        border: 1px solid #ccc;
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .language-selector button img {
        width: 25px;
        height: auto;
        margin-right: 5px;
    }

    .language-selector button .arrow {
        margin-left: auto;
        font-size: 12px;
    }

    .language-selector ul {
        position: absolute;
        top: 110%;
        left: 0;
        width: 100%;
        background: white;
        border: 1px solid #ccc;
        border-radius: 5px;
        list-style: none;
        padding: 0;
        margin: 5px 0 0;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        z-index: 1000;
    }

    .language-selector ul li {
        padding: 5px 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .language-selector ul li img {
        width: 25px;
        margin-right: 5px;
    }

    .language-selector ul li a {
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .language-selector ul li a:hover {
        background: #f0f0f0;
    }

    .language-selector ul li:hover {
        background: #f0f0f0;
    }

    .hidden {
        display: none;
    }
</style>

<script>
    $(document).ready(function() {
        // Mở hoặc đóng dropdown khi click vào nút
        $('#selected-lang').on('click', function(e) {
            e.stopPropagation(); // Ngăn sự kiện lan ra ngoài
            $('#lang-dropdown').toggleClass('hidden');
        });

        // Click bên ngoài thì đóng dropdown
        $(document).on('click', function() {
            $('#lang-dropdown').addClass('hidden');
        });
    });
</script>

@php
    die();
@endphp

Số điện thoại: {{ $system['contact_phone'] }}

@if ($v_menu['menu-top'] != [])
    {!! $v_menu['menu-top'] !!}
@endif

<div class="box_search">
    <form action="" method="get">
        <div class="select">
            <select class="form-control" id="typeSearch" name="">
                <option value="post">
                    Bài viết
                </option>
                <option value="tour">
                    Tour
                </option>
            </select>
        </div>

        <input type="text" name="keyword" placeholder="Tìm kiểm bài viết..." value="{{ request('keyword') }}"
            id="inputSearch">

        <button>
            <img src="{{ asset('frontend/img/search.png') }}" alt="search">
        </button>
    </form>

    <div class="resultSearch">
        <div class="resultSearch_list">
            list kết quả
        </div>

        <div class="resultSearch_input">
            <h4>Kết quả tìm kiếm</h4>

            <p>Không tìm thấy bài viết nào phù hợp với từ khóa <span>" "</span></p>
        </div>
    </div>
</div>

<style>
    .box_search {
        max-width: 500px;
        margin: 20px auto;
        position: relative;
    }

    .box_search form {
        position: relative;
        margin-bottom: 0;
        background-color: #fff;
        border: 1px solid var(--cl1);
        border-radius: 4px;

        display: grid;
        grid-template-columns: 120px auto;
        grid-gap: 10px;
        align-items: center;
    }

    .box_search form .select {
        position: relative;
    }

    .box_search form .select:after {
        background: #dedfe2;
        content: "";
        height: 10px;
        position: absolute;
        right: -10px;
        top: 50%;
        transform: translateY(-50%);
        width: 1px;
    }

    .box_search form .select select,
    .box_search form .select select:focus {
        height: 40px;
        border: 0;
        box-shadow: none;
    }

    .box_search form input {
        font-size: 14px;

        height: 40px;
        line-height: 40px;

        border: none;
        border-radius: 0 5px 5px 0;
    }

    .box_search form button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        right: 10px;
        border: 0;
        background: #fff0;
        cursor: pointer;
        z-index: 2;
    }

    .resultSearch {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 9;
        width: 100%;
        height: auto;
        margin-top: 10px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgb(0 0 0 / 15%);

        display: none;
    }

    .resultSearch_input {
        padding: 15px;
        display: none;
    }

    .resultSearch_input h4 {
        font-size: 15px;
        margin-bottom: 10px;
    }

    .resultSearch_input p {
        margin: 0;
        color: #71717a;
        font-size: 14px;
    }

    .resultSearch_input p span {
        font-weight: 600;
        color: #c4123f;
    }

    .resultSearch_list {
        display: none;
    }

    .resultSearch_list a.itemresult {
        display: grid;
        grid-template-columns: 1fr 80px;
        grid-gap: 10px;
        padding: 15px;
        border-bottom: 1px solid #ddd;
    }

    a.itemresult .info_itemresult h3 {
        font-size: 18px;
        color: #595959;
        margin-bottom: 5px
    }

    a.itemresult .info_itemresult .date_itemresult {
        color: #9ca3af;
    }

    .resultSearch_list a.allresult {
        display: block;
        padding: 15px;
        text-align: center;
        color: #71717a;
        font-size: 14px;
    }

    .resultSearch_list a.allresult span {
        color: #c4123f;
    }
</style>
