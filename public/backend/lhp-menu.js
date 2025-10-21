(function ($) {
    "use strict";
    var LHP = {};

    var _token = $('meta[name="csrf-token"]').attr("content");

    // Thêm NHÓM MENU ajax
    LHP.createMenuGroup = () => {
        $(document).on("submit", ".form_createMenuGroup", function (e) {
            e.preventDefault();
            let _form = $(this);
            let option = {
                name: _form.find("input[name=name]").val(),
                keyword: _form.find("input[name=keyword]").val(),
                _token: _token,
            };
            //console.log(option);
            $.ajax({
                url: "ajax/menu/createMenuGroup",
                type: "POST",
                data: option,
                dataType: "json",
                beforeSend: function () {
                    _form.find(".result_success").html("");
                    _form.find(".error").html("");
                },
                success: function (res) {
                    console.log(res);
                    if (res.code == 0) {
                        _form.find(".result_success").html(res.message);
                        _form.find("input[name=name]").val("");
                        _form.find("input[name=keyword]").val("");
                        //_form.find(".btn_close").click();

                        $('.listGroupMenu').append(
                            `
                                <li class="itemGroupMenu" data-menuGroupId="${res.data.id}">
                                    <div class="name_itemGroupMenu">
                                        ${res.data.title}
                                    </div>
                                    <div class="edit_itemGroupMenu">
                                        <i class=" ri-pencil-line"></i>
                                    </div>
                                    <div class="del_itemGroupMenu">
                                        <i class="ri-delete-bin-line"></i>
                                    </div>
                                </li>
                            `
                        );

                        $('.listGroupMenu').find('.alert-danger').remove();

                    } else {
                        _form.find(".result_success").html(res.message);
                    }
                },
                error: function (jqXHR, textStatus, errorThorwn) {

                    //console.log(jqXHR);

                    if (jqXHR.status === 422) {
                        let errors = jqXHR.responseJSON.errors;
                        for (let field in errors) {
                            let errorMessage = errors[field];
                            $("." + field).html();
                            errorMessage.forEach(function (message) {
                                $("." + field).html(message);
                            });
                        }
                    }
                },
            });
        });
    };

    // Xem NHÓM MENU ajax
    LHP.editMenuGroup = () => {
        $(document).on("click", ".edit_itemGroupMenu", function (e) {
            e.preventDefault();
            let _this = $(this);
            let menuGroupId = _this.parents().attr('data-menuGroupId');

            let option = {
                id: menuGroupId,
                _token: _token,
            };

            //console.log(option);

            $.ajax({
                url: "ajax/menu/editMenuGroup",
                type: "POST",
                data: option,
                dataType: "json",
                beforeSend: function () {
                    
                },
                success: function (res) {
                    if (res.code == 0) {
                        //console.log(res);
                        $('#editMenuGroup .modal-content').html(res.data);
                        $("#editMenuGroup").modal("show");
                    }
                },
                error: function (jqXHR, textStatus, errorThorwn) {
                    //console.log(jqXHR);
                },
            });
        });
    };

    // Sửa NHÓM MENU ajax
    LHP.updateMenuGroup = () => {
        $(document).on("submit", ".form_updateMenuGroup", function (e) {
            e.preventDefault();
            let _form = $(this);
            let option = {
                id: _form.find("input[name=id]").val(),
                name: _form.find("input[name=name]").val(),
                keyword: _form.find("input[name=keyword]").val(),
                publish: _form.find("input[name=publish]").val(),
                _token: _token,
            };
            //console.log(option);
            $.ajax({
                url: "ajax/menu/updateMenuGroup",
                type: "POST",
                data: option,
                dataType: "json",
                beforeSend: function () {
                    _form.find(".result_success").html("");
                    _form.find(".error").html("");
                },
                success: function (res) {
                    console.log(res);
                    if (res.code == 0) {
                        const updatedItem = `
                            <li class="itemGroupMenu" data-menuGroupId="${res.data.id}">
                                <div class="name_itemGroupMenu">
                                    ${res.data.title}
                                </div>
                                <div class="edit_itemGroupMenu">
                                    <i class="ri-pencil-line"></i>
                                </div>
                                <div class="del_itemGroupMenu">
                                    <i class="ri-delete-bin-line"></i>
                                </div>
                            </li>
                        `;

                        // Tìm và thay thế phần tử
                        $(`.itemGroupMenu[data-menuGroupId="${res.data.id}"]`).replaceWith(updatedItem);

                        $("#editMenuGroup").modal("hide");
                    } else {
                        _form.find(".result_success").html(res.message);
                    }
                },
                error: function (jqXHR, textStatus, errorThorwn) {

                    //console.log(jqXHR);

                    if (jqXHR.status === 422) {
                        let errors = jqXHR.responseJSON.errors;
                        for (let field in errors) {
                            let errorMessage = errors[field];
                            $("." + field).html();
                            errorMessage.forEach(function (message) {
                                $("." + field).html(message);
                            });
                        }
                    }
                },
            });
        });
    };

    // Xóa NHÓM MENU ajax
    LHP.delMenuGroup = () => {
        $(document).on("click", ".del_itemGroupMenu", function (e) {
            e.preventDefault();
            let _this = $(this);
            let menuGroupId = _this.parents().attr('data-menuGroupId');

            let option = {
                id: menuGroupId,
                _token: _token,
            };

            if (typeof menuGroupId != "undefined" && menuGroupId != 0) {
                Swal.fire({
                    title: "Lưu ý!",
                    text: "Không thể khôi phục sau khi xóa. Hãy chắc chắn bạn muốn thực hiện chức năng này!",
                    icon: "error",
                    showCancelButton: true,
                    confirmButtonText: "Đồng ý, xóa!",
                    cancelButtonText: "Hủy",
                }).then((result) => {
                    if (result.isConfirmed) {

                        $.ajax({
                            url: "ajax/menu/delMenuGroup",
                            type: "POST",
                            data: option,
                            dataType: "json",
                            beforeSend: function () {
                                
                            },
                            success: function (res) {
                                if (res.code == 0) {
                                    //console.log(res);
                                    _this.parents('.itemGroupMenu').remove();
                                }
                            },
                            error: function (jqXHR, textStatus, errorThorwn) {
                                //console.log(jqXHR);
                            },
                        });

                    } else {
                        window.location.reload();
                    }
                });
            }

        });
    };

    //
    LHP.chooseMenuGroup = () => {
        $(document).on("click", ".itemGroupMenu .name_itemGroupMenu", function (e) {
            e.preventDefault();
            let _this = $(this);

            let parents = _this.parents('.itemGroupMenu');

            LHP.ajax_activeMenuGroup(parents);
        });
    };

    LHP.chooseFirstMenuGroup = () => {
        $('.itemGroupMenu').each(function (index) {
            if (index === 0) {
                let _this = $(this);

                // Gọi lại hàm xử lý giống như click
                LHP.ajax_activeMenuGroup(_this);

                // Thoát vòng lặp sau phần tử đầu tiên
                return false;
            }
        });
    };

    LHP.ajax_activeMenuGroup = (_this) => {
        let option = {
            id: _this.attr('data-menuGroupId'),
            _token: _token,
        };

        $.ajax({
            url: "ajax/menu/activeMenuGroup",
            type: "POST",
            data: option,
            dataType: "json",
            beforeSend: function () {
                // Show loader
                $('#ajax-loader').removeClass('d-none');
            },
            success: function (res) {
                if (res.code == 0) {
                    $('.itemGroupMenu').removeClass('active');
                    _this.addClass('active');

                    $('#resultMenu').html(res.data);

                    LHP.setupNestable_LANG();
                }
            },
            error: function (jqXHR, textStatus, errorThorwn) {
                //console.log(jqXHR);
            },
            complete: function () {
                // Hide loader
                $('#ajax-loader').addClass('d-none');
            }
        });
    }
    
    LHP.openMenuModel = () => {
        $(document).on("click", ".openMenuModel", function (e) {
            e.preventDefault();
            let _this = $(this);
            let languageId = _this.attr('data-languageid');

            let option = {
                languageId: languageId,
                _token: _token,
            };

            //console.log(option);

            $.ajax({
                url: "ajax/menu/openMenuModel",
                type: "POST",
                data: option,
                dataType: "json",
                beforeSend: function () {
                    
                },
                success: function (res) {
                    $('#menuModel .modal-content').html(res.data);
                    $("#menuModel").modal("show");
                },
                error: function (jqXHR, textStatus, errorThorwn) {
                    //console.log(jqXHR);
                },
            });
        });
    }

    // tạo menu
    LHP.createMenuRow = () => {
        $(document).on("click", ".add_menu", function () {
            let tempId = 'tmp_' + Date.now();

            let _this = $(this);

            let languageId = _this.parents('.accordion').attr('data-languageid');

            let linktext = _this.parents('.accordion-body').find('input[name=linktext]').val();
            let link = _this.parents('.accordion-body').find('input[name=link]').val();

            if (!linktext.trim() && !link.trim()) {
                // Thêm thông báo sau input cuối cùng
                _this.parents('.accordion').find('.text-end').before(
                    '<div class="alert alert-danger ">Vui lòng nhập đầy đủ thông tin</div>'
                );
                return false;
            }

            let htmlMenuRow = `
                    <li class="dd-item" data-id="${tempId}">
                        <div class="dd-handle">
                            <span class="_t">
                                ${linktext}
                            </span>
                        </div>
                        <div class="functionMenu">
                            <div class="edit_functionMenu" data-editing="false">
                                <i class="ri-pencil-line"></i>
                            </div>
                            <div class="del_functionMenu">
                                <i class="ri-delete-bin-line"></i>
                            </div>
                        </div>
                        <div class="d-none itemMenuData">
                            <input class='input_name' type='text' name='translations[${languageId}][${tempId}][name]' value='${linktext}'>
                            <input class='input_canonical' type='text' name='translations[${languageId}][${tempId}][canonical]' value='${link}'>
                            <input class='input_model' type='text' name='translations[${languageId}][${tempId}][model]' value=''>
                        </div>
                    </li>
            `;

            // Nếu trường hợp là edit 1 item menu thì thay thế không append thêm
            let editItemMenu = _this.parents('.editItemMenu');
            if (editItemMenu.length > 0) {
                
                let $targetList = $('.nestable2_' + languageId);

                // Tìm .edit_functionMenu có data-editing="true"
                let $editBtn = $targetList.find(`.edit_functionMenu[data-editing="true"]`);

                // Lấy li cha chứa nó
                let $oldItem = $editBtn.parents('.dd-item').first();

                if ($oldItem.length) {
                    $oldItem.replaceWith(htmlMenuRow);
                }

                $('#menuModel').modal('hide');
            }else {
                $('.nestable2_' + languageId).find('> .dd-list').append(htmlMenuRow);
                //$(`.openMenuModel[data-languageId="${languageId}"]`).siblings('#nestable2').find('.dd-list').append(htmlMenuRow);
                
                $('#menuModel').modal('hide');
            }

            LHP.setupNestable_LANG();

        });
    };

    // kiểm tra nếu xóa hết menu thì show lại câu thông báo
    LHP.checkMenuItemLength = () => {
        if ($(".menu_item").length === 0) {
            $("._notification").show();
        }
    };

    // tìm kiếm theo Model để lấy ra ds danh mục, bài viết, sản phẩm,...
    LHP.getMenu = () => {
        $(document).on("click", ".menu_model", function () {
            let _this = $(this);
            let option = {
                languageId: _this.parents(".accordion").attr("data-languageid"),
                model: _this.attr("data-model"),
            };

            $.ajax({
                url: "ajax/menu/getMenuModel",
                type: "get",
                data: option,
                dataType: "json",
                beforeSend: function () {
                    _this
                        .parents(".accordion-item")
                        .find(".menuModel_list")
                        .html("");
                },
                success: function (res) {
                    //console.log(res.data);
                    let htmlItem = "";
                    for (let i = 0; i < res.data.length; i++) {
                        htmlItem += LHP.renderMenuModelHTML(
                            res.data[i]
                        );
                    }
                    htmlItem += LHP.menuModelLinks(res.links);
                    _this
                        .parents(".accordion-item")
                        .find(".menuModel_list")
                        .html(htmlItem);
                },
                error: function (jqXHR, textStatus, errorThorwn) {},
            });
        });
    };

    LHP.createIndent = (level) => {
        const baseIndent = "level ";
        const indentLevel = level > 0 ? level - 1 : 0;
        return baseIndent.repeat(indentLevel);
    };

    // load dữ liệu ds danh mục, bài viết, sản phẩm,... ra
    LHP.renderMenuModelHTML = (object) => {
        //console.log(object);
        //let level = LHP.createIndent(object.level);
        let level = "<span>&nbsp;&nbsp;</span>".repeat(
            object.level > 0 ? object.level - 1 : 0
        );

        let html = `
        <div class="menuModel_item">
            ${level}<div class="choose_menu" data-name="${object.name}" data-canonical="${object.canonical}">
                ➕ ${object.name}
            </div>
        </div>    
        `;

        return html;

        //includes là kiểm tra 1 phần từ có trong mảng
    };

    // chọn mục để lấy đổ ra bên menu
    LHP.chooseMenu = () => {
        $(document).on("click", ".choose_menu", function () {
            let _this = $(this);

            let languageId = _this.parents('.accordion').attr('data-languageid');

            let name = _this.attr('data-name');
            let canonical = _this.attr('data-canonical');

            let $row = LHP.renderMenuRowHTML({
                languageId: languageId,
                name: name,
                canonical: canonical,
                model: _this
                    .parents(".menuModel_list")
                    .siblings(".form_searchModel")
                    .attr("data-model"),
            });

            // Nếu trường hợp là edit 1 item menu thì thay thế không append thêm
            let editItemMenu = _this.parents('.editItemMenu');
            if (editItemMenu.length > 0) {
                
                let $targetList = $('.nestable2_' + languageId);

                // Tìm .edit_functionMenu có data-editing="true"
                let $editBtn = $targetList.find(`.edit_functionMenu[data-editing="true"]`);

                // Lấy li cha chứa nó
                let $oldItem = $editBtn.parents('.dd-item').first();

                if ($oldItem.length) {
                    $oldItem.replaceWith($row);
                }

                $('#menuModel').modal('hide');
            }else {
                $('.nestable2_' + languageId).find('> .dd-list').append($row);
                //$(`.openMenuModel[data-languageId="${languageId}"]`).siblings('#nestable2').find('.dd-list').append($row);
                //$('#menuModel').modal('hide');
            }

            LHP.setupNestable_LANG();
        });
    };

    // render phân trang
    LHP.menuModelLinks = (links) => {
        //console.log(links);
        let html = "";
        html += "<nav style='margin-top: 15px;'><ul class='pagination'>";

        $.each(links, function (index, link) {
            if (link.label == "pagination.previous") {
                html += "<li class='page-item'>";
                html += "<a href='" + link.url + "' class='page-link'> ‹ </a>";
                html += "</li>";
            } else if (link.label == "pagination.next") {
                html += "<li class='page-item'>";
                html += "<a href='" + link.url + "' class='page-link'> › </a>";
                html += "</li>";
            } else if (link.url) {
                if (link.active) {
                    html += "<li class='page-item active' aria-current='page'>";
                    html += "<span class='page-link'>" + link.label + "</span>";
                    html += "</li>";
                } else {
                    html += "<li class='page-item'>";
                    html +=
                        "<a href='" +
                        link.url +
                        "' class='page-link'>" +
                        link.label +
                        "</a>";
                    html += "</li>";
                }
            }
        });

        html += "</ul></nav>";

        return html;
    };

    // load ajax phân trang
    LHP.getPaginationMenu = () => {
        $(document).on("click", ".page-link", function (e) {
            e.preventDefault();
            let _this = $(this);

            let url = _this.attr("href");
            // Sử dụng regular expression để lấy số trang từ URL
            let page = url.match(/page=(\d+)/); // Tìm phần "page=2" trong URL

            // Nếu có giá trị page, gán cho biến page
            if (page && page[1]) {
                page = page[1]; // Lấy giá trị trang từ biểu thức chính quy
            }

            let option = {
                languageId: _this.parents(".accordion").attr("data-languageid"),
                //model: _this.parents(".panel-collapse").attr("id"),
                model: _this
                    .parents(".menuModel_list")
                    .siblings(".form_searchModel")
                    .attr("data-model"),

                keyword: _this
                    .parents(".menuModel_list")
                    .siblings(".form_searchModel")
                    .find(".searchModelMenu")
                    .val(),

                page: page,
            };
            //console.log(option);


            // gửi ajax như LHP.getMenu chỉ khác truyền vào page
            $.ajax({
                url: "ajax/menu/getMenuModel",
                type: "get",
                data: option,
                dataType: "json",
                beforeSend: function () {},
                success: function (res) {
                    //console.log(res.data);
                    let htmlItem = "";
                    for (let i = 0; i < res.data.length; i++) {
                        htmlItem += LHP.renderMenuModelHTML(
                            res.data[i]
                        );
                    }
                    htmlItem += LHP.menuModelLinks(res.links);
                    _this
                        .parents(".accordion-item")
                        .find(".menuModel_list")
                        .html(htmlItem);
                },
                error: function (jqXHR, textStatus, errorThorwn) {},
            });
        });
    };

    // xuất, tạo từng dòng item menu
    LHP.renderMenuRowHTML = (option) => {
        let tempId = 'tmp_' + Date.now();

        let languageId = option.languageId;
        let html = `
            <li class="dd-item" data-id="${tempId}">
                <div class="dd-handle">
                    <span class="_t">
                        ${(typeof option != "undefined" ? option.name : "")}
                    </span>
                </div>
                <div class="functionMenu">
                    <div class="edit_functionMenu" data-editing="false">
                        <i class="ri-pencil-line"></i>
                    </div>
                    <div class="del_functionMenu">
                        <i class="ri-delete-bin-line"></i>
                    </div>
                </div>

                <div class="d-none itemMenuData">
                    <input class='input_name' type='text' name='translations[${languageId}][${tempId}][name]' value='${(typeof option != "undefined" ? option.name : "")}'>
                    <input class='input_canonical' type='text' name='translations[${languageId}][${tempId}][canonical]' value='${(typeof option != "undefined" ? option.canonical : "")}'>
                    <input class='input_model' type='text' name='translations[${languageId}][${tempId}][model]' value='${(typeof option != "undefined" ? option.model : "")}'>
                </div>
            </li>
        `;

        return html;
    };

    // Tìm kiếm model Menu và phân trang keyword
    LHP.searchModelMenu = () => {
        let typingTimer;
        let doneTypingInterval = 1000; // 1 giây
        $(document).on("keyup", ".searchModelMenu", function () {
            let _this = $(this);
            let keyword = _this.val();
            let option = {
                languageId: _this.parents(".accordion").attr("data-languageid"),
                model: _this.parents(".form_searchModel").attr("data-model"),
                keyword: keyword,
            };

            // khi nhập đủ 2 ký tự => khi dừng nhập 1 giây sẽ gửi ajax
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function () {
                //if (keyword.length >= 2) {

                // gửi ajax như LHP.getMenu chỉ khác truyền vào page
                $.ajax({
                    url: "ajax/menu/getMenuModel",
                    type: "get",
                    data: option,
                    dataType: "json",
                    beforeSend: function () {},
                    success: function (res) {
                        //console.log(res.data);
                        let htmlItem = "";
                        for (let i = 0; i < res.data.length; i++) {
                            htmlItem += LHP.renderMenuModelHTML(
                                res.data[i]
                            );
                        }
                        htmlItem += LHP.menuModelLinks(res.links);
                        _this
                            .parents(".accordion-item")
                            .find(".menuModel_list")
                            .html(htmlItem);
                    },
                    error: function (jqXHR, textStatus, errorThorwn) {},
                });
                //}
            }, doneTypingInterval);
        });
    };

    // Xóa 1 dòng
    LHP.deleteMenuRow = () => {
        $(document).on("click", ".del_functionMenu", function (e) {
            e.preventDefault();
            let _this = $(this);

            _this.parents(".dd-item").remove();

            LHP.setupNestable_LANG();
        });
    };

    // Edit 1 dòng
    LHP.editMenuRow = () => {
        $(document).on("click", ".edit_functionMenu", function (e) {
            e.preventDefault();
            let _this = $(this);

            // Xóa cờ cũ trên tất cả item
            $('.dd-item .edit_functionMenu').attr('data-editing', 'false');
            _this.attr('data-editing', 'true');

            let $itemData = _this.closest('li.dd-item').find('.itemMenuData');

            let option = {
                languageId: _this.parents("#nestable2").siblings(".openMenuModel").attr("data-languageid"),
                name: $itemData.find(".input_name").val(),
                canonical: $itemData.find(".input_canonical").val(),
                model: $itemData.find(".input_model").val(),

                _token: _token,
            };

            //console.log(option);

            $.ajax({
                url: "ajax/menu/editItemMenu",
                type: "POST",
                data: option,
                dataType: "json",
                beforeSend: function () {
                    
                },
                success: function (res) {
                    $('#menuModel .modal-content').html(res.data);
                    $("#menuModel").modal("show");
                },
                error: function (jqXHR, textStatus, errorThorwn) {
                    //console.log(jqXHR);
                },
            });

        });
    };

    /**
     * Khởi tạo nestable cho tất cả ngôn ngữ
     */
    LHP.setupNestable_LANG = () => {
        $('.dd').each(function () {
            let $el = $(this);
            let classes = $el.attr('class').split(/\s+/);

            let matchClass = classes.find(cls => /^nestable2_(\d+)$/.test(cls));
            if (matchClass) {
                let languageId = matchClass.match(/^nestable2_(\d+)$/)[1];

                try {
                    $el.nestable('destroy');
                } catch (err) {}

                $el.nestable();

                // Gắn sự kiện change cho mỗi languageId
                LHP.changeNestable_LANG($el, languageId);

                // Lần đầu setup thì cũng update dữ liệu luôn
                LHP.updateNestableInput($el, languageId);
            }
        });
    };

    /**
     * Hàm update input hidden theo languageId
     */
    LHP.updateNestableInput = ($el, languageId) => {
        let listData = $el.nestable('serialize');
        $(`.menu_structure_input_${languageId}`).val(JSON.stringify(listData));

        // Debug
        //console.log("Update menu structure:", languageId, listData);
    };

    /**
     * Hàm xử lý khi thay đổi vị trí item
     */
    LHP.changeNestable_LANG = ($el, languageId) => {
        $el.on('change', function () {
            LHP.updateNestableInput($el, languageId);
        });
    };

    LHP.saveMenu = () => {
        $(document).on("submit", ".saveMenu", function (e) {
            e.preventDefault();
            let _form = $(this);
            //console.log(option);
            $.ajax({
                url: "ajax/menu/saveMenu",
                type: "POST",
                data: _form.serialize(),
                dataType: "json",
                beforeSend: function () {
                    
                },
                success: function (res) {
                    if (res.code == 0) {
                        Swal.fire({
                            icon: "success",
                            title: "Thành công!",
                            text: "Lưu menu thành công",
                            confirmButtonText: "OK", // Thêm nút OK
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.reload(); // Tải lại trang khi nhấn OK
                            }
                        });
                    }
                },
                error: function (jqXHR, textStatus, errorThorwn) {

                    Swal.fire({
                        icon: "error",
                        title: "Lưu ý!",
                        text: "Bạn chưa chọn dữ liệu để thực hiện chức năng này.",
                    });

                    //console.log(jqXHR);

                    if (jqXHR.status === 422) {
                        let errors = jqXHR.responseJSON.errors;
                        for (let field in errors) {
                            let errorMessage = errors[field];
                            $("." + field).html();
                            errorMessage.forEach(function (message) {
                                $("." + field).html(message);
                            });
                        }
                    }
                },
            });
        });
    };

    $(document).ready(function () {
        LHP.createMenuGroup();
        LHP.editMenuGroup();
        LHP.updateMenuGroup();
        LHP.delMenuGroup();

        LHP.chooseMenuGroup();
        LHP.chooseFirstMenuGroup();

        LHP.openMenuModel();

        LHP.createMenuRow();
        LHP.getMenu();
        LHP.chooseMenu();

        LHP.getPaginationMenu();
        LHP.searchModelMenu();

        LHP.deleteMenuRow();
        LHP.editMenuRow();

        LHP.setupNestable_LANG();

        LHP.saveMenu();
    });
})(jQuery);