<?php

use Colibri\Auth\Auth;
use Colibri\Http\Response;

return [
    'POST' => function ($request, $params) {
        $errors = $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', ['lengthMin', 8]],
        ]);

        if ($errors) {
            return Response::json(['errors' => $errors], 422);
        }

        $user = Auth::register([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ]);

        if (! $user) {
            return Response::json(['error' => 'Registration failed.'], 500);
        }

        Auth::attempt($request->input('email'), $request->input('password'));

        return Response::json([
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
            ],
        ], 201);
    },
];
