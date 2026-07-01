<?php
$apiKey = 'AIzaSyAI7WyboGJJlemWLlkYH3UoYr3r5WKOuF8';
$models = ['gemini-2.0-flash-lite', 'gemini-2.5-flash', 'gemini-2.5-pro'];

foreach ($models as $model) {
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . $apiKey;
    $payload = [
        'contents' => [
            [
                'parts' => [
                    ['text' => 'Hello']
                ]
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "Model: " . $model . " | HTTP Code: " . $httpCode . "\n";
    if ($httpCode === 200) {
        $result = json_decode($response, true);
        echo "Reply: " . ($result['candidates'][0]['content']['parts'][0]['text'] ?? 'Empty') . "\n\n";
    } else {
        echo "Response: " . $response . "\n\n";
    }
}
?>
