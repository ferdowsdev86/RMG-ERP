<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\StoreInventory\StockController;

class MonthlyInventoryTransaction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:post-monthly';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Call InventoryTransaction function at end of each month';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $category = [1];
            $startDate = now()->startOfMonth()->format('Y-m-d 00:00:00');
            $endDate = now()->format('Y-m-d 23:59:59');
            $unit = 1;

            $items = DB::table("mbm_store_inventory.st_stocks as s")
                ->join("mr_cat_item as i", "i.id", "s.item_id")
                ->whereIn("i.mcat_id", $category)
                ->select("s.item_id as id")
                ->distinct()
                ->orderBy('i.item_name')
                ->pluck('id')
                ->toArray();

            $controller = new StockController();
            $info = $controller->inventoryTransactionData([
                'startDate' => $startDate,
                'endDate' => $endDate,
                'unit' => $unit,
                'request' => [],
                'category' => $category,
                'items' => $items,
            ]);

            $rollInfos = collect($info['rollInfos']);
            $orKeys = $info['orKeys'];
            $orderList = DB::table('mr_order_entry')
                ->whereIn('order_id', $rollInfos->pluck('order_id'))
                ->get()
                ->keyBy('order_id');

            $data = [];
            foreach ($orKeys as $oKey) {
                $roll = $rollInfos->firstWhere('ocu_key', $oKey);
                if (!$roll) continue;

                $openingYds = collect($info['openingFCR'])->where('ocu_key', $oKey)->sum('openingYds');
                $openingIssue = collect($info['opeinIssue'])->where('ocu_key', $oKey)->sum('issueYds');
                $openingReturn = collect($info['opeingRetun'])->where('ocu_key', $oKey)->sum(fn($r) => $r->stockQty + $r->leftoverQty + $r->inventoryQty);
                $receivedYds = collect($info['receivedFCR'])->where('ocu_key', $oKey)->sum('receivedYds');
                $returnedQty = collect($info['retunData'])->where('ocu_key', $oKey)->sum(fn($r) => $r->stockQty + $r->leftoverQty + $r->inventoryQty);
                $issuedYds = collect($info['issue'])->where('ocu_key', $oKey)->sum('issueYds');

                $orderQty = number_format($orderList[$roll->order_id]->order_qty ?? 0, 2);
                $opening = max(($openingYds + $openingReturn - $openingIssue), 0);
                $closing = (($opening) + $receivedYds + $returnedQty) - $issuedYds;

                if ($opening > 0 || $receivedYds > 0) {
                    $data[] = [
                        'group_key' => intval(($roll->order_id ?? '') . '0' . ($roll->clr_id ?? '') . '0' . ($roll->unit_id ?? '')),
                        'unit_id' => $roll->unit_id,
                        'category_id' => $roll->category_id,
                        'buyer_id' => $roll->buyer_id ?? 'NA',
                        'order_id' => $roll->order_id,
                        'order_qty' => $orderQty,
                        'style_id' => $roll->style_id,
                        'color_id' => $roll->clr_id,
                        'sub_category_id' => $roll->sub_category_id,
                        'item_id' => $roll->item_id,
                        'uom_id' => $roll->uom_id ?? 6,
                        'opening' => number_format($opening, 2),
                        'receive_qty' => number_format($receivedYds, 2),
                        'issue_qty' => number_format($issuedYds, 2),
                        'return_qty' => number_format($returnedQty, 2),
                        'closing_balance' => number_format($closing, 2),
                        'created_at' => now(),
                    ];
                }
            }

            if (!empty($data)) {
                DB::table('mbm_store_inventory.monthly_inventory_transaction')->insert($data);
            }

            DB::commit();
            $this->info('Monthly Inventory Transaction posted successfully.');
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Inventory Job Failed: ' . $e->getMessage());
            return false;
        }
    }

}
