<?php

namespace App\Http\Controllers\Commercial\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class ImportDueMonitoringController extends Controller
{
    public function index()
    {
    	 $DueData=DB::connection('oracle')
    	          ->select(
    	          	      DB::raw("SELECT DISTINCT  FNO, BYR, ILC_NBR, 
									a.SUPPLIER, ITEM, SUM(FAB_QTY) FAB_QTY, SUM(PKG)PKG, CCS6, 
									ACPDT,DUEDT,A.COD, NEGO_DT, DISCRP_INI_P, 
									DISCRP_INI_D,DISCRP_ACP_D, SUM(VALUE) VALUE, S_MODE, TDD, PMTDT, TDNO1, b.name
									FROM IMPORT a, comp_lb b
									WHERE BNK='HBC'  and a.fno='GB872'
									and a.supplier=b.cod(+)  and PMTDT IS NULL AND  CCS6 IS NOT NULL  AND ILC_NBR<>'FOC' AND ITEM<>'MCH' AND (FNO>'GA905' OR FNO LIKE 'FA%' OR FNO LIKE 'AA%' OR FNO LIKE 'CA%')
									-- and substr(fno,3,3) not between 890 and 905   
									GROUP BY FNO, BYR, ILC_NBR, SUPPLIER, ITEM, CCS6, ACPDT, DUEDT,A.COD,NEGO_DT,DISCRP_INI_P, DISCRP_INI_D, DISCRP_ACP_D,  S_MODE, TDD, PMTDT, TDNO1, b.name
									ORDER BY ILC_NBR, CCS6"));
    	          // dd($DueData);
                $DueData=collect($DueData)->map(function($q){
             	$q->acept_date = $q->acpdt ? date('d-m-Y',strtotime($q->acpdt)) : '';
             	$q->due_date = $q->duedt ? date('d-m-Y',strtotime($q->duedt)) : '';
             	$q->ship_date = $q->tdd ? date('d-m-Y',strtotime($q->tdd)) : '';
             	$q->f_rcv = $q->ccs6 ? date('d-m-Y',strtotime($q->ccs6)) : '';
             	return $q;
             });
             // dd($DueData);
    	 return view('commercial.report.import_due_monitoring',compact('DueData'));
    }
}
