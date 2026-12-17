<?php

namespace App\Http\Controllers;

use App\Models\JenisLaporanKeuangan;
use App\Models\LaporanKeuanganDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanKeuanganDetailController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:investor.view')->only(['index']);
        $this->middleware('permission:investor.create')->only(['store']);
        $this->middleware('permission:investor.edit')->only(['update']);
        $this->middleware('permission:investor.delete')->only(['destroy']);
    }

    public function index($jenisId)
    {
        $jenis = JenisLaporanKeuangan::findOrFail($jenisId);
        $details = $jenis->allDetails()->get();

        return view('master.jenis-laporan.detail', compact('jenis', 'details'));
    }

    public function store(Request $request, $jenisId)
    {
        $validated = $request->validate([
            'Judul' => 'required|string|max:255',
            'JudulEn' => 'nullable|string|max:255',
            'Deskripsi' => 'nullable|string',
            'DeskripsiEn' => 'nullable|string',
            'PathFile' => 'required|file|mimes:pdf,xlsx,xls,doc,docx|max:10240',
            'PathCover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'TahunPeriode' => 'required|date',
            'Bahasa' => 'nullable|in:ID,EN,BOTH',
            'LabelStatus' => 'nullable|string|max:50',
            'LabelStatusEn' => 'nullable|string|max:50',
            'Urutan' => 'nullable|integer|min:0',
            'Status' => 'required|in:Aktif,Nonaktif',
        ]);

        $validated['Bahasa'] = $validated['Bahasa'] ?? 'BOTH';

        if ($request->hasFile('PathFile')) {
            $file = $request->file('PathFile');
            $validated['PathFile'] = $file->store('laporan-keuangan', 'public');
            $validated['FileSize'] = round($file->getSize() / 1024 / 1024, 2);
        }

        if ($request->hasFile('PathCover')) {
            $validated['PathCover'] = $request->file('PathCover')->store('laporan-keuangan/covers', 'public');
        }

        $validated['JenisLaporanId'] = $jenisId;
        $validated['UserCreate'] = auth()->user()->name;
        $validated['JumlahDownload'] = 0;

        LaporanKeuanganDetail::create($validated);

        return redirect()->back()->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function update(Request $request, $jenisId, $id = null)
    {
        $documentId = $id ?? $jenisId;
        $detail = LaporanKeuanganDetail::findOrFail($documentId);

        $validated = $request->validate([
            'Judul' => 'required|string|max:255',
            'JudulEn' => 'nullable|string|max:255',
            'Deskripsi' => 'nullable|string',
            'DeskripsiEn' => 'nullable|string',
            'PathFile' => 'nullable|file|mimes:pdf,xlsx,xls,doc,docx|max:10240',
            'PathCover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'TahunPeriode' => 'required|date',
            'Bahasa' => 'nullable|in:ID,EN,BOTH',
            'LabelStatus' => 'nullable|string|max:50',
            'LabelStatusEn' => 'nullable|string|max:50',
            'Urutan' => 'nullable|integer|min:0',
            'Status' => 'required|in:Aktif,Nonaktif',
        ]);

        $validated['Bahasa'] = $validated['Bahasa'] ?? ($detail->Bahasa ?: 'BOTH');

        if ($request->hasFile('PathFile')) {
            if ($detail->PathFile && Storage::disk('public')->exists($detail->PathFile)) {
                Storage::disk('public')->delete($detail->PathFile);
            }
            $file = $request->file('PathFile');
            $validated['PathFile'] = $file->store('laporan-keuangan', 'public');
            $validated['FileSize'] = round($file->getSize() / 1024 / 1024, 2);
        }

        if ($request->hasFile('PathCover')) {
            if ($detail->PathCover && Storage::disk('public')->exists($detail->PathCover)) {
                Storage::disk('public')->delete($detail->PathCover);
            }
            $validated['PathCover'] = $request->file('PathCover')->store('laporan-keuangan/covers', 'public');
        }

        $validated['UserUpdate'] = auth()->user()->name;
        $detail->update($validated);

        return response()->json(['status' => 200, 'message' => 'Dokumen berhasil diperbarui']);
    }

    public function destroy($jenisId, $id = null)
    {
        $documentId = $id ?? $jenisId;
        $detail = LaporanKeuanganDetail::find($documentId);
        if (!$detail) {
            return response()->json(['status' => 404, 'message' => 'Data tidak ditemukan'], 404);
        }

        if ($detail->PathFile && Storage::disk('public')->exists($detail->PathFile)) {
            Storage::disk('public')->delete($detail->PathFile);
        }
        if ($detail->PathCover && Storage::disk('public')->exists($detail->PathCover)) {
            Storage::disk('public')->delete($detail->PathCover);
        }

        $detail->update(['UserDelete' => auth()->user()->name]);
        $detail->delete();

        return response()->json(['status' => 200, 'message' => 'Dokumen berhasil dihapus']);
    }

    public function download(Request $request, $id)
    {
        $query = LaporanKeuanganDetail::whereHas('jenis');
        if (!auth()->check()) {
            $query->where('Status', 'Aktif');
        }
        $detail = $query->findOrFail($id);
        if (!$detail->PathFile || !Storage::disk('public')->exists($detail->PathFile)) {
            abort(404, 'File laporan tidak ditemukan.');
        }
        $detail->increment('JumlahDownload');

        $lang = strtolower((string) $request->query('lang', session('locale', 'id')));
        $rawTitle = $detail->getDisplayJudul($lang === 'en' ? 'en' : 'id');
        $ext = pathinfo($detail->PathFile, PATHINFO_EXTENSION) ?: 'pdf';
        $safeTitle = trim(preg_replace('/\s+/', ' ', preg_replace('/[\\\\\/:*?"<>|]+/', ' ', $rawTitle)));
        $filename = ($safeTitle !== '' ? $safeTitle : 'laporan-' . $detail->id) . '.' . $ext;

        return Storage::disk('public')->download($detail->PathFile, $filename);
    }
}
