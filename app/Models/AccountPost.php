<?php

namespace App\Models;

use App\Enums\PostStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Query\Builder;

class AccountPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_id',
        'title',
        'price_lkr',
        'login_type',
        'game_attribute_value',
        'description',
        'images',
        'whatsapp_contact',
        'status',
        'is_featured',
        'featured_until',
        'expires_at',
        'reports_count',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'price_lkr' => 'decimal:2',
            'is_featured' => 'boolean',
            'featured_until' => 'datetime',
            'expires_at' => 'datetime',
            'reports_count' => 'integer',
            'status' => PostStatusEnum::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    // public function scopeActive(Builder $query): Builder
    // {
    //     return $query->where('status', PostStatusEnum::ACTIVE->value)
    //                 ->orderByDesc('is_featured')
    //                 ->latest();
    // }

    public function getWhatsappLinkAttribute(): string
    {
        $number = preg_replace('/[^0-9]/', '', $this->whatsapp_contact);
        if (str_starts_with($number, '0')) {
            $number = '94' . substr($number, 1);
        }
        $message = urlencode("Hi, I'm interested in your account: {$this->title} (Rs. " . number_format($this->price_lkr) . ") on LK Game Market.");
        return "https://wa.me/{$number}?text={$message}";
    }
}
