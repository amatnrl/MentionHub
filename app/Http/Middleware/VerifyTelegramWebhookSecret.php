<?php

namespace App\Http\Middleware;

use App\Models\BotSetting;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyTelegramWebhookSecret
{
    public function handle(Request $request, Closure $next): Response
    {
        $routeUser = $request->route('user');
        $user = $routeUser instanceof User ? $routeUser : User::find($routeUser);

        if (! $user) {
            abort(404);
        }

        $expected = BotSetting::activeWebhookSecretFor($user);

        if (blank($expected) || ! hash_equals($expected, (string) $request->header('X-Telegram-Bot-Api-Secret-Token'))) {
            abort(403, 'Token rahasia webhook tidak valid.');
        }

        return $next($request);
    }
}
