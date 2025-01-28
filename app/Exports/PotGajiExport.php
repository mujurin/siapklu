<?php
namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class PotGajiExport implements FromView
{

    private $pot;
    private $datas;

    public function __construct($pot, $datas)
    {
        $this->pot = $pot;
        $this->datas = $datas;
    }

    public function view(): View
    {
        return view('Backend.Potongan.export', [
            'pot' => $this->pot,
            'datas' => $this->datas
        ]);
    }
}
