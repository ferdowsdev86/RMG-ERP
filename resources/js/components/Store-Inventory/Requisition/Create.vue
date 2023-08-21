<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-float-label">
                                    <v-select v-model="fields.type" @input="change_option('type')" :options="item_type" label="key" :reduce="(type) => type.value" placeholder="Choose Type..." id="item_type"></v-select>
                                    <label for="item_type">Type</label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-float-label">
                                    <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" @input="change_option('unit')" placeholder="Choose unit..." id="unit"></v-select>
                                    <label for="unit">Unit</label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-float-label">
                                    <v-select v-model="fields.buyer_id" :options="buyerList" label="b_shortname" :reduce="(buyer) => buyer.b_id" @input="dataChange(1)" placeholder="Choose buyer..." id="buyer"></v-select>
                                    <label for="buyer">Buyer</label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-float-label">
                                    <v-select v-model="fields.style_id" :options="styleList" label="stl_no" :reduce="(style) => style.stl_id" @input="dataChange(2)" placeholder="Choose Style..."></v-select>
                                    <label for="from_date">Style</label>
                                </div>
                            </div>

                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-float-label">
                                    <v-select v-model="fields.order_id" :options="orderList" label="order_code" :reduce="(order) => order.order_id" @input="dataChange(3)" placeholder="Choose Order..."></v-select>
                                    <label for="from_date">Order</label>
                                </div>
                            </div>
                            <div class="col-sm-2 pr-0">
                                <div class="form-group has-required has-float-label">
                                    <v-select v-model="fields.po_id" :filterable="false" @input="getItemData" :options="poList" label="po_no"
                                    :reduce="(po) => po.po_id" @search="onSearch" id="po_no"
                                        placeholder="Search PO No. ... ...">
                                        <template slot="no-options"> Type to search PO No. ...</template>
                                    </v-select>
                                    <label for="po_no">PO No.</label>
                                </div>
                            </div>
                        </div>
                        <div class="row ml-2"  v-if="fields.type === 1">
                            <label class="switch mr-2">
                                <input type="checkbox" @click="toggleRequisitionType">
                                <div class="slider round"></div>
                            </label>
                            <b class="mr-2">Requisition Type:</b> <span v-html="fields.requisition_type === true ? 'Initial' : 'Bulk'"></span>
                        </div>
                    </div>
                </div>

                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="item_section">
                                    <table class="table table-bordered table-sm table-hover table-fixed table-head" id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                                <th width="5%">
                                                    <button class="btn btn-xs btn-outline-success" @click="addItemRow"><i class="ace-icon fa fa-plus"></i></button>
                                                </th>
                                                <th class="vertical-align">SL</th>
                                                <th class="vertical-align">Item</th>
                                                <th class="vertical-align">{{ fields.type === 1 ? 'Color' : 'Description'}}</th>
                                                <th class="vertical-align">UOM</th>
                                                <th class="vertical-align">Order Qty</th>
                                                <th class="vertical-align" v-if="fields.type === 1">PO QTY</th>
                                                <th class="vertical-align">Consumption</th>
                                                <th class="vertical-align" v-if="fields.type === 1">Approved <br> Consumption</th>
                                                <th class="vertical-align">Required Qty</th>
                                                <th class="vertical-align" v-if="fields.type === 1">Cutting <br> Percentage</th>
                                                <th class="vertical-align" v-if="fields.type === 1">Total Req. Qty</th>
                                                <th class="vertical-align">Total Issued Qty</th>
                                                <th class="vertical-align">Available Qty</th>
                                                <th class="vertical-align">Req Qty</th>
                                            </tr>
                                        </thead>

                                        <tbody class="xyz-body">
                                            <tr v-for="(item,i) in fields.items" :key="i" class="text-center active">
                                                <td>
                                                    <button v-if="i !== 0" class="btn btn-xs btn-outline-danger" @click="removeItemRow(i)"><i class="ace-icon fa fa-trash"></i></button>
                                                </td>
                                                <td>{{i+1}}</td>
                                                <td :class="item.item_id ? '' : 'table-danger'" style="width:250px;">
                                                    <v-select
                                                        v-model="item.item_id"
                                                        :options="itemList"
                                                        label="item_name"
                                                        :reduce="(item) => item.item_id"
                                                        @input="setItemColorList(i,item)"
                                                        placeholder="Choose item..."
                                                        :id="'item-'+i"
                                                    ></v-select>
                                                </td>
                                                <td :class="(fields.type === 1 && item.clr_id)||(fields.type != 1 && item.color) ? '' : 'table-danger'" :style="fields.type === 1 ? {width:'170px'} : {width:'250px'}">
                                                    <v-select v-if="fields.type === 1"
                                                        v-model="item.clr_id"
                                                        :options="item.color_list"
                                                        label="clr_name"
                                                        :reduce="(clr) => clr.clr_id"
                                                        @input="setItemQtyData(i,item)"
                                                        placeholder="Choose color..."
                                                        :id="'color-'+i"
                                                    ></v-select>
                                                    <v-select v-else
                                                        v-model="item.color"
                                                        :options="item.color_list"
                                                        label="label_name"
                                                        :reduce="(clr) => clr.label_name"
                                                        @input="setItemQtyData(i,item)"
                                                        placeholder="Choose Description..."
                                                        :id="'color-'+i"
                                                    ></v-select>
                                                </td>

                                                <td :class="item.uom_id ? '' : 'table-danger'" style="width:170px;">
                                                    <v-select v-model="item.uom_id" :options="uomList" label="measurement_name" :reduce="(uom) => uom.id" placeholder="Choose UOM..." :id="'uom-'+i"></v-select>
                                                </td>
                                                <td class="text-center" style="width:100px;">{{item.garment_qty}}</td>
                                                <td v-if="fields.type === 1" class="text-center">
                                                    {{ item.po_qty }}
                                                </td>
                                                <td class="text-center">{{item.unit_consumption}}</td>
                                                <td v-if="fields.type === 1" class="text-center" :class="!item.approved_consumption ? 'table-danger' : ''">
                                                    <input type="text" class="form-control text-center bg-white" @input="calculateQty(i,item)" v-model="item.approved_consumption" :id="`approved_consumption_${i}}`">
                                                </td>
                                                <td class="text-center">{{item.require_qty}}</td>
                                                <td v-if="fields.type === 1" class="text-center" :class="!item.cutting_percentage ? 'table-danger' : ''">
                                                    <input type="text" class="form-control text-center bg-white" @input="calculateFinalQty(i,item)" v-model="item.cutting_percentage" :id="`cutting_percentage_${i}}`">
                                                </td>
                                                <td class="text-center"  v-if="fields.type === 1">{{item.final_require_qty}}</td>
                                                <td class="text-center">{{parseInt(item.total_issue_qty)}}</td>
                                                <td class="text-center">{{parseInt(item.available_qty)}}</td>
                                                <td style="width:100px;" :class="item.requisition_qty ? 'table-warning' : 'table-danger'"><input type="number" class="form-control text-center bg-white" v-model="item.requisition_qty" @input="qtyCheck(i,item)" /></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-xs-12 col-sm-8 pr0">
                                <div class="form-group has-float-label mb-0">
                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-2"></div>
                            <div class="col-xs-12 col-sm-2 pr0">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="saveInvoice"><i class="fa fa-save"></i> Save <i v-if="loading" class="fa fa-spinner fa-spin fa-fw text-white"></i></button>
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
        name: "storeInventoryRequisitionCreate",
        data() {
            return {
                url: window.location.origin,
                fields:{
                    type:"",
                    po_id:"",
                    unit_id:"",
                    order_id:"",
                    style_id:"",
                    buyer_id:"",
                    remarks:"",
                    requisition_type:true,
                    items:[
                        {item_id:"",color:"",garment_qty:"",unit_consumption:"",approved_consumption:"",cutting_percentage:"",final_require_qty:"",color_list:[],clr_id:"",size_id:"",
                        tape_id:"",size_length:"",brand_id:'',brand:'',tex_id:'',shade_id:'',
                        require_qty:"",total_issue_qty:"",available_qty:"",requisition_qty:"",uom_id:"", po_qty: ""}
                    ]
                },
                unitList: [],
                buyerList: [],
                styleList: [],
                orderList: [],
                poList: [],
                itemList: [],
                uomList: [],
                item_type: [{key:"Fabric",value:1},{key:"Accessories",value:2}],
                loading:false,
            };
        },
        props: ["attributes"],
        created() {
            this.buyerList = this.attributes.buyerList;
            this.uomList = this.attributes.uomList;
            this.unitList = this.attributes.unitList;
            this.fields.type = 1;
        },


        methods: {
            change_option(option){
                switch (option) {
                    case 'type':
                        this.fields.unit_id = null;
                        this.fields.buyer_id = null;
                        this.fields.style_id = null;
                        this.styleList = [];
                        this.fields.order_id = null;
                        this.orderList = [];
                        this.fields.po_id = null;
                        this.poList = [];
                        this.fields.items = [
                            {
                                item_id: "",
                                color: "",
                                garment_qty: "",
                                unit_consumption: "",
                                approved_consumption: "",
                                cutting_percentage: "",
                                final_require_qty: "",
                                color_list: [],
                                clr_id: "",
                                size_id: "",
                                tape_id: "",
                                size_length: "",
                                brand_id: '',
                                brand: '',
                                tex_id: '',
                                shade_id: '',
                                require_qty: "",
                                total_issue_qty: "",
                                available_qty: "",
                                requisition_qty: "",
                                uom_id: "",
                                po_qty: "",
                            }
                        ];
                        break;
                    case 'unit':
                        this.fields.buyer_id = null;
                        this.fields.style_id = null;
                        this.styleList = [];
                        this.fields.order_id = null;
                        this.orderList = [];
                        this.fields.po_id = null;
                        this.poList = [];
                        this.fields.items = [
                            {
                                item_id: "",
                                color: "",
                                garment_qty: "",
                                unit_consumption: "",
                                approved_consumption: "",
                                cutting_percentage: "",
                                final_require_qty: "",
                                color_list: [],
                                clr_id: "",
                                size_id: "",
                                tape_id: "",
                                size_length: "",
                                brand_id: '',
                                brand: '',
                                tex_id: '',
                                shade_id: '',
                                require_qty: "",
                                total_issue_qty: "",
                                available_qty: "",
                                requisition_qty: "",
                                uom_id: "",
                                po_qty: "",
                            }
                        ];
                    case 'buyer':
                        this.fields.style_id = null;
                        this.styleList = [];
                        this.fields.order_id = null;
                        this.orderList = [];
                        this.fields.po_id = null;
                        this.poList = [];
                        this.fields.items = [
                            {
                                item_id: "",
                                color: "",
                                garment_qty: "",
                                unit_consumption: "",
                                approved_consumption: "",
                                cutting_percentage: "",
                                final_require_qty: "",
                                color_list: [],
                                clr_id: "",
                                size_id: "",
                                tape_id: "",
                                size_length: "",
                                brand_id: '',
                                brand: '',
                                tex_id: '',
                                shade_id: '',
                                require_qty: "",
                                total_issue_qty: "",
                                available_qty: "",
                                requisition_qty: "",
                                uom_id: "",
                                po_qty: "",
                            }
                        ];
                        break;
                    case 'style':
                        this.fields.order_id = null;
                        this.orderList = [];
                        this.fields.po_id = null;
                        this.poList = [];
                        this.fields.items = [
                            {
                                item_id: "",
                                color: "",
                                garment_qty: "",
                                unit_consumption: "",
                                approved_consumption: "",
                                cutting_percentage: "",
                                final_require_qty: "",
                                color_list: [],
                                clr_id: "",
                                size_id: "",
                                tape_id: "",
                                size_length: "",
                                brand_id: '',
                                brand: '',
                                tex_id: '',
                                shade_id: '',
                                require_qty: "",
                                total_issue_qty: "",
                                available_qty: "",
                                requisition_qty: "",
                                uom_id: "",
                                po_qty: "",
                            }
                        ];
                        break;
                    case 'order':
                        this.fields.po_id = null;
                        this.poList = [];
                        this.fields.items = [
                            {
                                item_id: "",
                                color: "",
                                garment_qty: "",
                                unit_consumption: "",
                                approved_consumption: "",
                                cutting_percentage: "",
                                final_require_qty: "",
                                color_list: [],
                                clr_id: "",
                                size_id: "",
                                tape_id: "",
                                size_length: "",
                                brand_id: '',
                                brand: '',
                                tex_id: '',
                                shade_id: '',
                                require_qty: "",
                                total_issue_qty: "",
                                available_qty: "",
                                requisition_qty: "",
                                uom_id: "",
                                po_qty: "",
                            }
                        ];
                        break;
                    default:
                        console.log(`Sorry, we are out of ${expr}.`);
            }
               
            },
            toggleRequisitionType()
            {
                this.fields.requisition_type = !this.fields.requisition_type;
                if(this.itemList.length > 0 && this.fields.requisition_type)
                {
                    Object.values(this.fields.items).forEach((item) => {
                        if(item.clr_id)
                        {
                            let item_data = item.color_list.filter((clr) => parseInt(clr.clr_id) == parseInt(item.clr_id))[0];
                            item.garment_qty=item_data.garment_qty;
                            item.unit_consumption=item_data.pi_consumption;
                            item.require_qty=parseFloat((item_data.garment_qty ? parseInt(item_data.garment_qty) : 0) * (item_data.pi_consumption ? parseFloat(item_data.pi_consumption) : 0)).toFixed(2);
                        }
                    });

                }
            },
            qtyCheck(i,item) {
                if (parseFloat(item.requisition_qty) < 0) {
                    $.notify("Requisition quantity must be greater than 0!", "error");
                    item.requisition_qty = '';
                }
            },
            onSearch(search,loading) {
                loading(true);
                this.poList = [];
                axios
                    .get(this.url + "/store_inventory/requisition/filter_data", {
                        params: {
                            buyer_id: this.fields.buyer_id,
                            order_id: this.fields.order_id,
                            style_id: this.fields.style_id,
                            stage: 5,
                            search: search,
                        },
                    })
                    .then((response) => {
                        this.poList = response.data.po_list;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    }).finally(() => {
                        loading(false);
                    });
            },
            getItemData() {
                this.fields.items = [
                        {item_id:"",color:"",garment_qty:"",unit_consumption:"",approved_consumption:"",cutting_percentage:"",final_require_qty:"",color_list:[],clr_id:"",size_id:"",
                        tape_id:"",size_length:"",brand_id:'',brand:'',tex_id:'',shade_id:'',
                        require_qty:"",total_issue_qty:"",available_qty:"",requisition_qty:"",uom_id:"",po_qty: ""}
                    ];
                this.itemList = [];

                let po_data = this.poList.filter((po) => parseInt(po.po_id) == parseInt(this.fields.po_id))[0];

                if(!this.styleList.length)
                {
                    this.styleList = [];
                    this.styleList.push({stl_id:po_data.stl_id,stl_no:po_data.stl_no});
                }
                if (!this.fields.order_id) {
                    this.orderList = [];
                    this.orderList.push({order_id:po_data.order_id,order_code:po_data.order_code});
                }

                if (!this.fields.buyer_id) {
                    this.fields.buyer_id = po_data.buyer_id;
                }
                if (!this.fields.style_id) {
                    this.fields.style_id = po_data.stl_id;
                }
                if (!this.fields.order_id) {
                    this.fields.order_id = po_data.order_id;
                }

                axios
                    .get(this.url + "/store_inventory/requisition/stock-item-list",{
                         params: {
                            order_id: this.fields.order_id,
                            type: this.fields.type,
                            po_id: this.fields.po_id,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === 'success') {
                            this.itemList = response.data.items;
                            console.log(this.itemList);
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            setItemColorList(index,item)
            {
                item.clr_id = null;
                item.color = null;
                item.color_list = [];
                if(this.itemList.filter((item) => parseInt(item.item_id) == parseInt(this.fields.items[index].item_id))[0].colors.length > 0) {
                    item.color_list = this.itemList.filter((item) => parseInt(item.item_id) == parseInt(this.fields.items[index].item_id))[0].colors;
                }
            },
            setItemQtyData(index,item)
            {
                item.garment_qty="";
                item.unit_consumption="";
                item.require_qty="";
                item.total_issue_qty="";
                item.available_qty="";
                item.requisition_qty="";
                item.uom="";

                if(this.fields.type == 1){
                    let item_data = item.color_list.filter((clr) => parseInt(clr.clr_id) == parseInt(item.clr_id))[0];
                    console.log(item_data);
                    item.garment_qty=item_data.garment_qty;
                    item.unit_consumption=item_data.pi_consumption;
                    item.clr_id=item.clr_id;
                    item.po_qty=item_data.po_qty;
                    item.require_qty=parseFloat((item_data.po_qty ? parseInt(item_data.po_qty) : 0) * (item_data.pi_consumption ? parseFloat(item_data.pi_consumption) : 0)).toFixed(2);
                    item.total_issue_qty= item_data.total_issue_qty ? parseFloat(item_data.total_issue_qty).toFixed(2) : 0;
                    item.available_qty=item_data.qty ? parseFloat(item_data.qty).toFixed(2) : 0;
                    item.requisition_qty="";
                    item.uom_id=item_data.uom_id ? item_data.uom_id : '';
                    item.depend_type = item_data.depends_on;
                }else{
                    let item_data = item.color_list.filter((clr) => clr.label_name == item.color)[0];
                    console.log(item_data.depends_on,item_data.acc_type);
                    item.garment_qty=item_data.garment_qty;
                    item.unit_consumption=item_data.pi_consumption;
                    item.clr_id=item_data.clr_id;
                    item.require_qty=parseFloat((item_data.garment_qty ? parseInt(item_data.garment_qty) : 0) * (item_data.pi_consumption ? parseFloat(item_data.pi_consumption) : 0)).toFixed(2);
                    item.total_issue_qty= item_data.total_issue_qty ? parseFloat(item_data.total_issue_qty).toFixed(2) : 0;
                    item.available_qty=item_data.qty ? parseFloat(item_data.qty).toFixed(2) : 0;
                    item.requisition_qty="";
                    item.uom_id=item_data.uom_id ? item_data.uom_id : '';
                    item.tape_id = item_data.tape_id;
                    item.size_length = item_data.size_length;
                    item.shade_id = item_data.shade_id;
                    item.brand_id = item_data.thread_brand;
                    item.tex_id = item_data.tex_id;
                    item.size_id = item_data.size_id;
                    item.depend_type = item_data.depends_on;
                    item.remarks = item_data.remarks;

                }

            },

            calculateQty(index,item)
            {
                let consumption = item.approved_consumption > 0 ? parseFloat(item.approved_consumption) : 0;
                if(this.fields.type === 1){
                    let po_qty = item.po_qty > 0 ? parseFloat(item.po_qty) : 0;
                    item.require_qty = parseInt(consumption * po_qty);
                }else{
                    let garment_qty = item.garment_qty > 0 ? parseFloat(item.garment_qty) : 0;
                    item.require_qty = parseInt(consumption * garment_qty);
                }
            },
            calculateFinalQty(index,item)
            {
                let require_qty = item.require_qty ? parseFloat(item.require_qty) : 0;
                let final_require_qty = parseFloat(item.require_qty) + parseFloat(item.garment_qty) * (item.cutting_percentage > 0 ? parseFloat(item.cutting_percentage/100) : 0);
                item.final_require_qty = parseInt(final_require_qty);
            },
            addItemRow() {
                this.fields.items.push( {item_id:"",color:"",garment_qty:"",unit_consumption:"",approved_consumption:"",cutting_percentage:"",final_require_qty:"",color_list:[],clr_id:"",size_id:"",
                        tape_id:"",size_length:"",brand_id:'',brand:'',tex_id:'',shade_id:'',
                        require_qty:"",total_issue_qty:"",available_qty:"",requisition_qty:"",uom_id:""});
            },
            removeItemRow(index) {
                if (this.fields.items.length !== 1) {
                    this.fields.items.splice(index, 1);
                }
            },
            // changeOnSelect(){
            //     this.styleList = [];
            //     this.orderList = [];
            //     this.poList = [];
            //     this.fields.buyer_id = '';
            //     this.fields.order_id = '';
            //     this.fields.order_id = '';
            //     this.fields.style_id = '';
            //     this.fields.po_id = '';
            // },
            dataChange(stage) {
                if(stage==1){
                    this.change_option('buyer');
                }else if(stage==2){
                    this.change_option('style');
                }else if(stage==3){
                    this.change_option('order');
                }
                axios.get(this.url + "/store_inventory/requisition/filter_data", {
                        params: {
                            unit_id: this.fields.unit_id,
                            buyer_id: this.fields.buyer_id,
                            order_id: this.fields.order_id,
                            style_id: this.fields.style_id,
                            stage: stage,
                        },
                    })
                    .then((response) => {
                        let data = response.data;
                        console.log(data);
                        if (stage == 1) {
                            this.styleList = [];
                            this.styleList = data.style_list;
                        } else if (stage == 2) {
                            this.orderList = [];
                            this.orderList = data.order_list;
                        }
                        this.poList = [];
                        this.poList = data.po_list;
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },

            saveInvoice() {
                if(this.fields.items.length > 0)
                {
                    let count = 0;
                    Object.values(this.fields.items).forEach((item) => {
                        if(!item.requisition_qty)
                        {
                            count++;
                        }
                    })
                    if(count === 0)
                    {
                        this.loading = true;
                        axios
                        .post(this.url + "/store_inventory/requisition/requisition-operation", this.fields)
                        .then((response) => {
                            if (response.data.type === "success") {
                                window.location.href = response.data.url;
                            }
                            this.loading = false;
                            $.notify(response.data.message, response.data.type);
                        })
                        .catch((error) => {
                            $.notify("Something wrong, please try again!", "error");
                            console.log(error);
                        });
                    }else{
                        $.notify("Please insert item requisition quantity!", "error");
                    }

                }else{
                    $.notify("Please add at least one requisition item!", "error");
                }

            },
        },
    };
</script>

<style scoped>
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 25px;
}

.switch input {
  display: none;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color:  #101010;
  -webkit-transition: 0.4s;
  transition: 0.4s;
}

.slider:before {
  position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked + .slider {
  background-color: #089bab;
}

input:focus + .slider {
  box-shadow: 0 0 1px #101010;
}

input:checked + .slider:before {
  -webkit-transform: translateX(24px);
  -ms-transform: translateX(24px);
  transform: translateX(24px);
}

.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
.border-panel {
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
.autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}
.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}
</style>
