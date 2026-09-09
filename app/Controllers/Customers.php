<?php

namespace App\Controllers;

class Customers extends BaseController
{
    public function index()
    {
        $customers = [
            [
                'full_name' => 'Jose Rizal',
                'email' => 'Rizal@gmail.com',
                'phone' => '09123456789'
            ],
            [
                'full_name' => 'Antonio Luna ',
                'email' => 'Luna@gmail.com',
                'phone' => '09234567890'
            ],
            [
                'full_name' => 'Maria Clara',
                'email' => 'Clara@gmail.com',
                'phone' => '09345678901'
            ],
            [
                'full_name' => 'Samuel Pogi',
                'email' => 'Pogi@gmail.com',
                'phone' => '09456789012'
            ],
            [
                'full_name' => 'Goyo',
                'email' => 'Goyo@gmail.com',
                'phone' => '09567890123'
            ]
        ];

        return view('customers', [
            'customers' => $customers
        ]);
    }
}