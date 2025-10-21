(function ($) {
    "use strict";
    var LHP = {};

    var _token = $('meta[name="csrf-token"]').attr("content");

    // nút bật tắt không giới hạn ngày kết thúc
    LHP.couponNeverEnd = () => {
        $(document).on("change", "#neverEndDate", function () {
            let _this = $(this);
            let isChecked = _this.prop("checked");

            if (isChecked) {
                $("input[name=endDate]").val("").attr("disabled", true);
            } else {
                let endDate = $("input[name=startDate]").val();
                $("input[name=endDate]").val(endDate).attr("disabled", false);
            }
        });
    };

    LHP.toggleFreeShippingCheckbox = () => {
        const selectedValue = $('select[name="type"]').val();
        const $checkbox = $('input[name="is_free_shipping"]');

        if (selectedValue !== "shipping") {
            $checkbox.prop("disabled", true);
            $checkbox.prop("checked", false); // bỏ chọn nếu đang chọn
        } else {
            $checkbox.prop("disabled", false);
        }
    };

    // Chọn Loại mã => cho phép chọn Miễn phí vận chuyển
    LHP.changeType = () => {
        $(document).on("change", "select[name='type']", function () {
            LHP.toggleFreeShippingCheckbox();
        });
    };

    // Chọn Kiểu giảm => show mức giảm tối đa
    LHP.discountType = () => {
        $(document).on("change", "select[name='discount_type']", function () {
            let val = $(this).val();

            if (val === "percent") {
                $(".max_discount").removeClass("d-none");
            } else {
                $(".max_discount").addClass("d-none");
                $(".max_discount input").val(0); // reset nếu cần
            }
        });
    };

    $(document).ready(function () {
        LHP.couponNeverEnd();

        LHP.toggleFreeShippingCheckbox();
        LHP.changeType();

        LHP.discountType();
    });
})(jQuery);
