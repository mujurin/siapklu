<?php

use App\Http\Controllers\AuthenticationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GajiController;
use App\Http\Controllers\PotonganController;
use App\Http\Controllers\PangkatController;
use App\Http\Controllers\RealisasiController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\TunkinController;
use App\Http\Controllers\PotonganTunkinController;
use App\Http\Controllers\BukuKasController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\TransaksiKoprasiController;
use App\Http\Controllers\BarangKoprasiController;
use App\Http\Controllers\SimpananController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//ROUTE
Route::prefix('/')->group(function () {
    Route::redirect('/', '/dashboard');

    // Check Authentication
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthenticationController::class, 'auth'])->name('login');
        Route::get('/privacy', [AuthenticationController::class, 'privacy'])->name('privacy');
        Route::post('/authentication', [AuthenticationController::class, 'authentication']);
    });
    // Group Auth
    Route::middleware('auth')->group(function () {
        Route::middleware(['admin'])->group(function () {
            //USERS
            Route::get('/users', [AuthenticationController::class, 'users']);
            Route::delete('/user/delete/{id}', [AuthenticationController::class, 'delete']);
            Route::post('/user/add', [AuthenticationController::class, 'add']);
            Route::post('/user/edit/{id}', [AuthenticationController::class, 'updateUser']);

            //GAJI
            Route::get('/anggota', [GajiController::class, 'index']);
            Route::get('/anggota/detail/{nip}', [GajiController::class, 'detail']);
            Route::get('/anggota/rincian/{nip}/{bulan}/{tahun}', [GajiController::class, 'rincian']);
            Route::get('/anggota/cetak/{nip}/{bulan}/{tahun}', [GajiController::class, 'cetak']);
            Route::post('/importAnggota', [GajiController::class, 'importAnggota']);
            Route::post('/updateAnggota/{nip}', [GajiController::class, 'updateAnggota']);
            Route::get('/unduhgaji', [GajiController::class, 'unduh']);
            Route::post('/anggota/unduh/act', [GajiController::class, 'unduhact']);
            Route::post('/gaji/update_status/{bulan}', [GajiController::class, 'update_status'])->name('gaji.update_status');
            Route::post('/gaji/hapus/{bulan}/{tahun}', [GajiController::class, 'hapus_by_bulan_tahun'])->name('gaji.hapus_by_bulan_tahun');

            //GAJI POT KAT
            Route::get('/potGaji', [GajiController::class, 'potGaji']);
            Route::post('/addpotGaji', [GajiController::class, 'addpotGaji']);

            //TUNKIN KATEGORI
            Route::get('/potTunkin', [TunkinController::class, 'potTunkin']);
            Route::post('/addpotTunkin', [TunkinController::class, 'addpotTunkin']);

            //TUNKIN
            Route::get('/tunkin', [TunkinController::class, 'index'])->name('tunkin.index');
            Route::get('/tunkin/rincian/{nip}/{bulan}/{tahun}', [TunkinController::class, 'rincian']);
            Route::get('/tunkin/rincianMinus/{nip}/{bulan}/{tahun}', [TunkinController::class, 'balance']);
            Route::get('/tunkin/cetak/{nip}/{bulan}/{tahun}', [TunkinController::class, 'cetak']);
            Route::post('/importTunkin', [TunkinController::class, 'importTunkin']);
            Route::post('/saveBalance', [TunkinController::class, 'saveBalance']);
            Route::get('/unduhtunjangan', [TunkinController::class, 'unduh']);
            Route::post('/tunkin/unduh/act', [TunkinController::class, 'unduhact']);
            Route::get('/unduhtunkin', [TunkinController::class, 'unduhtunkin']);
            Route::post('/anggota/unduhtunkin/act', [TunkinController::class, 'unduhtunkinact']);
            Route::post('/tunkin/update_status/{bulan}', [TunkinController::class, 'update_status'])->name('tunkin.update_status');
            Route::post('/tunkin/hapus/{bulan}/{tahun}', [TunkinController::class, 'hapus_by_bulan_tahun'])->name('tunkin.hapus_by_bulan_tahun');

            //POTONGAN
            Route::get('/potongan', [PotonganController::class, 'index']);
            Route::post('/importPotongan', [PotonganController::class, 'importPotongan']);
            Route::delete('/potongan/delete/{bulan}/{tahun}/{jenis_pot}', [PotonganController::class, 'delete']);
            Route::get('/unduhpotongangaji', [PotonganController::class, 'unduh']);
            Route::post('/potongangaji/unduh/act', [PotonganController::class, 'unduhact']);

            //POTONGAN TUNKIN
            Route::get('/tunpot', [PotonganTunkinController::class, 'index']);
            Route::post('/importPotonganTunkin', [PotonganTunkinController::class, 'importPotonganTunkin']);
            Route::delete('/tunpot/delete/{bulan}/{tahun}/{jenis_pot}', [PotonganTunkinController::class, 'delete']);
            Route::get('/unduhpotongan', [PotonganTunkinController::class, 'unduh']);
            Route::post('/potongan/unduh/act', [PotonganTunkinController::class, 'unduhact']);

            //BUKU KAS
            Route::get('/bukukas', [BukuKasController::class, 'index']);
            Route::get('/bukukas/detail/{bulan}/{tahun}', [BukuKasController::class, 'bukasDetail']);
            Route::post('/importBukuKas', [BukuKasController::class, 'importBukuKas']);
            Route::delete('/bukukas/delete/{bulan}/{tahun}', [BukuKasController::class, 'delete']);

            //PANGKAT
            Route::get('/pangkat', [PangkatController::class, 'index']);

            //REALISASI
            Route::get('/realisasii', [RealisasiController::class, 'index']);
            Route::get('/realisasi/rincian/{id}', [RealisasiController::class, 'rincian']);
            Route::post('/importRealisasi/{id}', [RealisasiController::class, 'importRealisasi']);
            Route::post('/importRealisasiDetail/{id}', [RealisasiController::class, 'importRealisasiDetail']);
            Route::post('/editRealisasiDetail/{id}', [RealisasiController::class, 'editRealisasiDetail']);
            Route::delete('/realisasi/delete/{id}', [RealisasiController::class, 'deleteRealisasi']);
            Route::post('/copyRealisasiTahunBaru/{tahun}', [RealisasiController::class, 'copyRealisasiTahunBaru']);
            Route::post('/realisasi/hapus/{bagian}', [RealisasiController::class, 'hapus_by_RPD_import'])->name('realisasi.hapus_by_RPD_import');

            //BERITA & PENGUMUMAN
            Route::get('/blogs/laporan/harian', [BlogController::class, 'downloadLaporanHarian'])->name('blogs.laporanHarian');
            Route::get('/pengumumans', [BlogController::class, 'pengumuman']);
            Route::resource('blogs', BlogController::class);
            Route::get('/slugs/checkSlug', [BlogController::class, 'checkSlug']);
        });
        //KOPRASI
        Route::middleware(['admin-koperasi'])->group(function () {
            Route::get('/daftarPermohonan', [PinjamanController::class, 'daftarPermohonanPinjaman'])->name('permohonan.index');
            Route::get('/daftarPinjaman', [PinjamanController::class, 'daftarPinjaman']);
            Route::get('/rekap', [RekapController::class, 'index'])->name('koprasi.rekap');
            Route::get('/tarikDataSetoran', [App\Http\Controllers\TarikSetoranController::class, 'index'])->name('tarikDataSetoran.index');
            Route::post('/tarikDataSetoran/sync', [App\Http\Controllers\TarikSetoranController::class, 'sync'])->name('tarikDataSetoran.sync');
            Route::get('/pinjaman/permohonan/detail/{id}', [PinjamanController::class, 'show'])->name('permohonan.detailPermohonan');
            Route::post('/pinjaman/permohonan/acc/{id}', [PinjamanController::class, 'acc'])->name('permohonan.acc');
            Route::get('/pinjaman/setor', [PinjamanController::class, 'setor']);
            Route::get('/pinjaman/peminjaman/riwayat/{id}', [PinjamanController::class, 'riwayatAngsuran'])->name('peminjaman.riwayat');
            Route::resource('barangKoprasi', BarangKoprasiController::class);
            Route::resource('transaksiKoprasi', TransaksiKoprasiController::class);
            Route::put('barangKoprasi/{id}/update2/', [BarangKoprasiController::class, 'update2'])->name('barangKoprasi.update2');
            Route::get('/simpanan', [SimpananController::class, 'index'])->name('koperasi.simpanan');
            Route::get('/simpanan/detail/{nip}', [SimpananController::class, 'detail']);
            Route::post('/importSimpanan', [SimpananController::class, 'importSimpanan']);
            Route::post('/simpanan/tarik/{nrp}', [SimpananController::class, 'tarikSimpanan']);
            Route::get('/simpanan/cetak/{id}', [SimpananController::class, 'cetakSimpanan']);
            //REKAP
            Route::post('/mutasi/store', [RekapController::class, 'storeMutasi'])->name('mutasi.store');
            Route::post('/saldo/store', [RekapController::class, 'storeSaldo'])->name('saldo.store');
        });

        //DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index']);

        //LOGOUT
        Route::post('/authLogout', [AuthenticationController::class, 'authLogout']);


    });

});