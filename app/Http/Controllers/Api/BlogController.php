<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function getBlog()
    {
        $data = Blog::with('bagian:id,nama')
            ->whereBetween('created_at', array(Carbon::now()->subDays(3)->toDateTimeString(), Carbon::now()->toDateTimeString()))
            ->orderBy('id', 'desc')
            ->get();

        foreach ($data as $val) {
            $val->image = asset('storage/' . $val->image);
        }

        if (count($data) > 0) {
            $out = [
                "status" => true,
                "pesan" => "data ada",
                "data" => $data,
            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "data tidak ada",
                "data" => [],
            ];
        }

        return response()->json($out);
    }

    public function blogDetail(Request $request)
    {
        $data = Blog::where('id', $request->id)->orderBy('id', 'desc')->first();
        $data->image = asset('storage/' . $data->image);

        if (!empty($data)) {
            $out = [
                "status" => true,
                "pesan" => "data ada",
                "data" => $data,
            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "data tidak ada",
                "data" => [],
            ];
        }

        return response()->json($out);
    }

    public function blog_by_satbag(Request $request) {
        $data = Blog::where('id_bagian', $request->id)->orderBy('id', 'desc')->limit(50)->get();
        foreach ($data as $val) {
            $val->image = asset('storage/' . $val->image);
        }

        if (count($data) > 0) {
            $out = [
                "status" => true,
                "pesan" => "data ada",
                "data" => $data,
            ];
        } else {
            $out = [
                "status" => false,
                "pesan" => "data tidak ada",
                "data" => [],
            ];
        }

        return response()->json($out);
    }
}
