<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin dashboard password
    |--------------------------------------------------------------------------
    | Set ADMIN_PASSWORD in your .env. For production prefer a bcrypt hash in
    | ADMIN_PASSWORD_HASH (generate with: php artisan tinker -> Hash::make('...')).
    */

    'admin_password'      => env('ADMIN_PASSWORD', 'admin123'),
    'admin_password_hash' => env('ADMIN_PASSWORD_HASH'),

    /*
    |--------------------------------------------------------------------------
    | Owner / contact details (used in views)
    |--------------------------------------------------------------------------
    */

    'owner' => [
        'name'     => 'Shikha Singh',
        'role'     => 'Full Stack Software Engineer',
        'email'    => 'shikhadg432@gmail.com',
        'phone'    => '+91 95886 72033',
        'linkedin' => 'https://www.linkedin.com/in/shikha-singh-a9154923a/',
        'github'   => 'https://github.com/shikhadg',
    ],

];
