<?php

namespace App\Http\Controllers\MKKS\BacksiteMkks\Referensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Traits\AjaxTrait;

class KiKdController extends Controller
{
    use AjaxTrait;
    private $api;
    private $client;
    private $limit;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->api = env('MAU_API');
        $this->client = new Client([
            'verify' => false
        ]);
        $this->limit = 10;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = $this->client->request('GET', $this->api.'referensi/filter/jenjang');
        $data['jenjang'] =  json_decode($response->getBody()->getContents());
        
        return view('pages.backsite-mkks.referensi.ki-kd.index', $data);
    }

    public function datatable(Request $request) {
        $query = ['m_struktur_ki_terapan_id' => $request->m_struktur_ki_terapan_id ?? 1, 'page' => $request->page ?? 1, 'per-page' => 10];
        if (!empty($request->search)) {
            $query['q'] = $request->search;
        }
        $response = $this->client->request('GET', $this->api.'referensi/ki-kd/datatable?'.http_build_query($query), [
            'headers' => [
                // 'Authorization' => 'Bearer ' . env('TOKEN_API')
            ],
            'exceptions' => false
        ]);
        
        return $response->getBody()->getContents();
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
}
