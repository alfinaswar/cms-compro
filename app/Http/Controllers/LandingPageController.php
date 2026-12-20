<?php

namespace App\Http\Controllers;

use App\Models\ClientLogo;
use App\Models\MasterKantor;
use App\Models\MasterProduk;
use App\Models\HalamanSolusi;
use App\Models\HeroSlider;
use App\Models\KeyFigures;
use App\Models\PengaturanWebsite;
use App\Models\SecurityTier;
use App\Models\WhyChooseUs;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Di controller yang handle landing page
    public function index()
    {
        $heroSliders = HeroSlider::where('Status', 1)
            ->orderBy('Urutan', 'asc')
            ->get();
        // dd($heroSliders);
        $websiteSettings = PengaturanWebsite::first();
        $KeyFigures = KeyFigures::get();
        $Solution = HalamanSolusi::with(['translations', 'details.translations'])->get();
        $Why = WhyChooseUs::with('translations')
            ->where('Status', 1)
            ->where(function ($q) {
                $q->where('Tipe', 'keunggulan')->orWhereNull('Tipe');
            })
            ->orderBy('Urutan', 'asc')
            ->get();
        $Capabilities = WhyChooseUs::with('translations')
            ->where('Status', 1)
            ->where('Tipe', 'kapabilitas')
            ->orderBy('Urutan', 'asc')
            ->get();
        $securityTiers = SecurityTier::where('Status', 1)
            ->orderBy('Urutan', 'asc')
            ->with('translations')
            ->get();
        $logo = ClientLogo::with('details')->get();
        $masterProdukList = MasterProduk::whereNull('parent_id')
            ->where('StatusAktif', true)
            ->with(['activeChildren' => function ($q) {
                $q->with('activeChildren');
            }])
            ->orderBy('Urutan', 'asc')
            ->get();
        $kantorUtama = MasterKantor::where('Status', 'Aktif')
            ->where('TipeKantor', 'Pusat')
            ->first() ?? MasterKantor::where('Status', 'Aktif')->first();

        return view('frontend.main-alt', compact('logo', 'heroSliders', 'websiteSettings', 'KeyFigures', 'Solution', 'Why', 'Capabilities', 'securityTiers', 'masterProdukList', 'kantorUtama'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
