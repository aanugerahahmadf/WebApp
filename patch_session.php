<?php
$base = __DIR__ . '/vendor/laravel/framework/src/Illuminate/Session/';
$files = ['DatabaseSessionHandler','ArraySessionHandler','CacheBasedSessionHandler','CookieSessionHandler','FileSessionHandler','NullSessionHandler'];
$inject = "\n    /** PHP 8.6 + Laravel PHP9 prep: SessionHandlerInterface */\n"
        . "    public function create_sid(): string { return session_create_id(); }\n"
        . "    public function validateId(string \$id): bool { return true; }\n";
foreach ($files as $name) {
    $f = $base . $name . '.php';
    if (!file_exists($f)) { echo "skip $name\n"; continue; }
    $c = file_get_contents($f);
    if (str_contains($c, 'function create_sid')) { echo "already $name\n"; continue; }
    $pos = strrpos($c, '}');
    $c = substr($c, 0, $pos) . $inject . "}\n";
    file_put_contents($f, $c);
    echo "patched $name\n";
}
