<?php

use Colibri\Auth\Auth;
use Colibri\Http\Response;

return [
    'POST' => function ($request, $params) {
        Auth::logout();

        return Response::json(['message' => 'Logged out.']);
    },
];
