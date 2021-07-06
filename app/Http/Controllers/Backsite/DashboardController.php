<?php

namespace App\Http\Controllers\Backsite;

use App\Http\Controllers\Controller;

use App\User;
use App\Models\Report\MUser;
use App\Models\Report\MDomain;

use App\Models\Setting\ActivityPoints;

use App\Models\Report\LogPoints;
use App\Models\Report\LogPointViews;
use App\Models\Report\LogPointComments;
use App\Models\Report\LogPointLikes;
use App\Models\Report\LogPointDislikes;

use App\Models\Report\LogKomentar;
use App\Models\Report\LogKonten;
use App\Models\Report\LogLikeDislike;
use App\Models\Report\LogViewer;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Gate;
use File;
use Excel;
use Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use App\Models\Content\Slide;
use App\Models\Content\KontenBerita;
<<<<<<< HEAD
use App\Models\Content\Galery;
=======
use App\Models\Content\KontenVideo;
>>>>>>> 1d8115564a28414f22a3c8aced920a9860cf05a4
use DataTables;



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
        return view('pages.backsite.dashboard.index');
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

    public function slide(Request $request){
        DB::table('slide')->delete();

        Slide::insert(['website' =>  $request->website]);

        return response()->json(true);
    }

    public function slide_domain(Request $request){
        $data = Slide::select('*')->first();
        return response()->json($data);
    }

    public function domain(Request $request){
        return file_get_contents("https://umapi.schoolmedia.id/api/publik/v1/cms/center/domain?status=".$request->status."&per_page=".$request->per_page."&website=".$request->website."");
    }


    // upload gambar ckeditor
    public function upload_image(Request $request) {

        if ($request->hasFile('upload')) {
            // ekstensi yang diizinkan
            $allowed_types = ['jpeg', 'jpg', 'png', 'gif', 'bmp'];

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
                $url = asset('storage/editor/'.$filename);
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



    public function log(Request $request){
        if ($request->status == 'berita') {

                $data =     KontenBerita::where('id', $request->id)->select('id', 'status')->first();


        if ($data->status == 0) {
         $data_domainc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('jenis_konten', 0)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.m_domain_id')->select('id','domain', DB::raw("'terkirim' AS terkirim"));

          $data_domainccc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('jenis_konten', 0)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.m_domain_id')->select('domain_id')->get();

          foreach ($data_domainccc as $key => $value) {
              $datac[] = $value->domain_id;
          }

          $data_domain = DB::table('m_domain')->where('id', $datac)->union($data_domainc)->select('id','domain', DB::raw("'tidakterkirim' AS terkirim"));


        }else{
            $data_domain = DB::table('m_domain')->select('domain',DB::raw("'terkirim' AS terkirim"));
        }



        return DataTables::of($data_domain)->make(true);



            }
<<<<<<< HEAD

        if ($request->status == 'galery') {

                $data =     Galery::where('id', $request->id)->select('id', 'status')->first();

=======

        if ($request->status == 'galery') {

                $data =     KontenBerita::where('id', $request->id)->select('id', 'status')->first();

>>>>>>> 1d8115564a28414f22a3c8aced920a9860cf05a4

        if ($data->status == 0) {
         $data_domainc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('jenis_konten', 1)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.m_domain_id')->select('id','domain', DB::raw("'terkirim' AS terkirim"));

          $data_domainccc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('jenis_konten', 1)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.m_domain_id')->select('domain_id')->get();

          foreach ($data_domainccc as $key => $value) {
              $datac[] = $value->domain_id;
          }

          $data_domain = DB::table('m_domain')->where('id', $datac)->union($data_domainc)->select('id','domain', DB::raw("'tidakterkirim' AS terkirim"));


        }else{
            $data_domain = DB::table('m_domain')->select('domain',DB::raw("'terkirim' AS terkirim"));
        }



        return DataTables::of($data_domain)->make(true);



            }
        if ($request->status == 'video') {

                $data =     KontenVideo::where('id', $request->id)->select('id', 'status')->first();


        if ($data->status == 0) {
         $data_domainc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('jenis_konten', 0)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.m_domain_id')->select('id','domain', DB::raw("'terkirim' AS terkirim"));

          $data_domainccc =    DB::table('konten_blast')->where('konten_id', $data->id)->where('jenis_konten', 0)->leftjoin('m_domain', 'm_domain.id', '=', 'konten_blast.m_domain_id')->select('domain_id')->get();

          foreach ($data_domainccc as $key => $value) {
              $datac[] = $value->domain_id;
          }

          $data_domain = DB::table('m_domain')->where('id', $datac)->union($data_domainc)->select('id','domain', DB::raw("'tidakterkirim' AS terkirim"));


        }else{
            $data_domain = DB::table('m_domain')->select('domain',DB::raw("'terkirim' AS terkirim"));
        }



        return DataTables::of($data_domain)->make(true);


<<<<<<< HEAD

        }

    }

=======


        }

    }

>>>>>>> 1d8115564a28414f22a3c8aced920a9860cf05a4
}
