<?php

// Emulates a client uploading a Daily Newspaper Edition

$url = 'http://127.0.0.1:8000/api/upload-edition';
$pdfPath = 'sample.pdf'; // Place a sample.pdf in this directory first!

if (!file_exists($pdfPath)) {
    die("❌ Error: Please place a 'sample.pdf' in this directory to test upload.\n");
}

$cFile = new CURLFile(realpath($pdfPath));

$postData = [
    'image' => $cFile,
    'date' => date('Y-m-d'),
    'name' => 'Morning Edition ' . date('Y-m-d')
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

echo "📤 Uploading sample.pdf to Backend...\n";
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response Code: $httpCode\n";
echo "Response: $response\n";

if ($httpCode == 200) {
    echo "✅ Success! Check frontend at http://localhost:3000\n";
} else {
    echo "❌ Failed.\n";
}
