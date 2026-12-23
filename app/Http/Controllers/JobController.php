<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Request\Guzzle;
use App\Helpers\Helper;
use Illuminate\Support\Facades\File;

class JobController extends Controller
{
    // VIEWS
    // Job J
    // Job Management
    public function jobManagement(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Management';
            $page_description   = 'Job Management';
            $css                = config('layout.pages.job-management.css');
            $jshead             = config('layout.pages.job-management.js.head');
            $jsbody             = config('layout.pages.job-management.js.body');
            $content            = view('pages.job.management.job-management')->render();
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

    // Job Posting Form
    public function jobPosting(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Posting';
            $page_description   = 'Job Posting';
            $css                = config('layout.pages.job-posting.css');
            $jshead             = config('layout.pages.job-posting.js.head');
            $jsbody             = config('layout.pages.job-posting.js.body');
            $content            = view('pages.job.posting.job-posting')->render();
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

    // Job Requisition Form
    public function jobRequisitionForm(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Requisition';
            $page_description   = 'Job Requisition';
            $css                = config('layout.pages.job-requisition-form.css');
            $jshead             = config('layout.pages.job-requisition-form.js.head');
            $jsbody             = config('layout.pages.job-requisition-form.js.body');
            $content            = view('pages.job.requisition.job-requisition-form')->render();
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

    // Job Requisition Evaluation Form
    public function jobRequisitionEvaluationForm(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Requisition';
            $page_description   = 'Job Requisition';
            $css                = config('layout.pages.job-requisition-evaluation-form.css');
            $jshead             = config('layout.pages.job-requisition-evaluation-form.js.head');
            $jsbody             = config('layout.pages.job-requisition-evaluation-form.js.body');
            $content            = view('pages.job.requisition.job-requisition-evaluation-form')->render();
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

    // Job Requisition List
    public function jobRequisitionList(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Requisition List';
            $page_description   = 'Job Requisition List';
            $css                = config('layout.pages.job-requisition-list.css');
            $jshead             = config('layout.pages.job-requisition-list.js.head');
            $jsbody             = config('layout.pages.job-requisition-list.js.body');
            $content            = view('pages.job.requisition.job-requisition-list')->render();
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

    // Job Requisition Approve
    public function jobReqFormApprove(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Requsition Approval';
            $page_description   = 'Job Requsition Approval';
            $css                = config('layout.pages.job-requisition-form-approve.css');
            $jshead             = config('layout.pages.job-requisition-form-approve.js.head');
            $jsbody             = config('layout.pages.job-requisition-form-approve.js.body');
            $content            = view('pages.job.requisition.job-requisition-form-approve')->render();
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

    // Job Requisition Approve (no login)
    public function jobReqFormApproveNoLogin(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = 'Job Requsition Approval';
            $page_description   = 'Job Requsition Approval';
            $css                = config('layout.pages.job-requisition-form-approve-no-login.css');
            $jshead             = config('layout.pages.job-requisition-form-approve-no-login.js.head');
            $jsbody             = config('layout.pages.job-requisition-form-approve-no-login.js.body');
            $content            = view('pages.job.requisition.job-requisition-form-approve-no-login')->render();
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

    // Job Requisition Details
    public function jobRequisitionDetail(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Requisition Details';
            $page_description   = 'Job Requisition Details';
            $css                = config('layout.pages.job-requisition-detail.css');
            $jshead             = config('layout.pages.job-requisition-detail.js.head');
            $jsbody             = config('layout.pages.job-requisition-detail.js.body');
            $content            = view('pages.job.requisition.job-requisition-detail')->render();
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

    // TRANSACTIONS
    // Job Posting
    public function posting(Request $request)
    {
        if ($request->ajax()) {
            foreach ($request->branch_id as $key => $branch_id) {
                // Gender
                $gender = $request->gender;
                if ($gender == '') {
                    $gender = 'All';
                }

                // Major
                $major_code = implode(",", $request->major_code);

                // Recruitment Flow
                $recruitment_process = implode(",", $request->recruitment_process);

                // Salary
                $hide_range_salary = ($request->hide_range_salary == 'on') ? 1 : 0;
                $max_salary = intval(str_replace(",", "", $request->max_salary ? $request->max_salary : 0));
                $min_salary = intval(str_replace(",", "", $request->min_salary ? $request->min_salary : 0));

                // Candidate must meet criteria checkboxes
                $vacancy_filter = $request->vacancy_filter ? implode(',', $request->vacancy_filter) : NULL;

                $url = '/job/posting-job';
                $method = 'POST';
                $options = [
                    'multipart' => [
                        // Tab 1
                        [
                            'name' => 'mika_type_id',
                            'contents' => $request->mika_type_id
                        ], [
                            'name' => 'product_id',
                            'contents' => $request->product_id
                        ], [
                            'name' => 'branch_id',
                            'contents' => $branch_id
                        ], [
                            'name' => 'directorate_id',
                            'contents' => $request->directorate_id
                        ], [
                            'name' => 'department_id',
                            'contents' => $request->department_id
                        ], [
                            'name' => 'division_id',
                            'contents' => $request->division_id
                        ], [
                            'name' => 'section_id',
                            'contents' => $request->section_id
                        ], [
                            'name' => 'position',
                            'contents' => $request->position
                        ], [
                            'name' => 'vacancy_name',
                            'contents' => $request->vacancy_name
                        ], [
                            'name' => 'job_func_id',
                            'contents' => $request->job_func_id
                        ], [
                            'name' => 'job_type_id',
                            'contents' => $request->job_type_id
                        ], [
                            'name' => 'job_kind_id',
                            'contents' => $request->job_kind_id
                        ], [
                            'name' => 'placement_date',
                            'contents' => date('Y-m-d', strtotime(str_replace('/', '-', $request->placement_date)))
                        ], [
                            'name' => 'duration',
                            'contents' => $request->duration
                        ], [
                            'name' => 'total_vacan',
                            'contents' => $request->total_vacan
                        ], [
                            'name' => 'min_salary',
                            'contents' => $min_salary
                        ], [
                            'name' => 'max_salary',
                            'contents' => $max_salary
                        ], [
                            'name' => 'hide_range_salary',
                            'contents' => $hide_range_salary
                        ], [
                            'name' => 'flow_id',
                            'contents' => $recruitment_process
                        ], [
                            'name' => 'reason_request',
                            'contents' => $request->reason_request
                        ], [
                            'name' => 'replacement_reason',
                            'contents' => $request->replacement_reason
                        ],

                        // Tab 2
                        [
                            'name' => 'gender',
                            'contents' => $gender
                        ], [
                            'name' => 'min_age',
                            'contents' => $request->min_age
                        ], [
                            'name' => 'max_age',
                            'contents' => $request->max_age
                        ], [
                            'name' => 'major_code',
                            'contents' => $major_code
                        ], [
                            'name' => 'educ_code',
                            'contents' => $request->educ_code
                        ], [
                            'name' => 'min_exp',
                            'contents' => $request->min_exp
                        ], [
                            'name' => 'gpa',
                            'contents' => $request->gpa
                        ], [
                            'name' => 'is_blind',
                            'contents' => $request->is_blind
                        ], [
                            'name' => 'is_str_active',
                            'contents' => $request->is_str_active
                        ], [
                            'name' => 'is_brevet',
                            'contents' => $request->is_brevet
                        ], [
                            'name' => 'is_btcls',
                            'contents' => $request->is_btcls
                        ], [
                            'name' => 'is_ppgdon',
                            'contents' => $request->is_ppgdon
                        ], [
                            'name' => 'is_iso',
                            'contents' => $request->is_iso
                        ], [
                            'name' => 'is_cert',
                            'contents' => $request->is_cert
                        ], [
                            'name' => 'responsibility',
                            'contents' => $request->responsibility
                        ], [
                            'name' => 'other',
                            'contents' => $request->other
                        ], [
                            'name' => 'vacancy_filter',
                            'contents' => $vacancy_filter
                        ], [
                            'name' => 'flag',
                            'contents' => $request->flag
                        ]
                    ]
                ];

                $response = Guzzle::requestMika($url, $method, $options);
            }

            return $response;
        }
    }

    // Job Requisition - Send Requisition to User
    public function sendRequisition(Request $request)
    {
        if ($request->ajax()) {
            $email = explode(",", $request->email_user);
            $id_user = $email[0];
            $email_user = $email[1];
            $user = $email[2];
            $position = $email[3];
            // $approval_name = session()->get('employer_name');
            // $approval_email = session()->get('employer_email');
            // $approval_position = session()->get('employer_position');

            // who fill form user requisition
            $url = '/job/add-user-req';
            $method = 'POST';
            $options = [
                'form_params' => [
                    'id_user' =>  $id_user,
                    'department_id' => $request->department_id,
                    'name' => $user,
                    'email' => $email_user,
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            if ($response->meta->code == 200) {
                $data = [
                    'r' => [
                        'name' => $user,
                        'position' => $position,
                    ],
                    's' => [
                        'employer_name' => session()->get('employer_name'),
                    ],
                    'url' => config('app.base_url') . '/job/requisition/user?rid=' . Helper::encrypt_url($response->data->req_id) . '&ep=' . config('app.employer_id'),
                ];

                $email_data = [
                    'data' => $data,
                    'layout' => 'job-requisition-user',
                    'email' => $email_user,
                    'subject' => 'Job Requisition Request',
                ];

                Helper::sendEmail($email_data);
            }
            return $response->meta;
        }
    }

    // Job Requisition - Submit
    public function jobRequisitionSubmit(Request $request)
    {
        if ($request->ajax()) {
            // Gender
            $gender = $request->gender;
            if ($gender == '') {
                $gender = 'All';
            }

            // Salary
            $hide_range_salary = ($request->hide_range_salary == 'on') ? 1 : 0;
            $max_salary = intval(str_replace(",", "", $request->max_salary ? $request->max_salary : 0));
            $min_salary = intval(str_replace(",", "", $request->min_salary ? $request->min_salary : 0));

            // Candidate must meet criteria checkboxes
            $vacancy_filter = $request->vacancy_filter ? implode(',', $request->vacancy_filter) : NULL;

            $url = '/job/posting-job-req';
            $method = 'POST';
            $options = [
                'multipart' => [
                    // Tab 1
                    [
                        'name' => 'department_id',
                        'contents' => $request->department_id
                    ], [
                        'name' => 'sub_department_id',
                        'contents' => $request->sub_department_id
                    ], [
                        'name' => 'vacancy_name',
                        'contents' => $request->vacancy_name
                    ], [
                        'name' => 'job_level_id',
                        'contents' => $request->job_level_id
                    ], [
                        'name' => 'job_type_id',
                        'contents' => $request->job_type_id
                    ], [
                        'name' => 'city_id',
                        'contents' => $request->city_id
                    ], [
                        'name' => 'location',
                        'contents' => $request->location
                    ], [
                        'name' => 'total_vacan',
                        'contents' => $request->total_vacan
                    ], [
                        'name' => 'reason_request',
                        'contents' => $request->reason_request
                    ], [
                        'name' => 'replacement_name',
                        'contents' => $request->replacement_name
                    ], [
                        'name' => 'placement_date',
                        'contents' => date('Y-m-d', strtotime(str_replace('/', '-', $request->placement_date)))
                    ], [
                        'name' => 'total_subordinate',
                        'contents' => $request->total_subordinate
                    ], [
                        'name' => 'min_salary',
                        'contents' => $min_salary
                    ], [
                        'name' => 'max_salary',
                        'contents' => $max_salary
                    ], [
                        'name' => 'hide_range_salary',
                        'contents' => $hide_range_salary
                    ], [
                        'name' => 'file',
                        'contents' => json_encode($request->filename)
                    ],
                    // Tab 2
                    [
                        'name' => 'gender',
                        'contents' => $gender
                    ], [
                        'name' => 'min_age',
                        'contents' => $request->min_age
                    ], [
                        'name' => 'max_age',
                        'contents' => $request->max_age
                    ], [
                        'name' => 'educ_id',
                        'contents' => $request->educ_id
                    ], [
                        'name' => 'major_id',
                        'contents' => $request->major_id
                    ], [
                        'name' => 'min_exp',
                        'contents' => $request->min_exp
                    ], [
                        'name' => 'responsibility',
                        'contents' => $request->responsibility
                    ], [
                        'name' => 'other',
                        'contents' => $request->other
                    ], [
                        'name' => 'vacancy_filter',
                        'contents' => $vacancy_filter
                    ], [
                        'name' => 'flag',
                        'contents' => $request->flag
                    ], [
                        'name' => 'requisition_type',
                        'contents' => $request->requisition_type
                    ], [
                        'name' => 'assign_to',
                        'contents' => $request->assign_to
                    ]
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            if ($response->meta->code == 200) {
                if ($request->requisition_type == 'fpi') {
                    $url          = '/job/assign-to-fptk';
                    $method       = 'POST';
                    $options      = [
                        'multipart' => [
                            [
                                'name'     => 'vacancy_id',
                                'contents' => $response->data->vacancy_id
                            ],
                            [
                                'name'     => 'candidate_id',
                                'contents' => $request->candidate_id
                            ],
                            [
                                'name'     => 'source_id',
                                'contents' => 2
                            ],
                        ]
                    ];

                    Guzzle::requestMika($url, $method, $options);
                }

                $url = '/job/add-approval-req';
                $method = 'POST';
                $options = [
                    'form_params' => [
                        'vacancy_id' => $response->data->vacancy_id,
                        'flag' => '1',
                    ]
                ];

                foreach ($request->approval_repeater as $key => $value) {
                    $options["form_params"]['id_user[' . $key . ']'] = $value['approval_id'];
                }

                $response = Guzzle::request($url, $method, $options);

                if ($response->meta->code == 200) {
                    $vacancy_id = $response->data->vacancy_id;
                    $approval_id = $response->data->approval_id;
                    $approval_name = $response->data->approval_name;
                    $approval_level = $response->data->approval_level;
                    $approval_email = $response->data->approval_email;

                    $data = [
                        'r' => [
                            'name' =>  $approval_name,
                        ],
                        's' => [
                            'employer_name' => session()->get('employer_name'),
                        ],
                        'vacancy_name' => $request->vacancy_name,
                        'url' => config('app.base_url') . '/guest/job-requisition/approval?vid=' . $vacancy_id .
                            '&ep=' . config('app.employer_id') .
                            '&ai=' . $approval_id .
                            '&level=' . $approval_level
                    ];

                    $email_data = [
                        'data' => $data,
                        'layout' => 'job-requisition-hod',
                        // 'email' => Helper::decrypt_url($approval_email),
                        // 'email' => 'wachid.dev@gmail.com',
                        'email' => $approval_email,
                        'subject' => 'Job Requisition Approval',
                    ];

                    Helper::sendEmail($email_data);
                }
            }
        }

        return $response;
    }

    // Job Requisition Evaluation - Submit
    public function jobRequisitionEvaluationSubmit(Request $request)
    {
        if ($request->ajax()) {
            $url = '/job/submit-evaluation';
            $method = 'POST';
            $options = [
                'form_params' => [
                    'vacancy_id' => $request->vacancy_id,
                    'branch_id' => $request->branch_id,
                    'fptk' => $request->fptk,
                    'fptk_summary' => $request->fptk_summary,
                    'sourcing' => $request->sourcing,
                    'sourcing_summary' => $request->sourcing_summary,
                    'test_bidang' => $request->test_bidang,
                    'test_bidang_summary' => $request->test_bidang_summary,
                    'psikotest' => $request->psikotest,
                    'psikotest_summary' => $request->psikotest_summary,
                    'interview' => $request->interview,
                    'interview_summary' => $request->interview_summary,
                    'nego_gaji' => $request->nego_gaji,
                    'nego_gaji_summary' => $request->nego_gaji_summary,
                    'mcu' => $request->mcu,
                    'mcu_summary' => $request->mcu_summary
                ]
            ];

            $response = Guzzle::requestMika($url, $method, $options);

            return $response;
        }
    }

    // Job Requisition - Approval
    public function jobReqSubmitApprove(Request $request)
    {
        if ($request->ajax()) {
            $url = '/action-user-approval';
            $method = 'POST';
            $options = [
                'form_params' => [
                    'vacancy_id'      => Helper::encrypt_url($request->vacancy_id),
                    'employer_id'     => config('app.employer_id'),
                    'approval_id'     => Helper::encrypt_url($request->approval_id),
                    'approval_level'  => Helper::encrypt_url($request->approval_level),
                    'approval_status' => Helper::encrypt_url($request->approval_status),
                    'approval_reason' => $request->approval_reason,
                ]
            ];
            if ($request->id_user == 0) {
                $options["form_params"]["id_user"] = session()->get('id_user');
            }
            $response = Guzzle::request($url, $method, $options);

            if ($response->meta->code == 200 && $request->approval_status == 1 && $response->data) {
                if ($response->data->approval_email) {
                    $data = [
                        'r' => [
                            'name' =>  $response->data->approval_name,
                        ],
                        's' => [
                            'employer_name' => session()->get('employer_name'),
                        ],
                        'vacancy_name' => $response->data->vacancy_name,
                        'url' => config('app.base_url') . '/guest/job-requisition/approval/?vid=' . $response->data->vacancy_id .
                            '&ep=' . $response->data->employer_id .
                            '&ai=' . $response->data->approval_id .
                            '&level=' . $response->data->approval_level
                    ];

                    $email_data = [
                        'data' => $data,
                        'layout' => 'job-requisition-hod',
                        'email' => $response->data->approval_email,
                        // 'email' => 'wachid.dev@gmail.com',
                        'subject' => 'FPK Approval',
                    ];

                    Helper::sendEmail($email_data);
                }
            }
        }

        return $response;
    }

    // Job Requisition - Approval (no login)
    public function jobReqSubmitApproveNoLogin(Request $request)
    {
        if ($request->ajax()) {
            $url = '/action-user-approval';
            $method = 'POST';
            $options = [
                'form_params' => [
                    'vacancy_id' => $request->vacancy_id,
                    'employer_id' => $request->employer_id,
                    'approval_id' => $request->approval_id,
                    'approval_level' => $request->approval_level,
                    'approval_status' => Helper::encrypt_url($request->approval_status),
                    'approval_reason' => $request->approval_reason
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            if ($response->meta->code == 200 && $request->approval_status == 1 && $response->data) {
                $data = [
                    'r' => [
                        'name' =>  $response->data->approval_name,
                    ],
                    's' => [
                        'employer_name' => session()->get('employer_name'),
                    ],
                    'vacancy_name' => $response->data->vacancy_name,
                    'url' => config('app.base_url') . '/guest/job-requisition/approval/?vid=' . $response->data->vacancy_id .
                        '&ep=' . $response->data->employer_id .
                        '&ai=' . $response->data->approval_id .
                        '&level=' . $response->data->approval_level
                ];

                $email_data = [
                    'data' => $data,
                    'layout' => 'job-requisition-hod',
                    'email' => $response->data->approval_email,
                    // 'email' => 'wachid.dev@gmail.com',
                    'subject' => 'FPK Approval',
                ];

                Helper::sendEmail($email_data);
            }
        }

        return $response;
    }

    // Job Deactivate
    public function deactivateVacancy(Request $request)
    {
        if ($request->ajax()) {
            $url = '/job/update-vacancy-flag';
            $method = 'POST';
            $options = [
                'form_params' => [
                    'vacancy_id' => $request->vacancy_id,
                    'flag' => '4'
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            return $response;
        }
    }

    // Job Activate
    public function activateVacancy(Request $request)
    {
        if ($request->ajax()) {
            $url = '/job/update-vacancy-flag';
            $method = 'POST';
            $options = [
                'form_params' => [
                    'vacancy_id' => $request->vacancy_id,
                    'flag' => '1'
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            return $response;
        }
    }

    public function ExtendExpiration(Request $request)
    {
        $url = '/job/update-vacancy-expired';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'vacancy_id',
                    'contents' => $request->vid
                ], [
                    'name' => 'end_date',
                    'contents' => $request->date
                ]
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // Job Update
    public function updateVacancy(Request $request)
    {
        if ($request->ajax()) {
            // Gender
            $gender = $request->gender;
            if ($gender == '') {
                $gender = 'All';
            }

            // Salary
            $hide_range_salary = ($request->hide_range_salary == 'on') ? 1 : 0;
            $max_salary = intval(str_replace(",", "", $request->max_salary ? $request->max_salary : 0));
            $min_salary = intval(str_replace(",", "", $request->min_salary ? $request->min_salary : 0));

            // Candidate must meet criteria checkboxes
            $vacancy_filter = $request->vacancy_filter ? implode(',', $request->vacancy_filter) : NULL;

            $url = '/job/update-posting-job';
            $method = 'POST';
            $options = [
                'multipart' => [
                    // Tab 1
                    [
                        'name' => 'vacancy_id',
                        'contents' => $request->vacancy_id
                    ], [
                        'name' => 'department_id',
                        'contents' => $request->department_id
                    ], [
                        'name' => 'vacancy_name',
                        'contents' => $request->vacancy_name
                    ], [
                        'name' => 'job_level_id',
                        'contents' => $request->job_level_id
                    ], [
                        'name' => 'job_type_id',
                        'contents' => $request->job_type_id
                    ], [
                        'name' => 'city_id',
                        'contents' => $request->city_id
                    ], [
                        'name' => 'location',
                        'contents' => $request->location
                    ], [
                        'name' => 'total_vacan',
                        'contents' => $request->total_vacan
                    ], [
                        'name' => 'reason_request',
                        'contents' => $request->reason_request
                    ], [
                        'name' => 'replacement_name',
                        'contents' => $request->replacement_name
                    ], [
                        'name' => 'placement_date',
                        'contents' => date('Y-m-d', strtotime(str_replace('/', '-', $request->placement_date)))
                    ], [
                        'name' => 'total_subordinate',
                        'contents' => $request->total_subordinate
                    ], [
                        'name' => 'min_salary',
                        'contents' => $min_salary
                    ], [
                        'name' => 'max_salary',
                        'contents' => $max_salary
                    ], [
                        'name' => 'hide_range_salary',
                        'contents' => $hide_range_salary
                    ],

                    // Tab 2
                    [
                        'name' => 'gender',
                        'contents' => $gender
                    ], [
                        'name' => 'min_age',
                        'contents' => $request->min_age
                    ], [
                        'name' => 'max_age',
                        'contents' => $request->max_age
                    ], [
                        'name' => 'educ_id',
                        'contents' => $request->educ_id
                    ], [
                        'name' => 'major_id',
                        'contents' => $request->major_id
                    ], [
                        'name' => 'min_exp',
                        'contents' => $request->min_exp
                    ], [
                        'name' => 'responsibility',
                        'contents' => $request->responsibility
                    ], [
                        'name' => 'other',
                        'contents' => $request->other
                    ], [
                        'name' => 'vacancy_filter',
                        'contents' => $vacancy_filter
                    ], [
                        'name' => 'flag',
                        'contents' => $request->flag
                    ]
                ]
            ];

            $response = Guzzle::request($url, $method, $options);
            if ($response->meta->code == 200) {
                if ($request->flag == 7) {
                    $url = '/job/revised-approval-req';
                    $method = 'POST';
                    $options = [
                        'form_params' => [
                            'vacancy_id' => $request->vacancy_id,
                        ]
                    ];

                    $response = Guzzle::request($url, $method, $options);
                    if ($response->meta->code == 200) {
                        $vacancy_id = $response->data->vacancy_id;
                        $approval_id = $response->data->approval_id;
                        $approval_name = $response->data->approval_name;
                        $approval_level = $response->data->approval_level;
                        $approval_email = $response->data->approval_email;
                        $data = [
                            'r' => [
                                'name' =>  $approval_name,
                            ],
                            's' => [
                                'employer_name' => session()->get('employer_name'),
                            ],
                            'vacancy_name' => $request->vacancy_name,
                            'url' => config('app.base_url') . '/guest/job-requisition/approval?vid=' . $vacancy_id .
                                '&ep=' . config('app.employer_id') .
                                '&ai=' . $approval_id .
                                '&level=' . $approval_level
                        ];

                        $email_data = [
                            'data' => $data,
                            'layout' => 'job-requisition-hod',
                            'email' => $approval_email,
                            // 'email' => Helper::decrypt_url($approval_email),
                            // 'email' => 'wachid.dev@gmail.com',
                            'subject' => 'Job Requisition Approval',
                        ];

                        Helper::sendEmail($email_data);
                    }
                }
            }

            return $response;
        }
    }

    // TODO: generate fptk
    // generate pdf trf
    public function generatePDFTRF(Request $request)
    {
        $url = '/job/detail-trf';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'vacancy_id',
                    'contents' => $request->vacancy_id
                ]
            ]
        ];
        $response = Guzzle::requestBinar($url, $method, $options);
        $data = $response->data;

        $path = public_path() . '/assets/trf/';
        $fileName = 'trf-' . time() . '.' . 'pdf';
        $mpdf = new \Mpdf\Mpdf([
            'mode'          => 'utf-8',
            'format'        => 'A4',
            'orientation'   => 'P',
            'margin_left'   => 10,
            'margin_right'  => 10,
            'margin_top'    => 10,
            'margin_bottom' => 30,
            'margin_header' => 20,
            'margin_footer' => 0,
        ]);

        $mpdf->WriteHTML(view('pages.components.global._pdf_trf', compact('data')));
        $mpdf->Output($path . $fileName);

        return response()->json([
            'status' => 'success',
            'url' =>  '/assets/trf/' . $fileName,
            'filename' => $fileName
        ]);
    }

    public function deletePDFTRF(Request $request)
    {
        $path = public_path() . '/assets/trf/';
        $file = File::delete($path . $request->filename);

        return $file;
    }

    // C Explore - Offer (submit)
    public function assignToFPTK(Request $request)
    {
        $url          = '/job/assign-to-fptk';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name'     => 'vacancy_id',
                    'contents' => $request->vid
                ],
                [
                    'name'     => 'candidate_id',
                    'contents' => $request->cid
                ],
                [
                    'name'     => 'source_id',
                    'contents' => $request->c_source
                ],
            ]
        ];

        if ($request->vacid) {
            $vacid = [
                'name' => 'vacancy_can_id',
                'contents' => $request->vacid
            ];
            array_push($options["multipart"], $vacid);
        }

        $response = Guzzle::requestMika($url, $method, $options);

        return $response->meta;
    }

    public function updateStatusReq(Request $request)
    {
        $url          = '/job/update-status-req';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name'     => 'approval_id',
                    'contents' => $request->approval_id
                ],
                [
                    'name'     => 'approval_status',
                    'contents' => $request->approval_status
                ],
            ]
        ];

        $response = Guzzle::requestMika($url, $method, $options);

        return $response->meta;
    }

    public function resendApproval(Request $request)
    {
        $vacancy_id     = Helper::encrypt_url($request->vacancy_id);
        $approval_id    = Helper::encrypt_url($request->approval_id);
        $approval_name  = Helper::encrypt_url($request->approval_name);
        $approval_level = Helper::encrypt_url($request->approval_level);
        $approval_email = Helper::encrypt_url($request->approval_email);

        $data = [
            'r' => [
                'name' =>  $request->approval_name,
            ],
            's' => [
                'employer_name' => session()->get('employer_name'),
            ],
            'vacancy_name' => $request->vacancy_name,
            'url' => config('app.base_url') . '/guest/job-requisition/approval?vid=' . $vacancy_id .
                '&ep=' . config('app.employer_id') .
                '&ai=' . $approval_id .
                '&level=' . $approval_level
        ];

        $email_data = [
            'data' => $data,
            'layout' => 'job-requisition-hod',
            'email' => $request->approval_email,
            // 'email' => 'wachid.dev@gmail.com',
            'subject' => 'Approval FPTK',
        ];

        $response = Helper::sendEmail($email_data);

        return $response->meta;
    }


    // Job Internship List
    public function jobInternship(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | FPI';
            $page_description   = 'Form Permintaan Internship';
            $css                = config('layout.pages.job-internship.css');
            $jshead             = config('layout.pages.job-internship.js.head');
            $jsbody             = config('layout.pages.job-internship.js.body');
            $content            = view('pages.job.internship.job-internship')->render();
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

    // Job Internship Form
    public function jobInternshipForm(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Internship';
            $page_description   = 'Job Internship';
            $css                = config('layout.pages.job-internship-form.css');
            $jshead             = config('layout.pages.job-internship-form.js.head');
            $jsbody             = config('layout.pages.job-internship-form.js.body');
            $content            = view('pages.job.internship.job-internship-form')->render();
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



    public function jobMaster(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Master';
            $page_description   = 'Job Master';
            $css                = config('layout.pages.job-master.css');
            $jshead             = config('layout.pages.job-master.js.head');
            $jsbody             = config('layout.pages.job-master.js.body');
            $content            = view('pages.job.master.job-master')->render();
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

    // Job Master Form
    public function jobMasterForm(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Master';
            $page_description   = 'Job Master';
            $css                = config('layout.pages.job-master-form.css');
            $jshead             = config('layout.pages.job-master-form.js.head');
            $jsbody             = config('layout.pages.job-master-form.js.body');
            $content            = view('pages.job.master.job-master-form')->render();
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

    // Job Master Edit
    public function jobMasterEdit(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Master';
            $page_description   = 'Job Master';
            $css                = config('layout.pages.job-master-edit.css');
            $jshead             = config('layout.pages.job-master-edit.js.head');
            $jsbody             = config('layout.pages.job-master-edit.js.body');
            $content            = view('pages.job.master.job-master-form')->render();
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

    // Job Master - Submit
    public function jobMasterSubmit(Request $request)
    {
        if ($request->ajax()) {
            // Gender
            $gender = $request->gender;
            if ($gender == '') {
                $gender = 'All';
            }

            // Salary
            $hide_range_salary = ($request->hide_range_salary == 'on') ? 1 : 0;
            $max_salary = intval(str_replace(",", "", $request->max_salary ? $request->max_salary : 0));
            $min_salary = intval(str_replace(",", "", $request->min_salary ? $request->min_salary : 0));

            // Candidate must meet criteria checkboxes
            $vacancy_filter = $request->vacancy_filter ? implode(',', $request->vacancy_filter) : NULL;

            $url = '/job/posting-job-master';
            $method = 'POST';
            $options = [
                'multipart' => [
                    // Tab 1
                    [
                        'name' => 'vacancy_name',
                        'contents' => $request->vacancy_name
                    ], [
                        'name' => 'department_id',
                        'contents' => $request->department_id
                    ], [
                        'name' => 'job_level_id',
                        'contents' => $request->job_level_id
                    ], [
                        'name' => 'job_type_id',
                        'contents' => $request->job_type_id
                    ], [
                        'name' => 'location',
                        'contents' => $request->location
                    ], [
                        'name' => 'city_id',
                        'contents' => $request->city_id
                    ],
                    // Tab 2
                    [
                        'name' => 'gender',
                        'contents' => $gender
                    ], [
                        'name' => 'min_age',
                        'contents' => $request->min_age
                    ], [
                        'name' => 'max_age',
                        'contents' => $request->max_age
                    ], [
                        'name' => 'educ_id',
                        'contents' => $request->educ_id
                    ], [
                        'name' => 'major_id',
                        'contents' => $request->major_id
                    ], [
                        'name' => 'min_exp',
                        'contents' => $request->min_exp
                    ], [
                        'name' => 'responsibility',
                        'contents' => $request->responsibility
                    ], [
                        'name' => 'other',
                        'contents' => $request->other
                    ], [
                        'name' => 'vacancy_filter',
                        'contents' => $vacancy_filter
                    ], [
                        'name' => 'flag',
                        'contents' => $request->flag
                    ]
                ]
            ];

            $response = Guzzle::request($url, $method, $options);
        }

        return $response;
    }

    // Job Master - Update
    public function jobMasterUpdate(Request $request)
    {
        if ($request->ajax()) {
            // Gender
            $gender = $request->gender;
            if ($gender == '') {
                $gender = 'All';
            }

            // Salary
            $hide_range_salary = ($request->hide_range_salary == 'on') ? 1 : 0;
            $max_salary = intval(str_replace(",", "", $request->max_salary ? $request->max_salary : 0));
            $min_salary = intval(str_replace(",", "", $request->min_salary ? $request->min_salary : 0));

            // Candidate must meet criteria checkboxes
            $vacancy_filter = $request->vacancy_filter ? implode(',', $request->vacancy_filter) : NULL;

            $url = '/job/update-job-master';
            $method = 'POST';
            $options = [
                'multipart' => [
                    // Tab 1
                    [
                        'name' => 'job_master_id',
                        'contents' => $request->job_master_id
                    ], [
                        'name' => 'vacancy_name',
                        'contents' => $request->vacancy_name
                    ], [
                        'name' => 'department_id',
                        'contents' => $request->department_id
                    ], [
                        'name' => 'job_level_id',
                        'contents' => $request->job_level_id
                    ], [
                        'name' => 'job_type_id',
                        'contents' => $request->job_type_id
                    ], [
                        'name' => 'location',
                        'contents' => $request->location
                    ], [
                        'name' => 'city_id',
                        'contents' => $request->city_id
                    ],
                    // Tab 2
                    [
                        'name' => 'gender',
                        'contents' => $gender
                    ], [
                        'name' => 'min_age',
                        'contents' => $request->min_age
                    ], [
                        'name' => 'max_age',
                        'contents' => $request->max_age
                    ], [
                        'name' => 'educ_id',
                        'contents' => $request->educ_id
                    ], [
                        'name' => 'major_id',
                        'contents' => $request->major_id
                    ], [
                        'name' => 'min_exp',
                        'contents' => $request->min_exp
                    ], [
                        'name' => 'responsibility',
                        'contents' => $request->responsibility
                    ], [
                        'name' => 'other',
                        'contents' => $request->other
                    ], [
                        'name' => 'vacancy_filter',
                        'contents' => $vacancy_filter
                    ],
                ]
            ];

            $response = Guzzle::request($url, $method, $options);
        }

        return $response;
    }

    public function jobMasterFlag(Request $request)
    {
        if ($request->ajax()) {
            $job_master_id = $request->job_master_id;
            $flag          = $request->flag;
            $url           = '/job/flag-job-master';
            $method        = 'POST';
            $options       = [
                'multipart' => [
                    [
                        'name' => 'job_master_id',
                        'contents' => $job_master_id
                    ],
                    [
                        'name' => 'flag',
                        'contents' => $flag
                    ],
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }
}
