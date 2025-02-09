<template>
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
        
        <!-- id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" -->
        <!-- aria-modal="true" style="display: block" -->
        <div id="splTrack-modal"  v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel">
        <div class="modal-dialog modal-sm right-modal-width" style="max-width: 30%;" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to Foc List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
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
                                                    @input="onChangeUnit" :options="unit" label="hr_unit_name"
                                                    :reduce="(unit) => unit.hr_unit_id" placeholder="Select Unit Name">
                                                </v-select>
                                               
                                           
                                                <label for="unit">Unit Name</label>
                                            </div>
                                            <div class="form-group has-required has-float-label mb-4">
                                                <v-select class="select-data" id="buyer" v-model="fields.b_id"
                                                    :options="buyerList" label="b_name" :reduce="(buyer) => buyer.b_id"
                                                    placeholder="Select Buyer Name" @input="onChangeBuyer">
                                                </v-select>
                                                <label for="buyer">Buyer Name</label>
                                            </div>
                                            <div class="form-group has-required has-float-label mb-4">
                                                <v-select class="select-data" id="ProductType" v-model="fields.prd_type_id"
                                                    :options="prdtypList" label="prd_type_name" :reduce="(prd) => prd.prd_type_id"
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
                                                <input type="text" v-model="fields.res_sah" required readonly class="form-control"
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
                    <button type="button" id="splTrackDone" :disabled="btnDisable" class="btn btn-primary btn-sm text-white" @click="save()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                </div>
            </div>
        </div>
    </div>
        <!-- <CreateModal v-if="createModal" @hideModal="createModal = false" /> -->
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
   
    props: {
        unit_list: Object,
        buyer_list: Object,
        prdtyp_list: Object,
    },
   
    data() {
        return {
            createModal: false,
            editModal: false,
            editData: null,
            search: null,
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
                    orderable: true,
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
                    isFilter: true,
                    orderable: true,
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
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    actions: [
                        { 
                            label: "Edit",
                            icon: "fa-edit",
                            url: row => `/merch/foc-tracking-data-lists/${row.id}/edit`,
                            disabled: row => !this.bom_generate
                        },
                        
                        
                    ],
                },

            ],


        };
    },


    mounted() { },
    created() {
        this.tableData = this.data;
        const unitOptions = Object.keys(this.unit_list).map(key => ({ value: key, label: this.unit_list[key] }));
        
        const unitColumn = this.columns.find(column => column.key === 'unit_id');
        if (unitColumn) {
            unitColumn.options = unitOptions;
        }

        const prdtypListOptions = Object.keys(this.prdtyp_list).map(key => ({ value: key, label: this.prdtyp_list[key] }));
        console.log(prdtypListOptions);
   
        const prdtypListColumn = this.columns.find(column => column.key === 'prd_type_id');

        if (prdtypListColumn) {
            prdtypListColumn.options = prdtypListOptions;
        }
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }

            return this.tableData;
        },
    },
    methods: {
        edit(item) {
            if (item.status) {
                $.notify("Already Foc Created on the commercial end!", "error");
            } else if (item.tt_approval_status == '1') {
                $.notify("Already Management Approved!", "error");
            } else {
                this.editModal = true;
                this.editData = item;
                // let index = this.tableData.indexOf(item);
            }
        },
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
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Reservation Add`;
            this.editIndex = '';
        },
        

        // addData(){
        //     this.ledgerList();
        //     this.unitList();
        //     this.fields = {
        //         id:"",
        //         name:"",
        //         payable_ledger_id:"",
        //     };
        //     this.dialog = true;
        //     this.modalType = 'Add';
        //     this.modalTitle = `Utilitie Add`;
        //     this.editIndex = '';
        // },


    },
};
</script>
