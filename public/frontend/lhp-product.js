$(document).ready(function () {
    function slickAlbumDetailProduct() {
        $(".galleryProduct").slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            fade: true,
            arrows: true,
            dots: false,
            asNavFor: ".thumbnailProduct",
            prevArrow:
                '<div class="slick-prev"><i class="fa fa-angle-left" aria-hidden="true"></i></div>',
            nextArrow:
                '<div class="slick-next"><i class="fa fa-angle-right" aria-hidden="true"></i></div>',
        });
        $(".thumbnailProduct").slick({
            slidesToShow: 5, // hoặc totalThumbs như bạn muốn
            slidesToScroll: 1,
            asNavFor: ".galleryProduct",
            arrows: false,
            dots: false,
            vertical: true,
            verticalSwiping: true, // thêm cái này nếu bạn dùng vertical
            focusOnSelect: true,
            // prevArrow:
            //     '<div class="slick-prev"><i class="fa fa-angle-left" aria-hidden="true"></i></div>',
            // nextArrow:
            //     '<div class="slick-next"><i class="fa fa-angle-right" aria-hidden="true"></i></div>',
        });
    }

    slickAlbumDetailProduct();

    $(document).on("click", ".minusQuantity", function () {
        if (jQuery('input[name="quantity"]').val() != undefined) {
            var currentVal = parseInt(jQuery('input[name="quantity"]').val());
            if (!isNaN(currentVal) && currentVal > 1) {
                jQuery('input[name="quantity"]').val(currentVal - 1);
            }
        } else {
            console.log(
                "error: Not see elemnt " +
                    jQuery('input[name="quantity"]').val()
            );
        }
    });

    $(document).on("click", ".plusQuantity", function () {
        if (jQuery('input[name="quantity"]').val() != undefined) {
            var currentVal = parseInt(jQuery('input[name="quantity"]').val());
            if (!isNaN(currentVal)) {
                jQuery('input[name="quantity"]').val(currentVal + 1);
            } else {
                jQuery('input[name="quantity"]').val(1);
            }
        } else {
            console.log(
                "error: Not see elemnt " +
                    jQuery('input[name="quantity"]').val()
            );
        }
    });

    const enableUrlUpdate = false; // 👈 Bật (true) hoặc tắt (false) cập nhật ?attribute trên URL

    // Mảng lưu thứ tự các nhóm thuộc tính (attribute category)
    const categoryOrder = [];
    $(".wrapper_attribute .attribute").each(function () {
        const catId = parseInt($(this).data("category-id"));
        if (!categoryOrder.includes(catId)) {
            categoryOrder.push(catId);
        }
    });

    // Biến lưu lựa chọn hiện tại: { category_id: attribute_canonical }
    let currentSelection = {};

    // Hàm chính xử lý cập nhật trạng thái lựa chọn và giao diện
    function applyFilterAndUpdateUI() {
        $(".wrapper_attribute .attribute").each(function () {
            const $attributeGroup = $(this);
            const catId = parseInt($attributeGroup.data("category-id"));
            const $options = $attributeGroup.find(".choose_attribute");

            const availableAttrIds = new Set(); // Những lựa chọn hợp lệ

            $options.each(function () {
                const canonical = $(this).data("attribute-canonical");

                // Tạo bản sao lựa chọn hiện tại + thử chọn thuộc tính mới
                const simulatedSelection = {
                    ...currentSelection,
                    [catId]: canonical,
                };

                // Kiểm tra tổ hợp này có trùng biến thể nào còn hàng không
                const isValid = variantList.some((variant) => {
                    if (variant.quantity <= 0) return false;

                    return Object.entries(simulatedSelection).every(
                        ([sCatId, sCanonical]) => {
                            return variant.m_attributes.some(
                                (attr) =>
                                    attr.attribute_category_id == sCatId &&
                                    attr.canonical == sCanonical
                            );
                        }
                    );
                });

                if (isValid) {
                    availableAttrIds.add(canonical); // Nếu hợp lệ thì thêm vào danh sách
                }
            });

            // Cập nhật giao diện từng lựa chọn
            $options.each(function () {
                const $opt = $(this);
                const canonical = $opt.data("attribute-canonical");
                $opt.removeClass("disabled");

                if (!availableAttrIds.has(canonical)) {
                    $opt.addClass("disabled"); // Gán disabled nếu không hợp lệ
                }

                // Gỡ lựa chọn nếu đã chọn nhưng giờ không còn hợp lệ
                if ($opt.hasClass("selected") && $opt.hasClass("disabled")) {
                    delete currentSelection[catId];
                    $opt.removeClass("selected");
                }
            });

            // ✅ Cập nhật tên đã chọn vào span.attribute_item > span
            const selectedCanonical = currentSelection[catId];
            const $selectedOpt = $options.filter(".selected");
            const selectedName = $selectedOpt.find("span").text() || "";
            $attributeGroup.find(".attribute_item span").text(selectedName);
        });

        // Cập nhật thông tin biến thể và URL
        updateVariantInfo();
        updateUrlParams();
    }

    // Cập nhật thông tin của biến thể đang chọn: giá, số lượng, hình ảnh, SKU
    function updateVariantInfo() {
        if (Object.keys(currentSelection).length !== categoryOrder.length) {
            $(".variant_action").hide(); // Nếu chưa chọn đủ thì ẩn
            return;
        }

        // Tìm biến thể khớp với toàn bộ lựa chọn hiện tại
        const matchedVariant = variantList.find((variant) => {
            if (variant.quantity <= 0) return false;

            return categoryOrder.every((catId) => {
                const selectedCanonical = currentSelection[catId];
                return variant.m_attributes.some(
                    (attr) =>
                        attr.attribute_category_id == catId &&
                        attr.canonical == selectedCanonical
                );
            });
        });

        if (matchedVariant) {
            $(".variant_action").show(); // Hiển thị thông tin nếu có

            setupVariantName(matchedVariant);
            setupVariantCode(matchedVariant);
            setupVariantPrice(matchedVariant);
            setupVariantGallery(matchedVariant);

            //console.log(matchedVariant);
        } else {
            $(".variant-info").hide();
        }
    }

    // Cập nhật URL với query ?attribute=... (nếu bật)
    function updateUrlParams() {
        if (!enableUrlUpdate) return;

        const selectedAttributes = Object.values(currentSelection).join(",");
        const currentUrl = window.location.href.split("?")[0];
        const newUrl = selectedAttributes
            ? currentUrl + "?attribute=" + selectedAttributes
            : currentUrl;
        window.history.replaceState({}, "", newUrl); // Không reload trang
    }

    // Đọc lựa chọn từ URL (nếu có ?attribute=...)
    function parseUrlParams() {
        const urlParams = new URLSearchParams(window.location.search);
        const attributes = urlParams.get("attribute");
        if (attributes) {
            const selectedAttributes = attributes.split(",");

            selectedAttributes.forEach((attribute) => {
                $(".wrapper_attribute .attribute").each(function () {
                    const $group = $(this);
                    const catId = parseInt($group.data("category-id"));
                    const $option = $group.find(
                        '.choose_attribute[data-attribute-canonical="' +
                            attribute +
                            '"]'
                    );

                    if ($option.length) {
                        currentSelection[catId] = attribute;
                        $option
                            .addClass("selected")
                            .siblings()
                            .removeClass("selected");
                    }
                });
            });
        }
    }

    // Nếu không có lựa chọn nào ban đầu, tự chọn biến thể hợp lệ đầu tiên
    function selectFirstValidVariant() {
        const validVariant = variantList.find((v) => v.quantity > 0);
        if (!validVariant) return;

        validVariant.m_attributes.forEach((attr) => {
            currentSelection[attr.attribute_category_id] = attr.canonical;

            const $group = $(
                '.wrapper_attribute .attribute[data-category-id="' +
                    attr.attribute_category_id +
                    '"]'
            );
            const $option = $group.find(
                '.choose_attribute[data-attribute-canonical="' +
                    attr.canonical +
                    '"]'
            );
            if ($option.length) {
                $option.addClass("selected").siblings().removeClass("selected");
            }
        });
    }

    // Bắt sự kiện click vào thuộc tính

    $(document).on("click", ".choose_attribute", function () {
        const $this = $(this);
        if ($this.hasClass("disabled")) return; // Không xử lý nếu bị disabled

        const canonical = $this.data("attribute-canonical");
        const catId = parseInt($this.closest(".attribute").data("category-id"));

        // Nếu đã được chọn → huỷ chọn
        // if ($this.hasClass('selected')) {
        //     delete currentSelection[catId]; // xóa khỏi currentSelection
        //     $this.removeClass('selected');
        // } else {
        currentSelection[catId] = canonical;
        $this.addClass("selected").siblings().removeClass("selected");
        //}

        applyFilterAndUpdateUI(); // Cập nhật giao diện sau khi chọn
    });

    // --- Khởi tạo khi trang tải ---
    parseUrlParams(); // Đọc thuộc tính từ URL

    if (Object.keys(currentSelection).length === 0) {
        selectFirstValidVariant(); // Tự chọn nếu chưa có lựa chọn
    }

    applyFilterAndUpdateUI(); // Áp dụng lựa chọn ban đầu

    // Hàm round tương tự PHP trong JavaScript
    function round(number, precision) {
        const factor = Math.pow(10, precision);
        return Math.round(number * factor) / factor;
    }
    function formatPrice(price) {
        return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function setupVariantName(matchedVariant) {
        let productVariantName =
            $(".variant_name").attr("data-name") + " - " + matchedVariant.name;
        $(".variant_name").html(productVariantName);
    }
    function setupVariantCode(matchedVariant) {
        $(".variant_sku").text(matchedVariant.sku);
    }
    function setupVariantPrice(matchedVariant) {
        let price = matchedVariant.price;
        let sale_price = matchedVariant.sale_price;
        let price_html = "";

        if (sale_price > 0 && sale_price < price) {
            let percent = round(((price - sale_price) / price) * 100, 1);

            price_html +=
                "<div class='sale_price'>" +
                formatPrice(sale_price) +
                "đ</div>";
            price_html += "<div class='price'>";
            price_html +=
                "<span class='percentage_off'>-" + percent + "% Off</span>";
            price_html +=
                "<span class='price_old'>" + formatPrice(price) + "đ</span>";
            price_html += "</div>";
        } else {
            price_html =
                "<div class='sale_price'>" + formatPrice(price) + "đ</div>";
        }

        $(".price_dtP").html(price_html);
    }
    function setupVariantGallery(matchedVariant) {
        let album = matchedVariant.album.split(",");

        let html = "";
        if (album) {
            html += "<div class='thumbnailProduct'>";
            album.forEach((val) => {
                html += "<div class='thumbnail'>";
                html += "<img src='" + val + "'>";
                html += "</div>";
            });
            html += "</div>";

            html += "<div class='galleryProduct'>";
            album.forEach((val) => {
                html +=
                    "<a class='fancybox-thumb' data-fancybox='fancyboxgalleryProduct' href='" +
                    val +
                    "' title=''>";
                html += "<img src='" + val + "'>";
                html += "</a>";
            });
            html += "</div>";

            $("#gallery_Product").html(html);
            slickAlbumDetailProduct();
        }
    }
});
