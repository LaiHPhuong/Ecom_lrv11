(function ($) {
    "use strict";
    var LHP = {};

    var _token = $('meta[name="csrf-token"]').attr("content");

    // Mở Bộ Lọc
    LHP.openFilter = () => {
        $(document).on("click", ".filter_item__title", function (e) {
            e.stopPropagation(); // Ngăn sự kiện lan ra ngoài
            let _this = $(this);
            let isOpen = _this.hasClass("show");

            $(".filter_item__title").removeClass("show");
            $(".filter_item__show").removeClass("display_open");

            if (!isOpen) {
                _this.addClass("show");
                _this.siblings(".filter_item__show").addClass("display_open");
            }
        });
    };

    //Đóng (Bỏ chọn) Bộ chọn
    LHP.closeFilter = () => {
        $(document).on("click", ".btn_closeFilter", function () {
            let _this = $(this);
            _this.parents(".filter_item__show").removeClass("display_open");
            _this
                .parents(".filter_item__show")
                .siblings(".filter_item__title")
                .removeClass("show");
        });
    };

    // Chọn lọc
    LHP.chooseeFilter = () => {
        $(document).on("click", ".btn_filter", function (e) {
            e.preventDefault(); // Ngăn chặn hành vi mặc định của liên kết

            let _this = $(this);
            let alias = _this.attr("data-alias");
            let currentFilters = $("#cat_filter").val();
            let filtersArray = currentFilters ? currentFilters.split(",") : [];

            if (_this.hasClass("active")) {
                // Nếu nút đã có lớp active, loại bỏ lớp active và cập nhật giá trị
                _this.removeClass("active");
                filtersArray = filtersArray.filter((item) => item !== alias);
            } else {
                // Nếu nút chưa có lớp active, thêm lớp active và cập nhật giá trị
                _this.addClass("active");
                if (!filtersArray.includes(alias)) {
                    filtersArray.push(alias);
                }
            }

            _this
                .parents(".filter_item__scroll")
                .siblings(".filter_item__action")
                .fadeIn();

            // Tạo đường dẫn mới với các giá trị đã chọn
            let catSort = $("#cat_sort").val();
            let catFilter = filtersArray.join(",");
            //let page = $("#cat_page").val();
            let page = 1;
            let newLink = $("#base_url").val();

            if (catFilter) {
                newLink += `#filter=${catFilter}`;
            }
            if (catSort) {
                newLink += (catFilter ? "&" : "#") + `sort=${catSort}`;
            }
            if (page && page != 1) {
                newLink += (catFilter || catSort ? "&" : "#") + `page=${page}`;
            }

            // Cập nhật trường #cat_filter với các giá trị đã chọn, phân tách bằng dấu phẩy
            $("#cat_filter").val(filtersArray.join(","));
            $("#link_all").val(newLink);

            // 👉 Cập nhật count cho riêng filter box hiện tại
            let $filterItem = _this.closest(".filter_item");
            let count = $filterItem.find(".btn_filter.active").length;

            if (count > 0) {
                $filterItem.addClass("count");
                $filterItem.find(".filter_item__count").text(count);
            } else {
                $filterItem.removeClass("count");
                $filterItem.find(".filter_item__count").text("");
            }
        });
    };

    // Đọc đã chọn - lọc
    LHP.readChooseeFilter = () => {
        $(document).on("click", ".btn_readFilter", function () {
            let newLink = $("#link_all").val();
            let catFilter = $("#cat_filter").val();
            let catSort = $("#cat_sort").val();
            let baseUrl = $("#base_url").val();

            if (!catFilter) {
                // trường hợp tích bỏ liên tiếp trên 2 option mà xong bấm Kết quả xong

                if (!catSort) {
                    // Tải lại trang với URL cơ sở
                    window.location.href = baseUrl;
                } else {
                    let newLinkSort = `${baseUrl}#sort=${catSort}`;
                    $("#link_all").val(newLinkSort);

                    let option = {
                        filter: $("#cat_filter").val(),
                        sort: $("#cat_sort").val(),
                        canonical: $("#cat_canonical").val(),
                        page: $(
                            ".paginationProductCategory .page-item.active a"
                        ).attr("data-page"),
                    };

                    //console.log(option);

                    LHP.renderChooseFilter();
                    LHP.renderCountFilter();

                    LHP.Ajax_getProductByFilter(option);

                    window.location.href = newLinkSort;
                }
            } else {
                let selectedPriceFilters = [];

                // Duyệt qua tất cả các nút .btn_filter có lớp active và data-type="price", và lưu data-alias vào mảng
                $(
                    ".filter_item__scroll .btn_filter.active[data-type='price']"
                ).each(function () {
                    selectedPriceFilters.push($(this).data("alias"));
                });

                $(".btn_catSortPrice").each(function () {
                    let catSortFilter = $(this)
                        .attr("href")
                        .substring(
                            $(this).attr("href").indexOf("#filter=") +
                                "#filter=".length
                        );
                    if (selectedPriceFilters.includes(catSortFilter)) {
                        $(this).addClass("active");
                    } else {
                        $(this).removeClass("active");
                    }
                });

                // Cập nhật trường #link_all với liên kết mới
                $("#link_all").val(newLink);

                let option = {
                    filter: $("#cat_filter").val(),
                    sort: $("#cat_sort").val(),
                    canonical: $("#cat_canonical").val(),
                    // page: $(
                    //     ".paginationProductCategory .page-item.active a"
                    // ).attr("data-page"),
                    page: 1,
                };

                //console.log(option);

                LHP.renderChooseFilter();
                LHP.renderCountFilter();

                LHP.Ajax_getProductByFilter(option);

                window.location.href = newLink;
            }
        });
    };

    // Đếm bộ lộc
    LHP.renderChooseFilter = () => {
        // Duyệt qua tất cả các phần tử cha .filter_item
        $(".filter_item").each(function () {
            let parent = $(this);

            // Đếm số lượng .btn_filter.active trong phần tử cha
            let activeFiltersCount = parent.find(".btn_filter.active").length;

            // Xóa các class số đếm cũ trước khi thêm mới
            parent.removeClass(function (index, className) {
                return (className.match(/\bcount\d+/g) || []).join(" ");
            });

            //console.log(activeFiltersCount);

            // Nếu có filter đang hoạt động, thêm class count và cập nhật số lượng
            if (activeFiltersCount > 0) {
                parent.addClass("count");
                parent.find(".filter_item__count").text(activeFiltersCount);
            } else {
                // Nếu không còn filter nào active, xóa class count và nội dung
                parent.removeClass("count");
                parent.find(".filter_item__count").text("");
            }
        });
    };

    // Tải những gì đã được chọn để Lọc
    LHP.renderCountFilter = () => {
        let catFilter = $("#cat_filter").val();
        let catSort = $("#cat_sort").val();
        let baseUrl = $("#base_url").val();
        let link_all = $("#link_all").val();

        let html = "";
        html += "<ul>";
        $(".btn_filter.active").each(function () {
            let _this = $(this);
            let name = _this.attr("data-name");
            let type = _this.attr("data-type");
            let alias = _this.attr("data-alias");

            // Remove the alias from catFilter
            let new_filter = catFilter
                .split(",")
                .filter(function (filter) {
                    return filter !== alias;
                })
                .join(",");

            // Construct the href
            let href = baseUrl + "#filter=" + new_filter;

            if (catSort) {
                href += `&sort=${catSort}`;
            }

            html += "<li>";
            html +=
                "<a href='" +
                href +
                "' data-link='" +
                href +
                "' data-type='" +
                type +
                "' data-alias='" +
                alias +
                "' title='" +
                name +
                "'>" +
                name +
                "</a>";
            html += "</li>";
        });
        html += "</ul>";

        let labelFilter =
            "<strong class='choosedfilter__title'>Đã chọn: </strong>";
        let resetFilter =
            "<a class='resetFilter' href='" + baseUrl + "'>Xóa tất cả</a>";
        $(".choosedfilter").fadeIn();
        let htmlFilter = $(".choosedfilter").html(
            labelFilter + html + resetFilter
        );

        return htmlFilter;
    };

    // Xóa đã chọn từng item lọc
    LHP.deleteFilter = () => {
        $(document).on("click", ".choosedfilter ul a", function (e) {
            e.preventDefault();
            let _this = $(this);
            let dataLink = _this.attr("data-link");
            let dataType = _this.attr("data-type");
            let dataAlias = _this.attr("data-alias");

            $(".btn_filter").each(function () {
                let alias = $(this).attr("data-alias");
                if (alias === dataAlias) {
                    $(this).removeClass("active");
                }
            });

            // nếu trường hợp xóa đã chọn là giá, thì lượt qua Phổ biến rồi remove
            if ((dataType = "price")) {
                $(".btn_catSortPrice").each(function () {
                    let catSortFilter = $(this)
                        .attr("href")
                        .substring(
                            $(this).attr("href").indexOf("#filter=") +
                                "#filter=".length
                        );
                    if (catSortFilter === dataAlias) {
                        $(this).removeClass("active");
                    }
                });
            }

            _this.parents("li").remove();

            let filterPart = dataLink.split("#filter=")[1] || "";
            let filter = filterPart.split("&")[0] || "";
            let sort = filterPart.split("&sort=")[1] || "";

            $("#cat_filter").val(filter);
            $("#cat_sort").val(sort);
            $("#link_all").val(dataLink);

            LHP.renderChooseFilter();
            LHP.renderCountFilter();

            // Nếu xóa hết thì tải lại trang
            if ($(".choosedfilter li").length === 0) {
                window.location.href = $("#base_url").val();
            }

            let option = {
                filter: $("#cat_filter").val(),
                sort: $("#cat_sort").val(),
                canonical: $("#cat_canonical").val(),
                page: $("#cat_page").val(),
            };
            //console.log(option);

            LHP.Ajax_getProductByFilter(option);

            window.location.href = dataLink;
        });
    };

    // Lọc theo Phổ biến: Giá
    LHP.filterPrice = () => {
        $(document).on("click", ".btn_catSortPrice", function (e) {
            e.preventDefault();

            let _this = $(this);
            $(".btn_catSortPrice").removeClass("active");
            $(".btn_catSort").removeClass("active");
            $(this).addClass("active");
            $(".btn_catSort").first().addClass("active");

            // Lấy giá trị href của nút được nhấn
            let href = _this.attr("href");
            let cat_filter = href.substring(
                href.indexOf("#filter=") + "#filter=".length
            );

            $("#cat_sort").val("");
            $("#cat_filter").val(cat_filter);

            // lướt qua các nút lọc giá, nếu trùng thì active
            $(".btn_filter").each(function () {
                let dataAlias = $(this).data("alias");
                if (dataAlias === cat_filter) {
                    $(this).addClass("active");
                } else {
                    $(this).removeClass("active");
                }
            });

            let link_page = _this.attr("data-link");

            let option = {
                filter: $("#cat_filter").val(),
                sort: $("#cat_sort").val(),
                canonical: $("#cat_canonical").val(),
                page: $(".paginationProductCategory .page-item.active a").attr(
                    "data-page"
                ),
            };

            //console.log(option);

            LHP.renderChooseFilter();
            LHP.renderCountFilter();

            LHP.Ajax_getProductByFilter(option);

            window.location.href = link_page;

        });
    };

    LHP.Sort = () => {
        $(document).on("click", ".btn_catSort", function (e) {
            e.preventDefault(); // Ngăn chặn hành vi mặc định của liên kết

            let _this = $(this);

            // Xóa lớp active từ tất cả các nút và thêm lớp active vào nút hiện tại
            $(".btn_catSort").removeClass("active");
            _this.addClass("active");

            // Lấy giá trị alias và link_page từ nút hiện tại
            let catSort = _this.attr("data-alias");
            let link_page = _this.attr("data-link");

            // Cập nhật giá trị trường #cat_sort với alias
            $("#cat_sort").val(catSort);

            // Lấy giá trị từ trường #cat_filter
            let catFilter = $("#cat_filter").val();
            let page = $("#cat_page").val();

            // Khởi tạo URL mới với baseUrl
            let newLink = $("#base_url").val();

            if (catFilter) {
                newLink += `#filter=${catFilter}`;
            }
            if (catSort) {
                newLink += (catFilter ? "&" : "#") + `sort=${catSort}`;
            }
            if (page && page != 1) {
                newLink += (catFilter || catSort ? "&" : "#") + `page=${page}`;
            }

            // Cập nhật giá trị của trường #link_all với đường dẫn mới
            $("#link_all").val(newLink);

            // Cập nhật thuộc tính data-link của nút hiện tại
            _this.attr("data-link", newLink);

            let option = {
                filter: $("#cat_filter").val(),
                sort: $("#cat_sort").val(),
                canonical: $("#cat_canonical").val(),
                page: $(".paginationProductCategory .page-item.active a").attr(
                    "data-page"
                ),
            };

            //console.log(option);

            LHP.renderChooseFilter();
            LHP.renderCountFilter();

            LHP.Ajax_getProductByFilter(option);

            window.location.href = newLink;
        });
    };

    // Ajax lọc
    LHP.Ajax_getProductByFilter = (option) => {
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "POST",
            url: "product-filter-loadajax.html",
            data: option,
            beforeSend: function () {
                $("#loading_box")
                    .css({
                        visibility: "visible",
                        opacity: 0,
                    })
                    .animate(
                        {
                            opacity: 1,
                        },
                        200
                    );
            },
            success: function (res) {
                $("#loading_box").animate(
                    {
                        opacity: 0,
                    },
                    300,
                    function () {
                        // Ẩn hoàn toàn sau khi animation kết thúc
                        $(this).css("visibility", "hidden");
                    }
                );

                $("#itemProduct").html(res.html);

                // Cuộn đến phần #reviews
                $("html, body").animate(
                    {
                        scrollTop: $("#itemProduct").offset().top,
                    },
                    500
                ); // 500ms là thời gian cuộn, bạn có thể điều chỉnh
            },
            error: function (t) {},
        });
    };

    // Hàm để trích xuất giá trị từ phần hash của URL
    LHP.parseHashParams = () => {
        let hash = window.location.hash.substring(1); // Xóa dấu # ở đầu

        let params = new URLSearchParams(hash);
        let filterParam = params.get("filter");
        let sortParam = params.get("sort");
        let pageParam = params.get("page");

        return {
            filter: filterParam ? filterParam.split(",") : [],
            sort: sortParam || "",
            page: pageParam || "",
        };
    };

    // Cập nhật các nút btn_filter dựa trên giá trị của filter
    LHP.updateFilterButtons = (filtersArray) => {
        $(".btn_filter").each(function () {
            let _this = $(this);
            let buttonAlias = _this.attr("data-alias");

            if (filtersArray.includes(buttonAlias)) {
                _this.addClass("active");
                _this
                    .parents(".filter_item__scroll")
                    .siblings(".filter_item__action")
                    .css("display", "block");
            } else {
                _this.removeClass("active");
            }

            $(".btn_catSortPrice").each(function () {
                let catSortFilter = $(this)
                    .attr("href")
                    .substring(
                        $(this).attr("href").indexOf("#filter=") +
                            "#filter=".length
                    );
                if (filtersArray.includes(catSortFilter)) {
                    $(this).addClass("active");
                } else {
                    $(this).removeClass("active");
                }
            });
        });
    };

    // Cập nhật các nút btn_catSort dựa trên giá trị của sort
    LHP.updateSortButtons = (catSortValue) => {
        $(".btn_catSort").each(function () {
            let _this = $(this);
            let buttonAlias = _this.attr("data-alias");

            if (buttonAlias === catSortValue) {
                _this.addClass("active");
            } else {
                _this.removeClass("active");
            }
        });
    };

    // Cập nhật các nút phân trang
    LHP.updatePageButtons = (pageParam) => {
        if (pageParam && pageParam != 1) {
            $(".paginationProductCategory li a").each(function () {
                let _this = $(this);
                let buttonPage = _this.attr("data-page");

                if (buttonPage === pageParam) {
                    _this.parents(".page-item").addClass("active");
                } else {
                    _this.parents(".page-item").removeClass("active");
                }
            });
        }
    };

    // Đọc lại đường dẫn nếu có giá trị hash
    LHP.readLinkFilter = () => {
        // Lấy giá trị từ hash trong URL
        let { filter, sort, page } = LHP.parseHashParams();

        // Cập nhật giá trị cho các trường input
        $("#cat_filter").val(filter.join(","));
        $("#cat_sort").val(sort);
        $("#cat_page").val(page);

        // Cập nhật các nút với lớp btn_filter và btn_catSort
        LHP.updateFilterButtons(filter);
        LHP.updateSortButtons(sort);
        LHP.updatePageButtons(page);

        // Cập nhật giá trị của #link_all
        let baseUrl = $("#base_url").val();
        let catFilter = $("#cat_filter").val();
        let catSort = $("#cat_sort").val();
        let catPage = $("#cat_page").val();

        let newLink = $("#base_url").val();

        if (catFilter || catSort || catPage) {
            if (catFilter) {
                newLink += `#filter=${catFilter}`;
            }
            if (catSort) {
                newLink += (catFilter ? "&" : "#") + `sort=${catSort}`;
            } else {
                $(".btn_catSort").first().addClass("active");
            }
            if (catPage && catPage != 1) {
                newLink += (catFilter || catSort ? "&" : "#") + `page=${page}`;
            }

            $("#link_all").val(newLink);

            let option = {
                filter: $("#cat_filter").val(),
                sort: $("#cat_sort").val(),
                canonical: $("#cat_canonical").val(),
                page: $("#cat_page").val(),
            };
            //console.log(option);       

            LHP.renderChooseFilter();
            LHP.renderCountFilter();

            LHP.Ajax_getProductByFilter(option);
 
        }
        
    };

    LHP.paginationProductCategory = () => {
        $(document).on("click", ".paginationProductCategory a", function (e) {
            e.preventDefault();
            let _this = $(this);

            let page = _this.attr("data-page");
            // Cập nhật giá trị trường #cat_sort với alias
            $("#cat_page").val(page);

            let catFilter = $("#cat_filter").val();
            let catSort = $("#cat_sort").val();
            let newLink = $("#base_url").val();

            if (catFilter) {
                newLink += `#filter=${catFilter}`;
            }
            if (catSort) {
                newLink += (catFilter ? "&" : "#") + `sort=${catSort}`;
            }
            if (page != 1) {
                newLink += (catFilter || catSort ? "&" : "#") + `page=${page}`;
            }

            // Cập nhật giá trị của trường #link_all với đường dẫn mới
            $("#link_all").val(newLink);

            let option = {
                filter: $("#cat_filter").val(),
                sort: $("#cat_sort").val(),
                canonical: $("#cat_canonical").val(),
                page: _this.attr("data-page"),
            };
            //console.log(option);

            LHP.Ajax_getProductByFilter(option);

            window.location.href = newLink;
        });
    };

    $(document).ready(function () {
        LHP.openFilter();
        LHP.closeFilter();

        LHP.chooseeFilter();
        LHP.readChooseeFilter();

        LHP.deleteFilter();
        LHP.filterPrice();
        LHP.Sort();

        LHP.readLinkFilter();

        LHP.paginationProductCategory();
    });
})(jQuery);
