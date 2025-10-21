<?php
return [
    'model' => [
        'PostCategory' => 'Danh mục bài viết',
        'Post' => 'Bài viết',
        'ProductCategory' => 'Danh mục sản phẩm',
        'Product' => 'Sản phẩm',
    ],

    'status_payment' => [
        [
            'key' => 'pending',
            'name' => 'Chờ thanh toán'
        ],
        [
            'key' => 'processing',
            'name' => 'Đang xử lý'
        ],
        [
            'key' => 'onhold',
            'name' => 'Tạm giữ'
        ],
        [
            'key' => 'completed',
            'name' => 'Đã hoàn thành'
        ],
        [
            'key' => 'cancelled',
            'name' => 'Đã hủy'
        ],
        [
            'key' => 'refunded',
            'name' => 'Đã hoàn lại tiền'
        ],
        [
            'key' => 'failed',
            'name' => 'Thất bại'
        ],
    ],

];
?>