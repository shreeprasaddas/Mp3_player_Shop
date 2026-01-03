<?php
// Root redirector: send all traffic to the public/ front controller
// Keeps the query string and uses a 302 temporary redirect by default.
// If you want a permanent redirect, change 302 to 301.

$targetPath = 'public/index.php';
// If the request URI points to a file inside public, redirect there instead
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';

// Prevent open-redirects: normalize path
$parsed = parse_url($requestUri);
$path = $parsed['path'] ?? '/';
$query = isset($parsed['query']) && $parsed['query'] !== '' ? ('?' . $parsed['query']) : '';

// Build absolute location relative to this project root
$location = rtrim(dirname($_SERVER['SCRIPT_NAME']), '\\/') . '/' . $targetPath;
// If dirname is just '/', avoid double slashes
if ($location === '//'.$targetPath) {
    $location = '/' . $targetPath;
}

// Ensure leading slash
if ($location[0] !== '/') {
    $location = '/' . $location;
}

// Append original path info if any (optional). For typical usage, we just forward the full query.
// Use a temporary redirect (302). Change to 301 for permanent.
header('Location: ' . $location . $query, true, 302);
exit;
