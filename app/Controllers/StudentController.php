<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class StudentController extends BaseController
{
    public function register()
    {
        return view('student/register');
    }

    public function doRegister()
    {
       $rules = [
           'fname'  => [
                'label'  => 'First Name',
                'rules'  => 'required|min_length[2]',
           ],
            'lname'  => [
                'label'  => 'Last Name',
                'rules'  => 'required|min_length[2]',
           ],
            'email'  => [
                'label'  => 'Email',
                'rules'  => 'required|min_length[2]|valid_email|is_unique[students.email]',
           ],
            'phone'  => [
                'label'  => 'Phone',
                'rules'  => 'required|numeric',
           ],
       ];

       if (! $this->validate($rules)) {
           return view('student/register', [
               'validation' => $this->validator,
           ]);
       } 
    }

    public function list    ()
    {
        return view('student/list');
    }
}
