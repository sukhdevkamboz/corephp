<?php
require __DIR__ . '/db.php';
require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('sk_test_51RuwolDNnyN2gYAykUTZOyypa3esKP6Y2DWhdJCSAvwThxsCQhfIx02MQjc9ktUD1hmes4CDQg9UPvu1lb0TURv800J7dPNGbO'); 

header('Content-Type: application/json');

try {
    
    $input = json_decode(file_get_contents('php://input'), true);

    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => 100*$input['amount'], // amount in cents ($10.00)
        'currency' => 'usd',
        'payment_method_types' => ['card'],
    ]);

    // $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
    // if ($pdo->query($sql)) {
    //     echo json_encode(["message" => "User created successfully"]);
    // } else {
    //     echo json_encode(["error" => $pdo->error]);
    // }

    echo json_encode([
        'clientSecret' => $paymentIntent->client_secret,
    ]);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
