<template>
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0 font-weight-bold">Sample Requisition</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-2">
                        <div class="form-group mb-0 has-required has-float-label">
                            <v-select id="unit_id" class="select-data" v-model="filter.unit_id"
                                :options="units" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id"
                                placeholder="Select Unit..."></v-select>
                            <label for="unit_id">Unit</label>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="form-group mb-0 has-required has-float-label">
                            <v-select id="buyer_id" class="select-data" v-model="filter.buyer_id"
                                :options="buyers" label="b_shortname" :reduce="(buyer) => buyer.b_id"
                                placeholder="Select Buyer..."></v-select>
                            <label for="buyer_id">Buyer</label>
                        </div>
                    </div>
                    <div class="col-lg-1">
                        <button class="btn btn-primary" @click="orderList" :disabled="orderListLoading">
                            <i class="fa fa-spin fa-spinner" v-if="orderListLoading"></i>
                            <i class="fa fa-search" v-else></i>
                        </button>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-lg-12">
                        <div style="height: 600px; overflow-y: scroll">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <th class="py-1">Sl</th>
                                        <th class="py-1">Sample No</th>
                                        <th class="py-1">Order Code</th>
                                        <th class="py-1">Unit</th>
                                        <th class="py-1">Buyer</th>
                                        <th class="py-1">Style</th>
                                        <th class="py-1">Req. Qty</th>
                                        <th class="py-1">Req. Date</th>
                                        <th class="py-1">Delivery Qty</th>
                                        <th class="py-1">Delivery Date</th>
                                        <th class="py-1">Status</th>
                                        <th class="py-1">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="orderListLoading">
                                        <tr>
                                            <td colspan="12" class="text-center">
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
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr v-for="(dt, i) in rspData" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ dt.req_no }}</td>
                                            <td class="text-center">{{ dt.order_code }}</td>
                                            <td class="text-center">{{ dt.unit }}</td>
                                            <td class="text-center">{{ dt.buyer }}</td>
                                            <td>{{ dt.stl_no }}</td>
                                            <td class="text-center">{{ dt.quantity }}</td>
                                            <td class="text-center">{{ dt.requisition_date }}</td>
                                            <td class="text-center">{{ dt.delivery_qty }}</td>
                                            <td class="text-center">{{ dt.sample_delevary_date }}</td>
                                            <td class="text-center">
                                                <span v-if="dt.tracking_status == 0" class="badge badge-danger">Pending</span>
                                                <span v-if="dt.tracking_status == 1" class="badge badge-success">Completed</span>
                                                <span v-if="dt.tracking_status == 2" class="badge badge-warning">Not Completed</span>
                                            </td>
                                            <td class="text-center">
                                                <div class='btn-group'>
                                                    <a type='button'  data-toggle='dropdown' aria-haspopup='true' aria-expanded='true' title='Action'>
                                                        <i class='las la-cog icon-action action-icon-group'></i>
                                                    </a>
                                                    <div class='dropdown-menu'>
                                                        <a :href="'/production/raw-material/foc-requisitions/create?rq=' + dt.req_id" class='dropdown-item' target='_blank'>
                                                            <i class='fa fa-reply'></i> Good Requisition
                                                        </a>
                                                        <a @click="statusUpdate(dt)" class='dropdown-item'>
                                                            <i class='fa fa-upload'></i> Status Update
                                                        </a>
                                                        <!-- <a @click="editData(dt)" class='dropdown-item'>
                                                            <i class='fa fa-edit'></i> Edit
                                                        </a>
                                                        <a @click="viewData(dt)" class='dropdown-item'>
                                                            <i class='fa fa-eye'></i> View
                                                        </a>
                                                        <a :href="'/production/raw-material/foc-requisitions/create?rq=' + dt.req_id" class='dropdown-item'><i class='fa fa-trash'></i> Delete</a> -->
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="modalView" class="modal fade show d-block" tabindex="-1" aria-labelledby="right_modal_item" aria-modal="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">                        
                        <h3 class="font-weight-bold"><strong>Update Status</strong></h3>
                        <i class="fa fa-times-circle text-danger fa-2x" @click="modalView=false"></i>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-2">
                            <div class="col-lg-12">
                                <div class="form-group has-float-label">
                                    <input type="text" class="form-control" v-model="updateField.delivery_qty">
                                    <label for="delivery_qty">Delivery Qty</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-lg-12">
                                <div class="form-group has-float-label">
                                    <input type="date" class="form-control" v-model="updateField.delivery_date">
                                    <label for="delivery_date">Delivery Date</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-lg-12">
                                <div class="form-group has-float-label">
                                    <v-select id="delivery_status" v-model="updateField.delivery_status" :options="delivery_status" label="label" :reduce="(dsts) => dsts.value" placeholder="Select Status..."></v-select>
                                    <label for="delivery_status">Status</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-lg-12">
                                <button class="btn btn-primary" @click="updateStatus" :disabled="btnLoader">
                                    <i class="fa fa-spin fa-spinner" v-if="btnLoader"></i>
                                    Update
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="viewModal" class="modal fade show d-block" tabindex="-1" aria-labelledby="right_modal_item" aria-modal="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">                        
                        <h3 class="font-weight-bold"><strong>Sample Requisition View</strong></h3>
                        <i class="fa fa-times-circle text-danger fa-2x" @click="viewModal=false"></i>
                    </div>
                    <div class="modal-body">
                        <div v-if="viewModalLoader" class="panel">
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
                        <template v-else></template>
                        <div class="row mb-2">
                            <div class="col-lg-12">
                                
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-lg-12">
                                
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-lg-12">
                                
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
    name: "SampleRequisitionList",
    props: ["attributes"],
    data() {
        return {
            orderListLoading: false,
            modalView: false,
            viewModal: false,
            viewModalLoader: false,
            orderDataLoader: false,
            createNewOrderBtnLoader: false,
            btnLoader: false,
            saveBtnHtml: 'Save',
            units: [],
            buyers: [],
            buyerStyles: [],
            orderList: [],
            rspData: [],
            delivery_status: [
                {label: 'Pending', value: 0},
                {label: 'Completed', value: 1},
                {label: 'Not Completed', value: 2},
            ],
            inputField: {
                selected_orders: [],
                new_orders: [],
                record_id: ""
            },
            updateField: {
                delivery_qty: 0,
                delivery_date: "",
                delivery_status: "",
                req_id: ""
            },
            checkAll: false,
            dataUrl: "requisition",
            errorMsg: "",
            radioType: false,
            radioSelectedOrderId: null,
            rowIndex: 0,
            filter: {
                unit_id: '',
                buyer_id: ''
            }
        }
    },
    created() {
        this.units = Object.values(this.attributes.units);
        this.buyers = Object.values(this.attributes.buyers);
        this.getListData();
    },
    watch: {
        // radioType(newVal) {
        //     if (newVal) {
        //     // Switch to radio mode: uncheck all
        //         this.orderList.forEach(dt => dt.selected = false);
        //     }
        // },
        // orderList: {  
        //     handler() {
        //         //Check if all items are selected
        //         this.checkAll = this.orderList.every(item => item.selected);
        //     },
        //     deep: true, //Watch deeply for changes in nested properties
        // },
    },
    methods: {
        viewData(dt){
            this.viewModal = this.viewModalLoader = true;
        },
        statusUpdate(dt){
            this.modalView = true;
            this.updateField = {
                delivery_qty: dt.delivery_qty,
                delivery_date: dt.sample_delevary_date,
                delivery_status: parseInt(dt.tracking_status),
                req_id: dt.req_id
            }
        },
        updateStatus(){
            this.btnLoader = true;
            console.log(this.updateField);
            axios.post(`/merch/sample/requisition/update-status`, this.updateField)
            .then((rsp) => {
                console.log(rsp);
                this.getListData();
                this.modalView = false;
                this.btnLoader = true;
                this.updateField = {
                    delivery_qty: 0,
                    delivery_date: "",
                    delivery_status: "",
                    req_id: ""
                }
            });
        },
        getListData(){
            this.orderListLoading = true;
            this.rspData = [];
            axios.get(`/merch/sample/sample_requisition_listcollect`, {
                params: this.filter
            })
            .then((rsp) => {
                console.log(rsp);
                this.rspData = rsp.data.data;
                this.orderListLoading = false;
            });
        },
        // newStyleBox(dt, flag) {
        //     dt.new_stl = flag === true;
        // },
        // async addMoreNewOrder(){
        //     console.log(this.inputField.new_orders.length);
        //     this.createNewOrderBtnLoader = true;
        //     await axios.get(`/merch/sample/requisition/get-order-code`, {
        //         params: {
        //             b_id: this.inputField.buyer_id,
        //         }
        //     })
        //     .then(rsp => {
        //         console.log(rsp);
        //         this.inputField.new_orders.push({
        //             'order_code': '',
        //             'ex_order_id': '',
        //             'new_order_code': rsp.data+this.inputField.new_orders.length,
        //             'new_stl': false,
        //             'style': ''
        //         });
        //         this.createNewOrderBtnLoader = false;
        //     })
        //     .catch(error => {
        //         console.log(error);
        //     })
        //     .finally(() => {
                
        //     });
        // },
        // createNewOrder(){
        //     this.inputField.selected_orders = [];
        //     if(this.inputField.unit_id && this.inputField.buyer_id){
        //         if(parseFloat(this.inputField.new_orders.length) === 0){
        //             axios.get(`${this.dataUrl}/get-buyer-styles/`+this.inputField.buyer_id)
        //             .then((rsp) => {
        //                 console.log(rsp);
        //                 this.buyerStyles = rsp.data;
        //             });
        //             this.addMoreNewOrder();
        //             this.errorMsg = "";
        //         }
        //     } else {
        //         this.errorMsg = 'Please select both Unit & Buyer';
        //     }
        // },
        // async save(val){
        //     try {
        //         this.btnLoader = true;
        //         this.inputField.with_new_order = val;
        //         await axios.post(`${this.dataUrl}/save`, this.inputField)
        //         .then((rsp) => {
        //             console.log(rsp);
        //             if(rsp.status == false){
        //                 this.errorMsg = rsp.message;
        //             } else {
        //                 this.btnLoader = false;
        //                 this.inputField = {
        //                     selected_orders: [],
        //                     new_orders: []
        //                 };
        //                 window.location = '/merch/sample/sample_requisition_list'; 
        //             }
        //         });
        //     } catch (e) {
        //         console.log(e);
        //         this.btnLoader = false;
        //     }
        // },
        // orderSelectionDone(){            
        //     this.modalView = false;
        //     // console.log(this.radioType);
        //     // console.log(this.rowIndex);
        //     if(this.radioType){
        //         let selectedRadio = this.orderList.filter(order => order.selected);
        //         console.log(selectedRadio);
        //         // console.log(selectedRadio[0]['order_code']);
        //         // console.log(this.inputField.new_orders);
        //         this.inputField.new_orders[this.rowIndex]['order_code'] = selectedRadio[0]['order_code'];
        //         this.inputField.new_orders[this.rowIndex]['style'] = selectedRadio[0]['mr_style_stl_id'];
        //         this.inputField.new_orders[this.rowIndex]['ex_order_id'] = selectedRadio[0]['order_id'];
        //         // console.log(this.rowIndex, selectedRadio, selectedRadio[0]['order_code']);
        //     } else {
        //         this.inputField.selected_orders = this.orderList.filter(order => order.selected);
        //     }
        // },
        // existingOrderAlign(index){
        //     this.radioType = true;
        //     this.rowIndex = index;
        //     this.getExistingOrders();
        // },
        // async getExistingOrders(){
        //     this.orderList = [];
        //     this.inputField.selected_orders = [];
        //     if(this.radioType == false){
        //         this.inputField.new_orders = [];
        //     }

        //     if(this.inputField.unit_id && this.inputField.buyer_id){
        //         this.modalView = this.orderDataLoader = true;
        //         await axios.get(`/merch/sample/requisition/get-orders`, {
        //             params: {
        //                 unit_id: this.inputField.unit_id,
        //                 buyer_id: this.inputField.buyer_id,
        //             }
        //         })
        //         .then(rsp => {
        //             console.log(rsp);
        //             this.orderDataLoader = false;
        //             let orders = rsp.data;
        //             this.orderList = orders.map(item => ({
        //                 ...item,
        //                 selected: false,
        //             }));

        //             this.errorMsg = '';
        //         })
        //         .catch(error => {
        //             console.log(error);
        //         })
        //         .finally(() => {
                    
        //         })    
        //     } else {
        //         this.errorMsg = 'Please select both Unit & Buyer';
        //     }
        // },
        // toggleAll() {
        //     this.orderList.forEach(item => {
        //         item.selected = this.checkAll;
        //     });
        // },
        // onRadioChange(selectedItem) {
        //     // Clear all selections
        //     if(this.radioType){
        //         this.orderList.forEach(dt => dt.selected = false);
        //         // Mark only the selected one
        //         selectedItem.selected = true;
        //     }
        // }
    }
}
</script>

<style scoped>
.modal-header{
    align-items: center;
}
</style>