<?php

namespace App\Http\Controllers;

use App\Classes\Request\Guzzle;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function userAccess(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | User';
            $page_description   = 'User';
            $css                = config('layout.pages.user-management.css');
            $jshead             = config('layout.pages.user-management.js.head');
            $jsbody             = config('layout.pages.user-management.js.body');
            $content            = view('pages.setting.user-management')->render();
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

    public function standarMPP(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | User';
            $page_description   = 'User';
            $css                = config('layout.pages.mpp.css');
            $jshead             = config('layout.pages.mpp.js.head');
            $jsbody             = config('layout.pages.mpp.js.body');
            $content            = view('pages.setting.mpp')->render();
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

    public function updateStandarMPP(Request $request) {
        if($request->ajax()){
            if (!empty($request->standard_mpp)) {
                $url             = '/master/update-mpp';
                $method          = 'POST';
                $options         = [
                    'multipart' => [
                        [
                            'name' => 'job_master_id',
                            'contents' => $request->job_master_id
                        ], [
                            'name' => 'branch_id',
                            'contents' => $request->branch_id
                        ], [
                            'name' => 'standard_mpp',
                            'contents' => $request->standard_mpp
                        ], [
                            'name' => 'period',
                            'contents' => $request->period
                        ]
                    ]
                ];
                $response = Guzzle::requestMika($url, $method, $options);

                return $response;
            } else {
                return [
                    'meta' => [
                        'code' => 444,
                        'message' => 'Standard MPP is required',
                        'status' => 'error'
                    ]
                ];
            }
        }
    }
}
