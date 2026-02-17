<?php
$opensslPath = 'C:\xampp\php\extras\ssl\openssl.cnf';

$config = [
    "digest_alg" => "sha512",
    "private_key_bits" => 4096,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
    "config" => $opensslPath
];

$res = openssl_pkey_new($config);
if (!$res) {
    die("Failed to generate key: " . openssl_error_string());
}

openssl_pkey_export($res, $privKey, null, $config);
$pubKey = openssl_pkey_get_details($res)["key"];

if (!file_exists('storage/app')) {
    mkdir('storage/app', 0777, true);
}

file_put_contents('storage/app/mothership.private.key', $privKey);
file_put_contents('storage/app/mothership.public.key', $pubKey);

echo "Keys generated successfully in storage/app/";
