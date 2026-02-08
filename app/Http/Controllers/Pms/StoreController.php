<?php

namespace App\Http\Controllers\Pms;

use \App\User;

use DataTables;
use DB,Validator, Str;
use Illuminate\Http\Request;
use App\Models\Hr\Department;
use App\Models\PmsModels\CcAgCoa;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Suppliers;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\PmsModels\Warehouses;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\PmsModels\Requisition;
use App\Models\PmsModels\Notification;
use App\Models\PmsModels\RequisitionItem;
use App\Models\PmsModels\RequisitionType;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\RequisitionDelivery;
use App\Models\PmsModels\RequisitionTracking;
use Illuminate\Support\Facades\Session;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\Inventory\MrCatItem;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\RequisitionDeliveryItem;
use App\Models\PmsModels\InventoryModels\InventoryLogs;
use App\Models\PmsModels\InventoryModels\InventoryDetails;
use App\Models\PmsModels\InventoryModels\InventorySummary;

class StoreController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function headerColumns($value='')
    {
        $row= array(
            ['SL', 'SL'],
            ['reference_no', 'reference_no', 'text-center'],
            ['reference_requistion_no', 'reference_requistion_no', 'text-center'],
            ['unit', 'unit', 'text-center'],
            ['requisition_date', 'requisition_date', 'text-center'],
            ['department', 'department', 'text-center'],
            ['product_category', 'product_category', 'text-center'],
            ['approved_by', 'approved_by', 'text-left'],
            ['requisition_by', 'requisition_by', 'text-left'],
            ['delivery', 'delivery', 'text-left'],
            ['actions', 'actions', 'text-center','width:15%']
        );
        return $row;
    }

    public function index($deliveryStatus=null)
    {
        try {
            $headerColumns=$this->headerColumns();

            $title = (!empty($deliveryStatus) ? 'Complete' : 'Pending').' Delivery list for Requisition';
            $deliveryStatus=$deliveryStatus??'partial-delivered';


            // dd(Requisition::where([['status',1],['has_child','<>',1]])
            // ->when($deliveryStatus == 'partial-delivered',function($q){
            //     $q->whereIn('delivery_status',['partial-delivered','rfp']);
            // })
            // ->with('purchaseOrders.purchaseOrder.relGoodsReceivedItemStockIn')
            // ->whereHas('purchaseOrders.purchaseOrder.relGoodsReceivedItemStockIn')
            // ->whereNotNull('parent_id')
            // ->get()[0]);

            $requisitions=Requisition::with(['relUsersList','unit','requisitionItems','relRequisitionDelivery','reference_requisition',
            'relRequisitionDelivery.relDeliveryItems','purchaseOrders.purchaseOrder.relGoodsReceivedItemStockIn'])
            ->when(isset(auth()->user()->employee->as_unit_id), function($query){
                return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
            })
            ->where([['status',1],['has_child','<>',1]])
            ->when($deliveryStatus == 'delivered',function($q){
                $q->where('delivery_status','delivered');
            })
            ->when($deliveryStatus == 'partial-delivered',function($q){
                $q->whereIn('delivery_status',['partial-delivered','rfp'])
                ->whereHas('purchaseOrders.purchaseOrder.relGoodsReceivedItemStockIn');
            })
            // ->where(['status'=>1,'delivery_status'=>$deliveryStatus])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('reference_no', 'desc');
            });
            $options=[
                'confirm-delivery'=>auth()->user()->hasPermissionTo('confirm-delivery'),
                'send-to-rfp'=>auth()->user()->hasPermissionTo('send-to-rfp')
            ];

            if (request()->ajax()) {
                return Datatables::of($requisitions)
                ->addIndexColumn()
                ->editColumn('reference_no', function($values){
                    return  '<a href="javascript:void(0)" onclick="openModal('.$values->id.')" class="text-primary">'.$values->reference_no.'</a>';
                })
                ->editColumn('reference_requistion_no', function($requisition){
                    return $requisition->parent_id ? '<a href="javascript:void(0)" onclick="openModal('.$requisition->parent_id.')" class="text-primary">'.$requisition->reference_requisition->reference_no.'</a>' : null;
                })
                ->filterColumn('reference_requistion_no', function ($query, $keyword) {
                    $query->whereHas('reference_requisition', function($q) use ($keyword){
                        $q->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->editColumn('unit', function($values){
                    return $values->unit->hr_unit_short_name;
                })
                ->filterColumn('unit', function ($query, $keyword) {
                    $query->whereHas('unit', function($q) use ($keyword){
                        $q->where(function($u) use ($keyword){
                            $u->where('hr_unit_short_name', 'LIKE', '%'.$keyword.'%')->orWhere('hr_unit_name', 'LIKE', '%'.$keyword.'%');
                        });
                    });
                })
                ->editColumn('requisition_date', function($values){
                    return date('Y-m-d', strtotime($values->requisition_date));
                })
                ->filterColumn('requisition_date', function ($query, $keyword) {
                    $query->where('requisition_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('requisition_date', function ($query, $order) {
                    return $query->orderBy('requisition_date', $order);
                })
                ->addColumn('department', function($values){
                    return isset($values->relUsersList->employee->department->hr_department_name)?$values->relUsersList->employee->department->hr_department_name:'';
                })
                ->filterColumn('department', function ($query, $keyword) {
                    return $query->whereHas('relUsersList.employee.department', function ($query) use($keyword) {
                        $query->where('hr_department_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('department', function ($query, $order) {
                    return pleaseSortMe($query, $order, User::select('hr_department.hr_department_name')
                        ->join('hr_as_basic_info', 'hr_as_basic_info.associate_id', '=', 'users.associate_id')
                        ->join('hr_department', 'hr_department.hr_department_id', '=', 'hr_as_basic_info.as_department_id')
                        ->whereColumn('users.id', 'requisitions.author_id')
                        ->take(1)
                    );
                })
                ->addColumn('product_category', function($values){
                    return isset($values->items[0]->product->category->category->name)?$values->items[0]->product->category->category->name:'';
                })
                ->filterColumn('product_category', function ($query, $keyword) {
                    return $query->whereHas('items.product.category.category', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('product_category', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequisitionItem::select('main_category.name')
                        ->join('products', 'products.id', '=', 'requisition_items.product_id')
                        ->join('categories as sub_category', 'sub_category.id', '=', 'products.category_id')
                        ->join('categories as main_category', 'main_category.id', '=', 'sub_category.parent_id')
                        ->whereColumn('requisition_items.requisition_id', 'requisitions.id')
                        ->take(1)
                    );
                })
                ->addColumn('approved_by', function($values){
                    return isset($values->approvedBy->name)? $values->approvedBy->name :'';
                })
                ->filterColumn('approved_by', function ($query, $keyword) {
                    return $query->whereHas('approvedBy', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('approved_by', function ($query, $order) {
                    return pleaseSortMe($query, $order, User::select('users.name')
                        ->whereColumn('users.id', 'requisitions.approved_by')
                        ->take(1)
                    );
                })
                ->addColumn('requisition_by', function($values){
                    return isset($values->relUsersList->name)? $values->relUsersList->name :'';
                })
                ->filterColumn('requisition_by', function ($query, $keyword) {
                    return $query->whereHas('relUsersList', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('requisition_by', function ($query, $order) {
                    return pleaseSortMe($query, $order, User::select('users.name')
                        ->whereColumn('users.id', 'requisitions.author_id')
                        ->take(1)
                    );
                })
                ->addColumn('delivery', function($values){
                    return '<a href="'.route('pms.store-manage.requisition-delivered-list',$values->id).'" data-toggle="tooltip" title="Click here to view details" target="_blank"> Total ('.count($values->relRequisitionDelivery).')</a>';
                })
                ->addColumn('actions', function($values) use($options){
                    $actions = '';
                    if ($values->delivery_status=='delivered') {
                        $actions.='<span>Full Delivered</span>';
                    }else{
                        $actions.='<div class="btn-group"><button class="btn dropdown-toggle" data-toggle="dropdown"><span id="statusName'.$values->id.'">Action</span></button><ul class="dropdown-menu">';

                        if($options['confirm-delivery']){
                            if(requisitionHasStock($values->id)){
                                $actions .='<li><a href="'.route('pms.store-manage.store-requisition.delivery',$values->id).'" title="Click Here To Confirm Delivery">Confirm Delivery</a></li>';
                            }
                        }

                        // if($options['send-to-rfp']){
                        //     if($values->request_status==NULL && $values->is_po_generate=='no'){
                        //         $actions .='<li id="hideFromList'.$values->id.'"><a class="sendToPurchaseDepartment" onclick="sendToPurchaseDepartment($(this))" data-src="'.route('pms.store-manage.change.action.to.rfp').'" data-id="'.$values->id.'"  title="Send To Procurement ">Send To Procurement</a></li>';
                        //     }
                        // }

                        $actions.='</ul></div>';
                    }
                    return $actions;
                })
                ->rawColumns(['reference_no','delivery','actions','reference_requistion_no','unit'])
                ->make(true);
            }

            return view('pms.backend.pages.requisition-delivery.index', compact('title','headerColumns'));

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function storeHeaderColumns($value='')
    {
        $row = array(
            ['SL', 'SL'],
            ['reference_no', 'reference_no', 'text-center'],
            ['requisition_date', 'requisition_date', 'text-center'],
            ['department', 'department', 'text-center'],
            ['product_category', 'product_category', 'text-center'],
            ['approved_by', 'approved_by', 'text-left'],
            ['actions', 'actions', 'text-center','width:15%']
        );
        return $row;
    }

    public function storeRequisitionListView()
    {
        try {
            $title = 'Store Requisition List View';
            $userUnits = auth()->user()->priorities->pluck('hr_unit_id')->toArray();
            $userDepartments = auth()->user()->priorities->pluck('hr_department_id')->toArray();
            $userSections = auth()->user()->priorities->pluck('hr_section_id')->toArray();

            $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
            $to = request()->has('to') ? request()->get('to') : date('Y-m-t');
            $category_id = request()->has('category_id') ? request()->get('category_id') : 0;
            $department_id = request()->has('department_id') ? request()->get('department_id') : 0;
            $approved_by = request()->has('approved_by') ? request()->get('approved_by') : 0;

            $categories = Category::doesntHave('category')
            ->get();

            $departments = Department::whereIn('hr_department_id', $userDepartments)->get();

            $approvers = Requisition::when(isset(auth()->user()->employee->as_unit_id), function($query){
                return $query->whereHas('relUsersList.employee',function($query){
                    return $query->where('as_unit_id', auth()->user()->employee->as_unit_id);
                });
            })
            ->groupBy('approved_by')
            ->where(['status'=>1,'delivery_status'=>'processing','is_send_to_rfp'=>'no'])
            ->whereNotIn('delivery_status',['delivered','partial-delivered'])
            ->get();

            $data = [
                'title' => $title,
                'approvers' => $approvers,
                'departments' => $departments,
                'from' => $from,
                'to' => $to,
                'category_id' => $category_id,
                'approved_by' => $approved_by,
                'department_id' => $department_id,
                'categories' => $categories,
                'headerColumns' => $this->storeHeaderColumns(),
            ];

            $requisitions = Requisition::with([
                'items.product.category.category',
                'relUsersList',
                'relUsersList.employee.unit',
                'approvedBy'
            ])
            ->whereHas('relUsersList.employee', function($query) use($userUnits, $userDepartments, $userSections){
                return $query->whereIn('as_unit_id', $userUnits)
                             ->whereIn('as_department_id', $userDepartments);
            })
            // ->when(strtotime($from)>0, function($query) use($from){
            //     return $query->whereDate('requisition_date', '>=', $from);
            // })
            // ->when(strtotime($to)>0, function($query) use($to){
            //     return $query->whereDate('requisition_date', '<=', $to);
            // })
            ->when($department_id>0, function($query) use($department_id){
                return $query->whereHas('relUsersList.employee', function($query) use($department_id){
                    return $query->where('as_department_id', $department_id);
                });
            })
            ->when($approved_by>0, function($query) use($approved_by){
                return $query->where('approved_by',$approved_by);
            })
            ->when($category_id>0, function($query) use($category_id){
                return $query->whereHas('items.product.category.category', function($query) use($category_id){
                    return $query->where('id', $category_id);
                });
            })
            ->where([
                'status' => 1,
                'delivery_status' => 'processing',
                'is_send_to_rfp' => 'no'
            ])
            ->whereNotIn('delivery_status', [
                'delivered',
                'partial-delivered'
            ])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            $options = [
                'confirm-delivery'=>auth()->user()->hasPermissionTo('confirm-delivery'),
                'send-to-rfp'=>auth()->user()->hasPermissionTo('send-to-rfp')
            ];

            if (request()->ajax()) {
                return Datatables::of($requisitions)
                ->addIndexColumn()
                ->editColumn('reference_no', function($values){
                    return  '<a href="javascript:void(0)" onclick="openModal('.$values->id.')"  class="btn btn-link">'.$values->reference_no.'</a>';
                })
                ->editColumn('requisition_date', function($values){
                    return date('Y-m-d', strtotime($values->requisition_date));
                })
                ->filterColumn('requisition_date', function ($query, $keyword) {
                    $query->where('requisition_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('requisition_date', function ($query, $order) {
                    return $query->orderBy('requisition_date', $order);
                })
                ->addColumn('department', function($values){
                    return isset($values->relUsersList->employee->department->hr_department_name)?$values->relUsersList->employee->department->hr_department_name:'';
                })
                ->filterColumn('department', function ($query, $keyword) {
                    return $query->whereHas('relUsersList.employee.department', function ($query) use($keyword) {
                        $query->where('hr_department_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('department', function ($query, $order) {
                    return pleaseSortMe($query, $order, User::select('hr_department.hr_department_name')
                        ->join('hr_as_basic_info', 'hr_as_basic_info.associate_id', '=', 'users.associate_id')
                        ->join('hr_department', 'hr_department.hr_department_id', '=', 'hr_as_basic_info.as_department_id')
                        ->whereColumn('users.id', 'requisitions.author_id')
                        ->take(1)
                    );
                })
                ->addColumn('product_category', function($requisition){
                    return isset($requisition->items[0]->product->category->category->name)?$requisition->items[0]->product->category->category->name:'';
                })
                ->filterColumn('product_category', function ($query, $keyword) {
                    return $query->whereHas('items.product.category.category', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('product_category', function ($query, $order) {
                    return pleaseSortMe($query, $order, RequisitionItem::select('main_category.name')
                        ->join('products', 'products.id', '=', 'requisition_items.product_id')
                        ->join('categories as sub_category', 'sub_category.id', '=', 'products.category_id')
                        ->join('categories as main_category', 'main_category.id', '=', 'sub_category.parent_id')
                        ->whereColumn('requisition_items.requisition_id', 'requisitions.id')
                        ->take(1)
                    );
                })
                ->addColumn('approved_by', function($values){
                    return isset($values->approvedBy->name)? $values->approvedBy->name :'';
                })
                ->filterColumn('approved_by', function ($query, $keyword) {
                    return $query->whereHas('approvedBy', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('approved_by', function ($query, $order) {
                    return pleaseSortMe($query, $order, User::select('users.name')
                        ->whereColumn('users.id', 'requisitions.approved_by')
                        ->take(1)
                    );
                })
                ->addColumn('actions', function($values) use($options){
                    $actions = '';

                    $actions.='<div class="btn-group"><button class="btn dropdown-toggle" data-toggle="dropdown"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg></button><ul class="dropdown-menu">';

                    if($options['confirm-delivery'] && $values->items[0]->product->category->is_service == 0){
                        if(requisitionHasStock($values->id)){
                            $actions .='<li><a href="'.route('pms.store-manage.store-requisition.delivery',$values->id).'" title="Click Here To Confirm Delivery">Confirm Delivery</a></li>';
                        }
                    }

                    if($options['send-to-rfp']){
                        if($values->is_send_to_rfp=='no'){
                            $actions .='<li><a class="sendToPurchaseDepartment" onclick="sendToPurchaseDepartment($(this))" data-src="'.route('pms.store-manage.send.to.purchase.department').'" data-id="'.$values->id.'" title="Send To Procurement">Send To Procurement</a></li>';
                        }
                    }

                    $actions.='</ul></div>';
                    return $actions;
                })
                ->rawColumns(['reference_no','actions'])
                ->make(true);
            }

            return view('pms.backend.pages.store.store-requisition-list-view',$data);

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

     /**
     * Rfp list view serarch.
     * Search between from and to date and also user can search by employee
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

     public function storeRequisitionListViewSearch(Request $request)
     {
        $response = [];

        $fromDate=date('Y-m-d', strtotime($request->from_date));
        $toDate=date('Y-m-d', strtotime($request->to_date));

        $requisitionBy=$request->requisition_by;
        $requisitionStatus=$request->requisition_status;

        $requistionData=Requisition::when(isset(auth()->user()->employee->as_unit_id), function($query){
            return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
        })
        ->whereDate('requisition_date', '>=', $fromDate)
        ->whereDate('requisition_date', '<=', $toDate)
        ->when($requisitionBy, function($query) use($requisitionBy){
            return $query->where('author_id',$requisitionBy);
        })
        ->where(['status'=>$requisitionStatus,'delivery_status'=>'processing','is_send_to_rfp'=>'no'])
        ->paginate(30);

        try {
            if(count($requistionData)>0)
            {
                $body = View::make('pms.backend.pages.store.store-search-result-view',
                    ['requistionData'=> $requistionData]);
                $contents = $body->render();

                $response['result'] = 'success';
                $response['body'] = $contents;
            }else{
                $response['result'] = 'error';
                $response['message'] = 'Data not found.!!';
            }

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }

        return $response;
    }
    /**
     * Rfp list view serarch.
     * Search between from and to date and also user can search by employee
     */
    public function departmentWiseEmployee(Request $request)
    {
        $response=[];
        $response['data']='';

        $departmentId = $request->department_id;

        $employee=Requisition::whereHas('relUsersList.employee',function($query) use($departmentId){
            return $query->where('as_department_id',$departmentId)
            ->where('as_unit_id', auth()->user()->employee->as_unit_id);
        })
        ->groupBy('author_id')
        ->where(['status'=>1,'delivery_status'=>'processing','is_send_to_rfp'=>'no'])
        ->whereNotIn('delivery_status',['delivered','partial-delivered'])
        ->get();

        $response['data'] .= '<option value="">--Select One--</option>';
        if (!empty($employee)) {
            foreach ($employee as $values) {
             $response['data'] .= '<option value="' . $values->relUsersList->id . '">' . $values->relUsersList->name . '</option>';
         }
     }else{
         $response['data'] .= "<option value=''>No Employee Found!!</option>";
     }

     $response['result'] = 'success';

     return $response;
 }

 public function rfpRequisitionList(Request $request){
    try {

        $title = 'RFP Requisition List';
        $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
        $to = request()->has('to') ? request()->get('to') : date('Y-m-t');
        $category_id = request()->has('category_id') ? request()->get('category_id') : 0;
        $department_id = request()->has('department_id') ? request()->get('department_id') : 0;
        $approved_by = request()->has('approved_by') ? request()->get('approved_by') : 0;

        $categories = Category::doesntHave('category')->get();

        $departments = Requisition::when(isset(auth()->user()->employee->as_unit_id), function($query){
            return $query->whereIn('hr_unit_id', auth()->user()->priorities->pluck('hr_unit_id')->toArray());
        })
        ->join('users','users.id','=','requisitions.author_id')
        ->join('hr_as_basic_info','hr_as_basic_info.associate_id','=','users.associate_id')
        ->join('hr_department','hr_department.hr_department_id','=','hr_as_basic_info.as_department_id')
        ->groupBy('hr_department.hr_department_id')
        ->where(['status'=>1,'is_send_to_rfp'=>'yes'])
        ->whereNotIn('delivery_status',['delivered','partial-delivered'])
        ->get(['hr_department.hr_department_id','hr_department.hr_department_name']);

        $approvers = Requisition::with('approvedBy')
        ->when(isset(auth()->user()->employee->as_unit_id), function($query){
            return $query->whereHas('relUsersList.employee',function($query){
                return $query->whereIn('as_unit_id', auth()->user()->priorities->pluck('hr_unit_id')->toArray());
            });
        })
        ->groupBy('approved_by')
        ->where(['status'=>1,'is_send_to_rfp'=>'yes'])
        ->whereNotIn('delivery_status',['delivered','partial-delivered'])
        ->get();

        $requisitions = Requisition::with([
            'items.product.category.category',
            'items.product.relInventoryDetails',
            'relUsersList.employee.unit',
            'relUsersList.employee.department',
            'approvedBy',
        ])
        ->when(isset(auth()->user()->employee->as_unit_id), function($query){
            return $query->whereIn('hr_unit_id', auth()->user()->priorities->pluck('hr_unit_id')->toArray());
        })
        // ->when(strtotime($from)>0, function($query) use($from){
        //     return $query->whereDate('requisition_date', '>=', $from);
        // })
        // ->when(strtotime($to)>0, function($query) use($to){
        //     return $query->whereDate('requisition_date', '<=', $to);
        // })
        ->when($department_id>0, function($query) use($department_id){
            return $query->whereHas('relUsersList.employee', function($query) use($department_id){
                return $query->where('as_department_id', $department_id);
            });
        })
        ->when($approved_by>0, function($query) use($approved_by){
            return $query->where('approved_by',$approved_by);
        })
        ->when($category_id>0, function($query) use($category_id){
            return $query->whereHas('items.product.category.category', function($query) use($category_id){
                return $query->where('id', $category_id);
            });
        })
        ->where([
            'status' => 1,
            'is_send_to_rfp' => 'yes',
        ])
        ->whereNotIn('delivery_status', [
            'delivered',
            'partial-delivered'
        ])
        ->when(!datatableOrdering(), function($query){
            return $query->orderby('reference_no', 'desc');
        });
        // ->where('has_child',0);
        // ->where('reference_no','RQ-24-MBM-000396');

        $options = [
            'confirm-delivery'=>auth()->user()->hasPermissionTo('confirm-delivery'),
        ];

        if (request()->ajax()) {
            return Datatables::of($requisitions)
            ->addIndexColumn()
            ->editColumn('reference_no', function($values){
                return  '<a href="javascript:void(0)" onclick="openModal('.$values->id.')"  class="btn btn-link">'.$values->reference_no.'</a>';
            })
            ->editColumn('requisition_date', function($values){
                return date('Y-m-d',strtotime($values->requisition_date));
            })
            ->filterColumn('requisition_date', function ($query, $keyword) {
                $query->where('requisition_date', 'LIKE', '%'.$keyword.'%');
            })
            ->orderColumn('requisition_date', function ($query, $order) {
                return $query->orderBy('requisition_date', $order);
            })
            ->addColumn('department', function($values){
                return isset($values->relUsersList->employee->department->hr_department_name)?$values->relUsersList->employee->department->hr_department_name:'';
            })
            ->filterColumn('department', function ($query, $keyword) {
                return $query->whereHas('relUsersList.employee.department', function ($query) use($keyword) {
                    $query->where('hr_department_name', 'LIKE', '%'.$keyword.'%');
                });
            })
            ->orderColumn('department', function ($query, $order) {
                return pleaseSortMe($query, $order, User::select('hr_department.hr_department_name')
                    ->join('hr_as_basic_info', 'hr_as_basic_info.associate_id', '=', 'users.associate_id')
                    ->join('hr_department', 'hr_department.hr_department_id', '=', 'hr_as_basic_info.as_department_id')
                    ->whereColumn('users.id', 'requisitions.author_id')
                    ->take(1)
                );
            })
            ->addColumn('product_category', function($requisition){
                return isset($requisition->items[0]->product->category->category->name)?$requisition->items[0]->product->category->category->name:'';
            })
            ->filterColumn('product_category', function ($query, $keyword) {
                return $query->whereHas('items.product.category.category', function ($query) use($keyword) {
                    $query->where('name', 'LIKE', '%'.$keyword.'%');
                });
            })
            ->orderColumn('product_category', function ($query, $order) {
                return pleaseSortMe($query, $order, RequisitionItem::select('main_category.name')
                    ->join('products', 'products.id', '=', 'requisition_items.product_id')
                    ->join('categories as sub_category', 'sub_category.id', '=', 'products.category_id')
                    ->join('categories as main_category', 'main_category.id', '=', 'sub_category.parent_id')
                    ->whereColumn('requisition_items.requisition_id', 'requisitions.id')
                    ->take(1)
                );
            })
            ->addColumn('approved_by', function($values){
                return isset($values->approvedBy->name)? $values->approvedBy->name :'';
            })
            ->filterColumn('approved_by', function ($query, $keyword) {
                return $query->whereHas('approvedBy', function ($query) use($keyword) {
                    $query->where('name', 'LIKE', '%'.$keyword.'%');
                });
            })
            ->orderColumn('approved_by', function ($query, $order) {
                return pleaseSortMe($query, $order, User::select('users.name')
                    ->whereColumn('users.id', 'requisitions.approved_by')
                    ->take(1)
                );
            })
            ->addColumn('actions', function($values) use($options){

                $actions = '';
                $actions.='<div class="btn-group"><button class="btn dropdown-toggle" data-toggle="dropdown"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg></button><ul class="dropdown-menu">';

                $stockQty=0;
                if(isset($values->items)){

                    foreach($values->items as $item){
                        $stockQty += isset($item->product->relInventoryDetails)? collect($item->product->relInventoryDetails)
                        ->when(isset(auth()->user()->employee->as_unit_id), function($query){
                            return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
                        })->sum('qty'):0;
                    }
                }
                //  dd($stockQty,requisitionHasStock($values->id));
                if($stockQty > 0 && requisitionHasStock($values->id)){
                    if($options['confirm-delivery'] && $values->items[0]->product->category->is_service == 0){

                        $nonNotified = $values->items()->doesntHave('notification')->count();

                        if($nonNotified > 0){
                            $actions.='<li><a href="'.route('pms.store-manage.requisition.items.list',$values->id).'">Show Notification</a></li>';
                        }

                        $actions .='<li><a href="'.route('pms.store-manage.store-requisition.delivery',$values->id).'" title="Click Here To Confirm Delivery">Confirm Delivery</a></li>';
                    }
                }

                $actions .= '<li><a href="javascript:void(0)" title="Track Progress"
                class="trackingRequistionStatus" onclick="trackingRequistionStatus($(this))" data-id="'.$values->id.'"><i class="la la-map"></i>Track Progress</a></li>';

                $actions .= '<li><a target="__blank" href="'.route('pms.requisition.history',$values->id).'"><i class="la la-history" title="Requisition History"></i>Requisition History</a></li</a></li>';

                $actions.='</ul></div>';
                return $actions;
            })
            ->rawColumns(['reference_no','actions'])
            ->make(true);
        }

        $data=[
            'title' => $title,
            'approvers' => $approvers,
            'departments' => $departments,
            'from' => $from,
            'to' => $to,
            'category_id' => $category_id,
            'approved_by' => $approved_by,
            'department_id' => $department_id,
            'categories' => $categories,
            'headerColumns' => $this->storeHeaderColumns(),
        ];

        return view('pms.backend.pages.store.store-rfp-requisition-list', $data);

    }catch (\Throwable $th){
        return $this->backWithError($th->getMessage());
    }
}

    /**
     * Rfp list view serarch.
     * Search between from and to date and also user can search by employee
     */
    public function rfpDepartmentWiseEmployee(Request $request)
    {
        $response=[];
        $response['data']='';

        $departmentId = $request->department_id;

        $employee=Requisition::whereHas('relUsersList.employee',function($query) use($departmentId){
            return $query->where('as_department_id', $departmentId)
            ->when(isset(auth()->user()->employee->as_unit_id), function($query){
               return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
           });
        })
        ->where(['status'=>1,'is_send_to_rfp'=>'yes'])
        ->whereNotIn('delivery_status',['delivered','partial-delivered'])
        ->groupBy('author_id')
        ->get();

        $response['data'] .= '<option value="">--Select One--</option>';
        if (!empty($employee)) {
            foreach ($employee as $values) {
             $response['data'] .= '<option value="' . $values->relUsersList->id . '">' . $values->relUsersList->name . '</option>';
         }
     }else{
         $response['data'] .= "<option value=''>No Employee Found!!</option>";
     }

     $response['result'] = 'success';

     return $response;
 }

    /**
    * Rfp list view serarch.
    * Search between from and to date and also user can search by employee
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

    public function rfpRequisitionSearch(Request $request)
    {
        $response = [];
        $fromDate=date('Y-m-d', strtotime($request->from_date));
        $toDate=date('Y-m-d', strtotime($request->to_date));
        $departmentId=$request->department_id;

        $requisitionBy=$request->requisition_by;
        $requisitionStatus=$request->requisition_status;

        $requisition=Requisition::whereDate('requisition_date', '>=', $fromDate)
        ->whereDate('requisition_date', '<=', $toDate)
        ->when($requisitionBy, function($query) use($requisitionBy){
            return $query->where('author_id',$requisitionBy);
        })
        ->when($departmentId, function($query) use($departmentId){
            return $query->whereHas('relUsersList.employee', function($query) use($departmentId){
             return $query->where('as_department_id',$departmentId);
         });
        })
        ->when(isset(auth()->user()->employee->as_unit_id), function($query){
            return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
        })
        ->where(['status'=>$requisitionStatus,'is_send_to_rfp'=>'yes'])
        ->whereNotIn('delivery_status',['delivered','partial-delivered'])
        ->paginate(30);



        try {
            if(isset($requisition[0]))
            {
                $body = View::make('pms.backend.pages.store.rfp-search-result-view',
                    ['requisition'=> $requisition]);
                $contents = $body->render();

                $response['result'] = 'success';
                $response['body'] = $contents;
            }else{
                $response['result'] = 'error';
                $response['message'] = 'Data not found.!!';
            }

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }

        return $response;
    }

    /**
    * Requistion item list.
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

    public function requisitionItemsList($id){

        $title = "Requisition Items List";

        //Find requistion
        $requisition=Requisition::where('id',$id)
        ->when(isset(auth()->user()->employee->as_unit_id), function($query){
            return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
        })
        ->where(['status'=>1,'is_send_to_rfp'=>'yes'])
        ->whereNotIn('delivery_status',['delivered','partial-delivered'])
        ->first();

        try {

            return view('pms.backend.pages.store.requisition-items-list', compact('title','requisition'));

        }catch (\Throwable $th){

            return $this->backWithError($th->getMessage());
        }
    }

    /**
    * Send notification to users.
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

    public function sendNotificationToUsers(Request $request){

        //Validate inpute request
        $this->validate($request, [
            'items_id' => ['required'],
        ]);

        //Db transaction start
        DB::beginTransaction();

        try {

            //Crate instance of items_id
            foreach($request->items_id as $key=>$item){
                //Check requisition item
                $requisitionItem=RequisitionItem::where('requisition_id',$request->requisition_id)
                ->where('id',$item)
                ->first();

                if(!empty($requisitionItem))
                {
                    $notification = new Notification();
                    $notification->user_id = $requisitionItem->requisition->author_id;
                    $notification->requisition_item_id = $item;

                    $message= '<span class="notification-links" data-src="'.route('pms.requisition.list.view.show',$requisitionItem->requisition->id).'?view" data-title="Requisition Details">Reference No:'.$requisitionItem->requisition->reference_no.' And Item Name: '.$requisitionItem->product->name.'. Please Collect Your product from store</span>';

                    $notification->messages = $message;

                    $notification->status = 'requisition';
                    $notification->save();

                }else{
                    return $this->backWithWarning('No data found');
                }
            }
            DB::commit();
            return $this->backWithSuccess('Successfully send to users');

        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }

        return back();
    }

    /**
    * Store inventory compare data.
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

    public function storeInventoryCompare($id){
        try {

            $title = 'Store Inventory Compare';

            $requisition = Requisition::with([
                'relRequisitionDelivery.relDeliveryItems',
                'items.product.relInventoryDetails',
                'items.product.category.category',
                'items.product.productUnit',
                'items.product.attributes.attributeOption.attribute',
                'relUsersList.employee.unit',
                'Unit',
                'relUsersList.employee.department',
                'relUsersList.employee.location',
                'projectTask.subDeliverable.deliverable.project',
                'reference_requisition',
                'approvedBy',
                'items.mconTradingItems','items.material.category'
            ])
            // ->when(isset(auth()->user()->employee->as_unit_id), function($query){
            //     return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
            // })
            ->findOrFail($id);

            $requisition['requisition_qty']=$requisition->items->sum('qty');

            $requisition->relRequisitionDelivery->each(function ($item,$i){
                $item['delivery_qty']= $item->relDeliveryItems->sum('delivery_qty');
            });
            $requisition['total_delivery_qty']=$requisition->relRequisitionDelivery->sum('delivery_qty');

            return view('pms.backend.pages.store.store-inventory-compare', compact('title','requisition'));

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function assignRequisition($id){
        try {

            $title = 'Assign Requisition';

            $requisition = Requisition::with([
                'relRequisitionDelivery.relDeliveryItems',
                'items.product.relInventoryDetails',
                'items.product.category.category',
                'items.product.productUnit',
                'items.product.attributes.attributeOption.attribute',
                'relUsersList.employee.unit',
                'relUsersList.employee.department',
                'relUsersList.employee.location',
                'projectTask.subDeliverable.deliverable.project'
            ])
            // ->when(isset(auth()->user()->employee->as_unit_id), function($query){
            //     return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
            // })
            ->findOrFail($id);

            $requisition['requisition_qty']=$requisition->items->sum('qty');

            $requisition->relRequisitionDelivery->each(function ($item,$i){

                $item['delivery_qty']= $item->relDeliveryItems->sum('delivery_qty');
            });
            $requisition['total_delivery_qty']=$requisition->relRequisitionDelivery->sum('delivery_qty');

            $purchaseUser = [ '21E020033C','97G020005C','22E020040C','18A020006C','16H020026C','21F020036C','97F020003C','23K020046C'];



            $userList=User::select('users.name','users.id')->whereIn('associate_id',$purchaseUser)->get();



            return view('pms.backend.pages.store.store-inventory-assign', compact('title','requisition','userList'));

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
    * Confirm delivery data return to store inventory compare delivery .
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

    public function confirmDelivery($id){
        try {
            $default_coa = accountDefaultSettings();
            $requisition=Requisition::with(['relUsersList','unit'])->findOrFail($id);
            $project = $requisition->project_id ? true : false;
            if(!$project)
            {
                $product_type = $requisition->type == 3 ? 'App\Models\Inventory\MrCatItem' : 'App\Models\PmsModels\Product';

                $requisitionItems = RequisitionItem::with(['product.attributes.attributeOption.attribute','product','material','product.category'])
                ->whereHas('requisition', function($query){
                    return $query->whereIn('delivery_status',['processing','partial-delivered','rfp']);
                })
                ->where('requisition_id', $id)
                ->orderBy('id','asc')
                ->get();

                $purchaseOrder = collect(DB::table('pms.purchase_order_items as poi')
                ->leftJoin('pms.purchase_orders as po','poi.po_id','po.id')
                ->leftJoin('pms.purchase_order_requisitions as por','po.id','por.purchase_order_id')
                ->select('poi.product_id','poi.inventory_account_id','poi.cwip_asset_account_id','poi.coa_type')
                ->where('por.requisition_id',$id)
                ->whereIn('poi.product_id',collect($requisition->items)->pluck('product_id')->unique()->all())
                ->get())->groupBy('product_id')->map(function($q){
                    return $q->first();
                });

                $productStock = collect(DB::table('pms.inventory_details as inv')
                ->join('pms.warehouses as w','inv.warehouse_id','w.id')
                ->whereIn('inv.warehouse_id',collect(auth()->user()->relUsersWarehouse)->pluck('id')->all())
                ->whereIn('inv.product_id',collect($requisition->items)->pluck('product_id')->unique()->all())
                ->selectRaw("inv.id,inv.hr_unit_id,inv.is_material,inv.product_id,inv.qty,inv.total_price,inv.warehouse_id,w.name,
                CONCAT(CONCAT(w.name,' (Qty: ',inv.qty),')') as warehouse,CONCAT_WS('_',inv.product_id,inv.is_material) as pm")
                ->get())->groupBy('pm');
                $products = [];

                foreach ($requisitionItems as $key=>$item){
                    $item['warehouses'] = collect([]);

                        if ($requisition->status == 3 && $requisition->is_send_to_rfp == 'no' && $requisition->delivery_status == 'processing')
                        {
                            $qty = $item->qty;
                        }else{
                            $qty = $item->qc_qty;
                        }
                        if ($qty > $item->delivery_qty ) {
                            $item['cc_coa_id'] = '';
                            if(isset($purchaseOrder[$item->product_id]))
                            {
                                $inventory_coa_id = $purchaseOrder[$item->product_id]->inventory_account_id > 0 ? $purchaseOrder[$item->product_id]->inventory_account_id : '';
                                $cwip_coa_id      = $purchaseOrder[$item->product_id]->cwip_asset_account_id > 0 ? $purchaseOrder[$item->product_id]->cwip_asset_account_id : '';
                                if($requisition->type == 3)
                                {
                                    $material = MrCatItem::find($item->product_id);
                                    $inventory_coa_id = $material->mcat_id == 1 ? $default_coa['cutting_acc_id'] : $default_coa['sewing_acc_id'];
                                    $cwip_coa_id      = '';
                                    $item['cc_coa_id']   = $material->mcat_id == 1 ? (int) $default_coa['fabrics_acc_id'] : (int) $default_coa['ta_acc_id'];
                                }
                            }else{
                                if($requisition->type == 3)
                                {
                                    $material = MrCatItem::find($item->product_id);
                                    $inventory_coa_id = $material->mcat_id == 1 ? $default_coa['cutting_acc_id'] : $default_coa['sewing_acc_id'];
                                    $cwip_coa_id      = '';
                                    $item['cc_coa_id']   = $material->mcat_id == 1 ? $default_coa['fabrics_acc_id'] : $default_coa['ta_acc_id'];
                                }else{
                                    $inventory_coa_id = $item->product->inventory_account_id > 0 ? $item->product->inventory_account_id : '';
                                    $cwip_coa_id = $item->product->cwip_asset_account_id > 0 ? $item->product->cwip_asset_account_id : '';
                                }
                            }
                            $item['product_qty']        = $qty;
                            $item['max_qty']            = ($qty ?? 0) - ($item->delivery_qty ?? 0);
                            $item['issue_qty']          = ($qty ?? 0) - ($item->delivery_qty ?? 0);
                            $item['stock_qty']          = 0;
                            $item['warehouses']         = $productStock[$item->product_id.($requisition->type == 3 ? '_1' : '_0')] ??  collect([]);
                            $item['inv_cwip_coa_id']    = (int) ($inventory_coa_id ? $inventory_coa_id : $cwip_coa_id);
                            $item['inv_cwip']           = $inventory_coa_id > 0 ? 1 : ($cwip_coa_id > 0 ? 2 : null);//1=Inventory,2=CWIP
                            $item['cost_center_id']     = '';
                            $item['sub_cost_center_id'] = '';
                            $item['product_name']       = $requisition->type == 3 ? $item->material->item_name : $item->product->name.(getProductAttributesFaster($item->product));
                            $item['category']           = $requisition->type == 3 ? 'Material' : $item->product->category->name;
                            $item['warehouse_id']       = '';
                            $item['inventory_details_id']  = '';
                            $item['unit_price']         = 0;
                            $item['is_material']         = $requisition->type == 3 ? 1 : 0;

                            $products[]  = $item;
                        }

                }
                $getAllGroupAndLedgers = getAllGroupAndLedgers();
                $previousUrl = url()->previous();
                $currentUrl = url()->current();
                if($previousUrl != $currentUrl)
                {
                    Session::put('previous_url', url()->previous());
                }
                $data = [
                    'requisition' => $requisition,
                    'requisition_items' => $products,
                    'cost_centers' => unitWiseCostCenters($requisition->hr_unit_id,'yes'),
                    'sub_cost_centers' => unitWiseCostCenters($requisition->hr_unit_id,'no'),
                    'delivery_date' => date('Y-m-d'),
                    'coa_list' => chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []),
                    'previous_url' => Session::get('previous_url'),
                    'redirect_url' => url('pms/requisition/delivered-requistion-list')
                ];
                return view('pms.backend.pages.store.delivery', compact('data'));
            }else{
                return $this->backWithError("Project requisition issue not available from");
            }
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    protected function referenceNo($request)
    {
        $prefix='CD-'.date('y', strtotime(date('Y-m-d'))).'-'.$request->unit['hr_unit_short_name'].'-';
        $replacements = [
            'MBM-2' => 'MBM2',
            'CEW-1' => 'CEW1',
            'FCL-1' => 'FCL1',
            'FCL-2' => 'FCL2',
            'CEW-2' => 'CEW2'
        ];
        $prefix = str_replace(array_keys($replacements), array_values($replacements), $prefix);
        $refNo=uniqueCode(17,$prefix,'pms.requisition_deliveries','id');

        if(RequisitionDelivery::where('reference_no',$refNo)->exists())
        {
            return $this->referenceNo($request);
        }else{
            return $refNo;
        }
    }

    public function confirmDeliverySubmit(Request $request){
        $data['status'] = 'error';
        try {
            $deliveryItems    = collect($request->requisition_items)->whereNotNull('warehouse_id');
            if($deliveryItems->count() > 0)
            {
                $ledgerItems = [];
                $refNo       = $this->referenceNo($request);
                $causerId    = Auth::user()->id;
                $requisitionDelivery = RequisitionDelivery::create([
                    'requisition_id'=>$request->id,
                    'reference_no'=>$refNo,
                    'delivery_date'=> $request->delivery_date,
                    'note'=>$request->note,
                    'delivery_by'=>$causerId,
                    'created_by'=>$causerId,
                    'received_by' => $request->receiver_id
                ]);
                $inv_cwip_coa_ids = $deliveryItems->pluck('inv_cwip_coa_id')->unique()->all();
                $cogs_coa_ids     = $deliveryItems->pluck('cc_coa_id')->unique()->all();
                $coaList          = ChartOfAccount::whereIn('id',array_merge($inv_cwip_coa_ids,$cogs_coa_ids))->select('id','name','code')->get()->keyBy('id');
                $totalDeliveryQty = 0;
                $InventoryLogs = [];
                foreach ($deliveryItems as $item) {
                    $unit_price = $item['unit_price'];
                    $InventoryDetails = InventoryDetails::find($item['inventory_details_id']);
                    //Inventory Summary Update
                    if($InventoryDetails && $InventoryDetails->qty >= $item['issue_qty']){
                        $InventorySummary = InventorySummary::where([
                            'product_id'=>$item['product_id']
                        ])->first();
                        if($InventorySummary && $InventorySummary->qty >= $item['issue_qty'])
                        {
                            $inventoery_unit_price = $InventorySummary->total_price > 0 && $InventorySummary->qty > 0 ? ($InventorySummary->total_price/$InventorySummary->qty) : 0;
                            $InventorySummary->qty = $InventorySummary->qty - $item['issue_qty'];
                            $InventorySummary->unit_price = $inventoery_unit_price;
                            $InventorySummary->total_price = $InventorySummary->qty * $inventoery_unit_price;
                            $InventorySummary->save();
                        }

                        //Update Inventory details
                        $category_id = $request->type == 3 ? $item['material']['mcat_id'] : $item['product']['category_id'];
                        $InventoryDetails->qty = $InventoryDetails->qty - $item['issue_qty'];
                        $InventoryDetails->unit_price = $unit_price;
                        $InventoryDetails->total_price = $InventoryDetails->qty *  $InventoryDetails->unit_price;
                        $InventoryDetails->update();
                        //Add Trace on Invetory Logs/Transection Table
                        $InventoryLogs[] = [
                            'category_id' => $category_id,
                            'product_id' => $item['product_id'],
                            'warehouse_id' => $item['warehouse_id'],
                            'hr_unit_id' => $InventoryDetails->hr_unit_id,
                            'unit_price' => $unit_price,
                            'qty' => $item['issue_qty'],
                            'total_price' => $item['issue_qty'] * $unit_price,
                            'reference' => $refNo,
                            'status' => 'active',
                            'type' => 'out'
                        ];
                        $inv_coa_id = $item['inv_cwip'] == 1 ? $item['inv_cwip_coa_id'] : null;
                        $cwip_coa_id = $item['inv_cwip'] == 2 ? $item['inv_cwip_coa_id'] : null;
                        $requisitionDeliveryItem = RequisitionDeliveryItem::create([
                            'requisition_delivery_id' => $requisitionDelivery->id,
                            'warehouse_id' => $item['warehouse_id'],
                            'product_id' => $item['product_id'],
                            'delivery_qty' => $item['issue_qty'],
                            'cost_center_id' => $item['cost_center_id'],
                            'sub_cost_center_id' => $item['sub_cost_center_id'],
                            'inv_cwip' => $item['inv_cwip'],
                            'inv_coa_id' => $inv_coa_id,
                            'cwip_coa_id' => $cwip_coa_id,
                            'cc_coa_id' => $item['cc_coa_id'],
                            'created_by'=>$causerId
                        ]);
                        if($requisitionDeliveryItem)
                        {
                            $totalDeliveryQty += $item['issue_qty'];
                            $requisitionItem = RequisitionItem::findOrFail($item['id']);
                            if($requisitionItem)
                            {
                                $requisitionItem->delivery_qty = ($requisitionItem->delivery_qty ?? 0) + $item['issue_qty'];
                                $requisitionItem->update();
                            }

                            //$totalPrice = number_format($unit_price * $item['issue_qty'],2,'.','');
                            //these journal codes transfer in the time of creating journal for inventory as per meeting with finance as on September 30, 2024, reference: GRNStockInController > runLedgerQueries()
                            // array_push($ledgerItems, [
                            //     'sub_cost_center_id' =>  $item['sub_cost_center_id'],
                            //     'cost_centre_id' => $item['cost_center_id'],
                            //     'chart_of_account_id' => $item['cc_coa_id'],
                            //     'debit' => $totalPrice,
                            //     'credit' => 0,
                            //     'narration' => 'Requistion Delivery ['.$request->reference_no.'] :: '.($coaList[$item['cc_coa_id']]->name).' Debit',
                            //     'type' => 'product-delivery',
                            //     'source' => $requisitionDeliveryItem->id
                            // ]);
                            // array_push($ledgerItems, [
                            //     'sub_cost_center_id' =>  $item['sub_cost_center_id'],
                            //     'cost_centre_id' => $item['cost_center_id'],
                            //     'chart_of_account_id' => $inv_coa_id ? $inv_coa_id :  $cwip_coa_id,
                            //     'debit' => 0,
                            //     'credit' => $totalPrice,
                            //     'narration' => 'Requistion Delivery ['.$request->reference_no.'] :: '.($coaList[($inv_coa_id ? $inv_coa_id :  $cwip_coa_id)]->name).' Credit',
                            //     'type' => 'product-delivery',
                            //     'source' => $requisitionDeliveryItem->id
                            // ]);

                        }
                    }
                }
                if(count($InventoryLogs) > 0)
                {
                    InventoryLogs::insert($InventoryLogs);
                }

                $requisition = Requisition::with('items')->findOrFail($request->id);
                $status = $requisition->status;
                $totalDeliveredQty = $requisition->items->sum('delivery_qty');
                $previousUrl = $request->previous_url;
                $path = parse_url($previousUrl, PHP_URL_PATH);
                $segments = explode('/', trim($path, '/'));
                $lastSegment = end($segments);
                if($totalDeliveredQty > 0 && $segments == 'delivered-requisition')
                {
                    $status = $requisition->items->sum('qty') == $totalDeliveredQty ? 'delivered' : 'partial-delivered';
                    $requisition->update(['delivery_status' => $status]);
                }

                // $optional_data = (Object)[
                //     'subject_id' => $requisitionDelivery->id,
                //     'subject_type' => 'App\Models\PmsModels\RequisitionDelivery',
                //     'source_point' => 'Product Delivery'
                // ];
                // $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                // $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                // $company_id = $request->unit['company_id'];

                // $entry = saveLedgerEntries(5, date('Y-m-d H:i:s', strtotime($request->delivery_date.' '.date('H:i:s'))), 1, '', 'Product Delivery', $ledgerItems,
                // $exchangeRateId, 0, 0, 0, $company_id,$optional_data);
                // if($entry['success'] == false)
                // {
                //     DB::rollback();
                //     $dataq['message'] = 'Failed to create journal';
                //     return response()->json($data);
                // }else{
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Successfully delivered';
                //}
            }else{
                $data['message'] = "Please enter data correctly!";
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    // public function confirmDeliverySubmit(Request $request){
    //     // dd($request->all());
    //     $this->validate($request, [
    //         'delivery_qty'  => "required|array|min:1",
    //         'delivery_date' => 'required|date',
    //         'reference_no'  => "required|unique:pms.requisition_deliveries|max:100",
    //     ]);

    //     $countDeliveryItems = count(array_filter($request->delivery_qty,function ($deliveryQty){
    //         return !is_null($deliveryQty);
    //     }));

    //     if ($countDeliveryItems <= 0){
    //         return $this->backWithWarning('Please select at least one product for delivery.');
    //     }

    //     if(isset($request->delivery_qty) && is_array($request->delivery_qty)){
    //         foreach ($request->delivery_qty as $productId => $qty) {
    //             if($qty > 0){
    //                 $product = Product::findOrFail($productId);
    //                 // if(!($product->category->is_fixed_asset == 1 || $product->category->is_cwip == 1) && $request->cost_centre_id[$productId] <= 0){
    //                 if(empty($request->cost_centre_id[$productId])){
    //                     return $this->backWithWarning('Please select cost center');
    //                 }
    //                 if(empty($request->account_group_id[$productId]) && empty($request->sub_cost_centre_id[$productId])){
    //                     return $this->backWithWarning('Please select sub cost center');
    //                 }
    //             }
    //         }
    //     }

    //     DB::beginTransaction();
    //     try {
    //         $ledgerItems = [];

    //         $requisitionId = $request->requisition_id;
    //         $requisition = Requisition::findOrFail($requisitionId);


    //         // if($requisition->purchaseOrders->count() > 0){
    //         //     $cost_centre_id = $requisition->purchaseOrders[0]->purchaseOrder->cost_centre_id;
    //         // }else{
    //         //     $cost_centre_id = CostCentre::where([
    //         //         'hr_unit_id' => $requisition->hr_unit_id,
    //         //         'hr_department_id' => $requisition->relUsersList->employee->as_department_id,
    //         //     ])->first()->id;
    //         // }

    //         $project = $requisition->project_id ? true : false;

    //         $purchaseOrder = PurchaseOrder::with(['relPurchaseOrderItems','relPurchaseOrderItems.inventory_coa','relPurchaseOrderItems.cwip_coa'])->whereHas('purchaseOrderRequisitions', function($query) use($requisitionId){
    //             return $query->where('requisition_id', $requisitionId);
    //         })
    //         ->first();

    //         // $requisitionDelivery = $this->storeRequisitionDelivery($request);
    //         $refNo = $request->reference_no;
    //         if(RequisitionDelivery::where('reference_no',$request->reference_no)->exists())
    //         {
    //             $parts = explode('-', $refNo);
    //             $lastPart = (int)end($parts);
    //             $lastPart++;
    //             $incrementedLastPart = sprintf("%0".strlen(end($parts))."d", $lastPart);
    //             $parts[count($parts) - 1] = $incrementedLastPart;
    //             $refNo = implode('-', $parts);
    //         }
    //         $requisitionDelivery = RequisitionDelivery::create([
    //             'requisition_id'=>$request->requisition_id,
    //             'reference_no'=>$refNo,
    //             'delivery_date'=>date('Y-m-d',strtotime($request->delivery_date)),
    //             'note'=>$request->note,
    //             'delivery_by'=>Auth::user()->id,
    //             'created_by'=>Auth::user()->id,
    //         ]);

    //         $itemTotalDeliveryQty = 0;
    //         $totalDeliveryQty = 0;
    //         $requisitionDeliveryItemInput = [];
    //         foreach ($request->delivery_qty as $productId=>$deliveryQty){
    //             if ($deliveryQty > 0 && isset($request->warehouse_id[$productId]) && $request->warehouse_id[$productId] > 0){

    //                 if(isset($request->cost_centre_id[$productId])){
    //                     $cost_centre_id = $request->cost_centre_id[$productId];
    //                 }


    //                 //Prepare pre-requisite data.
    //                 $product = Product::where('id',$productId)->first();
    //                 $requisitionItem = RequisitionItem::with(['product','material','product.category'])->where('requisition_id', $requisitionId)
    //                 ->where('product_id', $productId)
    //                 ->first();

    //                 //(Current delivery qty + previous delivery qty)
    //                 $itemTotalDeliveryQty=($deliveryQty+$requisitionItem->delivery_qty);
    //                 $totalDeliveryQty+=$itemTotalDeliveryQty;

    //                 array_push($requisitionDeliveryItemInput, [
    //                     'requisition_delivery_id' => $requisitionDelivery->id,
    //                     'warehouse_id' => $request->warehouse_id[$productId],
    //                     'product_id' => $productId,
    //                     'delivery_qty' => $deliveryQty,
    //                 ]);

    //                 //Check requisition qty and delivery qty(current delivery qty + previous delivery qty)
    //                 if ($requisition->status == 3 && $requisition->is_send_to_rfp == 'no' && $requisition->delivery_status == 'processing')
    //                 {
    //                     if($itemTotalDeliveryQty > ($requisitionItem->qty)){
    //                         return $this->backWithWarning('Delivery qty is greater then requisition qty. Please Adjust It for product '.$product->name);
    //                     }
    //                 }else{
    //                     if($itemTotalDeliveryQty > ($requisitionItem->qc_qty)){
    //                         return $this->backWithWarning('Delivery qty is greater then requisition qty. Please Adjust It for product '.$product->name);
    //                     }
    //                 }


    //                 // Update item wise total delivery Qty (current delivery qty + previous delivery qty)

    //                 $requisitionItem->update(['delivery_qty' => $itemTotalDeliveryQty,'is_send']);

    //                 $goodsReceivedStock = \App\Models\PmsModels\Grn\GoodsReceivedItemStockIn::whereHas('relPurchaseOrder.purchaseOrderRequisitions', function($query) use($requisitionItem){
    //                     return $query->where('requisition_id', $requisitionItem->requisition_id);
    //                 })
    //                 ->whereHas('relGoodsReceivedItems', function($query) use($requisitionItem){
    //                     return $query->where('product_id', $requisitionItem->product_id);
    //                 })
    //                 ->first();
    //                 if($purchaseOrder)
    //                 {
    //                     $cwip_coa_id = collect($purchaseOrder->relPurchaseOrderItems)->where('product_id',$productId)->count() > 0 ?
    //                     collect($purchaseOrder->relPurchaseOrderItems)->where('product_id',$productId)->first()->cwip_asset_account_id : 0;
    //                 }else{
    //                     $cwip_coa_id = 0;
    //                 }


    //                 $requisitionDeliveryItem = RequisitionDeliveryItem::create([
    //                     'requisition_delivery_id' => $requisitionDelivery->id,
    //                     'warehouse_id' => $request->warehouse_id[$productId],
    //                     'product_id' => $productId,
    //                     'delivery_qty' => $deliveryQty,
    //                     'cost_center_id' => $request->cost_centre_id[$productId],
    //                     'sub_cost_center_id' => isset($request->sub_cost_centre_id[$productId]) ? $request->sub_cost_centre_id[$productId] : null,
    //                     'cwip_coa_id' => $cwip_coa_id
    //                 ]);

    //                 if(!$project && $deliveryQty > 0){

    //                     $cost_centre_id = $request->cost_centre_id[$productId];
    //                     $sub_cost_center_id = $request->sub_cost_centre_id[$productId];

    //                     if($requisition->type == 3)
    //                     {
    //                         // $cat_id = $requisitionItem->material->mcat_id;
    //                         $product_type = 'App\Models\Inventory\MrCatItem';
    //                     }else{
    //                         // $cat_id = $requisitionItem->product->category_id;
    //                         $product_type = 'App\Models\PmsModels\Product';
    //                     }
    //                     if($goodsReceivedStock)
    //                     {
    //                         $unit_price = $goodsReceivedStock->total_amount/$goodsReceivedStock->received_qty;
    //                         $amount = number_format($unit_price * $deliveryQty,2,'.','');
    //                     }else{
    //                         $InventorySummary = InventorySummary::where([
    //                             'product_id'=>$product->id
    //                         ])->first();
    //                         $amount = $InventorySummary ? number_format($InventorySummary->unit_price * $deliveryQty,2,'.','') : 0;
    //                     }


    //                     if($cwip_coa_id == 0)
    //                     {

    //                         $cogs_coa = CcAgCoa::where([['cc_id',$sub_cost_center_id ? $sub_cost_center_id : $cost_centre_id],['product_id',$productId],['product_type',$product_type]])->first();
    //                         if($purchaseOrder)
    //                         {
    //                             $inventory_coa_id = collect($purchaseOrder->relPurchaseOrderItems)->where('product_id',$productId)->count() > 0 ? collect($purchaseOrder->relPurchaseOrderItems)->where('product_id',$productId)->first()->inventory_account_id : '';

    //                         }else{
    //                             $inventory_coa_id = $product->inventory_account_id;
    //                         }

    //                         if($cogs_coa)
    //                         {
    //                             array_push($ledgerItems, [
    //                                 'sub_cost_center_id' =>  $sub_cost_center_id,
    //                                 'cost_centre_id' => $cost_centre_id,
    //                                 'chart_of_account_id' => $cogs_coa->coa_id,
    //                                 'debit' => $amount,
    //                                 'credit' => 0,
    //                                 'narration' => 'Delivery :: '.$cogs_coa->coa->name.' Debit',
    //                                 'type' => 'product-delivery',
    //                                 'source' => $requisitionDeliveryItem->id
    //                             ]);
    //                             array_push($ledgerItems, [
    //                                 'sub_cost_center_id' =>  $sub_cost_center_id,
    //                                 'cost_centre_id' => $cost_centre_id,
    //                                 'chart_of_account_id' => $inventory_coa_id,
    //                                 'debit' => 0,
    //                                 'credit' => $amount,
    //                                 'narration' => "Delivery :: Product Credit",
    //                                 // 'narration' => "Delivery :: ".(collect($purchaseOrder->relPurchaseOrderItems)->where('product_id',$productId)->count() > 0 ? collect($purchaseOrder->relPurchaseOrderItems)->where('product_id',$productId)->first()->inventory_coa->name : '')." Credit",
    //                                 'type' => 'product-delivery',
    //                                 'source' => $requisitionDeliveryItem->id
    //                             ]);
    //                         }else{
    //                             DB::rollback();
    //                             return $this->backWithError("Product $product->name COGS ledger head not found!");
    //                         }
    //                     }else{
    //                         $asset_coa_id = ChartOfAccount::where('cwip_coa_id',$cwip_coa_id)->value('id');
    //                         if($asset_coa_id)
    //                         {
    //                             array_push($ledgerItems, [
    //                                 'sub_cost_center_id' =>  $sub_cost_center_id,
    //                                 'cost_centre_id' => $cost_centre_id,
    //                                 'chart_of_account_id' => $asset_coa_id,
    //                                 'debit' => $amount,
    //                                 'credit' => 0,
    //                                 'narration' => '',
    //                                 'type' => 'product-delivery',
    //                                 'source' => $requisitionDeliveryItem->id
    //                             ]);
    //                             array_push($ledgerItems, [
    //                                 'sub_cost_center_id' =>  $sub_cost_center_id,
    //                                 'cost_centre_id' => $cost_centre_id,
    //                                 'chart_of_account_id' => $cwip_coa_id,
    //                                 'debit' => 0,
    //                                 'credit' => $amount,
    //                                 'narration' => "",
    //                                 'type' => 'product-delivery',
    //                                 'source' => $requisitionDeliveryItem->id
    //                             ]);
    //                         }else{
    //                             DB::rollback();
    //                             return $this->backWithError("Product $product->name COGS ledger head not found!");
    //                         }

    //                     }
    //                 }

    //                 $result = $this->updateInventoryAndLog($request, $product, $deliveryQty, $request->warehouse_id[$productId], $requisitionDelivery->reference_no,$requisition);

    //                 // check delivery qty and warehouse wise product qty
    //                 if ($result === false){
    //                     return $this->backWithWarning('Delivery qty may not grater than store qty for product '.$product->name);
    //                 }

    //                 $requisitionModel = Requisition::findOrFail($requisitionId);

    //                 $totalRequisitionQty = $requisitionModel->requisitionItems->sum('qc_qty');

    //                 //Requistion tracking
    //                 RequisitionTracking::storeRequisitionTracking($requisitionModel->id, 'delivered');

    //                 //Update requisition status (current delivery qty + previous delivery qty)
    //                 if ($totalDeliveryQty == $totalRequisitionQty){
    //                     $requisitionModel->update(['delivery_status'=>'delivered']);
    //                 }else{
    //                     $requisitionModel->update(['delivery_status'=>'partial-delivered']);
    //                 }

    //             //Notification

    //                 if(!empty($requisitionItem))
    //                 {
    //                     $notification = new Notification();
    //                     $notification->user_id = $requisitionItem->requisition->author_id;
    //                     $notification->requisition_item_id = $requisitionItem->id;

    //                     $message= '<span class="notification-links" data-src="'.route('pms.requisition.list.view.show',$requisitionItem->requisition->id).'?view" data-title="Requisition Details">Reference No:'.$requisitionItem->requisition->reference_no.' And Item Name: '.$requisitionItem->product->name.'. Successfully delivered your product.Please acknowledge it</span>';

    //                     $notification->messages = $message;

    //                     $notification->save();
    //                 }
    //             }
    //         }

    //         /*
    //         //Push requistion delivery item array in this model
    //         if(isset($requisitionDeliveryItemInput[0])){
    //             // RequisitionDeliveryItem::insert($requisitionDeliveryItemInput);

    //             $items = RequisitionDeliveryItem::where('requisition_delivery_id', $requisitionDelivery->id)->get();
    //             $count = 0;
    //             if(isset($items[0])){
    //                 foreach ($items as $key => $item) {
    //                     $capitalize = true;
    //                     if($project){
    //                         if($item->product->category->is_cwip == 1){
    //                             $capitalize = false;
    //                         }
    //                     }else{
    //                         if($item->product->category->is_fixed_asset == 0){
    //                             $capitalize = false;
    //                         }
    //                     }

    //                     // return [
    //                     //     'project' => $project,
    //                     //     'is_cwip' => ($item->product->category->is_cwip == 1),
    //                     //     'is_fixed_asset' => ($item->product->category->is_fixed_asset == 1),
    //                     //     'capitalize' => $capitalize,
    //                     // ];

    //                     // dd($capitalize);

    //                     if($capitalize && $item->delivery_qty > 0){
    //                         $batch = FixedAssetBatch::create([
    //                             'requisition_delivery_item_id' => $item->id,
    //                             'batch' => uniqueCodeWithoutPrefix(8, 'fixed_asset_batches', 'batch'),

    //                             'depreciation_method_id' => $item->product->depreciation_method_id,
    //                             'base_rate' => $item->product->base_rate,
    //                             'rate_multiplier' => $item->product->rate_multiplier,
    //                             'depreciation_rate' => $item->product->depreciation_rate,
    //                             'is_yearly' => $item->product->is_yearly,
    //                             'years' => $item->product->years,
    //                             'is_onetime' => $item->product->is_onetime,
    //                             'depreciation_start_date' => $item->relRequisitionDelivery->delivery_date,
    //                         ]);
    //                         if($batch){
    //                             for($i=1;$i<=$item->delivery_qty;$i++){
    //                                 FixedAssetBatchItem::create([
    //                                     'fixed_asset_batch_id' => $batch->id,
    //                                     'asset_code' => $batch->batch.'-'.$i,
    //                                 ]);
    //                             }
    //                         }
    //                     }
    //                 }
    //             }
    //         }
    //         */

    //         if(!$project && count($ledgerItems) > 0){
    //             $optional_data = (Object)[
    //                 'subject_id' => $requisitionDelivery->id,
    //                 'subject_type' => 'App\Models\PmsModels\RequisitionDelivery',
    //                 'source_point' => 'Requisition Delivery'
    //             ];

    //             $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
    //             if($purchaseOrder)
    //             {
    //                 $purchaseOrder->relQuotation->exchange_rate_id;
    //                 $cost_centre_id = $purchaseOrder->cost_centre_id;
    //             }else{
    //                 $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
    //                 $cost_centre_id = collect($ledgerItems)->first()['cost_centre_id'];
    //             }

    //             $entry = saveLedgerEntries(5, date('Y-m-d H:i:s', strtotime($request->delivery_date.' '.date('H:i:s'))), 1, '', 'Product Delivery', $ledgerItems,
    //             $exchangeRateId, 0, 0, 0, getCostCentreCompany($cost_centre_id),$optional_data);
    //             if($entry['success'] == false)
    //             {
    //                 DB::rollback();
    //                 return $this->backWithError('Failed to create journal');
    //             }
    //             if($purchaseOrder)
    //             {
    //                 savePOEntry($entry, $purchaseOrder->relQuotation->supplier_id, $purchaseOrder->id, 'product-delivery');
    //             }

    //         }elseif (!$project && count($ledgerItems) == 0) {
    //             DB::rollback();
    //             return $this->backWithError('Product ledger head not found!');
    //         }

    //         DB::commit();
    //         return $this->backWithSuccess('Requisition Delivery Successfully');

    //     }catch (Throwable $th){
    //         DB::rollback();
    //         return $this->backWithError($th->getMessage());
    //     }
    // }

    /**
    * Store Requistion delivery data.
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

    // public function storeRequisitionDelivery($request){
    //     $refNo = $request->reference_no;
    //     if(Requisition::where('reference_no',$request->reference_no)->exists())
    //     {
    //         $parts = explode('-', $refNo);
    //         $lastPart = (int)end($parts);
    //         $lastPart++;
    //         $incrementedLastPart = sprintf("%0".strlen(end($parts))."d", $lastPart);
    //         $parts[count($parts) - 1] = $incrementedLastPart;
    //         $refNo = implode('-', $parts);
    //     }
    //     return RequisitionDelivery::create([
    //         'requisition_id'=>$request->requisition_id,
    //         'reference_no'=>$refNo,
    //         'delivery_date'=>date('Y-m-d',strtotime($request->delivery_date)),
    //         'note'=>$request->note,
    //         'delivery_by'=>Auth::user()->id,
    //         'created_by'=>Auth::user()->id,
    //     ]);
    // }

    /**
    * Update inventory & log.
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */

    public function updateInventoryAndLog($request,$product,$deliveryQty,$warehouseId,$reference_no='',$requisition){

        //Update Inventory Summary
        $InventorySummary = InventorySummary::where([
            'product_id'=>$product->id
        ])->first();

        $totalPrice = (($InventorySummary->qty)-($deliveryQty))*$InventorySummary->unit_price;
        $InventorySummary->qty = ($InventorySummary->qty)-($deliveryQty);
        $InventorySummary->total_price = $totalPrice;
        $InventorySummary->status = 'active';
        $InventorySummary->save();

        //Update Inventory details
        $InventoryDetails = InventoryDetails::where([
            'category_id'=>$product->category_id,
            'product_id'=>$product->id,
            'warehouse_id'=>$warehouseId,
            'hr_unit_id'=>auth()->user()->employee->as_unit_id,
        ])->first();

        if ($deliveryQty>(isset($InventoryDetails->qty) ? $InventoryDetails->qty : 0)){
            return false;
        }

        $totalPriceOfInventoryDetails = (($InventoryDetails->qty)-($deliveryQty))*$InventoryDetails->unit_price;
        $InventoryDetails->qty = $InventoryDetails->qty-$deliveryQty;
        $InventoryDetails->total_price = $totalPriceOfInventoryDetails;
        $InventoryDetails->status = 'active';
        $InventoryDetails->save();

        //Add Trace on Invetory Logs/Transection Table
        $InventoryLogs = new InventoryLogs();
        $InventoryLogs->category_id = $product->category_id;
        $InventoryLogs->product_id = $product->id;
        $InventoryLogs->warehouse_id = $warehouseId;
        $InventoryLogs->hr_unit_id = isset(auth()->user()->employee->as_unit_id)?auth()->user()->employee->as_unit_id:null;
        $InventoryLogs->unit_price = $InventoryDetails->unit_price;
        $InventoryLogs->qty = $deliveryQty;
        $InventoryLogs->total_price = ($deliveryQty*$InventoryDetails->unit_price);
        $InventoryLogs->reference = $reference_no;
        $InventoryLogs->status = 'active';
        $InventoryLogs->type = 'out';
        $InventoryLogs->save();
        return true;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function purchaseDepartment(Request $request)
    {
        // dd($request->all());
        $response = [];

        if(isset($request->dept_status))
        {
            $requisition=Requisition::where(['id'=>$request->requisition_id,'status'=>0,'approved_id'=>1,'is_send_to_rfp'=>'no','delivery_status'=>'processing'])->first();
        }else{
            $requisition=Requisition::where(['id'=>$request->requisition_id,'status'=>1,'approved_id'=>1,'is_send_to_rfp'=>'no','delivery_status'=>'processing'])->first();
        }

        //Start transaction
        DB::beginTransaction();

        try {
            if(count((array)$requisition)>0)
            {
                $requisition->is_send_to_rfp = 'yes';
                if(isset($request->dept_status))
                {
                    $requisition->status = $request->status;
                    $requisition->dept_status = $request->dept_status;
                    $requisition->pmd_user_id = $request->pmd_user_id ?? null;
                    $requisition->admin_remark = $request->admin_remarks;
                }
                $requisition->save();
                //Tracking
                RequisitionTracking::storeRequisitionTracking($requisition->id,'processing');
                //Set Notification
                $message= '<span class="notification-links" data-src="'.route('pms.store-manage.store.inventory.compare',$requisition->id).'" data-title="Requisition Details">Reference No:'.$requisition->reference_no.'.Watting for Procurement/Purchase.</span>';

                CreateOrUpdateNotification('', isset($request->dept_status) && $request->dept_status == 2 ? $requisition->pmd_user_id : getManagerInfo('Purchase-Department'),$message,'unread','sent-to-purchase','');
                //Commit data
                DB::commit();

                $response['result'] = 'success';
                $response['message'] = 'Successfully Send to Purchase Department!!';
            }else{
                $response['result'] = 'error';
                $response['message'] = 'Data not found.!!';
            }

        }catch (\Throwable $th){
            //If process has any problem then rollback the data
            DB::rollback();
            $response['result'] = 'error';
            $response['message'] = $th->getMessage();
        }

        return $response;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function changeActionToRFP(Request $request)
    {
        $response = [];

        $requisition=Requisition::where(['id'=>$request->requisition_id,'status'=>1,'approved_id'=>1,'is_send_to_rfp'=>'no','delivery_status'=>'partial-delivered'])->first();

        //Start transaction
        DB::beginTransaction();

        try {
            if(count((array)$requisition)>0)
            {
                $requisition->is_send_to_rfp = 'yes';
                $requisition->request_status = 'rfp';
                $requisition->save();
                //Tracking
                RequisitionTracking::storeRequisitionTracking($requisition->id,'processing');

                $message= '<span class="notification-links" data-src="'.route('pms.store-manage.store.inventory.compare',$requisition->id).'" data-title="Requisition Details">Reference No:'.$requisition->reference_no.'.Watting for Procurement/Purchase.</span>';


                CreateOrUpdateNotification('',getManagerInfo('Purchase-Department'),$message,'unread','send-to-purchase','');
                //Commit data
                DB::commit();

                $response['result'] = 'success';
                $response['message'] = 'Successfully Send to Purchase Department!!';
            }else{
                $response['result'] = 'error';
                $response['message'] = 'Allready generated once!!';
            }

        }catch (\Throwable $th){
            //If process has any problem then rollback the data
            DB::rollback();
            $response['result'] = 'error';
            $response['message'] = $th->getMessage();
        }

        return $response;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function deliveredListHeaderColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['unit', 'unit', 'text-center'],
            ['department', 'department', 'text-center'],
            ['requisition_date', 'requisition_date', 'text-center'],
            ['delivered_date', 'delivered_date', 'text-center'],
            ['requisition_reference', 'requisition_reference', 'text-center'],
            ['delivered_reference', 'delivered_reference', 'text-center'],
            ['category', 'category', 'text-left'],
            ['sub_category', 'sub_category', 'text-left'],
            ['product', 'product', 'text-left'],
            ['qty', 'qty', 'text-left'],
            ['options', 'options', 'text-center','width:15%']
        );
    }

    public function deliveredList()
    {
        try{
            $from_date = request()->has('from_date') ? request()->get('from_date') : date('Y-m-01');
            $to_date = request()->has('to_date') ? request()->get('to_date') : date('Y-m-d');

            $deliveredRequisitions = RequisitionDeliveryItem::orderBy('id','desc')
            ->with([
                'relRequisitionDelivery.relRequisition.relUsersList.employee.unit',
                'relRequisitionDelivery.relRequisition.relUsersList.employee.department',
                'product.category.category'
            ])
            ->whereIn('warehouse_id', Auth::user()->relUsersWarehouse->pluck('id')->all())
            ->when($from_date, function($query) use($from_date){
                return $query->whereHas('relRequisitionDelivery',function($query) use($from_date){
                    return $query->whereDate('delivery_date', '>=',$from_date);
                });
            })
            ->when($to_date, function($query) use($to_date){
                return $query->whereHas('relRequisitionDelivery',function($query) use($to_date){
                    return $query->whereDate('delivery_date', '<=',$to_date);
                });
            });

            if (request()->ajax()) {
                return DataTables::of($deliveredRequisitions)
                    ->addIndexColumn()
                    ->addColumn('unit', function($delivery){
                        return isset($delivery->relRequisitionDelivery->relRequisition->relUsersList->employee->unit->hr_unit_short_name)?$delivery->relRequisitionDelivery->relRequisition->relUsersList->employee->unit->hr_unit_short_name:'';
                    })
                    ->filterColumn('unit', function ($query, $keyword) {
                        return $query->whereHas('relRequisitionDelivery.relRequisition.relUsersList.employee.unit', function ($query) use($keyword) {
                            $query->where('hr_unit_short_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('department', function($delivery){
                        return isset($delivery->relRequisitionDelivery->relRequisition->relUsersList->employee->department->hr_department_name)?$delivery->relRequisitionDelivery->relRequisition->relUsersList->employee->department->hr_department_name:'';
                    })
                    ->filterColumn('department', function ($query, $keyword) {
                        return $query->whereHas('relRequisitionDelivery.relRequisition.relUsersList.employee.department', function ($query) use($keyword) {
                            $query->where('hr_department_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('requisition_date', function($delivery){
                        return isset($delivery->relRequisitionDelivery->relRequisition->requisition_date)? date('d-m-Y',strtotime($delivery->relRequisitionDelivery->relRequisition->requisition_date)):'';
                    })
                    ->filterColumn('requisition_date', function ($query, $keyword) {
                        return $query->whereHas('relRequisitionDelivery.relRequisition', function ($query) use($keyword) {
                            $query->where('requisition_date', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('delivered_date', function($delivery){
                        return isset($delivery->relRequisitionDelivery->delivery_date)? date('d-m-Y',strtotime($delivery->relRequisitionDelivery->delivery_date)):'';
                    })
                    ->filterColumn('delivered_date', function ($query, $keyword) {
                        return $query->whereHas('relRequisitionDelivery', function ($query) use($keyword) {
                            $query->where('delivery_date', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('requisition_reference', function($delivery){
                        return '<a href="javascript:void(0)" data-id="'.$delivery->relRequisitionDelivery->relRequisition->id.'" class="btn btn-link m-1 rounded" onclick="requisitionview($(this))">'.( isset($delivery->relRequisitionDelivery->relRequisition->reference_no)?$delivery->relRequisitionDelivery->relRequisition->reference_no:'').'</a>';
                    })
                    ->filterColumn('requisition_reference', function ($query, $keyword) {
                        return $query->whereHas('relRequisitionDelivery.relRequisition', function ($query) use($keyword) {
                            $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('delivered_reference', function($delivery){
                        return isset($delivery->relRequisitionDelivery->reference_no)?$delivery->relRequisitionDelivery->reference_no:'';
                    })
                    ->filterColumn('delivered_reference', function ($query, $keyword) {
                        return $query->whereHas('relRequisitionDelivery', function ($query) use($keyword) {
                            $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('delivered_reference', function($delivery){
                        return isset($values->product->category->category->name)?$values->product->category->category->name:'';
                    })
                    ->filterColumn('delivered_reference', function ($query, $keyword) {
                        return $query->whereHas('relRequisitionDelivery', function ($query) use($keyword) {
                            $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('category', function($delivery){
                        return isset($delivery->product->category->category->name)?$delivery->product->category->category->name:'';
                    })
                    ->filterColumn('category', function ($query, $keyword) {
                        return $query->whereHas('product.category.category', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('sub_category', function($delivery){
                        return isset($delivery->product->category->name)?$delivery->product->category->name:'';
                    })
                    ->filterColumn('sub_category', function ($query, $keyword) {
                        return $query->whereHas('product.category', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('product', function($delivery){
                        return isset($delivery->product->name)?$delivery->product->name:'';
                    })
                    ->filterColumn('product', function ($query, $keyword) {
                        return $query->whereHas('product', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('qty', function($delivery){
                        return number_format($values->delivery_qty, 0);
                    })
                    ->filterColumn('qty', function ($query, $keyword) {
                        $query->where('delivery_qty', 'LIKE', '%'.$keyword.'%');
                    })
                    ->addColumn('options', function($delivery){
                        if($delivery->status=='pending' || $delivery->status=='acknowledge'){
                            return '<div class="btn-group">
                                        <button class="btn dropdown-toggle" data-toggle="dropdown">
                                            <span id="statusName'.$delivery->id.'">'.ucfirst($delivery->status).'</span>
                                        </button>
                                        <ul class="dropdown-menu">
                                           <li id="hideBtn'.$delivery->id.'"><a href="javascript:void(0)" onclick="storedeliveredAcknowledge($(this))" data-id="'.$delivery->id.'" title="Delivered"><i class="la la-check"></i>&nbsp;Delivered</a>
                                           </li>
                                       </ul>
                                   </div>';
                        }else{
                            return 'Delivered';
                        }
                    })
                    ->rawColumns(['requisition_reference', 'options'])
                    ->toJson();
            }

            return view('pms.backend.pages.store.store-delivered-requisition-list', [
                'title' => "Deliverd Order List",
                'from_date' => $from_date,
                'to_date' => $to_date,
                'headerColumns' => $this->deliveredListHeaderColumns(),
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
    * Delivered requistion acknowledge.
    *
    * @return \Illuminate\Http\Response
    */

    public function deliveredRequisitionAck(Request $request){

        $response=[];
        $warehouseIds=Auth::user()->relUsersWarehouse->pluck('id')->all();

        $deliveredRequisition = RequisitionDeliveryItem::whereIn('warehouse_id',$warehouseIds)
        ->whereNotIn('status',['delivered'])
        ->where('id',$request->id)
        ->first();

        try{

            if (isset($deliveredRequisition)) {

                $deliveredRequisition->status = 'delivered';
                $deliveredRequisition->save();

                $response['result'] = 'success';
                $response['message'] = 'Successfully Updated To Delivered.';

            }else{

                $response['result'] = 'error';
                $response['message'] = 'No Data Found';
            }

        }catch (\Throwable $th){

            $response['result'] = 'error';
            $response['message'] = $th->getMessage();
        }

        return $response;
    }

    public function deliveredRequisitionSearch(Request $request){
        $response = [];

        $fromDate=date('Y-m-d H:i:s',strtotime($request->from_date));
        $toDate=date('Y-m-d H:i:s',strtotime($request->to_date));

        $status=$request->status;

        $warehouseIds=Auth::user()->relUsersWarehouse->pluck('id')->all();

        $deliveredRequisition = RequisitionDeliveryItem::whereIn('warehouse_id',$warehouseIds)
        ->when($status, function($query) use($status){
            return $query->where('status',$status);
        })
        ->when($fromDate, function($query) use($fromDate){
            return $query->whereHas('relRequisitionDelivery',function($query) use($fromDate){
                return $query->whereDate('delivery_date', '>=',$fromDate);
            });
        })
        ->when($toDate, function($query) use($toDate){
            return $query->whereHas('relRequisitionDelivery',function($query) use($toDate){
                return $query->whereDate('delivery_date', '<=',$toDate);
            });
        })
        ->orderBy('id','DESC')
        ->paginate(30);

        try {

            if(count($deliveredRequisition)>0)
            {
                $body = View::make('pms.backend.pages.store.store-delivered-requisition-search',
                    ['deliveredRequisition'=> $deliveredRequisition]);

                $response['result'] = 'success';
                $response['body'] = $body->render();
            }else{
                $response['result'] = 'error';
                $response['message'] = 'No Data Found!!';
            }

        }catch (\Throwable $th){
            $response['result'] = 'error';
            $response['message'] = $th->getMessage();
        }

        return $response;
    }

    /**
    * Requisition delivery view.
    *
    * @return \Illuminate\Http\Response
    */

    public function requisitionDeliveryView(Request $request){
        $response = [];
        $requisition = Requisition::with('items','items.product','items.product.category')
        ->findOrFail($request->id);
        try {

            if(isset($requisition))
            {
                $body = View::make('pms.backend.pages.requisitions.show',
                    ['requisition'=> $requisition]);

                $response['result'] = 'success';
                $response['body'] = $body->render();
            }else{
                $response['result'] = 'error';
                $response['message'] = 'No Data Found!!';
            }

        }catch (\Throwable $th){
            $response['result'] = 'error';
            $response['message'] = $th->getMessage();
        }

        return $response;
    }

    public function user_list(Request $request)
    {
        $searchText = $request->search_text;
        $data = DB::table('hr_as_basic_info as u')
        ->join('hr_department as d','u.as_department_id','d.hr_department_id')
        ->where(function($q) use($searchText){
            $q->where('as_name','LIKE',"%{$searchText}%")
            ->orWhere('associate_id','LIKE',"%{$searchText}%")
            ->orWhere('hr_department_name','LIKE',"%{$searchText}%");
        })
        ->selectRaw("u.associate_id,u.as_name,CONCAT(CONCAT(CONCAT(u.as_name,' (',u.associate_id),') [',hr_department_name),']') as name,d.hr_department_id")
        ->get();
        return response()->json($data);
    }

    public function productCogsAccount(Request $request)
    {
        $products = [];
        $productType = collect($request->all())->where('is_material',1)->count() > 0 ? 'App\Models\Inventory\MrCatItem' : 'App\Models\PmsModels\Product';
        foreach ($request->all() as $key => $item) {
            $cogs_coa = CcAgCoa::where([['cc_id',$item['sub_cost_center_id'] ? $item['sub_cost_center_id'] : $item['cost_center_id']],
            ['product_id',$item['product_id']],['product_type',$productType]])->first();
            if($cogs_coa)
            {
                $products[$item['product_id']] = (int) $cogs_coa->coa_id;
            }
        }
        return response()->json($products);

    }
}

