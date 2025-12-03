<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use App\Models\CoverLetter;
use Illuminate\Support\Facades\Auth;

class CoverLetterController extends Controller
{
    public function index()
    {
        $userId = 1;
        $letters = CoverLetter::where('user_id', $userId)->get();

        return response()->json($letters);
    }

    public function store(Request $request)
{
    $request->validate([
        'cv_id' => 'nullable|exists:cvs,id',
        'cover_letter' => 'required|string',
        'cover_letter_name' => 'nullable|string|max:255',
    ]);

    $coverLetter = CoverLetter::create([
        'cv_id' => $request->cv_id,
        'cover_letter' => $request->cover_letter,
        'cover_letter_name' => $request->cover_letter_name ?? 'Untitled Cover Letter',
    ]);

    return response()->json([
        'message' => 'Cover Letter saved successfully',
        'id' => $coverLetter->id,
        'cover_letter_name' => $coverLetter->cover_letter_name
    ]);
}

public function update(Request $request, $id)
{
    $request->validate([
        'cover_letter_name' => 'required|string|max:255',
    ]);

    $coverLetter = CoverLetter::findOrFail($id);
    $coverLetter->cover_letter_name = $request->cover_letter_name;
    $coverLetter->save();

    return response()->json(['message' => 'Cover letter name updated successfully']);
}



    public function destroy($id)
{
    $coverLetter = CoverLetter::find($id);

    if (!$coverLetter) {
        return response()->json([
            'message' => 'Cover Letter not found'
        ], 404);
    }

    $coverLetter->delete();

    return response()->json([
        'message' => 'Cover Letter deleted successfully'
    ], 200);
}

public function download($id)
{
    $coverLetter = CoverLetter::findOrFail($id);

    // Cover letter ka content (plain text ya generated text)
    $content = $coverLetter->cover_letter;

    // ✅ HTML template wrap
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; }
            .cover-letter-wrap { padding: 20px; }
            .letter-title { font-size: 22px; font-weight: bold; margin-bottom: 10px; }
            .letter-body { margin-top: 20px; white-space: pre-line; }
        </style>
    </head>
    <body>
        <div class="cover-letter-wrap">
            <div class="letter-body">' . nl2br(e($content)) . '</div>
        </div>
    </body>
    </html>
    ';

    $mpdf = new \Mpdf\Mpdf();
    $mpdf->WriteHTML($html);
    return response($mpdf->Output("cover_letter_$id.pdf", "S"))
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="cover_letter_'.$id.'.pdf"');
}



}
