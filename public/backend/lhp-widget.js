$(document).ready(function () {
    var _token = $('meta[name="csrf-token"]').attr("content");

    // Khởi tạo kéo thả vùng có thể drop
    $(".widget_zone").each(function () {
        new Sortable(this, {
            group: {
                name: "widget_zone",
                pull: true, // cho reorder trong vùng
                put: true, // nhận widget mới từ #available_widgets
            },
            animation: 150,
            onAdd: function (evt) {
                let $original = $(evt.item);
                let widget = $original.data("widget");
                let label = $original.find("strong").text().trim();

                let $newWidget = generateWidgetHTML(widget, label);
                $original.replaceWith($newWidget); // Gắn widget mới vào DOM

                // Sau khi đã gắn vào DOM, gọi Ajax
                $.ajax({
                    url: "widget/ajax/form",
                    type: "POST",
                    data: {
                        class: widget,
                        _token: _token,
                    },
                    dataType: "JSON",
                    success: function (res) {
                        $newWidget.find(".widget_form").html(res.html);

                        upLoadToImageAvt();
                    },
                    error: function () {
                        $newWidget
                            .find(".widget_form")
                            .html(
                                '<div class="text-danger">Lỗi tải form widget</div>'
                            );
                    },
                });
            },

            onMove: function (evt, originalEvent) {
                let fromGroup =
                    evt.from.getAttribute("id") || evt.from.className;
                let toGroup = evt.to.getAttribute("id") || evt.to.className;

                // Cho phép drag từ #available_widgets sang vùng widget_zone
                if (fromGroup === "available_widgets") {
                    return true; // cho phép
                }

                // Cho phép reorder trong cùng 1 vùng widget_zone
                if (
                    $(evt.from).hasClass("widget_zone") &&
                    $(evt.to).hasClass("widget_zone") &&
                    evt.from === evt.to
                ) {
                    return true; // cho phép
                }

                // Không cho drag widget giữa các vùng widget_zone khác nhau
                return false;
            },

            // ✅ Thêm sự kiện onEnd để cập nhật vị trí sau khi kéo
            onEnd: function (evt) {
                const $zone = $(evt.to); // vùng đích
                const zone = $zone.data("region"); // lấy tên vùng
                const order = [];

                $zone.find(".widget_item").each(function (index) {
                    const id = $(this).data("id");
                    if (id) {
                        order.push(id); // thêm vào mảng theo thứ tự
                    }
                });

                if (order.length > 0) {
                    $.ajax({
                        url: "widget/ajax/sort",
                        type: "POST",
                        data: {
                            _token: _token,
                            zone: zone,
                            order: order,
                        },
                        success: function (res) {
                            console.log(
                                "Đã cập nhật vị trí widget trong vùng " + zone
                            );
                        },
                        error: function () {
                            console.warn("Lỗi khi cập nhật vị trí");
                        },
                    });
                }
            },
        });
    });

    // Danh sách widget có sẵn
    new Sortable(document.getElementById("available_widgets"), {
        group: {
            name: "widgets",
            pull: "clone",
            put: false,
        },
        sort: false,
        animation: 150,
    });

    // Tạo HTML widget mới khi kéo thả
    function generateWidgetHTML(widget, label) {
        const id = "widget_" + Math.random().toString(36).substr(2, 9);

        const $el = $(`
        <li class="widget_item" data-widget="${widget}" id="${id}">
            <div class="widget_header">
                <div>🔸<strong> ${label}</strong></div>
                <button class="btn btn-secondary toggleWidget"><i class="ri ri-eye-line"></i></button>
            </div>
            <div class="widget_form">Đang tải cấu hình...</div>
        </li>
    `);

        return $el;
    }

    // Sự kiện click trên toàn bộ body
    $("body").on("click", ".toggleWidget", function () {
        var $widgetForm = $(this).closest(".widget_item").find(".widget_form");
        var $icon = $(this).find("i");

        // Chuyển đổi ẩn/hiện widget_form
        $widgetForm.toggle();

        // Thay đổi icon từ ri-eye-line sang ri-eye-off-line
        if ($widgetForm.is(":visible")) {
            $icon.removeClass("ri-eye-off-line").addClass("ri-eye-line");
        } else {
            $icon.removeClass("ri-eye-line").addClass("ri-eye-off-line");
        }
    });

    function upLoadToImageAvt() {
        $(".imageWidget-target").click(function () {
            let input = $(this);
            let type = "Images";
            browseServerAvt(input, type);
        });
    }
    function browseServerAvt(object, type) {
        if (typeof type == "undefined") {
            type = "Images";
        }
        var finder = new CKFinder();
        finder.resourceType = type;
        finder.selectActionFunction = function (fileUrl, data) {
            object.find("img").attr("src", fileUrl);
            object.siblings("input").val(fileUrl);
        };
        finder.popup();
    }

    $("body").on("click", ".removeWidget", function () {
        let _this = $(this);

        _this.parents(".widget_item").remove();
    });

    $(document).on("click", ".widget_form .createWidget", function (e) {
        e.preventDefault();

        let $widgetItem = $(this).closest(".widget_item");
        let region = $widgetItem.closest(".widget_zone").data("region");
        let widgetClass = $widgetItem.data("widget");

        let formData = {};
        $widgetItem.find("input, textarea, select").each(function () {
            let name = $(this).attr("name");
            if (name) formData[name] = $(this).val();
        });

        $.ajax({
            url: "widget/ajax/create",
            method: "POST",
            data: {
                _token: _token,
                region: region,
                widget_class: widgetClass,
                config: JSON.stringify(formData),
            },
            success: function (res) {
                if (res.id) {
                    // Cập nhật vào DOM
                    $widgetItem.attr("data-id", res.id);

                    Swal.fire({
                        icon: "info",
                        title: "Thông báo!",
                        text: "Thêm mới thành công",
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Lưu ý!",
                    text: "Lỗi khi Thêm mới widget",
                });
            },
        });
    });

    $(document).on("click", ".widget_form .updateWidget", function (e) {
        e.preventDefault();

        let $widgetItem = $(this).closest(".widget_item");
        let region = $widgetItem.closest(".widget_zone").data("region");
        let widgetClass = $widgetItem.data("widget");
        let id = $widgetItem.data("id") || null;

        let formData = {};
        $widgetItem.find("input, textarea, select").each(function () {
            let name = $(this).attr("name");
            if (name) formData[name] = $(this).val();
        });

        $.ajax({
            url: "widget/ajax/update",
            method: "POST",
            data: {
                _token: _token,
                id: id,
                region: region,
                widget_class: widgetClass,
                config: JSON.stringify(formData),
            },
            success: function (res) {
                if (res.id) {
                    // Cập nhật vào DOM
                    $widgetItem.attr("data-id", res.id);

                    Swal.fire({
                        icon: "success",
                        title: "Thông báo!",
                        text: "Cập nhật thành công",
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Lưu ý!",
                    text: "Lỗi khi Cập nhật widget",
                });
            },
        });
    });

    $(document).on("click", ".widget_form .deleteWidget", function (e) {
        e.preventDefault();
        let $widgetItem = $(this).closest(".widget_item");
        let id = $widgetItem.data("id") || null;

        $.ajax({
            url: "widget/ajax/delete",
            method: "POST",
            data: {
                _token: _token,
                id: id,
            },
            success: function (res) {
                // Cập nhật vào DOM
                $widgetItem.remove();

                Swal.fire({
                    icon: "success",
                    title: "Thông báo!",
                    text: "Xóa thành công",
                });
            },
            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Lưu ý!",
                    text: "Lỗi khi Xóa widget",
                });
            },
        });
    });

    $(document).on("change", ".publishWidget", function () {
        let $widgetItem = $(this).closest(".widget_item");
        let id = $widgetItem.data("id") || null;
        let value = $(this).val();

        // Gửi Ajax cập nhật trạng thái
        $.ajax({
            url: "widget/ajax/publish",
            method: "POST",
            data: {
                _token: _token,
                id: id,
                value: value,
            },
            success: function (res) {},
            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Lưu ý!",
                    text: "Có lỗi xảy ra khi cập nhật trạng thái.",
                });
            },
        });
    });

    upLoadToImageAvt();
});
