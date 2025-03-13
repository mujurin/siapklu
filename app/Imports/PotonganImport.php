<?php

namespace App\Imports;

use App\Models\Anggota;
use App\Models\Gaji;
use App\Models\Potongan;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class PotonganImport implements ToModel, WithHeadingRow, WithCalculatedFormulas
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

    public function model(array $row)
    {
        $cekDataPotongan = Potongan::where('nip', $row['nrp'])
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('jenis_pot', $this->jenis_pot)
            ->first();
            
        $cekAnggotaAktif = Gaji::where('nip', $row['nrp'])
            ->where('bulan', (strlen($this->bulan) == 2 ? $this->bulan : '0'.$this->bulan))
            ->where('tahun', $this->tahun)
            ->first();
            
        if ($cekDataPotongan == null && $cekAnggotaAktif !== null) {
            if ((int)$row['nrp'] > 0) {
                $simpan = Potongan::insert([
                    'bulan' => $this->bulan,
                    'tahun' => $this->tahun,
                    'nip' => $row['nrp'],
                    'jenis_pot' => $this->jenis_pot,
                    'jumlah' => (int) $row['jumlah'],
                ]);

                if($this->jenis_pot == 'KOPERASI') {
                    $simpanSetoran = setor($row['nrp'], (int) $row['jumlah'], $this->bulan);
                }
            }
        }
    }

    public function headingRow(): int
    {
        return 1;
    }

}
