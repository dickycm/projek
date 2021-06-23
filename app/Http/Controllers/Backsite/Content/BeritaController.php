<?php

namespace App\Http\Controllers\Backsite\Content;

use App\Http\Controllers\Controller;
use App\Models\Content\KontenBerita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $domain = DB::table('m_domain')->get();
        $data = KontenBerita::orderBy('id', 'desc')->get();
        if ($request->ajax()) {
            return datatables()->of($data)
                ->addcolumn('gambar', function ($data) {
                    $gambar = '<img src="" alt="">';
                    return $gambar;
                })->editColumn('deskripsi', function ($data) {
                    $string = str_replace(["<p>", "</p>"], " ", strip_tags($data->deskripsi, '<p>'));
                    $str = substr($string, 0, 200) . '...';
                    return $str;
                })->addcolumn('tayang', function ($data) {
                    $tayang = $data->tayang == '1' ? 'checked' : '';
                    $button = '
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="tayang custom-control-input" id="tayang-' . $data->id . '" ' . $tayang . ' value="' . $data->id . '">
                        <label class="custom-control-label" for="tayang-' . $data->id . '" ></label>
                    </div>';
                    return $button;
                })
                ->addcolumn('moderator', function ($data) {
                    $moderator = $data->moderator == '1' ? 'checked' : '';
                    $button = '
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="moderator custom-control-input" id="moderator' . $data->id . '" ' . $moderator . ' value="' . $data->id . '">
                        <label class="custom-control-label" for="moderator' . $data->id . '"></label>
                    </div>';
                    return $button;
                })
                // ->addcolumn('moderator', function ($data) {
                //     $button = '<button class="moderator btn btn-primary btn-sm" id="' . $data->id . '" name="moderator" >Moderator</button>';
                //     return $button;
                // })
                ->addColumn('aksi', function ($data) {
                    $button = ' <div class="dropdown">
                    <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                    <ul class="dropdown-menu dropdown-menu-right">
                      <li>
                      <button class="edit btn btn-sm mr-1" id="' . $data->id . '" name="edit" >Edit</button>
                      </li>
                      <li>
                      <button class="hapus btn btn-sm " id="' . $data->id . '" name="hapus">Delete</button>
                      </li>
                    </ul>
                </div>';
                    return $button;
                })
                ->rawColumns(['aksi', 'tayang', 'moderator', 'gambar'])
                ->make(true);
        }

        return view('pages/backsite/content.news.index', compact('data', 'domain'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string',
            'deskripsi' => 'required',
            'jadwal_tayang' => 'required',
            'status_kontent' => 'required',
        ];

        $message = [
            'title.required' => 'Kolom judul tidak boleh kosong!',
            'deskripsi.required' => 'Kolom deskripsi tidak boleh kosong!',
            'jadwal_tayang.required' => 'Kolom jadwal tidak boleh kosong!',
            'status_kontent.required' => 'Kolom status artikel tidak boleh kosong!',
        ];

        $validasi = Validator::make($request->all(), $rules, $message);
        if ($validasi->fails()) {
            return response()->json(['message' => $validasi->errors()->first()], 422);
        }

        $data = new kontenBerita;
        //$data->foto = $request->foto;
        $data->judul = $request->title;
        $data->deskripsi = $request->deskripsi;
        $data->tayang = 1;
        $data->moderator = 0;
        $data->slug = Str::slug($request->title);
        $data->dibuat_oleh = Auth::user()->id;
        $data->dibuat_tgl = date('Y-m-d H:i:s');
        $data->jadwal_tayang = $request->jadwal_tayang;
        $data->status_konten = $request->status_kontent;
        $data->save();

        if ($data) {
            return response()->json(['message' => 'Data Berhasil Disimpan'], 200);
        } else {
            return response()->json(['message' => 'Data Gagal Disimpan'], 422);
        }
    }


    //Ck Editor Image Upload
    public function ckEditorUpload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $request->file('upload')->move(public_path('images'), $fileName);

            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $url = asset('images/' . $fileName);
            $msg = 'Image uploaded successfully';
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";

            @header('Content-type: text/html; charset=utf-8');
            echo $response;
        }
    }

    //Change status tayang
    public function tayang(Request $request)
    {
        $data = KontenBerita::find($request->id);
        if ($data->tayang == 0) {
            $data->tayang = 1;

            $data->save();
        } else {
            $data->tayang = 0;

            $data->save();
        }

        return response()->json(['success' => 'Status berhasil diubah'], 200);
    }

    //Change status moderator
    public function moderator(Request $request)
    {
        $data = KontenBerita::find($request->id);
        if ($data->moderator == 0) {
            $data->moderator = 1;

            $data->save();
        } else {
            $data->moderator = 0;

            $data->save();
        }

        return response()->json(['success' => 'Status berhasil diubah'], 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $data = KontenBerita::find($request->id);
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'title' => 'required|string',
            'deskripsi' => 'required',
            'jadwal_tayang' => 'required',
            'status_kontent' => 'required',
        ];

        $message = [
            'title.required' => 'Kolom judul tidak boleh kosong!',
            'deskripsi.required' => 'Kolom deskripsi tidak boleh kosong!',
            'jadwal_tayang.required' => 'Kolom jadwal tidak boleh kosong!',
            'status_kontent.required' => 'Kolom status artikel tidak boleh kosong!',
        ];

        $validasi = Validator::make($request->all(), $rules, $message);
        if ($validasi->fails()) {
            return response()->json(['message' => $validasi->errors()->first()], 422);
        }

        $data = KontenBerita::find($request->id);
        //$data->foto = $request->foto;
        $data->judul = $request->title;
        $data->deskripsi = $request->deskripsi;
        $data->tayang = 1;
        $data->moderator = 0;
        $data->slug = Str::slug($request->title);
        $data->dibuat_oleh = Auth::user()->id;
        $data->dibuat_tgl = date('Y-m-d H:i:s');
        $data->jadwal_tayang = $request->jadwal_tayang;
        $data->status_konten = $request->status_kontent;
        $data->update();

        if ($data) {
            return response()->json(['message' => 'Data Berhasil Disimpan'], 200);
        } else {
            return response()->json(['message' => 'Data Gagal Disimpan'], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $data = KontenBerita::find($request->id);
        $data->delete($data);

        if ($data) {
            return response()->json(['message' => 'Data Berhasil Dihapus']);
        } else {
            return response()->json(['message' => 'Data Gagal Dihapus']);
        }
    }
}
