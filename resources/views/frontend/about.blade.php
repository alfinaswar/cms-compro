@extends('frontend.index')

@php
    $aboutLocale = app()->getLocale();
    $siteName = $websiteSettings->NamaPerusahaan ?? 'PT Jasuindo Tiga Perkasa Tbk';
    $aboutTitle =
        ($aboutLocale === 'en'
            ? 'About Us - History, Vision & Quality Standards'
            : 'Tentang Kami - Sejarah, Visi & Standar Kualitas') .
        ' - ' .
        $siteName;
    $aboutDesc =
        $aboutLocale === 'en'
            ? 'Learn about PT Jasuindo Tiga Perkasa Tbk, since 1996 leading the security printing, high-security documents, and payment cards industry in Indonesia.'
            : 'Mengenal PT Jasuindo Tiga Perkasa Tbk, berdiri sejak 1996 sebagai penyedia dokumen sekuriti berstandar tinggi, kartu pembayaran, dan identitas digital di Indonesia.';
@endphp

@section('title', $aboutTitle)
@section('meta_description', $aboutDesc)

@section('content-frontend')

    @php
        $locale = app()->getLocale();
        $en = $locale === 'en';

        $tr = function ($model, $field) use ($locale) {
            if (!$model) {
                return null;
            }
            if (method_exists($model, 'translate')) {
                $t = $model->translate($locale);
                if ($t && !empty($t->$field)) {
                    return $t->$field;
                }
            }
            $enField = $field . 'En';
            if ($locale === 'en' && !empty($model->$enField)) {
                return $model->$enField;
            }
            return $model->$field;
        };

        $split = function (?string $text) {
            if ($text === null || $text === '') {
                return ['', ''];
            }
            $plain = $text;
            if (str_contains($plain, '|||')) {
                [$a, $b] = array_pad(explode('|||', $plain, 2), 2, '');
                return [trim($a), trim($b)];
            }
            $lines = preg_split("/\r\n|\n|\r/", strip_tags($plain));
            $first = trim($lines[0] ?? '');
            $rest = trim(implode("\n", array_slice($lines, 1)));
            return [$first, $rest];
        };

        $isFaIcon = function (?string $val) {
            return \App\Support\IconHelper::isFontAwesome($val);
        };

        $tabs = [
            ['label' => $en ? 'Company Profile' : 'Profil Perusahaan', 'href' => '#profil'],
            ['label' => $en ? 'Core Values' : 'Nilai Inti Perusahaan', 'href' => '#nilai'],
            ['label' => $en ? 'Social Responsibility (CSR)' : 'Tanggung Jawab Sosial (CSR)', 'href' => '#csr'],
            ['label' => $en ? 'Certifications & Awards' : 'Sertifikasi & Penghargaan', 'href' => '#sertifikasi'],
        ];

        $valueIcons = [
            'fa-solid fa-gem',
            'fa-solid fa-shield-halved',
            'fa-solid fa-sliders',
            'fa-solid fa-handshake',
            'fa-solid fa-star',
        ];

        $heroDetails = optional($Hero)->getDetail ?? collect();
        $timelineDetails = optional($Riwayat)->getDetail ?? collect();
        $valueDetails = optional($Value)->getDetail ?? collect();
        $csrDetails = optional($TanggungJawab)->getDetail ?? collect();
        $awardDetails = optional($Award)->getDetail ?? collect();
        $isoDetails = optional($Iso)->getDetail ?? collect();
        $ctaDetails = optional($Cta)->getDetail ?? collect();
        $awardsFirst = $awardDetails->take(6);
        $awardsRest = $awardDetails->slice(6)->values();

        $mediaMeta = $mediaMeta ?? [];
        $videoBadge =
            $mediaMeta['video_badge'] ??
            ($en ? 'Official Company Profile Video 2024' : 'Video Profil Perusahaan Resmi 2024');
        $videoTagline = $mediaMeta['video_tagline'] ?? 'IDENTITAS • PEMBAYARAN • PROTEKSI MEREK';
        $videoUrl = $mediaMeta['video_url'] ?? null;
        $pdfFile = $mediaMeta['pdf_file'] ?? null;
        $pdfUrl = !empty($pdfFile) ? asset('storage/' . $pdfFile) : $mediaMeta['pdf_url'] ?? null;
        $quoteSubtitle =
            $mediaMeta['quote_subtitle'] ??
            ($en ? 'Executive Governance Leadership' : 'Kepemimpinan & Tata Kelola Eksekutif');
        $quoteAuthor = $mediaMeta['quote_author'] ?? ($en ? 'Board of Directors' : 'Dewan Direksi');
        $quoteCompany = $mediaMeta['quote_company'] ?? 'PT Jasuindo Tiga Perkasa Tbk';

        // ====== FALLBACK TIMELINE (digunakan jika deskripsi DB kosong) ======
        $timelineFallback = [
            '1990' => [
                'year' => '1990',
                'title' => $en ? 'Early Operations & Factory Establishment' : 'Awal Operasional & Pendirian Pabrik',
                'desc' => $en
                    ? 'Initiated certified security printing operations in Sidoarjo, East Java, dedicated to state securities, high-security documents, and commercial security products.'
                    : 'Inisiasi operasional percetakan sekuritas tersertifikasi di Sidoarjo, Jawa Timur, yang didedikasikan untuk surat berharga negara, dokumen keamanan tinggi, dan produk sekuritas komersial.',
            ],
            '2010' => [
                'year' => '2010',
                'title' => $en ? 'EMV Payment Card Bureau Accreditation' : 'Akreditasi Biro Kartu Pembayaran EMV',
                'desc' => $en
                    ? 'Operated a personalized smart card factory and obtained licensed certification from Mastercard and VISA as a chip producer and personalization bureau.'
                    : 'Pengoperasian pabrik kartu pintar terpersonalisasi dan perolehan sertifikasi berlisensi dari Mastercard dan VISA sebagai produsen chip dan biro personalisasi.',
            ],
            '2013' => [
                'year' => '2013',
                'title' => $en ? 'International Strategic Partnership' : 'Kemitraan Strategis Internasional',
                'desc' => $en
                    ? 'Established a sovereign security printing joint venture with Arjowiggins Security, producing high-specification electronic passports and global brand security seals.'
                    : 'Pembentukan entitas usaha percetakan sekuritas sovereign bersama Arjowiggins Security, memproduksi paspor elektronik berspesifikasi tinggi dan segel sekuritas merek global.',
            ],
            '2018' => [
                'year' => '2018',
                'title' => $en ? 'INTERGRAF Certification & JCB License' : 'Sertifikasi INTERGRAF & Lisensi JCB',
                'desc' => $en
                    ? 'Achieved the highest INTERGRAF ISO 14298:2013 certification for High Security Printing Management, along with official JCB global payment network authorization.'
                    : 'Meraih sertifikasi tertinggi INTERGRAF ISO 14298:2013 untuk kategori High Security Printing Management, bersamaan dengan otorisasi resmi jaringan pembayaran global JCB.',
            ],
            '2019' => [
                'year' => $en ? '2019 – Present' : '2019 – Sekarang',
                'title' => $en
                    ? 'TOPPAN Strategic Alliance & Forbes Recognition'
                    : 'Aliansi Strategis TOPPAN & Pengakuan Forbes',
                'desc' => $en
                    ? 'Toppan Printing Co., Ltd. officially became the second-largest shareholder, injecting 300+ global patents into the R&D roadmap. Repeatedly recognized by Forbes Asia as "Best Under a Billion".'
                    : 'Toppan Printing Co., Ltd. resmi menjadi pemegang saham terbesar kedua, menyuntikkan 300+ portofolio paten global ke dalam peta jalan R&D. Diakui berulang kali oleh Forbes Asia sebagai "Best Under a Billion".',
            ],
        ];

        // Gabungkan data DB dengan fallback: jika DB punya item → pakai judul DB + deskripsi DB (atau fallback jika kosong)
        $buildTimeline = function () use ($timelineDetails, $timelineFallback, $tr, $split, $en) {
            $result = [];

            if ($timelineDetails->count() > 0) {
                foreach ($timelineDetails as $item) {
                    $rawSubJudul = trim((string) ($tr($item, 'SubJudul') ?? ''));
                    $rawDeskripsi = $tr($item, 'Deskripsi');

                    if ($rawSubJudul !== '' || !str_contains((string) $rawDeskripsi, '|||')) {
                        $year = $rawSubJudul;
                        $tTitle = trim((string) ($tr($item, 'Judul') ?? ''));
                        $tDesc = trim((string) ($rawDeskripsi ?? ''));
                    } else {
                        [$tTitle, $tDesc] = $split($rawDeskripsi);
                        $year = trim((string) ($tr($item, 'Judul') ?? ''));
                    }

                    $cleanYear = preg_replace('/[^0-9]/', '', $year); // ambil angka tahun saja untuk matching
                    $fallback = $timelineFallback[$cleanYear] ?? null;

                    $result[] = [
                        'year' => $year,
                        // For timeline title, use the same font as "International Strategic Partnership" → Tailwind: font-extrabold text-slate-900
                        'title' => $tTitle ?: $fallback['title'] ?? ($en ? 'Milestone' : 'Pencapaian'),
                        'desc' => $tDesc ?: $fallback['desc'] ?? '',
                    ];
                }
            } else {
                // DB kosong sama sekali → pakai seluruh fallback
                foreach ($timelineFallback as $f) {
                    $result[] = $f;
                }
            }

            return $result;
        };

        $timeline = $buildTimeline();
    @endphp

    @push('styles')
        <style>
            .mono-label {
                font-family: 'Plus Jakarta Sans', sans-serif;
                letter-spacing: .18em;
            }

            .timeline-item {
                position: relative;
                padding-left: 1.75rem;
                padding-bottom: 2rem;
                border-left: 2px solid #dbeafe;
            }

            .timeline-item:last-child {
                padding-bottom: 0;
                border-left-color: transparent;
            }

            .timeline-item::before {
                content: '';
                position: absolute;
                left: -7px;
                top: .35rem;
                width: 12px;
                height: 12px;
                border-radius: 9999px;
                background: #2563eb;
                box-shadow: 0 0 0 4px #dbeafe;
            }

            .tab-pill {
                transition: all .2s ease;
            }

            /* Add the default font for timeline titles to match 'International Strategic Partnership' */
            .timeline-title-font {
                font-family: inherit;
                font-weight: 500;
                color: #0f172a;
            }

            .scrollbar-hide::-webkit-scrollbar {
                display: none;
            }

            .scrollbar-hide {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            /* Responsive size adjustment for headings and subheadlines */
            h1,
            h2,
            h3,
            h4,
            h5,
            h6,
            .headline,
            .subheadline,
            .sub-headline,
            .text-3xl,
            .text-4xl,
            .md\:text-4xl,
            .md\:text-5xl,
            .text-2xl,
            .md\:text-3xl {
                line-height: 1.4em !important;
            }
        </style>
    @endpush

    <!-- ========================================== -->
    <!-- 1. HERO + STATS -->
    <!-- ========================================== -->
    <section class="relative pt-28 pb-16 bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 overflow-hidden">
        <!-- Background Image with Opacity -->
        <div class="absolute inset-0 opacity-10">
            <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=2069&auto=format&fit=crop"
                alt="{{ $en ? 'About Jasuindo' : 'Tentang Jasuindo' }}" class="w-full h-full object-cover">
        </div>

        <!-- Decorative Glowing Blobs -->
        <div
            class="absolute top-0 right-0 w-96 h-96 bg-brand-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10">
        </div>
        <div
            class="absolute bottom-0 left-0 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10">
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-6xl mx-auto text-center">

                <span
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-500/20 text-brand-100 backdrop-blur-sm border border-brand-500/30 text-xs font-semibold tracking-wide mb-6">
                    <i class="fa-solid fa-building"></i>
                    {{ $en ? 'About Us' : 'Tentang Kami' }}
                </span>

                <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight mb-6 max-w-5xl mx-auto">
                    {{ $tr($Hero, 'Judul') ?? ($en ? 'Safeguarding Trust, Advancing' : 'Menjaga Kepercayaan, Mengembangkan') }}<br>
                    <span
                        class="text-cyan-300">{{ $tr($Hero, 'SubJudul') ?? ($en ? 'Digital Identity & Security Document Credentials' : 'Kredensial Identitas & Dokumen Sekuritas Digital') }}</span>
                </h1>

                @if ($tr($Hero, 'Deskripsi'))
                    <div class="text-slate-100/90 leading-relaxed max-w-2xl mx-auto">{!! $tr($Hero, 'Deskripsi') !!}</div>
                @else
                    <p class="text-slate-100/90 leading-relaxed max-w-2xl mx-auto">
                        {{ $en ? 'Pioneer manufacturer of official state security documents, EMV banking chip infrastructure, cryptographic brand authentication, and integrated smart card solutions across Southeast Asia since 1990.' : 'Pelopor manufaktur dokumen sekuritas resmi negara, infrastruktur chip perbankan EMV, autentikasi merek kriptografis, dan solusi smart card terintegrasi di kawasan Asia Tenggara sejak 1990.' }}
                    </p>
                @endif

                <nav class="mt-8 flex items-center justify-center space-x-2 text-sm text-slate-300">
                    <a href="{{ \App\Services\LocalizedUrlService::route('frontend.main', [], $locale) }}" class="hover:text-white transition-colors">
                        <i class="fa-solid fa-house mr-1"></i>{{ __('Home') }}
                    </a>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-500"></i>
                    <span class="text-white font-semibold">{{ $en ? 'About Us' : 'Tentang Kami' }}</span>
                </nav>

                @if ($heroDetails->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-left mt-10">
                        @foreach ($heroDetails as $stat)
                            @php
                                $rawSubJudul = trim((string) ($tr($stat, 'SubJudul') ?? ''));
                                $rawJudul = trim((string) ($tr($stat, 'Judul') ?? ''));
                                $rawDeskripsi = $tr($stat, 'Deskripsi');

                                if ($rawSubJudul !== '') {
                                    $statLabel = $rawSubJudul;
                                    $statVal = $rawJudul;
                                    $statDesc = trim((string) ($rawDeskripsi ?? ''));
                                } elseif (str_contains((string) $rawDeskripsi, '|||')) {
                                    [$statLabel, $statDesc] = $split($rawDeskripsi);
                                    $statVal = $rawJudul;
                                } else {
                                    $statLabel = trim((string) ($rawDeskripsi ?? ''));
                                    $statVal = $rawJudul;
                                    $statDesc = '';
                                }
                            @endphp
                            <div
                                class="w-full bg-white/95 backdrop-blur-sm border border-white/20 rounded-lg px-5 py-4 shadow-lg shadow-brand-950/20 hover:shadow-xl hover:-translate-y-0.5 transition-all">
                                @if ($statLabel !== '')
                                    <p class="mono-label text-[10px] font-bold text-blue-600 uppercase mb-2">
                                        {{ $statLabel }}
                                    </p>
                                @endif
                                @if ($statVal !== '')
                                    <p class="text-xl font-extrabold text-slate-900 mb-1">{{ $statVal }}</p>
                                @endif
                                @if ($statDesc !== '')
                                    <p class="text-[11px] text-slate-500 leading-snug">{{ $statDesc }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- 2. TAB NAVIGATION (Simple Centered Pills) -->
    <!-- ========================================== -->
    <section class="bg-slate-50 border-b border-slate-200 sticky top-20 z-40">
        <div class="relative container mx-auto px-6">
            <div class="flex justify-start lg:justify-center py-4 overflow-x-auto scrollbar-hide pr-8 lg:pr-0">
                <div class="flex items-center gap-1 md:gap-4 min-w-max lg:mx-auto">
                    @foreach ($tabs as $i => $tab)
                        <a href="{{ $tab['href'] }}" data-tab-link data-target="{{ ltrim($tab['href'], '#') }}"
                            class="px-5 py-2.5 rounded-full text-sm font-semibold whitespace-nowrap transition-all duration-200 {{ $i === 0 ? 'bg-[#21a5f2] text-white shadow-md shadow-[#21a5f2]/30' : 'text-slate-700 hover:text-[#21a5f2] hover:bg-[#21a5f2]/10' }}">
                            {{ $tab['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="lg:hidden pointer-events-none absolute inset-y-0 right-0 w-12 bg-gradient-to-l from-slate-50 via-slate-50/80 to-transparent"></div>
        </div>
    </section>

    <!-- 3. COMPANY PROFILE -->
    <section id="profil" class="py-20 bg-white scroll-mt-24">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div class="space-y-6 lg:sticky lg:top-44">
                    <div class="rounded-xl overflow-hidden border border-slate-200 shadow-lg group">
                        <div class="relative aspect-video bg-slate-900 overflow-hidden">
                            {{-- <span
                                class="absolute top-4 left-4 mono-label text-[9px] font-bold text-white bg-slate-900/70 backdrop-blur-sm px-2.5 py-1 rounded uppercase tracking-widest z-10">
                                <i class="fa-solid fa-circle-play mr-1"></i> {{ $videoBadge }}
                            </span> --}}
                            @if ($videoUrl && Str::contains($videoUrl, ['youtube.com', 'youtu.be']))
                                <iframe class="w-full h-full absolute inset-0"
                                    src="https://www.youtube.com/embed/{{ \Illuminate\Support\Str::afterLast(parse_url($videoUrl, PHP_URL_PATH), '/') }}?rel=0&showinfo=0&autoplay=0"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen>
                                </iframe>
                            @else
                                @php
                                    $thumb = !empty($Media?->Gambar)
                                        ? asset('storage/' . $Media->Gambar)
                                        : 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=2070&auto=format&fit=crop';
                                @endphp
                                <img src="{{ $thumb }}"
                                    alt="{{ $en ? 'Company Profile Video' : 'Video Profil Perusahaan' }}"
                                    class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700">
                                <button
                                    class="absolute inset-0 m-auto w-16 h-16 rounded-full bg-blue-600 hover:bg-blue-500 text-white flex items-center justify-center shadow-xl transition-colors z-10"
                                    aria-label="Play">
                                    <i class="fa-solid fa-play ml-1"></i>
                                </button>
                            @endif
                            <div
                                class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-slate-900/90 to-transparent p-4 z-10">
                                <p class="text-white font-bold text-sm">
                                    {{ $tr($Media, 'Judul') ?? ($en ? 'Driving Business Performance' : 'Memacu Kinerja Bisnis') }}
                                </p>
                                <p class="mono-label text-[9px] text-slate-300 uppercase tracking-widest">
                                    {{ $videoTagline }}</p>
                            </div>
                        </div>

                        <div class="bg-white px-4 sm:px-5 py-3 flex flex-wrap items-center justify-between gap-3">
                            <span class="flex items-center gap-2 text-sm text-slate-600 font-medium">
                                <i class="fa-regular fa-file-pdf text-blue-600 flex-shrink-0"></i>
                                {{ $en ? 'Download Company Profile' : 'Download Profil Perusahaan' }}
                            </span>
                            <button type="button" onclick="openDownloadModal()"
                                class="inline-flex items-center whitespace-nowrap px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition-colors cursor-pointer">
                                {{ $en ? 'Download Profile' : 'Unduh Profil' }} <i class="fa-solid fa-download ml-2"></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-[#eef2fb] rounded-xl p-7 border border-slate-200">
                        <div class="flex items-center gap-3 mb-4">
                            <i class="fa-solid fa-quote-left text-2xl text-blue-600"></i>
                            <div>
                                <h3 class="font-extrabold text-slate-900">
                                    {{ $tr($Media, 'SubJudul') ?? ($en ? 'Message from the Board of Directors' : 'Pesan Dewan Direksi') }}
                                </h3>
                                <p class="mono-label text-[9px] text-slate-500 uppercase tracking-widest">
                                    {{ $quoteSubtitle }}</p>
                            </div>
                        </div>
                        @if ($tr($Media, 'Deskripsi'))
                            <div class="text-sm text-slate-600 leading-relaxed italic mb-5">{!! $tr($Media, 'Deskripsi') !!}</div>
                        @endif
                        <p class="text-sm font-bold text-slate-900 leading-relaxed">{{ $quoteAuthor }}</p>
                        <p class="text-xs text-slate-500 leading-relaxed mt-1">{{ $quoteCompany }}</p>
                    </div>
                </div>

                <div>
                    <p class="mono-label text-[10px] font-bold text-blue-600 uppercase mb-3">
                        {{ $tr($Riwayat, 'SubJudul') ?? ($en ? 'Precision & Track Record' : 'Presisi dan Rekam Jejak') }}
                    </p>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 mb-4">
                        {{ $tr($Riwayat, 'Judul') ?? ($en ? 'Company Brief History' : 'Sejarah Singkat Perusahaan') }}
                    </h2>
                    @if ($tr($Riwayat, 'Deskripsi'))
                        <div class="text-sm text-slate-600 leading-relaxed mb-8">{!! $tr($Riwayat, 'Deskripsi') !!}</div>
                    @endif

                    @if (count($timeline) > 0)
                        <div class="mt-2">
                            @foreach ($timeline as $item)
                                <div class="timeline-item">
                                    <p class="text-sm font-extrabold text-blue-600 mb-1">
                                        {{ $item['year'] }}
                                        <span class="timeline-title-font ml-1">{{ $item['title'] }}</span>
                                    </p>
                                    @if (!empty($item['desc']))
                                        <div class="text-xs text-slate-500 leading-relaxed">{!! $item['desc'] !!}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-slate-500 italic">
                            {{ $en ? 'No history data available.' : 'Belum ada data riwayat.' }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- 4. CORE VALUES -->
    <section id="nilai" class="py-20 bg-[#eef2fb] scroll-mt-24">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <p class="mono-label text-[10px] font-bold text-blue-600 uppercase mb-3">
                    {{ $tr($Value, 'SubJudul') ?? ($en ? 'Working Guidance Matrix' : 'Matriks Panduan Kerja') }}
                </p>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">
                    {{ $tr($Value, 'Judul') ?? ($en ? 'Company Core Values' : 'Nilai–Nilai Utama Perusahaan') }}
                </h2>
                @if ($tr($Value, 'Deskripsi'))
                    <div class="text-slate-600 leading-relaxed">{!! $tr($Value, 'Deskripsi') !!}</div>
                @endif
            </div>

            @if ($valueDetails->count())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($valueDetails as $i => $detail)
                        <div
                            class="bg-white rounded-xl border border-slate-200 p-7 shadow-sm hover:shadow-lg hover:border-blue-200 transition-all">
                            <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center mb-5">
                                @if ($isFaIcon($detail->Gambar))
                                    <i class="{{ $detail->Gambar }} text-xl text-blue-600"></i>
                                @elseif (!empty($detail->Gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($detail->Gambar))
                                    <img src="{{ asset('storage/' . $detail->Gambar) }}" alt=""
                                        class="w-6 h-6 object-contain">
                                @else
                                    <i class="{{ $valueIcons[$i % count($valueIcons)] }} text-xl text-blue-600"></i>
                                @endif
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-900 mb-3">{{ $tr($detail, 'Judul') }}</h3>
                            <div class="text-sm text-slate-600 leading-relaxed">{!! $tr($detail, 'Deskripsi') !!}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 5. CSR -->
    <section id="csr" class="py-20 bg-white scroll-mt-24">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div class="max-w-2xl">
                    <p class="mono-label text-[10px] font-bold text-blue-600 uppercase mb-3">
                        {{ $tr($TanggungJawab, 'SubJudul') ?? ($en ? 'Sustainable Impact' : 'Dampak Berkelanjutan') }}
                    </p>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">
                        {{ $tr($TanggungJawab, 'Judul') ?? ($en ? 'Corporate Social Responsibility' : 'Tanggung Jawab Sosial Perusahaan') }}
                    </h2>
                    @if ($tr($TanggungJawab, 'Deskripsi'))
                        <div class="text-slate-600 leading-relaxed">{!! $tr($TanggungJawab, 'Deskripsi') !!}</div>
                    @endif
                </div>
                @php
                    $csrNewsUrl = !empty($csrCategory)
                        ? \App\Services\LocalizedUrlService::route('frontend.news') . ($en ? '?category=' : '?kategori=') . urlencode($csrCategory->getDisplayName($locale))
                        : \App\Services\LocalizedUrlService::route('frontend.news');
                @endphp
                <a href="{{ $csrNewsUrl }}"
                    class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-full transition-colors whitespace-nowrap shadow-md">
                    {{ $en ? 'View More CSR' : 'Lihat CSR Lainnya' }} <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            @if (isset($csrPosts) && $csrPosts->count())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($csrPosts as $post)
                        @php
                            $postTrans = $post->translate($locale);
                            $postTitle = $postTrans?->Judul ?: $post->Judul;
                            $postSummary = $postTrans?->Ringkasan ?: \Illuminate\Support\Str::limit(strip_tags($postTrans?->Konten ?: $post->Konten), 150);
                        @endphp
                        <div
                            class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col lg:flex-row shadow-sm hover:shadow-lg hover:border-blue-200 transition-all group">
                            <div class="lg:w-44 h-44 lg:h-auto flex-shrink-0 overflow-hidden">
                                @if (!empty($post->PathThumbnail) && \Illuminate\Support\Facades\Storage::disk('public')->exists($post->PathThumbnail))
                                    <img src="{{ asset('storage/' . $post->PathThumbnail) }}"
                                        alt="{{ $postTitle }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full bg-slate-100 flex items-center justify-center">
                                        <i class="fa-solid fa-image text-3xl text-slate-300"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6 flex flex-col">
                                <h3 class="font-extrabold text-slate-900 mb-2">{{ $postTitle }}</h3>
                                <div class="text-xs text-slate-500 leading-relaxed flex-grow">{{ $postSummary }}</div>
                                <a href="{{ \App\Services\LocalizedUrlService::route('frontend.detail', ['slug' => $post->Slug]) }}"
                                    class="mono-label inline-flex items-center text-[10px] font-bold text-blue-600 uppercase tracking-widest mt-4 hover:text-blue-700">
                                    {{ __('Read More') }} <i class="fa-solid fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif ($csrDetails->count())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($csrDetails as $detail)
                        <div
                            class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col lg:flex-row shadow-sm hover:shadow-lg hover:border-blue-200 transition-all group">
                            <div class="lg:w-44 h-44 lg:h-auto flex-shrink-0 overflow-hidden">
                                @if (!empty($detail->Gambar) && !$isFaIcon($detail->Gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($detail->Gambar))
                                    <img src="{{ asset('storage/' . $detail->Gambar) }}"
                                        alt="{{ $tr($detail, 'Judul') }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full bg-slate-100 flex items-center justify-center">
                                        <i class="fa-solid fa-image text-3xl text-slate-300"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6 flex flex-col">
                                <h3 class="font-extrabold text-slate-900 mb-2">{{ $tr($detail, 'Judul') }}</h3>
                                <div class="text-xs text-slate-500 leading-relaxed flex-grow">{!! $tr($detail, 'Deskripsi') !!}</div>
                                <a href="{{ $csrNewsUrl }}"
                                    class="mono-label inline-flex items-center text-[10px] font-bold text-blue-600 uppercase tracking-widest mt-4 hover:text-blue-700">
                                    {{ __('Read More') }} <i class="fa-solid fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 6. AWARDS & CERTIFICATIONS -->
    <section id="sertifikasi" class="py-20 bg-[#eef2fb] scroll-mt-24">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span
                    class="inline-block mono-label text-[10px] font-bold text-blue-600 bg-blue-50 border border-blue-100 px-4 py-1.5 rounded-full uppercase mb-4">
                    <i class="fa-solid fa-shield-halved mr-1"></i>
                    {{ $tr($Award, 'SubJudul') ?? ($en ? 'Integrated Global Authority & Compliance' : 'Otoritas & Kepatuhan Global Terintegrasi') }}
                </span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">
                    {{ $tr($Award, 'Judul') ?? ($en ? 'High-Security Standard Awards & Certifications' : 'Penghargaan & Sertifikasi Berstandar Keamanan Tinggi') }}
                </h2>
                @if ($tr($Award, 'Deskripsi'))
                    <div class="text-slate-600 leading-relaxed [&_p]:!px-0 [&_p]:!mx-0">{!! $tr($Award, 'Deskripsi') !!}</div>
                @endif
            </div>

            @if ($awardsFirst->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
                    @foreach ($awardsFirst as $cert)
                        <div
                            class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:shadow-lg hover:border-blue-200 transition-all flex flex-col">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                @if (!empty($cert->Gambar) && !$isFaIcon($cert->Gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($cert->Gambar))
                                    <img src="{{ asset('storage/' . $cert->Gambar) }}" alt="{{ $tr($cert, 'Judul') }}"
                                        class="h-8 object-contain">
                                @else
                                    <span
                                        class="text-lg font-extrabold text-slate-900">{{ Str::limit($tr($cert, 'Judul'), 12) }}</span>
                                @endif
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 mb-2">{{ $tr($cert, 'Judul') }}</h3>
                            <div class="text-xs text-slate-500 leading-relaxed flex-grow">{!! $tr($cert, 'Deskripsi') !!}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($isoDetails->count() || $tr($Iso, 'Judul'))
                <div class="bg-[#0F2854] rounded-xl p-6 md:p-8 mb-8 relative overflow-hidden shadow-md">
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-cyan-400 rounded-full mix-blend-multiply filter blur-3xl opacity-10">
                    </div>
                    <div class="relative z-10">
                        <div class="flex items-start gap-4 mb-6">
                            <div
                                class="w-10 h-10 rounded-lg bg-white/10 border border-white/10 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-certificate text-cyan-400"></i>
                            </div>
                            <div>
                                <h3 class="text-white font-extrabold">
                                    {{ $tr($Iso, 'Judul') ?? ($en ? 'ISO Certification Suite (Complete ISO Range)' : 'ISO Certification Suite (Rangkaian ISO Lengkap)') }}
                                </h3>
                                <p class="mono-label text-[9px] text-slate-300 uppercase tracking-widest mt-1">
                                    {{ $tr($Iso, 'SubJudul') ?? ($en ? 'Accredited by INTERGRAF, TÜV NORD, Assurance Quality Certification, and QFS' : 'Terakreditasi oleh INTERGRAF, TÜV NORD, Assurance Quality Certification, dan QFS') }}
                                </p>
                            </div>
                        </div>

                        @if ($isoDetails->count())
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach ($isoDetails as $iso)
                                    <div
                                        class="bg-white/5 border border-white/10 rounded-lg p-4 hover:border-cyan-400/40 hover:bg-white/10 transition-colors">
                                        <p class="flex items-center gap-2 text-xs font-bold text-white mb-1">
                                            <i class="fa-solid fa-circle-check text-cyan-400"></i>
                                            {{ $tr($iso, 'Judul') }}
                                        </p>
                                        <div class="text-[11px] text-slate-300 leading-snug pl-6">{!! $tr($iso, 'Deskripsi') !!}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($tr($Iso, 'Deskripsi'))
                            <div
                                class="mt-6 pt-4 border-t border-white/10 flex flex-col md:flex-row justify-between gap-2">
                                <span
                                    class="mono-label text-[9px] text-slate-300 uppercase">{!! strip_tags($tr($Iso, 'Deskripsi')) !!}</span>
                                <span
                                    class="mono-label text-[9px] font-bold text-cyan-300 uppercase">{{ $en ? 'Full Integrated Compliance' : 'Kepatuhan Terintegrasi Penuh' }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if ($awardsRest->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($awardsRest as $cert)
                        <div
                            class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm hover:shadow-lg hover:border-blue-200 transition-all flex flex-col">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                @if (!empty($cert->Gambar) && !$isFaIcon($cert->Gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($cert->Gambar))
                                    <img src="{{ asset('storage/' . $cert->Gambar) }}" alt="{{ $tr($cert, 'Judul') }}"
                                        class="h-8 object-contain">
                                @else
                                    <span
                                        class="text-lg font-extrabold text-slate-900">{{ Str::limit($tr($cert, 'Judul'), 12) }}</span>
                                @endif
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 mb-2">{{ $tr($cert, 'Judul') }}</h3>
                            <div class="text-xs text-slate-500 leading-relaxed flex-grow">{!! $tr($cert, 'Deskripsi') !!}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 7. CTA -->
    <section class="py-16 bg-[#f3f4f8]">
        <div class="container mx-auto px-6">
            <div
                class="bg-[#f8faff] rounded-2xl p-8 md:p-14 border border-slate-200/90 shadow-sm relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-10">
                <div class="relative z-10 max-w-2xl">
                    <span
                        class="inline-flex items-center gap-1.5 mono-label text-[10px] font-bold text-brand-700 bg-brand-50 border border-brand-200/80 px-3 py-1.5 rounded uppercase tracking-wider mb-5">
                        <i class="fa-solid fa-lock text-xs"></i>
                        {{ $tr($Cta, 'SubJudul') ?? ($en ? 'Sovereign Government & Enterprise Service Desk' : 'Meja Layanan Pemerintah Berdaulat & Enterprise') }}
                    </span>
                    <h2 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-[#111827] leading-tight mb-4">
                        {{ $tr($Cta, 'Judul') ?? ($en ? __('Solusi Kredensial & Dokumen Pengaman Terpadu se-Asia Tenggara') : 'Solusi Kredensial & Dokumen Pengaman Terpadu se-Asia Tenggara') }}
                    </h2>
                    @if ($tr($Cta, 'Deskripsi'))
                        <div class="text-slate-600 text-sm leading-relaxed mb-8 max-w-xl">{!! $tr($Cta, 'Deskripsi') !!}</div>
                    @endif
                    <div class="flex flex-col sm:flex-row gap-3.5">
                        @forelse ($ctaDetails as $i => $btn)
                            <a href="{{ $tr($btn, 'Deskripsi') ?: \App\Services\LocalizedUrlService::route('frontend.contact.index') }}"
                                class="inline-flex items-center justify-center px-6 py-3 {{ $i === 0 ? 'bg-[#1b2537] hover:bg-[#111827] text-white shadow-sm' : 'bg-white hover:bg-slate-50 border border-slate-300 text-slate-800' }} text-xs font-bold rounded-full transition-colors">
                                {{ $tr($btn, 'Judul') }}
                                @if ($isFaIcon($btn->Gambar))
                                    <i class="{{ $btn->Gambar }} ml-2 text-sm"></i>
                                @elseif (!empty($btn->Gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($btn->Gambar))
                                    <img src="{{ asset('storage/' . $btn->Gambar) }}" alt=""
                                        class="ml-2 w-4 h-4 object-contain {{ $i === 0 ? 'brightness-0 invert' : '' }}">
                                @elseif ($i === 0)
                                    <i class="fa-brands fa-whatsapp ml-2 text-sm"></i>
                                @else
                                    <i class="fa-regular fa-file-lines ml-2 text-slate-500"></i>
                                @endif
                            </a>
                        @empty
                            <a href="{{ \App\Services\LocalizedUrlService::route('frontend.contact.index') }}"
                                class="inline-flex items-center justify-center px-6 py-3 bg-[#1b2537] hover:bg-[#111827] text-white text-xs font-bold rounded-full transition-colors shadow-sm">
                                {{ $en ? 'Start Consultation' : 'Mulai Konsultasi' }}
                                <i class="fa-brands fa-whatsapp ml-2 text-sm"></i>
                            </a>
                            <a href="#sertifikasi"
                                class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 text-xs font-bold rounded-full transition-colors">
                                {{ $en ? 'Review Compliance & Certification Documents' : 'Tinjau Dokumen Kepatuhan & Sertifikasi' }}
                                <i class="fa-regular fa-file-lines ml-2 text-slate-500"></i>
                            </a>
                        @endforelse
                    </div>
                </div>

                {{-- Gambar Icon Shield Lock PNG --}}
                <div
                    class="relative z-10 flex-shrink-0 flex items-center justify-center w-36 h-36 sm:w-44 sm:h-44 lg:w-64 lg:h-64">
                    <img src="{{ asset('assets/dist/icon/icon-cta.png') }}" alt="Security Credential"
                        class="w-full h-full object-contain drop-shadow-sm select-none pointer-events-none">
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Collect Data Visitor untuk Download Company Profile -->
    <div id="modalDownloadProfile" style="display: none;"
        class="fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm opacity-0 transition-opacity duration-300 ease-out">
        <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full overflow-hidden border border-slate-200/80 transform transition-all duration-300 ease-out opacity-0 translate-y-3 scale-[0.98]"
            id="modalDownloadContent">
            <!-- Modal Header: clean & professional -->
            <div class="px-7 py-5 bg-white border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/60 flex items-center justify-center text-slate-700">
                        <i class="fa-regular fa-file-pdf text-lg text-blue-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-base leading-snug">
                            {{ $en ? 'Download Company Profile' : 'Unduh Profil Perusahaan' }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $en ? 'Please fill in your details to get the document' : 'Lengkapi data Anda untuk mengunduh dokumen' }}
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeDownloadModal()"
                    class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="formDownloadProfile" class="p-7 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        {{ $en ? 'Full Name' : 'Nama Lengkap' }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nama" id="dlNama" required
                        class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all"
                        placeholder="{{ $en ? 'e.g. John Doe' : 'contoh: Budi Santoso' }}">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        {{ $en ? 'Work Email' : 'Email Kantor / Pribadi' }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email" id="dlEmail" required
                        class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all"
                        placeholder="{{ $en ? 'e.g. name@company.com' : 'contoh: nama@perusahaan.com' }}">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            {{ $en ? 'Company / Institution' : 'Perusahaan / Instansi' }}
                        </label>
                        <input type="text" name="perusahaan" id="dlPerusahaan"
                            class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all"
                            placeholder="{{ $en ? 'e.g. Acme Corp' : 'contoh: PT Maju Jaya' }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            {{ $en ? 'Phone / WhatsApp' : 'No. HP / WhatsApp' }}
                        </label>
                        <input type="tel" name="no_hp" id="dlNoHp"
                            class="w-full px-3.5 py-2.5 bg-slate-50/70 border border-slate-200 rounded-lg text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all"
                            placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div id="dlErrorMessage"
                    class="hidden p-3 rounded-lg bg-rose-50 border border-rose-200 text-xs text-rose-600"></div>

                <div class="pt-2">
                    <button type="submit" id="btnSubmitDownload"
                        class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 active:bg-slate-950 text-white font-semibold text-sm rounded-lg transition-colors flex items-center justify-center gap-2 shadow-sm">
                        <span>{{ $en ? 'Submit & Download File' : 'Kirim & Unduh Dokumen' }}</span>
                        <i class="fa-solid fa-download text-xs"></i>
                    </button>
                </div>
                <p class="text-[11px] text-slate-400 text-center">
                    {{ $en ? 'Your information is kept confidential and only used for internal records.' : 'Informasi Anda dijaga kerahasiaannya dan hanya digunakan untuk keperluan internal.' }}
                </p>
            </form>
        </div>
    </div>

@endsection
@push('styles')
    <style>
        #profil,
        #nilai,
        #csr,
        #sertifikasi {
            scroll-margin-top: 150px;
        }
    </style>
@endpush
@push('scripts')
    <script>
        window.openDownloadModal = function() {
            const modal = document.getElementById('modalDownloadProfile');
            const content = document.getElementById('modalDownloadContent');
            if (!modal) return;

            modal.style.display = 'flex';
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                if (content) {
                    content.classList.remove('opacity-0', 'translate-y-3', 'scale-[0.98]');
                    content.classList.add('opacity-100', 'translate-y-0', 'scale-100');
                }
            });
            document.body.style.overflow = 'hidden';
        };

        window.closeDownloadModal = function() {
            const modal = document.getElementById('modalDownloadProfile');
            const content = document.getElementById('modalDownloadContent');
            if (!modal) return;

            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            if (content) {
                content.classList.remove('opacity-100', 'translate-y-0', 'scale-100');
                content.classList.add('opacity-0', 'translate-y-3', 'scale-[0.98]');
            }

            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }, 300);
        };

        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('[data-tab-link]');
            const sections = Array.from(tabs)
                .map(t => document.getElementById(t.dataset.target))
                .filter(Boolean);

            const ACTIVE = ['bg-[#21a5f2]', 'text-white', 'shadow-md', 'shadow-[#21a5f2]/30'];
            const INACTIVE = ['text-slate-700', 'hover:text-[#21a5f2]', 'hover:bg-[#21a5f2]/10'];

            function setActive(tab) {
                tabs.forEach(function(b) {
                    ACTIVE.forEach(c => b.classList.remove(c));
                    INACTIVE.forEach(c => b.classList.add(c));
                });
                INACTIVE.forEach(c => tab.classList.remove(c));
                ACTIVE.forEach(c => tab.classList.add(c));
            }

            // Klik → aktifkan tab
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    setActive(tab);
                });
            });

            // Scroll-spy: tab aktif mengikuti section yang dilihat
            function onScroll() {
                if (!sections.length) return;
                const pos = window.scrollY + 160;
                let current = sections[0];

                sections.forEach(function(sec) {
                    if (sec.offsetTop <= pos) current = sec;
                });

                if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 100) {
                    current = sections[sections.length - 1];
                }

                const activeTab = document.querySelector('[data-tab-link][data-target="' + current.id + '"]');
                if (activeTab && !activeTab.classList.contains('bg-brand-500')) {
                    setActive(activeTab);
                }
            }

            window.addEventListener('scroll', onScroll, {
                passive: true
            });
            onScroll();

            // Submit listener form download profile
            const form = document.getElementById('formDownloadProfile');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const btn = document.getElementById('btnSubmitDownload');
                    const errBox = document.getElementById('dlErrorMessage');
                    const originalHtml = btn.innerHTML;

                    btn.disabled = true;
                    btn.innerHTML = '<span>{{ __('Processing...') }}</span> <i class="fa-solid fa-spinner fa-spin"></i>';
                    errBox.classList.add('hidden');

                    const formData = new FormData(form);

                    fetch("{{ \App\Services\LocalizedUrlService::route('frontend.about-us.download-profile', [], $locale) }}", {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            btn.disabled = false;
                            btn.innerHTML = originalHtml;

                            if (data.success) {
                                closeDownloadModal();
                                form.reset();

                                if (data.download_url) {
                                    const link = document.createElement('a');
                                    link.href = data.download_url;
                                    link.download = 'Company Profile Jasuindo Tiga Perkasa.pdf';
                                    if (!data.download_url.startsWith(window.location.origin)) {
                                        link.target = '_blank';
                                    }
                                    document.body.appendChild(link);
                                    link.click();
                                    document.body.removeChild(link);
                                } else {
                                    alert(
                                        "{{ $en ? 'Thank you! The company profile file is currently being updated by our team.' : 'Terima kasih! File profil perusahaan sedang dalam proses pembaruan oleh tim kami.' }}"
                                    );
                                }
                            } else {
                                errBox.textContent = data.message || 'Terjadi kesalahan.';
                                errBox.classList.remove('hidden');
                            }
                        })
                        .catch(err => {
                            btn.disabled = false;
                            btn.innerHTML = originalHtml;
                            errBox.textContent = 'Terjadi kesalahan jaringan. Silakan coba kembali.';
                            errBox.classList.remove('hidden');
                        });
                });
            }
        });
    </script>
@endpush
