<?php
/**
 * Stripe Service
 * 
 * Handles interaction with Stripe API for payments
 */
class StripeService {
    private $secretKey;
    private $publicKey;

    public function __construct() {
        $this->secretKey = getenv('STRIPE_SECRET_KEY');
        $this->publicKey = getenv('STRIPE_PUBLIC_KEY');
    }

    /**
     * Create a Checkout Session
     */
    public function createCheckoutSession($data) {
        // This would use the Stripe PHP library in a real app.
        // For pure PHP without composer, we can use cURL directly.
        
        if (!$this->secretKey) {
            return ['error' => 'Stripe not configured'];
        }

        $params = [
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => strtolower($data['currency'] ?? 'rwf'),
                    'product_data' => [
                        'name' => 'Donation - Safe Nest Family',
                        'description' => 'Support for family peace and stability',
                    ],
                    'unit_amount' => $data['amount'] * 100, // in cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => baseUrl('/donate/success?session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => baseUrl('/donate/cancel'),
            'customer_email' => $data['email'] ?? null,
        ];

        return $this->apiCall('/v1/checkout/sessions', $params);
    }

    private function apiCall($endpoint, $params) {
        $ch = curl_init('https://api.stripe.com' . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($ch, CURLOPT_USERPWD, $this->secretKey . ':');
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }
}
