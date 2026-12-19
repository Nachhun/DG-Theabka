<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $row = self::where('key', $key)->first();

        return $row ? $row->value : $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function merchantSettings(): array
    {
        return [
            'bankName' => self::getValue('merchant_bank_name', env('DG_MERCHANT_BANK', 'ABA Bank (KHQR)')),
            'accountName' => self::getValue('merchant_account_name', env('DG_MERCHANT_ACCOUNT_NAME', 'OUK CHHUNNA')),
            'accountNumber' => self::getValue('merchant_account_number', env('DG_MERCHANT_ACCOUNT_NUMBER', '096 590 0986')),
            'khqrImageUrl' => self::getValue('merchant_khqr_url', env('DG_MERCHANT_KHQR_URL', '')),
            'telegramContact' => self::getValue('merchant_telegram', env('DG_MERCHANT_TELEGRAM', 'https://t.me/+855965900986')),
        ];
    }
}
