<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassroomRouter extends Model
{
    use HasFactory;

    protected $table = 'classroom_routers';

    protected $fillable = [
        'classroom_id',
        'router_id',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function router()
    {
        return $this->belongsTo(Router::class);
    }
}
