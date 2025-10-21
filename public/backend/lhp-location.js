(function ($) {
    "use strict";
    var LHP = {};

    var _token = $('meta[name="csrf-token"]').attr("content");

    LHP.getLocation = () => {
        $(document).on("change", ".location", function () {
            let _this = $(this);
            let option = {
                data: {
                    location_id: _this.val(),
                },
                target: _this.attr("data-target"),
            };

            //console.log(option);
            LHP.sendDataToGetLocation(option);
        });
    };

    LHP.sendDataToGetLocation = (option) => {
        $.ajax({
            url: "ajax/location/getLocation",
            type: "GET",
            data: option,
            dataType: "JSON",
            success: function (res) {
                $("." + option.target).html(res.html);

                if (district_id != "" && option.target == "districts") {
                    $(".districts").val(district_id).trigger("change");
                }
                if (ward_id != "" && option.target == "wards") {
                    $(".wards").val(ward_id).trigger("change");
                }
            },
            error: function (jqXHR, textStatus, errorThrow) {
                console.log("Lỗi:" + textStatus + " " + errorThrow);
            },
        });
    };

    LHP.loadCity = () => {
        if (province_id != "") {
            $(".provinces").val(province_id).trigger("change");
        }
    };

    $(document).ready(function () {
        LHP.getLocation();
        LHP.loadCity();
    });
})(jQuery);
