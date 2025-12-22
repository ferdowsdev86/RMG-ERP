<?php

namespace App\Http\Controllers\Pms\Accounts;

use DB;
use App;
use Auth;
use DataTables;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Hr\Unit;
use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Models\Inventory\MrSupplier;
use App\Models\Transport\TrSupplier;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\PmsModels\LicenseRenewalSupplier;
use \App\Models\PmsModels\Accounts\Entry;
// use Illuminate\Database\Eloquent\Builder;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\BillTracking\BillReceive;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\BillingMaster;

class LocalSupplierLedgerController extends Controller{
    public function index(Request $request){
        $data['unit'] = Unit::all();
        $data['local_supplier'] = $localSuppliers = DB::table('pms.local_suppliers as ls')
        ->select('ls.id', 'ls.name') // add more columns if needed
        ->whereNull('ls.deleted_at') // if soft delete exists
        ->where('ls.status', 1)
        ->orderBy('ls.name')
        ->get();

        return view('pms.backend.pages.accounts.local-supplier-ledger-list', compact('data'));
    }

   public function supplier_ledger_data(Request $request)
    {
        $ledger = [];

        $query1 = DB::table('pms.billing_master as bm')
            ->leftJoin('pms.purchase_orders as po', 'po.id', '=', 'bm.po_id')
            ->leftJoin('pms.local_suppliers as ls', 'ls.id', '=', 'bm.local_supplier_id')
            ->leftJoin('hr_unit as hru', 'hru.hr_unit_id', '=', 'po.hr_unit_id')
            ->whereNotNull('bm.local_supplier_id');

        if (!empty($request->unit_ids) && is_array($request->unit_ids)) {
            $query1->whereIn('po.hr_unit_id', $request->unit_ids);
        }

        if (!empty($request->local_supplier_id)) {
            $query1->where('bm.local_supplier_id', $request->local_supplier_id);
        }

        if (!empty($request->from_date)) {
            $query1->whereDate('bm.bill_date', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $query1->whereDate('bm.bill_date', '<=', $request->to_date);
        }

        $rows1 = $query1->select(
                'bm.id as bill_id',
                'bm.bill_no',
                'bm.bill_date',
                'bm.bill_amount',
                'bm.paid_amount',
                'bm.status',
                'po.hr_unit_id',
                'hru.hr_unit_short_name',
                'bm.payment_status',
                'bm.audit_date',
                'bm.history', 
                'po.reference_no',
                'ls.name as supplier_name'
            )
            ->orderBy('bm.bill_date')
            ->get();

        // Process billing_master data
        foreach ($rows1 as $row) {
            if ($row->status == 2) {
                // Format date to Y-m-d
                $auditDate = $row->audit_date ? \Carbon\Carbon::parse($row->audit_date)->format('Y-m-d') : null;
                
                $ledger[] = [
                    'date'       => $auditDate,
                    'note'       => "Bill Payable: Bill No - {$row->bill_no}, IJO No : {$row->reference_no}",
                    'debit'      => 0,
                    'credit'     => $row->bill_amount,
                    'unit_id'    => $row->hr_unit_id,
                    'unit_name'  => $row->hr_unit_short_name
                ];
            }

            if ($row->payment_status == 2 && $row->paid_amount > 0) {
                $paymentDate = null;

                if (!empty($row->history)) {
                    $history = json_decode($row->history, true);

                    if (is_array($history)) {
                        foreach ($history as $h) {
                            if (
                                isset($h['message']) &&
                                trim($h['message']) === 'Finance IOU adjustment done'
                            ) {
                                // Convert "21-Dec-2025 12:32:41 PM" to Y-m-d
                                $paymentDate = \Carbon\Carbon::createFromFormat(
                                    'd-M-Y h:i:s A',
                                    $h['date']
                                )->format('Y-m-d');
                                break;
                            }
                        }
                    }
                }

                // Format bill_date to Y-m-d
                $billDate = $row->bill_date ? \Carbon\Carbon::parse($row->bill_date)->format('Y-m-d') : null;
                
                $ledger[] = [
                    'date'       => $paymentDate ?? $billDate,
                    'note'       => "Supplier Payment: Bill No - {$row->bill_no}, IJO No : {$row->reference_no}",
                    'debit'      => $row->paid_amount,
                    'credit'     => 0,
                    'unit_id'    => $row->hr_unit_id,
                    'unit_name'  => $row->hr_unit_short_name
                ];
            }
        }

        $query2Credit = DB::table('mbm_bt.bill_receive as br')
            ->leftJoin('mr_common_approval as mca', function($join) {
                $join->on('mca.subject_id', '=', 'br.id')
                    ->where('mca.permission', 'Bill Approval Audit')
                    ->where('mca.status', 1);
            })
            ->leftJoin('pms.local_suppliers as ls', 'ls.id', '=', 'br.local_supplier_id')
            ->leftJoin('hr_unit as hru', 'hru.hr_unit_id', '=', 'br.unit_id')
            ->whereNotNull('br.local_supplier_id')
            ->whereIn('br.status', [7, 9, 10, 11, 12, 13, 14, 15, 16]);

        if (!empty($request->unit_ids) && is_array($request->unit_ids)) {
            $query2Credit->whereIn('br.unit_id', $request->unit_ids);
        }

        if (!empty($request->local_supplier_id)) {
            $query2Credit->where('br.local_supplier_id', $request->local_supplier_id);
        }

        if (!empty($request->from_date)) {
            $query2Credit->whereDate('mca.updated_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $query2Credit->whereDate('mca.updated_at', '<=', $request->to_date);
        }

        $creditRows = $query2Credit->select(
                'br.id',
                'br.invoice_no',
                'br.amount',
                'br.local_supplier_id',
                'br.status',
                'br.unit_id',
                'hru.hr_unit_short_name',
                'mca.updated_at as approval_date',
                'ls.name as supplier_name'
            )
            ->whereNotNull('mca.id') // Must have audit approval
            ->where('mca.is_trashed', 0)
            ->orderBy('mca.updated_at')
            ->get();

        $query2Debit = DB::table('mbm_bt.bill_receive as br')
            ->leftJoin('mr_common_approval as mca', function($join) {
                $join->on('mca.subject_id', '=', 'br.id')
                    ->where('mca.permission', 'Bill Approval Settlement')
                    ->where('mca.status', 1);
            })
            ->leftJoin('pms.local_suppliers as ls', 'ls.id', '=', 'br.local_supplier_id')
            ->leftJoin('hr_unit as hru', 'hru.hr_unit_id', '=', 'br.unit_id')
            ->whereNotNull('br.local_supplier_id')
            ->where('br.status', 16); // Only settled bills

        if (!empty($request->unit_ids) && is_array($request->unit_ids)) {
            $query2Debit->whereIn('br.unit_id', $request->unit_ids);
        }

        if (!empty($request->local_supplier_id)) {
            $query2Debit->where('br.local_supplier_id', $request->local_supplier_id);
        }

        if (!empty($request->from_date)) {
            $query2Debit->whereDate('mca.updated_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $query2Debit->whereDate('mca.updated_at', '<=', $request->to_date);
        }

        $debitRows = $query2Debit->select(
                'br.id',
                'br.invoice_no',
                'br.amount',
                'br.local_supplier_id',
                'br.status',
                'br.unit_id',
                'hru.hr_unit_short_name',
                'mca.updated_at as approval_date',
                'ls.name as supplier_name'
            )
            ->whereNotNull('mca.id') // Must have settlement approval
            ->where('mca.is_trashed', 0)
            ->orderBy('mca.updated_at')
            ->get();

        // Process CREDIT entries (Audit/Payable)
        foreach ($creditRows as $row) {
            if (in_array($row->status, [7, 9, 10, 11, 12, 13, 14, 15,16])) {
                $approvalDate = $row->approval_date ? \Carbon\Carbon::parse($row->approval_date)->format('Y-m-d') : null;
                $ledger[] = [
                    'date'       => $approvalDate, 
                    'note'       => "Bill Payable: Bill No - {$row->invoice_no}",
                    'debit'      => 0,
                    'credit'     => $row->amount,
                    'unit_id'    => $row->unit_id,
                    'unit_name'  => $row->hr_unit_short_name
                ];
            }
        }
        
        // Process DEBIT entries (Settlement/Payment)
        foreach ($debitRows as $row) {
            $approvalDate = $row->approval_date ? \Carbon\Carbon::parse($row->approval_date)->format('Y-m-d') : null;
            $ledger[] = [
                'date'       => $approvalDate,
                'note'       => "Supplier Payment: Bill No - {$row->invoice_no}",
                'debit'      => $row->amount,
                'credit'     => 0,
                'unit_id'    => $row->unit_id,
                'unit_name'  => $row->hr_unit_short_name
            ];
        }

        $supplierName = null;
        
        if ($rows1->count() > 0) {
            $supplierName = $rows1->first()->supplier_name;
        } elseif ($creditRows->count() > 0) {
            $supplierName = $creditRows->first()->supplier_name;
        } elseif ($debitRows->count() > 0) {
            $supplierName = $debitRows->first()->supplier_name;
        } elseif (!empty($request->local_supplier_id)) {
            // Fetch supplier name directly if no data but supplier is selected
            $supplier = DB::table('pms.local_suppliers')
                ->where('id', $request->local_supplier_id)
                ->first();
            $supplierName = $supplier->name ?? null;
        }

        // Sort all ledger entries by date
        usort($ledger, function ($a, $b) {
            return strtotime($a['date']) <=> strtotime($b['date']);
        });

        // Remove the dd() before returning
        return response()->json([
            'ledger'   => $ledger,
            'supplier' => $supplierName,
        ]);
    }
}