<?php

namespace App\Http\Controllers\MKKS\Backsite\Referensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Traits\AjaxTrait;
use Illuminate\Support\Facades\Log;
class StrukturKurikulumController extends Controller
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
        return view('pages.backsite-mkks.referensi.struktur-kurikulum.index');
    }

    public function datatable(Request $request) {
        $query = ['page' => $request->page ?? 1, 'per_page' => 10];
        if (!empty($request->search)) {
            $query['q'] = $request->search;
        }
        if (!empty($request->bidang_id)) {
            $query['bidang_id'] = $request->bidang_id;
        }
        if (!empty($request->program_id)) {
            $query['program_id'] = $request->program_id;
        }
        if (!empty($request->kompetensi_id)) {
            $query['kompetensi_id'] = $request->kompetensi_id;
        }

        $jenjang = $this->jenjang[$request->jenjang-1] ?? 4;

        $res = [];
        try {
            $response = $this->client->request('GET', $this->api."/referensi/struktur-kurikulum?jenjang_id=$jenjang&".http_build_query($query), [
                'headers' => [
                    'Authorization' => 'Bearer ' . env('TOKEN_API')
                ],
                'exceptions' => false
            ]);
            
            $res = $response->getBody()->getContents();
            $json = json_decode($res);
            $json->recordsTotal = $json->total;
            $json->recordsFiltered = $json->total;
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
    public function show(Request $request)
    {
        $kelas = $request->kelas;
        $idSpektrum = $request->id_spektrum;
        $res = [];
        try {
            $response = $this->client->request('GET', $this->api."/referensi/struktur-kurikulum/$idSpektrum/detail?kode_mapel=null&kelas=$kelas", [
                'headers' => [
                    'Authorization' => 'Bearer ' . env('TOKEN_API')
                ],
                'exceptions' => false
            ]);
            
            $res = $response->getBody()->getContents();
            $this->code = \Illuminate\Http\Response::HTTP_OK;
            $this->status = true;
            $this->data = $res;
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
            $this->code = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $this->status = false;
        }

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
}
