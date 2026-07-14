<?php
namespace Controllers;

use Core\Controller;
use Core\Auth;
use Core\Validator;
use Models\User;

class AuthController extends Controller
{
    protected $auth;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth();
    }

    public function login()
    {
        if ($this->auth->check()) {
            $this->redirect('/');
        }
        return $this->render('auth/login');
    }

    public function doLogin()
    {
        $email = $this->request->post('email');
        $password = $this->request->post('password');

        if ($this->auth->login($email, $password)) {
            $user = $this->auth->user();
            if ($user['role_id'] == ROLE_ADMIN || $user['role_id'] == ROLE_OWNER) {
                $this->redirect('/admin/dashboard');
            } elseif ($user['role_id'] == ROLE_CASHIER) {
                $this->redirect('/pos/dashboard');
            } else {
                $this->redirect('/');
            }
        } else {
            $this->session->flash('error', 'Invalid email or password');
            $this->redirect('/auth/login');
        }
    }

    public function register()
    {
        if ($this->auth->check()) {
            $this->redirect('/');
        }
        return $this->render('auth/register');
    }

    public function doRegister()
    {
        $validator = new Validator();
        $rules = [
            'fullname' => 'required|min:3|max:100',
            'email' => 'required|email|unique:users',
            'username' => 'required|min:3|max:50|unique:users',
            'phone' => 'required|min:10|max:15',
            'password' => 'required|min:6|confirmed',
            'terms' => 'required'
        ];

        if (!$validator->validate($_POST, $rules)) {
            $this->session->flash('errors', $validator->errors());
            $this->session->flash('old', $_POST);
            $this->redirect('/auth/register');
        }

        $user = new User();
        $data = [
            'role_id' => ROLE_CUSTOMER,
            'fullname' => $this->request->post('fullname'),
            'username' => $this->request->post('username'),
            'email' => $this->request->post('email'),
            'phone' => $this->request->post('phone'),
            'password' => password_hash($this->request->post('password'), PASSWORD_DEFAULT),
            'status' => USER_ACTIVE
        ];

        $userId = $user->create($data);

        if ($userId) {
            $this->auth->login($data['email'], $this->request->post('password'));
            $this->session->flash('success', 'Registration successful! Welcome to Jinsei Clothing.');
            $this->redirect('/');
        } else {
            $this->session->flash('error', 'Registration failed. Please try again.');
            $this->redirect('/auth/register');
        }
    }

    public function logout()
    {
        $this->auth->logout();
        $this->redirect('/');
    }

    public function forgotPassword()
    {
        return $this->render('auth/forgot-password');
    }

    public function profile()
    {
        if (!$this->auth->check()) {
            $this->redirect('/auth/login');
        }
        return $this->render('profile/index', ['user' => $this->auth->user()]);
    }

    public function updateProfile()
    {
        if (!$this->auth->check()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $user = new User();
        $data = [
            'fullname' => $this->request->post('fullname'),
            'phone' => $this->request->post('phone'),
            'gender' => $this->request->post('gender'),
            'birth_date' => $this->request->post('birth_date')
        ];

        $result = $user->update($this->auth->id(), $data);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Profile updated successfully']);
        } else {
            $this->json(['success' => false, 'message' => 'Update failed']);
        }
    }

    public function changePassword()
    {
        if (!$this->auth->check()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $currentPassword = $this->request->post('current_password');
        $newPassword = $this->request->post('new_password');
        $confirmPassword = $this->request->post('confirm_password');

        if ($newPassword !== $confirmPassword) {
            $this->json(['success' => false, 'message' => 'Passwords do not match']);
        }

        $user = new User();
        $userData = $user->find($this->auth->id());

        if (!password_verify($currentPassword, $userData['password'])) {
            $this->json(['success' => false, 'message' => 'Current password is incorrect']);
        }

        $result = $user->update($this->auth->id(), [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Password changed successfully']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to change password']);
        }
    }
}