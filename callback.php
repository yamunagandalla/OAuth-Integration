<?php
require_once 'config.php';

if (isset($_GET['code'])) {

    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token);

    // Get user profile information
    $google_service = new Google_Service_Oauth2($client);
    $data = $google_service->userinfo->get();

    // Store user data in session
    $_SESSION['user_email'] = $data->email;
    $_SESSION['user_name'] = $data->name;
    $_SESSION['user_picture'] = $data->picture;

    header('Location: index.php');
    exit();

} else {
    echo "Something went wrong!";
}
