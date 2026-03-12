<?php

const ALLOW_METHODS = ['GET', 'POST'];
const INDEX_URI = '';
const INDEX_ROUNTE = 'home';

function normalizeUri($uri)
{
    $uri = strtok($uri, "?");
    $uri = strtolower(trim($uri, '/'));

    return $uri == INDEX_URI ? INDEX_ROUNTE : $uri;
}

function notFound()
{
    http_response_code(404);
    renderView('404');
    exit;
}

function getFilePath($uri)
{
    return ROUTE_DIR . '/' . normalizeUri($uri) . '.php';
}

function dispatch($uri, $method)
{
    $uri = normalizeUri($uri);

    $public_page = ['home', 'login'];
    if (!in_array($uri, $public_page) && !isset($_SESSION['student_id'])) {
        echo "<script>
            alert('กรุณาเข้าสู่ระบบก่อน');
            window.location.href = '/login';
        </script>";
        exit;
    }

    if (!in_array(strtoupper($method), ALLOW_METHODS)) {
        notFound();
    }

    $filePath = getFilePath($uri);
    if (file_exists($filePath)) {
        include($filePath);
        return;
    } else {
        notFound();
    }
}