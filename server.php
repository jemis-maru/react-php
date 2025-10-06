<?php
require __DIR__ . '/vendor/autoload.php';

use React\Http\HttpServer;
use React\Http\Message\Response;
use React\EventLoop\Loop;
use React\Socket\SocketServer;

// Create async HTTP server
$server = new HttpServer(function ($request) {
    // Simulate a slow task (2 seconds)
    return new React\Promise\Promise(function ($resolve) {
        Loop::addTimer(5, function () use ($resolve) {
            $resolve(Response::plaintext("Hello from ReactPHP async server!\n"));
        });
    });
});

$socket = new SocketServer('127.0.0.1:8080');
$server->listen($socket);

echo "✅ Server running at http://127.0.0.1:8080\n";
