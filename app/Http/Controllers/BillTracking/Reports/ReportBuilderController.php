<?php
namespace App\Http\Controllers\BillTracking\Reports;

use App\Exports\BillReceive\FreightBillExport;
use PDF;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\Setup\BillType;
use App\Exports\BillReceive\ReportBuilderExport;
use App\Models\BillTracking\Setup\TransportName;

class ReportBuilderController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }

    public function index(Request $request)
    {
        $data['lastSegment']    = request()->segment(count(request()->segments()));
        $data['input']          = $request->all();
        $data['bill_types'] = BillType::get();
        $data['suppliers'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['transportName'] = TransportName::get();
        $data['department'] = collect(department_by_id())->values();
        $data['freight_bills'] = [
            [
                'label' => 'IMPORT',
                'value' =>BillReceive::BILL_TYPE_FREIGHT_CHARGE_IMPORT,
            ],
            [
                'label' => 'EXPORT',
                'value' =>BillReceive::BILL_TYPE_FREIGHT_CHARGE_EXPROT,
            ],
        ];
        $data['freight_modes'] = [
            [
                'label' => '(None)',
                'value' =>BillReceive::FREIGHT_BILL_MODE_NONE,
            ],
            [
                'label' => 'Ocean',
                'value' =>BillReceive::FREIGHT_BILL_MODE_OCEAN,
            ],
            [
                'label' => 'Air',
                'value' =>BillReceive::FREIGHT_BILL_MODE_AIR,
            ],
            [
                'label' => 'Ocean/ Air',
                'value' =>BillReceive::FREIGHT_BILL_MODE_OCEAN_AIR,
            ]
        ];
        
        return view('bill-tracking.reports.index', compact('data'));
    }

    private function _freightReport($input) 
    {
        if (!isset($input['freight_bill'])) {
            $input['freight_bill'] = [BillReceive::BILL_TYPE_FREIGHT_CHARGE_EXPROT, BillReceive::BILL_TYPE_FREIGHT_CHARGE_IMPORT];
        }
        $input['freight_bill'] = gettype($input['freight_bill']) == 'array' ? $input['freight_bill'] : explode(',', $input['freight_bill']);
        if (!isset($input['freight_modes'])) {
            $input['freight_modes'] = [BillReceive::FREIGHT_BILL_MODE_OCEAN, BillReceive::FREIGHT_BILL_MODE_AIR, BillReceive::FREIGHT_BILL_MODE_OCEAN_AIR];
        }
        $input['freight_modes'] = gettype($input['freight_modes']) == 'array' ? $input['freight_modes'] : explode(',', $input['freight_modes']);
        $data = DB::table('mbm_bt.bill_receive as b')
            ->select('u.hr_unit_short_name as unit', 'de.hr_department_name as department', 'b.bill_receive_type as bill_type', 'b.invoice_no', 'b.amount', 'b.bill_of_date as bill_date', 'b.status', 'b.freight_mode')
            ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'b.unit_id')
            ->leftJoin('hr_department as de','b.department_id','=','de.hr_department_id')
            ->leftJoin('mr_supplier as s','b.supplier_id','=','s.sup_id')
            ->leftJoin('bill_type as bt','b.bill_receive_type','=','bt.id')
            // ->whereIn('bill_receive_type', $input['freight_bill'])
            // ->whereIn('b.freight_mode', $input['freight_modes'])
            ->whereIn('bill_receive_type', $input['freight_bill'])
            ->whereIn('b.freight_mode', $input['freight_modes'])
            ->when(isset($input['from_bill_date']) && !is_null($input['from_bill_date']) && isset($input['to_bill_date']) && !is_null($input['to_bill_date']), function ($q) use ($input) {
                $q->whereBetween('bill_of_date', [$input['from_bill_date'], $input['to_bill_date']]);
            })
            ->orderBy('b.status', 'ASC')
            ->get()->map(function ($item) {
                $item->status = BillReceive::getStatusNameByKey($item->status);
                $item->freight_mode = BillReceive::getFreightModeByKey($item->freight_mode);
    
                if ((int)$item->bill_type == 9) {
                    $item->bill_type = 'Freight charge Export  (Ocean & Air)';
                }
                if ((int)$item->bill_type == 10) {
                    $item->bill_type = 'Freight charge Import (Ocean & Air)';
                }
    
                return $item;
            });
        // dd($data);

        if (isset($input['action']) && $input['action'] == 'download') {
            $fileType = 'xlsx';
            $writerType = \Maatwebsite\Excel\Excel::XLSX;

            if (isset($input['file_type']) && $input['file_type'] == 'csv') {
                $writerType = \Maatwebsite\Excel\Excel::CSV;
                $fileType = 'csv';
            }

            return Excel::download(new FreightBillExport(
                $data->toArray(),
                [
                    'title' => "Freight Bill",
                    'prev_request' => $input,
                ]
            ), "Freight-Bill-Report." . $fileType, $writerType);
            
        }
            
        $group_mode = $data->groupBy(['unit', 'bill_type', 'freight_mode', 'status'])
        ->map(function ($unitLevel, $unitKey) {

            $unit_mode = $unitLevel->map(function ($billLevel, $billKey) {
                $bill_mode = $billLevel->map(function ($modeLevel, $modeKey) {
                    
                    $mode_level = $modeLevel->map(function ($statusLevel, $statusKey) {
                        return [
                            'details' => $statusLevel,
                            'key' => $statusKey,
                            'row_count' => $statusLevel->count(),
                            'total' => $statusLevel->sum('amount'),
                        ];
                    })->values();

                    return [
                        'details' => $mode_level,
                        'key' => $modeKey,
                        'row_count' => $mode_level->sum('row_count'),
                        'total' => $mode_level->sum('total'),
                    ];
                })->values();

                return [
                    'details' => $bill_mode,
                    'key' => $billKey,
                    'row_count' => $bill_mode->sum('row_count'),
                    'total' => $bill_mode->sum('total'),
                ];
            })->values();

            return [
                'details' => $unit_mode,
                'key' => $unitKey,
                'row_count' => $unit_mode->sum('row_count'),
                'total' => $unit_mode->sum('total'),
            ];

        })->values();

        return [
            'details' => $group_mode,
            'row_count' => $group_mode->sum('row_count'),
            'total' => $group_mode->sum('total'),
        ];

    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();

        // dd($input);
        try {

            if ($input['report_type'] == 'bill_receive' && (!isset($input['is_freight']) || $input['is_freight'] == 'false')) {
                $bills = $this->bill_receive_report($input);
                $result['data']     = $bills['bills'];
                $result['total_amount']     = $bills['total_amount'];
                $result['date']     = $bills['date'];
            }

            if ($input['report_type'] == 'bill_receive' && isset($input['is_freight']) && $input['is_freight'] == 'true') {
                unset($input['columns']);

                $result['data'] = $this->_freightReport($input);

                if ($request->has('action') && $request->action == 'download') {
                    return $result['data'];
                }

                return response()->json($result, 200);
            }

            $urldata = http_build_query($input) . "\n";
            $input['columns']  = collect($input['columns'])->sortBy('sl');

            $result['input']    = $input;
            $result['url_data'] = url("/bill_tracking/reports/builder?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                $filename .= '.xlsx';

                return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }

        return response()->json($result);
    }

    public function bill_receive_report($input)
    {
        $from_date = $to_date = '';
        if(isset($input['from_bill_date']) && !empty($input['from_bill_date']))
        {
            $from_date = $input['from_bill_date'];
        }
        if(isset($input['to_bill_date']) && !empty($input['to_bill_date']))
        {
            $to_date = $input['to_bill_date'];
        }
        $bills = DB::table('bill_receive as b')
        ->select('b.id','b.invoice as invoice_no', 'de.hr_department_name as department','bt.bill_type as bill_type',DB::raw("DATE_FORMAT(b.bill_of_date,'%d-%m-%Y') as bill_date"),
        's.sup_name as supplier','amount', DB::raw("CASE WHEN b.status = '1' THEN 'Payment Complete' WHEN b.status = '2' THEN 'Audit Pending'
        WHEN b.status = '3' THEN 'Finance Pending' WHEN b.status = '4' THEN 'Audit Rejected' WHEN b.status = '5' THEN 'Finance Rejected' WHEN b.status = '6' THEN 'Approval Pending' WHEN b.status = '7' THEN 'Approval Rejected'
        ELSE 'Initial' END AS status"))
        ->leftJoin('hr_department as de','b.department_id','=','de.hr_department_id')
        ->leftJoin('mr_supplier as s','b.supplier_id','=','s.sup_id')
        ->leftJoin('bill_type as bt','b.bill_receive_type','=','bt.id')
        ->when(isset($input['bill_types']) && !empty($input['bill_types']),function($q) use ($input){
            $q->whereIn('b.bill_receive_type',$input['bill_types']);
        })
        ->when(isset($input['department']) && !empty($input['department']),function($q) use ($input){
            $q->whereIn('b.department_id',$input['department']);
        })
        ->when(isset($input['suppliers']) && !empty($input['suppliers']),function($q) use ($input){
            $q->whereIn('b.supplier_id',$input['suppliers']);
        })
        ->when(isset($input['invoices']) && !empty($input['invoices']),function($q) use ($input){
            $q->whereIn('b.id',$input['invoices']);
        })
        ->when(!empty($from_date) && !empty($to_date),function($q) use ($from_date,$to_date){
            $q->whereBetween('b.bill_of_date',[$from_date,$to_date]);
        })
        ->orderBy('b.id','desc')
        ->get();

        $data['bills'] = $bills;

        $data['total_amount'] = !$bills->isEmpty() ? number_format(collect($bills)->sum('amount'),2,'.',',') : 0;

        if($from_date && $to_date)
        {
            $data['date'] = date('d-M-Y',strtotime($from_date)).' To '.date('d-M-Y',strtotime($to_date));
        }else{
            $data['date'] = '';
        }

        return $data;
    }

    public function invoice_list(Request $request)
    {
        $data =  DB::table('bill_receive')
                ->where('invoice','LIKE',"%{$request->search_text}%")
                ->select('id','invoice as invoice_no')
                ->get();
        return response()->json($data);

    }

}
