<?php

use Colibri\Auth\Auth;
use Colibri\Http\Response;

return [
    'POST' => function ($request, $params) {
        $errors = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($errors) {
            return Response::json(['errors' => $errors], 422);
        }

        if (! Auth::attempt($request->input('email'), $request->input('password'))) {
            return Response::json(['error' => 'Invalid credentials.'], 401);
        }

        $user = Auth::user();

        return Response::json([
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
            ],
        ]);
    },
];
