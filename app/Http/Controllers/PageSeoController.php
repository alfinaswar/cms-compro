<?php

namespace App\Http\Controllers;

use App\Models\PageSeo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PageSeoController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:pengaturan-website.view')->only(['index']);
        $this->middleware('permission:pengaturan-website.edit')->only(['update']);
    }

    public function index()
    {
        $pages = PageSeo::orderBy('urutan')->orderBy('id')->get();

        return view('pages.admin.page-seo.index', compact('pages'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'pages' => 'required|array',
            'pages.*.meta_title_id' => 'nullable|string|max:160',
            'pages.*.meta_description_id' => 'nullable|string|max:320',
            'pages.*.meta_title_en' => 'nullable|string|max:160',
            'pages.*.meta_description_en' => 'nullable|string|max:320',
        ]);

        foreach ($validated['pages'] as $id => $data) {
            PageSeo::whereKey((int) $id)->update([
                'meta_title_id' => isset($data['meta_title_id']) ? trim((string) $data['meta_title_id']) ?: null : null,
                'meta_description_id' => isset($data['meta_description_id']) ? trim((string) $data['meta_description_id']) ?: null : null,
                'meta_title_en' => isset($data['meta_title_en']) ? trim((string) $data['meta_title_en']) ?: null : null,
                'meta_description_en' => isset($data['meta_description_en']) ? trim((string) $data['meta_description_en']) ?: null : null,
            ]);
        }

        Cache::forget(PageSeo::CACHE_KEY);

        return redirect()->route('page-seo.index')->with('success', 'Pengaturan SEO halaman berhasil disimpan.');
    }
}
