@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>SEO Halaman</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">SEO Halaman</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.75rem;">
                <div>
                    <i class="fas fa-info-circle mr-1"></i>
                    Kosongkan field untuk menggunakan Meta Title / Description default bawaan halaman.
                    Rekomendasi: Title maks. <strong>60</strong> karakter, Description maks. <strong>160</strong> karakter.
                </div>
                <a href="{{ route('halaman-solusi.index') }}" class="btn btn-sm btn-light border text-dark font-weight-bold">
                    <i class="fas fa-layer-group mr-1"></i> Atur SEO Solusi &amp; Sub-Solusi
                </a>
            </div>

            <form action="{{ route('page-seo.update') }}" method="POST">
                @csrf
                @method('PUT')

                @foreach ($pages as $page)
                    <div class="card card-outline card-primary shadow-sm mb-3">
                        <div class="card-header bg-white py-2 d-flex align-items-center justify-content-between">
                            <h3 class="card-title font-weight-bold mb-0">
                                <span class="badge badge-secondary mr-2">{{ $page->route_group }}</span>
                                {{ $page->label }}
                            </h3>
                            <small class="text-muted"><code>{{ $page->page_key }}</code></small>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="font-weight-bold text-primary mb-2">Bahasa Indonesia (ID)</h6>
                                    <div class="form-group">
                                        <label class="small mb-1 d-flex justify-content-between">
                                            <span>Meta Title (ID)</span>
                                            <span class="text-muted seo-counter" data-target="title_id_{{ $page->id }}">0/60</span>
                                        </label>
                                        <input type="text"
                                            id="title_id_{{ $page->id }}"
                                            name="pages[{{ $page->id }}][meta_title_id]"
                                            class="form-control form-control-sm seo-input"
                                            maxlength="160"
                                            data-rec="60"
                                            value="{{ old("pages.{$page->id}.meta_title_id", $page->meta_title_id) }}"
                                            placeholder="Kosongkan untuk default">
                                    </div>
                                    <div class="form-group mb-md-0">
                                        <label class="small mb-1 d-flex justify-content-between">
                                            <span>Meta Description (ID)</span>
                                            <span class="text-muted seo-counter" data-target="desc_id_{{ $page->id }}">0/160</span>
                                        </label>
                                        <textarea
                                            id="desc_id_{{ $page->id }}"
                                            name="pages[{{ $page->id }}][meta_description_id]"
                                            class="form-control form-control-sm seo-input"
                                            rows="2"
                                            maxlength="320"
                                            data-rec="160"
                                            placeholder="Kosongkan untuk default">{{ old("pages.{$page->id}.meta_description_id", $page->meta_description_id) }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="font-weight-bold text-info mb-2">English (EN)</h6>
                                    <div class="form-group">
                                        <label class="small mb-1 d-flex justify-content-between">
                                            <span>Meta Title (EN)</span>
                                            <span class="text-muted seo-counter" data-target="title_en_{{ $page->id }}">0/60</span>
                                        </label>
                                        <input type="text"
                                            id="title_en_{{ $page->id }}"
                                            name="pages[{{ $page->id }}][meta_title_en]"
                                            class="form-control form-control-sm seo-input"
                                            maxlength="160"
                                            data-rec="60"
                                            value="{{ old("pages.{$page->id}.meta_title_en", $page->meta_title_en) }}"
                                            placeholder="Leave blank for default">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label class="small mb-1 d-flex justify-content-between">
                                            <span>Meta Description (EN)</span>
                                            <span class="text-muted seo-counter" data-target="desc_en_{{ $page->id }}">0/160</span>
                                        </label>
                                        <textarea
                                            id="desc_en_{{ $page->id }}"
                                            name="pages[{{ $page->id }}][meta_description_en]"
                                            class="form-control form-control-sm seo-input"
                                            rows="2"
                                            maxlength="320"
                                            data-rec="160"
                                            placeholder="Leave blank for default">{{ old("pages.{$page->id}.meta_description_en", $page->meta_description_en) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @can('pengaturan-website.edit')
                    <div class="text-right mb-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save mr-1"></i> Simpan Semua Perubahan
                        </button>
                    </div>
                @endcan
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    @if (Session::get('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ Session::get('success') }}',
                iconColor: '#4BCC1F',
                confirmButtonColor: '#4BCC1F'
            });
        </script>
    @endif
    <script>
        $(function () {
            function refreshCounter($el) {
                var id = $el.attr('id');
                var rec = parseInt($el.data('rec'), 10) || 160;
                var len = ($el.val() || '').length;
                var $counter = $('.seo-counter[data-target="' + id + '"]');
                $counter.text(len + '/' + rec).toggleClass('text-danger font-weight-bold', len > rec);
            }
            $('.seo-input').each(function () { refreshCounter($(this)); })
                .on('input', function () { refreshCounter($(this)); });
        });
    </script>
@endpush
