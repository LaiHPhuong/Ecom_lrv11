(function ($) {
    "use strict";
    var LHP = {};
    var counter = 1;
    var _token = $('meta[name="csrf-token"]').attr("content");

    LHP.addSlide = () => {
        $(document).on("click", ".addSlide", function (e) {
            e.preventDefault();

            let _this = $(this);
            let languageId = _this.attr("data-languageId");

            let type = "";
            if (typeof type == "undefined") {
                type == "Images";
            }
            var finder = new CKFinder();
            finder.resoureType = type;
            finder.selectActionFunction = function (fileUrl, data, allFiles) {
                let htmlItem = "";
                for (let i = 0; i < allFiles.length; i++) {
                    let image = allFiles[i].url;
                    htmlItem += LHP.renderSlideItemHtml(image,languageId);
                }

                _this.parents('.wrapper_headslide').siblings(".slide_list").append(htmlItem);
                

                LHP.checkSlideItemLength();
            };
            finder.popup();
        });
    };

    // xuất html item slide
    LHP.renderSlideItemHtml = (image,languageId) => {
        let html = "";

        html += "<div class='ui-state-default'>";
        html += "<div class='slide_item' data-languageId='" + languageId + "'>";
        html += "<div class='img_slide'>";
        html += "<span class='span_image'>";
        html += "<img src='" + image + "' >";
        html +=
            "<input type='hidden' name='translations[" + languageId + "][image][]' value='" + image + "'>";
        html += "</span>";
        html += "<span class='deleteSlide'><i class='mdi mdi-trash-can'></i></span>";
        html += "<span class='selectSlide'>Chọn ảnh</span>";
        html += "</div>";

        html += "<div>";
        html += `
            <div class="mb-3">
                <label>Tiêu đề</label>
                <input class="form-control" type="text" placeholder="Tiêu đề" name="translations[${languageId}][name][]">
            </div>
            <div class="mb-3">
                <label>Mô tả</label>
                <textarea class="form-control" name="translations[${languageId}][description][]"></textarea>
            </div>
            <div class="flex_url_checkbox">
                <input class="form-control" type="text" placeholder="Tiêu đề nút" name="translations[${languageId}][button][]">
                <input class="form-control" type="text" placeholder="URL" name="translations[${languageId}][url][]">
                <div class="flex_checkbox setValueCheckbox">
                    <label for="window">Mở trong tab mới</label>
                    <div class="img_setValueCheckbox">
                        <img src="build/img/unchecked.png">
                        <input type="hidden" name="translations[${languageId}][window][]" value="0" id="window">
                    </div>
                </div>
            </div>
        `;
        html += "</div>";

        html += "</div>";
        html += "</div>";

        return html;
    };

    LHP.setValueCheckbox = () => {
        $(document).on("click", ".setValueCheckbox", function () {
            let _this = $(this);
            let languageId =  _this.parents('.slide_item').attr("data-languageId");
            
            let parent_checked = _this
                .toggleClass("checked")
                .hasClass("checked");

            if (parent_checked) {
                let html =
                    '<img src="build/img/checked.png"><input type="hidden" name="translations['+ languageId +'][window][]" value="1" >';
                _this.find(".img_setValueCheckbox").html("");
                _this.find(".img_setValueCheckbox").append(html);
            } else {
                let html =
                    '<img src="build/img/unchecked.png"><input type="hidden" name="translations['+ languageId +'][window][]" value="0" >';
                _this.find(".img_setValueCheckbox").html("");
                _this.find(".img_setValueCheckbox").append(html);
            }

            return false;
        });
    };

    // Kiểm có dòng item thì ẩn thông báo
    LHP.checkSlideItemLength = () => {
        if ($(".ui-state-default").length) {
            $(".slide_notication").hide();
        } else {
            $(".slide_notication").show();
        }
    };

    LHP.deleteSlide = () => {
        $(document).on("click", ".deleteSlide", function () {
            let _this = $(this);
            _this.parents(".ui-state-default").remove();
            LHP.checkSlideItemLength();
        });
    };

    // Đổi ảnh ở item
    LHP.selectSlide = () => {
        $(document).on("click", ".selectSlide", function () {
            let _this = $(this);
            let type = "";
            if (typeof type == "undefined") {
                type = "Images";
            }
            var finder = new CKFinder();
            finder.resourceType = type;
            finder.selectActionFunction = function (fileUrl, data) {
                _this.siblings(".span_image").find("img").attr("src", fileUrl);
                _this.siblings(".span_image").find("input").val(fileUrl);
            };
            finder.popup();
        });
    };

    // Sắp xếp ảnh ở trang danh sách
    LHP.changeImageOrder = () => {
        $(".tableSlide_index").sortable({
            start: function (event, ui) {
                // Xử lý sự kiện khi bắt đầu kéo phần tử
            },
            stop: function (event, ui) {
                // Xử lý sự kiện khi kết thúc kéo phần tử
            },
            update: function (event, ui) {
                let data = [];

                ui.item
                    .parent(".sortui")
                    .find(".ui-state-default")
                    .each(function () {
                        let _this = $(this);
                        let itemData = {
                            id: _this.find('input[name="slide[id][]"]').val(),
                            image: _this
                                .find('input[name="slide[image][]"]')
                                .val(),
                            name: _this
                                .find('input[name="slide[name][]"]')
                                .val(),
                            alt: _this.find('input[name="slide[description][]"]').val(),
                            description: _this
                                .find('input[name="slide[button][]"]')
                                .val(),
                            canonical: _this
                                .find('input[name="slide[url][]"]')
                                .val(),
                            window: _this
                                .find('input[name="slide[window][]"]')
                                .val(),
                        };

                        data.push(itemData);
                    });
                //console.log(data);
                $.ajax({
                    url: "ajax/slide/orderSlideIndex",
                    type: "POST",
                    data: {
                        payload: data,
                        _token: _token,
                    },
                    dataType: "json",
                    success: function (res) {
                        console.log(res);
                    },
                });
            },
        });
    };

    $(document).ready(function () {
        LHP.addSlide();
        LHP.deleteSlide();
        LHP.setValueCheckbox();

        LHP.selectSlide();
        LHP.changeImageOrder();
    });
})(jQuery);
