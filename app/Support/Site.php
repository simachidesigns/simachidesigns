<?php
namespace App\Support;
use App\Models\Setting;

class Site
{
    public const DEFAULTS = [
        'phone' => '+65 6298 1466 ',
        'phone_href' => '+65 6298 1466 ',
        'email' => 'enquiry@simachidesigns.com',
        'office' => 'Trapezoid Signia Park, 9th floor, Unit number 904, Plot A-27A, Sector-62, Noida, Uttar Pradesh India - 201301',
        'factory' => '',
        'whatsapp' => '6562981466 ',
        'facebook' => 'https://www.facebook.com/simachidesigns/',
        'youtube' => 'https://www.youtube.com/@simachidesigns',
        'linkedin' => 'https://www.linkedin.com/company/simachidesigns/',
        'instagram' => 'https://www.instagram.com/simachidesigns/',
        'pinterest' => 'https://in.pinterest.com/simachidesigns/',
        'hero_kicker' => 'India  ·  Singapore ',
        'hero_title' => 'One team.Concept to handover.',
        'hero_text' => 'Design-led fit-out, project management and execution for retail, hospitality, workplace and residential spaces.',
        'hero_image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=2200&q=80',
    ];

    public static function get(string $key, ?string $default = null): string
    {
        $fallback = $default ?? (self::DEFAULTS[$key] ?? '');

        return (string) (Setting::query()->where('key', $key)->value('value') ?? $fallback);
    }

    public static function bag(): array
    {
        $stored = Setting::query()->pluck('value', 'key')->all();

        return array_merge(self::DEFAULTS, array_filter($stored, fn ($value) => $value !== null && $value !== ''));
    }
};
