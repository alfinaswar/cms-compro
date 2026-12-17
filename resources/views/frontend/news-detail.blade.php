@extends('frontend.index')

@php
    $trans = $news->translate($locale) ?? ($news->translate('id') ?? $news->translations->first());
    $displayJudul = $trans?->Judul ?: ($news->Judul ?: __('News'));
    $displayKonten = $trans?->Konten ?: ($news->Konten ?: '');
    if (!empty($displayKonten) && !empty($displayJudul)) {
        $safeAlt = e($displayJudul);
        $displayKonten = preg_replace_callback('/<img\b([^>]*)>/i', function ($m) use ($safeAlt) {
            $attrs = $m[1];
            if (preg_match('/\balt\s*=\s*(["\'])(.*?)\1/i', $attrs, $altMatch)) {
                if (trim($altMatch[2]) !== '') {
                    return $m[0];
                }
                $attrs = preg_replace('/\balt\s*=\s*(["\']).*?\1/i', 'alt="' . $safeAlt . '"', $attrs, 1);
                return '<img' . $attrs . '>';
            }
            return '<img alt="' . $safeAlt . '"' . $attrs . '>';
        }, $displayKonten);
    }
    $displayDesc = $trans?->SEODescription ?: ($news->SEODescription ?: Str::limit(strip_tags($displayKonten), 160));
    $displaySeoTitle = $trans?->SEOTitle ?: ($news->SEOTitle ?: $displayJudul);
    $displaySeoKeywords = $trans?->SEOKeywords ?: $news->SEOKeywords;
    $thumbnailUrl = $news->PathThumbnail ? asset('storage/' . $news->PathThumbnail) : asset('img/no-image.png');
    $siteName = $websiteSettings->NamaPerusahaan ?? 'PT Jasuindo Tiga Perkasa Tbk';
    $publishedDate = $news->TanggalPublikasi ? $news->TanggalPublikasi->toIso8601String() : $news->created_at->toIso8601String();
    $modifiedDate = $news->updated_at ? $news->updated_at->toIso8601String() : $publishedDate;
    $authorName = $news->author?->name ?: ($news->Penulis ?: ($authorUser?->name ?? 'Admin'));
    $authorBio = filled($authorUser?->bio_penulis)
        ? $authorUser->bio_penulis
        : \App\Models\User::DEFAULT_AUTHOR_BIO;
    $newsRoute = $locale === 'id' ? 'frontend.news.id' : 'frontend.news';
    $detailRoute = $locale === 'id' ? 'frontend.detail.id' : 'frontend.detail';
    $contactRoute = $locale === 'id' ? 'frontend.contact.index.id' : 'frontend.contact.index';
@endphp

@section('title', $displaySeoTitle . ' - ' . $siteName)
@section('meta_description', $displayDesc)
@if (!empty($displaySeoKeywords))
    @section('meta_keywords', $displaySeoKeywords)
@endif
@section('og_type', 'article')
@section('og_title', $displaySeoTitle)
@section('og_description', $displayDesc)
@section('og_image', $thumbnailUrl)

@section('schema_json')
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "NewsArticle",
      "headline": "{{ addslashes($displayJudul) }}",
      "description": "{{ addslashes($displayDesc) }}",
      "image": ["{{ $thumbnailUrl }}"],
      "datePublished": "{{ $publishedDate }}",
      "dateModified": "{{ $modifiedDate }}",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ request()->url() }}/"
      },
      "author": {
        "@type": "Organization",
        "name": "{{ $authorName ?: $siteName }}"
      },
      "publisher": {
        "@type": "Organization",
        "name": "{{ $siteName }}",
        "logo": {
          "@type": "ImageObject",
          "url": "{{ !empty($websiteSettings?->PathLogo) ? asset('storage/' . $websiteSettings->PathLogo) : asset('favicon.ico') }}"
        }
      }
    }
    </script>
@endsection

@section('content-frontend')

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <img src="https://images.unsplash.com/photo-1423666639041-f56000c27a9a?q=80&w=2070&auto=format&fit=crop"
                alt="{{ __('News Background') }}" class="w-full h-full object-cover">
        </div>
        <div
            class="absolute top-0 right-0 w-96 h-96 bg-brand-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10">
        </div>
        <div
            class="absolute bottom-0 left-0 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10">
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <span
                    class="inline-block py-1.5 px-4 rounded-full bg-brand-500/20 text-brand-100 text-sm font-semibold tracking-wide mb-6 border border-brand-500/30 backdrop-blur-sm">
                    <i class="fa-solid fa-newspaper mr-2"></i> {{ __('FOR THIS NEWS') }}
                </span>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mb-4 leading-tight">
                    {{ $displayJudul }}
                </h1>
                <p class="text-base md:text-lg text-slate-300 max-w-2xl mx-auto">
                    {{ __('Get the latest information, updates and company insights here.') }}
                </p>

                <!-- Breadcrumb -->
                <nav class="mt-8 flex flex-wrap items-center justify-center gap-x-2 gap-y-1 text-sm text-slate-300">
                    <a href="{{ \App\Services\LocalizedUrlService::route('frontend.main', [], $locale) }}" class="hover:text-white transition-colors">
                        <i class="fa-solid fa-house mr-1"></i> {{ __('Home') }}
                    </a>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-500"></i>
                    <a href="{{ \App\Services\LocalizedUrlService::route('frontend.news', [], $locale) }}" class="hover:text-white transition-colors">{{ __('News') }}</a>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-500"></i>
                    <span class="text-white font-semibold">{{ Str::limit($displayJudul, 30) }}</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-12 bg-slate-50">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <article class="bg-white rounded-xl overflow-hidden shadow-sm border border-slate-200">

                        <!-- Featured Image -->
                        <div class="aspect-video overflow-hidden">
                            <img src="{{ $thumbnailUrl }}" alt="{{ $displayJudul }}" class="w-full h-full object-cover">
                        </div>

                        <!-- Content -->
                        <div class="p-6 md:p-8">
                            <!-- Meta -->
                            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 mb-4">
                                <span>
                                    <i class="fa-regular fa-calendar mr-1"></i>
                                    {{ $news->TanggalPublikasi ? \Carbon\Carbon::parse($news->TanggalPublikasi)->isoFormat('D MMM, Y') : '-' }}
                                </span>
                                @if ($news->kategori)
                                    <a href="{{ route($newsRoute, ['locale' => $locale, 'kategori' => $news->kategori->NamaKategori]) }}"
                                        class="px-2 py-1 bg-brand-50 text-brand-700 text-xs font-semibold rounded hover:bg-brand-100 transition-colors">
                                        {{ $news->kategori->getDisplayName($locale) }}
                                    </a>
                                @endif
                            </div>

                            <!-- Title -->
                            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mb-6 leading-tight">
                                {{ $displayJudul }}
                            </h2>

                            <!-- Content -->
                            <div class="prose prose-slate max-w-none mb-8">
                                {!! $displayKonten !!}
                            </div>

                            <!-- Tags & Share -->
                            @if ($news->Tags)
                                @php
                                    $tags = array_map('trim', explode(',', $news->Tags));
                                @endphp
                                <div class="border-t border-slate-200 pt-6 mt-8">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                        <!-- Tags -->
                                        <div>
                                            <span
                                                class="text-sm font-semibold text-slate-700 mr-2">{{ __('Popular Tags') }}:</span>
                                            <div class="inline-flex flex-wrap gap-2 mt-2">
                                                @foreach ($tags as $tag)
                                                    <a href="{{ route($newsRoute, ['locale' => $locale, 'tag' => $tag]) }}"
                                                        class="px-3 py-1 bg-slate-100 hover:bg-brand-600 text-slate-700 hover:text-white text-sm rounded transition-colors">
                                                        {{ $tag }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Share -->
                                        <div>
                                            <span class="text-sm font-semibold text-slate-700 mr-2">Share:</span>
                                            <div class="inline-flex gap-2 mt-2">
                                                @php
                                                    $shareUrl = urlencode(request()->url());
                                                    $shareTitle = urlencode($displayJudul);
                                                @endphp
                                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                                                    target="_blank" rel="noopener"
                                                    class="w-9 h-9 bg-slate-100 hover:bg-blue-600 hover:text-white text-slate-600 rounded-lg flex items-center justify-center transition-colors">
                                                    <i class="fa-brands fa-facebook-f"></i>
                                                </a>
                                                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                                                    target="_blank" rel="noopener"
                                                    class="w-9 h-9 bg-slate-100 hover:bg-sky-500 hover:text-white text-slate-600 rounded-lg flex items-center justify-center transition-colors">
                                                    <i class="fa-brands fa-twitter"></i>
                                                </a>
                                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
                                                    target="_blank" rel="noopener"
                                                    class="w-9 h-9 bg-slate-100 hover:bg-blue-700 hover:text-white text-slate-600 rounded-lg flex items-center justify-center transition-colors">
                                                    <i class="fa-brands fa-linkedin-in"></i>
                                                </a>
                                                <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}"
                                                    target="_blank" rel="noopener"
                                                    class="w-9 h-9 bg-slate-100 hover:bg-green-600 hover:text-white text-slate-600 rounded-lg flex items-center justify-center transition-colors">
                                                    <i class="fa-brands fa-whatsapp"></i>
                                                </a>
                                                <button onclick="copyLink()" id="copyLinkBtn"
                                                    class="w-9 h-9 bg-slate-100 hover:bg-brand-600 hover:text-white text-slate-600 rounded-lg flex items-center justify-center transition-colors">
                                                    <i class="fa-solid fa-link"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </article>

                    <!-- Prev/Next Navigation -->
                    @if ($prevPost || $nextPost)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                            @if ($prevPost)
                                @php
                                    $prevTrans =
                                        $prevPost->translate($locale) ??
                                        ($prevPost->translate('id') ?? $prevPost->translations->first());
                                    $prevJudul = $prevTrans?->Judul ?: ($prevPost->Judul ?: 'Berita');
                                @endphp
                                <a href="{{ route($detailRoute, ['locale' => $locale, 'slug' => $prevPost->Slug]) }}"
                                    class="bg-white rounded-xl p-5 border border-slate-200 hover:border-brand-500 hover:shadow-md transition-all group">
                                    <div class="flex items-center">
                                        <i
                                            class="fa-solid fa-arrow-left text-brand-600 mr-3 group-hover:-translate-x-1 transition-transform"></i>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-slate-500 mb-1">Previous Post</p>
                                            <h4
                                                class="text-sm font-semibold text-slate-900 line-clamp-2 group-hover:text-brand-600">
                                                {{ Str::limit($prevJudul, 40) }}
                                            </h4>
                                        </div>
                                    </div>
                                </a>
                            @else
                                <div></div>
                            @endif

                            @if ($nextPost)
                                @php
                                    $nextTrans =
                                        $nextPost->translate($locale) ??
                                        ($nextPost->translate('id') ?? $nextPost->translations->first());
                                    $nextJudul = $nextTrans?->Judul ?: ($nextPost->Judul ?: 'Berita');
                                @endphp
                                <a href="{{ route($detailRoute, ['locale' => $locale, 'slug' => $nextPost->Slug]) }}"
                                    class="bg-white rounded-xl p-5 border border-slate-200 hover:border-brand-500 hover:shadow-md transition-all group">
                                    <div class="flex items-center text-right md:flex-row-reverse">
                                        <i
                                            class="fa-solid fa-arrow-right text-brand-600 ml-3 group-hover:translate-x-1 transition-transform"></i>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-slate-500 mb-1">Next Post</p>
                                            <h4
                                                class="text-sm font-semibold text-slate-900 line-clamp-2 group-hover:text-brand-600">
                                                {{ Str::limit($nextJudul, 40) }}
                                            </h4>
                                        </div>
                                    </div>
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- Author Box -->
                    <div class="bg-white rounded-xl p-6 border border-slate-200 mt-6">
                        <div class="flex items-start gap-4">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($authorName) }}&background=0284c7&color=fff"
                                alt="{{ $authorName }}" class="w-16 h-16 rounded-full object-cover flex-shrink-0">
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $authorName }}</h3>
                                <p class="text-sm text-slate-600 mb-3 whitespace-pre-line">{{ $authorBio }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Related Posts -->
                    @if ($relatedPosts->count() > 0)
                        <div class="mt-8">
                            <h3 class="text-2xl font-bold text-slate-900 mb-6">{{ __('Recent Posts') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @foreach ($relatedPosts as $related)
                                    @php
                                        $relTrans =
                                            $related->translate($locale) ??
                                            ($related->translate('id') ?? $related->translations->first());
                                        $relJudul = $relTrans?->Judul ?: ($related->Judul ?: 'Berita');
                                        $relThumb = $related->PathThumbnail
                                            ? asset('storage/' . $related->PathThumbnail)
                                            : asset('img/no-image.png');
                                    @endphp
                                    <article
                                        class="bg-white rounded-xl overflow-hidden border border-slate-200 hover:shadow-md transition-shadow">
                                        <a href="{{ route($detailRoute, ['locale' => $locale, 'slug' => $related->Slug]) }}" class="block overflow-hidden">
                                            <img src="{{ $relThumb }}" alt="{{ $relJudul }}"
                                                class="w-full h-40 object-cover hover:scale-105 transition-transform duration-300">
                                        </a>
                                        <div class="p-4">
                                            <p class="text-xs text-slate-500 mb-2">
                                                <i class="fa-regular fa-calendar mr-1"></i>
                                                {{ $related->TanggalPublikasi ? \Carbon\Carbon::parse($related->TanggalPublikasi)->isoFormat('D MMM, Y') : '-' }}
                                            </p>
                                            <h4 class="text-sm font-bold text-slate-900 hover:text-brand-600 line-clamp-2">
                                                <a href="{{ route($detailRoute, ['locale' => $locale, 'slug' => $related->Slug]) }}">
                                                    {{ Str::limit($relJudul, 50) }}
                                                </a>
                                            </h4>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside class="lg:col-span-1">
                    <div class="sticky top-24 space-y-6">

                        <!-- Search Widget -->
                        <div class="bg-white rounded-xl p-6 border border-slate-200">
                            <h3 class="text-lg font-bold text-slate-900 mb-4">{{ __('Search') }}</h3>
                            <form action="{{ route($newsRoute, ['locale' => $locale]) }}" method="GET"
                                class="relative">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="{{ __('Search news...') }}"
                                    class="w-full px-4 py-2.5 pr-10 border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                                <button type="submit"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-600">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </form>

                        </div>

                        @if (!empty($newsBanners) && $newsBanners->count())
                            @foreach ($newsBanners as $banner)
                                <div class="bg-white rounded-xl p-3 border border-slate-200 shadow-sm">
                                    @if (!empty($banner->LinkUrl))
                                        <a href="{{ $banner->LinkUrl }}" target="_blank" rel="noopener noreferrer" class="block">
                                            <img src="{{ asset('storage/' . $banner->ImagePath) }}"
                                                alt="{{ $banner->Title ?: 'Banner' }}"
                                                class="w-full max-h-[280px] object-contain mx-auto rounded-lg">
                                        </a>
                                    @else
                                        <img src="{{ asset('storage/' . $banner->ImagePath) }}"
                                            alt="{{ $banner->Title ?: 'Banner' }}"
                                            class="w-full max-h-[280px] object-contain mx-auto rounded-lg">
                                    @endif
                                </div>
                            @endforeach
                        @endif

                        <!-- Categories Widget -->
                        <div class="bg-white rounded-xl p-6 border border-slate-200">
                            <h3 class="text-lg font-bold text-slate-900 mb-4">{{ __('Categories') }}</h3>
                            <ul class="space-y-2">
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ route($newsRoute, ['locale' => $locale, 'kategori' => $category->NamaKategori]) }}"
                                            class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-slate-50 transition-colors group">
                                            <span
                                                class="text-slate-700 group-hover:text-brand-600">{{ $category->getDisplayName($locale) }}</span>
                                            <i
                                                class="fa-solid fa-chevron-right text-xs text-slate-400 group-hover:text-brand-600"></i>
                                        </a>

                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Recent Posts Widget -->
                        <div class="bg-white rounded-xl p-6 border border-slate-200">
                            <h3 class="text-lg font-bold text-slate-900 mb-4">{{ __('Recent Posts') }}</h3>
                            <div class="space-y-4">
                                @foreach ($recentNews as $recent)
                                    @php
                                        $recentTrans =
                                            $recent->translate($locale) ??
                                            ($recent->translate('id') ?? $recent->translations->first());
                                        $recentJudul = $recentTrans?->Judul ?: ($recent->Judul ?: 'Berita');
                                        $recentThumb = $recent->PathThumbnail
                                            ? asset('storage/' . $recent->PathThumbnail)
                                            : asset('img/no-image.png');
                                    @endphp
                                    <div class="flex gap-3">
                                        <a href="{{ route($detailRoute, ['locale' => $locale, 'slug' => $recent->Slug]) }}" class="flex-shrink-0">
                                            <img src="{{ $recentThumb }}" alt="{{ $recentJudul }}"
                                                class="w-20 h-20 object-cover rounded-lg">
                                        </a>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs text-slate-500 mb-1">
                                                <i class="fa-regular fa-calendar mr-1"></i>
                                                {{ $recent->TanggalPublikasi ? \Carbon\Carbon::parse($recent->TanggalPublikasi)->isoFormat('D MMM, Y') : '-' }}
                                            </p>
                                            <h4
                                                class="text-sm font-semibold text-slate-900 hover:text-brand-600 line-clamp-2">
                                                <a href="{{ route($detailRoute, ['locale' => $locale, 'slug' => $recent->Slug]) }}">
                                                    {{ Str::limit($recentJudul, 40) }}
                                                </a>
                                            </h4>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Tags Widget -->
                        <div class="bg-white rounded-xl p-6 border border-slate-200">
                            <h3 class="text-lg font-bold text-slate-900 mb-4">{{ __('Popular Tags') }}</h3>
                            <div class="flex flex-wrap gap-2">
                                @php
                                    $allTags = [];
                                    foreach ($recentNews as $r) {
                                        if ($r->Tags) {
                                            $tags = explode(',', $r->Tags);
                                            foreach ($tags as $tag) {
                                                $allTags[] = trim($tag);
                                            }
                                        }
                                    }
                                    $allTags = array_unique($allTags);
                                @endphp

                                @forelse($allTags as $tag)
                                    <a href="{{ route($newsRoute, ['locale' => $locale, 'tag' => $tag]) }}"
                                        class="px-3 py-1.5 bg-slate-100 hover:bg-brand-600 text-slate-700 hover:text-white text-sm rounded-lg transition-colors">
                                        {{ $tag }}
                                    </a>
                                @empty
                                    <span class="text-sm text-slate-500">{{ __('No tags available') }}</span>
                                @endforelse
                            </div>
                        </div>

                        <!-- CTA Widget -->
                        <div class="bg-gradient-to-br from-brand-600 to-brand-700 rounded-xl p-6 text-white text-center">
                            <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fa-solid fa-phone text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-bold mb-2">{{ __('Need Help?') }}</h3>
                            <p class="text-brand-100 text-sm mb-4">{{ __('Contact us for more information') }}</p>
                            <a href="tel:+62318910919" class="block text-xl font-bold mb-4 hover:text-brand-200">
                                +62 31 8910919
                            </a>
                            <a href="{{ route($contactRoute, ['locale' => $locale]) }}"
                                class="inline-flex items-center px-6 py-2.5 bg-white text-brand-700 font-semibold rounded-lg hover:bg-brand-50 transition-colors">
                                {{ __('Contact Us') }}
                                <i class="fa-solid fa-arrow-right ml-2"></i>
                            </a>
                        </div>

                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Copy Link Script -->
    <script>
        function copyLink() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const btn = document.getElementById('copyLinkBtn');
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check"></i>';
                btn.classList.add('bg-green-600', 'text-white');
                btn.classList.remove('bg-slate-100', 'text-slate-600');

                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.classList.remove('bg-green-600', 'text-white');
                    btn.classList.add('bg-slate-100', 'text-slate-600');
                }, 2000);
            });
        }
    </script>
@endsection
