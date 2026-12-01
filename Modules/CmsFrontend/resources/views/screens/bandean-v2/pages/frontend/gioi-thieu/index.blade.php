{{-- Trang "Giới thiệu" dạng tab của bandean-v2 (GioiThieuController, danh sách tab = about_tabs trong screens.php). Mỗi tab là nội dung của một trang
     soạn trong Quản lý trang (bảng, hình ảnh, văn bản từ trình soạn thảo). Tab: data-bd2-tabs (js/screens/bandean-v2/theme.js), /gioi-thieu#<đường dẫn>
     mở đúng tab. CSS: css/screens/bandean-v2/sections.css (mục "Trang Giới thiệu dạng tab"). --}}
@extends('cmsfrontend::screens.components.layouts.blankLayout')

@section('title', __('pages.gioi_thieu'))
@section('description', \Modules\CmsFrontend\Support\Brand::setting('web_description') ?? __('pages.gioi_thieu'))

@section('content')
@php($home = \Modules\CmsBackend\Support\ModuleUrl::route('cms.trang-chu'))
<main class="bd2-about">
    <div class="wrap">
        <nav class="bd2-about-crumb" aria-label="{{ __('frontend.ui.duong_dan') }}">
            <a href="{{ $home }}">{{ __('frontend.ui.trang_chu') }}</a><span aria-hidden="true">/</span><span aria-current="page">{{ __('pages.gioi_thieu') }}</span>
        </nav>
        <header class="bd2-about-head">
            <div class="bd2-list-eyebrow">{{ \Modules\CmsFrontend\Support\Brand::setting('web_title') ?? __('frontend.brand.name_ban_de_an') }}</div>
            <h1 class="bd2-list-title">{{ __('pages.gioi_thieu') }}</h1>
        </header>

        @if($tabs->isEmpty())
            <div class="bd2-empty"><i class="ri-time-line" aria-hidden="true"></i><p>{{ __('frontend.ui.thong_tin_dang_duoc_cap_nhat') }}</p></div>
        @else
            <div class="bd2-about-tabs" data-bd2-tabs>
                <div class="bd2-about-tablist" role="tablist" aria-label="{{ __('pages.gioi_thieu') }}">
                    @foreach($tabs as $tab)
                        <button type="button" role="tab" class="bd2-about-tab" id="tab-{{ $tab->slug }}" aria-controls="{{ $tab->slug }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless($loop->first) tabindex="-1" @endunless data-bd2-tab="{{ $tab->slug }}"><span class="bd2-about-tab-num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>{{ $tab->title }}</button>
                    @endforeach
                </div>
                @foreach($tabs as $tab)
                    <section class="bd2-about-panel" role="tabpanel" id="{{ $tab->slug }}" aria-labelledby="tab-{{ $tab->slug }}" tabindex="0" @unless($loop->first) hidden @endunless>
                        <h2 class="bd2-about-panel-title">{{ $tab->title }}</h2>
                        @if(filled(trim(strip_tags((string) $tab->content, '<img><table><iframe><video>'))))
                            <div class="bd2-about-content post-content ck-content">{!! $tab->content !!}</div>
                        @else
                            <div class="bd2-empty"><i class="ri-time-line" aria-hidden="true"></i><p>{{ __('frontend.ui.thong_tin_dang_duoc_cap_nhat') }}</p></div>
                        @endif
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</main>
@endsection
