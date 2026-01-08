<?php
namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\User;

class UserController extends BaseController
{
    public function index(): void
    {
        $users = (new User())->all();
        $this->view('admin/user/index', ['users' => $users]);
    }

    public function store(): void
    {
        $data = [
            'nama'     => trim($this->request->input('nama')),
            'username' => trim($this->request->input('username')),
            'password' => (string) $this->request->input('password'),
            'role'     => $this->request->input('role'),
        ];
        (new User())->create($data);
        header('Location: /admin/user');
    }

    public function update(): void
    {
        $data = [
            'id'   => (int) $this->request->input('id'),
            'nama' => trim($this->request->input('nama')),
            'role' => $this->request->input('role'),
            'username' => trim($this->request->input('username')),
            'password' => (string) $this->request->input('password'),
        ];
        (new User())->updateUser($data);
        header('Location: /admin/user');
    }

    public function delete(): void
    {
        $id = (int) $this->request->input('id');
        (new User())->deleteUser($id);
        header('Location: /admin/user');
    }
}

