<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\api\CountryController;
use App\Http\Controllers\api\TemplateController;
use App\Http\Controllers\api\CvController;
use App\Http\Controllers\api\BlockController;
use App\Http\Controllers\api\CoverLetterController;
use App\Http\Controllers\CvPdfController;
use App\Http\Controllers\AiController;
use App\Models\CV;
use App\Models\Block;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('countries')->group(function () {
    Route::get('/', [CountryController::class, 'index']); // List all countries
    // Route::post('/', [CountryController::class, 'store']); // Add new country
    // Route::get('/{id}', [CountryController::class, 'show']); // View single country
    // Route::put('/{id}', [CountryController::class, 'update']); // Update country
    // Route::delete('/{id}', [CountryController::class, 'destroy']); // Delete country
});

Route::prefix('templates')->group(function () {
    Route::get('/', [TemplateController::class, 'index']); // List all templates
    Route::post('/', [TemplateController::class, 'store']); // Add new template
    Route::get('/{id}', [TemplateController::class, 'show']); // View single template
    Route::put('/{id}', [TemplateController::class, 'update']); // Update template
    Route::delete('/{id}', [TemplateController::class, 'destroy']); // Delete template
});

Route::prefix('cvs')->group(function () {
    Route::get('/user/{user_id}', [CVController::class, 'userCv']); // Get all CVs of a user
    Route::post('/', [CVController::class, 'store']); // Create CV
    Route::get('/{id}', [CVController::class, 'show']); // Single CV
    Route::put('/{id}', [CVController::class, 'update']); // Update CV
    Route::delete('/{id}', [CVController::class, 'destroy']); // Delete CV
    Route::get('/{id}/pdf', [CvController::class, 'downloadPdf']);
});
Route::get('/cv/{id}', [CvController::class, 'show']);


Route::prefix('blocks')->group(function () {
    Route::get('/template/{template_id}', [BlockController::class, 'index']); // Get blocks by template
    Route::post('/', [BlockController::class, 'store']); // Add block
    Route::get('/{id}', [BlockController::class, 'show']); // Single block
    Route::put('/{id}', [BlockController::class, 'update']); // Update block
    Route::delete('/{id}', [BlockController::class, 'destroy']); // Delete block
});

Route::get('/pdf/hello', function () {
    while (@ob_get_level() > 0) { @ob_end_clean(); }
    $mpdf = new \Mpdf\Mpdf(['tempDir' => storage_path('app/mpdf_tmp')]);
    $mpdf->WriteHTML('<h1>Hello PDF</h1><p>It works!</p>');
    $bytes = $mpdf->Output('', 'S');
    return response($bytes, 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'attachment; filename="hello.pdf"'
    ]);
});

Route::get('/cv/{id}/pdf', [CvPdfController::class, 'download'])
    ->whereNumber('id')
    ->name('cv.pdf');

Route::post('/ai/suggest', [AiController::class, 'suggest']);
Route::post('/ai/rewrite-bullets', [AiController::class, 'rewriteBullets']);
Route::post('/ai/summary', [AiController::class, 'summary']);

Route::get('/cv/{id}', function($id) {
    $cv = CV::findOrFail($id);

    // saare blocks le aao is CV ke
    $blocks = Block::where('cv_id', $id)->get();

    return response()->json([
        'id' => $cv->id,
        'title' => $cv->title,
        'blocks' => $blocks
    ]);
});


Route::post('/ai/tailor-resume', [AiController::class, 'tailorResume']);

// Route::middleware('auth:sanctum')->group(function () {
    Route::get('/cover-letters', [CoverLetterController::class, 'index']);
    // Route::post('/cover-letters', [CoverLetterController::class, 'store']);
    Route::delete('/cover-letters/{id}', [CoverLetterController::class, 'destroy']);
    Route::post('/save-cover-letter', [CoverLetterController::class, 'store']);
// });
Route::put('/cover-letters/{id}', [CoverLetterController::class, 'update']);
Route::get('/cover-letter/download/{id}', [CoverLetterController::class, 'download']);
// Route::patch('/blocks/{id}/title', [CvController:: class, 'updateBlockTitle']);