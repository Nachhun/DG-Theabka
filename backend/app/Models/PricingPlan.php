<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    protected $fillable = [
        'code',
        'name',
        'name_kh',
        'price_usd',
        'popular',
        'is_active',
        'sort_order',
        'features',
    ];

    protected function casts(): array
    {
        return [
            'price_usd' => 'float',
            'popular' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'features' => 'array',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'nameKh' => $this->name_kh ?? '',
            'priceUsd' => (float) $this->price_usd,
            'popular' => (bool) $this->popular,
            'isActive' => (bool) $this->is_active,
            'sortOrder' => (int) $this->sort_order,
            'features' => is_array($this->features) ? $this->features : [],
        ];
    }

    public static function ensureDefaultsSeeded(): void
    {
        if (self::count() > 0) {
            return;
        }

        $defaults = [
            [
                'code' => 'standard',
                'name' => 'Standard Wedding',
                'name_kh' => 'កញ្ចប់ស្តង់ដារ',
                'price_usd' => 9.00,
                'popular' => false,
                'is_active' => true,
                'sort_order' => 1,
                'features' => [
                    'Unlock Classic, Floral & Minimal templates',
                    'Remove DG.Theabka preview watermark',
                    'Unlimited personalized guest links',
                    'RSVP, Guest Wishes & KHQR Digital Gift',
                ],
            ],
            [
                'code' => 'vip_3d',
                'name' => 'VIP 3D Luxury',
                'name_kh' => 'កញ្ចប់ VIP 3D ប្រណីត',
                'price_usd' => 19.00,
                'popular' => true,
                'is_active' => true,
                'sort_order' => 2,
                'features' => [
                    'Unlock ALL 53 templates (3D Door, 3D Orbit, Royal Suite)',
                    'Full 5-section Love Story & Polaroid/3D Gallery',
                    'Unlimited guests + Bulk CSV + Reception QR Check-In',
                    'Instant Telegram RSVP Alerts + Priority Support',
                ],
            ],
            [
                'code' => 'custom',
                'name' => 'Custom VIP Design',
                'name_kh' => 'កញ្ចប់រចនាពិសេស',
                'price_usd' => 39.00,
                'popular' => false,
                'is_active' => true,
                'sort_order' => 3,
                'features' => [
                    'Everything in VIP 3D Luxury',
                    '1-on-1 custom color, monogram & photo retouching',
                    'Custom background music & guest list setup by our team',
                    'Dedicated support by Ouk Chhunna until wedding day',
                ],
            ],
        ];

        foreach ($defaults as $row) {
            self::updateOrCreate(['code' => $row['code']], $row);
        }
    }
}
