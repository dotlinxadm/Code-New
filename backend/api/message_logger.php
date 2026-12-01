<?php
if (!function_exists('ensureOutboundMessageLogTable')) {
    function ensureOutboundMessageLogTable($conn) {
        static $checked = false;

        if ($checked || !($conn instanceof mysqli)) {
            return;
        }

        $sql = "CREATE TABLE IF NOT EXISTS outbound_message_log (
            outbound_message_log_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            channel VARCHAR(30) NOT NULL,
            message_type VARCHAR(50) DEFAULT NULL,
            recipient_type VARCHAR(50) DEFAULT NULL,
            recipient VARCHAR(255) DEFAULT NULL,
            subject VARCHAR(255) DEFAULT NULL,
            message_body MEDIUMTEXT DEFAULT NULL,
            otp VARCHAR(20) DEFAULT NULL,
            status VARCHAR(30) NOT NULL DEFAULT 'pending',
            provider VARCHAR(100) DEFAULT NULL,
            provider_response MEDIUMTEXT DEFAULT NULL,
            source VARCHAR(150) DEFAULT NULL,
            reference_type VARCHAR(50) DEFAULT NULL,
            reference_id VARCHAR(100) DEFAULT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (outbound_message_log_id),
            KEY outbound_message_log_channel_idx (channel),
            KEY outbound_message_log_recipient_idx (recipient),
            KEY outbound_message_log_created_at_idx (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        $conn->query($sql);
        $checked = true;
    }
}

if (!function_exists('logOutboundMessage')) {
    function logOutboundMessage($conn, $data) {
        if (!($conn instanceof mysqli)) {
            return false;
        }

        ensureOutboundMessageLogTable($conn);

        $fields = [
            'channel',
            'message_type',
            'recipient_type',
            'recipient',
            'subject',
            'message_body',
            'otp',
            'status',
            'provider',
            'provider_response',
            'source',
            'reference_type',
            'reference_id',
        ];

        $values = [];
        foreach ($fields as $field) {
            $value = $data[$field] ?? null;
            if (is_array($value) || is_object($value)) {
                $value = json_encode($value);
            }
            $values[] = $value === null ? "NULL" : "'" . $conn->real_escape_string((string)$value) . "'";
        }

        $sql = "INSERT INTO outbound_message_log (" . implode(',', $fields) . ") VALUES (" . implode(',', $values) . ")";
        return $conn->query($sql);
    }
}

if (!function_exists('outboundMessageStatusFromProviderResponse')) {
    function outboundMessageStatusFromProviderResponse($error, $response) {
        if ($error) {
            return 'failed';
        }

        $decoded = json_decode((string)$response, true);
        if (is_array($decoded) && !empty($decoded['errors'])) {
            return 'failed';
        }

        return 'sent';
    }
}
?>
