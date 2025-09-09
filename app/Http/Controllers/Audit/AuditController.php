<?php

namespace App\Http\Controllers\Audit;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\EntryType;
use App\Models\PmsModels\Accounts\AuditEntry;
use App\Models\PmsModels\Accounts\Tag;
use App\Models\Hr\Unit;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

use App\Models\Transport\TrVehicle;
use App\Models\PmsModels\Suppliers;
use App\Models\PmsModels\LicenseRenewalSupplier;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Transport\TrSupplier;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\Merch\SubContractSupplier;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\Inventory\MrSupplier;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\Accounts\AuditEntryItem;
use App\User;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\SupplierLedgers;

use DB, Auth, Schema;
class AuditController extends Controller{
    public function index(){
    	return view('audit.index');
    }

    public function ledgerStatement(Request $req){
        return view('audit.report.ledger-statement');
    }

    public function trialBalance(Request $req){
        if(auth()->user()->canany(['trial-balance-audit'])) {
            $data['units'] = Unit::where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->get();
            $data['current_date'] = date('Y-m-d');
            return view('audit.report.trial-balance', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function trialBalanceData(Request $request){
        $unit_id   = $request->unit_id;
        $startDate = $request->from_date;
        $endDate   = $request->to_date;
        $openingDate = '2024-10-31';

        $upd = [156, 157, 164, 167, 190, 191, 192, 193, 194, 195, 201, 202, 203, 204, 205, 206, 207, 211, 213, 214, 215, 217, 218, 219, 221];
        $leadger_heads = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.account_groups as accg', 'accg.id', 'coa.account_group_id')
            ->select(
                'coa.id', 
                'coa.name', 
                'coa.code',
                'coa.account_group_id',
                'accg.name as group_name',
                'accg.code as group_code',
            )
            ->whereNotNull('coa.code')
            ->whereNotIn('coa.id', [1080])
            ->orderBy('coa.code', 'asc')
            ->get();

        $account_groups = collect($leadger_heads)->whereIn('account_group_id',$upd)->groupBy('account_group_id')->map(function($group,$group_id){
            $grpData = $group->first();
            return (Object)[
                'id' => $group_id,
                'name' => $grpData->group_name,
                'code' => $grpData->group_code,
                "account_group_id" => $group_id,
                "group_name" => $grpData->group_name,
                "group_code" =>  $grpData->group_code,
                'ledgers' => collect($group)->pluck('id')->all()
            ];
        })->values()->all();
        $leadger_heads = collect($leadger_heads)->whereNotIn('account_group_id',$upd)->map(function($q){
            $q->ledgers = [];
            return $q;
        })->all();
        
        $leadger_heads = array_merge($leadger_heads, $account_groups);
        usort($leadger_heads, function($a1, $b1) {
            return strcasecmp($a1->code, $b1->code);
        });

        $openingBalances = DB::table('pms.coa_opening_balances as cob')
            ->leftJoin('pms.chart_of_accounts as coa', 'cob.coa_id', 'coa.id')
            ->select(
                'coa.id', 'coa.name', 'coa.code', 'cob.coa_id',
                DB::raw("sum(case when cob.balance_type = 'D' then cob.amount else -cob.amount end) as op_bal")
            )
            ->when($unit_id, function ($q) use ($unit_id) {
                $q->whereIn('cob.unit_id', $unit_id);
            })
            ->where('cob.amount', '>', 0)
            ->groupBy('cob.coa_id')
            ->get()
            ->keyBy('id');
        
        $openingBalances2 = DB::table('pms.chart_of_accounts as coa')
            ->select('coa.id', 'coa.name', 'coa.code')
            ->leftJoin('pms.audit_entry_items as ei', 'coa.id', '=', 'ei.chart_of_account_id')
            ->leftJoin('pms.audit_entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->where('e.date', '<', $startDate)
            ->where('e.date', '>', $openingDate)
            ->whereNotNull('coa.code')
            ->when(!empty($unit_id) && !in_array(-1, $unit_id), function ($q) use ($unit_id) {
                $q->whereIn('e.unit_id', $unit_id);
            })
            ->selectRaw(
                'COALESCE(IF(ei.debit_credit = "D", ei.amount, -ei.amount), 0) as op_bal',
            )
            ->groupBy('coa.id', 'coa.name', 'coa.code')
            ->get()
            ->keyBy('id');
            
        $opBals = [];
        foreach($openingBalances as $op_ftc){
            $opBals[$op_ftc->id] = [
                'id' => $op_ftc->id,
                'name' => $op_ftc->name,
                'code' => $op_ftc->code,
                'opening_balance' => isset($openingBalances2[$op_ftc->id]) ? $openingBalances2[$op_ftc->id]->op_bal + $op_ftc->op_bal : $op_ftc->op_bal,
            ];
        }

        // Fetch transactions within the period
        $transactions = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.audit_entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.audit_entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', 'cc.id')
            ->select(
                'coa.id', 
                'coa.name', 
                'coa.code',
                DB::raw("SUM(case when ei.debit_credit = 'D' then ei.amount else 0 end) as debit"),
                DB::raw("SUM(case when ei.debit_credit = 'C' then ei.amount else 0 end) as credit")
            )
            ->whereNotNull('coa.code')
            ->whereBetween('e.date', [$startDate, $endDate])            
            ->when(!empty($unit_id) && !in_array(-1, $unit_id), function($q) use ($unit_id){
                $q->whereIn('e.unit_id', $unit_id);
            })
            ->groupBy('coa.id', 'coa.name', 'coa.code')
            ->get()
            ->keyBy('id');
        
        $tpl = SupplierLedgers::with(['entry.unit'])
            ->when($unit_id, function($q) use ($unit_id){
                $q->whereHas('entry.unit', function($r) use ($unit_id){
                    $r->whereIn('unit_id', $unit_id);
                });
            })
            ->where('coa_id', 181)
            ->where('date', '<', $startDate)
            ->where('date', '>=', $openingDate)
            ->where('entry_id', '>', 0)
            ->where('supplier_id', '>', 0)
            ->whereNotIn('supplier_type', [7, 11])
            ->selectRaw("SUM(debit - credit) as outstanding")
            ->groupBy('supplier_id')
            ->get();

        $tpl1 = SupplierLedgers::with(['entry.unit'])
            ->when($unit_id, function($q) use ($unit_id){
                $q->whereHas('entry.unit', function($r) use ($unit_id){
                    $r->whereIn('unit_id', $unit_id);
                });
            })
            ->where('coa_id', 181)
            ->where('date', '<', $startDate)
            ->where('date', '>', $openingDate)
            ->where('entry_id', '>', 0)
            ->where('supplier_id', '>', 0)
            ->whereNotIn('supplier_type', [7, 11])
            ->selectRaw("SUM(debit - credit) as outstanding")
            ->groupBy('supplier_id')
            ->get();       
        
        $tpl = collect($tpl)->sum('outstanding') + collect($tpl1)->sum('outstanding');

        $tpp = SupplierLedgers::with(['entry.unit'])
            ->when($unit_id, function($q) use ($unit_id){
                $q->whereHas('entry.unit', function($r) use ($unit_id){
                    $r->whereIn('unit_id', $unit_id);
                });
            })
            ->where('coa_id', 182)
            ->where('date', '<', $startDate)
            ->where('date', '>=', $openingDate)
            ->where('entry_id', '>', 0)
            ->where('supplier_id', '>', 0)
            ->whereNotIn('supplier_type', [7, 11])
            ->selectRaw("SUM(debit - credit) as outstanding")
            ->groupBy('supplier_id')
            ->get();

        $tpp1 = SupplierLedgers::with(['entry.unit'])
            ->when($unit_id, function($q) use ($unit_id){
                $q->whereHas('entry.unit', function($r) use ($unit_id){
                    $r->whereIn('unit_id', $unit_id);
                });
            })
            ->where('coa_id', 182)
            ->where('date', '<', $startDate)
            ->where('date', '>', $openingDate)
            ->where('entry_id', '>', 0)
            ->where('supplier_id', '>', 0)
            ->whereNotIn('supplier_type', [7, 11])
            ->selectRaw("SUM(debit - credit) as outstanding")
            ->groupBy('supplier_id')
            ->get();
        $tpp = collect($tpp)->sum('outstanding') + collect($tpp1)->sum('outstanding');        
        $units = "";
        if(!in_array(-1, $unit_id)){
            $uni = Unit::whereIn('hr_unit_id', $unit_id)->pluck('hr_unit_short_name');
            for($ij = 0; $ij < count($uni); $ij++){
                $units .= $uni[$ij].', ';
            }
        }
        
        // dd($opBals);
        return response()->json([
            'accounts' => $leadger_heads,
            'openingBalances' => $opBals,
            'transactions' => $transactions,
            'unit_id'   => rtrim($units, ', '),
            'start_date' => $request->from_date,
            'end_date'   => $request->to_date,
            'genrated_at' => date('d F, Y h:i: A'),
            'trade_payable_local_balance' => $tpl ?? 0,
            'trade_payable_project_balance' => $tpp ?? 0
        ]);
    }

    public function getData(){
        $coa_ids = DB::table('pms.entry_items as ei')
        ->join('pms.chart_of_accounts as coa', 'ei.chart_of_account_id', 'coa.id')
        ->select(
            'coa.id',
            DB::raw("CONCAT(coa.code, ' - ', coa.name) as name")
        )
        ->groupBy('ei.chart_of_account_id')
        ->orderBy('coa.code', 'asc')
        ->get();
        $data['data'] = [
            'title' => 'Entries',
            'entryTypes' => EntryType::all(),
            'units' => Unit::where('hr_unit_id', '<>', 5)->get(),
            'entry_edit' => auth()->user()->can('Voucher Edit'),
            'coa_ids' => $coa_ids
        ];
        return view('audit.get-data', $data);
    }

    public function amount($request){
        return [
            'debit' => array_sum($request->debit),
            'credit' => array_sum($request->credit),
        ];
    }

    public function getEntryInfo(Request $request){
        return AuditEntry::with(['preparedBy','updatedBy','unit','items.costCentre','items.chartOfAccount.accountGroup','fiscalYear','exchangeRate'])
        ->whereIn('id',$request->entry_ids)->get();
    }

    public function recordUpdate(Request $request, $id){
        $entry = AuditEntry::find($id);
        $request->validate([
            'cost_centre_id' => 'required',
            'cost_centre_id.*' => 'required',
            'chart_of_account_id' => 'required',
            'chart_of_account_id.*' => 'required',
        ]);

        if($this->amount($request)['debit'] <= 0 || $this->amount($request)['credit'] <= 0){
            return response()->json([
                'success' => false,
                'message' => "Please add some Debit or Credit amount"
            ]);
        }

        if($this->amount($request)['debit'] != $this->amount($request)['credit']){
            return response()->json([
                'success' => false,
                'message' => "Debit & Credit amount must be same"
            ]);
        }

        DB::beginTransaction();
        try{
            // $log_msg = '';
            // if($entry->number != $request->number){
            //     $log_msg .= 'Number '. $entry->number .' to '. $request->number;
            // }
            // if($entry->date != $request->date){
            //     $entry_logs[] = [
            //         'Date' => $entry->date.' to '.$request->date
            //     ];
            // }
            // if($entry->unit_id != $request->unit_id){
            //     $entry_logs[] = [
            //         'Unit' => $entry->unit_id.' to '.$request->unit_id
            //     ];
            // }
            // if($entry->debit != $this->amount($request)['debit']){
            //     $entry_logs[] = [
            //         'Debit' => $entry->debit.' to '.$this->amount($request)['debit']
            //     ];
            // }
            // if($entry->credit != $this->amount($request)['credit']){
            //     $entry_logs[] = [
            //         'Credit' => $entry->credit.' to '.$this->amount($request)['credit']
            //     ];
            // }
            // if($entry->notes != $request->notes){
            //     $entry_logs[] = [
            //         'Notes' => $entry->notes.' to '.$request->notes
            //     ];
            // }

            // $entry_logs[] = [
            //     'Updated Time' => now()
            // ];
            
            $entry->tag_id = 1;
            $entry->number = $request->number;
            $entry->date = $request->date;
            $entry->notes = $request->notes;
            $entry->updated_by = auth()->user()->id;
            $entry->unit_id = $request->unit_id;
            $entry->debit = $this->amount($request)['debit'];
            $entry->credit = $this->amount($request)['credit'];
            // $entry->logs = json_encode($entry_logs);

            if($entry->save()){
                //reviewStatus($entry, true);
                $req_item_id = $request->item_id;
                $get_chart_of_account_id = $request->chart_of_account_id;
                if(count($get_chart_of_account_id) > 0){
                    $entry_logs = [];
                    for($rii = 0; $rii < count($get_chart_of_account_id); $rii++){
                        // $item_logs = [];
                        if(isset($req_item_id[$rii])){
                            $item = AuditEntryItem::find($req_item_id[$rii]);
                        } else {
                            $item = new AuditEntryItem;
                        }
                        
                        // if($item->unit_id != $request->unit_id){
                        //     $item_logs[] = [
                        //         'Unit' => $item->unit_id .' to '. $request->unit_id
                        //     ];
                        // }
                        // if($item->cost_centre_id != $request->cost_centre_id[$rii]){
                        //     $item_logs[] = [
                        //         'Cost Center' => $item->cost_centre_id .' to '. $request->cost_centre_id[$rii]
                        //     ];
                        // }
                        // if(isset($request->sub_cost_center_id[$rii])){
                        //     if($item->sub_cost_center_id != $request->sub_cost_center_id[$rii]){
                        //         $item_logs[] = [
                        //             'Sub Cost Center' => $item->cost_centre_id .' to '. $request->sub_cost_center_id[$rii]
                        //         ];
                        //     }    
                        // }
                        // if($item->chart_of_account_id != $request->chart_of_account_id[$rii]){
                        //     $item_logs[] = [
                        //         'Chart of Account' => $item->chart_of_account_id .' to '. $request->chart_of_account_id[$rii]
                        //     ];
                        // }

                        // if($entry->is_manual == 1){
                            if($request->debit[$rii] > 0){
                                // if($item->amount != $request->debit[$rii]){
                                //     $item_logs[] = [
                                //         'Debit' => $item->amount .' to '. $request->debit[$rii]
                                //     ];
                                // }

                                $item->amount = $request->debit[$rii];
                                $item->debit_credit = 'D';
                            }

                            if($request->credit[$rii] > 0){
                                // if($item->amount != $request->credit[$rii]){
                                //     $item_logs[] = [
                                //         'Credit' => $item->amount .' to '. $request->credit[$rii]
                                //     ];
                                // }

                                $item->amount = $request->credit[$rii];
                                $item->debit_credit = 'C';
                            }
                        // }

                        // $item_logs[] = [
                        //     'Updated Time' => now()
                        // ];

                        $item->unit_id = $request->unit_id;
                        $item->cost_centre_id = $request->cost_centre_id[$rii];
                        $item->sub_cost_center_id = @$request->sub_cost_center_id[$rii];
                        $item->chart_of_account_id = $request->chart_of_account_id[$rii];
                        $item->updated_at = now();
                        // $item->logs = json_encode($item_logs);
                        if($item->is_deleted == 1){
                            $item->amount = 0;
                        }
                        $item->save();
                    }

                    $entry = AuditEntry::find($id);
                    $entry->logs = json_encode($entry_logs);
                    $entry->save();
                }
            }
            
            DB::commit();
            session()->flash('alert-type', 'success');
            session()->flash('message', 'Entry has been updated successfully');
            return response()->json([
                'success' => true,
                'back' => url()->previous()
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function journalEdit($id){
        $supType00 = User::select('id', 'name', 'associate_id', DB::raw("'0' AS supplier_type"), DB::raw("'Employee' AS stype"))->get()->toArray();
        $supType01 = MrSupplier::select('sup_id as id', 'sup_name as name', DB::raw("'1' AS supplier_type"), DB::raw("'Merchandising' AS stype"))->get()->toArray();
        $supType02 = Suppliers::select('id', 'name', DB::raw("'2' AS supplier_type"), DB::raw("'PMS' AS stype"))->get()->toArray();
        $supType03 = TrSupplier::select('id', 'name', DB::raw("'3' AS supplier_type"), DB::raw("'Transport' AS stype"))->get()->toArray();
        $supType04 = ShippingCompany::select('id', 'short_name as name', DB::raw("'4' AS supplier_type"), DB::raw("'Shipping Comp.' AS stype"))->get()->toArray();
        $supType05 = ExportForwarder::select('id', 'name', DB::raw("'5' AS supplier_type"), DB::raw("'Export Forwarder' AS stype"))->get()->toArray();
        $supType06 = InsuranceCompany::select('id', 'company_name as name', DB::raw("'6' AS supplier_type"), DB::raw("'Insurance Comp.' AS stype"))->get()->toArray();
        $supType07 = TrVehicle::select('id','vehicle_no as name', DB::raw("'7' as supplier_type"), DB::raw("'Vehicle' AS stype"))->get()->toArray();
        $supType08 = CnfAgent::select('id', 'agent_name as name', DB::raw("'8' AS supplier_type"), DB::raw("'C & F Agent' AS stype"))->get()->toArray();
        $supType09 = MrBuyer::select('b_id as id', 'b_name as name', DB::raw("'9' AS supplier_type"), DB::raw("'MR Buyer' AS stype"))->get()->toArray();
        $supType10 = SubContractSupplier::select('id', 'sup_name as name', DB::raw("'10' AS supplier_type"), DB::raw("'Sub Contract' AS stype"))->get()->toArray();
        $supType11 = FCLCustomer::select('id', 'name', DB::raw("'11' AS supplier_type"), DB::raw("'FCL' AS stype"))->get()->toArray();
        $supType12 = Utilities::select('id', 'name', DB::raw("'12' AS supplier_type"), DB::raw("'Utilities' AS stype"))->get()->toArray();
        $supType13 = OfficeFactoryRentSupplier::select('id', 'name', DB::raw("'13' AS supplier_type"), DB::raw("'Office & Factory Rent' AS stype"))->get()->toArray();
        $supType15 = LicenseRenewalSupplier::select('id','name', DB::raw("'15' as supplier_type"), DB::raw("'License Renewal' AS stype"))->get()->toArray();

        $all_sups = array_merge($supType00, $supType01, $supType02, $supType03, $supType04, $supType05, $supType06, $supType07, $supType08, $supType09, $supType10, $supType11, $supType12, $supType13, $supType15);
        $suppliers = [];
        foreach($all_sups as $k => $ftc){
            $suppliers[] = (object) [
                'sl'        => $k+1,
                'id'        => $ftc['id'],
                'name'      => ltrim($ftc['name'], " ") . ' ['. $ftc['stype'] .']',
                'emp_id'    => @$ftc['associate_id'] ? ' ['. $ftc['associate_id'] .']' : '',
                'stype'     => $ftc['supplier_type']
            ];
        }

        usort($suppliers, function($a, $b) {
            return $a->name <=> $b->name;
        });

        $entry = AuditEntry::with(['items', 'supplierLedgers', 'employeeLedger'])->findOrFail($id);
        $get_unit_id = request()->has('unit') ? request()->unit : $entry->items[0]->costCentre->hr_unit_id;
        $unit = Unit::where('hr_unit_id', $get_unit_id)->first();
        $employees = User::orderBy('name', 'asc')->get(['id', 'name', 'associate_id']);
        $cc = CostCentre::where('hr_unit_id', $unit->hr_unit_id)->whereNotNull('account_group_id')->get(['id', 'name', 'code']);

        $data = [
            'title' => 'Edit '.$entry->entryType->name.' Entry #'.$entry->code,
            'tags' => Tag::all(),
            'fiscalYear' => getActiveFiscalYear($entry->items[0]->costCentre->company_id),
            'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers()),
            'entry' => $entry,
            'costCentres' => getUnitCostCentres(false, $unit->hr_unit_id, 'yes'),
            'mdSirCostCentres' => getMDSirCostCentres(),
            'subCostCentres' => $cc,
            'mdSirCoa' => AuditEntry::MD_SIR_COA,
            'unit' => $unit,
            'employees' => $employees,
            'suppliers' => $suppliers,
            'units' => Unit::where('hr_unit_id','<>',5)->get(),
        ];

        return view('audit.edit', $data);
    }

    public function getAuditData(Request $e){
        $qry = AuditEntry::with([
            'unit',
            'items',
            'items.chartOfAccount'
        ])
        ->where(function($q){
            $q->where('debit', '>', 0)
            ->orWhere('credit', '>', 0);
        })
        ->when($e->code, function($q) use ($e){
            $q->where(function($p) use ($e){
                $p->where('code', 'like', '%'.$e->code.'%')
                ->orWhere('number', 'like', '%'.$e->code.'%');
            });
        })
        ->when($e->usd, function($q) use ($e){
            $q->where('json_details', 'like', '%usd '.$e->usd.'%');
        })
        ->when($e->amount, function($q) use ($e){
            $q->where('debit', $e->amount)->orWhere('credit', $e->amount);
        })
        ->when($e->ledger_code, function($q) use ($e){
            $q->whereHas('items.chartOfAccount', function($r) use ($e){
                $r->where('code', $e->ledger_code);
            });
        })
        ->when($e->coa_id, function($q) use ($e){
            $q->whereHas('items', function($r) use ($e){
                $r->whereIn('chart_of_account_id', $e->coa_id);
            });
        })
        ->when($e->cheque_no, function($q) use ($e){
            $q->where('notes', 'like', '%'.$e->cheque_no.'%');
            $q->whereHas('items', function($r) use ($e){
                $r->where('narration', 'like', '%'.$e->cheque_no.'%');
            });
        })
        ->when($e->narration, function($q) use ($e){
            $q->where('notes', 'like', '%'.$e->narration.'%');
            $q->whereHas('items', function($r) use ($e){
                $r->where('narration', 'like', '%'.$e->narration.'%');
            });
        })
        ->when($e->unit_id, function($q) use ($e){
            $q->whereIn('unit_id', $e->unit_id);
        })
        ->when($e->from_date, function($q) use ($e){
            $q->where('date', $e->from_date.'%');
        })
        ->when($e->from_date && $e->date, function($q) use ($e){
            $q->whereBetween('date', [$e->from_date, $e->to_date]);
        })
        ->orderBy('date', 'desc');

        if($e->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($e->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $e->per_page;
        }
        $qry = $qry->paginate($per_page);
        
        return new QueryBuilderBaseDataTableCollection($qry);
    }

    public function dataTransferStore(Request $req){
        // dd($req->params);
        $ids = $req->params;
        // Define source and target table names
        $sourceTable = 'pms.entries';
        $targetTable = 'pms.audit_entries';

        // Step 1: Get all column names
        // $columns = Schema::getColumnListing($sourceTable);
        $columns = Schema::connection('pms')->getColumnListing('entries');
        $exclude = ['tr_to_audit']; // or keep them if needed
        $columnsToCopy = array_diff($columns, $exclude);

        // Step 2: Fetch all rows with those columns
        $rows = DB::table($sourceTable)->select($columnsToCopy)->whereIn('id', $ids)->get();
        // Step 3: Insert into target table
        foreach ($rows as $row) {
            DB::table($targetTable)->insert((array) $row);
        }

        //insert into audit entry items table
        $columns = Schema::connection('pms')->getColumnListing('entry_items');
        // Step 2: Fetch all rows with those columns
        $rows = DB::table('pms.entry_items')->select($columns)->whereIn('entry_id', $ids)->get();
        // Step 3: Insert into target table
        foreach ($rows as $row1) {
            DB::table('pms.audit_entry_items')->insert((array) $row1);
        }

        DB::table('pms.entries')->whereIn('id', $ids)->update([
            'tr_to_audit' => 1
        ]);
        return 1;
    }

    public function dataTransfer(){
        $coa_ids = DB::table('pms.entry_items as ei')
        ->join('pms.chart_of_accounts as coa', 'ei.chart_of_account_id', 'coa.id')
        ->select(
            'coa.id',
            DB::raw("CONCAT(coa.code, ' - ', coa.name) as name")
        )
        ->groupBy('ei.chart_of_account_id')
        ->orderBy('coa.code', 'asc')
        ->get();

        $data['data'] = [
            'title' => 'Entries',
            'entryTypes' => EntryType::all(),
            'units' => Unit::where('hr_unit_id', '<>', 5)->get(),
            'coa_ids' => $coa_ids
        ];
        return view('audit.data-transfer', $data);
    }

    public function getAttributes(){
        $data['units'] = unit_by_id();
        $data['cost_centers'] = cost_center_by_id();
        $data['groups'] = DB::table('pms.account_groups as master')
            ->leftJoin('pms.account_groups as child_1', 'child_1.parent_id', 'master.id')
            ->orderBy('master.name', 'asc')
            ->select(
                'master.name as master_name',
                'master.code as master_code',
                'child_1.name as child1_name',
                'child_1.code as child1_code'
            )
            ->get();
        $coas = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.account_groups as ag', 'ag.id', 'coa.account_group_id')
            ->select(
                'ag.name as group',
                'coa.code as coa_code',
                'coa.name as coa_name',
                'coa.id as coa_id'
            )
            ->orderBy('coa.name', 'asc')
            ->get()
            ->groupBy('group')
            ->map(function ($items, $group) {
                return [
                    'header' => $group,
                    'children' => $items->map(function ($item) {
                        return [
                            'id' => $item->coa_id,
                            'name' => $item->coa_name,
                            'code' => $item->coa_code,
                        ];
                    })->values()
                ];
            })
            ->values();
        $data['coas'] = $coas;
        return $data;
    }
}