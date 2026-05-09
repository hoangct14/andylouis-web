<script type="text/javascript">
    var NN_FRAMEWORK = NN_FRAMEWORK || {};
    var ASSET = '{{ assets('assets/') }}';
    var BASE = '{{ assets() }}';
    var CSRF_TOKEN = '{{ url('token') }}';
    var WEBSITE_NAME = '{{ !empty($setting['name' . $lang]) ? addslashes($setting['name' . $lang]) : '' }}';
    var RECAPTCHA_ACTIVE = {{ !empty(config('app.recaptcha.active')) ? 'true' : 'false' }};
    var RECAPTCHA_SITEKEY = '{{ config('app.recaptcha.sitekey') }}';
    var GOTOP = ASSET + 'images/top.png';
    var CART_URL = {
        'ADD_CART' : '{{ url('cart', ['action' => 'add-to-cart']) }}',
        'UPDATE_CART' : '{{ url('cart', ['action' => 'update-cart']) }}',
        'DELETE_CART' : '{{ url('cart', ['action' => 'delete-cart']) }}',
        'DELETE_ALL_CART' : '{{ url('cart', ['action' => 'delete-all-cart']) }}',
        'PAGE_CART':'{{ url('giohang') }}',
    };
    var LANG = {
        'no_keywords': '{{__("web.chuanhaptukhoatimkiem")}}',
        'delete_product_from_cart': '{{__("web.banmuonxoasanphamnay")}}',
        'no_products_in_cart': '{{__("web.khongtontaisanphamtronggiohang")}}',
        'ward': '{{__("web.phuongxa")}}',
        'back_to_home': '{{__("web.vetrangchu")}}',
        'thongbao': '{{__("web.thongbao")}}',
        'dongy': '{{__("web.dongy")}}',
        'huy': '{{__("web.huy")}}',
        'dungluonghinhanhlon': '{{__("web.dungluonghinhanhlon")}}',
        'dulieukhonghople': '{{__("web.dulieukhonghople")}}',
        'banchiduocchon1hinhanhdeuplen': '{{__("web.banchiduocchon1hinhanhdeuplen")}}',
        'dinhdanghinhanhkhonghople': '{{__("web.dinhdanghinhanhkhonghople")}}',
        'mabaovechuasansangvuilongthulai': '{{__("web.mabaovechuasansangvuilongthulai")}}'
    };
</script>

@php
    jsminify()->set('js/jquery.min.js');
    jsminify()->set('bootstrap/bootstrap.js');
    jsminify()->set('js/lazyload.min.js');
    jsminify()->set('owlcarousel2/owl.carousel.js');
    jsminify()->set('holdon/HoldOn.js');
    jsminify()->set('confirm/confirm.js');
    jsminify()->set('simplenotify/simple-notify.js');
    jsminify()->set('fancybox5/fancybox.umd.js');
    jsminify()->set('fotorama/fotorama.js');
    jsminify()->set('admin/toastify/toastify.js');
    jsminify()->set('mmenu/mmenu.js');
    jsminify()->set('slick/slick.js');
    jsminify()->set('slick/slick.js');
    jsminify()->set('js/functions.js');
    //jsminify()->set('js/cart.js');
    jsminify()->set('js/apps.js');
    jsminify()->set('js/counter.js');
    jsminify()->set('js/aos.js');
    jsminify()->set('js/waypoints.min.js');
    echo jsminify()->get();
@endphp
@stack('scripts')
<script src="@asset('assets/js/alpinejs.js')" defer></script>
<script src="assets/peShiner/jquery.pixelentity.shiner.min.js" defer></script>

<div id="fb-root"></div>
<script>
    (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s);
        js.id = id;
        js.async = true;
        js.src = "//connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v15.0";
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
</script>

<script>
    function openCity(evt, cityName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
        document.getElementById(cityName).style.display = "block";
        evt.currentTarget.className += " active";
    }

    // Get the element with id="defaultOpen" and click on it
    document.getElementById("defaultOpen").click();

</script>


<script>
    $(document).ready(function() {
        jQuery(function($) {
            "use strict";
            var counterUp = window.counterUp["default"];
            var $counters = $(".counter");
            $counters.each(function(ignore, counter) {
                var waypoint = new Waypoint({
                    element: $(this),
                    handler: function() {
                        counterUp(counter, {
                            duration: 1000,
                            delay: 16,
                        });
                        this.destroy();
                    },
                    offset: "bottom-in-view",
                });
            });
        });
    });
</script>

<script type="text/javascript">
    function GTranslateFireEvent(a, b) {
        try {
            if (document.createEvent) {
                var c = document.createEvent("HTMLEvents");
                c.initEvent(b, true, true);
                a.dispatchEvent(c);

            } else {
                var c = document.createEventObject();
                a.fireEvent('on' + b, c);
            }
        } catch (e) {}
    }

    function doGoogleLanguageTranslator(a) {
        if (a.value) a = a.value;
        if (a == '') return;
        var b = a.split('|')[1];
        var c;
        var d = document.getElementsByTagName('select');
        for (var i = 0; i < d.length; i++)
            if (d[i].className == 'goog-te-combo') c = d[i];
        if (document.getElementById('google_language_translator') == null || document.getElementById('google_language_translator').innerHTML.length == 0 || c.length == 0 || c.innerHTML.length == 0) {
            setTimeout(function() {
                    doGoogleLanguageTranslator(a)
                }
                , 100)
        } else {
            c.value = b;
            GTranslateFireEvent(c, 'change');
            GTranslateFireEvent(c, 'change');
            if (b == 'km') {
                $('.hotline-header').addClass('fs');
            }
        }
    }

    function GoogleLanguageTranslatorInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'vi'
            , autoDisplay: false
        }, 'google_language_translator');
    }

</script>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=GoogleLanguageTranslatorInit"></script>
<div id="google_language_translator"></div>



{!! Func::decodeHtmlChars($setting['bodyjs']) !!}