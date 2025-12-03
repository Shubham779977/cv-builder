<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cv; // adjust namespace
use Illuminate\Support\Str;

class CvPdfController extends Controller
{
    public function download($id, Request $req)
    {
        $cv = Cv::with('template')->findOrFail($id);
        // die();
        
        // 1) Normalize/shape blocks server side (optional—agar already shaped hain to skip)
        $rawBlocks = $cv->blocks ?? [];

        \Log::info($rawBlocks);
        $blocks = $this->normalizeBlocks($cv->blocks);
        $cv->blocks = $blocks;
        \Log::info($cv->blocks);
        // 2) CSS path from DB (per-CV / per-template)
        $templateCssPath = $cv->template_css_file_path ?? optional($cv->template)->template_css_file_path;
        
        // 3) Render HTML
        $html = view('cv.pdf', [
            'cv' => $cv,
            'templateCssPath' => $templateCssPath,
            ])->render();
            // dd($html);
            
        // 4) Build PDF
        $pdf = app('snappy.pdf.wrapper');
        $pdf->loadHTML($html)
            ->setOption('encoding', 'UTF-8')
            ->setOption('print-media-type', true)
            ->setOption('enable-local-file-access', true) // local css/images
            ->setOption('page-size', 'A4')
            ->setOption('margin-top', '10mm')
            ->setOption('margin-right', '10mm')
            ->setOption('margin-bottom', '10mm')
            ->setOption('margin-left', '10mm');

        $filename = ($cv->name ?? $cv->title ?? 'CV').'.pdf';
        return $pdf->download($filename);
        // return $html;
    }

    private function normalizeBlocks($blocks)
{
    $out = [];

    foreach ($blocks as $block) {
        $type = $block->block_type ?? null;
        $data = $block->block_data ?? null;

        if (!$type || !$data) {
            continue;
        }

        // Decode JSON safely
        $decoded = json_decode($data, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            continue; // skip invalid
        }

        // Flatten single nested arrays
        if (is_array($decoded) && isset($decoded[0]) && is_array($decoded[0])) {
            $decoded = $decoded[0];
        }

        // Store by block_type
        $out[$type] = $decoded;
    }

    return $out;
}




}
