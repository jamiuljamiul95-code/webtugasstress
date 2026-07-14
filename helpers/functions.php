<?php
/**
 * Helper Functions
 */

function dd($data)
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}

function dump($data)
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
}

function asset($path)
{
    return '/assets/' . ltrim($path, '/');
}

function url($path = '')
{
    $baseUrl = getenv('APP_URL') ?: 'http://localhost/jinsei-clothing';
    return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

function flash($key, $message = null)
{
    if ($message === null) {
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }
    $_SESSION['flash'][$key] = $message;
}

function old($key, $default = '')
{
    return isset($_SESSION['old'][$key]) ? $_SESSION['old'][$key] : $default;
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function formatPrice($price)
{
    return 'Rp ' . number_format($price, 0, ',', '.');
}

function getStatusBadge($status)
{
    $badges = [
        'active' => 'success',
        'inactive' => 'danger',
        'pending' => 'warning',
        'verified' => 'success',
        'rejected' => 'danger',
        'processing' => 'info',
        'shipping' => 'primary',
        'delivered' => 'success',
        'completed' => 'success',
        'cancelled' => 'danger',
        'paid' => 'success',
        'waiting_payment' => 'warning',
        'waiting_verification' => 'warning',
        'refund' => 'danger'
    ];
    $color = $badges[$status] ?? 'secondary';
    return '<span class="badge bg-' . $color . '">' . strtoupper(str_replace('_', ' ', $status)) . '</span>';
}

function generateSlug($string)
{
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

function generateInvoiceNumber()
{
    return 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
}