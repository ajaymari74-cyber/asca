<?php
/**
 * public_html/api_proxy.php — Same-Origin Reverse Proxy for Hostinger -> Zoho Catalyst AppSail
 * Eliminates ALL browser CORS / Zoho ZGS OPTIONS preflight blocks on Hostinger public_html/!
 * Preserves HTTP method, query string, JSON body, Authorization header, and response status.
 */

$UPSTREAM = rtrim(getenv('CATALYST_UPSTREAM') ?: 'https://ascaapi-50049461484.catalystappsail.in', '/');

$route = $_GET['__route'] ?? '';
$route = '/' . ltrim($route, '/');

// Build original query string excluding internal __route param
$queryParams = $_GET;
unset($queryParams['__route']);
$qs = http_build_query($queryParams);
$targetUrl = $UPSTREAM . $route . ($qs ? '?' . $qs : '');

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($method === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, Accept');
    http_response_code(204);
    exit;
}

// Forward Authorization & Content-Type headers reliably on Hostinger Apache/LiteSpeed
$forwardHeaders = ['Accept: application/json'];
$contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
if ($contentType !== '') {
    $forwardHeaders[] = 'Content-Type: ' . $contentType;
}

$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
if ($auth === '' && function_exists('apache_request_headers')) {
    $all = apache_request_headers();
    foreach ($all as $k => $v) {
        if (strcasecmp($k, 'Authorization') === 0) {
            $auth = $v;
            break;
        }
    }
}
if ($auth !== '') {
    $forwardHeaders[] = 'Authorization: ' . $auth;
}

$body = null;
if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    $body = file_get_contents('php://input');
}

$statusCode = 502;
$respBody = '';
$respContentType = 'application/json; charset=UTF-8';

if (function_exists('curl_init')) {
    $ch = curl_init($targetUrl);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 12);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $forwardHeaders);
    if ($body !== null && $body !== '') {
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
    }
    curl_setopt($ch, CURLOPT_HEADERFUNCTION, function ($ch, $headerLine) use (&$respContentType) {
        if (stripos($headerLine, 'Content-Type:') === 0) {
            $respContentType = trim(substr($headerLine, 13));
        }
        return strlen($headerLine);
    });
    $result = curl_exec($ch);
    if ($result === false) {
        $errMsg = curl_error($ch);
        curl_close($ch);
        http_response_code(502);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'message' => 'Proxy could not reach backend: ' . $errMsg]);
        exit;
    }
    $statusCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $respBody = $result;
    curl_close($ch);
} else {
    $ctx = stream_context_create([
        'http' => [
            'method' => $method,
            'header' => implode("\r\n", $forwardHeaders),
            'content' => $body ?? '',
            'timeout' => 30,
            'ignore_errors' => true,
        ],
    ]);
    $result = @file_get_contents($targetUrl, false, $ctx);
    if ($result === false) {
        http_response_code(502);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'message' => 'Proxy could not reach backend.']);
        exit;
    }
    $respBody = $result;
    if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $statusCode = (int)$m[1];
    } else {
        $statusCode = 200;
    }
}

http_response_code($statusCode ?: 200);
header('Content-Type: ' . $respContentType);
echo $respBody;
