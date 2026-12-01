<?php
require_once __DIR__ . '/otp_sender.php';
require_once __DIR__ . '/sendEmail.php';
require_once __DIR__ . '/dev_environment.php';
require_once __DIR__ . '/order_notification_config.php';

if (file_exists(__DIR__ . '/phpMailer/vendor/autoload.php')) {
    require_once __DIR__ . '/phpMailer/vendor/autoload.php';
}

if (!function_exists('sendOrderPlacedSmsToUser')) {
    function sendOrderPlacedSmsToUser($conn, $userId, $orderString, $phone = '', $totalAmount = null) {
        if (!$phone && $userId) {
            $result = $conn->query("SELECT user_phone_number FROM user WHERE user_id='" . $conn->real_escape_string((string)$userId) . "'");
            if ($result && $result->num_rows) {
                $row = $result->fetch_assoc();
                $phone = $row['user_phone_number'] ?? '';
            }
        }

        if (!$phone) {
            return null;
        }

        $config = getOrderNotificationConfig();
        $message = renderOrderNotificationTemplate(
            $config['templates']['user_order_placed_sms'],
            buildOrderTemplateVars($orderString, '', $totalAmount)
        );

        return Send_SMS($phone, urlencode($message), 'order_placed');
    }
}

if (!function_exists('getAdminOrderEmailRecipients')) {
    function getAdminOrderEmailRecipients($conn) {
        $config = getOrderNotificationConfig();
        $configuredEmails = array_filter(array_map('trim', $config['recipients']['admin_emails'] ?? []));
        if (!empty($configuredEmails)) {
            return array_values(array_unique($configuredEmails));
        }

        $emails = [];
        $result = $conn->query("SELECT email FROM login WHERE control='0' AND email IS NOT NULL AND email != '' AND login_status=1");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $email = trim($row['email'] ?? '');
                if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $emails[] = $email;
                }
            }
        }

        return array_values(array_unique($emails));
    }
}

if (!function_exists('orderNotificationChannelEnabled')) {
    function orderNotificationChannelEnabled($recipientType, $channel) {
        $config = getOrderNotificationConfig();
        return !empty($config['channels'][$recipientType][$channel]);
    }
}

if (!function_exists('renderOrderNotificationTemplate')) {
    function renderOrderNotificationTemplate($template, $vars) {
        $replacements = [];

        foreach ($vars as $key => $value) {
            $replacements['{' . $key . '}'] = (string)$value;
        }

        return strtr($template, $replacements);
    }
}

if (!function_exists('sendOrderWhatsAppTemplate')) {
    function sendOrderWhatsAppTemplate($conn, $message) {
        $config = getOrderNotificationConfig();
        $whatsappConfig = $config['whatsapp'] ?? [];
        $templateConfig = $whatsappConfig['templates'][$message['message_type']] ?? null;

        if (!$templateConfig) {
            return false;
        }

        $contact = trim((string)($whatsappConfig['test_contact'] ?? '')) ?: trim((string)$message['recipient']);
        if (!$contact) {
            return false;
        }

        $vars = $message['template_vars'] ?? [];
        $params = [];
        foreach (($templateConfig['params'] ?? []) as $paramTemplate) {
            $params[] = renderOrderNotificationTemplate($paramTemplate, $vars);
        }

        $query = [
            'LicenseNumber' => $whatsappConfig['license_number'] ?? '',
            'APIKey' => $whatsappConfig['api_key'] ?? '',
            'Contact' => $contact,
            'Template' => $templateConfig['template'] ?? '',
        ];

        if (!empty($params)) {
            $query['Param'] = implode(',', $params);
        }

        $url = rtrim((string)($whatsappConfig['base_url'] ?? ''), '?') . '?' . http_build_query($query);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        $response = curl_exec($ch);
        $error = curl_errno($ch) ? curl_error($ch) : null;
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $status = (!$error && $httpCode >= 200 && $httpCode < 300) ? 'sent' : 'failed';
        logOutboundMessage($conn, [
            'channel' => 'whatsapp',
            'message_type' => $message['message_type'],
            'recipient_type' => $message['recipient_type'],
            'recipient' => $contact,
            'message_body' => $message['message_body'] ?? '',
            'status' => $status,
            'provider' => 'wa.mydreamstechnology.in',
            'provider_response' => json_encode([
                'http_code' => $httpCode,
                'error' => $error,
                'response' => $response,
                'template' => $templateConfig['template'] ?? '',
                'params' => $params,
            ]),
            'source' => $_SERVER['SCRIPT_NAME'] ?? null,
            'reference_type' => $message['reference_type'] ?? 'order',
            'reference_id' => $message['reference_id'] ?? null,
        ]);

        return $status === 'sent';
    }
}

if (!function_exists('buildOrderTemplateVars')) {
    function buildOrderTemplateVars($orderString, $paymentLabel = '', $totalAmount = null, $extra = []) {
        $config = getOrderNotificationConfig();
        $paymentText = $paymentLabel ? " via $paymentLabel" : "";
        $totalText = ($totalAmount !== null && $totalAmount !== '') ? " Total: $totalAmount." : "";

        return array_merge([
            'brand_name' => $config['brand_name'] ?? 'Moving Bazaar',
            'order_string' => $orderString,
            'payment_label' => $paymentLabel,
            'payment_text' => $paymentText,
            'total_amount' => $totalAmount,
            'total_text' => $totalText,
        ], $extra);
    }
}

if (!function_exists('buildOrderEmailTableRows')) {
    function buildOrderEmailTableRows($conn, $shops) {
        $rows = '';

        foreach ($shops as $shopId => $items) {
            $shopName = 'Shop #' . $shopId;
            $result = $conn->query("SELECT login_name FROM login WHERE login_id='" . $conn->real_escape_string((string)$shopId) . "'");
            if ($result && $result->num_rows) {
                $row = $result->fetch_assoc();
                $shopName = $row['login_name'] ?: $shopName;
            }

            foreach ($items as $item) {
                $productName = htmlspecialchars($item['product_name'] ?? '', ENT_QUOTES, 'UTF-8');
                $quantity = htmlspecialchars((string)($item['quantity'] ?? ''), ENT_QUOTES, 'UTF-8');
                $safeShopName = htmlspecialchars($shopName, ENT_QUOTES, 'UTF-8');
                $rows .= "<tr><td>{$safeShopName}</td><td>{$productName}</td><td>{$quantity}</td></tr>";
            }
        }

        return $rows;
    }
}

if (!function_exists('buildSellerItemsTable')) {
    function buildSellerItemsTable($items) {
        $rows = '';

        foreach ($items as $item) {
            $productName = htmlspecialchars((string)($item['product_name'] ?? ''), ENT_QUOTES, 'UTF-8');
            $quantity = htmlspecialchars((string)($item['quantity'] ?? ''), ENT_QUOTES, 'UTF-8');
            $rows .= "<tr><td>{$productName}</td><td>{$quantity}</td></tr>";
        }

        return $rows;
    }
}

if (!function_exists('buildAdminItemsTable')) {
    function buildAdminItemsTable($conn, $shops) {
        $rows = '';

        foreach ($shops as $shopId => $items) {
            $seller = getOrderSellerContact($conn, $shopId);
            $shopName = htmlspecialchars((string)$seller['name'], ENT_QUOTES, 'UTF-8');

            foreach ($items as $item) {
                $productName = htmlspecialchars((string)($item['product_name'] ?? ''), ENT_QUOTES, 'UTF-8');
                $quantity = htmlspecialchars((string)($item['quantity'] ?? ''), ENT_QUOTES, 'UTF-8');
                $rows .= "<tr><td>{$shopName}</td><td>{$productName}</td><td>{$quantity}</td></tr>";
            }
        }

        return $rows;
    }
}

if (!function_exists('buildAllOrderItemsText')) {
    function buildAllOrderItemsText($shops) {
        $lines = [];

        foreach ($shops as $items) {
            $text = buildShopOrderItemsText($items);
            if ($text) {
                $lines[] = $text;
            }
        }

        return implode('; ', $lines);
    }
}

if (!function_exists('buildShopOrderItemsText')) {
    function buildShopOrderItemsText($items) {
        $lines = [];

        foreach ($items as $item) {
            $name = trim((string)($item['product_name'] ?? 'Product'));
            $quantity = trim((string)($item['quantity'] ?? ''));
            $lines[] = $quantity ? "$name x $quantity" : $name;
        }

        return implode(', ', $lines);
    }
}

if (!function_exists('buildSellerOrderEmailBody')) {
    function buildSellerOrderEmailBody($orderString, $items, $paymentLabel = '') {
        $config = getOrderNotificationConfig();
        $template = $config['templates']['seller_order_placed_email_html'];
        $vars = buildOrderTemplateVars($orderString, $paymentLabel, null, [
            'seller_name' => 'Shop Owner',
            'items_table' => buildSellerItemsTable($items),
        ]);

        return renderOrderNotificationTemplate($template, $vars);
    }
}

if (!function_exists('getOrderSellerContact')) {
    function getOrderSellerContact($conn, $shopId) {
        $shopId = $conn->real_escape_string((string)$shopId);
        $result = $conn->query("SELECT login_name, login_phone_number, email FROM login WHERE login_id='$shopId' LIMIT 1");

        if (!$result || !$result->num_rows) {
            return [
                'name' => "Shop #$shopId",
                'phone' => '',
                'email' => '',
            ];
        }

        $row = $result->fetch_assoc();

        return [
            'name' => $row['login_name'] ?? "Shop #$shopId",
            'phone' => $row['login_phone_number'] ?? '',
            'email' => $row['email'] ?? '',
        ];
    }
}

if (!function_exists('logPlannedOrderMessage')) {
    function logPlannedOrderMessage($conn, $message) {
        $config = getOrderNotificationConfig();
        $message = array_merge([
            'channel' => '',
            'message_type' => '',
            'recipient_type' => '',
            'recipient' => '',
            'subject' => null,
            'message_body' => '',
            'status' => 'planned_not_sent',
            'provider' => 'order_notification_logger',
            'source' => $_SERVER['SCRIPT_NAME'] ?? null,
            'reference_type' => 'order',
            'reference_id' => null,
        ], $message);

        $logLine = json_encode([
            'timestamp' => date('c'),
            'event' => 'Order notification planned',
            'context' => $message,
        ], JSON_UNESCAPED_SLASHES) . PHP_EOL;

        file_put_contents(__DIR__ . '/order_notification.log', $logLine, FILE_APPEND);

        if (!empty($message['recipient_type'])) {
            $recipientType = preg_replace('/[^a-z0-9_-]/i', '', (string)$message['recipient_type']);
            file_put_contents(__DIR__ . "/order_notification_{$recipientType}.log", $logLine, FILE_APPEND);
        }

        movingBazarDevLog('Order notification planned', $message);
        logOutboundMessage($conn, $message);
        $logId = ($conn instanceof mysqli) ? $conn->insert_id : null;

        $sendStatus = $message['status'];
        if (($config['mode'] ?? 'log_only') === 'send' && $message['channel'] === 'email') {
            $sendStatus = sendEmail(
                $config['smtp']['from_email'] ?? '',
                $config['smtp']['password'] ?? '',
                $message['recipient'],
                $message['subject'] ?? '',
                $message['message_body'] ?? ''
            ) ? 'sent' : 'failed';
        }

        if (($config['mode'] ?? 'log_only') === 'send' && $message['channel'] === 'whatsapp') {
            $sendStatus = sendOrderWhatsAppTemplate($conn, $message) ? 'sent' : 'failed';
        }

        if (($config['mode'] ?? 'log_only') === 'send' && $message['channel'] === 'sms') {
            $smsRecipient = trim((string)($config['sms']['test_contact'] ?? '')) ?: $message['recipient'];
            $sendStatus = Send_SMS(
                $smsRecipient,
                urlencode($message['message_body'] ?? ''),
                $message['message_type'] ?? 'order_sms'
            ) ? 'sent' : 'failed';
        }

        if ($logId && $sendStatus !== $message['status'] && $conn instanceof mysqli) {
            $conn->query(
                "UPDATE outbound_message_log SET status='" . $conn->real_escape_string($sendStatus) . "' WHERE outbound_message_log_id=" . (int)$logId
            );
        }

        return [
            'channel' => $message['channel'],
            'message_type' => $message['message_type'],
            'recipient_type' => $message['recipient_type'],
            'recipient' => $message['recipient'],
            'status' => $sendStatus,
        ];
    }
}

if (!function_exists('logOrderPlacedNotifications')) {
    function logOrderPlacedNotifications($conn, $orderString, $shops, $userPhone = '', $totalAmount = null, $paymentLabel = '') {
        $config = getOrderNotificationConfig();
        $templates = $config['templates'];
        $results = [];
        $baseVars = buildOrderTemplateVars($orderString, $paymentLabel, $totalAmount, [
            'all_items_text' => buildAllOrderItemsText($shops),
            'admin_items_table' => buildAdminItemsTable($conn, $shops),
        ]);

        if ($userPhone) {
            if (orderNotificationChannelEnabled('user', 'sms')) {
                $results[] = logPlannedOrderMessage($conn, [
                    'channel' => 'sms',
                    'message_type' => 'user_order_placed_sms',
                    'recipient_type' => 'user',
                    'recipient' => $userPhone,
                    'message_body' => renderOrderNotificationTemplate($templates['user_order_placed_sms'], $baseVars),
                    'reference_id' => $orderString,
                ]);
            }

            if (orderNotificationChannelEnabled('user', 'whatsapp')) {
                $results[] = logPlannedOrderMessage($conn, [
                    'channel' => 'whatsapp',
                    'message_type' => 'user_order_placed_whatsapp',
                    'recipient_type' => 'user',
                    'recipient' => $userPhone,
                    'message_body' => 'WhatsApp template: customer_order_status',
                    'template_vars' => $baseVars,
                    'reference_id' => $orderString,
                ]);
            }
        }

        foreach ($shops as $shopId => $items) {
            $seller = getOrderSellerContact($conn, $shopId);
            $sellerVars = array_merge($baseVars, [
                'seller_name' => $seller['name'],
                'items_text' => buildShopOrderItemsText($items),
                'items_table' => buildSellerItemsTable($items),
            ]);

            if (!empty($seller['phone']) && orderNotificationChannelEnabled('seller', 'sms')) {
                $results[] = logPlannedOrderMessage($conn, [
                    'channel' => 'sms',
                    'message_type' => 'seller_order_placed_sms',
                    'recipient_type' => 'seller',
                    'recipient' => $seller['phone'],
                    'message_body' => renderOrderNotificationTemplate($templates['seller_order_placed_sms'], $sellerVars),
                    'reference_id' => $orderString,
                ]);
            }

            if (!empty($seller['phone']) && orderNotificationChannelEnabled('seller', 'whatsapp')) {
                $results[] = logPlannedOrderMessage($conn, [
                    'channel' => 'whatsapp',
                    'message_type' => 'seller_order_placed_whatsapp',
                    'recipient_type' => 'seller',
                    'recipient' => $seller['phone'],
                    'message_body' => 'WhatsApp template: seller_order_status',
                    'template_vars' => $sellerVars,
                    'reference_id' => $orderString,
                ]);
            }

            if (!empty($seller['email']) && orderNotificationChannelEnabled('seller', 'email')) {
                $results[] = logPlannedOrderMessage($conn, [
                    'channel' => 'email',
                    'message_type' => 'seller_order_placed_email',
                    'recipient_type' => 'seller',
                    'recipient' => $seller['email'],
                    'subject' => renderOrderNotificationTemplate($templates['seller_order_placed_email_subject'], $sellerVars),
                    'message_body' => renderOrderNotificationTemplate($templates['seller_order_placed_email_html'], $sellerVars),
                    'reference_id' => $orderString,
                ]);
            }
        }

        $appControlResult = $conn->query("SELECT mobile_number, whatsapp FROM app_control LIMIT 1");
        $appControl = ($appControlResult && $appControlResult->num_rows) ? $appControlResult->fetch_assoc() : [];
        $adminSms = trim((string)($config['recipients']['admin_sms'] ?? '')) ?: ($appControl['mobile_number'] ?? '');
        $adminWhatsapp = trim((string)($config['recipients']['admin_whatsapp'] ?? '')) ?: ($appControl['whatsapp'] ?? '');

        if (!empty($adminSms) && orderNotificationChannelEnabled('admin', 'sms')) {
            $results[] = logPlannedOrderMessage($conn, [
                'channel' => 'sms',
                'message_type' => 'admin_order_placed_sms',
                'recipient_type' => 'admin',
                'recipient' => $adminSms,
                'message_body' => renderOrderNotificationTemplate($templates['admin_order_placed_sms'], $baseVars),
                'reference_id' => $orderString,
            ]);
        }

        if (!empty($adminWhatsapp) && orderNotificationChannelEnabled('admin', 'whatsapp')) {
            $results[] = logPlannedOrderMessage($conn, [
                'channel' => 'whatsapp',
                'message_type' => 'admin_order_placed_whatsapp',
                'recipient_type' => 'admin',
                'recipient' => $adminWhatsapp,
                'message_body' => renderOrderNotificationTemplate($templates['admin_order_placed_whatsapp'], $baseVars),
                'reference_id' => $orderString,
            ]);
        }

        if (orderNotificationChannelEnabled('admin', 'email')) {
            foreach (getAdminOrderEmailRecipients($conn) as $adminEmail) {
                $results[] = logPlannedOrderMessage($conn, [
                    'channel' => 'email',
                    'message_type' => 'admin_order_placed_email',
                    'recipient_type' => 'admin',
                    'recipient' => $adminEmail,
                    'subject' => renderOrderNotificationTemplate($templates['admin_order_placed_email_subject'], $baseVars),
                    'message_body' => renderOrderNotificationTemplate($templates['admin_order_placed_email_html'], $baseVars),
                    'reference_id' => $orderString,
                ]);
            }
        }

        return $results;
    }
}

if (!function_exists('sendAdminOrderEmails')) {
    function sendAdminOrderEmails($conn, $fromMail, $fromMailPassword, $orderString, $shops, $paymentLabel = '') {
        if (!$fromMail || !$fromMailPassword || empty($shops)) {
            return [];
        }

        $recipients = getAdminOrderEmailRecipients($conn);
        $results = [];

        if (empty($recipients)) {
            $config = getOrderNotificationConfig();
            logOutboundMessage($conn, [
                'channel' => 'email',
                'message_type' => 'admin_order_email',
                'recipient_type' => 'admin',
                'recipient' => '',
                'subject' => "New Order #$orderString",
                'message_body' => 'No admin email configured in login.email for control=0.',
                'status' => 'not_sent',
                'provider' => $config['smtp']['provider'] ?? 'smtp',
                'source' => $_SERVER['SCRIPT_NAME'] ?? null,
                'reference_type' => 'order',
                'reference_id' => $orderString,
            ]);
            return $results;
        }

        $config = getOrderNotificationConfig();
        $vars = buildOrderTemplateVars($orderString, $paymentLabel, null, [
            'all_items_text' => buildAllOrderItemsText($shops),
            'admin_items_table' => buildAdminItemsTable($conn, $shops),
        ]);
        $subject = renderOrderNotificationTemplate($config['templates']['admin_order_placed_email_subject'], $vars);
        $body = renderOrderNotificationTemplate($config['templates']['admin_order_placed_email_html'], $vars);

        foreach ($recipients as $email) {
            $results[] = [
                'email' => $email,
                'status' => sendEmail($fromMail, $fromMailPassword, $email, $subject, $body) ? 'sent' : 'failed',
            ];
        }

        return $results;
    }
}
?>
