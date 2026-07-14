<?php
/**
 * Additional Helpers
 */

function isActive($path, $active = 'active')
{
    $current = isset($_GET['url']) ? $_GET['url'] : 'home/index';
    $current = '/' . trim($current, '/');
    $path = '/' . trim($path, '/');
    return $current === $path ? $active : '';
}

function truncate($text, $length = 100)
{
    if (strlen($text) <= $length)
        return $text;
    return substr($text, 0, $length) . '...';
}

function getRandomColor()
{
    $colors = ['#C89B52', '#1E293B', '#38BDF8', '#22C55E', '#F59E0B', '#EF4444', '#8B5CF6'];
    return $colors[array_rand($colors)];
}

function getInitials($name)
{
    $words = explode(' ', $name);
    $initials = '';
    foreach ($words as $word) {
        $initials .= strtoupper(substr($word, 0, 1));
    }
    return substr($initials, 0, 2);
}

function getAvatarUrl($user)
{
    if (!empty($user['photo']) && file_exists(UPLOADS_PATH . '/profiles/' . $user['photo'])) {
        return '/uploads/profiles/' . $user['photo'];
    }
    return 'https://ui-avatars.com/api/?name=' . urlencode($user['fullname']) . '&background=C89B52&color=fff&size=128';
}