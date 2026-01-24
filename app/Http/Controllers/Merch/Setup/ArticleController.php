<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Models\Merch\GarmentsType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Merch\ArticleConstructionDimension;
use App\Models\Merch\Supplier;
use App\Models\Merch\Article;
use App\Models\Merch\Construction;
use App\Models\Merch\Composition;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;


use Illuminate\Support\Facades\Cache;
use Validator, DB;

class ArticleController extends Controller
{
    //Article Setup Form
  public function articleForm(Request $request){

    return view('merch.setup.article');
  }

  public function articleData(Request $request){

    $query = DB::table('mr_article AS a')
    ->select(
        'a.*',
        DB::raw('CONCAT_WS(" - ", s.sup_name, c.cnt_name) AS sup_name')
    )
    ->leftJoin('mr_supplier AS s','s.sup_id', '=', 'a.mr_supplier_sup_id')
    ->leftJoin('mr_country AS c', 'c.cnt_id', 's.cnt_id')


    ->when($request->filled('search'), function ($q) use ($request) {
        $searchValue = "%{$request->search}%";
        $q->where(function ($q) use ($searchValue) {
            $q->where('a.art_name', 'like', $searchValue)
                ->orWhere('s.sup_name', 'like', $searchValue)
                ->orWhere('a.construction', 'like', $searchValue)
                ->orWhere('a.composition', 'like', $searchValue)
                ->orWhere('c.cnt_name', 'like', $searchValue);
        });
    })

    ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
        $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
    })

    ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
        $q->orderByDesc('a.id');
    });


    if ($request->per_page == 'All' && $query->count() > 0) {
        $per_page = $query->count();
    } else if ($request->per_page == 'All' && $query->count() == 0) {
        $per_page = 1;
    } else {
        $per_page = $request->per_page;
    }


    $results = $query->paginate($per_page);
    return new QueryBuilderBaseDataTableCollection($results);
  }

  public function articleIndex(Request $request){
        $data['supplier'] = DB::table('mr_supplier as s')
        ->select('s.sup_id',DB::raw('CONCAT_WS(" - ", s.sup_name, c.cnt_name) AS sup_name'))
        ->leftJoin('mr_country as c', 'c.cnt_id', 's.cnt_id')
        ->get();
        return response()->json($data);
  }

  public function articleStoreNew(Request $request)
  {
      $status = 'error';
      try {
          $validator = Validator::make($request->all(), [
              'supplier' => 'required',
              'art_name' => 'required',
              'construction' => 'required',
              'composition' => 'required',
          ]);

          DB::beginTransaction();

          if($request->id) { // Update the data in the database
                Article::where('id', $request->id)->update([
                  'mr_supplier_sup_id' => $request->supplier,
                  'art_name' => $request->art_name,
                  'composition' => $request->composition,
                  'construction' => $request->construction,
                ]);
              $this->logFileWrite("Article Entry Saved", $request->id );
              Cache::forget('article_by_id');
              $statusCode = 200;
          }else {

            Article::insert([
                'mr_supplier_sup_id' => $request->supplier,
                'art_name' => $request->art_name,
                'composition' => $request->composition,
                'construction' => $request->construction,
              ]);
              $id = DB::getPdo()->lastInsertId();
              $this->logFileWrite("Article Entry Saved", $id );
              Cache::forget('article_by_id');
              $statusCode = 201;
          }
          DB::commit();
          $status = 'success';
          $message = 'Data saved successfully';
      } catch (\Exception $e) {
          $status = 'error';
          $statusCode = 400;
          $message = $e->getMessage();
      }

      return response()->json(['status' => $status, 'message' => $message], $statusCode);
  }




  public function articleOld($supId = null){
    if($supId != null){

      $articleList= DB::table('mr_article AS a')
      ->select(
        'a.*',
        DB::raw('CONCAT_WS(" - ", s.sup_name, c.cnt_name) AS sup_name')
      )
      ->leftJoin('mr_supplier AS s','s.sup_id', '=', 'a.mr_supplier_sup_id')
      ->leftJoin('mr_country AS c', 'c.cnt_id', 's.cnt_id')
      ->where('a.mr_supplier_sup_id','=',$supId)
      ->get();

      $supplier= DB::table('mr_supplier')
      ->leftJoin('mr_country', 'mr_country.cnt_id', 'mr_supplier.cnt_id')
      ->where('status', 1)
      ->pluck(DB::raw('CONCAT_WS(" - ", sup_name, cnt_name) AS sup_name'), 'sup_id');

    }else{

      $articleList= DB::table('mr_article AS a')
      ->select(
       'a.*',
       DB::raw('CONCAT_WS(" - ", s.sup_name, c.cnt_name) AS sup_name'),
       'a.composition as comp_name',
       'a.construction as construction_name'
     )
      ->leftJoin('mr_supplier AS s','s.sup_id', '=', 'a.mr_supplier_sup_id')
      ->leftJoin('mr_country AS c', 'c.cnt_id', 's.cnt_id')
      -> orderBy('id', 'desc')
      ->get();

      $supplier= DB::table('mr_supplier')
      ->leftJoin('mr_country', 'mr_country.cnt_id', 'mr_supplier.cnt_id')
      ->where('status', 1)
      ->pluck(DB::raw('CONCAT_WS(" - ", sup_name, cnt_name) AS sup_name'), 'sup_id');
    }
    return view('merch.setup.article_old', compact('supplier','articleList','supId'));
  }


  public function articleStore(Request $request){

    //  dd($request->all(),'articleStore');
    #-----------------------------------------------------------#
    $validator= Validator::make($request->all(), [
      "supplier"         => "required|max:11",
      "art_name"         =>"required",
      "composition"      => "max:145",
      "art_construction" => "max:145"
    ]);

    if($validator->fails()){
      foreach ($validator->errors()->all() as $message){
          toastr()->error($message);
      }
      return back();
    }
    $input = $request->all();
    try {
      $data_ar  = new Article();
      $data_ar->art_name             = $this->quoteReplaceHtmlEntry($request->art_name) ;
      $data_ar->mr_supplier_sup_id   = $request->supplier ;
      $data_ar->composition = $request->composition;
      $data_ar->construction = $request->art_construction ;
      $data_ar->save();

      if($data_ar->save()){

        $this->logFileWrite("Article Entry Saved", $data_ar->id );


        // if (Cache::has('article_by_id')){
        //     Cache::key('article_by_id');
        // }
        Cache::forget('article_by_id');

        return back()
        ->with('success', "Saved successfully!!");
      }
      else{
       return back()
       ->withErrors($validator)
       ->withInput();
      }

    } catch (\Exception $e) {

      $bug = $e->getMessage();
      toastr()->error($bug);
      return back();

    }

  }

  public function articleAjaxStore(Request $request)
  {
    // dd($request->all(),'articleAjaxStore');
      $request->validate([
          'supplier'         => 'required',
          'art_name'         => 'required',
          'composition'      => 'required',
          'art_construction' => 'required'
      ]);
      $data = array();
      $data['type'] = 'error';
      $input = $request->all();
      // check existing supplier
      $input['art_name'] = $this->quoteReplaceHtmlEntry($request->art_name);
      $article = Article::checkExistSupplierWiseArticle($input);

      if($article != null){
          $data['message'] = ' This Article already exists';
          return response()->json($data);
      }

      DB::beginTransaction();
      try {

        $data_ar  = new Article();
        $data_ar->art_name            = $this->quoteReplaceHtmlEntry($request->art_name);
        $data_ar->mr_supplier_sup_id  = $request->supplier;
        $data_ar->composition         = $request->composition;
        $data_ar->construction    = $request->art_construction;

        if($data_ar->save()){
          // $this->logFileWrite("Article Saved", $data_ar->id);
          $data['type'] = 'success';

          $data['message'] = "Article successfully done.";
            // if (Cache::has('article_by_id')){
            //     Cache::key('article_by_id');
            // }
            Cache::forget('article_by_id');
          DB::commit();
        }else{
          $data['message'] = "Something Wrong, Please try again!";
        }
        $data['url'] = url()->previous();
        $data['value'] = $data_ar;
        return response()->json($data);
      } catch (\Exception $e) {
        DB::rollback();
        $bug = $e->getMessage();
        $data['message'] = $bug;
        return response()->json($data);
      }
  }
  public function articleDelete($art_id)
  {
          #-----------------------------------------------------------#
    Article::where('id', $art_id)->delete();
    Composition::where('mr_article_id', $art_id)->delete();
    Construction::where('mr_article_id', $art_id)->delete();

    $this->logFileWrite("Article Entry Deleted", $art_id);

      // if (Cache::has('article_by_id')){
      //     Cache::key('article_by_id');
      // }
      Cache::forget('article_by_id');

    return back()
    ->with('success', "Article deleted successfully!!");
  }

  public function compositionDelete($com_id)
  {
          #-----------------------------------------------------------#

    Composition::where('id', $com_id)->delete();
    return back()
    ->with('success', "Composition deleted successfully!!");
  }

  public function constructionDelete($cons_id)
  {
          #-----------------------------------------------------------#

    Construction::where('id', $cons_id)->delete();
    return back()
    ->with('success', " Construction  deleted successfully!!");
  }

  public function articleEdit($type,$id){
        #---------------------------------------------------------------#
    $supplier= Supplier::where('status', 1)->pluck('sup_name', 'sup_id');
    if($type==1){

      $articleList= DB::table('mr_article AS a')
      ->where('a.id', $id)
      ->select(
       'a.*',
       's.sup_name',
       'con.construction_name',
       'com.comp_name'
     )
      ->leftJoin('mr_supplier AS s','s.sup_id', '=', 'a.mr_supplier_sup_id')
      ->leftJoin('mr_composition AS com', 'com.mr_article_id', 'a.id')
      ->leftJoin('mr_construction AS con', 'con.mr_article_id', 'a.id')
      ->first();
      return view('merch/setup/article_edit', compact('articleList','supplier','type'));
    }

    if($type==2){
      $articleList= DB::table('mr_composition AS com')
      ->select(
        'com.*',
        's.sup_name'
      )
      ->leftJoin('mr_supplier AS s','s.sup_id', '=', 'com.mr_supplier_sup_id')
      ->where('id', $id)
      ->first();
      return view('merch/setup/article_edit', compact('articleList','supplier','type'));
    }

    if($type==3){
      $articleList= DB::table('mr_construction AS mc')
      ->select(
        'mc.*',
        's.sup_name'
      )
      ->leftJoin('mr_supplier AS s','s.sup_id', '=', 'mc.mr_supplier_sup_id')
      ->where('id', $id)
      ->first();
      return view('merch/setup/article_edit', compact('articleList','supplier','type'));
    }
  }

  public function articleUpdate(Request $request){
          #-----------------------------------------------------------#
    $validator= Validator::make($request->all(), [
      "supplier"           => "required",
      "art_name"           => "required"
    ]);

    if($validator->fails()){
      return back()
      ->withErrors($validator)
      ->withInput();
    }

    else{
      if($request->typeval==1){

        Article::where('id', $request->art_id)
        ->update([
          'art_name' => $this->quoteReplaceHtmlEntry($request->art_name)
        ]);

        Composition::where('mr_article_id', $request->art_id)
        ->update([
          'comp_name' => $request->composition
        ]);

        Construction::where('mr_article_id', $request->art_id)
        ->update([
          'construction_name' => $request->art_construction
        ]);
      }

      if($request->typeval==2){
        Composition::where('id', $request->art_id)
        ->update([
          'comp_name' => $request->composition
        ]);
      }

      if($request->typeval==3){
        Construction::where('id', $request->art_id)
        ->update([
          'construction_name' => $request->art_construction
        ]);

      }

      $this->logFileWrite("Article Entry Updated", $request->art_id );

        // if (Cache::has('article_by_id')){
        //     Cache::key('article_by_id');
        // }
        Cache::forget('article_by_id');

      return redirect('merch/setup/article')
      ->with('success', "Updated successfully!!");
    }
  }


    public function updateAjax(Request $request)
    {
        //$input = $request->all();
      //  dd($request->all(),'updateAjax');
        $data['type'] = 'error';
        $input['art_name'] = $this->quoteReplaceHtmlEntry($request->articleName);
        $input['mr_supplier_sup_id'] = $this->quoteReplaceHtmlEntry($request->supplierId);
        $input['composition'] = $this->quoteReplaceHtmlEntry($request->compName);
        $input['construction'] = $this->quoteReplaceHtmlEntry($request->constructionName);
        $input['updated_by'] = auth()->user()->id;

      //  dd($input);

        try {

            $articleList= DB::table('mr_article AS a')
                ->select(
                    'a.*',
                    DB::raw('CONCAT_WS(" - ", s.sup_name, c.cnt_name) AS sup_name'),
                    'con.construction_name',
                    'com.comp_name'
                )
                ->leftJoin('mr_supplier AS s','s.sup_id', '=', 'a.mr_supplier_sup_id')
                ->leftJoin('mr_composition AS com', 'com.mr_article_id', 'a.id')
                ->leftJoin('mr_construction AS con', 'con.mr_article_id', 'a.id')
                ->leftJoin('mr_country AS c', 'c.cnt_id', 's.cnt_id')
                ->get();


            $article_update = Article::where('id', $request->articleId)
                ->update($input);

            $data['articleList']= DB::table('mr_article AS a')
                ->select(
                    'a.*',
                    DB::raw('CONCAT_WS(" - ", s.sup_name, c.cnt_name) AS sup_name'),
                    'a.composition as comp_name',
                    'a.construction as construction_name'
                )
                ->leftJoin('mr_supplier AS s','s.sup_id', '=', 'a.mr_supplier_sup_id')
                ->leftJoin('mr_country AS c', 'c.cnt_id', 's.cnt_id')
                ->where('a.id', $request->articleId)
                ->first();


            $this->logFileWrite("Article Updated", $request->articleId);
            $data['type'] = 'success';
            $data['msg'] = 'Article Successfully updated';
            // if (Cache::has('article_by_id')){
            //     Cache::forget('article_by_id');
            // }
            Cache::forget('article_by_id');
            return $data;
        } catch (\Exception $e) {
            $data['msg'] = $e->getMessage();
            return $data;
        }
    }

  public function getSizeByItem(Request $request){
          #-----------------------------------------------------------#
    if($request->matitem_id){
      $sizeList= MaterialSize::where('matitem_id', $request->matitem_id)
      ->pluck('sz_name', 'sz_id');
      $data= "";
      foreach ($sizeList as $key => $sizeName) {
       $data.= "<option value=\"$key\">$sizeName</option>";
     }
     if(!empty($data)){
       return $data;
     }
   }
   return "<option value=\"\">No Size Available!</option>";
  }

  public function getArticleBySupplier(Request $request){
          #-----------------------------------------------------------#
    if($request->sup_id){
      $artList= Article::where('mr_supplier_sup_id', $request->sup_id)
      ->pluck('art_name', 'id');
      $data= "<option value=\"\">Select Article</option>";
      foreach ($artList as $key => $sizeName) {
        $data.= "<option value=\"$key\">$sizeName</option>";
      }
      if(!empty($data)){
        return $data;
      }
    }
    return "<option value=\"\">No Article Available!</option>";
  }

  public function getCompByArticle(Request $request){
          #-----------------------------------------------------------#
    if($request->art_id){
      $artList= Composition::where('mr_article_id', $request->art_id)
      ->pluck('comp_name', 'id');
      $data= "<option value=\"\">Select Composition</option>";
      foreach ($artList as $key => $comName) {
        $data.= "<option value=\"$key\">$comName</option>";
      }
      if(!empty($data)){
        return $data;
      }
    }
    return "<option value=\"\">No Composition Available!</option>";
  }

  public function addNewByArticle(Request $request){

          #-----------------------------------------------------------#
    if($request->art_name && $request->sup_id){
      $data= new article();
      $data->art_name            = $this->quoteReplaceHtmlEntry($request->art_name) ;
      $data->mr_supplier_sup_id  = $request->sup_id;
      $data->save();

      $artList= Article::where('mr_supplier_sup_id', $request->sup_id)
      ->pluck('art_name', 'id');
      $data= "<option value=\"\">Select Article</option>";
      foreach ($artList as $key => $sizeName) {
        $data.= "<option value=\"$key\">$sizeName</option>";
      }
      if(!empty($data)){
        return $data;
      }
    }
    return "<option value=\"\">No Article Available!</option>";
  }

  public function addNewComposition(Request $request){
          #-----------------------------------------------------------#

    if($request->comst_name && $request->art_id){
      $data= new Composition();
      $data->comp_name          = $request->comst_name ;
      $data->mr_article_id      = $request->art_id;
      $data->save();

      $const= Composition::where('mr_article_id', $request->art_id)
      ->pluck('comp_name', 'id');
      $data= "<option value=\"\">Select Composition</option>";
      foreach ($const as $key => $comName) {
        $data.= "<option value=\"$key\">$comName</option>";
      }
      if(!empty($data)){
        return $data;
      }
    }
    return "<option value=\"\">No Composition Available!</option>";
  }
}
