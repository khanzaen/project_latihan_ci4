<?php

namespace App\Controllers;

class HomeController extends BaseController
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
