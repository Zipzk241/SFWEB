<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    protected function listing(Request $request, string $model, array $with, array $view)
    {
        $filters = array_merge(['id'], (new $model)->getFillable());
        $query = $model::with($with);

        foreach ($filters as $field) {
            $value = $request->query($field);
            if ($value === null || $value === '') {
                continue;
            }
            if ($field === 'id' || str_ends_with($field, '_id')) {
                $query->where($field, $value);
            } else {
                $query->where($field, 'like', "%$value%");
            }
        }

        $perPage = min(max($request->integer('itemsPerPage', 10), 1), 100);
        $items = $query->paginate($perPage)->withQueryString();

        return view('crud.index', $view + ['items' => $items, 'filters' => $filters, 'perPage' => $perPage]);
    }
}
