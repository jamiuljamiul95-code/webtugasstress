<?php
namespace Models;

use Core\Model;

class Review extends Model
{
    protected $table = 'reviews';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'product_id', 'rating', 'review', 'status'];
}