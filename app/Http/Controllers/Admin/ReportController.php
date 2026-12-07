<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Outlet;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display the outlet report preview page.
     */
    public function outlets(Request $request): View
    {
        $selectedCity = $request->string('city')->toString();
        $cities = Outlet::query()->select('city')->distinct()->orderBy('city')->pluck('city');

        $outlets = Outlet::query()
            ->when($selectedCity !== '', fn ($query) => $query->where('city', $selectedCity))
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        return view('admin.reports.outlets', compact('outlets', 'cities', 'selectedCity'));
    }

    /**
     * Export the outlet report to a downloadable PDF using DomPDF.
     */
    public function outletsPdf(Request $request): Response
    {
        $selectedCity = $request->string('city')->toString();

        $outlets = Outlet::query()
            ->when($selectedCity !== '', fn ($query) => $query->where('city', $selectedCity))
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        $profile = CompanyProfile::where('is_active', true)->first()
            ?? CompanyProfile::latest()->first();

        $generatedAt = now()->format('d M Y H:i');

        $pdf = Pdf::loadView('admin.reports.outlets-pdf', [
            'outlets' => $outlets,
            'profile' => $profile,
            'selectedCity' => $selectedCity,
            'generatedAt' => $generatedAt,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-outlet-gioi-group.pdf');
    }
}
