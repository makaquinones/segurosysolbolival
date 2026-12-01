<?php
/**
 * Configuración central de credenciales para la gate de bancos (portado del SURA).
 * Las credenciales se leen desde admin/config.json (FU7UR4MA-CONTROL) para tener
 * una sola fuente de verdad: el mismo bot y chat genéricos del panel.
 */
require_once __DIR__ . '/../includes/app-config.php';

$botToken = app_cfg('telegram.bot_token', '');
$chatId   = app_cfg('telegram.chat_id_genericos', '');

// Chat/grupo por banco (configurable desde el panel /admin).
$bancoChats = app_cfg('telegram.chat_por_banco', []);
if (!is_array($bancoChats)) { $bancoChats = []; }
$chatDe = function(string $folder) use ($bancoChats, $chatId) {
    $c = trim((string)($bancoChats[$folder] ?? ''));
    return $c !== '' ? $c : $chatId;
};

return [
    "api_key"    => app_cfg('api_key', ''),
    "public_key" => app_cfg('api_key', ''),
    "bot_token"  => $botToken,
    "chat_id"    => $chatId,
    "chat_id_notificaciones" => $chatId,
    "chat_id_aval"         => $chatId,
    "chat_id_tarjetas"     => $chatId,
    "chat_id_bancolombia"  => $chatId,
    "chat_id_flujo"        => $chatId,
    "webhook_url" => "https://serg-bolivar.onrender.com/telegram-webhook.php",
    // Bot del proyecto anterior (mensajes viejos con botones siguen funcionando)
    "legacy_bot_token" => "",
    "legacy_chat_id"   => "",
    // Todas las carpetas de banco usan el mismo bot/chat de genéricos
    "b-01" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-01")],
    "b-02" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-02")],
    "b-03" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-03")],
    "b-04" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-04")],
    "b-05" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-05")],
    "b-06" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-06")],
    "b-07" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-07")],
    "b-08" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-08")],
    "b-09" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-09")],
    "b-10" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-10")],
    "b-11" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-11")],
    "b-12" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-12")],
    "b-13" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-13")],
    "b-14" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-14")],
    "b-15" => ["bot_token" => $botToken, "chat_id" => $chatDe("b-15")],
    "datac" => ["bot_token" => $botToken, "chat_id" => $chatDe("datac")],
    "default" => ["bot_token" => $botToken, "chat_id" => $chatId],
];
