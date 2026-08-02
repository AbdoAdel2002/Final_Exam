<?php

$dir = __DIR__ . '/certificates';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$config = array(
    "config" => "C:/xampp/php/extras/ssl/openssl.cnf",
    "digest_alg" => "sha256"
);

$caDn = [
    "countryName" => "US",
    "stateOrProvinceName" => "State",
    "localityName" => "City",
    "organizationName" => "Education Root",
    "organizationalUnitName" => "Education",
    "commonName" => "Education Root"
];

$caPrivKey = openssl_pkey_new(array_merge([
    "private_key_bits" => 2048,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
], $config));

$caCsr = openssl_csr_new($caDn, $caPrivKey, $config);
$caCert = openssl_csr_sign($caCsr, null, $caPrivKey, 3650, $config);

openssl_pkey_export_to_file($caPrivKey, $dir . '/ca.key', null, $config);
openssl_x509_export_to_file($caCert, $dir . '/ca.crt');

// 2. Generate Server Certificate "www.secure-study.com"
$serverDn = [
    "countryName" => "US",
    "stateOrProvinceName" => "State",
    "localityName" => "City",
    "organizationName" => "Secure Study",
    "organizationalUnitName" => "Web",
    "commonName" => "www.secure-study.com"
];

$serverPrivKey = openssl_pkey_new(array_merge([
    "private_key_bits" => 2048,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
], $config));

$serverCsr = openssl_csr_new($serverDn, $serverPrivKey, $config);

// Sign with CA (1 year expiry)
$serverCert = openssl_csr_sign($serverCsr, $caCert, $caPrivKey, 365, $config);

openssl_pkey_export_to_file($serverPrivKey, $dir . '/server.key', null, $config);
openssl_csr_export_to_file($serverCsr, $dir . '/server.csr');
openssl_x509_export_to_file($serverCert, $dir . '/server.crt');

echo "Certificates generated successfully in {$dir}\n";
