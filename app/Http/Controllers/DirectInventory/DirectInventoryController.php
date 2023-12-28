<?php

namespace App\Http\Controllers\DirectInventory;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\StoreDirectMatetialStock;
use App\Models\StoreInventory\StoreDirectMachinaryStock;
use App\Models\StoreInventory\StoreDirectStationaryStock;

class DirectInventoryController extends Controller
{
    public function __construct()
    {
        //
    }

    public function getSubCategories(Request $request)
    {
        try {
            if ($request->type) {
                $categories = [];
                switch ($request->type) {
                    case 'material':
                        $categories = [
                            [
                                'label' => 'Fabrics',
                                'value' => 1,
                            ],
                            [
                                'label' => 'Accessories',
                                'value' => 2
                            ]
                        ];
                        break;
                    case 'machinary':
                        $machinaryCaterories = StoreDirectMachinaryStock::select('category')->distinct()->get();
                        $machinaryCaterories->map(function ($category) use (&$categories) {
                            $categories[] = [
                                'label' => $category->category,
                                'value' => $category->category,
                            ];
                        });
                        break;
                    case 'stationary':
                        $stationaryCaterories = StoreDirectStationaryStock::select('category')->distinct()->get();
                        $stationaryCaterories->map(function ($category) use (&$categories) {
                            $categories[] = [
                                'label' => $category->category,
                                'value' => $category->category,
                            ];
                        });
                        break;
                }
        
                return response()->json($categories);
            }
            // if (!$request->has('type')) {
            //     throw new UserDisplayableException("Please mention type.");
            // }
    
            
        } catch (Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function getItems(Request $request)
    {
        try {
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Please mention Unit.");
            }

            if (!$request->has('type')) {
                throw new UserDisplayableException("Please mention type.");
            }

            // if (!$request->has('category')) {
            //     throw new UserDisplayableException("Please mention category.");
            // }
            DB::enableQueryLog();
            if ($request->has('category')) {
                switch($request->type) {
                    case 'material':
                        $items = StoreDirectMatetialStock::select("item_name")->where('category', $request->category)->where('hr_unit_id', $request->unit)->distinct()->get();
                        // $items2 = DB::table("st_dir_issue as i")
                        //             ->distinct()
                        //             ->select('item_name')
                        //             ->join("st_dir_issue_details as d", 'd.issue_id', 'i.id')
                        //             ->where('type', $request->category)
                        //             ->where('unit_id', $request->unit)
                        //             ->where('stock_type', 'LIKE', '%StoreDirectMatetialStock')->get();
                        break;
                    case 'machinary':
                        $items = StoreDirectMachinaryStock::select("item_name")->where('category', $request->category)->where('hr_unit_id', $request->unit)->distinct()->get();
                        // $items2 = DB::table("st_dir_issue as i")
                        //             ->distinct()
                        //             ->select('item_name')
                        //             ->join("st_dir_issue_details as d", 'd.issue_id', 'i.id')
                        //             ->where('type', 4) // 4 => machinary
                        //             ->where('unit_id', $request->unit)
                        //             ->where('stock_type', 'LIKE', '%StoreDirectMachinaryStock')->get();
                        break;
                    case 'stationary':
                        $items = StoreDirectStationaryStock::select("item_name")->where('category', $request->category)->where('hr_unit_id', $request->unit)->distinct()->get();
                        // $items2 = DB::table("st_dir_issue as i")
                        //             ->distinct()
                        //             ->select('item_name')
                        //             ->join("st_dir_issue_details as d", 'd.issue_id', 'i.id')
                        //             ->where('type', 3) // 3 => stationary
                        //             ->where('unit_id', $request->unit)
                        //             ->where('stock_type', 'LIKE', '%StoreDirectStationaryStock')->get();
                        break;
                }
                
                // dd(DB::getQueryLog());
                
                // if (isset($items2) && $items2) {
                //     $items = array_merge($items->toArray(), $items2->toArray());
                // }
                
                $_items = [];
                if ($items) {
                    collect($items)->map(function($item) use (&$_items) {
                        if (gettype($item)  == 'array') {
                            $_items[] = $item['item_name'];
                        }
    
                        if (gettype($item)  == 'object') {
                            $_items[] = $item->item_name;
                        }
                    });
                }

                $_items = array_unique($_items);

                sort($_items);
                if ($request->has('search') && strlen($request->search) > 0) {
                    $_items = collect($_items)->map(function($item) use ($request) {
                        if (strstr($item, $request->search)) {
                            return $item;
                        }
                        return null;
                    })->filter();
                }

                $_items = collect($_items)->take(15);

                $returnableItems = [];
                if (count($_items)) {
                    collect($_items)->map(function($item) use (&$returnableItems) {
                        $returnableItems[] = [
                            'label' => $item,
                            'value' => $item
                        ];
                    });
                }
    
                return response()->json($returnableItems);
            }
        } catch (Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }
}