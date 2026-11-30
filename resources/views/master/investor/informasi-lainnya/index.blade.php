@extends('layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><i class="fas fa-info-circle mr-2"></i>Kelola Informasi Lainnya &amp; Regulasi</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('jenis-laporan.index') }}">Investor</a></li>
                    <li class="breadcrumb-item active">Informasi Lainnya</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h5><i class="icon fas fa-ban"></i> Terjadi Kesalahan!</h5>
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card card-primary card-outline card-outline-tabs">
            <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" id="infoLainnyaTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active font-weight-bold" id="lembaga-tab" data-toggle="pill" href="#tab-lembaga" role="tab">
                            <i class="fas fa-building-columns mr-1"></i> Lembaga Penunjang Pasar Modal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" id="keterbukaan-tab" data-toggle="pill" href="#tab-keterbukaan" role="tab">
                            <i class="fas fa-bullhorn mr-1"></i> Keterbukaan Informasi &amp; Pengumuman
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content" id="infoLainnyaTabContent">

                    <!-- ============================================ -->
                    <!-- TAB 1: LEMBAGA PENUNJANG PASAR MODAL -->
                    <!-- ============================================ -->
                    <div class="tab-pane fade show active" id="tab-lembaga" role="tabpanel">
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="font-weight-bold text-secondary mb-0">Institusi &amp; Profesi Penunjang Pasar Modal</h5>
                            <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalTambahLembaga">
                                <i class="fas fa-plus mr-1"></i> Tambah Lembaga Penunjang
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th>Nama Institusi</th>
                                        <th>Kategori</th>
                                        <th>Afiliasi</th>
                                        <th>Website</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center" style="width: 15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($lembagaList as $idx => $lem)
                                        <tr>
                                            <td class="text-center">{{ $idx + 1 }}</td>
                                            <td class="font-weight-bold">{{ $lem->NamaInstitusi }}</td>
                                            <td>
                                                <span class="badge badge-info">{{ $lem->Kategori }}</span>
                                            </td>
                                            <td class="small">
                                                {{ $lem->Afiliasi ?? '-' }}
                                                @if($lem->AfiliasiEn)
                                                    <small class="d-block text-info">{{ $lem->AfiliasiEn }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                @if($lem->Website)
                                                    <a href="{{ $lem->Website }}" target="_blank" class="small text-primary">
                                                        <i class="fas fa-external-link-alt"></i> {{ $lem->Website }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge {{ $lem->Status === 'Aktif' ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $lem->Status }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-xs btn-warning mr-1 btn-edit-lembaga"
                                                        data-id="{{ $lem->id }}"
                                                        data-nama="{{ $lem->NamaInstitusi }}"
                                                        data-kategori="{{ $lem->Kategori }}"
                                                        data-afiliasi="{{ $lem->Afiliasi }}"
                                                        data-afiliasi-en="{{ $lem->AfiliasiEn }}"
                                                        data-website="{{ $lem->Website }}"
                                                        data-pusat="{{ $lem->KantorPusat }}"
                                                        data-pusat-en="{{ $lem->KantorPusatEn }}"
                                                        data-cabang="{{ $lem->Cabang }}"
                                                        data-cabang-en="{{ $lem->CabangEn }}"
                                                        data-urutan="{{ $lem->Urutan }}"
                                                        data-status="{{ $lem->Status }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-xs btn-danger btn-delete-row"
                                                        data-url="{{ route('admin.investor.informasi-lainnya.destroy-lembaga', $lem->id) }}"
                                                        data-nama="{{ $lem->NamaInstitusi }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">Belum ada data lembaga penunjang.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- TAB 2: KETERBUKAAN INFORMASI & PENGUMUMAN -->
                    <!-- ============================================ -->
                    <div class="tab-pane fade" id="tab-keterbukaan" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                            <h5 class="font-weight-bold text-secondary mb-2 mb-md-0">Arsip Keterbukaan Informasi &amp; Fakta Material</h5>
                            <div class="d-flex align-items-center">
                                <div class="mr-2" style="min-width: 250px;">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        </div>
                                        <input type="text" id="adminSearchKeterbukaan" class="form-control" placeholder="Cari judul atau kategori...">
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalTambahKeterbukaan">
                                    <i class="fas fa-plus mr-1"></i> Tambah Dokumen Keterbukaan
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th style="width: 12%">Tanggal</th>
                                        <th>Judul Keterbukaan Informasi</th>
                                        <th>Kategori</th>
                                        <th class="text-center">File</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center" style="width: 15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($keterbukaanList as $idx => $ket)
                                        <tr>
                                            <td class="text-center">{{ $idx + 1 }}</td>
                                            <td class="font-weight-bold">{{ $ket->TanggalPublikasi ? $ket->TanggalPublikasi->format('d/m/Y') : '-' }}</td>
                                            <td class="font-weight-bold">
                                                {{ $ket->Judul }}
                                                @if($ket->JudulEn)
                                                    <small class="d-block text-info font-weight-normal">{{ $ket->JudulEn }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-primary">{{ $ket->Kategori }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if($ket->PathFile)
                                                    <a href="{{ asset('storage/' . $ket->PathFile) }}" target="_blank" class="btn btn-xs btn-outline-danger">
                                                        <i class="fas fa-file-pdf"></i> Unduh
                                                    </a>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge {{ $ket->Status === 'Aktif' ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $ket->Status }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-xs btn-warning mr-1 btn-edit-keterbukaan"
                                                        data-id="{{ $ket->id }}"
                                                        data-judul="{{ $ket->Judul }}"
                                                        data-judul-en="{{ $ket->JudulEn }}"
                                                        data-kategori="{{ $ket->Kategori }}"
                                                        data-tanggal="{{ $ket->TanggalPublikasi ? $ket->TanggalPublikasi->format('Y-m-d') : '' }}"
                                                        data-deskripsi="{{ $ket->Deskripsi }}"
                                                        data-deskripsi-en="{{ $ket->DeskripsiEn }}"
                                                        data-urutan="{{ $ket->Urutan }}"
                                                        data-status="{{ $ket->Status }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-xs btn-danger btn-delete-row"
                                                        data-url="{{ route('admin.investor.informasi-lainnya.destroy-keterbukaan', $ket->id) }}"
                                                        data-nama="{{ $ket->Judul }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">Belum ada dokumen keterbukaan informasi.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<!-- MODAL TAMBAH LEMBAGA -->
<div class="modal fade" id="modalTambahLembaga" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.investor.informasi-lainnya.store-lembaga') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Lembaga Penunjang Pasar Modal</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Nama Institusi / Kantor <span class="text-danger">*</span></label>
                                <input type="text" name="NamaInstitusi" class="form-control" value="{{ old('NamaInstitusi') }}" required placeholder="Contoh: Paul Hadiwinata, Hidajat Arsono, Retno Palilingan & Rekan">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kategori <span class="text-danger">*</span></label>
                                <select name="Kategori" class="form-control" required>
                                    <option value="Kantor Akuntan Publik (KAP)" {{ old('Kategori') == 'Kantor Akuntan Publik (KAP)' ? 'selected' : '' }}>Kantor Akuntan Publik (KAP)</option>
                                    <option value="Biro Administrasi Efek (BAE)" {{ old('Kategori') == 'Biro Administrasi Efek (BAE)' ? 'selected' : '' }}>Biro Administrasi Efek (BAE)</option>
                                    <option value="Notaris" {{ old('Kategori') == 'Notaris' ? 'selected' : '' }}>Notaris</option>
                                    <option value="Konsultan Hukum" {{ old('Kategori') == 'Konsultan Hukum' ? 'selected' : '' }}>Konsultan Hukum</option>
                                    <option value="Lainnya" {{ old('Kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Afiliasi Internasional (ID - Opsional)</label>
                                <input type="text" name="Afiliasi" class="form-control" value="{{ old('Afiliasi') }}" placeholder="Contoh: Anggota Firma PKF International Limited">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Afiliasi Internasional (EN - Opsional)</label>
                                <input type="text" name="AfiliasiEn" class="form-control" value="{{ old('AfiliasiEn') }}" placeholder="Example: Member Firm of PKF International Limited">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Website Resmi</label>
                        <input type="text" name="Website" class="form-control" value="{{ old('Website') }}" placeholder="Contoh: https://pkf.co.id atau pkf.co.id">
                        <small class="text-muted">Bisa dengan atau tanpa https://</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat &amp; Kontak Kantor Pusat (ID)</label>
                                <textarea name="KantorPusat" rows="2" class="form-control" placeholder="Alamat lengkap kantor pusat (ID)...">{{ old('KantorPusat') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat &amp; Kontak Kantor Pusat (EN)</label>
                                <textarea name="KantorPusatEn" rows="2" class="form-control" placeholder="Head office address (EN)...">{{ old('KantorPusatEn') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat Kantor Cabang (ID - Opsional)</label>
                                <textarea name="Cabang" rows="2" class="form-control" placeholder="Cabang Surabaya atau kota lainnya (ID)...">{{ old('Cabang') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat Kantor Cabang (EN - Opsional)</label>
                                <textarea name="CabangEn" rows="2" class="form-control" placeholder="Branch office address (EN)...">{{ old('CabangEn') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Urutan</label>
                                <input type="number" name="Urutan" class="form-control" value="{{ old('Urutan', 0) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="Status" class="form-control">
                                    <option value="Aktif" {{ old('Status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Nonaktif" {{ old('Status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KETERBUKAAN -->
<div class="modal fade" id="modalTambahKeterbukaan" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.investor.informasi-lainnya.store-keterbukaan') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold">Tambah Dokumen Keterbukaan Informasi</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Judul Keterbukaan Informasi (ID) <span class="text-danger">*</span></label>
                                <input type="text" name="Judul" class="form-control" required placeholder="Contoh: Dividen Tunai Interim Tahun Buku 2026">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Judul Keterbukaan Informasi (EN)</label>
                                <input type="text" name="JudulEn" class="form-control" placeholder="Example: Interim Cash Dividends for Financial Year 2026">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kategori <span class="text-danger">*</span></label>
                                <select name="Kategori" class="form-control" required>
                                    <option value="Fakta Material">Fakta Material</option>
                                    <option value="Buyback Saham">Buyback Saham</option>
                                    <option value="Aksi Korporasi">Aksi Korporasi</option>
                                    <option value="Dividen">Dividen</option>
                                    <option value="Buletin Investor">Buletin Investor</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Publikasi <span class="text-danger">*</span></label>
                                <input type="date" name="TanggalPublikasi" class="form-control" required value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ringkasan Isi / Keterangan (ID)</label>
                                <textarea name="Deskripsi" rows="3" class="form-control" placeholder="Ringkasan poin keterbukaan informasi (ID)..."></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ringkasan Isi / Keterangan (EN)</label>
                                <textarea name="DeskripsiEn" rows="3" class="form-control" placeholder="Summary in English..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>File Dokumen PDF <span class="text-danger">*</span></label>
                        <input type="file" name="FileDokumen" class="form-control-file" required>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Urutan</label>
                                <input type="number" name="Urutan" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="Status" class="form-control">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT LEMBAGA -->
<div class="modal fade" id="modalEditLembaga" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="formEditLembaga" action="" method="POST">
                @csrf
                <div class="modal-header bg-warning">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Lembaga Penunjang</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Institusi / Perusahaan <span class="text-danger">*</span></label>
                                <input type="text" name="NamaInstitusi" id="editNamaInstitusi" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kategori Profesi <span class="text-danger">*</span></label>
                                <select name="Kategori" id="editKategoriLembaga" class="form-control" required>
                                    <option value="Kantor Akuntan Publik (KAP)">Kantor Akuntan Publik (KAP)</option>
                                    <option value="Biro Administrasi Efek (BAE)">Biro Administrasi Efek (BAE)</option>
                                    <option value="Notaris">Notaris</option>
                                    <option value="Konsultan Hukum">Konsultan Hukum</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Afiliasi Internasional (ID - Opsional)</label>
                                <input type="text" name="Afiliasi" id="editAfiliasi" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Afiliasi Internasional (EN - Opsional)</label>
                                <input type="text" name="AfiliasiEn" id="editAfiliasiEn" class="form-control" placeholder="English affiliation...">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Website Resmi</label>
                        <input type="text" name="Website" id="editWebsite" class="form-control">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat Kantor Pusat (ID)</label>
                                <textarea name="KantorPusat" id="editKantorPusat" rows="2" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat Kantor Pusat (EN)</label>
                                <textarea name="KantorPusatEn" id="editKantorPusatEn" rows="2" class="form-control" placeholder="Head office address (EN)..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat Cabang / Operasional (ID - Opsional)</label>
                                <textarea name="Cabang" id="editCabang" rows="2" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat Cabang / Operasional (EN - Opsional)</label>
                                <textarea name="CabangEn" id="editCabangEn" rows="2" class="form-control" placeholder="Branch office address (EN)..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Urutan</label>
                                <input type="number" name="Urutan" id="editUrutanLembaga" class="form-control">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="Status" id="editStatusLembaga" class="form-control">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning font-weight-bold"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT KETERBUKAAN -->
<div class="modal fade" id="modalEditKeterbukaan" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="formEditKeterbukaan" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bg-warning">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Dokumen Keterbukaan Informasi</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Judul Pengumuman / Dokumen (ID) <span class="text-danger">*</span></label>
                                <input type="text" name="Judul" id="editJudulKeterbukaan" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Judul Pengumuman / Dokumen (EN)</label>
                                <input type="text" name="JudulEn" id="editJudulKeterbukaanEn" class="form-control" placeholder="English title...">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tanggal Publikasi <span class="text-danger">*</span></label>
                                <input type="date" name="TanggalPublikasi" id="editTanggalPublikasi" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kategori Informasi <span class="text-danger">*</span></label>
                                <select name="Kategori" id="editKategoriKeterbukaan" class="form-control" required>
                                    <option value="Fakta Material">Fakta Material</option>
                                    <option value="Buyback Saham">Buyback Saham</option>
                                    <option value="Aksi Korporasi">Aksi Korporasi</option>
                                    <option value="Dividen">Dividen</option>
                                    <option value="Buletin Investor">Buletin Investor</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Ganti File Dokumen PDF (Opsional)</label>
                                <input type="file" name="FileDokumen" class="form-control-file">
                                <small class="text-muted">Biarkan kosong jika tidak memperbarui file.</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ringkasan / Keterangan Tambahan (ID)</label>
                                <textarea name="Deskripsi" id="editDeskripsiKeterbukaan" rows="2" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ringkasan / Keterangan Tambahan (EN)</label>
                                <textarea name="DeskripsiEn" id="editDeskripsiKeterbukaanEn" rows="2" class="form-control" placeholder="Summary in English..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Urutan</label>
                                <input type="number" name="Urutan" id="editUrutanKeterbukaan" class="form-control">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="Status" id="editStatusKeterbukaan" class="form-control">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning font-weight-bold"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Edit Lembaga
        $('.btn-edit-lembaga').on('click', function () {
            const id = $(this).data('id');
            const url = '{{ route('admin.investor.informasi-lainnya.update-lembaga', ':id') }}'.replace(':id', id);
            $('#formEditLembaga').attr('action', url);
            $('#editNamaInstitusi').val($(this).data('nama'));
            $('#editKategoriLembaga').val($(this).data('kategori'));
            $('#editAfiliasi').val($(this).data('afiliasi') || '');
            $('#editAfiliasiEn').val($(this).data('afiliasi-en') || '');
            $('#editWebsite').val($(this).data('website') || '');
            $('#editKantorPusat').val($(this).data('pusat') || '');
            $('#editKantorPusatEn').val($(this).data('pusat-en') || '');
            $('#editCabang').val($(this).data('cabang') || '');
            $('#editCabangEn').val($(this).data('cabang-en') || '');
            $('#editUrutanLembaga').val($(this).data('urutan'));
            $('#editStatusLembaga').val($(this).data('status'));
            $('#modalEditLembaga').modal('show');
        });

        // Edit Keterbukaan
        $('.btn-edit-keterbukaan').on('click', function () {
            const id = $(this).data('id');
            const url = '{{ route('admin.investor.informasi-lainnya.update-keterbukaan', ':id') }}'.replace(':id', id);
            $('#formEditKeterbukaan').attr('action', url);
            $('#editJudulKeterbukaan').val($(this).data('judul'));
            $('#editJudulKeterbukaanEn').val($(this).data('judul-en') || '');
            $('#editTanggalPublikasi').val($(this).data('tanggal'));
            $('#editKategoriKeterbukaan').val($(this).data('kategori'));
            $('#editDeskripsiKeterbukaan').val($(this).data('deskripsi') || '');
            $('#editDeskripsiKeterbukaanEn').val($(this).data('deskripsi-en') || '');
            $('#editUrutanKeterbukaan').val($(this).data('urutan'));
            $('#editStatusKeterbukaan').val($(this).data('status'));
            $('#modalEditKeterbukaan').modal('show');
        });

        // Live Search Keterbukaan Informasi Admin
        $('#adminSearchKeterbukaan').on('input', function () {
            const q = $(this).val().toLowerCase().trim();
            $('#tab-keterbukaan tbody tr').each(function () {
                const text = $(this).text().toLowerCase();
                if (!q || text.indexOf(q) !== -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan!',
                html: '{!! implode("<br>", $errors->all()) !!}'
            });
            @if($errors->has('NamaInstitusi') || $errors->has('Kategori') || $errors->has('Website') || $errors->has('Urutan'))
                $('#modalTambahLembaga').modal('show');
            @endif
        @endif

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        // Delete Row confirmation
        $('.btn-delete-row').on('click', function () {
            const url = $(this).data('url');
            const nama = $(this).data('nama');

            Swal.fire({
                title: 'Hapus Data?',
                text: `Apakah Anda yakin ingin menghapus "${nama}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (res) {
                            Swal.fire('Terhapus!', res.message, 'success').then(() => location.reload());
                        },
                        error: function () {
                            Swal.fire('Error!', 'Gagal menghapus data.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
