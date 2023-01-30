<?php

use Illuminate\Database\Seeder;
use App\Models\Commercial\ImportBillCategory;
use App\Models\Commercial\ImportBillCategoryType;

class ImportBillCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'cat_name' => 'NOTING & DOCUMENTATION EXPENSES',
                'type'=>'0',
                'type_list' => [
                    ['type_name'=>'B/E TYPING CHARGE'],
                    ['type_name'=>'IGM AMEDMENT WHEN REQUIRED'],
                    ['type_name'=>'NOTING + VAT MISCELLANEOUS + COURT FREE'],
                    ['type_name'=>'RED FOLDER , SAMPLE, FOC , LETTER TYPE'],
                ]
            ],
            [
                'cat_name' => 'ASSESSMENT EXPENSES',
                'type'=>'0',
                'type_list' => [
                    ['type_name'=>'APPRAISER & P/A'],
                    ['type_name'=>'CLERK + PEON'],
                    ['type_name'=>'BOND (CLERK + PEON + SUP)'],
                    ['type_name'=>'RED CUTTING D/C'],
                    ['type_name'=>'D/C PEON'],
                    ['type_name'=>'OTHER EXPENSES IN ANY'],
                    ['type_name'=>'PART FCL PERMISSION'],
                ]
            ],
            [
                'cat_name' => 'EXAMINATION EXPENSES',
                'type'=>'0',
                'type_list' => [
                    ['type_name'=>'FCL/LCL CERTIFY FOR SHED/YARD'],
                    ['type_name'=>'WRONG MARK/NIL MARK IF REQUIRED'],
                    ['type_name'=>'CONTAINER INDENT APPRISE COME DELIVERY ( FCL )'],
                    ['type_name'=>'APPRAISER & P/A'],
                    ['type_name'=>'APPRAISING CLERK + PERSON'],
                    ['type_name'=>'CARPENTER + SI & SECURITY (FCL)'],
                    ['type_name'=>'OUT PASS CLERK'],
                    ['type_name'=>'DC/ AC JETTY'],
                ]
            ],
            [
                'cat_name' => 'DELIVERY EXPENSES',
                'type'=>'0',
                'type_list' => [
                    ['type_name'=>'PAPER CERTIFY AT GATE (CUSTOM)'],
                    ['type_name'=>'VERIFY (COMPARING DIES WITH IGM )'],
                    ['type_name'=>'R/D + W/F + COMPUTER ENTRY MISC'],
                    ['type_name'=>'CONTAINER KEEP DOWN FOR (FCL)'],
                    ['type_name'=>'DELIVERY ( REGISTER ENTRY + LOADING + CHECKER + PEON + ATI + KEYKMEN + 460 S/I + GATE SURGEON + SUP)'],
                    ['type_name'=>'COVER VAN PERMISSION'],
                    ['type_name'=>'OVERLOAD MISC ( DRIVER & MALIK SAMITY ) LABOUR'],
                ]
            ],
            [
                'cat_name' => 'LOCAL TRUCK & LABOR EXPENSES',
                'type'=>'0',
                'type_list' => [
                    ['type_name'=>'LOCAL TRUCK'],
                    ['type_name'=>'LOCAL LABOR'],
                    ['type_name'=>'OTHER EXPENSES IN ANY'],
                ]
            ],
            [
                'cat_name' => 'CHARGES WITH RECEIPTS',
                'type'=>'1',
                'type_list' => [
                    ['type_name'=>'ASSOCIATION FEE'],
                    ['type_name'=>'VAT & B/L VERIFY'],
                    ['type_name'=>'LABOUR CHARGES'],
                    ['type_name'=>'PORT CHARGES'],
                    ['type_name'=>'TERMINAL HANDLING CHARGES'],
                    ['type_name'=>'PHOTOCOPY AND OTHERS'],
                ]
            ],
        ];

        foreach ($categories as $key => $value) {
            $category = ImportBillCategory::create(collect($value)->except(['type_list'])->merge(['created_by'=>auth()->user()->id])->all());
            $type_list = [];
            foreach ($value['type_list'] as $type) {
                $type_list[] = collect($type)->merge(['imp_bill_cat_id'=>$category->id,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')])->all();
            }
            ImportBillCategoryType::insert($type_list);
        }
    }
}
