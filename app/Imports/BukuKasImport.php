<?php

namespace App\Imports;

use App\Models\BukuKas;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use function PHPUnit\Framework\isNan;

class BukuKasImport implements ToModel, WithHeadingRow, WithCalculatedFormulas, WithMultipleSheets
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    private $bulan;
    private $tahun;
    private $bank_rek;

    public function __construct($bulan, $tahun, $bank_rek)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->bank_rek = $bank_rek;
    }

    public function sheets(): array
    {
        return [
            'BS BPG' => $this,
        ];
    }

    public function model(array $row)
    {
        if ($row['no_bk'] !== '' || $row['uraian'] !== '') {
            if (!in_array($row['no_bk'], ['Jumlah dipindahkan', 'Jumlah pindahan'])) {
                $simpan = BukuKas::insert([
                    'bulan' => $this->bulan,
                    'tahun' => $this->tahun,
                    'no_bk' => $row['no_bk'],
                    'uraian' => $row['uraian'],
                    'debet' => $row['debet'],
                    'kredit' => $row['kredit'],
                    'saldo' => $row['saldo'],
                    'debet_tunai' => $row['debet_tunai'],
                    'kredit_tunai' => $row['kredit_tunai'],
                    'debet_bank' => $row['debet_bank'],
                    'kredit_bank' => $row['kredit_bank'],
                    'bank_rek' => $this->bank_rek,
                ]);
            }

        }
    }

    public function headingRow(): int
    {
        return 10;
    }

}
