<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DroneDataController;
use App\Http\Controllers\EisController;
use App\Http\Controllers\EmarrisDataController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\GisController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SmartAssessmentDataController;
use App\Http\Controllers\SmartLicenseController;
use App\Http\Controllers\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/gis/geojson', [GisController::class, 'geojson'])->name('gis.geojson');
    Route::get('/gis/wfs', [GisController::class, 'wfs'])->name('gis.wfs');
});

Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(['auth', 'superadmin'])
    ->name('admin.dashboard');

Route::put('/admin/access/{user}', [AdminController::class, 'updateAccess'])
    ->middleware(['auth', 'superadmin'])
    ->name('admin.access.update');

Route::post('/admin/access', [AdminController::class, 'store'])
    ->middleware(['auth', 'superadmin'])
    ->name('admin.access.store');

Route::post('/admin/access/delete', [AdminController::class, 'destroy'])
    ->middleware(['auth', 'superadmin'])
    ->name('admin.access.destroy');

Route::get('/eis', [EisController::class, 'index'])
    ->middleware(['auth', 'module:eis'])
    ->name('eis');

Route::get('/eis/report', [EisController::class, 'report'])
    ->middleware(['auth', 'module:eis'])
    ->name('eis.report');

Route::prefix('eis/report')->middleware(['auth', 'module:eis'])->group(function () {
    Route::post('/options', [EisController::class, 'reportOptions'])->name('eis.report.options');
    Route::post('/data', [EisController::class, 'reportData'])->name('eis.report.data');
    Route::post('/export/{format}', [EisController::class, 'reportExport'])
        ->whereIn('format', ['pdf', 'excel'])
        ->name('eis.report.export');
});

Route::prefix('license')->middleware(['auth', 'module:license'])->group(function () {
    Route::get('/', [SmartLicenseController::class, 'index'])->name('license');
    Route::get('/gis', [SmartLicenseController::class, 'gis'])->name('license.gis');
    Route::get('/report', [SmartLicenseController::class, 'report'])->name('license.report');
    Route::post('/report/options', [SmartLicenseController::class, 'reportOptions'])->name('license.report.options');
    Route::post('/report/data', [SmartLicenseController::class, 'reportData'])->name('license.report.data');
    Route::post('/report/export/{format}', [SmartLicenseController::class, 'reportExport'])
        ->whereIn('format', ['pdf', 'excel'])
        ->name('license.report.export');
});

Route::prefix('facility')->middleware(['auth', 'module:facility'])->group(function () {
    Route::get('/', [FacilityController::class, 'index'])->name('facility');
    Route::get('/gis', [FacilityController::class, 'gis'])->name('facility.gis');
    Route::get('/data/sewaan-status-gis', [FacilityController::class, 'sewaanStatusGis'])
        ->name('facility.data.sewaan-status-gis');
    Route::get('/report', [FacilityController::class, 'report'])->name('facility.report');
    Route::post('/report/jenis-harta', [FacilityController::class, 'reportJenisHarta'])->name('facility.report.jenis-harta');
    Route::post('/report/options', [FacilityController::class, 'reportDependentOptions'])->name('facility.report.options');
    Route::post('/report/data', [FacilityController::class, 'reportData'])->name('facility.report.data');
    Route::post('/report/export/{format}', [FacilityController::class, 'reportExport'])
        ->whereIn('format', ['pdf', 'excel'])
        ->name('facility.report.export');
});

// EMARRIS MODULE
Route::get('/emarris', [EmarrisDataController::class, 'page'])
    ->middleware(['auth', 'module:marris'])
    ->name('emarris');

Route::middleware(['auth', 'module:marris'])->prefix('emarris/data')->name('emarris.data.')->group(function () {
    Route::get('/dashboard', [EmarrisDataController::class, 'dashboard'])->name('dashboard');
    Route::get('/layer/{layer}', [EmarrisDataController::class, 'layer'])->name('layer');
    Route::get('/wms', [EmarrisDataController::class, 'wms'])->name('wms');
    Route::get('/report', [EmarrisDataController::class, 'report'])->name('report');
    Route::get('/report-options', [EmarrisDataController::class, 'reportOptions'])->name('report-options');
});

Route::get('/emarris/gis', fn () => view('emarris-module.gis.gis'))
    ->middleware(['auth', 'module:marris'])->name('emarris.gis');
Route::get('/emarris/gis/bonggol', fn () => view('emarris-module.gis.bonggol'))
    ->middleware(['auth', 'module:marris'])->name('emarris.gis.bonggol');
Route::get('/emarris/gis/papan-tanda', fn () => view('emarris-module.gis.papan-tanda'))
    ->middleware(['auth', 'module:marris'])->name('emarris.gis.papan-tanda');
Route::get('/emarris/gis/tiang-lampu', fn () => view('emarris-module.gis.tiang-lampu'))
    ->middleware(['auth', 'module:marris'])->name('emarris.gis.tiang-lampu');
Route::get('/emarris/laporan', fn () => view('emarris-module.laporan.report'))
    ->middleware(['auth', 'module:marris'])->name('emarris.laporan');
Route::get('/emarris/laporan/statistik', fn () => view('emarris-module.laporan.statistik'))
    ->middleware(['auth', 'module:marris'])->name('emarris.laporan.statistik');

// SMART ASSESSMENT MODULE
Route::get('/smartassessment', fn () => view('smart-assessment-module.smartassessment'))
    ->middleware(['auth', 'module:assessment'])->name('smartassessment');

Route::middleware(['auth', 'module:assessment'])->prefix('smartassessment/data')->name('smartassessment.data.')->group(function () {
    Route::get('/config', [SmartAssessmentDataController::class, 'config'])->name('config');
    Route::get('/dashboard', [SmartAssessmentDataController::class, 'dashboard'])->name('dashboard');
    Route::get('/search', [SmartAssessmentDataController::class, 'search'])->name('search');
    Route::get('/status-bayaran-gis', [SmartAssessmentDataController::class, 'statusBayaranGis'])->name('status-bayaran-gis');
    Route::get('/kawasan-operasi', [SmartAssessmentDataController::class, 'kawasanOperasiBoundary'])->name('kawasan-operasi');
    Route::get('/lot-snap', [SmartAssessmentDataController::class, 'lotSnap'])->name('lot-snap');
    Route::post('/taksiran-point', [SmartAssessmentDataController::class, 'saveTaksiranPoint'])->name('taksiran-point');
    Route::put('/premis/{id}', [SmartAssessmentDataController::class, 'updatePremis'])->name('premis.update');
    Route::delete('/premis/{id}', [SmartAssessmentDataController::class, 'deletePremis'])->name('premis.delete');
    Route::get('/penilaian-epbt', [SmartAssessmentDataController::class, 'penilaianEpbt'])->name('penilaian-epbt');
    Route::match(['get', 'post'], '/penilaian-epbt-batch', [SmartAssessmentDataController::class, 'penilaianEpbtBatch'])->name('penilaian-epbt-batch');
    Route::get('/layer/{layer}', [SmartAssessmentDataController::class, 'layer'])->name('layer');
    Route::get('/wms', [SmartAssessmentDataController::class, 'wms'])->name('wms');
    Route::get('/statistics', [SmartAssessmentDataController::class, 'statistics'])->name('statistics');
    Route::get('/report', [SmartAssessmentDataController::class, 'report'])->name('report');
    Route::get('/report-options', [SmartAssessmentDataController::class, 'reportOptions'])->name('report-options');
    Route::get('/report-filter-options', [SmartAssessmentDataController::class, 'reportFilterOptions'])->name('report-filter-options');
});

Route::get('/smartassessment/gis', fn () => view('smart-assessment-module.gis.gis'))
    ->middleware(['auth', 'module:assessment'])->name('smartassessment.gis');
Route::get('/smartassessment/gis/premis', fn () => view('smart-assessment-module.gis.premis'))
    ->middleware(['auth', 'module:assessment'])->name('smartassessment.gis.premis');
Route::get('/smartassessment/gis/cukai', fn () => view('smart-assessment-module.gis.cukai'))
    ->middleware(['auth', 'module:assessment'])->name('smartassessment.gis.cukai');
Route::get('/smartassessment/gis/mukim', fn () => view('smart-assessment-module.gis.mukim'))
    ->middleware(['auth', 'module:assessment'])->name('smartassessment.gis.mukim');
Route::get('/smartassessment/laporan', fn () => view('smart-assessment-module.laporan.report'))
    ->middleware(['auth', 'module:assessment'])->name('smartassessment.laporan');
Route::get('/smartassessment/laporan/statistik', fn () => view('smart-assessment-module.laporan.statistik'))
    ->middleware(['auth', 'module:assessment'])->name('smartassessment.laporan.statistik');

// DRONE DATA MODULE
Route::get('/dronedata', [DroneDataController::class, 'page'])
    ->middleware(['auth', 'module:drone'])
    ->name('dronedata');
Route::get('/dronedata/data/dashboard', [DroneDataController::class, 'dashboard'])
    ->middleware(['auth', 'module:drone'])
    ->name('dronedata.data.dashboard');
Route::get('/dronedata/data/wms', [DroneDataController::class, 'wms'])
    ->middleware(['auth', 'module:drone'])
    ->name('dronedata.data.wms');
Route::get('/dronedata/data/aerial-view', [DroneDataController::class, 'aerialView'])
    ->middleware(['auth', 'module:drone'])
    ->name('dronedata.data.aerial-view');
Route::get('/dronedata/data/kawasan-operasi', [DroneDataController::class, 'kawasanOperasiBoundary'])
    ->middleware(['auth', 'module:drone'])
    ->name('dronedata.data.kawasan-operasi');
Route::get('/dronedata/gis', fn () => redirect()->route('dronedata'))
    ->middleware(['auth', 'module:drone'])->name('dronedata.gis');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/telegram/webhook', TelegramWebhookController::class)
    ->name('telegram.webhook');

require __DIR__.'/auth.php';
