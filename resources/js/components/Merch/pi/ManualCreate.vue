<template>
    <div>
        <div class="section-content">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class='col-sm-3 pr0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_name" :reduce="hr_unit_name=>hr_unit_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                                    <template slot="option.hr_unit_id" slot-scope="option">
                                        <div style="display: flex; align-items: baseline">
                                        <p>{{ option.hr_unit_name }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="unit">Unit </label>
                            </div>
                        </div>
                        <div class='col-sm-3 pr0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.buyer_id" :options="attributes.buyer" label="b_name" :reduce="b_name=>b_name.b_id" placeholder="Choose Buyer..." id="buyer">
                                    <template slot="option.b_id" slot-scope="option">
                                        <div style="display: flex; align-items: baseline">
                                        <p>{{ option.b_name }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="buyer">Buyer </label>
                            </div>
                        </div>
                        <div class='col-sm-3 pr0'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.supplier_id" :options="attributes.supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier">
                                    <template slot="option.sup_id" slot-scope="option">
                                        <div style="display: flex; align-items: baseline">
                                        <p>{{ option.sup_name }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="supplier">Supplier </label>
                            </div>
                        </div>
                        <div class="col-2">
                            <button type="button" class="btn btn-outline-success btn-md" @click="bookingFilter()"><i class="fa fa-search"></i> Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- load modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
          <div class="modal-dialog modal-lg right-modal-width" role="document" > 
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-7 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Booking Item </h5>
                        </div>
                        <div class="col-md-5 d-flex justify-content-end">
                            <div class="icon-input">
                                <input
                                class="form-control float-right"
                                style="width: 250px"
                                type="text"
                                v-model="searchValue" placeholder="Search..."
                                />
                                <i class="fa fa-search"></i>
                            </div>
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    

                    
                </div>
                <div class="modal-body px-0" style="padding-top: 0;">
                    <div class="col-12 h-min-400 px-0">
                      <div class="modal-content-result px-0" id="content-result-common">
                        <div v-if="itemLoading" class="animationLoading">
                            <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                        </div>
                        <div v-else class="item_section">
                            <div class="panel">
                                <div class="panel-body px-0">
                                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                                <th> &nbsp; </th>
                                                <th class="vertical-align">Order No </th>
                                                <th class="vertical-align">Season </th>
                                                <th class="vertical-align">Item Description </th>
                                                <th class="vertical-align">Supplier</th>
                                                <th class="vertical-align">Article</th>
                                                <th class="vertical-align">Color</th>
                                                <th class="vertical-align">Unit Consumption</th>
                                                <th class="vertical-align">UOM</th>
                                                <th class="vertical-align">Size</th>
                                                <th class="vertical-align">Currency</th>
                                                <th class="vertical-align">Unit Price</th>
                                                <th class="vertical-align">Required Qty</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody class="xyz-body" v-for="(category, key) in orderList">
                                            <tr class="active" :key="key+category.name">
                                                <td colspan="13">
                                                    <h4 class="capitalize" style="line-height: 21px;">
                                                       {{ category.name }}
                                                    </h4>
                                                </td>
                                            </tr>
                                            <tr v-for="(item, f) in category.items" :key="f" class="">
                                                <td style="width: 40px;text-align: center;">
                                                    <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                      <input type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item">
                                                      <label class="custom-control-label" :for="'item-'+item.id"></label>
                                                   </div>
                                                </td>
                                                <td> {{ item.order_code }} {{ item.booking_type }}</td>
                                                <td> {{ item.season_name }} </td>
                                                <td>
                                                    {{ item.item_name }}
                                                    <br>
                                                    {{ item.item_description }}
                                                </td>
                                                <td> {{ item.supplier_name }} </td>
                                                <td> {{ item.article_name }}</td>
                                                <td> {{ item.color_name }}</td>
                                                <td> {{ item.unit_consumption }}</td>
                                                <td> {{ item.uom }}</td>
                                                <td>
                                                    {{ item.tex_count }} - <br>
                                                    {{ item.size }}
                                                </td>
                                                <td> {{ item.currency }}</td>
                                                <td> {{ item.precost_unit_price }}</td>
                                                <td> {{ item.precost_req_qty }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>  
                      </div>
                    </div>
                </div>
                <div class="modal-footer">
                  <div class="inner_buttons">
                    <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOk">
                     <i class="las la-check"></i> Done
                    </button>
                    <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>
                   
                  </div>
                </div>
            </div>
          </div>
        </div>

        <!-- Start :: PI Details -->
        <div class="load-costing">
            <div class="page-content content-show table-section-content">
                <div class="panel panel-info border-panel">
                    <div class="panel-heading">PI Details</div>
                    <div class="panel-body">
                        <div class="panel panel-info border-panel">
                            <div class="panel-body">
                                <div class='row'>
                                    <div class='col-xs-12 col-sm-3'>
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" class="form-control" id="pi-no" placeholder="Enter PI Number..." v-model="inputs.pi_no" required autocomplete="off">
                                            <label for="pi-no">PI No.</label>
                                        </div>
                                    </div>
                                    <div class='col-xs-12 col-sm-2'>
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="date" class="form-control" id="piDate" placeholder="PI Date" v-model="inputs.pi_date" required>
                                            <label for="piDate">PI Date</label>
                                        </div>
                                    </div>
                                    <div class='col-sm-2 pr0'>
                                        <div class="form-group has-float-label has-required mb-0">
                                            <v-select v-model="inputs.pi_category" :options="pi_categories" placeholder="Choose PI Category..." id="pi-category">
                                            </v-select>
                                            <label for="pi-category">PI Category </label>
                                        </div>
                                    </div>
                                    <div class='col-sm-2 pr0'>
                                        <div class="form-group has-float-label has-required mb-0">
                                            <v-select v-model="inputs.ship_mode" :options="attributes.ship_mode" label="shipping_mode_name" :reduce="shipping_mode_name=>shipping_mode_name.id" placeholder="Choose shipping mode..." id="ship-mode">
                                                <template slot="option.id" slot-scope="option">
                                                  <div style="display: flex; align-items: baseline">
                                                    <p>{{ option.shipping_mode_name }}</p>
                                                  </div>
                                                </template>
                                            </v-select>
                                            <label for="ship-mode">Ship Mode </label>
                                        </div>
                                    </div>
                                    
                                    <div class='col-xs-12 col-sm-3 pl-0'>
                                        <div class="form-group has-float-label mb-0">
                                            <input type="file" class="form-control" id="pi-file" placeholder="PI file" @change="fileChange">
                                            <label for="pi-file">PI Upload</label>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div> 

                        <div class="item_section fixed_making">
                            <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                <thead>
                                    <tr class="text-center active">
                                        <!-- <th width="70" class="vertical-align">Booking Ref</th> -->
                                        <th width="110" class="vertical-align">Item Description </th>
                                        <th width="70" class="vertical-align">Supplier</th>
                                        <th width="70" class="vertical-align">Article</th>
                                        <th width="70" class="vertical-align">Color</th>
                                        <th width="80" class="vertical-align">Unit Consumption</th>
                                        <th width="80" class="vertical-align">UOM</th>
                                        <th width="80" class="vertical-align">Size</th>
                                        <th width="80" class="vertical-align">Currency</th>
                                        <th width="80" class="vertical-align">Unit Price</th>
                                        <!-- <th width="80" class="vertical-align">Booking Qty</th> -->
                                        <th width="80" class="vertical-align">PI Qty</th>
                                        <th width="80" class="vertical-align">PI Unit Price</th>
                                        <th width="80" class="vertical-align">PI Value</th>
                                    </tr>
                                </thead>
                                <tbody v-if="dataLoading">
                                    <tr>
                                        <td colspan="13"><h4 class="text-center">Loading...</h4></td>
                                    </tr>
                                </tbody>
                                <tbody v-else class="xyz-body" v-for="(itemBoms, category) in getdata.details">
                                    <tr class="active">
                                        <td colspan="13"><h4 class="capitalize">{{ category }}</h4></td>
                                    </tr>
                                    <tr v-for="(item, f) in itemBoms" :key="f" class="">
                                        <!-- <td> {{ item.mr_booking_id }} </td> -->
                                        <td>
                                            {{ item.item_name }}
                                            <br>
                                            {{ item .item_description }}
                                        </td>
                                        <td> {{ item.supplier_name }} </td>
                                        <td> {{ item.article_name }}</td>
                                        <td> {{ item.color_name }}</td>
                                        <td> {{ item.unit_consumption }}</td>
                                        <td> {{ item.uom }}</td>
                                        <td>
                                            {{ item.tex_count }} - <br>
                                            {{ item.size }}
                                        </td>
                                        <td> 
                                            <div class="form-group has-float-label has-required mb-0">
                                                <v-select v-model="item.currency" :options="currencies" label="shipping_mode_name" :reduce="shipping_mode_name=>shipping_mode_name.id" placeholder="Choose currency..." :id="`currency_${item.id}`">
  
                                                </v-select>
                                            </div>
                                        </td>
                                        <td> {{ item.precost_unit_price }}</td>
                                        <td @click="editRow(item,f,category)" class="text-primary"> {{ item.pi_qty }}</td>
                                        <td><input type="number" class="form-control" v-model="item.pi_price" min="0" @input="changePrice(category, f)"></td>
                                        <td>
                                            <!-- <p v-html="pivalue(item.pi_qty, item.pi_price)"></p> -->
                                            <p>{{ item.pi_value }}</p>
                                        </td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div>  
                        <div class="panel panel-info border-panel">
                            <div class="panel-body">
                                <div class='row'>
                                    <div class='col-xs-12 col-sm-8 pr0'>
                                        <div class="form-group has-float-label mb-0">
                                            <textarea v-model="inputs.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                            <label for="remarks">Remarks</label>
                                        </div>
                                    </div> 
                                    <div class="col-xs-12 col-sm-2"></div>
                                    <div class='col-xs-12 col-sm-2 pr0'>
                                        
                                        <div class="submit-invoice invoice-save-btn pull-right">
                                            <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="editRowModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width:950px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Item Data Update</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body px-2" style="padding-top: 20px;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="vertical-align">Order No </th>
                                        <th class="vertical-align">Season </th>
                                        <th class="vertical-align">Item Description </th>
                                        <th class="vertical-align">Supplier</th>
                                        <th class="vertical-align">Article</th>
                                        <th class="vertical-align">Color</th>
                                        <th class="vertical-align">Unit Consumption</th>
                                        <th class="vertical-align">UOM</th>
                                        <th class="vertical-align">Size</th>
                                        <!-- <th class="vertical-align">Currency</th>
                                        <th class="vertical-align">Unit Price</th> -->
                                        <th class="vertical-align">PI Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item,k) in editRowData" :key="k">
                                         <td> {{ item.order_code }} </td>
                                                <td> {{ item.season_name }} </td>
                                                <td>
                                                    {{ item.item_name }}
                                                    <br>
                                                    {{ item.item_description }}
                                                </td>
                                                <td> {{ item.supplier_name }} </td>
                                                <td> {{ item.article_name }}</td>
                                                <td> {{ item.color_name }}</td>
                                                <td> {{ item.unit_consumption }}</td>
                                                <td> {{ item.uom }}</td>
                                                <td>
                                                    {{ item.tex_count }} - <br>
                                                    {{ item.size }}
                                                </td>
                                                <!-- <td> {{ item.currency }}</td>
                                                <td> {{ item.precost_unit_price }}</td> -->
                                                <td><input type="text" class="form-control text-center" v-model="item.pi_qty" style="width:100px;"  /></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="editRowModal = false">Close</button> 
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="updateRowData()">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</template>
<script>
    export default {
        name: "ManualPICreate",
        data() {
            return {
                url: window.location.origin,
                dataLoading: false,
                itemLoading: false,
                attachments:null, 
                editRowModal:null, 
                fields: {
                    unit_id: '',
                    buyer_id: '',
                    supplier_id: ''
                },
                inputs: {
                    pi_no: '',
                    ship_mode: '2',
                    pi_date: '',
                    pi_category: 'Foreign',
                    // remarks: '',
                    total_pi_qty: 0,
                    total_pi_value: 0,
                },
                getdata:{
                    details: {}
                },
                chooseItem: [],
                selectedItems:[],
                pi_categories: ['Foreign', 'Local'],
                currencies: ['USD', 'EUR','GBP','TK'],
                errors: {},
                searchValue:"",
                editRowData:[],
                editCategoryIndex:"",
                editItemIndex:""
            }
        },
        props:['attributes'],
        computed:{
            orderList()
            {
                let resultArray = this.chooseItem;
                if (this.searchValue != "" && this.searchValue) {
                    resultArray = resultArray.filter((item) => {
                        return (
                            item.name
                                ?.toLowerCase()
                                .includes(
                                    this.searchValue.toLowerCase().trim()
                                )
                            );
                        });
                }
                return resultArray;
            }
        },

        methods:{

            bookingFilter(){
                let flag = 0;
                let message = 'Something wrong, please try again!';
                if(this.fields.unit_id === ''){
                    flag = 1;
                    message = 'Unit fields is required';
                }else if(this.fields.buyer_id === ''){
                    flag = 1;
                    message = 'Buyer fields is required';
                }else if(this.fields.supplier_id === ''){
                    flag = 1;
                    message = 'Supplier fields is required';
                }
                if(flag === 0){
                    $("#right_modal_common").modal('show');
                    this.filterBookSearch();
                }else{
                    $.notify(message, 'error');
                }
            },
            filterBookSearch(){
                this.itemLoading = true;
                axios.get(this.url+'/merch/manual-pi-order-list', {
                    params: this.fields,
                })
                .then(response => {
              
                    this.chooseItem = response.data;
                    setTimeout(() => this.itemLoading = false, 500);
                    
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            selectedOk(){
                if(this.selectedItems.length > 0){
                    $('.app-loader').show();
                    axios.post(this.url+'/merch/manual-pi-selected-item-info', this.selectedItems)
                    .then(response => {
                        $('.app-loader').hide();
                        if(response.data.type === 'success'){
                            this.getdata.details = response.data.details;
                            $('.close').click();
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                        
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                    })
                }else{
                    $.notify('No item choose!', 'error');
                }
            },
            checkAllGroup(val){
                if($("#book-"+val).is(':checked')){
                    $('.pay-'+id).each(function() {
                        $(this).prop("checked", true);
                    });
                }else{
                    console.log('no-checked');
                }

            },
            changePrice(category, key){
                let qty = this.getdata.details[category][key].pi_qty??0;
                let price = this.getdata.details[category][key].pi_price??0;
                this.getdata.details[category][key].pi_value = parseFloat(qty*price).toFixed(4);
                this.totoalCalculate();
            },
            totoalCalculate(){
                let totalQty = 0;
                let totalValue = 0;
                $.each(this.getdata.details, function(cat, items) {
                    $.each(items, function(index, val) {
                        if(parseFloat(val.pi_price) > 0){
                            totalQty += parseFloat(val.pi_qty);
                            totalValue += parseFloat(val.pi_value);
                        }
                    });
                });
                this.inputs.total_pi_qty = parseFloat(totalQty);
                this.inputs.total_pi_value = parseFloat(totalValue).toFixed(4);
            },
            pivalue: function (qty, price) {
                return parseFloat(qty*price).toFixed(4);
            },
            formSubmit(){
                if(parseFloat(this.inputs.total_pi_qty) > 0){
                    let formData = new FormData();
                    let files = this.attachments;
                    formData.append("files", files);
                    const config = { headers: { "Content-Type": "multipart/form-data" } };
                    this.inputs.pi_details = this.getdata.details;
                    this.inputs.fields = this.fields;
                    formData.append("inputs", JSON.stringify(this.inputs));

                    $('.app-loader').show();
                    axios.post(this.url+'/merch/pi', formData, config)
                    .then(response => {
                        $('.app-loader').hide();
                        if(response.data.type === 'success'){
                            window.location.href = this.url+'/merch/proforma_invoice';
                        }else{
                            $.each(response.data.message, function(index, val) {
                                $.notify(val, response.data.type);
                            });
                        }
                        
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                    })
                } else{
                    $.notify('No Items Choose!', 'error');
                }

                    
            },
            fileChange(e){
                this.attachments = e.target.files[0];
                // let selectFiles = e.target.files;
                // if(!selectFiles.length){
                //     return false;
                // }
                // for (let i = 0; i < selectFiles.length; i++) {
                //     this.attachments.push(selectFiles[i]);
                // }

            },
            editRow(item,item_key,category)
            {
                this.editCategoryIndex = category;
                this.editItemIndex = item_key;
                this.editRowData = item.details;
                this.editRowModal = true;
            },
            updateRowData()
            {
                let total_pi_qty = 0;
                Object.values(this.editRowData).forEach((item) => {
                    total_pi_qty += item.pi_qty ? parseFloat(item.pi_qty) : 0;
                });

                this.getdata.details[this.editCategoryIndex][this.editItemIndex].pi_qty = total_pi_qty;
                this.getdata.details[this.editCategoryIndex][this.editItemIndex].details = this.editRowData;
                this.changePrice(this.editCategoryIndex, this.editItemIndex);
                this.editRowModal = false;
                this.editCategoryIndex = "";
                this.editItemIndex = "";
                this.editRowData = [];

            }
        },
        mounted(){
            this.inputs.pi_date = this.attributes.date;
        }
    }
</script>
<style scoped>
    .form-control { line-height: 20px;}
    .fixed_making{
        height: calc(45vh);
        overflow: auto;
    }
    .icon-input {
  position: relative;
}
.icon-input i {
  position: absolute;
  top: 0;
  right: 0px;
  width: 30px;
  height: 35px;
  background: #0796a5;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 0 6px 6px 0;
  color: white;
}
.modal-content{
    position:relative;
}
.modal-header{
    position: fixed;
    top: 0;
    right: 0;
    width: 100%;
    z-index: 999999;
    background: white;
}
.modal-body{
    padding-top: 0px;
    margin-top: 60px;
    height: 100%;
    overflow: scroll;
}
.modal-footer{
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    z-index: 999999;
    background: white;
}
</style>
