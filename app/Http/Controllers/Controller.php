<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Resolve validated pagination limit from request query.
     *
     * @param  list<int>  $allowed
     */
    protected function resolvePerPage(Request $request, int $default = 10, array $allowed = [10, 25, 50, 100]): int
    {
        $requested = (int) $request->input('per_page', $default);

        return in_array($requested, $allowed, true) ? $requested : $default;
    }
}
