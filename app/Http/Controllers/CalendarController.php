<?php

namespace App\Http\Controllers;

use App\Classes\Request\Guzzle;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    // Calendar
    public function calendar(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Calendar';
            $page_description   = 'Calendar';
            $css                = config('layout.pages.calendar.css');
            $jshead             = config('layout.pages.calendar.js.head');
            $jsbody             = config('layout.pages.calendar.js.body');
            $content            = view('pages.misc.calendar')->render();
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

    public function listSchedule(Request $request) {
        $start = $request->start;
        $start = substr($start, 0, strpos($start, "T"));
        $start = date('Y-m-d', strtotime($start));

        $end   = $request->end;
        $end   = substr($end, 0, strpos($end, "T"));
        $end   = date('Y-m-d', strtotime($end));

        $url = '/interview/schedule-month';
        $method = 'POST';
        $options = [
            'multipart' => [
                [
                    'name' => 'start_date',
                    'contents' => $start,
                ],
                [
                    'name' => 'end_date',
                    'contents' => $end,
                ]
            ]
        ];
        
        $response = Guzzle::request($url, $method, $options);
        $data = array();

    	foreach ($response->data as $value) {
            $temp_data = [
                'id' => $value->interview_id,
                'cid' => $value->candidate_id,
                'full_name' => $value->full_name,
                'title' => $value->title,
                'start' => date_format(date_create($value->interview_date), 'Y-m-d') . 'T' . $value->start_time,
                'description' => 'lorem ipsum',
                'end' => date_format(date_create($value->interview_date), 'Y-m-d') . 'T' . $value->end_time,
                'className' => 'fc-event-light fc-event-solid-primary',
                'pic' => $value->pic,
                'email' => $value->email,
                'gc_meet_link' => $value->gc_meet_link,
                'gc_event_id' => $value->gc_event_id,
                'other' => $value->other,
            ];

            array_push($data,$temp_data);
        }

        return $data;
    }

    public function deleteEvent(Request $request) {
        $url = '/calendar/delete-event';
        $method = 'POST';
        $options = [
            'form_params' => [
                'interview_id' => $request->event_id
            ]
        ];
        $response = Guzzle::request($url, $method, $options);
        
    	return $response->meta;
    }
}
