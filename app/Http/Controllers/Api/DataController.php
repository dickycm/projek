<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class DataController extends Controller
{
    protected $client;
    protected $um_url = 'https://umapi.schoolmedia.id';

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function totalUser(Request $request, $user)
    {
        $data = [];
        $arrNpsn = explode(',', $request->npsn);
        foreach ($arrNpsn as $npsn) {
            $endpoint = $this->um_url . '/api/publik/v1/user/total/' . $user;

            $response = $this->client->get($endpoint, [
                'query' => [
                    'npsn' => $npsn
                ]
            ]);
            $result = $response->getBody()->getContents();
            $data[$npsn] = $result;
        }

        return response($data);
    }
}
