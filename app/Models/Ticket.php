<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Ticket extends Model
{
    // Mengizinkan kolom ini diisi data
    protected $fillable = [
        'ticket_number', 'user_id', 'category_id', 
        'subject', 'description', 'status', 'priority'
    ];

    // Sihir otomatis membuat nomor tiket saat data baru disimpan
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($ticket) {
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = 'TKT-' . strtoupper(Str::random(6));
            }
        });

        static::updated(function ($ticket) {
            $changedFields = array_keys($ticket->getChanges());
            $trackedFields = array_intersect($changedFields, ['user_id', 'category_id', 'status', 'priority']);
            $ticket->writeAuditLog(
                'updated',
                array_intersect_key($ticket->getOriginal(), array_flip($trackedFields)),
                array_intersect_key($ticket->getChanges(), array_flip($trackedFields)),
            );
            if ($ticket->wasChanged('status')) {
                PortalNotification::query()->create([
                    'user_id' => $ticket->user_id,
                    'ticket_id' => $ticket->id,
                    'title' => 'Status tiket diperbarui',
                    'message' => "Status tiket {$ticket->ticket_number} kini: " . match ($ticket->status) {
                        'open' => 'Terbuka', 'in_progress' => 'Diproses',
                        'resolved' => 'Selesai', 'closed' => 'Ditutup', default => $ticket->status,
                    },
                    'type' => 'info',
                ]);
            }
        });

        static::created(function ($ticket) {
            $ticket->writeAuditLog('created', [], $ticket->only(['ticket_number', 'user_id', 'category_id', 'status', 'priority']));
        });
    }

    // Relasi: Tiket ini milik 1 Pengguna (User)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Tiket ini masuk ke 1 Kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }

    private function writeAuditLog(string $event, array $oldValues, array $newValues): void
    {
        AuditLog::query()->create([
            'actor_id' => auth()->id(),
            'event' => $event,
            'auditable_type' => self::class,
            'auditable_id' => $this->id,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }
}
