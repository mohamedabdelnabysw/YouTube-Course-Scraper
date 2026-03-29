@extends('layouts.app')

@section('title', 'جمع الدورات التعليمية من يوتيوب')

@section('content')
    {{-- Header --}}
    <header class="site-header">
        <div class="container">
            <h1><i class="bi bi-youtube me-2"></i>جمع الدورات التعليمية من يوتيوب</h1>
            <p>أدخل التصنيفات واضغط ابدأ – النظام سيجمع الدورات تلقائياً باستخدام الذكاء الاصطناعي</p>
        </div>
    </header>

    {{-- Form Section --}}
    <section class="py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="form-card">
                        <form action="{{ route('playlists.fetch') }}" method="POST" id="fetch-form">
                            @csrf

                            <div class="row align-items-start g-4">
                                <div class="col-md-8">
                                    <label for="categories">أدخل التصنيفات (كل تصنيف في سطر جديد)</label>
                                    <textarea
                                        class="form-control @error('categories') is-invalid @enderror"
                                        id="categories"
                                        name="categories"
                                        rows="6"
                                        placeholder="التسويق&#10;البرمجة&#10;الجرافيكس&#10;الهندسة&#10;ادارة الاعمال"
                                    >{{ old('categories') }}</textarea>

                                    @error('categories')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 d-flex flex-column gap-2 mt-md-4 pt-md-3">
                                    <button type="submit" class="btn btn-fetch" id="start-fetching-btn">
                                        <i class="bi bi-play-fill me-1"></i>ابدأ الجمع
                                    </button>
                                    <button type="button" class="btn btn-stop" id="stop-btn" disabled>
                                        <i class="bi bi-stop-fill me-1"></i>إيقاف
                                    </button>
                                </div>
                            </div>
                        </form>

                        @if (session('success'))
                            <div class="alert alert-processing mt-3 mb-0" id="processing-alert">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="processing-animation" id="processing-spinner"></span>
                                    <span id="processing-text">{{ session('success') }} جاري التحديث تلقائياً…</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Results Section --}}
    <section class="py-4">
        <div class="container">
            {{-- Title & Stats --}}
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                <div>
                    <h2 class="section-heading mb-1">الدورات المكتشفة</h2>
                    @if ($totalCount > 0)
                        <span class="section-subtitle">
                            تم العثور على {{ $totalCount }} دورة في {{ $categoryCounts->count() }} تصنيفات
                        </span>
                    @endif
                </div>
            </div>

            {{-- Category Filters --}}
            @if ($categoryCounts->isNotEmpty())
                <div class="category-filters mb-4">
                    <a href="{{ route('playlists.index') }}"
                       class="filter-tab {{ !$activeCategory ? 'active' : '' }}">
                        الكل ({{ $totalCount }})
                    </a>
                    @foreach ($categoryCounts as $category => $count)
                        <a href="{{ route('playlists.index', ['category' => $category]) }}"
                           class="filter-tab {{ $activeCategory === $category ? 'active' : '' }}">
                            {{ $category }} ({{ $count }})
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Cards Grid --}}
            @if ($playlists->isEmpty())
                <div class="empty-state-box">
                    <i class="bi bi-inbox"></i>
                    <h5 class="text-muted">لا توجد دورات بعد</h5>
                    <p class="mb-0">أدخل بعض التصنيفات أعلاه واضغط <strong>ابدأ الجمع</strong> لاكتشاف الدورات.</p>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($playlists as $playlist)
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <a href="https://www.youtube.com/playlist?list={{ $playlist->playlist_id }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-decoration-none">
                                <div class="playlist-card">
                                    <div class="card-thumbnail">
                                        @if ($playlist->thumbnail)
                                            <img src="{{ $playlist->thumbnail }}"
                                                 alt="{{ $playlist->title }}"
                                                 loading="lazy">
                                        @else
                                            <i class="bi bi-play-circle placeholder-icon"></i>
                                        @endif
                                    </div>

                                    <div class="card-body-custom">
                                        <div class="card-title-text">{{ $playlist->title }}</div>
                                        <div class="card-channel">
                                            <i class="bi bi-person-fill me-1"></i>{{ $playlist->channel_name }}
                                        </div>
                                        <div class="card-footer-custom">
                                            <span class="card-category-badge">{{ $playlist->category }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($playlists->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $playlists->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alert = document.getElementById('processing-alert');
        if (!alert) return;

        const initialCount = {{ $totalCount }};
        const maxChecks = 60;
        let checkCount = 0;

        const interval = setInterval(function () {
            checkCount++;

            fetch('{{ route("playlists.count") }}')
                .then(r => r.json())
                .then(data => {
                    if (data.count > initialCount) {
                        clearInterval(interval);
                        window.location.reload();
                    } else if (checkCount >= maxChecks) {
                        clearInterval(interval);
                        const spinner = document.getElementById('processing-spinner');
                        if (spinner) spinner.remove();
                        document.getElementById('processing-text').textContent =
                            'قد تكون المعالجة لا تزال جارية. قم بتحديث الصفحة للتحقق من النتائج الجديدة.';
                    }
                })
                .catch(() => {});
        }, 3000);
    });
</script>
@endpush
