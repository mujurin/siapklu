<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['namespace' => 'App\Http\Controllers\Api'], function ($app) {
    $app->post("/login", "AuthController@login");
    $app->get("/group_by_tahun", "AuthController@group_by_tahun");
    $app->post("/gaji_by_bulan", "AuthController@gaji_by_bulan");
    $app->post("/rincian_bulanan", "AuthController@rincian_bulanan");
    $app->post("/rincian_bulanan_tukin", "AuthController@rincian_bulanan_tukin");
    $app->post("/gaji_tunkin_3bulan", "AuthController@gaji_tunkin_3bulan");
    $app->post("/update_password", "AuthController@updatePassword");
    $app->post("/update_foto", "AuthController@updateFoto");
    $app->post("/pangkat", "AuthController@pangkat");
    $app->get("/simpanan_wajib/koperasi", "AuthController@simpanan_wajib");
    $app->get("/anggota", "AuthController@anggota");

    //REALISASI
    $app->get("/bagian", "RealisasiController@bagian");
    $app->post("/bagian_detail", "RealisasiController@bagian_detail");
    $app->post("/bagian_detail_excel", "RealisasiController@bagian_detail_excel");

    //Blog
    $app->get("/blog", "BlogController@getBlog");
    $app->post("/blogDetail", "BlogController@blogDetail");
    $app->post("/blog_by_satbag", "BlogController@blog_by_satbag");

    //Buku kas
    $app->get("/bukukas_by_bulan", "BukuKasController@getBukuKasByBulan");
    $app->post("/rincian_bukukas", "BukuKasController@detailBukuKas");

    //pinjaman
    $app->post("/addPermohonan", "PeminjamanController@simpan_permohonan");
    $app->post("/pinjaman", "PeminjamanController@index");

    //Koperasi
    $app->get("/koperasi/dashboard", "KoperasiController@dashboard");
    $app->post("/koperasi/simpanan", "KoperasiController@simpananAnggota");
    $app->post("/koperasi/rincian-pinjaman", "KoperasiController@rincianPinjaman");
    $app->get("/tarik-setoran", "TarikSetoranController@index");
});
