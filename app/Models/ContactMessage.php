<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A message submitted through the public contact form.
 */
class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Scope: unread messages first, newest to oldest.
     */
    public function scopeInbox($query)
    {
        return $query->orderBy('is_read')->latest();
    }
}
