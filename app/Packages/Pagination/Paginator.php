<?php

namespace App\Packages\Pagination;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class Paginator
{
    public function paginateWithCallback(Request $request, Builder $query, $path, $callback)
    {
        // Detecting Page
        $page = $request->has('page') ? intval($request->page) : 1;
        if ($page == 0) {
            $page = 1;
        }

        // Detecting Per Page
        $perPage = $request->has('per_page') ? intval($request->per_page) : 10;
        if ($perPage == 0) {
            $perPage = 10;
        }

        $offset = ($page * $perPage) - $perPage;
        $count = $query->getCountForPagination(); // Ref:Illuminate\Database\Query\Builder@getCountForPagination
        // $count = $query->count();
        $serial = $offset + 1;
        $data = $query->offset($offset)->limit($perPage)->get()->map(function ($d) use (&$serial) {
            $d->serial = $serial;
            $serial++;

            return $d;
        });

        $data = $callback($data);

        $paginatedData = new LengthAwarePaginator($data, $count, $perPage, $page);
        $paginatedData->setPath($path);
        $paginatedData->appends(['per_page' => $perPage]);

        return $paginatedData;
    }


    public function paginate($request, $query, $path, $callback)
    {
        // Detecting Page
        $page = 1;
        if ($request->has('page')) {
            $page = intval($request->page);
        }
        if ($page = 0) {
            $page = 1;
        }

        // Detecting Per Page
        $perPage = 10;
        if ($request->has('per_page')) {
            $perPage = intval($request->per_page);
        }
        if ($page = 0)
        {
            $perPage = 10;
        }

        $offset = ($page * $perPage) - $perPage;
        $count = $query->count();
        $serial = $offset + 1;
        $data = $query->offset($offset)->limit($perPage)->get()->map(function ($d) use (&$serial) {
            $d->serial = $serial;
            $serial++;

            return $d;
        });

        $paginatedData = new LengthAwarePaginator($data, $count, $perPage, $page);
        $paginatedData->setPath($path);
        $paginatedData->appends(['per_page' => $perPage]);

        return $paginatedData;
    }

    public function paginationOnArray($request, $array, $path, $callback = false) {
        // dd($request->all());
        // dd($request->has('page'));
        // Detecting Page
        $page = 1;
        if ($request->has('page')) {
            $page = intval($request->page);
        }
        if ($page == 0) {
            $page = 1;
        }
        // dd($page);

        // Detecting Per Page
        $perPage = 30;
        if ($request->has('per_page')) {
            $perPage = intval($request->per_page);
        }
        if ($perPage == 0)
        {
            $perPage = 10;
        }
        // $perPage = 2;
        // dd($page, $perPage);
        $offset = ($page * $perPage) - $perPage;
        // dd($offset);
        $count = count($array);
        $serial = $offset + 1;

        // $data = collect(array_slice($array, $offset, $perPage))->map(function ($d) use (&$serial) {
        //     $d->serial = $serial;
        //     $serial++;

        //     return $d;
        // });

        if ($callback) {
            $array = $callback($array);
        }

        $paginatedData = new LengthAwarePaginator(array_slice($array, $offset, $perPage), $count, $perPage, $page);
        $paginatedData->setPath($path);
        $paginatedData->appends(['per_page' => $perPage]);

        return $paginatedData;
    }

    public function extract_paginated_response($array) {
        return [
            'data' => $array['data'],
            'links' => [
                'first' => $array['first_page_url'],
                'last' => $array['last_page_url'],
                'prev' => $array['prev_page_url'],
                'next' => $array['next_page_url'],
            ],
            'meta' => [
                'current_page' => $array['current_page'],
                'from' => $array['from'],
                'last_page' => $array['last_page'],
                'path' => $array['path'],
                'per_page' => $array['per_page'],
                'to' => $array['to'],
                'total' => $array['total'],
            ]
        ];
    }
}