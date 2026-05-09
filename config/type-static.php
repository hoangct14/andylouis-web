<?php
/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.1.1 
 * Date 18-09-2024
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

return [
   
    'gioi-thieu' => [
        'title_main' => "Giới thiệu",
        'website' => [
            'type' => 'object',
            'title' => 'gioithieu'
        ],
        'status' => [
            "hienthi" => 'Hiển thị'
        ],
        // 'images' => [
        //     'photo' => [
        //         'title' =>  'Hình ảnh',
        //         'width' => '585',
        //         'height' => '375',
        //         'thumb' => '585x375x1'
        //     ]
        // ],
        'name' => true,
        // 'desc' => true,
        'desc_cke' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
    ],
    

    'slogan' => [
        'title_main' => "Slogan",
        'status' => [
            "hienthi" => 'Hiển thị'
        ],
        'name' => true,
    ],

    'lienhe' => [
        'title_main' => "Liên hệ",
        'website' => [
            'title' => 'lienhe'
        ],
        'status' => [
            "hienthi" => 'Hiển thị'
        ],
        // 'images' => [
        //     'photo' => [
        //         'title' =>  'Hình ảnh',
        //         'width' => '300',
        //         'height' => '200',
        //         'thumb' => '300x200x1'
        //     ]
        // ],
        'name' => false,
        'content' => true,
        'content_cke' => true,
        'seo'=>true
    ],
    'footer' => [
        'title_main' => "Footer",
        'status' => [
            "hienthi" => 'Hiển thị'
        ],
        // 'images' => [
        //     // 'photo' => [
        //     //     'title' =>  'Hình ảnh',
        //     //     'width' => '300',
        //     //     'height' => '300',
        //     //     'thumb' => '300x300x1'
        //     // ]
        // ],
        'name' => true,
        // 'desc' => true,
        'content' => true,
        'content_cke' => true,
    ]
];
