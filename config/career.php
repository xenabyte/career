<?php

return [
    'description' => env('APP_DESCRIPTION', 'Official career platform connecting professionals and students with job and work-study opportunities.'),
    'logo' => env('APP_LOGO', 'assets/images/logo-light.png'),
    'school_name' => env('SCHOOL_NAME', 'Thomas Adewumi University, Oko, Kwara State, Nigeria'),
    'portal_url' => rtrim((string) env('PORTAL_URL', 'https://portal.tau.edu.ng'), '/'),
    'school_url' => rtrim((string) env('SCHOOL_URL', 'https://tau.edu.ng'), '/'),
];
