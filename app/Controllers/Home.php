<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $users = session('users') ?? [];
        $currentUser = !empty($users) ? end($users) : null;
        $data = [
            'users' => $users,
            'currentUser' => $currentUser
        ];
        return view('home', $data);
    }
}
