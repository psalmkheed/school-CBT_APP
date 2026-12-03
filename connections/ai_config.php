<?php

// ============================================================
// GROQ AI CONFIGURATION
// ============================================================

// Load environment variables if available.
if (file_exists(__DIR__ . '/../.env')) {
    $env = parse_ini_file(__DIR__ . '/../.env');

    if (is_array($env)) {
        foreach ($env as $key => $value) {
            if (getenv($key) === false) {
                putenv("$key=$value");
            }
        }
    }
}

// Configuration constants.
if (!defined('GROQ_API_KEY')) {
    define('GROQ_API_KEY', getenv('GROQ_API_KEY') ?: '');
}

if (!defined('GROQ_MODEL')) {
    define('GROQ_MODEL', getenv('GROQ_MODEL') ?: '');
}

if (!defined('GROQ_API_URL')) {
    define(
        'GROQ_API_URL',
        getenv('GROQ_API_URL') ?: 'https://api.groq.com/openai/v1/chat/completions'
    );
}


// ============================================================
// GROQ API REQUEST
// ============================================================

function groq_ask(
    string $system_prompt,
    string $user_prompt,
    int $max_tokens = 4000,
    float $temperature = 0.4,
    bool $json_mode = false
): ?string {

    if (empty(GROQ_API_KEY) || empty(GROQ_MODEL)) {
        error_log('Groq configuration missing.');
        return null;
    }

    $payload = [
        'model' => GROQ_MODEL,

        'messages' => [
            [
                'role' => 'system',
                'content' => $system_prompt
            ],
            [
                'role' => 'user',
                'content' => $user_prompt
            ]
        ],

        'max_tokens' => $max_tokens,
        'temperature' => $temperature
    ];

    if ($json_mode) {
        $payload['response_format'] = [
            'type' => 'json_object'
        ];
    }

    $payload_json = json_encode($payload);

    if ($payload_json === false) {
        error_log('Failed to encode Groq payload: ' . json_last_error_msg());
        return null;
    }

    $ch = curl_init(GROQ_API_URL);

    curl_setopt_array($ch, [

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_POST => true,

        CURLOPT_POSTFIELDS => $payload_json,

        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . GROQ_API_KEY
        ],

        CURLOPT_TIMEOUT => 120,

        CURLOPT_CONNECTTIMEOUT => 15,

        CURLOPT_SSL_VERIFYPEER => true,

        CURLOPT_SSL_VERIFYHOST => 2,

        CURLOPT_FOLLOWLOCATION => false

    ]);

    $response = curl_exec($ch);

    $curl_error = curl_error($ch);

    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false || $http_code < 200 || $http_code >= 300) {

        error_log(
            "Groq API Error: HTTP {$http_code} | {$curl_error} | " .
                (is_string($response) ? $response : '')
        );

        return null;
    }

    $data = json_decode($response, true);

    if (!isset($data['choices'][0]['message']['content'])) {
        error_log('Invalid Groq response structure.');
        return null;
    }

    return $data['choices'][0]['message']['content'];
}
