<?php

namespace App\Http\Controllers;

use App\Classes\Request\Guzzle;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;


class ExportController extends Controller
{
    // Job
    public function fptkReport(Request $request) {
        $url          = '/job/print-fptk';
        $method       = 'POST';
        $options      = [
            'form_params' => [
                'vacancy_id' => $request->vacancy_id
                // 'vacancy_id' => 325863
            ]
        ];

        $response = Guzzle::requestMika($url, $method, $options);

        if ($response->meta->code == 200) {
            if ($response->data) {
                $filename = $response->data->fptk->fptk_number;
                $layout = 'pdf.job.fptk';

                Helper::exportDataPDF($response->data, $filename, $layout);
            } else {
                $response->meta = [
                    'code' => '444',
                    'message' => 'Requested data is not found!',
                    'status' => 'error'
                ];
            }
        }

        return $response->meta;
    }

    // Candidate


    // Process


    // Report
    public function excelJobPostingReport(Request $request) {
        $url          = '/report/job-posting';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name' => 'min_date',
                    'contents' => $request->min_date
                ],
                [
                    'name' => 'max_date',
                    'contents' => $request->max_date
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            if ($response->data && count($response->data) > 0) {
                $spreadsheet = new Spreadsheet();
                $sheet       = $spreadsheet->getActiveSheet();
                $list        = $response->data;
                $filename    = 'Report_Job_Posting_' . time();
                $max_col     = 'H';

                $sheet->setCellValue('A1', 'No');
                $sheet->setCellValue('B1', 'Publish Date');
                $sheet->setCellValue('C1', 'Vacancy');
                $sheet->setCellValue('D1', 'Job Function');
                $sheet->setCellValue('E1', 'Viewer');
                $sheet->setCellValue('F1', 'Apply');
                $sheet->setCellValue('G1', 'Application Ratio');
                $sheet->setCellValue('H1', 'Duration');

                $i = 2;
                foreach ($list as $key => $value) {
                    $sheet->setCellValue('A' . $i, $key+1);
                    $sheet->setCellValue('B' . $i, date('Y-m-d', strtotime($value->publish_date)));
                    $sheet->setCellValue('C' . $i, $value->vacancy_name);
                    $sheet->setCellValue('D' . $i, $value->job_func_desc);
                    $sheet->setCellValue('E' . $i, $value->total_view);
                    $sheet->setCellValue('F' . $i, $value->total_apply);
                    $sheet->setCellValue('G' . $i, ($value->application_ratio ? (int) $value->application_ratio : '0') . '%');
                    $sheet->setCellValue('H' . $i, $value->duration . ' day(s)');

                    $i++;
                }

                $spreadsheet->getActiveSheet()->getStyle("A1:H1")->getFont()->setBold(true);
                foreach(range('A','H') as $columnID) {
                    $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                }

                Helper::exportDataExcel($spreadsheet, $sheet, $max_col, $i, $filename);
            } else {
                $response->meta = [
                    'code' => '444',
                    'message' => 'Requested data is not found!',
                    'status' => 'error'
                ];
            }
        }

        return $response->meta;
    }

    public function pdfJobPostingReport(Request $request) {
        $url          = '/report/job-posting';
        $method       = 'POST';
        $options      = [
            'multipart' => [
                [
                    'name' => 'min_date',
                    'contents' => $request->min_date
                ],
                [
                    'name' => 'max_date',
                    'contents' => $request->max_date
                ]
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        if ($response->meta->code == 200) {
            if ($response->data && count($response->data) > 0) {
                $filename = 'Report_Job_Posting_' . time();
                $layout = 'pdf.analytics.job-posting-report';
                $data = $response->data;

                Helper::exportDataPDF($data, $filename, $layout);
            } else {
                $response->meta = [
                    'code' => '444',
                    'message' => 'Requested data is not found!',
                    'status' => 'error'
                ];
            }
        }

        return $response->meta;
    }

    public function excelManPowerReport(Request $request) {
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
                        'contents' => $request->branch_id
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
            if ($response->meta->code == 200) {
              if ($response->data & count($response->data) > 0) {
                  //! Data Baru yang telah di olah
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
                  $spreadsheet = new Spreadsheet();
                  $sheet       = $spreadsheet->getActiveSheet();
                  $list        = $newData;
                  $filename    = 'Report_Man_Power' . time();
                  $max_col     = 'AN';

                  // column yang di delete
                  $idColumn    = explode(',', $request->month);
                  $idMonth     = [4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39];
                  $columnDelete = array_merge(array_diff($idColumn, $idMonth), array_diff($idMonth, $idColumn));

                  $sheet->mergeCells('A1:A2');
                  $sheet->setCellValue('A1', 'Agrinesia');
                  $sheet->mergeCells('B1:B2');
                  $sheet->setCellValue('B1', 'Job Function');
                  $sheet->mergeCells('C1:C2');
                  $sheet->setCellValue('C1', 'Departement');
                  $sheet->mergeCells('D1:D2');
                  $sheet->setCellValue('D1', 'Bagian');

                  // Januari
                  $sheet->mergeCells('E1:G1');
                  $sheet->setCellValue('E1', 'Januari 2023');
                  $sheet->setCellValue('E2', 'std MPP');
                  $sheet->setCellValue('F2', 'Aktual MPP');
                  $sheet->setCellValue('G2', 'Deviasi');

                  // Februari
                  $sheet->mergeCells('H1:J1');
                  $sheet->setCellValue('H1', 'February 2023');
                  $sheet->setCellValue('H2', 'std MPP');
                  $sheet->setCellValue('I2', 'Aktual MPP');
                  $sheet->setCellValue('J2', 'Deviasi');

                  // Maret
                  $sheet->mergeCells('K1:M1');
                  $sheet->setCellValue('K1', 'Maret 2023');
                  $sheet->setCellValue('K2', 'std MPP');
                  $sheet->setCellValue('L2', 'Aktual MPP');
                  $sheet->setCellValue('M2', 'Deviasi');

                  // April
                  $sheet->mergeCells('N1:P1');
                  $sheet->setCellValue('N1', 'April 2023');
                  $sheet->setCellValue('N2', 'std MPP');
                  $sheet->setCellValue('O2', 'Aktual MPP');
                  $sheet->setCellValue('P2', 'Deviasi');

                  // Mei
                  $sheet->mergeCells('Q1:S1');
                  $sheet->setCellValue('Q1', 'Mei 2023');
                  $sheet->setCellValue('Q2', 'std MPP');
                  $sheet->setCellValue('R2', 'Aktual MPP');
                  $sheet->setCellValue('S2', 'Deviasi');

                  // Juni
                  $sheet->mergeCells('T1:V1');
                  $sheet->setCellValue('T1', 'Juni 2023');
                  $sheet->setCellValue('T2', 'std MPP');
                  $sheet->setCellValue('U2', 'Aktual MPP');
                  $sheet->setCellValue('V2', 'Deviasi');

                  // Juli
                  $sheet->mergeCells('W1:Y1');
                  $sheet->setCellValue('W1', 'Juli 2023');
                  $sheet->setCellValue('W2', 'std MPP');
                  $sheet->setCellValue('X2', 'Aktual MPP');
                  $sheet->setCellValue('Y2', 'Deviasi');

                  // August
                  $sheet->mergeCells('Z1:AB1');
                  $sheet->setCellValue('Z1', 'Agustus 2023');
                  $sheet->setCellValue('Z2', 'std MPP');
                  $sheet->setCellValue('AA2', 'Aktual MPP');
                  $sheet->setCellValue('AB2', 'Deviasi');

                  // Sept
                  $sheet->mergeCells('AC1:AE1');
                  $sheet->setCellValue('AC1', 'September 2023');
                  $sheet->setCellValue('AC2', 'std MPP');
                  $sheet->setCellValue('AD2', 'Aktual MPP');
                  $sheet->setCellValue('AE2', 'Deviasi');

                  // Oktober
                  $sheet->mergeCells('AF1:AH1');
                  $sheet->setCellValue('AF1', 'Oktober 2023');
                  $sheet->setCellValue('AF2', 'std MPP');
                  $sheet->setCellValue('AG2', 'Aktual MPP');
                  $sheet->setCellValue('AH2', 'Deviasi');

                  // Nov
                  $sheet->mergeCells('AI1:AK1');
                  $sheet->setCellValue('AI1', 'November 2023');
                  $sheet->setCellValue('AI2', 'std MPP');
                  $sheet->setCellValue('AJ2', 'Aktual MPP');
                  $sheet->setCellValue('AK2', 'Deviasi');

                  // Des
                  $sheet->mergeCells('AL1:AN1');
                  $sheet->setCellValue('AL1', 'Desember 2023');
                  $sheet->setCellValue('AL2', 'std MPP');
                  $sheet->setCellValue('AM2', 'Aktual MPP');
                  $sheet->setCellValue('AN2', 'Deviasi');

                  $i = 3;
                  foreach ($list as $key => $value) {
                      $sheet->setCellValue('A' . $i, $value["personnel_area_desc"]);
                      $sheet->setCellValue('B' . $i, html_entity_decode($value["position"]));
                      $sheet->setCellValue('C' . $i, $value["department_desc"] ? html_entity_decode($value["department_desc"]) : '-');
                      $sheet->setCellValue('D' . $i, $value["division_desc"] ? html_entity_decode($value["division_desc"]) : '-');

                      $sheet->setCellValue('E' . $i, $value["standard_01"]);
                      $sheet->setCellValue('F' . $i, $value["actual_01"]);
                      $sheet->setCellValue('G' . $i, $value["deviasi_01"]);

                      $sheet->setCellValue('H' . $i, $value["standard_02"]);
                      $sheet->setCellValue('I' . $i, $value["actual_02"]);
                      $sheet->setCellValue('J' . $i, $value["deviasi_02"]);

                      $sheet->setCellValue('K' . $i, $value["standard_03"]);
                      $sheet->setCellValue('L' . $i, $value["actual_03"]);
                      $sheet->setCellValue('M' . $i, $value["deviasi_03"]);

                      $sheet->setCellValue('N' . $i, $value["standard_04"]);
                      $sheet->setCellValue('O' . $i, $value["actual_04"]);
                      $sheet->setCellValue('P' . $i, $value["deviasi_04"]);

                      $sheet->setCellValue('Q' . $i, $value["standard_05"]);
                      $sheet->setCellValue('R' . $i, $value["actual_05"]);
                      $sheet->setCellValue('S' . $i, $value["deviasi_05"]);

                      $sheet->setCellValue('T' . $i, $value["standard_06"]);
                      $sheet->setCellValue('U' . $i, $value["actual_06"]);
                      $sheet->setCellValue('V' . $i, $value["deviasi_06"]);

                      $sheet->setCellValue('W' . $i, $value["standard_07"]);
                      $sheet->setCellValue('X' . $i, $value["actual_07"]);
                      $sheet->setCellValue('Y' . $i, $value["deviasi_07"]);

                      $sheet->setCellValue('Z' . $i, $value["standard_08"]);
                      $sheet->setCellValue('AA' . $i, $value["actual_08"]);
                      $sheet->setCellValue('AB' . $i, $value["deviasi_08"]);

                      $sheet->setCellValue('AC' . $i, $value["standard_09"]);
                      $sheet->setCellValue('AD' . $i, $value["actual_09"]);
                      $sheet->setCellValue('AE' . $i, $value["deviasi_09"]);

                      $sheet->setCellValue('AF' . $i, $value["standard_10"]);
                      $sheet->setCellValue('AG' . $i, $value["actual_10"]);
                      $sheet->setCellValue('AH' . $i, $value["deviasi_10"]);

                      $sheet->setCellValue('AI' . $i, $value["standard_11"]);
                      $sheet->setCellValue('AJ' . $i, $value["actual_11"]);
                      $sheet->setCellValue('AK' . $i, $value["deviasi_11"]);

                      $sheet->setCellValue('AL' . $i, $value["standard_12"]);
                      $sheet->setCellValue('AM' . $i, $value["actual_12"]);
                      $sheet->setCellValue('AN' . $i, $value["deviasi_12"]);

                      $i++;
                  }

                  // ? FOOTER
                  // $sheet->setCellValue('A' . $i, "Grand Total :");

                  //! DELETE WHEN NEED FILTER
                  // rsort($columnDelete);

                  // foreach ($columnDelete as $columnIndex) {
                  //     $sheet->removeColumnByIndex($columnIndex + 1); // 1-based index
                  // }

                  $spreadsheet->getActiveSheet()->getStyle("A1:AN2")->getFont()->setBold(true);

                  $spreadsheet->getActiveSheet()->getStyle("A1:AN2")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                  $spreadsheet->getActiveSheet()->getStyle("A1:AN2")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                  // foreach(range('A','G') as $columnID) {
                  //     $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                  // }

                  for ($col = 'A'; $col !== 'AM'; $col++) {
                    // Mengatur lebar kolom otomatis
                    $spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
                }


                  $filepath = public_path('assets/temp/' . $filename . '.xlsx'); // Buat path file di direktori public

                  $writer = new Xlsx($spreadsheet);
                  $writer->save($filepath);

                  // Buat URL ke file yang disimpan di direktori public
                  $fileUrl = asset('assets/temp/' . $filename . '.xlsx');

                  $response->meta = [
                    'code' => '200',
                    'data' => $fileUrl,
                  ];


                  // Helper::exportDataExcel($spreadsheet, $sheet, $max_col, $i, $filename);

              } else {
                $response->meta = [
                  'code' => '444',
                  'message' => 'Requested data is not found!',
                  'status' => 'error'
                ];
              }
            };

            return $response->meta;
        }
    }

    public function excelSourcingReport(Request $request) {
        if ($request->ajax()) {
            $branch_id = session()->get('user_type') == 'S' || session()->get('user_type') == 'BR' ? session()->get('branch_id') : $request->branch_id;
            $url             = '/report/sourcing';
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
                    [
                      'name' => 'source_id',
                      'contents' => $request->source_id
                    ],
                ]
            ];

            $response = Guzzle::requestMika($url, $method, $options);
            if ($response->meta->code == 200) {
              if ($response->data & count($response->data) > 0) {

                  $spreadsheet = new Spreadsheet();
                  $sheet       = $spreadsheet->getActiveSheet();
                  $list        = $response->data;
                  $filename    = 'Report_Sourcing_Channel' . time();
                  $max_col     = 'AD';

                  // column yang di delete
                  $idColumn    = explode(',', $request->month);
                  $idMonth     = [4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39];
                  $columnDelete = array_merge(array_diff($idColumn, $idMonth), array_diff($idMonth, $idColumn));

                  $sheet->mergeCells('A1:A3');
                  $sheet->setCellValue('A1', 'No.');
                  $sheet->mergeCells('B1:B3');
                  $sheet->setCellValue('B1', 'Agrinesia');
                  $sheet->mergeCells('C1:C3');
                  $sheet->setCellValue('C1', 'Job Vacancy');
                  $sheet->mergeCells('D1:D3');
                  $sheet->setCellValue('D1', 'Kode Job Vacancy');
                  $sheet->mergeCells('E1:E3');
                  $sheet->setCellValue('E1', 'Total Pelamar');

                  $sheet->mergeCells('F1:AC1');
                  $sheet->setCellValue('F1', 'Sumber Sourcing');

                  $sheet->mergeCells('F2:G2');
                  $sheet->setCellValue('F2', 'Web Karir');
                  $sheet->setCellValue('F3', 'jml');
                  $sheet->setCellValue('G3', 'Prosentase');

                  $sheet->mergeCells('H2:I2');
                  $sheet->setCellValue('H2', 'Portal Job Street');
                  $sheet->setCellValue('H3', 'jml');
                  $sheet->setCellValue('I3', 'Prosentase');

                  $sheet->mergeCells('J2:K2');
                  $sheet->setCellValue('J2', 'Portal LinkedIn');
                  $sheet->setCellValue('J3', 'jml');
                  $sheet->setCellValue('K3', 'Prosentase');

                  $sheet->mergeCells('L2:M2');
                  $sheet->setCellValue('L2', 'Portal Jobs DB');
                  $sheet->setCellValue('L3', 'jml');
                  $sheet->setCellValue('M3', 'Prosentase');

                  $sheet->mergeCells('N2:O2');
                  $sheet->setCellValue('N2', 'Portal Jobseeker');
                  $sheet->setCellValue('N3', 'jml');
                  $sheet->setCellValue('O3', 'Prosentase');

                  $sheet->mergeCells('P2:Q2');
                  $sheet->setCellValue('P2', 'Campus Hiring');
                  $sheet->setCellValue('P3', 'jml');
                  $sheet->setCellValue('Q3', 'Prosentase');

                  $sheet->mergeCells('R2:S2');
                  $sheet->setCellValue('R2', 'Referensi');
                  $sheet->setCellValue('R3', 'jml');
                  $sheet->setCellValue('S3', 'Prosentase');

                  $sheet->mergeCells('T2:U2');
                  $sheet->setCellValue('T2', 'Social Media');
                  $sheet->setCellValue('T3', 'jml');
                  $sheet->setCellValue('U3', 'Prosentase');

                  $sheet->mergeCells('V2:W2');
                  $sheet->setCellValue('V2', 'Group Komunital');
                  $sheet->setCellValue('V3', 'jml');
                  $sheet->setCellValue('W3', 'Prosentase');

                  $sheet->mergeCells('X2:Y2');
                  $sheet->setCellValue('X2', 'Messanger Service');
                  $sheet->setCellValue('X3', 'jml');
                  $sheet->setCellValue('Y3', 'Prosentase');

                  $sheet->mergeCells('Z2:AA2');
                  $sheet->setCellValue('Z2', 'Brosur/Flayer');
                  $sheet->setCellValue('Z3', 'jml');
                  $sheet->setCellValue('AA2', 'Prosentase');

                  $sheet->mergeCells('AB2:AC2');
                  $sheet->setCellValue('AB2', 'Job Fair');
                  $sheet->setCellValue('AB3', 'jml');
                  $sheet->setCellValue('AC3', 'Prosentase');

                  $sheet->mergeCells('AD1:AD3');
                  $sheet->setCellValue('AD1', 'Total Prosentase');

                  function porsentase($data, $total) {
                      $persen = $data / $total * 100;

                      if ($data > 0) {
                          return ceil($persen);
                      } else {
                          return 0;
                      }
                  };

                  $i = 4;
                  $total_pelamar = 0;

                  $total_mika = 0;
                  $total_jobstreet = 0;
                  $total_linkedin = 0;
                  $total_jobsdb = 0;
                  $total_jobseeker = 0;
                  $total_campus = 0;
                  $total_reference = 0;
                  $total_sosmed = 0;
                  $total_komunitas = 0;
                  $total_messanger = 0;
                  $total_brosur = 0;
                  $total_jobfair = 0;

                  foreach ($list as $key => $value) {
                      $total_pelamar += $value->total_apply;
                      $total_mika += $value->total_apply_mika;
                      $total_jobstreet += $value->total_apply_jobstreet;
                      $total_linkedin += $value->total_apply_linkedin;
                      $total_jobsdb += $value->total_apply_jobsdb;
                      $total_jobseeker += $value->total_apply_jobseeker;
                      $total_campus += $value->total_apply_campus;
                      $total_reference += $value->total_apply_referensi;
                      $total_sosmed += $value->total_apply_sosmed;
                      $total_komunitas += $value->total_apply_komunitas;
                      $total_messanger += $value->total_apply_messanger;
                      $total_brosur += $value->total_apply_brosur;
                      $total_jobfair += $value->total_apply_jobfair;

                      $sheet->setCellValue('A' . $i, $key + 1);
                      $sheet->setCellValue('B' . $i, $value->personnel_area_desc);
                      $sheet->setCellValue('C' . $i, $value->vacancy_name);
                      $sheet->setCellValue('D' . $i, $value->code);
                      $sheet->setCellValue('E' . $i, $value->total_apply);

                      $sheet->setCellValue('F' . $i, $value->total_apply_mika);
                      $sheet->setCellValue('G' . $i, porsentase($value->total_apply_mika, $value->total_apply) . "%");

                      $sheet->setCellValue('H' . $i, $value->total_apply_jobstreet);
                      $sheet->setCellValue('I' . $i, porsentase($value->total_apply_jobstreet, $value->total_apply) . "%");

                      $sheet->setCellValue('J' . $i, $value->total_apply_linkedin);
                      $sheet->setCellValue('K' . $i, porsentase($value->total_apply_linkedin, $value->total_apply) . "%");

                      $sheet->setCellValue('L' . $i, $value->total_apply_jobsdb);
                      $sheet->setCellValue('M' . $i, porsentase($value->total_apply_jobsdb, $value->total_apply) . "%");

                      $sheet->setCellValue('N' . $i, $value->total_apply_jobseeker);
                      $sheet->setCellValue('O' . $i, porsentase($value->total_apply_jobseeker, $value->total_apply) . "%");

                      $sheet->setCellValue('P' . $i, $value->total_apply_campus);
                      $sheet->setCellValue('Q' . $i, porsentase($value->total_apply_campus, $value->total_apply) . "%");

                      $sheet->setCellValue('R' . $i, $value->total_apply_referensi);
                      $sheet->setCellValue('S' . $i, porsentase($value->total_apply_referensi, $value->total_apply) . "%");

                      $sheet->setCellValue('T' . $i, $value->total_apply_sosmed);
                      $sheet->setCellValue('U' . $i, porsentase($value->total_apply_sosmed, $value->total_apply) . "%");

                      $sheet->setCellValue('V' . $i, $value->total_apply_komunitas);
                      $sheet->setCellValue('W' . $i, porsentase($value->total_apply_komunitas, $value->total_apply) . "%");

                      $sheet->setCellValue('X' . $i, $value->total_apply_messanger);
                      $sheet->setCellValue('Y' . $i, porsentase($value->total_apply_messanger, $value->total_apply) . "%");

                      $sheet->setCellValue('Z' . $i, $value->total_apply_brosur);
                      $sheet->setCellValue('AA' . $i, porsentase($value->total_apply_brosur, $value->total_apply) . "%");

                      $sheet->setCellValue('AB' . $i, $value->total_apply_jobfair);
                      $sheet->setCellValue('AC' . $i, porsentase($value->total_apply_jobfair, $value->total_apply) . "%");

                      $sheet->setCellValue('AD' . $i, "100%");

                      $i++;
                  }

                  // ? FOOTER
                  $sheet->setCellValue('A' . $i, "Grand Total :");
                  $sheet->setCellValue('E' . $i, $total_pelamar);
                  $sheet->setCellValue('F' . $i, $total_mika);
                  $sheet->setCellValue('G' . $i, porsentase($total_mika, $total_pelamar) . '%');
                  $sheet->setCellValue('H' . $i, $total_jobstreet);
                  $sheet->setCellValue('I' . $i, porsentase($total_jobstreet, $total_pelamar) . '%');
                  $sheet->setCellValue('J' . $i, $total_linkedin);
                  $sheet->setCellValue('K' . $i, porsentase($total_linkedin, $total_pelamar) . '%');
                  $sheet->setCellValue('L' . $i, $total_jobsdb);
                  $sheet->setCellValue('M' . $i, porsentase($total_jobsdb, $total_pelamar) . '%');
                  $sheet->setCellValue('N' . $i, $total_jobseeker);
                  $sheet->setCellValue('O' . $i, porsentase($total_jobseeker, $total_pelamar) . '%');
                  $sheet->setCellValue('P' . $i, $total_campus);
                  $sheet->setCellValue('Q' . $i, porsentase($total_campus, $total_pelamar) . '%');
                  $sheet->setCellValue('R' . $i, $total_reference);
                  $sheet->setCellValue('S' . $i, porsentase($total_reference, $total_pelamar) . '%');
                  $sheet->setCellValue('T' . $i, $total_sosmed);
                  $sheet->setCellValue('U' . $i, porsentase($total_sosmed, $total_pelamar) . '%');
                  $sheet->setCellValue('V' . $i, $total_komunitas);
                  $sheet->setCellValue('W' . $i, porsentase($total_komunitas, $total_pelamar) . '%');
                  $sheet->setCellValue('X' . $i, $total_messanger);
                  $sheet->setCellValue('Y' . $i, porsentase($total_messanger, $total_pelamar) . '%');
                  $sheet->setCellValue('Z' . $i, $total_brosur);
                  $sheet->setCellValue('AA' . $i, porsentase($total_brosur, $total_pelamar) . '%');
                  $sheet->setCellValue('AB' . $i, $total_jobfair);
                  $sheet->setCellValue('AC' . $i, porsentase($total_jobfair, $total_pelamar) . '%');
                  $sheet->setCellValue('AD' . $i, "100%");


                  // DELETE WHEN NEED FILTER
                  // rsort($columnDelete);

                  // foreach ($columnDelete as $columnIndex) {
                  //     $sheet->removeColumnByIndex($columnIndex + 1); // 1-based index
                  // }

                  $spreadsheet->getActiveSheet()->getStyle("A1:AD3")->getFont()->setBold(true);
                  $spreadsheet->getActiveSheet()->getStyle("A1:AD3")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                  $spreadsheet->getActiveSheet()->getStyle("A1:AD3")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                  $spreadsheet->getActiveSheet()->getStyle("A" . $i . ":AD" . $i)->getFont()->setBold(true);
                  $spreadsheet->getActiveSheet()->getStyle("E4:AD" . $i)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                  $spreadsheet->getActiveSheet()->getStyle("E4:AD" . $i)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                  // foreach(range('A','Z') as $columnID) {
                  //     $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                  // };

                  for ($col = 'A'; $col !== 'AE'; $col++) {
                      // Mengatur lebar kolom otomatis
                      $spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
                  }


                  $filepath = public_path('assets/temp/' . $filename . '.xlsx'); // Buat path file di direktori public

                  $writer = new Xlsx($spreadsheet);
                  $writer->save($filepath);

                  // Buat URL ke file yang disimpan di direktori public
                  $fileUrl = asset('assets/temp/' . $filename . '.xlsx');

                  $response->meta = [
                    'code' => '200',
                    'data' => $fileUrl,
                  ];


                  // Helper::exportDataExcel($spreadsheet, $sheet, $max_col, $i, $filename);

              } else {
                $response->meta = [
                  'code' => '444',
                  'message' => 'Requested data is not found!',
                  'status' => 'error'
                ];
              }
            };

            return $response->meta;
        }
    }

    public function excelCandidateReport(Request $request) {
        if ($request->ajax()) {
            $branch_id = session()->get('user_type') == 'S' || session()->get('user_type') == 'BR' ? session()->get('branch_id') : $request->branch_id;
            $url             = '/candidate/management';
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
                        'name' => 'search',
                        'contents' => $request->search
                    ],
                    [
                        'name' => 'type',
                        'contents' => $request->type
                    ],
                    [
                        'name' => 'branch_id',
                        'contents' => $request->branch_id
                    ],
                    [
                        'name' => 'department_id ',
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
                    [
                      'name' => 'filter',
                      'contents' => $request->filter
                    ],
                    [
                      'name' => 'status',
                      'contents' => $request->status
                    ],
                    [
                      'name' => 'gender',
                      'contents' => $request->gender
                    ],
                    [
                      'name' => 'educ',
                      'contents' => $request->educ
                    ],
                    [
                      'name' => 'major',
                      'contents' => $request->major
                    ],
                    [
                      'name' => 'religion_id',
                      'contents' => $request->religion_id
                    ],
                    [
                      'name' => 'city_id',
                      'contents' => $request->city_id
                    ],
                    [
                      'name' => 'start',
                      'contents' => $request->start
                    ],
                    [
                      'name' => 'length',
                      'contents' => $request->length
                    ],
                ]
            ];

            $response = Guzzle::requestMika($url, $method, $options);
            if ($response->meta->code == 200) {
              if ($response->data & count($response->data) > 0) {

                  $spreadsheet = new Spreadsheet();
                  $sheet       = $spreadsheet->getActiveSheet();
                  $list        = $response->data;
                  $filename    = 'Report_Candidate_Management' . time();
                  $max_col     = 'M';

                  $sheet->setCellValue('A1', 'Candidate Name');
                  $sheet->setCellValue('B1', 'Email');
                  $sheet->setCellValue('C1', 'Match Percentage');
                  $sheet->setCellValue('D1', 'FPTK Number');
                  $sheet->setCellValue('E1', 'Vacancy');
                  $sheet->setCellValue('F1', 'Position');
                  $sheet->setCellValue('G1', 'Directorate');
                  $sheet->setCellValue('H1', 'Department');
                  $sheet->setCellValue('I1', 'Division');
                  $sheet->setCellValue('J1', 'Section');
                  $sheet->setCellValue('K1', 'Agrinesia');
                  $sheet->setCellValue('L1', 'Source');
                  $sheet->setCellValue('M1', 'Status');

                  $i = 2;
                  foreach ($list as $key => $value) {
                      $apply_status;
                      switch ($value->apply_status) {
                        case 'h':
                            $apply_status = 'Hired';
                            break ;
                        case 'r':
                        case 'ra':
                            $apply_status = 'Failed';
                            break;
                        case 'i':
                        case 'l':
                            $apply_status = 'Lock';
                            break;
                        case 's':
                            $apply_status = 'Shortlist';
                            break;
                        default:
                            $apply_status = 'Open';
                            break;
                      }

                      $sheet->setCellValue('A' . $i, $value->full_name);
                      $sheet->setCellValue('B' . $i, $value->email);
                      $sheet->setCellValue('C' . $i, $value->match_percentage . "%");
                      $sheet->setCellValue('D' . $i, $value->fptk_number);
                      $sheet->setCellValue('E' . $i, $value->vacancy_name);
                      $sheet->setCellValue('F' . $i, html_entity_decode($value->position));
                      $sheet->setCellValue('G' . $i, $value->directorate_desc);
                      $sheet->setCellValue('H' . $i, html_entity_decode($value->department_desc) ?? "-");
                      $sheet->setCellValue('I' . $i, html_entity_decode($value->division_desc) ?? "-");
                      $sheet->setCellValue('J' . $i, $value->section_desc);
                      $sheet->setCellValue('K' . $i, $value->personnel_area_desc);
                      $sheet->setCellValue('L' . $i, $value->source_name);
                      $sheet->setCellValue('M' . $i, $apply_status);
                      $i++;
                  }

                  // DELETE WHEN NEED FILTER
                  // rsort($columnDelete);

                  // foreach ($columnDelete as $columnIndex) {
                  //     $sheet->removeColumnByIndex($columnIndex + 1); // 1-based index
                  // }

                  $spreadsheet->getActiveSheet()->getStyle("A1:M1")->getFont()->setBold(true);
                  $spreadsheet->getActiveSheet()->getStyle("A1:M1")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                  $spreadsheet->getActiveSheet()->getStyle("A1:M1")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                  // foreach(range('A','Z') as $columnID) {
                  //     $spreadsheet->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
                  // };

                  for ($col = 'A'; $col !== 'M'; $col++) {
                      // Mengatur lebar kolom otomatis
                      $spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
                  }


                  $filepath = public_path('assets/temp/' . $filename . '.xlsx'); // Buat path file di direktori public

                  $writer = new Xlsx($spreadsheet);
                  $writer->save($filepath);

                  // Buat URL ke file yang disimpan di direktori public
                  $fileUrl = asset('assets/temp/' . $filename . '.xlsx');

                  $response->meta = [
                    'code' => '200',
                    'data' => $fileUrl,
                  ];


                  // Helper::exportDataExcel($spreadsheet, $sheet, $max_col, $i, $filename);

              } else {
                $response->meta = [
                  'code' => '444',
                  'message' => 'Requested data is not found!',
                  'status' => 'error'
                ];
              }
            };

            return $response->meta;
        }
    }

    public function excelEvaluasiReport(Request $request) {
        if ($request->ajax()) {
            $branch_id = session()->get('user_type') == 'S' || session()->get('user_type') == 'BR' ? session()->get('branch_id') : $request->branch_id;
            $url             = '/report/evaluation';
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
                        'name' => 'mika_type_id ',
                        'contents' => $request->mika_type_id
                    ],
                    [
                        'name' => 'id_user',
                        'contents' => $request->id_user
                    ]
                ]
            ];

            $response = Guzzle::requestMika($url, $method, $options);
            if ($response->meta->code == 200) {
              if ($response->data & count($response->data) > 0) {

                  $spreadsheet = new Spreadsheet();
                  $sheet       = $spreadsheet->getActiveSheet();
                  $list        = $response->data;
                  $filename    = 'Report_Evalusi_Proses_Rekruitmen' . time();
                  $max_col     = 'F';

                  $sheet->setCellValue('A1', 'Agrinesia');
                  $sheet->setCellValue('B1', 'Periode');
                  $sheet->setCellValue('C1', 'Tahapan Proses');
                  $sheet->setCellValue('D1', 'Kategori');
                  $sheet->setCellValue('E1', 'Jumlah');
                  $sheet->setCellValue('F1', 'Prosentase');

                  $bulan = [
                      1 => "Januari",
                      2 => "Februari",
                      3 => "Maret",
                      4 => "April",
                      5 => "Mei",
                      6 => "Juni",
                      7 => "Juli",
                      8 => "Agustus",
                      9 => "September",
                      10 => "Oktober",
                      11 => "November",
                      12 => "Desember"
                  ];

                  $i = 2;

                  $processes = [
                    "FPTK",
                    "sourcing",
                    "test_bidang",
                    "psikotest",
                    "interview",
                    "nego_gaji",
                    "mcu"
                ];
                  foreach ($list as $key => $value) {
                      $sheet->mergeCells("A$i:A" . ($i + 25));
                      $sheet->setCellValue("A$i", $value->personnel_area_desc);

                      $sheet->mergeCells("B$i:B" . ($i + 25));
                      $sheet->setCellValue("B$i", $bulan[$value->periode]);

                      $sheet->mergeCells("B$i:B" . ($i + 25));
                      $sheet->setCellValue("B$i", $bulan[$value->periode]);

                      $sheet->mergeCells("C$i:C" . ($i + 3));
                      $sheet->setCellValue("C$i", "FPTK");

                      $sheet->mergeCells("C" . ($i + 4) . ":C" . ($i + 7));
                      $sheet->setCellValue("C" . ($i + 4), "Sourcing");

                      $sheet->mergeCells("C" . ($i + 8) . ":C" . ($i + 11));
                      $sheet->setCellValue("C" . ($i + 8), "Test Bidang Kerja");

                      $sheet->mergeCells("C" . ($i + 12) . ":C" . ($i + 15));
                      $sheet->setCellValue("C" . ($i + 12), "Psikotes");

                      $sheet->mergeCells("C" . ($i + 16) . ":C" . ($i + 19));
                      $sheet->setCellValue("C" . ($i + 16), "Interview");

                      $sheet->mergeCells("C" . ($i + 20) . ":C" . ($i + 22));
                      $sheet->setCellValue("C" . ($i + 20), "Negosiasi Gaji");

                      $sheet->mergeCells("C" . ($i + 23) . ":C" . ($i + 25));
                      $sheet->setCellValue("C" . ($i + 23), "MCU");

                      $row = $i;
                      foreach ($processes as $key => $process) {
                          # code...
                          $data = [
                              "OK, FPTK sesuai" => $value->fptk_jumlah_1,
                              "Pengiriman FPTK terlalu mendesak waktunya" => $value->fptk_jumlah_2,
                              "FPTK tidak diisi dengan lengkap dan benar" => $value->fptk_jumlah_3,
                              "Total FPTK" => $value->fptk_total,

                              "OK, sesuai time line" => $value->sourcing_jumlah_1,
                              "Sumber kandidat spesifik dan sulit" => $value->sourcing_jumlah_2,
                              "Menunggu periode kelulusan kampus" => $value->sourcing_jumlah_3,
                              "Total Sourcing" => $value->sourcing_total,

                              "OK, sesuai time line test bidang" => $value->test_bidang_jumlah_1,
                              "Hasil Test Bidang Kerja banyak yang failed" => $value->test_bidang_jumlah_2,
                              "Kesulitan kandidat mencari waktu untuk Test Bidang Kerja" => $value->test_bidang_jumlah_3,
                              "Total Test Bidang Kerja" => $value->test_bidang_jumlah_2,

                              "OK, sesuai time line Psikotest" => $value->psikotest_jumlah_1,
                              "Hasil Psikotest banyak yang failed" => $value->psikotest_jumlah_2,
                              "Kesulitan kandidat mencari waktu untuk Psikotest	" => $value->psikotest_jumlah_3,
                              "Total Psikotest" => $value->psikotest_total,

                              "OK, sesuai time line Interview" => $value->interview_jumlah_1,
                              "Kesibukan User Mengatur Interview" => $value->interview_jumlah_2,
                              "Banyak kandidate interview filed" => $value->interview_jumlah_3,
                              "Total Interview" => $value->interview_total,

                              "OK, sesuai time line Negosiasi Gaji" => $value->nego_gaji_jumlah_1,
                              "Banyak candidate tidak deal Gaji" => $value->nego_gaji_jumlah_2,
                              "Total Negosiasi Gaji" => $value->nego_gaji_total,

                              "OK, sesuai time line MCU" => $value->mcu_jumlah_1,
                              "Hasil MCU banyak yang unfit" => $value->mcu_jumlah_2,
                              "Total MCU" => $value->mcu_total,

                          ];

                          $percentageTotal = $process === "FPTK" ? $value->fptk_total : $value->{$process."_total"};

                          foreach ($data as $label => $amount) {
                              $sheet->setCellValue("D$row", $label);
                              $sheet->setCellValue("E$row", $amount);
                              $percentage = is_numeric($amount) && is_numeric($percentageTotal) && $percentageTotal != 0
                                  ? ceil($amount / $percentageTotal * 100) . "%"
                                  : "N/A";
                              $sheet->setCellValue("F$row", $percentage);
                              $row++;

                              if ($row > $i + 25) {
                                  break 2; // Menghentikan loop kedua (loop $processes)
                              }
                          }
                      }

                      $i += 26; // Pindah ke baris selanjutnya
                  }


                  // DELETE WHEN NEED FILTER
                  // rsort($columnDelete);

                  // foreach ($columnDelete as $columnIndex) {
                  //     $sheet->removeColumnByIndex($columnIndex + 1); // 1-based index
                  // }

                  $spreadsheet->getActiveSheet()->getStyle("A1:F1")->getFont()->setBold(true);
                  $spreadsheet->getActiveSheet()->getStyle("A1:F1")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                  $spreadsheet->getActiveSheet()->getStyle("A1:F1")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                  $spreadsheet->getActiveSheet()->getStyle("E2:F" . $i)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                  $spreadsheet->getActiveSheet()->getStyle("E2:F" . $i)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

                  $spreadsheet->getActiveSheet()->getStyle("A2:C" . $i)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                  $spreadsheet->getActiveSheet()->getStyle("A2:C" . $i)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);

                  for ($col = 'A'; $col !== 'G'; $col++) {
                      // Mengatur lebar kolom otomatis
                      $spreadsheet->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
                  }


                  $filepath = public_path('assets/temp/' . $filename . '.xlsx'); // Buat path file di direktori public

                  $writer = new Xlsx($spreadsheet);
                  $writer->save($filepath);

                  // Buat URL ke file yang disimpan di direktori public
                  $fileUrl = asset('assets/temp/' . $filename . '.xlsx');

                  $response->meta = [
                    'code' => '200',
                    'data' => $fileUrl,
                  ];


                  // Helper::exportDataExcel($spreadsheet, $sheet, $max_col, $i, $filename);

              } else {
                $response->meta = [
                  'code' => '444',
                  'message' => 'Requested data is not found!',
                  'status' => 'error'
                ];
              }
            };

            return $response->meta;
        }
    }

    // My Company
}
