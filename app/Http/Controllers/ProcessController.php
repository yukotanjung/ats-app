<?php

namespace App\Http\Controllers;

use App\Classes\Request\Guzzle;
use App\Helpers\Helper;
use PDF;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProcessController extends Controller
{
    public function testBidangKerja(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Test Bidang Kerja';
            $page_description   = 'Test Bidang Kerja';
            $css                = config('layout.pages.test-bidang-kerja.css');
            $jshead             = config('layout.pages.test-bidang-kerja.js.head');
            $jsbody             = config('layout.pages.test-bidang-kerja.js.body');
            $content            = view('pages.process.test-bidang-kerja.test-bidang-kerja')->render();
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

    public function testBidangKerjaUpdateResult(Request $request) {
        $url = '/flow/update-result';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ], [
                    'name' => 'pass_status',
                    'contents' => $request->pass_status
                ]
            ]
        ];

        if (isset($request->filename)) {
            $path = public_path() . '/assets/attachment/';

            foreach ($request->filename as $key => $value) {
                array_push($options['multipart'], [
                    'name'     => 'attachment[]',
                    'contents' => Utils::tryFopen($path . $value, 'r'),
                    'filename' => $path . $value
                ]);

                unlink($path . $value);
            }
        }

        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            if ($request->pass_status == 2) {
                $data = [
                    'full_name' => $request->full_name,
                    'attachment' => null,
                ];

                $email_data = [
                    'data' => $data,
                    'layout' => 'rejection',
                    'email' => $request->email,
                    'subject' => 'Informasi Rekrutmen Agrinesia Group',
                ];

                Helper::sendEmail($email_data);
            }

            $url = '/score/insert-scoring';
            $method = 'POST';
            $options = [
                'multipart' => [
                    [
                        'name' => 'section_id',
                        'contents' => '31'
                    ], [
                        'name' => 'interview_id',
                        'contents' => $request->iid
                    ], [
                        'name' => 'id_user',
                        'contents' => session()->get('id_user')
                    ], [
                        'name' => 'total_score',
                        'contents' => '0'
                    ], [
                        'name' => 'competency',
                        'contents' => '0'
                    ], [
                        'name' => 'item_id[]',
                        'contents' => '94'
                    ], [
                        'name' => 'score[]',
                        'contents' => $request->result
                    ], [
                        'name' => 'status[]',
                        'contents' => '0'
                    ], [
                        'name' => 'remarks_item[]',
                        'contents' => ''
                    ], [
                        'name' => 'remarks',
                        'contents' => ''
                    ], [
                        'name' => 'summary',
                        'contents' => ''
                    ]
                ]
            ];

            $response = Guzzle::request($url, $method, $options);
        }

        return $response;
    }

    public function psikotest(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Psikotest';
            $page_description   = 'Psikotest';
            $css                = config('layout.pages.psikotest.css');
            $jshead             = config('layout.pages.psikotest.js.head');
            $jsbody             = config('layout.pages.psikotest.js.body');
            $content            = view('pages.process.psikotest.psikotest')->render();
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

    public function psikotestUpdateResult(Request $request) {
        $url = '/flow/update-result';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ], [
                    'name' => 'pass_status',
                    'contents' => $request->pass_status
                ]
            ]
        ];

        if (isset($request->filename)) {
            $path = public_path() . '/assets/attachment/';

            foreach ($request->filename as $key => $value) {
                array_push($options['multipart'], [
                    'name'     => 'attachment[]',
                    'contents' => Utils::tryFopen($path . $value, 'r'),
                    'filename' => $path . $value
                ]);

                unlink($path . $value);
            }
        }

        $response = Guzzle::request($url, $method, $options);

        // if ($response->meta->code == 200) {
        //     if ($request->pass_status == 2) {
        //         $data = [
        //             'full_name' => $request->full_name,
        //             'attachment' => null,
        //         ];

        //         $email_data = [
        //             'data' => $data,
        //             'layout' => 'rejection',
        //             'email' => $request->email,
        //             'subject' => 'Informasi Rekrutmen Agrinesia Group',
        //         ];

        //         Helper::sendEmail($email_data);
        //     }

        //     $url = '/score/insert-scoring';
        //     $method = 'POST';
        //     $options = [
        //         'multipart' => [
        //             [
        //                 'name' => 'section_id',
        //                 'contents' => '27'
        //             ], [
        //                 'name' => 'interview_id',
        //                 'contents' => $request->iid
        //             ], [
        //                 'name' => 'id_user',
        //                 'contents' => session()->get('id_user')
        //             ], [
        //                 'name' => 'total_score',
        //                 'contents' => '0'
        //             ], [
        //                 'name' => 'competency',
        //                 'contents' => '0'
        //             ], [
        //                 'name' => 'item_id[]',
        //                 'contents' => '80'
        //             ], [
        //                 'name' => 'score[]',
        //                 'contents' => $request->skor_iq
        //             ], [
        //                 'name' => 'status[]',
        //                 'contents' => '0'
        //             ], [
        //                 'name' => 'remarks_item[]',
        //                 'contents' => $request->skor_iq_desc
        //             ], [
        //                 'name' => 'item_id[]',
        //                 'contents' => '81'
        //             ], [
        //                 'name' => 'score[]',
        //                 'contents' => $request->test_numerik
        //             ], [
        //                 'name' => 'status[]',
        //                 'contents' => '0'
        //             ], [
        //                 'name' => 'remarks_item[]',
        //                 'contents' => $request->test_numerik_desc
        //             ], [
        //                 'name' => 'item_id[]',
        //                 'contents' => '82'
        //             ], [
        //                 'name' => 'score[]',
        //                 'contents' => $request->karakter_pertama
        //             ], [
        //                 'name' => 'status[]',
        //                 'contents' => '0'
        //             ], [
        //                 'name' => 'remarks_item[]',
        //                 'contents' => ''
        //             ], [
        //                 'name' => 'item_id[]',
        //                 'contents' => '83'
        //             ], [
        //                 'name' => 'score[]',
        //                 'contents' => $request->karakter_kedua
        //             ], [
        //                 'name' => 'status[]',
        //                 'contents' => '0'
        //             ], [
        //                 'name' => 'remarks_item[]',
        //                 'contents' => ''
        //             ], [
        //                 'name' => 'remarks',
        //                 'contents' => ''
        //             ], [
        //                 'name' => 'summary',
        //                 'contents' => ''
        //             ]
        //         ]
        //     ];

        //     $response = Guzzle::request($url, $method, $options);
        // }

        return $response->meta;
    }

    public function interview(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Interview';
            $page_description   = 'Interview';
            $css                = config('layout.pages.interview.css');
            $jshead             = config('layout.pages.interview.js.head');
            $jsbody             = config('layout.pages.interview.js.body');
            $content            = view('pages.process.interview.interview')->render();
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

    public function interviewUpdateResult(Request $request) {
        // dd($request->all());
        $url = '/flow/update-result';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ], [
                    'name' => 'pass_status',
                    'contents' => $request->pass_status
                ], [
                    'name' => 'result',
                    'contents' => ''
                ]
            ]
        ];

        // if (isset($request->filename)) {
        //     $path = public_path() . '/assets/attachment/';

        //     foreach ($request->filename as $key => $value) {
        //         array_push($options['multipart'], [
        //             'name'     => 'attachment[]',
        //             'contents' => Utils::tryFopen($path . $value, 'r'),
        //             'filename' => $path . $value
        //         ]);

        //         unlink($path . $value);
        //     }
        // }

        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            if ($request->pass_status == 2) {
                $data = [
                    'full_name' => $request->full_name,
                    'attachment' => null,
                ];

                $email_data = [
                    'data' => $data,
                    'layout' => 'rejection',
                    'email' => $request->email,
                    'subject' => 'Informasi Rekrutmen Agrinesia Group',
                ];

                Helper::sendEmail($email_data);
            }

            $url = '/score/insert-scoring';
            $method = 'POST';
            $options = [
                'multipart' => [
                    [
                        'name' => 'section_id',
                        'contents' => '28'
                    ], [
                        'name' => 'interview_id',
                        'contents' => $request->iid
                    ], [
                        'name' => 'id_user',
                        'contents' => session()->get('id_user')
                    ], [
                        'name' => 'total_score',
                        'contents' => '0'
                    ], [
                        'name' => 'competency',
                        'contents' => '0'
                    ], [
                        'name' => 'remarks',
                        'contents' => $request->remarks
                    ], [
                        'name' => 'summary',
                        'contents' => $request->summary
                    ]
                ]
            ];

            foreach ($request->param as $key => $value) {
                $remarks_item = '';
                switch ($value['item_score']) {
                    case 1:
                        $remarks_item = 'Rendah';
                        break;
                    case 2:
                        $remarks_item = 'Kurang';
                        break;
                    case 3:
                        $remarks_item = 'Cukup';
                        break;
                    case 4:
                        $remarks_item = 'Baik';
                        break;
                    case 5:
                        $remarks_item = 'Baik Sekali';
                        break;

                    default:
                        $remarks_item = '-';
                        break;
                }

                array_push($options['multipart'], [
                    'name' => 'item_id[]',
                    'contents' => $value['item_id']
                ]);
                array_push($options['multipart'], [
                    'name' => 'score[]',
                    'contents' => $value['item_score']
                ]);
                array_push($options['multipart'], [
                    'name' => 'status[]',
                    'contents' => '0'
                ]);
                array_push($options['multipart'], [
                    'name' => 'remarks_item[]',
                    'contents' => $remarks_item
                ]);
            }

            $response = Guzzle::request($url, $method, $options);
        }

        return $response;
    }

    public function backgroundCheck(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Background Check';
            $page_description   = 'Background Check';
            $css                = config('layout.pages.background-check.css');
            $jshead             = config('layout.pages.background-check.js.head');
            $jsbody             = config('layout.pages.background-check.js.body');
            $content            = view('pages.process.background-check.background-check')->render();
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

    public function backgroundCheckUpdateResult(Request $request) {
        $url = '/flow/update-result';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ], [
                    'name' => 'pass_status',
                    'contents' => $request->pass_status
                ], [
                    'name' => 'result',
                    'contents' => $request->result
                ]
            ]
        ];

        if (isset($request->filename)) {
            $path = public_path() . '/assets/attachment/';

            foreach ($request->filename as $key => $value) {
                array_push($options['multipart'], [
                    'name'     => 'attachment[]',
                    'contents' => Utils::tryFopen($path . $value, 'r'),
                    'filename' => $path . $value
                ]);

                unlink($path . $value);
            }
        }

        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            if ($request->pass_status == 2) {
                $data = [
                    'full_name' => $request->full_name,
                    'attachment' => null,
                ];

                $email_data = [
                    'data' => $data,
                    'layout' => 'rejection',
                    'email' => $request->email,
                    'subject' => 'Informasi Rekrutmen Agrinesia Group',
                ];

                Helper::sendEmail($email_data);
            }

            $url = '/score/insert-scoring';
            $method = 'POST';
            $options = [
                'multipart' => [
                    [
                        'name' => 'section_id',
                        'contents' => '32'
                    ], [
                        'name' => 'interview_id',
                        'contents' => $request->iid
                    ], [
                        'name' => 'id_user',
                        'contents' => session()->get('id_user')
                    ], [
                        'name' => 'total_score',
                        'contents' => '0'
                    ], [
                        'name' => 'competency',
                        'contents' => '0'
                    ], [
                        'name' => 'item_id[]',
                        'contents' => '95'
                    ], [
                        'name' => 'score[]',
                        'contents' => $request->result
                    ], [
                        'name' => 'status[]',
                        'contents' => '0'
                    ], [
                        'name' => 'remarks_item[]',
                        'contents' => ''
                    ], [
                        'name' => 'remarks',
                        'contents' => ''
                    ], [
                        'name' => 'summary',
                        'contents' => ''
                    ]
                ]
            ];

            $response = Guzzle::request($url, $method, $options);
        }

        return $response;
    }

    public function negoGaji(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Psikotest';
            $page_description   = 'Psikotest';
            $css                = config('layout.pages.nego-gaji.css');
            $jshead             = config('layout.pages.nego-gaji.js.head');
            $jsbody             = config('layout.pages.nego-gaji.js.body');
            $content            = view('pages.process.nego-gaji.nego-gaji')->render();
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

    public function negoGajiUpdateResult(Request $request) {
        $url = '/flow/update-result';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ], [
                    'name' => 'pass_status',
                    'contents' => $request->pass_status
                ], [
                    'name' => 'result',
                    'contents' => $request->result
                ]
            ]
        ];

        if (isset($request->filename)) {
            $path = public_path() . '/assets/attachment/';

            foreach ($request->filename as $key => $value) {
                array_push($options['multipart'], [
                    'name'     => 'attachment[]',
                    'contents' => Utils::tryFopen($path . $value, 'r'),
                    'filename' => $path . $value
                ]);

                unlink($path . $value);
            }
        }

        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            if ($request->pass_status == 2) {
                $data = [
                    'full_name' => $request->full_name,
                    'attachment' => null,
                ];

                $email_data = [
                    'data' => $data,
                    'layout' => 'rejection',
                    'email' => $request->email,
                    'subject' => 'Informasi Rekrutmen Agrinesia Group',
                ];

                Helper::sendEmail($email_data);
            }

            $url = '/score/insert-scoring';
            $method = 'POST';
            $options = [
                'multipart' => [
                    [
                        'name' => 'section_id',
                        'contents' => '29'
                    ], [
                        'name' => 'interview_id',
                        'contents' => $request->iid
                    ], [
                        'name' => 'id_user',
                        'contents' => session()->get('id_user')
                    ], [
                        'name' => 'total_score',
                        'contents' => '0'
                    ], [
                        'name' => 'competency',
                        'contents' => '0'
                    ], [
                        'name' => 'item_id[]',
                        'contents' => '92'
                    ], [
                        'name' => 'score[]',
                        'contents' => $request->result
                    ], [
                        'name' => 'status[]',
                        'contents' => '0'
                    ], [
                        'name' => 'remarks_item[]',
                        'contents' => ''
                    ], [
                        'name' => 'remarks',
                        'contents' => ''
                    ], [
                        'name' => 'summary',
                        'contents' => ''
                    ]
                ]
            ];

            $response = Guzzle::request($url, $method, $options);
        }

        return $response;
    }

    public function mcu(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Medical Check-Up';
            $page_description   = 'Medical Check-Up';
            $css                = config('layout.pages.mcu.css');
            $jshead             = config('layout.pages.mcu.js.head');
            $jsbody             = config('layout.pages.mcu.js.body');
            $content            = view('pages.process.mcu.mcu')->render();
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

    public function mcuUpdateResult(Request $request) {
        $result = $request->result == 'FIT dengan catatan'
            ? $request->result_desc
            : $request->result;

        $url = '/flow/update-result';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ], [
                    'name' => 'pass_status',
                    'contents' => $request->pass_status
                ], [
                    'name' => 'result',
                    'contents' => $request->result
                ]
            ]
        ];

        if (isset($request->filename)) {
            $path = public_path() . '/assets/attachment/';

            foreach ($request->filename as $key => $value) {
                array_push($options['multipart'], [
                    'name'     => 'attachment[]',
                    'contents' => Utils::tryFopen($path . $value, 'r'),
                    'filename' => $path . $value
                ]);

                unlink($path . $value);
            }
        }

        $response = Guzzle::request($url, $method, $options);

        // if ($response->meta->code == 200) {
        //     if ($request->pass_status == 2) {
        //         $data = [
        //             'full_name' => $request->full_name,
        //             'attachment' => null,
        //         ];

        //         $email_data = [
        //             'data' => $data,
        //             'layout' => 'rejection',
        //             'email' => $request->email,
        //             'subject' => 'Informasi Rekrutmen Agrinesia Group',
        //         ];

        //         Helper::sendEmail($email_data);
        //     }

        //     $url = '/score/insert-scoring';
        //     $method = 'POST';
        //     $options = [
        //         'multipart' => [
        //             [
        //                 'name' => 'section_id',
        //                 'contents' => '30'
        //             ], [
        //                 'name' => 'interview_id',
        //                 'contents' => $request->iid
        //             ], [
        //                 'name' => 'id_user',
        //                 'contents' => session()->get('id_user')
        //             ], [
        //                 'name' => 'total_score',
        //                 'contents' => '0'
        //             ], [
        //                 'name' => 'competency',
        //                 'contents' => '0'
        //             ], [
        //                 'name' => 'item_id[]',
        //                 'contents' => '93'
        //             ], [
        //                 'name' => 'score[]',
        //                 'contents' => $request->result
        //             ], [
        //                 'name' => 'status[]',
        //                 'contents' => '0'
        //             ], [
        //                 'name' => 'remarks_item[]',
        //                 'contents' => $request->result_desc
        //             ], [
        //                 'name' => 'remarks',
        //                 'contents' => ''
        //             ], [
        //                 'name' => 'summary',
        //                 'contents' => ''
        //             ]
        //         ]
        //     ];

        //     $response = Guzzle::request($url, $method, $options);
        // }

        return $response->meta;
    }

    public function hireCandidateProcess(Request $request) {
        // dd($request->all());
        $url = '/interview/hire-candidate';
        $method = 'POST';
        $options = [
            'form_params' => [
                'interview_id' => $request->iid,
                'vacancy_id' => $request->vid,
                'candidate_id' => $request->cid,
                'pic_name' => $request->pic_name,
                'pic_email' => $request->pic_email,
                'salary' => $request->salary,
                'join_date' => date('Y-m-d', strtotime(str_replace('/', '-', $request->join_date))),
                'note' => $request->note,
            ]
        ];

        // dd($options);

        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == '200') {
            $data = [
                'content' => json_encode($request->content),
                'attachment' => null,
            ];

            $email_data = [
                'data' => $data,
                'layout' => 'process',
                'email' => $request->cemail,
                'subject' => $request->subject,
            ];

            Helper::sendEmail($email_data);
        }

        return $response->meta;
    }

    public function onboarding(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Onboarding';
            $page_description   = 'Onboarding';
            $css                = config('layout.pages.onboarding.css');
            $jshead             = config('layout.pages.onboarding.js.head');
            $jsbody             = config('layout.pages.onboarding.js.body');
            $content            = view('pages.process.onboarding.onboarding')->render();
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

    // P Interview - Add
    public function addInterview(Request $request) {
        $gmeet = '0';
        if (isset($request->cb_gmeet) && $request->cb_gmeet == 'on') {
            $gmeet = '1';
        }

        $ft_start = date('Y-m-d H:i:s', strtotime($request->date . ' ' . $request->time_start));
        $ft_end = date('Y-m-d H:i:s', strtotime($request->date . ' ' . $request->time_end));
        $url = '/interview/add-interview';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                  'name' => 'vacancy_id',
                 'contents' => $request->vid
                ], [
                  'name' => 'candidate_id',
                  'contents' => $request->cid
                ], [
                  'name' => 'flow_id',
                  'contents' => $request->flow_id
                ], [
                  'name' => 'apply_date',
                  'contents' => $request->apply_date
                ], [
                  'name' => 'start_time',
                  'contents' => $request->time_start
                ], [
                  'name' => 'end_time',
                  'contents' => $request->time_end
                ], [
                  'name' => 'interview_date',
                  'contents' => $ft_start
                ], [
                  'name' => 'location',
                  'contents' => $request->location
                ], [
                  'name' => 'other',
                  'contents' => $request->description
                ], [
                  'name' => 'pic',
                  'contents' => json_encode($request->guestName)
                ], [
                  'name' => 'email',
                  'contents' => json_encode($request->guestEmail)
                ], [
                  'name' => 'timezone',
                  'contents' => $request->tz
                ], [
                  'name' => 'getData',
                  'contents' => '1'
                ]
            ]
        ];

        if (isset($request->filename)) {
            foreach ($request->filename as $key => $value) {
                $attachments[$key] = config('app.base_url').'/assets/candidate-document/file/'.$value;
            }
        }

        $response = Guzzle::requestMika($url, $method, $options);
        $interview_id = $response->data->interview_id;
        $vac_id = $response->data->vac_id;

        if (isset($response->data->attachment)) {
            $attachments = $response->data->attachment;
        }

        if ($response->meta->code == '200') {
            $linkMeet = '';
            if ($gmeet == '1') {
                $interview_id = $response->data->interview_id;
                $url = '/calendar/set-event';
                $method = 'POST';
                $options = [
                    'form_params' => [
                        'interview_id' => $interview_id,
                        'name_event' => $request->title,
                        'description' => $request->description,
                        'start_datetime' => $ft_start,
                        'end_datetime' => $ft_end,
                        'email' => $request->guestEmail,
                        'meet' => $gmeet,
                        'timezone' => $request->tz
                    ]
                ];

                $response = Guzzle::request($url, $method, $options);
                $linkMeet = $response->data;
            }

            if($request->flow_id == 7 && $request->template_id == 11){
                $url = '/candidate/profile';
                $method = 'POST';
                $options = [
                    'multipart' => [
                        [
                            'name' => 'candidate_id',
                            'contents' => $request->cid
                        ],
                    ]
                ];

                $mcu              = Guzzle::requestMika($url, $method, $options);
                $data             = $mcu->data;
                $mcuNo            = $data->mcuNumber ? $data->mcuNumber+1 : 1;
                $data->mcuNumber  = str_pad($mcuNo, 4, "0", STR_PAD_LEFT);
                $age              = date_diff(date_create(date('d-m-Y', strtotime($data->dob))), date_create('now'))->y;
                $data->package    = $age >= 40 ? 'Paket Lengkap Dengan EKG': 'Paket Lengkap Tanpa EKG';
                $data->rs_name    = $request->rs_name == 'Custom' ? $request->rs_name_custom : $request->rs_name;
                $data->rs_code    = $request->branch_code;
                $data->rs_address = $request->rs_address;

                $fileName         = 'pengantar-mcu-' . time() . '.' . 'pdf';
                $mpdf = new \Mpdf\Mpdf([
                    'tempDir'       => storage_path('tempdir'),
                    'mode'          => 'utf-8',
                    'format'        => 'A4',
                    'orientation'   => 'P',
                    'margin_left'   => 0,
                    'margin_right'  => 0,
                    'margin_top'    => 0,
                    'margin_bottom' => 0,
                    'margin_header' => 0,
                    'margin_footer' => 0,
                ]);

                $mpdf->defaultheaderline = 0;
                $mpdf->defaultfooterline = 0;
                $mpdf->WriteHTML(view('pdf.mcu', compact('data')));
                $mpdf->Output('../public/assets/pengantar-mcu/'.$fileName, 'F');
                $attachments[] = '/assets/pengantar-mcu/'.$fileName;

                $url = '/candidate/mcu-cover-letter';
                $method = 'POST';
                $options = [
                    'multipart' => [
                        [
                            'name' => 'candidate_id',
                            'contents' => $request->cid
                        ],
                        [
                            'name' => 'seq_number',
                            'contents' => $mcuNo
                        ],
                        [
                            'name' => 'file',
                            'contents' => 'pengantar-mcu/'.$fileName
                        ],
                    ]
                ];
                Guzzle::request($url, $method, $options);
            }

            if ($request->send_email == 1) {
                $content = str_replace("[gmeet]", $linkMeet, $request->content);

                if($request->flow_id == 1){
                    $content = str_replace("[url]", config('app.url_cs') . '/account/register?redirect=profile', $request->content);
                }

                if($request->flow_id == 6){
                    $content = str_replace("[url]", config('app.url_cs') . '/candidate/assessment/'.encrypt($vac_id), $request->content);
                }

                $data = [
                    'content' => json_encode($content),
                    'url' => '',
                    'btn_url' => '',
                    'attachment' => [],
                ];

                if($request->template_id == 7){
                    $data['url'] = config('app.url_cs') . '/account/sign-in?cid='.encrypt($request->cid).'&vid='.encrypt($request->vid).'&cb=/candidate/upload-health';
                    $data['btn_url'] = 'Upload Surat Sehat';
                }

                foreach ($attachments as $key => $value) {
                    $data['attachment'][$key] = config('app.base_url') . $value;
                }

                $email_data = [
                    'data' => $data,
                    'layout' => 'process',
                    'email' => $request->guestEmail[0],
                    'subject' => $request->subject,
                ];

                Helper::sendEmail($email_data);
            }

            if ($gmeet = '1') {
                $date = date('j F Y', strtotime($request->date));
                $time_start = date('H:m', strtotime($request->time_start));
                $time_end = date('H:m', strtotime($request->time_end));
                $timezone = strtoupper($request->tz);
                $link_candidate_profile = config('app.base_url') ."/candidate/profile?id=". $request->candidate_id_enc;
                $guest_email = $request->guestEmail;
                $guest_name = $request->guestName;

                $pattern1 = '/Link Google Meet : (https?:\/\/[^\s]+)/';
                $pattern2 = '/Link Google Meet : <b>(.*?)<\/b>/';
                $link = '';
                if (preg_match($pattern1, $request->content, $matches) || preg_match($pattern2, $request->content, $matches)) {
                    $link = $matches[1];
                }
                $link_gmeet = $linkMeet ? $linkMeet : $link;

                array_shift($guest_email);
                array_shift($guest_name);

                foreach ($guest_email as $key => $email) {
                    $content = "
                        Dear <b><b>".$guest_name[$key]."</b></b>,<br><br>

                        Terkait dengan kelanjutan proses rekrutmen Anda di Agrinesia, kami mengundang Anda untuk sesi interview dengan jadwal sebagai berikut :<br><br>
                        Hari, tanggal : <b><b>". $date ."</b></b><br>
                        Waktu : <b><b>".$time_start."</b> - <b>".$time_end."</b> ".$timezone."</b><br>
                        Link Google Meet : <b>".$link_gmeet."</b><br>
                        Kandidat: <a target='_blank' href='".$link_candidate_profile."'>".$request->guestName[0]."</a><br><br>

                        Untuk detail interview akan kami informasikan secara lebih lanjut.<br><br>

                        Terima kasih<br>
                        Salam,<br><br>

                        Agrinesia
                    ";

                    $data = [
                        'content' => json_encode($content),
                        'attachment' => [],
                    ];

                    $email_data = [
                        'data' => $data,
                        'layout' => 'process',
                        'email' => $email,
                        'subject' => $request->subject,
                    ];

                    foreach ($attachments as $key => $value) {
                        // $data['attachment'][$key] = 'https://assets.karirpad.com/uploads/employer/massive/' . $value;
                        $data['attachment'][$key] = config('app.base_url') . $value;
                    }

                    // Helper::sendEmail($email_data);
                }

            }

            if(in_array($request->flow_id, [1,2,3,4,5])){
                foreach ($request->guestID as $key => $value) {
                    if($key > 0){
                        $employer_id      = config('app.employer_id');
                        $id_user          = Helper::encrypt_url($value);
                        $candidate_id     = Helper::encrypt_url($request->cid);
                        $interview_id_enc = Helper::encrypt_url($interview_id);
                        $sid              = $request->flow_id == 1 ? Helper::encrypt_url(1) : Helper::encrypt_url(2);
                        $url              = config('app.base_url') . '/candidate-profile?eid='. $employer_id .'&iid='. $interview_id_enc .'&uid='. $id_user .'&cid='. $candidate_id .'&sid='. $sid;

                        $data = [
                            'user'         => $request->guestName[$key],
                            'full_name'    => $request->guestName[0],
                            'vacancy_name' => $request->vname,
                            'url'          => $url,
                        ];

                        $email_data = [
                            'data' => $data,
                            'layout' => 'blast-scoring',
                            'email'   => $request->guestEmail[$key],
                            'subject' => 'Interview Invitation for '. $data['vacancy_name'] .' Position',
                        ];

                        Helper::sendEmail($email_data);
                    }
                }
            }
        }

        $date       = date('l, F dS | ', strtotime($request->date));
        $time_start = date('H:ia - ', strtotime($request->time_start));
        $time_end   = date('H:ia', strtotime($request->time_end));
        $data       = [
            'meta' => $response->meta,
            'data' => $date . $time_start . $time_end,
        ];

        return $data;
    }

    // P Interview - Reschedule
    public function rescheduleInterview(Request $request) {
        $gmeet = '0';
        if (isset($request->cb_gmeet) && $request->cb_gmeet == 'on') {
            $gmeet = '1';
        }

        $ft_start = date('Y-m-d H:i:s', strtotime($request->date . ' ' . $request->time_start));
        $ft_end = date('Y-m-d H:i:s', strtotime($request->date . ' ' . $request->time_end));
        $url = '/interview/reschedule-interview';

        $method = 'POST';
        $options = [
            'form_params' => [
                'interview_id' => $request->iid,
                'vacancy_id' => $request->vid,
                'candidate_id' => $request->cid,
                'start_time' =>  $request->time_start,
                'end_time' => $request->time_end,
                'interview_date' => $ft_start,
                'location' => $request->location,
                // 'reason' => $request->reason,
                'description' => $request->description,
                'pic' => json_encode($request->guestName),
                'email' =>  json_encode($request->guestEmail),
                'timezone' => $request->tz
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

    	if ($response->meta->code == '200') {
            if ($gmeet == '1') {
                $url = '/calendar/update-event';

                if ($request->gmeet_old == '0') {
                    $url = '/calendar/set-event';
                }

                $method = 'POST';
                $options = [
                    'form_params' => [
                        'interview_id' => $request->iid,
                        'name_event' => $request->title,
                        'description' => $request->description,
                        'start_datetime' => $ft_start,
                        'end_datetime' => $ft_end,
                        'email' => $request->guestEmail,
                        'meet' => $gmeet,
                        'timezone' => $request->tz
                    ]
                ];
                $response = Guzzle::request($url, $method, $options);
            }

            $date       = date('l, F dS | ', strtotime($request->date));
            $time_start = date('H:ia - ', strtotime($request->time_start));
            $time_end   = date('H:ia', strtotime($request->time_end));
            $data       = [
                'meta' => $response->meta,
                'data' => $date . $time_start . $time_end,
            ];

            return $data;
        }

        return $response->meta;
    }

    // P Interview - Update Result
    public function updateResult(Request $request) {
        $url = '/flow/update-result';
        $method = 'POST';
        $options = [
            'multipart' => [
              [
                'name' => 'interview_id',
                'contents' => $request->iid
              ],
              [
                'name' => 'pass_status',
                'contents' => $request->pass_status
              ],
              [
                'name' => 'result',
                'contents' => $request->result
              ]
          ]];

        if (isset($request->filename)) {
            $path = public_path() . '/assets/candidate-document/file/';

            foreach ($request->filename as $key => $value) {
                array_push($options['multipart'], [
                    'name'     => 'attachment[]',
                    'contents' => Utils::tryFopen($path . $value, 'r'),
                    'filename' => $path . $value
                ]);

                unlink($path . $value);
            }
        }

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // P Interview - Accept Request Reschedule
    public function acceptReqReschedule(Request $request) {
        $url        = '/interview/accept-reschedule';
        $method     = 'POST';
        $options    = [
            'multipart' => [
                [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ],
                [
                    'name' => 'vacancy_id',
                    'contents' => $request->vid
                ],
                [
                    'name' => 'candidate_id',
                    'contents' => $request->cid
                ]
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // P Interview - Reject Request Reschedule
    public function rejectReqReschedule(Request $request) {
        $url        = '/interview/reject-reschedule';
        $method     = 'POST';
        $options    = [
            'multipart' => [
                [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ],
                [
                    'name' => 'vacancy_id',
                    'contents' => $request->vid
                ],
                [
                    'name' => 'candidate_id',
                    'contents' => $request->cid
                ]
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // P Interview - Assign Test
    public function setAssessment(Request $request) {
      $url = '/flow/skip-flow';
      $method = 'POST';
      $options = [
          'multipart' => [
              [
                'name' => 'vacancy_id',
               'contents' => $request->vacancy_id_case
              ],
              [
                'name' => 'candidate_id',
                'contents' => $request->candidate_id_case
              ],
              [
                'name' => 'apply_date',
                'contents' => $request->apply_date_case
              ],
              [
                'name' => 'seq',
                'contents' => $request->seq_id_case
              ],
              [
                'name' => 'start_time',
                'contents' => date("Y-m-d H:i:s"),
              ],
              [
                'name' => 'end_time',
                'contents' => date("Y-m-d H:i:s"),
              ],
              [
                'name' => 'interview_date',
                'contents' => date("Y-m-d H:i:s"),
              ],
              [
                'name' => 'location',
                'contents' => 'Test Case'
              ],
              [
                'name' => 'other',
                'contents' => $request->other
              ],
              [
                'name' => 'pic',
                'contents' => 'PIC'
              ],
              [
                'name' => 'email',
                'contents' => 'email'
              ]
          ]
      ];

      $response = Guzzle::request($url, $method, $options);

      return $response->meta;
    }

    // P Offering Letter (view)
    public function offeringLetter(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Offering Letter';
            $page_description   = 'Offering Letter';
            $css                = config('layout.pages.offering-letter.css');
            $jshead             = config('layout.pages.offering-letter.js.head');
            $jsbody             = config('layout.pages.offering-letter.js.body');
            $content            = view('pages.process.offering-letter.offering-letter')->render();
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

    // P Offering Letter Form (view)
    public function offeringLetterForm(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Offering Letter Form';
            $page_description   = 'Offering Letter Form';
            $css                = config('layout.pages.offering-letter-form.css');
            $jshead             = config('layout.pages.offering-letter-form.js.head');
            $jsbody             = config('layout.pages.offering-letter-form.js.body');
            $content            = view('pages.process.offering-letter.offering-letter-form')->render();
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

    // P Offering Letter Form (submit)
    public function offeringLetterPostOfferingBasic(Request $request){
        if($request->ajax()){
            $url     = '/offering/post-offering';
            $method  = 'POST';

            $health_insurance = 0;
            if (isset($request->health_insurance) && $request->health_insurance == 'on') {
                $health_insurance = 1;
            }

            $bpjs_ketenagakerjaan = 0;
            if (isset($request->bpjs_ketenagakerjaan) && $request->bpjs_ketenagakerjaan == 'on') {
                $bpjs_ketenagakerjaan = 1;
            }

            $work_equipment = 0;
            if (isset($request->work_equipment) && $request->work_equipment == 'on') {
                $work_equipment = 1;
            }

            $religious_holiday_allowance = 0;
            if (isset($request->religious_holiday_allowance) && $request->religious_holiday_allowance == 'on') {
                $religious_holiday_allowance = 1;
            }

            $stock_options = 0;
            if (isset($request->stock_options) && $request->stock_options == 'on') {
                $stock_options = 1;
            }

            $other_benefit = 0;
            $other_benefit_detail = '';
            if (isset($request->other_benefit) && $request->other_benefit == 'on') {
                $other_benefit = 1;
                $other_benefit_detail = $request->other_benefit_detail;
            }

            $base_salary         = empty($request->base_salary) ? '0' : str_replace(',', '', $request->base_salary );
            $position_allowance  = empty($request->position_allowance) ? '0' : str_replace(',', '', $request->position_allowance );
            $transport_allowance = empty($request->transport_allowance) ? '0': str_replace(',', '', $request->transport_allowance );
            $bc_potential        = empty($request->bc_potential) ? '0' : str_replace(',', '', $request->bc_potential );

            $arr_detail_salary = [
                'main' => [
                    [
                        'name' => 'Base Salary',
                        'value' => intval($base_salary)
                    ],
                    [
                        'name' => 'Position Allowance',
                        'value' => intval($position_allowance)
                    ],
                    [
                        'name' => 'Transport Allowance',
                        'value' => intval($transport_allowance)
                    ],
                    [
                        'name' => 'Commission Potential',
                        'value' => intval($bc_potential)
                    ],
                ],
                'additional' => [
                    [
                        'name' => 'thr',
                        'value' => 'Years of Service ? 1 Year 1 * Basic Salary'
                    ],
                ],
                'benefits' => [
                    [
                        "name"=> "Health Insurance",
                        "value"=> $health_insurance
                    ],
                    [
                        "name"=> "BPJS Ketenagakerjaan",
                        "value"=> $bpjs_ketenagakerjaan
                    ],
                    [
                        "name"=> "Work Equipment",
                        "value"=> $work_equipment
                    ],
                    [
                        "name"=> "Religious Holiday Allowance",
                        "value"=> $religious_holiday_allowance
                    ],
                    [
                        "name"=> "Stock Options",
                        "value"=> $stock_options
                    ],
                    [
                        "name"=> "Other Benefits",
                        "value"=> $other_benefit
                    ],
                    [
                        "name"=> "Other Benefits Detail",
                        "value"=> $other_benefit_detail
                    ]

                ]
            ];
            $detail_salary = json_encode($arr_detail_salary);

            $gross_salary = intval($base_salary) + intval($position_allowance) + intval($transport_allowance) + intval($bc_potential);

            $options = [
                'multipart' => [
                    [
                        'name'     => 'candidate_offering_id',
                        'contents' => $request->candidate_offering_id
                    ],
                    [
                        'name'     => 'candidate_id',
                        'contents' => $request->candidate_id
                    ],
                    [
                        'name'     => 'vacancy_id',
                        'contents' => $request->vacancy_id
                    ],
                    [
                        'name'     => 'job_type_id',
                        'contents' => $request->emp_type
                    ],
                    [
                        'name'     => 'job_level_id',
                        'contents' => $request->job_level
                    ],
                    [
                        'name'     => 'job_kind_id',
                        'contents' => $request->wp_type
                    ],
                    [
                        'name'     => 'start_date',
                        'contents' => $request->start_date
                    ],
                    [
                        'name'     => 'end_date',
                        'contents' => $request->end_date
                    ],
                    [
                        'name'     => 'due_date',
                        'contents' => $request->expiry_date
                    ],
                    [
                        'name'     => 'city_id',
                        'contents' => $request->city
                    ],
                    [
                        'name'     => 'district_id',
                        'contents' => $request->district
                    ],
                    [
                        'name'     => 'day_hours',
                        'contents' => $request->wh
                    ],
                    [
                        'name'     => 'gross_salary',
                        'contents' => $gross_salary
                    ],
                    [
                        'name'     => 'detail_salary',
                        'contents' => $detail_salary
                    ],
                    [
                        'name'     => 'pic',
                        'contents' => $request->pic
                    ],
                    [
                        'name'     => 'time',
                        'contents' => $request->toa.':00'
                    ],
                    [
                        'name'     => 'address',
                        'contents' => $request->location
                    ]
                ]
            ];

            $response = Guzzle::request($url, $method, $options);

            if ($response->meta->code == 200) {
                $vacancy_id             = Helper::encrypt_url($request->vacancy_id);
                $candidate_id           = Helper::encrypt_url($request->candidate_id);
                $candidate_offering_id  = Helper::encrypt_url($request->candidate_offering_id);
                $url                    = config('app.base_url') . '/offering/letter/sign?vid='. $vacancy_id .'&cid='. $candidate_id .'&coid='. $candidate_offering_id;
                $data                   = [
                                            'r' => [
                                                'name' => $request->full_name,
                                            ],
                                            'url' => $url,
                                        ];
                $email_content          = view('email.sign-offering-letter', compact('data'))->render();

                $url     = '/send-email';
                $method  = 'POST';
                $options = [
                    'form_params' => [
                        'name'    => config('app.sender'),
                        'email'   => $request->email,
                        'subject' => 'Sign Offering Letter',
                        'content' => $email_content,
                    ]
                ];

                $response = Guzzle::request($url, $method, $options);
            }

            return $response->meta;
        }
    }

    // P Offering Letter Form (submit)
    public function offeringLetterPostOffering(Request $request){
        if($request->ajax()){
            $vacancy_id             = $request->vacancy_id;
            $candidate_id           = $request->candidate_id;
            $candidate_offering_id  = $request->candidate_offering_id;
            $job_type_id            = $request->emp_type;
            $job_level_id           = $request->job_level;
            $start_date             = $request->start_date;
            $end_date               = $request->end_date;
            $due_date               = $request->due_date;
            $deliverables           = $request->deliverables;
            $base_salary            = !empty($request->base_salary) ? intval(str_replace(",", "", $request->base_salary)) : 0;
            $position_allowance     = !empty($request->position_allowance) ? intval(str_replace(",", "", $request->position_allowance)) : 0;
            $phone_allowance        = !empty($request->phone_allowance) ? intval(str_replace(",", "", $request->phone_allowance)) : 0;
            $transport_allowance    = !empty($request->transport_allowance) ? intval(str_replace(",", "", $request->transport_allowance)) : 0;

            $url                    = '/offering/post-offering';
            $method                 = 'POST';
            $arr_detail_salary = [
                'main' => [
                    [
                        'name' => 'Base Salary',
                        'value' => $base_salary
                    ],
                    [
                        'name' => 'Position Allowance',
                        'value' => $position_allowance
                    ],
                    [
                        'name' => 'Phone Allowance',
                        'value' => $phone_allowance
                    ],
                    [
                        'name' => 'Transport Allowance',
                        'value' => $transport_allowance
                    ]
                ],
                'additional' => [],
            ];

            if(isset($request->additional_remuneration_repeater)){
                foreach ($request->additional_remuneration_repeater as $key => $value) {
                    array_push($arr_detail_salary['additional'], (object)[
                        'name' => $value['item_name'],
                        'value' => $value['item_value'],
                    ]);
                };
            };

            $gross_salary   = $base_salary + $position_allowance + $phone_allowance + $transport_allowance;
            $detail_salary  = json_encode($arr_detail_salary);
            $options = [
                'multipart' => [
                    [
                        'name'     => 'candidate_offering_id',
                        'contents' => $candidate_offering_id
                    ],
                    [
                        'name'     => 'candidate_id',
                        'contents' => $candidate_id
                    ],
                    [
                        'name'     => 'vacancy_id',
                        'contents' => $vacancy_id
                    ],
                    [
                        'name'     => 'job_type_id',
                        'contents' => $job_type_id
                    ],
                    [
                        'name'     => 'job_level_id',
                        'contents' => $job_level_id
                    ],
                    [
                        'name'     => 'start_date',
                        'contents' => $start_date
                    ],
                    [
                        'name'     => 'end_date',
                        'contents' => $end_date
                    ],
                    [
                        'name'     => 'due_date',
                        'contents' => $due_date
                    ],
                    [
                        'name'     => 'deliverables',
                        'contents' => $deliverables
                    ],
                    [
                        'name'     => 'detail_salary',
                        'contents' => $detail_salary
                    ],
                    [
                        'name' => 'gross_salary',
                        'contents' => $gross_salary
                    ]
                ]
            ];

            $response = Guzzle::requestMika($url, $method, $options);
            if ($response->meta->code == 200) {
                    $vacancy_id             = Helper::encrypt_url($request->vacancy_id);
                    $candidate_id           = Helper::encrypt_url($request->candidate_id);
                    $candidate_offering_id  = Helper::encrypt_url($request->candidate_offering_id);
                    $employer_id            = Helper::encrypt_url($request->employer_id);
                    $job_type_id            = Helper::encrypt_url($request->emp_type);
                    $email                  = $request->email;

                    $url    = config('app.base_url') .'/offering/letter/sign?ed='.$employer_id.'&vid='.$vacancy_id.'&cid='.$candidate_id.'&coid='.$candidate_offering_id.'&jt='.$job_type_id;
                    $data   = [
                            'r' => [
                                    'name' => $request->full_name,
                                ],
                            'url' => $url,
                    ];
                    $email_data = [
                        'data' => $data,
                        'layout' => 'offering-letter',
                        'email' => $email,
                        'subject' => 'Sign Offering Letter',
                    ];
                    $response = Helper::sendEmail($email_data);

                    return $response->meta;

            }
        }
    }

    // P Offering Letter Form - Edit (view)
    public function offeringLetterFormEdit(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Offering Letter Form Edit';
            $page_description   = 'Offering Letter Form Edit';
            $css                = config('layout.pages.offering-letter-form-edit.css');
            $jshead             = config('layout.pages.offering-letter-form-edit.js.head');
            $jsbody             = config('layout.pages.offering-letter-form-edit.js.body');
            $content            = view('pages.process.offering-letter.offering-letter-form-edit')->render();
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

    // P Offering Letter Form - Edit Basic (submit)
    public function offeringLetterFormUpdateBasic(Request $request) {
        if ($request->ajax()) {
            $base_salary         = empty($request->base_salary) ? '0' : str_replace(',', '', $request->base_salary);
            $position_allowance  = empty($request->position_allowance) ? '0' : str_replace(',', '', $request->position_allowance);
            $transport_allowance = empty($request->transport_allowance) ? '0' : str_replace(',', '', $request->transport_allowance);
            $bc_potential        = empty($request->bc_potential) ? '0' : str_replace(',', '', $request->bc_potential);

            $health_insurance = 0;
            if (isset($request->health_insurance) && $request->health_insurance == 'on') {
                $health_insurance = 1;
            }

            $bpjs_ketenagakerjaan = 0;
            if (isset($request->bpjs_ketenagakerjaan) && $request->bpjs_ketenagakerjaan == 'on') {
                $bpjs_ketenagakerjaan = 1;
            }

            $work_equipment = 0;
            if (isset($request->work_equipment) && $request->work_equipment == 'on') {
                $work_equipment = 1;
            }

            $religious_holiday_allowance = 0;
            if (isset($request->religious_holiday_allowance) && $request->religious_holiday_allowance == 'on') {
                $religious_holiday_allowance = 1;
            }

            $stock_options = 0;
            if (isset($request->stock_options) && $request->stock_options == 'on') {
                $stock_options = 1;
            }

            $other_benefit = 0;
            $other_benefit_detail = '';
            if (isset($request->other_benefit) && $request->other_benefit == 'on') {
                $other_benefit = 1;
                $other_benefit_detail = $request->other_benefit_detail;
            }

            $arr_detail_salary = [
                'main' => [
                    [
                        'name' => 'Base Salary',
                        'value' => intval($base_salary)
                    ],
                    [
                        'name' => 'Position Allowance',
                        'value' => intval($position_allowance)
                    ],
                    [
                        'name' => 'Transport Allowance',
                        'value' => intval($transport_allowance)
                    ],
                    [
                        'name' => 'Commission Potential',
                        'value' => intval($bc_potential)
                    ],
                ],
                'additional' => [
                    [
                        'name' => 'thr',
                        'value' => 'Years of Service ? 1 Year 1 * Basic Salary'
                    ],
                ],
                'benefits' => [
                    [
                        "name"=> "Health Insurance",
                        "value"=> $health_insurance
                    ],
                    [
                        "name"=> "BPJS Ketenagakerjaan",
                        "value"=> $bpjs_ketenagakerjaan
                    ],
                    [
                        "name"=> "Work Equipment",
                        "value"=> $work_equipment
                    ],
                    [
                        "name"=> "Religious Holiday Allowance",
                        "value"=> $religious_holiday_allowance
                    ],
                    [
                        "name"=> "Stock Options",
                        "value"=> $stock_options
                    ],
                    [
                        "name"=> "Other Benefits",
                        "value"=> $other_benefit
                    ],
                    [
                        "name"=> "Other Benefits Detail",
                        "value"=> $other_benefit_detail
                    ]

                ]
            ];
            $detail_salary = json_encode($arr_detail_salary);
            $gross_salary = intval($base_salary) + intval($position_allowance) + intval($transport_allowance) + intval($bc_potential);

            $url = '/offering/update-offering';
            $method = 'POST';
            $options = [
                'form_params' => [
                    'candidate_offering_id' => $request->candidate_offering_id,
                    'vacancy_id' => $request->vacancy_id,
                    'candidate_id' => $request->candidate_id,
                    'job_type_id' => $request->emp_type,
                    'job_level_id' => $request->job_level,
                    'job_kind_id' => $request->wp_type,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'due_date' => $request->expiry_date,
                    'gross_salary' => $gross_salary,
                    'detail_salary' => $detail_salary,
                    'city_id' => $request->city,
                    'district_id' => $request->district,
                    'day_hours' => $request->wh,
                    'pic' => $request->pic,
                    'address' => $request->location,
                    'time' => $request->toa . ':00'
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

     // P Offering Letter Form - Edit (submit)
     public function offeringLetterFormUpdate(Request $request) {
        if ($request->ajax()) {
            $base_salary = empty($request->base_salary) ? '0' : str_replace(',', '', $request->base_salary );
            $allowance   = empty($request->allowance) ? '0' : str_replace(',', '', $request->allowance );

            $arr_detail_salary = [
                'main' => [
                    [
                        'name' => 'Base Salary',
                        'value' => intval($base_salary)
                    ],
                    [
                        'name' => 'Position and Meal Allowance',
                        'value' => intval($allowance)
                    ],
                ],
            ];
            $detail_salary = json_encode($arr_detail_salary);

            $url = '/offering/update-offering';
            $method = 'POST';
            $options = [
                'form_params' => [
                    'candidate_offering_id' => $request->candidate_offering_id,
                    'vacancy_id' => $request->vacancy_id,
                    'candidate_id' => $request->candidate_id,
                    'job_type' => $request->emp_type,
                    'job_level_id' => $request->job_level,
                    'join_date' => $request->join_date,
                    'detail_salary' => $detail_salary,
                    'city_id' => $request->city,
                ]
            ];

            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // P Offering Letter - Upload Document (view, no login)
    public function offeringLetterUploadDocument(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Upload Document';
            $page_description   = 'Upload Document';
            $css                = config('layout.pages.offering-letter-upload-document.css');
            $jshead             = config('layout.pages.offering-letter-upload-document.js.head');
            $jsbody             = config('layout.pages.offering-letter-upload-document.js.body');
            $content            = view('pages.process.offering-letter.offering-letter-upload-document')->render();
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
            return view('layout.single-view');
        }
    }

    // P Offering Letter Upload Document Alt (view, no login)
    public function offeringLetterUploadDocumentAlt(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Upload Document';
            $page_description   = 'Upload Document';
            $css                = config('layout.pages.offering-letter-upload-document-alt.css');
            $jshead             = config('layout.pages.offering-letter-upload-document-alt.js.head');
            $jsbody             = config('layout.pages.offering-letter-upload-document-alt.js.body');
            $content            = view('pages.process.offering-letter.offering-letter-upload-document-alt')->render();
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
            return view('layout.single-view');
        }
    }

    // P Offering Letter - Send Privy Notification (Email)
    public function sendPrivyNotification(Request $request){
        if($request->ajax()){
            $url = '/offering/detail-offering';
            $method = 'POST';
            $options = [
                'multipart' => [
                    [
                        'name' => 'candidate_offering_id',
                        'contents' => $request->coid
                    ]
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            if ($response->meta->code == 200) {
                $data = [
                    'r' => [
                        'name' => $response->data->full_name,
                    ],
                    's' => [
                        'employer_name' => session()->get('employer_name'),
                    ],
                ];

                $email_data = [
                    'data' => $data,
                    'layout' => 'privy',
                    'email' => $request->email,
                    'subject' => 'Privy Notification',
                ];

                $response = Helper::sendEmail($email_data);

                return $response->meta;
            }
        }
    }

    // P Offering Letter - View Offering (view)
    public function offeringLetterView(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Offering Letter View';
            $page_description   = 'Offering Letter View';
            $css                = config('layout.pages.offering-letter-view.css');
            $jshead             = config('layout.pages.offering-letter-view.js.head');
            $jsbody             = config('layout.pages.offering-letter-view.js.body');
            $content            = view('pages.process.offering-letter.offering-letter-view')->render();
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

    // P Offering Letter - Generate PDF
    public function generatePDF(Request $request) {
        $url = '/offering/detail-offering';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                  'name' => 'candidate_offering_id',
                  'contents' => $request->candidate_offering_id
                ]
            ]
        ];
        $response = Guzzle::requestMika($url, $method, $options);
        $data = $response->data;

        $path = public_path() . '/assets/offering-letter/';
        $fileName = 'offering-letter-' . $request->candidate_offering_id . time() . '.' . 'pdf';
        $mpdf = new \Mpdf\Mpdf([
			'mode'          => 'utf-8',
			'format'        => 'A4',
			'orientation'   => 'P',
			'margin_left'   => 10,
			'margin_right'  => 10,
			'margin_top'    => 100,
			'margin_bottom' => 30,
			'margin_header' => 20,
			'margin_footer' => 0,
		]);

        $mpdf->WriteHTML(view('pages.process.offering-letter.offering-letter-pdf', compact('data')));
        $mpdf->Output($path . $fileName);
        // $offerring_pdf = PDF::loadView('pages.process.offering-letter.offering-letter-pdf', compact('data'));
        // $offerring_pdf->save($path . $fileName);

        return response()->json([
           'status' => 'success',
           'url' =>  '/assets/offering-letter/' . $fileName,
           'filename' => $fileName
        ]);
    }

    // P Offering Letter - Generate PDF (no login)
    public function generatePDFNoLogin(Request $request) {
        $url = '/offering/detail';
        $method = 'POST';
        $options = [
            'multipart' => [
              [
                'name' => 'candidate_offering_id',
                'contents' => $request->candidate_offering_id
              ]
          ]];

        $response = Guzzle::requestMika($url, $method, $options);
        $data = $response->data;

        $path = public_path() . '/assets/offering-letter/';
        $coid = Helper::encrypt_url($request->candidate_offering_id);
        $fileName = 'offering-letter-sign-' .  $coid . time() . '.' . 'pdf';
        $mpdf = new \Mpdf\Mpdf([
			'mode'          => 'utf-8',
			'format'        => 'A4',
			'orientation'   => 'P',
			'margin_left'   => 10,
			'margin_right'  => 10,
			'margin_top'    => 100,
			'margin_bottom' => 30,
			'margin_header' => 20,
			'margin_footer' => 100,
		]);

        $mpdf->WriteHTML(view('pages.process.offering-letter.offering-letter-pdf', compact('data')));
        $mpdf->Output($path . $fileName);

        return response()->json([
           'status' => 'success',
           'url' => '/assets/offering-letter/' . $fileName,
           'filename' => $fileName
        ]);

    }

    // P Offering Letter - Delete PDF
    public function deletePDF(Request $request) {
        $path = public_path() . '/assets/offering-letter/';
        File::delete($path . $request->filename);
    }

    // P Offering Letter - Score Result (view)
    public function offeringLetterPreview(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Offering Letter';
            $page_description   = 'Offering Letter';
            $css                = config('layout.pages.offering-letter-scoring-preview.css');
            $jshead             = config('layout.pages.offering-letter-scoring-preview.js.head');
            $jsbody             = config('layout.pages.offering-letter-scoring-preview.js.body');
            $content            = view('pages.process.offering-letter.offering-letter-scoring-preview')->render();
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

    // P Offering Letter Sign (without login)
    public function offeringLetterSign(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Offering Letter Sign';
            $page_description   = 'Offering Letter Sign';
            $css                = config('layout.pages.offering-letter-sign.css');
            $jshead             = config('layout.pages.offering-letter-sign.js.head');
            $jsbody             = config('layout.pages.offering-letter-sign.js.body');
            $content            = view('pages.process.offering-letter.offering-letter-sign')->render();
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
            return view('layout.single-view');
        }
    }

    // P Offering Letter - Candidate Documents (view)
    public function offeringLetterCandidateFile(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title       = config('app.name') . ' | Candidate Document';
            $page_description   = 'Candidate Document';
            $css              = config('layout.pages.offering-letter-candidate-file.css');
            $jshead           = config('layout.pages.offering-letter-candidate-file.js.head');
            $jsbody           = config('layout.pages.offering-letter-candidate-file.js.body');
            $content          = view('pages.process.offering-letter.offering-letter-candidate-file')->render();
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

    // P Offering Letter - Request Candidate Documents (email)
    public function emailRequestDocument(Request $request){
        $employer_id           = config('app.employer_id');
        $candidate_id          = Helper::encrypt_url($request->candidate_id);
        $candidate_offering_id = Helper::encrypt_url($request->candidate_offering_id);
        $fresh_grad            = $request->fresh_grad;

        if($fresh_grad == 1){
            $url = config('app.base_url') . '/offering/letter/document-alt?eid='. $employer_id .'&cid='. $candidate_id .'&coid='. $candidate_offering_id;
        } else {
            $url = config('app.base_url') . '/offering/letter/document?eid='. $employer_id .'&cid='. $candidate_id .'&coid='. $candidate_offering_id;
        }

        $data = [
            'r' => [
                'name' => $request->full_name,
            ],
            'url' => $url,
        ];

        $email_content          = view('email.request-document', compact('data'))->render();

		$url     = '/send-email';
		$method  = 'POST';
		$options = [
			'form_params' => [
				'name'    => config('app.sender'),
				'email'   => $request->email,
				'subject' => 'Request to Complete Document',
				'content' => $email_content,
			]
		];

		$response = Guzzle::request($url, $method, $options);
        return $response->meta;
    }

    // P Offering Letter - Candidate Documents (submit, no login)
    public function offeringLetterSubmitUploadDocument(Request $request){
        if($request->ajax()){
            $response = null;
            foreach ($request->document as $key => $value) {
                if(isset($value)){
                    $file_path = public_path() . '/assets/candidate-document/';
                    $url       = '/upload-document';
                    $method    = 'POST';

                    $options      = [
                        'multipart' => [
                            [
                                'name'     => 'employer_id',
                                'contents' => $request->employer_id
                            ],
                            [
                                'name'     => 'candidate_id',
                                'contents' => $request->candidate_id
                            ],
                            [
                                'name'     => 'candidate_offering_id',
                                'contents' => $request->candidate_offering_id
                            ],
                            [
                                'name'     => 'category',
                                'contents' => $key
                            ],
                            [
                                'name'     => 'file',
                                'contents' => Utils::tryFopen($file_path . $value, 'r'),
                                'filename' => $file_path . $value,
                            ]
                        ]
                    ];

                    $response = Guzzle::request($url, $method, $options);
                    if($response->meta->status == 'success'){
                        unlink($file_path . $value);
                    } else {
                        return $response;
                    }
                }
            }

            return $response;
        }
    }

    // P Offering Letter - Candidate Sign Offering Letter (view, no login)
    public function offeringLetterSubmitUploadDocumentSign(Request $request){
        $file_path = public_path() . '\\assets\\candidate-document\\';
        $url       = '/offering/upload-offering';
        $method    = 'POST';

        $options = [
            'multipart' => [
                [
                    'name' => 'candidate_offering_id_enc',
                    'contents' => $request->coid
                ],
                [
                    'name' => 'candidate_id_enc',
                    'contents' => $request->cid
                ],
                [
                    'name' => 'file',
                    'contents' => Utils::tryFopen($file_path . $request->document, 'r'),
                    'filename' => $file_path . $request->document,
                    'headers'  => [
                        'Content-Type' => '<Content-type header>'
                    ]
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response;
    }

    // P Offering Letter - Candidate Sign Offering Letter (submit, no login)
    public function offeringLetterSignStore(Request $request){
        if($request->ajax()){
            $employer_id            = $request->employer_id;
            $candidate_offering_id  = $request->candidate_offering_id;
            $file_path              = public_path() . '/assets/candidate-document/';
            $url                    = '/upload-offering';
            $method                 = 'POST';
            $options      = [
                'multipart' => [
                    [
                        'name'     => 'employer_id',
                        'contents' => $employer_id
                    ],
                    [
                        'name'     => 'candidate_offering_id',
                        'contents' => $candidate_offering_id
                    ],
                    [
                        'name'     => 'file',
                        'contents' => Utils::tryFopen($file_path . $request->document, 'r'),
                        'filename' => $file_path . $request->document,
                    ]
                ]
            ];

            $response = Guzzle::request($url, $method, $options);

            if($response->meta->status == 'success'){
                unlink($file_path . $request->document);

                $vacancy_id             = $request->vacancy_id;
                $candidate_id           = $request->candidate_id;
                $email                  = $request->email;
                $employer_name          = $request->employer_name;
                $vacancy_name           = $request->vacancy_name;
                $full_name              = $request->full_name;
                $job_type_id            = Helper::encrypt_url($request->job_type_id);


                $url    = config('app.base_url') . '/offering/letter/sign?ed=' . $employer_id . '&vid=' .$vacancy_id . '&cid=' . $candidate_id . '&coid=' . $candidate_offering_id . '&jt=' .$job_type_id;
                $url_attachment = config('app.base_url') . '/offering/letter/document?eid=' . $employer_id . '&cid=' . $candidate_id . '&coid=' . $candidate_offering_id;

                $data = [
                    'r' => [
                        'candidate_name' => $full_name,
                    ],
                    's' => [
                        'employer_name' => $employer_name,
                        'pic' => session()->get('employer_email'),
                    ],
                    'vacancy_name' => $vacancy_name,
                    'employer_name' => $employer_name,
                    'url' => $url,
                    'url_attachment' => $url_attachment,
                ];

                $email_data = [
                    'data' => $data,
                    'layout' => 'sign-offering-letter',
                    'email' => 'arizalfikri33@gmail.com',
                    'subject' => 'Sign Offering Letter',
                ];
                $response = Helper::sendEmail($email_data);

                return $response->meta;
            }
        }
    }

    // P Offering Letter - Cancel
    public function cancelOffering(Request $request) {
        $url = '/offering/cancel-offering';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'candidate_offering_id',
                    'contents' => $request->candidate_offering_id
                ],
                [
                    'name' => 'note_cancel',
                    'contents' => $request->note_cancel
                ],
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // P Offering Letter - Undo Cancel
    public function undoCancelOffering(Request $request) {
        $url = '/offering/undo-cancel-offering';
        $method = 'POST';
        $options = [
            'multipart' => [
              [
                'name' => 'candidate_offering_id',
                'contents' => $request->candidate_offering_id
              ]
          ]];

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // P Interview - Candidate Scoring (view)
    public function candidateScoring(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Scoring';
            $page_description   = 'Candidate Scoring';
            $css                = config('layout.pages.candidate-scoring.css');
            $jshead             = config('layout.pages.candidate-scoring.js.head');
            $jsbody             = config('layout.pages.candidate-scoring.js.body');
            $content            = view('pages.process.interview.scoring.candidate-scoring')->render();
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

    // P Interview - Candidate Scoring Form - Create (view)
    public function candidateScoringFormCreate(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | New Candidate Scoring Form';
            $page_description   = 'New Candidate Scoring Form';
            $css                = config('layout.pages.candidate-scoring-form-create.css');
            $jshead             = config('layout.pages.candidate-scoring-form-create.js.head');
            $jsbody             = config('layout.pages.candidate-scoring-form-create.js.body');
            $content            = view('pages.process.interview.scoring.candidate-scoring-form-create')->render();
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

    // P Interview - Candidate Scoring Form - Create (Submit)
    public function candidateScoringFormStore(Request $request) {
        $url = '/score/insert-section';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'section_name',
                    'contents' => $request->title
                ],
                [
                    'name' => 'description',
                    'contents' => $request->desc
                ],
                [
                    'name' => 'minimum_score',
                    'contents' => $request->percentage
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == '200') {
            $url = '/score/insert-item';
            $method = 'POST';

            foreach ($request->questions as $value) {
                $options = [
                    'multipart' => [
                        [
                            'name' => 'section_id',
                            'contents' => $response->data->section_id
                        ],
                        [
                            'name' => 'item_name',
                            'contents' => $value
                        ],
                        [
                            'name' => 'max_point',
                            'contents' => '5'
                      ]
                    ]
                ];

                $response = Guzzle::request($url, $method, $options);
                if ($response->meta->code != '200') {
                    return $response->meta;
                }
            }

        }

        return $response->meta;
    }

    // P Interview - Candidate Scoring Form - Edit (view)
    public function candidateScoringFormEdit(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Edit Candidate Scoring Form';
            $page_description   = 'Edit Candidate Scoring Form';
            $css                = config('layout.pages.candidate-scoring-form-edit.css');
            $jshead             = config('layout.pages.candidate-scoring-form-edit.js.head');
            $jsbody             = config('layout.pages.candidate-scoring-form-edit.js.body');
            $content            = view('pages.process.interview.scoring.candidate-scoring-form-edit')->render();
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

    // P Interview - Candidate Scoring Form - Edit (submit)
    public function candidateScoringFormUpdate(Request $request) {
        $url = '/score/update-section';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'section_id',
                    'contents' => $request->sid
                ],
                [
                    'name' => 'section_name',
                    'contents' => $request->title
                ],
                [
                    'name' => 'description',
                    'contents' => $request->desc
                ],
                [
                    'name' => 'minimum_score',
                    'contents' => $request->percentage
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == '200') {
            foreach ($request->items as $value) {
                $tmp_arr = [];
                foreach ($value as $key => $value) {
                    array_push($tmp_arr, json_decode(json_encode($value)));
                }

                // insert and update items
                if ($tmp_arr[0] == null || $tmp_arr[0] == '') {
                    $url = '/score/insert-item';
                    $method = 'POST';
                    $options = [
                        'multipart' => [
                            [
                                'name' => 'section_id',
                                'contents' => $request->sid
                            ],
                            [
                                'name' => 'item_name',
                                'contents' => $tmp_arr[1]
                            ],
                            [
                                'name' => 'max_point',
                                'contents' => '5'
                          ]
                        ]
                    ];

                    $response = Guzzle::request($url, $method, $options);
                } else {
                    $url = '/score/update-item';
                    $method = 'POST';
                    $options = [
                        'multipart' => [
                            [
                                'name' => 'item_id',
                                'contents' => $tmp_arr[0]
                            ],
                            [
                                'name' => 'item_name',
                                'contents' => $tmp_arr[1]
                            ],
                            [
                                'name' => 'max_point',
                                'contents' => '5'
                          ]
                        ]
                    ];

                    $response = Guzzle::request($url, $method, $options);
                }
            }

            // delete items
            foreach (explode(',',$request->item_deleted) as $key => $value) {
                if ($value != '') {
                    $url = '/score/delete-item';
                    $method = 'POST';
                    $options = [
                        'multipart' => [
                            [
                                'name' => 'item_id',
                                'contents' => $value
                            ]
                        ]
                    ];

                    $response = Guzzle::request($url, $method, $options);
                }
            }
        }

        return $response->meta;
    }

    // P Interview - Candidate Scoring Form (view)
    public function candidateScoringForm(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Scoring Form';
            $page_description   = 'Candidate Scoring Form';
            $css                = config('layout.pages.candidate-scoring-form.css');
            $jshead             = config('layout.pages.candidate-scoring-form.js.head');
            $jsbody             = config('layout.pages.candidate-scoring-form.js.body');
            $content            = view('pages.process.interview.scoring.candidate-scoring-form')->render();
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

    // P Interview - Candidate Scoring Form (submit)
    public function candidateScoringSubmit(Request $request) {
        $url = '/score/insert-scoring';
        $method = 'POST';

        // Core Result
        $options = [
            'multipart' => [
                [
                    'name' => 'section_id',
                    'contents' => $request->cor_result['section_id']
                ], [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ], [
                    'name' => 'id_user',
                    'contents' => session()->get('id_user')
                ], [
                    'name' => 'total_score',
                    'contents' => $request->cor_result['total_score']
                ], [
                    'name' => 'competency',
                    'contents' => $request->cor_result['competency']
                ], [
                    'name' => 'remarks',
                    'contents' => $request->remarks
                ],
            ]
        ];

        foreach ($request->core_param as $value) {
            array_push($options["multipart"], [
                'name' => 'item_id[]',
                'contents' => $value['item_id']
            ]);
            array_push($options["multipart"], [
                'name' => 'score[]',
                'contents' => $value['item_score']
            ]);
            array_push($options["multipart"], [
                'name' => 'status[]',
                'contents' => 0
            ]);
        }

        $response = Guzzle::request($url, $method, $options);

        $pos_param = $request->pos_param;
        if ($response->meta->code == 200 && isset($pos_param)) {
            // Position Result
            $options = [
                'multipart' => [
                    [
                        'name' => 'section_id',
                        'contents' => $request->pos_result['section_id']
                    ], [
                        'name' => 'interview_id',
                        'contents' => $request->iid
                    ], [
                        'name' => 'id_user',
                        'contents' => session()->get('id_user')
                    ], [
                        'name' => 'total_score',
                        'contents' => $request->pos_result['total_score']
                    ], [
                        'name' => 'competency',
                        'contents' => $request->pos_result['competency']
                    ], [
                        'name' => 'remarks',
                        'contents' => $request->remarks
                    ],
                ]
            ];

            foreach ($pos_param as $value) {
                array_push($options["multipart"], [
                    'name' => 'item_id[]',
                    'contents' => $value['item_id']
                ]);
                array_push($options["multipart"], [
                    'name' => 'score[]',
                    'contents' => $value['item_score']
                ]);
                array_push($options["multipart"], [
                    'name' => 'status[]',
                    'contents' => 0
                ]);
            }

            $response = Guzzle::request($url, $method, $options);
        }

        if ($response->meta->code == 200) {
            self::updateResult($request);
        }

        return $response->meta;
    }

    // P Interview - Candidate Scoring Form - Result (view)
    public function candidateScoringFormResult(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Scoring Result Preview';
            $page_description   = 'Candidate Scoring Result Preview';
            $css                = config('layout.pages.candidate-scoring-result.css');
            $jshead             = config('layout.pages.candidate-scoring-result.js.head');
            $jsbody             = config('layout.pages.candidate-scoring-result.js.body');
            $content            = view('pages.process.interview.scoring.candidate-scoring-result')->render();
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

    // P Reject Candidate (Interview/Offering Letter/Onboarding)
    public function rejectCandidate(Request $request) {
        if($request->ajax()){
            $url = '/interview/reject-interview';
            $method = 'POST';
            $options = [
                'multipart' => [
                    [
                        'name' => 'candidate_id',
                        'contents' => $request->cid
                    ],
                    [
                        'name' => 'vacancy_id',
                        'contents' => $request->vid
                    ],
                    [
                        'name' => 'description',
                        'contents' => $request->reason_desc
                    ]
                ]
            ];

            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // P Offering Letter - Hire Candidate
    public function hireCandidate(Request $request) {
        $url = '/offering/insert-hire';
        $method = 'POST';
        $options = [
            'form_params' => [
                'vacancy_id' => $request->vid,
                'candidate_id' => $request->cid,
                'pic_name' => $request->pic_name,
                'pic_email' => $request->pic_email,
                'salary' => $request->salary,
                'join_date' => $request->join_date,
                'note' => $request->note,
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // P Offering Letter Form - Approval No Login (view)
    public function offeringLetterFormApproval(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Offering Letter Form Edit';
            $page_description   = 'Offering Letter Form Edit';
            $css                = config('layout.pages.offering-letter-form-approval.css');
            $jshead             = config('layout.pages.offering-letter-form-approval.js.head');
            $jsbody             = config('layout.pages.offering-letter-form-approval.js.body');
            $content            = view('pages.process.offering-letter.offering-letter-form-approval')->render();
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
            return view('layout.single-view');
        }
    }

    // P Offering Letter Form - Approval No Login (process)
    public function offeringLetterPostFormApproval(Request $request) {

        //Request data for update offering letter
        $base_salary = empty($request->base_salary) ? '0' : str_replace(',', '', $request->base_salary );
        $allowance   = empty($request->allowance) ? '0' : str_replace(',', '', $request->allowance );

        $arr_detail_salary = [
            'main' => [
                [
                    'name' => 'Base Salary',
                    'value' => intval($base_salary)
                ],
                [
                    'name' => 'Position and Meal Allowance',
                    'value' => intval($allowance)
                ],
            ],
        ];
        $detail_salary = json_encode($arr_detail_salary);

        $url ='/update-offering';
        $method = 'POST';
        $options = [
            'form_params' => [
              'employer_id' => $request->employer_id,
              'candidate_offering_id' => $request->candidate_offering_id,
              'candidate_id' => $request->candidate_id,
              'vacancy_id' => $request->vacancy_id,
              'city_id' => $request->city,
              'job_type' => $request->emp_type,
              'job_level_id' => $request->job_level,
              'join_date' => $request->join_date,
              'detail_salary' => $detail_salary,
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        //Condition check request input for approval level (s_level = sender level, r_level = receive level)
        if(isset($request->s_level) && $request->s_level != null){
            $level = $request->s_level;
        }else if(isset($request->r_level) && $request->r_level != null){
            $level = $request->r_level;
        }

        //If success hit endpoint action approval to change approval status
        if ($response->meta->code == 200) {

            //hit end point action offerinf letter
            $url ='/action-approval-offering';
            $method = 'POST';
            $options = [
                'form_params' => [
                    'employer_id' => $request->employer_id,
                    'candidate_offering_id' => $request->candidate_offering_id,
                    'approval_id' => $request->approval_id,
                    'approval_level' => $level,
                    'approval_status' => Helper::encrypt_url($request->approval_status)
                  ]
                ];

            $responseAdd = Guzzle::request($url, $method, $options);


            //check approval status (if status = 1 (approve) send email to next approval (at this time there are 2 approval level))
            if ($request->approval_status == 1 && $responseAdd->meta->code == 200) {
                $employer_id            = $request->employer_id;
                $vacancy_id             = $request->vacancy_id;
                $candidate_offering_id  = $request->candidate_offering_id;


                $approval_id            = Helper::encrypt_url($responseAdd->data[1]->approval_id);
                $r_approval_name        = $responseAdd->data[1]->approval_name;
                $r_approval_email       = $responseAdd->data[1]->approval_email;
                $r_approval_level       = Helper::encrypt_url($responseAdd->data[1]->approval_level);
                $approval_level         = Helper::decrypt_url($level);

                $candidate_id           = $request->candidate_id;
                $candidate_name         = $request->full_name;
                $candidate_email        = $request->email;
                // $candidate_email        = "putunovia546@gmail.com";

                //check if sender level = 1, send email approve offering letter to next approval / approval level 2
                if ($approval_level == 1) {
                    $url                    = config('app.base_url') .'/offering/letter/approval?ed='.$employer_id.'&vid='.$vacancy_id.'&cid='.$candidate_id.'&coid='.$candidate_offering_id.'&aid='.$approval_id.'&r_level='.$r_approval_level;
                    $data                   = [
                                                'r' => [
                                                    'name' => $r_approval_name,
                                                ],
                                                'url' => $url,
                                            ];
                    $email_content          = view('email.offering-letter', compact('data'))->render();

                    $url     = '/send-email';
                    $method  = 'POST';
                    $options = [
                        'form_params' => [
                            'name'    => config('app.sender'),
                            'email'   => $r_approval_email,
                            'subject' => 'Approval Offering Letter',
                            'content' => $email_content,
                        ]
                    ];

                    $response = Guzzle::request($url, $method, $options);

                }

                //check if sender level == 2, send email offering letter to candidate
                else if($approval_level == 2){
                    $url    = config('app.base_url') .'/offering/letter/sign?ed='.$employer_id.'&vid='.$vacancy_id.'&cid='.$candidate_id.'&coid='.$candidate_offering_id;
                    $data   = [
                            'r' => [
                                    'name' => $candidate_name,
                                ],
                            'url' => $url,
                                 ];
                    $email_content = view('email.offering-letter', compact('data'))->render();

                    $url     = '/send-email';
                    $method  = 'POST';
                    $options = [
                        'form_params' => [
                            'name'    => config('app.sender'),
                            'email'   => $candidate_email,
                            'subject' => 'Offering Letter',
                            'content' => $email_content,
                        ]
                    ];

                    $response = Guzzle::request($url, $method, $options);
                }
            }
        }
        return $response->meta;
    }

    // list approval
    public function listApproval(Request $request)
    {
        $url     = '/offering/list-approval-detail';
        $method  = 'POST';
        $options = [
            'form_params' => [
                'employer_id' => Helper::decrypt_url(config('app.employer_id')),
                'candidate_offering_id' => $request->candidate_offering_id
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response;
    }

    // return offering letter
    public function returnOfferingLetter(Request $request)
    {
        if($request->ajax()) {
            $employer_id            = $request->employer_id;
            $candidate_offering_id  = $request->candidate_offering_id;
            $description            = $request->description;
            $url                    = '/offering/reply';
            $method                 = 'POST';
            $options = [
                'multipart' => [
                    [
                        'name' => 'employer_id',
                        'contents' => $employer_id
                    ], [
                        'name' => 'candidate_offering_id',
                        'contents' => $candidate_offering_id
                    ], [
                        'name' => 'description',
                        'contents' => $description
                    ]
                ]
            ];

            $response = Guzzle::request($url, $method, $options);

            return $response;
        }
    }

    // P Interview - Candidate Scoring Form No Login(view)
    public function candidateScoringFormNoLogin(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Scoring Form';
            $page_description   = 'Candidate Scoring Form';
            $css                = config('layout.pages.candidate-scoring-form-no-login.css');
            $jshead             = config('layout.pages.candidate-scoring-form-no-login.js.head');
            $jsbody             = config('layout.pages.candidate-scoring-form-no-login.js.body');
            $content            = view('pages.process.interview.scoring.candidate-scoring-no-login')->render();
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
            return view('layout.single-view');
        }
    }

    // P Interview - Candidate Scoring Form No Login (submit)
    public function candidateScoringSubmitNoLogin(Request $request) {
        $url = '/guest/insert-scoring';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'employer_id',
                    'contents' => $request->eid
                ], [
                    'name' => 'section_id',
                    'contents' => $request->sid
                ], [
                    'name' => 'interview_id',
                    'contents' => $request->iid
                ], [
                    'name' => 'id_user',
                    'contents' => $request->uid
                ], [
                    'name' => 'total_score',
                    'contents' => '0'
                ], [
                    'name' => 'competency',
                    'contents' => '0'
                ], [
                    'name' => 'remarks',
                    'contents' => $request->remarks
                ], [
                    'name' => 'summary',
                    'contents' => $request->summary
                ]
            ]
        ];

        foreach ($request->param as $key => $value) {
            $remarks_item = '';
            // switch ($value['item_score']) {
            //     case 1:
            //         $remarks_item = 'Rendah';
            //         break;
            //     case 2:
            //         $remarks_item = 'Kurang';
            //         break;
            //     case 3:
            //         $remarks_item = 'Cukup';
            //         break;
            //     case 4:
            //         $remarks_item = 'Baik';
            //         break;
            //     case 5:
            //         $remarks_item = 'Baik Sekali';
            //         break;

            //     default:
            //         $remarks_item = '-';
            //         break;
            // }

            array_push($options['multipart'], [
                'name' => 'item_id[]',
                'contents' => $value['item_id']
            ]);
            // array_push($options['multipart'], [
            //     'name' => 'score[]',
            //     'contents' => $value['item_score']
            // ]);
            // array_push($options['multipart'], [
            //     'name' => 'status[]',
            //     'contents' => '0'
            // ]);
            array_push($options['multipart'], [
                'name' => 'remarks_item[]',
                'contents' => $value['remarks']
            ]);
        }
        // dd($options);

        $response = Guzzle::request($url, $method, $options);
        return $response;
    }
}
