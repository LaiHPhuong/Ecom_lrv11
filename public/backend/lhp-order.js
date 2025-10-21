(function ($) {
    "use strict";
    var LHP = {};
    var _token = $('meta[name="csrf-token"]').attr("content");

    LHP.updateSelectColor = (select) => {
        // Xóa class màu cũ
		select.classList.remove(
			'status-pending',
			'status-processing',
			'status-onhold',
			'status-completed',
			'status-cancelled',
			'status-refunded',
			'status-failed'
			);

        // Thêm class theo trạng thái hiện tại
		const statusClass = 'status-' + select.value;
		select.classList.add(statusClass);
    }

    LHP.changeStatusOrder = () => {
        $(document).on("change", ".changeStatusOrder", function () {
            let _this = $(this);
            let option = {
                value: _this.val(),
                modelId: _this.attr("data-modelId"),
                model: _this.attr("data-model"),
                field: _this.attr("data-field"),
                _token: _token,
            };

            $.ajax({
                url: "ajax/order/changeStatusOrder",
                type: "POST",
                data: option,
                dataType: "JSON",
                success: function (res) {
                    console.log(res);

                    Swal.fire({
                        title: 'Cập nhật đơn hàng',
                        icon: 'success',
                        // text: 'Không thể khôi phục sau khi xóa. Hãy chắc chắn bạn muốn thực hiện chức năng này !',
                    });

                    LHP.updateSelectColor(_this[0]);
                    
                },
                error: function (jqXHR, textStatus, errorThrow) {
                    console.log("Lỗi:" + textStatus + " " + errorThrow);
                },
            });
        });
    };

    document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.changeStatusOrder').forEach(function (select) {
			LHP.updateSelectColor(select);
		});
	});

    $(document).ready(function () {
        LHP.changeStatusOrder();
    });
})(jQuery);

