<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Gaji;
use App\Models\Potongan;
use App\Models\PotonganTunkin;
use App\Models\Token;
use App\Models\Tunkin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PDF;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nrp' => 'required',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            $out = [
                "status" => false,
                "pesan" => "Terjadi kesalahan parameter",
                "data" => $validator->messages()->first()
            ];
        } else {
            $nrp = $request->nrp;
            $password = $request->password;
            $token = $request->token;

            $data = Anggota::with('pangkat')->where('nip', $nrp)->first();
            if (!$data) {
                $out = [
                    "status" => false,
                    "pesan" => "NRP tidak terdaftar",
                    "data" => "",

                ];
                return response()->json($out);
            }
            if (Hash::check($password, $data->password)) {
//                $cekToken = Token::where('nip', $nrp)->get();
//                if (count($cekToken) == 3) {
//                    $out = [
//                        "status" => false,
//                        "pesan" => "Terlalu banyak device yg terdaftar",
//                        "data" => "",
//
//                    ];
//                } else {
                $simpanToken = Token::create([
                    'nip' => $nrp,
                    'token' => $token
                ]);
                $data->foto = asset('storage/' . $data->foto);
                if ($simpanToken)
                    $out = [
                        "tembak_dalem" => true,
                        "status" => true,
                        "data" => $data,
                        
                    ];
//                }
            } else {
                $out = [
                    "tembak_dalem" => true,
                    "status" => false,
                    "pesan" => "Kombinasi NRP dan Password salah",
                    "data" => "",
                    
                ];
            }
        }

        return response()->json($out);
    }

    public function anggota()
    {
        $data = Anggota::with('pangkat')->get();

        foreach ($data as $anggota) {
            if (!empty($anggota->foto)) {
                $anggota->foto = asset('storage/' . $anggota->foto);
            }
        }

        if ($data->count() > 0) {
            $out = [
                "status" => true,
                "pesan" => "Data anggota ditemukan",
                "data" => $data,
            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "Data anggota kosong",
                "data" => [],
            ];
        }

        return response()->json($out);
    }

    public function group_by_tahun(Request $request) {
        $out = Gaji::select('tahun')->groupBy('tahun')->get();
        return response()->json($out);
    }

    public function gaji_by_bulan(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'nrp' => 'required',
            'tahun' => 'required',
        ]);

        if ($validator->fails()) {
            $out = [
                "status" => false,
                "pesan" => "Terjadi kesalahan parameter",
                "data" => $validator->messages()->first()
            ];
        } else {
            $nrp = $request->nrp;
            $year = $request->tahun;
            $data = DB::select(DB::raw("
                SELECT g.bulan, g.tahun,
                SUM(g.gjpokok+g.tjistri+g.tjanak+g.tlauk+g.tjupns+g.tjberas+g.pembul+g.tbabin+g.tsandi+g.tjstruk+g.tjpph+g.tpolwan)-SUM(g.iwp+g.potswrum+g.bpjs+g.potpph) as pokok
                FROM `gaji` AS g
                WHERE g.nip = '$nrp'
                AND g.status = 'tampil'
                AND g.tahun = '$year'
                GROUP BY g.bulan;
            "));
            
            $bulan = '';
            
            foreach ($data as $key => $val) {
                
                $cekPar = str_split($val->bulan);
                if ($cekPar[0] == 1) {
                    $bulan = $val->bulan;
                } else {
                    $bulan = $cekPar[1];
                } 
                
                $dataPot = Potongan::where('nip', $nrp)
                    ->where('tahun', $year)
                    ->selectRaw('sum(jumlah) as jumlah_pot')
                    ->groupBy('bulan')
                    ->first();
                $data[$key]->jlhpot = $dataPot->jumlah_pot;
                $data[$key]->jumlahtunkin = "0";
                $data[$key]->jlhpottunkin = "0";
                
                $dataTun = DB::select(DB::raw("
                    SELECT g.bulan, g.status, g.jumlah as jumlahtunkin, p.jlhpottunkin
                    FROM tunkin AS g
                    LEFT JOIN (
                        SELECT
                            SUM(jumlah) as jlhpottunkin
                            ,nip
                        FROM potongan_tunkin
                        WHERE bulan = '$bulan'
                        AND tahun = '$year'
                        GROUP BY nip
                    ) AS p ON g.nip = p.nip
                    WHERE g.nip = '$nrp'
                    AND g.status = 'tampil'
                    AND g.tahun = '$year'
                    AND g.bulan = '$bulan'
                    GROUP BY g.bulan,p.jlhpottunkin;
                "));
                
                // if($key == 0) {
                //     dd($dataTun);
                // }
                
                if(count($dataTun) > 0) {
                    foreach ($dataTun as $keyi => $item) {
                        $cekPar = str_split($item->bulan);
                        if ($cekPar[0] == 1) {
                            $dataTun[$keyi]->bulan = $item->bulan;
                        } else {
                            $dataTun[$keyi]->bulan = '0' . $cekPar[0];
                        }
                    }
                    
                    // if($key == 0) {
                    //      dd($dataTun[$keyi]->jlhpottunkin);
                    // }
                    // foreach ($data as $key => $val) {
                        if ($val->bulan == $dataTun[$keyi]->bulan) {
                            
                            $data[$key]->jumlahtunkin = $dataTun[$keyi]->jumlahtunkin;
                            
                            $data[$key]->jlhpottunkin = $dataTun[$keyi]->jlhpottunkin == null ? "0" : $dataTun[$keyi]->jlhpottunkin;
                        }
                    // }
                    
                }

            } 
            if (count($data) > 0) {
                $out = [
                    "status" => true,
                    "pesan" => "Data ada",
                    "data" => $data,
                ];
            } else {
                $out = [
                    "status" => false,
                    "pesan" => "Data gaji kosong",
                    "data" => [],
                ];
            }
        }
        return response()->json($out);
    }

    public function rincian_bulanan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nrp' => 'required',
            'bulan' => 'required',
            'tahun' => 'required',
        ]);

        if ($validator->fails()) {
            $out = [
                "status" => false,
                "pesan" => "Terjadi kesalahan parameter",
                "data" => $validator->messages()->first()
            ];
        } else {
            $nrp = $request->nrp;
            $bulan = $request->bulan;
            $tahun = $request->tahun;
            $data = Gaji::with('anggota.pangkat')
                ->with(['potongan' => function ($query) use ($bulan, $tahun) {
                    $query->where('bulan', $bulan)->where('tahun', $tahun);
                }])
                ->where('nip', $nrp)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('status', 'tampil')
                ->first();

            $Bulan = '';
            $cekPar = str_split($bulan);
            if ($cekPar[0] == 0) {
                $Bulan = $cekPar[1];
            } else {
                $Bulan = $bulan;
            }
            $dataPot = Potongan::where('nip', $nrp)
                ->where('bulan', $Bulan)
                ->where('tahun', $tahun)
                ->get();

            $kirim = [];
            if (!empty($data)) {
                $bendahara = Anggota::with('pangkat')->where('nip', '82070185')->first();
                $cetak = array(
                    'data' => $data,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'bendahara' => $bendahara,
                );

                $config = ['format' => 'A4-P', // Landscape
                    // 'margin_top' => 0
                ];
                $pdf = PDF::loadview('Backend/Gaji/cetak', $cetak, [], $config);
                $pdf->save(public_path('/cetak/' . 'Kitir Gaji ' . $nrp . ' Bulan ' . $bulan . ' Tahun ' . $tahun . '.pdf'));

                $kirim['profil'] = array([
                    'nama' => $data->anggota->nmpeg,
                    'nrp' => $data->nip,
                    'pangkat' => $data->anggota->pangkat->pangkat,
                ]);

                $kirim['gaji'] = array([
                    'pokok' => $data->gjpokok,
                    'tjistri' => $data->tjistri,
                    'tjanak' => $data->tjanak,
                    'tlauk' => $data->tlauk,
                    'tumum' => $data->tjupns,
                    'tberas' => $data->tjberas,
                    'pembulatan' => $data->pembul,
                    'tbabin' => $data->tbabin,
                    'tsandi' => $data->tsandi,
                    'tjstruk' => $data->tjstruk,
                    'tpolwan' => $data->tpolwan,
                    'tjpph' => $data->tjpph,
                    'sub_total' => $data->gjpokok + $data->tjistri + $data->tjanak + $data->tlauk + $data->tjupns + $data->tpolwan + $data->tjberas + $data->pembul + $data->tbabin + $data->tsandi + $data->tjstruk + $data->tjpph,
                ]);
                $gajipokok = $data->gjpokok + $data->tjistri + $data->tjanak + $data->tlauk + $data->tjupns + $data->tpolwan + $data->tjberas + $data->pembul + $data->tbabin + $data->tsandi + $data->tjstruk + $data->tjpph;

                $kirim['potwajib'] = array([
                    'iwp' => $data->iwp,
                    'rumdin' => $data->potswrum,
                    'bpjs' => $data->bpjs,
                    'potpph' => $data->potpph,
                    'sub_total' => $data->iwp + $data->potswrum + $data->bpjs + $data->potpph,
                ]);
                $potwajib = $data->iwp + $data->potswrum + $data->bpjs + $data->potpph;

                $kirim['potlain'] = $dataPot;
                $kirim['file'] = asset('/cetak/' . 'Kitir Gaji ' . $nrp . ' Bulan ' . $bulan . ' Tahun ' . $tahun . '.pdf');

                $potlain = 0;
                foreach ($dataPot as $item) {
                    $potlain += $item->jumlah;
                }

                $kirim['bersih'] = $gajipokok - $potwajib - $potlain;

                $out = [
                    "status" => true,
                    "pesan" => "Data ada",
                    "data" => $kirim,
                ];
            } else {
                $out = [
                    "status" => false,
                    "pesan" => "Data rincian kosong",
                    "data" => "",
                ];
            }
        }
        return response()->json($out);
    }

    public function rincian_bulanan_tukin(Request $request)
    {
        $bulan = '';
        $cekPar = str_split($request->bulan);
        if ($cekPar[0] == 0) {
            $bulan = $cekPar[1];
        } else {
            $bulan = $request->bulan;
        }
        $tahun = $request->tahun;
        $anggota = Anggota::with('pangkat')->where('nip', $request->nrp)->first();
        $data = Tunkin::with(['potongan_tunkin' => function ($query) use ($bulan, $tahun) {
            $query->where('bulan', $bulan)->where('tahun', $tahun);
        }])
        ->where('nip', $request->nrp)
        ->where('bulan', $bulan)
        ->where('tahun', $request->tahun)
        ->where('status', 'tampil')
        ->first();            

        $kirim = [];
        if (!empty($data)) {
            $bendahara = Anggota::with('pangkat')->where('nip', '82070185')->first();
            $cetak = array(
                'data' => $data,
                'bulan' => $bulan,
                'tahun' => $request->tahun,
                'bendahara' => $bendahara,
            );

            $config = ['format' => 'A4-P', // Landscape
                // 'margin_top' => 0
            ];
            $pdf = PDF::loadview('Backend/Tunkin/cetak', $cetak, [], $config);
            $pdf->save(public_path('/cetak/' . 'Tunkin ' . $request->nrp . ' Bulan ' . $bulan . ' Tahun ' . $request->tahun . '.pdf'));

            $kirim['profil'] = array([
                'nama' => $anggota->nmpeg,
                'nrp' => $anggota->nip,
                'pangkat' => $anggota->pangkat->pangkat,
            ]);

            $kirim['tunjangan'] = array([
                'pokok' => $data->jumlah,
            ]);

            $kirim['potlain'] = $data->potongan_tunkin;
            $kirim['file'] = asset('/cetak/' . 'Tunkin ' . $request->nrp . ' Bulan ' . $bulan . ' Tahun ' . $request->tahun . '.pdf');

            $potlain = 0;
            foreach ($data->potongan_tunkin as $item) {
                $potlain += $item->jumlah;
            }

            $kirim['bersih'] = $data->jumlah - $potlain;
            $out = [
                "status" => true,
                "pesan" => "Data ada",
                "data" => $kirim,
            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "Data rincian kosong",
                "data" => "",
            ];
        }
        return response()->json($out);
    }

    public function gaji_tunkin_3bulan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nrp' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Terjadi kesalahan parameter',
                'data' => $validator->messages()->first(),
            ]);
        }

        $nrp = $request->nrp;
        $months = [];
        $date = Carbon::now();
        for ($i = 0; $i < 3; $i++) {
            $months[] = [
                'bulan' => $date->format('m'),
                'bulan_int' => (int) $date->format('n'),
                'tahun' => (int) $date->format('Y'),
            ];
            $date->subMonth();
        }

        $months = array_reverse($months);
        $result = [];

        foreach ($months as $item) {
            $bulan = $item['bulan'];
            $bulanInt = $item['bulan_int'];
            $tahun = $item['tahun'];

            $gaji = Gaji::where('nip', $nrp)
                ->where('tahun', $tahun)
                ->where(function ($query) use ($bulan, $bulanInt) {
                    $query->where('bulan', $bulan)->orWhere('bulan', $bulanInt);
                })
                ->where('status', 'tampil')
                ->first();

            $gajiBersih = null;
            if (!empty($gaji)) {
                $gajipokok = $gaji->gjpokok + $gaji->tjistri + $gaji->tjanak + $gaji->tlauk + $gaji->tjupns + $gaji->tjberas + $gaji->pembul + $gaji->tbabin + $gaji->tsandi + $gaji->tjstruk + $gaji->tjpph + $gaji->tpolwan;
                $potwajib = $gaji->iwp + $gaji->potswrum + $gaji->bpjs + $gaji->potpph;
                $potlain = Potongan::where('nip', $nrp)
                    ->where('tahun', $tahun)
                    ->where(function ($query) use ($bulan, $bulanInt) {
                        $query->where('bulan', $bulan)->orWhere('bulan', $bulanInt);
                    })
                    ->sum('jumlah');

                $gajiBersih = $gajipokok - $potwajib - $potlain;
            }

            $tunkin = Tunkin::with(['potongan_tunkin' => function ($query) use ($bulanInt, $tahun) {
                    $query->where('bulan', $bulanInt)->where('tahun', $tahun);
                }])
                ->where('nip', $nrp)
                ->where('tahun', $tahun)
                ->where(function ($query) use ($bulan, $bulanInt) {
                    $query->where('bulan', $bulan)->orWhere('bulan', $bulanInt);
                })
                ->where('status', 'tampil')
                ->first();

            $tunkinBersih = null;
            if (!empty($tunkin)) {
                $potlainT = 0;
                foreach ($tunkin->potongan_tunkin as $item) {
                    $potlainT += $item->jumlah;
                }
                $tunkinBersih = $tunkin->jumlah - $potlainT;
            }

            $result[] = [
                'bulan' => $bulan,
                'tahun' => $tahun,
                'gaji_pokok_bersih' => $gajiBersih,
                'tunkin_bersih' => $tunkinBersih,
            ];
        }

        return response()->json([
            'status' => true,
            'pesan' => 'Data gaji pokok bersih dan tunkin bersih 3 bulan terakhir',
            'data' => $result,
        ]);
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nrp' => 'required',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            $out = [
                "status" => false,
                "data" => $validator->messages()->first()
            ];
        } else {
            $dataDB = Anggota::where('nip', $request->nrp)->first();
            if (Hash::check($request->password, $dataDB->password)) {
                $out = [
                    "status" => false,
                    "data" => 'Password lama sama dengan yang baru'
                ];
            } else {
                $anggota = Anggota::where('nip', $request->nrp)
                    ->update([
                        'password' => Hash::make($request->password),
                    ]);

                if ($anggota) {
                    $out = [
                        "status" => true,
                        "data" => 'Password berhasil diubah'
                    ];
                } else {
                    $out = [
                        "status" => false,
                        "data" => 'Gagal ganti password'
                    ];
                }
            }
            return response()->json($out);
        }
    }

    public function updateFoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nrp' => 'required',
            'foto' => 'required',
        ]);
        if ($validator->fails()) {
            $out = [
                "status" => false,
                "pesan" => $validator->messages()->first()
            ];
        } else {
            $file = $request->file('foto');
            if ($file) {
                $path = $file->store('file_pendukung', 'public');
                $file = $path;
            } else {
                $file = null;
            }
            $anggota = Anggota::where('nip', $request->nrp)
                ->update([
                    'foto' => $file,
                ]);
            if ($anggota) {
                $out = [
                    "status" => true,
                    "pesan" => 'Foto berhasil diupdate'
                ];
            }
        }
        return response()->json($out);
    }

    public function simpanan_wajib(Request $request)
    {
        $query = DB::table('potongan')
            ->select('nip', 'bulan', 'tahun', DB::raw('SUM(jumlah) as jumlah'))
            ->where('jenis_pot', 'KOPERASI')
            ->groupBy('nip', 'tahun', 'bulan')
            ->orderBy('nip')
            ->orderBy('tahun')
            ->orderBy('bulan');

        if ($request->has('nrp') && !empty($request->nrp)) {
            $query->where('nip', $request->nrp);
        }

        $rows = $query->get();

        $grouped = [];
        foreach ($rows as $row) {
            if (!isset($grouped[$row->nip])) {
                $angg = Anggota::where('nip', $row->nip)->first();
                $grouped[$row->nip] = [
                    'nrp' => $row->nip,
                    'nama' => $angg ? $angg->nmpeg : null,
                    'simpanan_wajib' => [],
                ];
            }

            $grouped[$row->nip]['simpanan_wajib'][] = [
                'bulan' => $row->bulan,
                'tahun' => $row->tahun,
                'jumlah' => $row->jumlah,
            ];
        }

        $data = array_values($grouped);

        $out = [
            'status' => true,
            'pesan' => 'Data simpanan_wajib KOPERASI grouped by nrp',
            'data' => $data,
        ];

        return response()->json($out);
    }
    
    public function getAnggotaAktif(Request $request)
    {
        try {
            // 1. Ambil secara eksplisit 3 periode bulan dari bulan saat ini ke belakang
            // Contoh jika sekarang 2026-07 -> Acuannya: ["2026-07", "2026-06", "2026-05"]
            $periodeTerbaru = collect([
                now()->format('Y-m'),                  // Bulan ini (cth: 2026-07)
                now()->subMonth(1)->format('Y-m'),     // 1 bulan lalu (cth: 2026-06)
                now()->subMonth(2)->format('Y-m'),     // 2 bulan lalu (cth: 2026-05)
            ]);

            // 2. Query data anggota berdasarkan 3 periode acuan tersebut
            $dataAnggota = DB::table('anggota as a')
                ->select(
                    'a.id',
                    'a.nip',
                    'a.nmpeg',
                    'pkt.pangkat',
                    DB::raw("COUNT(DISTINCT CONCAT(g.tahun, '-', LPAD(g.bulan, 2, '0'))) as total_bulan_terpenuhi")
                )
                ->join('gaji as g', DB::raw('TRIM(a.nip)'), '=', DB::raw('TRIM(g.nip)'))
                ->leftJoin('pangkat as pkt', 'a.kdgol', '=', 'pkt.kdgol')
                // Filter hanya mengambil data gaji yang sesuai 3 periode di atas
                ->whereIn(DB::raw("CONCAT(g.tahun, '-', LPAD(g.bulan, 2, '0'))"), $periodeTerbaru)
                ->groupBy(
                    'a.id',
                    'a.nip',
                    'a.nmpeg',
                    'a.kdgol',
                    'pkt.pangkat',
                    'a.npwp',
                    'a.nmrek',
                    'a.nm_bank',
                    'a.rekening'
                )
                ->having('total_bulan_terpenuhi', '=', 3)
                ->get();

            // 3. Return response JSON
            return response()->json([
                'status'               => 'success',
                'message'              => 'Data anggota aktif 3 bulan terakhir berhasil diambil',
                'periode_acuan'        => $periodeTerbaru,
                'total_anggota_aktif'  => $dataAnggota->count(),
                'data'                 => $dataAnggota
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mengambil data anggota aktif: ' . $e->getMessage()
            ], 500);
        }
    }

}
