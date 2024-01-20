<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class QueryBuilderBaseDataTableCollection extends JsonResource
{
    public $actions;

    public function __construct($resource, array $actions = [])
    {
        parent::__construct($resource);
        $this->actions = $actions;
    }

    public function toArray($request): array
    {
        $per_page = $request->per_page == 'All' ? $this->total() : $request->per_page;

        return [
            'data' => $this->dataWithProperties(),
            'links' => [
                'pagination_links' => $this->links(),
                'first' => $this->firstPath(),
                'last' => $this->lastPath(),
                'prev' => $this->prevPath(),
                'next' => $this->nextPath(),
            ],
            'meta' => [
                'current_page' => $this->currentPage(),
                'from' => $request->per_page == 'All' ? 1 : (((isset($request->page) ? (int)$request->page : 1) - 1) * $per_page),
                'last_page' => $this->lastPage(),
                'path' => $this->path(),
                'per_page' => $request->get('per_page'),
                'to' => $request->per_page == 'All' ? $this->total() : ($per_page * (isset($request->page) ? (int)$request->page : 1)),
                'total' => $this->total(),
            ]
        ];
    }

    public function firstPath(): string
    {
        return $this->path() . '?page=1';
    }

    public function lastPath()
    {
        return $this->path() . '?page=' . $this->lastPage();
    }

    public function prevPath()
    {
        if ($this->currentPage() == 1) {
            return null;
        } else {
            return $this->path() . '?page=' . ($this->currentPage() - 1);
        }
    }

    public function nextPath()
    {
        if ($this->currentPage() == $this->lastPage()) {
            return null;
        } else {
            return $this->path() . '?page=' . ($this->currentPage() + 1);
        }
    }

    public function dataWithProperties()
    {
        return collect(collect($this->resource)['data'])->map(function ($item) {
            $link_data['actions'] = [];
            foreach ($this->actions ?? [] as $action_name => $action_url) {
                $link_data['actions'][$action_name] = route($action_url, $item->as_id);
            }
            return array_merge((array)$item, $link_data);
        });
    }

    public function links(): array
    {
        $links = [];

        if ($this->lastPage() > 10) {
            if ($this->currentPage() >= 10) {
                for ($i = 1; $i <= 2; $i++) {
                    $links[] = [
                        "url" => $this->path() . '?page=' . $i,
                        "label" => $i,
                        "active" => $this->currentPage() == $i ? true : false
                    ];
                }

                if ($this->currentPage() > ($this->lastPage() - 10)) {

                    for ($i = ($this->lastPage() - 10); $i <= $this->lastPage(); $i++) {
                        $links[] = [
                            "url" => ($this->lastPage() - 10) == $i ? null : $this->path() . '?page=' . $i,
                            "label" => ($this->lastPage() - 10) == $i ? '...' : $i,
                            "active" => $this->currentPage() == $i ? true : false
                        ];
                    }

                } else {
                    for ($i = ($this->currentPage() - 4); $i <= ($this->currentPage() + 4); $i++) {
                        $links[] = [
                            "url" => $i == ($this->currentPage() - 4) || $i == ($this->currentPage() + 4) ? null : $this->path() . '?page=' . $i,
                            "label" => $i == ($this->currentPage() - 4) || $i == ($this->currentPage() + 4) ? '...' : $i,
                            "active" => $this->currentPage() == $i ? true : false
                        ];
                    }

                    for ($i = ($this->lastPage() - 2); $i < $this->lastPage(); $i++) {
                        $links[] = [
                            "url" => $this->path() . '?page=' . $i,
                            "label" => $i,
                            "active" => $this->currentPage() == $i ? true : false
                        ];
                    }
                }

            } else {

                for ($i = 1; $i <= 11; $i++) {
                    $links[] = [
                        "url" => $i == 11 ? null : $this->path() . '?page=' . $i,
                        "label" => $i == 11 ? '...' : $i,
                        "active" => $this->currentPage() == $i ? true : false
                    ];
                }

                for ($i = ($this->lastPage() - 1); $i <= $this->lastPage(); $i++) {
                    $links[] = [
                        "url" => $this->path() . '?page=' . $i,
                        "label" => $i,
                        "active" => $this->currentPage() == $i ? true : false
                    ];
                }
            }

        } else {

            for ($i = 1; $i <= $this->lastPage(); $i++) {
                $links[] = [
                    "url" => $this->path() . '?page=' . $i,
                    "label" => $i,
                    "active" => $this->currentPage() == $i ? true : false
                ];
            }
        }
        return $links;
    }


}
