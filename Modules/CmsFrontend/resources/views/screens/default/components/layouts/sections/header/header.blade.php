<header class="cms-header">
    {{-- Masthead: rice-field photo (--cms-masthead-image) with the utility links laid over its top edge. --}}
    <div class="cms-masthead">
        <div class="cms-utility"><div class="cms-shell-container">
            <a href="{{ \Modules\CmsBackend\Support\ModuleUrl::route('cms.trang-chu') }}"><i class="ri-leaf-fill" aria-hidden="true"></i> {{ __('frontend.ui.cong_thong_tin_khuyen_nong_can_tho') }}</a>
            <div>
                {{-- Ngày hiện tại (PLHĐ: Thời gian ngày, tháng, năm), giờ Việt Nam; header không nằm trong cache trang chủ nên luôn đúng ngày. --}}
                @php($cmsToday = now()->locale(app()->getLocale()))
                <time class="cms-utility-date" datetime="{{ $cmsToday->format('Y-m-d') }}"><i class="ri-calendar-line" aria-hidden="true"></i><span class="cms-utility-weekday">{{ \Illuminate\Support\Str::ucfirst($cmsToday->isoFormat('dddd')) }}, </span>{{ $cmsToday->format('d/m/Y') }}</time><span aria-hidden="true">|</span>
                {{-- Nhiệt độ hiện tại (PLHĐ: Thời tiết), Open-Meteo qua Support\Weather; lỗi/tắt thì ẩn. --}}
                @if ($cmsWeather = \Modules\CmsFrontend\Support\Weather::current())
                    <span class="cms-utility-weather" title="Nhiệt độ hiện tại{{ $cmsWeather['label'] !== '' ? ' tại '.$cmsWeather['label'] : '' }}"><i class="ri-temp-hot-line" aria-hidden="true"></i>@if ($cmsWeather['label'] !== '')<span class="cms-utility-weather-label">{{ $cmsWeather['label'] }} </span>@endif{{ $cmsWeather['temperature'] }}°C</span><span aria-hidden="true">|</span>
                @endif
                @if (app(\Modules\CmsBackend\Features\FeatureRegistry::class)->isEnabled('contact'))<a href="{{ \Modules\CmsBackend\Support\ModuleUrl::route('cms.lien-he') }}">{{ __('frontend.ui.lien_he') }}</a><span aria-hidden="true">|</span>@endif
                @auth
                    <a href="{{ \Modules\CmsBackend\Support\ModuleUrl::route('cms.dashboard') }}">{{ __('frontend.ui.quan_tri') }}</a>
                @else
                    <a href="{{ \Modules\CmsBackend\Support\ModuleUrl::route('cms.login') }}">{{ __('frontend.ui.dang_nhap_2') }}</a>
                @endauth
            </div>
        </div></div>
        <div class="cms-shell-container cms-masthead-row">
            <a class="cms-brand" href="{{ \Modules\CmsBackend\Support\ModuleUrl::route('cms.trang-chu') }}" aria-label="{{ __('frontend.ui.khuyen_nong_can_tho_trang_chu') }}">
                <span class="cms-brand-card">@if ($siteLogo = \Modules\CmsBackend\Support\SiteLogo::url())<img class="cms-brandmark cms-brandmark--site" src="{{ $siteLogo }}" alt="{{ __('frontend.ui.logo_khuyen_nong_can_tho') }}">@else<span class="cms-brandmark" role="img" aria-label="{{ __('frontend.ui.logo_khuyen_nong_can_tho') }}"></span>@endif</span>
                <span class="cms-brand-copy"@if ($titleColor = \Modules\CmsFrontend\Support\Brand::titleColor()) style="--cms-brand-title-color: {{ $titleColor }}"@endif><span class="cms-brand-title">{{ __('frontend.ui.khuyen_nong') }} <strong>{{ __('frontend.ui.can_tho') }}</strong></span>
                    <span class="cms-brand-unit">{{ \Modules\CmsFrontend\Support\Brand::unit() }}</span>
                </span>
            </a>
            {{-- Search dialog (behaviour: assets/shared/search-dialog.js). Same GET search as before: news index, ?query= --}}
            <dialog id="cms-site-search" class="cms-search-dialog" aria-labelledby="cms-search-title">
                <div class="cms-search-heading">
                    <div><div class="cms-search-eyebrow">{{ __('frontend.ui.tra_cuu_nhanh_ctrl_k') }}</div><h2 id="cms-search-title">{{ __('frontend.ui.ban_dang_tim_dieu_gi') }}</h2></div>
                    <button type="button" class="cms-search-close" aria-label="{{ __('frontend.ui.dong_tim_kiem') }}">×</button>
                </div>
                <form class="cms-search" role="search" action="{{ \Modules\CmsBackend\Support\ModuleUrl::route('cms.tin-tuc.index') }}" method="GET">
                    <label class="cms-visually-hidden" for="cms-search-query">{{ __('frontend.ui.tim_kiem_bai_viet') }}</label>
                    <div class="cms-search-field"><i class="ri-search-line" aria-hidden="true"></i><input id="cms-search-query" name="query" type="search" placeholder="{{ __('frontend.ui.tim_kiem_bai_viet_2') }}" value="{{ request('query') }}" maxlength="200" autocomplete="off"><button type="submit" aria-label="{{ __('frontend.ui.tim_kiem') }}">↗</button></div>
                </form>
            </dialog>
            <button type="button" class="cms-search-trigger cms-guide-trigger" id="cms-guide-open" aria-label="Hướng dẫn sử dụng" aria-haspopup="dialog" aria-controls="cms-user-guides"><i class="ri-book-open-line" aria-hidden="true"></i></button>
            <dialog id="cms-user-guides" class="cms-search-dialog" aria-labelledby="cms-user-guides-title">
                <div class="cms-search-heading"><h2 id="cms-user-guides-title">Hướng dẫn sử dụng</h2><button type="button" class="cms-search-close" id="cms-guide-close" aria-label="Đóng hướng dẫn">×</button></div>
                <p>Chọn nội dung cần xem. Các chức năng quản trị yêu cầu đăng nhập bằng tài khoản được cấp quyền.</p>
                <div class="cms-guide-list">
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/tra-cuu.html') }}" target="_blank" rel="noopener">1. Tra cứu thông tin trên website</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/tra-cuu.pdf') }}" download aria-label="Tải PDF Tra cứu thông tin trên website">Tải PDF</a></div>
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/dang-nhap.html') }}" target="_blank" rel="noopener">2. Đăng nhập và sử dụng trang quản trị</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/dang-nhap.pdf') }}" download aria-label="Tải PDF Đăng nhập và sử dụng trang quản trị">Tải PDF</a></div>
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/soan-bai.html') }}" target="_blank" rel="noopener">3. Soạn bài và gửi phê duyệt</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/soan-bai.pdf') }}" download aria-label="Tải PDF Soạn bài và gửi phê duyệt">Tải PDF</a></div>
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/phe-duyet.html') }}" target="_blank" rel="noopener">4. Phê duyệt và đăng bài</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/phe-duyet.pdf') }}" download aria-label="Tải PDF Phê duyệt và đăng bài">Tải PDF</a></div>
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/tep-da-phuong-tien.html') }}" target="_blank" rel="noopener">5. Quản lý hình ảnh video và tập tin</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/tep-da-phuong-tien.pdf') }}" download aria-label="Tải PDF Quản lý hình ảnh video và tập tin">Tải PDF</a></div>
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/quan-ly-chuyen-muc.html') }}" target="_blank" rel="noopener">6. Quản lý chuyên mục</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/quan-ly-chuyen-muc.pdf') }}" download aria-label="Tải PDF Quản lý chuyên mục">Tải PDF</a></div>
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/quan-ly-trang.html') }}" target="_blank" rel="noopener">7. Quản lý trang</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/quan-ly-trang.pdf') }}" download aria-label="Tải PDF Quản lý trang">Tải PDF</a></div>
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/quan-ly-su-kien.html') }}" target="_blank" rel="noopener">8. Quản lý sự kiện</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/quan-ly-su-kien.pdf') }}" download aria-label="Tải PDF Quản lý sự kiện">Tải PDF</a></div>
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/quan-ly-banner.html') }}" target="_blank" rel="noopener">9. Quản lý banner</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/quan-ly-banner.pdf') }}" download aria-label="Tải PDF Quản lý banner">Tải PDF</a></div>
                    <div class="cms-guide-item"><a href="{{ asset('huong-dan-su-dung/trang-chu.html') }}" target="_blank" rel="noopener">10. Quản trị trang chủ</a><a class="cms-guide-pdf" href="{{ asset('huong-dan-su-dung/trang-chu.pdf') }}" download aria-label="Tải PDF Quản trị trang chủ">Tải PDF</a></div>
                </div>
            </dialog>
            <style>
                .cms-guide-trigger{flex-shrink:0;margin-inline-end:10px}
                #cms-user-guides{width:min(680px,calc(100vw - 32px));max-height:80vh;overflow:auto}
                .cms-guide-item{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:16px 0;border-bottom:1px solid #dbe5d9}.cms-guide-item a{color:#35683a}.cms-guide-pdf{flex-shrink:0;font-weight:600}.cms-guide-list details{border-bottom:1px solid #dbe5d9;padding:14px 0}
                .cms-guide-list summary{cursor:pointer;font-weight:600;color:#35683a}
                .cms-guide-list p{line-height:1.7;margin:12px 0}
            </style>
            <script>
                document.addEventListener('DOMContentLoaded',function(){
                    const dialog=document.getElementById('cms-user-guides');
                    const trigger=document.getElementById('cms-guide-open');
                    trigger.addEventListener('click',()=>dialog.showModal());
                    document.getElementById('cms-guide-close').addEventListener('click',()=>dialog.close());
                    dialog.addEventListener('click',event=>{if(event.target===dialog){const box=dialog.getBoundingClientRect();if(event.clientX<box.left||event.clientX>box.right||event.clientY<box.top||event.clientY>box.bottom)dialog.close();}});
                });
            </script>
            @include('cmsfrontend::screens.components.layouts.sections.language-switcher')
            <button type="button" class="cms-search-trigger" id="cms-search-open" aria-label="{{ __('frontend.ui.mo_tim_kiem') }}" aria-expanded="false" aria-controls="cms-site-search"><i class="ri-search-line" aria-hidden="true"></i></button>
        </div>
    </div>
</header>
