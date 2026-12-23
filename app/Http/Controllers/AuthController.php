<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Request\Guzzle;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function login(Request $request)
    {

        if (session()->has('token')) {
            return Redirect::to('/');
        }

        if (isset($request->active) && $request->active == '1') {

            $page_title         = config('app.name') . ' | Login';
            $page_description   = 'Login Form';
            $css                = config('layout.pages.login.css');
            $jshead             = config('layout.pages.login.js.head');
            $jsbody             = config('layout.pages.login.js.body');
            $content            = view('pages.auth.login')->render();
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
            return view('layout.auth');
        }
    }

    public function checkAccount(Request $request)
    {
        $email = $request->email_user;
        $url = '/check-account';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'employer_id',
                    'contents' => config('app.employer_id')
                ],
                [
                    'name' => 'email_user',
                    'contents' => $email
                ]
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            $data = [
                'r' => [
                    'name' => $email,
                ],
                'employer_name' => $response->data->employer_name,
                'name'          => $response->data->name,
                'url'           => str_replace('/forgot-password', '', url()->current()) . '/new-password?e=' . Helper::encrypt_url($email),
            ];

            $email_data = [
                'data' => $data,
                'layout' => 'new-password',
                'email' => $email,
                'subject' => 'Reset Password',
            ];

            Helper::sendEmail($email_data);
        }

        return $response->meta;
    }

    public function checkLogin(Request $request)
    {
        $url = '/login';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'employer_id',
                    'contents' => config('app.employer_id')
                ],
                [
                    'name' => 'email',
                    'contents' => $request->email
                ],
                [
                    'name' => 'password',
                    'contents' => $request->password
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);
        if ($response->meta->status == "success") {
            session(['token'                   => $response->data->token]);
            session(['type'                    => $response->data->type]);
            session(['branch_id'               => $response->data->branch_id]);
            session(['type_id'                 => $response->data->type_id]);
            session(['directorate_id'          => $response->data->directorate_id]);
            session(['department_id'           => $response->data->department_id]);
            session(['division_id'             => $response->data->division_id]);
            session(['section_id'              => $response->data->section_id]);

            session(['id_user'                 => $response->data->id_user]);
            session(['name'                    => $response->data->name]);
            session(['position'                => $response->data->position]);
            session(['user_type'               => $response->data->user_type]);
            session(['email_user'              => $response->data->email_user]);

            session(['employer_name'           => $response->data->employer_name]);
            session(['employer_logo'           => $response->data->employer_logo]);
            session(['employer_logo_thumbnail' => $response->data->employer_logo_thumbnail]);
            session(['cpa_credit'              => $response->data->cpa_credit]);
            session(['code'                    => $response->data->code]);
            session(['access_menu'             => $response->data->access_menu]);
            session(['ats_role'                => $response->data->ats_role ?? null]);

            Helper::global_menu_link();
            Helper::user_access_sidemenu_filter();
            Helper::user_access_topmenu_filter();
        }

        return $response->meta;
    }

    public function logout()
    {
        $url = '/logout';
        $method = 'POST';
        $options = array();

        $response = Guzzle::request($url, $method, $options);

        Helper::clearSession();

        return redirect()->to('/login')->with(json_encode($response->meta));
    }

    public function forgotPassword(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Forgot Password';
            $page_description   = 'Forgot Password Form';
            $css                = config('layout.pages.forgot-password.css');
            $jshead             = config('layout.pages.forgot-password.js.head');
            $jsbody             = config('layout.pages.forgot-password.js.body');
            $content            = view('pages.auth.forgot-password')->render();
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
            return view('layout.auth');
        }
    }


    public function changePassword(Request $request)
    {
        $url = '/change-password';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'old_password',
                    'contents' => $request->old_password
                ],
                [
                    'name' => 'password',
                    'contents' => $request->password
                ],
                [
                    'name' => 'password_confirmation',
                    'contents' => $request->password_confirmation
                ]
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    public function newPassword(Request $request)
    {
        if (!isset($request->e)) {
            return Redirect::to('/login');
        }

        if ($request->active && $request->active == 1) {
            $page_title         = config('app.name') . ' | New Password';
            $page_description   = 'New Password Form';
            $css                = config('layout.pages.change-password.css');
            $jshead             = config('layout.pages.change-password.js.head');
            $jsbody             = config('layout.pages.change-password.js.body');
            $content            = view('pages.auth.change-password')->render();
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
            return view('layout.auth');
        }
    }

    public function newPasswordStore(Request $request)
    {
        $url = '/new-password';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'employer_id',
                    'contents' => config('app.employer_id')
                ],
                [
                    'name' => 'email_user',
                    'contents' => $request->e
                ],
                [
                    'name' => 'password',
                    'contents' => $request->pass
                ],
                [
                    'name' => 'password_confirmation',
                    'contents' => $request->c_pass
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }
}
