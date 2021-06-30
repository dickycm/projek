<?php

namespace App\Http\Controllers\Backsite\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content\KontenVideo;
use App\Models\Report\MDomain;
use App\Models\Report\MUser;
use Illuminate\Support\Facades\DB;

use Ixudra\Curl\Facades\Curl;


use Validator;
use Auth;
use File;
Use Str;
use Storage;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        $data = KontenVideo::orderBy('id', 'desc');
        $admins = DB::table('admins')->where('id', Auth::user()->id )->value('email');

        if ($request->ajax()) {
            return datatables()->of($data)
                ->addColumn('cover', function ($data) {
                    $cover = '<img src="/storage/'.session('domain').'/cover/'. $data->cover .'" alt="" width="160" height="120" >';
                    return $cover;
                })
                ->addColumn('status', function ($data) {
                    $status = '';
                    $title = '';
                    if ($data->status_konten == 0) {
                        $status = 'badge-secondary';
                        $title = 'Draf';
                    } elseif ($data->status_konten == 1) {
                        $status = 'badge-warning';
                        $title = 'Progress';
                    } else {
                        $status = 'badge-success';
                        $title = 'Terkirim';
                    }

                    $button = '<span class="badge ' . $status . '">' . $title . '</span>';
                    return $button;
                })
                ->addcolumn('moderator', function ($data) {
                    $moderator = $data->moderator == '1' ? 'checked' : '';
                    $checkModerator = $data->moderator == '1' ? 'Moderator' : 'Not Moderator';
                    $button = '
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="moderator custom-control-input" id="moderator' . $data->id . '" ' . $moderator . ' value="' . $data->id . '">
                        <label class="custom-control-label" for="moderator' . $data->id . '">'.$checkModerator.'</label>
                    </div>';
                    return $button;
                })
                ->addcolumn('tayang', function ($data) {
                    $tayang = $data->tayang == '1' ? 'checked' : '';
                    $checkTayang = $data->tayang == '1' ? 'Show' : 'Not Show';
                    $button = '
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="tayang custom-control-input" id="tayang' . $data->id . '" ' . $tayang . ' value="' . $data->id . '">
                        <label class="custom-control-label" for="tayang' . $data->id . '">'.$checkTayang.'</label>
                    </div>';
                    return $button;
                })
                ->addColumn('aksi', function ($data) {
                    $kirim = $data->status_konten >= 1 ? 'none' : '';
                    $button = ' <div class="dropdown text-center">
                    <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                    <ul class="dropdown-menu dropdown-menu-right">
                      <li>
                      <button class="edit btn btn-sm mr-1 button_modal-edit" id="' . $data->id . '" name="edit" data-toggle="modal" data-target="#modal_edit" data-id="'. $data->id .'"><i class="fas fa-edit nav-icon"></i> Edit</button>
                      </li>
                      <li>
                      <button class="hapus btn btn-sm button_delete" id="' . $data->id . '" name="hapus" data-id="'. $data->id .'"><i class="fas fa-trash nav-icon"></i> Delete</button>
                      </li>
                      <li>
                      <button class="detail btn btn-sm" id="preview" name="preview" data-toggle="modal" data-target="#modal_detail" data-id="'. $data->id .'"><i class="fas fa-eye nav-icon"></i>  Preview</button>
                      </li>
                      <li>
                      <button class="kirim btn btn-sm" id="kirim" name="kirim"  data-id="'. $data->id .'" style="display: '. $kirim .'"><i class="fas fa-paper-plane nav-icon"></i> Kirim</button>
                      </li>
                    </ul>
                </div>';
                    return $button;
                })
                ->rawColumns(['cover', 'aksi', 'moderator', 'tayang', 'status'])
                ->make(true);
        }


        return view('pages/backsite/content.video.index', compact('data', 'admins'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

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
            'judul' => 'required|string',
            'deskripsi' => 'required',
            'video' => 'required',
            'thumbnail' => 'required',
            // 'status_konten' => 'required',
        ];

        $message = [
            'judul.required' => 'Kolom judul tidak boleh kosong!',
            'deskripsi.required' => 'Kolom deskripsi tidak boleh kosong!',
            'video.required' => 'Pilih Video Terlbih Dahulu, Lalu Pilih Thumbnail',
            // 'status_konten.required' => 'Kolom status artikel tidak boleh kosong!',
        ];

        $validasi = Validator::make($request->all(), $rules, $message);
        if ($validasi->fails()) {
            return response()->json(['message' => $validasi->errors()->first()], 422);
        }

        $video = new KontenVideo;
        $video->judul = $request->judul;
        $video->deskripsi = $request->deskripsi;

        //upload thumbnail
        // $image_64 = $request->thumbnail;
        // $extension = explode('/', explode(':', substr($image_64, 0, strpos($image_64, ';')))[1])[1];   // .jpg .png .pdf
        // $replace = substr($image_64, 0, strpos($image_64, ',') + 1);
        // $image = str_replace($replace, '', $image_64);
        // $image = str_replace(' ', '+', $image);
        // $imageName = 'cover_' . time() . '.' . $extension;
        // Storage::disk('thumbnail')->put($imageName, base64_decode($image));
        // $video->cover = $imageName;

        // thumbnail
        $image = $request->thumbnail;  // your base64 encoded
        // get ekstensi gambar
        $ext = explode(';base64',$image);
        $ext = explode('/',$ext[0]);
        $ext = $ext[1];
        // set nama untuk gambar
        $cover = strtolower(\Str::random(5).time().'.'.$ext);
        // ambil data gambar
        $image = str_replace('data:image/'.$ext.';base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        // simpan thumbnail ke folder video
        $cover_path = 'storage/'.session('domain').'/cover';
        if (!\File::isDirectory($cover_path)) {
            \File::makeDirectory($cover_path, 0777, true, true);
        }
        \File::put('storage/'. session('domain') .'/cover/' . $cover, base64_decode($image));

        $video->cover = $cover;

        // upload video
        $upload_video = $request->video->store(session('domain') . '/video', 'public');
        $video->video = pathinfo($upload_video)['basename'];

        $jadwal = $request->pilih_tayang;
        if ($jadwal == 1) {
            $video->jadwal_tayang = $request->tayang;
        } else {
            $video->jadwal_tayang = date('Y-m-d H:i:s');
        }

        $video->slug;
        $video->dibuat_oleh = Auth::user()->id;
        $video->dibuat_tgl = date('d-m-Y H:i:s');
        $video->diubah_tgl = null;
        $video->diubah_oleh = null;
        $video->status_konten = 1;
        // dd($video); die();
        $video->save();
        // dd($video); die();

        if ($request->domain) {

            Helper::blas($request->domain,$data->id,0);

        }
        return response()->json([
            'status' => true,
            'message' => 'Berhasil Menambahkan Data'
        ], 200);


    }

    //Draf
    public function draf(Request $request)
    {
        $rules = [
            'judul' => 'required|string',
            'deskripsi' => 'required',
            'video' => 'required',
            'thumbnail' => 'required',
            // 'status_konten' => 'required',
        ];

        $message = [
            'judul.required' => 'Kolom judul tidak boleh kosong!',
            'deskripsi.required' => 'Kolom deskripsi tidak boleh kosong!',
            'video.required' => 'Pilih Video Terlbih Dahulu, Lalu Pilih Thumbnail',
            // 'status_konten.required' => 'Kolom status artikel tidak boleh kosong!',
        ];

        $validasi = Validator::make($request->all(), $rules, $message);
        if ($validasi->fails()) {
            return response()->json(['message' => $validasi->errors()->first()], 422);
        }

        $video = new KontenVideo;
        $video->judul = $request->judul;
        $video->deskripsi = $request->deskripsi;

        // thumbnail
        $image = $request->thumbnail;  // your base64 encoded
        // get ekstensi gambar
        $ext = explode(';base64',$image);
        $ext = explode('/',$ext[0]);
        $ext = $ext[1];
        // set nama untuk gambar
        $cover = strtolower(\Str::random(5).time().'.'.$ext);
        // ambil data gambar
        $image = str_replace('data:image/'.$ext.';base64,', '', $image);
        $image = str_replace(' ', '+', $image);
        // simpan thumbnail ke folder video
        $cover_path = 'storage/'.session('domain').'/cover';
        if (!\File::isDirectory($cover_path)) {
            \File::makeDirectory($cover_path, 0777, true, true);
        }
        \File::put('storage/'. session('domain') .'/cover/' . $cover, base64_decode($image));

        $video->cover = $cover;

        // upload video
        $upload_video = $request->video->store(session('domain') . '/video', 'public');
        $video->video = pathinfo($upload_video)['basename'];

        $jadwal = $request->pilih_tayang;
        if ($jadwal == 1) {
            $video->jadwal_tayang = $request->tayang;
        } else {
            $video->jadwal_tayang = date('Y-m-d H:i:s');
        }         // $video->jadwal_tayang = date('Y-m-d H:i:s');

        $video->slug;
        $video->dibuat_oleh = Auth::user()->id;
        $video->dibuat_tgl = date('d-m-Y H:i:s');
        $video->diubah_tgl = null;
        $video->diubah_oleh = null;
        $video->save();
        // dd($video); die();
        return response()->json([
            'status' => true,
            'message' => 'Data Disimpan ke Draft'
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $videos = KontenVideo::find($request->id);
        // $muser = MUser::orderBy('id', 'desc');
        return response()->json($videos);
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
        $editid = $request->input('edit_id');
        $judul = $request->input('edit_judul');
        $deskripsi = $request->input('edit_keterangan');

        $videos = KontenVideo::find($editid);
        $videos->judul = $judul;
        $videos->deskripsi = $deskripsi;
        $videos->diubah_oleh = Auth::user()->id;
        $videos->diubah_tgl = date('Y-m-d H:i:s');
        $videos->save();

        return response()->json([
            'status' => true,
            'message' => 'Berhasil Mengubah Data'
        ], 200);



    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        // $video = KontenVideo::where('domain_id', session('domain_id'))->findOrFail($request->id);
        $videos = KontenVideo::find($request->id);

        if($videos){
            \File::delete('storage/'.session('domain').'/cover/'.$videos->cover);
            \File::delete('storage/'.session('domain').'/video/'.$videos->video);

            $videos->delete();
            return response()->json([
                'status' => true,
                'message' => 'Berhasil Menghapus Data!'
            ], 200);
        }else{
            return response()->json([
                'status' => true,
                'message' => 'Gagal Menghapus Data!'
            ], 200);
        }

    }

    //Change status moderator
    public function moderator(Request $request)
    {
        $data = KontenVideo::find($request->id);
        if ($data->moderator == 0) {
            $data->moderator = 1;

            $data->save();
        } else {
            $data->moderator = 0;

            $data->save();
        }

        return response()->json(['message' => 'Status berhasil diubah'], 200);
    }

    //Change status tayang
    public function tayang(Request $request)
    {
        $data = KontenVideo::find($request->id);
        if ($data->tayang == 0) {
            $data->tayang = 1;

            $data->save();
        } else {
            $data->tayang = 0;

            $data->save();
        }

        return response()->json(['message' => 'Status berhasil diubah'], 200);
    }

    public function preview(Request $request)
    {
        $videos = KontenVideo::find($request->id);
        // dd($videos); die();
        $admins = DB::table('admins')->where('id', Auth::user()->id )->value('email');
        return response()->json(['videos' => $videos, 'admins' => $admins]);
    }


    public function domain(Request $request)
    {
        $response = Curl::to('https://umapi.schoolmedia.id/api/publik/v1/cms/center/domain_center')
                            ->get();
        $domain = json_decode($response);
        return response()->json($domain);
    }

    public function kirim(Request $req){
        // dd($req->id); die();
        $video = KontenVideo::findOrFail($req->id);
        $video->status_konten = 2;
        $video->diubah_oleh = Auth::user()->id;
        $video->diubah_tgl = date('Y-m-d H:i:s');
        $video->save();

        return response()->json([
            'status' => TRUE,
            'message' => 'Data Berhasil Dikirim'
        ], 200);
    }


}
