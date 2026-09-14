<?php
// includes/zarinpal.php

class ZarinPal
{
    private $merchantId;
    private $sandbox = false;
    private $apiUrl = 'https://api.zarinpal.com/pg/v4/payment/';

    public function __construct($merchantId, $sandbox = false)
    {
        $this->merchantId = $merchantId;
        $this->sandbox = $sandbox;
        if ($sandbox) {
            $this->apiUrl = 'https://sandbox.zarinpal.com/pg/v4/payment/';
        }
    }

    /**
     * درخواست پرداخت جدید
     */
    public function request($amount, $callbackUrl, $description, $email = null, $mobile = null)
    {
        $data = [
            'merchant_id' => $this->merchantId,
            'amount' => $amount,
            'callback_url' => $callbackUrl,
            'description' => $description,
            'metadata' => []
        ];

        if ($email) {
            $data['metadata']['email'] = $email;
        }
        if ($mobile) {
            $data['metadata']['mobile'] = $mobile;
        }

        $response = $this->sendRequest('request.json', $data);

        if (isset($response['data']['code']) && $response['data']['code'] == 100) {
            return [
                'success' => true,
                'authority' => $response['data']['authority'],
                'payment_url' => 'https://www.zarinpal.com/pg/StartPay/' . $response['data']['authority']
            ];
        }

        return [
            'success' => false,
            'code' => $response['data']['code'] ?? null,
            'message' => $response['data']['message'] ?? 'خطا در ارتباط با درگاه'
        ];
    }

    /**
     * تأیید پرداخت
     */
    public function verify($authority, $amount)
    {
        $data = [
            'merchant_id' => $this->merchantId,
            'authority' => $authority,
            'amount' => $amount
        ];

        $response = $this->sendRequest('verify.json', $data);

        if (isset($response['data']['code']) && $response['data']['code'] == 100) {
            return [
                'success' => true,
                'ref_id' => $response['data']['ref_id'],
                'card_pan' => $response['data']['card_pan'] ?? null
            ];
        }

        return [
            'success' => false,
            'code' => $response['data']['code'] ?? null,
            'message' => $response['data']['message'] ?? 'خطا در تأیید پرداخت'
        ];
    }

    /**
     * ارسال درخواست به API زرین‌پال
     */
    private function sendRequest($endpoint, $data)
    {
        $url = $this->apiUrl . $endpoint;
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            return json_decode($response, true);
        }

        return [
            'data' => [
                'code' => $httpCode,
                'message' => 'خطا در ارتباط با سرور زرین‌پال'
            ]
        ];
    }
}
?>