<?php

namespace App\Imports;

use App\Models\PotonganTunkin;
use App\Models\Tunkin;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;


class PotonganTunkinImport implements ToModel, WithHeadingRow, WithMultipleSheets
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    private $bulan;
    private $tahun;
    private $jenis_pot;

    public function  __construct($bulan, $tahun, $jenis_pot)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->jenis_pot = $jenis_pot;
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function model(array $row)
    {

        $cekDataPotongan = PotonganTunkin::where('nip', $row['nrp'])
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('jenis_pot', $this->jenis_pot)
            ->first();
        
        $cekDataTunkin = Tunkin::where('nip', $row['nrp'])
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->first();

        if ($cekDataPotongan == null && $cekDataTunkin !== null) {
            if ((int)$row['nrp'] > 0) {
                $simpan = PotonganTunkin::insert([
                    'bulan' => $this->bulan,
                    'tahun' => $this->tahun,
                    'nip' => $row['nrp'],
                    'jenis_pot' => $this->jenis_pot,
                    'jumlah' => (double) $row['jumlah'],
                ]);
            }
        }
    }

    public function headingRow(): int
    {
        return 1;
    }

}
