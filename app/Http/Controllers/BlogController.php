<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use phpDocumentor\Reflection\Types\Null_;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Carbon\Carbon;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [];
        $bagian = Auth::user()->bagian;
        if ($bagian == 0) {
            $data = Blog::with('bagian')
                ->where('type', 'Berita')
                ->orderBy('id', 'desc')
                ->limit(100)->get();
        } else {
            $data = Blog::with('bagian')->where('id_bagian', $bagian)
                ->where('type', 'Berita')->orderBy('id', 'desc')->limit(100)->get();
        }

        return view('Backend.blogs.Index', [
            'title' => 'Berita',
            'blogs' => $data,
            'bagian' => $bagian
        ]);
    }

    public function pengumuman()
    {
        $data = [];
        $bagian = Auth::user()->bagian;
        if ($bagian == 0) {
            $data = Blog::with('bagian')->where('type', 'Pengumuman')->orderBy('id', 'desc')->limit(100)->get();
        } else {
            $data = Blog::with('bagian')->where('id_bagian', $bagian)
                ->where('type', 'Pengumuman')->orderBy('id', 'desc')->limit(100)->get();
        }
        return view('Backend.blogs.Index', [
            'title' => 'Pengumuman',
            'blogs' => $data,
            'bagian' => $bagian
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Backend.blogs.addNews', [
            'title' => 'Tambah Berita',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:10|max:250',
            'slug' => 'required|unique:blogs|min:10',
            'type' => 'required',
            'body' => 'required|min:50',
            'image' => 'image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);
        $bagian = Auth::user()->bagian;
        $blog = new Blog;
        $blog->image = $request->file('image')->store('post-images');
        $blog->title = $request->title;
        $blog->type = $request->type;
        $blog->id_bagian = $bagian;
        $blog->slug = $request->slug;
        $blog->body = $request->body;
        $blog->excerpt = Str::limit(strip_tags($request->body), 200, '...');
        $blog->status = 0;
        $blog->save();
        return redirect()->route('blogs.index')->with('success', 'Berita atau Pengumuman terbaru berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\Blog $blog
     * @return \Illuminate\Http\Response
     */
    public function show(Blog $blog)
    {
        $id = $blog->id;
        $data = Blog::with('bagian')
            ->where('id', $id)
            ->first();

        return view('Backend.blogs.showNews', [
            'title' => 'Detail Berita',
            'dataBlog' => $data,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\Blog $blog
     * @return \Illuminate\Http\Response
     */
    public function edit(Blog $blog)
    {
        return view('Backend.blogs.editNews', [
            'title' => 'Edit Berita',
            'dataNews' => $blog,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Blog $blog
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Blog $blog)
    {
        $rules = [
            'title' => 'required',
            'type' => 'required',
            'body' => 'required|min:50',
            'image' => 'image|mimes:jpeg,png,jpg,svg|max:2048',
        ];

        if ($request->published == 0) {
            Blog::where('slug', $blog->slug)
                ->update([
                    'status' => 1,
                    'published_at' => date('Y-m-d H:i:s')
                ]);
        }
        if ($request->published == 1) {
            Blog::where('slug', $blog->slug)
                ->update([
                    'status' => 0,
                    'published_at' => Null

                ]);
        }
        if ($request->published == 2) {
            if ($request->slug != $blog->slug) {
                $rules['slug'] = 'required|unique:blogs|min:10';
            }

            $validatedData = $request->validate($rules);

            $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 200, '...');
            $validatedData['status'] = 0;

            if ($request->file('image')) {
                if ($request->oldImage) {
                    Storage::delete($request->oldImage);
                }
                $validatedData['image'] = $request->file('image')->store('post-images');
            }

            Blog::where('slug', $blog->slug)
                ->update($validatedData);
        }


        return redirect()->route('blogs.index')->with('success', 'Proses berhasil dijalankan');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Blog $blog
     * @return \Illuminate\Http\Response
     */
    public function destroy(Blog $blog)
    {
        $blog->delete();
        if ($blog->image) {
            Storage::delete($blog->image);
        }
        return back()->withStatus('Data Anda Berhasil Di Hapus');
    }


    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(Blog::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }

    public function downloadLaporanHarian(Request $request)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');

        // Ambil data yang diupload pada tanggal tersebut
        $blogs = Blog::with('bagian')->whereDate('created_at', $tanggal)->get();

        $uploadCounts = [];
        foreach ($blogs as $blog) {
            $bagianName = $blog->id_bagian == '0' || empty($blog->bagian) ? 'ADMIN POLRES' : strtoupper(trim($blog->bagian->name));
            if (!isset($uploadCounts[$bagianName])) {
                $uploadCounts[$bagianName] = 0;
            }
            $uploadCounts[$bagianName]++;
        }

        // Define exact categories based on user's image
        $categories = [
            'BAG' => [
                'BAG OPS',
                'BAG LOG',
                'BAG SDM',
                'BAG REN'
            ],
            'SAt' => [
                'SAT RESKRIM',
                'SAT NARKOBA',
                'SAT INTELKAM',
                'SAT SAMAPTA',
                'SAT BINMAS',
                'SAT LANTAS',
                'SAT TAHTI',
                'SAT POLAIR'
            ],
            'SIE' => [
                'SUI KEU',
                'SI KEU',
                'SI UM',
                'SI WAS',
                'SI PROPAM',
                'SI TIK',
                'SI HUMAS',
                'SI KUM',
                'SI DOKES',
                'SPKT'
            ],
            'POLSEK2' => [
                'POLSEK PEMENANG',
                'POLSEK TANJUNG',
                'POLSEK GANGGA',
                'POLSEK KAYANGAN',
                'POLSEK BAYAN',
                'SUBSEKTOR GILI INDAH'
            ]
        ];

        // Format tanggal bahasa indonesia
        $tanggal_format = strtoupper(\Carbon\Carbon::parse($tanggal)->translatedFormat('j F Y'));

        $pdf = \PDF::loadView('Backend.blogs.laporan_pdf', [
            'tanggal' => $tanggal,
            'tanggal_format' => $tanggal_format,
            'categories' => $categories,
            'uploadCounts' => $uploadCounts
        ]);

        return $pdf->stream('Laporan_Harian_SIAP_KLU_' . $tanggal . '.pdf');
    }
}
