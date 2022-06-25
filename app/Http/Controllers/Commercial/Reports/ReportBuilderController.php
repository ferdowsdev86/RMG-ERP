<?php
namespace App\Http\Controllers\Commercial\Reports;

use App\Models\Merch\Brand;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use App\Models\Merch\OrderEntry;
use App\Http\Controllers\Controller;
use App\Exports\Commercial\ReportBuilderExport;
use DB, Excel, DateTime, DatePeriod, DateInterval, stdClass, PDF;
use Illuminate\Support\Arr;

class ReportBuilderController extends Controller
{

    public function index(Request $request)
    {
        $data['lastSegment']    = request()->segment(count(request()->segments()));
        $data['input']          = $request->all();
        $data['export_report_from_date']   = date('Y-m-d',strtotime('-180 days',strtotime(date('Y-m-d'))));
        $data['export_report_to_date']     = date('Y-m-d');
        $data['suppliers'] = DB::connection('oracle')->table("comp_lb")->distinct()->get();
        $data['import_files'] = DB::connection('oracle')->table("IMPORT")->select('fno')->distinct('fno')->get();
        $data['export_files'] = DB::connection('oracle')->table("EXPORT")->select('fno')->distinct('fno')->get();
        $data['banks'] = DB::connection('oracle')->table('DAD')->select('bnk')->whereNotNull('bnk')->distinct('bnk')->get();

        // dd(DB::connection('oracle')->table('EXPORT as e')
        // ->leftjoin('BYER_PAYMENT_PLAN as b','e.byr','=','b.buyer_name')
        // ->where('e.fno','AA387')
        // ->whereRaw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') BETWEEN ? AND ?",['2022-07-01','2022-07-31'])
        // ->select('e.*',DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as receive_date"))
        // ->get());
        // dd(DB::connection('oracle')->table('DAD')->where([['fno','GB918'],['bnk','HBC']])->get());
        // dd(DB::connection('oracle')->table('BTB_CHILD')->take(3)->get());
        // $elc_files = collect(DB::connection('oracle')->table('ELC')->whereNull('closedt')->select('fno','bbbnk as bank',DB::raw("SUBSTR(fno, 1, 1) AS unit"))->distinct()->get())->unique();
        // dd();
        // $elcFiles = [];
        // foreach ($elc_files as $file) {

        //     if($file->unit == 'G')
        //     {
        //         $file->unit_name = 'MBM';
        //     }elseif ($file->unit == 'C') {
        //         $file->unit_name = 'CEIL';
        //     }elseif ($file->unit == 'A') {
        //         $file->unit_name = 'AQL';
        //     }else{
        //         $file->unit_name = 'HO';
        //     }
        //     $btb_amount = DB::connection('oracle')->table('BTB_CHILD')->where('fno',$file->fno)->sum('amount');
        //     $import_amount = collect(
        //         DB::connection('oracle')
        //         ->select(
        //             DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
        //             a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
        //             a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
        //             a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
        //             b.name, SUBSTR(a.fno, 1, 1) AS unit
        //             FROM IMPORT a, comp_lb b, ELC_F_MAIN c
        //             WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND 
        //             a.PMTDT IS NULL AND 
        //             a.CCS6 IS NOT NULL  AND 
        //             a.ILC_NBR<>'FOC' AND 
        //             a.ITEM<>'MCH' AND 
        //             (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') 
        //             AND c.f_closedt IS NULL
        //             AND a.FNO = '$file->fno'
        //             GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
        //             a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
        //             ORDER BY ILC_NBR, CCS6"))
        //     )->sum('value');
        //     $export_receive =  collect(DB::connection('oracle')->table('EXPORT')
        //         ->where('fno',$file->fno)
        //         ->get())->sum('value');
        //     $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $file->bank,'fno' => $file->fno])->sum('amount');
        //     $file->btb_amount = $btb_amount ?? 0;
        //     $file->import_amount = $import_amount ?? 0;
        //     $file->due_amount = ($btb_amount ?? 0) - ($import_amount ?? 0);
        //     $file->export_receive = $export_receive ?? 0;
        //     $file->bank_balance = $bank_balance ?? 0;
        //     $elcFiles[] = $file;
        // }
        // $elcFiles = collect($elcFiles)->groupBy('bank',true)->map(function($q,$key){
            
        //     $bank = new stdClass;
        //     $bank->name = $key;
        //     $bank->units = collect($q)->groupBy('unit_name')->map(function($u){
        //         $unit = new stdClass;
        //         $unit->unit_name = collect($u)->first()->unit_name;
        //         $unit->files = collect($u)->all();
        //         $unit->unit_total_due = collect($u)->sum('due_amount');
        //         $unit->unit_total_receive = collect($u)->sum('export_receive');
        //         $unit->unit_total_balance = collect($u)->sum('bank_balance');
        //         return $unit;
        //     })->all();
        //     $bank->bank_total_due = collect($q)->sum('due_amount');
        //     $bank->bank_total_receive = collect($q)->sum('export_receive');
        //     $bank->bank_total_balance = collect($q)->sum('bank_balance');
        //     return $bank;

        // });
        // dd($elcFiles);
        // dd(
        
        // DB::connection('oracle')->table('ELC as el')
        // ->join('IMPORT as a','el.fno','=','a.fno')
        // ->join('comp_lb as b','a.supplier','=','b.cod')
        // ->whereNull('a.PMTDT')
        // ->whereNotNull('a.CCS6')
        // ->where([['a.ILC_NBR','<>','FOC'],['a.ITEM','<>','MCH']])
        // ->where(function($q){
        //     $q->where('a.FNO','>','GA905')
        //     ->orWhere('a.FNO','like','FA%')
        //     ->orWhere('a.FNO','like','AA%')
        //     ->orWhere('a.FNO','like','CA%');
        // })
        // ->where('fno','GB918')
        // ->selectRaw("a.FNO, a.BYR, a.ILC_NBR, a.BNK,
        // a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG) PKG, a.CCS6, 
        // a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
        // a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
        // b.name, SUBSTR(a.fno, 1, 1) AS unit")
        // ->groupBy('a.FNO', 'a.BYR', 'a.ILC_NBR','a.BNK', 'a.SUPPLIER', 'a.ITEM', 'a.CCS6', 'a.ACPDT', 'a.DUEDT','a.COD','a.NEGO_DT','a.DISCRP_INI_P', 
        // 'a.DISCRP_INI_D', 'a.DISCRP_ACP_D',  'a.S_MODE', 'a.TDD', 'a.PMTDT', 'a.TDNO1', 'b.name')
        // ->distinct()
        // ->get(),


        



        // DB::connection('oracle')->table('ELC')->count(),
        // collect(DB::connection('oracle')->table('ELC')
        // ->where('fno','GB918')
    //     ->whereNull('closedt')->select('fno','bbbnk',DB::raw("SUBSTR(fno, 1, 1) AS unit"))->distinct()->get())->unique()->all(),
    //     collect(DB::connection('oracle')->table('ELC')->where('fno','GB918')->get())->groupBy('fno',true),
    //     DB::connection('oracle')->table('BTB_CHILD')->where('fno','GB918')->get(),
    //     DB::connection('oracle')->table('BTB_CHILD')->where('fno','GB918')->sum('amount'),
    //     DB::connection('oracle')
    //     ->select(
    //             DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
    //             a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
    //             a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
    //             a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
    //             b.name, SUBSTR(a.fno, 1, 1) AS unit
    //             FROM IMPORT a, comp_lb b, ELC_F_MAIN c
    //             WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND 
    //             a.PMTDT IS NULL AND 
    //              a.CCS6 IS NOT NULL  AND 
    //              a.ILC_NBR<>'FOC' AND 
    //             a.ITEM<>'MCH' AND 
    //             (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') 
    //             AND c.f_closedt IS NULL
    //             AND a.FNO='GB918' 
    //             AND a.BNK='HBC'
    //             GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
    //             a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
    //             ORDER BY ILC_NBR, CCS6")),
    //     DB::connection('oracle')->table('ELC')->where('fno','GB918')->sum('ini_value'),
    //     DB::connection('oracle')->table('ELC')->where('fno','GB918')->sum('elcamt'),
    // );

        // dd($exports = DB::connection('oracle')->table('EXPORT as e')
        //         ->select('e.*','b.ageing',DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as receive_date"),
        //         DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'Mon') as rcv_month"),'f.f_closedt',DB::raw("SUBSTR(e.fno, 1, 1) AS unit"))
        //         ->join('ELC_F_MAIN as f','e.fno','=','f.fno')
        //         ->leftjoin('BYER_PAYMENT_PLAN as b','e.byr','=','b.buyer_name')
        //         ->whereNull('f.f_closedt')
        //         ->where('e.fno','GB918')
        //         ->where('e.bnk','HBC')
        //         ->sum('value'));
        // dd(DB::connection('oracle')->table('DAD')->select('bnk')->whereNotNull('bnk')->distinct('bnk')->get());


        // $input = $request->all();
        // $imports = DB::connection('oracle')
        //         ->select(
        //                 DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
        //                 a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
        //                 a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
        //                 a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
        //                 b.name, SUBSTR(a.fno, 1, 1) AS unit
        //                 FROM IMPORT a, comp_lb b, ELC_F_MAIN c
        //                 WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL AND  CCS6 IS NOT NULL  AND ILC_NBR<>'FOC' AND 
        //                 ITEM<>'MCH' AND (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') AND c.f_closedt IS NULL
        //                 AND a.FNO = 'GB918' AND 'a.BNK' = 'HBC'
        //                 GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
        //                 a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
        //                 ORDER BY ILC_NBR, CCS6"));
        // $imports = collect($imports)->where(['fno'=>'GB918'],['bnk'=>'HBC']);
// dd($imports);
        // if (isset($input['file_no']) && !empty($input['file_no'])) {
        //     $imports = collect($imports)->whereIn('fno',$input['file_no']);
        // }
        // if (isset($input['bank']) && !empty($input['bank'])) {
        //     $imports = collect($imports)->whereIn('bnk',$input['bank']);
        // }
        
        // $exports = DB::connection('oracle')->table('EXPORT as e')
        //         ->select('e.*','b.ageing',DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as receive_date"),
        //         DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'Mon') as rcv_month"),'f.f_closedt',DB::raw("SUBSTR(e.fno, 1, 1) AS unit"))
        //         ->join('ELC_F_MAIN as f','e.fno','=','f.fno')
        //         ->leftjoin('BYER_PAYMENT_PLAN as b','e.byr','=','b.buyer_name')
        //         ->whereNull('f.f_closedt')
        //         ->when(isset($input['file_no']) && !empty($input['file_no']), function($q) use ($input){
        //             $q->whereIn('e.fno',$input['file_no']);
        //         })
        //         ->when(isset($input['bank']) && !empty($input['bank']), function($q) use ($input){
        //             $q->whereIn('e.bnk',$input['bank']);
        //         })
        //         ->get();

        // $imports = collect($imports)->groupBy('fno',true);
        // $exports = collect($exports)->groupBy('fno',true);

        
        // $import_data = collect($imports)->map(function($imp) use ($exports,$input){
            
        //     $bnk = collect($imp)->first()->bnk;
        //     $fno = collect($imp)->first()->fno;
        //     $month = collect($imp)->first()->due_month;
        //     $unit = collect($imp)->first()->unit;
        //     $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $bnk,'fno' => $fno])->sum('amount');
        //     $bank = new stdClass;
        //     $bank->file_no = $fno;
        //     $bank->bank_balance = $bank_balance ? $bank_balance : 0;
        //     $bank->month = $month;
        //     $bank->bank_name = $bnk;
        //     $bank->total_due = collect($imp)->sum('value');
        //     $exports = collect($exports)->toArray();
        //     if(Arr::exists($exports,$fno))
        //     {
        //         $bank->total_receive = collect($exports[$fno])->sum('value');
        //     }else{
        //         $bank->total_receive = 0;
        //     }
        //     if($unit == 'G')
        //     {
        //         $bank->unit_name = 'MBM';
        //     }elseif ($unit == 'C') {
        //         $bank->unit_name = 'CEIL';
        //     }elseif ($unit == 'A') {
        //         $bank->unit_name = 'AQL';
        //     }else{
        //         $bank->unit_name = 'HO';
        //     }
        //     if(isset($input['unit']) && !empty($input['unit']))
        //     {

        //         if(collect($input['unit'])->contains($bank->unit_name)){
        //             return $bank;
        //         }else{
        //             return null;
        //         }
        //     }else{
        //         return $bank;
        //     }
        // })->filter()->all();

        // $export_data = collect($exports)->map(function($exp) use ($imports,$input){
        //     $fno = collect($exp)->first()->fno;
        //     if(!Arr::exists($imports,$fno))
        //     {
        //         $bnk = collect($exp)->first()->bnk;
                
        //         $month = collect($exp)->first()->rcv_month;
        //         $unit = collect($exp)->first()->unit;
        //         $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $bnk,'fno' => $fno])->sum('amount');
        //         $bank = new stdClass;
        //         $bank->file_no = $fno;
        //         $bank->bank_balance = $bank_balance ? $bank_balance : 0;
        //         $bank->month = $month;
        //         $bank->bank_name = $bnk;
        //         $bank->total_due = 0;
        //         $bank->total_receive = collect($exp)->sum('value');
                
        //         if($unit == 'G')
        //         {
        //             $bank->unit_name = 'MBM';
        //         }elseif ($unit == 'C') {
        //             $bank->unit_name = 'CEIL';
        //         }elseif ($unit == 'A') {
        //             $bank->unit_name = 'AQL';
        //         }else{
        //             $bank->unit_name = 'HO';
        //         }
        //         if(isset($input['unit']) && !empty($input['unit']))
        //         {

        //             if(collect($input['unit'])->contains($bank->unit_name)){
        //                 return $bank;
        //             }else{
        //                 return null;
        //             }
        //         }else{
        //             return $bank;
        //         }
        //     }else{
        //         return null;
        //     }

        // })->filter()->all();
        
        // $report_data = collect($import_data)->merge($export_data)->groupBy('bank_name',true);
        
        // $report_data = collect($report_data)->map(function($data){
        //     $report = new stdClass;
            
        //     $report->total_bank_balance = collect($data)->sum('bank_balance');
        //     $report->total_bank_due = collect($data)->sum('total_due');
        //     $report->total_bank_receive = collect($data)->sum('total_receive');
        //     // $unit = new stdClass;
        //     $report->units =  collect(collect($data)->groupBy('unit_name'))->map(function($unit) use ($data){
        //         $files = new stdClass;
        //         $files->unit = collect($unit)->first()->unit_name;
        //         $files->files = collect($unit);
        //         $files->unit_total_balance = collect($unit)->sum('bank_balance');
        //         $files->unit_total_due = collect($unit)->sum('total_due');
        //         $files->unit_total_receive = collect($unit)->sum('total_receive');
        //         return $files;
        //     })->all();
        //     return $report;
        // })->all();
        // $imports = DB::connection('oracle')
        //         ->select(
        //                 DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
        //                 a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
        //                 a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
        //                 a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
        //                 b.name, SUBSTR(a.fno, 1, 1) AS unit
        //                 FROM IMPORT a, comp_lb b, ELC_F_MAIN c
        //                 WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL AND  CCS6 IS NOT NULL  AND ILC_NBR<>'FOC' AND 
        //                 ITEM<>'MCH' AND (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') AND c.f_closedt IS NULL
        //                 GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
        //                 a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
        //                 ORDER BY ILC_NBR, CCS6"));
        
        // if (isset($input['file_no']) && !empty($input['file_no'])) {
        //     $imports = collect($imports)->whereIn('fno',$input['file_no']);
        // }
        // if (isset($input['bank']) && !empty($input['bank'])) {
        //     $imports = collect($imports)->whereIn('bnk',$input['bank']);
        // }
        
        // $exports = DB::connection('oracle')->table('EXPORT as e')
        //         ->select('e.*','b.ageing',DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as receive_date"),
        //         DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'Mon') as rcv_month"),'f.f_closedt',DB::raw("SUBSTR(e.fno, 1, 1) AS unit"))
        //         ->join('ELC_F_MAIN as f','e.fno','=','f.fno')
        //         ->leftjoin('BYER_PAYMENT_PLAN as b','e.byr','=','b.buyer_name')
        //         ->whereNull('f.f_closedt')
        //         ->when(isset($input['file_no']) && !empty($input['file_no']), function($q) use ($input){
        //             $q->whereIn('e.fno',$input['file_no']);
        //         })
        //         ->when(isset($input['bank']) && !empty($input['bank']), function($q) use ($input){
        //             $q->whereIn('e.bnk',$input['bank']);
        //         })
        //         ->get();

        // $imports = collect($imports)->groupBy('fno',true);
        // $exports = collect($exports)->groupBy('fno',true);

        
        // $import_data = collect($imports)->map(function($imp) use ($exports,$input){
            
        //     $bnk = collect($imp)->first()->bnk;
        //     $fno = collect($imp)->first()->fno;
        //     $month = collect($imp)->first()->due_month;
        //     $unit = collect($imp)->first()->unit;
        //     $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $bnk,'fno' => $fno])->sum('amount');
        //     $bank = new stdClass;
        //     $bank->file_no = $fno;
        //     $bank->bank_balance = $bank_balance ? $bank_balance : 0;
        //     $bank->month = $month;
        //     $bank->bank_name = $bnk;
        //     $bank->total_due = collect($imp)->sum('value');
        //     $exports = collect($exports)->toArray();
        //     if(Arr::exists($exports,$fno))
        //     {
        //         $bank->total_receive = collect($exports[$fno])->sum('value');
        //     }else{
        //         $bank->total_receive = 0;
        //     }
        //     if($unit == 'G')
        //     {
        //         $bank->unit_name = 'MBM';
        //     }elseif ($unit == 'C') {
        //         $bank->unit_name = 'CEIL';
        //     }elseif ($unit == 'A') {
        //         $bank->unit_name = 'AQL';
        //     }else{
        //         $bank->unit_name = 'HO';
        //     }
        //     if(isset($input['unit']) && !empty($input['unit']))
        //     {

        //         if(collect($input['unit'])->contains($bank->unit_name)){
        //             return $bank;
        //         }else{
        //             return null;
        //         }
        //     }else{
        //         return $bank;
        //     }
        // })->filter()->all();

        // $export_data = collect($exports)->map(function($exp) use ($imports,$input){
        //     $fno = collect($exp)->first()->fno;
        //     if(!Arr::exists($imports,$fno))
        //     {
        //         $bnk = collect($exp)->first()->bnk;
                
        //         $month = collect($exp)->first()->rcv_month;
        //         $unit = collect($exp)->first()->unit;
        //         $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $bnk,'fno' => $fno])->sum('amount');
        //         $bank = new stdClass;
        //         $bank->file_no = $fno;
        //         $bank->bank_balance = $bank_balance ? $bank_balance : 0;
        //         $bank->month = $month;
        //         $bank->bank_name = $bnk;
        //         $bank->total_due = 0;
        //         $bank->total_receive = collect($exp)->sum('value');
                
        //         if($unit == 'G')
        //         {
        //             $bank->unit_name = 'MBM';
        //         }elseif ($unit == 'C') {
        //             $bank->unit_name = 'CEIL';
        //         }elseif ($unit == 'A') {
        //             $bank->unit_name = 'AQL';
        //         }else{
        //             $bank->unit_name = 'HO';
        //         }
        //         if(isset($input['unit']) && !empty($input['unit']))
        //         {

        //             if(collect($input['unit'])->contains($bank->unit_name)){
        //                 return $bank;
        //             }else{
        //                 return null;
        //             }
        //         }else{
        //             return $bank;
        //         }
        //     }else{
        //         return null;
        //     }

        // })->filter()->all();
        
        // $report_data = collect($import_data)->merge($export_data)->groupBy('bank_name',true);
        
        // $report_data = collect($report_data)->map(function($data){
        //     $report = new stdClass;
            
        //     $report->total_bank_balance = collect($data)->sum('bank_balance');
        //     $report->total_bank_due = collect($data)->sum('total_due');
        //     $report->total_bank_receive = collect($data)->sum('total_receive');
        //     // $unit = new stdClass;
        //     $report->units =  collect(collect($data)->groupBy('unit_name'))->map(function($unit) use ($data){
        //         $files = new stdClass;
        //         $files->unit = collect($unit)->first()->unit_name;
        //         $files->files = collect($unit);
        //         $files->unit_total_balance = collect($unit)->sum('bank_balance');
        //         $files->unit_total_due = collect($unit)->sum('total_due');
        //         $files->unit_total_receive = collect($unit)->sum('total_receive');
        //         return $files;
        //     })->all();
        //     return $report;
        // })->all();
        // dd($report_data,$import_data,$export_data);
        // dd($report_data);
 
        return view('commercial.reports.index', compact('data'));
    }


    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();

        try {
            
            if ($input['report_type'] == 'import_bill_due_monitoring')
            {
                $data = collect($this->import_bills_due_monitoring())->all();
            } elseif ($input['report_type'] == 'import_bill_due_summary') {
                $data = $this->import_bill_due_summary($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'export_bill_receive') {
                $data = $this->export_bill_receive($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            }elseif ($input['report_type'] == 'export_bill_receive_summary') { 
                $data = $this->export_bill_receive_summary($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'bank_advise_monitoring') { 
                $data = $this->bank_advise_monitoring($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'fund_position_summary') { 
                $data = $this->fund_position_summary($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } 

            $getData = $this->getFilterAll($input, $data);
            $urldata = http_build_query($input) . "\n";
            $input['columns']  = collect($input['columns'])->sortBy('sl');
            $result['data']     = $getData;
            $result['input']    = $input;
            $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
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

    protected function getFilterAll($input, $dataRow)
    {
        $collection = collect($dataRow);

        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                if($input['report_type'] == 'import_bill_due_monitoring'){
                    // dd($input['from_date'],$input['to_date']);
                    $collection = collect($collection)->whereBetween('acpdt',[$input['from_date'],$input['to_date']]);
                }
                
            }
        }
        if (isset($input['file_no']) && !empty($input['file_no'])){
            if($input['report_type'] == 'import_bill_due_monitoring'){
                $collection = collect($collection)->whereIn('fno',$input['file_no']);
            }
        }
        if (isset($input['bank']) && !empty($input['bank'])){
            if($input['report_type'] == 'import_bill_due_monitoring'){
                $collection = collect($collection)->whereIn('bnk',$input['bank']);
            }
        }
        if (isset($input['supplier']) && !empty($input['supplier'])){
            if($input['report_type'] == 'import_bill_due_monitoring'){
                $collection = collect($collection)->whereIn('supplier',$input['supplier']);
            }
        }

        return $collection;
    }

    public function import_bills_due_monitoring()
    {
        $data = DB::connection('oracle')
        ->select(
                DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
                a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
                a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
                a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
                b.name, SUBSTR(a.fno, 1, 1) AS unit
                FROM IMPORT a, comp_lb b, ELC_F_MAIN c
                WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL AND  CCS6 IS NOT NULL  AND ILC_NBR<>'FOC' AND 
                ITEM<>'MCH' AND (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') AND c.f_closedt IS NULL
                GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
                a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
                ORDER BY ILC_NBR, CCS6"));
        
        // DB::connection('oracle')
        //         ->select(
        //                 DB::raw("SELECT DISTINCT  FNO, BYR, ILC_NBR, 
        //                         a.SUPPLIER, ITEM, SUM(FAB_QTY) FAB_QTY, SUM(PKG)PKG, CCS6, 
        //                         ACPDT,DUEDT,A.COD, NEGO_DT, DISCRP_INI_P, 
        //                         DISCRP_INI_D,DISCRP_ACP_D, SUM(VALUE) VALUE, S_MODE, TDD, PMTDT, TDNO1, b.name
        //                         FROM IMPORT a, comp_lb b
        //                         WHERE a.supplier=b.cod(+)  and PMTDT IS NULL AND  CCS6 IS NOT NULL  AND ILC_NBR<>'FOC' AND ITEM<>'MCH' AND (FNO>'GA905' OR FNO LIKE 'FA%' OR FNO LIKE 'AA%' OR FNO LIKE 'CA%')
        //                         GROUP BY FNO, BYR, ILC_NBR, SUPPLIER, ITEM, CCS6, ACPDT, DUEDT,A.COD,NEGO_DT,DISCRP_INI_P, DISCRP_INI_D, DISCRP_ACP_D,  S_MODE, TDD, PMTDT, TDNO1, b.name
        //                         ORDER BY ILC_NBR, CCS6"));
                // dd($DueData);
        $data = collect($data)->map(function($q){
            $q->file_no = $q->fno ?? '';
            $q->bank = $q->bnk ?? '';
            $q->import_l_c_number = $q->ilc_nbr ?? '';
            $q->mod = $q->s_mode ?? '';
            $q->fab_qty = $q->fab_qty ?? '';
            $q->inv_no = $q->inv_no ?? '';
            $q->pkg = $q->pkg ?? '';
            $q->up = $q->up ?? '';
            $q->acpt_date = $q->acpdt ? date('d-m-Y',strtotime($q->acpdt)) : '';
            $q->due_date = $q->duedt ? date('d-m-Y',strtotime($q->duedt)) : '';
            $q->ship_date = $q->tdd ? date('d-m-Y',strtotime($q->tdd)) : '';
            $q->f_acv_dt = $q->ccs6 ? date('d-m-Y',strtotime($q->ccs6)) : '';
            return $q;
        });
        return $data;
    }

    public function import_bill_due_summary($input)
    {
        $imports = DB::connection('oracle')
        ->select(
                DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
                a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
                a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
                a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
                b.name, SUBSTR(a.fno, 1, 1) AS unit
                FROM IMPORT a, comp_lb b, ELC_F_MAIN c
                WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL AND  CCS6 IS NOT NULL  AND ILC_NBR<>'FOC' AND 
                ITEM<>'MCH' AND (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') AND c.f_closedt IS NULL
                GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
                a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
                ORDER BY ILC_NBR, CCS6"));
        
        // DB::connection('oracle')
        // ->select(
        //         DB::raw("SELECT DISTINCT  FNO, BYR, ILC_NBR, 
        //                 a.SUPPLIER, ITEM, SUM(FAB_QTY) FAB_QTY, SUM(PKG)PKG, CCS6, 
        //                 ACPDT,DUEDT,A.COD, NEGO_DT, DISCRP_INI_P, 
        //                 DISCRP_INI_D,DISCRP_ACP_D, SUM(VALUE) VALUE, S_MODE, TDD, PMTDT, TDNO1, b.name
        //                 FROM IMPORT a, comp_lb b
        //                 WHERE a.supplier=b.cod(+)  and PMTDT IS NULL AND  CCS6 IS NOT NULL AND ACPDT IS NOT NULL AND DUEDT IS NOT NULL AND ILC_NBR<>'FOC' AND ITEM<>'MCH' AND (FNO>'GA905' OR FNO LIKE 'FA%' OR FNO LIKE 'AA%' OR FNO LIKE 'CA%')
        //                 GROUP BY FNO, BYR, ILC_NBR, SUPPLIER, ITEM, CCS6, ACPDT, DUEDT,A.COD,NEGO_DT,DISCRP_INI_P, DISCRP_INI_D, DISCRP_ACP_D,  S_MODE, TDD, PMTDT, TDNO1, b.name
        //                 ORDER BY ILC_NBR, CCS6"));
        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                $imports = collect($imports)->whereBetween('acpdt',[$input['from_date'],$input['to_date']]);
            }
        }
        if (isset($input['from_due_date']) && isset($input['to_due_date'])) {
            if(!empty($input['from_due_date']) && !empty($input['to_due_date']))
            {
                $imports = collect($imports)->whereBetween('duedt',[$input['from_due_date'],$input['to_due_date']]);
            }
        }
        if (isset($input['file_no']) && !empty($input['file_no'])){
            $imports = collect($imports)->whereIn('fno',$input['file_no']);
        }
        if (isset($input['bank']) && !empty($input['bank'])) {
            $imports = collect($imports)->whereIn('bnk',$input['bank']);
        }
        if (isset($input['lc_no']) && !empty($input['lc_no'])){
            $imports = collect($imports)->where('ilc_nbr',$input['lc_no']);
        }
        if (isset($input['supplier']) && !empty($input['supplier'])){
            $imports = collect($imports)->whereIn('supplier',$input['supplier']);
        }

        $imports = collect($imports)->groupBy('fno',true);
        $imports = $imports->map(function ($imports) {
            $sales_contracts = DB::connection('oracle')->table("ELC_numdt")->where('fno',collect($imports)->first()->fno)->get();
            return [
                'fno' => collect($imports)->first()->fno,
                'sales_contracts' => $sales_contracts ? implode(', ',collect($sales_contracts)->pluck('elcno')->all()) : '',
                'items' => array_values(collect($imports)->all()),
                'total_value' => $imports->sum('value'),
            ];
        });
        // dd($imports);
        return $imports;
    }


    public function bank_advise_monitoring($input)
    {
        //AND (ACPDT IS NOT NULL OR DUEDT IS NOT NULL)
        $imports = DB::connection('oracle')
        ->select(
                DB::raw("SELECT DISTINCT  FNO, BYR, ILC_NBR, 
                        a.SUPPLIER, ITEM, SUM(FAB_QTY) FAB_QTY, SUM(PKG)PKG, CCS6, NNDDT,
                        ACPDT,DUEDT,A.COD, NEGO_DT, DISCRP_INI_P, 
                        DISCRP_INI_D,DISCRP_ACP_D, SUM(VALUE) VALUE, S_MODE, TDD, PMTDT, TDNO1, b.name
                        FROM IMPORT a, comp_lb b
                        WHERE a.supplier=b.cod(+)  and PMTDT IS NULL AND  CCS6 IS NOT NULL AND NNDDT IS NOT NULL AND ILC_NBR<>'FOC' AND ITEM<>'MCH' AND (FNO>'GA905' OR FNO LIKE 'FA%' OR FNO LIKE 'AA%' OR FNO LIKE 'CA%')
                        GROUP BY FNO, BYR, ILC_NBR, SUPPLIER, ITEM, CCS6, NNDDT,ACPDT, DUEDT,A.COD,NEGO_DT,DISCRP_INI_P, DISCRP_INI_D, DISCRP_ACP_D,  S_MODE, TDD, PMTDT, TDNO1, b.name
                        ORDER BY ILC_NBR, CCS6"));

        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                $imports = collect($imports)->whereBetween('nnddt',[$input['from_date'],date('Y-m-d',strtotime('+1 day',strtotime($input['to_date'])))]);
            }
        }

        if (isset($input['file_no']) && !empty($input['file_no'])){
            $imports = collect($imports)->whereIn('fno',$input['file_no']);
        }
        if (isset($input['lc_no']) && !empty($input['lc_no'])){
            $imports = collect($imports)->where('ilc_nbr',$input['lc_no']);
        }
        if (isset($input['supplier']) && !empty($input['supplier'])){
            $imports = collect($imports)->whereIn('supplier',$input['supplier']);
        }

        $imports = collect($imports)->groupBy('fno',true);
        // dd($imports);
        $imports = $imports->map(function ($imports) {
            $sales_contracts = DB::connection('oracle')->table("ELC_numdt")->where('fno',collect($imports)->first()->fno)->get();
           

            $import = new stdClass;
            $import->fno = collect($imports)->first()->fno;
            // $import->sales_contracts = $sales_contracts ? implode(', ',collect($sales_contracts)->pluck('elcno')->all()) : '';
            $import->total_value = $imports->sum('value');
            $items = array_values(collect($imports)->map(function($item){

                // $start_date = date('Y-m-d',strtotime($item->nnddt));
                $start_date = date('Y-m-d',strtotime('+3 days',strtotime($item->nnddt)));
                $end_date = date('Y-m-d',strtotime('+20 days',strtotime($start_date)));
                if(!$start_date >= $item->acpdt  && !$item->acpdt <= $end_date)
                {
                    return $item;
                }elseif(!$start_date >= $item->duedt  && !$item->duedt <= $end_date){
                    return $item;
                }
                return null;
            })->filter()->all());
            if(collect($items)->count() > 0)
            {
                $import->items =  $items;
                $imports = $import;
                return $imports;
                // return [
                //     'fno' => collect($imports)->first()->fno,
                //     'sales_contracts' => $sales_contracts ? implode(', ',collect($sales_contracts)->pluck('elcno')->all()) : '',
                //     'items' => array_values(collect($imports)->all()),
                //     'total_value' => $imports->sum('value'),
                // ];
            }
            return null; 
           
        })->filter();
        // dd($imports);
        return $imports;
    }
    

    public function export_bill_receive($input)
    {
        // dd($input);
        $data = DB::connection('oracle')->table('EXPORT as e')
        ->join('ELC_F_MAIN as f','e.fno','=','f.fno')
        ->whereNull('f.f_closedt');
        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                $data->whereBetween('e.ship_bill_dt',[$input['from_date'],$input['to_date']]);
            }
        }
        if (isset($input['file_no']) && !empty($input['file_no'])) {
            $data->whereIn('e.fno',$input['file_no']);
        }
        if (isset($input['bank']) && !empty($input['bank'])) {
            $data->whereIn('e.bnk',$input['bank']);
        }
        $data = collect($data->get())->map(function($q){
            $q->file_no = $q->fno ?? ''  ;
            $q->inv_no = $q->invno ?? ''  ;
            $q->inv_dt = $q->invdt ?  date('Y-m-d',strtotime($q->invdt)) : ''  ;
            $q->exp_no = $q->expno ?? ''  ;
            $q->exp_dt = $q->expdt ?  date('Y-m-d',strtotime($q->expdt)) : ''  ;
            $q->buyer = $q->byr ?? ''  ;
            $q->bank = $q->bnk ?? ''  ;
            $q->elc_no = $q->elcno ?? ''  ;
            $q->qy = $q->qy ?? ''  ;
            $q->q_cat = $q->qcat ?? ''  ;
            $q->item = $q->item ?? ''  ;
            $q->gdes = $q->gdes ?? ''  ;
            $q->fb_des = $q->fbdes ?? ''  ;
            $q->pkg = $q->pkg ?? ''  ;
            $q->weight = $q->weight ?? ''  ;
            $q->cbm = $q->cbm ?? ''  ;
            $q->mode = $q->smode ?? ''  ;
            $q->value = $q->value ?? ''  ;
            $q->dest = $q->dest ?? ''  ;
            $q->qty = $q->qty ?? ''  ;
            $q->ex_fty = $q->ex_fty ?  date('Y-m-d',strtotime($q->ex_fty)) : ''  ;
            $q->stfg = $q->stfg ?  date('Y-m-d',strtotime($q->stfg)) : ''  ;
            $q->vsl1 = $q->vsl1 ?? ''  ;
            $q->eta_bd = $q->eta_bd ?? ''  ;
            $q->etd_bd = $q->etd_bd ?? ''  ;
            $q->sco1 = $q->sco1 ?? ''  ;
            $q->tdn1 = $q->tdn1 ?? ''  ;
            $q->td1dt = $q->td1dt ?  date('Y-m-d',strtotime($q->td1dt)) : ''  ;
            $q->sco2 = $q->sco2 ?? ''  ;
            $q->tdn2 = $q->tdn2 ?? ''  ;
            $q->td2_dt = $q->td2dt ?? ''  ;
            $q->hub = $q->hub ?? ''  ;
            $q->vsl2 = $q->vsl2 ?? ''  ;
            $q->etd_hub = $q->etd_hub ?  date('Y-m-d',strtotime($q->etd_hub)) : ''  ;
            $q->eta_dest = $q->eta_dest ?  date('Y-m-d',strtotime($q->eta_dest)) : ''  ;
            $q->doc2consol = $q->doc2consol ?  date('Y-m-d',strtotime($q->doc2consol)) : ''  ;
            $q->tdrdt = $q->tdrdt ?? ''  ;
            $q->icrd = $q->icrd ?? ''  ;
            $q->ds_la = $q->ds_la ?? ''  ;
            $q->la_rd = $q->la_rd ?? ''  ;
            $q->vrd = $q->vrd ?? ''  ;
            $q->visa_no = $q->visano ?? ''  ;
            $q->bsd = $q->bsd ?  date('Y-m-d',strtotime($q->bsd)) : ''  ;
            $q->input_dt = $q->inputdt ?  date('Y-m-d',strtotime($q->inputdt)) : ''  ;
            $q->user_id = $q->userid ?? ''  ;
            $q->cus_noting = $q->cus_noting ?  date('Y-m-d',strtotime($q->cus_noting)) : ''  ;
            $q->vsl_berth = $q->vsl_berth ?  date('Y-m-d',strtotime($q->vsl_berth)) : ''  ;
            $q->vsl_sail = $q->vsl_sail ?  date('Y-m-d',strtotime($q->vsl_sail)) : ''  ;
            $q->shp_dt = $q->shp_dt ?  date('Y-m-d',strtotime($q->shp_dt)) : ''  ;
            $q->shpline = $q->shpline ?? ''  ;
            $q->ship_bill_no = $q->ship_bill_no ?? ''  ;
            $q->ship_bill_dt = $q->ship_bill_dt ?  date('Y-m-d',strtotime($q->ship_bill_dt)) : ''  ;
            $q->pb_pg_no = $q->pb_pg_no ?? ''  ;
            $q->pb_vl_no = $q->pb_vl_no ?? ''  ;
            $q->doc_sub_2_byr = $q->doc_sub_2_byr ?  date('Y-m-d',strtotime($q->doc_sub_2_byr)) : ''  ;
            $q->ex_dt = $q->ex_dt ?? ''  ;
            $q->cnf_bill_rcv_dt = $q->cnf_bill_rcv_dt ?? ''  ;
            $q->billno = $q->billno ?? ''  ;
            $q->neg_col_dt = $q->negcoldt ?  date('Y-m-d',strtotime($q->negcoldt)) : ''  ;
            $q->dhl_no_bnk = $q->dhlno_bnk ?? ''  ;
            $q->dhl_dt_bnk = $q->dhldt_bnk ?  date('Y-m-d',strtotime($q->dhldt_bnk)) : ''  ;
            $q->discrp_dt = $q->discrpdt ?  date('Y-m-d',strtotime($q->discrpdt)) : ''  ;
            $q->rdt = $q->rdt ?  date('Y-m-d',strtotime($q->rdt)) : ''  ;
            $q->ram = $q->ram ??  '';
            $q->exrate = $q->exrate ?? ''  ;
            $q->fc_amt = $q->fcamt ?? ''  ;
            $q->st_dt = $q->st_dt ?  date('Y-m-d',strtotime($q->st_dt)) : ''  ;
            $q->epz = $q->epz ?? ''  ;
            $q->remrks = $q->remrks ?? ''  ;
            return $q;
        });
        return $data;
    }


    public function export_bill_receive_summary($input)
    {
        $exports = DB::connection('oracle')->table('EXPORT as e')
        ->join('ELC_F_MAIN as f','e.fno','=','f.fno')
        ->leftjoin('BYER_PAYMENT_PLAN as b','e.byr','=','b.buyer_name')
        ->select('e.*','b.ageing',DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as expected_estimate_date"),
        DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'Mon') as rcv_month"),'f.f_closedt',DB::raw("SUBSTR(e.fno, 1, 1) AS unit"))
        ->whereNull('f.f_closedt');
        // ->where('value','>',0)
        // ->whereNoTNull('vsl_sail');
        if (isset($input['from_date']) && isset($input['to_date'])) {
            if(!empty($input['from_date']) && !empty($input['to_date']))
            {
                $exports->whereRaw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') BETWEEN ? AND ?",[$input['from_date'],$input['to_date']]);
            }
        }

        
        
        if (isset($input['file_no']) && !empty($input['file_no'])) {
            $exports->whereIn('e.fno',$input['file_no']);
        }
        if (isset($input['bank']) && !empty($input['bank'])) {
            $exports->whereIn('e.bnk',$input['bank']);
        }
        // if (isset($input['inv_no']) && !empty($input['inv_no'])) {
        //     $exports->where('invno',$input['inv_no']);
        // }

        $exports = $exports->get();
        // dd($exports);
        $exports = collect($exports)->groupBy('fno',true);
        $exports = $exports->map(function ($exports) {
            return [
                'fno' => collect($exports)->first()->fno,
                'buyer' => collect($exports)->first()->byr,
                'bank' => collect($exports)->first()->bnk,
                'items' => array_values(collect($exports)->all()), 
                'total_value' => $exports->sum('value'),
            ];
        });
        // dd($exports['AA378']);
        return $exports;
    }

    // public function fund_position_summary($input)
    // {
        
    //     $imports = DB::connection('oracle')
    //             ->select(
    //                     DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
    //                     a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
    //                     a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
    //                     a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
    //                     b.name, SUBSTR(a.fno, 1, 1) AS unit
    //                     FROM IMPORT a, comp_lb b, ELC_F_MAIN c
    //                     WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND PMTDT IS NULL AND  CCS6 IS NOT NULL  AND ILC_NBR<>'FOC' AND 
    //                     ITEM<>'MCH' AND (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') AND c.f_closedt IS NULL
    //                     GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
    //                     a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
    //                     ORDER BY ILC_NBR, CCS6"));
        
    //     if (isset($input['file_no']) && !empty($input['file_no'])) {
    //         $imports = collect($imports)->whereIn('fno',$input['file_no']);
    //     }
    //     if (isset($input['bank']) && !empty($input['bank'])) {
    //         $imports = collect($imports)->whereIn('bnk',$input['bank']);
    //     }
        
    //     $exports = DB::connection('oracle')->table('EXPORT as e')
    //             ->select('e.*','b.ageing',DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as receive_date"),
    //             DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'Mon') as rcv_month"),'f.f_closedt',DB::raw("SUBSTR(e.fno, 1, 1) AS unit"))
    //             ->join('ELC_F_MAIN as f','e.fno','=','f.fno')
    //             ->leftjoin('BYER_PAYMENT_PLAN as b','e.byr','=','b.buyer_name')
    //             ->whereNull('f.f_closedt')
    //             ->when(isset($input['file_no']) && !empty($input['file_no']), function($q) use ($input){
    //                 $q->whereIn('e.fno',$input['file_no']);
    //             })
    //             ->when(isset($input['bank']) && !empty($input['bank']), function($q) use ($input){
    //                 $q->whereIn('e.bnk',$input['bank']);
    //             })
    //             ->get();

    //     $imports = collect($imports)->groupBy('fno',true);
    //     $exports = collect($exports)->groupBy('fno',true);

        
    //     $import_data = collect($imports)->map(function($imp) use ($exports,$input){
            
    //         $bnk = collect($imp)->first()->bnk;
    //         $fno = collect($imp)->first()->fno;
    //         $month = collect($imp)->first()->due_month;
    //         $unit = collect($imp)->first()->unit;
    //         $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $bnk,'fno' => $fno])->sum('amount');
    //         $bank = new stdClass;
    //         $bank->file_no = $fno;
    //         $bank->bank_balance = $bank_balance ? $bank_balance : 0;
    //         $bank->month = $month;
    //         $bank->bank_name = $bnk;
    //         $bank->total_due = collect($imp)->sum('value');
    //         $exports = collect($exports)->toArray();
    //         if(Arr::exists($exports,$fno))
    //         {
    //             $bank->total_receive = collect($exports[$fno])->sum('value');
    //         }else{
    //             $bank->total_receive = 0;
    //         }
    //         if($unit == 'G')
    //         {
    //             $bank->unit_name = 'MBM';
    //         }elseif ($unit == 'C') {
    //             $bank->unit_name = 'CEIL';
    //         }elseif ($unit == 'A') {
    //             $bank->unit_name = 'AQL';
    //         }else{
    //             $bank->unit_name = 'HO';
    //         }
    //         if(isset($input['unit']) && !empty($input['unit']))
    //         {

    //             if(collect($input['unit'])->contains($bank->unit_name)){
    //                 return $bank;
    //             }else{
    //                 return null;
    //             }
    //         }else{
    //             return $bank;
    //         }
    //     })->filter()->all();

    //     $export_data = collect($exports)->map(function($exp) use ($imports,$input){
    //         $fno = collect($exp)->first()->fno;
    //         if(!Arr::exists($imports,$fno))
    //         {
    //             $bnk = collect($exp)->first()->bnk;
                
    //             $month = collect($exp)->first()->rcv_month;
    //             $unit = collect($exp)->first()->unit;
    //             $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $bnk,'fno' => $fno])->sum('amount');
    //             $bank = new stdClass;
    //             $bank->file_no = $fno;
    //             $bank->bank_balance = $bank_balance ? $bank_balance : 0;
    //             $bank->month = $month;
    //             $bank->bank_name = $bnk;
    //             $bank->total_due = 0;
    //             $bank->total_receive = collect($exp)->sum('value');
                
    //             if($unit == 'G')
    //             {
    //                 $bank->unit_name = 'MBM';
    //             }elseif ($unit == 'C') {
    //                 $bank->unit_name = 'CEIL';
    //             }elseif ($unit == 'A') {
    //                 $bank->unit_name = 'AQL';
    //             }else{
    //                 $bank->unit_name = 'HO';
    //             }
    //             if(isset($input['unit']) && !empty($input['unit']))
    //             {

    //                 if(collect($input['unit'])->contains($bank->unit_name)){
    //                     return $bank;
    //                 }else{
    //                     return null;
    //                 }
    //             }else{
    //                 return $bank;
    //             }
    //         }else{
    //             return null;
    //         }

    //     })->filter()->all();
        
    //     $report_data = collect($import_data)->merge($export_data)->groupBy('bank_name',true);
        
    //     $report_data = collect($report_data)->map(function($data){
    //         $report = new stdClass;
            
    //         $report->total_bank_balance = collect($data)->sum('bank_balance');
    //         $report->total_bank_due = collect($data)->sum('total_due');
    //         $report->total_bank_receive = collect($data)->sum('total_receive');
    //         // $unit = new stdClass;
    //         $report->units =  collect(collect($data)->groupBy('unit_name'))->map(function($unit) use ($data){
    //             $files = new stdClass;
    //             $files->unit = collect($unit)->first()->unit_name;
    //             $files->files = collect($unit);
    //             $files->unit_total_balance = collect($unit)->sum('bank_balance');
    //             $files->unit_total_due = collect($unit)->sum('total_due');
    //             $files->unit_total_receive = collect($unit)->sum('total_receive');
    //             return $files;
    //         })->all();
    //         return $report;
    //     })->all();
    //     return $report_data;
    // }

    public function fund_position_summary($input)
    {
        $elc_files = collect(DB::connection('oracle')->table('ELC')->whereNull('closedt')->select('fno','bbbnk as bank',DB::raw("SUBSTR(fno, 1, 1) AS unit"))->distinct()->orderBy('fno','asc')->get())->unique();
        $elcFiles = [];
        foreach ($elc_files as $file) {

            if($file->unit == 'G')
            {
                $file->unit_name = 'MBM';
            }elseif ($file->unit == 'C') {
                $file->unit_name = 'CEIL';
            }elseif ($file->unit == 'A') {
                $file->unit_name = 'AQL';
            }else{
                $file->unit_name = 'HO';
            }
            
            if (isset($input['from_date']) && isset($input['to_date'])) {
                if(!empty($input['from_date']) && !empty($input['to_date']))
                {
                    $btb_amount = DB::connection('oracle')->table('BTB_CHILD')->where('fno',$file->fno)->sum('amount');
                    $from_date = $input['from_date'];
                    $to_date = $input['to_date'];
                    $import = collect(
                        DB::connection('oracle')
                        ->select(
                            DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
                            a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
                            a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
                            a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1,
                            b.name, SUBSTR(a.fno, 1, 1) AS unit
                            FROM IMPORT a, comp_lb b, ELC_F_MAIN c, BTB_CHILD d
                            WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND
                            a.PMTDT IS NULL AND 
                            a.CCS6 IS NOT NULL  AND 
                            a.ILC_NBR<>'FOC' AND 
                            a.ITEM<>'MCH' AND 
                            (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') 
                            AND c.f_closedt IS NULL
                            AND a.FNO = '$file->fno' AND a.DUEDT BETWEEN '$from_date' AND '$to_date'
                            GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
                            a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
                            ORDER BY ILC_NBR, CCS6"))
                    )->sum('value');
                    $export_receive =  DB::connection('oracle')->table('EXPORT as e')
                    ->leftjoin('BYER_PAYMENT_PLAN as b','e.byr','=','b.buyer_name')
                    ->where('e.fno',$file->fno)
                    ->whereRaw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') BETWEEN ? AND ?",[$input['from_date'],$input['to_date']])
                    ->select('e.*',DB::raw("to_char(e.vsl_sail + NUMTODSINTERVAL(b.ageing,'DAY'),'yyyy-mm-dd') as receive_date"))
                    // ->get()
                    ->sum('e.value');

                }
            }else{
                $btb_amount = DB::connection('oracle')->table('BTB_CHILD')->where('fno',$file->fno)->sum('amount');
                $import_amount = collect(
                    DB::connection('oracle')
                    ->select(
                        DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
                        a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
                        a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
                        a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
                        b.name, SUBSTR(a.fno, 1, 1) AS unit
                        FROM IMPORT a, comp_lb b, ELC_F_MAIN c
                        WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND 
                        a.PMTDT IS NULL AND 
                        a.CCS6 IS NOT NULL  AND 
                        a.ILC_NBR<>'FOC' AND 
                        a.ITEM<>'MCH' AND 
                        (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') 
                        AND c.f_closedt IS NULL
                        AND a.FNO = '$file->fno'
                        GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
                        a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
                        ORDER BY ILC_NBR, CCS6"))
                )->sum('value');
                $export_receive = DB::connection('oracle')->table('EXPORT')->where('fno',$file->fno)->sum('value');
            }  

            $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $file->bank,'fno' => $file->fno])->sum('amount');
            $file->btb_amount = $btb_amount ?? 0;
            $file->import_amount = $import_amount ?? 0;
            $due_amount = str_replace('-','',($btb_amount ?? 0) - ($import_amount ?? 0));
            $file->due_amount = $due_amount > 0 ? round($due_amount/1000) : 0;
            $file->export_receive =($export_receive > 0) ? round($export_receive/1000) : 0;
            $file->bank_balance = $bank_balance > 0 ? round($bank_balance/1000) : 0;

            if(isset($input['file_no']) && isset($input['bank']) && isset($input['unit'])){ // 1 1 1
                if(collect($input['file_no'])->contains($file->fno) && collect($input['bank'])->contains($file->bank) && collect($input['unit'])->contains($file->unit_name))
                {
                    $elcFiles[] = $file;
                }
            }elseif (isset($input['file_no']) && isset($input['bank']) && !isset($input['unit'])) { //110
                if(collect($input['file_no'])->contains($file->fno) && collect($input['bank'])->contains($file->bank))
                {
                    $elcFiles[] = $file;
                }
            }elseif (isset($input['file_no']) && !isset($input['bank']) && isset($input['unit'])) {//101
                if(collect($input['file_no'])->contains($file->fno) && collect($input['unit'])->contains($file->unit_name))
                {
                    $elcFiles[] = $file;
                }
            }elseif (isset($input['file_no']) && !isset($input['bank']) && !isset($input['unit'])) {//100
                if(collect($input['file_no'])->contains($file->fno))
                {
                    $elcFiles[] = $file;
                }
            }elseif (!isset($input['file_no']) && isset($input['bank']) && isset($input['unit'])) {//011
                if(collect($input['bank'])->contains($file->bank) && collect($input['unit'])->contains($file->unit_name))
                {
                    $elcFiles[] = $file;
                }
            }elseif (!isset($input['file_no']) && isset($input['bank']) && !isset($input['unit'])) {//010
                if(collect($input['bank'])->contains($file->bank))
                {
                    $elcFiles[] = $file;
                }
            }elseif (!isset($input['file_no']) && !isset($input['bank']) && isset($input['unit'])) {//001
                if(collect($input['unit'])->contains($file->unit_name))
                {
                    $elcFiles[] = $file;
                }
            }else{
                $elcFiles[] = $file;
            }
            
        }
        $report_data = collect($elcFiles)->groupBy('bank',true)->map(function($q,$key) use ($input){
            
            $bank = new stdClass;
            $bank->name = $key;
            $bank->units = collect($q)->groupBy('unit_name')->map(function($u) use ($input){
                $unit = new stdClass;
                $unit->unit_name = collect($u)->first()->unit_name;
                $unit->files = collect($u)->all();
                $unit->unit_total_due = collect($u)->sum('due_amount');
                $unit->unit_total_receive = collect($u)->sum('export_receive');
                $unit->unit_total_balance = collect($u)->sum('bank_balance');
                return $unit;
                
            })->filter()->all();
            $bank->bank_total_due = collect($q)->sum('due_amount');
            $bank->bank_total_receive = collect($q)->sum('export_receive');
            $bank->bank_total_balance = collect($q)->sum('bank_balance');
            return $bank;
            
            

        })->filter()->all();
        // dd($report_data);

        return $report_data;


    }

    // public function fund_position_details_pdf(){
    //     $users = \App\User::permission('Fund Position Details Report')->get();
    //     dd($users);
    //     $elc_files = collect(DB::connection('oracle')->table('ELC')->whereNull('closedt')->select('fno','bbbnk as bank',DB::raw("SUBSTR(fno, 1, 1) AS unit"))->distinct()->orderBy('fno','asc')->get())->unique();
    //     $elcFiles = [];
    //     if(!$elc_files->isEmpty()){
    //         foreach ($elc_files as $file) {

    //             if($file->unit == 'G')
    //             {
    //                 $file->unit_name = 'MBM';
    //             }elseif ($file->unit == 'C') {
    //                 $file->unit_name = 'CEIL';
    //             }elseif ($file->unit == 'A') {
    //                 $file->unit_name = 'AQL';
    //             }else{
    //                 $file->unit_name = 'HO';
    //             }
    //             $btb_amount = DB::connection('oracle')->table('BTB_CHILD')->where('fno',$file->fno)->sum('amount');
    //             $import_amount = collect(
    //                 DB::connection('oracle')
    //                 ->select(
    //                     DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
    //                     a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
    //                     a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
    //                     a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
    //                     b.name, SUBSTR(a.fno, 1, 1) AS unit
    //                     FROM IMPORT a, comp_lb b, ELC_F_MAIN c
    //                     WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND 
    //                     a.PMTDT IS NULL AND 
    //                     a.CCS6 IS NOT NULL  AND 
    //                     a.ILC_NBR<>'FOC' AND 
    //                     a.ITEM<>'MCH' AND 
    //                     (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') 
    //                     AND c.f_closedt IS NULL
    //                     AND a.FNO = '$file->fno'
    //                     GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
    //                     a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
    //                     ORDER BY ILC_NBR, CCS6"))
    //             )->sum('value');
    //             $export_receive =  collect(DB::connection('oracle')->table('EXPORT')
    //                 ->where('fno',$file->fno)
    //                 ->get())->sum('value');
    //             $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $file->bank,'fno' => $file->fno])->sum('amount');
    //             $file->btb_amount = $btb_amount ?? 0;
    //             $file->import_amount = $import_amount ?? 0;
    //             $file->due_amount = ($btb_amount ?? 0) - ($import_amount ?? 0);
    //             $file->export_receive = $export_receive ?? 0;
    //             $file->bank_balance = $bank_balance ?? 0;
    //             $elcFiles[] = $file;
    //         }
    //         $report_data = collect($elcFiles)->groupBy('bank',true)->map(function($q,$key){
                
    //             $bank = new stdClass;
    //             $bank->name = $key;
    //             $bank->units = collect($q)->groupBy('unit_name')->map(function($u){
    //                 $unit = new stdClass;
    //                 $unit->unit_name = collect($u)->first()->unit_name;
    //                 $unit->files = collect($u)->all();
    //                 $unit->unit_total_due = collect($u)->sum('due_amount');
    //                 $unit->unit_total_receive = collect($u)->sum('export_receive');
    //                 $unit->unit_total_balance = collect($u)->sum('bank_balance');
    //                 return $unit;
                    
    //             })->filter()->all();
    //             $bank->bank_total_due = collect($q)->sum('due_amount');
    //             $bank->bank_total_receive = collect($q)->sum('export_receive');
    //             $bank->bank_total_balance = collect($q)->sum('bank_balance');
    //             return $bank;
    //         })->filter()->all();
    //         return PDF::loadView('commercial.reports.fund-position-details-pdf', compact('report_data'))->download('invoice.pdf');
    //     }
    // }


}
