<?php

namespace App\Http\Controllers\MKKS\Backsite\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Models\CMSMkks\SlideAlbum;
use App\Models\CMSMkks\MDomain;
use App\Models\CMSMkks\AnggotaSekolah;
use App\Traits\AjaxTrait;
use DB;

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
        return view('pages.backsite-mkks.dashboard.index');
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
            // SlideAlbum::truncate();
            // SlideAlbum::insert(['website' =>  $request->website]);

            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = "Slide berhasil disimpan !";
            DB::commit();
        } catch (\Exception $e) {
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
            $this->data = "Slide gagal disimpan !";

            if (env('CATCH_DEBUG'))
                dd($e->getMessage());
            \Log::error($e->getMessage());

            DB::rollback();
        }
        
        return $this->json();
    }

    public function getSlide(Request $request)
    {
        $data = SlideAlbum::select('*')->first();
        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->status = true;
        $this->data = $data;
        
        return $this->json();
    }

    public function getDomainSlide(Request $request)
    {
        $perPage = $request->per_page;
        $type = 2;
        if ($type == 1) { // mkks
            $mDomain = MDomain::select('id', 'domain AS website')->paginate($perPage);
        } else { // sekolah binaan
            $mDomain = AnggotaSekolah::select('website')->paginate($perPage);
        }

        return $mDomain;
    }

}
