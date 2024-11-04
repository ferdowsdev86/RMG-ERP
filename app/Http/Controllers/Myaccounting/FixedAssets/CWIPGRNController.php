<?php
namespace App\Http\Controllers\Myaccounting\FixedAssets;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class CWIPGRNController extends Controller
{
    public function index()
    {
        return auth()->user()->canany(['GRN List']) ? view('accounting.backend.pages.fixedAssets.grn.index') : $this->backWithError('Unauthorized');
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('pms.goods_received_notes as grn')
                ->join('pms.purchase_orders as po','grn.purchase_order_id','po.id')
                ->selectRaw("grn.id,grn.id as journal,po.hr_unit_id,grn.purchase_order_id,po.reference_no as po_no,grn.reference_no as gate_in_no,grn.grn_reference_no as grn_no,DATE_FORMAT(grn.grn_date,'%d-%b-%y') as grn_date,
                (SELECT SUM(gris.total_amount) FROM pms.goods_received_items_stock_in as gris INNER JOIN pms.goods_received_items
                 as gri ON gris.goods_received_item_id = gri.id WHERE gri.goods_received_note_id = grn.id AND gris.is_grn_complete = 'yes') as value")
                ->where('grn_status',1)
                ->when($request->filled('search'), function ($q) use ($request) {
                    $q->where('po.reference_no', 'like', "%{$request->search}%")
                    ->orWhere('grn.reference_no', 'like', "%{$request->search}%")
                    ->orWhere('grn.grn_reference_no', 'like', "%{$request->search}%");
                })
                ->when($request->filled('filter'), function ($q) use ($request) {
                    $filter = json_decode($request->filter, true);
                    if ($filter) {
                        foreach ($filter as $name => $value) {
                            $value = trim($value);
                            if (!empty($value)) {
                                switch ($name) {
                                    case 'hr_unit_id':
                                        $q->where('po.hr_unit_id',$value);
                                        break;
                                    case 'po_no':
                                        $q->where('po.reference_no','LIKE', "%{$value}%");
                                        break;
                                    case 'gate_in_no':
                                        $q->where('grn.reference_no','LIKE', "%{$value}%");
                                        break;
                                    case 'grn_no':
                                        $q->where('grn.grn_reference_no','LIKE', "%{$value}%");
                                        break;

                                }
                            }
                        }
                    }
                })
                ->when($request->filled('range'),function($q) use ($request){
                    $range = json_decode($request->range, true);
                    if(!empty($range['from']) && !empty($range['to']))
                    {
                        $q->whereBetween('grn.grn_date',[$range['from'].' 00:00:01',$range['to'].' 23:59:59']);
                    }
                })
                ->when(!$request->filled('orderBy'),function($q){
                    $q->orderByDesc('grn.id');
                });



        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }

        $perPage = $request->input('per_page', 15);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        return new QueryBuilderBaseDataTableCollection($results);
    }

    private function exportToExcel($query)
    {
        $unitList = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');

        $filename = 'GRN-List.xlsx';

        $exportedFilePath = (new FastExcel($query->get()))->export($filename, function($row) use ($unitList) {
            return [
                'Order Unit' => $unitList[$row->unit_id] ?? "",
                'PO No.' => $row->po_no ?? "",
                'Gate In No.' => $row->gate_in_no ?? "",
                'GRN No.' => $row->grn_no ?? "",
                'GRN Date' => $row->grn_date ?? "",
                'Value' => $row->value,
            ];
        });

        $explodedPath = explode('/', $exportedFilePath);
        $fileName = end($explodedPath);
        return response()->json(['download' => config('app.url') . '/' . $fileName]);
    }

    public function grnJournal(int $id)
    {
        $entries = Entry::with(['items.costCentre','items.chartOfAccount.accountGroup','fiscalYear','exchangeRate'])
        ->where([['subject_type','pms_grn'],['subject_id',$id]])
        ->get();

        return response()->json($entries);
    }
}
