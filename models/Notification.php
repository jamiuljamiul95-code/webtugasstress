<?php
namespace Models;

use Core\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'title', 'message', 'is_read'];
}