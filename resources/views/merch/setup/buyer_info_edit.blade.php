@extends('merch.layout')
@section('title', 'Buyer Edit')
@section('main-content')
@push('css')
<style>
    fieldset.group  {
    margin: 0;
    padding: 0;
    margin-bottom: 1.25em;
    padding: .125em;
    border-bottom: 1px solid lightgray;
    border-right: 1px solid lightgray;
    border-top: 1px solid lightgray;
    }

    fieldset.group legend {
    margin: 0;
    padding: 0;
    font-weight: bold;
    margin-left: 20px;
    color: black;
    text-align: center;
    margin-bottom: 15px;
    padding-bottom: 8px;
    }


    ul.checkbox  {
    margin: 0;
    padding: 0;
    margin-left: 20px;
    list-style: none;
    }

    ul.checkbox li input {
    margin-right: .25em;
    }

    ul.checkbox li {
    border: 1px transparent solid;
    }

    ul.checkbox li:hover,
    ul.checkbox li.focus  {
    background-color: lightyellow;
    border: 1px gray solid;
    }
    .checkbox label, .radio label {
    padding-left: 0px;
    font-size: 10px;
    }
</style>
@endpush

  <div class="breadcrumbs ace-save-state" id="breadcrumbs">
      <ul class="breadcrumb">
          <li>
              <i class="ace-icon fa fa-home home-icon"></i>
              <a href="#"> Merchandising </a>
          </li>
          <li>
              <a href="#"> Setup </a>
          </li>
          <li class="active"> Buyer Info Edit </li>
      </ul><!-- /.breadcrumb -->
  </div>

  <div class="page-content">
      <div class="row">
          <!-- Display Erro/Success Message -->
          <div class="col">
            <div class="panel panel-info">
              <div class="panel-heading">
                <h6>Buyer Info Edit 
                <a class="pull-right healine-panel" href="{{ url('merch/setup/buyer_info') }}" rel="tooltip" data-tooltip="Buyer Info List/Create" data-tooltip-location="left"><i class="fa fa-list"></i></a></h6>
              </div>
              <div class="panel-body">
                @include('inc/message')   
                <!-- PAGE CONTENT BEGINS -->
                <form class="form-horizontal" role="form" method="post" action="{{ url('merch/setup/update') }}" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="col-sm-6 no-padding-left">
                        <div class="form-group">
                            <label class="col-sm-3 control-label no-padding-right" for="march_buyer_name" > Buyer Name<span style="color: red">&#42;</span> </label>
                            <div class="col-sm-9">
                                <input type="text" id="march_buyer_name" name="march_buyer_name" class=" form-control" placeholder="Buyer name" value="{{ $buyer->b_name}}"  data-validation="required length custom" data-validation-length="1-50" />
                            </div>
                        </div>
  
                        <div class="form-group">
                            <label class="col-sm-3 control-label no-padding-right" for="march_buyer_short_name" > Buyer Short Name<span style="color: red">&#42;</span> </label>
                            <div class="col-sm-9">
                                <input type="text" id="march_buyer_short_name" class=" form-control" name="march_buyer_short_name" placeholder="Buyer short name" value="{{ $buyer->b_shortname}}"  data-validation="required length custom" data-validation-length="1-50" />
                            </div>
                        </div>
  
                        <div id="BrandName">
                            <?php $count=1;
                                if(count($buyerBrands) > 0 ){
                            ?>
                            @foreach($buyerBrands AS $brand)
                                <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="brand_name" >@if($count==1) Brand Name <span style="color: red">&#42;</span> @endif</label>
                                    <div class="col-sm-9">
                                        <input type="text" id="brand_name" name="brand_name[{{ $brand->br_id }}]" placeholder="Brand name" value="{{ $brand->br_name }}" class=" form-control" data-validation="required length custom" data-validation-length="1-50" />
                                        <div class="form-group col-sm-2 no-padding">
                                            @if($count==1)
                                                <button type="button" class="btn btn-sm btn-success AddBtnBrand" style="height: 30px; width: 30px;">+</button>
                                            @endif
                                                <button type="button" class="btn btn-sm btn-danger RemoveBtnBrand" style="height: 30px; width: 30px;">-</button>
                                        </div>
                                    </div>
                                </div>
                                <?php $count++; ?>
                                @endforeach
                              <?php }else{ ?>
  
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label no-padding-right" for="brand_name" > Brand Name <span style="color: red">&#42;</span></label>
                                        <div class="col-sm-8">
                                            <input type="text" id="brand_name" name="brand_name[]" placeholder="Brand name" class="col-sm-8" data-validation="required length custom" data-validation-length="1-50" />
                                            <div class="form-group col-sm-4">
                                                <button type="button" class="btn btn-sm btn-success AddBtnBrand" style="height: 30px; width: 30px;">+</button>
                                                <button type="button" class="btn btn-sm btn-danger RemoveBtnBrand" style="height: 30px; width: 30px;">-</button>
                                            </div>
                                        </div>
                                    </div>
  
                              <?php } ?>
  
                        </div>
  
                        <div class="form-group">
                            <label class="col-sm-3 control-label no-padding-right" for="action_type" > Country<span style="color: red">&#42;</span> </label>
  
                            <div class="col-sm-9">
                               {{ Form::select('country', $country, $buyer->b_country, ['placeholder'=>'Select Country','class'=> 'col-xs-12', 'data-validation' => 'required']) }}
                            </div>
                        </div>
  
                        <div class="form-group">
                            <label class="col-sm-3 control-label no-padding-right" for="march_buyer_address" >  Address <span style="color: red">&#42;</span></label>
                            <div class="col-sm-9">
  
                                <textarea name="march_buyer_address" class="form-control" id="march_buyer_address" data-validation="required length" data-validation-length="0-128"> {{ $buyer->b_address}}</textarea>
                            </div>
                        </div>
  
                        <div class="contactPersonData">
                            <?php $count=1; ?>
                            @foreach($buyer_contact as $contact)
                                <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="march_buyer_contact" > @if($count==1) Contact Person  <span style="color: red">&#42;</span>@endif</label>
                                    <div class="col-sm-9">
                                        <textarea name="march_buyer_contact[]" class="col-sm-10" data-validation="required length" data-validation-length="0-128">{{ $contact->bcontact_person }}</textarea>
                                        <div class="form-group col-sm-2 no-padding">@if($count==1)
                                            <button type="button" class="btn btn-sm btn-success AddBtn" style="height: 30px; width: 30px;">+</button>@endif
                                            <button type="button" class="btn btn-sm btn-danger RemoveBtn" style="height: 30px; width: 30px;">-</button>
                                        </div>
                                    </div>
                                </div>
                                <?php $count++; ?>
                            @endforeach
                        </div>
                        
                    </div>
                    <div class="col-sm-6 no-padding-right">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-sm-12 ">
                                    
                                    <div class="col-sm-3">
                                        <button type="button" class="btn btn-info btn-xs pull-right" data-toggle="modal" data-target="#sampleTypeModal"> Sample <i class="glyphicon glyphicon-plus"></i></button>   
                                    </div>
                                    
                                    
                                    <div class="col-sm-9">
                                        <?php if(count($sampleTypes) != 0){ ?>
                                        <table class="table " style="margin-top: 0px;">
                                        <tbody>
                                        <?php
                                        foreach ($sampleTypes as $k=>$sampleType) {
                                            
                                            if(strlen((string)($k/4)) === 1) { ?>
                                            <tr>
                                            <?php
                                                $tr_end = $k+3;
                                            } ?>
                                            <td style="border: 1px solid lightgray;" class="text-center" colspan="3"><strong><?= $sampleType->sample_name ?></strong>
                                                    </td>
                                            
                                            <?php if($tr_end == 4) { ?>
                                            </tr>
                                            <?php }
                                            
                                        } ?>
                                        </tbody>
                                        </table>
                                        <?php } ?>
                                    </div>
                                    <div class="col-sm-3"></div>
                                    <div class="col-sm-9" id="added_sample_type">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                              <div class="col-sm-12 ">
                                
                                <div class="col-sm-3">
                                    <button type="button" class="btn btn-info btn-xs pull-right" data-toggle="modal" data-target="#addSeasonModal">Season <i class="glyphicon glyphicon-plus"></i></button>
                                </div>
                                
                                <div class="col-sm-9">
                                 <?php if(count($seasons) != 0){ ?>
                                   <table class="table table-bordered" style="margin-top: 0px;">
                                     <thead>
                                       <tr>
                                         <td  class="text-center">Season</td>
                                         <td  class="text-center">Start</td>
                                         <td  class="text-center">End</td>
                                       </tr>
                                     </thead>
                                     <tbody>
                                       <?php foreach ($seasons as $season) { ?>
                                         <tr>
                                           <td style="border: 1px solid lightgray;" class="text-center" >
                                             <strong><?= $season->se_name?></strong>
                                           </td>
                                           <td style="border: 1px solid lightgray;" class="text-center">
                                             <strong><?= $season->se_start?></strong>
                                           </td>
                                           <td style="border: 1px solid lightgray;" class="text-center">
                                             <strong><?= $season->se_end?></strong>
                                           </td>
                                         </tr>
                                       <?php } ?>
  
                                     </tbody>
                                   </table>
                                   <?php } ?>
                                </div>
                                <div class="col-sm-3"></div>
                                <div class="col-sm-9" id="added_season"></div>
                              </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-sm-12 ">
                                    
                                    <div class="col-sm-3">
                                        <button type="button" class="btn btn-info btn-xs pull-right"> Size Group </button>
                                        {{-- <button type="button" class="btn btn-info btn-xs pull-right" data-toggle="modal" data-target="#addProductSizeModal"> Size Group <i class="glyphicon glyphicon-plus"></i></button> --}}
                                    </div>
                                    
                                    <div class="col-sm-9" id="added_product_size">
                                        <?php if(count($productSizeGroups) != 0){ ?>
                                        @foreach($getSizeGroup as $key => $sizeGroup)
                                        <table class="table table-bordered" style="margin:0;">
                                            <thead>
                                                <tr>
                                                    <th colspan="4" class="text-left"> {{ $sizeGroup }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            foreach ($productSizeGroups as $k=>$productSizeGroup) {
                                                
                                            if($productSizeGroup->size_grp_name == $sizeGroup){
                                                if(strlen((string)($k/4)) === 1) { ?>
                                                <tr>
                                                <?php
                                                    $tr_end = $k+3;
                                                } ?>
                                                <td style="border: 1px solid lightgray;" class="text-center"><strong><?= $productSizeGroup->mr_product_pallete_name ?></strong>
                                                        </td>
                                                
                                                <?php if($tr_end == 4) { ?>
                                                </tr>
                                                <?php }
                                                }
                                                
                                            } ?>
                                            </tbody>
                                        </table>
                                        @endforeach
                                    <?php } ?>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
  
                        {{Form::hidden('buyer_id', $value=$buyer->b_id)}}
  
                      <div class="modal fade" id="sampleTypeModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
                        <div class="modal-dialog modal-xs" role="document">
                          <div class="modal-content">
                            <div class="modal-header bg-primary">
                              <h4 class="modal-title">Add Sample Type</h4>
                            </div>
                            <div class="modal-body">
                              <div class="row">
                                <div class="col-sm-12">
  
                                  <div id="sampleTypeData">
                                    <div class="form-group">
  
                                      <label class="col-sm-3 control-label no-padding-right" for="march_color" >Sample Type <span style="color: red">&#42;</span> </label>
                                      <div class="col-sm-7">
                                        <input type="text" id="sample_name" name="sample_name[]" placeholder="Enter Text" class="col-xs-12" data-validation="required length custom" data-validation-length="1-50" />
                                      </div>
                                      <button type="button" class="btn btn-sm btn-success AddBtn_bu">+</button>
                                      <button type="button" class="btn btn-sm btn-danger RemoveBtn_bu">-</button>
                                      <div id="msg" class="col-sm-9 pull-right" style="color: red">
                                      </div>
                                    </div>
                                  </div>
                                  <div class="clearfix form-actions">
                                    <div class="col-md-offset-3 col-md-9">
                                      <button type="button" class="btn btn-info btn-sm"  id="sampleTypeModalDone" data-dismiss="modal">
                                        <i class="ace-icon fa fa-check bigger-110"></i> ADD
                                      </button>
                                      <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
  
                        <!-- Add product size modal  -->
                        <div class="modal fade" id="addProductSizeModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
                        <div class="modal-dialog modal-xs" role="document">
                          <div class="modal-content">
                            <div class="modal-header bg-primary">
                              <h4 class="modal-title">Add Product Size</h4>
                            </div>
                            <div class="modal-body">
                                <div class="row">
  
                                    <div class="col-sm-12">
  
                                        <div class="form-group">
                                            <label class="col-sm-3 control-label no-padding-right" for="product_type" >Product Type <span style="color: red">&#42;</span> </label>
                                            <div class="col-sm-7">
                                                <!-- <select name="product_type" class="col-xs-12"data-validation = 'required'>
                                                    <option>Select</option>
                                                    <option value="Bottom">Bottom</option>
                                                    <option value="Top">Top</option>
                                                    <option value="Top/Bottom">Top/Bottom</option>
                                                    <option value="Tesco">Tesco</option>
                                                </select> -->
                                                 {{ Form::select('product_type', $productType, null, ['placeholder'=>'Select Product Type','class'=> '', 'data-validation' => 'required', 'style' => 'width:70%']) }}
  
                                            </div>
                                        </div>
  
                                  <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="gender" >Gender <span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-7">
                                      <select name="gender" style="width: 70%" data-validation = 'required'>
                                        <option>Select</option>
                                        <option value="Men's">Men's</option>
                                        <option value="Ladies">Ladies</option>
                                        <option value="Boys/Girls">Boys/Girls</option>
                                        <option value="Girls">Girls</option>
                                        <option value="Women's">Women's</option>
                                        <option value="Men's & Ladies">Men's & Ladies</option>
                                        <option value="Baby Boys/Girls">Baby Boys/Girls</option>
                                      </select>
                                    </div>
                                  </div>
  
                                  <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="sg_name" >Size Group Name <span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-7">
                                      <input type="text" id="sg_name" name="sg_name" placeholder="Enter Size Group Name" style="width:70%" data-validation="required length custom" data-validation-length="1-45" />
                                    </div>
                                  </div>
  
                                  <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="sino" >Sizes<span style="color: red">&#42;</span></label>
                                    <div class="col-sm-6">
                                      <button type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#sizeModal">Select Size</button>
                                      <div class="col-xs-10" id="show_selected_sizes" style="padding-top: 10px; margin: 0px; padding-left: 0px; padding-right: 0px;">
                                      </div>
                                    </div>
                                  </div>
  
                                  <div class="clearfix form-actions">
                                    <div class="col-md-offset-3 col-md-9">
                                      <button type="button" class="btn btn-info btn-sm" id="addProductSizeModalDone" data-dismiss="modal">
                                        <i class="ace-icon fa fa-check bigger-110"></i> ADD
                                      </button>
                                      <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        </div>
                      <!-- Select Size Items Modal -->
                      <div class="modal fade" id="sizeModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
                        <div class="modal-dialog modal-lg" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Size Group</h4>
                            </div>
                            <div class="modal-body" style="padding:0 15px">
  
                              @foreach($sizeModalData AS $modalData)
                              {!! $modalData !!}
                              @endforeach
                            </div>
                            <div class="modal-footer" style="background-color: #fff;">
                              <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                              <button type="button" id="sizeModalDone" class="btn btn-primary btn-sm">Done</button>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Add Brand  -->
                      <div class="modal fade" id="addBrandModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
                        <div class="modal-dialog modal-lg" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Add Brand</h4>
                            </div>
                            <div class="modal-body">
                              <div class="row">
                                <div class="col-sm-12">
                                  <!-- PAGE CONTENT BEGINS -->
                                  <!-- <h1 align="center">Add New Employee</h1> -->
                                  <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="march_brand_name2" > Brand Name<span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-9">
                                      <input type="text" id="march_brand_name2" name="march_brand_name2" placeholder="Brand Name" class="col-xs-12" data-validation="required length custom" data-validation-length="1-50"  />
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="march_buyer_short_name2" > Brand Short Name<span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-9">
                                      <input type="text" id="march_brand_short_name2" name="march_brand_short_name2" placeholder="Enter Text" class="col-xs-12" data-validation="required length custom" data-validation-length="1-50" />
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="action_type" > Country<span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-9">
                                      {{ Form::select('br_country', $country, null, ['placeholder'=>'Select Country','id' =>'brand_country','class'=> 'col-xs-12', 'data-validation' => 'required']) }}
                                    </div>
                                  </div>
                                  <div id="contactPersonData2">
                                    <div class="form-group">
                                      <label class="col-sm-3 control-label no-padding-right" for="march_brand_contact" > Contact Person <span style="color: red">&#42;</span>(<span style="font-size: 9px">Name, Cell No, Email</span>)</label>
                                      <div class="col-sm-9">
                                        <textarea name="march_brand_contact[]" class="col-sm-9" data-validation="required length" data-validation-length="0-128"></textarea>
                                        <!--  <a href=""><h5>+ Add More</h5></a>-->
                                        <div class="form-group col-xs-3 col-sm-3">
                                          <button type="button" class="btn btn-sm btn-success AddBtn2">+</button>
                                          <button type="button" class="btn btn-sm btn-danger RemoveBtn2">-</button>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="clearfix form-actions">
                                    <div class="col-md-offset-3 col-md-9">
                                      <button type="button" class="btn btn-info btn-sm"  id="addBrandModalDone" data-dismiss="modal">
                                        <i class="ace-icon fa fa-check bigger-110"></i> ADD
                                      </button>
                                      <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- Add Season  -->
                      <div class="modal fade" id="addSeasonModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
                        <div class="modal-dialog modal-md" role="document">
                          <div class="modal-content">
                            <div class="modal-header bg-primary">
                              <h4 class="modal-title">Add Season</h4>
                            </div>
                            <div class="modal-body">
                              <div class="row">
                                <div class="col-sm-12">
                                  <!-- PAGE CONTENT BEGINS -->
                                  <!-- <h1 align="center">Add New Employee</h1> -->
                                  <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="se_name" > Season Name<span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-9">
                                      <input type="text" name="se_name" id="se_name" placeholder="Season Name"  class="col-xs-12" data-validation="required length custom" data-validation-length="1-128"  autocomplete="off"/>
                                      <div id="suggesstion-box"></div>
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="se_mm_start" > Start Month-Year<span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-4">
                                      <input type="text" name="se_mm_start" id="se_mm_start" placeholder="Month-y" class="form-control monthYearpicker col-xs-12" data-validation="required"/>
                                    </div>
                                  </div>
                                  <div class="form-group">
                                    <label class="col-sm-3 control-label no-padding-right" for="se_mm_end" > End Month-Year<span style="color: red">&#42;</span> </label>
                                    <div class="col-sm-4">
                                      <input type="text" name="se_mm_end" id="se_mm_end" placeholder="Month-y" class="form-control monthYearpicker" data-validation="required"/>
                                    </div>
                                  </div>
                                  <div class="clearfix form-actions">
                                    <div class="col-md-offset-3 col-md-9">
                                      <button type="button" class="btn btn-info btn-sm"  id="addSeasonModalDone">
                                        <i class="ace-icon fa fa-check bigger-110"></i> ADD
                                      </button>
                                      <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancel</button>
                                    </div>
                                  </div>
                                  <!-- /.row -->
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div> 
                    <div class="col-sm-6 col-sm-offset-3">
                        @include('merch.common.update-btn-section')
                    </div>
                </form>
              
              </div>
            </div>
          </div>
          
      </div><!--- /. Row ---->
      <div class="row">
       
       <div class="col mail-box-detail">
            <div class="iq-accordion career-style mat-style  ">
                <div class="iq-card iq-accordion-block">
                   <div class="active-mat clearfix">
                      <div class="container-fluid">
                         <div class="row">
                            <div class="col-sm-12"><a class="header-title">  Edit Buyer </a></div>
                         </div>
                      </div>
                   </div>
                   
                      <div class="row1">
                          <div class="col-12">
                            <div class="panel-body pb-0">
                              <form class="form-horizontal" role="form" method="post" action="{{ url('merch/setup/update') }}" enctype="multipart/form-data">
                                    {{ csrf_field() }} 
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="row">
                                                <div class="col-6">
                                                  <div class="form-group has-float-label has-required">
                                                      <input type="text" class=" form-control" id="march_buyer_name" name="march_buyer_name" placeholder="Enter Buyer Name" value="{{ $buyer->b_name??''}}" autocomplete="off" required />
                                                      
                                                    <label for="march_buyer_name">Buyer Name</label>
                                                  </div>
                                                  <div class="form-group has-float-label has-required">
                                                      <input type="text" class=" form-control" id="march_buyer_short_name" name="march_buyer_short_name" placeholder="Buyer short name"value="{{ $buyer->b_shortname??''}}" autocomplete="off" required />
                                                      
                                                    <label for="march_buyer_short_name">Buyer Short Name</label>
                                                  </div>
                                                  <?php $count=1; ?>
                                                  @if(count($buyerBrands) > 0 )
                                                  @foreach($buyerBrands AS $brand)
                                                  <div class="row">
                                                    <div class="col-10 pr-0">
                                                      <div class="form-group has-required has-float-label">
                                                        <input type="text" id="brand_name" name="brand_name[{{ $brand->br_id??'' }}]" placeholder="Enter Brand Name" value="{{ $brand->br_name??'' }}" class="form-control" autocomplete="off" required />
                                                        <label for="brand_name" > Brand Name @if($count==1) Brand Name <span style="color: red">&#42;</span> @endif </label>
                                                      </div>
                                                    </div>
                                                    <div class="col-2">
                                                      @if($count==1)
                                                      <button type="button" class="btn btn-xs btn-outline-success AddBtnBrand_bu">+</button>
                                                      @else
                                                      <button type="button" class="btn btn-xs btn-outline-danger RemoveBtn_bu">-</button>
                                                      @endif
                                                      
                                                    </div>
                                                  </div>
                                                  
                                                  <?php $count++; ?>
                                                  @endforeach
                                                  <div id="addBrand"></div>
                                                @else
                                                <div class="row">
                                                  <div class="col-10 pr-0">
                                                    <div class="form-group has-required has-float-label">
                                                      <input type="text" id="brand_name" name="brand_name[]" placeholder="Enter Brand Name" value="" class="form-control" autocomplete="off" required />
                                                      <label for="brand_name" > Brand Name </label>
                                                    </div>
                                                  </div>
                                                  <div class="col-2">
                                                    <button type="button" class="btn btn-xs btn-outline-success AddBtnBrand_bu">+</button>
                                                  </div>
                                                </div>
                                                <div id="addBrand"></div>
                                                @endif
                                                

                                                  

                                                <div class="form-group">
                                                <button class="btn btn-outline-success btn-md" type="button" id="buyerAddBtn"><i class="fa fa-save"></i> Save</button>
                                                </div>
                                                </div>
                                                <div class="col-6">

                                                  <div class="form-group has-float-label ">
                                                      <input type="text" class=" form-control" id="march_buyer_agent" name="march_buyer_agent" placeholder="Enter Buyer Agent" value="{{ $buyer->local_agent??'' }}" autocomplete="off"  />
                                                    <label for="march_buyer_agent">Buyer Agent</label>
                                                  </div>

                                                    <div class="form-group has-float-label has-required select-search-group">
                                                    {{ Form::select('country', $country, $buyer->b_country??'', ['placeholder'=>'Select Country Name','id'=>'country_id','class'=> 'form-control filter', 'required']) }}
                                                    
                                                    <label for="country_id">Country</label>
                                                  </div>
                                                  <div class="form-group has-float-label has-required">
                                                    
                                                    <input type="text" id="march_buyer_address" name="march_buyer_address" placeholder="Enter Buyer Address" value="{{ $buyer->b_address??''}}" class="form-control" autocomplete="off" required />
                                                    <label for="march_buyer_address">Buyer Address</label>
                                                  </div>
                                                  <?php $count=1; ?>
                                                  @if(count($buyer_contact) > 0 )
                                                    @foreach($buyer_contact as $contact)
                                                  <div class="row">
                                                    <div class="col-10 pr-0">
                                                      <div class="form-group has-required has-float-label">
                                                        <input type="text" id="contact0" name="march_buyer_contact[]" placeholder="Enter Contact Person (Name, Cell No, Email)" class="form-control" value="{{ $contact->bcontact_person }}" autocomplete="off" required />
                                                        <label for="march_buyer_contact" > Contact Person </label>
                                                      </div>
                                                    </div>
                                                    <div class="col-2">
                                                      @if($count==1)
                                                      <button type="button" class="btn btn-xs btn-outline-success AddContactBtn_bu">+</button>
                                                      @else
                                                      <button type="button" class="btn btn-xs btn-outline-danger RemoveBtn_bu">-</button>
                                                      @endif
                                                    </div>
                                                  </div>
                                                  <?php $count++; ?>
                                                    @endforeach
                                                    <div id="contactPersonData"></div>
                                                    @else
                                                    <div class="row">
                                                      <div class="col-10 pr-0">
                                                        <div class="form-group has-required has-float-label">
                                                          <input type="text" id="contact0" name="march_buyer_contact[]" placeholder="Enter Contact Person (Name, Cell No, Email)" class="form-control" value="{" autocomplete="off" required />
                                                          <label for="march_buyer_contact" > Contact Person </label>
                                                        </div>
                                                      </div>
                                                      <div class="col-2">
                                                        
                                                        <button type="button" class="btn btn-xs btn-outline-success AddContactBtn_bu">+</button>
                                                       
                                                      </div>
                                                    </div>

                                                  <div id="contactPersonData"></div>
                                                  @endif

                                                  
                                                </div>
                                                
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6">
                                          <div class="row">
                                            <div class="col-sm-3 col-xs-3">
                                                <button type="button" class="btn btn-success btn-sm" rel="tooltip" data-tooltip="Add Sample" data-tooltip-location="top"  data-toggle="modal" data-target="#sampleTypeModal" > <i class="fa fa-plus"></i> Sample <i class="glyphicon glyphicon-plus"></i> &nbsp; &nbsp; &nbsp; </button>
                                            </div>
                                            <div class="col-sm-9 col-xs-9" id="added_sample_type">
                                            </div>
                                          </div>
                                          <br>
                                          <div class="row">
                                            <div class="col-sm-3 col-xs-3">
                                                <button type="button" class="btn btn-success btn-sm" rel="tooltip" data-tooltip="Add Size Group" data-tooltip-location="top" data-toggle="modal" data-target="#addProductSizeModal" style=""> <i class="fa fa-plus"></i> Size Group <i class="glyphicon glyphicon-plus"></i></button>
                                            </div>
                                            <div class="col-sm-9 col-xs-9" id="added_product_size">
                                            </div>
                                          </div>
                                          <br>
                                          <div class="row">
                                            <div class="col-sm-3 col-xs-3">
                                                <button type="button" class="btn btn-success btn-sm" rel="tooltip" data-tooltip="Add Season" data-tooltip-location="top" data-toggle="modal" data-target="#addSeasonModal"> <i class="fa fa-plus"></i> Season <i class="glyphicon glyphicon-plus"></i> &nbsp; &nbsp;  </button>
                                            </div>
                                            <div class="col-sm-9 col-xs-9" id="added_season">
                                            </div>
                                            
                                          </div>
                                        </div>
                                          
                                    </div>
                                    <!-- Add Sample Type  Modal-->
                                    <div class="modal fade" id="sampleTypeModal" tabindex="-1" role="dialog" aria-labelledby="sampleTypeTitle" aria-hidden="true" style="display: none;">
                                        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                   <h5 class="modal-title" id="sampleTypeTitle">Add Sample Type</h5>
                                                   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                   <span aria-hidden="true">×</span>
                                                   </button>
                                                </div>
                                                <div class="modal-body">
                                                    
                                                    <div class="row">
                                                      <div class="col-10">
                                                        <div class="form-group has-required has-float-label">
                                                          <input type="text" id="sample0" name="sample_name[]" placeholder="Enter Sample Type" class="form-control" autocomplete="off" />
                                                          <label for="sample0" > Sample Type </label>
                                                          <div class="msg" style="color: red"></div>
                                                        </div>
                                                      </div>
                                                      <div class="col-2">
                                                        <button type="button" class="btn btn-xs btn-outline-success AddSampleBtn_bu">+</button>
                                                      </div>
                                                    </div>
                                                    <div id="sampleTypeData"></div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary" id="sampleTypeModalDone">Save changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Add product size modal  -->
                                    <div class="modal fade" id="addProductSizeModal" tabindex="-1" role="dialog" aria-labelledby="addProductSizeTitle" aria-hidden="true" style="display: none;">
                                        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                   <h5 class="modal-title" id="addProductSizeTitle">Add Size Group</h5>
                                                   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                   <span aria-hidden="true">×</span>
                                                   </button>
                                                </div>
                                                <div class="modal-body">
                                                    
                                                    <div class="form-group has-required has-float-label select-search-group">
                                                                
                                                        {{ Form::select('product_type', $productType, null, ['placeholder'=>'Select Product Type','id'=>'product_type','class'=> 'form-control', 'required']) }}
                                                        <label for="product_type"> Product Type  </label>
                                                    </div>
                                                    
                                                    <div class="form-group has-required has-float-label select-search-group">
                                                        <select name="gender" class="form-control" id="gender" required>
                                                          <option>Select</option>
                                                          <option value="Men's">Men's</option>
                                                          <option value="Ladies">Ladies</option>
                                                          <option value="Boys/Girls">Boys/Girls</option>
                                                          <option value="Girls">Girls</option>
                                                          <option value="Women's">Women's</option>
                                                          <option value="Men's & Ladies">Men's & Ladies</option>
                                                          <option value="Baby Boys/Girls">Baby Boys/Girls</option>
                                                        </select>
                                                        <label for="gender"> Gender  </label>
                                                      </div>
                                                    
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" id="sg_name" name="sg_name" placeholder="Enter Size Group Name " class="form-control" autocomplete="off" />
                                                        <label for="sg_name" > Size Group Name </label>
                                                    </div>
                                                    
                                                    <div class="form-group has-required has-float-label">
                                                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#sizeModal" style="width: 100%">Select Size Group</button>
                                                        <div id="show_selected_sizes" style="padding-top: 10px; margin: 0px; padding-left: 0px; padding-right: 0px;">
                                                            </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer" >
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary" id="addProductSizeModalDone">Save changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Select Size Items Modal -->
                                    <div class="modal fade" id="sizeModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabelTitle" aria-hidden="true" style="display: none;">
                                        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
                                        <div class="modal-content">
                                          
                                          <div class="modal-header">
                                               <h5 class="modal-title" id="sizeLabelTitle">Add Size Group</h5>
                                               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                               <span aria-hidden="true">×</span>
                                               </button>
                                            </div>
                                          <div class="modal-body">
                                            @foreach($sizeModalData AS $modalData)
                                            {!! $modalData !!}
                                            @endforeach
                                          </div>
                                          <div class="modal-footer" >
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary" id="sizeModalDone">Save changes</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>

                                    <!-- Add Season Modal-->
                                    <div class="modal fade" id="addSeasonModal" tabindex="-1" role="dialog" aria-labelledby="addSeasonModalTitle" aria-hidden="true" style="display: none;">
                                        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                   <h5 class="modal-title" id="addSeasonModalTitle">Add Season</h5>
                                                   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                   <span aria-hidden="true">×</span>
                                                   </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" id="se_name" name="se_name" placeholder="Enter Season Name" class="form-control" autocomplete="off" />
                                                        <label for="se_name" > Season Name </label>
                                                        
                                                    </div>
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="month" class="form-control" id="se_mm_start" name="se_mm_start" placeholder="Start Month-Year"required="required" value="{{ (request()->month_year?request()->month_year:date('Y-m') )}}"autocomplete="off" />
                                                        <label for="se_mm_start" > Start Month-Year </label>
                                                        
                                                    </div>
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="month" class="form-control" id="se_mm_end" name="se_mm_end" placeholder="End Month-Year"required="required" value="{{ (request()->month_year?request()->month_year:date('Y-m') )}}"autocomplete="off" />
                                                        <label for="se_mm_end" > End Month-Year </label>
                                                        
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                   <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                   <button type="button" class="btn btn-primary" id="addSeasonModalDone">Save changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   <!--  <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <button class="btn btn-outline-success btn-md" type="button" id="buyerAddBtn"><i class="fa fa-save"></i> Save</button>
                                            </div>
                                        </div>
                                    </div> -->
                                </form> 
                            </div>
                          </div>
                      </div>
                   
                </div>
                
                
            </div>
       </div>
    </div>
  </div><!-- /.page-content -->

    

    @push('js')

    <script type="text/javascript">
      $(document).ready(function(){
          var cas= "{{ $brandMax }}";
          cas= parseInt(cas);
          if(cas==null) cas=0;
          else cas++;
      
      
      
          $('body').on('click', '.AddBtnBrand', function(){
      
              //Add more Brand
              var brandData = '<div class="form-group">\
                          <label class="col-sm-3 control-label no-padding-right" for="brand_name" ></label>\
                          <div class="col-sm-9">\
                              <input type="text" id="brand_name" name="brand_name['+(cas++)+']" placeholder="Brand name" class="col-sm-10" data-validation="required length custom" data-validation-length="1-50" />\
                              <div class="form-group col-sm-2 no-padding">\
                                  <button type="button" class="btn btn-sm btn-danger RemoveBtnBrand" style="height: 30px; width: 30px;" style="height: 30px; width: 30px;">-</button>\
                              </div>\
                          </div>\
                      </div>';
              $("#BrandName").append(brandData);
          });
      
          $('body').on('click', '.RemoveBtnBrand', function(){
              $(this).parent().parent().parent().remove();
          });
      
              //Add More1
      
              var data= '<div class="form-group">\
                          <label class="col-sm-3 control-label no-padding-right" for="march_buyer_contact"></label>\
                          <div class="col-sm-9">\
                              <textarea name="march_buyer_contact[]" id="scp_details" class="col-xs-10" placeholder="Contact Person"  data-validation="required length" data-validation-length="0-128"></textarea>\
                              <div class="form-group col-xs-2 no-padding">\
                                  <button type="button" class="btn btn-sm btn-danger RemoveBtn">-</button>\
                              </div>\
                          </div>\
                      </div>';
              $('body').on('click', '.AddBtn', function(){
                  $(".contactPersonData").append(data);
              });
      
              $('body').on('click', '.RemoveBtn', function(){
                  $(this).parent().parent().parent().remove();
              });
      
      
          ///Data TAble Buyer///
           $('#dataTables').DataTable({
              pagingType: "full_numbers" ,
              // searching: false,
              // "lengthChange": false,
              // 'sDom': 't'
              "sDom": '<"F"tp>'
      
          });
          var contractdata2 = $("#contactPersonData2").html();
          var modal = $("#addBrandModal");
          $('body').on('click', '.AddBtn2', function(){
            console.log('click');
            $("#contactPersonData2").append(contractdata2);
          });
      
          $('body').on('click', '.RemoveBtn2', function(){
            $(this).parent().parent().parent().remove();
          });
          var data2 = $("#sampleTypeData").html();
          $('body').on('click', '.AddBtn_bu', function(){
            $("#sampleTypeData").append(data2);
          });
      
          $('body').on('click', '.RemoveBtn_bu', function(){
            $(this).parent().remove();
          });
      
          var modal = $("#sizeModal");
          $("body").on("click", "#sizeModalDone", function(e) {
      
            var data="";
            //-------- modal actions ------------------
            modal.find('.modal-body input[type=checkbox]').each(function(i,v) {
              if ($(this).prop("checked") == true)
              {
                console.log($(this).next().text());
                data+= '<button type="button" class="btn btn-sm" style="margin:2px; padding:2px;">'+$(this).next().text()+'</button>';
                data+= '<input type="hidden" name="seleted_sizes[]" value="'+$(this).next().text()+'"></input>';
      
              }
            });
            modal.modal('hide');
            $("#show_selected_sizes").html(data);
          });
      
          var modal2 = $("#sampleTypeModal");
          if(modal2.find('input[name="sample_name[]"]').val()){
            console.log('op');
            var datas="";
            var tr_end = 0;
            //-------- modal actions ------------------
            datas += '<table class="table" style="margin-top: 0px;">';
            datas += '<tbody>';
            modal2.find('input[name="sample_name[]"]').each(function(i,v) {
              if ($(this).val()) {
                  if((i/4) % 1 === 0) {
                      data += '<tr>';
                      tr_end = i+3;
                  }
                datas += '<td style="border: 1px solid lightgray;" class="text-center"><strong>'+$(this).val()+'</strong></td>';
                datas+= '<input type="hidden" name="opr_id[]" value="'+$(this).val()+'"></input>';
                  if(tr_end == 4) {
                      data += '</tr>';
                  }
              }
            });
            datas += '</tbody>';
            datas += '</table>';
            $("#added_sample_type").html(datas);
          }
          $("body").on("click", "#sampleTypeModalDone", function(e) {
            //console.log();
            //var sampleType = modal2.find('input[name="sample_name[]"]').val();
            if(modal2.find('input[name="sample_name[]"]').val()){
              var data="";
              var tr_end = 0;
              //-------- modal actions ------------------
              data += '<table class="table" style="margin-top: 0px;">';
              data += '<tbody>';
              modal2.find('input[name="sample_name[]"]').each(function(i,v) {
                if ($(this).val()) {
                  if((i/4) % 1 === 0) {
                      data += '<tr>';
                      tr_end = i+3;
                  }
                  data += '<td style="border: 1px solid lightgray;" class="text-center"><strong>'+$(this).val()+'</strong></td>';
                  data+= '<input type="hidden" name="opr_id[]" value="'+$(this).val()+'"></input>';
                  if(tr_end == 4) {
                      data += '</tr>';
                  }
                }
              });
              data += '</tbody>';
              data += '</table>';
              $("#added_sample_type").html(data);
            }
            modal2.modal('hide');
      
          });
      
          //Product Size Modal
              var modal3 = $("#addProductSizeModal");
              $("body").on("click", "#addProductSizeModalDone", function(e) {
                  if(modal3.find('input[name="sg_name"]').val() ){
                      var data="";
                      var tr_end = 0;
                      //-------- modal actions ------------------
                      data += '<table class="table table-bordered">';
                      // gender
                      data += '<tr>';
                      data += '<td style="font-weight:bold">Gender</td>';
                      data += '<td>'+modal3.find('select[name="gender"]').attr('selected', true).val()+'</td>';
                      data += '</tr>';
                      // group name
                      data += '<tr>';
                      data += '<td style="font-weight:bold">Group Name</td>';
                      modal3.find('input[name="sg_name"]').each(function(i,v) {
                      if ($(this).val() != null) {
                              data += '<td>'+$(this).val();
                              data += '<input type="hidden" name="opr_id[]" value="'+$(this).val()+'"></input>';
                              data += '</td>';
                          }
                      });
                      data += '</tr>';
                      // product type
                      data += '<tr>';
                      data += '<td style="font-weight:bold">Product Type</td>';
                      data += '<td>'+modal3.find('select[name="product_type"] option:selected').text()+'</td>';
                      data += '</tr>';
                      // size
                      data += '<tr>';
                      data += '<td style="font-weight:bold">Sizes</td>';
                      data += '<td>';
                      modal.find('.modal-body input[type=checkbox]').each(function(i,v) {
                          if ($(this).prop("checked") == true) {
                              if(i == 0) {
                                  data += $(this).next().text()+', ';
                              } else {
                                  data += $(this).next().text()+', ';
                              }
                          }
                      });
                      data += '</td>';
                      data += '</tr>';
      
                      data += '</table>';
                      $("#added_product_size").html(data);
                  }
              modal3.modal('hide');
              });
      
              //end of product size modal
      
          var modal4 = $("#addBrandModal");
          $("body").on("click", "#addBrandModalDone", function(e) {
            if(modal4.find('input[name="march_brand_name2"]').val() && $('#brand_country :selected').val()){
            var data="";
            var tr_end = 0;
            //-------- modal actions ------------------
            data += '<table class="table" style="margin-top: 0px;">';
            data += '<thead>';
            data += '<tr>';
            data += '<td colspan="3" class="text-center">Brand Name</td>';
            data += '<td colspan="3" class="text-center">Country</td>';
            data += '</tr>';
            data += '</thead>';
            data += '<tbody>';
            data += '<tr>';
            data += '<td style="border-bottom: 1px solid lightgray;" class="text-center" colspan="3"><strong>'+modal4.find('input[name="march_brand_name2"]').val()+'</strong></td>';
            data += '<td style="border-bottom: 1px solid lightgray;" class="text-center" colspan="3"><strong>'+$('#brand_country :selected').text()+'</strong></td>';
            data+= '<input type="hidden" name="opr_id[]" value="'+$(this).val()+'"></input>';
            data += '</tr>';
            data += '</tbody>';
            data += '</table>';
            $("#added_brand").html(data);
          }
          modal4.modal('hide');
          });
          var modal5 = $("#addSeasonModal");
          $("body").on("click", "#addSeasonModalDone", function(e) {
            //e.prevendefault();
            if(modal5.find('input[name="se_name"]').val() && modal5.find('input[name="se_mm_start"]').val() && modal5.find('input[name="se_mm_end"]').val()){
      
            var data="";
            var tr_end = 0;
            //-------- modal actions ------------------
            data += '<table class="table table-bordered" style="margin-top: 0px;">';
            data += '<thead>';
            data += '<tr>';
            data += '<td colspan="3" class="text-center">Season</td>';
            data += '<td colspan="3" class="text-center">Start</td>';
            data += '<td colspan="3" class="text-center">End</td>';
            data += '</tr>';
            data += '</thead>';
            data += '<tbody>';
            data += '<tr>';
            data += '<td style="border: 1px solid lightgray;" class="text-center" colspan="3"><strong>'+modal5.find('input[name="se_name"]').val()+'</strong></td>';
            data += '<td style="border: 1px solid lightgray;" class="text-center" colspan="3"><strong>'+modal5.find('input[name="se_mm_start"]').val()+'</strong></td>';
            data += '<td style="border: 1px solid lightgray;" class="text-center" colspan="3"><strong>'+modal5.find('input[name="se_mm_end"]').val()+'</strong></td>';
            data+= '<input type="hidden" name="opr_id[]" value="'+$(this).val()+'"></input>';
            data += '</tr>';
            data += '</tbody>';
            data += '</table>';
            $("#added_season").html(data);
          }
          modal5.modal('hide');
      
          });
      
      });

      //Add More Buyer Contact Person
      var co=1;
            $(".AddContactBtn_bu").on('click',function(){
              cohtml = '<div class="row"><div class="col-10 pr-0"><div class="form-group has-float-label">';
              cohtml += '<input type="text" id="contact'+co+'" name="march_buyer_contact[]" placeholder="Enter Contact Person (Name, Cell No, Email)" class="form-control march_buyer_contact"/>';
              cohtml += '<label for="contact'+co+'"> Contact Person </label></div></div><div class="col-2">';
              cohtml += '<button type="button" class="btn btn-xs btn-outline-danger RemoveBtn_bu">-</button></div></div>';
              
              $('#contactPersonData').append(cohtml);
              $('#contact'+co).focus();
              co++;
            });

      //Add more Brand Name
      var ba=1;
            $(".AddBtnBrand_bu").on('click',function(){
              bahtml = '<div class="row"><div class="col-10 pr-0"><div class="form-group has-required has-float-label">';
              bahtml += '<input type="text" id="brand'+ba+'" name="brand_name[]" placeholder="Enter Brand name" class="form-control brand_name"/>';
              bahtml += '<label for="brand'+ba+'"> Brand name </label>';
              bahtml += '</div></div><div class="col-2">';
              bahtml += '<button type="button" class="btn btn-xs btn-outline-danger RemoveBtn_bu">-</button></div></div>';
              
              $('#addBrand').append(bahtml);
              $('#brand'+ba).focus();
              ba++;
            });
          //Remove butn 
            $('body').on('click', '.RemoveBtn_bu', function(){
            $(this).parent().parent().remove();
        });
      </script>
    @endpush
@endsection

