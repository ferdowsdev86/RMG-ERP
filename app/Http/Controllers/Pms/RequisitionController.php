<?php

namespace App\Http\Controllers\Pms;

use View;
use App\User;

use Carbon\Carbon;
use App\Http\Requests;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\PmsModels\IOU;
use App\Models\PmsModels\IOUPO;
use App\Models\MyProject\Project;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Category;
use DB,Validator, Str, DataTables;
use App\Models\PmsModels\Menu\Menu;
use App\Models\PmsModels\Suppliers;
use App\Models\Merch\Supplier;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Quotations;
use Illuminate\Support\Facades\Auth;
use App\Models\MyProject\ProjectTask;
use App\Models\PmsModels\Requisition;
use Illuminate\Support\Facades\Cache;
use App\Models\MyProject\Deliverables;
use App\Models\PmsModels\Notification;
use App\Models\PmsModels\QuotationsItems;
use App\Models\PmsModels\RequisitionItem;
use App\Models\PmsModels\RequisitionType;
use App\Models\PmsModels\SupplierPayment;
use App\Exports\PMD\Project as PMDProject;
use App\Models\PmsModels\CategoryDepartment;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\RequisitionDelivery;
use App\Models\PmsModels\RequisitionNoteLogs;
use App\Models\PmsModels\RequisitionTracking;
use App\Models\PmsModels\Rfp\RequestProposal;
use App\Models\PmsModels\SupplierPaymentTerm;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\RequisitionDeliveryItem;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Rfp\RequestProposalDetails;
use App\Models\PmsModels\RequestProposalRequisitions;
use App\Models\PmsModels\InventoryModels\InventoryDetails;
use App\Models\PmsModels\Purchase\PurchaseOrderRequisition;
use App\Models\PmsModels\Rfp\RequestProposalDefineSupplier;

class RequisitionController extends Controller
{

    public function headerColumns($value='')
    {
        $row= array(
            ['SL', 'SL'],
            ['reference_no', 'reference_no', 'text-center'],
            ['requisition_date', 'requisition_date', 'text-center'],
            ['product_category', 'product_category', 'text-center'],
            ['status', 'status', 'text-center'],
            ['reference_requisition', 'reference_requisition', 'text-center'],
            ['ijo_no', 'ijo_no', 'text-center'],
            ['iou_no', 'iou_no', 'text-center'],
            ['attachment', 'attachment', 'text-center'],
            ['actions', 'actions', 'text-center','width:15%']
        );

        if(auth()->user()->hasRole('Employee') || auth()->user()->hasRole('Department-Head') || auth()->user()->hasRole('Purchase-Department')) {

        }else{
            unset($row[5]);
        }

        return $row;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {

            $status = request()->has('status') ? request()->get('status') : -1;
            $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
            $to = request()->has('to') ? request()->get('to') : date('Y-m-t');
            $category_id = request()->has('category_id') ? request()->get('category_id') : 0;
            $categoryIds = CategoryDepartment::when(isset(auth()->user()->employee->as_department_id), function($query){
                return $query->where('hr_department_id', auth()->user()->employee->as_department_id);
            })->pluck('category_id')->toArray();

            $categories = Category::doesntHave('category')
            ->whereIn('id', $categoryIds)
            ->get();
            $warehouseIds = collect(auth()->user()->relUsersWarehouse)->pluck('id')->all();
            $requisitions = Requisition::with(['items','items.product.category.category',
            'items.product.relInventorySummary',
            'purchaseOrders.purchaseOrder'])
            ->when(!auth()->user()->hasRole('Super Admin'),function($q){
                $q->where('author_id', auth()->user()->id);
            })

            ->when(strtotime($from)>0, function($query) use($from){
                return $query->whereDate('requisition_date', '>=', $from);
            })
            ->when(strtotime($to)>0, function($query) use($to){
                return $query->whereDate('requisition_date', '<=', $to);
            })
            ->when($status>=0, function($query) use($status){
                return $query->where('status', $status);
            })
            ->when($category_id>0, function($query) use($category_id){
                return $query->whereHas('items.product.category.category', function($query) use($category_id){
                    return $query->where('id', $category_id);
                });
            })
            ->when(!empty(request()->get('search_text')), function($query){
                return $query->where(function($query){
                    return $query->where('reference_no', 'LIKE', '%'.request()->get('search_text').'%')
                    ->orWhere('remarks', 'LIKE', '%'.request()->get('search_text').'%');
                });
            })
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            })
            ->whereNotIn('status', [2]);

            if (request()->ajax()) {
                return Datatables::of($requisitions)
                ->addIndexColumn()
                ->editColumn('reference_no', function($requisition){
                    return  '<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$requisition->id).'" class="btn btn-link requisition m-1 rounded showRequistionDetails" onclick="requistionDetails($(this))">'. $requisition->reference_no .'</a>';
                })
                ->addColumn('requisition_date', function($requisition){
                    return date('Y-m-d',strtotime($requisition->requisition_date));
                })
                ->filterColumn('requisition_date', function ($query, $keyword) {
                    $query->where('requisition_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('requisition_date', function ($query, $order) {
                    return $query->orderBy('requisition_date', $order);
                })
                ->addColumn('product_category', function($requisition){
                    return $requisition->type == 3 ? 'Material' : (isset($requisition->items[0]->product->category->category->name)?$requisition->items[0]->product->category->category->name:'');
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
                ->editColumn('status', function($requisition){
                    $status ='';
                    $status .='<p id="status'.$requisition->id.'">';
                    if($requisition->status==0){
                        $status.='<span class="btn btn-xs btn-warning">Pending</span>';
                    }
                    elseif($requisition->status==1){

                        $status.='<span class="btn btn-xs btn-success">Approved</span>';
                    }
                    elseif($requisition->status==2){
                        $status.='<span class="btn btn-xs btn-danger">Halt</span>';
                    }
                    elseif($requisition->status==3){
                        $status.='<span class="btn btn-xs btn-warning">Draft</span>';
                    }
                    elseif($requisition->status==4){
                        $status.='<span class="btn btn-xs btn-danger">Rejected</span>';
                    }
                    $status .='</p>';
                    return $status;
                })
                ->editColumn('reference_requisition', function($requisition){
                    return isset($requisition->reference_requisition->reference_no) ? optional($requisition->reference_requisition)->reference_no : null;
                })
                ->editColumn('ijo_no', function($requisition){
                    $ijo_no = '';
                    if(!$requisition->purchaseOrders->isEmpty())
                    {
                        foreach ($requisition->purchaseOrders as $po) {
                            $ijo_no .= optional($po->purchaseOrder)->reference_no;
                        }
                    }
                    return $ijo_no;
                })
                ->editColumn('iou_no', function($requisition){
                    $iou_no = '';
                    if(!$requisition->purchaseOrders->isEmpty())
                    {
                        foreach ($requisition->purchaseOrders as $po) {
                            if(isset($po->purchaseOrder->iou_po))
                            {
                                $iou_no .= $po->purchaseOrder->iou_po->iou->iou_code ?? 0;
                            }

                        }
                    }
                    return $iou_no;
                })
                ->addColumn('attachment', function($requisition){
                    $attachment ='';
                    if(auth()->user()->hasRole('Employee') || auth()->user()->hasRole('Department-Head') || auth()->user()->hasRole('Purchase-Department')){
                        if(!empty($requisition->attachment) && file_exists(public_path($requisition->attachment))){
                            $attachment.='<a href="'. url($requisition->attachment) .'" target="_blank" class="btn btn-xs btn-primary"><i class="las la-paperclip"></i>Attachment</a>';
                        }
                    }

                    return $attachment;
                })
                ->addColumn('actions', function($requisition) use ($warehouseIds){
                    $actions = '';

                    $actions.='<div class="btn-group">
                    <button class="btn dropdown-toggle" data-toggle="dropdown">
                    <span id="statusName'.$requisition->id.'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg></span></button>
                    <ul class="dropdown-menu">
                    <li><a href="javascript:void(0)" title="Tracking Requisition" data-src="'.route('pms.requisition.list.view.show',$requisition->id).'" class="showRequistionDetails"  onclick="requistionDetails($(this))"><i class="la la-eye"></i>View</a></li>';
                    if(in_array($requisition->status,[3,4])){
                        // $actions.='<li><a href="'. route('pms.requisition.requisition.edit',$requisition->id) .'?redirect=requisition&editor=author" title="Click Here To Edit" class="requisition-edit"><i class="la la-edit"></i>Edit</a>
                        // </li>';

                        $photo = (auth()->user()->employee->as_pic??'');
                        $additInfo = '&referrer=ERP&associateID='.auth()->user()->associate_id.'&name='.auth()->user()->name.'&photo='.url('/').$photo.'&redirect=requisition&editor=author';
                        $actions .='<li><a href="https://erpreport.fcltdbd.com/pms/requisition/update/?id='.$requisition->id.$additInfo.'"  title="Click Here To Edit" class="requisition-edit"><i class="la la-edit"></i>Edit</a></li>';
                        if($requisition->status == 3)
                        {
                            $stock_qty = 0;
                            if(count($warehouseIds) > 0)
                            {
                                $stock_qty = InventoryDetails::whereIn('warehouse_id',$warehouseIds)->where('hr_unit_id',$requisition->hr_unit_id)
                                ->whereIn('product_id',collect($requisition->items)->pluck('product_id')->unique()->all())
                                ->when($requisition->type == 3,function($q){
                                    $q->where('is_material',1);
                                })
                                ->sum('qty');
                            }
                            if($stock_qty > 0)
                            {
                                $actions.='<li><a href="'.route('pms.store-manage.store-requisition.delivery',$requisition->id).'" title="Click Here To Delivery" class="requisition-edit"><i class="las la-people-carry"></i>Confirm Delivery</a></li>';
                            }
                        }

                        $actions.='<li><a href="javascript:void(0)"  onclick="sendRequisition($(this))" class="sendRequisition" data-id="'.$requisition->id.'"
                          data-status="1" data-type="1" data-reqtype="'.$requisition->type.'" title="'.(in_array($requisition->type,[1,2]) ? 'Generate IOU and Send For Approval' : 'Click Here To Send').'">
                          '.(in_array($requisition->type,[1,2]) ? '<i class="las la-file"></i>Generate IOU' : '<i class="la la-paper-plane"></i>Send').'</a>
                        </li>';
                        // $actions.='<li>
                        // <a href="javascript:void(0)" data-role="delete" data-src="'. route('pms.requisition.requisition.destroy', $requisition->id) .'" class="text-danger deleteBtn requisition-delete" onclick="deleteBtn($(this))"><i class="las la-trash"></i>&nbsp;Delete</a>
                        // </li>';
                    }

                    $actions .= '<li><a target="__blank" href="'.route('pms.requisition.history',$requisition->id).'"><i class="la la-history" title="Requisition History"></i>Requisition History</a></li</a></li>';

                    $actions.='<li><a href="javascript:void(0)" title="Tracking Requisition" class="trackingRequistionStatus" onclick="trackingRequistionStatus($(this))" data-id="'.$requisition->id.'"><i class="la la-map"></i>Track Progress</a></li></ul></div>';
                    return $actions;
                })
                ->rawColumns(['reference_no','status','attachment', 'actions'])
                ->make(true);
            }

            return view('pms.backend.pages.requisitions.index', ['title'=>'Requisition',
                'from' => $from,'to' => $to,'category_id' => $category_id,'categories' => $categories,'headerColumns'=>$this->headerColumns()]);

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function halt()
    {
        try {

            $title = 'Halt Requisitions';

            $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
            $to = request()->has('to') ? request()->get('to') : date('Y-m-t');
            $category_id = request()->has('category_id') ? request()->get('category_id') : 0;
            $categoryIds = CategoryDepartment::when(isset(auth()->user()->employee->as_department_id), function($query){
                return $query->where('hr_department_id', auth()->user()->employee->as_department_id);
            })->pluck('category_id')->toArray();

            $categories = Category::doesntHave('category')
            ->whereIn('id', $categoryIds)
            ->get();

            $requisitions = Requisition::with(['items','items.product.category.category'])
            ->when(isset(auth()->user()->employee->as_department_id), function($query){
                return $query->where('author_id',Auth::user()->id);
            })
            ->when(strtotime($from)>0, function($query) use($from){
                return $query->whereDate('requisition_date', '>=', $from);
            })
            ->when(strtotime($to)>0, function($query) use($to){
                return $query->whereDate('requisition_date', '<=', $to);
            })

            ->when($category_id>0, function($query) use($category_id){
                return $query->whereHas('items.product.category.category', function($query) use($category_id){
                    return $query->where('id', $category_id);
                });
            })
            ->when(!empty(request()->get('search_text')), function($query){
                return $query->where(function($query){
                    return $query->where('reference_no', 'LIKE', '%'.request()->get('search_text').'%')
                    ->orWhere('remarks', 'LIKE', '%'.request()->get('search_text').'%');
                });
            })
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            })
            ->whereIn('status', [2]);

            if (request()->ajax()) {
                return Datatables::of($requisitions)
                ->addIndexColumn()
                ->editColumn('reference_no', function($requisition){
                    return  '<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$requisition->id).'" class="btn btn-link requisition m-1 rounded showRequistionDetails" onclick="requistionDetails($(this))">'. $requisition->reference_no .'</a>';
                })
                ->addColumn('requisition_date', function($requisition){
                    return date('Y-m-d', strtotime($requisition->requisition_date));
                })
                ->filterColumn('requisition_date', function ($query, $keyword) {
                    $query->where('requisition_date', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('requisition_date', function ($query, $order) {
                    return $query->orderBy('requisition_date', $order);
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
                ->editColumn('status', function($requisition){
                    $status ='';
                    $status .='<p id="status'.$requisition->id.'">';
                    if($requisition->status==0){
                        $status.='<span class="btn btn-xs btn-warning">Pending</span>';
                    }
                    elseif($requisition->status==1){

                        $status.='<span class="btn btn-xs btn-success">Approved</span>';
                    }
                    elseif($requisition->status==2){
                        $status.='<span class="btn btn-xs btn-danger">Halt</span>';
                    }
                    elseif($requisition->status==3){
                        $status.='<span class="btn btn-xs btn-warning">Draft</span>';
                    }
                    $status .='</p>';
                    return $status;
                })

                ->addColumn('attachment', function($requisition){
                    $attachment ='';
                    if(auth()->user()->hasRole('Employee') || auth()->user()->hasRole('Department-Head') || auth()->user()->hasRole('Purchase-Department')){
                        if(!empty($requisition->attachment) && file_exists(public_path($requisition->attachment))){
                            $attachment.='<a href="'. url($requisition->attachment) .'" target="_blank" class="btn btn-xs btn-primary"><i class="las la-paperclip"></i>Attachment</a>';
                        }
                    }

                    return $attachment;
                })
                ->addColumn('actions', function($requisition){
                    $actions = '';

                    $actions.='<div class="btn-group">
                    <button class="btn dropdown-toggle" data-toggle="dropdown">
                    <span id="statusName'.$requisition->id.'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg></span></button>
                    <ul class="dropdown-menu">
                    <li><a href="javascript:void(0)" title="Tracking Requisition" data-src="'.route('pms.requisition.list.view.show',$requisition->id).'" class="showRequistionDetails"  onclick="requistionDetails($(this))"><i class="la la-eye"></i> View</a></li>';
                    $actions.='<li>
                    <a href="javascript:void(0)" data-role="delete" data-src="'. route('pms.requisition.requisition.destroy', $requisition->id) .'" class="text-danger deleteBtn requisition-delete" onclick="deleteBtn($(this))"><i class="las la-trash"></i>&nbsp;Delete</a>
                    </li>';
                    $actions.='<li><a href="javascript:void(0)" title="Tracking Requisition" class="trackingRequistionStatus" onclick="trackingRequistionStatus($(this))" data-id="'.$requisition->id.'"><i class="la la-map"></i>Track Progress</a></li></ul></div>';
                    return $actions;

                })
                ->rawColumns(['reference_no','status','attachment', 'actions'])
                ->make(true);
            }

            return view('pms.backend.pages.requisitions.halt-index', ['title'=>'Requisition',
                'from' => $from,'to' => $to,'category_id' => $category_id,'categories' => $categories,'headerColumns'=>$this->headerColumns()]);

        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->employee){
            return redirect()->back();
        }

        $userList=User::select('users.name','users.id')->get();

        try {
            $task = null;
            if(request()->has('task-id')){
                $task = ProjectTask::with([
                    'subDeliverable.deliverable.project'
                ])->findOrFail(request()->get('task-id'));
            }

            $categoryId = CategoryDepartment::when(isset(auth()->user()->employee->as_department_id), function($query){
                return $query->where('hr_department_id', auth()->user()->employee->as_department_id);
            })->pluck('category_id')->toArray();

            $categories = Category::doesntHave('category')
            ->with(['subCategory'])
            ->whereIn('id', $categoryId)
            ->where([
                'is_fixed_asset' => 0,
                'is_cwip' => 0,
            ])
            ->get();
            $fixedAssetCategories = Category::doesntHave('category')
            ->with(['subCategory'])
            ->whereIn('id', $categoryId)
            ->where([
                'is_fixed_asset' => 1,
                'is_cwip' => 0,
            ])
            ->get();
            $cwipCategories = Category::doesntHave('category')
            ->with(['subCategory'])
            ->whereIn('id', $categoryId)
            ->where([
                'is_fixed_asset' => 0,
                'is_cwip' => 1,
            ])
            ->get();

            $title = 'Create Requisition';
            $requisition = null;

            $prefix = 'RQ-'.date('y', strtotime(date('Y-m-d'))).'-'.auth()->user()->employee->unit->hr_unit_short_name.'-';

            $merch_products = DB::table('mr_cat_item as i')
            ->leftJoin('mr_cat_item_uom as io','i.id','io.mr_cat_item_id')
            ->leftJoin('uom','io.uom_id','uom.id')
            ->select('i.id','i.item_name','uom.measurement_short_name as uom')
            ->get();

            // $projects = [];
            // $tasks = ProjectTask::with([
            //     'subDeliverable.deliverable.project'
            // ])
            // ->where('user_id', auth()->user()->id)
            // ->get();
            // if(isset($tasks[0])){
            //     foreach ($tasks as $task){
            //         $projects[] = $task->subDeliverable->deliverable->project;
            //     }
            // }

            // $projects = Project::whereIn("id", array_keys(collect($projects)->groupBy('id')->toArray()))->get();

            $unitId = isset(auth()->user()->employee->as_unit_id)?auth()->user()->employee->as_unit_id:null;
            $units = Unit::select('hr_unit_id','hr_unit_name')->where('hr_unit_id','<>',5)->get();
            $commercial_services = DB::table('mbmcomm.import_bill_category_types as ibct')
            ->join('pms.chart_of_accounts as coa','ibct.coa_id','coa.id')
            ->select('ibct.id','ibct.type_name as name','ibct.coa_id',DB::raw("null as amount"))
            ->where('ibct.provision_status',1)
            ->whereNotIn('ibct.id',[62,64])//62=Duty Amount,64=Terminal handling Except This Import External Charges
            ->get();

            $reqTypes = Requisition::$types;

            return view('pms.backend.pages.requisitions.create', compact('title', 'requisition', 'prefix', 'categories', 'fixedAssetCategories', 'cwipCategories',
             'unitId', 'task','commercial_services','userList','merch_products','units', 'reqTypes'));
        }catch (Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function loadProjectWiseDeliverables(Project $project = null)
    {
        $deliverables = [];
        foreach (Auth::user()->projectTask as $task){
            if ($task->subDeliverable->deliverable->project_id == $project->id){
                $deliverables[] = $task->subDeliverable->deliverable;
            }
        }
        $deliverables = array_keys(collect($deliverables)->groupBy('id')->toArray());
        $deliverables = Deliverables::whereIn("id", $deliverables)->get();

        $output = [];
        $output[] = "<option>Select One</option>";
        foreach ($deliverables as $deliverable){
            $output[] = '<option value="'.$deliverable->id.'">'.$deliverable->name.'</option>';
        }
        return response()->json(implode(',',$output));
    }

    public function loadCategoryWiseProducts($categoryId,Request $request){
        // dd(auth()->user()->employee->as_department_id);

        if ($request->has('keyword')) {

            $search = $request->keyword;

            $response='';

            $categoryIds = CategoryDepartment::when(isset(auth()->user()->employee->as_department_id), function($query){
                return $query->where('hr_department_id', auth()->user()->employee->as_department_id);
            })->pluck('category_id')->toArray();

            // dd($categoryIds);

            $categoryProducts = Product::with([
                'productUnit', 'category.category', 'attributes.attributeOption.attribute'
            ])
            ->where("name", "LIKE", "%{$search}%")
            ->where('status', 'approved')
            ->when(!empty($categoryId), function($query) use($categoryId){
                return $query->where(function($query) use($categoryId){
                    return $query->where('category_id', $categoryId);
                });
            })
            ->when($request->has('selected'), function ($query) {
                $query->whereNotIn('id', explode(',', request()->get('selected')));
            })
            ->where('is_final_asset', 0)
            ->whereIn('category_id', $categoryIds);
            if(isset($request->parent_id) && $request->parent_id != 'null'){
                $categoryProducts->whereHas('category', function($query){
                    return $query->where('parent_id', request()->get('parent_id'));
                });
            }

            if (isset($request->products_id)){
                $existedProducts = explode(',',$request->products_id);
                if(request()->has('selected')){
                    $existedProducts = array_diff($existedProducts, [request()->get('selected')]);
                }

                $categoryProducts = $categoryProducts->whereNotIn('id', $existedProducts);
            }

            $categoryProducts=$categoryProducts->limit(300)->get();

            $response .= '<select name="product_id[]" id="product_1" class="form-control select2 product" onchange="getUOM()" required>';
            $response .= '<option value="" data-uom="">Select Product</option>';
            if (!empty($categoryProducts)) {
                foreach ($categoryProducts as $data) {
                    $response.= '<option data-uom="'.($data->productUnit ? $data->productUnit->unit_name : '').'" value="' . $data->id . '" data-sub-category-id="' . $data->category_id .'" data-category-id="' . $data->category->parent_id .'" '.(request()->get('selected') == $data->id ? 'selected' : '').'>'. $data->name . ' '.getProductAttributesFaster($data).'</option>';
                }
            }else{
                $response .= "<option value=''>No Product Found!!</option>";
            }
            $response .= "</select>";

            return $response;
        };
    }

    public function loadCategoryWiseSubcategory($categoryId){
        $response = '';
        $subCategory=Category::when(!empty($categoryId), function($query) use($categoryId){
            return $query->where('parent_id',$categoryId);
        })->get();

        if (isset($subCategory) && count((array)$subCategory)>0) {
            $response .= '<option value="">--Select Subcategory--</option>';
            foreach ($subCategory as $data) {
                $response.= '<option value="'.$data->id.'">'.$data->name.'('.$data->code.')'.'</option>';
            }
        }else{
            $response .= "<option value=''>No Category Found!!</option>";
        }

        return $response;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

     protected function referenceNo($prefix,Object $project = null)
     {
        $replacements = [
            'MBM-2' => 'MBM2',
            'CEW-1' => 'CEW1',
            'FCL-1' => 'FCL1',
            'FCL-2' => 'FCL2',
            'CEW-2' => 'CEW2'
        ];
        $prefix = str_replace(array_keys($replacements), array_values($replacements), $prefix);
        if($project)
        {
            $project_requisitions = Requisition::where('project_id',$project->id)->count();
            $refNo = $prefix.str_replace(' ','_',$project->short_name).'-'.($project_requisitions > 0 ? ($project_requisitions+rand(11,99)) : 1);
        }else{
            $refNo = uniqueCode(16,$prefix,'pms.requisitions','id');
        }
        if(Requisition::where('reference_no',$refNo)->exists())
        {
            return $this->referenceNo($prefix,$project);
        }else{
            return $refNo;
        }
     }

    public function store(Request $request, $edit = false)
    {
        // dd($request->all());
        if(!in_array($request->type,[1,2,3]))
        {
            $request->validate([
                // 'remarks' => 'required',
                'hr_unit_id' => 'required',
                'product_id' => 'required',
                'product_id.*' => 'required',
            ]);
        }

        if($request->hasFile('file')){
            $this->validate($request, [
                'file' => ['max:10000'],
            ]);
        }

        DB::beginTransaction();
        try {
            // dd($request->all());
            $units = Unit::where('hr_unit_id','<>',5)->get()->keyBy('hr_unit_id')->toArray();
            $prefix = collect(explode('-',$request->prefix))->filter()->all();
            $rprefix = $prefix[0].'-'.$prefix[1].'-'.($units[$request->hr_unit_id]['hr_unit_short_name']).'-';
            if(!isset($request->project_task_id) && empty($request->project_task_id))
            {
                $refNo = $this->referenceNo($rprefix,null);
            }

            //Task Budget Validation
            $project_id = '';
            if(!in_array($request->type,[1,2,3]))
            {
                $project_task_id = ($request->approval_qty=='true') ? $request->project_task_id : (isset($request->project_task_id) ? $request->project_task_id : null);

                if($project_task_id)
                {
                    $projectTask = ProjectTask::with('subDeliverable.deliverable')->find($project_task_id);
                    $project_id = $projectTask->subDeliverable->deliverable->project_id;
                    $project = Project::find($project_id);
                    $refNo = $this->referenceNo($rprefix,$project);
                    // if(isset($projectTask->id)){
                    //     $consumptions = 0;
                    //     // dd($projectTask->requisitions[0]->items);
                    //     if(isset($projectTask->requisitions[0])){
                    //         foreach($projectTask->requisitions as $key => $this_requisition){
                    //             // dd($this_requisition->items);
                    //             $consumptions += estimatedValue($this_requisition);
                    //         }
                    //     }

                    //     $requisition_consumption = 0;
                    //     foreach ($request->qty as $key => $qty){
                    //         $requisition_consumption += Product::find($request->product_id[$key])->unit_price*$qty;
                    //     }
                    //     // dd($consumptions,$requisition_consumption);
                    //     $consumptions += $requisition_consumption;
                    //     // dd($consumptions,$projectTask->subDeliverable->budget);
                    //     if($consumptions > $projectTask->subDeliverable->budget){
                    //         return $this->backWithError('Project Budget allocation ('.$projectTask->budget.' BDT) has been exceeded for this requisition ('.$requisition_consumption.' BDT). Remaining Budget is ('.($projectTask->subDeliverable->budget > $consumptions ? $projectTask->subDeliverable->budget - $consumptions : 0).' BDT)');
                    //     }
                    // }
                    // dd($projectTask,$projectTask->subDeliverable);
                }
            }
            //Task Budget Validation
            $total_amount = 0;
            if($request->type == 0)
            {
                $total_amount = $request->total_amount;
            }elseif ($request->type == 1) {
                $total_amount = $request->stotal_amount;
                $user_due = employee_due(auth()->user()->id);
                $settings = accountDefaultSettings();
                $iou_limit = auth()->user()->iou_limit ?? 0;
                $iou_days = isset($settings['iou_days']) ? $settings['iou_days'] : 0;
                if(($total_amount+$user_due) > $iou_limit)
                {
                    $text = "Total IOU Limit is $iou_limit.";
                    if($user_due > 0)
                    {
                        $text .= " Your Previous due $user_due.";
                    }
                    $text .= "Your can create ".($iou_limit - $user_due)." amount IOU Now.";
                    return $this->backWithError($text);
                }

            }elseif ($request->type == 2) {
                $total_amount = $request->ctotal_amount;
            }elseif ($request->type == 3) {
                $total_amount = $request->ctotal_mamount;
            }

            $requisition = Requisition::create([
                'requisition'=>uniqueStringGenerator(),
                'reference_no'=>$refNo,
                'hr_unit_id'=>isset($request->hr_unit_id)?$request->hr_unit_id:null,
                'requisition_date'=>date('Y-m-d h:i',strtotime($request->requisition_date)),
                'author_id'=>($request->approval_qty=='true')?$request->author_id:Auth::user()->id,
                'project_id'=> $project_id ?? null,
                'deliverable_id' =>($request->approval_qty=='true')?$request->deliverable_id:(isset($request->deliverable_id)?$request->deliverable_id:null),
                'project_task_id' =>($request->approval_qty=='true')?$request->project_task_id:(isset($request->project_task_id)?$request->project_task_id:null),
                'type' => $request->type,
                'total_amount' => $total_amount,
                'remarks'=>$request->remarks,
                'status'=>($request->approval_qty=='true')?0:3,
                'approved_by'=>$request->type == 0?$request->approval_by:'',
            ]);
            if($request->hasFile('file')){
                $requisition->attachment = $this->fileUpload($request->file('file'), 'upload/requisition-attachments');
                $requisition->save();
            }

            if(!in_array($request->type,[1,2,3]))
            {
                foreach ($request->qty as $key=>$qty){
                    $requisitionItemInput[]=[
                        'requisition_id'  => $requisition->id,
                        'product_id'      => $request->product_id[$key],
                        'qty'             => $qty,
                        'requisition_qty' => ($request->approval_qty=='true')?(isset($request->old_qty[$key])?$request->old_qty[$key]:$qty):$qty,
                        'created_at'      => date('Y-m-d h:i'),
                        'created_by'      => ($request->approval_qty=='true')?$request->author_id:Auth::user()->id,
                    ];
                }
            }else{
                if(in_array($request->type,[1,2]))
                {
                    $service_product = accountDefaultSettings();
                    foreach($request->form_data as $key => $value){
                        $requisitionItemInput[] = [
                            'requisition_id'  => $requisition->id,
                            'product_id'      => $service_product['service_product_id'],
                            'qty'             => 1,
                            'requisition_qty' => 1,
                            'particulars'     => $request->type == 1 ? $value['sparticulars'] : $value['particulars'],
                            'import_bill_tc_id' => isset($value['import_bill_tc_id']) ? $value['import_bill_tc_id'] : '',
                            'amount'          => $request->type == 1 ? $value['samount'] : $value['amount'],
                            'created_at'      => date('Y-m-d h:i:s'),
                            'created_by'      => ($request->approval_qty=='true') ? $request->author_id : Auth::user()->id,
                        ];
                    }
                }elseif (in_array($request->type,[3])) {
                    foreach($request->form_data as $key => $value){
                        $requisitionItemInput[] = [
                            'requisition_id'  => $requisition->id,
                            'product_id'      => $value['material_id'],
                            'price'           => $value['mprice'],
                            'qty'             => $value['mqty'],
                            'requisition_qty' => $value['mqty'],
                            'uom'             => $value['muom'],
                            'amount'          => $value['mamount'],
                            'created_at'      => date('Y-m-d h:i:s'),
                            'created_by'      => ($request->approval_qty=='true') ? $request->author_id : Auth::user()->id,
                        ];
                    }
                }

            }
            RequisitionItem::insert($requisitionItemInput);

            RequisitionTracking::storeRequisitionTracking($requisition->id,'pending');

            //Insert notes logging
            RequisitionNoteLogs::create([
                'requisition_id' => $requisition->id,
                'notes'          => $request->remarks,
                'type'           => ($request->approval_qty=='true') ? 'department-head' : 'requisition',
            ]);

            //Tracking
            DB::commit();

            if ($edit==false){
                if(isset($request->where_to_go) && $request->where_to_go == 'back'){
                    return $this->backWithSuccess($refNo.' Requisition has been successfully created');
                }
                return $this->redirectBackWithSuccess($refNo.' Requisition has been successfully created','pms.requisition.requisition.index');
            }else{
                return $requisition;
            }
        } catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Requisition  $requisition
     * @return \Illuminate\Http\Response
     */
    public function show(Requisition $requisition)
    {
        try {
            $title = 'Requisition Show';
            $requisition = Requisition::with('items','items.product','items.product.category','projectTask')->findOrFail($requisition->id);

            return view('pms.backend.pages.requisitions.show', compact('title','requisition'));
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function showRequisition($id)
    {
        try {

            $title = 'Requisition Show';
            $requisition = Requisition::with([
                'projectTask.subDeliverable.deliverable.project',
                'items.product.category.category',
                'items.product.productUnit',
                'items.product.attributes.attributeOption.attribute',
                'relUsersList.employee.location',
                'relUsersList.employee.department',
                'relUsersList.employee.unit',
                'Unit',
                'items.material',
                'reference_requisition',
                'items.mconTradingItems'
            ])->findOrFail($id);
            
            $req_items = [];
            foreach($requisition->items as $key => $item){
                $item_name = isset($item->product->name) ? $item->product->name : '';
                $product_id = isset($item->product->id) ? $item->product->id : '';
                $item_category = isset($item->product->category->name)?$item->product->category->name:'';
                $uom = isset($item->product->productUnit->unit_name)?$item->product->productUnit->unit_name:'';
                $attributes = getProductAttributesFaster($item->product);
                $requisition_qty = $item->requisition_qty;
                $delivery_qty = $item->delivery_qty;
                $qty = $item->qty;
                
                if($requisition->type == 5){
                    $item_name = isset($item->mconTradingItems->name) ? $item->mconTradingItems->name : '';
                    $product_id = isset($item->mconTradingItems->id) ? $item->mconTradingItems->id : '';
                    $item_category = isset($item->mconTradingItems->category->name) ? $item->mconTradingItems->category->name : '';
                    $uom = isset($item->mconTradingItems->unit) ? $item->mconTradingItems->unit : '';
                    $attributes = "";
                    $requisition_qty = $item->requisition_qty;
                    $delivery_qty = $item->delivery_qty;
                    $qty = $item->qty;
                }

                $req_items[] = (object) [
                    'product_id' => $product_id,
                    'name' => $item_name.' '.$attributes,
                    'category' => $item_category,
                    'uom' => $uom,
                    'requisition_qty' => $requisition_qty ?? 0,
                    'delivery_qty' => $delivery_qty ?? 0,
                    'qty' => $qty ?? 0
                ];
            }
            // dd($req_items);
            $warehouseIds = collect(auth()->user()->relUsersWarehouse)->pluck('id')->all();
            $product_stock = collect([]);
            if(count($warehouseIds) > 0)
            {
                $product_stock = InventoryDetails::whereIn('warehouse_id',$warehouseIds)->where('hr_unit_id',$requisition->hr_unit_id)
                ->whereIn('product_id',collect($requisition->items)->pluck('product_id')->unique()->all())
                ->when($requisition->type == 3,function($q){
                    $q->where('is_material',1);
                })
                ->when($requisition->type == 5,function($q){
                    $q->where('mcontrading',1);
                })
                ->selectRaw("product_id,SUM(qty) as qty")
                ->get()->pluck('qty','product_id');
            }

            $body = View::make('pms.backend.pages.requisitions.show',[
                'requisition'=> $requisition,
                'title'=> $title,
                'product_stock' => $product_stock,
                'req_items' => $req_items
            ]);
            $contents = $body->render();

            if (request()->has('view')) {
                return $contents;
            }

            return response()->json($contents);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Requisition  $requisition
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $requisition = Requisition::with([
            'requisitionItems.product',
            'requisitionItems.material',
        ])
        ->when(isset(Auth::user()->employee->as_department_id) && auth()->user()->hasRole('Employee'), function($query){
            return $query->where('author_id',Auth::user()->id);
        })
        ->when(auth()->user()->hasRole('Department-Head'), function($query){
            $includeUsers = User::with('employee')->whereHas('employee',function($q){
                $q->whereIn('reporting_to',['06D027013E','09C027010E']);
            })->pluck('id')->toArray();
            array_push($includeUsers,auth()->user()->id);
            return $query->whereIn('author_id', $includeUsers);
        })
        // ->when(auth()->user()->hasRole('SBU Head'), function($query){
        //     return $query->whereIn('author_id', includeUsers());
        // })
        ->where('id',$id)
        ->first();

        if (!empty($requisition)) {
            try {
                $title = 'Requisition Update';

                $categoryId = CategoryDepartment::when(isset(auth()->user()->employee->as_department_id), function($query){
                    return $query->where('hr_department_id', auth()->user()->employee->as_department_id);
                })->pluck('category_id')->toArray();

                $categories = Category::doesntHave('category')
                ->with(['subCategory'])
                ->whereIn('id', $categoryId)
                ->where([
                    'is_fixed_asset' => 0,
                    'is_cwip' => 0,
                ])
                ->get();
                $fixedAssetCategories = Category::doesntHave('category')
                ->with(['subCategory'])
                ->whereIn('id', $categoryId)
                ->where([
                    'is_fixed_asset' => 1,
                    'is_cwip' => 0,
                ])
                ->get();
                $cwipCategories = Category::doesntHave('category')
                ->with(['subCategory'])
                ->whereIn('id', $categoryId)
                ->where([
                    'is_fixed_asset' => 0,
                    'is_cwip' => 1,
                ])
                ->get();

                $category = Category::whereHas('subCategory.products', function($query) use($requisition){
                    return $query->whereIn('id', $requisition->items->pluck('product_id')->toArray());
                })->first();
                $category_id = (isset($category->id) ? $category->id : 0);

                $projects = [];
                $tasks = ProjectTask::with([
                    'subDeliverable.deliverable.project'
                ])
                ->where('user_id', auth()->user()->id)
                ->get();
                if(isset($tasks[0])){
                    foreach ($tasks as $task){
                        $projects[] = $task->subDeliverable->deliverable->project;
                    }
                }
                $projects = Project::whereIn("id", array_keys(collect($projects)->groupBy('id')->toArray()))->get();

                $deliverables = [];
                if(isset($tasks[0])){
                    foreach ($tasks as $task){
                        if ($task->subDeliverable->deliverable->project_id == $requisition->project_id){
                            $deliverables[] = $task->subDeliverable->deliverable;
                        }
                    }
                }
                $deliverables = Deliverables::whereIn("id", array_keys(collect($deliverables)->groupBy('id')->toArray()))->get();

                $modifiedName = false;
                $task = false;
                if ($requisition->project_task_id) {
                    $task=ProjectTask::findOrFail($requisition->project_task_id);
                }
                $commercial_services = DB::table('mbmcomm.import_bill_category_types as ibct')
                ->join('pms.chart_of_accounts as coa','ibct.coa_id','coa.id')
                ->select('ibct.id','ibct.type_name as name','ibct.coa_id',DB::raw("null as amount"))
                ->where('ibct.provision_status',1)
                ->whereNotIn('ibct.id',[62,64])//62=Duty Amount,64=Terminal handling Except This Import External Charges
                ->get();
                $merch_products = DB::table('mr_cat_item as i')
            ->leftJoin('mr_cat_item_uom as io','i.id','io.mr_cat_item_id')
            ->leftJoin('uom','io.uom_id','uom.id')
            ->select('i.id','i.item_name','uom.measurement_short_name as uom')
            ->get();
            $units = Unit::select('hr_unit_id','hr_unit_name')->where('hr_unit_id','<>',5)->get();
                return view('pms.backend.pages.requisitions.edit', compact('title', 'categories', 'fixedAssetCategories', 'merch_products','cwipCategories',
                 'requisition','projects', 'deliverables', 'category_id','modifiedName','task','commercial_services','units'));
            }catch (\Throwable $th){
                return $this->backWithError($th->getMessage());
            }
        }else{

            if (request()->has('redirect') && request()->get('redirect') == 'list-view'){
                return $this->redirectBackWithError('Requisition not found','pms.requisition.list.view.index');
            }else{
                return $this->redirectBackWithError('Requisition not found','pms.requisition.requisition.index');
            }
        }
    }


    public function update(Request $request, Requisition $requisition)
    {
        if($request->hasFile('edit_file')){
            $this->validate($request, [
                'edit_file' => ['max:10000'],
            ]);
        }

        //Begin db transaction.
        DB::beginTransaction();
        try {

            $total_amount = 0;
            if($request->type == 0)
            {
                $requisition->total_amount = $request->total_amount;
            }elseif ($request->type == 1) {
                $requisition->total_amount = $request->stotal_amount;
            }elseif ($request->type == 2) {
                $requisition->total_amount = $request->ctotal_amount;
            }
            if ($requisition->status==1) {
                $requisition->remarks = $request->remarks;
                if($request->hasFile('edit_file')){
                    if(!empty($requisition->attachment) && file_exists(public_path($requisition->attachment))){
                        unlink(public_path($requisition->attachment));
                    }
                    $requisition->attachment = $this->fileUpload($request->file('edit_file'), 'upload/requisition-attachments');
                }
                $requisition->save();
            }else{
                RequisitionItem::where('requisition_id',$requisition->id)->delete();

                $requisition->requisition_date = date('Y-m-d h:i:s', strtotime($request->requisition_date));

                $requisition->remarks = $request->remarks;
                if($request->hasFile('edit_file')){
                    if(!empty($requisition->attachment) && file_exists(public_path($requisition->attachment))){
                        unlink(public_path($requisition->attachment));
                    }

                    $requisition->attachment = $this->fileUpload($request->file('edit_file'), 'upload/requisition-attachments');
                }

                $requisition->save();
                if(!in_array($request->type,[1,2]))
                {
                    foreach ($request->product_id as $key => $product_id){
                        $requisitionItemInput[]=[
                            'requisition_id' => $requisition->id,
                            'product_id' => $request->product_id[$key],
                            'qty' => $request->qty[$key],
                            'requisition_qty' => (request()->has('editor') && request()->get('editor') == "boss" ? $request->old_qty[$key] : $request->qty[$key]),
                            'created_at' => date('Y-m-d h:i:s'),
                        ];
                    }
                }else{
                    if(in_array($request->type,[1,2]))
                    {
                        $service_product = accountDefaultSettings();
                        foreach($request->form_data as $key => $value){
                            $requisitionItemInput[] = [
                                'requisition_id'  => $requisition->id,
                                'product_id'      => $service_product['service_product_id'],
                                'qty'             => 1,
                                'requisition_qty' => 1,
                                'particulars'     => $request->type == 1 ? $value['sparticulars'] : $value['particulars'],
                                'import_bill_tc_id' => isset($value['import_bill_tc_id']) ? $value['import_bill_tc_id'] : '',
                                'amount'          => $request->type == 1 ? $value['samount'] : $value['amount'],
                                'updated_at'      => date('Y-m-d h:i:s'),
                                'updated_by'      => ($request->approval_qty=='true') ? $request->author_id : Auth::user()->id,
                            ];
                        }
                    }elseif (in_array($request->type,[3])) {
                        foreach($request->form_data as $key => $value){
                            $requisitionItemInput[] = [
                                'requisition_id'  => $requisition->id,
                                'product_id'      => $value['material_id'],
                                'price'           => $value['mprice'],
                                'qty'             => $value['mqty'],
                                'requisition_qty' => $value['mqty'],
                                'uom'             => $value['muom'],
                                'amount'          => $value['mamount'],
                                'updated_at'      => date('Y-m-d h:i:s'),
                                'updated_by'      => ($request->approval_qty=='true') ? $request->author_id : Auth::user()->id,
                            ];
                        }
                    }
                }

                RequisitionItem::insert($requisitionItemInput);
            }

            DB::commit();

            if (request()->has('redirect') && request()->get('redirect') == 'list-view'){
                return $this->redirectBackWithSuccess('Requisition has been successfully Updated','pms.requisition.list.view.index');
            }else{
                return $this->redirectBackWithSuccess('Requisition has been successfully Updated','pms.requisition.requisition.index');
            }

        }
        catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Requisition  $requisition
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $requisition = Requisition::find($id);
        if(!in_array($requisition->status, [0, 2, 3])){
            return response()->json([
                'success' => false,
                'message' => "Requisition cannot be deleted!"
            ]);
        }

        $requisition = Requisition::find($id);
        $delete = Requisition::find($id)->delete();
        if($delete){
            if(!empty($requisition->attachment) && file_exists(public_path($requisition->attachment))){
                unlink(public_path($requisition->attachment));
            }

            return response()->json([
                'success' => true,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "Something went wrong!"
        ]);
    }

    public function destroyItem(RequisitionItem $item)
    {
        try {
            $requisition = $item->requisition;
            $item->delete();
            if ($requisition->items->count() < 1){
                $requisition->delete();
            }
            return response()->json($requisition->items->count());
        }catch (\Throwable $th){
            return response()->json($th->getMessage());
        }
    }

    /**
     * Rfp list view.
     */
    public function userHeaderColumns($value='')
    {
        $row= array(
            ['SL', 'SL'],
            ['reference_no', 'reference_no', 'text-center'],
            ['project', 'project', 'text-center'],
            ['requisition_date', 'requisition_date', 'text-center'],
            ['product_category', 'product_category', 'text-center'],
            ['requisition_by', 'requisition_by', 'text-center'],
            ['unit', 'unit', 'text-center'],
            ['attachment', 'attachment', 'text-center'],
            ['status', 'status', 'text-center'],
            ['assign_to', 'assign_to', 'text-center'],
            ['actions', 'actions', 'text-center']
        );
        return $row;
    }

    public function requisitionListView(Request $request)
    {
        try {
            $title = 'User Requisition List';
            $status = request()->has('status') ? request()->get('status') : -1;
            $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
            $to = request()->has('to') ? request()->get('to') : date('Y-m-t');
            $category_id = request()->has('category_id') ? request()->get('category_id') : 0;
            $author_id = request()->has('author_id') ? request()->get('author_id') : 0;

            $categories = Category::doesntHave('category')
            ->whereHas('departmentsList', function($query){
                return $query->whereIn('hr_department_id', auth()->user()->priorities->pluck('hr_department_id')->toArray());
            })
            ->get();

            $includeUsers = includeUsers();

            $requisitionUserLists = Requisition::whereIn('author_id', $includeUsers)
            ->join('users','users.id','=','requisitions.author_id')
            ->groupBy('requisitions.author_id')
            ->get(['users.id','users.name']);

            $data = [
                'title'=>'Requisition',
                'requisitionUserLists' => $requisitionUserLists,
                'from' => $from,
                'to' => $to,
                'status' => $status,
                'category_id' => $category_id,
                'author_id' => $author_id,
                'categories' => $categories,
                'headerColumns' => $this->userHeaderColumns()
            ];

            $requisitions = Requisition::with(['items','items.product.category.category','relUsersList','relUsersList.employee.unit','project','assignTo'])
            ->when(auth()->user()->hasRole('PMD Head'),function($q){
                $q->where('project_id','>',0);
            })
            ->where(function($q) use ($includeUsers){
                $q->whereIn('author_id', $includeUsers)->orWhereIn('approved_by',[auth()->user()->id]);
            })
            ->when(strtotime($from)>0, function($query) use($from){
                return $query->whereDate('requisition_date', '>=', $from);
            })
            ->when(strtotime($to)>0, function($query) use($to){
                return $query->whereDate('requisition_date', '<=', $to);
            })
            ->when($status>=0, function($query) use($status){
                return $query->where('status', $status);
            })
            ->when($author_id>0, function($query) use($author_id){
                return $query->where('author_id',$author_id);
            })
            ->when($category_id>0, function($query) use($category_id){
                return $query->whereHas('items.product.category.category', function($query) use($category_id){
                    return $query->where('id', $category_id);
                });
            })
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            })
            ->whereNotIn('status', [3,4]);

            if (request()->ajax()) {
                return Datatables::of($requisitions)
                ->addIndexColumn()
                ->editColumn('reference_no', function($requisition){
                    return  '<a href="javascript:void(0)" style="text-decoration:none;" data-src="'.route('pms.requisition.list.view.show',$requisition->id).'" class="text-primary requisition m-1 rounded showRequistionDetails" onclick="requistionDetails($(this))">'. $requisition->reference_no .'</a>';
                })
                ->addColumn('project', function($requisition){
                    return optional($requisition->project)->short_name;
                })
                ->editColumn('requisition_date', function($requisition){
                    return date('Y-m-d',strtotime($requisition->requisition_date));
                })
                ->orderColumn('requisition_date', function ($query, $order) {
                    return $query->orderBy('requisition_date', $order);
                })
                ->addColumn('assign_to', function ($requisition) {
                    return $requisition->dept_status == 1 ? 'Purchase Dept.' : optional($requisition->assignTo)->name;
                })
                ->addColumn('product_category', function($requisition){
                    return isset($requisition->items[0]->product->category->category->name)?$requisition->items[0]->product->category->category->name:'';
                })
                ->filterColumn('product_category', function ($query, $keyword) {
                    return $query->whereHas('items.product.category.category', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->filterColumn('assign_to', function ($query, $keyword) {
                    return $query->whereHas('assignTo', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->filterColumn('project', function ($query, $keyword) {
                    // return $query->whereHas('items.product.category.category', function ($query) use($keyword) {
                    //     $query->where('name', 'LIKE', '%'.$keyword.'%');
                    // });
                    return $query->whereHas('project',function($query) use ($keyword){
                            $query->where('short_name','LIKE','%'.$keyword.'%');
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
                ->addColumn('requisition_by', function($requisition){
                    return isset($requisition->relUsersList->name)? $requisition->relUsersList->name :'';
                })
                ->filterColumn('requisition_by', function ($query, $keyword) {
                    return $query->whereHas('relUsersList', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('requisition_by', function ($query, $order) {
                    return pleaseSortMe($query, $order, User::select('name')
                        ->whereColumn('users.id', 'requisitions.author_id')
                    );
                })
                ->addColumn('unit', function($requisition){
                    return isset($requisition->relUsersList->employee->unit->hr_unit_short_name)?$requisition->relUsersList->employee->unit->hr_unit_short_name:'';
                })
                ->filterColumn('unit', function ($query, $keyword) {
                    return $query->whereHas('relUsersList.employee.unit', function ($query) use($keyword) {
                        $query->where('hr_unit_short_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('unit', function ($query, $order) {
                    return pleaseSortMe($query, $order, \App\User::select('hr_unit.hr_unit_short_name')
                        ->join('hr_as_basic_info', 'hr_as_basic_info.associate_id', '=', 'users.associate_id')
                        ->join('hr_unit', 'hr_unit.hr_unit_id', '=', 'hr_as_basic_info.as_unit_id')
                        ->whereColumn('users.id', 'requisitions.author_id')
                    );
                })
                ->addColumn('attachment', function($requisition){
                    $attachment ='';
                    if(auth()->user()->hasRole('Employee') || auth()->user()->hasRole('Department-Head') || auth()->user()->hasRole('Purchase-Department')){
                        if(!empty($requisition->attachment) && file_exists(public_path($requisition->attachment))){
                            $attachment.='<a href="'. url($requisition->attachment) .'" target="_blank" class="btn btn-xs btn-primary"><i class="las la-paperclip"></i>Attachment</a>';
                        }
                    }
                    return $attachment;
                })
                ->editColumn('status', function($requisition){
                    $status ='';

                    if($requisition->status==0){
                        $status.='<span class="btn btn-xs btn-warning">Pending</span>';
                    }
                    elseif($requisition->status==1){

                        $status.='<span class="btn btn-xs btn-success">Acknowledge</span>';
                    }
                    elseif($requisition->status==2){
                        $status.='<span class="btn btn-xs btn-danger">Halt</span>';
                    }
                    $status .='</p>';
                    return $status;
                })
                ->addColumn('actions', function($values){
                    $actions = '';

                    $actions.='<div class="btn-group"><button class="btn dropdown-toggle" data-toggle="dropdown"><span id="statusName'.$values->id.'"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg></span></button><ul class="dropdown-menu">';

                    if($values->is_send_to_rfp=='no'){
                        if($values->status !=0 && auth()->user()->hasPermissionTo('pending')){
                            $actions.='<li><a href="javascript:void(0)" title="Click Here To Pending" class="requisitionApprovedBtn" data-id="'.$values->id.'" onclick="requisitionApprovedBtn($(this))"  data-data="pending" data-status="0"><i class="la la-pause"></i>Pending</a></li>';
                        }
                        // $actions .='<li><a href="'.route('pms.requisition.requisition.edit',$values->id).'?redirect=list-view&editor=boss" title="Click Here To Edit"><i class="la la-edit"></i>Edit</a></li>';
                        $photo = (auth()->user()->employee->as_pic??'');
                        $additInfo = '&referrer=ERP&associateID='.auth()->user()->associate_id.'&name='.auth()->user()->name.'&photo='.url('/').$photo.'&redirect=list-view&editor=boss';
                        $actions .='<li><a href="https://erpreport.fcltdbd.com/pms/requisition/update/?id='.$values->id.$additInfo.'" title="Click Here To Edit"><i class="la la-edit"></i>Edit</a></li>';
                        if($values->status !=1 && !$values->project_task_id){
                            if(auth()->user()->hasPermissionTo('requisition-acknowledge')){
                                $actions.='<li><a href="javascript:void(0)" title="Click Here To Acknowledge" class="requisitionApprovedBtn" onclick="requisitionApprovedBtn($(this))" data-id="'.$values->id.'" data-data="acknowledged" data-status="1"><i class="la la-check"></i>Acknowledge</a></li>';
                            }
                        }
                        if(auth()->user()->hasPermissionTo('halt')){
                            if($values->status != 2){
                                $actions .='<li><a href="javascript:void(0)" title="Click Here To Halt" class="requisitionApprovedBtn" onclick="requisitionApprovedBtn($(this))" data-data="halt" data-id="'.$values->id.'" data-status="2"><i class="la la-ban"></i>Halt</a></li>';
                            }
                            if($values->status != 2){
                                $actions .='<li><a href="javascript:void(0)" title="Click Here To Reject" class="requisitionApprovedBtn" onclick="requisitionApprovedBtn($(this))" data-data="reject" data-id="'.$values->id.'" data-status="4"><i class="las la-times-circle"></i>Reject</a></li>';
                            }
                        }
                    }
                    if($values->project_task_id && $values->is_send_to_rfp=='no')
                    {
                        $actions .='<li><a class="text-primary" onclick="distributeRFP('.$values->id.')"  data-id="'.$values->id.'"  title="Send To procurement"><i class="las la-paper-plane"></i>Send To Procurement</a></li>';
                    }else{
                        if(auth()->user()->hasPermissionTo('send-to-rfp') && $values->is_send_to_rfp=='no'){
                            $actions .='<li><a class="sendToPurchaseDepartment" data-src="'.route('pms.store-manage.send.to.purchase.department').'" onclick="sendToPurchaseDepartment($(this))"  data-id="'.$values->id.'"  title="Send To procurement">Send To Procurement</a></li>';
                        }
                    }


                    $actions.='<li><a href="javascript:void(0)" title="Tracking Requisition" class="trackingRequistionStatus" onclick="trackingRequistionStatus('.$values->id.')" ><i class="la la-map"></i>Track Progress</a></li>';

                     $actions .= '<li><a target="__blank" href="'.route('pms.requisition.history',$values->id).'"><i class="la la-history" title="Requisition History"></i>Requisition History</a></li</a></li>';


                    $actions.='</ul></div>';
                    return $actions;

                })
                ->rawColumns(['reference_no','status','attachment', 'actions'])
                ->make(true);
            }
            $data['users'] = User::whereHas('employee',function($q){
                $q->where('as_department_id',auth()->user()->employee->as_department_id);
            })->get();
            return view('pms.backend.pages.requisitions.requisition-list-index', $data);
        }catch (Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Rfp list view serarch.
     * Search between from and to date and also user can search by employee
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    function needtokeep(){
        $requistions=Requisition::when(isset(Auth::user()->employee->as_department_id), function($query){
            return $query->whereHas('relUsersList.employee',function($query){
                return $query->where('as_department_id',Auth::user()->employee->as_department_id);
            });
        })
        ->where('status',0)
        ->get();

        $requistion_data = [];
        foreach ($requistions as $requistion){
            $tp=0;
            foreach ($requistion->items as $item){
                $tp += ($item->product->unit_price * $item->qty);
            };
            $requistion->total_price = $tp;
            foreach (Auth::user()->relApprovalRange as $range){
                if ($range->min_amount <= $requistion->total_price && $range->max_amount >= $requistion->total_price){
                    $requistion_data[] = $requistion;
                }
            }
        }
        return $this->paginate($requistion_data, 30);
    }
    /**
     * Rfp list view.
     * Change requisiton status (Approve and rejected)
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function toggleRequisitionStatus(Request $request)
    {
        DB::beginTransaction();
        try {

            $requisition = Requisition::with(['requisitionItems','relUsersList','unit'])->where('id',$request->id)->first();

            if(isset($requisition->id)){
                $newStatus = $request->status;
                $newText = $newStatus == 1 ? 'Acknowledge' : (($newStatus == 2)? 'Halt' : 'Pending');
                $newApproved = $newStatus == 1 ? 1:(($newStatus == 2)? 1 : Null);
                $newMessage= $newStatus == 1 ? 'Succesfully Updated To Acknowledgement' : (($newStatus == 2)? 'Succesfully Updated To Halt' : (($newStatus == 0)? 'Succesfully Send to '.(auth()->user()->hasRole('Department-Head') ? 'SBU head' : (auth()->user()->hasRole('SBU Head') ? 'Management' : 'Department head')):'Succesfully Updated To Pending'));
                if($requisition->project_task_id)
                {
                    $update = $requisition->update([
                        'status' => 0,
                        'approved_id' => $newApproved,
                        'admin_remark' => $request->admin_remark,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'updated_by' => Auth::user()->id
                    ]);
                }else{
                    $update = $requisition->update([
                        'status' => $newStatus,
                        'approved_id' => $newApproved,
                        'admin_remark' => $request->admin_remark,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'is_send_to_rfp' => $newStatus == 1 ? (!in_array($requisition->type,[1,2]) ? 'no' : 'yes') : 'no',
                        'delivery_status' =>  $newStatus == 1 ? (!in_array($requisition->type,[1,2]) ? 'processing' : 'rfp') : 'processing',
                        'updated_by' => Auth::user()->id,
                       // 'approved_by' => Auth::user()->id

                     ]);
                }


                if($newStatus==1)
                {
                    if (!in_array($requisition->type,[1,2])) {

                        RequisitionTracking::storeRequisitionTracking($requisition->id,'approved');
                        if($requisition->project_task_id)
                        {
                            RequisitionTracking::storeRequisitionTracking($requisition->id,'pending');
                            $message= '<span class="notification-links" data-src="'.route('pms.requisition.list.view.show',$requisition->id).'" data-title="Requisition Details">Reference No:'.$requisition->reference_no.'. Watting for approval.</span>';

                            $receiver = User::role('PMD Head')->first();
                            $receiver_slug = 'send-to-department-head';
                            Requisition::find($requisition->id)->update(['approved_by' => $receiver->id]);
                            CreateOrUpdateNotification('', $receiver->id,$message, 'unread', $receiver_slug, '');
                        }else{
                            $message= '<span class="notification-links" data-src="'.route('pms.store-manage.store.inventory.compare',$requisition->id).'" data-title="Requisition Details">Reference No:'.$requisition->reference_no.'.Watting for Procurement/Delivery.</span>';
                            CreateOrUpdateNotification('',getManagerInfo('Store-Manager',$requisition->hr_unit_id),$message,'unread','send-to-store','');
                            $sendToProcurement = Requisition::with(['requisitionItems','relUsersList'])->where('id',$request->id)->first()->update([
                                'status' => 1,
                                'approved_id' => 1,
                                'is_send_to_rfp' => 'yes',
                                'delivery_status' =>  'processing',
                                'updated_at' => date('Y-m-d H:i:s'),
                                'updated_by' => Auth::user()->id,
                            ]);

                            $newMessage = 'Send To Procurement';
                            $newText  = 'Approved';
                        }

                    }else
                    {
                        RequisitionTracking::storeRequisitionTracking($requisition->id,'processing');

                        $replacements = [
                            'MBM-2' => 'MBM2',
                            'CEW-1' => 'CEW1',
                            'FCL-1' => 'FCL1',
                            'FCL-2' => 'FCL2',
                            'CEW-2' => 'CEW2'
                        ];
                        $prefix = 'RP-'.date('y', strtotime(date('Y-m-d'))).'-'.str_replace(array_keys($replacements), array_values($replacements),$requisition->unit->hr_unit_short_name).'-';
                        // $prefix = str_replace(array_keys($replacements), array_values($replacements), $prefix);
                        $refNo = uniqueCode(17,$prefix,'pms.request_proposals','id');
                        $requestProposal = RequestProposal::create([
                            'type' => 'direct-purchase',
                            'is_service' => $requisition->type == 3 ? 0 : 1,
                            'reference_no'=>$refNo,
                            'request_date'=>date('Y-m-d'),
                        ]);

                        $eprefix='EST-'.date('y', strtotime(date('Y-m-d'))).'-'.str_replace(array_keys($replacements), array_values($replacements),$requisition->unit->hr_unit_short_name).'-';
                        $erefNo=uniqueCode(17,$eprefix,'pms.quotations','id');
                        $supplier = Supplier::where('deletable', 'no')->first();
                        $supplier_payment_terms_id = SupplierPaymentTerm::where('supplier_id', $supplier->sup_id)->first()->id;
                        $quotation = Quotations::create([
                            'supplier_id'=>$supplier->sup_id,
                            'request_proposal_id'=>$requestProposal->id,
                            'reference_no'=>$erefNo,
                            'quotation_date'=>date('Y-m-d'),
                            'total_price'=> $requisition->total_amount,
                            'discount'=>0,
                            'vat'=>0,
                            'gross_price'=> $requisition->total_amount,
                            'status'=>'active',
                            'type'=>'direct-purchase',
                            'delivery_date' => isset($request->delivery_date) ? $request->delivery_date : date('Y-m-d'),
                            'is_approved'=> 'processing',
                            'supplier_payment_terms_id'=>$supplier_payment_terms_id,
                            'is_approved' => 'approved',
                            'is_service' => $requisition->type == 3 ? 0 : 1,
                            'is_po_generate'=>'yes',
                            'created_by' => $requisition->created_by
                        ]);

                        $pprefix = 'IJO-'.date('y', strtotime(date('Y-m-d'))).'-'.str_replace(array_keys($replacements), array_values($replacements),$requisition->unit->hr_unit_short_name).'-';
                        $pprefNo = uniqueCode(17,$pprefix,'pms.purchase_orders','id');
                        $po_data              = PurchaseOrder::create([
                            'quotation_id'    => $quotation->id,
                            'hr_unit_id'      => $requisition->hr_unit_id,
                            'reference_no'    => $pprefNo,
                            'po_date'         => date('Y-m-d h:i:s'),
                            'total_price'     => $requisition->total_amount,
                            'estimate_total_price' => $requisition->total_amount,
                            'discount'        => 0,
                            'vat'             => 0,
                            'is_send'         => 'yes',
                            'gross_price'     => $requisition->total_amount,
                            'estimate_gross_price'     => $requisition->total_amount,
                            'is_service'      => $requisition->type == 3 ? 0 : 1,
                            'created_by'      => $requisition->created_by
                        ]);

                        $quotationItemsInput = [];
                        $purchaseItemsInput = [];
                        $collectProductId = [];
                        foreach ($requisition->requisitionItems as $product){
                            $quotationItemsInput[]=[
                                'quotation_id'=>$quotation->id,
                                'product_id'=>$product->product_id,
                                'unit_price'=> $requisition->type == 3 ? $product->price : $product->amount,
                                'qty'=> $product->qty,
                                'sub_total_price'=>$product->amount,
                                'discount'=>0,
                                'discount_amount'=>0,
                                'vat_percentage'=>0,
                                'vat'=>0,
                                'total_price'=>$product->amount,
                                'created_at'=>date('Y-m-d h:i'),
                            ];
                            $purchaseItemsInput[] = [
                                'po_id' => $po_data->id,
                                'product_id' => $product->product_id,
                                'estimate_unit_price' => $requisition->type == 3 ? $product->price : $product->amount,
                                'unit_price' => $requisition->type == 3 ? $product->price : $product->amount,
                                'estimate_qty' => $product->qty,
                                'qty' => $product->qty,
                                'estimate_sub_total_price' => $product->amount,
                                'sub_total_price' => $product->amount,
                                'discount_percentage' =>0,
                                'discount' => 0,
                                'vat_percentage' => 0,
                                'vat' =>0,
                                'estimate_total_price' => $product->amount,
                                'total_price' => $product->amount,
                                'created_at'=>date('Y-m-d h:i'),
                            ];
                            $collectProductId[] = $product->product_id;
                            $requestProposalDetailsInput[]=[
                                'request_proposal_id'=>$requestProposal->id,
                                'product_id'=>$product->product_id,
                                'request_qty'=>$product->qty,
                                'qty'=>$product->qty,
                                'created_by'=>auth()->user()->id,
                                'created_at'=>date('Y-m-d h:i'),
                            ];

                            RequisitionItem::where([
                                'requisition_id' => $requisition->id,
                                'product_id' => $product->product_id
                            ])
                            ->update([
                                'purchase_qty' => $product->qty
                            ]);
                        }

                        //For update column (Is_Send) on requisition items table
                        RequisitionItem::where('requisition_id',$requisition->id)
                        ->whereIn('product_id',$collectProductId)
                        ->where('is_send','no')
                        ->update(['is_send'=>'yes']);

                        RequestProposalRequisitions::create([
                            'requisition_id' => $requisition->id,
                            'request_proposal_id' => $requestProposal->id,
                        ]);

                        RequestProposalDefineSupplier::insert([
                            'request_proposal_id'=>$requestProposal->id,
                            'supplier_id'=>$supplier->sup_id,
                        ]);
                        //Add request proposal details data
                        RequestProposalDetails::insert($requestProposalDetailsInput);
                        //Add quotation items data
                        QuotationsItems::insert($quotationItemsInput);

                        PurchaseOrderItem::insert($purchaseItemsInput);


                        $requisition->items()->whereIn('product_id', $collectProductId)->where('is_send','yes')
                        ->where('po_generate','no')
                        ->update(['po_generate'=>'yes']);


                        $uncommon = Category::doesntHave('category')->where('type', 'uncommon')
                        ->whereHas('subCategory.products', function($query) use($collectProductId){
                            return $query->where('id', $collectProductId);
                        })->count();

                        PurchaseOrderRequisition::updateOrCreate([
                            'purchase_order_id' => $po_data->id,
                            'requisition_id' => $requisition->id,
                        ],[
                            'hr_department_id' => $uncommon > 0 ? $requisition->relUsersList->employee->as_department_id : 0,
                        ]);

                        //Requisition tracking with requisiton id
                        RequisitionTracking::storeRequisitionTracking($requisition->id,'PO-Issue');
                        
                        // $quotation = Quotations::find($quotation->id);
                        // if($quotation->relSupplierPaymentTerm->type == 'paid'){
                        //     //Add Supplier Pyaments
                        //     $pay_amount = $requisition->total_amount;
                        //     if($pay_amount > 0){
                        //         $duration_date = $quotation->relSupplierPaymentTerm->day_duration;
                        //         $pay_date=date('Y-m-d h:i:s', strtotime('+'.$duration_date.' day', strtotime($po_data->po_date)));
                        //         //Payment date based on advance & due
                        //         $supplier_payment = new SupplierPayment();
                        //         $supplier_payment->supplier_id = $quotation->supplier_id;
                        //         $supplier_payment->purchase_order_id = $po_data->id;
                        //         $supplier_payment->transection_date = date('Y-m-d h:i:s');
                        //         $supplier_payment->transection_type = 'purchase';
                        //         $supplier_payment->exchange_rate_id = $quotation->exchange_rate_id;
                        //         $supplier_payment->bill_number = $po_data->reference_no;
                        //         $supplier_payment->pay_amount = $pay_amount;
                        //         $supplier_payment->pay_date = $pay_date;
                        //         $supplier_payment->bill_type = 'po-advance';
                        //         $supplier_payment->save();
                        //     }
                        // }

                        $purchaseData = PurchaseOrder::find($po_data->id);
                        if(empty($purchaseData->iou_id))
                        {
                            $user = User::with('employee')->find($requisition->created_by);
                            $department_id = $user->employee->as_department_id;
                            $unit_id = $requisition->hr_unit_id;
                            $cost_center = CostCentre::where(['hr_unit_id'=>$unit_id,'hr_department_id'=>$department_id])->first();
                            $iou_code = $this->generateIOUNO();
                            $iou = IOU::create([
                                'iou_code'=>$iou_code,
                                'iou_date' => date('Y-m-d'),
                                'total_amount' => $requisition->total_amount,
                                // 'status' => 1,
                                // 'finance_sent_dt' => date('Y-m-d H:i:s'),
                                // 'iou_approval_status' => 0,
                                // 'iou_approved_by' => auth()->user()->id,
                                'cost_center_id' => $cost_center ? $cost_center->id : null,
                                'hr_unit_id' => $requisition->hr_unit_id,
                                'employee_id' => $requisition->created_by,
                                'created_by'  =>   $requisition->created_by,
                                'is_service'  => 1,
                            ]);
                            $purchaseData->update([
                                'iou_id' => $iou->id,
                                'cost_centre_id' => $cost_center ? $cost_center->id : null
                            ]);
                            $iou_po = IOUPO::create([
                                'iou_id' => $iou->id,
                                'po_id' => $po_data->id,
                                'qty' => collect($purchaseItemsInput)->sum('qty'),
                                'amount' => $requisition->total_amount
                            ]);

                            $creator = User::with('employee')->find($requisition->created_by);
                            $message= '<span class="notification-links" data-src="'.url('pms/iou').'" data-title="Service IOU Details">IOU No:'.$iou->iou_code.'. created for your requisition no '.$requisition->reference_no.'.</span>';
                            CreateOrUpdateNotification('',$requisition->created_by,$message,'unread','iou-created','');
                            if(optional($creator->employee)->reporting_to)
                            {
                                $user = User::where('associate_id',$creator->employee->reporting_to)->first();
                                $message= '<span class="notification-links" data-src="'.url('pms/iou').'" data-title="Service IOU Details">IOU No:'.$iou->iou_code.'. created for requisition no '.$requisition->reference_no.'.</span>';
                                CreateOrUpdateNotification('',$user->id,$message,'unread','send-to-approval','');
                            }
                        }

                    }
                }

                if ($newStatus == 0) {
                    RequisitionTracking::storeRequisitionTracking($requisition->id,'pending');
                    $message= '<span class="notification-links" data-src="'.route('pms.requisition.list.view.show',$requisition->id).'" data-title="Requisition Details">Reference No:'.$requisition->reference_no.'. Watting for approval.</span>';
                    $receiver = getDepartmentHead($requisition->author_id);
                    $receiver_slug = 'send-to-department-head';
                    if(auth()->user()->hasRole('Department-Head')){
                        $receiver = getManagerInfo('SBU Head', auth()->user()->employee->as_unit_id);
                        $receiver_slug = 'send-to-sbu-head';
                    }
                    if(auth()->user()->hasRole('SBU Head')){
                        $receiver = getManagerInfo('Management');
                        $receiver_slug = 'send-to-managment';
                    }
                    CreateOrUpdateNotification('', $receiver,$message, 'unread', $receiver_slug, '');
                }
                if($update){
                    $response = [
                        'success' => true,
                        'message' => $newMessage,
                        'new_text' => $newText
                    ];

                }
            }else{
                $response = [
                    'success' => false,
                    'message' => 'Something Went Wrong!'
                ];
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $response = [
                'success' => false,
                'message' => $th->getMessage()
            ];
        }
        return response()->json($response);
    }

    private function generateIOUNO()
    {
        $iou = DB::table('pms.iou')->orderByDesc('id')->first();
        $iou_no = 'IOU-'.date('y').'-01';
        if($iou)
        {
            $iou_no = 'IOU-'.date('y').'-'.sprintf("%02d", $iou->id+1);
        }
        if(DB::table('pms.iou')->where('iou_code',$iou_no)->exists())
        {
            $this->generateIOUNO();
        }else{
            return $iou_no;
        }

    }

    public function haltRequisitionStatus(Requests\Pms\RequisitionRequest $request){

        //Find requistion
        $requisition = Requisition::findOrFail($request->id);
        try{
            //If find then update
            $requisition->update([
                'admin_remark' => $request->admin_remark,
                'status' => $request->status,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => Auth::user()->id
            ]);
            if($request->status == 2)
            {
                $message= '<span class="notification-links" data-src="'.route('pms.requisition.list.view.show',$requisition->id).'" data-title="Requisition Details">Reference No:'.$requisition->reference_no.'. Department Head Halt This Requisition..</span>';
                CreateOrUpdateNotification('',$requisition->author_id,$message,'unread','requisition','');
                RequisitionTracking::storeRequisitionTracking($requisition->id,'halt',$request->admin_remark);
                return $this->backWithSuccess('Requisition Successfully Halt');
            }elseif ($request->status == 4) {
                $message= '<span class="notification-links" data-src="'.route('pms.requisition.list.view.show',$requisition->id).'" data-title="Requisition Details">Reference No:'.$requisition->reference_no.'. Department Head Reject This Requisition..</span>';
                CreateOrUpdateNotification('',$requisition->author_id,$message,'unread','requisition','');
                RequisitionTracking::storeRequisitionTracking($requisition->id,'reject',$request->admin_remark);
                return $this->backWithSuccess('Requisition Successfully Rejected');
            }


        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
    public function showTracking(Request $request){
        try{
            $response = [];
            $requisition = Requisition::with([
                'requisitionTracking'
            ])
            ->findOrFail($request->id);
            $response = [
                'result' => 'success',
                'body' => View::make('pms.backend.pages.requisitions.tracking', [
                    'requisition' => $requisition
                ])->render()
            ];
        }catch(\Throwable $th){
            $response = [
                'result' => 'error',
                'message' => $th->getMessage()
            ];
        }

        return $response;
    }

    public  function notificationHeaderColumns($value='')
    {
       $row = array(
        ['SL', 'SL'],
        ['date', 'created_at', 'text-center','width:15%'],
        ['messages', 'messages', 'text-left'],
        ['status', 'type', 'text-center'],
        ['actions', 'actions', 'text-center action','width:15%']
    );
       return $row;
   }
   public function notificationAll()
   {
    try{

        $title="Notification";
        $notification = Notification::when(isset(Auth::user()->employee->as_department_id),function($query){
            return $query->whereHas('relUser.employee',function($query){
                return $query->where('as_department_id',Auth::user()->employee->as_department_id);
            });
        })
        ->when(!datatableOrdering(), function($query){
            return $query->orderby('id', 'desc');
        });

        $unreadNotification = Notification::where('user_id',auth()->user()->id)->where('type','unread')->count();

        if (request()->ajax()) {
            return Datatables::of($notification)
            ->addIndexColumn()
            ->editColumn('date', function($values){
                return  date('Y-m-d',strtotime($values->created_at));
            })
            ->orderColumn('date', function ($query, $order) {
                return $query->orderBy('created_at', $order);
            })
            ->editColumn('status', function($values){
                $status ='';
                $status .='<p id="type'.$values->id.'" class="type">';

                if($values->type=='read'){

                   $status.='<span class="btn btn-sm btn-success"><i class="las la-check-circle"></i></span>';
               }else{
                   $status.='<span class="btn btn-sm btn-warning"><i class="las la-inbox"></i></span>';

               }

               $status .='</p>';
               return $status;
           })
            ->addColumn('actions', function($values){
                $actions = '';
                $actions = '<p id="action'.$values->id.'" class="action">';
                if($values->type=='unread'){
                    $actions.='<div class="btn-group">
                    <button class="btn dropdown-toggle" data-toggle="dropdown">
                    <span id="statusName'.$values->id.'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16"><path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg></span></button><ul class="dropdown-menu">';

                    $actions.='<li><a href="javascript:void(0)" class="markAsRead" data-id="'.$values->id.'" onclick="markAsRead($(this))" title="Mark As Read"><i class="la la-check"></i> Mark As Read</a></li></ul></div>';
                }else{
                    $actions.='Already Read';
                }
                $actions.='</p>';
                return $actions;
            })
            ->escapeColumns([])
            ->rawColumns(['messages','status','actions'])
            ->make(true);
        }

        return view('pms.backend.pages.requisitions.notification-list', ['title'=>$title,
            'unreadNotification' => $unreadNotification,'headerColumns'=>$this->notificationHeaderColumns()]);
    }catch (\Throwable $th){
        return $this->backWithError($th->getMessage());
    }
}

public function markAsRead(Request $request)
{
    $response=[];
        //Find notification
    $notification = Notification::where('id',$request->id)->first();

    DB::beginTransaction();
    try {

        if (isset($notification)) {
            $notification->type = 'read';
            $notification->read_at = date('Y-m-d h:i:s');
            $notification->save();

            DB::commit();
            $response['result'] = 'success';
            $response['message'] = 'Successfully Read Notification';
            $response['total_notification'] = Notification::where('type','unread')->where('user_id',auth::user()->id)->when(isset(Auth::user()->employee->as_department_id),function($query){
                return $query->whereHas('relUser.employee',function($query){
                    return $query->where('as_department_id',Auth::user()->employee->as_department_id);
                });
            })->count();

        }else{
            $response['result'] = 'error';
            $response['message'] = 'No Notification Found';
            $response['total_notification'] = Notification::where('type','unread')->where('user_id',auth::user()->id)->when(isset(Auth::user()->employee->as_department_id),function($query){
                return $query->whereHas('relUser.employee',function($query){
                    return $query->where('as_department_id',Auth::user()->employee->as_department_id);
                });
            })->count();
        }

    }catch (\Throwable $th){
        DB::rollback();
        return $this->backWithError($th->getMessage());
    }

    return $response;
}

public function markAsReadAll(Request $request)
{
    $response=[];

    $notifications = Notification::where('user_id',auth()->user()->id)->where('type','unread')->get();

    DB::beginTransaction();
    try {

        if (count($notifications)>0) {

            foreach($notifications as $notification){
                Notification::where('id',$notification->id)->update(
                    ['type'=>'read','read_at'=>date('Y-m-d h:i:s')]
                );
            }
            $response['result'] = 'success';
            $response['message'] = 'Successfully Read Notification';
            $response['total_notification'] = Notification::where('type','unread')->where('user_id',auth::user()->id)->when(isset(Auth::user()->employee->as_department_id),function($query){
                return $query->whereHas('relUser.employee',function($query){
                    return $query->where('as_department_id',Auth::user()->employee->as_department_id);
                });
            })->count();

        }else{
            $response['result'] = 'error';
            $response['message'] = 'No Notification Found';
            $response['total_notification'] = Notification::where('type','unread')->where('user_id',auth::user()->id)->when(isset(Auth::user()->employee->as_department_id),function($query){
                return $query->whereHas('relUser.employee',function($query){
                    return $query->where('as_department_id',Auth::user()->employee->as_department_id);
                });
            })->count();
        }

        DB::commit();

    }catch (\Throwable $th){
        DB::rollback();

        $response['result'] = 'error';
        $response['message'] = $th->getMessage();
    }

    return $response;
}

public function dHeaderColumns($value='')
{
    $row= array(
        ['SL', 'SL'],
        ['reference_no', 'reference_no', 'text-center'],
        ['requisition_date', 'requisition_date', 'text-center'],
        ['delivered_ref_no', 'delivered_ref_no', 'text-center'],
        ['delivery_date', 'delivery_date', 'text-center'],
        ['category', 'category', 'text-center'],
        ['sub_category', 'sub_category', 'text-center'],
        ['product', 'product', 'text-center'],
        ['delivery_qty', 'delivery_qty', 'text-left'],
        ['actions', 'actions', 'text-center','width:15%']
    );

    return $row;
}

public function deliveredRequisitionList()
{
 try{
    $status = request()->has('status') ? request()->get('status') : '';

    $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
    $to = request()->has('to') ? request()->get('to') : date('Y-m-t');
    $category_id = request()->has('category_id') ? request()->get('category_id') : 0;

    $categoryIds = CategoryDepartment::when(isset(auth()->user()->employee->as_department_id), function($query){
        return $query->where('hr_department_id', auth()->user()->employee->as_department_id);
    })->pluck('category_id')->toArray();

    $categories = Category::doesntHave('category')
    ->whereIn('id', $categoryIds)
    ->get(['id','name','code']);

    $deliveredRequisition = RequisitionDeliveryItem::with([
        'relRequisitionDelivery.relRequisition',
        'product.category.category',
        'product.productUnit',
        'product.attributes.attributeOption.attribute',
    ])
    ->when(isset(Auth::user()->employee->as_department_id), function($query){
        return $query->whereHas('relRequisitionDelivery.relRequisition.relUsersList.employee',function($query){
            return $query->where('as_department_id', Auth::user()->employee->as_department_id);
        });
    })
    ->whereHas('relRequisitionDelivery.relRequisition',function($query){
        return $query->where('author_id',Auth::user()->id);
    })
    ->when(strtotime($from)>0, function($query) use($from){
        return $query->whereHas('relRequisitionDelivery',function($query) use($from){
            return $query->whereDate('delivery_date', '>=',$from);
        });
    })
    ->when(strtotime($to)>0, function($query) use($to){
        return $query->whereHas('relRequisitionDelivery',function($query) use($to){
            return $query->whereDate('delivery_date', '<=',$to);
        });
    })
    ->when(!empty($status), function($query) use($status){
        return $query->where('status', $status);
    })
    ->when($category_id>0, function($query) use($category_id){
        return $query->whereHas('relRequisitionDelivery.relRequisition.items.product.category.category', function($query) use($category_id){
            return $query->where('id', $category_id);
        });
    })
    ->when(!empty(request()->get('search_text')), function($query){
       return $query->whereHas('relRequisitionDelivery', function($query){
        return $query->where('reference_no', 'LIKE', '%'.request()->get('search_text').'%');
    });
   })
    ->when(!datatableOrdering(), function($query){
        return $query->orderby('id', 'desc');
    });

    if (request()->ajax()) {
        return Datatables::of($deliveredRequisition)
        ->addIndexColumn()
        ->addColumn('reference_no', function($values){
            return  '<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$values->relRequisitionDelivery->relRequisition->id).'"  class="btn btn-link requisition m-1 rounded showRequistionDetails" onclick="showRequistionDetails($(this))">'.(isset($values->relRequisitionDelivery->relRequisition->reference_no)?$values->relRequisitionDelivery->relRequisition->reference_no:'').'</a></td>';
        })
        ->filterColumn('reference_no', function ($query, $keyword) {
            return $query->whereHas('relRequisitionDelivery.relRequisition', function ($query) use($keyword) {
                $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
            });
        })
        ->addColumn('requisition_date', function($values){
            return isset($values->relRequisitionDelivery->relRequisition->requisition_date)? date('Y-m-d',strtotime($values->relRequisitionDelivery->relRequisition->requisition_date)):'';
        })
        ->addColumn('delivered_ref_no', function($values){
            return isset($values->relRequisitionDelivery->reference_no)?$values->relRequisitionDelivery->reference_no:'';
        })
        ->filterColumn('delivered_ref_no', function ($query, $keyword) {
            return $query->whereHas('relRequisitionDelivery', function ($query) use($keyword) {
                $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
            });
        })
        ->addColumn('delivery_date', function($values){
            return isset($values->relRequisitionDelivery->delivery_date)? date('Y-m-d',strtotime($values->relRequisitionDelivery->delivery_date)):'';
        })
        ->addColumn('category', function($values){

            return isset($values->product->category->category->name)?$values->product->category->category->name:'';
        })
        ->filterColumn('category', function ($query, $keyword) {
            return $query->whereHas('product.category.category', function ($query) use($keyword) {
                $query->where('name', 'LIKE', '%'.$keyword.'%');
            });
        })
        ->addColumn('sub_category', function($values){
            return isset($values->product->category->name)?$values->product->category->name:'';
        })
        ->filterColumn('sub_category', function ($query, $keyword) {
            return $query->whereHas('product.category', function ($query) use($keyword) {
                $query->where('name', 'LIKE', '%'.$keyword.'%');
            });
        })
        ->addColumn('product', function($values){
            return  isset($values->product->name)?$values->product->name:''.(isset($values->product->id) ? getProductAttributesFaster($values->product) : '');
        })
        ->filterColumn('product', function ($query, $keyword) {
            return $query->whereHas('product', function ($query) use($keyword) {
                $query->where('name', 'LIKE', '%'.$keyword.'%');
            });
        })
        ->editColumn('delivery_qty', function($values){
            return number_format($values->delivery_qty,0);
        })
        ->addColumn('actions', function($values){
            $actions = '';
            $actions ='<p id="action'.$values->id.'">';
            if ($values->status=='pending' ||$values->status=='delivered') {
                $actions.='<div class="btn-group">
                <button class="btn dropdown-toggle" data-toggle="dropdown">
                <span id="statusName'.$values->id.'">
                '.ucfirst($values->status).'
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16">
                <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                </svg>
                </span>
                </button>
                <ul class="dropdown-menu"><li id="hideBtn'.$values->id.'"><a href="javascript:void(0)" onclick="deliveredAcknowledge($(this))" class="deliveredAcknowledge" data-id="'.$values->id.'" title="Acknowledged"><i class="la la-check"></i>Acknowledged</a>
                </li>
                </ul>
                </div>';
            }else{
                $actions.='Acknowledged';
            }

            return $actions;
        })
        ->rawColumns(['reference_no','product','actions'])
        ->make(true);
    }

    $data=[
        'title'=>'Deliverd Requisition',
        'from' => $from,
        'to' => $to,
        'statuss' => ['pending','acknowledge','delivered'],
        'category_id' => $category_id,
        'categories' => $categories,
        'headerColumns' => $this->dHeaderColumns(),
    ];

    return view('pms.backend.pages.requisition-delivery.delivered-requisition-list',$data);
}catch (\Throwable $th){
    return $this->backWithError($th->getMessage());
}
}

public function deliveredRequisitionAck(Request $request){
    $response=[];
    $deliveredRequisition = RequisitionDeliveryItem::when(isset(Auth::user()->employee->as_department_id),function($query){
        return $query->whereHas('relRequisitionDelivery.relRequisition.relUsersList.employee',function($query){
            return $query->where('as_department_id',Auth::user()->employee->as_department_id);
        });
    })->whereHas('relRequisitionDelivery.relRequisition',function($query){
        return $query->where('author_id',Auth::user()->id);
    })
    ->where('id',$request->id)
    ->first();

    try{
        if (isset($deliveredRequisition)) {

            $deliveredRequisition->status = 'acknowledge';
            $deliveredRequisition->save();

            $response['result'] = 'success';
            $response['message'] = 'Successfully Acknowledged.';

            RequisitionTracking::storeRequisitionTracking($deliveredRequisition->relRequisitionDelivery->relRequisition->id,'received');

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

    public function deliveredRequisitionSearch(Request $request)
    {
        $response = [];

        $fromDate=date('Y-m-d H:i:s',strtotime($request->from_date));
        $toDate=date('Y-m-d H:i:s',strtotime($request->to_date));

        $status=$request->status;

        $deliveredRequisition = RequisitionDeliveryItem::when(isset(Auth::user()->employee->as_department_id),function($query){
            return $query->whereHas('relRequisitionDelivery.relRequisition.relUsersList.employee',function($query){
                return $query->where('as_department_id',Auth::user()->employee->as_department_id);
            });
        })->whereHas('relRequisitionDelivery.relRequisition',function($query){
            return $query->where('author_id',Auth::user()->id);
        })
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
                $body = View::make('pms.backend.pages.requisition-delivery.delivered-requisition-search',
                    ['deliveredRequisition'=> $deliveredRequisition]);
                $contents = $body->render();
                $response['result'] = 'success';
                $response['body'] = $contents;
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

    public function history($id)
    {
        try{

            $title = "Requisition History";

            $requisition = RequestProposalRequisitions::where('requisition_id',$id)->first();

            if ($requisition) {
                $proposals = ($requisition->relRequestProposal)?$requisition->relRequestProposal:'';

                if ($proposals && count($proposals->relQuotations)>0) {
                    $purchase = $proposals->relQuotations()->with('relPurchaseOrder')->first();
                }

                $purchaseOrder = isset($purchase)?(!empty($purchase->relPurchaseOrder)?$purchase->relPurchaseOrder:''):'';

                if ($purchaseOrder) {
                    $billManage = PurchaseOrder::with([
                        'relGoodReceiveNote',
                        'relGoodsReceivedItemStockIn',
                        'relQuotation.relSuppliers',
                        'relQuotation.exchangeRate.currency',
                        'relPurchaseOrderItems',
                        'relPoAttachment'
                    ])
                    ->where('is_send','yes')
                    ->whereHas('relGoodReceiveNote',function ($query){
                        $query->whereRaw('purchase_orders.id=goods_received_notes.purchase_order_id');
                    })
                    ->whereHas('relGoodsReceivedItemStockIn', function($query){
                        return $query->where('is_grn_complete','yes')->where('total_amount', '>', 0);
                    })
                    ->where('id',$purchaseOrder->id)
                    ->first();
                }else{
                    $billManage='';
                }

                return view('pms.backend.pages.rfp.rfp-history',compact('title','purchaseOrder','proposals','billManage'));
            }else{

                $requisition = Requisition::where('id',$id)->first();

                return view('pms.backend.pages.requisitions.history',compact('title','requisition'));
            }

        }catch(\Throwable $th){
            return $this->backWithWarning($th->getMessage());
        }
    }

    public function getProdCategory($prod_id)
    {
        try {
            $prod = Product::with('category')->where('id', $prod_id)->first();
            if($prod == null){
                return 'error';
            }
            $data['parent_id'] = $prod['category']['parent_id'];
            $data['sub_id'] = $prod['category_id'];
            // dd($data);
            return $data;
        } catch (\Exception $e) {
            // dd($e->getMessage());
            return 'error';
        }
    }
}

