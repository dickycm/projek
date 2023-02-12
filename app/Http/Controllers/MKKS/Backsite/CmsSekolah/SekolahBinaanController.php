<?php

namespace App\Http\Controllers\MKKS\Backsite\CmsSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CMSMkks\AnggotaSekolah;
use App\Traits\AjaxTrait;
use GuzzleHttp\Client;
use App\Services\CmsMkksService;

class SekolahBinaanController extends Controller
{
    use AjaxTrait;
    private $api;
    private $client;
    private $limit;
    private $jenjang;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->api = env('UM_API');
        $this->client = new Client([
            'verify' => false
        ]);
        $this->limit = 10;
        $this->jenjang = range(1,5);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.backsite-mkks.cms-sekolah.sekolah-binaan.index');
    }

    public function datatableMkks(Request $request)
    {
        $data = CmsMkksService::getDomains($request)->withCount('anggota_sekolah');

        $dTable = DataTables()::of($data)
            ->addIndexColumn()
            ->addColumn('anggota_sekolah_count', function($data) use ($request) {
                $btn = '<a href="#" class="btn-binaan" data-id="'.$data->id.'">'.$data->anggota_sekolah_count.'</a>';
                return $btn;
            })
            ->rawColumns(['anggota_sekolah_count'])
            ->make(true);

            return $dTable;
    }

    public function datatable(Request $request)
    {
        $id = $request->id;
        $data = AnggotaSekolah::orderBy('created_at', 'DESC');
        if (!empty($id))
            $data->where('domain_id', $id);

        $dTable = DataTables()::of($data)
            ->addIndexColumn()
            ->addColumn('nama_sekolah_link', function($data) use ($request) {
                $btn = '<a target="_blank" href="http://'.$data->website.'">'.$data->nama_sekolah.'</a>';
                return $btn;
            })
            ->addColumn('website', function($data) use ($request) {
                $btn = '<a target="_blank" href="http://'.$data->website.'">'.$data->website.'</a>';
                return $btn;
            })
            ->addColumn('sarpras', function($data) use ($request) {
                $btn = '-';
                if (!empty($data->npsn)) {
                    $btn = '<button type="button" class="btn btn-sm btn-primary float-right mb-3 btn-sarpras" data-npsn="'.$data->npsn.'">
                                Detail Sarpras
                            </button>';
                }
                return $btn;
            })
            ->addColumn('siswa', function($data) use ($request) {
                $btn = '0';
                if (!empty($data->siswa)) {
                    $btn = '<a href="#" class="btn-user" data-type="siswa" data-npsn="'.$data->npsn.'">'.$data->siswa.'</a>';
                }
                return $btn;
            })
            ->addColumn('guru', function($data) use ($request) {
                $btn = '0';
                if (!empty($data->guru)) {
                    $btn = '<a href="#" class="btn-user" data-type="guru" data-npsn="'.$data->npsn.'">'.$data->guru.'</a>';
                }
                return $btn;
            })
            ->addColumn('lainnya', function($data) use ($request) {
                $btn = '0';
                if (!empty($data->lainnya)) {
                    $btn = '<a href="#" class="btn-user" data-type="lainnya" data-npsn="'.$data->npsn.'">'.$data->lainnya.'</a>';
                }
                return $btn;
            })
            ->addColumn('informasi_sekolah', function($data) use ($request) {
                $btn = '-';
                if (!empty($data->npsn)) {
                    $btn = '<button type="button" class="btn btn-sm btn-primary float-right mb-3 btn-informasi" data-npsn="'.$data->npsn.'">
                                Informasi Sekolah
                            </button>';
                }
                return $btn;
            })
            ->addColumn('kepala_sekolah', function($data) use ($request) {
                return $data->nama_kepala_sekolah ?? "-";
            })
            ->addColumn('jenis_kelamin', function($data) use ($request) {
                $jenisKelamin = $data->jenis_kelamin ?? 0;
                return AnggotaSekolah::JENIS_KELAMIN[$jenisKelamin] ?? '-';
            })
            ->addColumn('jabatan', function($data) use ($request) {
                $jabatan = $data->jabatan ?? 0;
                return AnggotaSekolah::JABATAN[$jabatan] ?? '-';
            })
            ->rawColumns(['nama_sekolah_link', 'siswa', 'guru', 'lainnya', 'sarpras', 'website', 'informasi_sekolah'])
            ->make(true);

        return $dTable;
    }

    public function datatableUser(Request $request) {
        $type = $request->type;
        $npsn = $request->npsn;
        $start = $request->start;
        $length = $request->length;
        $page = $this->_pagingPage($start, $length);
            
        $query = [
            'page' => $page, 
            'length' => 10,
            'paging' => 'true',
            'start' => $start,
        ];

        if (!empty($request->search)) {
            $query['q'] = $request->search;
        }

        $res = [];
        try {
            if ($type == 'guru') 
                $type = 'user-guru';
            if ($type == 'lainnya') 
                $type = 'user-lainnya';

            $response = $this->client->request('GET', $this->api."publik/v1/user/".$type."?npsn=$npsn&".http_build_query($query), [
                'headers' => [
                    'Authorization' => 'Bearer ' . env('TOKEN_API')
                ],
                'exceptions' => false
            ]);
            
            $res = $response->getBody()->getContents();
            $json = json_decode($res);
            // $json->recordsTotal = $json->total;
            // $json->recordsFiltered = $json->total;
            $res = json_encode($json);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
             // You can either use logs here use Illuminate\Support\Facades\Log;
            $error['error'] = $e->getMessage();
            $error['request'] = $e->getRequest();
            if($e->hasResponse()){
                if ($e->getResponse()->getStatusCode() == '400'){
                    $error['response'] = $e->getResponse(); 
                }
            }
            $res = $error;
            Log::error('Error occurred in get request.', ['error' => $error]);
        }

        return $res;
    }

    public function datatableSarpras(Request $request) {
        $type = $request->type;
        $npsn = $request->npsn;
        $start = $request->start;
        $length = $request->length;
        $page = $this->_pagingPage($start, $length);
            
        $query = [
            'page' => $page, 
            'length' => 10,
            'paging' => 'true',
            'start' => $request->start,
        ];

        if (!empty($request->search)) {
            $query['q'] = $request->search;
        }

        $res = [];
        try {
            $response = $this->client->request('GET', $this->api."publik/v1/mkks/sarpras/?npsn=$npsn&jenis=$type&".http_build_query($query), [
                'headers' => [
                    'Authorization' => 'Bearer ' . env('TOKEN_API')
                ],
                'exceptions' => false
            ]);
            
            $res = $response->getBody()->getContents();
            $json = json_decode($res);
            // $json->recordsTotal = $json->total;
            // $json->recordsFiltered = $json->total;
            $res = json_encode($json);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
             // You can either use logs here use Illuminate\Support\Facades\Log;
            $error['error'] = $e->getMessage();
            $error['request'] = $e->getRequest();
            if($e->hasResponse()){
                if ($e->getResponse()->getStatusCode() == '400'){
                    $error['response'] = $e->getResponse(); 
                }
            }
            $res = $error;
            Log::error('Error occurred in get request.', ['error' => $error]);
        }

        return $res;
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
        //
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

    public function showSekolah($npsn) {
        $response = $this->client->request('GET', $this->api."publik/v1/mkks/institusi/?npsn=$npsn", [
            'headers' => [
                'Authorization' => 'Bearer ' . env('TOKEN_API')
            ],
            'exceptions' => false
        ]);
        
        $res = $response->getBody()->getContents();
        $json = json_decode($res);

        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->status = true;
        $this->data = $json;

        return $this->json();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function _pagingPage($start) {
        $page = 1;
        if ($start > 1) {
            $page = 2;
            if ($start >= $length)
                $page = ($start / $length) + 1;
        } 
        return $page;
    }
}
