<?php


use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('login-channel', function ($user) {
    Log::info('Usuario autenticado: ' . $user->id);
    return $user; // O una condición para autorizar al usuario
});

  