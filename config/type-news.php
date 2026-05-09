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
    // 'video' => [
    //     'title_main' => "Video",
    //     'website' => [
    //         'type' => [
    //             'index' => 'object',
    //             'detail' => 'article'
    //         ],
    //         'title' => 'Video'
    //     ],
    //     'dropdown' => false,
    //     'tags' => false,
    //     'copy' => true,
    //     'status' => ["hienthi" => "Hiển thị"],
    //     'images' => [
    //         'photo' => [
    //             'title' => 'Ảnh đại diện',
    //             'width' => '578',
    //             'height' => '386',
    //             'thumb' => '578x386x1'
    //         ]
    //     ],
    //     'show_images' => true,
    //     'datePublish' => false,
    //     'name' => true,
    //     'link_video' => true,
    //     // 'content' => true,
    //     // 'content_cke' => true,
    //     'seo' => true,
    //     'schema' => true,
    // ],

    'to-chuc-su-kien' => [
        'title_main' => "Tổ chức sự kiện",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'tochucsukien'
        ],
        'dropdown' => false,
        'tags' => false,
        'view' => true,
        'copy' => false,
        'slug' => true,
        'status' => ["noibat" => "Nổi bật","hienthi" => "Hiển thị"],
        'images' => [
            'photo' => [
                'title' => 'Ảnh đại diện',
                'width' => '387',
                'height' => '280',
                'thumb' => '387x280x1'
            ]
        ],
        'show_images' => true,
        'datePublish' => false,
        'name' => true,
        'desc' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
        'schema' => true,
        
    ],

    'dai-ly' => [
        'title_main' => "Đại lý",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'daily'
        ],
        'dropdown' => false,
        'tags' => false,
        'view' => true,
        'copy' => false,
        'slug' => true,
        'status' => ["hienthi" => "Hiển thị"],
        'images' => [
            'photo' => [
                'title' => 'Ảnh đại diện',
                'width' => '387',
                'height' => '280',
                'thumb' => '387x280x1'
            ]
        ],
        'show_images' => true,
        'datePublish' => false,
        'name' => true,
        'desc' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
        'schema' => true,
        
    ],

    'bi-kip' => [
        'title_main' => "Bí kíp đọc sách cho bé",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'bikipdocsachchobe'
        ],
        'dropdown' => false,
        'tags' => false,
        'view' => true,
        'copy' => false,
        'slug' => true,
        'status' => ["hienthi" => "Hiển thị"],
        'images' => [
            'photo' => [
                'title' => 'Ảnh đại diện',
                'width' => '387',
                'height' => '280',
                'thumb' => '387x280x1'
            ]
        ],
        'show_images' => true,
        'datePublish' => false,
        'name' => true,
        'desc' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
        'schema' => true,
        
    ],

    'cham-soc-khach-hang' => [
        'title_main' => "Chăm sóc khách hàng",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'chamsockhachhang'
        ],
        'dropdown' => false,
        'tags' => false,
        'view' => true,
        'copy' => false,
        'slug' => true,
        'status' => [ "hienthi" => "Hiển thị"],
        'images' => [
            'photo' => [
                'title' => 'Ảnh đại diện',
                'width' => '387',
                'height' => '280',
                'thumb' => '387x280x1'
            ]
        ],
        'show_images' => true,
        'datePublish' => false,
        'name' => true,
        'desc' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
        'schema' => true,
    ],

    'tin-tuc' => [
        'title_main' => "Tin tức",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'tintuc'
        ],
        'dropdown' => false,
        'tags' => false,
        'view' => true,
        'copy' => false,
        'slug' => true,
        'status' => [ "noibat" => "Nổi bật", "hienthi" => "Hiển thị"],
        'images' => [
            'photo' => [
                'title' => 'Ảnh đại diện',
                'width' => '300',
                'height' => '360',
                'thumb' => '300x360x1'
            ]
        ],
        'show_images' => true,
        'datePublish' => false,
        'name' => true,
        'desc' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
        'schema' => true,
    ],

    'tieu-chi' => [
        'title_main' => "Tiêu chí",
        'status' => ["hienthi" => "Hiển thị"],
        'name' => true,
        'desc' => true,
    ],

    'chinh-sach' => [
        'title_main' => "Chính sách",
        'status' => ["hienthi" => "Hiển thị"],
        'name' => true,
        'images' => [
            'photo' => [
                'title' => 'Ảnh đại diện',
                'width' => '40',
                'height' => '40',
                'thumb' => '40x40x1'
            ]
        ],
    ],


    // 'khoa-hoc' => [
    //     'title_main' => "Khóa học",
    //     'website' => [
    //         'type' => [
    //             'index' => 'object',
    //             'detail' => 'article'
    //         ],
    //         'title' => 'Khóa học'
    //     ],
    //     'dropdown' => true,
    //     'tags' => true,
    //     'view' => true,
    //     'copy' => true,
    //     'slug' => true,
    //     'status' => ["noibat" => "Nổi bật", "hienthi" => "Hiển thị"],
    //     'images' => [
    //         'photo' => [
    //             'title' => 'Ảnh đại diện',
    //             'width' => '580',
    //             'height' => '490',
    //             'thumb' => '580x490x1'
    //         ]
    //     ],
    //     'show_images' => true,
    //     'datePublish' => false,
    //     'name' => true,
    //     'desc' => true,
    //     'content' => true,
    //     'content_cke' => true,
    //     'desc_cke' => true,
    //     'seo' => true,
    //     'schema' => true,

    //     'categories' => [
    //         'list' => [
    //             'title_main_categories' => "Danh mục cấp 1",
    //             'copy_categories' => false,
    //             // 'images' => [
    //             //     'photo' => [
    //             //         'title' => 'Ảnh đại diện',
    //             //         'width' => '500',
    //             //         'height' => '500',
    //             //         'thumb' => '500x500x1'
    //             //     ],
    //             //     'icon' => [
    //             //         'title' => 'Ảnh đại diện',
    //             //         'width' => '25',
    //             //         'height' => '25',
    //             //         'thumb' => '25x25x1'
    //             //     ]
    //             // ],
    //             'slug_categories' => true,
    //             'status_categories' => ["hienthi" => "Hiển thị", "noibat" => "Nổi bật"],
    //             // 'gallery_categories' => [],
    //             'name_categories' => true,
    //             // 'desc_categories' => true,
    //             // 'desc_categories_cke' => false,
    //             // 'content_categories' => false,
    //             // 'content_categories_cke' => false,
    //             'seo_categories' => true,
    //         ],
    //         // 'cat' => [
    //         //     'title_main_categories' => "Danh mục cấp 2",
    //         //     'copy_categories' => false,
    //         //     'images' => [
    //         //         'photo' => [
    //         //             'title' => 'Ảnh đại diện',
    //         //             'width' => '500',
    //         //             'height' => '500',
    //         //             'thumb' => '500x500x1'
    //         //         ],
    //         //         'icon' => [
    //         //             'title' => 'Ảnh đại diện',
    //         //             'width' => '25',
    //         //             'height' => '25',
    //         //             'thumb' => '25x25x1'
    //         //         ]
    //         //     ],
    //         //     'slug_categories' => true,
    //         //     'status_categories' => ["hienthi" => "Hiển thị"],
    //         //     'gallery_categories' => [],
    //         //     'name_categories' => true,
    //         //     'desc_categories' => true,
    //         //     'desc_categories_cke' => false,
    //         //     'content_categories' => false,
    //         //     'content_categories_cke' => false,
    //         //     'seo_categories' => true,
    //         // ],
    //         // 'item' => [
    //         //     'title_main_categories' => "Danh mục cấp 3",
    //         //     'copy_categories' => false,
    //         //     'images' => [
    //         //         'photo' => [
    //         //             'title' => 'Ảnh đại diện',
    //         //             'width' => '500',
    //         //             'height' => '500',
    //         //             'thumb' => '500x500x1'
    //         //         ],
    //         //         'icon' => [
    //         //             'title' => 'Ảnh đại diện',
    //         //             'width' => '25',
    //         //             'height' => '25',
    //         //             'thumb' => '25x25x1'
    //         //         ]
    //         //     ],
    //         //     'slug_categories' => true,
    //         //     'status_categories' => ["hienthi" => "Hiển thị"],
    //         //     'gallery_categories' => [],
    //         //     'name_categories' => true,
    //         //     'desc_categories' => true,
    //         //     'desc_categories_cke' => false,
    //         //     'content_categories' => false,
    //         //     'content_categories_cke' => false,
    //         //     'seo_categories' => true,
    //         // ],
    //         // 'sub' => [
    //         //     'title_main_categories' => "Danh mục cấp 4",
    //         //     'copy_categories' => false,
    //         //     'images' => [
    //         //         'photo' => [
    //         //             'title' => 'Ảnh đại diện',
    //         //             'width' => '500',
    //         //             'height' => '500',
    //         //             'thumb' => '500x500x1'
    //         //         ],
    //         //         'icon' => [
    //         //             'title' => 'Ảnh đại diện',
    //         //             'width' => '25',
    //         //             'height' => '25',
    //         //             'thumb' => '25x25x1'
    //         //         ]
    //         //     ],
    //         //     'slug_categories' => true,
    //         //     'status_categories' => ["hienthi" => "Hiển thị"],
    //         //     'gallery_categories' => [],
    //         //     'name_categories' => true,
    //         //     'desc_categories' => true,
    //         //     'desc_categories_cke' => false,
    //         //     'content_categories' => false,
    //         //     'content_categories_cke' => false,
    //         //     'seo_categories' => true,
    //         // ]
    //     ]
    
    // ],

    // 'hinh-thuc-thanh-toan' => [
    //     'title_main' => "Hình thức thanh toán",
    //     'dropdown' => false,
    //     'list' => false,
    //     'tags' => false,
    //     'view' => false,
    //     'copy' => false,
    //     'datePublish' => false,
    //     'copy_image' => false,
    //     'comment' => false,
    //     'slug' => false,
    //     'status' => ["hienthi" => "Hiển thị"],
    //     'images' => false,
    //     'icon' => false,
    //     'show_images' => false,
    //     'name' => true,
    //     'desc' => true,
    //     'content' => false,
    //     'content_cke' => false,
    //     'seo' => false,
    //     'schema' => false,
    //     'width' => 420,
    //     'height' => 288,
    //     'thumb' => '100x100x1',
    //     'width_icon' => 30,
    //     'height_icon' => 30,
    //     'thumb_icon' => '100x100x1',
    // ]
];
