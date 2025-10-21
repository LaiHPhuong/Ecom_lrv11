(function ($) {
    "use strict";
    var LHP = {};

    var _token = $('meta[name="csrf-token"]').attr("content");

    LHP.openPopupReview = () => {
        $(document).on("click", ".showInputRating", function () {
            $(".popup_formRate").fadeIn();
            $(".opacity_formRate").fadeIn();
            $("body").addClass("scrollHide");
        });
    };

    LHP.closePopupReview = () => {
        $(".popup_formRate").fadeOut();
        $(".opacity_formRate").fadeOut();
        $("body").removeClass("scrollHide");
    };

    LHP.opacity_formRate = () => {
        $(document).on("click", ".opacity_formRate", function () {
            LHP.closePopupReview();
        });
    };
    LHP.close_rate = () => {
        $(document).on("click", ".close_rate", function () {
            LHP.closePopupReview();
        });
    };
    LHP.btn_closeRate = () => {
        $(document).on("click", ".btn_closeRate", function () {
            LHP.closePopupReview();
        });
    };

    // chọn xếp hạng(sao) đánh giá
    LHP.chooseRating = () => {
        $(document).on("click", ".rating_star li", function () {
            var selectedValue = parseInt($(this).data("val"));

            $(".rating_star li i").removeClass("active");
            $(".rating_star li p").removeClass("active_slt");

            $(".rating_star li").each(function () {
                if (parseInt($(this).data("val")) <= selectedValue) {
                    $(this).find("i").addClass("active");
                }
            });

            $(this).find("p").addClass("active_slt");
            let star = $(this).find("p").attr("data-val");

            $("#input_star").val(star);

            $(".formRate").addClass("show");
        });
    };

    var imgWrap = "";
    var imgArray = [];
    // tải ảnh đánh giá
    LHP.uploadImageReview = () => {
        $(document).on("change", ".upload__inputfile", function (e) {
            imgWrap = $(".file_upload");
            var maxLength = $(this).attr("data-max_length");

            var files = e.target.files;
            var filesArr = Array.prototype.slice.call(files);
            filesArr.forEach(function (f, index) {
                if (!f.type.match("image.*")) {
                    return;
                }

                if (imgArray.length >= maxLength) {
                    alert(
                        `Bạn chỉ có thể tải lên tối đa ${maxLength} hình ảnh.`
                    );
                    return false;
                }

                var isDuplicate = imgArray.some(function (existingFile) {
                    return existingFile.name === f.name;
                });

                if (isDuplicate) {
                    alert(`Ảnh '${f.name}' đã được tải lên rồi.`);
                    return false;
                }

                imgArray.push(f);

                var reader = new FileReader();
                reader.onload = function (e) {
                    var html =
                        "<div class='upload__img-box'><div style='background-image: url(" +
                        e.target.result +
                        ")' data-number='" +
                        $(".upload__img-close").length +
                        "' data-file='" +
                        f.name +
                        "' class='img-bg'><div class='upload__img-close'></div></div><input type='hidden' name='album[]' value='" +
                        e.target.result +
                        "' style='display: none;' /></div>";
                    imgWrap.append(html);
                };
                reader.readAsDataURL(f);
            });
        });
    };

    // xóa ảnh đánh giá
    LHP.deleteImageReview = () => {
        $(document).on("click", ".upload__img-close", function () {
            var file = $(this).parent().data("file");
            imgArray = imgArray.filter(function (img) {
                return img.name !== file;
            });
            $(this).parent().parent().remove();
        });
    };

    // lấy điểm in ra sao
    LHP.iconStar = () => {
        // Lấy điểm số từ phần tử score_ra
        var scoreText = $(".score_ra").text();
        var score = parseFloat(scoreText.split("/")[0]);

        // Lấy phần tử chứa các sao
        var $starsContainer = $(".allstar_ra");

        // Xóa các sao hiện có để cập nhật lại
        $starsContainer.empty();

        // Tính toán số sao đầy đủ, sao nửa và sao trống
        var fullStars = Math.floor(score);
        var halfStar = score % 1 >= 0.5 ? 1 : 0;
        var emptyStars = 5 - fullStars - halfStar;

        // Thêm các sao đầy đủ
        for (var i = 0; i < fullStars; i++) {
            $starsContainer.append('<i class="iconcmt_allstar"></i>');
        }

        // Thêm sao nửa nếu cần
        if (halfStar) {
            $starsContainer.append('<i class="iconcmt_allhalfstar"></i>');
        }

        // Thêm sao trống
        for (var j = 0; j < emptyStars; j++) {
            $starsContainer.append('<i class="iconcmt_allunstar"></i>');
        }
    };

    // mở popup từ danh sáng 1 hình ảnh đánh giá
    LHP.openPopupCommentImg = () => {
        $(document).on("click", ".PopupCommentImg", function () {
            let _this = $(this);
            if (!_this.hasClass("bgimg")) {
                LHP.initRtSlide();
                let count = parseInt(_this.attr("data-count"));

                LHP.closeAll_PopupCommentImg();

                $(".opacity_reviewImages").fadeIn();
                $(".popup_reviewImages").fadeIn();
                $("body").addClass("scrollHide");

                $(".sliderImages_prI").trigger("to.owl.carousel", count - 1);
            } else {
                $(".opacity_galleryImg").fadeIn();
                $(".popup_galleryImg").fadeIn();

                $("body").addClass("scrollHide");
            }
        });
    };

    // Đóng popup từ hình ảnh đánh giá
    LHP.closePopupCommentImg = () => {
        $(".opacity_reviewImages").fadeOut();
        $(".popup_reviewImages").fadeOut();
        $("body").removeClass("scrollHide");
    };
    LHP.opacity_reviewImages = () => {
        $(document).on("click", ".opacity_reviewImages", function () {
            LHP.closePopupCommentImg();
        });
    };
    LHP.close_prI = () => {
        $(document).on("click", ".close_prI", function () {
            LHP.closePopupCommentImg();
        });
    };

    // Đóng popup từ  danh sáng TẤT CẢ hình ảnh đánh giá
    LHP.closeAll_PopupCommentImg = () => {
        $(".opacity_galleryImg").fadeOut();
        $(".popup_galleryImg").fadeOut();
        $("body").removeClass("scrollHide");
    };
    LHP.opacity_galleryImg = () => {
        $(document).on("click", ".opacity_galleryImg", function () {
            LHP.closeAll_PopupCommentImg();
        });
    };
    LHP.close_pgI = () => {
        $(document).on("click", ".close_pgI", function () {
            LHP.closeAll_PopupCommentImg();
        });
    };

    // Mở popup hình ảnh từ đánh giá
    LHP.goToRSlideByAttID = () => {
        $(document).on("click", ".goToRSlideByAttID", function () {
            let _this = $(this);
            let rtAtt = parseInt(_this.attr("data-rtAtt"));

            $(".rtAtt_" + rtAtt).click();
        });
    };

    // Mở popup trả lời bình luận
    LHP.openRepply = () => {
        $(document).on("click", ".btn_repply", function () {
            let _this = $(this);
            let idRepply = _this.attr("data-idRepply");
            let nameRepply = _this
                .parents(".info_Control")
                .siblings(".info_Name")
                .find(".name")
                .text();

            $(".popup_formRepply .title_ span").text(nameRepply);
            $(".popup_formRepply input[name='idRepply']").val(idRepply);

            $(".opacity_formRepply").fadeIn();
            $(".popup_formRepply").fadeIn();
            $("body").addClass("scrollHide");
        });
    };

    // Đóng popup trả lời bình luận
    LHP.closeRepply = () => {
        $(".opacity_formRepply").fadeOut();
        $(".popup_formRepply").fadeOut();
        $("body").removeClass("scrollHide");
    };
    LHP.opacity_formRepply = () => {
        $(document).on("click", ".opacity_formRepply", function () {
            LHP.closeRepply();
        });
    };
    LHP.close_repply = () => {
        $(document).on("click", ".close_repply", function () {
            LHP.closeRepply();
        });
    };

    LHP.initRtSlide = () => {
        $(".sliderImages_prI").owlCarousel({
            items: 1,
            loop: true,
            margin: 10,
            nav: true,
            navText: [
                '<i class="fa fa-angle-left" aria-hidden="true"></i>',
                '<i class="fa fa-angle-right" aria-hidden="true"></i>',
            ],
            dots: false,
            autoplay: false,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
        });
    };

    LHP.review = () => {
        $(document).on("click", ".btn_submitRate", function (e) {
            e.preventDefault();
            let _this = $(this);
            let _parent = _this.parents(".formRate");
            let option = {
                fullname: _parent.find("input[name=fullname]").val(),
                phone: _parent.find("input[name=phone]").val(),
                description: _parent.find("textarea[name=description]").val(),
                score: _parent.find("input[name=score]").val(),
                product_id: _parent.find("input[name=product_id]").val(),
                parent_id: _parent.find("input[name=parent_id]").val(),
                album: _parent
                    .find("input[name='album[]']")
                    .map(function () {
                        return $(this).val();
                    })
                    .get(),
                _token: _token,
            };

            if (typeof option.fullname == "undefined") {
                alert("Bạn chưa nhập họ tên");
                return false;
            }

            if (typeof option.score == "undefined") {
                alert("Bạn chưa chọn điểm đánh giá");
                return false;
            }

            $.ajax({
                url: "ajax/review/create",
                type: "POST",
                data: option,
                dataType: "json",
                beforeSend: function () {},
                success: function (res) {
                    if (res.code === 10) {
                        toastr.success(res.message, "Thông báo từ hệ thống!");
                        LHP.closePopupReview();
                        location.reload();
                    } else {
                        toastr.error(res.message, "Thông báo từ hệ thống!");
                    }
                },
            });
        });
    };

    LHP.repplyReview = () => {
        $(document).on("click", ".btn_submitRepply", function (e) {
            e.preventDefault();
            let _this = $(this);
            let _parent = _this.parents(".formRepply");
            let option = {
                fullname: _parent.find("input[name=fullname]").val(),
                phone: _parent.find("input[name=phone]").val(),
                description: _parent.find("textarea[name=description]").val(),
                score: null,
                product_id: _parent.find("input[name=product_id]").val(),
                parent_id: _parent.find("input[name=idRepply]").val(),
                album: null,
                _token: _token,
            };

            if (typeof option.fullname == "undefined") {
                alert("Bạn chưa nhập họ tên");
                return false;
            }

            $.ajax({
                url: "ajax/review/create",
                type: "POST",
                data: option,
                dataType: "json",
                beforeSend: function () {},
                success: function (res) {
                    if (res.code === 10) {
                        toastr.success(res.message, "Thông báo từ hệ thống!");
                        LHP.closePopupReview();
                        location.reload();
                    } else {
                        toastr.error(res.message, "Thông báo từ hệ thống!");
                    }
                },
            });
        });
    };

    LHP.filterReview = () => {
        $(document).on("click", ".filter_list li", function () {
            let _this = $(this);
            $(".filter_list li").removeClass("current");
            _this.addClass("current");

            let id = $("#product_id").val();
            let page = $(".paginationReview .page-item.active a").attr(
                "data-page"
            );
            let star = _this.text().replace(/\s+/g, "");
            let order = $(".boxsort__list .active").attr("data-val");
            let hasImg = $(".filter_image").hasClass("checked")
                ? $(".filter_image").attr("data-check")
                : 0;

            let option = {
                id: id,
                page: page,
                star: isNaN(star) ? 0 : star,
                order: order,
                hasImg: hasImg,
                _token: _token,
            };
            //console.log(option);
            LHP.ajaxReview(option);
        });
    };

    LHP.showSortReview = () => {
        $(document).on("click", ".boxsort__click", function () {
            let _this = $(this);
            _this.toggleClass("arr");

            $(".boxsort__list").each(function () {
                $(this).is(":visible") ? $(this).fadeOut() : $(this).fadeIn();
            });
        });
    };

    LHP.sortReview = () => {
        $(document).on("click", ".boxsort__list li", function () {
            let _this = $(this);
            $(".boxsort__list li").removeClass("active");
            _this.addClass("active");
            let text = _this.text();
            $(".boxsort__click-show span").text(text);

            let id = $("#product_id").val();
            let page = $(".paginationReview .page-item.active a").attr(
                "data-page"
            );
            let star = isNaN(
                parseInt($(".filter_list .current").text().replace(/\s+/g, ""))
            )
                ? 0
                : parseInt(
                      $(".filter_list .current").text().replace(/\s+/g, "")
                  );
            let order = _this.attr("data-val");
            let hasImg = $(".filter_image").hasClass("checked")
                ? $(".filter_image").attr("data-check")
                : 0;

            let option = {
                id: id,
                page: page,
                star: star,
                order: order,
                hasImg: hasImg,
                _token: _token,
            };
            //console.log(option);
            LHP.ajaxReview(option);
        });
    };

    LHP.filterImgReview = () => {
        $(document).on("click", ".filter_image", function () {
            let _this = $(this);
            _this.toggleClass("checked");

            let id = $("#product_id").val();
            let page = $(".paginationReview .page-item.active a").attr(
                "data-page"
            );
            let star = isNaN(
                parseInt($(".filter_list .current").text().replace(/\s+/g, ""))
            )
                ? 0
                : parseInt(
                      $(".filter_list .current").text().replace(/\s+/g, "")
                  );
            let order = $(".boxsort__list .active").attr("data-val");

            let hasImg = _this.hasClass("checked")
                ? _this.attr("data-check")
                : 0;
            let option = {
                id: id,
                page: page,
                star: star,
                order: order,
                hasImg: hasImg,
                _token: _token,
            };
            //console.log(option);
            LHP.ajaxReview(option);
        });
    };

    LHP.paginationReview = () => {
        $(document).on("click", ".paginationReview a", function (e) {
            e.preventDefault();
            let _this = $(this);
            let id = $("#product_id").val();
            let page = _this.attr("data-page");
            let star = isNaN(
                parseInt($(".filter_list .current").text().replace(/\s+/g, ""))
            )
                ? 0
                : parseInt(
                      $(".filter_list .current").text().replace(/\s+/g, "")
                  );
            let order = $(".boxsort__list .active").attr("data-val");
            let hasImg = $(".filter_image").hasClass("checked")
                ? $(".filter_image").attr("data-check")
                : 0;
            let option = {
                id: id,
                page: page,
                star: star,
                order: order,
                hasImg: hasImg,
                _token: _token,
            };
            //console.log(option);

            LHP.ajaxReview(option);
        });
    };

    LHP.ajaxReview = (option) => {
        $.ajax({
            url: "ajax/review/load",
            type: "POST",
            data: option,
            dataType: "json",
            beforeSend: function () {},
            success: function (res) {
                $("#reviews").html(res.html);

                // Cuộn đến phần #reviews
                $("html, body").animate(
                    {
                        scrollTop: $("#reviews").offset().top,
                    },
                    500
                ); // 500ms là thời gian cuộn, bạn có thể điều chỉnh
            },
        });
    };

    $(document).ready(function () {
        LHP.openPopupReview();

        LHP.opacity_formRate();
        LHP.close_rate();
        LHP.btn_closeRate();

        LHP.chooseRating();

        LHP.uploadImageReview();
        LHP.deleteImageReview();

        LHP.iconStar();

        LHP.openPopupCommentImg();
        LHP.opacity_reviewImages();
        LHP.close_prI();

        LHP.opacity_galleryImg();
        LHP.close_pgI();

        LHP.goToRSlideByAttID();

        LHP.openRepply();
        LHP.opacity_formRepply();
        LHP.close_repply();

        LHP.review();
        LHP.repplyReview();

        LHP.paginationReview();

        LHP.filterReview();
        LHP.showSortReview();
        LHP.sortReview();
        LHP.filterImgReview();
    });
})(jQuery);
