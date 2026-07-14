<?php
namespace Models;

use Core\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = [
        'role_id',
        'fullname',
        'username',
        'email',
        'phone',
        'password',
        'gender',
        'birth_date',
        'photo',
        'status',
        'last_login'
    ];

    public function getByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getRole()
    {
        $stmt = $this->db->prepare("SELECT r.* FROM roles r 
                                   JOIN users u ON u.role_id = r.id 
                                   WHERE u.id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}