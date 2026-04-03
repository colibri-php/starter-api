<?php

use Colibri\Auth\Auth;
use Colibri\Database\DB;
use Colibri\Http\Response;
use Colibri\Support\Str;

return [
    'GET' => function ($request, $params) {
        if (! Auth::check()) {
            return Response::json(['error' => 'Unauthorized.'], 401);
        }

        $page = (int) ($request->query('page') ?? 1);
        $results = DB::paginate('links', '*', ['user_id' => Auth::user()['id'], 'ORDER' => ['id' => 'DESC']], page: $page, perPage: 20);

        return [
            'data' => $results->items(),
            'page' => $results->currentPage(),
            'total' => $results->total(),
            'last_page' => $results->totalPages(),
        ];
    },

    'POST' => function ($request, $params) {
        if (! Auth::check()) {
            return Response::json(['error' => 'Unauthorized.'], 401);
        }

        $errors = $request->validate([
            'url' => ['required', 'url'],
        ]);

        if ($errors) {
            return Response::json(['errors' => $errors], 422);
        }

        $slug = $request->input('slug') ?: Str::random(6);

        // Check slug uniqueness
        if (DB::has('links', ['slug' => $slug])) {
            return Response::json(['error' => 'Slug already taken.'], 409);
        }

        DB::insert('links', [
            'user_id' => Auth::user()['id'],
            'url' => $request->input('url'),
            'slug' => $slug,
        ]);

        $link = DB::get('links', '*', ['id' => (int) DB::id()]);

        return Response::json($link, 201);
    },
];
