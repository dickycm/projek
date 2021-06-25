<?php

namespace App\Http\Controllers\Backsite\Content;

use App\Http\Controllers\Controller;
use App\Models\Content\KontenBerita;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class BeritaController extends Controller
{

    //Index + Datatable
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = KontenBerita::orderBy('id', 'desc');

            return datatables()->of($data)
                ->addcolumn('gambar', function ($data) {
                    $gambar = '<img src="" alt="">';
                    return $gambar;
                })->editColumn('deskripsi', function ($data) {
                    $string = str_replace(["<p>", "</p>"], " ", strip_tags($data->deskripsi, '<p>'));
                    $str = substr($string, 0, 200) . '...';
                    return $str;
                })
                ->addColumn('status', function ($data) {
                    $status = '';
                    $title = '';
                    if ($data->status_konten == 0) {
                        $status = 'badge-secondary';
                        $title = 'Draf';
                    } elseif ($data->status_konten == 1) {
                        $status = 'badge-warning';
                        $title = 'Progres';
                    } else {
                        $status = 'badge-success';
                        $title = 'Terkirim';
                    }

                    $button = '<span class="badge ' . $status . '">' . $title . '</span>';
                    return $button;
                })
                ->addcolumn('tayang', function ($data) {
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
                ->addColumn('aksi', function ($data) {
                    $kirim = $data->status_konten >= 1 ? 'none' : '';
                    $button = ' <div class="dropdown">
                    <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                    <ul class="dropdown-menu dropdown-menu-right">
                      <li>
                      <button class="edit btn btn-sm mr-1" id="' . $data->id . '" name="edit" ><i class="fas fa-edit nav-icon mr-1"></i> Edit</button>
                      </li>
                      <li>
                      <button class="hapus btn btn-sm " id="' . $data->id . '" name="hapus"><i class="fas fa-trash nav-icon mr-2"></i> Delete</button>
                      </li>
                      <li>
                      <button class="detail btn btn-sm" id="' . $data->id . '" name="preview" ><i class="fas fa-eye nav-icon mr-1"></i> Preview</button>
                      </li>
                      <li>
                      <button class="kirim btn btn-sm"  id="' . $data->id . '" name="kirim" style="display: ' . $kirim . ';"><i class="fas fa-paper-plane nav-icon mr-1"></i> Kirim</button>
                      </li>
                    </ul>
                </div>';
                    return $button;
                })

                ->rawColumns(['gambar', 'status', 'tayang', 'moderator', 'aksi'])
                ->make(true);
        }

        return view('pages/backsite/content.news.index');
    }


    //Store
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
        $data->moderator = 1;
        $data->slug;
        $data->dibuat_oleh = Auth::user()->id;
        $data->dibuat_tgl = date('Y-m-d H:i:s');

        $jadwal = $request->custom_schedule;
        if ($jadwal == 1) {
            $data->jadwal_tayang = $request->jadwal_tayang;
        } else {
            $data->jadwal_tayang = date('Y-m-d H:i:s');
        }

        $data->status_konten = $request->status_kontent;
        $data->save();

        if ($data) {
            return response()->json(['message' => 'Data Berhasil Disimpan'], 200);
        } else {
            return response()->json(['message' => 'Ups! Terjadi Kesalahan!'], 422);
        }
    }


    //Draf
    public function draf(Request $request)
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
        $data->tayang = 0;
        $data->moderator = 0;
        $data->slug;
        $data->dibuat_oleh = Auth::user()->id;
        $data->dibuat_tgl = date('Y-m-d H:i:s');

        $jadwal = $request->custom_schedule;
        if ($jadwal == 1) {
            $data->jadwal_tayang = $request->jadwal_tayang;
        }
        $data->jadwal_tayang = date('Y-m-d H:i:s');

        $data->status_konten = $request->status_kontent;
        $data->save();

        if ($data) {
            return response()->json(['message' => 'Data Disimpan Draf'], 200);
        } else {
            return response()->json(['message' => 'Ups! Terjadi Kesalahan'], 422);
        }
    }


    //Ck Editor Image Upload
    public function uploadImage(Request $request)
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


    //Get data edit
    public function edit(Request $request)
    {
        $data = KontenBerita::find($request->id);
        return response()->json($data);
    }


    //Update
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
        $data->slug = Str::slug($request->title);
        $data->dibuat_oleh = Auth::user()->id;
        $data->dibuat_tgl = date('Y-m-d H:i:s');
        $data->jadwal_tayang = $request->jadwal_tayang;
        $data->status_konten = $request->status_kontent;
        $data->update();

        if ($data) {
            return response()->json(['message' => 'Data Berhasil Diupdate'], 200);
        } else {
            return response()->json(['message' => 'Data Gagal Diupdate'], 422);
        }
    }


    //Delete
    public function destroy(Request $request)
    {
        $data = KontenBerita::find($request->id);
        if ($data) {
            $data->delete();

            return response()->json(['message' => 'Data berhasil dihapus!'], 202);
        } else {
            return response()->json(['message' => 'Data gagal dihapus!'], 422);
        }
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

        return response()->json(['message' => 'Status berhasil diubah'], 200);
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

        return response()->json(['message' => 'Status berhasil diubah'], 200);
    }


    //Change status Kirim
    public function kirim(Request $request)
    {
        $data = KontenBerita::find($request->id);
        if ($data->status_konten == 0) {
            $data->tayang = 1;

            $data->save();
            return response()->json(['message' => 'Status berhasil diubah'], 200);
        } else {
            return response()->json(['message' => 'Terjadi kesalahan saat mengirim!'], 200);
        }
    }
}
