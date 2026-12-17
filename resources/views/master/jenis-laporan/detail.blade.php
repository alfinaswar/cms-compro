@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dokumen: {{ $jenis->NamaJenis }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('jenis-laporan.index') }}">Jenis Laporan</a></li>
                        <li class="breadcrumb-item active">{{ $jenis->NamaJenis }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row mb-3">
            <div class="col-md-6">
                <a href="{{ route('jenis-laporan.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left mr-2"></i>Kembali ke Jenis Laporan
                </a>
            </div>
            <div class="col-md-6 d-flex justify-content-end">
                @can('investor.create')
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddDetail">
                        <i class="fa fa-plus mr-2"></i>Upload Dokumen
                    </button>
                @endcan
            </div>
        </div>

@php
    $years = $details->map(function($item) {
        return $item->TahunPeriode ? $item->TahunPeriode->format('Y') : null;
    })->filter()->unique()->sortDesc();
    $isProspektus = \Illuminate\Support\Str::contains(strtolower($jenis->Slug ?? ''), 'prospe');
    $isAnnual = \Illuminate\Support\Str::contains(strtolower($jenis->Slug ?? ''), 'annual');
    $isQuarterly = \Illuminate\Support\Str::contains(strtolower($jenis->Slug ?? ''), 'quarter');
@endphp

        <div class="row">
            <div class="col-12">
                <div class="card card-primary card-outline shadow-sm">
                    <!-- HEADER INFO, FILTER TAHUN DROPDOWN & PENCARIAN -->
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 0.75rem;">
                            <h3 class="card-title my-1">
                                <span class="badge badge-{{ $jenis->WarnaBadge }} mr-2">
                                    <i class="fa {{ $jenis->IconKategori }}"></i> {{ $jenis->NamaJenis }}
                                </span>
                                <small class="text-muted ml-1">{{ $jenis->Deskripsi }}</small>
                            </h3>
                            <div class="d-flex align-items-center ml-auto flex-wrap" style="gap: 0.5rem;">
                                <select id="filterTahunAdmin" class="form-control form-control-sm" style="width: 190px;">
                                    <option value="">Semua Tahun ({{ $details->count() }})</option>
                                    @foreach($years as $yr)
                                        @php
                                            $yrCount = $details->filter(fn($d) => $d->TahunPeriode && $d->TahunPeriode->format('Y') == $yr)->count();
                                        @endphp
                                        <option value="{{ $yr }}">{{ $yr }} ({{ $yrCount }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tableDokumen" class="table table-bordered table-striped table-hover" style="width: 100%;">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 5%" class="text-center">#</th>
                                        @if($isAnnual)
                                            <th style="width: 7%" class="text-center">Cover</th>
                                        @endif
                                        <th>Judul Dokumen</th>
                                        <th style="width: 10%" class="text-center">Tahun</th>
                                        <th style="width: 8%" class="text-center">Bahasa</th>
                                        <th style="width: 10%" class="text-center">File Size</th>
                                        <th style="width: 10%" class="text-center">Download</th>
                                        <th style="width: 8%" class="text-center">Status</th>
                                        <th style="width: 16%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($details as $i => $item)
                                    @php
                                        $itemYear = $item->TahunPeriode ? $item->TahunPeriode->format('Y') : '';
                                    @endphp
                                    <tr data-year="{{ $itemYear }}">
                                        <td class="text-center">{{ $i + 1 }}</td>
                                        @if($isAnnual)
                                            <td class="text-center">
                                                @if($item->PathCover)
                                                    <img src="{{ asset('storage/' . $item->PathCover) }}" alt="Cover {{ $itemYear }}"
                                                         class="img-thumbnail" style="width: 40px; height: 54px; object-fit: cover;">
                                                @else
                                                    <span class="badge badge-light border text-muted" title="Cover 3D Default">
                                                        <i class="fa fa-book"></i>
                                                    </span>
                                                @endif
                                            </td>
                                        @endif
                                        <td>
                                            <strong>{{ $item->Judul }}</strong>
                                            @if($isQuarterly && $item->LabelStatus)
                                                <span class="badge badge-info ml-1">{{ $item->LabelStatus }}</span>
                                            @endif
                                            @if($item->JudulEn)
                                                <br><small class="text-primary">EN: {{ $item->JudulEn }}</small>
                                            @endif
                                            @if($item->Deskripsi)
                                                <br><small class="text-muted">{{ Str::limit($item->Deskripsi, 60) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $itemYear ?: '-' }}</td>
                                        <td class="text-center">
                                            @if($item->Bahasa === 'BOTH' || $item->JudulEn)
                                                <span class="badge badge-primary">ID / EN</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $item->Bahasa ?: 'ID' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center"><small>{{ $item->FileSize }} MB</small></td>
                                        <td class="text-center"><i class="fa fa-download text-muted"></i> {{ $item->JumlahDownload }}</td>
                                        <td class="text-center">
                                            @if($item->Status == 'Aktif')
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-danger">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                @can('investor.edit')
                                                    <button class="btn btn-warning btn-edit-detail"
                                                            data-id="{{ $item->id }}"
                                                            data-judul="{{ $item->Judul }}"
                                                            data-judul-en="{{ $item->JudulEn }}"
                                                            data-deskripsi="{{ $item->Deskripsi }}"
                                                            data-deskripsi-en="{{ $item->DeskripsiEn }}"
                                                            data-tahun="{{ $item->TahunPeriode ? $item->TahunPeriode->format('Y-m-d') : '' }}"
                                                            data-bahasa="{{ $item->Bahasa ?: 'BOTH' }}"
                                                            data-label="{{ $item->LabelStatus }}"
                                                            data-label-en="{{ $item->LabelStatusEn }}"
                                                            data-urutan="{{ $item->Urutan }}"
                                                            data-status="{{ $item->Status }}"
                                                            data-cover="{{ $item->PathCover ? asset('storage/' . $item->PathCover) : '' }}"
                                                            title="Edit">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                @endcan
                                                <a href="{{ route('laporan.download', $item->id) }}" class="btn btn-info" title="Download">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                                @can('investor.delete')
                                                    <button class="btn btn-danger btn-delete-detail"
                                                            data-id="{{ $item->id }}"
                                                            data-judul="{{ $item->Judul }}"
                                                            title="Hapus">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL TAMBAH DOKUMEN -->
    <div class="modal fade" id="modalAddDetail" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('jenis-laporan.details.store', $jenis->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fa fa-upload mr-2"></i>Upload Dokumen Baru</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="Bahasa" value="BOTH">
                        <ul class="nav nav-tabs mb-3" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#add-lang-id" role="tab">Bahasa Indonesia <span class="text-danger">*</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#add-lang-en" role="tab">English</a>
                            </li>
                        </ul>
                        <div class="tab-content mb-3">
                            <div class="tab-pane fade show active" id="add-lang-id" role="tabpanel">
                                <div class="form-group">
                                    <label>Judul Dokumen (ID) <span class="text-danger">*</span></label>
                                    <input type="text" name="Judul" class="form-control" required placeholder="Contoh: Laporan Tahunan 2023">
                                </div>
                                <div class="form-group mb-0">
                                    <label>Deskripsi (ID)</label>
                                    <textarea name="Deskripsi" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="add-lang-en" role="tabpanel">
                                <div class="form-group">
                                    <label>Document Title (EN)</label>
                                    <input type="text" name="JudulEn" class="form-control" placeholder="Example: Annual Report 2023 (kosongkan untuk fallback ID)">
                                </div>
                                <div class="form-group mb-0">
                                    <label>Description (EN)</label>
                                    <textarea name="DeskripsiEn" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="{{ $isProspektus ? 'col-md-6' : 'col-md-4' }}">
                                <div class="form-group">
                                    <label>Tahun Periode <span class="text-danger">*</span></label>
                                    <input type="date" name="TahunPeriode" class="form-control" required>
                                </div>
                            </div>
                            @if ($isProspektus)
                                <input type="hidden" name="Urutan" value="0">
                            @else
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Urutan</label>
                                        <input type="number" name="Urutan" class="form-control" value="0" min="0">
                                    </div>
                                </div>
                            @endif
                            <div class="{{ $isProspektus ? 'col-md-6' : 'col-md-4' }}">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="Status" class="form-control">
                                        <option value="Aktif">Aktif</option>
                                        <option value="Nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="{{ $isAnnual ? 'col-md-6' : 'col-12' }}">
                                <div class="form-group">
                                    <label>Upload File (1x untuk ID &amp; EN) <span class="text-danger">*</span></label>
                                    <input type="file" name="PathFile" class="form-control" accept=".pdf,.xlsx,.xls,.doc,.docx" required>
                                    <small class="text-muted">PDF, Excel, Word. Maksimal 10MB. Nama file unduhan otomatis mengikuti judul ID/EN.</small>
                                </div>
                            </div>
                            @if($isAnnual)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Cover Laporan (Opsional)</label>
                                        <input type="file" name="PathCover" class="form-control" accept="image/jpeg,image/png,image/webp">
                                        <small class="text-muted">JPG/PNG/WEBP, maks. 3MB (rasio portrait).</small>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if($isQuarterly)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label>Label Status (ID)</label>
                                        <input type="text" name="LabelStatus" class="form-control" list="labelStatusOptions"
                                               placeholder="Contoh: Audit, Review, Unaudited">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label>Label Status (EN)</label>
                                        <input type="text" name="LabelStatusEn" class="form-control" list="labelStatusOptions"
                                               placeholder="Example: Audited, Reviewed, Unaudited">
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-1">Tampil sebagai badge pada kartu laporan triwulanan (kosongkan untuk default).</small>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Upload Dokumen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT DOKUMEN -->
    <div class="modal fade" id="modalEditDetail" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formEditDetail">
                    @csrf @method('PUT')
                    <input type="hidden" id="edit_detail_id">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title"><i class="fa fa-edit mr-2"></i>Edit Dokumen</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="Bahasa" id="edit_Bahasa" value="BOTH">
                        <ul class="nav nav-tabs mb-3" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#edit-lang-id" role="tab">Bahasa Indonesia <span class="text-danger">*</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#edit-lang-en" role="tab">English</a>
                            </li>
                        </ul>
                        <div class="tab-content mb-3">
                            <div class="tab-pane fade show active" id="edit-lang-id" role="tabpanel">
                                <div class="form-group">
                                    <label>Judul Dokumen (ID) <span class="text-danger">*</span></label>
                                    <input type="text" name="Judul" id="edit_Judul" class="form-control" required>
                                </div>
                                <div class="form-group mb-0">
                                    <label>Deskripsi (ID)</label>
                                    <textarea name="Deskripsi" id="edit_Deskripsi" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="edit-lang-en" role="tabpanel">
                                <div class="form-group">
                                    <label>Document Title (EN)</label>
                                    <input type="text" name="JudulEn" id="edit_JudulEn" class="form-control" placeholder="Kosongkan untuk fallback ID">
                                </div>
                                <div class="form-group mb-0">
                                    <label>Description (EN)</label>
                                    <textarea name="DeskripsiEn" id="edit_DeskripsiEn" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="{{ $isProspektus ? 'col-md-6' : 'col-md-4' }}">
                                <div class="form-group">
                                    <label>Tahun Periode <span class="text-danger">*</span></label>
                                    <input type="date" name="TahunPeriode" id="edit_TahunPeriode" class="form-control" required>
                                </div>
                            </div>
                            @if ($isProspektus)
                                <input type="hidden" name="Urutan" id="edit_Urutan" value="0">
                            @else
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Urutan</label>
                                        <input type="number" name="Urutan" id="edit_Urutan" class="form-control" min="0">
                                    </div>
                                </div>
                            @endif
                            <div class="{{ $isProspektus ? 'col-md-6' : 'col-md-4' }}">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="Status" id="edit_Status" class="form-control">
                                        <option value="Aktif">Aktif</option>
                                        <option value="Nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="{{ $isAnnual ? 'col-md-6' : 'col-12' }}">
                                <div class="form-group">
                                    <label>Ganti File (Opsional, 1x untuk ID &amp; EN)</label>
                                    <input type="file" name="PathFile" class="form-control" accept=".pdf,.xlsx,.xls,.doc,.docx">
                                    <small class="text-muted">Kosongkan jika tidak ingin mengganti file. Nama file unduhan otomatis mengikuti judul ID/EN.</small>
                                </div>
                            </div>
                            @if($isAnnual)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Ganti Cover Laporan (Opsional)</label>
                                        <input type="file" name="PathCover" class="form-control" accept="image/jpeg,image/png,image/webp">
                                        <div id="edit_cover_preview" class="mt-2"></div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @if($isQuarterly)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label>Label Status (ID)</label>
                                        <input type="text" name="LabelStatus" id="edit_LabelStatus" class="form-control" list="labelStatusOptions"
                                               placeholder="Contoh: Audit, Review, Unaudited">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label>Label Status (EN)</label>
                                        <input type="text" name="LabelStatusEn" id="edit_LabelStatusEn" class="form-control" list="labelStatusOptions"
                                               placeholder="Example: Audited, Reviewed, Unaudited">
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-1">Tampil sebagai badge pada kartu laporan triwulanan (kosongkan untuk default).</small>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning" id="btnUpdateDetail">
                            <i class="fa fa-save mr-1"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($isQuarterly)
        <datalist id="labelStatusOptions">
            <option value="Audit">
            <option value="Review">
            <option value="Unaudited">
            <option value="Limited Review">
        </datalist>
    @endif
@endsection

@push('scripts')
    @if (Session::get('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ Session::get('success') }}', iconColor: '#4BCC1F', confirmButtonColor: '#4BCC1F' });
        </script>
    @endif

    <script>
        $(document).ready(function() {
            // ==========================================
            // ✅ 1. DATATABLES + FILTER TAHUN DROPDOWN
            // ==========================================
            var tahunColIdx = {{ $isAnnual ? 3 : 2 }};
            var nonOrderableCols = {{ $isAnnual ? '[0, 1, 8]' : '[0, 7]' }};

            var tableDokumen = $('#tableDokumen').DataTable({
                responsive: true,
                autoWidth: false,
                order: [[tahunColIdx, 'desc']],
                columnDefs: [
                    { orderable: false, targets: nonOrderableCols }
                ],
                language: {
                    emptyTable: 'Belum ada dokumen dalam kategori ini.',
                    zeroRecords: 'Dokumen tidak ditemukan.',
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ dokumen',
                    infoEmpty: 'Tidak ada data',
                    paginate: { next: '>>', previous: '<<' }
                }
            });

            // Perbarui nomor urut kolom # saat sort/filter/paging
            tableDokumen.on('order.dt search.dt', function() {
                let i = 1;
                tableDokumen.cells(null, 0, { search: 'applied', order: 'applied' }).every(function() {
                    this.data(i++);
                });
            }).draw();

            $('#filterTahunAdmin').on('change', function() {
                var val = $(this).val();
                var pattern = val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '';
                tableDokumen.column(tahunColIdx).search(pattern, true, false).draw();
            });

            // ==========================================
            // ✅ 2. EDIT DETAIL (AJAX)
            // ==========================================
            var jenisId = {{ $jenis->id }};

            $('body').on('click', '.btn-edit-detail', function() {
                var btn = $(this);
                $('#edit_detail_id').val(btn.data('id'));
                $('#edit_Judul').val(btn.data('judul'));
                $('#edit_JudulEn').val(btn.data('judul-en') || '');
                $('#edit_Deskripsi').val(btn.data('deskripsi') || '');
                $('#edit_DeskripsiEn').val(btn.data('deskripsi-en') || '');
                $('#edit_TahunPeriode').val(btn.data('tahun'));
                $('#edit_Bahasa').val(btn.data('bahasa') || 'BOTH');
                if ($('#edit_LabelStatus').length) {
                    $('#edit_LabelStatus').val(btn.data('label') || '');
                    $('#edit_LabelStatusEn').val(btn.data('label-en') || '');
                }
                $('#edit_Urutan').val(btn.data('urutan'));
                $('#edit_Status').val(btn.data('status'));
                if ($('#edit_cover_preview').length) {
                    var coverUrl = btn.data('cover');
                    $('#edit_cover_preview').html(coverUrl
                        ? `<img src="${coverUrl}" class="img-thumbnail" style="max-height:70px;">`
                        : '<small class="text-muted">Belum ada cover (pakai cover 3D default).</small>');
                }
                $('#modalEditDetail').modal('show');
            });

            $('#formEditDetail').on('submit', function(e) {
                e.preventDefault();
                var id = $('#edit_detail_id').val();
                var btn = $('#btnUpdateDetail');
                var formData = new FormData(this);
                formData.append('_method', 'PUT');

                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Updating...');

                $.ajax({
                    url: '{{ route('jenis-laporan.details.update', ['jenisId' => ':jenisId', 'id' => ':id']) }}'
                         .replace(':jenisId', jenisId)
                         .replace(':id', id),
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.status === 200) {
                            Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 1500, showConfirmButton: false });
                            $('#modalEditDetail').modal('hide');
                            location.reload();
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal!', xhr.responseJSON?.message ?? 'Terjadi kesalahan.', 'error');
                    },
                    complete: function() {
                        btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i> Update');
                    }
                });
            });

            // ==========================================
            // ✅ 3. DELETE DETAIL (AJAX)
            // ==========================================
            $('body').on('click', '.btn-delete-detail', function() {
                var btn = $(this);
                var id = btn.data('id');
                var judul = btn.data('judul');

                Swal.fire({
                    title: 'Hapus Dokumen?',
                    html: `Hapus <strong>"${judul}"</strong>?<br><small class="text-muted">File akan dihapus permanen.</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

                        $.ajax({
                            url: '{{ route('jenis-laporan.details.destroy', ['jenisId' => ':jenisId', 'id' => ':id']) }}'
                                 .replace(':jenisId', jenisId)
                                 .replace(':id', id),
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function(res) {
                                Swal.fire({ icon: 'success', title: 'Dihapus!', text: res.message, timer: 1500, showConfirmButton: false });
                                location.reload();
                            },
                            error: function(xhr) {
                                Swal.fire('Gagal!', xhr.responseJSON?.message ?? 'Error', 'error');
                                btn.prop('disabled', false).html('<i class="fa fa-trash"></i>');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
