<?php

namespace App\Imports;

use App\Models\Kegiatan;
use App\Models\KegiatanSub;
use App\Models\Realisasi;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class RealisasiImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    private $id;
    private $lastID=0;

    public function  __construct($id)
    {
        $this->id = $id;
    }

    public function model(array $row)
    {
        $tahun = Carbon::now()->year;
        if ($row['pagu'] == null && $row['ket'] == null) {
            $simpanKegiatan = Kegiatan::create([
                'id_realisasi' => $this->id,
                'tahun' => $tahun,
                'nama_kegiatan' => $row['kegiatan']
            ]);
            $this->lastID = $simpanKegiatan->id;
        } elseif ($row['pagu'] !== null && $row['ket'] !== null) {
            $simpanKegiatanSub = KegiatanSub::create([
                'id_kegiatan' => $this->lastID,
                'nama_sub_kegiatan' => $row['kegiatan'],
                'pagu' => $row['pagu'],
                'ket' => $row['ket'],
                'jan' => $row['jan'],
                'feb' => $row['feb'],
                'mar' => $row['mar'],
                'apr' => $row['apr'],
                'may' => $row['may'],
                'jun' => $row['jun'],
                'jul' => $row['jul'],
                'aug' => $row['aug'],
                'sep' => $row['sep'],
                'oct' => $row['oct'],
                'nov' => $row['nov'],
                'dec' => $row['dec'],
            ]);
        }
    }

    public function headingRow(): int
    {
        return 7;
    }

}
