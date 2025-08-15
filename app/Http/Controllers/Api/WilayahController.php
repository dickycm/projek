<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    protected $client;
    protected $request;
    protected $url = 'https://umapi.schoolmedia.id';

    public function __construct(Client $client, Request $request)
    {
        $this->client = $client;
        $this->request = $request;
    }

    public function provinsi()
    {
        $query = $this->request->all();
        if (empty($query['kode_negara'])) {
            $query['kode_negara'] = 1;
        }
        $endpoint = $this->url . '/api/publik/v1/wilayah/provinsi';

        return $this->responseWilayah($endpoint, $query);
    }

    public function kota()
    {
        $query = $this->request->all();
        dd($query);
        $endpoint = $this->url . '/api/publik/v1/wilayah/kota';

        return $this->responseWilayah($endpoint, $query);
    }

    public function kecamatan()
    {
        $query = $this->request->all();
        $endpoint = $this->url . '/api/publik/v1/wilayah/kecamatan';

        return $this->responseWilayah($endpoint, $query);
    }

    public function kelurahan()
    {
        $query = $this->request->all();
        $endpoint = $this->url . '/api/publik/v1/wilayah/kelurahan';

        return $this->responseWilayah($endpoint, $query);
    }

    private function responseWilayah($endpoint, $query)
    {
        $response = $this->client->get($endpoint, [
            'query' => $query
        ]);
        $results = $response->getBody()->getContents();
        dd($results);
        $results = json_decode($results, true);

        return response()->json($results);
    }
}
