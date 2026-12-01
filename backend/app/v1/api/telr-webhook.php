<?php
/**
 * Telr Webhook Handler
 * Path: /app/v1/api/telr-webhook.php
 * URL:  https://movingbazaar.com/app/v1/api/telr-webhook.php
 */

define('TELR_SECRET_KEY', getenv('TELR_SECRET_KEY') ?: '');
define('LOG_FILE', __DIR__ . '/telr_webhook.log');

// ─── DB CONNECTION ────────────────────────────────────────────────────────────
$host    = "127.0.0.1";
$db_user = "root";
$db_pass = "";
$db_name = "moviebazaar";
$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);
if (!$conn) {
    logWebhook('DB_ERROR', ['error' => mysqli_connect_error()]);
    http_response_code(500);
    exit('DB connection failed');
}

// ─── 1. LOG RAW INCOMING DATA ────────────────────────────────────────────────
logWebhook('INCOMING', $_POST);

// ─── 2. VERIFY SIGNATURE ─────────────────────────────────────────────────────
if (!verifyTelrSignature($_POST, TELR_SECRET_KEY)) {
    logWebhook('ERROR', ['message' => 'Invalid signature', 'data' => $_POST]);
    http_response_code(403);
    exit('Invalid signature');
}

// ─── 3. EXTRACT FIELDS ───────────────────────────────────────────────────────
$tranRef      = $_POST['tran_ref']         ?? '';
$tranType     = strtolower($_POST['tran_type']      ?? '');
$tranStatus   = $_POST['tran_status']      ?? '';
$tranAmount   = $_POST['tran_amount']      ?? '';
$tranCurrency = $_POST['tran_currency']    ?? '';
$cartId       = $_POST['cart_id']          ?? ''; // = order_string in our DB
$cartDesc     = $_POST['cart_description'] ?? '';

// ─── 4. AUTHORISED STATUSES ──────────────────────────────────────────────────
$authorisedStatuses = ['A', 'H'];

// ─── 5. HANDLE TRANSACTION TYPES ─────────────────────────────────────────────
try {
    switch ($tranType) {

        case 'sale':
        case 'auth':
            if (in_array($tranStatus, $authorisedStatuses)) {
                markOrderPaid($conn, $cartId, $tranRef);
                logWebhook('SUCCESS', [
                    'type'    => $tranType,
                    'cart_id' => $cartId,
                    'ref'     => $tranRef,
                    'amount'  => $tranAmount,
                    'status'  => 'marked as PAID'
                ]);
            } else {
                $escaped = mysqli_real_escape_string($conn, $cartId);
                $conn->query("UPDATE orders SET order_status = 0, telr_status = 'failed' WHERE order_string='$escaped'");
                logWebhook('FAILED', [
                    'type'        => $tranType,
                    'cart_id'     => $cartId,
                    'tran_status' => $tranStatus
                ]);
            }
            break;

        case 'capture':
            markOrderPaid($conn, $cartId, $tranRef);
            logWebhook('CAPTURED', ['cart_id' => $cartId, 'ref' => $tranRef]);
            break;

        case 'void':
            $escaped = mysqli_real_escape_string($conn, $cartId);
            $conn->query("UPDATE orders SET order_status = 0, telr_status = 'voided' WHERE order_string='$escaped'");
            logWebhook('VOIDED', ['cart_id' => $cartId, 'ref' => $tranRef]);
            break;

        case 'cancel':
            $escaped = mysqli_real_escape_string($conn, $cartId);
            $conn->query("UPDATE orders SET order_status = 0, telr_status = 'cancelled' WHERE order_string='$escaped'");
            logWebhook('CANCELLED', ['cart_id' => $cartId, 'ref' => $tranRef]);
            break;

        case 'refund':
            $escaped = mysqli_real_escape_string($conn, $cartId);
            $conn->query("UPDATE orders SET order_status = 0, telr_status = 'refunded' WHERE order_string='$escaped'");
            logWebhook('REFUNDED', ['cart_id' => $cartId, 'ref' => $tranRef, 'amount' => $tranAmount]);
            break;

        default:
            logWebhook('UNKNOWN_TYPE', ['tran_type' => $tranType, 'data' => $_POST]);
            break;
    }
} catch (Exception $e) {
    logWebhook('EXCEPTION', ['message' => $e->getMessage()]);
    http_response_code(500);
    exit('Server error');
}

// ─── 6. ALWAYS RETURN 200 OK ──────────────────────────────────────────────────
http_response_code(200);
echo 'OK';
exit;


// =============================================================================
// FUNCTIONS
// =============================================================================

function markOrderPaid($conn, string $cartId, string $tranRef): void
{
    $escapedCartId  = mysqli_real_escape_string($conn, $cartId);
    $escapedTranRef = mysqli_real_escape_string($conn, $tranRef);

    // Get order info
    $result = $conn->query("SELECT user_id, order_string FROM orders WHERE order_string='$escapedCartId'");
    if (!$result || $result->num_rows === 0) {
        logWebhook('ORDER_NOT_FOUND', ['cart_id' => $cartId]);
        return;
    }
    $order = $result->fetch_assoc();
    $user_id     = $order['user_id'];
    $order_string = $order['order_string'];

    // Mark order as paid (order_status=2) and store telr ref
    $conn->query("UPDATE orders SET order_status = 2, telr_order_ref = '$escapedTranRef', telr_status = 'paid' WHERE order_string='$escapedCartId'");

    // Clear the user's cart
    $escaped_user = mysqli_real_escape_string($conn, $user_id);
    $conn->query("DELETE FROM cart WHERE user_id='$escaped_user'");

    logWebhook('ORDER_UPDATED', [
        'order_string' => $order_string,
        'user_id'      => $user_id,
        'tran_ref'     => $tranRef
    ]);
}

function verifyTelrSignature(array $data, string $secretKey): bool
{
    if (empty($data['tran_signature'])) {
        return false;
    }

    $cartId       = $data['cart_id']      ?? '';
    $tranRef      = $data['tran_ref']     ?? '';
    $tranAmount   = $data['tran_amount']  ?? '';
    $tranCurrency = $data['tran_currency'] ?? '';

    $hashString   = $secretKey . $cartId . $tranRef . $tranAmount . $tranCurrency;
    $expectedHash = sha1($hashString);
    $receivedHash = $data['tran_signature'];

    return hash_equals($expectedHash, strtolower($receivedHash));
}

function logWebhook(string $event, array $data): void
{
    $logEntry = sprintf(
        "[%s] [%s] %s\n",
        date('Y-m-d H:i:s'),
        $event,
        json_encode($data)
    );
    file_put_contents(LOG_FILE, $logEntry, FILE_APPEND | LOCK_EX);
}
