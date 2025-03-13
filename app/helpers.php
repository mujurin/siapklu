<?php

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use App\Models\PotonganTunkin;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\Saldo;
use App\Models\Mutasi;
use App\Models\Anggota;

function convertTime($dateString)
{
    $date = Carbon::parse($dateString);
    $time = $date->format('H:i:s');

    return $time;
}

function generate_code()
{
    $first = 'Finger';
    $month = substr(date('F'), 0, 1);
    $year = substr(date('Y'), -1);

    $code = $first . '-' . $month . $year . rand(100000, 99999);


    return $code;
}

function getTime($id)
{
    $time = null;
    if ($id != null) {
        $data = DB::table('attendances')->select('timestamp')->where('id', $id)->first();
        if ($data == null) {
            $time = null;
        } else {
            if ($data->timestamp == null) {
                $time = null;
            } else {
                $time = $data->timestamp;
                $date = Carbon::parse($time);
                $time = $date->format('H:i:s');
            }
        }

    } else {
        $time = null;
    }
    return $time;
}

function getCountEmployee($id)
{
    $data = DB::table('employee')->where('opd_id', $id)->get()->count();
    return $data;
}

function sanksi($total)
{
    $label = '';
    if ($total >= 0 && $total < 3) {
        $label = '-';
    } else if ($total >= 3 && $total < 4) {
        $label = 'Teguran Lisan';
    } else if ($total >= 4 && $total < 7) {
        $label = 'Teguran Tertulis';
    } else if ($total >= 7 && $total < 11) {
        $label = 'Pernyataan Tidak Puas';
    } else if ($total > 11) {
        $label = 'Pernyataan Tidak Puas';
    }

    return $label;
}

function sanksi_warna($total)
{
    $label = '';
    if ($total >= 0 && $total < 3) {
        $label = '#75a99c';
    } else if ($total >= 3 && $total < 4) {
        $label = '#fff0b3';
    } else if ($total >= 4 && $total < 7) {
        $label = '#ffcc00';
    } else if ($total >= 7 && $total < 11) {
        $label = '#ff3300';
    } else if ($total > 11) {
        $label = '#8f2309';
    }

    return $label;
}

function monthFormat($param)
{
    return date('d-M-Y', strtotime($param));
}

function keterangan($param)
{
    $ket = '';
    if ($param == 'TD') {
        $ket = 'Tugas Dinas';
    }
    if ($param == 'TB') {
        $ket = 'Tugas Belajar';
    }
    if ($param == 'I') {
        $ket = 'Izin';
    }
    if ($param == 'S') {
        $ket = 'Sakit';
    }
    if ($param == 'C') {
        $ket = 'Cuti Tahunan';
    }
    if ($param == 'CM') {
        $ket = 'Cuti Melahirkan';
    }
    if ($param == 'CS') {
        $ket = 'Cuti Sakit';
    }
    if ($param == 'CAP') {
        $ket = 'Cuti Alasan Penting';
    }
    if ($param == 'CB') {
        $ket = 'Cuti Besar';
    }
    if ($param == 'CTLN') {
        $ket = 'Cuti diluar Tanggungan Negara';
    }
    return $ket;
}

function haversineDistance($lat1, $lon1, $lat2, $lon2)
{
    $earthRadius = 6371000; // Radius bumi dalam meter

    $deltaLat = deg2rad($lat2 - $lat1);
    $deltaLon = deg2rad($lon2 - $lon1);

    $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($deltaLon / 2) * sin($deltaLon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    $distance = $earthRadius * $c;

    return $distance;
}

function arrMonths($opt = "")
{
    if ($opt == "") {
        $arrMonths = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");
    } else if ($opt == "id") {
        $arrMonths = array("Januari",
            "Februari",
            "Maret",
            "April",
            "Mei",
            "Juni",
            "Juli",
            "Agustus",
            "September",
            "Oktober",
            "November",
            "Desember"
        );
    }
    return $arrMonths;
}

function date_indo($data, $format = "", $full = false)
{
    if (empty($data)) {
        return '-';
    }

    if (substr($data, 0, 10) == "0000-00-00") {
        $newDate = "-";
    } else {
        $dayIndo = date('D', strtotime($data));
        $dayName = array(
            'Sun' => 'Minggu',
            'Mon' => 'Senin',
            'Tue' => 'Selasa',
            'Wed' => 'Rabu',
            'Thu' => 'Kamis',
            'Fri' => 'Jumat',
            'Sat' => 'Sabtu'
        );

        $now = new DateTime;
        $ago = new DateTime($data);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = array(
            'y' => 'tahun',
            'm' => 'bulan',
            'w' => 'minggu',
            'd' => 'hari',
            'h' => 'jam',
            'i' => 'menit',
            's' => 'detik',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? '' : '');
            } else {
                unset($string[$k]);
            }
        }

        $newDate = "";
        $arrMonth = arrMonths("id");
        $day = substr($data, 8, 2);
        $month = $arrMonth[substr($data, 5, 2) - 1];
        $year = substr($data, 0, 4);
        $hour = substr($data, 11, 2);
        $minute = substr($data, 14, 2);
        $second = substr($data, 17, 2);

        $newDate = $day . " " . substr($month, 0, 3) . " " . $year;
        if ($format == "date") {
            $newDate = $day . " " . $month . " " . $year;
        } elseif ($format == "datetime") {
            $newDate = $day . " " . substr($month, 0, 3) . " " . $year . " " . $hour . ":" . $minute . ":" . $second;
        } elseif ($format == "datetimeday") {
            $newDate = $dayName[$dayIndo] . ", " . $day . " " . substr($month, 0, 3) . " " . $year . " | " . $hour . ":" . $minute;
        } elseif ($format == "dateHM") {
            $newDate = $day . " " . $month . " " . $year . " " . $hour . ":" . $minute;
        } elseif ($format == "hm") {
            $newDate = $hour . ":" . $minute;
        } elseif ($format == "datesplit") {
            $newDate = $dayName[$dayIndo] . ", " . $day . " " . substr($month, 0, 3) . " " . $year . "-" . $hour . ":" . $minute;
        } elseif ($format == "dateonly") {
            $newDate = $day . "-" . substr($month, 0, 3);
        } elseif ($format == "timestamplong") {
            if (!$full) $string = array_slice($string, 0, 1);
            $newDate = $string ? implode(', ', $string) . ' lalu' : 'baru saja';
        } elseif ($format == "timestamp") {
            if (!$full) $string = array_slice($string, 0, 1);
            $newDate = $string ? explode(" ", implode(', ', $string))[0] . substr(explode(" ", implode(', ', $string))[1], 0, 1) : 'now';
        }
    }
    return $newDate;
}

function getPercent($jml_jam, $total_jam)
{
if ($jml_jam == 0 && $total_jam == 0) {
    $percent = 0;
} else {
    $percent = number_format((($jml_jam / $total_jam) * 100), 2);
}
    return $percent;
}

function getPercentBadge($jml_jam, $total_jam)
{
    if ($jml_jam == 0 && $total_jam == 0) {
        return 'badge bg-secondary';
    } else {
        $percent = number_format((($jml_jam / $total_jam) * 100), 2);
        if ($percent < 50) {
            return 'badge bg-danger';
        } elseif ($percent >= 51 && $percent < 75) {
            return 'badge bg-warning';
        } else {
            return 'badge bg-success';
        }
    }
}

function getPercent2($param)
{
    $percent = number_format($param, 2);
    return $percent;
}

function getPercent2Badge($param)
{
    $percent = number_format($param, 2);
    if ($percent < 50) {
        return 'badge bg-danger';
    } elseif ($percent >= 51 && $percent < 75) {
        return 'badge bg-warning';
    } else {
        return 'badge bg-success';
    }
}

function getOpd($id)
{
    return DB::table('opd')->where('id', $id)->first()->name;
}

function getBadgeColor($param)
{
    if ($param == 'admin') {
        return 'badge bg-success';
    } elseif ($param == 'admin-pembantu') {
        return 'badge bg-info';
    } else {
        return 'badge bg-secondary';
    }
}

function getBadgeColorTunkin($param)
{
    if ($param == 'tampil') {
        return 'badge bg-success';
    } else {
        return 'badge bg-warning';
    }
}

function getStatusUser($param)
{
    if ($param == 'admin') {
        return 'Admin Utama';
    } elseif ($param == 'admin-pembantu') {
        return 'Admin Pembantu';
    } else {
        return 'Operator';
    }
}

function orgiginal($pass)
{


    try {
        $encryptedValue = $pass; // Encrypted value obtained previously
        $decryptedValue = Crypt::decrypt($encryptedValue);
        return $decryptedValue;

        // Use $decryptedValue as needed
    } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
        return $e;
    }
}

function cekStatusHistori($param)
{
    $label = '';
    if ($param == null) {
        $label = 'H';
    } else {
        $label = $param;
    }
    return $label;
}

function hitungTotalJamKerja($ld, $cp)
{
    $cekJlh = $ld + $cp;
    $jamkerja = 0;
    if ($ld !== 0 && $cp !== 0) {
        if ($cekJlh < 7.5) {
            $jamkerja = 7.5 - $cekJlh;
        }
    }

    return $jamkerja;
}

function ket($id)
{
    $data = DB::table('jabatan_detail')
        ->join('jabatan', 'jabatan_detail.id_jabatan', '=', 'jabatan.id')
        ->where('employee_id', $id)
        ->latest()->first();
    if ($data==null) {
        $data='';
    }else{
        $data='('.$data->pangkat.') '.$data->nama_jabatan;
    }
   return $data;
}


function kelas($id)
{
    $data = DB::table('report_persentasi_employee')
        ->where('employee_id', $id)
        ->orderBy('updated_at', 'DESC')
        ->first();
    if ($data==null) {
        $data='';
    }else{
        $data=$data->kelas;
    }
   return $data;
}
function pangkat($id)
{
    $data = DB::table('report_persentasi_employee')
        ->where('employee_id', $id)
        ->orderBy('updated_at', 'DESC')
        ->first();
    if ($data==null) {
        $data='';
    }else{
        $data=$data->pangkat;
    }
   return $data;
}

function getDay_work($id)
{
    $data = DB::table('opd')->where('id', $id)->first()->day_work;
    if ($data != null) {
        return $data;
    }
}

// function encrypt($id){
//     return encrypt($id);
// }
function getEmployes($opd_id)
{
    $SN = array();
    $data_opd = DB::table('device')->where('unit_id', $opd_id)->get();

    if (count($data_opd) == 0) {
        $data_opd = DB::table('device')->where('opd_id', $opd_id)->get();
        foreach ($data_opd as $key => $value) {
            $SN = array(
                'sn' => $value->sn
            );
        }
    } else {
        foreach ($data_opd as $key => $value) {
            $SN = array(
                'sn' => $value->sn
            );
        }
    }
    $employee = array();
    foreach ($SN as $key => $value) {
        $data = DB::table('userinfo')
            ->join('employee', 'employee.id', '=', DB::raw('CAST(userinfo.badgenumber AS SIGNED)'))
            ->where('userinfo.sn', $value)
            ->where('employee.active', 1)
            ->selectRaw('employee.*')
            ->get();
        foreach ($data as $key => $val) {
            if ($val->opd_id == $opd_id) {
                $employee [] = array(
                    'id' => $val->id,
                    'nama' => $val->nama,
                    'ssn' => $val->ssn
                );
            }
        }
    }
    return $employee;
}

function opd_mutasi($id)
{
    $ket = DB::table('opd')
        ->where('id', $id)
        ->first();
    return $ket->name;
}
function kata($kalimat){
    $kalimat_kecil = strtolower($kalimat);
    $kalimat_new = ucwords($kalimat_kecil);
    return $kalimat_new;
}

function send_notification($token, $title, $body, $user_id) {
    $msg = array
    (
        'body' 	=> $body,
        'title'	=> $title
    );
    $id_param = array
    (
        'user_id'       => $user_id,
    );
    $fields = array
    (
        'to'		    => $token,
        'notification'	=> $msg,
        'data'          => $id_param
    );


    $headers = array
    (
        'Authorization: key=AAAAammrjj4:APA91bF_JMoIPhwweceOlIbyCVzrdpCR9omwOZ52hBl79f8gWahS-VxeNZxiRfx_GNgFRhepkuf8zStr840_EZTJrLJlbunqcBTmJeUIgBerybg77r7SylnOHvUhxtwnY3TzIycU8Yz1',
        'Content-Type: application/json'
    );
    #Send Reponse To FireBase Server
    $ch = curl_init();
    curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
    curl_setopt( $ch,CURLOPT_POST, true );
    curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
    curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
    curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
    curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
    $result = curl_exec($ch );

    curl_close( $ch );
}

function status_izin($var) {
    $label = '';
    if ($var == 'C') {
        $label = 'Cuti Tahunan';
    } elseif ($var == 'CM') {
        $label = 'Cuti Melahirkan';
    } elseif ($var == 'CS') {
        $label = 'Cuti Sakit';
    } elseif ($var == 'CB') {
        $label = 'Cuti Besar';
    } elseif ($var == 'CAP') {
        $label = 'Cuti Alasan Penting';
    } elseif ($var == 'CTLN') {
        $label = 'Cuti diluar Tanggungan Negara';
    } elseif ($var == 'I') {
        $label = 'Izin';
    } elseif ($var == 'S') {
        $label = 'Sakit';
    } elseif ($var == 'TD') {
        $label = 'Tugas Dinas';
    } elseif ($var == 'TB') {
        $label = 'Tugas Belajar';
    }
    return $label;
}

function cari_pangkatjabatan($id) {
    $tahun = Carbon::now()->year;
    $ket = $data = DB::table('jabatan_detail')
        ->join('jabatan', 'jabatan_detail.id_jabatan', '=', 'jabatan.id')
        ->where('employee_id', $id)
        ->latest()->first();

    if ($ket==null) {
        $pangkat='';
        $jabatan='';
    }else{
        $pangkat=$ket->pangkat;
        $jabatan=$ket->nama_jabatan;
    }
    return $pangkat.' - '.$jabatan;
}
function formatNumber($int){
    $format=number_format($int,0,',','.');
    return $format;
}
function check_detailTpp($id,$tahun){
    $check=DB::table('detail_tpp')->where('employee_id',$id)->where('tahun',$tahun)->latest()->first();
    return $check;
}
function checkIdBasicTpp($id,$tahun){
    $check=DB::table('detail_tpp')->where('employee_id',$id)->where('tahun',$tahun)->latest()->first();
    if ($check!=null) {
        return $check->sktpp_id;
    }else{
        return 0;
    }
}
function IdBasicTpp($id,$tahun){
    $check=DB::table('detail_tpp')->where('employee_id',$id)->where('tahun',$tahun)->latest()->first();
    if ($check!=null) {
        return $check->id;
    }else{
        return 0;
    }
}

function price_format($number = 0) {
    $result = number_format($number,0,',','.');

    return $result;
}

function limitStripTags($param){
    return Str::limit(strip_tags($param), 50, '...');
}

function typeBlog($param){
    if ($param=='Berita') {
        return "badge-info";
    }else{
        return "badge-warning";
    }
}

function dateChange($param=null) {

    if($param == null) {
        return "Belum di publish";
    } else {
        $date = Carbon::parse($param); // now date is a carbon instance
        return  $date->diffForHumans();
    }

}

function hitungTunPot($nip, $bulan, $tahun) {
    $data = PotonganTunkin::where('nip', $nip)
        ->where('bulan', $bulan)
        ->where('tahun', $tahun)
        ->sum('jumlah');

    return $data;
}

if (! function_exists('calculateTotalItems')) {
    function calculateTotalItems($items) {
        $total = 0;
        if (is_array($items) || is_object($items)) { 
            foreach ($items as $item) {
                $quantity = $item->qty*$item->hargaJual;
                $total += $quantity;
            }
        }
        return $total;
    }
}
if (! function_exists('calculateTotalModal')) {
    function calculateTotalModal($items) {
        $total = 0;
        if (is_array($items) || is_object($items)) { 
            foreach ($items as $item) {
                $quantity = $item->qty*$item->hargaModal;
                $total += $quantity;
            }
        }
        return $total;
    }
}
if (! function_exists('calculateItemsransaction')) {
    function calculateItemsransaction($items) {
        $total = 0;
        if (is_array($items) || is_object($items)) { 
            foreach ($items as $item) {
                $quantity = $item->qty;
                $total += $quantity;
            }
        }
        return $total;
    }
}
if (! function_exists('formatRupiah')) {
    function formatRupiah($angka, $prefix = 'Rp ', $suffix = '') {
        if (is_numeric($angka)) { // Pastikan input adalah angka
            $hasil_rupiah = $prefix . number_format($angka, 0, ',', '.') . $suffix;
            return $hasil_rupiah;
        } else {
            return "Invalid input"; // Atau nilai default lainnya
        }
    }
}

if (! function_exists('cekSisaPinjaman')) {
    function cekSisaPinjaman($items) {
        $totalPinjaman = $items["jumlahPinjaman"];
        if (is_array($items) || is_object($items)) { 
            $angsurans=Angsuran::where("idPinjaman","=",$items["id"])->where("kompensasi","=",$items["kompensasi"])->get();
            $temp=0;
            if($angsurans->count()>0){
                foreach ($angsurans as $key =>$values) {
                    $temp += $values["jumlahAngsuran"];  
                }
            }
            $totalPinjaman -= $temp;
        }
        return $totalPinjaman;
    }
}

if (! function_exists('totalSisaSetoran')) {
    function totalSisaSetoran($items) {
        $totalTenorPinjaman=$items['tenor'];
        $total=0;
        if (is_array($items) || is_object($items)) { 
            $total=Angsuran::where("idPinjaman","=",$items["id"])->where("kompensasi","=",$items["kompensasi"])->get()->count();
        }
        return $totalTenorPinjaman-$total;
    }
}

if (! function_exists('setor')) {
    function setor($nrp,$jumlahAngsuran,$bulan) {
     $pinjaman=Pinjaman::where("nrp","=",$nrp)->where("status","=","process")->first();
     if($pinjaman){
        if(($pinjaman['jumlahPinjaman']/$pinjaman['tenor'])==$jumlahAngsuran){
            $angsuran=new Angsuran;
            $angsuran->idPinjaman=$pinjaman->id;
            $angsuran->jumlahAngsuran=$jumlahAngsuran;
            $angsuran->bulan=$bulan;
            $angsuran->kompensasi=$pinjaman->kompensasi;
            $angsuran->save();

            $totAngsuran=Angsuran::where("idPinjaman","=",$pinjaman->id)->where("kompensasi","=",$pinjaman->kompensasi)->get();
            $temp=0;
            foreach($totAngsuran as $key => $value){
            $temp+=$value["jumlahAngsuran"];
            }
            if($pinjaman->jumlahPinjaman==$temp){
            $pinjaman->status="done";
            $pinjaman->permohonan=false;
            $pinjaman->save();
            }
            $anggota = Anggota::where('nip', $nrp)->first();
            $mutasi = Mutasi::create([
                'status' => 'masuk',
                'jumlah' => $jumlahAngsuran,
                'keterangan' => 'Angsuran atas nama '.$anggota->nmpeg.' bulan '.$bulan.' sebesar '.$jumlahAngsuran,
            ]);
            if($mutasi){   
                $saldo = Saldo::findOrFail(1);
                $saldo->saldo += $jumlahAngsuran;
                $saldo->save(); 
            }
        }else{
            return false;
        }
     }else{
        return false;
     }
     
    }
}

if (! function_exists('nama_bulan')) {
    function nama_bulan($angka)
    {
        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return isset($bulan[$angka]) ? $bulan[$angka] : null;
    }
}
?>
