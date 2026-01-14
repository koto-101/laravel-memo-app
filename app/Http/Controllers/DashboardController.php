<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $memos = [
            ['title' => 'Laravel学習', 'content' => 'Controllerから渡してる'],
            ['title' => '今日の作業', 'content' => 'B1を進行中'],
            ['title' => '次の予定', 'content' => 'DB接続'],
        ];

        return view('dashboard', compact('memos'));
    }
}
