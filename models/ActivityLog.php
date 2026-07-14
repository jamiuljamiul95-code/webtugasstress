<?php
namespace Models;

use Core\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id', 'activity', 'ip_address', 'device'];
}