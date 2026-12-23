<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use function Psy\debug;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Classes\Request\Guzzle;

use Illuminate\Support\Facades\Storage;
use PHPUnit\TextUI\Help;

class TalentaController extends Controller
{
    public function completeData(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $emailUser = session()->get('employer_email');

            $page_title         = config('app.name') . ' | Complete Data Talenta';
            $page_description   = 'Complete Data Talenta';
            $css                = config('layout.pages.complete-data-talenta.css');
            $jshead             = config('layout.pages.complete-data-talenta.js.head');
            $jsbody             = config('layout.pages.complete-data-talenta.js.body');
            $content            = view('pages.process.onboarding.complete-data-talenta')->render();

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

    public function sendData(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {


            $page_title         = config('app.name') . ' | Send Data Talenta';
            $page_description   = 'Send Data Talenta';
            $css                = config('layout.pages.send-data-talenta.css');
            $jshead             = config('layout.pages.send-data-talenta.js.head');
            $jsbody             = config('layout.pages.send-data-talenta.js.body');
            $content            = view('pages.process.onboarding.send-data-talenta')->render();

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

    public function saveEmployeeData(Request $request)
    {
        $url    = '/talenta/save-data-employee';
        $method = 'POST';
        $options = [
            'multipart' => []
        ];

        foreach ($request->all() as $key => $value) {
            $options['multipart'][] = [
                'name' => $key,
                'contents' => $value
            ];
        }

        $response = Guzzle::request($url, $method, $options);

        return $response;
    }

    public function submitData(Request $request)
    {
        $url    = '/talenta/add-employee';
        $method = 'POST';
        $options = [
            'multipart' => []
        ];

        foreach ($request->all() as $key => $value) {
            $options['multipart'][] = [
                'name' => $key,
                'contents' => $value
            ];
        }

        $response = Guzzle::request($url, $method, $options);

        return $response;
    }
}
