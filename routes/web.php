<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvPdfController;
use App\Http\Controllers\api\CoverLetterController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/cv/{id}/pdf', [\App\Http\Controllers\CvPdfController::class, 'download']);



Route::get('/', function () {
    return view('welcome');
});
Route::get('/debug/mpdf', function () {
    if (ob_get_length()) { @ob_end_clean(); }
    $mpdf = new \Mpdf\Mpdf(['format' => 'A4', 'tempDir' => storage_path('app/mpdf')]);
    $mpdf->WriteHTML('<div style="font-family: DejaVu Sans; font-size: 14pt">Hello, single page</div>');
    return response($mpdf->Output('', 'S'), 200, ['Content-Type' => 'application/pdf']);
});

// routes/web.php
Route::post('/cv/pdf-from-html', [\App\Http\Controllers\CvPdfController::class, 'fromHtml']);

// routes/web.php
Route::get('/{any}', function () {
    return view('app'); // app.blade.php me Vue mount hoga
})->where('any', '.*');

Route::get('/api/cover-letter/download/{id}', [CoverLetterController::class, 'download']);
