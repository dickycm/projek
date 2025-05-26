<?php

namespace App\Http\Controllers\SM\Backsite;

use App\Exports\ExportCms;

use App\Http\Controllers\Controller;
use App\Models\Content\Galery;
use App\Models\Content\KontenBerita;

use App\Models\Content\KontenVideo;

use App\Models\Content\Slide;
use App\Models\Content\Tag;
use App\Models\Report\LogKomentar;
use App\Models\Report\LogKonten;
use App\Models\Report\LogLikeDislike;

use App\Models\Report\LogPointComments;
use App\Models\Report\LogPointDislikes;
use App\Models\Report\LogPointLikes;
use App\Models\Report\LogPoints;

use App\Models\Report\LogPointViews;
use App\Models\Report\LogViewer;
use App\Models\Report\MDomain;

use App\Models\Report\MUser;
use App\Models\Setting\ActivityPoints;
use App\User;
use Auth;
use Excel;
use File;

use Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;


class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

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
        DB::table('slide')->delete();

        Slide::insert(['website' =>  $request->website]);

        return response()->json(true);
    }

    public function slide_domain(Request $request)
    {
        $data = Slide::select('*')->first();
        return response()->json($data);
    }

    public function domain(Request $request)
    {
        return file_get_contents("https://umapi.schoolmedia.id/api/publik/v1/cms/center/domain?status=" . $request->status . "&per_page=" . $request->per_page . "&website=" . $request->website . "");
    }


    // upload gambar ckeditor
    public function upload_image(Request $request)
    {

        if ($request->hasFile('upload')) {
            // ekstensi yang diizinkan
            $allowed_types = ['jpeg', 'jpg', 'png', 'gif', 'bmp', 'jfif'];

            $file = $request->file('upload');
            $ext = $file->getClientOriginalExtension();
            if (in_array($ext, $allowed_types)) {
                // simpan di server
                $upload = $file->store('/editor', 'public');
                \Session::push('images_ckeditor', $upload);

                // ambil nama file
                $filename = pathinfo($upload)['basename'];
                // $filename.'_'.time().'.'.$ext;

                // response
                $ckeditor = $request->CKEditorFuncNum;
                $url = asset('storage/editor/' . $filename);
                $msg = 'Berhasil diupload';
                // response url
                $response = "<script>window.parent.CKEDITOR.tools.callFunction($ckeditor, '$url', '$msg')</script>";

                // set header
                @header('Content-type: text/html; charset=utf-8');
                return $response;
            } else {
                return 'Jenis file tidak diizinkan!';
            }
        }
    }



    public function log(Request $request)
    {
        if ($request->status == 'berita') {

            $data =  KontenBerita::where('id', $request->id)->select('id', 'status', 'type')->first();

            if ($data->status == 0) {
                $data_domainc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('konten', 0)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.domain_id')->select('id', 'domain', DB::raw("'terkirim' AS terkirim"));
                $data_domainccc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('konten', 0)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.domain_id')->select('domain_id')->get();
                foreach ($data_domainccc as $key => $value) {
                    $datac[] = $value->domain_id;
                }
                $dataPending[] = 0;
                $dataReject[] = 0;
                $data_domain = DB::table('m_domain')->where('id', $datac)->union($data_domainc)->select('id', 'domain', DB::raw("'tidakterkirim' AS terkirim"));
                if ($data->type == 1) {
                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $datac)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                    if ($request->prov == 'prov') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataPending)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataReject)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                } else {
                    $dataProv = DB::table('konten_tayang')
                        ->where('konten_id', $request->id)
                        ->where('jenis_konten', 1)
                        ->select('domain_id', 'status')->get();
                    foreach ($dataProv as $key => $value) {
                        if ($value->status == '1') {
                            $dataIdProv[] = $value->domain_id;
                        }
                        if ($value->status == '0') {
                            $dataIdReject[] = $value->domain_id;
                        }
                    }
                    if (empty($dataIdProv)) {
                        $dataIdProv[] = 0;
                    }

                    if (empty($dataIdReject)) {
                        $dataIdReject[] = 0;
                    }
                    $dataProvRej = array_merge($dataIdProv, $dataIdReject);
                    $domainProv = DB::table('m_domain')
                        ->whereOr('domain', 'LIKE', '%' . $request->domain . '%')
                        ->whereIn('id', $dataIdProv)
                        ->select('domain');
                    if ($request->prov == 'prov') {
                        $data_domain = DB::table('m_domain')
                            ->whereNotIn('id', $dataProvRej)
                            ->whereIn('id', $datac)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdProv)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdReject)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                }
            } else {
                if ($data->type == 0) {
                    $dataProv = DB::table('konten_tayang')
                        ->where('konten_id', $request->id)
                        ->where('jenis_konten', 1)
                        ->select('domain_id', 'status')->get();

                    $dataKontenHapus = DB::table('konten_hapus')->where('konten_id', $request->id)->select('domain_id')->get();

                    foreach ($dataProv as $key => $value) {
                        if ($value->status == '1') {
                            if (count($dataKontenHapus) != 0) {

                                foreach ($dataKontenHapus as $keyc => $valuec) {

                                    if ($value->domain_id != $valuec->domain_id) {
                                        $dataIdProv[] = $valuec->domain_id;
                                    }
                                }
                            } else {
                                $dataIdProv[] = $value->domain_id;
                            }
                        }
                        if ($value->status == '0') {
                            $dataIdReject[] = $value->domain_id;
                        }
                    }

                    foreach ($dataKontenHapus as $key => $value) {
                        $dataKontenHapusDomain[] = $value->domain_id;
                    }

                    if (empty($dataIdProv)) {
                        $dataIdProv[] = 0;
                    }

                    if (empty($dataIdReject)) {
                        $dataIdReject[] = 0;
                    }
                    if (empty($dataKontenHapusDomain)) {
                        $dataKontenHapusDomain[] = 0;
                    }

                    $dataProvRej = array_merge($dataIdProv, $dataIdReject);

                    $dataKontenHapusRej = array_merge($dataIdReject, $dataKontenHapusDomain);

                    $domainProv = DB::table('m_domain')
                        ->whereOr('domain', 'LIKE', '%' . $request->domain . '%')
                        ->whereIn('id', $dataIdProv)
                        ->select('domain');
                    if ($request->prov == 'prov') {

                        $data_domain = DB::table('m_domain')
                            ->whereNotIn('id', $dataProvRej)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdProv)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataKontenHapusRej)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                } else {
                    $dataProv = DB::table('konten_tayang')
                        ->where('konten_id', $request->id)
                        ->where('jenis_konten', 1)
                        ->select('domain_id', 'status')->get();

                    $dataKontenHapus = DB::table('konten_hapus')->where('konten_id', $request->id)->select('domain_id')->get();

                    foreach ($dataProv as $key => $value) {
                        if ($value->status == '1') {

                            if (count($dataKontenHapus) != 0) {

                                foreach ($dataKontenHapus as $keyc => $valuec) {

                                    if ($value->domain_id != $valuec->domain_id) {
                                        $dataIdProv[] = $valuec->domain_id;
                                    }
                                }
                            } else {
                                $dataIdProv[] = $value->domain_id;
                            }
                        }
                        if ($value->status == '0') {

                            $dataIdReject[] = $value->domain_id;
                        }
                    }

                    foreach ($dataKontenHapus as $key => $value) {
                        $dataKontenHapusDomain[] = $value->domain_id;
                    }

                    if (empty($dataIdProv)) {
                        $dataIdProv[] = 0;
                    }

                    if (empty($dataIdReject)) {
                        $dataIdReject[] = 0;
                    }

                    if (empty($dataKontenHapusDomain)) {
                        $dataKontenHapusDomain[] = 0;
                    }


                    $dataPending[] = 0;

                    if ($request->prov == 'prov') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataPending)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')->whereNotIn('id', $dataKontenHapusDomain)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataKontenHapusDomain)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                }
            }
        }

        if ($request->status == 'galery') {

            $data = Galery::where('id', $request->id)->select('id', 'status', 'type')->first();
            if ($data->status == 0) {
                $data_domainc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('konten', 1)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.domain_id')->select('id', 'domain', DB::raw("'terkirim' AS terkirim"));
                $data_domainccc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('konten', 1)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.domain_id')->select('domain_id')->get();
                foreach ($data_domainccc as $key => $value) {
                    $datac[] = $value->domain_id;
                }
                $dataPending[] = 0;
                $dataReject[] = 0;
                $data_domain = DB::table('m_domain')->where('id', $datac)->union($data_domainc)->select('id', 'domain', DB::raw("'tidakterkirim' AS terkirim"));
                if ($data->type == 1) {
                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $datac)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                    if ($request->prov == 'prov') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataPending)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataReject)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                } else {
                    $dataProv = DB::table('konten_tayang')
                        ->where('konten_id', $request->id)
                        ->where('jenis_konten', 1)
                        ->select('domain_id', 'status')->get();
                    foreach ($dataProv as $key => $value) {
                        if ($value->status == '1') {
                            $dataIdProv[] = $value->domain_id;
                        }
                        if ($value->status == '0') {
                            $dataIdReject[] = $value->domain_id;
                        }
                    }
                    if (empty($dataIdProv)) {
                        $dataIdProv[] = 0;
                    }

                    if (empty($dataIdReject)) {
                        $dataIdReject[] = 0;
                    }
                    $dataProvRej = array_merge($dataIdProv, $dataIdReject);
                    $domainProv = DB::table('m_domain')
                        ->whereOr('domain', 'LIKE', '%' . $request->domain . '%')
                        ->whereIn('id', $dataIdProv)
                        ->select('domain');
                    if ($request->prov == 'prov') {
                        $data_domain = DB::table('m_domain')
                            ->whereNotIn('id', $dataProvRej)
                            ->whereIn('id', $datac)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdProv)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdReject)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                }
            } else {
                if ($data->type == 0) {
                    $dataProv = DB::table('konten_tayang')
                        ->where('konten_id', $request->id)
                        ->where('jenis_konten', 1)
                        ->select('domain_id', 'status')->get();

                    $dataKontenHapus = DB::table('konten_hapus')->where('konten_id', $request->id)->select('domain_id')->get();

                    foreach ($dataProv as $key => $value) {
                        if ($value->status == '1') {
                            if (count($dataKontenHapus) != 0) {

                                foreach ($dataKontenHapus as $keyc => $valuec) {

                                    if ($value->domain_id != $valuec->domain_id) {
                                        $dataIdProv[] = $valuec->domain_id;
                                    }
                                }
                            } else {
                                $dataIdProv[] = $value->domain_id;
                            }
                        }
                        if ($value->status == '0') {
                            $dataIdReject[] = $value->domain_id;
                        }
                    }

                    foreach ($dataKontenHapus as $key => $value) {
                        $dataKontenHapusDomain[] = $value->domain_id;
                    }

                    if (empty($dataIdProv)) {
                        $dataIdProv[] = 0;
                    }

                    if (empty($dataIdReject)) {
                        $dataIdReject[] = 0;
                    }
                    if (empty($dataKontenHapusDomain)) {
                        $dataKontenHapusDomain[] = 0;
                    }

                    $dataProvRej = array_merge($dataIdProv, $dataIdReject);

                    $dataKontenHapusRej = array_merge($dataIdReject, $dataKontenHapusDomain);

                    $domainProv = DB::table('m_domain')
                        ->whereOr('domain', 'LIKE', '%' . $request->domain . '%')
                        ->whereIn('id', $dataIdProv)
                        ->select('domain');
                    if ($request->prov == 'prov') {

                        $data_domain = DB::table('m_domain')
                            ->whereNotIn('id', $dataProvRej)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdProv)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataKontenHapusRej)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                } else {
                    $dataProv = DB::table('konten_tayang')
                        ->where('konten_id', $request->id)
                        ->where('jenis_konten', 1)
                        ->select('domain_id', 'status')->get();

                    $dataKontenHapus = DB::table('konten_hapus')->where('konten_id', $request->id)->select('domain_id')->get();

                    foreach ($dataProv as $key => $value) {
                        if ($value->status == '1') {

                            if (count($dataKontenHapus) != 0) {

                                foreach ($dataKontenHapus as $keyc => $valuec) {

                                    if ($value->domain_id != $valuec->domain_id) {
                                        $dataIdProv[] = $valuec->domain_id;
                                    }
                                }
                            } else {
                                $dataIdProv[] = $value->domain_id;
                            }
                        }
                        if ($value->status == '0') {

                            $dataIdReject[] = $value->domain_id;
                        }
                    }

                    foreach ($dataKontenHapus as $key => $value) {
                        $dataKontenHapusDomain[] = $value->domain_id;
                    }





                    if (empty($dataIdProv)) {
                        $dataIdProv[] = 0;
                    }

                    if (empty($dataIdReject)) {
                        $dataIdReject[] = 0;
                    }

                    if (empty($dataKontenHapusDomain)) {
                        $dataKontenHapusDomain[] = 0;
                    }


                    $dataPending[] = 0;

                    if ($request->prov == 'prov') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataPending)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')->whereNotIn('id', $dataKontenHapusDomain)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataKontenHapusDomain)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                }
            }
        }

        if ($request->status == 'video') {

            $data = KontenVideo::where('id', $request->id)->select('id', 'status', 'type')->first();
            if ($data->status == 0) {
                $data_domainc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('konten', 2)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.domain_id')->select('id', 'domain', DB::raw("'terkirim' AS terkirim"));
                $data_domainccc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('konten', 2)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.domain_id')->select('domain_id')->get();
                foreach ($data_domainccc as $key => $value) {
                    $datac[] = $value->domain_id;
                }
                $dataPending[] = 0;
                $dataReject[] = 0;
                $data_domain = DB::table('m_domain')->where('id', $datac)->union($data_domainc)->select('id', 'domain', DB::raw("'tidakterkirim' AS terkirim"));
                if ($data->type == 1) {
                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $datac)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                    if ($request->prov == 'prov') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataPending)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataReject)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                } else {
                    $dataProv = DB::table('konten_tayang')
                        ->where('konten_id', $request->id)
                        ->where('jenis_konten', 2)
                        ->select('domain_id', 'status')->get();
                    foreach ($dataProv as $key => $value) {
                        if ($value->status == '1') {
                            $dataIdProv[] = $value->domain_id;
                        }
                        if ($value->status == '0') {
                            $dataIdReject[] = $value->domain_id;
                        }
                    }
                    if (empty($dataIdProv)) {
                        $dataIdProv[] = 0;
                    }

                    if (empty($dataIdReject)) {
                        $dataIdReject[] = 0;
                    }
                    $dataProvRej = array_merge($dataIdProv, $dataIdReject);
                    $domainProv = DB::table('m_domain')
                        ->whereOr('domain', 'LIKE', '%' . $request->domain . '%')
                        ->whereIn('id', $dataIdProv)
                        ->select('domain');
                    if ($request->prov == 'prov') {
                        $data_domain = DB::table('m_domain')
                            ->whereNotIn('id', $dataProvRej)
                            ->whereIn('id', $datac)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdProv)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdReject)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                }
            } else {
                if ($data->type == 0) {
                    $dataProv = DB::table('konten_tayang')
                        ->where('konten_id', $request->id)
                        ->where('jenis_konten', 2)
                        ->select('domain_id', 'status')->get();
                    foreach ($dataProv as $key => $value) {
                        if ($value->status == '1') {
                            $dataIdProv[] = $value->domain_id;
                        }
                        if ($value->status == '0') {
                            $dataIdReject[] = $value->domain_id;
                        }
                    }
                    if (empty($dataIdProv)) {
                        $dataIdProv[] = 0;
                    }

                    if (empty($dataIdReject)) {
                        $dataIdReject[] = 0;
                    }
                    $dataProvRej = array_merge($dataIdProv, $dataIdReject);
                    $domainProv = DB::table('m_domain')
                        ->whereOr('domain', 'LIKE', '%' . $request->domain . '%')
                        ->whereIn('id', $dataIdProv)
                        ->select('domain');
                    if ($request->prov == 'prov') {

                        $data_domain = DB::table('m_domain')
                            ->whereNotIn('id', $dataProvRej)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdProv)
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->whereIn('id', $dataIdReject)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                } else {
                    $dataPending[] = 0;
                    $dataReject[] = 0;
                    if ($request->prov == 'prov') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataPending)
                            ->select('domain', DB::raw("'pending' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'terkirim') {
                        $data_domain = DB::table('m_domain')
                            ->select('domain', DB::raw("'terkirim' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }

                    if ($request->prov == 'tolak') {
                        $data_domain = DB::table('m_domain')
                            ->where('id', $dataReject)
                            ->select('domain', DB::raw("'ditolak' AS terkirim"));
                        return DataTables::of($data_domain)->make(true);
                    }
                }
            }
        }
    }

    public function exportCms(Request $request)
    {
        return Excel::download(new ExportCms($request), 'export.xlsx');
    }
}
