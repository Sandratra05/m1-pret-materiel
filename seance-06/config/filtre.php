<?php

Flight::before('start', function () {
    Flight::set('request_start', microtime(true));
});

Flight::after('start', function () {
    $request = Flight::request();
    $response = Flight::response();

    $duration = microtime(true) - Flight::get('request_start');

    $log = [
        'date' => date('Y-m-d H:i:s') . "\n",
        'method' => $request->method . "\n",
        'url' => $request->url . "\n",
        'ip' => $request->ip . "\n",
        'status' => $response->status() . "\n",
        'duration' => round($duration * 1000, 2) . ' ms' . "\n"
    ];

    $content = json_encode($log, JSON_UNESCAPED_UNICODE);

    file_put_contents(
        __DIR__ . '/../data/access.log',
        $content . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );

});