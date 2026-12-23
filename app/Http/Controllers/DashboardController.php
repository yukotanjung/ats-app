<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Request\Guzzle;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Date;

class DashboardController extends Controller
{
    // Dashboard (view)
    public function index(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Dashboard';
            $page_description   = config('app.name') . ' Dashboard';
            $css                = config('layout.pages.dashboard.css');
            $jshead             = config('layout.pages.dashboard.js.head');
            $jsbody             = config('layout.pages.dashboard.js.body');
            $content            = view('pages.dashboard')->render();
            $data = [
                'page_title' => $page_title,
                'page_description' => $page_description,
                'css' => $css,
                'js' => [
                    'head' => $jshead,
                    'body' => $jsbody,
                ],
                'content' => $content,
            ];

            return $data;
        } else {
            return view('layout.default');
        }
    }

    // Interview Calendar
    public function getInterview() {
        $url = '/interview/schedule?page=1';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'interview_date',
                    'contents' => request('interview_date'),
                ],
                [
                    'name' => 'limit',
                    'contents' => '6'
                ],
            ],
        ];
        $getData = Guzzle::request($url, $method, $options);
        $response = ($getData->data->data);

        return $response;
    }
}
