(function ($) {
    "use strict";
    var LHP = {};
    var _token = $('meta[name="csrf-token"]').attr("content");

    LHP.Switchery = () => {
        $(".js-switch").each(function () {
            var switchery = new Switchery(this, {
                color: "#1AB394",
            });
        });
    };

    LHP.select2 = () => {
        if ($(".setupSelect2").length) {
            $(".setupSelect2").select2({ width: "100%" });
        }
    };

    LHP.select2_category = () => {
        if ($(".setupSelect2category").length) {
            $(".setupSelect2category > option[value='0']").prop(
                "disabled",
                true
            );
        }
    };

    // js bật tắt trang thái trang index
    // => truyền vào id cần cập nhật
    // => truyền vào cột cần cập nhật
    // => truyền vào Tên Model , User + Service
    LHP.changStatus = () => {
        $(document).on("change", ".status", function () {
            let _this = $(this);
            let option = {
                value: _this.val(),
                modelId: _this.attr("data-modelId"),
                model: _this.attr("data-model"),
                field: _this.attr("data-field"),
                _token: _token,
            };

            $.ajax({
                url: "ajax/dashboard/changStatus",
                type: "POST",
                data: option,
                dataType: "JSON",
                success: function (res) {
                    console.log(res);
                },
                error: function (jqXHR, textStatus, errorThrow) {
                    console.log("Lỗi:" + textStatus + " " + errorThrow);
                },
            });
        });
    };

    //js check all
    LHP.checkAll = () => {
        if ($("#checkAll").length) {
            $(document).on("click", "#checkAll", function () {
                let isChecked = $(this).prop("checked");

                $(".checkBoxItem").prop("checked", isChecked);
                $(".checkBoxItem").each(function () {
                    let _this = $(this);
                    LHP.changBackground(_this);
                });
            });
        }
    };

    LHP.checkBoxItem = () => {
        if ($(".checkBoxItem").length) {
            $(document).on("click", ".checkBoxItem", function () {
                let _this = $(this);
                LHP.changBackground(_this);

                LHP.allChecked();
            });
        }
    };

    LHP.changBackground = (object) => {
        let isChecked = object.prop("checked");
        if (isChecked) {
            object.closest("tr").addClass("active-bg");
        } else {
            object.closest("tr").removeClass("active-bg");
        }
    };

    LHP.allChecked = () => {
        let allChecked =
            $(".checkBoxItem:checked").length === $(".checkBoxItem").length;
        $("#checkAll").prop("checked", allChecked);
    };
    //END js check all

    //Cập nhật trạng thái cho tất cả
    LHP.changeStatusAll = () => {
        if ($(".changeStatusAll").length) {
            $(document).on("click", ".changeStatusAll", function (e) {
                e.preventDefault();

                if ($(".checkBoxItem").prop("checked")) {
                    let _this = $(this);
                    let idCheck = [];

                    $(".checkBoxItem").each(function () {
                        let checkBox = $(this);
                        if (checkBox.prop("checked")) {
                            idCheck.push(checkBox.val());
                        }
                    });

                    let option = {
                        value: _this.attr("data-value"),
                        model: _this.attr("data-model"),
                        field: _this.attr("data-field"),
                        id: idCheck,
                        _token: _token,
                    };

                    $.ajax({
                        url: "ajax/dashboard/changeStatusAll",
                        type: "POST",
                        data: option,
                        dataType: "JSON",
                        success: function (res) {
                            if (res.flag == true) {
                                let cssActive1 =
                                    "background-color: rgb(26, 179, 148); border-color: rgb(26, 179, 148); box-shadow: rgb(26, 179, 148) 0px 0px 0px 11px inset; transition: border 0.4s ease 0s, box-shadow 0.4s ease 0s, background-color 1.2s ease 0s;";

                                let cssActive2 =
                                    "left: 20px; background-color: rgb(255, 255, 255); transition: background-color 0.4s ease 0s, left 0.2s ease 0s;";

                                let cssUnActive1 =
                                    "box-shadow: rgb(223, 223, 223) 0px 0px 0px 0px inset; border-color: rgb(223, 223, 223); background-color: rgb(255, 255, 255); transition: border 0.4s ease 0s, box-shadow 0.4s ease 0s;";
                                let cssUnActive2 =
                                    "left: 0px; transition: background-color 0.4s ease 0s, left 0.2s ease 0s;";

                                if (option.value == 1) {
                                    for (let i = 0; i < idCheck.length; i++) {
                                        $(".js-switch-" + idCheck[i])
                                            .find("span.switchery")
                                            .attr("style", cssActive1)
                                            .find("small")
                                            .attr("style", cssActive2);

                                        //bỏ check sau khi thự thi sự kiện xong
                                        $(".checkBoxItem").each(function () {
                                            let _this = $(this);
                                            _this
                                                .filter(":checkbox")
                                                .prop("checked", false);
                                            _this
                                                .closest("tr")
                                                .removeClass("active-bg");
                                            LHP.allChecked();
                                        });
                                    }
                                }
                                if (option.value == 0) {
                                    for (let i = 0; i < idCheck.length; i++) {
                                        $(".js-switch-" + idCheck[i])
                                            .find("span.switchery")
                                            .attr("style", cssUnActive1)
                                            .find("small")
                                            .attr("style", cssUnActive2);

                                        $(".checkBoxItem").each(function () {
                                            let _this = $(this);
                                            _this
                                                .filter(":checkbox")
                                                .prop("checked", false);
                                            _this
                                                .closest("tr")
                                                .removeClass("active-bg");
                                            LHP.allChecked();
                                        });
                                    }
                                }
                            }
                            //console.log(res);
                        },
                        error: function (jqXHR, textStatus, errorThrow) {
                            console.log("Lỗi:" + textStatus + " " + errorThrow);
                        },
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Lưu ý!",
                        text: "Bạn chưa chọn dữ liệu để thực hiện chức năng này.",
                    });
                }
            });
        }
    };

    //Thùng rác cho tất cả
    LHP.deleteAll = () => {
        if ($(".deleteAll").length) {
            $(document).on("click", ".deleteAll", function (e) {
                e.preventDefault();

                if ($(".checkBoxItem").prop("checked")) {
                    let _this = $(this);
                    let idCheck = [];

                    $(".checkBoxItem").each(function () {
                        let checkBox = $(this);
                        if (checkBox.prop("checked")) {
                            idCheck.push(checkBox.val());
                        }
                    });

                    let option = {
                        value: _this.attr("data-value"),
                        model: _this.attr("data-model"),
                        field: _this.attr("data-field"),
                        id: idCheck,
                        _token: _token,
                    };

                    $.ajax({
                        url: "ajax/dashboard/deleteAll",
                        type: "POST",
                        data: option,
                        dataType: "JSON",
                        success: function (res) {
                            if (res.flag == true) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Thành công!",
                                    text: "Bạn đã bỏ vào thùng rác thành công.",
                                    confirmButtonText: "OK", // Thêm nút OK
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.reload(); // Tải lại trang khi nhấn OK
                                    }
                                });
                            }
                            //console.log(res);
                        },
                        error: function (jqXHR, textStatus, errorThrow) {
                            console.log("Lỗi:" + textStatus + " " + errorThrow);
                        },
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Lưu ý!",
                        text: "Bạn chưa chọn dữ liệu để thực hiện chức năng này.",
                    });
                }
            });
        }
    };

    //Phục hồi cho tất cả
    LHP.restoreAll = () => {
        if ($(".restoreAll").length) {
            $(document).on("click", ".restoreAll", function (e) {
                e.preventDefault();

                if ($(".checkBoxItem").prop("checked")) {
                    let _this = $(this);
                    let idCheck = [];

                    $(".checkBoxItem").each(function () {
                        let checkBox = $(this);
                        if (checkBox.prop("checked")) {
                            idCheck.push(checkBox.val());
                        }
                    });

                    let option = {
                        value: _this.attr("data-value"),
                        model: _this.attr("data-model"),
                        field: _this.attr("data-field"),
                        id: idCheck,
                        _token: _token,
                    };

                    $.ajax({
                        url: "ajax/dashboard/restoreAll",
                        type: "POST",
                        data: option,
                        dataType: "JSON",
                        success: function (res) {
                            if (res.flag == true) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Thành công!",
                                    text: "Bạn đã khôi phục thành công.",
                                    confirmButtonText: "OK", // Thêm nút OK
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.reload(); // Tải lại trang khi nhấn OK
                                    }
                                });
                            }
                            //console.log(res);
                        },
                        error: function (jqXHR, textStatus, errorThrow) {
                            console.log("Lỗi:" + textStatus + " " + errorThrow);
                        },
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Lưu ý!",
                        text: "Bạn chưa chọn dữ liệu để thực hiện chức năng này.",
                    });
                }
            });
        }
    };

    //Phục hồi cho tất cả
    LHP.trashForceDeleteAll = () => {
        if ($(".trashForceDeleteAll").length) {
            $(document).on("click", ".trashForceDeleteAll", function (e) {
                e.preventDefault();

                if ($(".checkBoxItem").prop("checked")) {
                    let _this = $(this);
                    let idCheck = [];

                    $(".checkBoxItem").each(function () {
                        let checkBox = $(this);
                        if (checkBox.prop("checked")) {
                            idCheck.push(checkBox.val());
                        }
                    });

                    let option = {
                        value: _this.attr("data-value"),
                        model: _this.attr("data-model"),
                        field: _this.attr("data-field"),
                        id: idCheck,
                        _token: _token,
                    };

                    $.ajax({
                        url: "ajax/dashboard/trashForceDeleteAll",
                        type: "POST",
                        data: option,
                        dataType: "JSON",
                        success: function (res) {
                            if (res.flag == true) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Thành công!",
                                    text: "Bạn đã xóa vĩnh viễn thành công.",
                                    confirmButtonText: "OK", // Thêm nút OK
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.reload(); // Tải lại trang khi nhấn OK
                                    }
                                });
                            }
                            //console.log(res);
                        },
                        error: function (jqXHR, textStatus, errorThrow) {
                            console.log("Lỗi:" + textStatus + " " + errorThrow);
                        },
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Lưu ý!",
                        text: "Bạn chưa chọn dữ liệu để thực hiện chức năng này.",
                    });
                }
            });
        }
    };

    LHP.confirmationDelete = () => {
        $(document).on("click", ".confirmationDelete", function (e) {
            e.preventDefault();
            var url = e.currentTarget.getAttribute("href");

            Swal.fire({
                title: "Lưu ý!",
                text: "Hãy chắc chắn bạn muốn thực hiện chức năng này! Không thể khôi phục sau khi xóa.",
                icon: "error",
                showCancelButton: true,
                confirmButtonText: "Đồng ý, xóa!",
                cancelButtonText: "Hủy",
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    };

    LHP.confirmationFormDelete = () => {
        $(document).on("click", ".confirmationFormDelete", function (e) {
            e.preventDefault();
            var form = this;

            Swal.fire({
                title: "Lưu ý!",
                text: "Hãy chắc chắn bạn muốn thực hiện chức năng này! Không thể khôi phục sau khi xóa.",
                icon: "error",
                showCancelButton: true,
                confirmButtonText: "Đồng ý, xóa!",
                cancelButtonText: "Hủy",
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    };


    // setup upload ảnh
    LHP.upLoadToImageInput = () => {
        $(".upload-image").click(function () {
            let input = $(this);
            let type = input.attr("data-type");
            LHP.setupCKfinder2(input, type);
        });
    };
    LHP.setupCKfinder2 = (object, type) => {
        if (typeof type == "undefined") {
            type = "Images";
        }
        var finder = new CKFinder();
        finder.resourceType = type;
        finder.selectActionFunction = function (fileUrl, data) {
            object.val(fileUrl);
        };
        finder.popup();
    };

    LHP.upLoadToImageAvt = () => {
        $(".image-target").click(function () {
            let input = $(this);
            let type = "Images";
            LHP.browseServerAvt(input, type);
        });
    };
    LHP.browseServerAvt = (object, type) => {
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
    };

    // setup CKeditor
    LHP.CKeditorAll = () => {
        if ($(".ck-editor")) {
            $(".ck-editor").each(function () {
                let ckeditor = $(this);
                let elementId = ckeditor.attr("id");
                let elementHeight = ckeditor.attr("data-height");
                LHP.CKeditor4(elementId, elementHeight);
            });
        }
    };
    LHP.CKeditor4 = (elementId, elementHeight) => {
        if (typeof elementHeight == "undefined") {
            elementHeight = 500;
        }

        var content = CKEDITOR.replace(elementId, {
            height: elementHeight,
            // removeButtons: "",
            // entities: true,
            // allowedConent: true,
            // toolbarGroups: [
            //     { name: "clipboard", groups: ["clipboard", "undo"] },
            //     {
            //         name: "editing",
            //         groups: ["find", "selection", "spellchecker"],
            //     },
            //     { name: "links" },
            //     { name: "insert" },
            //     { name: "forms" },
            //     { name: "tools" },
            //     { name: "document", groups: ["mode", "document", "doctools"] },
            //     { name: "others" },
            //     "/",
            //     { name: "basicstyles", groups: ["basicstyles", "cleanup"] },
            //     {
            //         name: "paragraph",
            //         groups: ["list", "indent", "blocks", "align", "bidi"],
            //     },
            //     { name: "styles" },
            //     { name: "colors" },
            //     { name: "about" },
            // ],
        });
        CKFinder.setupCKEditor(content, BASE_URL + "/backend/ck/ckfinder/");
    };

    // Tải nhiều ảnh lên cho CKeditor
    LHP.multipleUploadImageCkeditor = () => {
        $(document).on("click", ".multipleUploadImageCkeditor", function (e) {
            e.preventDefault();

            let object = $(this);
            let target = $(this).attr("data-taget");
            LHP.browseServerCkeditor(object, "Images", target);
        });
    };
    LHP.browseServerCkeditor = (object, type, target) => {
        if (typeof type == "undefined") {
            type = "Images";
        }
        var finder = new CKFinder();
        finder.resourceType = type;
        finder.selectActionFunction = function (fileUrl, data, allFiles) {
            //console.log(allFiles);
            var html = "";
            for (var i = 0; i < allFiles.length; i++) {
                var image = allFiles[i].url;
                html += "<p>";
                html += '<img src="' + image + '" alt="' + image + '"/>';
                html += "<p>";
            }
            CKEDITOR.instances[target].insertHtml(html);
        };
        finder.popup();
    };

    LHP.upLoadToPDF = () => {
        $(".btn_UploadFile").click(function () {
            let _this = $(this);
            let type = _this.attr("data-type");
            LHP.browseServerFile(type);

            _this.parents().find("input").removeClass("d-none");
        });
    };
    LHP.browseServerFile = (type) => {
        if (typeof type == "undefined") {
            type = "Files";
        }
        var finder = new CKFinder();
        finder.resourceType = type;
        finder.selectActionFunction = function (fileUrl, data) {
            $("." + type).val(fileUrl);
        };
        finder.popup();
    };

    //seo
    LHP.seoPreview = () => {
        $(".name_seoPreview").on("keyup", function () {
            let _this = $(this);
            let val = _this.val();

            let slug = LHP.ChangeToSlug(val);

            $(".canonical_seoPreview").val(slug);
        });
    };

    LHP.ChangeToSlug = (value) => {
        var slug;
        //Lấy text từ thẻ input title
        slug = value;
        slug = slug.toLowerCase();
        //Đổi ký tự có dấu thành không dấu
        slug = slug.replace(/á|à|ả|ạ|ã|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ/gi, "a");
        slug = slug.replace(/é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ/gi, "e");
        slug = slug.replace(/i|í|ì|ỉ|ĩ|ị/gi, "i");
        slug = slug.replace(/ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ/gi, "o");
        slug = slug.replace(/ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự/gi, "u");
        slug = slug.replace(/ý|ỳ|ỷ|ỹ|ỵ/gi, "y");
        slug = slug.replace(/đ/gi, "d");
        //Xóa các ký tự đặt biệt
        slug = slug.replace(
            /\`|\~|\!|\@|\#|\||\$|\%|\^|\&|\*|\(|\)|\+|\=|\,|\.|\/|\?|\>|\<|\'|\"|\:|\;|_/gi,
            ""
        );
        //Đổi khoảng trắng thành ký tự gạch ngang
        slug = slug.replace(/ /gi, "-");
        //Đổi nhiều ký tự gạch ngang liên tiếp thành 1 ký tự gạch ngang
        //Phòng trường hợp người nhập vào quá nhiều ký tự trắng
        slug = slug.replace(/\-\-\-\-\-/gi, "-");
        slug = slug.replace(/\-\-\-\-/gi, "-");
        slug = slug.replace(/\-\-\-/gi, "-");
        slug = slug.replace(/\-\-/gi, "-");
        //Xóa các ký tự gạch ngang ở đầu và cuối
        slug = "@" + slug + "@";
        slug = slug.replace(/\@\-|\-\@|\@/gi, "");
        //In slug ra textbox có id “slug”

        return slug;
    };

    //Sắp xếp ảnh trong Album
    LHP.sortUI = () => {
        $("#sortable").sortable();
        $("#sortable").disableSelection();
    };
    LHP.uploadAlbum = () => {
        $(document).on("click", ".upload_picture", function (e) {
            e.preventDefault();
            LHP.browseServerAlbumm();
        });
    };
    LHP.browseServerAlbumm = () => {
        var finder = new CKFinder();
        finder.resourceType = "Images";
        finder.selectActionFunction = function (fileUrl, data, allFiles) {
            var html = "";
            for (var i = 0; i < allFiles.length; i++) {
                var image = allFiles[i].url;
                html += "<li class='ui-state-default'>";
                html += "<div class='thumb'>";
                html += "<span class='img-scaledown'>";
                html += "<img src='" + image + "' alt='" + image + "'/>";
                html +=
                    "<input type='hidden' name='album[]' value='" +
                    image +
                    "' class='form-control' >";
                html += "</span>";
                html += "<span class='delete_image'>";
                html += "<i class='ri-delete-bin-line'></i>";
                html += "</span>";
                html += "</div>";
                html += "</li>";
            }
            $(".click_upload_album").addClass("hiddenAlbum");
            $("#sortable").append(html);
            $(".list_album").removeClass("hiddenAlbum");
        };
        finder.popup();
    };
    LHP.deletePicture = () => {
        $(document).on("click", ".delete_image", function () {
            let _this = $(this);
            _this.parents(".ui-state-default").remove();
            if ($(".ui-state-default").length == 0) {
                $(".click_upload_album").removeClass("hiddenAlbum");
                $(".list_album").addClass("hiddenAlbum");
            }
        });
    };

    LHP.int = () => {
        $(document).on("change keyup blur", ".int", function () {
            let _this = $(this);
            let value = _this.val();
            if (value === "") {
                $(this).val("0");
            }
            value = value.replace(/\./gi, "");
            _this.val(LHP.addCommas(value));
            if (isNaN(value)) {
                _this.val("0");
            }
        });

        $(document).on("keydown", ".int", function (e) {
            let _this = $(this);
            let data = _this.val();
            if (data == 0) {
                let unicode = e.keyCode || e.which;
                if (unicode != 190) {
                    _this.val("");
                }
            }
        });
    };

    LHP.addCommas = (nStr) => {
        nStr = String(nStr);
        nStr = nStr.replace(/\./gi, "");
        let str = "";
        for (let i = nStr.length; i > 0; i -= 3) {
            let a = i - 3 < 0 ? 0 : i - 3;
            str = nStr.slice(a, i) + "." + str;
        }
        str = str.slice(0, str.length - 1);
        return str;
    };

    LHP.setUpDatetimepicker = () => {
        if ($(".datepicker").length) {
            $(".datepicker").datetimepicker({
                timepicker: true,
                format: "d/m/Y H:i",
                minDate: new Date(),
            });
        }
    };

    LHP.setUpDateRangePicker = () => {
        if ($(".rangepicker").length > 0) {
            var startDate = moment().startOf("month"); // Ngày đầu tiên của tháng hiện tại
            var endDate = moment().add(1, "month").endOf("month"); // Ngày cuối cùng của tháng kế tiếp
            $(".rangepicker").daterangepicker({
                timePicker: true,
                startDate: startDate,
                endDate: endDate,
                locale: {
                    format: "DD-MM-YY", // Định dạng ngày tháng
                },
            });
        }
    };

    $(document).ready(function () {
        LHP.Switchery();
        LHP.select2();
        LHP.select2_category();
        LHP.changStatus();
        LHP.checkAll();
        LHP.checkBoxItem();
        LHP.changeStatusAll();
        LHP.deleteAll();

        LHP.restoreAll();
        LHP.trashForceDeleteAll();

        LHP.confirmationDelete();
        LHP.confirmationFormDelete();

        LHP.upLoadToImageInput();
        LHP.upLoadToImageAvt();

        LHP.CKeditorAll();

        LHP.upLoadToPDF();

        LHP.seoPreview();

        LHP.multipleUploadImageCkeditor();

        LHP.sortUI();
        LHP.uploadAlbum();
        LHP.deletePicture();

        LHP.int();

        LHP.setUpDatetimepicker();
        LHP.setUpDateRangePicker();
    });
})(jQuery);
