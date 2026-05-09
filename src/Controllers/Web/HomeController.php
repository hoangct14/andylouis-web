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

use Carbon\Carbon;
use Illuminate\Http\Request;
use NINA\Controllers\Controller;
use NINA\Models\PhotoModel;
use NINA\Models\NewsModel;use NINA\Core\Support\Facades\Func;
use NINA\Models\ProductModel;
use NINA\Models\ProductListModel;
use NINA\Models\NewsListModel;
use NINA\Models\SettingModel;
use NINA\Models\StaticModel;
use NINA\Models\ProductCatModel;
use NINA\Models\NewslettersModel;
use NINA\Models\TagsModel;
use NINA\Core\Support\Facades\View;

class HomeController extends Controller
{
    public function index(Request $request)
    {

        $slider = PhotoModel::select('namevi', 'photo', 'link')
            ->where('type', 'slide')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $bannerqc = PhotoModel::select('namevi', 'photo', 'link')
            ->where('type', 'bannerqc')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $DoiTac = PhotoModel::select('namevi', 'photo', 'link')
            ->where('type', 'doi-tac')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();


        $slide_link = PhotoModel::select('namevi', 'photo', 'link')
            ->where('type', 'slide_link')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();
            
        $bannermxh = PhotoModel::select('namevi', 'photo', 'link')
            ->where('type', 'banner-mxh')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $SuKien = NewsModel::select('namevi', 'photo', 'descvi', 'slugvi', 'descvi')
            ->where('type', 'to-chuc-su-kien')
            ->whereRaw("FIND_IN_SET(?,status)", ['noibat'])
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $TinTuc = NewsModel::select('namevi', 'photo', 'descvi', 'slugvi', 'contentvi','id')
            ->where('type', 'tin-tuc')
            ->whereRaw("FIND_IN_SET(?,status)", ['noibat'])
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $ProductHot = ProductModel::select('namevi', 'photo', 'descvi', 'slugvi', 'regular_price', 'sale_price', 'discount', 'id')
            ->where('type', 'hoc-lieu')
            ->whereRaw("FIND_IN_SET(?,status)", ['noibat'])
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $TChi = NewsModel::select('namevi', 'photo', 'descvi', 'slugvi', 'contentvi','icon')
            ->where('type', 'tieu-chi')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        // $catProduct = ProductCatModel::select('namevi', 'photo', 'slugvi', 'id')
        //     ->where('type', 'san-pham',)
        //     ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
        //     ->orderBy('numb', 'asc')
        //     ->get();

 

        // $tagsgy = \NINA\Models\TagsModel::select('id', 'namevi', 'slugvi', 'type')
        //     ->where('type', 'goi-y-hom-nay')
        //     ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
        //     ->orderBy('numb', 'asc')
        //     ->orderBy('id', 'desc')
        //     ->get();

        $listProduct = ProductListModel::select('namevi', 'photo', 'slugvi', 'id')
            ->with(['getCategoryCats:id_list,namevi,slugvi,id', 'getCategoryCats.getCategoryItems:id_cat,namevi,slugvi,id', 'getCategoryItems.getCategorySubs:id_item,namevi,slugvi,id'])
            ->where('type', 'hoc-lieu',)
            ->whereRaw("FIND_IN_SET(?,status)", ['noibat'])
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->get();

        /* SEO */
        $titleMain = SettingModel::pluck('namevi')->first();
        $this->seoPage($titleMain);
        return View::share('com', 'trang-chu')->view('home.index', compact('slider', 'SuKien', 'TinTuc','slide_link','bannermxh','DoiTac','TChi','bannerqc','listProduct','ProductHot'));
    }


    


    public function ajaxProduct(Request $request)
    {
        $idList = $request->get('idList') ?? 0;
        $idCat = $request->get('idCat') ?? 0;
        $eShow = $request->get('eShow') ?? '';
        $paginate = $request->get('paginate') ?? 8;
        $query = ProductModel::select('namevi', 'photo', 'descvi', 'slugvi', 'regular_price', 'sale_price', 'discount', 'id')
            ->where('type', 'hoc-lieu')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->whereRaw("FIND_IN_SET(?,status)", ['noibat']);
        if (!empty($idList))  $query->where('id_list', $idList);
        if (!empty($idCat))  $query->where('id_cat', $idCat);
        $productAjax = $query->orderBy('id', 'desc')->paginate($paginate);
        return view('ajax.homeProduct', ['productAjax' => $productAjax, 'idList' => $idList, 'idCat' => $idCat, 'eShow' => $eShow]);
    }
    
    public function ajaxNews(Request $request)
    {
        $idList = $request->get('idList') ?? 0;
        $idCat = $request->get('idCat') ?? 0;
        $eShow = $request->get('eShow') ?? '';
        $paginate = $request->get('paginate') ?? 8;
        $query = NewsModel::select('namevi', 'photo', 'descvi', 'slugvi', 'id','created_at')
            ->where('type', 'du-an')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->whereRaw("FIND_IN_SET(?,status)", ['noibat']);
        if (!empty($idList))  $query->where('id_list', $idList);
        if (!empty($idCat))  $query->where('id_cat', $idCat);
        $NewsAjax = $query->orderBy('id', 'desc')->paginate($paginate);
        return view('ajax.homeNews', ['NewsAjax' => $NewsAjax, 'idList' => $idList, 'idCat' => $idCat, 'eShow' => $eShow]);
    }

    
   public function ajaxNews2(Request $request)
    {
       $id = $request->get('id') ?? 0;

        $Tieuchi = NewsModel::select('namevi', 'photo', 'descvi', 'slugvi', 'descvi')
            ->where('type', 'tieu-chi')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->orderBy('numb', 'asc')
            ->orderBy('id', 'desc')
            ->get();
        $query = NewsModel::select('namevi', 'photo', 'descvi', 'slugvi', 'id','created_at')
            ->where('type', 'tin-tuc')
            ->whereRaw("FIND_IN_SET(?,status)", ['hienthi'])
            ->whereRaw("FIND_IN_SET(?,status)", ['noibat']);

        if (!empty($id)) {
            $query->where('id_list', $id);
            $NewsAjax = $query->orderBy('id', 'desc')->get();
        }


        return View::share('com', 'trang-chu')->view('ajax.homeNews2',compact('Tieuchi','NewsAjax'));
    }


      public function letter(Request $request)
    {
        if (!empty($request->csrf_token)){
            $responseCaptcha = $request->input('recaptcha_response_newsletter') ?? '';
            $resultCaptcha = Func::checkRecaptcha($responseCaptcha);
            $scoreCaptcha = (!empty($resultCaptcha['score'])) ? $resultCaptcha['score'] : 0;
            $actionCaptcha = (!empty($resultCaptcha['action'])) ? $resultCaptcha['action'] : '';
            $testCaptcha = (!empty($resultCaptcha['test'])) ? $resultCaptcha['test'] : false;
            $data = (!empty($request->dataNewsletter)) ? $request->dataNewsletter : null;

            if (($scoreCaptcha >= 0.5 && $actionCaptcha == 'newsletter') || config('app.recaptcha.active')==false) {
                foreach ($data as $column => $value) {
                    $data[$column] = $value ?? '';
                }

                $data['date_created'] = Carbon::now()->timestamp;
                $data['confirm_status'] = 1;
                $data['type'] = 'dang-ky-nhan-tin';
                $data['subject'] = "Đăng ký nhận tin";
                if (NewslettersModel::create($data)) {
                    transfer('Đăng ký nhận tin thành công !', 1, PeceeRequest()->getHeader('http_referer'));
                } else {
                    transfer('Đăng ký nhận tin thất bại !', 0, PeceeRequest()->getHeader('http_referer'));
                }
            } else {
                transfer('Đăng ký nhận tin thất bại !', 0, PeceeRequest()->getHeader('http_referer'));
            }
        }
    }
}
