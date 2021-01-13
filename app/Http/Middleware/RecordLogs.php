<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Response;

use App\Models\Config\LogsActivities;

use Closure;
use Auth;

class RecordLogs
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        return $next($request);
    }

    public function terminate($request, $response)
    {
        $this->log($request);
    }

    protected function log($request)
    {

        if(isset(Auth::user()->id)){

            # Informasi url
            $fullUrl = $request->fullUrl();

            # Informasi Methode POST, PUT, DELETE atau GET
            $method = $request->getMethod();

            # Informasi getClientIp
            $clientIp = $request->getClientIp();

            # Informasi Status Code 200,403,500 dll
            // $statusCode = $response->getStatusCode();
            $statusCode = "";

            # Data request ambil data yg di kirim user
            // $response = $response->all();
            $response = "";

            # Data user
            $userId = Auth::user()->id;
            $userName = Auth::user()->name;
            $userEmail = Auth::user()->email;

            $data = new LogsActivities;
            $data->users_id     = $userId;
            $data->name         = $userName;
            $data->email        = $userEmail;
            $data->full_url     = $fullUrl;
            $data->method       = $method;
            $data->client_ip    = $clientIp;
            $data->status_code  = $statusCode;
            $data->response     = $response;
            $data->save();

        }
        
    }
}
