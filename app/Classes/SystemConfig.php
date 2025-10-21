<?php
namespace App\Classes;

class SystemConfig{

    public function config(){
        
        $data['homepage'] = [
            'label' =>  'Thông tin chung',
            'description' => 'Cài đặt đầy đủ thông tin chung website: Tên thương hiệu website, Logo, Favicon, vv...',
            'value' => [
                'logo' => [
                    'col' => '6',
                    'type' => 'image',
                    'label' => 'Logo',
                    'placeholder' => 'Logo',
                ],
                'favicon' => [
                    'col' => '6',
                    'type' => 'image',
                    'label' => 'Favicon',
                    'placeholder' => 'Favicon',
                ],
                'company' => [
                    'col' => '6',
                    'type' => 'text',
                    'label' => 'Tên công ty',
                    'placeholder' => 'Tên công ty',
                ],
                'slogan' => [
                    'col' => '6',
                    'type' => 'text',
                    'label' => 'Slogan',
                    'placeholder' => 'Slogan',
                ],
                'copyright' => [
                    'col' => '6',
                    'type' => 'text',
                    'label' => 'Copyright',
                    'placeholder' => 'Copyright',
                ],
                'website' => [
                    'col' => '6',
                    'type' => 'select',
                    'label' => 'Tình trạng website',
                    'option' => [
                        'open' => 'Website đang hoạt động',
                        'close' => 'Website đang bảo trì',
                    ],
                ],
            ]  
        ];

        $data['contact'] = [
            'label' => 'Thông tin liên hệ',
            'description' => 'Cài đặt đầy đủ thông tin liên hệ website: Địa chỉ, Emal, Phone, vv...',
            'value' => [
                'address' => [
                    'col' => '6',
                    'type' => 'text',
                    'label' => 'Địa chỉ',
                    'placeholder' => 'Địa chỉ',
                ],
                'email' => [
                    'col' => '6',
                    'type' => 'text',
                    'label' => 'Email',
                    'placeholder' => 'Email',
                ],
                'phone' => [
                    'col' => '6',
                    'type' => 'text',
                    'label' => 'Số điện thoại',
                    'placeholder' => 'Số điện thoại',
                ],
                'taxcode' => [
                    'col' => '6',
                    'type' => 'text',
                    'label' => 'Mã số thuế',
                    'placeholder' => 'Mã số thuế',
                ],

                'map' => [
                    'col' => '6',
                    'type' => 'textarea',
                    'label' => 'Bản đồ(ifarme)',
                    'placeholder' => '',
                ],
            ]
        ];

        $data['seo'] = [
            'label' => 'Cấu hình SEO',
            'description' => 'Cài đặt đầy đủ cấu hình SEO website',
            'value' => [
                'meta_title' => [
                    'col' => '12',
                    'type' => 'text',
                    'label' => 'Tiêu đề SEO',
                    'placeholder' => 'Tiêu đề SEO',
                ],
                'meta_keyword' => [
                    'col' => '6',
                    'type' => 'textarea',
                    'label' => 'Từ khóa SEO',
                    'placeholder' => 'Từ khóa SEO',
                ],
                'meta_description' => [
                    'col' => '6',
                    'type' => 'textarea',
                    'label' => 'Mô tả SEO',
                    'placeholder' => 'Mô tả SEO',
                ],
                'meta_image' => [
                    'col' => '6',
                    'type' => 'image',
                    'label' => 'Hình ảnh SEO',
                    'placeholder' => 'Hình ảnh SEO',
                ],
            ]
        ];

        return $data;
    }

}