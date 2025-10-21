<?php
    return [

            [
                'title' => 'Dashboard',
                'icon' => 'ri-bar-chart-grouped-fill',
                'name' => ['dashboard'],
                'route' => 'dashboard.index',
            ],

            [
                'title' => 'File Manager',
                'icon' => 'ri-folder-2-line',
                'name' => ['file-manager'],
                'route' => 'file-manager.index',
            ],

            [
                'title' => 'Cấu hình chung',
                'icon' => 'ri-settings-5-line',
                'name' => ['language','system','menu','slide','widget','activitylog'],
                'subMenu' => [
                    [
                        'title' => 'Cấu hình hệ thống',
                        'route' => 'system.index',
                    ],
                    [
                        'title' => 'Cài đặt ngôn ngữ',
                        'route' => 'language.index',
                    ],
                    [
                        'title' => 'Cài đặt slide',
                        'route' => 'slide.index',
                    ],

                    [
                        'title' => 'Cài đặt menu',
                        'route' => 'menu.index',
                    ],

                    // [
                    //     'title' => 'Widget',
                    //     'route' => 'widget.index',
                    // ],
                    
                    // [
                    //     'title' => 'Lịch sử hoạt động',
                    //     'route' => 'activitylog.index',
                    // ],
                ],
            ],

            [
                'title' => 'Quản Lý Thành viên',
                'icon' => 'ri-account-circle-fill',
                'name' => ['user','role','permission'],
                'subMenu' => [
                    [
                        'title' => 'Thành viên',
                        'route' => 'user.index',
                    ],
                    [
                        'title' => 'Vai trò',
                        'route' => 'role.index',
                    ],
                    [
                        'title' => 'Quyền',
                        'route' => 'permission.index',
                    ],
                ],
            ],

            [
                'title' => 'Quản Lý Bài Viết',
                'icon' => 'ri-pencil-line',
                'name' => ['post','postcategory'],
                'subMenu' => [
                    [
                        'title' => 'Danh mục',
                        'route' => 'postcategory.index',
                    ],
                    [
                        'title' => 'Bài viết',
                        'route' => 'post.index',
                    ]
                ],
            ],

            [
                'title' => 'Quản Lý Sản phẩm',
                'icon' => 'ri-file-list-line',
                'name' => ['product','productcategory','attributecategory','attribute','coupon','review'],
                'subMenu' => [
                    [
                        'title' => 'Danh mục',
                        'route' => 'productcategory.index',
                    ],
                    [
                        'title' => 'Sản phẩm',
                        'route' => 'product.index',
                    ],
                    [
                        'title' => 'Loại thuộc tính ',
                        'route' => 'attributecategory.index',
                    ],
                    [
                        'title' => 'Thuộc tính ',
                        'route' => 'attribute.index',
                    ],
                    [
                        'title' => 'Phiếu giảm giá',
                        'route' => 'coupon.index',
                    ],
                    [
                        'title' => 'Bình luận',
                        'route' => 'review.index',
                    ],
                ],
            ],

            [
                'title' => 'Đơn hàng',
                'icon' => 'ri-shopping-cart-line',
                'name' => ['order'],
                'route' => 'order.index',
            ],

            [
                'title' => 'Khách hàng',
                'icon' => 'ri-team-line',
                'name' => ['customer'],
                'route' => 'customer.index',
            ],

            [
                'title' => 'Liên hệ',
                'icon' => 'ri-phone-line',
                'name' => ['contact'],
                'route' => 'contact.index',
            ],

            // [
            //     'title' => 'Quản Lý Maketing',
            //     'icon' => 'mdi mdi-bullhorn-outline',
            //     'name' => ['promotion','source'],
            //     'subMenu' => [
            //         [
            //             'title' => 'Quản lý khuyến mãi',
            //             'route' => 'promotion.index',
            //         ],
            //         [
            //             'title' => 'Nguồn khách hàng',
            //             'route' => 'source.index',
            //         ],
            //     ],
            // ],

    ];
?>