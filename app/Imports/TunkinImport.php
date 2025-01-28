<?php

namespace App\Imports;

use App\Models\Tunkin;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class TunkinImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    private $bulan;
    private $tahun;

    public function  __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function model(array $row)
    {
        $cekDataTunkin = Tunkin::where('nip', $row['nrp'])
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->first();

        if ($cekDataTunkin == null) {
            if ((int)$row['nrp'] > 0) {
                $simpan = Tunkin::insert([
                    'bulan' => $this->bulan,
                    'tahun' => $this->tahun,
                    'nip' => $row['nrp'],
                    'jumlah' => (double)$row['jumlah'],
                ]);
            }
        }
    }

    public function headingRow(): int
    {
        return 1;
    }

}
