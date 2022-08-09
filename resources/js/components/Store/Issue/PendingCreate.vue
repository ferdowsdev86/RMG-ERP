<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class='row'>
                            <div class='col-xs-12 col-sm-4 pr0'>
                                <div class="form-group has-float-label mb-0">
                                    <input type="text" class="form-control" autofocus id="bar_code" @input="addItem()" v-model="fields.bar_code" placeholder="Bar Code">
                                    <label for="bar_code">Bar Code </label>
                                </div>
                            </div>
                            <div class='col-xs-12 col-sm-2 pl-0 pr-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="text" class="form-control" id="unit" placeholder="Unit name" :value="attributes.requisition.unit_name" readonly>
                                    <input type="hidden" v-model="fields.requisition_id">
                                    <label for="unit">Unit </label>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="text" class="form-control" id="department" placeholder="department name" :value="attributes.requisition.department_name" readonly>
                                    <label for="department">Department </label>
                                </div>
                            </div>
                            <div class='col-xs-12 col-sm-2'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="date" class="form-control" id="serviceDate" placeholder="Issue Date" v-model="fields.issue_date" required>
                                    <label for="serviceDate">Issue Date</label>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div> 

                <div class="item_section issue-item-section">
                    <table class="table table-bordered table-hover table-fixed table-head issue-table-section table-quick" id="itemList">
                        <thead>
                            <tr class="text-center active">
                                <th width="15" class="vertical-align">SL</th>
                                <th width="220" class="vertical-align">Item Description</th>
                                <th width="100" class="vertical-align">Rack No</th>
                                <th width="130" class="vertical-align">UOM</th>
                                <th width="80" class="vertical-align">Stock Qty</th>
                                <th width="80" class="vertical-align">Request Qty</th>
                                <th width="80" class="vertical-align">Delivery Qty</th>
                                <th width="80" class="vertical-align">Price*Qty</th>
                                <th width="80" class="vertical-align">value</th>
                            </tr>
                            
                        </thead>
                        
                        <tbody class="issue-xyz-body">
                            <tr v-for="(item, k) in selectedItems" :key="k" class="text-center active">
                                <td>{{k+1}}</td>
                                <td>
                                    <input type="hidden" v-model="item.item_id" >
                                    <input type="hidden" v-model="item.rack_id" >
                                    <p>{{ item.item_name }}</p>
                                </td>
                                
                                <td>
                                    <p>{{ item.rack_name }}</p>
                                </td>
                                <td>
                                    <p>{{ item.uom_name }}</p>
                                </td>
                                <td><input type="number" class="form-control" v-model="item.stock_qty" readonly></td>
                                <td><input type="number" class="form-control" v-model="item.request_qty" readonly></td>
                                <td>
                                    <input v-if="entryType === 0" type="number" class="form-control" v-model="item.qty" :ref="'qty-'+k" @input="calculateValue(k)" min="0" :max="item.request_qty">
                                    <input v-if="entryType === 1" type="number" class="form-control" v-model="item.qty" :ref="'qty-'+k" min="0" :max="item.request_qty" readonly>
                                </td>
                                <td>
                                    <!-- <input type="number" class="form-control" v-model="item.price" @input="calculateValue(k)"> -->
                                    <span v-for="seq, k in item.qty_seg">
                                        {{ seq.price }} * {{ seq.qty }} <span v-if="item.qty_seg.length-1 !== k"><br></span>
                                    </span>
                                    <!-- <input type="hidden" class="form-control" v-model="item.qty_seg"> -->
                                </td>
                                <td><input type="number" class="form-control" v-model="item.value" readonly disabled></td>
                            </tr>
                        </tbody>
                    </table>
                </div>  
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class='row'>
                            <div class='col-xs-12 col-sm-8 pr0'>
                                <div class="form-group has-float-label mb-0">
                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div>
                            </div> 
                            <div class="col-xs-12 col-sm-2"></div>
                            <div class='col-xs-12 col-sm-2 pr0'>
                                <div class="form-horizontal amount_section">
                                    <div class="form-group has-float-label mb-0">
                                        <input type="number" v-model="fields.sub_total" class="form-control" id="total-amount" placeholder="Total" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" step="any" readonly>
                                        <label for="total-amount">Total &nbsp;</label> 
                                    </div>
                                </div>
                                <br>
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" @click="previewInvoice" class="btn btn-outline-success"> <i class="fa fa-eye"></i> Preview</button> 
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>
                </div>
                <!-- modal open -->
                <div class="modal fade apps-modal" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content" style="height:auto;width: 75%;left: 12%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                            <div class="content-area p-4">
                                <h4 class="font-weight-bold text-center"> Issue Preview </h4>
                                <hr>
                                <div class="item_section">
                                    <table class="table table-bordered table-hover table-fixed table-head table-quick " id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                               
                                                <th rowspan="2" width="15" class="vertical-align">SL</th>
                                                <th rowspan="2" width="150" class="vertical-align">Item Description </th>
                                                <th rowspan="2" width="120" class="vertical-align">Rack No</th>
                                                <th rowspan="2" width="80" class="vertical-align">UOM</th>
                                                <th rowspan="2" width="100" class="vertical-align">Request Qty </th>
                                                <th rowspan="2" width="100" class="vertical-align">Delivery Qty</th>
                                                <th rowspan="2" width="80" class="vertical-align">Price*Qty</th>
                                                <th rowspan="2" width="80" class="vertical-align">value</th>
                                            </tr>
                                            
                                        </thead>
                                        
                                        <tbody class="">
                                            <tr v-for="(item, k) in selectedItems" :key="k" class="text-center active">
                                                <td>{{k+1}}</td>
                                                <td>
                                                    <p>{{ item.item_name }}</p>
                                                </td>
                                                
                                                <td>
                                                    <p>{{ item.rack_name }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ item.uom_name }}</p>
                                                </td>
                                                <td>{{ item.request_qty }}</td>
                                                <td>{{ item.qty }}</td>
                                                <td>
                                                    
                                                    <span v-for="seq, k in item.qty_seg">
                                                        {{ seq.price }} * {{ seq.qty }} <span v-if="item.qty_seg.length-1 !== k"><br></span>
                                                    </span>
                                                    
                                                </td>
                                                <td>{{ parseFloat(item.value).toFixed(2) }}</td>
                                            </tr>
                                            <tr v-if="selectedItems.length === 0">
                                                <td colspan="9" class="text-center"> No data found!</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div> 
                                
                                <div class="row">
                                    <div class="col-sm-8">
                                        <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                    </div>
                                    <div class="col-sm-2">
                                        
                                        <div style="display: flex; justify-content: center;">
                                            <div class="info-box1">

                                                <!-- <p>Total Price</p>  -->
                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Price"  class="number"> {{ fields.sub_total }}</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="submit-invoice invoice-save-btn pull-right">
                                            <button type="button" id="save-form" class="btn btn-outline-success" @click="saveInvoice"> <i class="fa fa-save"></i> Save &nbsp; </button> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
                <!-- modal requisition open -->
                <div class="modal fade apps-modal" id="requisitionModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content" style="height:auto;width: 75%;left: 12%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                            <div class="content-area p-4">
                                <h4 class="font-weight-bold text-center"> Requisition Preview </h4>
                                <hr>
                                <div class="item_section">
                                    <table class="table table-bordered table-hover table-fixed table-head table-quick " id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                               
                                                <th width="15" class="vertical-align">SL</th>
                                                <th width="150" class="vertical-align">Item Description </th>
                                                <th width="120" class="vertical-align">Rack No</th>
                                                <th width="80" class="vertical-align">UOM</th>
                                                <th width="100" class="vertical-align">Request Qty </th>
                                                <th width="100" class="vertical-align">Action </th>
                                            </tr>
                                            
                                        </thead>
                                        
                                        <tbody class="">
                                            <tr v-for="(item, k) in itemHistory" :key="k" class="text-center active">
                                                <td>{{k+1}}</td>
                                                <td>
                                                    <p>{{ item.item_name }}</p>
                                                </td>
                                                
                                                <td>
                                                    <p>{{ item.rack_name }}</p>
                                                </td>
                                                <td>
                                                    <p>{{ item.uom_name }}</p>
                                                </td>
                                                <td>{{ item.request_qty }}</td>
                                                <td>
                                                    <a @click="manualAddItem(item.item_id)" class="btn btn-sm btn-outline-success"><i class="fa fa-check"></i></a>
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
</template>
<script>
export default {
    name: "StoreIssueCreate",
    data() {
        return {
            url: window.location.origin,
            fields:{
                unit_id: '',
                bar_code: '',
                department_id: '',
                sub_total: 0,
            },
            items:[],
            itemHistory:[],
            getItems: [],
            selectedItems: [],
            selectedKey: '',
            entryType: 1
        };
    },
    props: ['attributes'],
    computed: {
        
    },
    
    methods: {
        calculateValue(k){
            let items = this.selectedItems;
            let stockQty = items[k].stock_qty;
            
            let requestQty = items[k].request_qty;
            let qty = items[k].qty;

            if(parseFloat(qty) > parseFloat(stockQty)){
                $.notify('Quantity not grater then stock quantity!', 'error');
                items[k].qty = items[k].stock_qty;
                qty = items[k].qty;
            }else if(parseFloat(qty) > parseFloat(requestQty)){
                $.notify('Delivery Quantity is grater then request quantity!', 'error');
                items[k].qty = items[k].request_qty;
                qty = items[k].qty;
            }
            if(qty < 0){
                $.notify('Quantity not less then 0', 'error');
                items[k].qty = 0;
                qty = items[k].qty;
            }
            let price = items[k].price;
            let qtyPrice = items[k].qty_price;
            let value = 0, reqQty = qty;
            let qty_seg = [];
            $.each(qtyPrice, function(index, val) {
                if(reqQty > 0){
                    let qtyData = [];
                    price = val.price;
                    if(val.remaining_qty >= reqQty){
                        qtyData = {
                            'id' : val.id,
                            'qty' : reqQty,
                            'price' : val.price,
                        };
                        value += (val.price * reqQty);
                        reqQty = 0;
                    }else if(val.remaining_qty > 0){
                        value += (val.price * val.remaining_qty);
                        reqQty -= val.remaining_qty;
                        qtyData = {
                            'id' : val.id,
                            'qty' : val.remaining_qty,
                            'price' : val.price,
                        };
                    }
                    qty_seg.push(qtyData);
                }
                
            });
            items[k].qty_seg = qty_seg;
            items[k].price = price;
            // items[k].value = price * qty;
            items[k].value = value;
            this.calculateTotal();
        },
        calculateTotal(){
            let subTotal = 0;
            $.each(this.selectedItems, function(index, val){
                if(val.value !== ''){
                    subTotal += val.value;
                }
            });

            this.fields.sub_total = parseFloat(subTotal).toFixed(2);
        },
        saveInvoice(){
            if(this.selectedItems.length > 0){
                $('.app-loader').show();
                this.fields.item_details = this.selectedItems;
                axios.post(this.url+'/store/issue-pending', this.fields)
                .then(response => {
                    $('.app-loader').hide();
                    console.log(response.data);
                    $.map(response.data.message, function(value, index) { 
                        $.notify(value, response.data.type);
                    });
                    
                    if(response.data.type === 'success'){
                        window.location.href = response.data.url;
                    }
                    
                    
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                    console.log(error)
                })
            }else{
                $.notify('No Item Found!', 'error');
            }
            
        },
    
        addItem(){
            let item_length = this.fields.bar_code.length;
            if(item_length === 12){
                let bar_code = this.fields.bar_code;
                let item_id = parseInt(bar_code.slice(0, 6));
                let remainingCode = bar_code.slice(6, 11);
                let pcs = parseInt(remainingCode);
                let weight = parseFloat(remainingCode/1000);
                let matchKey = '';
                let data = [];
                this.items.map(function(item, k) {
                    if(parseInt(item_id) === parseInt(item.item_id)){
                        if(item.uom_name === 'Piece'){
                            item.qty = pcs; 
                        }else{
                            item.qty = weight;
                        }
                        matchKey = k;
                        data = item;
                        return ;
                    }
                });
                this.fields.bar_code = '';
                if(matchKey !== ''){
                    this.entryType = 1;
                    //this.items.splice(matchKey, 1);
                    if(this.selectedItems.length > 0){
                        let flag = 0;
                        this.selectedItems.filter(function(item){
                            if(item.item_id === data.item_id){
                                flag = 1;
                                item.qty += parseFloat(data.qty);
                            }
                        })
                        if(flag === 0){
                            this.selectedItems.push(data);
                        }
                        this.calculateValue(this.selectedItems.length-1)
                    }else{
                        this.selectedItems = [data];
                        this.calculateValue(0)
                    }
                }else{
                    console.log(item_id)
                    $.notify('Item Not Found!', 'error');
                }
            }
        },
        previewInvoice(){
            $("#previewModal").modal('show');
            $("#save-form").focus();
        },
        manualAddItem(item_id){
            let matchKey = '';
            let data = [];
            this.items.map(function(item, k) {
                if(parseInt(item_id) === parseInt(item.item_id)){
                    item.qty = item.request_qty;
                    item.entry_type = 0;
                    matchKey = k;
                    data = item;
                    return ;
                }
            });
            this.fields.bar_code = '';
            if(matchKey !== ''){
                this.entryType = 0;
                this.items.splice(matchKey, 1);
                if(this.selectedItems.length > 0){
                    this.selectedItems.push(data);
                    this.calculateValue(this.selectedItems.length-1)
                }else{
                    this.selectedItems = [data];
                    this.calculateValue(0)
                }
            }else{
                $.notify('Item Not Found!', 'error');
            }
        }
        
    },
    mounted() {
        this.items = this.attributes.requisition.details;
        this.itemHistory = this.attributes.item_history;
        this.fields.issue_date = this.attributes.idate;
        this.fields.unit_id = this.attributes.requisition.unit_id;
        this.fields.department_id = this.attributes.requisition.department_id;
        this.fields.requisition_id = this.attributes.requisition.id;
    }
};

window.addEventListener('keydown', function(e) {
    if(e.code === 'F4'){
        $("#bar_code").val('').focus();
    }else if(e.code === 'F8'){
        $("#remarks").focus();
    }else if(e.code === 'F9'){
        $("#previewModal").modal('show');
        $("#save-form").focus();
    }else if(e.code === 'F2'){
        $("#requisitionModal").modal('show');
    }else if(e.which === 13){
        if($('#previewModal.show').length > 0){
            $("#save-form").click();
        }
    }
});
</script>


<style>

    .border-panel{
        border-radius: 7px;
        border: 1px solid #ccc;
    }
    #autosuggest__input {
      outline: none;
      position: relative;
      display: block;
      border: 1px solid #616161;
      padding: 10px;
      width: 100%;
      box-sizing: border-box;
      -webkit-box-sizing: border-box;
      -moz-box-sizing: border-box;
    }

    #autosuggest__input.autosuggest__input-open {
      border-bottom-left-radius: 0;
      border-bottom-right-radius: 0;
    }

    .autosuggest__results-container {
      position: relative;
      width: 100%;
    }

    .autosuggest__results {
      font-weight: 300;
      margin: 0;
      position: absolute;
      z-index: 10000001;
      width: 100%;
      border: 1px solid #e0e0e0;
      border-bottom-left-radius: 4px;
      border-bottom-right-radius: 4px;
      background: white;
      padding: 0px;
    }

    .autosuggest__results ul {
      list-style: none;
      padding-left: 0;
      margin: 0;
    }

    .autosuggest__results .autosuggest__results-item {
      cursor: pointer;
      padding: 15px;
    }

    #autosuggest ul:nth-child(1) > .autosuggest__results_title {
      border-top: none;
    }

    .autosuggest__results .autosuggest__results_title {
      color: gray;
      font-size: 11px;
      margin-left: 0;
      padding: 15px 13px 5px;
      border-top: 1px solid lightgray;
    }

    .autosuggest__results .autosuggest__results-item:active,
    .autosuggest__results .autosuggest__results-item:hover,
    .autosuggest__results .autosuggest__results-item:focus,
    .autosuggest__results
      .autosuggest__results-item.autosuggest__results-item--highlighted {
      background-color: #F6F6F6;
    }
    .issue-item-section{
        height: calc(45vh);
        padding-bottom: 10px;
        overflow: auto;
        top: 0;
    }
    .issue-item-section{
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-bottom: 15px;
    }
    .issue-table-section {
        margin-bottom: 0;
    }
    .table-quick thead tr th {
        border-right: 1px solid #ccc;
    }

</style>