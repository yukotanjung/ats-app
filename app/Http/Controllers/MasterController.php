<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Request\Guzzle;

class MasterController extends Controller
{
    public function department(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Department';
            $page_description   = 'Department';
            $css                = config('layout.pages.department.css');
            $jshead             = config('layout.pages.department.js.head');
            $jsbody             = config('layout.pages.department.js.body');
            $content            = view('pages.master.department')->render();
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

    // A - Add Department
    public function addDepartment(Request $request) {
        if($request->ajax()){
            $department_desc = $request->department_desc;
            $url             = '/tools/department/create-department';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'department_desc',
                        'contents' => $department_desc
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update Department
    public function updateDepartment(Request $request) {
        if($request->ajax()){
            $department_id   = $request->department_id;
            $department_desc = $request->department_desc;
            $url             = '/tools/department/update-department';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'department_id',
                        'contents' => $department_id
                    ],
                    [
                        'name' => 'department_desc',
                        'contents' => $department_desc
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Change Flag Department
    public function changeDepartment(Request $request) {
        if($request->ajax()){
            $department_id   = $request->department_id;
            $flag = $request->flag;
            $url             = '/tools/department/update-department-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'department_id',
                        'contents' => $department_id
                    ],
                    [
                        'name' => 'flag',
                        'contents' => $flag
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function level(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Level';
            $page_description   = 'Level';
            $css                = config('layout.pages.level.css');
            $jshead             = config('layout.pages.level.js.head');
            $jsbody             = config('layout.pages.level.js.body');
            $content            = view('pages.master.level')->render();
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

    // A - Add Level
    public function addLevel(Request $request) {
        if($request->ajax()){
            $job_level_desc = $request->job_level_desc;
            $url             = '/tools/level/create-level';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'job_level_desc',
                        'contents' => $job_level_desc
                    ],
                    [
                        'name' => 'sla_date',
                        'contents' => $request->sla_date
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Show Level
    public function detailLevel($id) {
        $url             = '/tools/level/show/'.$id;
        $method          = 'GET';
        $response = Guzzle::request($url, $method);

        return $response->data;
    }

    // A - Update Level
    public function updateLevel(Request $request) {
        if($request->ajax()){
            $job_level_id   = $request->job_level_id;
            $job_level_desc = $request->job_level_desc;
            $url             = '/tools/level/update-level';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'job_level_id',
                        'contents' => $job_level_id
                    ],
                    [
                        'name' => 'job_level_desc',
                        'contents' => $job_level_desc
                    ],
                    [
                        'name' => 'sla_date',
                        'contents' => $request->sla_date
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Change Flag Level
    public function changeLevel(Request $request) {
        if($request->ajax()){
            $job_level_id   = $request->job_level_id;
            $flag = $request->flag;
            $url             = '/tools/level/update-level-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'job_level_id',
                        'contents' => $job_level_id
                    ],
                    [
                        'name' => 'flag',
                        'contents' => $flag
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function status(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Status';
            $page_description   = 'Status';
            $css                = config('layout.pages.status.css');
            $jshead             = config('layout.pages.status.js.head');
            $jsbody             = config('layout.pages.status.js.body');
            $content            = view('pages.master.status')->render();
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

    // A - Add Status
    public function addStatus(Request $request) {
        if($request->ajax()){
            $job_type_desc = $request->job_type_desc;
            $url             = '/tools/status/create-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'job_type_desc',
                        'contents' => $job_type_desc
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update Status
    public function updateStatus(Request $request) {
        if($request->ajax()){
            $job_type_id   = $request->job_type_id;
            $job_type_desc = $request->job_type_desc;
            $url             = '/tools/status/update-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'job_type_id',
                        'contents' => $job_type_id
                    ],
                    [
                        'name' => 'job_type_desc',
                        'contents' => $job_type_desc
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Change Flag Status
    public function changeStatus(Request $request) {
        if($request->ajax()){
            $job_type_id   = $request->job_type_id;
            $flag = $request->flag;
            $url             = '/tools/status/update-status-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'job_type_id',
                        'contents' => $job_type_id
                    ],
                    [
                        'name' => 'flag',
                        'contents' => $flag
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function major(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Major';
            $page_description   = 'Major';
            $css                = config('layout.pages.major.css');
            $jshead             = config('layout.pages.major.js.head');
            $jsbody             = config('layout.pages.major.js.body');
            $content            = view('pages.master.major')->render();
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

    // A - Add Major
    public function addMajor(Request $request) {
        if($request->ajax()){
            $major_name = $request->major_name;
            $url             = '/tools/major/create-major';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'major_name',
                        'contents' => $major_name
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update Major
    public function updateMajor(Request $request) {
        if($request->ajax()){
            $major_id   = $request->major_id;
            $major_name = $request->major_name;
            $url             = '/tools/major/update-major';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'major_id',
                        'contents' => $major_id
                    ],
                    [
                        'name' => 'major_name',
                        'contents' => $major_name
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Change Flag Major
    public function changeMajor(Request $request) {
        if($request->ajax()){
            $major_id   = $request->major_id;
            $flag = $request->flag;
            $url             = '/tools/major/update-major-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'major_id',
                        'contents' => $major_id
                    ],
                    [
                        'name' => 'flag',
                        'contents' => $flag
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function hospital(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Hospital';
            $page_description   = 'Hospital';
            $css                = config('layout.pages.hospital.css');
            $jshead             = config('layout.pages.hospital.js.head');
            $jsbody             = config('layout.pages.hospital.js.body');
            $content            = view('pages.master.hospital')->render();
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

    // A - Add Hospital
    public function addHospital(Request $request) {
        if($request->ajax()){
            $name      = $request->name;
            $branch_id = $request->branch_id;
            $address   = $request->address;
            $url             = '/tools/hospital/create-hospital';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
                    [
                        'name' => 'branch_id',
                        'contents' => $branch_id
                    ],
                    [
                        'name' => 'address',
                        'contents' => $address
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update Hospital
    public function updateHospital(Request $request) {
        if($request->ajax()){
            $hospital_id = $request->hospital_id;
            $name        = $request->name;
            $branch_id   = $request->branch_id;
            $address     = $request->address;
            $url             = '/tools/hospital/update-hospital';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'hospital_id',
                        'contents' => $hospital_id
                    ],
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
                    [
                        'name' => 'branch_id',
                        'contents' => $branch_id
                    ],
                    [
                        'name' => 'address',
                        'contents' => $address
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Change Flag Hospital
    public function changeHospital(Request $request) {
        if($request->ajax()){
            $hospital_id   = $request->hospital_id;
            $flag = $request->flag;
            $url             = '/tools/hospital/update-hospital-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'hospital_id',
                        'contents' => $hospital_id
                    ],
                    [
                        'name' => 'flag',
                        'contents' => $flag
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function branch(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Branch';
            $page_description   = 'Branch';
            $css                = config('layout.pages.branch.css');
            $jshead             = config('layout.pages.branch.js.head');
            $jsbody             = config('layout.pages.branch.js.body');
            $content            = view('pages.master.branch')->render();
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

    // A - Add Branch
    public function addBranch(Request $request) {
        if($request->ajax()){
            $code = $request->code;
            $name = $request->name;
            $url             = '/tools/branch/create-branch';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'code',
                        'contents' => $code
                    ],
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update Branch
    public function updateBranch(Request $request) {
        if($request->ajax()){
            $branch_id   = $request->branch_id;
            $code = $request->code;
            $name = $request->name;
            $url             = '/tools/branch/update-branch';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'branch_id',
                        'contents' => $branch_id
                    ],
                    [
                        'name' => 'code',
                        'contents' => $code
                    ],
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Change Flag Branch
    public function changeBranch(Request $request) {
        if($request->ajax()){
            $branch_id   = $request->branch_id;
            $flag = $request->flag;
            $url             = '/tools/branch/update-branch-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'branch_id',
                        'contents' => $branch_id
                    ],
                    [
                        'name' => 'flag',
                        'contents' => $flag
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function city(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | City';
            $page_description   = 'City';
            $css                = config('layout.pages.city.css');
            $jshead             = config('layout.pages.city.js.head');
            $jsbody             = config('layout.pages.city.js.body');
            $content            = view('pages.master.city')->render();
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

    // A - Add City
    public function addCity(Request $request) {
        if($request->ajax()){
            $city_name = $request->city_name;
            $province_id = $request->province_id;
            $url             = '/tools/city/create-city';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'province_id',
                        'contents' => $province_id
                    ],
                    [
                        'name' => 'city_name',
                        'contents' => $city_name
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update City
    public function updateCity(Request $request) {
        if($request->ajax()){
            $city_id   = $request->city_id;
            $city_name = $request->city_name;
            $province_id = $request->province_id;
            $url             = '/tools/city/update-city';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'city_id',
                        'contents' => $city_id
                    ],
                    [
                        'name' => 'province_id',
                        'contents' => $province_id
                    ],
                    [
                        'name' => 'city_name',
                        'contents' => $city_name
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Change Flag City
    public function changeCity(Request $request) {
        if($request->ajax()){
            $city_id   = $request->city_id;
            $flag = $request->flag;
            $url             = '/tools/city/update-city-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'city_id',
                        'contents' => $city_id
                    ],
                    [
                        'name' => 'flag',
                        'contents' => $flag
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function holiday(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Holiday';
            $page_description   = 'City';
            $css                = config('layout.pages.holiday.css');
            $jshead             = config('layout.pages.holiday.js.head');
            $jsbody             = config('layout.pages.holiday.js.body');
            $content            = view('pages.master.holiday')->render();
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

    public function addHoliday(Request $request)
    {
        if($request->ajax()){

            $url             = '/tools/holiday/add-holiday';
            $method          = 'POST';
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

            return $response->meta;
        }
    }

    public function updateHoliday(Request $request)
    {
        if($request->ajax()){

            $url             = '/tools/holiday/update-holiday';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'id',
                        'contents' => $request->id
                    ],
                    [
                        'name' => 'holiday_date',
                        'contents' => $request->holiday_date
                    ],
                    [
                        'name' => 'description',
                        'contents' => $request->description
                    ],
            ]];

            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function deleteHoliday(Request $request)
    {
        if($request->ajax()){

            $url             = '/tools/holiday/delete-holiday';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'id',
                        'contents' => $request->id
                    ]
            ]];

            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function assessment(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Assessment';
            $page_description   = 'Assessment';
            $css                = config('layout.pages.assessment.css');
            $jshead             = config('layout.pages.assessment.js.head');
            $jsbody             = config('layout.pages.assessment.js.body');
            $content            = view('pages.master.assessment')->render();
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

    // A - Add Assessment
    public function addAssessment(Request $request) {
        if($request->ajax()){
            $assessment_name = $request->assessment_name;
            $province_id = $request->province_id;
            $url             = '/tools/assessment/create-assessment';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'province_id',
                        'contents' => $province_id
                    ],
                    [
                        'name' => 'assessment_name',
                        'contents' => $assessment_name
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update Assessment
    public function updateAssessment(Request $request) {
        if($request->ajax()){
            $assessment_id   = $request->assessment_id;
            $assessment_name = $request->assessment_name;
            $province_id = $request->province_id;
            $url             = '/tools/assessment/update-assessment';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'assessment_id',
                        'contents' => $assessment_id
                    ],
                    [
                        'name' => 'province_id',
                        'contents' => $province_id
                    ],
                    [
                        'name' => 'assessment_name',
                        'contents' => $assessment_name
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Change Flag Assessment
    public function changeAssessment(Request $request) {
        if($request->ajax()){
            $assessment_id   = $request->assessment_id;
            $flag = $request->flag;
            $url             = '/tools/assessment/update-assessment-status';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'assessment_id',
                        'contents' => $assessment_id
                    ],
                    [
                        'name' => 'flag',
                        'contents' => $flag
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }


    public function tableMaster(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Table Master';
            $page_description   = 'Table Master';
            $css                = config('layout.pages.table-master.css');
            $jshead             = config('layout.pages.table-master.js.head');
            $jsbody             = config('layout.pages.table-master.js.body');
            $content            = view('pages.master.table-master')->render();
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
}
