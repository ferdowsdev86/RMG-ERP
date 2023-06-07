<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\Company;
use \App\Models\PmsModels\Accounts\AccountClass;
use \App\Models\PmsModels\Accounts\AccountGroup;

use DB;

class AccountGroupsController extends Controller
{
    public function create()
    {
        $title = 'New Account Group';
        try {
            $data = [
                'title' => $title,
                'classes' => AccountClass::all(),
                'accountGroupOptions' => accountGroupOptions([], 0, 0, getAllGroupAndLedgers()),
                // 'code' => uniqueCodeWithoutPrefix(4,'account_groups','id')
            ];
            return view('accounting.backend.pages.accountGroups.create', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'parent_id' => 'required',
            'account_class_id' => 'required',
            'code' => 'required|unique:pms.account_groups',
            'name' => 'required',
            'group_code_starts_at' => 'required',
            'group_code_ends_at' => 'required',
            'coa_code_starts_at' => 'required',
            'coa_code_ends_at' => 'required',
        ]);

        DB::beginTransaction();
        try{
            $group = AccountGroup::create($request->all());
            reviewStatus($group);
            DB::commit();
            return $this->redirectBackWithSuccess("Account group has been created successfully", 'accounting.account-groups.create');
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {
        if(request()->has('group_id')){
            $group = AccountGroup::with([
                'childrenGroups'
            ])->find(request()->get('group_id'));
            if($group->parent_id == $id){
                return $group->code;
            }
        }

        $group = AccountGroup::find($id);
        if(isset($group->id)){
            if($group->childrenGroups->count() > 0){
                return AccountGroup::where('parent_id', $group->id)->orderBy('id', 'desc')->first()->code+1;
            }else{
                return $group->group_code_starts_at > 0 ? $group->group_code_starts_at : '';
            }
        }

        return AccountGroup::where('parent_id', 0)->max('code')+10;
    }

    public function edit($id)
    {
        $title = 'Edit Account Group';
        try {
            $group = AccountGroup::find($id);
            $data = [
                'title' => $title,
                'classes' => AccountClass::all(),
                'accountGroupOptions' => accountGroupOptions([], $group->parent_id, 0, getAllGroupAndLedgers()),
                'group' => $group
            ];
            return view('accounting.backend.pages.accountGroups.edit', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'parent_id' => 'required',
            'account_class_id' => 'required',
            'code' => 'required|unique:pms.account_groups,code,'.$id,
            'name' => 'required',
            'group_code_starts_at' => 'required',
            'group_code_ends_at' => 'required',
            'coa_code_starts_at' => 'required',
            'coa_code_ends_at' => 'required',
        ]);

        DB::beginTransaction();
        try{
            $group = AccountGroup::find($id);
            $group->fill($request->all())->save();

            reviewStatus($group);
            DB::commit();
            return $this->redirectBackWithSuccess("Account group has been updated successfully", 'accounting.chart-of-accounts.index');
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            $group = AccountGroup::find($id);
            if((!isset($group->parent->id) && ($group->childrenGroups->count() > 0 || $group->chartOfAccounts->count() > 0)) || (isset($group->parent->id) && ($group->childrenGroups->count() > 0 || $group->chartOfAccounts->count() > 0))){
                return response()->json([
                    'success' => false,
                    'message' => "Account Group Cannot be Deleted!"
                ]);
            }
            $group->delete();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Account Group has been Deleted!"
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
