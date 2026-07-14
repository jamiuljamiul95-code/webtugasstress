<?php
namespace Models;

use Core\Model;

class Role extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'description'];

    public function getUsers()
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE role_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}