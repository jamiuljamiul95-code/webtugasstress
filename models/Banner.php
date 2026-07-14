<?php
namespace Models;

use Core\Model;

class Banner extends Model
{
    protected $table = 'banners';
    protected $primaryKey = 'id';
    protected $fillable = ['title', 'image', 'link', 'status'];
}