<?php

$consumerKey = "YOUR_CONSUMER_KEY";
$consumerSecret = "YOUR_CONSUMER_SECRET";
$basicAuth = base64_encode($consumerKey . ":" . $consumerSecret);

function getAccessToken($basicAuth) {
    $tokenUrl = "https://uat.buni.kcbgroup.com/token?grant_type=client_credentials";
    $ch = curl_init($tokenUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Basic $basicAuth",
        "Content-Type: application/x-www-form-urlencoded"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($response, true);
    return $data['access_token'];
}

function initiateStkPush($token) {
    $stkUrl = "https://uat.buni.kcbgroup.com/mm/api/request/1.0.0/stkpush";
    $payload = [
        "phoneNumber" => "254712123456",
        "amount" => "1",
        "invoiceNumber" => "1234567890",
        "sharedShortCode" => true,
        "orgShortCode" => "522522",
        "orgPassKey" => "YOUR_ORG_PASSKEY",
        "callbackUrl" => "https://yourdomain.com/webhook",
        "transactionDescription" => "school fee payment"
    ];

    $ch = curl_init($stkUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $token",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

// Usage
$token = getAccessToken($basicAuth);
$response = initiateStkPush($token);
print_r($response);

?>