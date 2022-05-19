<?php
namespace App\Contracts\Merch;

use Illuminate\Support\Collection;

interface PoInterface
{
   public function poAutoInsert($params, $otherInfo);
}