<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A message sent from the contact form. */
class Message extends Model
{
    public const STATUSES = ['new', 'read', 'replied', 'archived'];

    protected $guarded = ['id'];

    public function statusColor(): string
    {
        return ['new' => 'primary', 'read' => 'info', 'replied' => 'success', 'archived' => 'secondary'][$this->status] ?? 'light';
    }
}
