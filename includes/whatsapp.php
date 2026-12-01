<?php
declare(strict_types=1);

/** wa.me link that opens WhatsApp with the message already typed (guest just taps Send). */
function wa_link(string $text, string $to = OWNER_WHATSAPP): string
{
    return 'https://wa.me/' . $to . '?text=' . rawurlencode($text);
}

/** Small HTTP helper: works with cURL (XAMPP default) or falls back to file_get_contents. */
function http_request(string $url, ?string $jsonBody = null, array $headers = []): array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        $opts = [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_TIMEOUT => 20, CURLOPT_HTTPHEADER => $headers];
        if ($jsonBody !== null) { $opts[CURLOPT_POST] = true; $opts[CURLOPT_POSTFIELDS] = $jsonBody; }
        curl_setopt_array($ch, $opts);
        $body = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);
        return ['code' => $code, 'body' => (string)$body, 'error' => $err];
    }
    $ctx = stream_context_create(['http' => [
        'method' => $jsonBody !== null ? 'POST' : 'GET', 'header' => implode("\r\n", $headers),
        'content' => $jsonBody ?? '', 'timeout' => 20, 'ignore_errors' => true,
    ]]);
    $body = @file_get_contents($url, false, $ctx);
    $code = 0;
    if (!empty($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) $code = (int)$m[1];
    return ['code' => $code, 'body' => (string)$body, 'error' => $body === false ? 'request failed' : ''];
}

/**
 * Send a WhatsApp message to the resort owner automatically.
 * Tries CallMeBot first, then the Meta Cloud API. Always logs the result.
 *
 * @return array{sent:bool, via:string, status:string, link:string}
 */
function notify_owner(string $kind, string $text): array
{
    $via = 'none'; $status = 'not_configured'; $sent = false;

    if (CALLMEBOT_APIKEY !== '') {
        $via = 'callmebot';
        $url = 'https://api.callmebot.com/whatsapp.php?phone=' . OWNER_WHATSAPP
             . '&text=' . rawurlencode($text) . '&apikey=' . rawurlencode(CALLMEBOT_APIKEY);
        $r = http_request($url);
        $sent = $r['code'] >= 200 && $r['code'] < 300 && stripos($r['body'], 'error') === false;
        $status = $sent ? 'sent' : 'failed: HTTP ' . $r['code'] . ' ' . ($r['error'] ?: substr(strip_tags($r['body']), 0, 120));
    } elseif (WHATSAPP_CLOUD_ENABLED && WHATSAPP_PHONE_NUMBER_ID !== '' && WHATSAPP_ACCESS_TOKEN !== '') {
        $via = 'cloud_api';
        $oneLine = trim(preg_replace('/\s*\n+\s*/', ' | ', $text));       // templates cannot hold line breaks
        $payload = json_encode([
            'messaging_product' => 'whatsapp', 'to' => OWNER_WHATSAPP, 'type' => 'template',
            'template' => ['name' => WHATSAPP_TEMPLATE_NAME, 'language' => ['code' => WHATSAPP_TEMPLATE_LANG],
                'components' => [['type' => 'body', 'parameters' => [['type' => 'text', 'text' => mb_substr($oneLine, 0, 900)]]]]],
        ]);
        $r = http_request('https://graph.facebook.com/' . WHATSAPP_API_VERSION . '/' . WHATSAPP_PHONE_NUMBER_ID . '/messages',
            $payload, ['Authorization: Bearer ' . WHATSAPP_ACCESS_TOKEN, 'Content-Type: application/json']);
        $sent = $r['code'] >= 200 && $r['code'] < 300;
        $status = $sent ? 'sent' : 'failed: HTTP ' . $r['code'] . ' ' . substr($r['body'], 0, 120);
    }

    try {
        db()->prepare('INSERT INTO notifications (kind, body, via, status) VALUES (?,?,?,?)')->execute([$kind, $text, $via, $status]);
    } catch (Throwable $e) { error_log('notify log: ' . $e->getMessage()); }

    return ['sent' => $sent, 'via' => $via, 'status' => $status, 'link' => wa_link($text)];
}
