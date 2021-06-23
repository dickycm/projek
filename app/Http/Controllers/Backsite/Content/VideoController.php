<?php

namespace App\Http\Controllers\Backsite\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Content\Video;

use Validator;
use Auth;
use File;
use Illuminate\Support\Facades\Storage;


class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $videos = Video::all();
        return view('pages.backsite.content.video.index', compact('videos'));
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
        $validasi = Validator::make($request->all(), [
            'judul' => 'required',
            'video' => 'mimes:mp4,webm,wmv,avi,mov|max:100040|required',
            'thumbnail' => 'mimes:jpeg, jpg, png|max:10040|required',
            'tayang' => 'required',
            'deskripsi' => 'required'
        ]);

        $video = new Video;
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
        $video->status_konten = 0;
        $video->dibuat_oleh = Auth::user()->id;
        $video->dibuat_tgl = date('d-m-Y H:i:s');
        $video->save();
        // dd($video); die();
        return back()->with('message', 'Video Berhasil Disimpan');
        
        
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
        $videos = Video::find($request->id);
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
        dd(Request::method());
        die();
        $id = Input::get('id');
        $videos = Video::find($id);
        $request->validate([
            'judul' => 'required',
            'description' => 'required',
        ]);

        $judul = $request->input('judul');
        $deskripsi = $request->input('deskripsi');

        $videos->judul = $judul;
        $videos->deskripsi = $deskripsi;
        $videos->save();

        return back()->with('message', 'Data Berhasil Diubah');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $videos = Video::find($id);
        // dd($videos);
        // die();

        \File::delete('storage/thumbnail/' . $videos->cover);
        \File::delete('storage/video/' . $videos->video);

        $videos->delete();
        return redirect()->route('backsite.video.index')->with('message', 'Data Berhasil Dihapus');
    }
}