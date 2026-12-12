<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'ip_address',
        'user_agent',
        'is_read',
        'admin_notified_at',
        'confirmation_sent_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'admin_notified_at' => 'datetime',
        'confirmation_sent_at' => 'datetime',
    ];
}
