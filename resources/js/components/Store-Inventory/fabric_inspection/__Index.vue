<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body pb-0">
                    <div class="row">

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="buyer_id"
                                    id="buyer_id"
                                    :options="attributes.buyers"
                                    label="b_name"
                                    :reduce="(buyer) => buyer.b_id"
                                    placeholder="Choose Buyer ..."
                                ></v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="supplier_id"
                                    id="supplier_id"
                                    :options="attributes.suppliers"
                                    label="sup_name"
                                    :reduce="(supplier) => supplier.sup_id"
                                    placeholder="Choose Supplier ..."
                                ></v-select>
                                <label for="supplier_id">Supplier</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model="package_qty" />
                                <label for="buyer">Package Qty</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model="supplier_roll_no" />
                                <label for="buyer">Supplier Roll No.</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model="factory_roll_no" />
                                <label for="buyer">Factory Roll No.</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model="challan_no" />
                                <label for="buyer">Challan No.</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model="inv_no" />
                                <label for="buyer">Invoice No.</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-10">
                            <div class="form-group m-0 text-center pull-right">
                                <button
                                    type="button"
                                    class="btn btn-success btn-sm mr-3" title="Search"
                                    @click="getDataLoad()"
                                >
                                    <i class="fa fa-search"></i>
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm" title="Reset"
                                    @click="reload()"
                                >
                                    <i class="fa fa-refresh"></i>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="col-sm-12">
            <div class="panel panel-info">

                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Roll List
                                        <v-spacer></v-spacer>
                                        <v-text-field ref="search" autofocus class="search-modify" @input="onSearchInput()" v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <v-data-table :headers="headers" :items="filteredData" :options.sync="options" :items-per-page="15" :search="search" :server-items-length="totalDesserts" :loading="loading" class="elevation-2" >
                                        <template #item.index="{ item }">
                                            {{ tableData.indexOf(item) +1 }}
                                        </template>
                                        <template #item.clr_id="{ item }">
                                            {{ item.clr_id !==null?attributes.color[item.clr_id].clr_name:'' }}
                                        </template>

                                        <template #item.actions="{ item }">
                                            
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Fabric Inspection" @click="inspectionAction(item, tableData.indexOf(item))">
                                                <i class="las la-clipboard-list f-25" :class="item.shade && item.shrinkage_group ?'text-green':'text-yellow'"></i>
                                            </a>
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Style Edit" @click="inspectionStyleAction(item, tableData.indexOf(item))">
                                                <i class="fa fa-pencil-square-o f-25" :class="item.shade && item.shrinkage_group ?'text-green':'text-yellow'"></i>
                                            </a>

                                        </template>

                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
        <!-- inspection modal -->
        <div class="modal fade apps-modal" id="inspectionDialog" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 65%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 300px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Fabric Inspection - {{ fields.inv_no }}</h5>
                        <hr>
                        <div class="item_section modal-main-containers1">
                            <table class="table table-borderless m-0 modal-table" style="width:100%; background: #eee;">
                                <tbody>
                                    <tr>
                                        <td width="50%"><b>Roll No:</b> {{fields.roll_no}}</td>
                                        <td width="50%"><b>Style No:</b> {{fields.stl_no}}</td>

                                    </tr>
                                    <tr>
                                        <td width="50%"><b>Color:</b> {{fields.clr_id ?attributes.color[fields.clr_id].clr_name: ''}}</td>
                                        <td width="50%"><b>Invoice No:</b> {{fields.imp_code }}</td>

                                    </tr>
                                    <!-- <tr>
                                        <td width="70%" ><b>Style: </b></td>

                                    </tr> -->
                                </tbody>
                            </table>
                            <hr>
                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="before_wash_length" v-model="fields.before_wash_length" placeholder="Before Wash Length" autocomplete="off" />
                                        <label for="before_wash_length">Before Wash Length</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="length_1" v-model="fields.length_1" placeholder="Length 1" autocomplete="off" @input="inputOnChangeFirst(fields, 'length')"/>
                                        <label for="length_1">Length 1</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="length_2" v-model="fields.length_2" placeholder="Length 2" autocomplete="off" @input="inputOnChange(fields, 'length')"  />
                                        <label for="length_2">Length 2</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="length_3" v-model="fields.length_3" placeholder="Length 3" autocomplete="off" @input="inputOnChange(fields, 'length')"  />
                                        <label for="length_3">Length 3</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="before_wash_width" v-model="fields.before_wash_width" placeholder="Before Wash Width" autocomplete="off"  />
                                        <label for="before_wash_width">Before Wash Width</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="width_1" v-model="fields.width_1" placeholder="Width 1" autocomplete="off" @input="inputOnChangeFirst(fields, 'width')"  />
                                        <label for="width_1">Width 1</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="width_2" v-model="fields.width_2" placeholder="Width 2" autocomplete="off" @input="inputOnChange(fields, 'width')"  />
                                        <label for="width_2">Width 2</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="width_3" v-model="fields.width_3" placeholder="Width 3" autocomplete="off" @input="inputOnChange(fields, 'width')"  />
                                        <label for="width_3">Width 3</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="avg_length" v-model="fields.avg_length" placeholder="Average Length" autocomplete="off" readonly />
                                        <label for="avg_length">Avg Length</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="avg_width" v-model="fields.avg_width" placeholder="Average Width" autocomplete="off" readonly />
                                        <label for="avg_width">Avg Width</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="shrinkage_length" v-model="fields.shrinkage_length" placeholder="Shrinkage Length" autocomplete="off" readonly />
                                        <label for="shrinkage_length">Shrinkage Length</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="shrinkage_width" v-model="fields.shrinkage_width" placeholder="Shrinkage Width" autocomplete="off" readonly />
                                        <label for="shrinkage_width">Shrinkage Width</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group has-float-label select-search-group" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.after_clr_id"  :options=" Object.values(attributes.color)" label="clr_name" :reduce="(clr) => clr.clr_id" placeholder="After Color" id="after_color"></v-select>
                                        <label for="after_color">After Color</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="shrinkage_group" v-model="fields.shrinkage_group" placeholder="Shrinkage Group" autocomplete="off"  />
                                        <label for="shrinkage_group">Shrinkage Group</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="shade" v-model="fields.shade" placeholder="Shade" autocomplete="off"  />
                                        <label for="shade">Shade</label>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group has-float-label " style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" id="remarks" v-model="fields.remarks" placeholder="Remarks" autocomplete="off"  />
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <hr class="">
                        <div class="row">
                            <div class="col-sm-6"></div>
                            <div class="col-sm-3">
                            </div>
                            <div class="col-sm-3">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="save()"> <i class="fa fa-save"></i> Save </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- inspection modal -->
         <!-- inspection style modal -->
         <div class="modal fade apps-modal" id="inspectionStyleDialog" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 65%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 300px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Style Edit</h5>
                        <hr>
                        <div class="item_section modal-main-containers1">
                            <table class="table table-borderless m-0 modal-table" style="width:100%; background: #eee;">
                                <tbody>
                                    <tr>
                                        <td width="50%"><b>Roll No:</b> {{fields.roll_no}}</td>
                                        <td width="50%"><b>Challan No:</b> {{fields.inv_no}}</td>

                                    </tr>
                                    <tr>
                                        <td width="50%"><b>Color:</b> {{fields.clr_id ?attributes.color[fields.clr_id].clr_name: ''}}</td>
                                        <td width="50%"><b>Invoice No:</b> {{fields.imp_code }}</td>

                                    </tr>
                                    <tr>
                                        <td width="50%"><b>Supplier:</b> {{fields.sup_name}}</td>
                                        <td width="50%"><b>Supplier Roll:</b> {{fields.sup_roll_no }}</td>

                                    </tr>
                                   
                                </tbody>
                            </table>
                            <hr>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group has-float-label select-search-group">
                                        <v-select
                                            v-model="style_info.stl_id"
                                            :options="attributes.styles"
                                            label="stl_no"
                                            :reduce="(style) => style.stl_id"
                                            placeholder="Choose Style..."
                                        ></v-select>
                                        <label for="style">Style</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group has-float-label select-search-group">
                                        <v-select v-model="style_info.po_id"  :options="attributes.po_list" label="po_no" :reduce="(po) => po.po_id" placeholder="Choose PO..."></v-select>
                                        <label for="po_no">PO No.</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr class="">
                        <div class="row">
                            <div class="col-sm-6"></div>
                            <div class="col-sm-3">
                            </div>
                            <div class="col-sm-3">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="updateStyle()"> <i class="fa fa-save"></i> Update </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- inspection style modal -->
    </div>
</template>
<script>
    export default {
        name: "Fabric-Inspection",
        data() {
            return {
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                options: {},
                search: "",
                fields: {},
                buyer_id:"",
                supplier_id:"",
                supplier_roll_no:"",
                factory_roll_no:"",
                challan_no:"",
                package_qty:"",
                style_info:{
                   fab_inspection_id:'',
                   stl_id:'',
                   po_id:''
                },
                inv_no:"",
                headers: [

                    {
                        text: "SL",
                        align: "center",
                        sortable: false,
                        value: "index",
                        divider: true,
                        class: "custom-header-sl",
                    },
                    {
                        text: "Buyer",
                        value: "b_name",
                        align: "center",
                        filterable: false,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "Style No.",
                        value: "stl_no",
                        align: "center",
                        filterable: true,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "Invoice No.",
                        value: "imp_code",
                        align: "center",
                        filterable: false,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "Challan No.",
                        value: "inv_no",
                        align: "center",
                        filterable: false,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "Supplier",
                        value: "sup_name",
                        align: "center",
                        filterable: false,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "Supplier Roll",
                        value: "sup_roll_no",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Factory Roll",
                        value: "roll_no",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Color",
                        value: "clr_id",
                        align: "center",
                        filterable: false,
                        divider: true,
                    },

                    {
                        text: "Package Qty",
                        value: "package",
                        align: "center",
                        filterable: false,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "Invoice Yds",
                        value: "inv_yds",
                        align: "center",
                        filterable: true,
                        divider: true,
                        sortable: false
                    },
                    {
                        text: "LOT",
                        value: "lot_no",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Actual Width",
                        value: "act_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Before Wash Length",
                        value: "before_wash_length",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Before Wash width",
                        value: "before_wash_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Average Length",
                        value: "avg_length",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Average width",
                        value: "avg_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },

                    {
                        text: "Shrinkage Length",
                        value: "shrinkage_length",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shrinkage Width",
                        value: "shrinkage_width",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shrinkage Group",
                        value: "shrinkage_group",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Shade",
                        value: "shade",
                        align: "center",
                        filterable: true,
                        divider: true,
                    },
                    {
                        text: "Actions",
                        value: "actions",
                        align: "center",
                        sortable: false,
                        divider: true,
                        fixed: true,
                        width: '100px'
                    },
                ],
                tableData: [],
            };
        },
        props: ["attributes"],
        created() {
            //
        },
        watch: {
            options: {
                handler() {
                    this.getDataLoad();
                },
                deep: true,
            },
            search() {
                this.getDataLoad();
            },
        },
        computed: {
            filteredData() {
                return this.tableData;
            }
        },
        methods: {
            getDataLoad() {
                this.loading = true;
                let self = this;
                const { sortBy, sortDesc, page, itemsPerPage } = this.options;
                axios.get(this.url + "/store_inventory/inspection/fabric-inspection-roll", {
                    params: {
                        search: self.search,
                        buyer_id:self.buyer_id,
                        supplier_id:self.supplier_id,
                        supplier_roll_no:self.supplier_roll_no,
                        factory_roll_no:self.factory_roll_no,
                        challan_no:self.challan_no,
                        inv_no:self.inv_no,
                        package_qty:self.package_qty,
                        columns: self.headers,
                        sortBy: sortBy[0],
                        sortDesc: sortDesc[0],
                        page: page,
                        itemsPerPage: itemsPerPage,
                    },
                })
                .then((response) => {
                    // console.log(response.data);
                    self.tableData = response.data.data;
                    self.totalDesserts = response.data.total;
                    self.loading = false;
                    if(self.search.length === 9 && self.tableData.length === 1){
                        let item = self.tableData[0];
                        if(parseInt(item.roll_no) === parseInt(self.search)){
                            this.inspectionAction(item, 1)
                        }
                    }
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
            },
            reload(){
                this.search = "";
                this.buyer_id = "";
                this.supplier_id = "";
                this.supplier_roll_no = "";
                this.factory_roll_no = "";
                this.challan_no = "";
                this.inv_no = "";
                this.package_qty = "";
                this.getDataLoad();
            },
            inspectionAction(item, key){
               //console.log(item)
                this.fields = item;

                if(this.fields.before_wash_length == null)
                {
                   this.fields.before_wash_length = 50;
                }
                if(this.fields.before_wash_width == null)
                {
                   this.fields.before_wash_width = 50;
                }
              
                $("#inspectionDialog").modal('show');
            },
            inspectionStyleAction(item, key){
               //console.log(item)
               this.style_info={
                   fab_inspection_id:'',
                   stl_id:'',
                   po_id:'',
                   index:''
                     },

                this.fields = item;
                this.style_info.fab_inspection_id = item.id;
                this.style_info.stl_id = item.stl_id;
                this.style_info.po_id = item.po_id;
                this.style_info.index = key;
               

                $("#inspectionStyleDialog").modal('show');
            },
            inputOnChangeFirst(item, type){
                let beforeType = item['before_wash_'+type] !== ''?parseFloat(item['before_wash_'+type]):0;

                let actWidth = item.act_width !== null?parseFloat(item.act_width):0;

                item[type+'_2'] = item[type+'_1'] ;
                item[type+'_3'] = item[type+'_1'] ;

                let type1 = item[type+'_1'] != null?parseFloat(item[type+'_1']):0;
                let type2 = item[type+'_2'] != null?parseFloat(item[type+'_2']):0;
                let type3 = item[type+'_3'] != null?parseFloat(item[type+'_3']):0;

                let typeSum = parseFloat(parseFloat(type1) + parseFloat(type2) + parseFloat(type3));
                let avg = 0;
                if(parseFloat(typeSum) > 0){
                    avg = parseFloat(typeSum/3).toFixed(2);
                }

                item['avg_'+type] = avg;

                let shrinkage = parseFloat(avg) - parseFloat(actWidth);

                let shrinkageGroup = 0;

                if(shrinkage !== 0 && beforeType !== 0)
                {
                    shrinkageGroup = ((parseFloat(avg) - parseFloat(beforeType))/parseFloat(beforeType))*100;
                }

                item['shrinkage_'+type] = parseFloat(shrinkageGroup).toFixed(2) + ' %';
           
            },
            inputOnChange(item, type){
                let beforeType = item['before_wash_'+type] !== ''?parseFloat(item['before_wash_'+type]):0;

                let actWidth = item.act_width !== null?parseFloat(item.act_width):0;
                let type1 = item[type+'_1'] != null?parseFloat(item[type+'_1']):0;
                let type2 = item[type+'_2'] != null?parseFloat(item[type+'_2']):0;
                let type3 = item[type+'_3'] != null?parseFloat(item[type+'_3']):0;

                let typeSum = parseFloat(parseFloat(type1) + parseFloat(type2) + parseFloat(type3));
                let avg = 0;
                if(parseFloat(typeSum) > 0){
                    avg = parseFloat(typeSum/3).toFixed(2);
                }

                item['avg_'+type] = avg;

                let shrinkage = parseFloat(avg) - parseFloat(actWidth);

                let shrinkageGroup = 0;

                if(shrinkage !== 0 && beforeType !== 0)
                {
                    //shrinkageGroup = (parseFloat(avg) - parseFloat(actWidth))/parseFloat(beforeType);
                    shrinkageGroup = ((parseFloat(avg) - parseFloat(beforeType))/parseFloat(beforeType))*100;
                }

                item['shrinkage_'+type] = parseFloat(shrinkageGroup).toFixed(2) + ' %';

            },
            save() {
                let self = this;
                axios.post(this.url+"/store_inventory/inspection/fabric-inspection",this.fields)
                .then(function (response) {
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            //self.fields.editable = 'edit';
                            $("#inspectionDialog").modal('hide');
                            self.search = '';
                            self.$refs.search.focus()
                        }, 300);
                    }
                    $.notify(response.data.message, response.data.type);
                });
            },
            onSearchInput(){
                // let roll = this.search;
                // if(roll.length === 9){

                // }

            },
            row_classes(item){
                // if(typeof item.editable !== 'undefined'){
                //     return "editable_color";
                // }
            },
            updateStyle() {
                try {
                    axios.patch(this.url+"/store_inventory/inspection/fabric-inspection-style-update/" + this.style_info.fab_inspection_id, this.style_info).then((response) => {
                        
                        var k = this.style_info.index;
                        if (response.data.status === true) {
                            console.log(response.data.value);
                            this.filteredData[k].stl_id = response.data.value.stl_id;
                            this.filteredData[k].po_id = response.data.value.po_id;
                            this.filteredData[k].stl_no  = response.data.value.stl_no ;
                            $("#inspectionStyleDialog").modal('hide');
                        }
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },

        },
    };
</script>
<style scoped>

    .v-data-table {
        overflow: auto;
        overflow-wrap: unset;
    }
    .v-tag-custom-style .vue-tags-input .ti-input {
        width: 102% !important;
        border-radius: 6px !important;
        height: auto !important;
    }
    .editable_color {
        background: #acffac;
    }
    .vs__search,
    .vs__search:focus {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background: none;
        border: 1px solid transparent;
        border-left: none;
        box-shadow: none;
        color: var(--vs-search-input-color);
        flex-grow: 1;
        font-size: var(--vs-font-size);
        line-height: var(--vs-line-height);
        margin: 4px 0 0;
        max-width: 100%;
        outline: none;
        padding: 0 7px;
        width: 0;
        z-index: 1;
        height: 20px;
    }
    .modal-main-containers{
        height:238px;
        overflow:auto;
    }
    table td {
        white-space: nowrap !important;
    }
</style>
