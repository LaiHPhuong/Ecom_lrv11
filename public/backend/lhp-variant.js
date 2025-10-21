(function ($) {
    "use strict";
    var LHP = {};

    LHP.niceSelect = () => {
        //$(".niceSelect").niceSelect();

        //đổi qua sử dụng select2, nếu dữ liệu dài
        $(".niceSelect").select2();
    };
    LHP.destroyniceSelect = () => {
        // if ($(".niceSelect").length) {
        //     $(".niceSelect").niceSelect("destroy");
        // }

        $(".niceSelect")
            .select2()
            .each(function (i, item) {
                //console.log(item);
                $(item).select2("destroy");
            });
    };

    LHP.setupProductVariant = () => {
        if ($(".turnOnVariant").length) {
            $(document).on("click", ".turnOnVariant", function () {
                let _this = $(this);

                let code = $("input[name=code]").val();
                let price = $("input[name=price]").val();

                if (code == "" || price == "" || price == 0) {
                    Swal.fire({
                        icon: "warning",
                        title: "Lưu ý!",
                        text: "Bạn hãy nhập vào Giá và Mã sản phẩm để sử dụng chức năng này.",
                    });

                    return false;
                }

                if (_this.siblings("input:checked").length == 0) {
                    $(".variant_wrapper").removeClass("d-none");
                    $(".boxlist_variant").removeClass("d-none");
                } else {
                    $(".variant_wrapper").addClass("d-none");
                    $(".boxlist_variant").addClass("d-none");
                }
            });
        }
    };

    LHP.addVariant = () => {
        if ($(".add_variant").length) {
            $(document).on("click", ".add_variant", function () {
                let htmlItem = LHP.renderVariantItem(attributeCategory);
                $(".variant_boby").append(htmlItem);

                // KHI thêm 1 dòng categoy attribute thì xóa biến thể trước đó=> sau đó add lại
                $(".variantTable thead").html("");
                $(".variantTable tbody").html("");

                LHP.checkMaxAttributeGroup(attributeCategory);
                LHP.disabledAttributeCategoryChoose();
            });
        }
    };

    // load html Thuộc tính
    LHP.renderVariantItem = (attributeCategory) => {
        //console.log(attributeCategory);
        let html = "";

        html += '<div class="variant_item">';
        html += '<div class="attribute_category">';
        html +=
            '<select class="form-control choose_attribute niceSelect" name="attributeCategory[]">';
        html +=
            '<option data-display="Chọn nhóm thuộc tính" value="">Chọn nhóm thuộc tính</option>';
        for (let i = 0; i < attributeCategory.length; i++) {
            html +=
                '<option value="' +
                attributeCategory[i].id +
                '">' +
                attributeCategory[i].name +
                "</option>";
        }
        html += "</select>";
        html += "</div>";

        html += '<div class="attribute_value">';
        html +=
            '<input type="text" name="attribute[][]" class="form-control fake_variant" disabled>';
        html += "</div>";
        html += '<button class="btn btn-danger remove_attribute">';
        html += '<i class="ri-delete-bin-line"></i>';
        html += "</button>";
        html += "</div>";

        return html;
    };

    LHP.disabledAttributeCategoryChoose = () => {
        let id = [];
        $(".choose_attribute").each(function () {
            let _this = $(this);
            let selected = _this.find("option:selected").val();
            if (selected != 0) {
                id.push(selected);
            }
        });
        $(".choose_attribute").find("option").removeAttr("disabled");
        for (let i = 0; i < id.length; i++) {
            $(".choose_attribute")
                .find("option[value=" + id[i] + "]")
                .prop("disabled", true);
        }
        LHP.destroyniceSelect();
        LHP.niceSelect();
        $(".choose_attribute").find("option:selected").removeAttr("disabled");
        //console.log(id);
    };

    // sự kiện khi thêm 1 lượt nhiều biến thể thì select sẽ kiểm tra disabled
    LHP.chooseVariantGroup = () => {
        $(document).on("change", ".choose_attribute", function () {
            let _this = $(this);
            let attributeCategoryID = _this.val();
            if (attributeCategoryID != 0) {
                _this
                    .parents(".attribute_category")
                    .siblings(".attribute_value")
                    .html(LHP.select2Variant(attributeCategoryID));

                $(".selectVariant").each(function (key, index) {
                    LHP.getSelect2($(this));
                });
            } else {
                _this
                    .parents(".attribute_category")
                    .siblings(".attribute_value")
                    .html(
                        '<input type="text" name="attribute[' +
                            attributeCategoryID +
                            '][]" class="form-control fake_variant" disabled="">'
                    );
            }

            LHP.disabledAttributeCategoryChoose();
        });
    };

    // kiểm tra giới hạn của Nhóm biến thể
    LHP.checkMaxAttributeGroup = (attributeCategory) => {
        let variantItem = $(".variant_item").length;

        if (variantItem >= attributeCategory.length) {
            $(".add_variant").remove();
        } else {
            $(".variant_footer").html(
                '<div class="add_variant">Thêm biến thể mới</div>'
            );
        }
    };

    LHP.removeAttribute = () => {
        $(document).on("click", ".remove_attribute", function () {
            let _this = $(this);
            _this.parents(".variant_item").remove();
            LHP.checkMaxAttributeGroup(attributeCategory);

            // render tạo lại
            LHP.creatVariant();

            LHP.createImageColor();
        });
    };

    // setup select
    LHP.select2Variant = (attributeCategoryID) => {
        let html =
            '<select class="form-control selectVariant variant_' +
            attributeCategoryID +
            '" name="attribute[' +
            attributeCategoryID +
            '][]" multiple data-catid="' +
            attributeCategoryID +
            '"></select>';
        return html;
    };

    // AJAX gọi biến thể dựa vào ID của nhóm
    LHP.getSelect2 = (object) => {
        let option = {
            attributeCategoryID: object.attr("data-catid"),
        };
        $(object).select2({
            minimumInputLength: 2,
            placeholder: " Nhập tối thiểu 2 kí tự để tìm kiếm",
            ajax: {
                url: "ajax/attribute/getAttribute",
                type: "GET",
                dataType: "json",
                deley: 250,
                data: function (params) {
                    return {
                        search: params.term,
                        option: option,
                    };
                },
                processResults: function (data) {
                    return {
                        results: data.items,
                    };
                },
                cache: true,
            },
            language: {
                inputTooShort: function () {
                    return "Nhập tối thiểu 2 kí tự để tìm kiếm"; // Thay đổi thông điệp ở đây
                },
                searching: function () {
                    return "Đang tìm kiếm..."; // Thông báo khi tìm kiếm
                },
                noResults: function () {
                    return "Không có kết quả phù hợp"; // Thông báo khi không có kết quả
                },
            },
        });
    };

    // tạo biển thể của sản phẩm
    LHP.createProductVariant = () => {
        $(document).on("change", ".selectVariant", function () {
            LHP.creatVariant();

            LHP.createImageColor();
        });
    };

    // Tạo mảng để nhập ảnh đại điện cho Màu sắc
    LHP.createImageColor = () => {
        let selectedValues = $(".variant_item:first .choose_attribute")
            .map(function () {
                return $(this).val();
            })
            .get();

        // Kiểm tra nếu có "Màu sắc" được chọn
        if (selectedValues.includes("1")) {
            let arrayUploadAvtColor = [];

            // Duyệt qua từng .variant_item
            $(".variant_item")
                .first()
                .each(function () {
                    let attributeCategoryID = $(this)
                        .find(".choose_attribute")
                        .val();
                    let attribute = $(
                        ".variant_" + attributeCategoryID
                    ).select2("data");

                    // Duyệt qua từng lựa chọn của select2
                    attribute.forEach((attr) => {
                        arrayUploadAvtColor.push({
                            id: attr.id,
                            name: attr.text,
                        });
                    });
                });

            // Gọi hàm để xử lý thêm/bớt màu
            LHP.updateColorList(arrayUploadAvtColor);
            $(".box_uploadAvtColor").addClass("openColor");
        } else {
            // Không còn "Màu sắc", reset hiển thị
            $(".td_uploadAvtColor ul").empty();
            $(".box_uploadAvtColor").removeClass("openColor");
            console.log("No 'Màu sắc' selected. arrayUploadAvtColor reset.");
        }
    };

    LHP.updateColorList = (arrayColor) => {
        let existingColors = $(".td_uploadAvtColor ul li");

        if (avtColor) {
            var parsedAvtColor = JSON.parse(atob(avtColor));

            // Gán hình ảnh từ old vào arrayColor
            parsedAvtColor.id.forEach((id, i) => {
                const image = parsedAvtColor.image[i];
                const name = parsedAvtColor.name[i];

                // Tìm màu sắc tương ứng trong arrayColor
                const matchingColor = arrayColor.find(
                    (color) => color.id === id
                );
                if (matchingColor) {
                    matchingColor.image = image; // Gán hình ảnh
                    matchingColor.name = name; // Cũng gán tên nếu cần
                }
            });
        }

        // Xử lý thêm các màu sắc mới
        arrayColor.forEach((newColor) => {
            let existingColor = existingColors.filter((index, li) => {
                return $(li).hasClass("avtColor_" + newColor.id);
            });

            // Nếu màu sắc chưa tồn tại, thêm mới
            if (existingColor.length === 0) {
                LHP.addColorToList(newColor);
            }
        });

        // Xử lý xóa các màu sắc không còn được chọn
        existingColors.each(function () {
            let liId = $(this)
                .attr("class")
                .match(/avtColor_(\d+)/)[1];
            if (!arrayColor.find((color) => color.id === liId)) {
                $(this).remove(); // Xóa nếu không còn được chọn
            }
        });
    };

    LHP.addColorToList = (color) => {
        let html = "<li class='avtColor_" + color.id + "'>";
        html += "<div class='imgColor'>";
        html +=
            "<img src='" +
            (color.image || "/build/img/image_upload.png") +
            "'>";
        html += "</div>";
        html += "<h4>" + color.name + "</h4>";
        html +=
            "<input type='text' name='avtColor[id][]' value='" +
            color.id +
            "'>";
        html +=
            "<input type='text' name='avtColor[image][]' class='inputColor' value='" +
            (color.image || "") +
            "'>";
        html +=
            "<input type='text' name='avtColor[name][]' value='" +
            color.name +
            "'>";
        html += "</li>";

        $(".td_uploadAvtColor ul").append(html);
    };

    LHP.upLoadToImageAvtColor = () => {
        $(document).on("click", ".imgColor", function () {
            let object = $(this);
            let type = "Images";

            if (typeof type == "undefined") {
                type = "Images";
            }
            var finder = new CKFinder();
            finder.resourceType = type;
            finder.selectActionFunction = function (fileUrl, data) {
                object.find("img").attr("src", fileUrl);
                object.siblings("input.inputColor").val(fileUrl);
            };
            finder.popup();
        });
    };

    LHP.creatVariant = () => {
        let attributes = [];
        let attributesID = [];
        let attributeTitle = [];
        $(".variant_item").each(function () {
            let _this = $(this);

            let attr = [];
            let attrID = [];
            let attributeCategoryID = _this.find(".choose_attribute").val();
            let optionText = _this
                .find(".choose_attribute option:selected")
                .text();
            let attribute = $(".variant_" + attributeCategoryID).select2(
                "data"
            );

            //console.log(attribute);

            for (let i = 0; i < attribute.length; i++) {
                let item = {};
                let itemID = {};
                item[optionText] = attribute[i].text;
                itemID[optionText] = attribute[i].id;
                attr.push(item);
                attrID.push(itemID);
            }
            attributeTitle.push(optionText);
            attributes.push(attr);
            attributesID.push(attrID);
        });

        // Xóa đến dòng cuối attributes sẽ là rỗng sẽ reduce dưới không thành công, nên add variantTable html rỗng
        if (attributes == "") {
            $(".variantTable thead").html("");
            $(".variantTable tbody").html("");
            return false;
        }

        // làm lại mảng attributes theo NAME Thuộc Tính
        attributes = attributes.reduce((a, b) =>
            a.flatMap((d) => b.map((e) => ({ ...d, ...e })))
        );
        //console.log(attributes);

        // làm lại mảng attributes theo ID Thuộc Tính
        attributesID = attributesID.reduce((a, b) =>
            a.flatMap((d) => b.map((e) => ({ ...d, ...e })))
        );
        //console.log(attributesID);

        LHP.renderTheadVariantRow(attributeTitle);

        let trClass = [];
        const $tbody = $("table.variantTable tbody"); // ✅ Khai báo 1 lần

        attributes.forEach((item, index) => {
            let rowVariant = LHP.renderTbodyVariantRow(
                item,
                attributesID[index]
            );

            let ClassModified =
                "tr_variant_" +
                Object.values(attributesID[index]).join(",").replace(/,/g, "-");

            trClass.push(ClassModified);

            // ✅ Kiểm tra xem dòng đã tồn tại chưa
            if (!$tbody.find("tr." + ClassModified).length) {
                let inserted = false;

                // ✅ Tìm dòng tiếp theo đã có để chèn đúng vị trí
                for (
                    let nextIndex = index + 1;
                    nextIndex < attributesID.length;
                    nextIndex++
                ) {
                    let nextClass =
                        "tr_variant_" +
                        Object.values(attributesID[nextIndex])
                            .join(",")
                            .replace(/,/g, "-");

                    let $nextRow = $tbody.find("tr." + nextClass);
                    if ($nextRow.length) {
                        $nextRow.before(rowVariant); // ✅ Chèn trước dòng tiếp theo
                        inserted = true;
                        break;
                    }
                }

                // ✅ Nếu không có dòng nào sau nó, thì thêm cuối
                if (!inserted) {
                    $tbody.append(rowVariant);
                }
            }

            //console.log(rowVariant);
        });

        // khi xóa phần tử attribute trên select2 thì mảng attribute[] đã thay đổi
        // nên lướt thêm 1 lần để xóa đi 1 dòng biến thể nào đó
        $("table.variantTable tbody tr").each(function () {
            const _row = $(this);
            const rowClasses = _row.attr("class");
            if (rowClasses) {
                const rowClassesArray = rowClasses.split(" ");
                let shoudRemove = false;
                rowClassesArray.forEach((rowClass) => {
                    if (rowClass == "variant_row") {
                        return;
                    } else if (!trClass.includes(rowClass)) {
                        shoudRemove = true;
                    }
                });
                if (shoudRemove) {
                    _row.remove();
                }
            }
        });

        // let htmlItem = LHP.renderHTMLproductVariantItem(
        //     attributes,
        //     attributesID,
        //     attributeTitle
        // );
        // $("table.variantTable").html(htmlItem);
    };

    LHP.renderTheadVariantRow = (attributeTitle) => {
        let $thead = $("table.variantTable thead");
        let html = "";

        html += "<tr>";
        html += "<th>Hình ảnh</th>";

        // for (let i = 0; i < attributeTitle.length; i++) {
        //     html += "<th>" + attributeTitle[i] + "</th>";
        // }
        for (let i = 0; i < attributeTitle.length; i++) {
            html +=
                "<th>" +
                attributeTitle[i].replace("|", "").replace(/#|-/g, " ");
            +"</th>";
        }
        html += "<th>Số lượng</th>";
        html += "<th>Giá</th>";
        html += "<th>SKU</th>";
        // html += "<th>Trạng thái</th>";
        html += "</tr>";

        return $thead.html(html);
    };

    LHP.renderTbodyVariantRow = (attributeItem, variantItem) => {
        let attributeString = Object.values(attributeItem).join(", ");
        let attributeID = Object.values(variantItem).join(","); // 5, 8, 15
        let ClassModified = attributeID.replace(/,/g, "-"); // 5-8-15

        let html = "";

        html += "<tr class='variant_row tr_variant_" + ClassModified + "'>";
        html += "<td>";
        html += '<span class="image">';
        html += '<img src="/build/img/icon_multipleImage.png">';
        html += "</span>";
        html += "</td>";

        Object.values(attributeItem).forEach((value) => {
            html += "<td>" + value + "</td>";
        });

        let codeMain = $("input[name=code]").val() + "-" + ClassModified;
        let priceMain = $("input[name=price]").val();

        html += "<td class='td_quantity'>-</td>";
        html +=
            "<td class='td_price'><span>Giá bán: " + priceMain + "</span></td>";
        html += "<td class='td_sku'>" + codeMain + "</td>";
        // html +=
        //     "<td class='td_status'><img src='/build/img/icon_switch_off.png'></td>";
        html += '<td class="td_variant d-none">';
        // html +=
        //     '<input type="text" name="variant[status][]" class="variant_status" value="">';
        html +=
            '<input type="text" name="variant[price][]" class="variant_price" value="' +
            priceMain +
            '">';
        html +=
            '<input type="text" name="variant[saleprice][]" class="variant_saleprice" value="0">';
        html +=
            '<input type="text" name="variant[quantity][]" class="variant_quantity" value="">';
        html +=
            '<input type="text" name="variant[sku][]" class="variant_sku" value="' +
            codeMain +
            '">';
        html +=
            '<input type="text" name="variant[file][]" class="variant_file" value="">';
        html +=
            '<input type="text" name="variant[urlfile][]" class="variant_urlfile" value="">';
        html +=
            '<input type="text" name="variant[barcode][]" class="variant_barcode" value="">';
        html +=
            '<input type="text" name="variant[album][]" class="variant_album" value="">';
        html +=
            '<input type="text" name="product_variant[name][]" value="' +
            attributeString +
            '">';
        html +=
            '<input type="text" name="product_variant[id][]" value="' +
            attributeID +
            '">';
        html += "</td>";
        html += "</tr>";

        return html;
    };

    //Album Variant
    LHP.sortUIVariant = () => {
        $("#sortableVariant").sortable();
        $("#sortableVariant").disableSelection();
    };
    LHP.uploadAlbum = () => {
        $(document).on("click", ".upload_pictureVariant", function (e) {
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
                html += "<div class='thumbVariant'>";
                html += "<span class='img-scaledown'>";
                html += "<img src='" + image + "' alt='" + image + "'/>";
                html +=
                    "<input type='hidden' name='variant_album[]' value='" +
                    image +
                    "' class='form-control' >";
                html += "</span>";
                html += "<span class='delete_imageVariant'>";
                html += "<i class='ri-delete-bin-line'></i>";
                html += "</span>";
                html += "</div>";
                html += "</li>";
            }
            $(".click_upload_albumVariant").addClass("hiddenAlbumVariant");
            $("#sortableVariant").append(html);
            $(".list_albumVariant").removeClass("hiddenAlbumVariant");
        };
        finder.popup();
    };
    LHP.deletePicture = () => {
        $(document).on("click", ".delete_imageVariant", function () {
            let _this = $(this);
            _this.parents(".ui-state-default").remove();
            if ($(".ui-state-default").length == 0) {
                $(".click_upload_albumVariant").removeClass(
                    "hiddenAlbumVariant"
                );
                $(".list_albumVariant").addClass("hiddenAlbumVariant");
            }
        });
    };
    //END Album Variant

    LHP.switchChange = () => {
        $(document).on("change", ".switchChange", function () {
            let _this = $(this);
            let isChecked = _this.prop("checked");
            if (isChecked == true) {
                _this
                    .parents(".form-check")
                    .siblings(".inputdisabled")
                    .find(".disabled")
                    .removeAttr("disabled");
            } else {
                _this
                    .parents(".form-check")
                    .siblings(".inputdisabled")
                    .find(".disabled")
                    .attr("disabled", true);
            }
        });
    };

    // Cập nhật dữ liệu riêng (ảnh, giá, số lượng,...) cho từng biến thể sản phẩm
    LHP.updateVariant = () => {
        $(document).on("click", ".variant_row", function () {
            $(".trUpdateVariant").remove();
            let _this = $(this);

            // lấy data input hidden trả ngược về render HTML
            let vartiantData = {};
            _this
                .find(".td_variant input[type=text][class^='variant_']")
                .each(function () {
                    let className = $(this).attr("class");
                    vartiantData[className] = $(this).val();
                });

            // console.log(vartiantData);

            let htmlUploadVariant = LHP.renderHTMLupdateVariant(vartiantData);
            if ($(".trUpdateVariant").length == 0) {
                _this.after(htmlUploadVariant);

                // gọi lại sắp xếp hình ảnh sau khi render html update biến thể
                LHP.sortUIVariant();
            }
        });
    };

    // load html cập nhật Phiên bản SẢN PHẨM
    LHP.renderHTMLupdateVariant = (vartiantData) => {
        let variantAlbum = vartiantData.variant_album.split(",");
        let variantAlbumItem = LHP.listAlbumVariant(variantAlbum);
        //console.log(variantAlbumItem);

        let html = "";

        html += "<tr class='trUpdateVariant'>";
        html += "<td colspan='100%'>";
        html += '<div class="updateVariant_wrapper">';
        html += '<div class="head_updateVariant">';
        html += "<h6>";
        html += "Cập nhật thông tin phiên bản";
        html += "</h6>";
        html += "<div>";
        html +=
            '<button class="btn btn-danger cancleUpdateVariant">Hủy bỏ</button>';
        html +=
            '<button class="btn btn-success saveUpdateVariant">Lưu lại</button>';
        html += "</div>";
        html += "</div>";

        html += '<div class="boby_updateVariant">';

        html += '<div class="box_albumVariant">';

        html += '<div class="title">';
        html += "<h5>";
        html += "Thư viện ảnh";
        html += "</h5>";
        html += '<a href="" class="btn btn-success upload_pictureVariant">';
        html += '<i class="fa fa-upload"></i> Chọn ảnh';
        html += "</a>";
        html += "</div>";

        html +=
            '<div class="click_upload_albumVariant ' +
            (variantAlbum.length > 0 && variantAlbum[0] !== ""
                ? "hiddenAlbumVariant"
                : "") +
            ' "> ';
        html += '<a href="" class="upload_pictureVariant">';
        html += '<img src="/build/img/icon_multipleImage.png">';
        html += "</a>";
        html += '<span class="noteVariant">';
        html += 'Sử dụng nút "Chọn ảnh" hoặc click vào đây để thêm hình ảnh';
        html += "</span>";
        html +=
            '<input type="hidden" name="variant_album" value="" class="form-control">';
        html += "</div>";
        html += '<div class="list_albumVariant">';
        html +=
            '<ul id="sortableVariant" class="data-albumVariant sortui ui-sortable">' +
            variantAlbumItem +
            "</ul>";
        html += "</div>";

        html += "</div>";

        html += '<div class="box_input">';

        html += '<div class="grid2input">';
        html +=
            '<input type="text" name="variant_price" class="form-control int" value="' +
            vartiantData.variant_price +
            '" placeholder="Giá bán">';
        html +=
            '<input type="text" name="variant_saleprice" class="form-control int" value="' +
            vartiantData.variant_saleprice +
            '" placeholder="Giá khuyến mãi">';
        html += "</div>";

        html += '<div class="gridcheckbox">';
        html += '<div class="form-check">';
        html +=
            '<input type="checkbox" class="form-check-input switchChange" id="switchquantity" ' +
            (vartiantData.variant_quantity ? "checked" : "") +
            " >";
        html +=
            '<label class="form-check-label" for="switchquantity">Tồn kho</label>';
        html += "</div>";

        html += '<div class="inputdisabled">';
        html +=
            '<input type="number" name="variant_quantity" class="form-control disabled" value="' +
            vartiantData.variant_quantity +
            '" placeholder="Số lượng" ' +
            (vartiantData.variant_quantity ? "" : "disabled") +
            " >";
        html += "</div>";

        html +=
            '<input type="text" name="variant_sku" class="form-control" value="' +
            vartiantData.variant_sku +
            '" placeholder="SKU">';

        html += "</div>";

        html += '<div class="gridcheckbox">';

        html += '<div class="form-check">';
        html +=
            '<input type="checkbox" class="form-check-input switchChange" id="switchfile" ' +
            (vartiantData.variant_file ? "checked" : "") +
            ">";
        html +=
            '<label class="form-check-label" for="switchfile">QL File</label>';
        html += "</div>";

        html += '<div class="inputdisabled">';
        html +=
            '<input type="text" name="variant_file" class="form-control disabled" value="' +
            vartiantData.variant_file +
            '" placeholder="Tên file" ' +
            (vartiantData.variant_file ? "" : "disabled") +
            " >";
        html += "</div>";

        html += '<div class="inputdisabled">';
        html +=
            '<input type="text" name="variant_urlfile" class="form-control disabled" value="' +
            vartiantData.variant_urlfile +
            '" placeholder="Đường dẫn" ' +
            (vartiantData.variant_urlfile ? "" : "disabled") +
            " >";
        html += "</div>";
        html += "</div>";

        html += "<div>";
        html +=
            '<input type="text" name="variant_barcode" class="form-control" value="' +
            vartiantData.variant_barcode +
            '" placeholder="Barcode">';
        html += "</div>";

        html += "</div>";
        html += "</div>";
        html += "</div>";
        html += "</td>";
        html += "</tr>";

        return html;
    };

    // load album trong update variant
    LHP.listAlbumVariant = (Album) => {
        let html = "";
        if (Album.length && Album[0] != "") {
            for (let i = 0; i < Album.length; i++) {
                html += '<li class="ui-state-default">';
                html += '<div class="thumbVariant">';
                html += '<span class="img-scaledown">';
                html += '<img src="' + Album[i] + '" alt="' + Album[i] + '">';
                html +=
                    '<input type="hidden" name="variant_album[]" value="' +
                    Album[i] +
                    '" class="form-control">';
                html += "</span>";
                html +=
                    '<span class="delete_imageVariant"><i class="ri-delete-bin-line"></i></span>';
                html += "</div>";
                html += "</li>";
            }
        }

        return html;
    };

    LHP.cancleUpdateVariant = () => {
        $(document).on("click", ".cancleUpdateVariant", function () {
            LHP.close_trUpdateVariant();
        });
    };

    LHP.close_trUpdateVariant = () => {
        $(".trUpdateVariant").remove();
    };

    LHP.saveUpdateVariant = () => {
        $(document).on("click", ".saveUpdateVariant", function (e) {
            e.preventDefault();
            let _this = $(this);
            let variant = {
                status: $("input[name='variant_status']:checked").val() ? 1 : 0,
                price: $("input[name='variant_price']").val(),
                saleprice: $("input[name='variant_saleprice']").val(),
                quantity: $("input[name='variant_quantity']").val(),
                sku: $("input[name='variant_sku']").val(),
                file: $("input[name='variant_file']").val(),
                urlfile: $("input[name='variant_urlfile']").val(),
                barcode: $("input[name='variant_barcode']").val(),
                album: $("input[name='variant_album[]']")
                    .map(function () {
                        return $(this).val();
                    })
                    .get(),
            };

            $.each(variant, function (index, value) {
                // Cập nhật lên input hidden variant[]
                $(".trUpdateVariant")
                    .prev()
                    .find(".variant_" + index)
                    .val(value);
            });

            // Cập nhật view tr Variant
            LHP.preview_trVariant(variant);

            LHP.close_trUpdateVariant();
        });
    };

    // sau khi cập nhật biến thể, preview ngược lên từng dòng variant
    LHP.preview_trVariant = (variant) => {
        let option = {
            quantity: variant.quantity,
            sku: variant.sku,
        };

        $.each(option, function (index, value) {
            // Cập nhật lên input hidden variant[]
            $(".trUpdateVariant")
                .prev()
                .find(".td_" + index)
                .html(value);
        });

        $(".trUpdateVariant")
            .prev()
            .find(".td_quantity")
            .html(variant.quantity ? variant.quantity : "");

        // Giá
        let htmlPriceSale =
            "<span class='pricesale'>Giá bán: " +
            variant.price +
            "</span><span>Giá KM: " +
            variant.saleprice +
            "</span>";
        let htmlPrice = "<span>Giá bán: " + variant.price + "</span>";
        $(".trUpdateVariant")
            .prev()
            .find(".td_price")
            .html(variant.saleprice != 0 ? htmlPriceSale : htmlPrice);

        // Trạng thái
        // let onStatus = '<img src="/build/img/icon_switch_on.png">';
        // let offStatus = '<img src="/build/img/icon_switch_off.png">';
        // $(".trUpdateVariant")
        //     .prev()
        //     .find(".td_status")
        //     .html(variant.status == 1 ? onStatus : offStatus);

        // Ảnh đại diện
        $(".trUpdateVariant")
            .prev()
            .find(".image img")
            .attr("src", variant.album[0]);
    };

    // Hàm khi load lại trang giữ nguyên dữ liệu, sau đó setup Ajax Select2
    // Tìm thuộc tính dựa vào IdCat đc giữa lại
    LHP.setupSelectMultiple = () => {
        return new Promise((resolve) => {
            // kiểm tra attributeCategory để ẩn hiện nút thêm thuộc tính
            LHP.checkMaxAttributeGroup(attributeCategory);
            // Không cho phép chọn trùng, set up niceSelect
            LHP.disabledAttributeCategoryChoose();

            if ($(".selectVariant").length) {
                let count = $(".selectVariant").length;

                $(".selectVariant").each(function () {
                    let _this = $(this);

                    let attributeCategogyID = _this.attr("data-catid");
                    // kiểm ra dữ liệu trước đó có tồn tại
                    if (attributeCategogyID != "") {
                        $.ajax({
                            url: "ajax/attribute/loadAttribute",
                            type: "GET",
                            data: {
                                attribute: attribute,
                                attributeCategogyID: attributeCategogyID,
                            },
                            dataType: "JSON",
                            success: function (data) {
                                //console.log(data);
                                if (data.items != "") {
                                    for (
                                        let i = 0;
                                        i < data.items.length;
                                        i++
                                    ) {
                                        var option = new Option(
                                            data.items[i].text,
                                            data.items[i].id,
                                            true,
                                            true
                                        );
                                        //console.log(option);
                                        _this.append(option).trigger("change");
                                    }
                                }

                                if (--count === 0) {
                                    resolve();
                                }
                            },
                            error: function (jqXHR, textStatus, errorThrow) {
                                console.log(
                                    "Lỗi:" + textStatus + " " + errorThrow
                                );
                            },
                        });
                    }

                    LHP.getSelect2(_this);
                });
            } else {
                resolve();
            }
        });
    };

    // Hàm khi load lại trang giữ nguyên dữ liệu biến thể sản phẩm
    LHP.productVariant = () => {
        let productVariant = JSON.parse(atob(variant));

        //console.log(productVariant);

        $(".variant_row").each(function (index, value) {
            let _this = $(this);

            // Lấy full key từ class: tr_variant_1-10-8 → "1-10-8"
            let variantKey = Array.from(_this[0].classList)
                .find((cls) => cls.startsWith("tr_variant_"))
                .replace("tr_variant_", "")
                .trim();

            // Tìm đúng dataIndex bằng cách kiểm tra sku kết thúc bằng `-variantKey`
            let dataIndex = productVariant.sku.findIndex((sku) =>
                sku.endsWith(`-${variantKey}`)
            );

            //console.log("variantKey:", variantKey, "| dataIndex:", dataIndex);

            if (dataIndex !== -1) {
                // class hidden
                // _this.find(".variant_status").val(productVariant.status[index]);
                _this
                    .find(".variant_price")
                    .val(
                        productVariant.price[dataIndex].toLocaleString("vi-VN")
                    );
                _this
                    .find(".variant_saleprice")
                    .val(
                        productVariant.saleprice[dataIndex].toLocaleString(
                            "vi-VN"
                        )
                    );
                _this
                    .find(".variant_quantity")
                    .val(productVariant.quantity[dataIndex]);
                _this.find(".variant_sku").val(productVariant.sku[dataIndex]);
                _this.find(".variant_file").val(productVariant.file[dataIndex]);
                _this
                    .find(".variant_urlfile")
                    .val(productVariant.urlfile[dataIndex]);
                _this
                    .find(".variant_barcode")
                    .val(productVariant.barcode[dataIndex]);
                _this
                    .find(".variant_album")
                    .val(productVariant.album[dataIndex]);

                _this
                    .find(".td_quantity")
                    .html(productVariant.quantity[dataIndex]);

                // Giá
                let htmlPriceSale =
                    "<span class='pricesale'>Giá bán: " +
                    productVariant.price[dataIndex].toLocaleString("vi-VN") +
                    "</span><span>Giá KM: " +
                    productVariant.saleprice[dataIndex].toLocaleString(
                        "vi-VN"
                    ) +
                    "</span>";
                let htmlPrice =
                    "<span>Giá bán: " +
                    productVariant.price[dataIndex].toLocaleString("vi-VN") +
                    "</span>";
                _this
                    .find(".td_price")
                    .html(
                        productVariant.saleprice[dataIndex] != 0
                            ? htmlPriceSale
                            : htmlPrice
                    );

                _this.find(".td_sku").html(productVariant.sku[dataIndex]);

                // Trạng thái
                // let onStatus = '<img src="/build/img/icon_switch_on.png">';
                // let offStatus =
                //     '<img src="/build/img/icon_switch_off.png">';
                // _this
                //     .find(".td_status")
                //     .html(productVariant.status[dataIndex] == 1 ? onStatus : offStatus);

                // Ảnh đại diện
                if (productVariant.album[dataIndex]) {
                    let album = productVariant.album[dataIndex].split(",");
                    let variantIMG = album[0].length
                        ? album[0]
                        : "/build/img/icon_multipleImage.png";
                    _this.find(".image img").attr("src", variantIMG);
                }
            }
        });
    };

    $(document).ready(function () {
        LHP.setupProductVariant();
        LHP.addVariant();
        LHP.chooseVariantGroup();
        LHP.removeAttribute();

        LHP.createProductVariant();

        //LHP.sortUIVariant();
        LHP.uploadAlbum();
        LHP.deletePicture();

        LHP.switchChange();

        LHP.updateVariant();

        LHP.cancleUpdateVariant();
        LHP.saveUpdateVariant();

        LHP.setupSelectMultiple().then(() => {
            LHP.productVariant();
        });

        LHP.upLoadToImageAvtColor();
    });
})(jQuery);
