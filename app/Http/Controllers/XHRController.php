<?php

namespace App\Http\Controllers;

use App\User;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use App\Models\Commercial\CmFile;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory\MrArticle;
use App\Models\Inventory\MrCatItem;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrSupplierShade;
use App\Models\Inventory\MrOrderEntry;
use App\Exceptions\UserDisplayableException;

class XHRController extends Controller
{
    public function getUsers(Request $request)
    {
        $users = User::query();

        $users = $users->select('id', 'name', 'associate_id');

        if ($request->has('s')) {
            $users = $users->where('name', 'like', '%'.$request->s.'%')->orWhere('associate_id', 'like', '%'.$request->s.'%');
        }

        $users = $users->limit(10)->get();
        // dd($users->toArray());
        $data = [];
        $users->map(function($user) use (&$data) {
            $data[] = [
                'value' => $user->id,
                'text' => $user->associate_id . ' | ' . $user->name
            ];
        });

        return response()->json($data);
    }

    public function getPos(Request $request)
    {
        $pos = PurchaseOrder::select('po_id as value', 'po_no as label')->where('status', 1);

        if ($request->has('s') && $request->s != '') {
            $pos = $pos->where('po_no', 'LIKE', '%'.$request->s.'%');
        }

        $pos = $pos->limit(10)->get();

        return response()->json($pos);
    }

    public function getArticles(Request $request)
    {
        $articles = MrArticle::select('art_name as label')->distinct()->where('art_name', '<>', '');

        if ($request->has('s') && $request->s != '') {
            $articles = $articles->where('art_name', 'LIKE', '%'.$request->s.'%');
        }

        $articles = $articles->limit(10)->get();

        return response()->json($articles);
    }

    public function getColors(Request $request)
    {
        $colors = MaterialColor::select('clr_name as label')->distinct()->where('status', 1);

        if ($request->has('s') && $request->s != '') {
            $colors = $colors->where('clr_name', 'LIKE', '%'.$request->s.'%');
        }

        $colors = $colors->limit(10)->get();

        return response()->json($colors);
    }

    public function getFiles(Request $request)
    {
        $files = CmFile::select('file_no as label');

        if ($request->has('s') && $request->s != '') {
            $files = $files->where('file_no', 'LIKE', '%'.$request->s.'%');
        }

        $files = $files->limit(10)->get();

        return response()->json($files);
    }

    public function getItems(Request $request)
    {
        if ($request->has('type') && $request->has('category')) {
            if ($request->type == 'machinary') {
                $items = DB::table("st_dir_machinary_stock")->select('item_name as label')->where('category', $request->category)->where('item_name', 'LIKE', '%'.$request->s.'%')->get();
            }
            if ($request->type == 'material') {
                $items = DB::table("st_dir_material_stocks")->select('item_name as label')->where('category', $request->category)->where('item_name', 'LIKE', '%'.$request->s.'%')->get();
            }
            if ($request->type == 'stationary') {
                $items = DB::table("st_dir_stationary_stock")->select('item_name as label')->where('category', $request->category)->where('item_name', 'LIKE', '%'.$request->s.'%')->get();
            }

            return $items;
        }

        $items = MrCatItem::select('id as value', 'item_name as label');

        if ($request->has('s') && $request->s != '') {
            $items = $items->where('item_name', 'LIKE', '%'.$request->s.'%');
        }

        // if ($request->)

        $items = $items->limit(10)->get();

        return response()->json($items);
    }

    public function getOrders(Request $request)
    {
        $orders = MrOrderEntry::select('order_id as value', 'order_code as label', 'mr_style_stl_id as stl_id')->where('order_status', 'Active');

        if ($request->has('s') && $request->s != '') {
            $orders = $orders->where('order_code', 'LIKE', '%'.$request->s.'%');
        }

        $orders = $orders->limit(10)->get();

        return response()->json($orders);
    }

    public function getShades(Request $request)
    {
        $shades = MrSupplierShade::select('supplier_id', 'shade_name as label')->distinct();

        if ($request->has('s') && $request->s != '') {
            $orders = $shades->where('shade_name', 'LIKE', '%'.$request->s.'%');
        }

        $shades = $shades->limit(10)->get();

        return response()->json($shades);
    }

    public function getStyles(Request $request)
    {
        $styles = Style::select('stl_id as value', 'stl_no as label')->distinct();

        if ($request->has('s') && $request->s != '') {
            $orders = $styles->where('stl_no', 'LIKE', '%'.$request->s.'%');
        }

        $styles = $styles->limit(10)->get();

        return response()->json($styles);
    }

    public function getSingleStyle($style)
    {
        $style = Style::select('stl_id as value', 'stl_no as label')->where('stl_id', $style)->first();

        return response()->json($style);
    }

    public function linesByUnitNOperation(Request $request)
    {
        if (!$request->has('unit_id')) {
            throw new UserDisplayableException('Unit information required');
        }

        if (!$request->has('opr_id')) {
            throw new UserDisplayableException('Operation information required');
        }

        $floors = DB::table("hr_floor as f")
                    ->distinct()
                    ->select("f.hr_floor_id as value", "f.hr_floor_name as label")
                    ->leftJoin("hr_line as l", "l.hr_line_floor_id", "f.hr_floor_id")
                    ->where("l.opr_id", $request->opr_id)
                    ->where("l.hr_line_unit_id", $request->unit_id)
                    ->get();

        // $floors = floor_by_id();
        // // dd(collect($floors));

        // $floors = collect($floors)->where('hr_floor_unit_id', $request->unit_id)->where('hr_floor_status', 1)->map(function ($floor) {
        //     // dd($floor);
        //     return (object)['value' => $floor['hr_floor_id'],  'label' => $floor['hr_floor_name']];
        // });

        return response()->json($floors, 200);
    }

    public function getColorFromPiData(Request $request)
    {
        try {
            if (!$request->has('pi_data')) {
                throw new UserDisplayableException('PI data required');
            }
    
            $piDetailIds = collect($request->pi_data)->pluck('cm_pi_details_id')->unique()->toArray();
    
            $orderIds = DB::table('cm_pi_details')->select('order_id')->whereIn('id', $piDetailIds)->get()->pluck('order_id')->toArray();
    
            $clrs = DB::table('mr_purchase_order AS po')->select('c.clr_id as value', DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as label"))
                        ->leftJoin('mr_material_color AS c', 'c.clr_id', 'po.clr_id')
                        ->whereIn('po.mr_order_entry_order_id', $orderIds)
                        ->get()->unique();
    
            if ($clrs->count() == 0) {
                $clrs = DB::table('mr_order_entry AS o')->select('c.clr_id as value', DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as label"))
                            // ->leftJoin('mr_style AS s', 's.stl_id', 'o.stl_id')
                            ->leftJoin('mr_style_color AS sc', 'sc.stl_id', 'o.mr_style_stl_id')
                            ->leftJoin('mr_material_color AS c', 'c.clr_id', 'sc.clr_id')
                            ->whereIn('order_id', $orderIds)->get()->unique();
            }
    
            return response()->json($clrs, 200);
        } catch (\Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
        
    }
}