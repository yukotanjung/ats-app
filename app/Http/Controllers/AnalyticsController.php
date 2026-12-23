<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Classes\Request\Guzzle;
use Illuminate\Support\Arr;
use stdClass;

class AnalyticsController extends Controller
{
    public function summary(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Analytics ';
            $page_description   = 'Analytics';
            $css                = config('layout.pages.summary.css');
            $jshead             = config('layout.pages.summary.js.head');
            $jsbody             = config('layout.pages.summary.js.body');
            $content            = view('pages.analytics.summary')->render();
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

    public function jobReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Job Posting Report';
            $page_description   = 'Job Posting Report';
            $css                = config('layout.pages.job-report.css');
            $jshead             = config('layout.pages.job-report.js.head');
            $jsbody             = config('layout.pages.job-report.js.body');
            $content            = view('pages.analytics.job-report')->render();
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

    public function vacancyReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Vacancy Report';
            $page_description   = 'Vacancy Report';
            $css                = config('layout.pages.vacancy-report.css');
            $jshead             = config('layout.pages.vacancy-report.js.head');
            $jsbody             = config('layout.pages.vacancy-report.js.body');
            $content            = view('pages.analytics.vacancy-report')->render();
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

    public function candidateReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Candidate Report';
            $page_description   = 'Candidate Report';
            $css                = config('layout.pages.candidate-report.css');
            $jshead             = config('layout.pages.candidate-report.js.head');
            $jsbody             = config('layout.pages.candidate-report.js.body');
            $content            = view('pages.analytics.candidate-report')->render();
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

    public function recruitmentReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Recruitment Report';
            $page_description   = 'Recruitment Report';
            $css                = config('layout.pages.recruitment-report.css');
            $jshead             = config('layout.pages.recruitment-report.js.head');
            $jsbody             = config('layout.pages.recruitment-report.js.body');
            $content            = view('pages.analytics.recruitment-report')->render();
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

    public function processReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Process & Analysis';
            $page_description   = 'Process & Analysis';
            $css                = config('layout.pages.process-report.css');
            $jshead             = config('layout.pages.process-report.js.head');
            $jsbody             = config('layout.pages.process-report.js.body');
            $content            = view('pages.analytics.process-report')->render();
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

    public function dataCandidateReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Data Kandidat';
            $page_description   = 'Report Data Kandidat';
            $css                = config('layout.pages.data-candidate-report.css');
            $jshead             = config('layout.pages.data-candidate-report.js.head');
            $jsbody             = config('layout.pages.data-candidate-report.js.body');
            $content            = view('pages.analytics.data-candidate-report')->render();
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

    public function manPowerReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Man Power';
            $page_description   = 'Report Man Power';
            $css                = config('layout.pages.man-power-report.css');
            $jshead             = config('layout.pages.man-power-report.js.head');
            $jsbody             = config('layout.pages.man-power-report.js.body');
            $content            = view('pages.analytics.man-power-report')->render();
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

    public function manPowerReportData(Request $request)
    {
        if ($request->ajax()) {
            $branch_id = session()->get('user_type') == 'S' || session()->get('user_type') == 'BR' ? session()->get('branch_id') : $request->branch_id;
            $url             = '/report/man-power-new';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'min_date',
                        'contents' => $request->min_date
                    ],
                    [
                        'name' => 'max_date',
                        'contents' => $request->max_date
                    ],
                    [
                        'name' => 'mika_type_id',
                        'contents' => $request->mika_type_id
                    ],
                    [
                        'name' => 'branch_id',
                        'contents' => $branch_id
                    ],
                    [
                        'name' => 'department_id',
                        'contents' => $request->department_id
                    ],
                    [
                        'name' => 'division_id',
                        'contents' => $request->division_id
                    ],
                    [
                        'name' => 'vacancy_id',
                        'contents' => $request->vacancy_id
                    ],
                ]
            ];
            $response = Guzzle::requestMika($url, $method, $options);

            if (!empty($response->data)) {
                $newData = array();
                foreach ($response->data as $key => $val) {
                    $month = ['01','02','03','04','05','06','07','08','09','10','11','12'];
                    $newData[$key] = [
                        'personnel_area_desc' => $val->personnel_area_desc,
                        'department_desc'     => $val->department_desc,
                        'division_desc'       => $val->division_desc,
                        'position'            => $val->position,
                    ];
                    foreach ($month as $keys => $values) {
                        $newData[$key]['standard_'.$values] = isset($val->{"$values"}) ? $val->{"$values"}->standard : 0;
                        $newData[$key]['actual_'.$values]   = isset($val->{"$values"}) ? $val->{"$values"}->actual : 0;
                        $newData[$key]['deviasi_'.$values]  = isset($val->{"$values"}) ? $val->{"$values"}->deviasi : 0;
                    }
                }
                $response->data = $newData;
            }

            return $response;
        }
    }

    public function statistikCandidateReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Statistik Kandidat';
            $page_description   = 'Report Man Power';
            $css                = config('layout.pages.statistik-candidate-report.css');
            $jshead             = config('layout.pages.statistik-candidate-report.js.head');
            $jsbody             = config('layout.pages.statistik-candidate-report.js.body');
            $content            = view('pages.analytics.statistik-candidate-report')->render();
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

    public function sourcingChannelReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Sourcing Channel';
            $page_description   = 'Report Sourcing Channel';
            $css                = config('layout.pages.sourcing-channel-report.css');
            $jshead             = config('layout.pages.sourcing-channel-report.js.head');
            $jsbody             = config('layout.pages.sourcing-channel-report.js.body');
            $content            = view('pages.analytics.sourcing-channel-report')->render();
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

    public function hasilSeleksiKeseluruhanReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Hasil Seleksi Keseluruhan';
            $page_description   = 'Report Hasil Seleksi Keseluruhan';
            $css                = config('layout.pages.hasil-seleksi-keseluruhan-report.css');
            $jshead             = config('layout.pages.hasil-seleksi-keseluruhan-report.js.head');
            $jsbody             = config('layout.pages.hasil-seleksi-keseluruhan-report.js.body');
            $content            = view('pages.analytics.hasil-seleksi-keseluruhan-report')->render();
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

    public function hasilTestBidangKerjaReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Hasil Test Bidang Kerja';
            $page_description   = 'Report Hasil Test Bidang Kerja';
            $css                = config('layout.pages.hasil-test-bidang-kerja-report.css');
            $jshead             = config('layout.pages.hasil-test-bidang-kerja-report.js.head');
            $jsbody             = config('layout.pages.hasil-test-bidang-kerja-report.js.body');
            $content            = view('pages.analytics.hasil-test-bidang-kerja-report')->render();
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

    public function hasilPsikotestReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Hasil Psikotest';
            $page_description   = 'Report Hasil Psikotest';
            $css                = config('layout.pages.hasil-psikotest-report.css');
            $jshead             = config('layout.pages.hasil-psikotest-report.js.head');
            $jsbody             = config('layout.pages.hasil-psikotest-report.js.body');
            $content            = view('pages.analytics.hasil-psikotest-report')->render();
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

    public function hasilInterviewReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Hasil Interview';
            $page_description   = 'Report Hasil Interview';
            $css                = config('layout.pages.hasil-interview-report.css');
            $jshead             = config('layout.pages.hasil-interview-report.js.head');
            $jsbody             = config('layout.pages.hasil-interview-report.js.body');
            $content            = view('pages.analytics.hasil-interview-report')->render();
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

    public function hasilNegosiasiGajiReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Hasil Negosiasi Gaji';
            $page_description   = 'Report Hasil Negosiasi Gaji';
            $css                = config('layout.pages.hasil-negosiasi-gaji-report.css');
            $jshead             = config('layout.pages.hasil-negosiasi-gaji-report.js.head');
            $jsbody             = config('layout.pages.hasil-negosiasi-gaji-report.js.body');
            $content            = view('pages.analytics.hasil-negosiasi-gaji-report')->render();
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

    public function hasilBackgroundCheckReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Hasil Background Check';
            $page_description   = 'Report Hasil Background Check';
            $css                = config('layout.pages.hasil-background-check-report.css');
            $jshead             = config('layout.pages.hasil-background-check-report.js.head');
            $jsbody             = config('layout.pages.hasil-background-check-report.js.body');
            $content            = view('pages.analytics.hasil-background-check-report')->render();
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

    public function hasilMCUReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Hasil MCU';
            $page_description   = 'Report Hasil MCU';
            $css                = config('layout.pages.hasil-mcu-report.css');
            $jshead             = config('layout.pages.hasil-mcu-report.js.head');
            $jsbody             = config('layout.pages.hasil-mcu-report.js.body');
            $content            = view('pages.analytics.hasil-mcu-report')->render();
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

    public function penerimaanKaryawanReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Penerimaan Karyawan';
            $page_description   = 'Report Penerimaan Karyawan';
            $css                = config('layout.pages.penerimaan-karyawan-report.css');
            $jshead             = config('layout.pages.penerimaan-karyawan-report.js.head');
            $jsbody             = config('layout.pages.penerimaan-karyawan-report.js.body');
            $content            = view('pages.analytics.penerimaan-karyawan-report')->render();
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

    public function slaEmployee(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report SLA Karyawan';
            $page_description   = 'Report SLA Karyawan';
            $css                = config('layout.pages.sla-karyawan.css');
            $jshead             = config('layout.pages.sla-karyawan.js.head');
            $jsbody             = config('layout.pages.sla-karyawan.js.body');
            $content            = view('pages.analytics.sla-karyawan')->render();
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

    public function pemenuhanKaryawanReport(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Report Pemenuhan Karyawan';
            $page_description   = 'Report Pemenuhan Karyawan';
            $css                = config('layout.pages.sla-pemenuhan-karyawan.css');
            $jshead             = config('layout.pages.sla-pemenuhan-karyawan.js.head');
            $jsbody             = config('layout.pages.sla-pemenuhan-karyawan.js.body');
            $content            = view('pages.analytics.pemenuhan-karyawan-report')->render();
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

    public function pemenuhanKaryawanRekap(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Rekap Pemenuhan Karyawan';
            $page_description   = 'Rekap Pemenuhan Karyawan';
            $css                = config('layout.pages.rekap-sla-pemenuhan-karyawan.css');
            $jshead             = config('layout.pages.rekap-sla-pemenuhan-karyawan.js.head');
            $jsbody             = config('layout.pages.rekap-sla-pemenuhan-karyawan.js.body');
            $content            = view('pages.analytics.pemenuhan-karyawan-rekap')->render();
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

    public function pemenuhanKaryawanRekapData(Request $request)
    {
        if ($request->ajax()) {
            $url             = '/report/sla-rekap';
            $method          = 'POST';
            $options         = [
                'multipart' => [
                    [
                        'name' => 'min_date',
                        'contents' => $request->min_date
                    ],
                    [
                        'name' => 'max_date',
                        'contents' => $request->max_date
                    ],
                    [
                        'name' => 'branch_id',
                        'contents' => $request->branch_id
                    ],
                    [
                        'name' => 'vacancy_id',
                        'contents' => $request->vacancy_id
                    ],
                    [
                        'name' => 'mika_type_id',
                        'contents' => $request->mika_type_id
                    ],
                    [
                        'name' => 'id_user',
                        'contents' => $request->id_user
                    ],
                ]
            ];
            $response = Guzzle::requestMika($url, $method, $options);
            if (!empty($response->data)) {
                $newData = array();
                foreach ($response->data as $val) {
                    $arrIndikator = array(
                        'Total Permintaan Karyawan (FPTK)',
                        'Total Penerimaan Karyawan (Hiring)',
                        'Total Pemenuhan Karyawan Sesuai SLA',
                        'Total Pemenuhan Karyawan Tidak Sesuai SLA',
                        '% Pemenuhan Sesuai SLA',
                        '% Pemenuhan Tidak Sesuai SLA',
                    );

                    for ($i = 0; $i <= 5; $i++) {
                        $data =  new stdClass();

                        $data->branch       = $val->personnel_area_desc;
                        $data->name         = $val->name;
                        $data->indikator    = $arrIndikator[$i];

                        if ($i == 0) {
                            foreach ($val->fptk as $key => $value) {
                                $data->{$key} = $value;
                            }
                        } else if ($i == 1) {
                            foreach ($val->hiring as $key => $value) {
                                $data->{$key} = $value;
                            }
                        } else if ($i == 2) {
                            foreach ($val->fit as $key => $value) {
                                $data->{$key} = $value;
                            }
                        } else if ($i == 3) {
                            foreach ($val->unfit as $key => $value) {
                                $data->{$key} = $value;
                            }
                        } else if ($i == 4) {
                            foreach ($val->fitPercentage as $key => $value) {
                                $data->{$key} = $value == 0 ? $value : $value . "%";
                            }
                        } else if ($i == 5) {
                            foreach ($val->unfitPercentage as $key => $value) {
                                $data->{$key} = $value == 0 ? $value : $value . "%";
                            }
                        }

                        $data->remark = "";
                        $newData[] = $data;
                    }

                    $dataNull =  new stdClass();

                    $dataNull->branch       = "";
                    $dataNull->name         = "";
                    $dataNull->indikator    = "";

                    foreach ($val->fptk as $key => $value) {
                        $dataNull->{$key} = "";
                    }

                    $dataNull->remark = "";
                    $newData[] = $dataNull;
                }
                $response->data = $newData;
            }

            return $response;
        }
    }

    public function evaluasiProsesRekrutmenRekap(Request $request)
    {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Rekap Evaluasi Proses Rekrutmen';
            $page_description   = 'Rekap Evaluasi Proses Rekrutmen';
            $css                = config('layout.pages.evaluasi-proses-rekrutmen-rekap.css');
            $jshead             = config('layout.pages.evaluasi-proses-rekrutmen-rekap.js.head');
            $jsbody             = config('layout.pages.evaluasi-proses-rekrutmen-rekap.js.body');
            $content            = view('pages.analytics.evaluasi-proses-rekrutmen-rekap')->render();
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

    // public function standarAktualMPPReport(Request $request) {
    //     if (isset($request->active) && $request->active == '1') {
    //         $page_title         = config('app.name') . ' | Report Standar vs Aktual MPP';
    //         $page_description   = 'Report Standar vs Aktual MPP';
    //         $css                = config('layout.pages.standar-aktual-mpp-report.css');
    //         $jshead             = config('layout.pages.standar-aktual-mpp-report.js.head');
    //         $jsbody             = config('layout.pages.standar-aktual-mpp-report.js.body');
    //         $content            = view('pages.analytics.standar-aktual-mpp-report')->render();
    //         $data = [
    //             'page_title' => $page_title,
    //             'page_description' => $page_description,
    //             'css' => $css,
    //             'js' => [
    //                 'head' => $jshead,
    //                 'body' => $jsbody,
    //             ],
    //             'content' => $content,
    //         ];

    //         return $data;
    //     } else {
    //         return view('layout.default');
    //     }
    // }


    // public function ratioKonversiRateReport(Request $request) {
    //     if (isset($request->active) && $request->active == '1') {
    //         $page_title         = config('app.name') . ' | Report Ratio & Konversi Rate';
    //         $page_description   = 'Report Ratio & Konversi Rate';
    //         $css                = config('layout.pages.ratio-konversi-rate-report.css');
    //         $jshead             = config('layout.pages.ratio-konversi-rate-report.js.head');
    //         $jsbody             = config('layout.pages.ratio-konversi-rate-report.js.body');
    //         $content            = view('pages.analytics.ratio-konversi-rate-report')->render();
    //         $data = [
    //             'page_title' => $page_title,
    //             'page_description' => $page_description,
    //             'css' => $css,
    //             'js' => [
    //                 'head' => $jshead,
    //                 'body' => $jsbody,
    //             ],
    //             'content' => $content,
    //         ];

    //         return $data;
    //     } else {
    //         return view('layout.default');
    //     }
    // }
}
