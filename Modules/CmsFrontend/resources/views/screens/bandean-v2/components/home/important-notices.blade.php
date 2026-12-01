{{-- Cụm "Thông báo quan trọng" của bandean-v2: một thông báo lớn bên trái, hai thông báo vừa ở giữa, cột "Thông báo mới" (ảnh nhỏ + tiêu đề) bên phải.
     Dữ liệu: $importantNotices (ImportantNoticesBlock -> HomeBlocks::importantNotices): featured = 3 bài, ưu tiên bài bật "Hiển thị trang chủ";
     latest = 5 bài mới nhất còn lại; url = trang danh sách của chuyên mục. Chưa chọn chuyên mục ở Cài đặt trang chủ thì cụm không hiện.
     CSS: css/screens/bandean-v2/sections.css (mục "Thông báo quan trọng"). --}}
@if(! empty($importantNotices['category']))
@php
    $inFeatured = $importantNotices['featured'];
    $inLatest = $importantNotices['latest'];
    $inLead = $inFeatured->first();
    $inSecondary = $inFeatured->slice(1);
    $inImage = fn ($story) => trim((string) $story->getFirstMediaUrl('avatars'));
    $inTag = fn ($story) => $story->taxonomies->first()?->term?->name ?: __('pages.thong_bao');
    $inDate = fn ($story) => $story->published_at ? \Carbon\Carbon::parse($story->published_at) : null;
@endphp
<section class="section bd2-list bd2-notices" id="thong-bao" aria-labelledby="bd2NoticesTitle">
    <div class="wrap" data-stagger-group=":scope > .bd2-list-head > *, .bd2-notices-lead, .bd2-notices-card, .bd2-notices-aside">
        <div class="bd2-list-head">
            <div>
                <div class="bd2-list-eyebrow">{{ __('frontend.ui.bd2_thong_tin_tu_nha_truong') }}</div>
                <h2 class="bd2-list-title" id="bd2NoticesTitle">{{ __('frontend.ui.bd2_thong_bao_quan_trong') }}</h2>
            </div>
            @if($importantNotices['url'])
                <a class="bd2-list-all" href="{{ $importantNotices['url'] }}"><span>{{ __('frontend.ui.xem_tat_ca') }}</span></a>
            @endif
        </div>

        @if($inLead)
            <div class="bd2-notices-grid @if($inSecondary->isEmpty()) no-middle @endif @if($inLatest->isEmpty()) no-aside @endif">
                @php($leadUrl = route('cms.tin-tuc.show', $inLead->slug))
                @php($leadImage = $inImage($inLead))
                <article class="bd2-notices-lead">
                    <a class="bd2-notices-media" href="{{ $leadUrl }}" tabindex="-1" aria-hidden="true">@if($leadImage !== '')<img src="{{ $leadImage }}" alt="" width="960" height="540" loading="lazy" decoding="async">@else<i class="ri-notification-3-line"></i>@endif</a>
                    <span class="bd2-notices-badge"><i class="ri-megaphone-line" aria-hidden="true"></i>{{ __('frontend.ui.bd2_thong_bao_noi_bat') }}</span>
                    <h3><a href="{{ $leadUrl }}">{{ $inLead->title }}</a></h3>
                    @if(filled($inLead->excerpt))<p class="bd2-notices-text">{{ \Illuminate\Support\Str::limit(strip_tags($inLead->excerpt), 220) }}</p>@endif
                    <div class="bd2-notices-foot">
                        @if($date = $inDate($inLead))<time datetime="{{ $date->format('Y-m-d') }}"><i class="ri-calendar-line" aria-hidden="true"></i>{{ $date->format('d/m/Y') }}</time>@endif
                        <a class="bd2-notices-more" href="{{ $leadUrl }}">{{ __('frontend.ui.xem_chi_tiet') }}<i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                    </div>
                </article>

                @if($inSecondary->isNotEmpty())
                    <div class="bd2-notices-middle">
                        @foreach($inSecondary as $story)
                            @php($url = route('cms.tin-tuc.show', $story->slug))
                            @php($image = $inImage($story))
                            <article class="bd2-notices-card">
                                <a class="bd2-notices-media" href="{{ $url }}" tabindex="-1" aria-hidden="true">@if($image !== '')<img src="{{ $image }}" alt="" width="640" height="360" loading="lazy" decoding="async">@else<i class="ri-notification-3-line"></i>@endif</a>
                                <span class="bd2-notices-tag">{{ $inTag($story) }}@if($date = $inDate($story))<time datetime="{{ $date->format('Y-m-d') }}">{{ $date->format('d/m/Y') }}</time>@endif</span>
                                <h3><a href="{{ $url }}">{{ $story->title }}</a></h3>
                                @if(filled($story->excerpt))<p class="bd2-notices-text">{{ \Illuminate\Support\Str::limit(strip_tags($story->excerpt), 160) }}</p>@endif
                            </article>
                        @endforeach
                    </div>
                @endif

                @if($inLatest->isNotEmpty())
                    <aside class="bd2-notices-aside" aria-labelledby="bd2NoticesLatest">
                        <h3 class="bd2-notices-aside-title" id="bd2NoticesLatest">{{ __('frontend.ui.thong_bao_moi') }}</h3>
                        <ul aria-label="{{ __('frontend.ui.bd2_danh_sach_thong_bao_moi') }}">
                            @foreach($inLatest as $story)
                                @php($image = $inImage($story))
                                <li>
                                    <a class="bd2-notices-row" href="{{ route('cms.tin-tuc.show', $story->slug) }}">
                                        <span class="bd2-notices-thumb">@if($image !== '')<img src="{{ $image }}" alt="" width="144" height="96" loading="lazy" decoding="async">@else<i class="ri-notification-3-line" aria-hidden="true"></i>@endif</span>
                                        <span class="bd2-notices-row-body">
                                            <span class="bd2-notices-row-title">{{ $story->title }}</span>
                                            @if($date = $inDate($story))<time datetime="{{ $date->format('Y-m-d') }}">{{ $date->format('d/m/Y') }}</time>@endif
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>
                @endif
            </div>
        @else
            <div class="bd2-empty"><i class="ri-notification-3-line" aria-hidden="true"></i><p>{{ __('frontend.ui.thong_bao_dang_duoc_cap_nhat') }}</p></div>
        @endif
    </div>
</section>
@endif
