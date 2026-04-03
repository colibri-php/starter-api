<?php

use Colibri\Auth\Auth;
use Colibri\Http\Response;

return [
    'GET' => function ($request, $params) {
        if (! Auth::check()) {
            return Response::json(['error' => 'Unauthorized.'], 401);
        }

        $user = Auth::user();

        return [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    },
];
