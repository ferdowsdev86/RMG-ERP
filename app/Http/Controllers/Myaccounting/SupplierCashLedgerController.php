<?php
namespace App\Http\Controllers\Myaccounting;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class SupplierCashLedgerController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(auth()->user()->canany(['Supplier Cash Ledger'])) {
            $title = 'Supplier Cash Ledger';
            $units = DB::table('hr_unit')->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All Unit", "hr_unit_short_name" => "All Unit"]);

            $supplierTables = [
                'mr_supplier' => 'sup_name',
                'mbm_transport.tr_suppliers' => 'name',
                'mbmcomm.setup_shipping_company_name' => 'ship_company_name',
                'mbmcomm.export_forwarder' => 'name',
                'mbmcomm.setup_insurance_company_name' => 'company_name',
                'mbmcomm.setup_cnf_agent_master' => 'agent_name',
                'sub_contract_supplier' => 'sup_name',
            ];

            $suppliers = [];

            foreach ($supplierTables as $table => $column) {
                $data = DB::table($table)->pluck($column)->toArray();
                $suppliers = array_merge($suppliers, $data);
            }

            $suppliers = array_values(array_unique($suppliers));
            return view('accounting.backend.pages.reports.supplier-cash-ledger', compact('title','units','suppliers'));
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function report_data(Request $request)
    {

        $unit_id            = $request->unit_id;
        $supplier           = $request->supplier;
        $startDate          = $request->from_date;
        $endDate            = $request->to_date;
        $results = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->join('pms.chart_of_accounts as coa', 'ei.chart_of_account_id', '=', 'coa.id')
        ->join('pms.cost_centres as c', 'ei.cost_centre_id', '=', 'c.id')
        ->selectRaw("
            e.code,
            e.date,
            ei.amount,
            COALESCE(ei.narration, e.notes) as narration,
            CONCAT(coa.name, ' (', coa.code, ')') as coa_name,
            c.name as cost_center
        ")
        ->where(function ($query) use ($supplier) {
            $query->where('ei.narration', 'LIKE', "%{$supplier}%")
                ->orWhere('e.notes', 'LIKE', "%{$supplier}%")
                ->orWhere('e.json_details', 'LIKE', "%{$supplier}%");
        })
        ->whereIn('e.subject_type', ['po-bill', 'bill_adjustment', 'supplier-payment'])
        ->whereIn('ei.chart_of_account_id', [647, 913, 914, 915, 916, 920, 921, 1011, 1012, 1016])
        ->where('ei.debit_credit', 'C')
        ->where('ei.amount', '>', 0)
        ->whereBetween('e.date', [$startDate, $endDate])
        ->when(!empty($unit_id) && $unit_id != -1, function ($query) use ($unit_id) {
            $query->where('e.unit_id', $unit_id);
        })
        ->orderBy('e.date', 'asc')
        ->get();

        $data['results'] = $results;
        $data['unit_id'] = $unit_id;
        $data['from_date'] = $startDate;
        $data['to_date'] = $endDate;
        $data['supplier'] = $supplier;
        $data['generated_at']   = date('d F, Y h:i: A');
        $data['generated_by']   = auth()->user()->name;
        return response()->json($data);
    }

}
