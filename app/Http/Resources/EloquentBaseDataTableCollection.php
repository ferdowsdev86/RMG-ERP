<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class EloquentBaseDataTableCollection extends ResourceCollection
{
    public $actions;
    public function __construct($resource, array $actions)
    {
        parent::__construct($resource);
        $this->actions = $actions;
    }

    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'data' => $this->dataWithProperties(),
            'links' => [
                'pagination_links' => $this->links()
            ]
        ];
    }

    public function dataWithProperties()
    {
        return $this->collection->map(function ($item) {
            $link_data['actions'] = [];
            foreach ($this->actions ?? [] as $action_name => $action_url){
                $link_data['actions'][$action_name] =  route($action_url, $item->as_id);
            }
            return array_merge($item->toArray(), $link_data);
        });
    }

    public function links(): array
    {
        $links = [];

        if ($this->lastPage() > 10)
        {
            if ($this->currentPage() >= 10)
            {
                for ($i = 1; $i <= 2; $i++){
                    $links[] = [
                        "url" => $this->path().'?page='.$i,
                        "label" => $i,
                        "active" => $this->currentPage() == $i ? true : false
                    ];
                }

                if ($this->currentPage() > ($this->lastPage() - 10)){

                    for ($i = ($this->lastPage() - 10); $i <= $this->lastPage(); $i++){
                        $links[] = [
                            "url" => ($this->lastPage() - 10) == $i ? null : $this->path().'?page='.$i,
                            "label" => ($this->lastPage() - 10) == $i ? '...' : $i,
                            "active" => $this->currentPage() == $i ? true : false
                        ];
                    }

                }else{
                    for ($i = ($this->currentPage() - 4); $i <= ($this->currentPage() + 4); $i++){
                        $links[] = [
                            "url" => $i == ($this->currentPage() - 4) || $i == ($this->currentPage() + 4) ? null : $this->path().'?page='.$i,
                            "label" => $i == ($this->currentPage() - 4) || $i == ($this->currentPage() + 4) ? '...' :$i,
                            "active" => $this->currentPage() == $i ? true : false
                        ];
                    }

                    for ($i = ($this->lastPage() - 2); $i < $this->lastPage(); $i++){
                        $links[] = [
                            "url" => $this->path().'?page='.$i,
                            "label" => $i,
                            "active" => $this->currentPage() == $i ? true : false
                        ];
                    }
                }

            }else{

                for ($i = 1; $i <= 11; $i++){
                    $links[] = [
                        "url" => $i == 11 ? null : $this->path().'?page='.$i,
                        "label" => $i == 11 ? '...' :$i,
                        "active" =>  $this->currentPage() == $i ? true : false
                    ];
                }

                for ($i = ($this->lastPage() - 1); $i <= $this->lastPage(); $i++){
                    $links[] = [
                        "url" => $this->path().'?page='.$i,
                        "label" => $i,
                        "active" => $this->currentPage() == $i ? true : false
                    ];
                }
            }

        }else{

            for ($i = 1; $i <= $this->lastPage(); $i++){
                $links[] = [
                    "url" => $this->path().'?page='.$i,
                    "label" => $i,
                    "active" => $this->currentPage() == $i ? true : false
                ];
            }

        }

        return $links;
    }


}
