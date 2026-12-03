<?php

namespace App\Services;

use App\Base\BaseRepository;
use App\Models\Feature\ApiLog;
use App\Models\Master\ApiLog as MasterApiLog;
use Exception;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Log;

class APIConnection extends BaseRepository implements \App\Contracts\Services\APIConnection 
{
    /**
     * Request
     *
     * @param array $data
     * @param string $method
     * @param array $headers
     * @param array $params
     * 
     * @return array|bool
     */
    public function request($data = [], $method = 'GET', $headers = [], $params = [])
    {
        $url = $data['url'];
        $client = new \GuzzleHttp\Client();

        $header = [
            'headers' => [],
        ];

        if ($headers) {
            $header['headers'] = array_merge($header['headers'], $headers);
        }

        $query = '';
        if ($params) {
            if ($method == 'GET') {
                $query = '?'.http_build_query($params);
            } elseif ($method == 'DELETE' ) {
                $header['body'] = http_build_query($params);
            } else {
                $header['json'] = $params;
            }
        }

        try {
            
            $responseRequest = $client->request($method, $url.$data['path'].$query, $header);
            $responseBody = $responseRequest->getBody()->getContents();
            $responseData = json_decode($responseBody, true);

            $log = [];
            if (isset($data['log']) && $data['log']) {

                $request = new Request('GET', $url);
                $log = MasterApiLog::create([
                    'type' => $data['type'],
                    'host' => $request->getUri()->getHost(),
                    'path' => $path ?? '/',
                    'params' => array_merge($params, request()->query()),
                    'headers' => isset($header['headers']) ? array_merge($header['headers'], request()->header()) : null,
                    'body' => isset($header['body']) ? array_merge($header['body'], request()->getContent()) : null,
                    'request_send' => now(),
                    'response_code' => $responseData['rc'],
                    'response_headers' => $responseRequest->getHeaders(),
                    'response_body' => $responseData,
                    'response_received' => now()
                ]);
            }

            return [
                'data' => $responseData,
                'request' => $responseRequest,
                'log' => $log
            ];

        } catch (Exception $e) {
            
            Log::info('REQUEST API');
            Log::error('Error API : '.$e->getMessage());
            
            $this->error = 'Request API failed : '.$e->getMessage();

            return false;
        }
    }  
}