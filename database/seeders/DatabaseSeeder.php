<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //  $data=[
        //      [
        //          'username'=> 'setda' ,
        //          'password' =>Hash::make('setda'), // password
        //          'opd_id'=> 1,
        //          'isAdmin'=> false,
        //          'email'=> 'setda@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dispar' ,
        //          'password' =>Hash::make('dispar'), // password
        //          'opd_id'=> 2,
        //          'isAdmin'=> false,
        //          'email'=> 'dispar@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dikbudpora' ,
        //          'password' =>Hash::make('dikbudpora'), // password
        //          'opd_id'=> 3,
        //          'isAdmin'=> false,
        //          'email'=> 'dikbudpora@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dikes' ,
        //          'password' =>Hash::make('dikes'), // password
        //          'opd_id'=> 4,
        //          'isAdmin'=> false,
        //          'email'=> 'dikes@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'rsud' ,
        //          'password' =>Hash::make('rsud'), // password
        //          'opd_id'=> 5,
        //          'isAdmin'=> false,
        //          'email'=> 'rsud@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dkp3' ,
        //          'password' =>Hash::make('dkp3'), // password
        //          'opd_id'=> 6,
        //          'isAdmin'=> false,
        //          'email'=> 'dkp3@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'pupr' ,
        //          'password' =>Hash::make('pupr'), // password
        //          'opd_id'=> 7,
        //          'isAdmin'=> false,
        //          'email'=> 'pupr@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'bkpsdm' ,
        //          'password' =>Hash::make('bkpsdm'), // password
        //          'opd_id'=> 8,
        //          'isAdmin'=> true,
        //          'email'=> 'bkpsdm@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'disdukcapil' ,
        //          'password' =>Hash::make('disdukcapil'), // password
        //          'opd_id'=> 9,
        //          'isAdmin'=> false,
        //          'email'=> 'disdukcapil@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dishub' ,
        //          'password' =>Hash::make('dishub'), // password
        //          'opd_id'=> 10,
        //          'isAdmin'=> false,
        //          'email'=> 'dishub@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'tanjung' ,
        //          'password' =>Hash::make('tanjung'), // password
        //          'opd_id'=> 11,
        //          'isAdmin'=> false,
        //          'email'=> 'tanjung@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dp2kbpmd' ,
        //          'password' =>Hash::make('dp2kbpmd'), // password
        //          'opd_id'=> 12,
        //          'isAdmin'=> false,
        //          'email'=> 'dp2kbpmd@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'kpu' ,
        //          'password' =>Hash::make('kpu'), // password
        //          'opd_id'=> 13,
        //          'isAdmin'=> false,
        //          'email'=> 'kpu@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dispusarsip' ,
        //          'password' =>Hash::make('dispusarsip'), // password
        //          'opd_id'=> 14,
        //          'isAdmin'=> false,
        //          'email'=> 'dispusarsip@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'bapenda' ,
        //          'password' =>Hash::make('bapenda'), // password
        //          'opd_id'=> 15,
        //          'isAdmin'=> false,
        //          'email'=> 'bapenda@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'diskominfo' ,
        //          'password' =>Hash::make('diskominfo'), // password
        //          'opd_id'=> 16,
        //          'isAdmin'=> false,
        //          'email'=> 'diskominfo@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'kayangan' ,
        //          'password' =>Hash::make('kayangan'), // password
        //          'opd_id'=> 17,
        //          'isAdmin'=> false,
        //          'email'=> 'kayangan@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'inspektorat' ,
        //          'password' =>Hash::make('inspektorat'), // password
        //          'opd_id'=> 18,
        //          'isAdmin'=> false,
        //          'email'=> 'inspektorat@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'pemenang' ,
        //          'password' =>Hash::make('pemenang'), // password
        //          'opd_id'=> 19,
        //          'isAdmin'=> false,
        //          'email'=> 'pemenang@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'gangga' ,
        //          'password' =>Hash::make('gangga'), // password
        //          'opd_id'=> 20,
        //          'isAdmin'=> false,
        //          'email'=> 'gangga@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dinsos' ,
        //          'password' =>Hash::make('dinsos'), // password
        //          'opd_id'=> 21,
        //          'isAdmin'=> false,
        //          'email'=> 'dinsos@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'bkad' ,
        //          'password' =>Hash::make('bkad'), // password
        //          'opd_id'=> 22,
        //          'isAdmin'=> false,
        //          'email'=> 'bkad@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'bayan' ,
        //          'password' =>Hash::make('bayan'), // password
        //          'opd_id'=> 23,
        //          'isAdmin'=> false,
        //          'email'=> 'bayan@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'bpbd' ,
        //          'password' =>Hash::make('bpbd'), // password
        //          'opd_id'=> 24,
        //          'isAdmin'=> false,
        //          'email'=> 'bpbd@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'satpolpp' ,
        //          'password' =>Hash::make('satpolpp'), // password
        //          'opd_id'=> 25,
        //          'isAdmin'=> false,
        //          'email'=> 'satpolpp@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'setwan' ,
        //          'password' =>Hash::make('setwan'), // password
        //          'opd_id'=> 26,
        //          'isAdmin'=> false,
        //          'email'=> 'setwan@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'ptspnaker' ,
        //          'password' =>Hash::make('ptspnaker'), // password
        //          'opd_id'=> 27,
        //          'isAdmin'=> false,
        //          'email'=> 'ptspnaker@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dlh' ,
        //          'password' =>Hash::make('dlh'), // password
        //          'opd_id'=> 28,
        //          'isAdmin'=> false,
        //          'email'=> 'dlh@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'bappeda' ,
        //          'password' =>Hash::make('bappeda'), // password
        //          'opd_id'=> 29,
        //          'isAdmin'=> false,
        //          'email'=> 'bappeda@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'diskoprindag' ,
        //          'password' =>Hash::make('diskoprindag'), // password
        //          'opd_id'=> 30,
        //          'isAdmin'=> false,
        //          'email'=> 'diskoprindag@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'dpkp' ,
        //          'password' =>Hash::make('dpkp'), // password
        //          'opd_id'=> 31,
        //          'isAdmin'=> false,
        //          'email'=> 'dpkp@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],
        //      [
        //          'username'=> 'damkar' ,
        //          'password' =>Hash::make('damkar'), // password
        //          'opd_id'=> 32,
        //          'isAdmin'=> false,
        //          'email'=> 'damkar@lombokutarakab.go.id',
        //          'email_verified_at' => now(),
        //          'remember_token' => Str::random(60),
        //      ],

        //  ];

        //  foreach ( array_chunk($data, 15) as $value) {
        //      DB::table('users')->insert($value);
        //  }

        $dataOld = DB::table('employee_att')->get();
        $dataNew=[];
        foreach ($dataOld as $key => $value) {
            $dataNew[]=[
                "id"=> $value->id,
                "check_in_att"=> getTime($value-> check_in_att),
                "check_out_att"=>getTime($value->check_out_att),
                "date"=> $value->date,
                "status"=> $value->status,
                "employee_id"=> $value->employee_id,
                "jml_hari_kerja"=>$value->jml_hari_kerja,
                "opd_id"=> $value->opd_id,
                "unit_id"=> $value->unit_id,
                "verified"=> $value->verified,
                "verified_at"=>$value->verified_at,
                "verified_by"=> $value->verified_by,
                "verified_status"=>$value->verified_status,
                "status_temp"=>$value->status_temp,
                "jam_kerja"=>$value->jam_kerja,
                "jam_kurang"=>$value->jam_kurang,
                "total"=>$value->total,
                "range_att_id"=> $value->range_att_id,
                "trash"=>$value->trash,
                "time_ld"=>$value->time_ld,
                "time_cp"=> $value->time_cp,
                "count_ld"=> $value->count_ld,
                "count_cp"=> $value->count_cp,
                "percent_ld_cp"=> $value->percent_ld_cp,
                "manual_add"=>$value->manual_add,
                "done_gak"=>'Y'
            ];
        }

        foreach ( array_chunk($dataNew, 1000) as $value) {
            DB::table('employee_att_copy')->insert($value);
        }



    }
}
