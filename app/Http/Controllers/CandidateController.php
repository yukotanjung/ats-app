<?php

namespace App\Http\Controllers;

use App\Classes\Request\Guzzle;
use App\Helpers\Helper;
use DateTime;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CandidateController extends Controller
{
    // VIEWS
    // Candidate C
    public function candidateProfile(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Profile';
            $page_description   = 'Candidate Profile';
            $css                = config('layout.pages.candidate-profile.css');
            $jshead             = config('layout.pages.candidate-profile.js.head');
            $jsbody             = config('layout.pages.candidate-profile.js.body');
            $content            = view('pages.candidate.profile.candidate-profile')->render();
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

    // Candidate C No Login (view)
    public function candidateProfileNoLogin(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Profile';
            $page_description   = 'Candidate Profile';
            $css                = config('layout.pages.candidate-profile-no-login.css');
            $jshead             = config('layout.pages.candidate-profile-no-login.js.head');
            $jsbody             = config('layout.pages.candidate-profile-no-login.js.body');
            $content            = view('pages.candidate.profile.candidate-profile-no-login')->render();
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

    // C Upload Resume
    public function uploadResume(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Upload Resume';
            $page_description   = 'Upload Resume';
            $css                = config('layout.pages.upload-resume.css');
            $jshead             = config('layout.pages.upload-resume.js.head');
            $jsbody             = config('layout.pages.upload-resume.js.body');
            $content            = view('pages.candidate.resume.upload-resume')->render();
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

    // C Upload Resume - Form No Login
    public function uploadResumeFormNoLogin(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Information';
            $page_description   = 'Candidate Information';
            $css                = config('layout.pages.candidate-information.css');
            $jshead             = config('layout.pages.candidate-information.js.head');
            $jsbody             = config('layout.pages.candidate-information.js.body');
            $content            = view('pages.candidate.resume.candidate-information')->render();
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

    // C Management
    public function candidateManagement(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Management';
            $page_description   = 'Candidate Management';
            $css                = config('layout.pages.candidate-management.css');
            $jshead             = config('layout.pages.candidate-management.js.head');
            $jsbody             = config('layout.pages.candidate-management.js.body');
            $content            = view('pages.candidate.management.candidate-management')->render();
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

    // C Management - Vacancy Detail
    public function vacancyDetail(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Vacancy Detail';
            $page_description   = 'Vacancy Detail';
            $css                = config('layout.pages.vacancy-detail.css');
            $jshead             = config('layout.pages.vacancy-detail.js.head');
            $jsbody             = config('layout.pages.vacancy-detail.js.body');
            $content            = view('pages.candidate.management.vacancy-detail')->render();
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

    // C Management - Vacancy Edit
    public function vacancyEdit(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $id = $request->id;
            $page_title         = config('app.name') . ' | Vacancy Edit';
            $page_description   = 'Vacancy Edit';
            $css                = config('layout.pages.vacancy-edit.css');
            $jshead             = config('layout.pages.vacancy-edit.js.head');
            $jsbody             = config('layout.pages.vacancy-edit.js.body');
            $content            = view('pages.candidate.management.vacancy-edit', compact('page_title', 'page_description', 'id'))->render();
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

    // C Blacklisted
    public function candidateBlacklisted(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Blacklisted';
            $page_description   = 'Candidate Blacklisted';
            $css                = config('layout.pages.candidate-blacklisted.css');
            $jshead             = config('layout.pages.candidate-blacklisted.js.head');
            $jsbody             = config('layout.pages.candidate-blacklisted.js.body');
            $content            = view('pages.candidate.blacklisted.candidate-blacklisted')->render();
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

    // C Shortlisted
    public function candidateShortlisted(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Shortlisted';
            $page_description   = 'Candidate Shortlisted';
            $css                = config('layout.pages.candidate-shortlisted.css');
            $jshead             = config('layout.pages.candidate-shortlisted.js.head');
            $jsbody             = config('layout.pages.candidate-shortlisted.js.body');
            $content            = view('pages.candidate.shortlisted.candidate-shortlisted')->render();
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

    // C Rejected
    public function candidateRejected(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Failed';
            $page_description   = 'Candidate Failed';
            $css                = config('layout.pages.candidate-rejected.css');
            $jshead             = config('layout.pages.candidate-rejected.js.head');
            $jsbody             = config('layout.pages.candidate-rejected.js.body');
            $content            = view('pages.candidate.rejected.candidate-rejected')->render();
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

    // C Locked
    public function candidateLocked(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Locked';
            $page_description   = 'Candidate Locked';
            $css                = config('layout.pages.candidate-locked.css');
            $jshead             = config('layout.pages.candidate-locked.js.head');
            $jsbody             = config('layout.pages.candidate-locked.js.body');
            $content            = view('pages.candidate.locked.candidate-locked')->render();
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

    // C Pool
    public function candidatePool(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Pool';
            $page_description   = 'Candidate Pool';
            $css                = config('layout.pages.candidate-pool.css');
            $jshead             = config('layout.pages.candidate-pool.js.head');
            $jsbody             = config('layout.pages.candidate-pool.js.body');
            $content            = view('pages.candidate.pool.candidate-pool')->render();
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

    // C Terminated
    public function candidateTerminated(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Terminated';
            $page_description   = 'Candidate Terminated';
            $css                = config('layout.pages.candidate-terminated.css');
            $jshead             = config('layout.pages.candidate-terminated.js.head');
            $jsbody             = config('layout.pages.candidate-terminated.js.body');
            $content            = view('pages.candidate.terminated.candidate-terminated')->render();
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

    // C Explore
    public function candidateExplore(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Explore';
            $page_description   = 'Candidate Explore';
            $css                = config('layout.pages.candidate-explore.css');
            $jshead             = config('layout.pages.candidate-explore.js.head');
            $jsbody             = config('layout.pages.candidate-explore.js.body');
            $content            = view('pages.candidate.explore.candidate-explore')->render();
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

    // C Explore - Offer
    public function candidateOffered(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Offered';
            $page_description   = 'Candidate Offered';
            $css                = config('layout.pages.candidate-offered.css');
            $jshead             = config('layout.pages.candidate-offered.js.head');
            $jsbody             = config('layout.pages.candidate-offered.js.body');
            $content            = view('pages.candidate.offered.candidate-offered')->render();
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

    // C Candidate Application Form (No Login)
    public function candidateApplicationForm(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Application Form';
            $page_description   = 'Candidate Application Form';
            $css                = config('layout.pages.candidate-application-form.css');
            $jshead             = config('layout.pages.candidate-application-form.js.head');
            $jsbody             = config('layout.pages.candidate-application-form.js.body');
            $content            = view('pages.candidate.caf.caf')->render();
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

    // C Apply for Applicant
    public function applyForApplicant(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $id = $request->id;
            $page_title         = config('app.name') . ' | Apply For Applicants';
            $page_description   = 'apply-for-applicants';
            $css                = config('layout.pages.vacancy-detail.css');
            $jshead             = config('layout.pages.apply-for-applicants.js.head');
            $jsbody             = config('layout.pages.apply-for-applicants.js.body');
            $content            = view('pages.candidate.management.apply-for-applicants', compact('page_title', 'page_description', 'id'))->render();
            $data = [
                'page_title' => $page_title,
                'page_description' => $page_description,
                'css' => $css,
                'js' => [
                    'head' => $jshead,
                    'body' => $jsbody,
                ],
                'content' => $content,
                'id' => $id,
            ];

            return $data;
        } else {
            return view('layout.default');
        }
    }

    // PDFS
    // Generate CAF PDF
    public function CAFGeneratePDF(Request $request)
    {
        $url = '/caf/detail';
        $method = 'POST';
        $options = [
            'form_params' => [
                'employer_id' => config('app.employer_id'),
                'candidate_id' => Helper::encrypt_url($request->candidate_id)
                //   'candidate_id' => $request->candidate_id
            ]
        ];

        $response = Guzzle::request($url, $method, $options);
        $data = $response->data;
        // dd($data);

        $path = public_path() . '/assets/caf/';
        $fileName = 'candidate-application-' .  $request->candidate_id . time() . '.' . 'pdf';

        if ($data) {
            $mpdf = new \Mpdf\Mpdf([
                'mode'          => 'utf-8',
                'format'        => 'A4',
                'orientation'   => 'P',
                'margin_left'   => 4,
                'margin_right'  => 4,
                'margin_top'    => 4,
                'margin_bottom' => 30,
                'margin_header' => 0,
                'margin_footer' => 0,
            ]);
            // $mpdf->AddPage();
            $mpdf->WriteHTML(view('pages.candidate.caf.candidate-application-pdf', compact('data')));
            $mpdf->Output($path . $fileName);

            return response()->json([
                'status' => 'success',
                'url' =>  '/assets/caf/' . $fileName,
                'filename' => $fileName
            ]);
        } else {
            return response()->json([
                'status' => 'error',
            ]);
        }
    }

    // View CAF PDF
    public function previewCAFPDF(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Application Form';
            $page_description   = 'Candidate Application Form';
            $css                = config('layout.pages.candidate-application-pdf.css');
            $jshead             = config('layout.pages.candidate-application-pdf.js.head');
            $jsbody             = config('layout.pages.candidate-application-pdf.js.body');
            $content            = view('pages.candidate.caf.caf-view-pdf')->render();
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
    // C Upload Resume - Form
    public function uploadResumeStore(Request $request)
    {
        if ($request->ajax()) {
            //dd($request->all());
            $file_path = public_path() . '/assets/resume/';
            $url       = '/candidate/upload-resume';
            $method    = 'POST';
            $options   = [
                'multipart' => [
                    [
                        'name' => 'photo',
                        'contents' => Utils::tryFopen($file_path . $request->name_photo, 'r'),
                        'filename' => $file_path . $request->name_photo,
                    ],
                    [
                        'name' => 'cv',
                        'contents' => Utils::tryFopen($file_path . $request->name_cv, 'r'),
                        'filename' => $file_path . $request->name_cv,
                    ],
                    [
                        'name' => 'source_id',
                        'contents' => $request->c_source
                    ],
                    [
                        'name' => 'full_name',
                        'contents' => $request->c_nama_lengkap
                    ],
                    [
                        'name' => 'dob',
                        'contents' => DateTime::createFromFormat('d/m/Y', $request->c_tanggal_lahir)->format('Y-m-d')
                    ],
                    [
                        'name' => 'pob',
                        'contents' => $request->c_tempat_lahir
                    ],
                    [
                        'name' => 'gender',
                        'contents' => $request->c_jenis_kelamin
                    ],
                    [
                        'name' => 'religion_id',
                        'contents' => $request->c_agama ? $request->c_agama : 0
                    ],
                    [
                        'name' => 'marital_status_id',
                        'contents' => $request->c_status_perkawinan ? $request->c_status_perkawinan : 0
                    ],
                    [
                        'name' => 'email',
                        'contents' => $request->c_email
                    ],
                    [
                        'name' => 'social_instagram',
                        'contents' => $request->c_email
                    ],
                    [
                        'name' => 'phone',
                        'contents' => $request->c_phone
                    ],
                    [
                        'name' => 'phone_country_code',
                        'contents' => $request->c_country_code
                    ],
                    [
                        'name' => 'id_number',
                        'contents' => $request->c_ktp
                    ],
                    [
                        'name' => 'ktp_publish_location',
                        'contents' => $request->c_ktp_location
                    ],
                    [
                        'name' => 'ktp_publish_date',
                        'contents' => DateTime::createFromFormat('d/m/Y', $request->c_ktp_date)->format('Y-m-d'),
                    ],
                    [
                        'name' => 'str',
                        'contents' => $request->c_str
                    ],
                    [
                        'name' => 'str_number',
                        'contents' => $request->c_str_nomor
                    ],
                    [
                        'name' => 'str_publish_location',
                        'contents' => $request->c_str_lokasi_terbit
                    ],
                    [
                        'name' => 'str_publish_date',
                        'contents' => $request->c_str_tgl_terbit ? DateTime::createFromFormat('d/m/Y', $request->c_str_tgl_terbit)->format('Y-m-d') : null
                    ],
                    [
                        'name' => 'str_end_date',
                        'contents' => $request->c_str_expired ? DateTime::createFromFormat('d/m/Y', $request->c_str_expired)->format('Y-m-d') : null
                    ],
                    [
                        'name' => 'ktp_address',
                        'contents' => $request->c_alamat_lengkap_sk
                    ],
                    [
                        'name' => 'ktp_country',
                        'contents' => $request->c_negara_sk
                    ],
                    [
                        'name' => 'ktp_province_id',
                        'contents' => $request->c_provinsi_sk
                    ],
                    [
                        'name' => 'ktp_city_id',
                        'contents' => $request->c_kabupaten_sk
                    ],
                    [
                        'name' => 'ktp_district_id',
                        'contents' => $request->c_kecamatan_sk
                    ],
                    [
                        'name' => 'ktp_rtrw',
                        'contents' => $request->c_rt_rw_sk
                    ],
                    [
                        'name' => 'ktp_postal_code',
                        'contents' => $request->c_kode_pos_sk
                    ],
                    [
                        'name' => 'home_address',
                        'contents' => $request->c_alamat_lengkap_d ? $request->c_alamat_lengkap_d : $request->c_alamat_lengkap_sk
                    ],
                    [
                        'name' => 'province_id',
                        'contents' => $request->c_provinsi_d ? $request->c_provinsi_d : $request->c_provinsi_sk
                    ],
                    [
                        'name' => 'city_id',
                        'contents' => $request->c_kabupaten_d ? $request->c_kabupaten_d : $request->c_kabupaten_sk
                    ],
                    [
                        'name' => 'district_id',
                        'contents' => $request->c_kecamatan_d ? $request->c_kecamatan_d : $request->c_kecamatan_sk
                    ],
                    [
                        'name' => 'rtrw',
                        'contents' => $request->c_rt_rw_d ? $request->c_rt_rw_d : $request->c_rt_rw_sk
                    ],
                    [
                        'name' => 'country',
                        'contents' => $request->c_negara_d ? $request->c_negara_d : $request->c_negara_sk
                    ],
                    [
                        'name' => 'postal_code',
                        'contents' => $request->c_kode_pos_d ? $request->c_kode_pos_d : $request->c_kode_pos_sk
                    ],
                    [
                        'name' => 'height',
                        'contents' => $request->c_tinggi_badan
                    ],
                    [
                        'name' => 'weight',
                        'contents' => $request->c_berat_badan
                    ],
                    [
                        'name' => 'referral',
                        'contents' => $request->c_mika_hub_karyawan
                    ],
                    [
                        'name' => 'referral_relation',
                        'contents' => $request->c_mika_jenis_hub_karyawan
                    ],
                    [
                        'name' => 'referral_name',
                        'contents' => $request->c_mika_hub_karyawan_nama
                    ],
                    [
                        'name' => 'referral_division',
                        'contents' => $request->c_mika_hub_karyawan_bagian
                    ],
                    [
                        'name' => 'referral_position',
                        'contents' => $request->c_mika_hub_karyawan_jabatan
                    ],
                    [
                        'name' => 'referral_location',
                        'contents' => $request->c_mika_hub_karyawan_lokasi
                    ],
                    [
                        'name' => 'working_overtime',
                        'contents' => $request->c_lembur
                    ],
                    [
                        'name' => 'working_holiday',
                        'contents' => $request->c_kerja_hari_libur
                    ],
                    [
                        'name' => 'working_shift',
                        'contents' => $request->c_kerja_shift
                    ],
                    [
                        'name' => 'all_branch',
                        'contents' => $request->c_kerja_semua_cabang_mika
                    ],
                    [
                        'name' => 'expected_salary',
                        'contents' => str_replace(",", "", $request->c_gaji_diharapkan)
                    ],
                    [
                        'name' => 'join_date',
                        'contents' => DateTime::createFromFormat('d/m/Y', $request->c_tanggal_siap_bergabung)->format('Y-m-d')
                    ],
                    [
                        'name' => 'has_certifications',
                        'contents' => $request->has_certifications
                    ],
                    [
                        'name' => 'has_experiences',
                        'contents' => $request->has_experiences
                    ],
                ]
            ];

            // Educations
            foreach ($request->educations_repeater as $education) {
                // Degree
                $c_degree         = $education['c_educ_strata'] ? $education['c_educ_strata'] : 0;
                array_push($options["multipart"], [
                    'name' => 'educ_id[]',
                    'contents' => $c_degree
                ]);

                // Degree Code
                $c_degree_code    = $education['c_educ_strata_code'] ? $education['c_educ_strata_code'] : 0;
                array_push($options["multipart"], [
                    'name' => 'educ_code[]',
                    'contents' => $c_degree_code
                ]);

                // Institution
                $c_institution = $education['c_educ_institution_desc'] ? $education['c_educ_institution_desc'] : 0;
                array_push($options["multipart"], [
                    'name' => 'institution_name[]',
                    'contents' => $c_institution
                ]);

                // Institution Code
                $c_institution_code = $education['c_educ_institution'] ? $education['c_educ_institution'] : 0;
                array_push($options["multipart"], [
                    'name' => 'institution_code[]',
                    'contents' => $c_institution_code
                ]);

                // Major
                $c_major = $education['c_educ_jurusan_desc'] ? $education['c_educ_jurusan_desc'] : 0;
                array_push($options["multipart"], [
                    'name' => 'major[]',
                    'contents' => $c_major
                ]);

                // Major Code
                $c_major_code = $education['c_educ_jurusan'] ? $education['c_educ_jurusan'] : 0;
                array_push($options["multipart"], [
                    'name' => 'major_code[]',
                    'contents' => $c_major_code
                ]);

                // GPA
                $c_gpa = $education['c_ipk'] ? $education['c_ipk'] : 0;
                array_push($options["multipart"], [
                    'name' => 'gpa[]',
                    'contents' =>  $c_gpa
                ]);

                // Start Year
                // $c_start_educ = $education['c_educ_mulai'] ? DateTime::createFromFormat('m/Y', $education['c_educ_mulai'])->format('Y-m') . "-01" : '0000-00-00';
                $c_start_educ = $education['c_educ_mulai'] ? date('Y-m-d', strtotime($education['c_educ_mulai'] . '-01-01')) : '0000-00-00';
                array_push($options["multipart"], [
                    'name' => 'educ_start_year[]',
                    'contents' =>  $c_start_educ
                ]);

                // End Year
                // $c_end_educ = $education['c_educ_lulus'] ? DateTime::createFromFormat('m/Y', $education['c_educ_lulus'])->format('Y-m') . "-01" : '0000-00-00';
                $c_end_educ = $education['c_educ_lulus'] ? date('Y-m-d', strtotime($education['c_educ_lulus'] . '-01-01')) : '0000-00-00';
                array_push($options["multipart"], [
                    'name' => 'educ_end_year[]',
                    'contents' =>  $c_end_educ
                ]);
            }

            // Certifications
            if ($request->has_certifications == '1') {
                foreach ($request->certifications_repeater as $certification) {
                    // Topic
                    $topic         = $certification['c_sertifikasi'] ? $certification['c_sertifikasi'] : 0;
                    array_push($options["multipart"], [
                        'name' => 'topic[]',
                        'contents' => $topic
                    ]);

                    // Organizer
                    $organizer    = $certification['c_penyelenggara'] ? $certification['c_penyelenggara'] : 0;
                    array_push($options["multipart"], [
                        'name' => 'organized_by[]',
                        'contents' => $organizer
                    ]);

                    // Start Year
                    // $year_start = $certification['c_sertifikasi_mulai'] ? date('Y-m-d', strtotime(str_replace("/", "-", $certification['c_sertifikasi_mulai']))) : '0000-00-00';
                    $year_start = $certification['c_sertifikasi_mulai'] ? DateTime::createFromFormat('d/m/Y', $certification['c_sertifikasi_mulai'])->format('Y-m-d') : '0000-00-00';
                    array_push($options["multipart"], [
                        'name' => 'org_start_year[]',
                        'contents' =>  $year_start
                    ]);

                    // End Year
                    $year_end = $certification['c_sertifikasi_selesai'] ? DateTime::createFromFormat('d/m/Y', $certification['c_sertifikasi_selesai'])->format('Y-m-d') : '0000-00-00';
                    array_push($options["multipart"], [
                        'name' => 'org_end_year[]',
                        'contents' =>  $year_end
                    ]);

                    // Year
                    // $year = $certification['c_sertifikasi_tahun'] ? $certification['c_sertifikasi_tahun'] : 0;
                    // array_push($options["multipart"], [
                    //     'name' => 'start_year[]',
                    //     'contents' => $year
                    // ]);

                    // Durasi
                    // $duration = $certification['c_sertifikasi_durasi'] ? $certification['c_sertifikasi_durasi'] : 0;
                    // array_push($options["multipart"], [
                    //     'name' => 'course_length[]',
                    //     'contents' => $duration
                    // ]);
                }
            }

            // Experiences
            // $experiences_repeater = $request->experiences_repeater;
            // $hasExperience = 0;

            // Check if has experience (need to check first item of array bcs of repeater always return at least 1 item even fields are not filled)
            // if (count($experiences_repeater) <= 1) {
            //     foreach (array_values($experiences_repeater[0]) as $experience) {
            //         if (!empty($experience)) {
            //             $hasExperience = 1;
            //             break;
            //         }
            //     }
            // } else {
            //     $hasExperience = 1;
            // }

            if ($request->has_experiences == '1') {
                // dd($request->experiences_repeater);
                foreach ($request->experiences_repeater as $key => $experience) {
                    // Company Name
                    array_push($options["multipart"], [
                        'name' => 'company_name[]',
                        'contents' => $experience['c_nama_perusahaan']
                    ]);

                    // Position
                    array_push($options["multipart"], [
                        'name' => 'position[]',
                        'contents' =>  $experience['c_posisi_kerja']
                    ]);

                    // Location
                    array_push($options["multipart"], [
                        'name' => 'company_address[]',
                        'contents' =>  $experience['c_lokasi_perusahaan']
                    ]);

                    // Start Year
                    $start_year_exp = $experience['c_exp_mulai'];
                    $start_year_exp = $start_year_exp ? $start_year_exp = DateTime::createFromFormat('d/m/Y', $start_year_exp)->format('Y-m-d') : null;
                    array_push($options["multipart"], [
                        'name' => 'start_year[]',
                        'contents' => $start_year_exp
                    ]);

                    // End Year
                    $end_year_exp = $experience['c_exp_selesai'];
                    $end_year_exp = $end_year_exp ? $end_year_exp = DateTime::createFromFormat('d/m/Y', $end_year_exp)->format('Y-m-d') : null;
                    array_push($options["multipart"], [
                        'name' => 'end_year[]',
                        'contents' => $end_year_exp
                    ]);

                    // Industry
                    $industry = (isset($experience['c_industri_perusahaan']) && $experience['c_industri_perusahaan'] == 'on') ? 1 : 0;
                    array_push($options["multipart"], [
                        'name' => 'company_industry_id[]',
                        'contents' => $experience['c_industri_perusahaan']
                    ]);

                    // Last Salary
                    $salary = (isset($experience['c_gaji_terakhir']) && $experience['c_gaji_terakhir'] == 'on') ? 1 : 0;
                    array_push($options["multipart"], [
                        'name' => 'last_drawn_salary[]',
                        'contents' => str_replace(",", "", $experience['c_gaji_terakhir'])
                    ]);

                    // Status Kepegawaian
                    $contract = (isset($experience['c_status_kepegawaian']) && $experience['c_status_kepegawaian'] == 'on') ? 1 : 0;
                    array_push($options["multipart"], [
                        'name' => 'job_type_id[]',
                        'contents' => $experience['c_status_kepegawaian']
                    ]);

                    // Reason for Leaving
                    $reason_leave = (isset($experience['c_alasan_keluar']) && $experience['c_alasan_keluar'] == 'on') ? 1 : 0;
                    array_push($options["multipart"], [
                        'name' => 'reason_for_leaving[]',
                        'contents' => $experience['c_alasan_keluar']
                    ]);
                }
            }

            // Skills
            // $c_skill = explode(',', $request->c_skill);
            // if ($c_skill != '' && count($c_skill) > 0) {
            //     foreach ($c_skill as $key => $value) {
            //         array_push($options["multipart"], [
            //             'name' => 'skill[]',
            //             'contents' => $value
            //         ]);
            //     }
            // }

            $response = Guzzle::requestMika($url, $method, $options);

            if ($response->meta->code == 200) {
                File::delete($file_path . $request->name_photo);
                File::delete($file_path . $request->name_cv);

                $data = [
                    'r' => [
                        'user' => $request->c_nama_lengkap,
                        'email' => $request->c_email,
                        'password' => 12345678,
                    ],
                    's' => [
                        'pic' => session()->get('employer_username'),
                    ],
                    'url' => config('app.base_url'),
                ];

                $email_data = [
                    'data' => $data,
                    'layout' => 'new-user',
                    'email' => $request->c_email,
                    'subject' => 'Welcome to Jobseeker Software',
                ];

                Helper::sendEmail($email_data);
            }

            return $response->meta;
        }
    }

    // C Upload Resume - Send Link
    public function uploadResumeSendLink(Request $request)
    {
        foreach ($request->arr_c_email as $key => $value) {
            $url = config('app.url_cs') . '/account/register?rf=' . encrypt($request->employee);

            $data = [
                'r' => [
                    'name' => $value,
                ],
                's' => [
                    'employer_name' => session()->get('empoyer_name'),
                ],
                'url' => $url,
            ];
            $email_content = view('email.upload-resume', compact('data'))->render();

            $url     = '/send-email';
            $method  = 'POST';
            $options = [
                'form_params' => [
                    'name'    => config('app.sender'),
                    'email'   => $value,
                    'subject' => 'Upload Resume',
                    'content' => $email_content,
                ]
            ];
            $response = Guzzle::request($url, $method, $options);
        }

        return $response->meta;
    }

    // C Blacklist - Request (email)
    private function emailRequestUnblacklistCandidate($candidate_id, $candidate_name, $user_email)
    {
        $requestorName = session()->get('employer_username');
        $url = config('app.base_url') . '/candidate/profile?id=' . $candidate_id;
        $email_content = $requestorName . ' has requested to remove <a href="' . $url . '">' . $candidate_name . '</a> from Candidate Blacklist';
        // $email_content = view('email.job-requisition-user', compact('data'))->render();

        $url     = '/send-email';
        $method  = 'POST';
        $options = [
            'form_params' => [
                'name'    => config('app.sender'),
                'email'   => $user_email,
                'subject' => 'Request to Remove Candidate Blacklist',
                'content' => $email_content,
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Blacklisted - Request
    public function candidateBlacklistedRequest(Request $request)
    {
        $url     = '/add-request';
        $method  = 'POST';
        $options = [
            'multipart' => [
                [
                    'name'     => 'candidate_id',
                    'contents' => $request->candidate_id,
                ],
                [
                    'name'     => 'vacancy_id',
                    'contents' => $request->vacancy_id,
                ],
                [
                    'name'     => 'request_type',
                    'contents' => $request->request_type,
                ]
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            return $this->emailRequestUnblacklistCandidate($request->candidate_id, $request->candidate_name, $request->user_email);
        } else {
            return $response->meta;
        }
    }

    // C Blacklisted - Add
    public function blacklistCandidate(Request $request)
    {
        // C Blacklisted - Add
        $candidate_id = $request->cid;
        $vacancy_id   = $request->vid;
        $description  = $request->blacklist_desc;
        $url          = '/candidate/add-blacklist';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name'     => 'candidate_id',
                    'contents' => $candidate_id
                ],
                [
                    'name'     => 'vacancy_id',
                    'contents' => $vacancy_id
                ],
                [
                    'name'     => 'description',
                    'contents' => $description
                ]

            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Blacklisted - Remove
    public function candidateBlacklistedRemove(Request $request)
    {
        $url    = '/candidate/delete-blacklist';
        $method = 'POST';
        $options = [
            'form_params' => [
                'candidate_id' => $request->candidate_id,
                'vacancy_id'   => $request->vacancy_id,
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Locked - Request (email)
    private function emailRequestUnlockCandidate($candidate_id, $candidate_name, $user_email)
    {
        $data = [
            'r' => [
                'user' => $user_email,
            ],
            'candidate_name' => $candidate_name,
            'url' => config('app.base_url') . '/candidate/locked?c_name=' . urlencode($candidate_name),
        ];

        $email_data = [
            'data' => $data,
            'layout' => 'request-unlock-candidate',
            'email' => $user_email,
            'subject' => 'Request to Unlock Candidate',
        ];

        $response = Helper::sendEmail($email_data);

        return $response->meta;
    }

    // C Locked - Request
    public function candidateReqUnlock(Request $request)
    {
        $vacancy_id   = $request->vid;
        $candidate_id = $request->cid;
        $request_type = $request->request_type;
        $url          = '/add-request'; //update later
        $method       = 'POST';
        $options = [
            'multipart' => [
                [
                    'name'     => 'candidate_id',
                    'contents' => $candidate_id
                ],
                [
                    'name'     => 'vacancy_id',
                    'contents' => $vacancy_id
                ],
                [
                    'name'     => 'request_type',
                    'contents' => $request_type
                ],

            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            return $this->emailRequestUnlockCandidate($candidate_id, $request->candidate_name, $request->user_email);
        } else {
            return $response->meta;
        }
    }

    // C Locked - Add
    public function lockCandidate(Request $request)
    {
        if ($request->ajax()) {
            $candidate_id = $request->cid;
            $vacancy_id   = $request->vid;
            $description  = $request->lock_desc;
            $url          = '/candidate/add-locked';
            $method       = 'POST';
            $options      = [
                'multipart' => [
                    [
                        'name'     => 'candidate_id',
                        'contents' => $candidate_id
                    ],
                    [
                        'name'     => 'vacancy_id',
                        'contents' => $vacancy_id
                    ],
                    [
                        'name'     => 'description',
                        'contents' => $description
                    ]
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            return $response->meta;
        }
    }

    // C Locked - Remove
    public function candidateUnlock(Request $request)
    {
        $vacancy_id   = $request->vacancy_id;
        $candidate_id = $request->candidate_id;
        $url          = '/candidate/unlocked';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name'     => 'candidate_id',
                    'contents' => $candidate_id
                ],
                [
                    'name'     => 'vacancy_id',
                    'contents' => $vacancy_id
                ],

            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Management - Vacancy Detail - Add Test Case
    public function addTestCase(Request $request)
    {
        $path_test_case = public_path() . '/assets/test-case/';
        $url = '/job/update-test-case';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'vacancy_id',
                    'contents' => $request->vid,
                ],
                [
                    'name' => 'file',
                    'contents' => Utils::tryFopen($path_test_case . $request->filename, 'r'),
                    'filename' => $path_test_case . $request->filename,
                ]
            ]
        ];
        $response = Guzzle::request($url, $method, $options);
        unlink($path_test_case . $request->filename);

        return json_encode($response->meta);
    }

    // C Explore - Filter
    public function candidateExploreFilter(Request $request)
    {
        $gender = null;
        if (isset($request->explore_male) && !isset($request->explore_female)) {
            $gender = 'Male';
        } else if (isset($request->explore_female) && !isset($request->explore_male)) {
            $gender = 'Female';
        }

        $url = '/candidate/search?page=' . $request->explore_page;
        $method = 'POST';
        $options = [
            'form_params'       => [
                'limit'             => '30',
                'show_by'           => $request->explore_show_by,
                'keyword'           => $request->explore_search,
                'gender'            => $gender,
                'min_age'           => $request->explore_age_min,
                'max_age'           => $request->explore_age_max,
                'min_exp'           => $request->explore_me,
                'educ_id'           => $request->explore_edu,
                'marital_status_id' => $request->explore_marital,
                'religion_id'       => $request->explore_religion,
            ]
        ];

        $jf = $request->explore_jf;
        if (isset($jf) && count($jf) > 0) {
            for ($i = 0; $i < count($jf); $i++) {
                $options['form_params']['job_func_id[' . $i . ']'] = $jf[$i];
            }
        }

        $ct = $request->explore_wl;
        if (isset($ct) && count($ct) > 0) {
            for ($i = 0; $i < count($ct); $i++) {
                $options['form_params']['city_id[' . $i . ']'] = $ct[$i];
            }
        }

        $response = Guzzle::request($url, $method, $options);

        return $response;
    }

    // C Apply - Reject
    public function rejectCandidateApply(Request $request)
    {
        $url          = '/candidate/add-rejected';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name'     => 'candidate_id',
                    'contents' => $request->cid
                ],
                [
                    'name'     => 'vacancy_id',
                    'contents' => $request->vid
                ],
                [
                    'name'     => 'description',
                    'contents' => $request->reason_desc
                ]
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == '200') {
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

        return $response->meta;
    }

    // C Shortlist - Add
    public function shortlistCandidate(Request $request)
    {
        if ($request->all()) {
            $employer_id   = Helper::decrypt_url(config('app.employer_id'));
            $employer_name = session()->get('employer_name');
            $vacancy_id    = $request->vacancy_id;
            $vacancy_name  = $request->vacancy_name;
            $candidate_id  = $request->candidate_id;
            $full_name     = $request->full_name;
            $email         = $request->email;

            $url          = '/candidate/add-shortlisted';
            $method       = 'POST';
            $options      = [
                'multipart' => [
                    [
                        'name'     => 'candidate_id',
                        'contents' => $candidate_id
                    ],
                    [
                        'name'     => 'vacancy_id',
                        'contents' => $vacancy_id
                    ],
                ]
            ];
            $response = Guzzle::request($url, $method, $options);

            if ($response->meta->code == 200) {
                $url = 'https://jobseekerapplication.page.link?amv=1&apn=com.jobseeker.app&link=https%3A%2F%2Fjobseeker.app%2FvacData%3Fvacancyid%3D' . $vacancy_id . '%26employerid%3D' . $employer_id;
                $data = [
                    'r' => [
                        'full_name' => $full_name,
                    ],
                    's' => [
                        'employer_name' => $employer_name,
                    ],
                    'vacancy_name'  => $vacancy_name,
                    'url'           => $url,
                ];
                $email_content = view('email.shortlist-candidate', compact('data'))->render();

                $url     = '/send-email';
                $method  = 'POST';
                $options = [
                    'form_params' => [
                        'name'    => config('app.sender'),
                        'email'   => $email,
                        'subject' => 'Are you interested in joining ' . $employer_name . '?',
                        'content' => $email_content,
                    ]
                ];
                Guzzle::request($url, $method, $options);
            }

            return $response->meta;
        }
    }

    // C Shortlist - Remove
    public function candidateUnshortlist(Request $request)
    {
        $url          = '/candidate/delete-shortlisted';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name'     => 'candidate_id',
                    'contents' => $request->vacancy_id
                ],
                [
                    'name'     => 'vacancy_id',
                    'contents' => $request->candidate_id
                ],

            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Explore - Offer (submit)
    public function offerJob(Request $request)
    {
        $url          = '/job/offer-candidate';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name'     => 'vacancy_id',
                    'contents' => $request->vacancy_id
                ],
                [
                    'name'     => 'candidate_id',
                    'contents' => $request->candidate_id
                ],
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            session(['cpa_credit' => $response->data->joc]);
        }
        return $response;
    }

    // C Explore - Reoffer
    public function reofferJob(Request $request)
    {
        $url          = '/job/re-offer-candidate';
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
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response;
    }

    // C Explore - Like Candidate
    public function likeCandidate(Request $request)
    {
        $url          = '/like-candidate';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name'     => 'candidate_id',
                    'contents' => $request->candidate_id
                ],
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Explore - Unlike Candidate
    public function unlikeCandidate(Request $request)
    {
        $url          = '/unlike-candidate';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name'     => 'candidate_id',
                    'contents' => $request->candidate_id
                ],
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Profile - Request Complete Profile
    public function requestCompleteProfile(Request $request)
    {
        // Send email
        $data = [
            'r' => [
                'full_name' => $request->full_name,
            ],
            's' => [
                'employer_name' => session()->get('employer_name'),
            ],
            'url'           => config('app.url_cs') . '/profile',
        ];

        $email_data = [
            'data' => $data,
            'layout' => 'request-complete-profile',
            'email' => $request->email,
            'subject' => $request->full_name . ', Please Complete Your Profile',
        ];

        Helper::sendEmail($email_data);

        // Send notif
        $url = '/push-notif';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'candidate_id',
                    'contents' => $request->candidate_id
                ],
                [
                    'name' => 'flag',
                    'contents' => 'profile'
                ],
                [
                    'name' => 'title',
                    'contents' => 'Request Complete Profile'
                ],
                [
                    'name' => 'message_id',
                    'contents' => 'Yuk Lengkapi Profilmu!'
                ],
                [
                    'name' => 'message_en',
                    'contents' => "Let's Complete Your Profile!"
                ]
            ]
        ];
        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - Personal Details - Update
    public function cafPersonalDetailsUpdate(Request $request)
    {
        $url          = '/caf/update-personal';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name' => 'employer_id',
                    'contents' => $request->param_ep
                ], [
                    'name' => 'candidate_id',
                    'contents' => $request->param_ci
                ], [
                    'name' => 'email',
                    'contents' => $request->email_address
                ], [
                    'name' => 'full_name',
                    'contents' => $request->full_name
                ], [
                    'name' => 'pob',
                    'contents' => $request->birth_place
                ], [
                    'name' => 'dob',
                    'contents' => $request->birth_date
                ], [
                    'name' => 'phone',
                    'contents' => $request->mobile_phone_number
                ], [
                    'name' => 'gender',
                    'contents' => $request->gender
                ], [
                    'name' => 'marital_status_id',
                    'contents' => $request->marital
                ], [
                    'name' => 'religion_id',
                    'contents' => $request->religion
                ], [
                    'name' => 'ethnic_id',
                    'contents' => $request->ethnic
                ], [
                    'name' => 'home_address',
                    'contents' => $request->current_address
                ], [
                    'name' => 'married_place',
                    'contents' => $request->marital_place
                ], [
                    'name' => 'married_year',
                    'contents' => $request->marital_year
                ], [
                    'name' => 'num_children',
                    'contents' => $request->marital_children
                ], [
                    'name' => 'driving_license',
                    'contents' => ($request->driving_license ? implode(',', $request->driving_license) : '')
                ], [
                    'name' => 'owned_vehicle',
                    'contents' => $request->owned_vehicle
                ], [
                    'name' => 'type_vehicle',
                    'contents' => ($request->owned_vehicle_type ? implode(',', $request->owned_vehicle_type) : '')
                ], [
                    'name' => 'residential_status',
                    'contents' => $request->residential_status
                ], [
                    'name' => 'illness',
                    'contents' => $request->heavy_illness
                ], [
                    'name' => 'illness_specify',
                    'contents' => $request->heavy_illness_desc
                ], [
                    'name' => 'accident',
                    'contents' => $request->heavy_accident_record
                ], [
                    'name' => 'accident_month_year',
                    'contents' => $request->heavy_accident_record_my
                ], [
                    'name' => 'smoking',
                    'contents' => $request->smoking
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - Family Details - Update
    public function cafFamilyDetailsUpdate(Request $request)
    {
        $url          = '/caf/update-family';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
            ]
        ];

        foreach ($request->family_details_repeater as $key => $value) {
            $family = [
                'name[' . $key . ']' => $value['name'],
                'gender[' . $key . ']' => $value['gender'],
                'pob[' . $key . ']' => $value['birth_place'] ? $value['birth_place'] : '-',
                'dob[' . $key . ']' => $value['birth_date'],
                'educ_id[' . $key . ']' => $value['education'],
                'occupation[' . $key . ']' => $value['occupation'] ? $value['occupation'] : '-',
                'relationship_id[' . $key . ']' => $value['relationship'],
                'company[' . $key . ']' => $value['company'] ? $value['company'] : '-',
            ];

            $options['form_params'] += $family;
        }

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - Education Background - Update
    public function cafEducationBackgroundUpdate(Request $request)
    {
        $url          = '/caf/update-education';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
            ]
        ];

        foreach ($request->education_background_repeater as $key => $value) {
            $start_year = date("Y-m-d", strtotime(str_replace('/', '-', '01/' . $value['start_year'])));
            $end_year = date("Y-m-d", strtotime(str_replace('/', '-', '01/' . $value['end_year'])));

            $education = [
                'institution_name[' . $key . ']' => $value['school_name'],
                'gpa[' . $key . ']' => $value['gpa_grade'] ? $value['gpa_grade'] : '',
                'major[' . $key . ']' => $value['major'] ? $value['major'] : '-',
                'address[' . $key . ']' => $value['place'] ? $value['place'] : '-',
                'educ_id[' . $key . ']' => $value['level_of_qualification'],
                'start_year[' . $key . ']' => $start_year,
                'end_year[' . $key . ']' => $end_year,
                'graduated_level[' . $key . ']' => $value['graduated_level'] ? $value['graduated_level'] : '-',
            ];

            $options['form_params'] += $education;
        }

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - Training / Courses - Update
    public function cafTrainingCoursesUpdate(Request $request)
    {
        $url          = '/caf/update-course';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
            ]
        ];

        foreach ($request->training_courses_repeater as $key => $value) {
            $start_year = date("Y-m-d", strtotime(str_replace('/', '-', '01/' . $value['start_year'])));
            $end_year = date("Y-m-d", strtotime(str_replace('/', '-', '01/' . $value['end_year'])));

            $course = [
                'topic[' . $key . ']' => $value['name'],
                'organized_by[' . $key . ']' => $value['held_by'],
                'location[' . $key . ']' => $value['place'],
                'start_year[' . $key . ']' => $start_year,
                'end_year[' . $key . ']' => $end_year,
                'certificate[' . $key . ']' => $value['certificate'],
            ];

            $options['form_params'] += $course;
        }

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - Skills - Update
    public function cafSkillsUpdate(Request $request)
    {
        $url          = '/caf/update-language-skill';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
            ]
        ];

        foreach ($request->foreign_languages as $key => $value) {
            $language = [
                'language_id[' . $key . ']' => $value,
            ];

            $options['form_params'] += $language;
        }


        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            $url          = '/caf/update-other-skill';
            $options      = [
                'form_params' => [
                    'employer_id' => $request->param_ep,
                    'candidate_id' => $request->param_ci,
                ]
            ];

            foreach (explode(",", $request->other_skills) as $key => $value) {
                $language = [
                    'skill[' . $key . ']' => $value,
                ];

                $options['form_params'] += $language;
            }


            $response = Guzzle::request($url, $method, $options);
        }

        return $response->meta;
    }

    // C Candidate Application Form - Employment History - Update
    public function cafEmploymentHistoryUpdate(Request $request)
    {
        // $file_path = public_path() . '\\assets\\candidate-document\\file\\';
        // [
        //     'name' => 'organization_structure',
        //     'contents' => Utils::tryFopen($file_path . $request->filename, 'r'),
        //     'filename' => $file_path . $request->filename,
        // ],

        $url          = '/caf/update-experience';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
            ]
        ];

        foreach ($request->employment_history_repeater as $key => $value) {
            $start_year = date("Y-m-d", strtotime(str_replace('/', '-', '01/' . $value['start_year'])));
            $end_year = date("Y-m-d", strtotime(str_replace('/', '-', '01/' . $value['end_year'])));

            $experience = [
                'company_name[' . $key . ']' => $value['company_name'],
                'business_line[' . $key . ']' => $value['line_of_business'],
                'position[' . $key . ']' => $value['position'],
                'start_year[' . $key . ']' => $start_year,
                'end_year[' . $key . ']' => $end_year,
                'company_address[' . $key . ']' => $value['address'],
                'phone[' . $key . ']' => $value['telephone'],
                'job_desc[' . $key . ']' => $value['job_description'],
                'last_drawn_salary[' . $key . ']' => $value['monthly_remuneration'],
                'reason_for_leaving[' . $key . ']' => $value['resignation_reason'],
            ];

            $options['form_params'] += $experience;
        }

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - English Test - Update
    public function cafEnglishTestUpdate(Request $request)
    {
        $url          = '/caf/update-english-test';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
                'english_test' => $request->english,
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - Vacancy Details - Update
    public function cafVacancyDetailsUpdate(Request $request)
    {
        $url          = '/caf/update-personal';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
                'job_applied' => $request->job_applied,
                'expected_salary' => intval(str_replace(",", "", $request->expected_salary)),
                'rc_name' => $request->rc_name,
                'outside_jabodetabek' => $request->outside_jabodetabek,
                'outside_jabodetabek_except' => $request->outside_jabodetabek_except,
                'contract_job' => $request->contract_temporary_job,
                'placed_position' => $request->placed_other_position,
                'available_join' => $request->available_to_join
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - Social & Other Activities - Update
    public function cafSocialOtherActivitiesUpdate(Request $request)
    {
        $url          = '/caf/update-organization';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
                'activity_spare_time' => $request->activities_spare_time,
                'media_or_book' => $request->media_or_book,
            ]
        ];

        foreach ($request->social_other_activities_repeater as $key => $value) {
            $start_year = date("Y-m-d", strtotime(str_replace('/', '-', '01/' . $value['start_year'])));
            $end_year = date("Y-m-d", strtotime(str_replace('/', '-', '01/' . $value['end_year'])));

            $organization = [
                'org_name[' . $key . ']' => $value['organization'],
                'org_member[' . $key . ']' => $value['position'],
                'start_year[' . $key . ']' => $start_year,
                'end_year[' . $key . ']' => $end_year,
            ];

            $options['form_params'] += $organization;
        }

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - References - Update
    public function cafReferencesUpdate(Request $request)
    {
        $url          = '/caf/update-reference';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
            ]
        ];

        foreach ($request->references_repeater as $key => $value) {
            $reference = [
                'ref_name[' . $key . ']' => $value['name'],
                'address[' . $key . ']' => $value['address'],
                'phone[' . $key . ']' => $value['phone'],
                'relation[' . $key . ']' => $value['relationship'],
                'company[' . $key . ']' => $value['company'],
                'position[' . $key . ']' => $value['position'],
            ];

            $options['form_params'] += $reference;
        }

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    // C Candidate Application Form - Sign
    public function cafSign(Request $request)
    {
        $url          = '/caf/submit';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'employer_id' => $request->param_ep,
                'candidate_id' => $request->param_ci,
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response->meta;
    }

    public function deletePDF(Request $request)
    {
        $path = public_path() . '/assets/caf/';
        File::delete($path . $request->filename);
    }

    public function sendEmailCAF(Request $request)
    {
        $candidate_id = Helper::encrypt_url($request->candidate_id);
        $employer_id = config('app.employer_id');

        $url = config('app.base_url') . "/candidate-application-form?ep=" . $employer_id . "&ci=" . $candidate_id;
        $data = [
            'r' => [
                'name' => $request->full_name,
            ],
            'url' => $url,
        ];

        $email_content          = view('email.caf-email', compact('data'))->render();

        $url     = '/send-email';
        $method  = 'POST';
        $options = [
            'form_params' => [
                'name'    => config('app.sender'),
                'email'   => $request->email,
                'subject' => 'Candidate Application Form',
                'content' => $email_content,
            ]
        ];

        $response = Guzzle::request($url, $method, $options);
        return $response->meta;
    }

    public function checkEmail(Request $request)
    {
        $url     = '/check-email';
        $method  = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'email',
                    'contents' => $request->email
                ],
                [
                    'name' => 'candidate_id',
                    'contents' =>  $request->candidate_id
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);


        if ($response->data == false) {
            $status = 'false';
        } else {
            $status = 'true';
        }
        echo $status;
    }

    public function checkPhone(Request $request)
    {
        $url     = '/check-phone';
        $method  = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'phone',
                    'contents' => $request->phone
                ],
                [
                    'name' => 'candidate_id',
                    'contents' => $request->candidate_id
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);


        if ($response->data == false) {
            $status = 'false';
        } else {
            $status = 'true';
        }
        echo $status;
    }

    // NOT USE
    // C Upload Resume - Form No Login (submit)
    public function uploadResumeStoreNoLogin(Request $request)
    {
        if ($request->ajax()) {
            $file_path = public_path() . '\\assets\\resume\\';
            $url     = '/tools/source/candidate-register-source';
            $method  = 'POST';

            $options = [
                'multipart' => [
                    //Candidate Detail
                    [
                        'name' => 'employer_id',
                        'contents' => $request->employer_id
                    ],
                    [
                        'name' => 'photo',
                        'contents' => Utils::tryFopen($file_path . $request->name_photo, 'r'),
                        'filename' => $file_path . $request->name_photo,
                    ],
                    [
                        'name' => 'cv',
                        'contents' => Utils::tryFopen($file_path . $request->name_cv, 'r'),
                        'filename' => $file_path . $request->name_cv,
                    ],
                    [
                        'name' => 'source_id',
                        'contents' => $request->source_id
                    ],
                    [
                        'name' => 'full_name',
                        'contents' => $request->c_name
                    ],
                    [
                        'name' => 'dob',
                        'contents' => $request->c_birthdate
                    ],
                    [
                        'name' => 'gender',
                        'contents' => $request->c_gender
                    ],
                    [
                        'name' => 'religion_id',
                        'contents' => $request->c_religion
                    ],
                    [
                        'name' => 'marital_status_id',
                        'contents' => $request->c_marital
                    ],
                    [
                        'name' => 'email',
                        'contents' => $request->c_email
                    ],
                    [
                        'name' => 'phone',
                        'contents' => $request->c_phone
                    ],
                    [
                        'name' => 'job_func_id',
                        'contents' => $request->c_jobfunc
                    ],
                    [
                        'name' => 'city_id',
                        'contents' => $request->c_city
                    ],
                    [
                        'name' => 'district_id',
                        'contents' => $request->c_district
                    ],
                    [
                        'name' => 'fresh_graduate',
                        'contents' => '0'
                    ],


                ]
            ];

            $educ = $request->educations;
            if (isset($educ) && count($educ) > 0) {
                for ($i = 0; $i < count($educ); $i++) {

                    $educ_id = [
                        'name' => 'educ_id[]',
                        'contents' => $educ[$i]['c_degree']
                    ];
                    array_push($options["multipart"], $educ_id);

                    $institution_name = [
                        'name' => 'institution_name[]',
                        'contents' => $educ[$i]['c_institution']
                    ];
                    array_push($options["multipart"], $institution_name);

                    $major = [
                        'name' => 'major[]',
                        'contents' => $educ[$i]['c_major']
                    ];
                    array_push($options["multipart"], $major);

                    $gpa = [
                        'name' => 'gpa[]',
                        'contents' => $educ[$i]['c_gpa']
                    ];
                    array_push($options["multipart"], $gpa);
                }
            }

            $exp = $request->experiences;
            $still_work = 0;
            if (isset($exp) && count($exp) > 0) {
                for ($i = 0; $i < count($exp); $i++) {
                    $company_name = [
                        'name' => 'company_name[]',
                        'contents' => $exp[$i]['c_company']
                    ];
                    array_push($options["multipart"], $company_name);

                    $position = [
                        'name' => 'position[]',
                        'contents' => $exp[$i]['c_position']
                    ];
                    array_push($options["multipart"], $position);

                    $start_date = [
                        'name' => 'start_date[]',
                        'contents' => $exp[$i]['start_date']
                    ];
                    array_push($options["multipart"], $start_date);

                    if ($exp[$i]['end_date'] == null) {
                        $end_date = [
                            'name' => 'end_date[]',
                            'contents' => '0000-00-00'
                        ];
                        array_push($options["multipart"], $end_date);
                    } else {
                        $end_date = [
                            'name' => 'end_date[]',
                            'contents' => $exp[$i]['end_date']
                        ];
                        array_push($options["multipart"], $end_date);
                    }

                    if (isset($exp[$i]['c_work_here'][0]) && $exp[$i]['c_work_here'][0] == 'on') {
                        $still_work = 1;
                    } else {
                        $still_work = 0;
                    }

                    $until_now = [
                        'name' => 'until_now[]',
                        'contents' => $still_work
                    ];
                    array_push($options["multipart"], $until_now);
                }
            }

            $skills =  $request->skills;
            if (isset($skills) && count($skills) > 0) {
                for ($i = 0; $i < count($skills); $i++) {
                    // dd($skills[$i]['c_skill']);
                    $skill = [
                        'name' => 'skill[]',
                        'contents' => $skills[$i]['c_skill']
                    ];
                    array_push($options["multipart"], $skill);

                    $understanding = [
                        'name' => 'understanding[]',
                        'contents' => 5
                    ];
                    array_push($options["multipart"], $understanding);
                }
            }

            $response = Guzzle::request($url, $method, $options);


            if ($response->meta->status == 'success') {
                File::delete($file_path . $request->name_photo);
                File::delete($file_path . $request->name_cv);
            }
            return $response->meta;
        }
    }

    public function biodataPDF(Request $request)
    {
        $url = '/candidate/profile';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'candidate_id',
                    'contents' => $request->candidate_id
                ], [
                    'name' => 'full_name',
                    'contents' => $request->full_name
                ]
            ]
        ];

        $response = Guzzle::requestMika($url, $method, $options);
        $data = $response->data;

        $url_photo          = "https://assets.jobseeker.software/uploads/candidate/photo/";
        $img = getimagesize($url_photo . $data->photo);
        if (!$img) {
            $data->photo = 'no-user-image.png';
            $photo_style = 'auto 350px';
        } else {
            $width  = $img[0];
            $height = $img[1];

            if ($width > $height) {
                $photo_style = 'auto 350px';
            } else {
                $photo_style = 'cover';
            }
        }
        $data->photo_style = $photo_style;
        $canName = $data->full_name;
        $fileName = $canName . '_' . time() . '.' . 'pdf';

        $mpdf = new \Mpdf\Mpdf([
            'mode'          => 'utf-8',
            'format'        => 'A4',
            'orientation'   => 'P',
            'margin_left'   => 5,
            'margin_right'  => 5,
            'margin_top'    => 25,
            'margin_bottom' => 15,
            'margin_header' => 5,
            'margin_footer' => 5,
        ]);

        // return view('pdf.job.biodataPDF', compact('data'));

        $mpdf->defaultheaderline = 0;
        $mpdf->defaultfooterline = 0;
        $mpdf->SetHeader('<img src="https://assets.jobseeker.software/uploads/employer/logo/2023-07/1688537653-07-2023_892831f2330b7e37729de14d176390c0.png" style="float:left">');
        $mpdf->SetFooter('Hal. {PAGENO}-{nbpg}<br>MIKA/F/CHCD-HRD/006 <br>' . date('d.m.Y') . '/01');
        $mpdf->WriteHTML(view('pdf.job.biodataPDF', compact('data')));
        $mpdf->Output();
        // $mpdf->OutputHttpDownload($fileName);
    }
}
