<?php

namespace App\Http\Controllers\Backsite\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content\KontenVideo;
use App\Models\Report\MDomain;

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
        $data = KontenVideo::all();
        $domains = MDomain::paginate(10);
        // $gambar = {{ asset("/storage/thumbnail/" . $data->cover) }};

        if ($request->ajax()) {
            return datatables()->of($data)
                ->addColumn('cover', function ($data) {
                    $cover = '<img src="" alt="">';
                    return $cover;
                })
                ->addColumn('detail', function ($data) {
                    $button = '<button class="detail btn btn-sm btn-secondary" id="preview" name="preview" data-toggle="modal" data-target="#modal_detail" data-id="'. $data->id .'"><i class="fas fa-eye"></i> Preview</button>';
                    return $button;
                })
                ->addColumn('aksi', function ($data) {
                    $button = ' <div class="dropdown">
                    <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                    <ul class="dropdown-menu dropdown-menu-right">
                      <li>
                      <button class="edit btn btn-sm mr-1 button_modal-edit" id="' . $data->id . '" name="edit" data-toggle="modal" data-target="#modal_edit" data-id="'. $data->id .'">Edit</button>
                      </li>
                      <li>
                      <button class="hapus btn btn-sm button_delete" id="' . $data->id . '" name="hapus" data-id="'. $data->id .'">Delete</button>
                      </li>
                    </ul>
                </div>';
                    return $button;
                })
                ->rawColumns(['detail', 'cover', 'aksi'])
                ->make(true);
        }

        return view('pages/backsite/content.video.index', compact('data', 'domains'));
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
            'video' => 'required',
            'thumbnail' => 'required',
            'status' => 'required',
            'tayang' => 'required',
            'deskripsi' => 'required'
        ];

        $message = [
            'judul.required' => 'Kolom judul tidak boleh kosong!',
            'deskripsi.required' => 'Kolom deskripsi tidak boleh kosong!',
            'tayang.required' => 'Kolom jadwal tidak boleh kosong!',
            'status_kontent.required' => 'Kolom status artikel tidak boleh kosong!',
        ];

        $validasi = Validator::make($request->all(), $rules, $message);
        if ($validasi->fails()) {
            return response()->json(['message' => $validasi->errors()->first()], 422);
        }
        // dd($validasi);

        $video = new KontenVideo;
        $video->judul = $request->judul;
        $video->deskripsi = $request->deskripsi;

        //upload thumbnail
        $image_64 = $request->thumbnail;
        $extension = explode('/', explode(':', substr($image_64, 0, strpos($image_64, ';')))[1])[1];   // .jpg .png .pdf
        $replace = substr($image_64, 0, strpos($image_64, ',') + 1);
        $image = str_replace($replace, '', $image_64);
        $image = str_replace(' ', '+', $image);
        $imageName = 'cover_' . time() . '.' . $extension;
        Storage::disk('thumbnail')->put($imageName, base64_decode($image));
        $video->cover = $imageName;

        // upload video
        $upload_video = $request->video->store(session('domain') . '/video', 'public');
        $video->video = pathinfo($upload_video)['basename'];

        $video->jadwal_tayang = $request->tayang;
        $video->slug;
        $video->dibuat_oleh = Auth::user()->id;
        $video->dibuat_tgl = date('d-m-Y H:i:s');
        $video->save();
        // dd($video); die();
        return response()->json([
            'status' => true,
            'message' => 'Data Berhasil Diubah'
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
        $video->slug;
        $videos->save();

        return response()->json([
            'status' => true,
            'message' => 'Data Berhasil Diubah'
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
        $videos = KontenVideo::find($request->id);
        // dd($videos);
        // die();

        if($videos){
            Storage::disk('thumbnail')->delete($videos->cover);
            Storage::disk('public')->delete('video/'. $videos->video);

            // if(Storage::exists('storage/thumbnail/' . $videos->cover)){
            //     alert('Success Hapus');
            //     die();
            // }else{
            //     dd(Storage::disk('public')->delete('video/'. $videos->video));
            // }

            $videos->delete();
            return response()->json([
                'status' => true,
                'message' => 'Data Berhasil Dihapus!'
            ], 200);
        }else{
            return response()->json([
                'status' => true,
                'message' => 'Data Gagal Dihapus!'
            ], 200);
        }
        
    }
}
