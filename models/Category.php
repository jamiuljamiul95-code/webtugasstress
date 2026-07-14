<?php
namespace Models;

use Core\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'slug', 'icon', 'description', 'image', 'status'];

    public function getProducts()
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE category_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getProductCount()
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM products WHERE category_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
    }
}