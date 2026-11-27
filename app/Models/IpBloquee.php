<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Adresse IP bannie temporairement (piège à robots, aspirateur de site, scanner de failles).
 */
class IpBloquee extends Model
{
    protected $table = 'ips_bloquees';

    protected $fillable = ['ip', 'motif', 'chemin', 'agent', 'bloquee_jusqua'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['bloquee_jusqua' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saved(fn (self $ip) => Cache::forget(self::cleCache($ip->ip)));
        static::deleted(fn (self $ip) => Cache::forget(self::cleCache($ip->ip)));
    }

    public static function cleCache(string $ip): string
    {
        return 'securite.ip-bloquee.'.sha1($ip);
    }

    /**
     * Vérification rapide (mise en cache 5 minutes) à chaque requête.
     */
    public static function estBloquee(string $ip): bool
    {
        return Cache::remember(self::cleCache($ip), now()->addMinutes(5), fn (): bool => static::query()
            ->where('ip', $ip)
            ->where('bloquee_jusqua', '>', now())
            ->exists());
    }
}
