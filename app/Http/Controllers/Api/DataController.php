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

    public function totalUser(Request $request)
    {
        $data = [];
        $arrNpsn = explode(',', $request->npsn);
        $arrUser = explode(',', $request->user);
        foreach ($arrNpsn as $npsn) {
            // loop by user
            foreach ($arrUser as $user) {
                $endpoint = $this->um_url . '/api/publik/v1/user/total/' . $user;

                $response = $this->client->get($endpoint, [
                    'query' => [
                        'npsn' => $npsn
                    ]
                ]);
                $result = $response->getBody()->getContents();
                $data[$user][$npsn] = $result;
            }
        }

        return response()->json($data);
    }
}
