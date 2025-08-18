<?php

namespace App\Http\Controllers\MKKS\Backsite\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\CenterMkks\Admin;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Models\CMSMkks\SlideAlbum;
use App\Models\CMSMkks\MDomain;
use App\Models\CMSMkks\AnggotaSekolah;
use App\Traits\AjaxTrait;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    use AjaxTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $domain = MDomain::where('id', Auth::user()->domain_id)->first();
        $nama_provinsi = preg_replace('/^\(\d+\)\s*/', '', $domain->provinsi);
        
        $provinsi = Http::get('https://umapi.schoolmedia.id/api/publik/v1/wilayah/provinsi?kode_negara=1');
        
        foreach ($provinsi['results'] as $key => $value) {
            if ($value['text'] == $nama_provinsi) {
                $id_provinsi = $value['id'];
                break;
            }
        }

        $kabupaten = Http::get('https://umapi.schoolmedia.id/api/publik/v1/wilayah/kota?kode_provinsi='.$id_provinsi);
        $data = $kabupaten['results'];

        return view('pages.backsite-mkks.dashboard.index', compact('id_provinsi', 'data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return abort(404);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return abort(404);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        return abort(404);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return abort(404);
    }

    public function slide(Request $request)
    {
        DB::beginTransaction();
        try {
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Slide berhasil disimpan !";
            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Slide gagal disimpan !";

            if (env('CATCH_DEBUG')) {
                dd($e->getMessage());
            }
            \Log::error($e->getMessage());

            DB::rollback();
        }

        return $this->json();
    }

    public function getSlide(Request $request)
    {
        $data = SlideAlbum::first();
        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->status = true;
        $this->data = $data;

        return $this->json();
    }

    public function getDomainSlide(Request $request)
    {
        $perPage = $request->per_page ?? 60; // Default value jika tidak ada
        $kabupatenName = $request->kabupaten_name; // Parameter yang konsisten
        $domain = request()->getHttpHost();
        
        $domainId = MDomain::where('domain', $domain)->first();
        if (!$domainId) {
            return response()->json(['error' => 'Domain not found'], 404);
        }

        $query = AnggotaSekolah::where('domain_id', $domainId->id);
        
        // Filter berdasarkan nama kabupaten jika ada
        if (!empty($kabupatenName)) {
            $query->where('kabupaten', 'LIKE', '%'.$kabupatenName.'%');
        }
        
        return $query->select('website', 'kabupaten')->paginate($perPage);
    }
}
