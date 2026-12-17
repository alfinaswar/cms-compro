<?php
namespace App\Http\Controllers;

use App\Models\WhyChooseUs;
use App\Support\IconHelper;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class WhyChooseUsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:homepage.view')->only(['index']);
        $this->middleware('permission:homepage.create')->only(['create', 'store']);
        $this->middleware('permission:homepage.edit')->only(['edit', 'update']);
        $this->middleware('permission:homepage.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = WhyChooseUs::with('translations')->orderBy('Tipe')->orderBy('Urutan');
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('Judul', function ($row) {
                    $title = $row->Judul ?: ($row->translate('id')->Judul ?: '');
                    $badge = ($row->Tipe ?? 'keunggulan') === 'kapabilitas'
                        ? '<span class="badge badge-info mr-1">Kapabilitas</span>'
                        : '<span class="badge badge-warning mr-1">Keunggulan</span>';
                    return $badge . e($title);
                })
                ->editColumn('Deskripsi', function ($row) {
                    return $row->Deskripsi ?: ($row->translate('id')->Deskripsi ?: '');
                })
                ->addColumn('status', function ($row) {
                    return $row->Status
                        ? '<span class="badge badge-success px-2 py-1">Aktif</span>'
                        : '<span class="badge badge-secondary px-2 py-1">Tidak Aktif</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="btn-group btn-group-sm">';
                    if (auth()->user()->can('homepage.edit')) {
                        $btn .= '<a href="' . route('why-choose-us.edit', $row->id) . '" class="btn btn-warning" title="Edit">
                            <i class="fa fa-edit"></i>
                        </a>';
                    }
                    if (auth()->user()->can('homepage.delete')) {
                        $btn .= '<button class="btn btn-danger btn-delete" data-id="' . $row->id . '" title="Hapus">
                            <i class="fa fa-trash"></i>
                        </button>';
                    }
                    $btn .= '</div>';
                    return $btn;
                })
                ->addColumn('Icon', function ($row) {
                    if ($row->Icon) {
                        if (IconHelper::isFontAwesome($row->Icon)) {
                            return '<i class="' . e($row->Icon) . ' fa-2x text-primary" title="' . e($row->Icon) . '"></i>';
                        }
                        if (Storage::disk('public')->exists($row->Icon)) {
                            $url = asset('storage/' . $row->Icon);
                            return '<img src="' . $url . '" alt="Icon" style="height:40px; max-width:60px; object-fit:contain;" onerror="this.onerror=null; this.parentElement.innerHTML=\'<i class=\\\'fa fa-award fa-2x text-primary\\\'></i>\';">';
                        }
                    }
                    return '<i class="fa fa-award fa-2x text-primary" title="Default Icon"></i>';
                })

                ->rawColumns(['Judul', 'status', 'action', 'Icon'])
                ->make(true);
        }

        return view('pages.admin.why-choose-us.index');
    }

    public function create()
    {
        return view('pages.admin.why-choose-us.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Tipe' => 'nullable|in:keunggulan,kapabilitas',
            'Icon' => 'required|string|max:150',
            'FootIcon' => 'nullable|string|max:150',
            'FootColor' => 'nullable|in:text-brand-600,text-amber-500,text-emerald-600,text-slate-600',
            'Urutan' => 'required|integer|min:0',
            'Status' => 'required|boolean',

            // Translations
            'translations.id.Judul' => 'required|string|max:255',
            'translations.id.Deskripsi' => 'required|string',
            'translations.id.FooterText' => 'nullable|string|max:255',
            'translations.en.Judul' => 'nullable|string|max:255',
            'translations.en.Deskripsi' => 'nullable|string',
            'translations.en.FooterText' => 'nullable|string|max:255',
        ]);

        $iconValue = IconHelper::sanitizeClass($request->input('Icon'));
        if ($iconValue === null) {
            return back()->withInput()->withErrors(['Icon' => 'Format class icon FontAwesome tidak valid.']);
        }

        $footIconValue = null;
        $rawFootIcon = trim((string) $request->input('FootIcon', ''));
        if ($rawFootIcon !== '') {
            $footIconValue = IconHelper::sanitizeClass($rawFootIcon);
            if ($footIconValue === null) {
                return back()->withInput()->withErrors(['FootIcon' => 'Format class icon footer FontAwesome tidak valid.']);
            }
        }

        $mainData = [
            'Tipe' => $validated['Tipe'] ?? 'keunggulan',
            'Icon' => $iconValue,
            'FootIcon' => $footIconValue,
            'FootColor' => $validated['FootColor'] ?? 'text-brand-600',
            'Judul' => $validated['translations']['id']['Judul'] ?? null,
            'Deskripsi' => $validated['translations']['id']['Deskripsi'] ?? null,
            'Urutan' => $request->Urutan,
            'Status' => $request->Status,
        ];

        $item = WhyChooseUs::create($mainData);

        // Simpan terjemahan
        $translationsData = [];
        foreach (['id', 'en'] as $locale) {
            if (!empty($validated['translations'][$locale]['Judul'])) {
                $translation = [
                    'Locale' => $locale,
                    'Judul' => $validated['translations'][$locale]['Judul'] ?? null,
                    'Deskripsi' => $validated['translations'][$locale]['Deskripsi'] ?? null,
                    'FooterText' => $validated['translations'][$locale]['FooterText'] ?? null,
                ];
                $item->translations()->create($translation);
                $translationsData[$locale] = $translation;
            }
        }

        // Logging activity untuk store
        activity()
            ->causedBy(auth()->user())
            ->performedOn($item)
            ->withProperties([
                'attributes' => $mainData,
                'translations' => $translationsData
            ])
            ->log('Membuat data keunggulan: ' . ($validated['translations']['id']['Judul'] ?? ''));

        return redirect()->route('why-choose-us.index')->with('success', 'Data keunggulan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $item = WhyChooseUs::findOrFail($id);
        return view('pages.admin.why-choose-us.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'Tipe' => 'nullable|in:keunggulan,kapabilitas',
            'Icon' => 'nullable|string|max:150',
            'FootIcon' => 'nullable|string|max:150',
            'FootColor' => 'nullable|in:text-brand-600,text-amber-500,text-emerald-600,text-slate-600',
            'Urutan' => 'required|integer|min:0',
            'Status' => 'required|boolean',

            // Translations
            'translations.id.Judul' => 'required|string|max:255',
            'translations.id.Deskripsi' => 'required|string',
            'translations.id.FooterText' => 'nullable|string|max:255',
            'translations.en.Judul' => 'nullable|string|max:255',
            'translations.en.Deskripsi' => 'nullable|string',
            'translations.en.FooterText' => 'nullable|string|max:255',
        ]);

        $item = WhyChooseUs::findOrFail($id);

        $oldIcon = $item->Icon;
        if (!$request->exists('Icon')) {
            $iconValue = $oldIcon;
        } else {
            $rawIcon = trim((string) $request->input('Icon', ''));
            if ($rawIcon === '') {
                $iconValue = null;
            } elseif ($rawIcon === (string) $oldIcon && !IconHelper::isFontAwesome($oldIcon)) {
                $iconValue = $oldIcon;
            } else {
                $iconValue = IconHelper::sanitizeClass($rawIcon);
                if ($iconValue === null) {
                    return back()->withInput()->withErrors(['Icon' => 'Format class icon FontAwesome tidak valid.']);
                }
            }
        }

        if ($iconValue !== $oldIcon && $oldIcon && !IconHelper::isFontAwesome($oldIcon) && Storage::disk('public')->exists($oldIcon)) {
            Storage::disk('public')->delete($oldIcon);
        }

        $footIconValue = $item->FootIcon;
        if ($request->exists('FootIcon')) {
            $rawFootIcon = trim((string) $request->input('FootIcon', ''));
            if ($rawFootIcon === '') {
                $footIconValue = null;
            } else {
                $footIconValue = IconHelper::sanitizeClass($rawFootIcon);
                if ($footIconValue === null) {
                    return back()->withInput()->withErrors(['FootIcon' => 'Format class icon footer FontAwesome tidak valid.']);
                }
            }
        }

        $mainData = [
            'Tipe' => $validated['Tipe'] ?? ($item->Tipe ?? 'keunggulan'),
            'Urutan' => $request->Urutan,
            'Status' => $request->Status,
            'Icon' => $iconValue,
            'FootIcon' => $footIconValue,
            'FootColor' => $validated['FootColor'] ?? ($item->FootColor ?? 'text-brand-600'),
            'Judul' => $validated['translations']['id']['Judul'] ?? $item->Judul,
            'Deskripsi' => $validated['translations']['id']['Deskripsi'] ?? $item->Deskripsi,
        ];

        $item->update($mainData);

        // Update/Create Translations
        $translationsData = [];
        foreach (['id', 'en'] as $locale) {
            $trans = [
                'Judul' => $validated['translations'][$locale]['Judul'] ?? null,
                'Deskripsi' => $validated['translations'][$locale]['Deskripsi'] ?? null,
                'FooterText' => $validated['translations'][$locale]['FooterText'] ?? null,
            ];
            $item->translations()->updateOrCreate(
                ['Locale' => $locale],
                $trans
            );
            $translationsData[$locale] = $trans;
        }

        // Logging activity untuk update
        activity()
            ->causedBy(auth()->user())
            ->performedOn($item)
            ->withProperties([
                'attributes' => $mainData,
                'translations' => $translationsData
            ])
            ->log('Mengupdate data keunggulan: ' . ($validated['translations']['id']['Judul'] ?? ''));

        return redirect()->route('why-choose-us.index')->with('success', 'Data keunggulan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        try {
            $item = WhyChooseUs::findOrFail($id);

            // Hapus file icon dari storage
            if ($item->Icon && !IconHelper::isFontAwesome($item->Icon) && Storage::disk('public')->exists($item->Icon)) {
                Storage::disk('public')->delete($item->Icon);
            }

            // Untuk logging, ambil data sebelum dihapus
            $mainData = [
                'Icon' => $item->Icon,
                'Urutan' => $item->Urutan,
                'Status' => $item->Status,
            ];
            $translationsData = [];
            foreach ($item->translations as $trans) {
                $translationsData[$trans->Locale] = [
                    'Judul' => $trans->Judul,
                    'Deskripsi' => $trans->Deskripsi,
                ];
            }

            $item->delete();

            // Logging activity untuk delete
            activity()
                ->causedBy(auth()->user())
                ->performedOn($item)
                ->withProperties([
                    'attributes' => $mainData,
                    'translations' => $translationsData
                ])
                ->log('Menghapus data keunggulan: ' . ($translationsData['id']['Judul'] ?? 'tidak diketahui'));

            return response()->json(['message' => 'Data berhasil dihapus!']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus data.'], 500);
        }
    }

}
