<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','username','email','phone','profile_photo',
        'password','role','publisher_slug',
        'website_url','instagram_url', 'location',
    ];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => 'string',
        ];
    }

    /* ===== Helpers Role (opsional) ===== */
    public function isAdmin(): bool
    {
        $r = strtolower((string) $this->role);
        return $r === 'admin' || $r === '1';
    }
    public function isUser(): bool
    {
        $r = strtolower((string) $this->role);
        return $r === 'user' || $r === '2';
    }

    /* ===== Slug Utils ===== */
    public static function uniquePublisherSlug(string $seed, ?int $ignoreId = null): string
    {
        $base = Str::slug($seed) ?: 'user';
        $slug = $base; $i = 1;

        while (
            static::where('publisher_slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id','!=',$ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }
    public function ensurePublisherSlug(bool $save = true): bool
    {
        if (filled($this->publisher_slug)) return false;

        $seed = $this->name ?: strtok((string) $this->email, '@');
        $this->publisher_slug = static::uniquePublisherSlug($seed, $this->id);

        if ($save) $this->save();
        return true;
    }
    public static function backfillMissingPublisherSlugs(): int
    {
        $fixed = 0;
        static::whereNull('publisher_slug')
            ->orWhere('publisher_slug','')
            ->chunkById(100, function ($chunk) use (&$fixed) {
                foreach ($chunk as $u) {
                    if ($u->ensurePublisherSlug(true)) $fixed++;
                }
            });
        return $fixed;
    }

    /* ===== Auto-set saat create ===== */
    protected static function booted(): void
    {
        static::creating(function (self $user) {
            if (empty($user->role)) $user->role = 'user';
            if (empty($user->publisher_slug)) {
                $seed = $user->name ?: strtok((string) $user->email, '@');
                $user->publisher_slug = static::uniquePublisherSlug($seed);
            }
        });
    }

    // ===== Normalisasi URL (otomatis tambah https jika perlu) =====
    public function setWebsiteUrlAttribute($v){
        $this->attributes['website_url'] = $this->normalizeUrl($v);
    }
    public function setInstagramUrlAttribute($v){
        $this->attributes['instagram_url'] = $this->normalizeUrl($v);
    }
    private function normalizeUrl(?string $v): ?string {
        if (!$v) return null;
        $v = trim($v);
        return Str::startsWith($v, ['http://','https://']) ? $v : 'https://'.$v;
    }

    // ===== Relasi Ke Article =====
    public function articles()
    {
        return $this->hasMany(\App\Models\Article::class);
    }

    // (Opsional) accessor foto url default:
    public function getProfilePhotoUrlAttribute(): string
    {
        return $this->profile_photo
            ? asset('storage/'.$this->profile_photo)
            : asset('images/avatar-placeholder.png');
    }

    // (Opsional) location 
    public function setLocationAttribute($v){
    $this->attributes['location'] = $v ? ucwords(strtolower(trim($v))) : null;
}
}
