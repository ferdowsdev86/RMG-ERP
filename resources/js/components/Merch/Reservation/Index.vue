<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <div class="col-md-12 text-right">
                                <!-- <button class="btn btn-primary btn-sm" @click="createModal = true"><i class="las la-plus-circle"></i> Add -->
                                    <!-- New</button> -->
                                    <button class="btn btn-primary btn-sm" @click="addData"><i class="las la-plus-circle"></i> Add New</button>
                                <a href="orders" data-type="reservation" class="btn btn-sm btn-success text-white"><i
                                        class="las la-list"></i> Order List</a>
                            </div>
                            <div class="row mt-3">
                                <div class="col-sm-12 pi-list">
                                    <DataTable :dataUrl="dataUrl" :columns="columns" ref="inside" :exports="exports" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:30% !important;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal"
                                    data-placement="top" title="" data-original-title="Back to Foc List">
                                    <i class="las la-chevron-right"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                                <button type="button" class="close" @click="dialog = false" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="modal-content-result content-result" id="body_result_section">
                                    <div class="panel">
                                        <div class="panel-body">
                                            <div class="row" v-if="loader">
                                                <div class="col">
                                                    <div class="panel">
                                                        <div class="panel-body pt-5">
                                                            <div class="pageload report-section-fixed">
                                                                <div class="animationLoading">
                                                                    <div id="container-loader">
                                                                        <div id="one"></div>
                                                                        <div id="two"></div>
                                                                        <div id="three"></div>
                                                                    </div>
                                                                    <div id="four"></div>
                                                                    <div id="five"></div>
                                                                    <div id="six"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-else>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group has-required has-float-label mb-4">
                                                            <v-select class="select-data" id="unit" v-model="fields.hr_unit_id"
                                                                @input="onChangeUnit" :options="units" label="label"
                                                                :reduce="(unit) => unit.value" placeholder="Select Unit Name">
                                                            </v-select>


                                                            <label for="unit">Unit Name</label>
                                                        </div>
                                                        <div class="form-group has-required has-float-label mb-4">
                                                            <v-select class="select-data" id="buyer" v-model="fields.b_id"
                                                                :options="buyerList" label="label" :reduce="(buyer) => buyer.value"
                                                                placeholder="Select Buyer Name" @input="onChangeBuyer">
                                                            </v-select>
                                                            <label for="buyer">Buyer Name</label>
                                                        </div>

                                                        <div class="form-group has-required has-float-label mb-4">
                                                            <v-select class="select-data" id="ProductType" v-model="fields.prd_type_id"
                                                                :options="prdtypList" label="label" :reduce="(prd) => prd.value"
                                                                placeholder="Select Product Type Name" @input="onChangeProductType">
                                                            </v-select>
                                                            <label for="ProductType">Product Type Name</label>
                                                        </div>
                                                        <div class="form-group has-required has-float-label mb-4">
                                                            <input type="month" class="form-control" id="res-year-month" v-model="fields.res_year_month" name="res_year_month" placeholder=" Month-Year"required="required" autocomplete="off" />
                                                            <label for="res-year-month" >Reservation Year-Month </label>
                                                        </div>
                                                        <div class="form-group has-required has-float-label mb-4">
                                                            <input type="number" v-model="fields.res_quantity" @keyup="sahcalculator()"  class="form-control"
                                                                id="resQuantity" placeholder="0" />
                                                            <label for="resQuantity">Quantity</label>
                                                        </div>

                                                        <div class="form-group has-required has-float-label mb-4">
                                                            <input type="number" v-model="fields.res_sewing_smv" @keyup="sahcalculator()" class="form-control"
                                                                id="resSewingSmv" placeholder="0" />
                                                            <label for="resSewingSmv">Sewing SMV</label>
                                                        </div>
                                                        <div class="form-group has-required has-float-label mb-4">
                                                            <input type="hidden" v-model="fields.res_sah" required readonly class="form-control"
                                                                id="resSah" placeholder="0" />
                                                            <input type="text" v-model="res_sah" required readonly class="form-control"
                                                                id="resSah" placeholder="0" />
                                                            <label for="resSah">SAH</label>
                                                        </div>

                                                    </div>



                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                <button class="btn btn-outline-success" type="button" @click="save()">
                                    <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> {{ buttonType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <CreateModal v-if="createModal" @hideModal="createModal = false" /> -->
            </div>
        </div>
    </div>
</template>
<script>
import CreateModal from "@/components/Merch/Reservation/Create.vue";
// import EditModal from "./edit";
// import DataTable from '@/components/DataTable.vue';
import DataTable from '../../DataTable.vue';

export default {
    name: "Reservation_List",
    components: {
        CreateModal,
        // EditModal,
        DataTable
    },

    // props: {
    //     unit_list: Object,
    //     buyer_list: Object,
    //     prdtyp_list: Object,
    //     dates:String,
    // },
    data() {
        return {
            attributes:[],
            pageLoader: false,
            createModal: false,
            editModal: false,
            editData: null,
            search: null,
            btnDisable:false,
            btnLoader:false,
            loader:false,
            dialogDelete: false,
            dialog: false,
            buyerList:[],
            prdtypList:[],
            units:[],
            buttonType:'Add',
            res_sah:0,
            fields: {
                id: null,
                res_sewing_smv: 0,
                res_quantity: 0,
                res_sah: 0,
                hr_unit_id:'',
                b_id: '',
                prd_type_id:'',
                res_year_month:'',

            },
            dataUrl: "/merch/reservation-data-lists",
            exports: {
                csv: "",
                excel: true,
                // pdf: "",
                // print: true,
            },

            columns:[
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: false,
                    textAlign: 'center'
                },
                {
                    title: "Unit",
                    type: "select",
                    options: [],
                    key: "unit_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                    // width: "100px",
                    render: row => this.unit_list[row.unit_id]
                },

                {
                    title: "Buyer",
                    type: "text",
                    options: [],
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                    width: "200px",
                    render: row => this.buyer_list[row.mr_buyer_b_id]
                },
                {
                    title: "Month-Year",
                    type: "text",
                    key: "month_year",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                    width: "100px",
                },
                {
                    title: "Product Type",
                    type: "select",
                    options: [],
                    key: "prd_type_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                    render: row => this.prdtyp_list[row.prd_type_id]

                },
                {
                    title: "SAH",
                    type: "text",
                    key: "sah_name",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },
                {
                    title: "Projection",
                    type: "text",
                    key: "projection",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                    width: "100px",
                },

                {
                    title: "Confirmed",
                    type: "text",
                    key: "confirmed",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'left',
                    width: "100px",
                },
                {
                    title: "Balance",
                    type: "text",
                    key: "balance",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'left',
                },

                {
                    title: "Action",
                    type: "custom-link",
                    key: "actions",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: row => '<button type="button" class="btn btn-primary btn-sm"><i class="ace-icon fa fa-pencil bigger-120 text-white"></i></button>',
                    icon: row => 'ace-icon fa fa-pencil bigger-120',
                    action: row => this.edit(row),
                },

            ],
        };
    },


    mounted() {

    },
    created() {
        this.loadAttributes();
    },
    computed: {
        //
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/reservation-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.unit_list = this.attributes.unitList;
                    this.buyer_list = this.attributes.buyerList;
                    this.prdtyp_list = this.attributes.prdtypList;
                    this.dates = this.attributes.date;
                    this.loadData();
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        loadData(){
            // this.tableData = this.data;
            this.fields.res_year_month = this.dates;
            const unitOptions = Object.keys(this.unit_list).map(key => ({ value: key, label: this.unit_list[key] }));
            this.units = unitOptions;
            const unitColumn = this.columns.find(column => column.key === 'unit_id');
            if (unitColumn) {
                unitColumn.options = unitOptions;
            }
            const prdtypListOptions = Object.keys(this.prdtyp_list).map(key => ({ value: key, label: this.prdtyp_list[key] }));
            this.prdtypList = prdtypListOptions;

            const prdtypListColumn = this.columns.find(column => column.key === 'prd_type_id');
            if (prdtypListColumn) {
                prdtypListColumn.options = prdtypListOptions;
            }
            const buyerListColumn = Object.keys(this.buyer_list).map(key => ({
                value: key, label:this.buyer_list[key]
             }));
            this.buyerList = buyerListColumn;
        },
        // edit(item) {
        //     if (item.status) {
        //         $.notify("Already Foc Created on the commercial end!", "error");
        //     } else if (item.tt_approval_status == '1') {
        //         $.notify("Already Management Approved!", "error");
        //     } else {
        //         this.editModal = true;
        //         this.editData = item;
        //         // let index = this.tableData.indexOf(item);
        //     }
        // },
        renderOrderNo(row) {
            let bgClr = row.master_flag === 1 ? 'text-warning' : '';
            let masterText = row.master_flag === 1 ? `<br> M>${row.master_order}` : '';
            return `<a href="#" class="add-new ${bgClr}" id="order-view-${row.order_id}"
                     data-orderid="${row.order_id}" data-type="Order View"
                     data-toggle="tooltip" data-placement="top" title="Order View">
                         ${row.order_code}${masterText}
                    </a>`;
        },

        addData(){
            this.fields = {
                id:"",
            };
            this.units = this.units;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Reservation Add`;
            this.editIndex = '';
            this.fields.res_year_month = this.dates;
            this.buttonType = "Add";
        },
        save(){
            if(this.btnDisable) return;
            let flag = false;
            if(!this.fields.hr_unit_id)
            {
                $.notify('Unit Name is required','error');
                flag = true;
            }
            if(!this.fields.b_id)
            {
                $.notify('Buyer Name is required','error');
                flag = true;
            }
            if(!this.fields.prd_type_id)
            {
                $.notify('Product Type Name is required','error');
                flag = true;
            }
            if(!this.fields.res_year_month)
            {
                $.notify('Reservation Year-Month is required','error');
                flag = true;
            }
            if(!this.fields.res_sewing_smv)
            {
                $.notify('Sewing SMV is required','error');
                flag = true;
            }
            if(!this.fields.res_quantity)
            {
                $.notify('Quantity is required','error');
                flag = true;
            }
            if(!flag){
                this.btnDisable = this.btnLoader = true;
                axios.post('reservation-store',this.fields)
                .then(res => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    this.dialog=false;
                    this.$refs.inside.getListData();
                    this.clearForm();
                })
                .catch(err=>{
                    console.log(err);
                });
            }
        },
        edit(data)
        {
            console.log(data);
            this.res_sah = data.res_sah;
            this.fields = {
                id:data.id,
                res_sewing_smv:data.res_sewing_smv,
                res_quantity:parseInt(data.res_quantity),
                res_sah:data.res_sah,
                hr_unit_id:data.unit_id,
                b_id:data.mr_buyer_b_id,
                prd_type_id:data.prd_type_id,
                res_year_month:data.res_year+'-'+data.res_month,
            };
            this.dialog = true;
            this.modalType = 'Edit';
            this.buttonType = 'Edit';
        },
        clearForm(){
            this.fields = {
                id: null,
                res_sewing_smv: 0,
                res_quantity: 0,
                res_sah: 0,
                hr_unit_id:'',
                b_id: '',
                prd_type_id:'',
                res_year_month:'',
            };
        },
        onChangeProductType(){
            //
        },
        onChangeBuyer(){
            //
        },
        onChangeUnit(){
            //
        },
        sahcalculator(){

            var res_sewing_smv = parseFloat(this.fields.res_sewing_smv) || 0;
            var res_quantity = parseFloat(this.fields.res_quantity) || 0;
           this.res_sah = this.fields.res_sah = ((res_sewing_smv * res_quantity) / 60).toFixed(2);
            console.log(this.fields.res_sah);
        }



    },
};
</script>
