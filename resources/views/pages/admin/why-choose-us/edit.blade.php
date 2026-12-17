@extends('layouts.app')

@section('content')
    @push('styles')
        <style>
            .invalid-feedback { animation: fadeIn .3s ease-in-out; }
            @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
        </style>
    @endpush

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Edit Why Choose Us</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('why-choose-us.index') }}">Why Choose Us</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-10">
                <form action="{{ route('why-choose-us.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h3 class="card-title mb-0"><i class="fa fa-edit text-primary mr-2"></i><strong>Edit Keunggulan</strong></h3>
                        </div>
                        <div class="card-body">

                            {{-- TIPE KARTU --}}
                            <div class="form-group">
                                <label for="Tipe"><strong>Tipe Kartu</strong> <span class="text-danger">*</span></label>
                                <select name="Tipe" id="Tipe" class="form-control @error('Tipe') is-invalid @enderror" required>
                                    <option value="keunggulan" {{ old('Tipe', $item->Tipe ?? 'keunggulan') === 'keunggulan' ? 'selected' : '' }}>Keunggulan (4 Kartu Atas)</option>
                                    <option value="kapabilitas" {{ old('Tipe', $item->Tipe) === 'kapabilitas' ? 'selected' : '' }}>Kapabilitas (Kartu Besar Bawah)</option>
                                </select>
                                @error('Tipe') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>

                            {{-- ICON FONTAWESOME --}}
                            <div class="form-group">
                                <label for="Icon"><strong>Icon (FontAwesome)</strong></label>
                                @include('partials.icon-picker', [
                                    'id' => 'Icon',
                                    'name' => 'Icon',
                                    'value' => old('Icon', $item->Icon),
                                    'placeholder' => 'fa-solid fa-shield-halved',
                                    'invalid' => $errors->has('Icon'),
                                ])
                                @error('Icon') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                <small class="text-muted">Pilih icon FontAwesome atau ketik class icon (contoh: <code>fa-solid fa-shield-halved</code>).</small>
                            </div>

                            <hr class="my-4">

                            {{-- TABS BAHASA UNTUK JUDUL & DESKRIPSI --}}
                            <ul class="nav nav-tabs mb-4" id="langTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="tab-id-tab" data-toggle="tab" href="#tab-id" role="tab">
                                        🇮🇩 Bahasa Indonesia <span class="text-danger">*</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-en-tab" data-toggle="tab" href="#tab-en" role="tab">
                                        🇬🇧 English
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content" id="langTabsContent">
                                <!-- TAB INDONESIA -->
                                <div class="tab-pane fade show active" id="tab-id" role="tabpanel">
                                    <div class="form-group">
                                        <label><strong>Judul</strong> <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-heading"></i></span>
                                            </div>
                                            <input type="text" name="translations[id][Judul]"
                                                class="form-control @error('translations.id.Judul') is-invalid @enderror"
                                                value="{{ old('translations.id.Judul', $item->translate('id')->Judul) }}"
                                                required placeholder="Masukkan judul keunggulan">
                                        </div>
                                        @error('translations.id.Judul') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <label><strong>Deskripsi</strong> <span class="text-danger">*</span></label>
                                        <textarea name="translations[id][Deskripsi]" rows="4"
                                            class="form-control @error('translations.id.Deskripsi') is-invalid @enderror"
                                            required placeholder="Masukkan deskripsi keunggulan">{{ old('translations.id.Deskripsi', $item->translate('id')->Deskripsi) }}</textarea>
                                        @error('translations.id.Deskripsi') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group kapabilitas-only" style="{{ old('Tipe', $item->Tipe) === 'kapabilitas' ? '' : 'display:none;' }}">
                                        <label><strong>Teks Footer (ID - Opsional)</strong></label>
                                        <input type="text" name="translations[id][FooterText]"
                                            class="form-control @error('translations.id.FooterText') is-invalid @enderror"
                                            value="{{ old('translations.id.FooterText', $item->translate('id')->FooterText) }}"
                                            placeholder="Contoh: Agile & Customer-Centric Production Scheduling">
                                        @error('translations.id.FooterText') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <!-- TAB ENGLISH -->
                                <div class="tab-pane fade" id="tab-en" role="tabpanel">
                                    <div class="form-group">
                                        <label><strong>Title</strong></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fa fa-heading"></i></span>
                                            </div>
                                            <input type="text" name="translations[en][Judul]"
                                                class="form-control @error('translations.en.Judul') is-invalid @enderror"
                                                value="{{ old('translations.en.Judul', $item->translate('en')->Judul) }}"
                                                placeholder="Enter advantage title">
                                        </div>
                                        @error('translations.en.Judul') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <label><strong>Description</strong></label>
                                        <textarea name="translations[en][Deskripsi]" rows="4"
                                            class="form-control @error('translations.en.Deskripsi') is-invalid @enderror"
                                            placeholder="Enter advantage description">{{ old('translations.en.Deskripsi', $item->translate('en')->Deskripsi) }}</textarea>
                                        @error('translations.en.Deskripsi') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group kapabilitas-only" style="{{ old('Tipe', $item->Tipe) === 'kapabilitas' ? '' : 'display:none;' }}">
                                        <label><strong>Footer Text (EN - Optional)</strong></label>
                                        <input type="text" name="translations[en][FooterText]"
                                            class="form-control @error('translations.en.FooterText') is-invalid @enderror"
                                            value="{{ old('translations.en.FooterText', $item->translate('en')->FooterText) }}"
                                            placeholder="Example: Agile & Customer-Centric Production Scheduling">
                                        @error('translations.en.FooterText') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row kapabilitas-only" style="{{ old('Tipe', $item->Tipe) === 'kapabilitas' ? '' : 'display:none;' }}">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="FootIcon"><strong>Icon Footer (Opsional)</strong></label>
                                        @include('partials.icon-picker', [
                                            'id' => 'FootIcon',
                                            'name' => 'FootIcon',
                                            'value' => old('FootIcon', $item->FootIcon ?: 'fa-solid fa-bolt'),
                                            'placeholder' => 'fa-solid fa-bolt',
                                            'invalid' => $errors->has('FootIcon'),
                                        ])
                                        @error('FootIcon') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="FootColor"><strong>Warna Teks & Icon Footer</strong></label>
                                        <select name="FootColor" id="FootColor" class="form-control">
                                            <option value="text-brand-600" {{ old('FootColor', $item->FootColor ?: 'text-brand-600') === 'text-brand-600' ? 'selected' : '' }}>Biru (Brand)</option>
                                            <option value="text-amber-500" {{ old('FootColor', $item->FootColor) === 'text-amber-500' ? 'selected' : '' }}>Kuning (Amber)</option>
                                            <option value="text-emerald-600" {{ old('FootColor', $item->FootColor) === 'text-emerald-600' ? 'selected' : '' }}>Hijau (Emerald)</option>
                                            <option value="text-slate-600" {{ old('FootColor', $item->FootColor) === 'text-slate-600' ? 'selected' : '' }}>Abu-abu (Slate)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- DATA UMUM (TIDAK DITERJEMAHKAN) --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Urutan Tampil</strong></label>
                                        <input type="number" name="Urutan" class="form-control @error('Urutan') is-invalid @enderror" value="{{ old('Urutan', $item->Urutan) }}" min="1">
                                        @error('Urutan') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Status</strong> <span class="text-danger">*</span></label>
                                        <select name="Status" class="form-control @error('Status') is-invalid @enderror" required>
                                            <option value="1" {{ old('Status', $item->Status) == '1' ? 'selected' : '' }}>Aktif</option>
                                            <option value="0" {{ old('Status', $item->Status) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                                        </select>
                                        @error('Status') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top d-flex justify-content-end">
                            <a href="{{ route('why-choose-us.index') }}" class="btn btn-light border px-4 mr-2">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa fa-save mr-1"></i> Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    $('#Tipe').on('change', function () {
        $('.kapabilitas-only').toggle($(this).val() === 'kapabilitas');
    });
</script>
@endpush
