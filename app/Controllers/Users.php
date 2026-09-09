<?php

namespace App\Controllers;

class Users extends BaseController
{
    public function index()
    {
        $users = [
            [
                'username' => 'jose123',
                'full_name' => 'Jose Rizal',
                'role' => 'Cashier'
            ],
            [
                'username' => 'luna456',
                'full_name' => 'Antonio Luna',
                'role' => 'Manager'
            ],
            [
                'username' => 'maria789',
                'full_name' => 'Maria Clara',
                'role' => 'Staff'
            ],
            [
                'username' => 'samuel101',
                'full_name' => 'Samuel Pogi',
                'role' => 'Cashier'
            ],
            [
                'username' => 'goyo202',
                'full_name' => 'Goyo',
                'role' => 'Administrator'
            ]
        ];

        return view('users', [
            'users' => $users
        ]);
    }
}