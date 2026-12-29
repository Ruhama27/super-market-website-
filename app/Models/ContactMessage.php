<?php

namespace App\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'subject', 'message', 'ip_address', 'access_token', 'read_at'])]
class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * Replies belonging to this conversation thread.
     */
    public function replies(): HasMany
    {
        return $this->hasMany(MessageReply::class)->orderBy('created_at')->orderBy('id');
    }

    /**
     * Ensure this message has a private unguessable conversation token.
     */
    public function ensureAccessToken(): string
    {
        if (blank($this->access_token)) {
            $this->access_token = Str::random(40);
            $this->save();
        }

        return $this->access_token;
    }

    /**
     * Scope a query to only include unread contact messages.
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }
}
