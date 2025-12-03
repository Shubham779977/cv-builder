<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use App\Models\Cv;
use App\Models\Block;

class CvController extends Controller
{
    public function userCv($userId)
{
    $cvs = Cv::with(['template', 'blocks'])
            ->where('user_id', $userId)
            ->get();

    return response()->json([
        'cvs' => $cvs
    ]);
}


    // Create a new CV
   public function store(Request $request)
{
    $request->validate([
        'template_id' => 'required|exists:templates,id',
        'cv_name' => 'required|string|max:255',
    ]);

    $cv = Cv::create([
        'template_id' => $request->template_id,
        'cv_name' => $request->cv_name,
        'user_id' => auth()->id() ?? 1, // fallback
    ]);

    // 🧱 Prevent foreach on null
    $blocks = $request->input('blocks', []);

    foreach ($blocks as $block) {
        Block::create([
            'cv_id' => $cv->id,
            'block_type' => $block['block_type'] ?? '',
            'block_data' => json_encode($block['block_data'] ?? []),
            'block_order' => $block['block_order'] ?? 0,
        ]);
    }

    return response()->json([
        'message' => 'CV created successfully',
        'cv' => $cv,
    ]);
}





public function show($id)
{
    $cv = Cv::with(['template','blocks'])->find($id);

    if (!$cv) {
        return response()->json(['error' => 'CV not found'], 404);
    }

    // convert block_data JSON string → array
    $cv->blocks->transform(function($block) {
        $block->block_data = json_decode($block->block_data, true);
        return $block;
    });

    return response()->json($cv);
}

    // Update CV
    public function update(Request $request, $id)
{
    $cv = CV::findOrFail($id);

    // Case 1: Sirf cv_name update
    if ($request->has('cv_name') && !$request->has('blocks') && !$request->has('template_id')) {
        $cv->update(['cv_name' => $request->cv_name]);  // 👈 direct update

        return response()->json([
            'message' => 'CV name updated successfully',
            'cv_name' => $cv->cv_name
        ]);
    }

    // Case 2: Full CV update
    $request->validate([
        'template_id' => 'required|exists:templates,id',
        'blocks' => 'required|array',
    ]);

    $cv->blocks()->delete();

    $cv->update([
        'template_id' => $request->template_id,
        'cv_name'     => $request->cv_name ?? $cv->cv_name, // 👈 naam bhi update ho jaye
    ]);

    foreach ($request->blocks as $index => $block) {
        $cv->blocks()->create([
            'block_type'  => $block['block_type'],
            'block_order' => $block['block_order'],
            'block_data'  => is_array($block['block_data'])
                ? json_encode($block['block_data'])
                : $block['block_data'],
            'block_title' => $request->block_title ?? $block->block_title,
        ]);
    }

    return response()->json(['message' => 'CV updated successfully']);
}



    // Delete CV
    public function destroy($id)
{
    try {
        $cv = CV::findOrFail($id);
        $cv->blocks()->delete(); // remove blocks first
        $cv->delete(); // then delete cv
        return response()->json(['message' => 'CV deleted successfully']);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
public function downloadPdf($id)
    {
        // Disable debugbar/injections
        if (class_exists(\Debugbar::class)) { try { \Debugbar::disable(); } catch (\Throwable $e) {} }

        $cv = Cv::with(['template','blocks'])->findOrFail($id); 

        // --- Normalize blocks into a keyed array the Blade expects ---
        $blocks = $this->normalizeBlocks($cv->blocks);

        // Minimal CSS (local files only)
        $css = '';
        $paths = [
            public_path('front/css/palak.css'), // adjust if needed
        ];
        if (!empty($cv->template?->template_css_file_path)) {
            $paths[] = public_path(ltrim($cv->template->template_css_file_path,'/'));
        }
        foreach ($paths as $p) {
            if ($p && file_exists($p)) { $css .= "\n".@file_get_contents($p); }
        }

        // Render Blade -> pure HTML (no Vue/JS)
        $html = view('cv.pdf', [
            'cv'     => $cv,
            'blocks' => $blocks, // pass normalized
        ])->render();

        // Guard: never feed empty to mPDF
        if (trim(strip_tags($html)) === '') {
            $html = '<h1>CV is empty</h1><p>No content available.</p>';
        }

        // mPDF config
        $mpdf = new Mpdf([
            'format' => 'A4',
            'margin_left' => 12, 'margin_right' => 12,
            'margin_top'  => 12, 'margin_bottom' => 12,
            'tempDir' => storage_path('app/mpdf_tmp'),
        ]);
        $mpdf->autoLangToFont = true;
        $mpdf->autoScriptToLang = true;
        $mpdf->useSubstitutions = true;
        // $mpdf->showImageErrors = true; // helpful while debugging

        // Write
        $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

        // Clean any stray output (BOM/whitespace) before sending binary
        while (@ob_get_level() > 0) { @ob_end_clean(); }

        $bytes = $mpdf->Output('', 'S');
        // Debug dumps if needed:
        // file_put_contents(storage_path('logs/_pdf_debug.html'), $html);
        // file_put_contents(storage_path('logs/_pdf_debug.pdf'), $bytes);

        $filename = preg_replace('/[^\w\-.]+/', '_', $cv->name ?? $cv->title ?? 'CV') . '.pdf';

        return response($bytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Content-Transfer-Encoding' => 'binary',
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'private, must-revalidate, max-age=0',
            'Pragma' => 'public',
        ]);
    }

    /**
     * Turn whatever $cv->blocks is into:
     * [
     *   'personal_details' => ['full_name'=>..., 'email'=>...],
     *   'summary'          => ['text'=>...],
     *   'experience'       => [ {title,company,start,end,summary,bullets:[...]} , ... ],
     *   ...
     * ]
     */
    private function normalizeBlocks($raw)
    {
        // Case 1: already array (good)
        if (is_array($raw)) return $raw;

        // Case 2: JSON string in DB
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        // Case 3: Eloquent relation/Collection like [{block_type, block_data}, ...]
        if ($raw instanceof \Illuminate\Support\Collection) { $raw = $raw->all(); }
        if (is_array($raw) && isset($raw[0]) && is_array($raw[0])) {
            $out = [];
            foreach ($raw as $row) {
                $type = $row['block_type'] ?? $row['type'] ?? null;
                $data = $row['block_data'] ?? $row['data'] ?? null;

                // If data is JSON string
                if (is_string($data)) {
                    $try = json_decode($data, true);
                    if (json_last_error() === JSON_ERROR_NONE) $data = $try;
                }

                if (!$type) continue;
                // Experience/Education often need to aggregate multiple items
                if (in_array($type, ['experience','education','certificates','skills','profdevelopment'])) {
                    $out[$type] = $out[$type] ?? [];
                    // If $data itself looks like a list, merge it; else push single
                    if (is_array($data) && array_is_list($data)) {
                        $out[$type] = array_merge($out[$type], $data);
                    } else {
                        $out[$type][] = $data;
                    }
                } else {
                    $out[$type] = $data;
                }
            }
            // Ensure skills/certificates are flat lists of strings
            if (!empty($out['skills']) && !array_is_list($out['skills'])) {
                $out['skills'] = array_values(array_filter($out['skills']));
            }
            if (!empty($out['certificates']) && !array_is_list($out['certificates'])) {
                $out['certificates'] = array_values(array_filter($out['certificates']));
            }
            return $out;
        }

        // Fallback
        return [];
    }

//     public function updateBlockTitle(Request $request, $id)
// {
// $request->validate(['block_title' => 'nullable|string|max:255']);
// $block = Block::findOrFail($id);
// $block->block_title = $request->block_title;
// $block->save();
// return response()->json(['success'=>true,'block'=>$block]);
// }
}
