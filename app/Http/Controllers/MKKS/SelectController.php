<?php

namespace App\Http\Controllers\MKKS;

use App\Http\Controllers\Controller;
use App\Models\CMSMkks\AnggotaSekolah;
use App\Models\CMSMkks\MDomain as DomainCms;
use App\Traits\AjaxTrait;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SelectController extends Controller
{
    use AjaxTrait;
    private $api;
    private $client;
    private $limit;

    public function __construct()
    {
        $this->mauApi = env('MAU_API');
        $this->umApi = env('UM_API');
        $this->client = new Client([
            'verify' => false
        ]);
        $this->limit = 10;
        $this->jenjang = range(1,5);
    }

    public function selectJenjang(Request $request)
    {
        try {
            $response = $this->client->request('GET', $this->mauApi.'referensi/filter/jenjang');
            $data = \json_decode($response->getBody()->getContents());
            unset($data->data[0]);
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data->data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            if (env('CATCH_DEBUG')) {
                $response = $e->getResponse();
                $responseBodyAsString = $response->getBody()->getContents();
                $err = $responseBodyAsString;
            }
            $this->data = $err;
        }
        return $this->json();
    }

    public function selectKelompokMapel(Request $request)
    {
        $query = ['m_struktur_jenjang_id' => $request->m_struktur_jenjang_id];
        try {
            $response = $this->client->request('GET', $this->mauApi.'referensi/filter/kel-mapel?'. http_build_query($query));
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
            $response = $this->client->request('GET', $this->mauApi.'referensi/filter/jenis-kel-mapel?'. http_build_query($query));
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
            $response = $this->client->request('GET', $this->mauApi.'referensi/filter/mapel?'. http_build_query($query));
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
            $response = $this->client->request('GET', $this->mauApi.'referensi/filter/kelas?'. http_build_query($query));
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
            $response = $this->client->request('GET', $this->mauApi.'referensi/filter/ki?'. http_build_query($query));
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
            $response = $this->client->request('GET', $this->mauApi.'referensi/filter/ki?'. http_build_query($query));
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

    public function selectJurusan(Request $request)
    {
        $jenjang = 5;
        $parentId = 0;

        try {
            $response = $this->client->request('GET', $this->umApi."/referensi/struktur-kurikulum?jenjang_id=$jenjang&parent_id=$parentId");
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            if (env('CATCH_DEBUG')) {
                $response = $e->getResponse();
                $responseBodyAsString = $response->getBody()->getContents();
                $err = $responseBodyAsString;
            }
            $this->data = $err;
        }
        // dd($this->umApi."/referensi/struktur-kurikulum?jenjang_id=$jenjang&parent_id=$parent_id");
        return $this->json();
    }

    public function selectProgramKeahlian(Request $request)
    {
        $jenjang = 5;
        $parentId = $request->parent ?? 0;

        try {
            $response = $this->client->request('GET', $this->umApi."/referensi/struktur-kurikulum?jenjang_id=$jenjang&parent_id=$parentId");
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            if (env('CATCH_DEBUG')) {
                $response = $e->getResponse();
                $responseBodyAsString = $response->getBody()->getContents();
                $err = $responseBodyAsString;
            }
            $this->data = $err;
        }
        // dd($this->umApi."/referensi/struktur-kurikulum?jenjang_id=$jenjang&parent_id=$parent_id");
        return $this->json();
    }

    public function selectKompetensiKeahlian(Request $request)
    {
        $jenjang = 5;
        $parentId = $request->parent ?? 0;

        try {
            $response = $this->client->request('GET', $this->umApi."/referensi/struktur-kurikulum?jenjang_id=$jenjang&parent_id=$parentId");
            $data = \json_decode($response->getBody()->getContents());
            $this->success = \Illuminate\Http\Response::HTTP_OK;
            $this->data = $data ?? null;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $this->success = \Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR;
            $err = null;
            if (env('CATCH_DEBUG')) {
                $response = $e->getResponse();
                $responseBodyAsString = $response->getBody()->getContents();
                $err = $responseBodyAsString;
            }
            $this->data = $err;
        }
        // dd($this->umApi."/referensi/struktur-kurikulum?jenjang_id=$jenjang&parent_id=$parent_id");
        return $this->json();
    }

    public function selectDomain(Request $request)
    {
        $getHost = request()->getHost();
        $domain = DomainCms::where('domain', $getHost)->first();
        $subCenterDomain = AnggotaSekolah::select('id as id', 'website as text')->where('domain_id', $domain->id);

        if ($request->term)
            $subCenterDomain = $subCenterDomain->where('website', 'ilike', "%" . $request->term . "%");

        $this->code = \Illuminate\Http\Response::HTTP_OK;
        $this->success = true;
        $this->data = $subCenterDomain->get();

        return $this->json();
    }

    public function selectkabKota(Request $request){
        dd($request->id);

        $data = Http::get('https://umapi.schoolmedia.id/api/publik/v1/wilayah/kota?kode_provinsi=' . $request->id);
        return $data;
    }

    public function kecamatan(Request $request){

        $data = Http::get('https://umapi.schoolmedia.id/api/v1/referensi/wilayah/kecamatan?negara_id=1&menu=false&kota_id=' . $request->id);
        return $data;
    }

    public function desaKel(Request $request){

        $data = Http::get('https://umapi.schoolmedia.id/api/v1/referensi/wilayah/kelurahan?negara_id=1&menu=false&kecamatan_id=' . $request->id);
        return $data;
    }

}
