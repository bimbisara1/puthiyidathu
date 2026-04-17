<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // General
            ['key' => 'temple_name',     'value' => 'Puthiyidathu Maha Ganapathi Kshethram',                    'group' => 'general'],
            ['key' => 'temple_tagline',  'value' => 'Seek Blessings, Find Peace',                               'group' => 'general'],
            ['key' => 'temple_address',  'value' => 'Puthiyidathu, Kerala, India',                              'group' => 'general'],
            ['key' => 'temple_phone',    'value' => '+91 9876543210',                                           'group' => 'general'],
            ['key' => 'temple_email',    'value' => 'info@puthiyidathutemple.com',                              'group' => 'general'],
            ['key' => 'temple_founded',  'value' => '1850',                                                     'group' => 'general'],
            ['key' => 'temple_logo',     'value' => '',                                                         'group' => 'general'],
            ['key' => 'temple_favicon',  'value' => '',                                                         'group' => 'general'],

            // Contact
            ['key' => 'contact_address',     'value' => 'Puthiyidathu, Kerala, India - 680001',                'group' => 'contact'],
            ['key' => 'contact_phone',       'value' => '+91 9876543210',                                      'group' => 'contact'],
            ['key' => 'contact_email',       'value' => 'info@puthiyidathutemple.com',                         'group' => 'contact'],
            ['key' => 'google_maps_embed',   'value' => 'https://maps.google.com/maps?q=Puthiyidathu+Temple',  'group' => 'contact'],

            // Social
            ['key' => 'facebook_url',   'value' => '', 'group' => 'social'],
            ['key' => 'instagram_url',  'value' => '', 'group' => 'social'],
            ['key' => 'youtube_url',    'value' => '', 'group' => 'social'],
            ['key' => 'twitter_url',    'value' => '', 'group' => 'social'],

            // SEO
            ['key' => 'meta_title',       'value' => 'Puthiyidathu Maha Ganapathi Kshethram',                                    'group' => 'seo'],
            ['key' => 'meta_description', 'value' => 'Official website of Puthiyidathu Maha Ganapathi Kshethram temple',         'group' => 'seo'],
            ['key' => 'og_image',         'value' => '',                                                                          'group' => 'seo'],

            // Notifications
            ['key' => 'email_notifications', 'value' => '1',                              'group' => 'notifications'],
            ['key' => 'sms_notifications',   'value' => '0',                              'group' => 'notifications'],
            ['key' => 'otp_enabled',         'value' => '0',                              'group' => 'notifications'],
            ['key' => 'admin_email',         'value' => 'admin@puthiyidathutemple.com',   'group' => 'notifications'],

            // Payment
            ['key' => 'payment_gateway',     'value' => 'razorpay', 'group' => 'payment'],
            ['key' => 'razorpay_key_id',     'value' => '',          'group' => 'payment'],
            ['key' => 'razorpay_key_secret', 'value' => '',          'group' => 'payment'],
        ];

        $this->db->table('settings')->insertBatch($data);
    }
}
