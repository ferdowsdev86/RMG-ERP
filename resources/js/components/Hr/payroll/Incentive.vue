<template>
  <div>
    <div class="row">
      <div class="col">
        <div class="iq-accordion career-style mat-style  ">
          <div class="iq-card iq-accordion-block">
             <div class="active-mat clearfix">
                <div class="container-fluid">
                   <div class="row">
                      <div class="col-sm-12"><a class="accordion-title"><span class="header-title"> Upload File </span> </a></div>
                   </div>
                </div>
             </div>
             <div class="accordion-details">
                <div class="row1">
                    <div class="col-12">
                        <form class="" role="form" id="employeeWiseSalary">
                            <div class="panel">
                                  <div class="panel-body">
                                      <div class="row">
                                          <div class="col-sm-6">
                                              <div class="form-group has-float-label has-required select-search-group">
                                                  
                                                  <label for="as_id">Employees</label>
                                              </div>
                                          </div>
                                          <div class="col-sm-2">
                                            <div class="form-group has-float-label select-search-group">
                                              <select name="formattype" class="form-control capitalize select-search" id="formattype" >
                                                  <option value="0" selected>Single</option>
                                                  <option value="1">Combine</option>
                                              </select>
                                              <label for="formattype">Format</label>
                                            </div>
                                          </div>
                                          <div class="col-sm-2">
                                              <div class="form-group has-float-label has-required">
                                                
                                                <label for="emp-month">Month</label>
                                              </div>
                                          </div>
                                          <div class="col-sm-2">
                                              <button onclick="individual()" type="button" class="btn btn-primary btn-sm" id="individualBtn"><i class="fa fa-save"></i> Generate</button>
                                              
                                          </div>
                                      </div>
                                  </div>
                            </div>
                        </form>
                    </div>
                </div>
             </div>
          </div>
          <div class="iq-card iq-accordion-block accordion-active">
             <div class="active-mat clearfix">
                <div class="container-fluid">
                   <div class="row">
                      <div class="col-sm-12"><a class="accordion-title"><span class="header-title"> Entry Base </span> </a></div>
                   </div>
                </div>
             </div>
             <div class="accordion-details">
                <div class="panel">
                  <div class="panel-body">  
                    <div class="content-body">
                      <div class='table-wrapper-scroll-y table-custom-scrollbar'>
                          <table class="table table-bordered table-hover table-fixed" id="itemList">
                              <thead>
                                  <tr class="text-center active">
                                      <th width="2%">
                                          <button class="btn btn-sm btn-outline-success addmore" type="button"><i class="fa fa-plus"></i></button>
                                      </th>
                                      <th width="2%">SL.</th>
                                      <th width="15%">Id</th>
                                      <th width="15%">Name</th>
                                      <th width="15%">Designation</th>
                                      <th width="15%">Department</th>
                                      <th width="8%">Floor</th>
                                      <th width="8%">Line</th>
                                      <th width="8%">Amount</th>
                                  </tr>
                              </thead>
                              <tbody>
                                <tr>
                                    <td>
                                        <button class="btn btn-outline-danger delete btn-sm" type="button" id="deleteItem1" onClick="deleteItem(this.id)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                    <td>1</td>
                                    <td>
                                        <input type="text" data-type="productCode" name="itemCode[]" id="itemNo_1" class="form-control autocomplete_txt" autocomplete="off" >
                                    </td>
                                    <td>
                                        <input type="text" data-type="productName" name="itemName[]" id="itemName_1" class="form-control autocomplete_txt" autofocus="autofocus" autocomplete="off" required>
                                        <input type="hidden" data-type="productCategory" id="itemCategory_1" class="form-control category_txt" autocomplete="off">
                                    </td>
                                    <td>
                                        <input type="number" step="any" min="0" value="1" name="ava_quantity[]" id="ava_quantity_1" class="form-control changesNo" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;">
                                    </td>
                                    <td>
                                        <input type="number" step="any" min="1" value="1" name="quantity[]" id="quantity_1" class="form-control changesNo quantity" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()">
                                    </td>
                                    <td>
                                        <input type="number" step="any" min="0" value="0" name="price[]" id="price_1" class="form-control changesNo" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()">
                                    </td>
                                    <td>
                                        <input type="number" step="any" min="0" value="0" name="purchase_price[]" id="purchaseprice_1" class="form-control changesNo" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()">
                                    </td>
                                    
                                    <td>
                                        <input type="number" step="any" id="purchasetotal_1" class="form-control purchasetotalLinePrice" autocomplete="off" onkeypress="return IsNumeric(event);" value="0" ondrop="return false;" onpaste="return false;" readonly>
                                    </td>
                                </tr>
                              </tbody>
                          </table>
                      </div>
                    </div>
                  </div>
                </div>
             </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
    
    export default {
        //name: "Incentive-Bonus",
        data() {
          return {
            errors: {},
            url:window.location.origin, 
            resultData:{},
          }
        },
        
        methods:{
          
        },
        mounted(){
          // console.log(this.resultFlag)
        }
    }
</script>
<style>
  p span, p span font{
      font-size: 10px;
  }
  .iq-accordion-block {
    margin-bottom: 15px !important;
    padding: 10px 0;
  }
</style