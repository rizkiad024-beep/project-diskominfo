<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortalNotification extends Model
{
    protected $fillable = ['user_id', 'ticket_id', 'title', 'message', 'type', 'read_at'];
    protected function casts(): array { return ['read_at' => 'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function ticket(): BelongsTo { return $this->belongsTo(Ticket::class); }
}
