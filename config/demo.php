<?php

return [
    // デモ用ログインボタンを有効にするか。公開デモの環境変数で DEMO_LOGIN=true にしたときだけ有効。
    'login_enabled' => (bool) env('DEMO_LOGIN', false),

    // デモ用アカウントのメールアドレス（DemoSeeder が作成する）
    'email' => 'demo@example.com',
];
