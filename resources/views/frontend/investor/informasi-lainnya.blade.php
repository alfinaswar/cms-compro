@extends('frontend.index')

@php
    $cLocale = app()->getLocale();
    $siteName = $websiteSettings->NamaPerusahaan ?? 'PT Jasuindo Tiga Perkasa Tbk';
    $othTitle = ($cLocale === 'en' ? 'Other Investor Information & Disclosures' : 'Informasi Lainnya & Keterbukaan Investor') . ' - ' . $siteName;
    $othDesc = $cLocale === 'en'
        ? 'Public disclosures, general meeting of shareholders (GMS/RUPS) announcements, and investor document requests.'
        : 'Keterbukaan informasi publik, pengumuman RUPS, dan formulir permintaan dokumen investor PT Jasuindo Tiga Perkasa Tbk.';
@endphp

@section('title', $othTitle)
@section('meta_description', $othDesc)

@push('styles')
    <style>
        .sticky-sidebar {
            position: sticky;
            top: 160px;
            max-height: calc(100vh - 180px);
            overflow-y: auto;
        }

        .sticky-sidebar::-webkit-scrollbar,
        .custom-sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sticky-sidebar::-webkit-scrollbar-track,
        .custom-sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .sticky-sidebar::-webkit-scrollbar-thumb,
        .custom-sidebar-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .sticky-sidebar::-webkit-scrollbar-thumb:hover,
        .custom-sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .sidebar-link.active {
            background-color: #f0f7ff;
            color: #0099ff;
            font-weight: 600;
            border-left: 3px solid #0099ff;
        }

        /* Offset scroll agar teks tidak tertutup sticky header */
        section[id], div[id].scroll-target {
            scroll-margin-top: 180px !important;
        }
    </style>
@endpush

@section('content-frontend')
    @include('frontend.investor.partials.hero-tabs')

    <!-- ========================================== -->
    <!-- MAIN CONTENT SECTION -->
    <!-- ========================================== -->
    <section class="py-10 bg-[#f8fafc] min-h-screen">
        <div class="container mx-auto max-w-[1420px] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- ========================================== -->
                <!-- LEFT SIDEBAR -->
                <!-- ========================================== -->
                <div class="lg:col-span-3">
                    <div class="sticky top-[160px] space-y-5 max-h-[calc(100vh-180px)] overflow-y-auto custom-sidebar-scroll pr-1">
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
                            <div class="flex items-center gap-2.5 pb-3.5 mb-2 border-b border-slate-100">
                                <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#0099ff] flex items-center justify-center text-sm">
                                    <i class="fa-solid fa-list-ul"></i>
                                </div>
                                <h3 class="font-bold text-slate-800 text-sm tracking-tight">
                                    {{ __('investor.on_this_page') }}
                                </h3>
                            </div>

                            <nav class="space-y-1.5" id="sidebar-nav">
                                <a href="#lembaga-penunjang"
                                    class="sidebar-link active group flex items-center justify-between px-3.5 py-2.5 text-xs md:text-sm text-[#45464D] rounded-xl transition-all duration-200 hover:bg-blue-50 hover:text-[#0099ff] hover:translate-x-1.5 aria-[current=true]:bg-blue-50 aria-[current=true]:text-[#0099ff] aria-[current=true]:translate-x-1.5 aria-[current=true]:font-semibold"
                                    aria-current="true">
                                    <span class="flex items-center gap-2.5">
                                        <i class="fa-solid fa-building-columns w-4 text-center text-slate-400 group-hover:text-[#0099ff] [.active_&]:text-[#0099ff]"></i>
                                        {{ __('investor.other_nav_capital_market') }}
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-300 group-hover:text-[#0099ff] group-hover:translate-x-0.5 [.active_&]:text-[#0099ff] transition-transform"></i>
                                </a>

                                <a href="#keterbukaan-informasi"
                                    class="sidebar-link group flex items-center justify-between px-3.5 py-2.5 text-xs md:text-sm text-[#45464D] rounded-xl transition-all duration-200 hover:bg-blue-50 hover:text-[#0099ff] hover:translate-x-1.5 aria-[current=true]:bg-blue-50 aria-[current=true]:text-[#0099ff] aria-[current=true]:translate-x-1.5 aria-[current=true]:font-semibold">
                                    <span class="flex items-center gap-2.5">
                                        <i class="fa-solid fa-bullhorn w-4 text-center text-[#45464D] group-hover:text-[#0099ff] [.active_&]:text-[#0099ff]"></i>
                                        {{ __('investor.other_nav_disclosure') }}
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-300 group-hover:text-[#0099ff] group-hover:translate-x-0.5 [.active_&]:text-[#0099ff] transition-transform"></i>
                                </a>

                                <a href="{{ \App\Services\LocalizedUrlService::route('frontend.contact.index') }}"
                                    class="sidebar-link group flex items-center justify-between px-3.5 py-2.5 text-xs md:text-sm text-[#45464D] rounded-xl transition-all duration-200 hover:bg-blue-50 hover:text-[#0099ff] hover:translate-x-1.5">
                                    <span class="flex items-center gap-2.5">
                                        <i class="fa-solid fa-headset w-4 text-center text-[#45464D] group-hover:text-[#0099ff]"></i>
                                        {{ __('investor.other_nav_ir') }}
                                    </span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-slate-300 group-hover:text-[#0099ff] transition-transform"></i>
                                </a>
                            </nav>

                            <div class="mt-4 pt-3.5 border-t border-slate-100 bg-sky-50/70 rounded-xl p-3.5 text-xs text-sky-950 border border-sky-100">
                                <div class="flex items-center gap-2 font-bold mb-1 text-sky-800">
                                    <i class="fa-solid fa-file-circle-check text-sky-600"></i>
                                    {{ __('investor.mandatory_title') }}
                                </div>
                                <p class="text-[11px] text-sky-700 leading-relaxed">
                                    {!! __('investor.mandatory_desc') !!}
                                </p>
                            </div>

                            <div class="mt-3.5 bg-[#0b1c30] text-white rounded-xl p-4 shadow-sm">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                    {{ __('investor.commitment_label') }}
                                </span>
                                <div class="flex items-baseline gap-2 mb-1">
                                    <span class="text-3xl font-extrabold text-white">100%</span>
                                    <span class="text-xs font-medium text-emerald-400">{{ __('investor.commitment_stat') }}</span>
                                </div>
                                <p class="text-[11px] text-slate-300 leading-relaxed">
                                    {{ __('investor.commitment_desc') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- RIGHT CONTENT AREA -->
                <!-- ========================================== -->
                <div class="lg:col-span-9 space-y-12">

                    <!-- ------------------------------------------ -->
                    <!-- SECTION 01: LEMBAGA PENUNJANG PASAR MODAL -->
                    <!-- ------------------------------------------ -->
                    <section id="lembaga-penunjang" class="scroll-mt-40">
                        <div class="mb-4">
                            <span
                                class="text-[10px] font-bold tracking-wider uppercase text-[#0051d5] bg-blue-50 px-2.5 py-1 rounded-full border border-blue-100">
                                {{ __('investor.other_s1_badge') }}
                            </span>
                            <!-- FONT DIUBAH: Menghapus font-serif dan inline style agar seragam dengan Plus Jakarta Sans -->
                            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mt-2">
                                {{ __('investor.other_s1_title') }}
                            </h2>
                            <p class="text-xs md:text-sm text-slate-500 mt-1 max-w-2xl">
                                {{ __('investor.other_s1_desc') }}
                            </p>
                        </div>

                        @php
                            $isEnOther = app()->getLocale() === 'en';
                        @endphp
                        <div class="space-y-4">
                            @foreach ($lembagaList as $lembaga)
                                @php
                                    $dispAfiliasi = $isEnOther ? ($lembaga->AfiliasiEn ?: $lembaga->Afiliasi) : $lembaga->Afiliasi;
                                    $dispKantorPusat = $isEnOther ? ($lembaga->KantorPusatEn ?: $lembaga->KantorPusat) : $lembaga->KantorPusat;
                                    $dispCabang = $isEnOther ? ($lembaga->CabangEn ?: $lembaga->Cabang) : $lembaga->Cabang;
                                @endphp
                                <div
                                    class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 hover:border-[#0099ff] transition-all">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-3">
                                        <div class="flex items-start gap-3.5">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-blue-50 text-[#0051d5] flex items-center justify-center flex-shrink-0 text-base">
                                                <i
                                                    class="fa-solid {{ $lembaga->Kategori === 'Biro Administrasi Efek (BAE)' ? 'fa-building-columns' : 'fa-calculator' }}"></i>
                                            </div>
                                            <div>
                                                <span
                                                    class="text-[10px] font-bold uppercase tracking-wider text-[#0051d5] block mb-0.5">
                                                    {{ $lembaga->Kategori === 'Biro Administrasi Efek (BAE)' ? __('investor.other_cat_bae') : __('investor.other_cat_auditor') }}
                                                </span>
                                                <h3 class="font-bold text-slate-900 text-base leading-snug">
                                                    {{ $lembaga->NamaInstitusi }}</h3>
                                                @if ($dispAfiliasi)
                                                    <p class="text-xs text-slate-500 mt-0.5">{{ $dispAfiliasi }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        @if ($lembaga->Website)
                                            <a href="{{ $lembaga->Website }}" target="_blank"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200 transition-colors self-start whitespace-nowrap">
                                                <span>{{ parse_url($lembaga->Website, PHP_URL_HOST) ?? $lembaga->Website }}</span>
                                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                            </a>
                                        @endif
                                    </div>

                                    <div
                                        class="grid grid-cols-1 {{ $dispCabang ? 'md:grid-cols-2' : '' }} gap-4 text-base text-slate-600">
                                        @if ($dispKantorPusat)
                                            <div class="bg-slate-50/70 p-4 sm:p-5 rounded-xl border border-slate-100">
                                                <span class="font-bold text-slate-900 block mb-2 text-base">
                                                    {{ rtrim($lembaga->Kategori === 'Biro Administrasi Efek (BAE)' ? __('investor.other_address_operational') : __('investor.other_address_hq'), ':') }}:
                                                </span>
                                                <p class="whitespace-pre-line leading-relaxed text-slate-600 text-base">
                                                    {{ $dispKantorPusat }}</p>
                                            </div>
                                        @endif

                                        @if ($dispCabang)
                                            <div class="bg-slate-50/70 p-4 sm:p-5 rounded-xl border border-slate-100">
                                                <span
                                                    class="font-bold text-slate-900 block mb-2 text-base">{{ rtrim(__('investor.other_address_branch'), ':') }}:</span>
                                                <p class="whitespace-pre-line leading-relaxed text-slate-600 text-base">
                                                    {{ $dispCabang }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- ------------------------------------------ -->
                    <!-- SECTION 02: KETERBUKAAN INFORMASI -->
                    <!-- ------------------------------------------ -->
                    <section id="keterbukaan-informasi" class="scroll-mt-40">
                        @php
                            $itemsToDisplay = isset($allKeterbukaanList) && $allKeterbukaanList->isNotEmpty() ? $allKeterbukaanList : $keterbukaanList;
                        @endphp
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                            <div>
                                <span
                                    class="text-[10px] font-bold tracking-wider uppercase text-[#0051d5] bg-blue-50 px-2.5 py-1 rounded-full border border-blue-100">
                                    {{ __('investor.other_s2_badge') }}
                                </span>
                                <!-- FONT DIUBAH: Menghapus font-serif dan inline style -->
                                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mt-2">
                                    {{ __('investor.other_s2_title') }}
                                </h2>
                                <p class="text-xs md:text-sm text-slate-500 mt-1">{{ __('investor.other_s2_desc') }}</p>
                            </div>
                            <span
                                class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl self-start whitespace-nowrap">
                                <i class="fa-solid fa-box-archive mr-1.5 text-slate-400"></i>
                                <span id="keterbukaan-count-num">{{ $itemsToDisplay->count() }}</span> {{ __('investor.other_s2_doc_count') }}
                            </span>
                        </div>

                        <!-- FILTER & LIVE SEARCH KETERBUKAAN INFORMASI (TANPA RELOAD) -->
                        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 mb-6" id="form-keterbukaan-search-box">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                <div class="sm:col-span-5 relative">
                                    <i
                                        class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                    <input type="text" id="search-keterbukaan" value="{{ request('q') }}"
                                        placeholder="{{ __('investor.other_s2_search_placeholder') }}"
                                        class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:border-[#0099ff] outline-none transition-all">
                                </div>

                                <div class="sm:col-span-3">
                                    <div class="relative">
                                        <select id="filter-tahun-keterbukaan"
                                            class="w-full pl-3.5 pr-8 py-2 bg-[#EEF4FF] hover:bg-[#e1edff] border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 outline-none focus:border-[#0099ff] focus:ring-1 focus:ring-[#0099ff] appearance-none cursor-pointer transition-colors">
                                            <option value="all">{{ __('investor.other_s2_all_years') }}</option>
                                            @foreach ($tahunList as $th)
                                                <option value="{{ $th }}"
                                                    {{ request('tahun') == $th ? 'selected' : '' }}>
                                                    {{ __('investor.other_s2_year_prefix') }} {{ $th }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500">
                                            <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:col-span-4 flex gap-2">
                                    <div class="relative w-full">
                                        <select id="filter-kategori-keterbukaan"
                                            class="w-full pl-3.5 pr-8 py-2 bg-[#EEF4FF] hover:bg-[#e1edff] border border-slate-300 rounded-xl text-xs font-semibold text-slate-800 outline-none focus:border-[#0099ff] focus:ring-1 focus:ring-[#0099ff] appearance-none cursor-pointer transition-colors">
                                            <option value="all">{{ __('investor.other_s2_all_categories') }}</option>
                                            @foreach ($kategoriList as $kat)
                                                <option value="{{ $kat }}"
                                                    {{ request('kategori') == $kat ? 'selected' : '' }}>{{ __($kat) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500">
                                            <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                        </div>
                                    </div>
                                    <button type="button" id="btn-reset-keterbukaan" title="Reset Filter"
                                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors shrink-0">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3 mb-6" id="keterbukaan-cards-container">
                            @forelse($itemsToDisplay as $item)
                                @php
                                    $itemTahun = $item->TanggalPublikasi ? $item->TanggalPublikasi->format('Y') : '';
                                    $dispJudul = $isEnOther ? ($item->JudulEn ?: $item->Judul) : $item->Judul;
                                    $dispDeskripsi = $isEnOther ? ($item->DeskripsiEn ?: $item->Deskripsi) : $item->Deskripsi;
                                    $downloadUrl = $isEnOther
                                        ? route('frontend.investor.keterbukaan.download.en', ['locale' => 'en', 'id' => $item->id])
                                        : route('frontend.investor.keterbukaan.download', ['locale' => 'id', 'id' => $item->id]);
                                    $badgeColor = 'bg-blue-50 text-[#0051d5] border-blue-200';
                                    if ($item->Kategori === 'Buyback Saham') {
                                        $badgeColor = 'bg-indigo-50 text-indigo-700 border-indigo-200';
                                    } elseif ($item->Kategori === 'Dividen') {
                                        $badgeColor = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                    } elseif ($item->Kategori === 'Aksi Korporasi') {
                                        $badgeColor = 'bg-purple-50 text-purple-700 border-purple-200';
                                    } elseif ($item->Kategori === 'Buletin Investor') {
                                        $badgeColor = 'bg-sky-50 text-sky-700 border-sky-200';
                                    }
                                @endphp

                                <div
                                    class="keterbukaan-card bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:border-[#0099ff] hover:shadow-md transition-all"
                                    data-judul="{{ strtolower($dispJudul) }}"
                                    data-kategori="{{ $item->Kategori }}"
                                    data-tahun="{{ $itemTahun }}"
                                    data-deskripsi="{{ strtolower($dispDeskripsi ?? '') }}">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                        <div class="flex items-start gap-3.5">
                                            <div
                                                class="w-9 h-9 rounded-lg bg-blue-50 text-[#0051d5] flex items-center justify-center flex-shrink-0 text-xs">
                                                <i class="fa-regular fa-file-pdf"></i>
                                            </div>
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                                    <span
                                                        class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded border {{ $badgeColor }}">
                                                        {{ __($item->Kategori) }}
                                                    </span>
                                                    <span class="text-[11px] text-slate-400 font-medium">
                                                        {{ $item->TanggalPublikasi ? $item->TanggalPublikasi->isoFormat('D MMMM YYYY') : '-' }}
                                                    </span>
                                                    @if ($item->FileSize)
                                                        <span class="text-[10px] text-slate-400">&bull; PDF
                                                            ({{ $item->FileSize }})
                                                        </span>
                                                    @endif
                                                </div>
                                                <h3 class="font-bold text-slate-900 text-sm md:text-base leading-snug">
                                                    {{ $dispJudul }}</h3>
                                                @if ($dispDeskripsi)
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed line-clamp-2">
                                                        {{ $dispDeskripsi }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        @if ($item->PathFile)
                                            <a href="{{ $downloadUrl }}"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-50 hover:bg-[#0099ff] text-slate-700 hover:text-white font-semibold text-xs border border-slate-200 transition-colors self-end sm:self-center whitespace-nowrap shadow-sm">
                                                <i class="fa-solid fa-download text-xs"></i>
                                                {{ __('investor.other_s2_download') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div
                                    class="p-8 text-center bg-white rounded-2xl border border-slate-200 text-slate-500 text-xs">
                                    {{ __('investor.other_s2_empty') }}
                                </div>
                            @endforelse

                            <div id="keterbukaan-empty-state" style="display: none;"
                                class="p-8 text-center bg-white rounded-2xl border border-slate-200 text-slate-500 text-xs">
                                {{ __('investor.other_s2_empty') }}
                            </div>
                        </div>

                        <div id="keterbukaan-pagination" class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2" style="display: none;">
                            <p id="keterbukaan-page-info" class="text-xs text-slate-500"></p>
                            <div id="keterbukaan-page-buttons" class="flex items-center gap-1.5 flex-wrap"></div>
                        </div>
                    </section>

                    <!-- ------------------------------------------ -->
                    <!-- SECTION 03: HUBUNGI HUBUNGAN INVESTOR -->
                    <!-- ------------------------------------------ -->
                    <section id="hubungi-investor" class="scroll-mt-40">
                        <div class="mb-4">
                            <span
                                class="text-[10px] font-bold tracking-wider uppercase text-[#0051d5] bg-blue-50 px-2.5 py-1 rounded-full border border-blue-100">
                                {{ __('investor.other_s3_badge') }}
                            </span>
                            <h2 class="text-2xl md:text-3xl font-bold text-slate-900 mt-2">
                                {{ __('investor.other_s3_title') }}
                            </h2>
                            <p class="text-xs md:text-sm text-slate-500 mt-1">{{ __('investor.other_s3_desc') }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-50 text-[#0051d5] flex items-center justify-center text-base mb-3">
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                    {{ __('investor.other_s3_email_label') }}
                                </span>
                                <a href="mailto:{{ $kantor?->HubunganInvestorEmail ?? $kantor?->Email ?? 'corporate@jasuindo.com' }}"
                                    class="text-sm md:text-base font-bold text-[#0051d5] hover:underline block mb-2">
                                    {{ $kantor?->HubunganInvestorEmail ?? $kantor?->Email ?? 'corporate@jasuindo.com' }}
                                </a>
                                <p class="text-xs text-slate-500 leading-relaxed">{{ __('investor.other_s3_email_desc') }}
                                </p>
                            </div>

                            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                                <div
                                    class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-base mb-3">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                    {{ __('investor.other_s3_phone_label') }}
                                </span>
                                <span class="text-sm md:text-base font-bold text-slate-900 block mb-2">
                                    {{ $kantor?->NomorTelepon ?? '+62 31 891 0619' }}
                                </span>
                                <p class="text-xs text-slate-500 leading-relaxed">{{ __('investor.other_s3_phone_desc') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="{{ \App\Services\LocalizedUrlService::route('frontend.contact.index') }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0051d5] hover:bg-[#003ea8] text-white font-bold text-xs transition-colors shadow-sm">
                                <i class="fa-solid fa-paper-plane text-xs"></i> {{ __('Contact Us') }}
                            </a>
                        </div>

                        {{-- SEMENTARA DI-COMMENT SESUAI PERMINTAAN
                        <div
                            class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">{{ __('investor.other_s3_physical_title') }}
                                </h4>
                                <p class="text-xs text-slate-500 mt-0.5">{{ __('investor.other_s3_physical_desc') }}</p>
                                @if (!empty($kantor?->AlamatLengkap))
                                    <div class="mt-2 text-xs text-slate-700">
                                        <i class="fa-solid fa-location-dot mr-1 text-[13px] text-[#0051d5]"></i>
                                        {{ $kantor->AlamatLengkap }}
                                    </div>
                                @endif
                            </div>
                            <button type="button" id="btn-open-permintaan"
                                class="px-5 py-2.5 rounded-xl bg-[#0b1c30] hover:bg-slate-800 text-white font-bold text-xs transition-colors shadow-sm whitespace-nowrap self-stretch sm:self-auto text-center">
                                <i class="fa-solid fa-paper-plane mr-1.5"></i> {{ __('investor.other_s3_physical_btn') }}
                            </button>
                        </div>
                        --}}
                    </section>


                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- MODAL: PERMINTAAN SALINAN FISIK DOKUMEN -->
    <!-- ========================================== -->
    <div id="modal-permintaan"
        class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
        <div
            class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto relative">
            <button type="button" id="close-permintaan-modal"
                class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="mb-4 pb-3 border-b border-slate-100">
                <span
                    class="text-[10px] font-bold uppercase tracking-wider text-[#0051d5] bg-blue-50 px-2 py-0.5 rounded border border-blue-100">
                    {{ __('investor.modal_service_label') }}
                </span>
                <h3 class="text-xl font-bold text-slate-900 mt-1">{{ __('investor.modal_title') }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ __('investor.modal_desc') }}</p>
            </div>

            <form id="form-permintaan-dokumen" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('investor.modal_name') }} *</label>
                    <input type="text" name="Nama" required placeholder="{{ __('investor.modal_name_ph') }}"
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-[#0099ff]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('investor.modal_email') }} *</label>
                        <input type="email" name="Email" required placeholder="nama@email.com"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-[#0099ff]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">{{ __('investor.modal_phone') }} *</label>
                        <input type="text" name="Telepon" required placeholder="+62 812..."
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-[#0099ff]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('investor.modal_institution') }}</label>
                    <input type="text" name="Institusi" placeholder="{{ __('investor.modal_institution_ph') }}"
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-[#0099ff]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('investor.modal_doc_type') }} *</label>
                    <select name="JenisDokumen" required
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-[#0099ff]">
                        <option value="Laporan Tahunan (Annual Report) Terbaru">{{ __('investor.modal_doc_type_ar') }}
                        </option>
                        <option value="Laporan Keberlanjutan (Sustainability Report)">
                            {{ __('investor.modal_doc_type_sr') }}</option>
                        <option value="Prospektus Ringkas Korporasi">{{ __('investor.modal_doc_type_prospectus') }}
                        </option>
                        <option value="Profil Perusahaan (Company Profile Book)">
                            {{ __('investor.modal_doc_type_profile') }}</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('investor.modal_address') }} *</label>
                    <textarea name="AlamatPengiriman" rows="3" required placeholder="{{ __('investor.modal_address_ph') }}"
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-[#0099ff]"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">{{ __('investor.modal_notes') }}</label>
                    <input type="text" name="Catatan" placeholder="{{ __('investor.modal_notes_ph') }}"
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:border-[#0099ff]">
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" id="cancel-permintaan-btn"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-xs">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" id="submit-permintaan-btn"
                        class="px-5 py-2 bg-[#0099ff] hover:bg-blue-600 text-white font-bold rounded-xl text-xs shadow-sm">
                        {{ __('investor.modal_submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Modal Logic
                const modal = document.getElementById('modal-permintaan');
                const btnOpen = document.getElementById('btn-open-permintaan');
                const closeBtns = [document.getElementById('close-permintaan-modal'), document.getElementById(
                    'cancel-permintaan-btn')];

                if (btnOpen) {
                    btnOpen.addEventListener('click', () => modal.classList.remove('hidden'));
                }
                closeBtns.forEach(b => {
                    if (b) b.addEventListener('click', () => modal.classList.add('hidden'));
                });

                // Form Submit Logic
                const form = document.getElementById('form-permintaan-dokumen');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const formData = new FormData(this);
                        const submitBtn = document.getElementById('submit-permintaan-btn');

                        submitBtn.disabled = true;
                        submitBtn.innerText = '{{ __('investor.modal_sending') }}';

                        fetch("{{ \App\Services\LocalizedUrlService::route('frontend.investor.permintaan-dokumen.store') }}", {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                alert(data.message);
                                form.reset();
                                modal.classList.add('hidden');
                                submitBtn.disabled = false;
                                submitBtn.innerText = '{{ __('investor.modal_submit') }}';
                            })
                            .catch(err => {
                                alert('{{ __('investor.modal_error') }}');
                                submitBtn.disabled = false;
                                submitBtn.innerText = '{{ __('investor.modal_submit') }}';
                            });
                    });
                }

                // LIVE SEARCH + PAGINATION KETERBUKAAN INFORMASI (TANPA LOAD / RELOAD)
                const searchKeterbukaan = document.getElementById('search-keterbukaan');
                const tahunKeterbukaan = document.getElementById('filter-tahun-keterbukaan');
                const kategoriKeterbukaan = document.getElementById('filter-kategori-keterbukaan');
                const resetBtnKeterbukaan = document.getElementById('btn-reset-keterbukaan');
                const keterbukaanCards = Array.from(document.querySelectorAll('.keterbukaan-card'));
                const countNum = document.getElementById('keterbukaan-count-num');
                const emptyState = document.getElementById('keterbukaan-empty-state');
                const paginationWrap = document.getElementById('keterbukaan-pagination');
                const pageInfo = document.getElementById('keterbukaan-page-info');
                const pageButtons = document.getElementById('keterbukaan-page-buttons');
                const isEnLocale = @json(app()->getLocale() === 'en');
                const perPage = 6;
                let currentPage = 1;
                let matchedCards = keterbukaanCards;

                function renderKeterbukaanPage() {
                    const total = matchedCards.length;
                    const totalPages = Math.max(1, Math.ceil(total / perPage));
                    if (currentPage > totalPages) currentPage = totalPages;

                    const start = (currentPage - 1) * perPage;
                    const end = start + perPage;

                    keterbukaanCards.forEach(card => { card.style.display = 'none'; });
                    matchedCards.slice(start, end).forEach(card => { card.style.display = ''; });

                    if (countNum) countNum.textContent = total;
                    if (emptyState) emptyState.style.display = total === 0 ? 'block' : 'none';

                    if (!paginationWrap || !pageButtons || !pageInfo) return;
                    if (total <= perPage) {
                        paginationWrap.style.display = 'none';
                        return;
                    }

                    paginationWrap.style.display = 'flex';
                    const from = start + 1;
                    const to = Math.min(end, total);
                    pageInfo.textContent = isEnLocale
                        ? `Showing ${from}-${to} of ${total} documents`
                        : `Menampilkan ${from}-${to} dari ${total} dokumen`;

                    pageButtons.innerHTML = '';
                    const makeBtn = (label, page, disabled, active) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.innerHTML = label;
                        btn.disabled = disabled;
                        btn.className = active
                            ? 'px-3 py-1.5 rounded-lg text-xs font-bold bg-[#0051d5] text-white shadow-sm'
                            : 'px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors';
                        if (!disabled && !active) {
                            btn.addEventListener('click', () => {
                                currentPage = page;
                                renderKeterbukaanPage();
                                document.getElementById('keterbukaan-informasi')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            });
                        }
                        return btn;
                    };

                    pageButtons.appendChild(makeBtn('<i class="fa-solid fa-chevron-left text-[10px]"></i>', currentPage - 1, currentPage === 1, false));
                    for (let p = 1; p <= totalPages; p++) {
                        pageButtons.appendChild(makeBtn(String(p), p, false, p === currentPage));
                    }
                    pageButtons.appendChild(makeBtn('<i class="fa-solid fa-chevron-right text-[10px]"></i>', currentPage + 1, currentPage === totalPages, false));
                }

                function filterKeterbukaanList() {
                    const query = searchKeterbukaan ? searchKeterbukaan.value.toLowerCase().trim() : '';
                    const selectedTahun = tahunKeterbukaan ? tahunKeterbukaan.value : 'all';
                    const selectedKategori = kategoriKeterbukaan ? kategoriKeterbukaan.value : 'all';

                    matchedCards = keterbukaanCards.filter(card => {
                        const judul = card.getAttribute('data-judul') || '';
                        const deskripsi = card.getAttribute('data-deskripsi') || '';
                        const kategori = card.getAttribute('data-kategori') || '';
                        const tahun = card.getAttribute('data-tahun') || '';

                        const matchesQuery = !query || judul.includes(query) || deskripsi.includes(query);
                        const matchesTahun = selectedTahun === 'all' || tahun === selectedTahun;
                        const matchesKategori = selectedKategori === 'all' || kategori === selectedKategori;
                        return matchesQuery && matchesTahun && matchesKategori;
                    });

                    currentPage = 1;
                    renderKeterbukaanPage();
                }

                if (searchKeterbukaan) {
                    searchKeterbukaan.addEventListener('input', filterKeterbukaanList);
                }
                if (tahunKeterbukaan) {
                    tahunKeterbukaan.addEventListener('change', filterKeterbukaanList);
                }
                if (kategoriKeterbukaan) {
                    kategoriKeterbukaan.addEventListener('change', filterKeterbukaanList);
                }
                if (resetBtnKeterbukaan) {
                    resetBtnKeterbukaan.addEventListener('click', function() {
                        if (searchKeterbukaan) searchKeterbukaan.value = '';
                        if (tahunKeterbukaan) tahunKeterbukaan.value = 'all';
                        if (kategoriKeterbukaan) kategoriKeterbukaan.value = 'all';
                        filterKeterbukaanList();
                    });
                }

                // Initial filter & pagination render on load
                filterKeterbukaanList();

                // SCROLLSPY & ACTIVE LINK
                const sidebarLinks = document.querySelectorAll('#sidebar-nav .sidebar-link');
                const sections = Array.from(sidebarLinks)
                    .map(link => {
                        const href = link.getAttribute('href');
                        return href && href.startsWith('#') ? document.querySelector(href) : null;
                    })
                    .filter(Boolean);

                function setActiveLink(activeLink) {
                    if (!activeLink) return;
                    sidebarLinks.forEach(link => {
                        link.classList.remove('active');
                        link.removeAttribute('aria-current');
                    });
                    activeLink.classList.add('active');
                    activeLink.setAttribute('aria-current', 'true');
                }

                let isClickScrolling = false;
                let scrollTimer = null;

                sidebarLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        isClickScrolling = true;
                        setActiveLink(this);
                        clearTimeout(scrollTimer);
                        scrollTimer = setTimeout(() => { isClickScrolling = false; }, 700);
                    });
                });

                function updateActiveOnScroll() {
                    if (isClickScrolling || sections.length === 0) return;

                    const offset = 210;
                    let currentSection = sections[0];

                    sections.forEach(section => {
                        if (section.getBoundingClientRect().top <= offset) {
                            currentSection = section;
                        }
                    });

                    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 20) {
                        currentSection = sections[sections.length - 1];
                    }

                    const currentId = currentSection.getAttribute('id');
                    const matchedLink = Array.from(sidebarLinks).find(
                        link => link.getAttribute('href') === `#${currentId}`
                    );
                    if (matchedLink) setActiveLink(matchedLink);
                }

                window.addEventListener('scroll', updateActiveOnScroll, { passive: true });
                updateActiveOnScroll();
            });
        </script>
    @endpush
@endsection
