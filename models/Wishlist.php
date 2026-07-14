<?php
namespace Models;

use Core\Model;

class Wishlist extends Model
{
    protected $table = 'wishlists';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'product_id'];
}