<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatController extends Controller
{
    // Chat
    public function chat(Request $request) {
        if (isset($request->active) && $request->active == '1') {
            $page_title         = config('app.name') . ' | Chat';
            $page_description   = 'Chat';
            $css                = config('layout.pages.chat.css');
            $jshead             = config('layout.pages.chat.js.head');
            $jsbody             = config('layout.pages.chat.js.body');
            $content            = view('pages.misc.chat')->render();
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
