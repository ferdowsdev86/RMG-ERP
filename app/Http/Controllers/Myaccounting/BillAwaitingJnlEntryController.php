<?php

namespace App\Http\Controllers\Myaccounting;

use DateTime;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class BillAwaitingJnlEntryController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        // if(auth()->user()->canany(['Bill Awaiting Journal Entry Report'])) {
            $data['unit'] = Unit::all();

            return view('accounting.backend.pages.reports.billAwaitingJnlEntry.index', compact('data'));
        // }else{
        //     return $this->backWithError('Unauthorized');
        // }
    }

    public function report_data(Request $request)
    {
        $unitIds   = $request->unit_ids ?? [];
        $fromDate  = $request->from_date;
        $toDate    = $request->to_date;

        $query = DB::table('mbm_bt.bill_receive as br')
            ->select(
                'br.id',
                'br.unit_id',
                'br.invoice_no',
                'br.amount',
                'br.bill_of_date',
                'c.currency_name',
                'c.currency_symbol',
                'br.code',
                'tbt.name as tr_type',
                'hu.hr_unit_short_name',
                'bt.bill_type',
                'u.name as created_by_name',
                DB::raw("
                    CASE
                        WHEN br.suptype = 1 THEN ms.sup_name
                        WHEN br.suptype = 2 THEN ps.name
                        WHEN br.suptype = 3 THEN ts.name
                        WHEN br.suptype = 4 THEN sc.ship_company_name
                        WHEN br.suptype = 5 THEN ef.name
                        WHEN br.suptype = 6 THEN ic.company_name 
                        WHEN br.suptype = 7 THEN tv.vehicle_no 
                        WHEN br.suptype = 8 THEN ca.agent_name
                        WHEN br.suptype = 10 THEN sb.name
                        WHEN br.suptype = 11 THEN fs.name
                        WHEN br.suptype = 16 THEN mts.name
                    END AS supplier_name
                ")
            )
            ->leftJoin('cuttingedgedb.hr_unit as hu', 'hu.hr_unit_id', '=', 'br.unit_id')
            ->leftJoin('mbm_bt.bill_type as bt', 'bt.id', '=', 'br.bill_receive_type')
            ->leftJoin('cuttingedgedb.users as u', 'u.id', '=', 'br.created_by')
            ->leftJoin('cuttingedgedb.currencies as c', 'c.id', '=', 'br.currency')
            ->leftJoin('mbm_transport.tr_bill_types as tbt', 'tbt.id', '=', 'br.transport_bill_type')

            ->leftJoin('cuttingedgedb.mr_supplier as ms', function ($j) {
                $j->on('br.supplier_id', '=', 'ms.sup_id')->where('br.suptype', 1);
            })
            ->leftJoin('pms.suppliers as ps', function ($j) {
                $j->on('br.supplier_id', '=', 'ps.id')->where('br.suptype', 2);
            })
            ->leftJoin('mbm_transport.tr_suppliers as ts', function ($j) {
                $j->on('br.supplier_id', '=', 'ts.id')->where('br.suptype', 3);
            })
            ->leftJoin('mbmcomm.setup_shipping_company_name as sc', function ($j) {
                $j->on('br.supplier_id', '=', 'sc.id')->where('br.suptype', 4);
            })
            ->leftJoin('mbmcomm.export_forwarder as ef', function ($j) {
                $j->on('br.supplier_id', '=', 'ef.id')->where('br.suptype', 5);
            })
            ->leftJoin('mbmcomm.setup_insurance_company_name as ic', function ($j) {
                $j->on('br.supplier_id', '=', 'ic.id')->where('br.suptype', 6);
            })
            ->leftJoin('mbm_transport.tr_vehicles as tv', function ($j) {
                $j->on('br.supplier_id', '=', 'tv.id')->where('br.suptype', 7);
            })
            ->leftJoin('mbmcomm.setup_cnf_agent_master as ca', function ($j) {
                $j->on('br.supplier_id', '=', 'ca.id')->where('br.suptype', 8);
            })
            ->leftJoin('mbm_wash.subcontract_units as sb', function ($j) {
                $j->on('br.supplier_id', '=', 'sb.id')->where('br.suptype', 10);
            })
            ->leftJoin('pythondb.contact_customer as fs', function ($j) {
                $j->on('br.supplier_id', '=', 'fs.id')->where('br.suptype', 11);
            })
            ->leftJoin('mcontrading.suppliers as mts', function ($j) {
                $j->on('br.supplier_id', '=', 'mts.id')->where('br.suptype', 16);
            })

            ->where('br.status', 9)
            ->where('br.supplier_id', '>', 0)
            ->where('br.transport_bill_type', '<>', 1)
            ->where('br.supplier_type','NOT LIKE', '%TrVehicle%')
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('pms.entries as e')
                  ->whereColumn('e.subject_id', 'br.id')
                  ->where('e.subject_type', 'LIKE', '%Bill Payable%');
            });

        if (!empty($unitIds)) {
            $query->whereIn('br.unit_id', $unitIds);
        }

        if ($fromDate && $toDate) {
            $query->whereBetween('br.bill_of_date', [$fromDate, $toDate]);
        }

        if (!empty($request->invoice_no)) {
            $query->where('br.invoice_no', 'like', '%' . $request->invoice_no . '%');
        }

        if (!empty($request->supplier)) {
            $supplier = $request->supplier;

            $query->where(function ($q) use ($supplier) {
                $q->orWhere('ms.sup_name', 'like', "%{$supplier}%")
                ->orWhere('ps.name', 'like', "%{$supplier}%")
                ->orWhere('ts.name', 'like', "%{$supplier}%")
                ->orWhere('sc.ship_company_name', 'like', "%{$supplier}%")
                ->orWhere('ef.name', 'like', "%{$supplier}%")
                ->orWhere('ic.company_name', 'like', "%{$supplier}%")
                ->orWhere('tv.vehicle_no', 'like', "%{$supplier}%")
                ->orWhere('ca.agent_name', 'like', "%{$supplier}%")
                ->orWhere('sb.name', 'like', "%{$supplier}%")
                ->orWhere('fs.name', 'like', "%{$supplier}%")
                ->orWhere('mts.name', 'like', "%{$supplier}%");
            });
        }


        $ledger = $query->orderBy('br.bill_of_date', 'desc')->get();

        return response()->json([
            'ledger' => $ledger
        ]);
    }

}
