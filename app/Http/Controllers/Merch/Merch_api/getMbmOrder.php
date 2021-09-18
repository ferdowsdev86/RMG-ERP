<?php

namespace App\Http\Controllers\Merch\Merch_api;
// use App\Http\Controllers\Merch\Merch_api\Http;
use App\Http\Controllers\Controller;
use App\Repository\Merch\PullMerchRepository;
use Illuminate\Http\Request;
use Http, DB;

class getMbmOrder extends Controller
{
	protected $pullMerch;

	public function __construct(PullMerchRepository $pullMerch)
    {
        $this->pullMerch = $pullMerch;
    }

    public function fetchOrder()
    {
    	return $this->pullMerch->fetchOrder();
    }

     public function fetchStyle()
    {
    	return $this->pullMerch->fetchStyle();
    }

     public function fetchPo()
    {
    	return $this->pullMerch->fetchPo();
    }

     public function fetchproduction()
    {
    	return $this->pullMerch->fetchproduction();
    }
}
