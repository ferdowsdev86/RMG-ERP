<template>
    <div>
        <div class="page-content">
            <div class="iq-accordion career-style mat-style  ">
                <div class="iq-card iq-accordion-block" v-if="attributes.upload_flag == 1">
                   <div class="active-mat clearfix">
                      <div class="container-fluid">
                         <div class="row">
                            <div class="col-sm-12"><a class="accordion-title"><span class="header-title"> PO File Upload </span> </a></div>
                         </div>
                      </div>
                   </div>
                   <div class="accordion-details">
                        <hr>
                        <div class="row">
                            <div class="offset-sm-3 col-sm-6">
                                <div class="process w-100 mt-3" id="process-file">
                                    <div class="multi-process-section inline-block">
                                        <div class="upload-first-section">
                                            <div class="form-group has-required file-zone mb-2">
                                                <label for="file"> PO File Upload </label> 
                                                <input type="file" id="file" class=""  v-on:change="autoSplitFiles">
                                            </div>
                                        </div>
                                        <div class="form-group custom-control custom-checkbox custom-control-inline move-checkbox d-block p-2 pt-0">
                                            <input type="checkbox" class="custom-control-input" id="auto-pi-create" v-model="check_split">
                                            <label class="custom-control-label control-labelbox text-red" for="auto-pi-create" style="padding-left:22px;">Split PO</label>
                                        </div>
                                        <div class="upload-sec-section" v-if="check_split" id="sec-section">
                                            <div class="form-group has-required file-zone">
                                                <label for="new-po-upload"> New PO File Upload </label> 
                                                <input type="file" id="new-po-upload" class="" v-on:change="autoNewFiles">
                                            </div>
                                        </div>
                                        <div class="form-group mt-2">
                                            <button type="submit" class=" btn btn-outline-primary btn-sm " @click="autoUploadSave"><i class="las la-recycle"></i> Submit </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
                
                <div class="iq-card iq-accordion-block accordion-active">
                <!-- <div class="iq-card iq-accordion-block " :class="attributes.upload_flag == 0?'accordion-active':''"> -->
                   <div class="active-mat clearfix">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col pr-0">
                                    <a class="accordion-title"><span class="header-title text-black"> PO Manual Modify </span> </a>
                                </div>
                            </div>
                        </div>
                   </div>
                   <div class="accordion-details">
                        <hr>
                        <div class="panel panel-info border-panel border-warning m-3">
                            <div class="panel-heading">
                                <h5>PO - {{ attributes.po.po_no }} ,  Qty {{ attributes.po.po_qty }}</h5>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="po.po_no" id="po_no" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter PO Number" autofocus required>
                                            <label for="po_no"> PO Number </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <v-select v-model="po.clr_id" :options="attributes.clr_list" label="clr_name" :reduce="(clr) =>clr.clr_id" id="color" placeholder="Search Color ...">
                                                <template slot="no-options">
                                                    Type to search color ...
                                                </template>
                                            </v-select>
                                            <label for="color"> Color </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <v-select v-model="po.po_delivery_country" :options="attributes.getCountry" label="cnt_name" :reduce="(country) =>country.cnt_id" id="country" placeholder="Search Color ...">
                                                <template slot="no-options">
                                                    Type to search country ...
                                                </template>
                                            </v-select>
                                            <label for="country"> Country </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label select-search-group">
                                            <v-select v-model="po.port_id" :options="attributes.getPorts" label="port_name" :reduce="(port) =>port.id" id="port" placeholder="Search Color ...">
                                                <template slot="no-options">
                                                    Type to search port ...
                                                </template>
                                            </v-select>
                                            <label for="port"> Port </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" data-type="remarks" v-model="po.remarks" id="remarks" class="form-control" autocomplete="off" placeholder="Enter remarks">
                                            <label for="remarks"> Remarks </label>
                                        </div>
                                    </div>

                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="date" v-model="po.po_ex_fty" id="exfty" class="form-control action-input" required>
                                            <label for="exfty"> Ex-fty </label>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <!-- <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" step="any" min="0" v-model="po.po_qty" id="quantity" class="form-control changesNo action-input" autocomplete="off" onkeypress="return IsNumeric(event);"  onClick="this.select()" value="0" readonly>
                                            <label for="quantity">Po Quantity </label>
                                        </div> -->
                                        <div class="info-box1 has-float-text">
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Respective Size" @click="onClickSizeQty(attributes.poSizeQty,'old')" class="number fwb">{{ po.po_qty }}</a> 
                                            <p><b>PO Quantity</b></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="po.season_code" id="season_code" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Season Code" required>
                                            <label for="season_code"> Season Code </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="po.ship_mode" id="ship_mode" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Ship Mode" required>
                                            <label for="ship_mode"> Ship Mode </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="po.inco_term" id="inco_term" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Inco Term" required>
                                            <label for="inco_term"> Inco Term </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="po.vendor_code" id="vendor_code" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Vendor Code" required>
                                            <label for="vendor_code"> Vendor Code </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="po.selling_fob" id="selling_fob" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Vendor Code" required>
                                            <label for="selling_fob"> Selling FOB </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label mb-0 rfid">
                                            <v-select v-model="po.rfid_requirement" :options="po_ex" label="label" id="rfid_requirement"> </v-select>
                                            <label for="rfid_requirement"> RFID Requirement </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label mb-0 rfid">
                                            <v-select v-model="po.hanger_status" :options="po_hanger" label="name" :reduce="(hanger) =>hanger.id" id="hanger_status"> </v-select>
                                            <label for="hanger_status"> Hanger Status </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group has-float-label mb-0 rfid">
                                            <v-select v-model="po.po_type" :options="po_category" label="label" id="po_type"> </v-select>
                                            <label for="po_type"> PO Category </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" v-model="po.others" id="others" class="form-control" placeholder="Enter Others">
                                            <label for="others"> Others </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <textarea v-model="po.country_address" id="country_address" class="form-control" placeholder="Enter Country Address" rows="1"></textarea>
                                            <label for="country_address"> Country Address </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group file-zone">
                                            <label for="attached-file">Po Attached File</label> 
                                            <input type="file" @change="manualSplitFiles" id="attached-file" class="">
                                        </div>
                                    </div>
                                    <div class="col-sm-1">
                                        <a v-for="file in po.files" :href="url+'/'+file.file" target="_blank"data-toggle="tooltip" data-placement="top" title="" :data-original-title="file.name+' File'"  class="btn btn-outline-primary btn-sm capitalize">
                                            <i class="fa fa-file"></i>
                                        </a>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" v-model="po.buyer_contract" id="buyer_contract" class="form-control" placeholder="Enter Enter Buyer Contact">
                                            <label for="buyer_contract"> Buyer Contact </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group has-float-label mb-0 rfid">
                                            <v-select
                                              v-model="po.po_status"
                                              :options="po_status"
                                              label="name"
                                              :reduce="status => status.id"
                                              :selectable="isSelectable"
                                              id="po_status">
                                            </v-select>
                                            <label for="po_status"> PO Status </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-info border-panel border-primary m-3" v-if="(attributes.po_plan > 0 || attributes.po.ref_po_no != '') && parseInt(attributes.po.po_qty) > parseInt(po.po_qty)">
                            <div class="panel-heading">
                                <h5>Remaining PO</h5>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="new_po.po_no" id="new_po_no" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter PO Number" autofocus required>
                                            <label for="new_po_no"> PO Number </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <v-select v-model="new_po.clr_id" :options="attributes.clr_list" label="clr_name" :reduce="(clr) =>clr.clr_id" id="new_color" placeholder="Search Color ...">
                                                <template slot="no-options">
                                                    Type to search color ...
                                                </template>
                                            </v-select>
                                            <label for="new_color"> Color </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <v-select v-model="new_po.po_delivery_country" :options="attributes.getCountry" label="cnt_name" :reduce="(country) =>country.cnt_id" id="new_country" placeholder="Search Color ...">
                                                <template slot="no-options">
                                                    Type to search country ...
                                                </template>
                                            </v-select>
                                            <label for="new_country"> Country </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label select-search-group">
                                            <v-select v-model="new_po.port_id" :options="attributes.getPorts" label="port_name" :reduce="(port) =>port.id" id="new_port" placeholder="Search Color ...">
                                                <template slot="no-options">
                                                    Type to search port ...
                                                </template>
                                            </v-select>
                                            <label for="new_port"> Port </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" data-type="remarks" v-model="new_po.remarks" id="new_remarks" class="form-control" autocomplete="off" placeholder="Enter remarks">
                                            <label for="new_remarks"> Remarks </label>
                                        </div>
                                    </div>

                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="date" v-model="new_po.po_ex_fty" id="new_exfty" class="form-control action-input" required>
                                            <label for="new_exfty"> Ex-fty </label>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <!-- <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" step="any" min="0" v-model="new_po.po_qty" id="new_quantity" class="form-control changesNo action-input" autocomplete="off" onkeypress="return IsNumeric(event);"  onClick="this.select()" value="0" readonly>
                                            <label for="new_quantity">Po Quantity </label>
                                        </div> -->
                                        <div class="info-box1 has-float-text">
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Respective Size" @click="onClickSizeQty(new_po_size_qty,'new')" class="number fwb">{{ new_po.po_qty }}</a> 
                                            <p><b>PO Quantity</b></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="new_po.season_code" id="new_season_code" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Season Code" required>
                                            <label for="new_season_code"> Season Code </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="new_po.ship_mode" id="new_ship_mode" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Ship Mode" required>
                                            <label for="new_ship_mode"> Ship Mode </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="new_po.inco_term" id="new_inco_term" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Inco Term" required>
                                            <label for="new_inco_term"> Inco Term </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="new_po.vendor_code" id="new_vendor_code" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Vendor Code" required>
                                            <label for="new_vendor_code"> Vendor Code </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="text" v-model="new_po.selling_fob" id="new_selling_fob" class="form-control " autocomplete="off" onClick="this.select()" placeholder="Enter Vendor Code" required>
                                            <label for="new_selling_fob"> Selling FOB </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label mb-0 rfid">
                                            <v-select v-model="new_po.rfid_requirement" :options="po_ex" label="label" id="new_rfid_requirement"> </v-select>
                                            <label for="new_rfid_requirement"> RFID Requirement </label>
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="form-group has-float-label mb-0 rfid">
                                            <v-select v-model="new_po.hanger_status" :options="po_hanger" label="name" :reduce="(hanger) =>hanger.id" id="new_hanger_status"> </v-select>
                                            <label for="new_hanger_status"> Hanger Status </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group has-float-label mb-0 rfid">
                                            <v-select v-model="new_po.po_type" :options="po_category" label="label" id="new_po_type"> </v-select>
                                            <label for="new_po_type"> PO Category </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" v-model="new_po.others" id="new_others" class="form-control" placeholder="Enter Others">
                                            <label for="new_others"> Others </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 pr-0">
                                        <div class="form-group has-float-label mb-0">
                                            <textarea v-model="new_po.country_address" id="new_country_address" class="form-control" placeholder="Enter Country Address" rows="1"></textarea>
                                            <label for="new_country_address"> Country Address </label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-3 pr-0">
                                        <div class="form-group file-zone">
                                            <label for="attached-file1">Po Attached File</label> 
                                            <input type="file" v-on:change="manualNewFiles" id="attached-file1" class="">
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group has-float-label mb-0">
                                            <input type="text" v-model="new_po.buyer_contract" id="new_buyer_contract" class="form-control" placeholder="Enter Buyer Contact">
                                            <label for="new_buyer_contract"> Buyer Contact </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel">
                            <div class="row">
                                <div class="col pull-right">
                                    <button type="button" class="btn btn-outline-primary btn-lg text-center pull-right poBtn mr-3" @click="manualUpdate"><i class="fa fa-save"></i> Update</button>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
            </div>
            <!-- po size breakdown -->
            <div class="modal fade apps-modal apps-data-modal" id="sizeQtyModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height:auto;left:5%;width: 50%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-4">
                            <h4 class="font-weight-bold text-center"> PO Size Qty</h4>
                            <hr>
                            <div class="item_section row">
                                <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                                    <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                        <tbody>
                                            <tr v-for="(size,k) in size_qty">
                                                <th style="" class="modal-th">
                                                    <v-select v-model="size.mr_product_size_id" :options="attributes.getSize" label="mr_product_pallete_name" :reduce="(size) =>size.id" :id="'sizes'+k" placeholder="Search size ..." :disabled="size.id==null?false:true"></v-select>
                                                </th>
                                                <td style="padding: 3px;" :class="size.qty?'highlight':''">
                                                    <input type="text" v-model="size.qty" step="any" min="0" class="form-control size-qty action-input" autocomplete="off" onkeypress="return IsNumeric(event);"  onClick="this.select()" @input="sumQty">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div> 
                            <hr>
                            <div class="row">
                                <div class="col">
                                    <a class="add-new-item btn btn-sm btn-outline-success" @click="addMoreSize"><i class="las la-folder-plus"></i>  New Size</a>
                                </div>
                                <div class="col">
                                    <div class="info-box1 has-float-text">
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Qty"  class="number">{{ sum_qty }}</a>
                                        <p>Total Qty</p>
                                    </div>
                                </div>
                                <div class="col pl-0">
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success" @click="okModal"> <i class="fa fa-check"></i> OK &nbsp; </button> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</template>

<script>
    export default {
        name:'PoSplit',
        data() {
            return {
                url: window.location.origin,
                po_category:['regular', 'ppk'],
                po_status:[
                    {name:'Active', id:'0'},
                    {name:'Booked', id:'1', disabled: true},
                    {name:'Return Commercial', id:'2', disabled: true},
                    {name:'Cancel', id:'3'},
                ],
                po_ex:['Yes', 'No'],
                po_hanger:[
                    {name:'Yes', id:'1'},
                    {name:'No', id:'0'},
                ],
                po:{},
                new_po:{
                    po_qty:0,
                    po_type:"regular"
                },
                new_po_size_qty:[],
                size_qty:[],
                sum_qty:0,
                category_modal:'',
                manual_po_file:'',
                manual_new_po_file:'',
                auto_po_file:'',
                auto_new_po_file:'',
                check_split:false

            }
        },
        props:['attributes'],
        created(){
            this.po = JSON.parse(JSON.stringify(this.attributes.po));  
        },
        methods:{
            isSelectable(option) {
                // If current status is Cancel (3)
                if (this.po.po_status === '3') {
                  // Only allow Active (0)
                  return option.id === '0';
                }

                // Otherwise all selectable
                return option.id === '3';
            },
            manualNewFiles(e){
                this.manual_new_po_file = e.target.files[0];
            },
            manualSplitFiles(e){
                this.manual_po_file = e.target.files[0];
            },
            autoNewFiles(e){
                this.auto_new_po_file = e.target.files[0];
            },
            autoSplitFiles(e){
                this.auto_po_file = e.target.files[0];
            },
            onClickSizeQty(poSize,type){
                this.category_modal = type;
                if(type == 'new' && poSize.length === 0){
                    this.size_qty = JSON.parse(JSON.stringify(this.attributes.poSizeQty));
                    this.size_qty.map(function(value) {
                        value.id = null;
                        value.qty = 0;
                        return value;
                    });
                    console.log(this.size_qty);
                    this.sum_qty = 0;
                }else{
                    this.size_qty = poSize;
                    this.sumQty();
                }
                $('#sizeQtyModal').modal('show');
            },
            addMoreSize(){
                this.size_qty.push({id:null, mr_product_size_id: null, qty:0});
            },
            sumQty(){
                let total = 0;
                $.each(this.size_qty, function(index, val){
                    if(val.qty > 0){
                        total += parseFloat(val.qty);
                    }
                });
                this.sum_qty = total;
            },
            okModal(){
                if(this.category_modal == 'new'){
                    this.new_po_size_qty = this.size_qty;
                    this.new_po.po_qty = this.sum_qty;
                }else{
                    this.attributes.poSizeQty = this.size_qty;
                    this.po.po_qty = this.sum_qty;
                }
                this.sum_qty = 0;
                this.size_qty = [];
                $('#sizeQtyModal').modal('hide');
            },
            manualUpdate(){
                let flag = 0;
                let fields = new FormData();
                fields.append("modify_po_file", this.manual_po_file);
                fields.append("modify_po", JSON.stringify(this.po));
                fields.append("size_group", JSON.stringify(this.attributes.poSizeQty));
                fields.append("po_plan", this.attributes.po_plan);
                const config = {headers: {"Content-Type": "multipart/form-data"}};
                if(this.attributes.po_plan > 0 && parseInt(this.attributes.po.po_qty) > parseInt(this.po.po_qty)){
                    let totalManualQty = parseInt(this.new_po.po_qty)+parseInt(this.po.po_qty);
                    if(this.new_po.po_no == null || parseInt(this.new_po.po_qty) < 1){
                        $.notify('Remaining PO Information Not Found');
                        flag = 1;
                    }else if(parseInt(this.attributes.po.po_qty) > totalManualQty){
                        $.notify('Split PO Qty and Previous PO Qty mismatch');
                        flag = 1;
                    }else{
                        fields.append("remaining_po_file", this.manual_new_po_file);
                        fields.append("remaining_po", JSON.stringify(this.new_po));
                        fields.append("remaining_size_group", JSON.stringify(this.new_po_size_qty));
                    }
                }
                if(flag == 0){
                    $('.app-loader').show();
                    axios.post(this.url+'/merch/po-modify-manual', fields, config)
                    .then(response => {
                        // console.log(response.data);
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type === 'success'){
                            window.location.href = response.data.url;
                        }
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                    }) 
                }       
            },
            autoUploadSave(){
                let flag = 0;
                if(this.auto_po_file == ''){
                    flag = 1;
                    $.notify('Split PO file mismatch');
                }
                let fields = new FormData();
                fields.append("modify_po_file", this.auto_po_file);
                fields.append("modify_po", JSON.stringify(this.po));
                fields.append("size_group", JSON.stringify(this.attributes.poSizeQty));
                fields.append("po_plan", this.attributes.po_plan);
                fields.append("check_split", this.check_split);
                const config = {headers: {"Content-Type": "multipart/form-data"}};
                if(this.check_split){
                    if(this.auto_new_po_file == ''){
                        flag = 1;
                        $.notify('Split New PO file mismatch');
                    }
                    fields.append("modify_new_po_file", this.auto_new_po_file);
                }
                
                if(flag == 0){
                    $('.app-loader').show();
                    axios.post(this.url+'/merch/po-modify-auto', fields, config)
                    .then(response => {
                        console.log(response.data);
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if(response.data.type === 'success'){
                            window.location.href = response.data.url;
                        }
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                    }) 
                }
            }
        },
        mounted(){
            //
        }
    }
</script>

<style scoped>
.border-panel {
    border-radius: 7px;
    border: 1px solid #ccc;
}
.panel-heading {
    padding: .75rem 1.25rem;
    margin-bottom: 0;
    background-color: rgba(0, 0, 0, .03);
    border-bottom: 1px solid rgba(0, 0, 0, .125);
}
.border-warning {
    border-color: #ffc107 !important;
}
.border-primary {
    border-color: #007bff !important;
}
.info-box1 {
    width: auto;
    margin-top: 0;
}
.has-float-text p {
    top: -5px;
}
table.modal-table th input, .modal-th div div div input {
    height: 20px !important;
}
</style>