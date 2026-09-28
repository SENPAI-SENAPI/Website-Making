<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Customers extends BaseController
{
    protected $customerModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
    }


    // =========================================
    // CUSTOMER LIST
    // =========================================

    public function index()
    {
        $customers = $this->customerModel
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('customers', [
            'customers' => $customers
        ]);
    }


    // =========================================
    // NEW CUSTOMER FORM
    // URL: /customers/new
    // =========================================

    public function newCustomer()
    {
        return view('customers_new');
    }


    // =========================================
    // CREATE CUSTOMER
    // =========================================

    public function create()
    {
        $rules = [
            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|min_length[2]|max_length[100]'
            ],

            'email' => [
                'label' => 'Email',
                'rules' => 'required|valid_email|max_length[100]'
            ],

            'phone' => [
                'label' => 'Phone',
                'rules' => 'permit_empty|max_length[20]'
            ]
        ];


        // Validate form
        if (!$this->validate($rules)) {

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'errors',
                    $this->validator->getErrors()
                );
        }


        // Insert customer
        $this->customerModel->insert([
            'full_name' => $this->request->getPost('full_name'),

            'email' => $this->request->getPost('email'),

            'phone' => $this->request->getPost('phone'),

            'created_at' => date('Y-m-d H:i:s')
        ]);


        return redirect()
            ->to('/customers')
            ->with(
                'success',
                'Customer added successfully.'
            );
    }


    // =========================================
    // EDIT CUSTOMER
    // URL: /customers/edit/1
    // =========================================

    public function edit($id)
    {
        $customer = $this->customerModel->find($id);


        if (!$customer) {

            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Customer not found.'
            );
        }


        return view('customers_edit', [
            'customer' => $customer
        ]);
    }


    // =========================================
    // UPDATE CUSTOMER
    // =========================================

    public function update($id)
    {
        $customer = $this->customerModel->find($id);


        if (!$customer) {

            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Customer not found.'
            );
        }


        $rules = [
            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|min_length[2]|max_length[100]'
            ],

            'email' => [
                'label' => 'Email',
                'rules' => 'required|valid_email|max_length[100]'
            ],

            'phone' => [
                'label' => 'Phone',
                'rules' => 'permit_empty|max_length[20]'
            ]
        ];


        if (!$this->validate($rules)) {

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'errors',
                    $this->validator->getErrors()
                );
        }


        $this->customerModel->update($id, [
            'full_name' => $this->request->getPost('full_name'),

            'email' => $this->request->getPost('email'),

            'phone' => $this->request->getPost('phone')
        ]);


        return redirect()
            ->to('/customers')
            ->with(
                'success',
                'Customer updated successfully.'
            );
    }
}