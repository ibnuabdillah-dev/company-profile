<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('id', 'asc')->get();

        return view('admin.reports.index', compact('services'));
    }

    public function exportPdf()
    {
        $services = Service::orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact('services'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-produk-layanan.pdf');
    }
}