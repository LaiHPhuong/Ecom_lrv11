(function ($) {
    "use strict";
    var LHP = {};
    var _token = $('meta[name="csrf-token"]').attr("content");

    LHP.changeObjectReview = () => {
        $(document).on("change", "#objectReview", function () {
            let _this = $(this);
            let option = {
                productId: _this.val(),
                _token: _token,
            };

            $.ajax({
                url: "ajax/review/options",
                type: "POST",
                data: option,
                dataType: "JSON",
                success: function (res) {
                    //console.log(res);
                    $('#replyReview').html();
                    
                    // Start with the ROOT option
                    let html = '<option value="0">[ROOT]</option>';

                    // Loop through the array of items
                    $.each(res, function (index, item) {
                        html += `<option value="${item.id}">${item.text}</option>`;
                    });

                    // Set the HTML content of the select element
                    $('#replyReview').html(html);
                    
                },
                error: function (jqXHR, textStatus, errorThrow) {
                    console.log("Lỗi:" + textStatus + " " + errorThrow);
                },
            });
        });
    };

    $(document).ready(function () {
        LHP.changeObjectReview();
    });
})(jQuery);

