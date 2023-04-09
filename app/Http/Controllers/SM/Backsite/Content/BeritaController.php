<?php

namespace App\Http\Controllers\SM\Backsite\Content;

use App\Helper\Helper;
use App\Http\Controllers\Controller;
use App\Models\Content\KontenBerita;
use App\Models\Content\Tag;
use App\Models\Content\TagDetail;
use App\Models\Report\MDomain;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Ixudra\Curl\Facades\Curl;



class BeritaController extends Controller
{
    //Index
    public function index(Request $request)
    {
        $domains = Curl::to('https://umapi.schoolmedia.id/api/publik/v1/cms/center/domain_center')
            ->get();

        $tag = Tag::get();

        return view('pages/backsite/content.news.index', ['tag' => $tag]);
    }

    //datatable
    public function data(Request $request)
    {
        if ($request->ajax()) {
            $data = KontenBerita::orderBy('id', 'desc');

            return datatables()->of($data)
                ->editColumn('deskripsi', function ($data) {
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
                    <input type="checkbox" class="tayang custom-control-input" id="tayang' . $data->id . '" ' . $tayang . ' value="' . $data->id . '">
                    <label class="custom-control-label" for="tayang' . $data->id . '"></label>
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
                    <button class="log btn btn-sm " data-id=' . $data->id . ' id="' . $data->id . '" name="log"><i class="fas fa-history nav-icon"></i> Log</button>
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

                ->rawColumns(['status', 'tayang', 'moderator', 'aksi'])
                ->make(true);
        }
    }


    //Store
    public function store(Request $request)
    {

        $rules = [
            'title' => 'required|string',
            'deskripsi' => 'required',
            'status_kontent' => 'required',
        ];

        $message = [
            'title.required' => 'Kolom judul tidak boleh kosong!',
            'deskripsi.required' => 'Kolom deskripsi tidak boleh kosong!',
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
        $data->type = $request->status_kontent;
        $data->slug;
        $data->dibuat_oleh = Auth::user()->id;
        $data->dibuat_tgl = date('Y-m-d H:i:s');

        $cekDomain = $request->custom_domain;

        if ($cekDomain == "all") {
            $data->status = 1;
        } elseif ($cekDomain == "custom") {
            $data->status = 0;
        } else {
            $tag = TagDetail::where('tag_id', $request->custom_domain)->get();
            $domain = [];
            foreach ($tag as $item) {
                $domain[] = $item->m_domain_id;
            }
            $data->status = 0;
        }

        $jadwal = $request->custom_schedule;
        if ($jadwal == 1) {
            $data->jadwal_tayang = $request->jadwal_tayang;
        } else {
            $data->jadwal_tayang = date('Y-m-d H:i:s');
        }

        $data->status_konten = 2;
        $data->save();

        if ($request->domain || !empty($domain)) {
            Helper::blas($request->domain ?? $domain, $data->id, 0);
        }

        if ($data) {
            // event(new LogEvent($data, $request->segment(2), $request->segment(3)));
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
            'status_kontent' => 'required',
        ];

        $message = [
            'title.required' => 'Kolom judul tidak boleh kosong!',
            'deskripsi.required' => 'Kolom deskripsi tidak boleh kosong!',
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
        $data->type = $request->status_kontent;
        $data->slug;
        $data->dibuat_oleh = Auth::user()->id;
        $data->dibuat_tgl = date('Y-m-d H:i:s');

        //cek domain
        $cekDomain = $request->custom_domain;
        if ($cekDomain == "all") {
            $data->status = 1;
        } elseif ($cekDomain == "custom") {
            $data->status = 0;
        } else {
            $tag = TagDetail::where('tag_id', $request->custom_domain)->get();
            $domain = [];
            foreach ($tag as $item) {
                $domain[] = $item->m_domain_id;
            }
            $data->status = 0;
        }

        //cek jadwal
        $jadwal = $request->custom_schedule;
        if ($jadwal == 1) {
            $data->jadwal_tayang = $request->jadwal_tayang;
        } else {
            $data->jadwal_tayang = date('Y-m-d H:i:s');
        }

        $data->status_konten = 0;
        $data->save();

        if ($request->domain || !empty($domain)) {
            Helper::blas($request->domain ?? $domain, $data->id, 0);
        }

        if ($data) {
            return response()->json(['message' => 'Data Disimpan Draf'], 200);
        } else {
            return response()->json(['message' => 'Ups! Terjadi Kesalahan'], 422);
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
        $data->type = $request->status_kontent;

        $cekDomain = $request->custom_domain;
        if ($cekDomain == "all") {
            $data->status = 1;
        } elseif ($cekDomain == "custom") {
            $data->status = 0;
            Helper::blas($request->domain, $data->id, 0);
        } else {
            $tag = TagDetail::where('tag_id', $request->custom_domain)->get();
            $domain = [];
            foreach ($tag as $item) {
                $domain[] = $item->m_domain_id;
            }
            $data->status = 0;
            Helper::blas($domain, $data->id, 0);
        }

        $jadwal = $request->custom_schedule;
        if ($jadwal == 1) {
            $data->jadwal_tayang = $request->jadwal_tayang;
        } else {
            $data->jadwal_tayang = date('Y-m-d H:i:s');
        }

        $data->status_konten = 2;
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

            return response()->json(['message' => 'Data berhasil dihapus!'], 200);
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
        } else {
            $data->moderator = 0;
        }

        $data->diubah_oleh = Auth::user()->id;
        $data->diubah_tgl = date('Y-m-d H:i:s');
        $data->save();

        if ($data) {
            return response()->json(['message' => 'Status berhasil diubah'], 200);
        } else {
            return response()->json(['message' => 'Ups! terjadi kesalahan!'], 422);
        }
    }

    //Change status tayang
    public function tayang(Request $request)
    {
        $data = KontenBerita::find($request->id);

        if ($data->tayang == 0) {
            $data->tayang = 1;
        } else {
            $data->tayang = 0;
        }

        $data->diubah_oleh = Auth::user()->id;
        $data->diubah_tgl = date('Y-m-d H:i:s');
        $data->save();

        if ($data) {
            return response()->json(['message' => 'Status berhasil diubah'], 200);
        } else {
            return response()->json(['message' => 'Ups! terjadi kesalahan!'], 422);
        }
    }

    //Get domain select2
    public function domain(Request $request)
    {
        if ($request->term) {


            $domains = MDomain::select('id AS id', 'domain AS text')->where('domain', 'Like', "%" . $request->term . "%")->get();
        } else {
            $domains = MDomain::select('id AS id', 'domain AS text')->get();
        }
        return response()->json(['data' => $domains]);
    }

    //Change status kirim
    public function kirim(Request $request)
    {
        $data = KontenBerita::find($request->id);
        //dd($request->id);
        $data->status_konten = 2;
        $data->tayang = 1;
        $data->moderator = 1;
        $data->diubah_oleh = Auth::user()->id;
        $data->diubah_tgl = date('Y-m-d H:i:s');
        $data->save();

        if ($data) {
            return response()->json(['message' => 'Data berhasil dikirim'], 200);
        } else {
            return response()->json(['message' => 'Ups! terjadi kesalahan saat mengirim!'], 422);
        }
    }
}
