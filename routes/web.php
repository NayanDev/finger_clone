<?php

use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\TmpController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['web', 'auth']], function () {
    Route::resource('pegawai', PegawaiController::class);
    Route::get('pegawai-api', [PegawaiController::class, 'indexApi'])->name('pegawai.listapi');
    Route::get('pegawai-export-pdf-default', [PegawaiController::class, 'exportPdf'])->name('pegawai.export-pdf-default');
    Route::get('pegawai-export-excel-default', [PegawaiController::class, 'exportExcel'])->name('pegawai.export-excel-default');
    Route::post('pegawai-import-excel-default', [PegawaiController::class, 'importExcel'])->name('pegawai.import-excel-default');


    Route::resource('tmp', TmpController::class);
    Route::get('tmp-api', [TmpController::class, 'indexApi'])->name('tmp.listapi');
    Route::get('tmp-export-pdf-default', [TmpController::class, 'exportPdf'])->name('tmp.export-pdf-default');
    Route::get('tmp-export-excel-default', [TmpController::class, 'exportExcel'])->name('tmp.export-excel-default');
    Route::post('tmp-import-excel-default', [TmpController::class, 'importExcel'])->name('tmp.import-excel-default');
});
