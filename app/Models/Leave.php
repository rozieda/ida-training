<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $table = 'leave';

    protected $fillable = [
        'user_id',
        'leave_type',
        'begin_date',
        'end_date',
        'number_leave',
        'is_approved',
        'approved_by',
    ];

    protected $casts = [
        'begin_date' => 'date',
        'end_date' => 'date',
        'is_approved' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class , 'approved_by');
    }
}
