<?php
// HR Dive Article API – PHP example (ext-curl)
// Usage: PILOTERR_API_KEY=your-key php article.php

$params = http_build_query([
    'query' => 'https://www.hrdive.com/news/employees-are-staying-at-their-jobs-longer-as-hiring-and-quitting-slow/876444/',
]);

$ch = curl_init('https://api.piloterr.com/v2/hrdive/article?' . $params);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 120,
    CURLOPT_HTTPHEADER => ['x-api-key: ' . getenv('PILOTERR_API_KEY')],
]);

$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status !== 200) {
    fwrite(STDERR, "Piloterr error $status: $body\n");
    exit(1);
}

$data = json_decode($body, true);
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), PHP_EOL;
