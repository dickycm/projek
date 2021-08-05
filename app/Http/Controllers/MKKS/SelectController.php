<?php

namespace App\Http\Controllers\MKKS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Traits\AjaxTrait;

class SelectController extends Controller
{
    use AjaxTrait;
    private $api;
    private $client;
    private $limit;
    
    public function __construct()
    {
        $this->api = env('MAU_API');
        $this->client = new Client([
            'verify' => false
        ]);
        $this->limit = 10;
    }
    
    public function selectJenjang(Request $request)
    {
        try {
            $response = $this->client->request('GET', $this->api.'referensi/filter/jenjang');
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data->data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            $this->data = $err;
        }
        return $this->json();
    }

    public function selectKelompokMapel(Request $request)
    {
        $query = ['m_struktur_jenjang_id' => $request->m_struktur_jenjang_id];
        try {
            $response = $this->client->request('GET', $this->api.'referensi/filter/kel-mapel?'. http_build_query($query));
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data->data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            $this->data = $err;
        }
        return $this->json();
    }

    public function selectJenisKelompokMapel(Request $request)
    {
        $query = ['m_struktur_kmp_id' => $request->m_struktur_kmp_id];
        try {
            $response = $this->client->request('GET', $this->api.'referensi/filter/jenis-kel-mapel?'. http_build_query($query));
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data->data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            $this->data = $err;
        }
        return $this->json();
    }

    public function selectMataPelajaran(Request $request)
    {
        $query = ['m_struktur_jkmp_id' => $request->m_struktur_jkmp_id];
        try {
            $response = $this->client->request('GET', $this->api.'referensi/filter/mapel?'. http_build_query($query));
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data->data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            $this->data = $err;
        }
        return $this->json();
    }

    public function selectKelas(Request $request)
    {
        $query = ['m_struktur_mp_id' => $request->m_struktur_mp_id];
        try {
            $response = $this->client->request('GET', $this->api.'referensi/filter/kelas?'. http_build_query($query));
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data->data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            $this->data = $err;
        }
        return $this->json();
    }

    public function selectKi(Request $request)
    {
        $query = [
            'm_struktur_mpk_terapan_id' => $request->m_struktur_mpk_terapan_id,
            'type' => $request->type,
            'm_struktur_mpk_id' => $request->m_struktur_mpk_id,
        ];
        try {
            $response = $this->client->request('GET', $this->api.'referensi/filter/ki?'. http_build_query($query));
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data->data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            $this->data = $err;
        }
        return $this->json();
    }

    public function selectKd(Request $request)
    {
        $query = [
            'm_struktur_ki_terapan_id' => $request->m_struktur_ki_terapan_id,
            'type' => $request->type,
            'm_struktur_ki_id' => $request->m_struktur_ki_id,
        ];
        try {
            $response = $this->client->request('GET', $this->api.'referensi/filter/ki?'. http_build_query($query));
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data->data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            $this->data = $err;
        }
        return $this->json();
    }

}
