<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TtRtgsBillApproveController extends Controller
{
    public function showawatingttrtgsbillapprove()
   {
        try {
            $employee = DB::table('hr_as_basic_info')
                ->where('associate_id', auth()->user()->associate_id)
                ->value('as_id');

            $userid = auth()->id();

            // dd($employee, $userid);

            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'User verification failed'
                ], 403);
            }

            $pi = DB::table('mr_common_approval as mca')
                ->leftJoin('cm_pi_master as pi','mca.subject_id','=','pi.id')

                // ✅ Buyer
                ->leftJoin('mr_buyer as b', 'pi.mr_buyer_b_id', '=', 'b.b_id')

                // ✅ Supplier
                ->leftJoin('mr_supplier as s', 'pi.mr_supplier_sup_id', '=', 's.sup_id')

                // ✅ Unit
                ->leftJoin('hr_unit as u', 'pi.unit_id', '=', 'u.hr_unit_id')

                ->leftJoin("approval_process_details AS pd", "mca.process_id", "=", "pd.id")

                ->select(
                    'mca.id as approval_id',
                    'mca.status',
                    'mca.id',

                    'pi.id as pi_id',
                    'pi.pi_no',
                    'pi.pi_date',
                    'pi.total_pi_value',
                    'pi.tt_payment_type',
                    'pi.pi_type',

                    'pd.label_name',

                    // ✅ Buyer
                    // 'b.b_name as buyer_name',
                    'b.b_shortname as buyer_short',

                    // ✅ Supplier
                    's.sup_name as supplier_name',
                    // 's.short_name as supplier_short',

                    // ✅ Unit
                    // 'u.hr_unit_name as unit_name',
                    'u.hr_unit_short_name as unit_short'
                )

                ->where('mca.status', 0)
                ->where('mca.approval_name','pi_tt_payment')
                ->whereRaw('FIND_IN_SET(?, mca.notified_id)', [$userid])
                ->orderBy('mca.id','desc')
                ->get();
            // $pi = DB::table('mr_common_approval as mca')
            //     ->leftJoin('cm_pi_master as pi','mca.subject_id','=','pi.id')
            //     ->leftJoin("approval_process_details AS pd", "mca.process_id", "=", "pd.id")
            //     ->select(
            //         'mca.id as approval_id',
            //         'mca.status',
            //         'pi.id',
            //         'pi.pi_no',
            //         'pi.pi_date',
            //         'pi.total_pi_value',
            //         'pi.tt_payment_type',
            //         'pd.label_name'
            //     )
            //     ->where('mca.status', 0)
            //     ->where('mca.approval_name','pi_tt_payment')
            //     ->orderBy('mca.id','desc')
            //     ->get();

                // dd($pi);

            // Format data
            // foreach ($pi as $item) {
            //     $item->pi_date = date('d-M-Y', strtotime($item->pi_date));
            //     $item->pi_no = Str::limit($item->pi_no, 25);
            // }

            return response()->json([
                'success' => true,
                // 'debug_employee_as_id' => $employee,
                // 'debug_total_without_filter' => $totalWithoutFilter,
                // 'debug_total_with_notified_filter' => $totalWithFilter,
                'data' => $pi
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }           
    }

//     public function updateawatingttrtgsbillapprove($id)
// {
//     try {
//         $updated = DB::table('mr_common_approval')
//             ->where('id', $id)
//             ->where('status', 0) // ✅ only pending
//             ->update([
//                 'status' => 1
//             ]);

//         if ($updated) {
//             return response()->json([
//                 'success' => true,
//                 'message' => 'Approved successfully'
//             ], 200);
//         }

//         return response()->json([
//             'success' => false,
//             'message' => 'Already approved or not found'
//         ], 404);

//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Something went wrong',
//             'error' => $e->getMessage()
//         ], 500);
//     }
//     }

//     public function rejectawatingttrtgsbillapprove(Request $request, $id)
// {
//     try {

//         // validation
//         if (!$request->comments) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Comments is required'
//             ], 400);
//         }

//         $updated = DB::table('mr_common_approval')
//             ->where('id', $id)
//             ->where('status', 0)
//             ->update([
//                 'status' => 2,
//                 'comment' => $request->comments, // ✅ add comments
//                 'updated_by' => auth()->id(),     // optional
//                 'updated_at' => now()
//             ]);

//         if ($updated) {
//             return response()->json([
//                 'success' => true,
//                 'message' => 'Rejected successfully'
//             ]);
//         }

//         return response()->json([
//             'success' => false,
//             'message' => 'Already updated or not found'
//         ], 404);

//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }
}
