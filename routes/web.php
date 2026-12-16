<?php

use App\Http\Controllers\Admin\ComplaintFlowController;
use App\Http\Controllers\Admin\ComplaintMechanismController;
use App\Http\Controllers\Admin\ComplaintWbsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationalVideoController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\OperatingHourController;
use App\Http\Controllers\Admin\OrganizationStructureController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\QuickButtonController;
use App\Http\Controllers\Admin\SambutanController;
use App\Http\Controllers\Admin\ServiceCharterController as AdminServiceCharterController;
use App\Http\Controllers\Admin\ServiceQualityController;
use App\Http\Controllers\Admin\ServiceStandardController as AdminServiceStandardController;
use App\Http\Controllers\Admin\ServiceTypeController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\SkmInfographicController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\ServiceStandardController;
use Illuminate\Support\Facades\Route;
use App\Models\ServiceType;

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita', [\App\Http\Controllers\NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [\App\Http\Controllers\NewsController::class, 'show'])->name('news.show');
Route::get('/galeri', [\App\Http\Controllers\GalleryController::class, 'index'])->name('gallery.index');
Route::get('/alur-pengaduan', [PageController::class, 'complaintFlow'])->name('complaint-flow');
Route::get('/mekanisme-pengaduan', [PageController::class, 'complaintMechanism'])->name('complaint-mechanism');

// Tentang Kami
Route::get('/profil', [PageController::class, 'profile'])->name('profile');
Route::get('/visi-misi', [PageController::class, 'visionMission'])->name('vision-mission');
Route::get('/struktur-organisasi', [PageController::class, 'organizationStructure'])->name('organization-structure');

// Layanan
Route::get('/jenis-layanan', [PageController::class, 'serviceTypes'])->name('service-types.index');
Route::get('/jenis-layanan/{slug}', function (string $slug) {
    $service = ServiceType::where('slug', $slug)
        ->where('status', true)
        ->firstOrFail();

    $otherServices = ServiceType::where('status', true)
        ->where('id', '!=', $service->id)
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    return view('public.service-types.show', compact('service', 'otherServices'));
})->name('service-types.show');

// Standar Layanan
Route::get('/maklumat-layanan', [PageController::class, 'serviceCharter'])->name('service-charter');
Route::get('/mutu-pelayanan', [PageController::class, 'serviceQuality'])->name('service-quality');
Route::get('/standar-layanan', [ServiceStandardController::class, 'index'])->name('service-standards.index');
Route::get('/standar-layanan/{slug}', [ServiceStandardController::class, 'show'])->name('service-standards.show');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Dashboard Admin ----------
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 1. BERANDA
    // Carousel (4 slot)
    Route::get('/sliders', [SliderController::class, 'index'])->name('sliders.index');
    Route::post('/sliders/{position}', [SliderController::class, 'upsert'])
        ->whereIn('position', [1, 2, 3, 4])->name('sliders.upsert');
    Route::delete('/sliders/{position}', [SliderController::class, 'destroy'])
        ->whereIn('position', [1, 2, 3, 4])->name('sliders.destroy');

    // 3 Tombol di Bawah Carousel (BARU)
    Route::get('/tombol-beranda', [QuickButtonController::class, 'edit'])->name('quick-buttons.edit');
    Route::put('/tombol-beranda', [QuickButtonController::class, 'update'])->name('quick-buttons.update');

    // Sambutan Kepala Puskesmas
    Route::get('/sambutan', [SambutanController::class, 'edit'])->name('sambutan.edit');
    Route::put('/sambutan', [SambutanController::class, 'update'])->name('sambutan.update');

    // Video Edukasi
    Route::get('/video-edukasi', [EducationalVideoController::class, 'index'])->name('videos.index');
    Route::post('/video-edukasi', [EducationalVideoController::class, 'store'])->name('videos.store');
    Route::put('/video-edukasi/{video}', [EducationalVideoController::class, 'update'])->name('videos.update');
    Route::delete('/video-edukasi/{video}', [EducationalVideoController::class, 'destroy'])->name('videos.destroy');

    // Kontak, Sosial Media & Logo
    Route::get('/pengaturan-beranda', [SiteSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan-beranda', [SiteSettingController::class, 'update'])->name('settings.update');

    // Infografis SKM (tetap dipertahankan jika sewaktu-waktu diakses)
    Route::get('/infografis-skm', [SkmInfographicController::class, 'index'])->name('skm.index');
    Route::post('/infografis-skm', [SkmInfographicController::class, 'store'])->name('skm.store');
    Route::delete('/infografis-skm/{skm}', [SkmInfographicController::class, 'destroy'])->name('skm.destroy');

    // 2. PROFIL (Dipecah 4 sub-menu)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profiles.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profiles.update');

    Route::get('/profil/tentang', [ProfileController::class, 'editProfil'])->name('profiles.tentang.edit');
    Route::put('/profil/tentang', [ProfileController::class, 'updateProfil'])->name('profiles.tentang.update');

    Route::get('/profil/visi-misi', [ProfileController::class, 'editVisiMisi'])->name('profiles.visi-misi.edit');
    Route::put('/profil/visi-misi', [ProfileController::class, 'updateVisiMisi'])->name('profiles.visi-misi.update');

    Route::get('/profil/tata-nilai', [ProfileController::class, 'editTataNilai'])->name('profiles.tata-nilai.edit');
    Route::put('/profil/tata-nilai', [ProfileController::class, 'updateTataNilai'])->name('profiles.tata-nilai.update');

    Route::get('/profil/struktur', [ProfileController::class, 'editStruktur'])->name('profiles.struktur.edit');
    Route::put('/profil/struktur', [ProfileController::class, 'updateStruktur'])->name('profiles.struktur.update');

    Route::get('/struktur-organisasi', [OrganizationStructureController::class, 'index'])->name('organization-structures.index');
    Route::put('/struktur-organisasi', [OrganizationStructureController::class, 'update'])->name('organization-structures.update');

    // 3. LAYANAN
    // Jam pelayanan
    Route::get('/jam-pelayanan', [OperatingHourController::class, 'edit'])->name('hours.edit');
    Route::put('/jam-pelayanan', [OperatingHourController::class, 'update'])->name('hours.update');

    // Jenis Layanan
    Route::get('/jenis-layanan', [ServiceTypeController::class, 'index'])->name('service-types.index');
    Route::get('/jenis-layanan/create', [ServiceTypeController::class, 'create'])->name('service-types.create');
    Route::post('/jenis-layanan', [ServiceTypeController::class, 'store'])->name('service-types.store');
    Route::get('/jenis-layanan/{serviceType}/edit', [ServiceTypeController::class, 'edit'])->name('service-types.edit');
    Route::put('/jenis-layanan/{serviceType}', [ServiceTypeController::class, 'update'])->name('service-types.update');
    Route::delete('/jenis-layanan/{serviceType}', [ServiceTypeController::class, 'destroy'])->name('service-types.destroy');
    Route::post('/jenis-layanan/{serviceType}/toggle-status', [ServiceTypeController::class, 'toggleStatus'])->name('service-types.toggle-status');
    Route::post('/jenis-layanan/reorder', [ServiceTypeController::class, 'reorder'])->name('service-types.reorder');

    // Maklumat Layanan
    Route::get('/maklumat-layanan', [AdminServiceCharterController::class, 'edit'])->name('service-charters.edit');
    Route::put('/maklumat-layanan', [AdminServiceCharterController::class, 'update'])->name('service-charters.update');

    // Mutu Pelayanan
    Route::get('/mutu-pelayanan', [ServiceQualityController::class, 'edit'])->name('service-qualities.edit');
    Route::put('/mutu-pelayanan', [ServiceQualityController::class, 'update'])->name('service-qualities.update');

    // 4. STANDAR LAYANAN
    Route::get('/standar-layanan', [AdminServiceStandardController::class, 'edit'])->name('service-standards.index');
    Route::put('/standar-layanan', [AdminServiceStandardController::class, 'update'])->name('service-standards.update');

    // 5. BERITA
    Route::resource('news', AdminNewsController::class)->except('show');

    // 6. GALERI
    Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
    Route::post('/galeri', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/galeri/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

    // 7. PENGADUAN
    // WBS (BARU)
    Route::get('/pengaduan-wbs', [ComplaintWbsController::class, 'edit'])->name('complaint-wbs.edit');
    Route::put('/pengaduan-wbs', [ComplaintWbsController::class, 'update'])->name('complaint-wbs.update');

    // Alur Pengaduan
    Route::get('/alur-pengaduan', [ComplaintFlowController::class, 'edit'])->name('complaint-flow.edit');
    Route::put('/alur-pengaduan', [ComplaintFlowController::class, 'update'])->name('complaint-flow.update');

    // Mekanisme Pengaduan
    Route::get('/mekanisme-pengaduan', [ComplaintMechanismController::class, 'edit'])->name('complaint-mechanism.edit');
    Route::put('/mekanisme-pengaduan', [ComplaintMechanismController::class, 'update'])->name('complaint-mechanism.update');
});