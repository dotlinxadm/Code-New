<?php
require_once __DIR__ . '/dev_environment.php';

if (!function_exists('getOrderNotificationConfig')) {
    function getOrderNotificationConfig() {
        $config = [
            // log_only = write planned logs only. send = allow real providers where implemented.
            'mode' => 'send',

            'brand_name' => 'Moving Bazaar',

            'channels' => [
                'user' => [
                    'sms' => true,
                    'whatsapp' => true,
                ],
                'seller' => [
                    'sms' => true,
                    'whatsapp' => true,
                    'email' => true,
                ],
                'admin' => [
                    'sms' => false,
                    'whatsapp' => false,
                    'email' => true,
                ],
            ],

            // Optional hardcoded recipients. Leave empty to use DB/app_control values.
            // Production defaults below; test overrides are applied at the bottom of this function.
            'recipients' => [
                'admin_sms' => '',
                'admin_whatsapp' => '',
                'admin_emails' => array_values(array_filter([getenv('MB_ADMIN_EMAIL') ?: ''])),
            ],

            'smtp' => [
                'provider' => 'zeptomail_smtp',
                'host' => 'smtp.zeptomail.com',
                'port' => 587,
                'secure' => 'tls',
                'auth' => true,
                'username' => getenv('MB_SMTP_USERNAME') ?: '',
                'password' => getenv('MB_SMTP_PASSWORD') ?: '',
                'from_email' => 'noreply@mail.movingbazaar.com',
                'from_name' => 'Moving Bazaar',
                'debug' => true,
            ],

            'sms' => [
                // Empty in production; filled by the test overrides below otherwise.
                'test_contact' => '',
            ],

            'whatsapp' => [
                'base_url' => 'https://wa.mydreamstechnology.in/api/sendtemplate.php',
                'license_number' => getenv('MB_WHATSAPP_LICENSE_NUMBER') ?: '',
                'api_key' => getenv('MB_WHATSAPP_API_KEY') ?: '',

                // Empty in production; filled by the test overrides below otherwise.
                'test_contact' => '',

                'templates' => [
                    'user_order_placed_whatsapp' => [
                        'template' => 'customer_order_status',
                        'params' => [],
                    ],
                    'seller_order_placed_whatsapp' => [
                        'template' => 'seller_app_order_status',
                        'params' => ['{seller_name}', '{order_string}'],
                    ],
                ],
            ],

            'templates' => [
                'user_order_placed_sms' => 'Your {brand_name} order #{order_string} has been placed{payment_text}.{total_text}',

                'seller_order_placed_sms' => 'New {brand_name} order #{order_string}{payment_text}. Items: {items_text}',
                'seller_order_placed_email_subject' => 'New Order #{order_string}',
                'seller_order_placed_email_html' => '
                    <html>
                        <head>
                            <style>
                                table { border-collapse: collapse; width: 100%; }
                                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                                th { background-color: #f2f2f2; }
                            </style>
                        </head>
                        <body>
                            <h2>New {brand_name} Order #{order_string}</h2>
                            <p>Dear {seller_name},</p>
                            <p>You have received a new order{payment_text}.</p>
                            <table>
                                <tr><th>Product</th><th>Qty</th></tr>
                                {items_table}
                            </table>
                        </body>
                    </html>',

                'admin_order_placed_sms' => 'New {brand_name} order #{order_string}{payment_text} has been placed.{total_text}',
                'admin_order_placed_whatsapp' => "New {brand_name} order #{order_string}{payment_text} has been placed.{total_text}\nItems: {all_items_text}",
                'admin_order_placed_email_subject' => 'New Order #{order_string}',
                'admin_order_placed_email_html' => '
                    <html>
                        <head>
                            <style>
                                table { border-collapse: collapse; width: 100%; }
                                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                                th { background-color: #f2f2f2; }
                            </style>
                        </head>
                        <body>
                            <h2>New {brand_name} Order #{order_string}</h2>
                            <p>A new order has been placed{payment_text}.{total_text}</p>
                            <table>
                                <tr><th>Shop</th><th>Product</th><th>Qty</th></tr>
                                {admin_items_table}
                            </table>
                        </body>
                    </html>',
            ],
        ];

        // Test / dev overrides: everything below only applies when the app
        // environment (api/app_env.php or MOVINGBAZAR_ENV) is NOT production.
        if (!movingBazarIsProduction()) {
            $config['sms']['test_contact'] = getenv('MB_TEST_SMS_CONTACT') ?: '';
            $config['whatsapp']['test_contact'] = getenv('MB_TEST_WHATSAPP_CONTACT') ?: '';
            $config['recipients']['admin_emails'] = array_values(array_filter([getenv('MB_TEST_ADMIN_EMAIL') ?: '']));
        }

        return $config;
    }
}
?>
