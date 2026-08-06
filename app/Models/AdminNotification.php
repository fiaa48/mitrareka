<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdminNotification extends Model { protected $fillable=['admin_profile_id','type','title','body','url','data','read_at']; protected $casts=['data'=>'array','read_at'=>'datetime']; }
