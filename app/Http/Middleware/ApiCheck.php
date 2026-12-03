<?php

namespace App\Http\Middleware;

use App\Facades\Master;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $getApi = Master::getApi([['api_key', $request->header('API-Key')]]);
        
        // check api key
        if (!$getApi) {
            return response([
                'http_code' => 401,
                'status' => 401,
                'message' => 'API Key missing from header',
                'message_type' => 'danger',
                'data' => null,
                'params' => null,
                'viewdata' => null,
                'errors' => null,
            ], 401);
        }

        // check api secret
        if ($request->header('API-Secret') != $getApi['api_secret']) {
            return response([
                'http_code' => 401,
                'status' => 401,
                'message' => 'API Secret missing from header',
                'message_type' => 'danger',
                'data' => null,
                'params' => null,
                'viewdata' => null,
                'errors' => null,
            ], 401);
        }

        // check status
        if (!$getApi['active']) {
            return response([
                'http_code' => 401,
                'status' => 401,
                'message' => 'API authentication is disabled, please contact developer',
                'message_type' => 'danger',
                'data' => null,
                'params' => null,
                'viewdata' => null,
                'errors' => null,
            ], 401);
        }

        // check IP
        $validIP = in_array($request->ip(), $getApi['ip_address']);
        if (!empty($api['ip_address']) && !$validIP) {
            return response([
                'http_code' => 401,
                'status' => 401,
                'message' => 'Your IP Address is not registered',
                'message_type' => 'danger',
                'data' => null,
                'params' => null,
                'viewdata' => null,
                'errors' => null,
            ], 401);
        }

        return $next($request);
    }
}
