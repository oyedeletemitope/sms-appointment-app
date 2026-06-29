<?php

namespace App\Service;

use Twilio\Rest\Client;

class TwilioService
{
    private $client;
    private $fromNumber;

    public function __construct()
    {
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_TOKEN');
        $this->fromNumber = env('TWILIO_FROM_NUMBER');

        $this->client = new Client($sid, $token);
    }

    public function sendSMS($to, $message)
    {
        return $this->client->messages->create(
            $to,
            [
                'from' => $this->fromNumber,
                'body' => $message
            ]
        );
    }
}
