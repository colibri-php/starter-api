<?php

use Colibri\Auth\Auth;
use Colibri\Database\DB;
use Colibri\Http\Response;

return [
    'GET' => function ($request, $params) {
        if (! Auth::check()) {
            return Response::json(['error' => 'Unauthorized.'], 401);
        }

        $link = DB::get('links', '*', [
            'slug' => $params['slug'],
            'user_id' => Auth::user()['id'],
        ]);

        if (! $link) {
            return Response::json(['error' => 'Not found.'], 404);
        }

        return $link;
    },

    'PUT' => function ($request, $params) {
        if (! Auth::check()) {
            return Response::json(['error' => 'Unauthorized.'], 401);
        }

        $link = DB::get('links', '*', [
            'slug' => $params['slug'],
            'user_id' => Auth::user()['id'],
        ]);

        if (! $link) {
            return Response::json(['error' => 'Not found.'], 404);
        }

        $data = [];
        if ($request->input('url')) {
            $data['url'] = $request->input('url');
        }
        if ($request->input('slug')) {
            if (DB::has('links', ['slug' => $request->input('slug'), 'id[!]' => $link['id']])) {
                return Response::json(['error' => 'Slug already taken.'], 409);
            }
            $data['slug'] = $request->input('slug');
        }

        if ($data !== []) {
            DB::update('links', $data, ['id' => $link['id']]);
        }

        return DB::get('links', '*', ['id' => $link['id']]);
    },

    'DELETE' => function ($request, $params) {
        if (! Auth::check()) {
            return Response::json(['error' => 'Unauthorized.'], 401);
        }

        $link = DB::get('links', '*', [
            'slug' => $params['slug'],
            'user_id' => Auth::user()['id'],
        ]);

        if (! $link) {
            return Response::json(['error' => 'Not found.'], 404);
        }

        DB::delete('links', ['id' => $link['id']]);

        return ['message' => 'Deleted.'];
    },
];
