<header>
    <div class="header_main">
        <div class="container">
            <div class="row">

                <div class="col-12 col-375">
                    <div class="logo_main">
                        <a href="" title="{{ $system['homepage_company'] }}">
                            <img src="{{ $system['homepage_logo'] }}" alt="{{ $system['homepage_company'] }}">
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-7 col-6">
                    <div class="colleft_hdm">

                        <div class="logo_main">
                            <a href="" title="{{ $system['homepage_company'] }}">
                                <img src="{{ $system['homepage_logo'] }}" alt="{{ $system['homepage_company'] }}">
                            </a>
                        </div>

                        <div class="iconmenu_main">
                            Menu
                        </div>

                        <div class="iconcat_main">
                            <span class="bars"></span> Danh mục sản phẩm
                        </div>

                    </div>
                </div>

                <div class="col-lg-8 col-md-6 col-sm-5 col-6">
                    <div class="colright_hdm">

                        <div class="form_box">
                            <form>
                                <input type="search" name="keyword" placeholder="Tìm kiếm sản phẩm..." value=""
                                    class="form-control" />
                                <button type="submit" class="btn">
                                    <i class="fa fa-search"></i>
                                </button>
                            </form>
                        </div>

                        <div class="iconsearch_box">
                            <i class="fa fa-search"></i>
                        </div>

                        <div class="hotline_box">
                            <a href="" title="Hotline">
                                <i class="fa fa-phone"></i> <span>{{ $system['contact_phone'] }}<span>
                            </a>
                        </div>

                        <div class="cart_box">
                            <a href="{{ route('fecart.index') }}" title="Giỏ hàng">
                                <i class="fa fa-shopping-cart"></i>
                                <span class="label">Giỏ Hàng</span>
                                <div class="numbercart" id="cartTotal">
                                    {{ $cartShare['cartTotalItems'] }}
                                </div>
                            </a>
                        </div>

                        @if ($list_languages && count($list_languages) >= 2)
                            <div class="language-selector">
                                <button id="selected-lang">
                                    <img src="{{ $current_language->flag_icon }}" alt="Vietnamese">
                                    <span>{{ $current_language->code }}</span>
                                    <i class="arrow">⏷</i>
                                </button>

                                <ul id="lang-dropdown" class="d-none">
                                    @foreach ($list_languages->where('code', '!=', $current_language->code) as $item)
                                        <li>
                                            <a href="{{ route('changeLanguage', $item->code) }}"
                                                data-lang="{{ $item->code }}">
                                                <img src="{{ $item->flag_icon }}" alt="{{ $item->name }}">
                                                {{ $item->code }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="boxsearch_mobile">
        <div type="button" class="fa fa-angle-left"></div>

        <form>
            <input type="search" name="keyword" placeholder="Tìm kiếm sản phẩm..." value=""
                class="form-control" />
            <button type="submit" class="btn">
                <i class="fa fa-search"></i>
            </button>
        </form>

    </div>

    <div class="menumain_hdm">
        <div class="head_menumain_hdm">
            <a class="close-menu-second fa fa-arrow-left"></a>
            <div class="tt">Danh mục</div>
        </div>

        <ul class="ul_menumain_hdm">
            @if ($v_menu['header'] != [])
                {!! $v_menu['header'] !!}
            @endif
        </ul>


        @if (Auth::guard('customer')->id() == null)
            <div class="account_menumain_hdm">
                <a href="{{ route('fe.auth.customer.login') }}" title="Đăng nhập">
                    <i class="fa fa-user"></i> Đăng nhập
                </a>
                <a href="{{ route('fe.auth.customer.register') }}" title="Đăng ký">
                    <i class="fa fa-key"></i> Đăng ký
                </a>
            </div>
        @else
            <div class="account_menumain_hdm customer">
                <a href="{{ route('fe.customer.profile') }}">
                    <i class="fa fa-user"></i> Xin chào, {{ Auth::guard('customer')->user()->name }}
                </a>

                <a href="{{ route('fe.customer.logout') }}" class="text-end">
                    <i class="fa fa-sign-out"></i>
                </a>
            </div>
        @endif

    </div>

    <div class="menucat_hdm">
        <div class="container">
            <div class="scroll_spy">

                <div class="head_menucat_hdm">
                    <div class="text">Danh mục</div>
                    <button type="button" class="close-menu btn">
                        <i class="fa fa-times"></i>
                    </button>
                </div>

                <ul class="menu_scollspy">
                    <li>
                        <a href="/products/" title="Sản phẩm">
                            Tất cả sản phẩm
                        </a>
                    </li>
                    <li>
                        <a href="" title="">
                            Điện thoại
                        </a>
                    </li>
                    <li class="parent">
                        <a href="" data-rel="mi001">
                            Đồng hồ
                            <i class="fa fa-angle-right"></i>
                        </a>

                        <ul>
                            <?php for ($i=0; $i < 5; $i++) { ?>
                            <li>
                                <a href="" title="">
                                    Đồng hồ cơ
                                </a>
                            </li>
                            <?php }?>
                        </ul>
                    </li>

                    <li class="parent">
                        <a href="" data-rel="mi002">
                            Laptop
                            <i class="fa fa-angle-right"></i>
                        </a>

                        <ul>
                            <?php for ($i=0; $i < 5; $i++) { ?>
                            <li>
                                <a href="" title="">
                                    Apple
                                </a>
                            </li>
                            <?php }?>
                        </ul>
                    </li>

                </ul>

                <div class="menuslidesub_wrap">
                    <div class="menuslidesub" id="mi001">
                        <ul>
                            <?php for ($i=0; $i < 5; $i++) { ?>
                            <li>
                                <a href="" title="Khung sườn xe đạp thể thao">
                                    Khung sườn xe đạp thể thao
                                </a>
                            </li>
                            <?php }?>
                        </ul>
                    </div>

                    <div class="menuslidesub" id="mi002">
                        <ul>
                            <?php for ($i=0; $i < 5; $i++) { ?>
                            <li>
                                <a href="" title="Khung sườn xe đạp thể thao">
                                    Máy tính
                                </a>
                            </li>
                            <?php }?>
                        </ul>
                    </div>


                </div>

            </div>
        </div>
    </div>

    <div class="opacity_menu"></div>

    <script type="text/javascript">
        jQuery(document).ready(function() {
            $(".iconmenu_main").on("click", function() {
                $(".iconmenu_main").toggleClass("active");
                $(".menumain_hdm").toggleClass("active");
                $(".opacity_menu").toggleClass("active");


                $(".iconcat_main").removeClass("active");
                $(".menucat_hdm").removeClass("active");

                $(".iconsearch_box").removeClass("active");
                $(".boxsearch_mobile").removeClass("active");
            });

            $(".iconcat_main").on("click", function() {
                $(".iconcat_main").toggleClass("active");
                $(".menucat_hdm").toggleClass("active");
                $(".opacity_menu").toggleClass("active");

                $(".iconmenu_main").removeClass("active");
                $(".menumain_hdm").removeClass("active");

                $(".iconsearch_box").removeClass("active");
                $(".boxsearch_mobile").removeClass("active");
            });

            //search mobile
            $(".iconsearch_box").on("click", function() {
                $(".boxsearch_mobile").toggleClass("active");
                $(".opacity_menu").toggleClass("active");
            });

            $(".opacity_menu, .close-menu-second, .boxsearch_mobile .fa-angle-left, .close-menu").on("click",
                function() {
                    $(".opacity_menu").removeClass("active");

                    $(".iconmenu_main").removeClass("active");
                    $(".menumain_hdm").removeClass("active");

                    $(".iconsearch_box").removeClass("active");
                    $(".boxsearch_mobile").removeClass("active");

                    $(".iconcat_main").removeClass("active");
                    $(".menucat_hdm").removeClass("active");
                });

            // Khi click menu cha
            $("ul.menu_scollspy > li.parent > a").on("click", function(e) {
                if ($(window).width() <= 1100) {
                    e.preventDefault();

                    var targetId = $(this).data("rel");
                    var $target = $("#" + targetId);

                    if ($target.length) {
                        // Ẩn tất cả sub
                        $(".menuslidesub").removeClass("active");

                        // Show sub tương ứng
                        $target.addClass("active");

                        // Hiện cột phải
                        $(".menuslidesub_wrap").addClass("active");
                    }
                }
            });

            // Resize: nếu về desktop thì reset trạng thái
            $(window).on("resize", function() {
                if ($(window).width() > 1100) {
                    $(".menuslidesub_wrap").removeClass("active").removeAttr("style");
                    $(".menuslidesub").removeClass("active");
                }
            });

            $(".icon_show").click(function(e) {
                if ($(window).width() <= 1100) {
                    e.preventDefault(); // ngăn link
                    e.stopPropagation(); // ngăn lan lên <a>

                    let $li = $(this).closest("li");

                    if ($li.hasClass("active")) {
                        $li.removeClass("active").children("ul").slideUp("fast");
                    } else {
                        $(".ul_menumain_hdm li.active").removeClass("active").children("ul").slideUp(
                            "fast");
                        $li.addClass("active").children("ul").slideDown("fast");
                    }
                }
            });

            // Reset lại khi resize lên desktop
            $(window).on("resize", function() {
                if ($(window).width() > 1100) {
                    $(".ul_menumain_hdm li").children("ul").removeAttr("style");
                    $(".ul_menumain_hdm li").removeClass("active");
                    // dùng .removeAttr("style") để xóa inline style do slideUp/slideDown thêm vào
                }
            });

            // Mở hoặc đóng dropdown khi click vào nút
            $('#selected-lang').on('click', function(e) {
                e.stopPropagation(); // Ngăn sự kiện lan ra ngoài
                $('#lang-dropdown').toggleClass('d-none');
            });

            // Click bên ngoài thì đóng dropdown
            $(document).on('click', function() {
                $('#lang-dropdown').addClass('d-none');
            });
        });
    </script>
</header>
