<?php

use Illuminate\Database\Seeder;

class ReceiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    

    public function run()
    {
        // $data = [
        //     [
        //         'unit_id' => 2,
        //         'supplier_id' => 2,
        //         'invoice_no' => 234,
        //         'challan_no' => 123,
        //         'grn_no' => 567,
        //         'invoice_date' => now()->toDateTimeString(),
        //         'challan_date' => now()->toDateTimeString(),
        //         'store_date' => now()->toDateTimeString(),
        //         'created_at' => now()->toDateTimeString(),
        //         'updated_at' => now()->toDateTimeString(),
        //     ],
        //     [
        //         'unit_id' => 2,
        //         'supplier_id' => 1,
        //         'invoice_no' => 234,
        //         'challan_no' => 123,
        //         'grn_no' => 567,
        //         'invoice_date' => now()->toDateTimeString(),
        //         'challan_date' => now()->toDateTimeString(),
        //         'store_date' => now()->toDateTimeString(),
        //         'created_at' => now()->toDateTimeString(),
        //         'updated_at' => now()->toDateTimeString(),
        //     ],
        //     [
        //         'unit_id' => 1,
        //         'supplier_id' => 2,
        //         'invoice_no' => 234,
        //         'challan_no' => 123,
        //         'grn_no' => 567,
        //         'invoice_date' => now()->toDateTimeString(),
        //         'challan_date' => now()->toDateTimeString(),
        //         'store_date' => now()->toDateTimeString(),
        //         'created_at' => now()->toDateTimeString(),
        //         'updated_at' => now()->toDateTimeString(),
        //     ],
        //     [
        //         'unit_id' => 3,
        //         'supplier_id' => 1,
        //         'invoice_no' => 234,
        //         'challan_no' => 123,
        //         'grn_no' => 567,
        //         'invoice_date' => now()->toDateTimeString(),
        //         'challan_date' => now()->toDateTimeString(),
        //         'store_date' => now()->toDateTimeString(),
        //         'created_at' => now()->toDateTimeString(),
        //         'updated_at' => now()->toDateTimeString(),
        //     ],
        //     [
        //         'unit_id' => 1,
        //         'supplier_id' => 1,
        //         'invoice_no' => 234,
        //         'challan_no' => 123,
        //         'grn_no' => 567,
        //         'invoice_date' => now()->toDateTimeString(),
        //         'challan_date' => now()->toDateTimeString(),
        //         'store_date' => now()->toDateTimeString(),
        //         'created_at' => now()->toDateTimeString(),
        //         'updated_at' => now()->toDateTimeString(),
        //     ],
        //     [
        //         'unit_id' => 1,
        //         'supplier_id' => 1,
        //         'invoice_no' => 234,
        //         'challan_no' => 123,
        //         'grn_no' => 567,
        //         'invoice_date' => now()->toDateTimeString(),
        //         'challan_date' => now()->toDateTimeString(),
        //         'store_date' => now()->toDateTimeString(),
        //         'created_at' => now()->toDateTimeString(),
        //         'updated_at' => now()->toDateTimeString(),
        //     ],
        //     [
        //         'unit_id' => 1,
        //         'supplier_id' => 1,
        //         'invoice_no' => 234,
        //         'challan_no' => 123,
        //         'grn_no' => 567,
        //         'invoice_date' => now()->toDateTimeString(),
        //         'challan_date' => now()->toDateTimeString(),
        //         'store_date' => now()->toDateTimeString(),
        //         'created_at' => now()->toDateTimeString(),
        //         'updated_at' => now()->toDateTimeString(),
        //     ]
        // ];

        $data = [
            [
                'unit_id' => 1,
                'department_id' => 1,
                'issue_no' => "234",
                'issue_date' => now()->toDateTimeString(),
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ],
            [
                'unit_id' => 2,
                'department_id' => 1,
                'issue_no' => "234",
                'issue_date' => now()->toDateTimeString(),
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ],
            [
                'unit_id' => 1,
                'department_id' => 1,
                'issue_no' => "234",
                'issue_date' => now()->toDateTimeString(),
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ],
            [
                'unit_id' => 2,
                'department_id' => 1,
                'issue_no' => "234",
                'issue_date' => now()->toDateTimeString(),
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ],
            [
                'unit_id' => 1,
                'department_id' => 1,
                'issue_no' => "234",
                'issue_date' => now()->toDateTimeString(),
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ],
            [
                'unit_id' => 1,
                'department_id' => 1,
                'issue_no' => "234",
                'issue_date' => now()->toDateTimeString(),
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ],
            [
                'unit_id' => 2,
                'department_id' => 1,
                'issue_no' => "234",
                'issue_date' => now()->toDateTimeString(),
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ]
        ];


        
        for($i=0;$i < count($data) ; $i++){
            // DB::connection('mysql_store')->table('recieves')->insert($data[$i]);
            DB::connection('mysql_store')->table('issue')->insert($data[$i]);
            
        }
    }
}
