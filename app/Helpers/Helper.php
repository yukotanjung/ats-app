<?php

namespace App\Helpers;

use App\Classes\Request\Guzzle;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Exception;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Helper
{
    static function encrypt_url($string)
    {
        $output = false;

        $security       = parse_ini_file("security.ini");
        $secret_key     = $security["encryption_key"];
        $secret_iv      = $security["iv"];
        $encrypt_method = $security["encryption_mechanism"];

        $key    = hash("sha256", $secret_key);

        $iv     = substr(hash("sha256", $secret_iv), 0, 16);

        $result = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($result);
        return $output;
    }

    static function decrypt_url($string)
    {

        $output = false;

        $security       = parse_ini_file("security.ini");
        $secret_key     = $security["encryption_key"];
        $secret_iv      = $security["iv"];
        $encrypt_method = $security["encryption_mechanism"];

        $key    = hash("sha256", $secret_key);

        $iv = substr(hash("sha256", $secret_iv), 0, 16);

        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        return $output;
    }

    static function enurl($string, $salt = null)
    {
        if ($salt === null) {
            $salt = hash('sha256', uniqid(mt_rand(), true));
        }  // this is an unique salt per entry and directly stored within a password
        return base64_encode(openssl_encrypt($string, 'AES-256-CBC', '9e77f24db306b3a83766bebdced0b057727d76a8955087e6fc0858d89b99ce75', 0, str_pad(substr($salt, 0, 16), 16, '0', STR_PAD_LEFT))) . ':' . $salt;
    }

    static function deurl($string)
    {
        if (count(explode(':', $string)) !== 2) {
            return $string;
        }
        $salt = explode(":", $string)[1];
        $string = explode(":", $string)[0]; // read salt from entry
        return openssl_decrypt(base64_decode($string), 'AES-256-CBC', '9e77f24db306b3a83766bebdced0b057727d76a8955087e6fc0858d89b99ce75', 0, str_pad(substr($salt, 0, 16), 16, '0', STR_PAD_LEFT));
    }

    static function user_access_topmenu_filter()
    {
        $access_menu = session()->get('access_menu');
        $access_menu = array_values(
            array_filter($access_menu, function ($value) {
                return $value->type == 0 && $value->checked == 1;
            })
        );
        $items = [];

        foreach ($access_menu as $key => $menu) {
            array_push($items, $menu->menu_name);
        }

        session(['top_menu' => $items]);

        return $items;
    }

    static function user_access_sidemenu_filter()
    {
        $access_menu = session()->get('access_menu');
        $access_menu = array_values(
            array_filter($access_menu, function ($value) {
                return $value->type == 1 && $value->checked == 1;
            })
        );
        $items = [];

        foreach ($access_menu as $key => $menu) {
            $tmp_items = [];
            $access_submenu = $menu->ats_submenu;

            if (count($access_submenu) > 0) {
                $tmp_items = [
                    'title'  => $menu->menu_name,
                    'root'   => true,
                    'icon'   => $menu->icon,
                    'bullet' => 'dot',
                    'submenu' => [],
                ];

                foreach ($access_submenu as $key => $submenu) {
                    if ($submenu->checked == 1) {
                        array_push($tmp_items['submenu'], [
                            'title'       => $submenu->submenu_name,
                            'flag_active' => $submenu->link_submenu,
                            'page'        => '/' . $submenu->link_submenu,
                        ]);
                    }
                }
            } else if ($menu->checked == 1) {
                $tmp_items = [
                    'title'       => $menu->menu_name,
                    'root'        => true,
                    'icon'        => $menu->icon,
                    'flag_active' => $menu->link_menu,
                    'page'        => '/' . $menu->link_menu,
                    'new-tab'     => false,
                    'single'      => true,
                ];
            }

            if (count($tmp_items) > 0) {
                if ($menu->section) {
                    array_push($items, [
                        'section' => $menu->section
                    ]);
                }

                array_push($items, $tmp_items);
            }
        }

        session(['side_menu' => $items]);

        return $items;
    }

    static function global_menu_link()
    {
        $access_menu = array_reverse(session()->get('access_menu'));
        // $access_menu = array_values(
        //     array_filter($access_menu, function($value) {
        //         return $value->type == 1 && $value->checked == 1;
        //     })
        // );
        $menu_link   = [];

        foreach ($access_menu as $key => $val_menu) {
            if ($val_menu->link_menu !== null && $val_menu->link_menu === '') {
                array_push($menu_link, config('app.base_url_menu'));
            } else if ($val_menu->link_menu === null && $val_menu->link_menu !== '') {
                $access_submenu = array_reverse($val_menu->ats_submenu);

                foreach ($access_submenu as $key => $val_submenu) {
                    if ($val_submenu->link_submenu && $val_submenu->checked == 1) {
                        array_push($menu_link, config('app.base_url_menu') . '/' . $val_submenu->link_submenu);
                    }
                };
            } else if ($val_menu->checked == 1) {
                array_push($menu_link, config('app.base_url_menu') . '/' . $val_menu->link_menu);
            }
        };

        session(['menu_link' => $menu_link]);
        return $menu_link;
    }

    static function user_access_menu_check($menu_id)
    {
        $access_menu = session()->get('access_menu');
        $hasAccess   = array_search($menu_id, array_column($access_menu, 'menu_id'))
            ? true
            : false;

        return $hasAccess;
    }

    static function user_access_submenu_check($menu_id, $submenu_id)
    {
        $access_menu = session()->get('access_menu');
        $submenu     = array_values(
            array_filter($access_menu, function ($value, $key) use ($menu_id) {
                return $value['menu_id'] == $menu_id;
            }, ARRAY_FILTER_USE_BOTH)[0]['ats_submenu']
        );
        $hasAccess   = array_search($submenu_id, array_column($submenu, 'submenu_id'))
            ? true
            : false;

        return $hasAccess;
    }

    static function user_access_path_url_check($url)
    {
        $access_menu = session()->get('menu_link');

        if ($url != config('app.base_url_menu')) {
            $access_menu = array_filter(session()->get('menu_link'), function ($data) {
                return $data != config('app.base_url_menu');
            });
        }

        foreach ($access_menu as $menu) {
            if (strpos($menu, $url) !== false) {
                return true; // stop on first true result
            }
        }

        return false;
    }

    static function clearSession()
    {
        session([
            'token',
            'type',
            'id_user',
            'employer_email',
            'employer_username',
            'employer_name',
            'employer_position',
            'employer_logo',
            'employer_logo_thumbnail',
            'cpa_credit',
            'access_menu',
            'side_menu',
            'menu_link',
        ]);
        session()->flush();

        return false;
    }

    static function sendEmail($email_data)
    {
        $data = $email_data['data'];
        $email_content = view('email.' . $email_data['layout'], compact('data'))->render();

        $url     = '/send-email';
        $method  = 'POST';
        $options = [
            'form_params' => [
                'name'    => config('app.sender'),
                'email'   => $email_data['email'],
                'subject' => $email_data['subject'],
                'content' => $email_content,
            ]
        ];

        $response = Guzzle::request($url, $method, $options);

        return $response;
    }

    static function exportDataExcel($spreadsheet, $sheet, $max_col, $max_row, $filename)
    {
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'vertical'    => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP,
                    'horizontal'  => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT
                ],
            ],
        ];

        $sheet->getStyle('A1:' . $max_col . ($max_row - 1))->applyFromArray($styleArray);

        $writer = new Xlsx($spreadsheet);
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');

        exit();
    }

    static function exportDataPDF($data, $filename, $layout)
    {
        $mpdf = new \Mpdf\Mpdf([
            'mode'          => 'utf-8',
            'format'        => 'A4',
            'orientation'   => 'P',
            'margin_left'   => 10,
            'margin_right'  => 10,
            'margin_top'    => 10,
            'margin_bottom' => 10,
            'margin_header' => 0,
            'margin_footer' => 0,
        ]);

        $mpdf->WriteHTML(view($layout, compact('data')));
        $mpdf->Output($filename . '.pdf', 'D');
    }

    static function formatDate($format, $value, $returnEmpty = '')
    {
        if (empty($value) || $value == "0000-00-00" || $value == "0000-00-00 00:00:00" || $value == null) {
            return $returnEmpty;
        } else {

            return date($format, strtotime($value));
        }
    }

    static function replaceNull($string)
    {
        if ($string != null) {
            return $string;
        } else {
            return '';
        }
    }
}

if (!function_exists('encrypt')) {
    function encrypt($string, $salt = null)
    {
        if ($salt === null) {
            $salt = hash('sha256', uniqid(mt_rand(), true));
        }  // this is an unique salt per entry and directly stored within a password
        return base64_encode(openssl_encrypt($string, 'AES-256-CBC', '9e77f24db306b3a83766bebdced0b057727d76a8955087e6fc0858d89b99ce75', 0, str_pad(substr($salt, 0, 16), 16, '0', STR_PAD_LEFT))) . ':' . $salt;
    }
}

if (!function_exists('decrypt')) {
    function decrypt($string)
    {
        if (count(explode(':', $string)) !== 2) {
            return $string;
        }
        $salt = explode(":", $string)[1];
        $string = explode(":", $string)[0]; // read salt from entry
        return openssl_decrypt(base64_decode($string), 'AES-256-CBC', '9e77f24db306b3a83766bebdced0b057727d76a8955087e6fc0858d89b99ce75', 0, str_pad(substr($salt, 0, 16), 16, '0', STR_PAD_LEFT));
    }
}
