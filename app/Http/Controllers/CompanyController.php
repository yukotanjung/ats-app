<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Request\Guzzle;
use GuzzleHttp\Psr7\Utils;

class CompanyController extends Controller
{
    // About A
    public function about(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | About Company';
            $page_description   = 'About Company';
            $css                = config('layout.pages.about.css');
            $jshead             = config('layout.pages.about.js.head');
            $jsbody             = config('layout.pages.about.js.body');
            $content            = view('pages.about.company-profile')->render();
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

    // A - Update Company
    public function updateCompany(Request $request) {
        if($request->ajax()){
            $employer_logo = $request->employer_logo_name;
            $file_path     = public_path() . '/assets/company/';

            $url           = '/tools/account/update-company-profile';
            $method        = 'POST';
            $options       = [
                'multipart' => [
                    [
                        'name' => 'city_id',
                        'contents' => $request->city_id
                    ],
                    [
                        'name' => 'employer_address',
                        'contents' => $request->employer_address
                    ],
                    [
                        'name' => 'employee_email',
                        'contents' => $request->employee_email
                    ],
                    [
                        'name' => 'website',
                        'contents' => $request->website
                    ],
                    [
                        'name' => 'phone',
                        'contents' => $request->phone
                    ]
                ]
            ];

            if ($employer_logo) {
                $options['multipart'][] = [
                    'name' => 'employer_logo',
                    'contents' => Utils::tryFopen($file_path . $employer_logo, 'r'),
                    'filename' => $file_path . $employer_logo,
                ];
            }

            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update Profile
    public function updateProfile(Request $request) {
        if($request->ajax()){
            $employer_profile = $request->employer_profile;
            $url              = '/tools/account/update-company-profile';
            $method           = 'POST';
            $options          = [
                'multipart' => [
                    [
                        'name' => 'employer_profile',
                        'contents' => $employer_profile
                    ]

            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Add Location
    public function addLocation(Request $request) {
        if($request->ajax()){
            $address_name = $request->address_name;
            $address      = $request->address;
            $city_id      = $request->city_id;
            $url          = '/tools/location/create-employer-address';
            $method       = 'POST';
            $options      = [
                'multipart' => [
                    [
                        'name' => 'address_name',
                        'contents' => $address_name
                    ],
                    [
                        'name' => 'address',
                        'contents' => $address
                    ],
                    [
                        'name' => 'city_id',
                        'contents' => $city_id
                    ],

            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update Location
    public function updateLocation(Request $request) {
        if($request->ajax()){
            $address_name = $request->address_name;
            $address      = $request->address;
            $city_id      = $request->city_id;
            $address_id   = $request->address_id;
            $url          = '/tools/location/update-employer-address';
            $method       = 'POST';
            $options      = [
                'multipart' => [
                    [
                        'name' => 'address_name',
                        'contents' => $address_name
                    ],
                    [
                        'name' => 'address',
                        'contents' => $address
                    ],
                    [
                        'name' => 'city_id',
                        'contents' => $city_id
                    ],
                    [
                        'name' => 'address_id',
                        'contents' => $address_id
                    ],

            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Delete Location
    public function deleteLocation(Request $request) {
        if($request->ajax()){
            $address_id   = $request->address_id;
            $url          = '/tools/location/delete-employer-address';
            $method       = 'POST';
            $options      = [
                'multipart' => [
                    [
                        'name' => 'address_id',
                        'contents' => $address_id
                    ],

            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Add User
    public function addUser(Request $request) {
        if($request->ajax()){
            $department_id         = $request->department_id;
            $name                  = $request->name;
            $email_user            = $request->email_user;
            $mobile_phone          = $request->mobile_phone;
            $user_position         = $request->user_position;
            $password              = $request->password;
            $password_confirmation = $request->password_confirmation;
            $url                   = '/tools/user-list/add-new-user';
            $method                = 'POST';
            $options               = [
                'multipart' => [
                    [
                        'name' => 'department_id',
                        'contents' => $department_id
                    ],
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
                    [
                        'name' => 'email_user',
                        'contents' => $email_user
                    ],
                    [
                        'name' => 'mobile_phone',
                        'contents' => $mobile_phone
                    ],
                    [
                        'name' => 'user_position',
                        'contents' => $user_position
                    ],
                    [
                        'name' => 'password',
                        'contents' => $password
                    ],
                    [
                        'name' => 'password_confirmation',
                        'contents' => $password_confirmation
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update user
    public function updateUser(Request $request) {
        if($request->ajax()){
            $id_user               = $request->id_user;
            $department_id         = $request->department_id;
            $name                  = $request->name;
            $email_user            = $request->email_user;
            $mobile_phone          = $request->mobile_phone;
            $user_position         = $request->user_position;
            $password              = $request->password;
            $password_confirmation = $request->password_confirmation;
            $url                   = '/tools/user-list/update-user';
            $method                = 'POST';
            $options               = [
                'multipart' => [
                    [
                        'name' => 'id_user',
                        'contents' => $id_user
                    ],
                    // [
                    //     'name' => 'department_id',
                    //     'contents' => $department_id
                    // ],
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
                    [
                        'name' => 'email_user',
                        'contents' => $email_user
                    ],
                    [
                        'name' => 'mobile_phone',
                        'contents' => $mobile_phone
                    ],
                    // [
                    //     'name' => 'user_position',
                    //     'contents' => $user_position
                    // ],
                    // [
                    //     'name' => 'password',
                    //     'contents' => $password
                    // ],
                    // [
                    //     'name' => 'password_confirmation',
                    //     'contents' => $password_confirmation
                    // ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A- Change Flag User
    public function changeUser(Request $request) {
        if($request->ajax()){
            $id_user               = $request->id_user;
            $flag                  = $request->flag;
            $url                   = '/tools/user-list/change-flag-user';
            $method                = 'POST';
            $options               = [
                'multipart' => [
                    [
                        'name' => 'id_user',
                        'contents' => $id_user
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

    // A - Approve User
    public function approveUser(Request $request) {
        if($request->ajax()){
            $id_user               = $request->id_user;
            $approval_user         = $request->approval_user;
            $url                   = '/tools/user-list/approval-user';
            $method                = 'POST';
            $options               = [
                'multipart' => [
                    [
                        'name' => 'id_user',
                        'contents' => $id_user
                    ],
                    [
                        'name' => 'approval_user',
                        'contents' => $approval_user
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update User Access
    public function updateUserAccess(Request $request) {
        // dd($request->all());

        if($request->ajax()){
            $url                   = '/tools/user-list/insert-user-access';
            $method                = 'POST';
            $options               = [
                'form_params' => [
                    'user_type' => $request->user_type,
                    'id_user'   => $request->id_user
                ]
            ];

            // dd($request->user_access);

            $key = 0;
            foreach ($request->user_access as $value) {
                if (isset($value['menu_id']) && isset($value['submenu_id'])) {
                    $key += 1;

                    $options["form_params"] += array_merge($options["form_params"], [
                        'menu_id['. $key .']' => $value['menu_id']
                    ]);
                    $options["form_params"] += array_merge($options["form_params"], [
                        'submenu_id['. $key .']' => $value['submenu_id']
                    ]);
                }
            }

            // dd($options);

            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Add BOD
    public function addBod(Request $request) {
        if($request->ajax()){
            $name     = $request->name;
            $email    = $request->email;
            $position = $request->position;
            $photo = $request->bod_photo_name;

            $file_path = public_path() . '/assets/company/directors/';
            $url      = '/tools/account/create-bod-profile';
            $method   = 'POST';
            $options  = [
                'multipart' => [
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
                    [
                        'name' => 'email',
                        'contents' => $email
                    ],
                    [
                        'name' => 'position',
                        'contents' => $position
                    ],
            ]];
            if ($photo) {
                $options['multipart'][] = [
                    'name' => 'photo',
                    'contents' => Utils::tryFopen($file_path . $photo, 'r'),
                    'filename' => $file_path . $photo,
                ];
                unlink($file_path.$photo);
            }
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update BOD
    public function updateBod(Request $request) {
        if($request->ajax()){
            $banner_id = $request->banner_id;
            $name      = $request->name;
            $email     = $request->email;
            $position  = $request->position;
            $photo     = $request->bod_photo_name;

            $file_path = public_path() . '/assets/company/directors/';
            $url       = '/tools/account/update-employer-bod';
            $method    = 'POST';
            $options   = [
                'multipart' => [
                    [
                        'name' => 'banner_id',
                        'contents' => $banner_id
                    ],
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
                    [
                        'name' => 'email',
                        'contents' => $email
                    ],
                    [
                        'name' => 'position',
                        'contents' => $position
                    ],
            ]];
            if ($photo) {
                $options['multipart'][] = [
                    'name' => 'photo',
                    'contents' => Utils::tryFopen($file_path . $photo, 'r'),
                    'filename' => $file_path . $photo,
                ];
                unlink($file_path.$photo);
            }
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Delete BOD
    public function deleteBod(Request $request) {
        if($request->ajax()){
            $banner_id = $request->banner_id;
            $url       = '/tools/account/delete-bod';
            $method    = 'POST';
            $options   = [
                'multipart' => [
                    [
                        'name' => 'banner_id',
                        'contents' => $banner_id
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A- Add Comment
    public function addComment(Request $request) {
        if($request->ajax()){
            $name     = $request->name;
            $comment  = $request->comment;
            $position = $request->position;
            $photo    = $request->comment_photo_name;

            $file_path = public_path() . '/assets/company/comments/';
            $url      = '/tools/account/create-comment';
            $method   = 'POST';
            $options  = [
                'multipart' => [
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
                    [
                        'name' => 'comment',
                        'contents' => $comment
                    ],
                    [
                        'name' => 'position',
                        'contents' => $position
                    ],
            ]];
            if ($photo) {
                $options['multipart'][] = [
                    'name' => 'photo',
                    'contents' => Utils::tryFopen($file_path . $photo, 'r'),
                    'filename' => $file_path . $photo,
                ];
                unlink($file_path.$photo);
            }
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Update Comment
    public function updateComment(Request $request) {
        if($request->ajax()){
            $banner_id = $request->banner_id;
            $name      = $request->name;
            $comment   = $request->comment;
            $position  = $request->position;
            $photo     = $request->comment_photo_name;

            $file_path = public_path() . '/assets/company/comments/';
            $url       = '/tools/account/update-employer-comment';
            $method    = 'POST';
            $options   = [
                'multipart' => [
                    [
                        'name' => 'banner_id',
                        'contents' => $banner_id
                    ],
                    [
                        'name' => 'name',
                        'contents' => $name
                    ],
                    [
                        'name' => 'comment',
                        'contents' => $comment
                    ],
                    [
                        'name' => 'position',
                        'contents' => $position
                    ],
            ]];
            if ($photo) {
                $options['multipart'][] = [
                    'name' => 'photo',
                    'contents' => Utils::tryFopen($file_path . $photo, 'r'),
                    'filename' => $file_path . $photo,
                ];
                unlink($file_path.$photo);
            }
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Delete Comment
    public function deleteComment(Request $request) {
        if($request->ajax()){
            $banner_id = $request->banner_id;
            $url       = '/tools/account/delete-comment';
            $method    = 'POST';
            $options   = [
                'multipart' => [
                    [
                        'name' => 'banner_id',
                        'contents' => $banner_id
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // A - Add Department
    public function addDepartment(Request $request) {
        if($request->ajax()){
            $department_desc = $request->department_desc;
            $icon            = $request->icon;
            $head_name       = $request->head_name;
            $head_email      = $request->head_email;
            $url             = '/tools/department/create-department';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'department_desc',
                        'contents' => $department_desc
                    ],
                    [
                        'name' => 'icon',
                        'contents' => $icon
                    ],
                    [
                        'name' => 'head_name',
                        'contents' => $head_name
                    ],
                    [
                        'name' => 'head_email',
                        'contents' => $head_email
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
            $icon            = $request->icon;
            $head_name       = $request->head_name;
            $head_email      = $request->head_email;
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
                    [
                        'name' => 'icon',
                        'contents' => $icon
                    ],
                    [
                        'name' => 'head_name',
                        'contents' => $head_name
                    ],
                    [
                        'name' => 'head_email',
                        'contents' => $head_email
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
            $url             = '/tools/department/update-flag-status';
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

    // A - Upload Photo BOD
    public function uploadPhotoLocalBod(Request $request) {
        if($request->hasFile('file')) {
            $file            = $request->file('file');
            // Upload path
            $destinationPath = public_path() . '/uploads/employer/director/';
            $extension       = $file->getClientOriginalExtension();
            $validextensions = array("jpeg","jpg","png");

            // Check extension
            if(in_array(strtolower($extension), $validextensions)){
                $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . time() .'.' . $extension;
                $file->move($destinationPath, $fileName);
            }

            // dd($fileName);
        }

        return $fileName;
    }

    // A - Upload Photo Comment
    public function uploadPhotoLocalComment(Request $request) {
        if($request->hasFile('file')) {
            $file            = $request->file('file');
            // Upload path
            $destinationPath = public_path() . '/uploads/employer/comment/';
            $extension       = $file->getClientOriginalExtension();
            $validextensions = array("jpeg","jpg","png");

            // Check extension
            if(in_array(strtolower($extension), $validextensions)){
                $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . time() .'.' . $extension;
                $file->move($destinationPath, $fileName);
            }

            // dd($fileName);
        }

        return $fileName;
    }

    // A - Add Whatsapp Template
    public function addWhatsappTemplate(Request $request) {
        if($request->ajax()){
            $title           = $request->title;
            $message         = $request->message;
            $url             = '/tools/whatsapp-template/create-whatsapp-template';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'title',
                        'contents' => $title
                    ],
                    [
                        'name' => 'message',
                        'contents' => $message
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function updateWhatsappTemplate(Request $request) {
        if($request->ajax()){
            $title           = $request->title;
            $message         = $request->message;
            $whatsapp_id     = $request->whatsapp_id;
            $url             = '/tools/whatsapp-template/update-whatsapp-template';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'title',
                        'contents' => $title
                    ],
                    [
                        'name' => 'message',
                        'contents' => $message
                    ],
                    [
                        'name' => 'whatsapp_id',
                        'contents' => $whatsapp_id
                    ]
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function deleteWhatsappTemplate(Request $request) {
        if($request->ajax()){
            $whatsapp_id     = $request->whatsapp_id;
            $flag            = 0;
            $url             = '/tools/whatsapp-template/update-flag-whatsapp-template';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'whatsapp_id',
                        'contents' => $whatsapp_id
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

    public function generateLink(Request $request) {
        if($request->ajax()){
            $judul           = $request->judul;
            $url             = '/tools/add-event';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'judul',
                        'contents' => $judul
                    ],
            ]];
            $response = Guzzle::requestMika($url, $method, $options);

            return $response->meta;
        }
    }

    public function addMasterRemunerationsMain(Request $request) {
        if($request->ajax()){
            $id_parent_remuneration     = $request->id_parent_remuneration;
            $value                      = $request->value;
            $job_level_id               = $request->job_level_id;
            $department_id              = $request->department_id;
            $url                        = '/offering/create-main-remuneration';
            $method                     = 'POST';
            $options                    = [
                'multipart' => [
                    [
                        'name' => 'id_parent_remuneration',
                        'contents' => $id_parent_remuneration
                    ],
                    [
                        'name' => 'value',
                        'contents' => $value
                    ],
                    [
                        'name' => 'job_level_id',
                        'contents' => $job_level_id
                    ],
                    [
                        'name' => 'department_id',
                        'contents' => $department_id
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function addMasterRemunerationsAdditional(Request $request) {
        if($request->ajax()){
            $other_name                 = $request->other_name;
            $value                      = $request->value;
            $job_level_id               = $request->job_level_id;
            $department_id              = $request->department_id;
            $url                        = '/offering/create-additional-remuneration';
            $method                     = 'POST';
            $options                    = [
                'multipart' => [
                    [
                        'name' => 'other_name',
                        'contents' => $other_name
                    ],
                    [
                        'name' => 'value',
                        'contents' => $value
                    ],
                    [
                        'name' => 'job_level_id',
                        'contents' => $job_level_id
                    ],
                    [
                        'name' => 'department_id',
                        'contents' => $department_id
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);
            return $response->meta;
        }
    }

    public function deleteMasterRemuneration(Request $request) {
        if($request->ajax()){
            $id_child_remuneration      = $request->id_child_remuneration;
            $url                        = '/offering/delete-child-remuneration';
            $method                     = 'POST';
            $options                    = [
                'multipart' => [
                    [
                        'name' => 'id_child_remuneration',
                        'contents' => $id_child_remuneration
                    ]
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function updateMasterRemuneration(Request $request) {
        if($request->ajax()){
            $id_child_remuneration      = $request->id_child_remuneration;
            $id_parent_remuneration     = $request->id_parent_remuneration;
            $value                      = $request->value;
            $job_level_id               = $request->job_level_id;
            $department_id              = $request->department_id;
            $type                       = $request->type;
            $other_name                 = $request->other_name;
            $url                        = '/offering/update-child-remuneration';
            $method                     = 'POST';
            $options                    = [
                'multipart' => [
                    [
                        'name' => 'id_child_remuneration',
                        'contents' => $id_child_remuneration
                    ],
                    [
                        'name' => 'id_parent_remuneration',
                        'contents' => $id_parent_remuneration
                    ],
                    [
                        'name' => 'value',
                        'contents' => $value
                    ],
                    [
                        'name' => 'job_level_id',
                        'contents' => $job_level_id
                    ],
                    [
                        'name' => 'department_id',
                        'contents' => $department_id
                    ],
                    [
                        'name' => 'type',
                        'contents' => $type
                    ],
                    [
                        'name' => 'other_name',
                        'contents' => $other_name
                    ],

            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function updateCareersideContent(Request $request) {
        if($request->ajax()){
            $file_path                  = public_path() . '/assets/company/carousel/';
            $content_id                 = $request->content_id;
            $type_id                    = $request->type_id;
            $title_eng                  = $request->title_eng;
            $title_indo                 = $request->title_indo;
            $desc_eng                   = $request->desc_eng;
            $desc_indo                  = $request->desc_indo;
            $photo_name                 = $request->carousel_photo_name;
            $url_video                  = $request->url;
            $url                        = '/content/update-content';
            $method                     = 'POST';
            $options                    = [
                'multipart' => [
                    [
                        'name' => 'content_id',
                        'contents' => $content_id
                    ],
                    [
                        'name' => 'type_id',
                        'contents' => $type_id
                    ],
                    [
                        'name' => 'title_eng',
                        'contents' => $title_eng
                    ],
                    [
                        'name' => 'title_indo',
                        'contents' => $title_indo
                    ],
                    [
                        'name' => 'desc_eng',
                        'contents' => $desc_eng
                    ],
                    [
                        'name' => 'desc_indo',
                        'contents' => $desc_indo
                    ],
                    [
                        'name' => 'url',
                        'contents' => $url_video
                    ],
            ]];
            if ($photo_name) {
                $options['multipart'][] = [
                    'name' => 'file',
                    'contents' => Utils::tryFopen($file_path . $photo_name, 'r'),
                    'filename' => $file_path . $photo_name,
                ];
                unlink($file_path.$photo_name);
            };
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function addCarousel(Request $request) {
        if($request->ajax()){
            $file_path                  = public_path() . '/assets/company/carousel/';
            $type_id                    = 3;
            $title_eng                  = $request->title_eng;
            $title_indo                 = $request->title_indo;
            $desc_eng                   = $request->desc_eng;
            $desc_indo                  = $request->desc_indo;
            $photo_name                 = $request->carousel_photo_name;
            $url                        = '/content/create-content';
            $method                     = 'POST';
            $options                    = [
                'multipart' => [
                    [
                        'name' => 'type_id',
                        'contents' => $type_id
                    ],
                    [
                        'name' => 'title_eng',
                        'contents' => $title_eng
                    ],
                    [
                        'name' => 'title_indo',
                        'contents' => $title_indo
                    ],
                    [
                        'name' => 'desc_eng',
                        'contents' => $desc_eng
                    ],
                    [
                        'name' => 'desc_indo',
                        'contents' => $desc_indo
                    ],
            ]];
            if ($photo_name) {
                $options['multipart'][] = [
                    'name' => 'file',
                    'contents' => Utils::tryFopen($file_path . $photo_name, 'r'),
                    'filename' => $file_path . $photo_name,
                ];
                unlink($file_path.$photo_name);
            }
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function deleteCarousel(Request $request) {
        if($request->ajax()){
            $content_id                 = $request->content_id;
            $url                        = '/content/delete-content';
            $method                     = 'POST';
            $options                    = [
                'multipart' => [
                    [
                        'name' => 'content_id',
                        'contents' => $content_id
                    ],
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function addCandidateScoring(Request $request) {
        if($request->ajax()){
            $section_id                 = 26;
            $max_point                  = 5;
            $item_name                  = $request->item_name;
            $url                        = '/score/insert-item';
            $method                     = 'POST';
            $options                    = [
                'multipart' => [
                    [
                        'name' => 'section_id',
                        'contents' => $section_id
                    ],
                    [
                        'name' => 'item_name',
                        'contents' => $item_name
                    ],
                    [
                        'name' => 'max_point',
                        'contents' => $max_point
                    ]
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    public function updateCandidateScoring(Request $request) {
        if($request->ajax()){
            $item_id                    = $request->item_id;
            $item_name                  = $request->item_name;
            $url                        = '/score/update-item';
            $method                     = 'POST';
            $options                    = [
                'multipart' => [
                    [
                        'name' => 'item_id',
                        'contents' => $item_id
                    ],
                    [
                        'name' => 'item_name',
                        'contents' => $item_name
                    ]
            ]];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }
}
