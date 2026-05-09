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
    'logo' => [
        'title_main' => "Logo",
        'kind' => 'static',
        'title' => true,
        'desc' => false,
        'desc_cke' => false,
        // 'link' => true,
        'status' => ["hienthi" => "Hiển thị"],
        'images' => true,
        'width' => 153,
        'height' => 153,
        'thumb' => '153x153x1',
    ],

    'banner' => [
        'title_main' => "banner",
        'kind' => 'static',
        'title' => true,
        'desc' => false,
        'desc_cke' => false,
        // 'link' => true,
        'status' => ["hienthi" => "Hiển thị"],
        'images' => true,
        'width' => 290,
        'height' => 777,
        'thumb' => '290x777x1',
    ],

    'favicon' => [
        'title_main' => "Favicon",
        'kind' => 'static',
        'status' => ["hienthi" => "Hiển thị"],
        'images' => true,
        'width' => 144,
        'height' => 144,
        'thumb' => '144x144x1',
    ],

    // 'video' => [
    //     'title_main' => "video",
    //     'kind' => 'album',
    //     'number' => 1,
    //     'copy' => true,
    //     'link_video' => true,
    //     'status' => ["hienthi" => "Hiển thị"],
    //     'name' => true,
    //     'title' => true,
    // ],

    'slide' => [
        'title_main' => "Slideshow",
        'kind' => 'album',
        'status' => ["hienthi" => "Hiển thị"],
        'number' => 1,
        'images' => true,
        'show_images' => true,
        'gallery' => true,
        'link' => true,
        'name' => true,
        'desc' => false,
        'desc_cke' => false,
        'width' => 1190,
        'height' => 650,
        'thumb' => '1190x650x1',
    ],

    'slide_link' => [
        'title_main' => "Slide link",
        'kind' => 'album',
        'status' => ["hienthi" => "Hiển thị"],
        'number' => 1,
        'images' => true,
        'show_images' => true,
        'gallery' => true,
        'link' => true,
        'name' => true,
        'desc' => false,
        'desc_cke' => false,
        'width' => 700,
        'height' => 320,
        'thumb' => '700x320x1',
    ],


    'bannerqc' => [
        'title_main' => "Banner quảng cáo",
        'kind' => 'album',
        'status' => ["hienthi" => "Hiển thị"],
        'number' => 1,
        'images' => true,
        'show_images' => true,
        'gallery' => true,
        'name' => true,
        'width' => 420,
        'height' => 220,
        'thumb' => '420x220x1',
    ],

    'doi-tac' => [
        'title_main' => "Đối tác",
        'kind' => 'album',
        'status' => ["hienthi" => "Hiển thị"],
        'number' => 5,
        'images' => true,
        'show_images' => true,
        'gallery' => true,
        'link' => true,
        'name' => true,
        'width' => 201,
        'height' => 120,
        'thumb' => '201x120x1',
    ],

    'banner-mxh' => [
        'title_main' => "Banner mạng xã hội",
        'kind' => 'album',
        'status' => ["hienthi" => "Hiển thị"],
        'number' => 3,
        'images' => true,
        'show_images' => true,
        'gallery' => true,
        'link' => true,
        'name' => true,
        'width' => 420,
        'height' => 200,
        'thumb' => '420x200x1',
    ],

    'social' => [
        'title_main' => "Mạng xã hội",
        'kind' => 'album',
        'status' => ["hienthi" => "Hiển thị"],
        'number' => 4,
        'show_images' => true,
        'images' => true,
        'avatar' => true,
        'link' => true,
        'name' => true,
        'desc' => false,
        'width' => 40,
        'height' => 40,
        'thumb' => '40x40x1',
    ],

    
    'watermark_product' => [
        'title_main' => "Con dấu sản phẩm",
        'kind' => 'static',
        'watermark' =>true,
        'desc' => false,
        'title' => false,
        'desc_cke' => false,
        'link' => false,
        'status' => ["hienthi" => "Hiển thị"],
        'images' => true,
        'width' => 153,
        'height' => 153,
        'thumb' => '153x153x1',
    ]
];