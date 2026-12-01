@extends('layouts.app')

@section('content')
    @push('styles')
        <!-- summernote -->
        <link rel="stylesheet" href="{{ asset('') }}assets/plugins/summernote/summernote-bs4.css">
    @endpush

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Halaman Custom</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('custom-pages.index') }}">Halaman Custom</a></li>
                        <li class="breadcrumb-item active">Tambah</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <form action="{{ route('custom-pages.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="fa fa-file-alt text-primary mr-2"></i><strong>Konten
                                    Halaman</strong></h5>
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-tabs mb-4" id="langTabs" role="tablist">
                                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-id">🇮🇩 Bahasa
                                        Indonesia <span class="text-danger">*</span></a></li>
                                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-en">🇬🇧 English</a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="tab-id">
                                    <div class="form-group">
                                        <label><strong>Judul Halaman</strong> <span class="text-danger">*</span></label>
                                        {{-- ✅ TAMBAH id="JudulId" untuk SEO Preview --}}
                                        <input type="text" name="translations[id][Judul]" id="JudulId"
                                            class="form-control form-control-lg" value="{{ old('translations.id.Judul') }}"
                                            required placeholder="Masukkan judul halaman">
                                    </div>
                                    <div class="form-group">
                                        <label><strong>Deskripsi Singkat</strong></label>
                                        <textarea name="translations[id][DeskripsiSingkat]" id="DeskripsiSingkatId" class="form-control" rows="3"
                                            placeholder="Tulis deskripsi singkat halaman">{{ old('translations.id.DeskripsiSingkat') }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label><strong>Konten Lengkap</strong> <span class="text-danger">*</span></label>
                                        <textarea name="translations[id][Konten]" id="summernoteId" class="form-control"
                                            placeholder="Tulis konten lengkap di sini ...">{{ old('translations.id.Konten') }}</textarea>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab-en">
                                    <div class="form-group">
                                        <label><strong>Page Title</strong></label>
                                        <input type="text" name="translations[en][Judul]"
                                            class="form-control form-control-lg" value="{{ old('translations.en.Judul') }}"
                                            placeholder="Enter page title">
                                    </div>
                                    <div class="form-group">
                                        <label><strong>Short Description</strong></label>
                                        <textarea name="translations[en][DeskripsiSingkat]" class="form-control" rows="3"
                                            placeholder="Write a short description">{{ old('translations.en.DeskripsiSingkat') }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label><strong>Full Content</strong></label>
                                        <textarea name="translations[en][Konten]" id="summernoteEn" class="form-control"
                                            placeholder="Write full content here ...">{{ old('translations.en.Konten') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Parent Halaman (Hirarki)</strong></label>
                                        <select name="ParentId" class="form-control select2">
                                            <option value="">-- Halaman Utama (Root) --</option>
                                            @foreach ($parentPages as $parent)
                                                <option value="{{ $parent->id }}"
                                                    {{ old('ParentId') == $parent->id ? 'selected' : '' }}>
                                                    {{ $parent->translate('id')->Judul }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Hanya menampilkan halaman custom utama dari menu Kelola Halaman. Untuk menaruh halaman di bawah menu navigasi lain (Beranda, Tentang Kami, Solusi, dll.), atur melalui <strong>Menu &amp; Navigasi</strong>.</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Urutan</strong></label>
                                        <input type="number" name="Urutan" class="form-control"
                                            value="{{ old('Urutan', 0) }}" min="0"
                                            placeholder="Masukkan urutan tampilan (default 0)">
                                        <small class="text-muted">Urutan tampil (0 = paling atas)</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Slug</strong></label>
                                <input type="text" name="Slug" id="Slug" class="form-control"
                                    placeholder="otomatis-terbentuk-jika-dikosongkan" value="{{ old('Slug') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="fa fa-image text-warning mr-2"></i><strong>Gambar Cover</strong>
                            </h5>
                        </div>
                        <div class="card-body">
                            <input type="file" name="Thumbnail" class="form-control" accept="image/*" id="Thumbnail"
                                placeholder="Pilih file gambar">
                            <div id="previewThumbnail" class="mt-3" style="display:none;">
                                <img src="" class="img-thumbnail"
                                    style="width:100%; height:auto; object-fit:cover;">
                            </div>
                        </div>
                    </div>

                    {{-- ✅ PERUBAHAN 1: DEFAULT DRAFT --}}
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i
                                    class="fa fa-paper-plane text-primary mr-2"></i><strong>Publikasi</strong></h5>
                        </div>
                        <div class="card-body">
                            <select name="IsPublished" class="form-control">
                                <option value="0" {{ old('IsPublished', '0') == '0' ? 'selected' : '' }}>📝 Draft</option>
                                <option value="1" {{ old('IsPublished') == '1' ? 'selected' : '' }}>✅ Publikasikan</option>
                            </select>
                            <small class="text-muted d-block mt-2">
                                <i class="fa fa-info-circle mr-1"></i>Default: <strong>Draft</strong>. Ubah ke
                                "Publikasikan" hanya jika halaman sudah siap tayang.
                            </small>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="fa fa-search text-warning mr-2"></i><strong>SEO
                                    (Indonesia)</strong></h5>
                        </div>
                        <div class="card-body">

                            {{-- ✅ PERUBAHAN 2: PREVIEW GOOGLE REAL-TIME --}}
                            <div class="mb-3"
                                style="background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:12px;">
                                <small class="text-muted d-block mb-2"><i class="fa fa-eye mr-1"></i>Preview Google
                                    (Real-time):</small>
                                <div style="font-family: 'Plus Jakarta Sans', sans-serif;">
                                    {{-- Baris Favicon + Domain --}}
                                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                                        <span
                                            style="width:20px; height:20px; border-radius:50%; background:#f1f3f4; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                                            <i class="fa fa-globe" style="font-size:10px; color:#5f6368;"></i>
                                        </span>
                                        <span style="color:#202124; font-size:12px; line-height:16px;">
                                            {{ parse_url(url('/'), PHP_URL_HOST) }}
                                        </span>
                                    </div>
                                    {{-- Judul Biru --}}
                                    <div id="seoPreviewTitle"
                                        style="color:#1a0dab; font-size:18px; line-height:22px; margin-bottom:2px; word-break:break-word;">
                                        Judul Halaman</div>
                                    {{-- URL Hijau --}}
                                    <div id="seoPreviewUrl"
                                        style="color:#006621; font-size:13px; margin-bottom:3px; word-break:break-all;">
                                        {{ url('/page') }}/slug-halaman</div>
                                    {{-- Deskripsi Abu-abu --}}
                                    <div id="seoPreviewDesc" style="color:#545454; font-size:13px; line-height:1.45;">
                                        Deskripsi halaman akan muncul di sini...</div>
                                </div>
                            </div>

                            <ul class="nav nav-tabs justify-content-end mb-3" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#seo-id" role="tab">ID</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#seo-en" role="tab">EN</a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="seo-id" role="tabpanel">
                                    <div class="form-group">
                                        <label><strong>SEO Title (ID)</strong> <span class="float-right text-muted"
                                                id="counterTitle">0/70</span></label>
                                        <input type="text" name="translations[id][SEOTitle]" id="inputSEOTitle"
                                            class="form-control" maxlength="70" value="{{ old('translations.id.SEOTitle') }}"
                                            placeholder="Kosongkan untuk pakai Judul">
                                    </div>
                                    <div class="form-group">
                                        <label><strong>Meta Description (ID)</strong> <span class="float-right text-muted"
                                                id="counterDesc">0/160</span></label>
                                        <textarea name="translations[id][SEODescription]" id="inputSEODesc" class="form-control" rows="3"
                                            maxlength="160" placeholder="Deskripsi untuk hasil pencarian Google">{{ old('translations.id.SEODescription') }}</textarea>
                                    </div>
                                    <div class="form-group mb-0">
                                        <label><strong>SEO Keywords (ID)</strong></label>
                                        <input type="text" name="translations[id][SEOKeywords]" class="form-control"
                                            value="{{ old('translations.id.SEOKeywords') }}"
                                            placeholder="Contoh: keyword1, keyword2, ...">
                                        <small class="text-muted">Pisahkan dengan koma.</small>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="seo-en" role="tabpanel">
                                    <div class="form-group">
                                        <label><strong>SEO Title (EN)</strong></label>
                                        <input type="text" name="translations[en][SEOTitle]"
                                            class="form-control" maxlength="70" value="{{ old('translations.en.SEOTitle') }}"
                                            placeholder="Leave blank to use English Title">
                                    </div>
                                    <div class="form-group">
                                        <label><strong>Meta Description (EN)</strong></label>
                                        <textarea name="translations[en][SEODescription]" class="form-control" rows="3"
                                            maxlength="160" placeholder="Meta description for Google search">{{ old('translations.en.SEODescription') }}</textarea>
                                    </div>
                                    <div class="form-group mb-0">
                                        <label><strong>SEO Keywords (EN)</strong></label>
                                        <input type="text" name="translations[en][SEOKeywords]" class="form-control"
                                            value="{{ old('translations.en.SEOKeywords') }}"
                                            placeholder="Example: keyword1, keyword2, ...">
                                        <small class="text-muted">Separate with commas.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 d-flex justify-content-end">
                        <a href="{{ route('custom-pages.index') }}" class="btn btn-secondary mr-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/plugins/summernote/summernote-bs4.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%'
            });

            $('#summernoteId').summernote({
                height: 350,
                placeholder: 'Tulis konten di sini...'
            });
            $('#summernoteEn').summernote({
                height: 350,
                placeholder: 'Write content here...'
            });

            $('#Thumbnail').on('change', function(e) {
                if (this.files && this.files[0]) {
                    let reader = new FileReader();
                    reader.onload = function(ev) {
                        $('#previewThumbnail img').attr('src', ev.target.result);
                        $('#previewThumbnail').show();
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });

            // ==========================================================
            // SEO PREVIEW REAL-TIME (KHUSUS BAHASA INDONESIA)
            // ==========================================================
            var baseUrlPage = '{{ url('/page') }}';

            function updateSEOPreview() {
                // 1. Judul: pakai SEO Title, fallback ke Judul Indonesia
                var judul = $('#JudulId').val() || 'Judul Halaman';
                var seoTitle = $('#inputSEOTitle').val() || judul;

                // 2. Deskripsi: pakai Meta Description, fallback ke Deskripsi Singkat Indonesia
                var seoDesc = $('#inputSEODesc').val() ||
                    $('#DeskripsiSingkatId').val() ||
                    'Deskripsi halaman akan muncul di sini...';

                // 3. URL: pakai Slug (auto-generated dari judul Indonesia)
                var slug = $('#Slug').val() || 'slug-halaman';

                $('#seoPreviewTitle').text(seoTitle);
                $('#seoPreviewUrl').text(baseUrlPage + '/' + slug);
                $('#seoPreviewDesc').text(seoDesc);
            }

            function updateCounters() {
                $('#counterTitle').text($('#inputSEOTitle').val().length + '/70');
                $('#counterDesc').text($('#inputSEODesc').val().length + '/160');
            }

            // Bind semua field Indonesia yang mempengaruhi preview
            $('#JudulId, #DeskripsiSingkatId, #inputSEOTitle, #inputSEODesc, #Slug').on('input', function() {
                updateSEOPreview();
                updateCounters();
            });

            // Panggil sekali saat halaman dimuat
            updateSEOPreview();
            updateCounters();

            // ==========================================================
            // AUTO-GENERATE SLUG DARI JUDUL INDONESIA
            // ==========================================================
            $('input[name="translations[id][Judul]"]').on('input', function() {
                if (!$('#Slug').val()) {
                    let slug = $(this).val().toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-')
                        .replace(/-+/g, '-');
                    $('#Slug').val(slug);
                }
                // Update preview URL setelah slug di-generate otomatis
                updateSEOPreview();
            });
        });
    </script>
@endpush
