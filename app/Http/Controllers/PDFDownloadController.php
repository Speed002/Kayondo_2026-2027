<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Motor;
use App\Models\Referee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PDFDownloadController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function generateEnglishPDF(Motor $motor)
    {
        return $this->download('pdf.english', $motor, 'english-agreement');
    }

    public function generateLugandaPDF(Motor $motor)
    {
        return $this->download('pdf.luganda', $motor, 'luganda-agreement');
    }

    public function generateTakeOverForm(Motor $motor)
    {
        return $this->download('pdf.take_over_form', $motor, 'take-over-form');
    }

    public function generateOnlineHirerForm(Motor $motor)
    {
        return $this->download('pdf.online_hirer_form', $motor, 'online-hirer-form');
    }

    /**
     * Render one of the document templates for a motor and its matching
     * loan / referee records (linked by common_set_key).
     */
    protected function download(string $view, Motor $motor, string $suffix)
    {
        $motor->loadMissing('client');
        $key = $motor->common_set_key;

        // DomPDF caches the bundled PT fonts here; it cannot create the folder itself.
        File::ensureDirectoryExists(storage_path('fonts'));

        $pdf = Pdf::setOption('fontHeightRatio', 0.9) // PT fonts: keep each section on one sheet
            ->loadView($view, [
                'client'  => $motor->client,
                'motor'   => $motor,
                'referee' => Referee::where('common_set_key', $key)->first(),
                'loan'    => Loan::where('common_set_key', $key)->first(),
            ])
            ->setPaper('a4');

        $this->addPageNumbers($pdf);

        $name = Str::slug($motor->client->name ?? 'client') . '-' . $suffix . '.pdf';

        return $pdf->download($name);
    }

    /**
     * Draw "1 / 9" on the bottom border of every page (numbers only, so the
     * document wording is untouched). Drawn after layout, so it never moves text.
     */
    protected function addPageNumbers($pdf): void
    {
        $pdf->render();

        $pdf->getDomPDF()->getCanvas()->page_script(function ($page, $count, $canvas, $metrics) {
            $font = $metrics->getFont('PT Sans') ?? $metrics->getFont('DejaVu Sans');
            $size = 8;
            $text = $page . ' / ' . $count;
            $width = $metrics->getTextWidth($text, $font, $size);
            $x = ($canvas->get_width() - $width) / 2;
            $y = $canvas->get_height() - 11.34; // on the outer frame line (4mm from the edge)

            $canvas->filled_rectangle($x - 6, $y - 5, $width + 12, 10, [1, 1, 1]);
            $canvas->text($x, $y - $size / 2 - 1, $text, $font, $size, [0.145, 0.275, 0.376]);
        });
    }
}
