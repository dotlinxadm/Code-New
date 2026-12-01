<?php
if (!function_exists('movingBazarEnvValue')) {
    function movingBazarEnvValue($key) {
        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }

        return $_ENV[$key] ?? $_SERVER[$key] ?? null;
    }
}

if (!function_exists('movingBazarTruthy')) {
    function movingBazarTruthy($value) {
        return in_array(strtolower(trim((string)$value)), ['1', 'true', 'yes', 'on'], true);
    }
}

if (!function_exists('movingBazarIsLocalRequest')) {
    function movingBazarIsLocalRequest() {
        $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
        $serverName = strtolower($_SERVER['SERVER_NAME'] ?? '');
        $remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';

        return strpos($host, 'localhost') !== false
            || strpos($host, '127.0.0.1') !== false
            || strpos($serverName, 'localhost') !== false
            || $remoteAddr === '127.0.0.1'
            || $remoteAddr === '::1';
    }
}

if (!function_exists('movingBazarAppEnvironment')) {
    // Resolution order: MOVINGBAZAR_ENV / APP_ENV env var, then api/app_env.php, then 'test'.
    function movingBazarAppEnvironment() {
        static $resolved = null;

        if ($resolved !== null) {
            return $resolved;
        }

        $env = movingBazarEnvValue('MOVINGBAZAR_ENV') ?: movingBazarEnvValue('APP_ENV');

        if (!$env && file_exists(__DIR__ . '/app_env.php')) {
            $fileEnv = include __DIR__ . '/app_env.php';
            if (is_string($fileEnv)) {
                $env = $fileEnv;
            }
        }

        $env = strtolower(trim((string)$env));
        $resolved = $env !== '' ? $env : 'test';

        return $resolved;
    }
}

if (!function_exists('movingBazarIsProduction')) {
    function movingBazarIsProduction() {
        return in_array(movingBazarAppEnvironment(), ['production', 'prod', 'live'], true);
    }
}

if (!function_exists('movingBazarIsDevEnvironment')) {
    function movingBazarIsDevEnvironment() {
        if (movingBazarIsProduction()) {
            return false;
        }

        $env = movingBazarAppEnvironment();

        return in_array($env, ['dev', 'development', 'local'], true) || movingBazarIsLocalRequest();
    }
}

if (!function_exists('movingBazarDisableOtpWhatsappInDev')) {
    function movingBazarDisableOtpWhatsappInDev() {
        $flag = movingBazarEnvValue('MOVINGBAZAR_DISABLE_OTP_WHATSAPP_IN_DEV');

        if ($flag !== null) {
            return movingBazarTruthy($flag);
        }

        return movingBazarIsDevEnvironment();
    }
}

if (!function_exists('movingBazarDevLog')) {
    function movingBazarDevLog($event, $context = []) {
        $entry = [
            'timestamp' => date('c'),
            'event' => $event,
            'context' => $context,
        ];

        $line = json_encode($entry, JSON_UNESCAPED_SLASHES) . PHP_EOL;
        file_put_contents(__DIR__ . '/dev_environment.log', $line, FILE_APPEND);
        error_log('[MovingBazaar dev] ' . $event . ' ' . json_encode($context));
    }
}
?>
