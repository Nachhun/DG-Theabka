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
            'bankName' => self::getValue('merchant_bank_name', config('dg.merchant.bank', 'ABA Bank (KHQR)')),
            'accountName' => self::getValue('merchant_account_name', config('dg.merchant.account_name', 'OUK CHHUNNA')),
            'accountNumber' => self::getValue('merchant_account_number', config('dg.merchant.account_number', '096 590 0986')),
            'khqrImageUrl' => self::getValue('merchant_khqr_url', config('dg.merchant.khqr_url', '')),
            'telegramContact' => self::getValue('merchant_telegram', config('dg.merchant.telegram', 'https://t.me/+855965900986')),
        ];
    }

    public static function socialAuthConfig(): array
    {
        $dbGoogle = trim((string) self::getValue('google_client_id', ''));
        $dbTgUser = trim((string) self::getValue('telegram_bot_username', ''));
        $dbTgToken = trim((string) self::getValue('telegram_bot_token', ''));

        $googleClientId = $dbGoogle !== '' ? $dbGoogle : trim((string) config('dg.social.google_client_id', env('GOOGLE_CLIENT_ID', '')));
        $telegramBotUsername = ltrim($dbTgUser !== '' ? $dbTgUser : trim((string) config('dg.social.telegram_bot_username', env('TELEGRAM_BOT_USERNAME', ''))), '@');
        $telegramBotToken = $dbTgToken !== '' ? $dbTgToken : trim((string) config('dg.social.telegram_bot_token', env('TELEGRAM_BOT_TOKEN', '')));

        return [
            'googleClientId' => $googleClientId,
            'telegramBotUsername' => $telegramBotUsername,
            'telegramBotToken' => $telegramBotToken,
        ];
    }
}
