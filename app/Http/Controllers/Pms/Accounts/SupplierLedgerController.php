<?php

namespace App\Http\Controllers\Pms\Accounts;

use DB;
use App;
use Auth;
use DataTables;
use Illuminate\Http\Request;
use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Http\Controllers\Controller;
use App\Models\Inventory\MrSupplier;
// use Illuminate\Database\Eloquent\Builder;
use App\Models\Transport\TrSupplier;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\PmsModels\SupplierPayment;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\OfficeFactoryRentSupplier;

class SupplierLedgerController extends Controller
{
    /**
     * Set global data table headers.
     *
     * @return headerColumns
     */

    public function headerColumns($value = '')
    {
        $rows =  array(
            ['SL', 'SL'],
            ['supplier', 'supplier', 'text-center'],
            ['date', 'date', 'text-center'],
            ['type', 'type', 'text-center'],
            ['payment_details', 'payment_details', 'text-left'],
            ['notes', 'notes', 'text-left'],
            ['opening_balance', 'opening_balance', 'text-right'],
            ['debit', 'debit', 'text-right'],
            ['credit', 'credit', 'text-right'],
            ['closing_balance', 'closing_balance', 'text-right']
        );
        return $rows;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Suppliers::where('status', 'Active')->whereHas('supplierLedgers', function (Builder $query) {
        //     $query->where('supplier_type', '2');
        // })->select('id', 'name', 'code')->selectRaw("'2' AS supplier_type")->get();

        try {
            $from_date = request()->has('from_date') && !empty(request()->get('from_date')) ? date("Y-m-d", strtotime(request()->get('from_date'))) : date("Y-m-d", strtotime(date('Y-m-01')));
            $to_date = request()->has('to_date') && !empty(request()->get('to_date')) ? date("Y-m-d", strtotime(request()->get('to_date'))) : date("Y-m-d", strtotime(date('Y-m-t')));
            $supplier_id_and_type = request()->has('supplier_id_and_type') ? request()->get('supplier_id_and_type') : null;
            $supplier_id = explode('_', $supplier_id_and_type)[0] ?? null;
            $supplier_type = explode('_', $supplier_id_and_type)[1] ?? null;

            if ($supplier_type == "1") {
                $selected_supplier = MrSupplier::select('sup_id as id', 'sup_code as code', 'sup_name as name', 'email', 'phone', 'mobile as mobile_no', 'tin', 'trade', 'bin', 'vat', 'website', 'owner_name', 'owner_nid', 'owner_photo', 'owner_contact as owner_contact_no', 'payable_account_id', 'advance_account_id', 'created_at', 'updated_at', 'terms_conditions as term_condition', 'status', 'created_by', 'updated_by')
                    // ->selectRaw("null AS owner_email")
                    // ->selectRaw("null AS auth_person_letter")
                    // ->selectRaw("null AS payable_purchase_id")
                    // ->selectRaw("null AS payable_discount_id")
                    // ->selectRaw("null AS deletable")
                    // ->selectRaw("null AS approved_by")
                    // ->selectRaw("null AS deleted_at")
                    ->find($supplier_id);
            } elseif ($supplier_type == "3") {
                $selected_supplier = TrSupplier::select('id', 'code', 'name', 'email', 'phone', 'mobile as mobile_no', 'tin_no as tin', 'trade_no as trade', 'owner_name', 'owner_nid', 'owner_mobile as owner_contact_no', 'payable_account_id', 'status')
                    // ->selectRaw("null AS owner_email")
                    // ->selectRaw("null AS auth_person_letter")
                    // ->selectRaw("null AS payable_purchase_id")
                    // ->selectRaw("null AS payable_discount_id")
                    // ->selectRaw("null AS deletable")
                    // ->selectRaw("null AS approved_by")
                    // ->selectRaw("null AS deleted_at")
                    ->find($supplier_id);
            } elseif ($supplier_type == "4") {
                $selected_supplier = ShippingCompany::select('id', DB::raw("null as code"), 'short_name as name','payable_account_id')
                    ->selectRaw("null AS email")
                    ->selectRaw("null AS phone")
                    ->selectRaw("null AS mobile_no")
                    ->selectRaw("null AS tin")
                    ->selectRaw("null AS trade")
                    ->selectRaw("null AS owner_name")
                    ->selectRaw("null AS owner_nid")
                    ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "5") {
                $selected_supplier = ExportForwarder::select('id', DB::raw("null as code"), 'name','payable_account_id')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "6") {
                $selected_supplier = InsuranceCompany::select('id', DB::raw("null as code"), 'company_name as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "7") {
                $selected_supplier = TrVehicle::select('id', DB::raw("null as code"), 'vehicle_no as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "8") {
                $selected_supplier = CnfAgent::select('id', DB::raw("null as code"), 'agent_name as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->find($supplier_id);
            } elseif ($supplier_type == "9") {
                $selected_supplier = MrBuyer::select('b_id as id', DB::raw("null as code"), 'b_name as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('b_id',$supplier_id)->first();
            } elseif ($supplier_type == "10") {
                $selected_supplier = SubContractSupplier::select('id as id', DB::raw("null as code"), 'sup_name as name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('id',$supplier_id)->first();
            } elseif ($supplier_type == "11") {
                $selected_supplier = FCLCustomer::select('id as id', DB::raw("null as code"), 'name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('id', $supplier_id)->first();
            } elseif ($supplier_type == "12") {
                $selected_supplier = Utilities::select('id as id', DB::raw("meter_no as code"), 'name')
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('id', $supplier_id)->first();
            } elseif ($supplier_type == "13") {
                $selected_supplier = OfficeFactoryRentSupplier::select('id', 'name')
                ->selectRaw("null AS code")
                ->selectRaw("null AS email")
                ->selectRaw("null AS phone")
                ->selectRaw("null AS mobile_no")
                ->selectRaw("null AS tin")
                ->selectRaw("null AS trade")
                ->selectRaw("null AS owner_name")
                ->selectRaw("null AS owner_nid")
                ->selectRaw("null AS owner_contact_no")
                    ->where('id', $supplier_id)->first();
            } else {
                $selected_supplier = Suppliers::find($supplier_id);
            }

            $pms_suppliers = Suppliers::where('status', 'Active')->whereHas('supplierLedgers')->select('id', 'name', 'code')->selectRaw("'2' AS supplier_type")->get()->toArray();
            $merch_supplier = MrSupplier::where('status', 1)->whereHas('supplierLedgers')->select('sup_id as id', 'sup_name as name', 'sup_code as code')->selectRaw("'1' AS supplier_type")->get()->toArray();
            $transport_supplier = TrSupplier::where('status', 1)->whereHas('supplierLedgers')->select('id', 'name', 'code')->selectRaw("'3' AS supplier_type")->get()->toArray();
            $shipping_supplier = ShippingCompany::whereHas('supplierLedgers')->select('id', 'short_name as name', DB::raw("null as code"))->selectRaw("'4' AS supplier_type")->get()->toArray();
            $export_forwarder = ExportForwarder::whereHas('supplierLedgers')->select('id', 'name', DB::raw("null as code"))->selectRaw("'5' AS supplier_type")->get()->toArray();
            $insurance_company = InsuranceCompany::whereHas('supplierLedgers')->select('id', 'company_name as name', DB::raw("null as code"))->selectRaw("'6' AS supplier_type")->get()->toArray();
            $vehicles = TrVehicle::whereHas('supplierLedgers')->select('id', 'vehicle_no as name', DB::raw("null as code"))->selectRaw("'7' AS supplier_type")->get()->toArray();
            $cnf_agents = CnfAgent::whereHas('supplierLedgers')->select('id', 'agent_name as name', DB::raw("null as code"))->selectRaw("'8' AS supplier_type")->get()->toArray();
            $buyers = MrBuyer::whereHas('supplierLedgers')->select('b_id as id', 'b_name as name', DB::raw("null as code"))->selectRaw("'9' AS supplier_type")->get()->toArray();
            $sub_contract_suppliers = SubContractSupplier::whereHas('supplierLedgers')->select('id', 'sup_name as name', DB::raw("null as code"))->selectRaw("'10' AS supplier_type")->get()->toArray();
            $fcl_customers = FCLCustomer::whereHas('supplierLedgers')->select('id', 'name', DB::raw("null as code"))->selectRaw("'11' AS supplier_type")->get()->toArray();
            $utlity_bills = Utilities::whereHas('supplierLedgers')->select('id', 'name', DB::raw("meter_no as code"))->selectRaw("'12' AS supplier_type")->get()->toArray();
            $office_factory_rent_suppliers = OfficeFactoryRentSupplier::whereHas('supplierLedgers')->select('id', 'name', DB::raw("null as code"))->selectRaw("'13' AS supplier_type")->get()->toArray();
            //return $utlity_bills;
            $suppliers = array_merge($pms_suppliers, $merch_supplier, $transport_supplier,$insurance_company,$shipping_supplier,$export_forwarder,$vehicles,$cnf_agents+$buyers, $sub_contract_suppliers, $fcl_customers, $utlity_bills, $office_factory_rent_suppliers);

            $ledgers = SupplierLedgers::with(['entry.entryType'])
            ->where('supplier_id', $supplier_id)->where('supplier_type', $supplier_type)
            ->whereBetween('date', [$from_date, $to_date])
            ->orderBy('date', 'asc')
            ->get();

            $ledger_balance = SupplierLedgers::where('supplier_id', $supplier_id)->where('supplier_type', $supplier_type)->whereDate('date', '<', $from_date);
            $supplier_ob = $ledger_balance->sum('debit') - $ledger_balance->sum('credit');
            //return 'total Credit: '. (int) $ledger_balance->sum('credit').' - total Debit: '. (int) $ledger_balance->sum('debit') . ' = '. (int) $suplier_ob;

            // if (request()->ajax()) {
            //     return Datatables::of($ledgers)
            //         ->addIndexColumn()
            //         ->addColumn('supplier', function ($values) use($selected_supplier){
            //             return $selected_supplier->name .($selected_supplier->code ? ' (' . $selected_supplier->code . ')' : '');
            //             // return $values->supplier->name . ' (' . $values->supplier->code . ')';
            //         })
            //         // ->filterColumn('supplier', function ($query, $keyword) {
            //         //     return $query->whereHas('supplier', function ($query) use ($keyword) {
            //         //         $query->where('name', 'LIKE', '%' . $keyword . '%')
            //         //             ->orWhere('code', 'LIKE', '%' . $keyword . '%');
            //         //     });
            //         // })
            //         // ->orderColumn('supplier', function ($query, $order) {
            //         //     return pleaseSortMe(
            //         //         $query,
            //         //         $order,
            //         //         Suppliers::select('suppliers.name')
            //         //             ->whereColumn('suppliers.id', 'supplier_ledgers.supplier_id')
            //         //             ->take(1)
            //         //     );
            //         // })
            //         ->editColumn('date', function ($values) {
            //             return date('Y-m-d', strtotime($values->date));
            //         })
            //         ->addColumn('type', function ($values) {
            //             return isset(paymentTypes()[$values->payment_type]) ? paymentTypes()[$values->payment_type]['name'] : '';
            //         })
            //         ->filterColumn('type', function ($query, $keyword) {
            //             return $query->where('payment_type', 'LIKE', '%' . $keyword . '%');
            //         })
            //         ->editColumn('opening_balance', function ($values) use($suplier_ob) {
            //             return systemMoneyFormat($suplier_ob); //systemMoneyFormat($values->opening_balance);
            //         })
            //         ->editColumn('debit', function ($values) {
            //             return systemMoneyFormat($values->debit);
            //         })
            //         ->editColumn('credit', function ($values) {
            //             return systemMoneyFormat($values->credit);
            //         })
            //         ->editColumn('closing_balance', function ($values) {
            //             return systemMoneyFormat($values->closing_balance);
            //         })
            //         ->rawColumns(['date', 'opening_balance', 'debit', 'credit', 'closing_balance'])
            //         ->make(true);
            // }

            $data = [
                'title' => 'Supplier Ledger',
                'from_date' => $from_date,
                'to_date' => $to_date,
                // 'supplier_id' => $supplier_id,
                'supplier_id_and_type' => $supplier_id_and_type,
                'chooseSuppliers' => $suppliers,
                'selected_supplier' => $selected_supplier,
                'headerColumns' => $this->headerColumns(),
                'ledgers' => $ledgers,
                'supplier_ob' => $supplier_ob
            ];

            return view('pms.backend.pages.accounts.supplier-ledger-list', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }
}
