<?php

namespace App\Services;

/**
 * EmailService
 *
 * Thin wrapper around CodeIgniter 4's built-in Email library.
 * SMTP credentials and the from-address are read from the site settings table
 * at runtime so they can be changed without redeploying code.
 */
class EmailService
{
    /**
     * Send an HTML email.
     *
     * @param string $to      Recipient email address.
     * @param string $subject Email subject line.
     * @param string $body    HTML email body.
     *
     * @return bool True on success, false on failure.
     */
    public function sendMail(string $to, string $subject, string $body): bool
    {
        try {
            $email = \Config\Services::email();

            // Configure SMTP from site settings.
            $config = [
                'protocol' => 'smtp',
                'SMTPHost' => temple_setting('smtp_host', ''),
                'SMTPPort' => (int) temple_setting('smtp_port', 587),
                'SMTPUser' => temple_setting('smtp_user', ''),
                'SMTPPass' => temple_setting('smtp_pass', ''),
                'SMTPCrypto' => 'tls',
                'mailType'   => 'html',
                'charset'    => 'utf-8',
                'newline'    => "\r\n",
            ];

            $email->initialize($config);

            // From address comes from the temple settings.
            $fromAddress = temple_setting('temple_email', '');
            $fromName    = temple_setting('temple_name', 'Puthiyidathu Maha Ganapathi Kshethram');

            if (! empty($fromAddress)) {
                $email->setFrom($fromAddress, $fromName);
            }

            $email->setTo($to);
            $email->setSubject($subject);
            $email->setMessage($body);

            $result = $email->send();

            if (! $result) {
                log_message('error', 'EmailService::sendMail() failed. Debug: ' . $email->printDebugger(['headers']));
            }

            return $result;
        } catch (\Throwable $e) {
            log_message('error', 'EmailService::sendMail() exception: ' . $e->getMessage());

            return false;
        }
    }
}
