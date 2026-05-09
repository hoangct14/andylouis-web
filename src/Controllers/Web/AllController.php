<?php
/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.1.1 
 * Date 18-09-2024
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

namespace NINA\Controllers\Web;

use NINA\Controllers\Controller;
use NINA\Models\PhotoModel;
use NINA\Models\SettingModel;
use NINA\Models\NewsModel;
use NINA\Models\StaticModel;
use NINA\Models\ExtensionsModel;
use NINA\Models\ProductListModel;
use NINA\Models\NewsListModel;
use NINA\Models\ProductCatModel;
use NINA\Models\ProductModel;
use NINA\Core\Container;
use NINA\Models\ProductBrandModel;
class AllController extends Controller
{

    function composer($view): void
    {
        $extHotline = '';
        $photos = PhotoModel::select('photo', 'namevi', 'link', 'type')
            ->whereIn('type', ['logo','favicon', 'social','banner'])
            ->whereRaw("FIND_IN_SET(?, status)", ['hienthi'])
            ->get();

        $logoPhoto = $photos->where('type', 'logo')->first();
        $favicon = $photos->where('type', 'favicon')->first();
        $banner = $photos->where('type', 'banner')->first();
        $social = $photos->where('type', 'social');

        $listProductMenu = ProductListModel::select('namevi', 'photo', 'slugvi', 'id')
            ->with(['getCategoryCats:id_list,namevi,slugvi,id', 'getCategoryCats.getCategoryItems:id_cat,namevi,slugvi,id', 'getCategoryItems.getCategorySubs:id_item,namevi,slugvi,id'])
            ->where('type', 'hoc-lieu',)
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->get();

        $chinhsach = NewsModel::select('namevi', 'photo', 'descvi', 'slugvi', 'descvi')
            ->where('type', 'cham-soc-khach-hang')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        // $listNewsMenu = NewsListModel::select('namevi', 'photo', 'slugvi', 'id')
        //     ->where('type', 'san-pham',)
        //     ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
        //     ->orderBy('numb', 'asc')
        //     ->get();


        // $catProductMenu = ProductCatModel::select('namevi', 'photo', 'slugvi', 'id')
        //     ->where('type', 'san-pham',)
        //     ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
        //     ->whereRaw("FIND_IN_SET(?,status)", ['menu'])
        //     ->orderBy('numb', 'asc')
        //     ->get();

      $ProductBC = ProductModel::select('namevi', 'photo', 'descvi', 'slugvi', 'regular_price', 'sale_price', 'discount', 'id')
            ->where('type', 'hoc-lieu')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $footer = StaticModel::select('namevi', 'contentvi', 'descvi', 'slugvi')
            ->where('type', 'footer')
            ->first();

        $extHotline = ExtensionsModel::select('*')
            ->where('type', 'hotline')
            ->first();

        $extSocial = ExtensionsModel::select('*')
            ->where('type', 'social')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->first();

        $extPopup = ExtensionsModel::select('*')
            ->where('type', 'popup')
            ->first();

        $tags = \NINA\Models\TagsModel::select('id', 'namevi', 'slugvi', 'type')
            ->where('type', 'khoa-hoc')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();
        $productBrand = ProductBrandModel::select('namevi', 'photo', 'descvi', 'slugvi', 'id')
        ->where('type', 'san-pham')
        ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
        ->orderBy('id', 'desc')
            ->get();


                   
        $slogan = StaticModel::select('id', 'namevi')
        ->where('type', 'slogan')
        ->first();

        $setting = SettingModel::first();
        $optSetting = json_decode($setting['options'], true);
        $configType = json_decode(json_encode(config('type')));
        $lang = session()->get('locale');
        $view->share(compact(
            'configType',
            'productBrand',
            'logoPhoto',
            'slogan',
            'banner',
            'favicon',
            'setting',
            'optSetting',
            'listProductMenu',
            'ProductBC',
            // 'listNewsMenu',
            'social',
            'chinhsach',
            'footer',
            'extHotline',
            'extSocial',
            'tags',
            'extPopup',
            'lang',
        ));
    }
}
