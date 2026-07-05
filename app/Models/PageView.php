<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageView extends Model
{
    use HasFactory;

    protected $fillable = [
        'url', 'path', 'ip_address', 'user_agent',
        'referer', 'country', 'device', 'browser',
    ];

    /**
     * Detect device type from user agent string
     */
    public static function detectDevice(string $userAgent): string
    {
        $ua = strtolower($userAgent);
        if (preg_match('/tablet|ipad|playbook|silk/i', $ua)) return 'tablet';
        if (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/i', $ua)) return 'mobile';
        return 'desktop';
    }

    /**
     * Detect browser name from user agent string
     */
    public static function detectBrowser(string $userAgent): string
    {
        if (str_contains($userAgent, 'Firefox') && !str_contains($userAgent, 'Seamonkey')) return 'Firefox';
        if (str_contains($userAgent, 'Seamonkey')) return 'SeaMonkey';
        if (str_contains($userAgent, 'Chrome') && !str_contains($userAgent, 'Chromium')) return 'Chrome';
        if (str_contains($userAgent, 'Chromium')) return 'Chromium';
        if (str_contains($userAgent, 'Safari') && !str_contains($userAgent, 'Chrome') && !str_contains($userAgent, 'Chromium')) return 'Safari';
        if (str_contains($userAgent, 'OPR') || str_contains($userAgent, 'Opera')) return 'Opera';
        if (str_contains($userAgent, 'MSIE') || str_contains($userAgent, 'Trident')) return 'IE';
        if (str_contains($userAgent, 'Edg')) return 'Edge';
        return 'Khác';
    }
}
