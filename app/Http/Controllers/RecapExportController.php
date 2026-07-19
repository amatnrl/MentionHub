<?php

namespace App\Http\Controllers;

use App\Exports\RecapExport;
use App\Http\Requests\RecapExportRequest;
use App\Support\RecapCalculator;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\LaravelPdf\Facades\Pdf;
use Spatie\LaravelPdf\PdfBuilder;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RecapExportController extends Controller
{
    public function pdf(RecapExportRequest $request): PdfBuilder
    {
        $periodType = $request->periodType();
        $anchorDate = $request->anchorDate();

        $summary = RecapCalculator::summarize(Auth::id(), $periodType, $anchorDate);
        $label = RecapCalculator::periodLabel($periodType, $anchorDate);

        return Pdf::view('pdf.recap', [
            'summary' => $summary,
            'label' => $label,
            'user' => Auth::user(),
        ])
            ->withBrowsershot(function ($browsershot) {
                if ($nodeBinary = config('browsershot.node_binary')) {
                    $browsershot->setNodeBinary($nodeBinary);
                }

                if ($chromePath = config('browsershot.chrome_path')) {
                    $browsershot->setChromePath($chromePath);
                }

                $browsershot->noSandbox();
            })
            ->name('rekap-'.$anchorDate.'.pdf')
            ->download();
    }

    public function excel(RecapExportRequest $request): BinaryFileResponse
    {
        return Excel::download(
            new RecapExport(Auth::id(), $request->periodType(), $request->anchorDate()),
            'rekap-'.$request->anchorDate().'.xlsx'
        );
    }
}
