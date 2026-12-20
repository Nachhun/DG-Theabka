<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\DgSerializer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    /**
     * Public provider configuration (NEVER exposes bot tokens or client secrets).
     */
    public function providers(): JsonResponse
    {
        $googleClientId = trim((string) env('GOOGLE_CLIENT_ID', ''));
        $telegramBotUsername = ltrim(trim((string) env('TELEGRAM_BOT_USERNAME', '')), '@');
        $telegramHasToken = trim((string) env('TELEGRAM_BOT_TOKEN', '')) !== '';

        return response()->json([
            'google' => [
                'enabled' => $googleClientId !== '',
                'clientId' => $googleClientId,
            ],
            'telegram' => [
                'enabled' => $telegramBotUsername !== '' && $telegramHasToken,
                'botUsername' => $telegramBotUsername,
            ],
        ]);
    }

    /**
     * Verify Google Identity Services ID token (JWT) server-side and issue Sanctum token.
     */
    public function google(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'credential' => ['required', 'string', 'max:4096'],
        ]);

        $expectedClientId = trim((string) env('GOOGLE_CLIENT_ID', ''));
        if ($expectedClientId === '') {
            return response()->json([
                'message' => 'Google Sign-In is not configured yet on the server (set GOOGLE_CLIENT_ID in backend/.env).',
            ], 503);
        }

        try {
            $resp = Http::timeout(8)->get('https://oauth2.googleapis.com/tokeninfo', [
                'id_token' => $validated['credential'],
            ]);
        } catch (\Throwable) {
            return response()->json(['message' => 'Unable to reach Google verification service.'], 502);
        }

        if (! $resp->ok()) {
            return response()->json(['message' => 'Invalid or expired Google credential.'], 401);
        }

        $payload = $resp->json();
        $aud = (string) ($payload['aud'] ?? '');
        $sub = (string) ($payload['sub'] ?? '');
        $email = strtolower(trim((string) ($payload['email'] ?? '')));
        $emailVerified = filter_var($payload['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($aud !== $expectedClientId || $sub === '' || $email === '' || ! $emailVerified) {
            return response()->json(['message' => 'Google token audience or email verification failed.'], 401);
        }

        $name = trim((string) ($payload['name'] ?? explode('@', $email)[0]));
        $avatar = (string) ($payload['picture'] ?? '');

        $user = User::where('google_id', $sub)->orWhere('email', $email)->first();

        if ($user) {
            $user->update([
                'google_id' => $sub,
                'avatar_url' => $avatar ?: $user->avatar_url,
            ]);
        } else {
            $user = User::create([
                'name' => $name ?: 'Google User',
                'email' => $email,
                'password' => Str::random(32),
                'role' => 'user',
                'google_id' => $sub,
                'avatar_url' => $avatar ?: null,
                'email_verified_at' => now(),
            ]);
        }

        $token = $user->createToken('dg-google-auth')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => DgSerializer::user($user->fresh()),
        ]);
    }

    /**
     * Verify Telegram Login Widget HMAC-SHA256 signature server-side and issue Sanctum token.
     */
    public function telegram(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'numeric'],
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['nullable', 'string', 'max:120'],
            'username' => ['nullable', 'string', 'max:64'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'auth_date' => ['required', 'integer'],
            'hash' => ['required', 'string', 'size:64'],
        ]);

        $botToken = trim((string) env('TELEGRAM_BOT_TOKEN', ''));
        if ($botToken === '') {
            return response()->json([
                'message' => 'Telegram Login is not configured yet on the server (set TELEGRAM_BOT_TOKEN in backend/.env).',
            ], 503);
        }

        // Reject stale auth payloads older than 24 hours
        if (abs(time() - (int) $validated['auth_date']) > 86400) {
            return response()->json(['message' => 'Telegram authentication expired. Please try again.'], 401);
        }

        // Official Telegram data-check-string verification
        $checkFields = collect($validated)
            ->except('hash')
            ->filter(fn ($v) => $v !== null && $v !== '')
            ->sortKeys()
            ->map(fn ($v, $k) => "{$k}={$v}")
            ->implode("\n");

        $secretKey = hash('sha256', $botToken, true);
        $expectedHash = hash_hmac('sha256', $checkFields, $secretKey);

        if (! hash_equals($expectedHash, strtolower($validated['hash']))) {
            return response()->json(['message' => 'Invalid Telegram authentication signature.'], 401);
        }

        $tgId = (string) $validated['id'];
        $fullName = trim($validated['first_name'].' '.($validated['last_name'] ?? ''));
        $username = $validated['username'] ?? null;
        $photo = $validated['photo_url'] ?? null;

        $user = User::where('telegram_id', $tgId)->first();

        if ($user) {
            $user->update([
                'name' => $fullName ?: $user->name,
                'telegram_username' => $username ?: $user->telegram_username,
                'avatar_url' => $photo ?: $user->avatar_url,
            ]);
        } else {
            $user = User::create([
                'name' => $fullName ?: ('Telegram User '.$tgId),
                'email' => "tg_{$tgId}@telegram.dgtheabka.local",
                'password' => Str::random(32),
                'role' => 'user',
                'telegram_id' => $tgId,
                'telegram_username' => $username,
                'avatar_url' => $photo,
            ]);
        }

        $token = $user->createToken('dg-telegram-auth')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => DgSerializer::user($user->fresh()),
        ]);
    }
}
