<?php

namespace App\Services;

/**
 * SmsService
 *
 * Abstraction layer for SMS delivery.
 *
 * Currently implemented as a stub that logs the outgoing message.
 * To integrate a real provider, replace the stub body with the appropriate
 * SDK call:
 *
 *   Twilio:
 *     $twilio = new \Twilio\Rest\Client($accountSid, $authToken);
 *     $twilio->messages->create($phone, ['from' => $fromNumber, 'body' => $message]);
 *
 *   MSG91:
 *     Use MSG91's HTTP API or their official PHP SDK:
 *     https://github.com/MSG91/msg91-php
 *
 * The provider is read from the 'sms_provider' site setting so it can be
 * switched without code changes once the SDKs are installed.
 */
class SmsService
{
    /**
     * Send an SMS message to a phone number.
     *
     * @param string $phone   Recipient phone number (E.164 format recommended, e.g. +919876543210).
     * @param string $message SMS body text.
     *
     * @return bool True on success (or stub), false on failure.
     */
    public function sendSms(string $phone, string $message): bool
    {
        try {
            $provider = temple_setting('sms_provider', 'twilio');

            // --- Stub implementation ---
            // Replace this block with the real provider SDK call when ready.
            log_message('info', sprintf(
                'SmsService [%s] → %s: %s',
                $provider,
                $phone,
                $message
            ));

            // TODO: Integrate provider SDK here.
            // Example for Twilio:
            //   $sid   = temple_setting('twilio_account_sid');
            //   $token = temple_setting('twilio_auth_token');
            //   $from  = temple_setting('twilio_from_number');
            //   $client = new \Twilio\Rest\Client($sid, $token);
            //   $client->messages->create($phone, ['from' => $from, 'body' => $message]);
            //
            // Example for MSG91:
            //   $authKey  = temple_setting('msg91_auth_key');
            //   $senderId = temple_setting('msg91_sender_id');
            //   // … MSG91 HTTP API call …

            return true;
        } catch (\Throwable $e) {
            log_message('error', 'SmsService::sendSms() exception: ' . $e->getMessage());

            return false;
        }
    }
}
