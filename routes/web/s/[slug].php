<?php

use Colibri\Database\DB;
use Colibri\Exceptions\HttpException;
use Colibri\Http\Response;

$link = DB::get('links', '*', ['slug' => $params['slug']]);

if (! $link) {
    throw new HttpException(404);
}

// Increment click count
DB::update('links', ['clicks[+]' => 1], ['id' => $link['id']]);

return Response::redirect($link['url'], 301);
