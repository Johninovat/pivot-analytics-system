<?php

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
| Project ini sengaja tidak menggunakan autentikasi/login. Konfigurasi
| disediakan dalam bentuk kosong agar tidak ada provider/model User.
*/
return [
    'defaults' => [
        'guard' => null,
        'passwords' => null,
    ],
    'guards' => [],
    'providers' => [],
    'passwords' => [],
    'password_timeout' => 10800,
];
