{{-- Cụm "Tuyển dụng nhân sự" của bandean-v2: đầu cụm giống các cụm danh sách khác (.bd2-list-head), bên trái ba giá trị khi làm việc tại
     Nhà trường, bên phải tối đa 4 vị trí đang tuyển. Nền TRẮNG để tách khỏi cụm xanh liền trước (Con số nổi bật, Thông báo tuyển sinh...).
     Dữ liệu: $homeSections['recruitment'] (RecruitmentBlock: chuyên mục chọn ở Cài đặt trang chủ, trống = slug `tuyen-dung-nhan-su`).
     CSS: css/screens/bandean-v2/sections.css (mục "Tuyển dụng nhân sự"). --}}
@php($recruitment = $homeSections['recruitment'] ?? ['items' => collect(), 'url' => null])
<section class="section bd2-list bd2-recruit" id="tuyen-dung-nhan-su" aria-labelledby="bd2RecruitTitle">
    <div class="wrap" data-stagger-group=":scope > .bd2-list-head > *, :scope > .bd2-list-intro, .bd2-recruit-value, .bd2-recruit-job, .bd2-recruit-list > .bd2-empty">
        <div class="bd2-list-head">
            <div>
                <div class="bd2-list-eyebrow">{{ __('frontend.ui.bd2_co_hoi_nghe_nghiep') }}</div>
                <h2 class="bd2-list-title" id="bd2RecruitTitle">{{ __('frontend.ui.bd2_tuyen_dung_nhan_su') }}</h2>
            </div>
            @if($recruitment['url'])
                <a class="bd2-list-all" href="{{ $recruitment['url'] }}"><span>{{ __('frontend.ui.xem_tat_ca') }}</span></a>
            @endif
        </div>
        <p class="bd2-list-intro">{{ __('frontend.ui.bd2_tuyen_dung_dan') }}</p>

        <div class="bd2-recruit-layout">
            <ul class="bd2-recruit-values" aria-label="{{ __('frontend.ui.bd2_tuyen_dung_gia_tri') }}">
                @foreach([1, 2, 3] as $value)
                    <li class="bd2-recruit-value">
                        <span class="bd2-recruit-num" aria-hidden="true">{{ str_pad((string) $value, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3>{{ __('frontend.ui.bd2_tuyen_dung_gia_tri_'.$value) }}</h3>
                            <p>{{ __('frontend.ui.bd2_tuyen_dung_gia_tri_'.$value.'_mo_ta') }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="bd2-recruit-list">
                @forelse($recruitment['items']->take(4) as $story)
                    <a class="bd2-recruit-job" href="{{ route('cms.tin-tuc.show', $story->slug) }}">
                        <span class="bd2-recruit-body">
                            <span class="bd2-recruit-meta">
                                <span class="bd2-card-tag">{{ __('frontend.ui.bd2_tuyen_dung') }}</span>
                                @if($story->published_at)<time datetime="{{ \Carbon\Carbon::parse($story->published_at)->format('Y-m-d') }}">{{ \Carbon\Carbon::parse($story->published_at)->format('d/m/Y') }}</time>@endif
                            </span>
                            <h3>{{ $story->title }}</h3>
                            @if(filled($story->excerpt))<span class="bd2-card-text">{{ \Illuminate\Support\Str::limit(strip_tags($story->excerpt), 160) }}</span>@endif
                        </span>
                        <span class="bd2-recruit-arrow" aria-hidden="true"><i class="ri-arrow-right-up-line"></i></span>
                    </a>
                @empty
                    <div class="bd2-empty"><i class="ri-briefcase-4-line" aria-hidden="true"></i><p>{{ __('frontend.ui.bd2_tuyen_dung_dang_cap_nhat') }}</p></div>
                @endforelse
            </div>
        </div>
    </div>
</section>
