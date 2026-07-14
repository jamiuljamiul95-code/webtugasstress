<?php
namespace Core;

class Auth
{
    protected $session;
    protected $db;
    protected $user;

    public function __construct()
    {
        $this->session = new Session();
        $this->db = Database::getInstance()->getConnection();
        $this->loadUser();
    }

    public function login($email, $password)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        $this->session->set('user_id', $user['id']);
        $this->session->set('user_role', $user['role_id']);
        $this->loadUser();

        // Update last login
        $stmt = $this->db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);

        return true;
    }

    public function logout()
    {
        $this->session->destroy();
        $this->user = null;
        return $this;
    }

    public function check()
    {
        return $this->session->has('user_id');
    }

    public function user()
    {
        return $this->user;
    }

    public function id()
    {
        return $this->session->get('user_id');
    }

    public function role()
    {
        return $this->session->get('user_role');
    }

    public function is($role)
    {
        $roles = [
            'admin' => 1,
            'cashier' => 2,
            'owner' => 3,
            'customer' => 4
        ];
        return $this->role() == ($roles[$role] ?? 0);
    }

    public function isAdmin()
    {
        return $this->is('admin') || $this->is('owner');
    }

    public function isOwner()
    {
        return $this->is('owner');
    }

    public function isCashier()
    {
        return $this->is('cashier') || $this->is('admin');
    }

    protected function loadUser()
    {
        if ($this->check()) {
            $stmt = $this->db->prepare("SELECT u.*, r.name as role_name FROM users u 
                                       LEFT JOIN roles r ON u.role_id = r.id 
                                       WHERE u.id = ?");
            $stmt->execute([$this->id()]);
            $this->user = $stmt->fetch(\PDO::FETCH_ASSOC);
        }
    }
}