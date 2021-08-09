<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    protected $client;
    protected $url = 'https://umapi.schoolmedia.id';

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function provinsi(Request $request)
    {
        $query = $request->all();
        if (empty($query['kode_negara'])) {
            $query['kode_negara'] = 1;
        }

        $endpoint = $this->url . '/api/publik/v1/wilayah/provinsi';
        $response = $this->client->get($endpoint, [
            'query' => $query
        ]);
        $results = json_decode($response->getBody()->getContents(), true);

        return response()->json($results);
    }
}
