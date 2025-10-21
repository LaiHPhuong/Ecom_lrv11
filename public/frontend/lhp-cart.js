$(document).ready(function () {
    var _token = $('meta[name="csrf-token"]').attr("content");

    $(".item_anotheroption").on("click", function () {
        let _this = $(this);
        _this.toggleClass("active");
        _this.siblings(".input_anotheroption").toggleClass("active");
        return false;
    });

    // Thêm giỏ hàng
    $(document).on("click", ".addToCart", function () {
        let _this = $(this);
        let id = _this.attr("data-id");
        let quantity = $("#quantity").val();
        if (typeof quantity === "undefined") {
            quantity = 1;
        }

        let attribute_id = [];
        let attribute_canonical = [];
        $(".attribute_value .choose_attribute").each(function () {
            let _this = $(this);
            if (_this.hasClass("selected")) {
                attribute_id.push(_this.attr("data-attribute-id"));
            }

            if (_this.hasClass("selected")) {
                attribute_canonical.push(_this.attr("data-attribute-canonical"));
            }
        });

        let option = {
            id: id,
            quantity: quantity,
            attribute_id: attribute_id,
            attribute_canonical: attribute_canonical,
            _token: _token,
        };

        //console.log(option);

        $.ajax({
            url: "ajax/cart/create",
            data: option,
            type: "POST",
            dataType: "json",
            beforeSend: function () {},
            success: function (res) {
                //console.log(res.cart.cartTotalItems);

                toastr.clear();
                if (res.code === 10) {
                    $("#cartTotal").html(res.cart.cartTotalItems);
                    toastr.success(res.messages, "Thông báo từ hệ thống!");
                    if (_this.hasClass("buy_now")) {
                        window.location.href = "thanh-toan";
                    }
                } else {
                    toastr.error(
                        "Có vấn đề xảy ra! Hãy thử lại",
                        "Thông báo từ hệ thống!"
                    );
                }
            },
        });
    });

    // Tăng giảm số lượng
    $(document).on("click", ".btn-qty", function () {
        let _this = $(this);
        let qtyElement = _this.siblings(".input-qty");
        let qty = qtyElement.val();
        let newQty = _this.hasClass("minus")
            ? parseInt(qty) - 1
            : parseInt(qty) + 1;
        newQty = newQty < 1 ? 1 : newQty;
        qtyElement.val(newQty);

        let option = {
            qty: newQty,
            rowId: _this.siblings(".rowId").val(),
            _token: _token,
        };

        handleUpdateCart(_this, option);
    });

    $(document).on("change", ".input-qty", function () {
        let _this = $(this);
        let option = {
            qty: parseInt(_this.val()) == 0 ? 1 : parseInt(_this.val()),
            rowId: _this.siblings(".rowId").val(),
            _token: _token,
        };

        if (isNaN(option.qty)) {
            toastr.error(
                "Số lượng nhập không chính xác",
                "Thông báo từ hệ thống!"
            );
            return false;
        }

        handleUpdateCart(_this, option);
    });

    function handleUpdateCart(_this, option) {
        $.ajax({
            url: "ajax/cart/update",
            type: "POST",
            data: option,
            dataType: "json",
            beforeSend: function () {},
            success: function (res) {
                //console.log(res);
                toastr.clear();
                if (res.code === 10) {
                    //console.log(res);

                    // render lại html box mã khuyến mãi và thanh toán cuối
                    changeQuantityTotal(res);
                    $("#resultUpdateCart").html(res.resultUpdateCart);
                    toastr.success(res.messages, "Thông báo từ hệ thống!");
                } else {
                    toastr.error(
                        "Có vấn đề xảy ra! Hãy thử lại",
                        "Thông báo từ hệ thống!"
                    );
                }
            },
        });
    }

    // cập nhật số lượng trên icon giỏ hàng header menu
    function changeQuantityTotal(res) {
        $("#cartTotal").html(res.response.cartTotalItems);
    }

    $(document).on("click", ".removeCartItem", function () {
        let _this = $(this);
        let option = {
            rowId: _this.attr("data-row-id"),
            _token: _token,
        };
        $.ajax({
            url: "ajax/cart/delete",
            type: "POST",
            data: option,
            dataType: "json",
            beforeSend: function () {},
            success: function (res) {
                toastr.clear();
                if (res.code === 10) {
                    removeCartItemRow(_this);

                    changeQuantityTotal(res);
                    // render lại html box mã khuyến mãi và thanh toán cuối
                    $("#resultUpdateCart").html(res.resultUpdateCart);
                    toastr.info(res.messages, "Thông báo từ hệ thống!");

                    // nếu xóa đến item cuối thì reload
                    if (
                        res.response.cartTotal == 0 &&
                        res.response.cartTotal == 0
                    ) {
                        setTimeout(function () {
                            location.reload();
                        }, 1000);
                    }
                } else {
                    toastr.error(
                        "Có vấn đề xảy ra! Hãy thử lại",
                        "Thông báo từ hệ thống!"
                    );
                }
            },
        });
    });

    function removeCartItemRow(_this) {
        _this.parents(".item_listingCart").remove();
    }

    // ===============
    // ===============
    // COUPON
    // ===============
    // ===============
    $(document).on("keyup", ".input_coupon", function () {
        let _this = $(this);
        if (_this.val().trim() !== "") {
            $(".btn_coupon").removeClass("disabled").removeAttr("disabled");
        } else {
            $(".btn_coupon").addClass("disabled").attr("disabled", "disabled");
        }
    });

    $("#openCoupon").on("shown.bs.modal", function () {
        let option = {
            cartTotal: $(".input_cartTotal").val(),
            _token: _token,
        };

        //console.log(option);

        $.ajax({
            url: "ajax/coupon/list",
            type: "POST",
            data: option,
            dataType: "json",
            beforeSend: function () {
                $(".listCouponModal").html();
                $(".listCouponModal").html("Đang tải...");
                $(".couponModalFooter").html();
            },
            success: function (res) {
                //console.log(res);
                $(".listCouponModal").html(res.htmlBody);
                $(".couponModalFooter").html(res.htmlFooter);
            },
        });
    });

    $(document).on("click", ".readmoreCoupon", function () {
        let fullItemHtml = $(this).closest(".itemCoupon").html(); // lấy toàn bộ nội dung bên trong .itemCoupon

        // Ẩn modal chính trước, sau đó mở modal chi tiết
        $("#openCoupon").modal("hide");

        // Sau khi modal chính ẩn xong, mở modal chi tiết
        $("#openCoupon").one("hidden.bs.modal", function () {
            $("#detailCouponContent").html(
                `<div class="itemCoupon detail">${fullItemHtml}</div>`
            ); // bọc lại để giữ layout
            $("#detailCouponModal").modal("show");
        });
    });

    // Khi bấm "Quay lại" trong modal chi tiết
    $(document).on("click", ".backToCoupon", function () {
        $("#detailCouponModal").modal("hide");

        $("#detailCouponModal").one("hidden.bs.modal", function () {
            $("#openCoupon").modal("show");
        });
    });

    // $(document).on("click", ".copy__code button", function (e) {
    //     e.preventDefault();
    //     let _this = $(this);
    //     _this.addClass("active");
    //     let coupon = _this.siblings("p").text().trim();
    //     navigator.clipboard.writeText(coupon);
    //     setTimeout(function () {
    //         _this.removeClass("active");
    //     }, 2500);
    // });

    // Chọn coupon
    $(document).on("click", ".applyCoupon", function () {
        let _this = $(this);
        let code = _this.attr("id");

        // Không cho thao tác nếu không đủ điều kiện
        if (_this.hasClass("notAllowed")) return;

        let isSelected = _this.hasClass("selected");

        // Lấy loại mã từ data-type
        let couponType = _this.data("type");

        // Bỏ chọn tất cả mã thuộc cùng loại
        $(".applyCoupon[data-type='" + couponType + "']").removeClass(
            "selected"
        );
        $(
            ".applyCoupon[data-type='" + couponType + "'] ._icon .checked"
        ).addClass("d-none");
        $(
            ".applyCoupon[data-type='" + couponType + "'] ._icon .nonechecked"
        ).removeClass("d-none");

        if (!isSelected) {
            // Chọn mã mới
            _this.addClass("selected");
            _this.find("._icon .nonechecked").addClass("d-none");
            _this.find("._icon .checked").removeClass("d-none");
        }

        // Cập nhật input và text hiển thị
        let selectedCoupons = $(".applyCoupon.selected");
        let selectedCodes = [];

        selectedCoupons.each(function () {
            selectedCodes.push($(this).attr("id"));
        });

        if (selectedCodes.length > 0) {
            // $(".text_selectedCoupon").html(
            //     "Đã chọn mã: " + selectedCodes.join(", ")
            // );
            $(".text_selectedCoupon").html(
                "Đã chọn " + selectedCodes.length + " mã giảm giá"
            );
            $(".input_selectedCoupon").val(selectedCodes.join(","));
        } else {
            $(".text_selectedCoupon").html("Chưa chọn mã giảm giá");
            $(".input_selectedCoupon").val("");
        }
    });

    // Sử dụng coupon
    $(document).on("click", ".addCoupon", function (e) {
        e.preventDefault();
        let _this = $(this);
        let option = {
            cartTotal: $(".input_cartTotal").val(),
            coupon: $(".input_selectedCoupon").val(),
            _token: _token,
        };

        //console.log(option);

        handleApplyCoupon(option);
    });

    $(document).on("click", ".addCouponInput", function (e) {
        e.preventDefault();
        let _this = $(this);
        let input_coupon = $(".input_coupon").val().trim(); // giá trị mới muốn thêm

        let $selectedInput = $(".input_selectedCoupon");

        // Lấy danh sách mã hiện có (nếu có)
        let existingCoupons = $selectedInput.val().trim();
        let couponList = existingCoupons ? existingCoupons.split(",") : [];

        // Kiểm tra nếu mã chưa tồn tại thì thêm vào
        if (input_coupon && !couponList.includes(input_coupon)) {
            couponList.push(input_coupon);
        }

        // Gán lại vào input
        $selectedInput.val(couponList.join(","));

        let option = {
            cartTotal: $(".input_cartTotal").val(),
            coupon: $(".input_selectedCoupon").val(),
            _token: _token,
        };

        handleApplyCoupon(option);
    });

    $(document).on("click", ".removeCoupon", function (e) {
        e.preventDefault();
        let _this = $(this);
        let coupon_remove = _this.attr("data-code");

        // Lấy danh sách mã hiện tại
        let $selectedInput = $(".input_selectedCoupon");
        let existingCoupons = $selectedInput.val().trim();
        let couponList = existingCoupons ? existingCoupons.split(",") : [];

        // Loại bỏ mã lỗi khỏi danh sách
        let updatedList = couponList.filter((code) => code !== coupon_remove);

        // Gán lại vào input
        $selectedInput.val(updatedList.join(","));

        let option = {
            cartTotal: $(".input_cartTotal").val(),
            coupon: $(".input_selectedCoupon").val(),
            _token: _token,
        };

        handleApplyCoupon(option);
    });

    function handleApplyCoupon(option) {
        $.ajax({
            url: "ajax/coupon/applycoupon",
            type: "POST",
            data: option,
            dataType: "json",
            beforeSend: function () {
                $(".spinner-border").removeClass("d-none");
            },
            success: function (res) {
                console.log(res);

                if (res.code == 1) {
                    // reset html coupon đã chọn
                    $(".resultCoupon").html("");
                    $(".tomtatdonhang .coupon_tomtatdonhang").html("");

                    // render html coupon đã chọn
                    $(".resultCoupon").html(res.htmlresultCoupon);
                    $(".tomtatdonhang .coupon_tomtatdonhang").html(
                        res.htmlresultCoupontt
                    );

                    // reset , cập nhật lại giá trị coupon đã chọn
                    $(".input_discountTotal").val("0");
                    if (res.discountTotal > 0) {
                        $(".input_discountTotal").val(res.discountTotal);
                    }

                    // cập nhật lại tổng thanh toán
                    let shippingFee =
                        parseFloat($(".input_shippingFee").val()) || 0;
                    let input_cartTotal =
                        parseFloat($(".input_cartTotal").val()) || 0;
                    let input_discountTotal =
                        parseFloat($(".input_discountTotal").val()) || 0;

                    let input_Total =
                        input_cartTotal + shippingFee - input_discountTotal;

                    $(".input_Total").val("0");
                    $(".input_Total").val(input_Total);
                    $(".finaltotal").html("");
                    $(".finaltotal").html(addCommas(input_Total) + "đ");

                    // Gắn các mã coupon thành công vào input_selectedCoupon
                    $(".input_selectedCoupon").val(res.coupon);

                    // Gán (Reset) "" lại vào input_coupon để cho người dùng có thể dễ nhập các mã tiếp
                    $(".input_coupon").val("");

                    toastr.success(res.message, "Thông báo từ hệ thống!");
                } else if (res.code == 2) {
                    // Lấy danh sách mã hiện tại
                    let $selectedInput = $(".input_selectedCoupon");
                    let existingCoupons = $selectedInput.val().trim();
                    let couponList = existingCoupons
                        ? existingCoupons.split(",")
                        : [];

                    // Loại bỏ mã lỗi khỏi danh sách
                    let updatedList = couponList.filter(
                        (code) => code !== res.coupon
                    );

                    // Gán lại vào input
                    $selectedInput.val(updatedList.join(","));

                    // Gán (Reset) "" lại vào input_coupon để cho người dùng có thể dễ nhập các mã tiếp
                    $(".input_coupon").val("");

                    // Hiển thị thông báo
                    toastr.error(res.message, "Thông báo từ hệ thống!");
                }

                // Tắt modal và hiệu úng load
                $("#openCoupon").modal("hide");
                $(".spinner-border").addClass("d-none");
            },
            error: function () {
                $(".spinner-border").addClass("d-none");
                toastr.error("Có lỗi xảy ra. Vui lòng thử lại.", "Lỗi");
            },
        });
    }

    // ===============
    function addCommas(nStr) {
        nStr = String(nStr);
        nStr = nStr.replace(/\./gi, "");
        let str = "";
        for (let i = nStr.length; i > 0; i -= 3) {
            let a = i - 3 < 0 ? 0 : i - 3;
            str = nStr.slice(a, i) + "." + str;
        }
        str = str.slice(0, str.length - 1);
        return str;
    }
    // ===============
});
