<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'title','description','priority','category','status',
        'reported_by_id','assigned_to_id'
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }
}
