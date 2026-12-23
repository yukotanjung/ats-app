<?php
namespace App\Classes\Request;

use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

use function Psy\debug;

class Guzzle
{
    public static function request($url, $method = 'GET', $options = []) {
        $client = new Client();
        $url = config('app.url_api') . $url;
        $headers = [
            'Accept'        => 'application/json',
            'Authorization' => 'Bearer ' . session('token')
        ];
        $request = new Request($method, $url, $headers);

        try {
            $response = $client->sendAsync($request, $options)->wait();

            return json_decode($response->getBody()->getContents());
        } catch (ClientException $e) {
            $response = $e->getResponse();

            return json_decode($response->getBody()->getContents());
        }
    }

    public static function requestMika($url, $method = 'GET', $options = []) {
        $client = new Client();
        $url = config('app.url_api_mika') . $url;
        $headers = [
            'Accept'        => 'application/json',
            'Authorization' => 'Bearer ' . session('token')
        ];
        $request = new Request($method, $url, $headers);

        try {
            $response = $client->sendAsync($request, $options)->wait();

            return json_decode($response->getBody()->getContents());
        } catch (ClientException $e) {
            $response = $e->getResponse();

            return json_decode($response->getBody()->getContents());
        }
    }
}
