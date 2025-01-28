<?php

namespace App\Imports;

use App\Models\Anggota;
use App\Models\Gaji;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class AnggotaImports implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $cekDataAnggota = Anggota::where('nip', $row['nip'])->first();
        $jumlahNip = strlen($row['nip']);
        if ($row['nip'] != '') {
            if ($cekDataAnggota == null) {
                $simpan = Anggota::insert([
                    'nip' => $row['nip'],
                    'password' => Hash::make($row['nip']),
                    'nmpeg' => $row['nmpeg'],
                    'kdgol' => $row['kdgol'],
                    'npwp' => $row['npwp'],
                    'nmrek' => $row['nmrek'],
                    'nm_bank' => $row['nm_bank'],
                    'rekening' => $row['rekening'],
                    'updated_at' => now()->toDateTimeString(),
                    'created_at' => now()->toDateTimeString(),
                ]);
                if ($simpan) {
                    Gaji::insert([
                        'nip' => $row['nip'],
                        'bulan' => $row['bulan'],
                        'tahun' => $row['tahun'],
                        'gjpokok' => $row['gjpokok'],
                        'tjistri' => $row['tjistri'],
                        'tjanak' => $row['tjanak'],
                        'tjupns' => $row['tjupns'],
                        'tjstruk' => $row['tjstruk'],
                        'tjfungs' => $row['tjfungs'],
                        'tjdaerah' => $row['tjdaerah'],
                        'tpolwan' => ($jumlahNip > 10 ? 0 : $row['tpolwan']),
                        'tjpencil' => $row['tjpencil'],
                        'pembul' => $row['pembul'],
                        'tjberas' => $row['tjberas'],
                        'tjpph' => $row['tjpph'],
                        'tlauk' => ($jumlahNip > 10 ? 0 : $row['tlauk']),
                        'tbabin' => ($jumlahNip > 10 ? 0 : $row['tbabin']),
                        'tsandi' => ($jumlahNip > 10 ? 0 : $row['tsandi']),
                        'tbrevet' => ($jumlahNip > 10 ? 0 : $row['tbrevet']),
                        'tkhusus' => ($jumlahNip > 10 ? 0 : $row['tkhusus']),
                        'tbatas' => ($jumlahNip > 10 ? 0 : $row['tbatas']),
                        'potkelbtj' => $row['potkelbtj'],
                        'potpfk2' => $row['potpfk2'],
                        'potpfk10' => $row['potpfk10'],
                        'potpph' => $row['potpph'],
                        'iwp' => ($jumlahNip > 10 ? 0 : $row['iwp']),
                        'bpjs' => $row['bpjs'],
                        'bpjs2' => $row['bpjs2'],
                        'potswrum' => $row['potswrum'],
                        'potkelbtj1' => ($jumlahNip > 10 ? 0 : $row['potkelbtj1']),
                        'potlain' => $row['potlain'],
                        'bersih' => $row['bersih'],
                        'updated_at' => now()->toDateTimeString(),
                        'created_at' => now()->toDateTimeString(),
                    ]);
                }
            } else {
                Anggota::where('nip', $row['nip'])
                    ->update([
                        'kdgol' => $row['kdgol'],
                        'nmrek' => $row['nmrek'],
                        'nm_bank' => $row['nm_bank'],
                        'rekening' => $row['rekening'],
                        'updated_at' => now()->toDateTimeString(),
                        'created_at' => now()->toDateTimeString(),
                    ]);

                $cekGaji = Gaji::where('nip', $row['nip'])
                    ->where('bulan', $row['bulan'])
                    ->where('tahun', $row['tahun'])
                    ->first();
                if ($cekGaji !== null) {
                    Gaji::where('nip', $row['nip'])
                        ->where('bulan', $row['bulan'])
                        ->where('tahun', $row['tahun'])
                        ->update([
                            'nip' => $row['nip'],
                            'bulan' => $row['bulan'],
                            'tahun' => $row['tahun'],
                            'gjpokok' => $row['gjpokok'],
                            'tjistri' => $row['tjistri'],
                            'tjanak' => $row['tjanak'],
                            'tjupns' => $row['tjupns'],
                            'tjstruk' => $row['tjstruk'],
                            'tjfungs' => $row['tjfungs'],
                            'tjdaerah' => $row['tjdaerah'],
                            'tpolwan' => ($jumlahNip > 10 ? 0 : $row['tpolwan']),
                            'tjpencil' => $row['tjpencil'],
                            'pembul' => $row['pembul'],
                            'tjberas' => $row['tjberas'],
                            'tjpph' => $row['tjpph'],
                            'tlauk' => ($jumlahNip > 10 ? 0 : $row['tlauk']),
                            'tbabin' => ($jumlahNip > 10 ? 0 : $row['tbabin']),
                            'tsandi' => ($jumlahNip > 10 ? 0 : $row['tsandi']),
                            'tbrevet' => ($jumlahNip > 10 ? 0 : $row['tbrevet']),
                            'tkhusus' => ($jumlahNip > 10 ? 0 : $row['tkhusus']),
                            'tbatas' => ($jumlahNip > 10 ? 0 : $row['tbatas']),
                            'potkelbtj' => $row['potkelbtj'],
                            'potpfk2' => $row['potpfk2'],
                            'potpfk10' => $row['potpfk10'],
                            'potpph' => $row['potpph'],
                            'iwp' => ($jumlahNip > 10 ? 0 : $row['iwp']),
                            'bpjs' => $row['bpjs'],
                            'bpjs2' => $row['bpjs2'],
                            'potswrum' => $row['potswrum'],
                            'potkelbtj1' => ($jumlahNip > 10 ? 0 : $row['potkelbtj1']),
                            'potlain' => $row['potlain'],
                            'bersih' => $row['bersih'],
                            'updated_at' => now()->toDateTimeString(),
                            'created_at' => now()->toDateTimeString(),
                        ]);
                } else {
                    Gaji::insert([
                        'nip' => $row['nip'],
                        'bulan' => $row['bulan'],
                        'tahun' => $row['tahun'],
                        'gjpokok' => $row['gjpokok'],
                        'tjistri' => $row['tjistri'],
                        'tjanak' => $row['tjanak'],
                        'tjupns' => $row['tjupns'],
                        'tjstruk' => $row['tjstruk'],
                        'tjfungs' => $row['tjfungs'],
                        'tjdaerah' => $row['tjdaerah'],
                        'tpolwan' => ($jumlahNip > 10 ? 0 : $row['tpolwan']),
                        'tjpencil' => $row['tjpencil'],
                        'pembul' => $row['pembul'],
                        'tjberas' => $row['tjberas'],
                        'tjpph' => $row['tjpph'],
                        'tlauk' => ($jumlahNip > 10 ? 0 : $row['tlauk']),
                        'tbabin' => ($jumlahNip > 10 ? 0 : $row['tbabin']),
                        'tsandi' => ($jumlahNip > 10 ? 0 : $row['tsandi']),
                        'tbrevet' => ($jumlahNip > 10 ? 0 : $row['tbrevet']),
                        'tkhusus' => ($jumlahNip > 10 ? 0 : $row['tkhusus']),
                        'tbatas' => ($jumlahNip > 10 ? 0 : $row['tbatas']),
                        'potkelbtj' => $row['potkelbtj'],
                        'potpfk2' => $row['potpfk2'],
                        'potpfk10' => $row['potpfk10'],
                        'potpph' => $row['potpph'],
                        'iwp' => ($jumlahNip > 10 ? 0 : $row['iwp']),
                        'bpjs' => $row['bpjs'],
                        'bpjs2' => $row['bpjs2'],
                        'potswrum' => $row['potswrum'],
                        'potkelbtj1' => ($jumlahNip > 10 ? 0 : $row['potkelbtj1']),
                        'potlain' => $row['potlain'],
                        'bersih' => $row['bersih'],
                        'updated_at' => now()->toDateTimeString(),
                        'created_at' => now()->toDateTimeString(),
                    ]);
                }
            }
        }
    }

    public function headingRow(): int
    {
        return 1;
    }

}
