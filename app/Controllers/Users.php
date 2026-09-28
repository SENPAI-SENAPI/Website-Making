<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;


    public function __construct()
    {
        $this->userModel = new UserModel();
    }


    // =========================================
    // USER LIST
    // =========================================

    public function index()
    {
        $users = $this->userModel
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('users', [
            'users' => $users
        ]);
    }


    // =========================================
    // NEW USER FORM
    // URL: /users/new
    // =========================================

    public function newUser()
    {
        return view('users_new');
    }


    // =========================================
    // CREATE USER
    // =========================================

    public function create()
    {
        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|min_length[3]|max_length[50]|is_unique[users.username]'
            ],

            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|min_length[2]|max_length[100]'
            ]
        ];


        // Validate
        if (!$this->validate($rules)) {

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'errors',
                    $this->validator->getErrors()
                );
        }


        // Insert user
        $this->userModel->insert([
            'username' => $this->request->getPost('username'),

            'full_name' => $this->request->getPost('full_name'),

            'created_at' => date('Y-m-d H:i:s'),

            'avatar' => null
        ]);


        return redirect()
            ->to('/users')
            ->with(
                'success',
                'User added successfully.'
            );
    }


    // =========================================
    // EDIT USER
    // URL: /users/edit/1
    // =========================================

    public function edit($id)
    {
        $user = $this->userModel->find($id);


        if (!$user) {

            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'User not found.'
            );
        }


        return view('users_edit', [
            'user' => $user
        ]);
    }


    // =========================================
    // UPDATE USER + AVATAR
    // =========================================

    public function update($id)
    {
        $user = $this->userModel->find($id);


        if (!$user) {

            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'User not found.'
            );
        }


        $rules = [
            'username' => [
                'label' => 'Username',
                'rules' => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]"
            ],

            'full_name' => [
                'label' => 'Full Name',
                'rules' => 'required|min_length[2]|max_length[100]'
            ],

            'avatar' => [
                'label' => 'Profile Picture',
                'rules' => 'permit_empty|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png]|max_size[avatar,2048]'
            ]
        ];


        // Validate
        if (!$this->validate($rules)) {

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'errors',
                    $this->validator->getErrors()
                );
        }


        // Keep existing avatar
        $avatarName = $user['avatar'] ?? null;


        // Get uploaded file
        $file = $this->request->getFile('avatar');


        // Check if a new file was uploaded
        if (
            $file &&
            $file->isValid() &&
            !$file->hasMoved()
        ) {

            // Upload directory
            $uploadPath = FCPATH . 'uploads/avatars/';


            // Create directory if necessary
            if (!is_dir($uploadPath)) {

                mkdir(
                    $uploadPath,
                    0777,
                    true
                );
            }


            // Generate random filename
            $avatarName = $file->getRandomName();


            // Move uploaded image
            $file->move(
                $uploadPath,
                $avatarName
            );


            // Full image path
            $imagePath = $uploadPath . $avatarName;


            // Resize image
            $image = service('image');


            $image
                ->withFile($imagePath)
                ->resize(
                    300,
                    300,
                    true,
                    'auto'
                )
                ->save($imagePath);


            // Delete old avatar
            if (!empty($user['avatar'])) {

                $oldAvatar =
                    $uploadPath . $user['avatar'];


                if (is_file($oldAvatar)) {

                    unlink($oldAvatar);
                }
            }
        }


        // Update database
        $this->userModel->update($id, [

            'username' =>
                $this->request->getPost('username'),

            'full_name' =>
                $this->request->getPost('full_name'),

            'avatar' =>
                $avatarName
        ]);


        return redirect()
            ->to('/users')
            ->with(
                'success',
                'User updated successfully.'
            );
    }
}