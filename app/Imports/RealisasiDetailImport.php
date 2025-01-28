<?php

namespace App\Imports;

use App\Models\Realisasi;
use App\Models\RealisasiDetail;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class RealisasiDetailImport implements ToCollection, WithHeadingRow, WithCalculatedFormulas
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    private $id;
    private $bulan;
    private $tahun;

    public function __construct($id, $bulan, $tahun)
    {
        $this->id = $id;
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function collection(Collection $rows)
    {
        $jumlah = [];
        foreach ($rows as $row) {
            $jumlah[] = $row[8];
        }
        dd($jumlah);
    }

//    public function model(array $row)
//    {
//        $cekData = DB::select(DB::raw("
//                SELECT *
//                FROM realisasi
//                JOIN realisasi_detail ON realisasi.id = realisasi_detail.id_realisasi
//                WHERE realisasi.tahun = '$this->tahun'
//                AND realisasi_detail.bulan = '$this->bulan'
//                AND realisasi_detail.id_realisasi = '$this->id'
//            "));
//        if(count($cekData) == 0) {
//            if($row['9'] != '' && (double)$row['9'] > 100) {
//                RealisasiDetail::insert([
//                    'id_realisasi' => $this->id,
//                    'bulan' => $this->bulan,
//                    'jumlah' => (double)$row[9],
//                ]);
//            }
//        } else {
//            RealisasiDetail::where('bulan', $this->bulan)
//                ->where('id_realisasi', $this->id)
//                ->update([
//                'jumlah' => (double)$row['nrp'],
//            ]);
//        }
//
//    }

//    public function headingRow(): int
//    {
//        return 8;
//    }

}
