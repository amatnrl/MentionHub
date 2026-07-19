<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessIncomingMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TelegramWebhookController extends Controller
{
    public function __invoke(Request $request, User $user): JsonResponse
    {
        ProcessIncomingMessage::dispatch($user->id, $request->all());

        return response()->json(['ok' => true]);
    }
}
