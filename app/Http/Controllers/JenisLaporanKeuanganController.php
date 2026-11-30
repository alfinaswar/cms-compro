<?php

namespace App\Http\Controllers;

use App\Models\JenisLaporanKeuangan;
use App\Models\LaporanKeuanganDetail;
use App\Models\RingkasanKinerjaPos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class JenisLaporanKeuanganController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:investor.view')->only(['index']);
        $this->middleware('permission:investor.create')->only(['create', 'store']);
        $this->middleware('permission:investor.edit')->only(['edit', 'update']);
        $this->middleware('permission:investor.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = JenisLaporanKeuangan::orderBy('Urutan', 'asc')->orderBy('id', 'asc');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('JumlahDokumen', function ($row) {
                    if ($row->Slug === 'financial-highlight') {
                        return '<span class="badge badge-info">' . RingkasanKinerjaPos::count() . ' Pos</span>';
                    }
                    $count = $row->allDetails()->count();
                    return '<span class="badge badge-info">' . $count . ' Dokumen</span>';
                })
                ->addColumn('IconPreview', function ($row) {
                    return '<span class="badge badge-' . $row->WarnaBadge . '">
                        <i class="fa ' . $row->IconKategori . ' mr-1"></i>' . $row->NamaJenis . '
                    </span>';
                })
                ->addColumn('StatusBadge', function ($row) {
                    $color = $row->Status === 'Aktif' ? 'success' : 'danger';
                    return '<span class="badge badge-' . $color . '">' . $row->Status . '</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="btn-group btn-group-sm">';
                    if ($row->Slug === 'financial-highlight') {
                        if (auth()->user()->can('investor.view')) {
                            $btn .= '<a href="' . route('admin.investor.ringkasan-kinerja.index') . '" class="btn btn-info" title="Lihat Ringkasan Kinerja 5 Thn"><i class="fa fa-eye"></i></a>';
                        }
                        $btn .= '</div>';
                        return $btn;
                    }
                    if (auth()->user()->can('investor.edit')) {
                        $btn .= '<a href="' . route('jenis-laporan.edit', $row->id) . '" class="btn btn-warning" title="Edit"><i class="fa fa-edit"></i></a>';
                    }
                    if (auth()->user()->can('investor.view')) {
                        $btn .= '<a href="' . route('jenis-laporan.details.index', $row->id) . '" class="btn btn-info" title="Kelola Dokumen"><i class="fa fa-file-alt"></i></a>';
                    }
                    if (auth()->user()->can('investor.delete')) {
                        $btn .= '<button class="btn btn-danger btn-delete" data-id="' . $row->id . '" data-nama="' . $row->NamaJenis . '" title="Hapus"><i class="fa fa-trash"></i></button>';
                    }
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['JumlahDokumen', 'IconPreview', 'StatusBadge', 'action'])
                ->make(true);
        }

        return view('master.jenis-laporan.index');
    }

    public function create()
    {
        return view('master.jenis-laporan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NamaJenis' => 'required|string|max:255|unique:jenis_laporan_keuangan,NamaJenis',
            'Deskripsi' => 'nullable|string',
            'IconKategori' => 'required|string|max:50',
            'WarnaBadge' => 'required|in:primary,secondary,success,danger,warning,info',
            'Urutan' => 'nullable|integer|min:0',
            'Status' => 'required|in:Aktif,Nonaktif',
        ]);

        $validated['Slug'] = Str::slug($validated['NamaJenis']);
        $validated['UserCreate'] = auth()->user()->name;

        JenisLaporanKeuangan::create($validated);

        return redirect()->route('jenis-laporan.index')->with('success', 'Jenis laporan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jenis = JenisLaporanKeuangan::findOrFail($id);
        return view('master.jenis-laporan.edit', compact('jenis'));
    }

    public function update(Request $request, $id)
    {
        $jenis = JenisLaporanKeuangan::findOrFail($id);

        $validated = $request->validate([
            'NamaJenis' => 'required|string|max:255|unique:jenis_laporan_keuangan,NamaJenis,' . $id,
            'Deskripsi' => 'nullable|string',
            'IconKategori' => 'required|string|max:50',
            'WarnaBadge' => 'required|in:primary,secondary,success,danger,warning,info',
            'Urutan' => 'nullable|integer|min:0',
            'Status' => 'required|in:Aktif,Nonaktif',
        ]);

        $validated['Slug'] = Str::slug($validated['NamaJenis']);
        $validated['UserUpdate'] = auth()->user()->name;

        $jenis->update($validated);

        return redirect()->route('jenis-laporan.index')->with('success', 'Jenis laporan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jenis = JenisLaporanKeuangan::find($id);
        if (!$jenis) {
            return response()->json(['status' => 404, 'message' => 'Data tidak ditemukan'], 404);
        }

        foreach ($jenis->allDetails()->get() as $detail) {
            if ($detail->PathFile && Storage::disk('public')->exists($detail->PathFile)) {
                Storage::disk('public')->delete($detail->PathFile);
            }
            $detail->update(['UserDelete' => auth()->user()->name]);
            $detail->delete();

            activity()
                ->performedOn($detail)
                ->causedBy(auth()->user())
                ->withProperties(['attributes' => $detail->toArray()])
                ->log('Menghapus detail laporan keuangan: ID ' . $detail->id . ', Jenis ' . $jenis->NamaJenis);
        }

        $jenis->update(['UserDelete' => auth()->user()->name]);
        $jenis->delete();

        activity()
            ->performedOn($jenis)
            ->causedBy(auth()->user())
            ->withProperties(['attributes' => $jenis->toArray()])
            ->log('Menghapus jenis laporan keuangan dan semua detailnya: ' . $jenis->NamaJenis);

        return response()->json(['status' => 200, 'message' => 'Jenis laporan dan semua detail berhasil dihapus']);
    }


    public function laporanKeuanganFe()
    {
        $categories = JenisLaporanKeuangan::where('Status', 1)
            ->orderBy('Urutan', 'asc')
            ->with([
                'details' => function ($query) {
                    $query->where('Status', 1)
                        ->orderBy('TahunPeriode', 'desc') // Tahun terbaru di atas
                        ->orderBy('Urutan', 'asc');
                }
            ])
            ->get();
        $availableYears = LaporanKeuanganDetail::where('Status', 1)
            ->select('TahunPeriode')
            ->distinct()
            ->orderBy('TahunPeriode', 'desc')
            ->pluck('TahunPeriode');

        return view('frontend.laporan-keuangan', compact('categories', 'availableYears'));
    }
}
