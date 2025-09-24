<?php

namespace App\Imports\Merch;

use Exception;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Repository\Merch\PoRepository;
use App\Exceptions\UserDisplayableException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SampleOrderPoImport implements ToCollection, WithHeadingRow
{
    private $_orderInfo = [];

    const BUYER_LEVIS = 68;

    private array $_order;

    private $_poRepository;

    private int $inesrtedCount = 0;

    public function __construct(array $orderInfo)
    {
        $this->_poRepository = new PoRepository;
        
        $this->_orderInfo = $orderInfo;

        $this->_order = collect(DB::table("mr_order_entry as o")->select("o.order_delivery_date", "c.agent_fob")
                ->leftJoin("mr_order_bom_other_costing as c", "c.mr_order_entry_order_id", "o.order_id")
                ->where("o.order_id", $this->_orderInfo['order_id'])->first())->toArray();
    }

    public function collection(Collection $rows)
    {
        DB::beginTransaction();

        try {
            foreach ($rows as $row) {
                // check if PO already exists for this order
                $existingPoId = DB::table("mr_purchase_order")
                    ->where("mr_order_entry_order_id", $this->_orderInfo['order_id'])
                    ->where("po_no", $row['po'])
                    ->value("po_id");

                if ($existingPoId) {
                    // skip inserting PO, but you can still insert sizes if needed
                    // $this->_insertPoSize((int) $this->_orderInfo['b_id'], (int) $this->_orderInfo['order_id'], $existingPoId, $row['size'], (int) $row['quantity']);
                    continue;
                }

                $data = [
                    "mr_order_entry_order_id" => $this->_orderInfo["order_id"],
                    "po_no"                   => $row["po"],
                    "po_qty"                  => $row["quantity"],
                    "po_ex_fty"               => $this->_order["order_delivery_date"],
                    "remarks"                 => $row["remarks"],
                    "selling_fob"             => $row["unit_price"],
                    "country_fob"             => $this->_order["agent_fob"],
                    "clr_id"                  => $this->_insertNRGetColor(
                        (int) $this->_orderInfo["b_id"],
                        ["pc_9" => $row["pc_edp"], "clr_name" => $row["color"]]
                    ),
                    "po_delivery_country"     => $this->_shippingCountry($row["destination"]),
                    "country_address"         => $row["destination_address"],
                    "ship_mode"               => $row["ship_mode"],
                    "inco_term"               => "FOB",
                    "po_type"                 => "regular",
                    "created_at"              => Carbon::now(),
                    "created_by"              => auth()->id(),
                ];

                $poId = DB::table("mr_purchase_order")->insertGetId($data);

                DB::table("mr_po_meta")->insert([
                    'po_id' => $poId,
                    'mill' => $row['mill'],
                    'article' => $row['article'],
                    'size' => $row['size'],
                    'fiber_content' => $row['fiber_content'],
                    'remarks' => $row['remarks'],
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'amount' => $row['amount']
                ]);

                $this->_insertPoSize(
                    (int) $this->_orderInfo["b_id"],
                    (int) $this->_orderInfo["order_id"],
                    $poId,
                    $row["size"],
                    (int) $row["quantity"]
                );

                $this->inesrtedCount++;
            }

            DB::commit();

            // return true;
        } catch (\Exception $exception) {
            DB::rollBack();
            throw new UserDisplayableException($exception->getMessage());
        }
    }

    public function getInsertedCount()
    {
        return $this->inesrtedCount;
    }

    private function _insertNRGetColor(int $buyerId, array $color)
    {
        // Determine the color name based on buyer
        $clrName = ($buyerId == self::BUYER_LEVIS) ? $color['pc_9'] : $color['clr_name'];

        // Try to find existing color
        $id = DB::table('mr_material_color')->where('clr_name', $clrName)->value('clr_id');

        if ($id) {
            return $id;
        }

        // Build insert data
        $insertData = [
            'clr_name'   => $clrName,
            'created_at' => Carbon::now(),
            'created_by' => auth()->id(),
        ];

        // Add additional name only for Levis
        if ($buyerId == self::BUYER_LEVIS) {
            $insertData['clr_addt_name'] = $color['clr_name'];
        }

        $clrId = DB::table('mr_material_color')->insertGetId($insertData);

        if (Cache::has('material_color_by_id')) {
            Cache::forget('material_color_by_id');
        }

        return $clrId;
    }

    private function _shippingCountry(String $country)
    {
        return DB::table("mr_country")->where('cnt_name', $country)->value('cnt_id');
    }

    private function _insertPoSize(int $buyerId, int $orderId, int $poId, string $size, int $qty)
    {
        $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
        $sizeId = $getSize[$size] ?? '';
        if ($sizeId == '') {
            // insert create
            $sizeId = $this->_poRepository->insertProductSize(0, $size);
            $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
        }

        // Prevent duplicates (optional)
        $exists = DB::table("mr_po_size_qty")
            ->where("po_id", $poId)
            ->where("mr_product_size_id", $sizeId)
            ->exists();

        if (!$exists) {
            DB::table("mr_po_size_qty")->insert([
                "po_id"              => $poId,
                "mr_product_size_id" => $sizeId,
                "qty"                => $qty,
                "created_at"         => Carbon::now(),
            ]);
        } else {
            // If you want to update instead of ignoring duplicates:
            DB::table("mr_po_size_qty")
                ->where("po_id", $poId)
                ->where("mr_product_size_id", $sizeId)
                ->update([
                    "qty"        => $qty,
                    "updated_at" => Carbon::now(),
                ]);
        }
    }
}
