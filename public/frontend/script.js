$(document).ready(function () {
    $(window).on("scroll", function () {
        /* Scroll to top */
        if ($(".back-to-top").length > 0 && $(window).scrollTop() > 500) {
            $(".back-to-top").addClass("display");
        } else {
            $(".back-to-top").removeClass("display");
        }

        /* Scroll header */
        if ($("header").length > 0 && $(window).scrollTop() > 500) {
            $("header").addClass("fixed");
        } else {
            $("header").removeClass("fixed");
        }
    });

    $(document).on("click", ".back-to-top", function () {
        jQuery(this).removeClass("display");
        jQuery("html, body").animate(
            {
                scrollTop: 0,
            },
            300
        );
    });

    $(".category_button").on("click", function () {
        $(this).parent().find("> .category_dropdown").toggleClass("open");
        $(this).toggleClass("open");
        return false;
    });

    $(".slick_banner").slick({
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        dots: true,
        prevArrow: ".banner_prev",
        nextArrow: ".banner_next",
    });

    $(".slick_categoryfeatured").slick({
        slidesToShow: 8,
        slidesToScroll: 5,
        autoplay: false,
        autoplaySpeed: 1500,
        arrows: true,
        dots: false,
        pauseOnHover: false,
        prevArrow: ".categoryfeatured_prev",
        nextArrow: ".categoryfeatured_next",
        cssEase: "linear", // đảm bảo không can thiệp vào canh lề
        responsive: [
            {
                breakpoint: 900,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                },
            },
            {
                breakpoint: 580,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                },
            },
        ],
    });

    $(".slick_product").slick({
        slidesToShow: 4,
        slidesToScroll: 4,
        autoplay: false,
        autoplaySpeed: 1500,
        arrows: true,
        dots: false,
        pauseOnHover: false,
        prevArrow:
            '<div class="slick-prev"><i class="fa fa-angle-left" aria-hidden="true"></i></div>',
        nextArrow:
            '<div class="slick-next"><i class="fa fa-angle-right" aria-hidden="true"></i></div>',
        responsive: [
            {
                breakpoint: 900,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                },
            },
            {
                breakpoint: 580,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                },
            },
        ],
    });

    $(".title_sortbyproduct").on("click", function () {
        $(this).parent().find("> .dropdown_sortbyproduct").toggleClass("show");
        $(this).toggleClass("show");
        return false;
    });

    $(".filter_button").on("click", function () {
        $(".filter_wrapper").toggleClass("show");
        return false;
    });
    $(".close_filter_wrapper").on("click", function () {
        $(this).parent().removeClass("show");
        $(".filter_button").removeClass("show");
        return false;
    });

    $(".btn_article__content ").on("click", function () {
        $(this).parent().find(".__content").toggleClass("show");
        $(this).parent().find(".bg_article").toggleClass("hidden");
        $(this).toggleClass("minuscircle");
        if ($(this).hasClass("minuscircle")) {
            $(this).html(
                '<span> <i class="fa fa-minus-circle"></i> Thu gọn</span>'
            );
        } else {
            $(this).html(
                '<span> <i class="fa fa-plus-circle"></i> Xem thêm</span>'
            );

            $("html, body").animate(
                {
                    scrollTop: $(".__content").offset().top - 150,
                },
                500
            );
        }
    });

    $(".slick_post").slick({
        slidesToShow: 4,
        slidesToScroll: 4,
        autoplay: false,
        autoplaySpeed: 1500,
        arrows: true,
        dots: false,
        pauseOnHover: false,
        prevArrow:
            '<div class="slick-prev"><i class="fa fa-angle-left" aria-hidden="true"></i></div>',
        nextArrow:
            '<div class="slick-next"><i class="fa fa-angle-right" aria-hidden="true"></i></div>',
        responsive: [
            {
                breakpoint: 900,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 2,
                },
            },
            {
                breakpoint: 580,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                },
            },
        ],
    });

    // SearchAutoComplete
    // Xác định loại model từ URL path
    const path = window.location.pathname;
    let defaultType = "post"; // mặc định là post

    if (path.includes("/tours")) {
        defaultType = "tour";
    } else if (path.includes("/blogs")) {
        defaultType = "post";
    }

    // Gán lại select đúng loại
    $("#typeSearch").val(defaultType);

    // Gán placeholder đúng
    let placeholder =
        defaultType === "tour" ? "Tìm kiếm tour..." : "Tìm kiếm bài viết...";
    $("#inputSearch").attr("placeholder", placeholder);

    // Khởi tạo keyword cache theo loại ban đầu
    let keywordCache = {};
    keywordCache[defaultType] = $("#inputSearch").val();
    let currentType = defaultType;

    // Xử lý khi thay đổi select
    $("#typeSearch").on("change", function () {
        let selectedType = $(this).val();

        // Lưu lại keyword theo loại trước
        keywordCache[currentType] = $("#inputSearch").val();

        // Khôi phục keyword nếu có
        let restoredKeyword = keywordCache[selectedType] || "";

        // Cập nhật lại input + placeholder
        let newPlaceholder =
            selectedType === "tour"
                ? "Tìm kiếm tour..."
                : "Tìm kiếm bài viết...";

        $("#inputSearch")
            .val(restoredKeyword)
            .attr("placeholder", newPlaceholder);

        // Reset giao diện kết quả
        $(".resultSearch_list").html();
        $(".resultSearch_list").fadeOut();
        $(".resultSearch_input p span").text('"' + restoredKeyword + '"');
        $(".resultSearch_input").fadeIn();

        currentType = selectedType;
    });

    // Gọi lại khi load để đúng placeholder lúc đầu
    $("#typeSearch").trigger("change");

    // Khi focus vào input, nếu chưa nhập gì => hiện kết quả gợi ý
    $("#inputSearch").on("focus", function () {
        if ($(this).val().trim() === "") {
            $(".resultSearch").fadeIn();
            $(".resultSearch_input").fadeIn();
        }
    });

    // ==== Hàm gọi AJAX tìm kiếm ====
    function handleSearchAjax(keyword, model) {
        if (!keyword) {
            $(".resultSearch_input p span").text('"' + "" + '"');
            $(".resultSearch_input").fadeIn();
            return;
        }

        $(".resultSearch_input").fadeOut(); // ẩn gợi ý

        $.ajax({
            url: "/searchAutoComplete",
            type: "GET",
            data: {
                keyword: keyword,
                model: model,
            },
            success: function (response) {
                if (response.data != "") {
                    $(".resultSearch").fadeIn();
                    $(".resultSearch_list").fadeIn();
                    $(".resultSearch_list").html(response.html);
                } else {
                    $(".resultSearch").fadeIn();
                    $(".resultSearch_input").fadeIn();
                    $(".resultSearch_input p span").text('"' + keyword + '"');
                }
            },
            error: function () {
                $(".resultSearch").fadeIn();
                $(".resultSearch_input").fadeIn();
                $(".resultSearch_input p span").text('"' + keyword + '"');
            },
        });
    }

    // ==== Debounce khi nhập input ====
    let debounceTimer;

    $("#inputSearch").on("input", function () {
        clearTimeout(debounceTimer);

        let keyword = $(this).val().trim();
        let model = $("#typeSearch").val();

        debounceTimer = setTimeout(function () {
            handleSearchAjax(keyword, model);
        }, 1000);
    });

    // ==== Gọi lại AJAX khi focus hoặc click vào input ====
    $(".box_search input").on("focus click", function () {
        $(".resultSearch").fadeIn();

        let keyword = $(this).val().trim();
        let model = $("#typeSearch").val();

        if (keyword !== "") {
            handleSearchAjax(keyword, model);
        } else {
            $(".resultSearch_input p span").text('"' + "" + '"');
            $(".resultSearch_input").fadeIn();
        }
    });

    // ==== Ẩn khi click ra ngoài box_search ====
    $(document).on("click", function (e) {
        if (!$(e.target).closest(".box_search").length) {
            $(".resultSearch").fadeOut();
        }
    });

    // ==== (Optional) Gọi lại AJAX khi đổi loại tìm kiếm ====
    $("#typeSearch").on("change", function () {
        let keyword = $("#inputSearch").val().trim();
        let model = $(this).val();

        handleSearchAjax(keyword, model);
    });

    // Xử lý khi nhấn Enter trong ô input
    $("#inputSearch").on("keypress", function (e) {
        if (e.which === 13) {
            // Enter key
            e.preventDefault();
            redirectToCategoryPage();
        }
    });

    // Xử lý khi click nút tìm kiếm
    $(".box_search form button").on("click", function (e) {
        e.preventDefault();
        redirectToCategoryPage();
    });

    // Hàm chuyển hướng
    function redirectToCategoryPage() {
        const keyword = $("#inputSearch").val().trim();
        const type = $("#typeSearch").val();

        if (keyword === "") return;

        let route = "#";

        if (type === "post") {
            route = `/blogs?keyword=${encodeURIComponent(keyword)}`;
        } else if (type === "tour") {
            route = `/tours?keyword=${encodeURIComponent(keyword)}`;
        }

        window.location.href = route;
    }

    ////////////////////
});
