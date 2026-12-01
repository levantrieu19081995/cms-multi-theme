{{-- Menu chính nằm NGAY DƯỚI banner (như theme Nam Bình Dương): trang chủ lấy $homeShortcutNavigation (nằm trong dấu vân tay bộ nhớ đệm của trang chủ);
     layout của theme bỏ thanh menu ở đầu trang khi là trang chủ, các trang trong vẫn giữ thanh menu ở đầu trang. --}}
@php
    $shortcutIcons = ['tuyen-sinh'=>'ri-graduation-cap-line','dao-tao'=>'ri-book-open-line','lien-ket'=>'ri-team-line','nghien-cuu'=>'ri-flask-line'] + config('cmsfrontend.menu_icons', []);
@endphp
@if(!empty($homeShortcutNavigation))
<div class="bd2-menu-slot" data-bd2-menu-slot><nav class="quick-links" aria-label="{{ __('frontend.ui.truy_cap_cac_chuc_nang') }}"><button class="sbut-shortcut-backdrop" type="button" tabindex="-1" aria-label="{{ __('frontend.ui.dong_menu_con') }}"></button><div class="wrap quick-inner sbut-shortcut-inner">
@foreach($homeShortcutNavigation as $item)
    @php
        $titleSlug = \Illuminate\Support\Str::slug($item['title']);
        $icon = collect($shortcutIcons)->first(fn ($value,$keyword) => $keyword !== 'default' && str_contains($titleSlug,$keyword)) ?? 'ri-links-line';
    @endphp
    <div class="sbut-shortcut-item">
    @if(!empty($item['children']))
        <details class="sbut-shortcut-dropdown"><summary class="sbut-shortcut-trigger"><i class="{{ $icon }}" aria-hidden="true"></i><span><strong>{{ $item['title'] }}</strong></span></summary>
            <div class="sbut-shortcut-panel">
                <div class="sbut-shortcut-head"><span>{{ $item['title'] }}</span>@if($item['url'])<a class="sbut-shortcut-all" href="{{ $item['url'] }}" @if(($item['target'] ?? null) === '_blank') target="_blank" rel="noopener noreferrer" @endif>{{ __('frontend.ui.xem_tat_ca') }}</a>@endif</div>
                <ul @class(['sbut-shortcut-list','sbut-shortcut-list--columns'=>count($item['children'])>4]) style="--sbut-menu-rows:{{ (int) ceil(count($item['children'])/2) }}">
                    @include('cmsfrontend::screens.components.layouts.sections.navbar.menu-item',['items'=>$item['children']])
                </ul>
            </div>
        </details>
    @else
        <a class="sbut-shortcut-trigger" href="{{ $item['url'] }}" @if(($item['target'] ?? null) === '_blank') target="_blank" rel="noopener noreferrer" @endif><i class="{{ $icon }}" aria-hidden="true"></i><span><strong>{{ $item['title'] }}</strong></span></a>
    @endif
    </div>
@endforeach
</div></nav></div>
@endif
<nav class="sbut-section-rail" data-sbut-rail aria-label="{{ __('frontend.ui.muc_tren_trang') }}">@foreach(\Modules\CmsFrontend\Support\SectionMenu::forTheme('bandean-v2') as $item)<a href="#{{ $item['id'] }}" data-sbut-rail-target="{{ $item['id'] }}">{{ $item['label'] }}</a>@endforeach<a class="sbut-rail-top" href="#trang-chu" data-sbut-rail-target="top">{{ __('frontend.ui.len_dau_trang') }}</a></nav>
{{-- Dải "Góc tuyển sinh" (chỉ còn phần chữ chạy, đã bỏ nhãn và nút Xem thông tin theo góp ý): chạy ngang (marquee) tiêu đề các tin của cụm Thông báo tuyển sinh ($homeSections['admissions']: chuyên mục chọn ở Cài đặt
     trang chủ, trống = "thong-bao-tuyen-sinh"). Không có tin thì ẩn cả dải. Danh sách được lặp hai lần để chạy vòng liền mạch (bản thứ hai ẩn với trình
     đọc màn hình và bàn phím); rê chuột/focus thì dừng; giảm chuyển động thì không chạy. CSS: banner.css (mục "thanh tuyển sinh"). --}}
@php($bd2TickerItems = collect($homeSections['admissions']['items'] ?? [])->filter(fn ($story) => filled($story->slug ?? null))->take(8)->values())
@if($bd2TickerItems->isNotEmpty())
<div class="admission-ticker bd2-marquee" style="--bd2-marquee-duration: {{ max(18, $bd2TickerItems->count() * 9) }}s"><div class="wrap ticker-inner"><div class="bd2-marquee-viewport"><div class="bd2-marquee-track">@foreach([0, 1] as $copy)<ul class="bd2-marquee-list" @if($copy) aria-hidden="true" @else aria-label="{{ __('frontend.ui.goc_tuyen_sinh') }}" @endif>@foreach($bd2TickerItems as $story)<li><a href="{{ route('cms.tin-tuc.show', $story->slug) }}" @if($copy) tabindex="-1" @endif>{{ $story->title }}</a></li>@endforeach</ul>@endforeach</div></div></div></div>
@endif
