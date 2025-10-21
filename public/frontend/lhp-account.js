(function ($) {
    "use strict";
    var LHP = {};

    var _token = $('meta[name="csrf-token"]').attr("content");

    LHP.view_detailOrder = () => {
        $(document).on("click", ".view_detailOrder", function (e) {
            e.preventDefault();

            let _this = $(this);
            let id = _this.attr('data-id');

            LHP.Ajax_ViewDetailOrder(id);
        });
    }

    LHP.Ajax_ViewDetailOrder = (id) => {
        $.ajax({
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            type: "POST",
            url: "ajax/order/viewDetailOrder",
            data: {
                id: id
            },
            beforeSend: function () {
                
            },
            success: function (res) {
                $(".popupDetailOrder").html(res.html);

                $('.opacity_popupDetailOrder').fadeIn();
                $(".popupDetailOrder").css({
                        visibility: "visible",
                        opacity: 0,
                }).animate({
                            opacity: 1,
                        },
                        200
                );
            },
            error: function (t) {},
        });
    };

    LHP.closePopup = () => {
        $(document).on("click", ".opacity_popupDetailOrder", function (e) {
            $('.opacity_popupDetailOrder').fadeOut();
            $(".popupDetailOrder").animate(
                {
                    opacity: 0,
                },
                300,
                function () {
                    // Ẩn hoàn toàn sau khi animation kết thúc
                    $(this).css("visibility", "hidden");
                }
            );

        });
    }
    LHP.close_popupDetailOrder = () => {
        $(document).on("click", ".close_popupDetailOrder", function (e) {
            $('.opacity_popupDetailOrder').fadeOut();
            $(".popupDetailOrder").animate(
                {
                    opacity: 0,
                },
                300,
                function () {
                    // Ẩn hoàn toàn sau khi animation kết thúc
                    $(this).css("visibility", "hidden");
                }
            );

        });
    }

    LHP.uploadAvatar = () => {
        $(document).on("click", ".editAvatar", function (event) {
            $('#fileInput').click();
        });
    }

    LHP.renderAvatar = () => {
        $(document).on("change", "#fileInput", function (event) {
            var file = event.target.files[0];
            if (file) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    // Update the profile image preview
                    $('#profileImage').attr('src', e.target.result);

                    // Cập nhật giá trị trường ẩn với dữ liệu base64
                    var imageInput = $('#imageInput');
                    if (imageInput.length === 0) {
                        // Nếu trường ẩn chưa tồn tại, tạo mới
                        $('#formUpdateProfile').append('<input id="imageInput" type="hidden" name="image">');
                    }
                    $('#imageInput').val(e.target.result);
                };

                reader.readAsDataURL(file);
            }
        });
    }
    
    $(document).ready(function () {
        LHP.view_detailOrder();
        LHP.closePopup();
        LHP.close_popupDetailOrder();

        LHP.uploadAvatar();
        LHP.renderAvatar();
    });
})(jQuery);
