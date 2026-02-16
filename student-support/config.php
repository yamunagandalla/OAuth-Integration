<?php
require_once 'vendor/autoload.php';

session_start();

$client = new Google_Client();

// 🔐 Paste your real credentials here
$client->setClientId('143616802379-9qcrgg4os6ot093q9uta0jiqp4smsado.apps.googleusercontent.com');
$client->setClientSecret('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');

$client->setRedirectUri('http://localhost/support-app/callback.php');

// Request basic profile + email
$client->addScope("email");
$client->addScope("profile");
