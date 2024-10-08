<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <a class="btn btn-sm btn-outline-primary top-right-btn" @click="onClickReqCreate"> <i class="fa fa-plus"></i> Requisition</a>
                </div>
                <div class="panel-body approval-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
                
            </div>
            
        </div>
        <!-- modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
          <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-4 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Requisition Create </h5>
                        </div>
                        <div class="col-4 p-0 text-center">
                            
                        </div>
                        <div class="col-md-4 d-flex justify-content-end">
                            
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="h-min-400">
                      <div class="modal-content-result" id="content-result-common">
                        
                        <div class="item_section">
                            <div class="panel panel-info border-panel">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-sm-2 pr-0 pb-0">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.unit_id" :options="attributes.unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                                                <label for="unit">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-5 pr-0 pb-0">
                                            
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="challans" :filterable="false" :options="challan_list" label="challan_key"
                                                    :reduce="(challan) =>challan" id="challan_id" @search="onChallanSearch" @input="setData()" placeholder="Search challan/invoice No. ..." multiple>
                                                    <template slot="no-options">
                                                        Type to search Challan/Invoice No. ...
                                                    </template>
                                                </v-select>
                                                <label for="challan_id">Challan/Invoice No.</label>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-1 pb-0">
                                            <button type="button" class="btn btn-outline-success btn-sm" @click="getAllRolls" :disabled="disableGetRollBtn"><i class="fa fa-search"></i></button>
                                        </div>
                                        <!-- <div class="col-sm-4 pl-0 pb-0" v-if="base_result.colorList && base_result.colorList.length > 0">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="search.colors" multiple @input="onChangeSearch()" :options="base_result.colorList" label="label" :reduce="(clr) =>clr.value" id="clr_id" placeholder="Search Color ...">
                                                    <template slot="no-options">
                                                        Type to search color ...
                                                    </template>
                                                </v-select>
                                                <label for="clr_id">Color</label>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div style="display: flex; justify-content: center;">
                        
                    </div>
                    <div style="display: flex; justify-content: center;">
                        
                    </div>
                  <div class="inner_buttons">
                    <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>

                  </div>
                </div>
            </div>
          </div>
        </div>
    </div>

    <!-- /.page-content -->
</template>

<script>
import DataTable from '../../DataTable.vue';
export default {
    name: "StoreReqRelaxationList",
    components: {
        DataTable
    },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            to:'',
            from:'',
            page:'',
            prev_page_url:'',
            next_page_url:'',
            currentPage:'',
            totalPages:'',
            options: {},
            filterUnitInput: "",
            filterDepartmentInput: "",
            filterInvoiceInput: "",
            dialogApproval: false,
            voicetext: "",
            slipdata: {},
            slipstatus: false,
            disableGetRollBtn: false,
            itemLoading: false,
            resultFlag: false,
            pi_expand: false,
            ord_expand: false,
            ord_clr_expand: false,
            summary_expand: false,
            filter_expand: false,
            isCheckAll: false,
            item: {
                id: "",
            },
            challans:[],
            challan_list:[],
            fields: {
                unit_id:null,
                order_id: null,
                clr_id: null,
                shrinkage_group: null,
                shade: null,
                group: null,
                remarks: null,
            },
            search: {
                colors: null,
                child_colors: null,
                orders: null,
                rolls: null,
                approved: null,
                groups: null,
                widths: null,
                shades: null,
                shrinkages: null,
                remarks: null,
            },
            dataUrl: "/store_inventory/requisition/relaxation-list-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Req. No",
                    type: "text",
                    key: "requisition_no",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Item",
                    type: "text",
                    key: "item_category",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Req. Date",
                    type: "daterange",
                    key: "requisition_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Req. Qty",
                    type: "text",
                    key: "requisition_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Req. By",
                    type: "text",
                    key: "requisition_by",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Issue",
                    type: "text",
                    key: "issue_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Issue By",
                    type: "text",
                    key: "issue_by",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Status",
                    type: "text",
                    key: "status_stage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        if(row.delivery_status == 0){
                            return '<span class="badge badge-warning">Pending</span>';
                        }else if(row.delivery_status == 2){
                            return '<span class="badge badge-primary">Partial</span>';
                        }else{
                            return '<span class="badge badge-success">Done</span>';
                        }
                    }
                },
                {
                    title: "Action",
                    type: "custom-html",
                    key: "req_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderStatus
                },
            ],
            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },
            headers: [
                
            ],
            tableData: [],
        };
    },
    props: ["attributes"],
    mounted() {
        
    },
    computed: {
        
    },
    created() {
        this.fields.unit_id = this.attributes.unit_id;
    },
    methods: {
        renderStatus(row) {
            if(row.status == '1'){
                return `
                <a href="${this.url}/store_inventory/raw-material/issue-pending/${row.id}" 
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="Issue for Action">
                    <i class="las la-plus-square text-yellow f-25"></i>
                </a>`;
            }
            
        },
        setData()
        {
            //
        },
        async getAllRolls() {
            if(this.challans.length == 0){
                $.notify('No challan selected, please make sure it', 'error');
                return;
            }
            this.resultFlag = false;
            this.itemLoading = true;
            this.disableGetRollBtn = true;
            // this.base_result = [];
            // this.result = [];
            await axios.get(this.url+'/store_inventory/challan-roll-info', {
                    params: {'challans':this.challans, 'unit_id': this.fields.unit_id}
                })
                .then(response => {
                    // console.log(response.data)
                    this.resultFlag = true;
                    if(response.data.type === 'success'){
                        this.disableGetRollBtn = false;
                        this.base_result = response.data.values;
                        this.shrinkage_sheet = response.data.shrinkage_sheet;
                        this.pi_info = response.data.pi_info;
                        this.order_clr_info = response.data.order_clr_info;
                        this.result = JSON.parse(JSON.stringify(this.base_result));
                        this.onChangeSearch();
                        this.itemLoading = false;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                    $('.app-loader').hide();
                })
                .finally(error => {
                    this.disableGetRollBtn = false;
                    $('.app-loader').hide();
                })
        },
        async onChangeSearch(){
            let flag = 0;
            if(this.search.colors != null){
                flag = 1;
            }else if(this.search.child_colors != null){
                flag = 1;
            }else if(this.search.approved != null){
                flag = 1;
            }else if(this.search.orders != null){
                flag = 1;
            }else if(this.search.shrinkages != null){
                flag = 1;
            }else if(this.search.shades != null){
                flag = 1;
            }else if(this.search.groups != null){
                flag = 1;
            }else if(this.search.widths != null){
                flag = 1;
            }else if(this.search.remarks != null){
                flag = 1;
            }else if(this.search.rolls != null){
                flag = 1;
            }
            if (flag === 1) {
                $('.app-loader').show();
                // let selectedRoll = [];
                // $.each(this.rolls, function(index, val){
                //     selectedRoll.push(val.roll_no);
                // });
                let data = {
                    search: this.search,
                    rolls: this.base_result.rolls,
                    order_list: this.base_result.orderData,
                    selected_rolls: this.roll_ids,
                };
                await axios.post(this.url+'/store_inventory/challan-filter-roll-info', data)
                .then(response => {
                    $('.app-loader').hide();
                    // console.log(this.search)
                    if(response.data.type === 'success'){
                        this.result.rolls = response.data.values.rolls;
                        this.checkStatus();
                        this.result.shrinkageWiseRoll = response.data.values.shrinkageWiseRoll;
                        this.result.roll_summary = response.data.values.roll_summary;
                        this.result.colorList = response.data.values.colorList;

                        if(this.search.orders == null || this.search.orders.length == 0){
                            this.result.orderList = response.data.values.orderList
                        }
                        if(this.search.approved == null || this.search.approved.length == 0){
                            this.result.approvalList = response.data.values.approvalList
                        }
                        if(this.search.rolls == null || this.search.rolls.length == 0){
                            this.result.rollList = response.data.values.rollList
                        }
                        if(this.search.shrinkages == null || this.search.shrinkages.length == 0){
                            this.result.shrinkageList = response.data.values.shrinkageList
                        }
                        if(this.search.shades == null || this.search.shades.length == 0){
                            this.result.shadeList = response.data.values.shadeList
                        }
                        if(this.search.widths == null || this.search.widths.length == 0){
                            this.result.widthList = response.data.values.widthList
                        }
                        if(this.search.groups == null || this.search.groups.length == 0){
                            this.result.groupList = response.data.values.groupList
                        }
                        if(this.search.remarks == null || this.search.remarks.length == 0){
                            this.result.remarksList = response.data.values.remarksList
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .finally(error => {
                    $('.app-loader').hide();
                    // this.disableGetRollBtn = false;
                })
            }
            
        },
        onChallanSearch(search, loading) {
            if(this.fields.unit_id == null){
                $.notify('Unit can not be null', 'error');
                return ;
            }
            if (search.length && search.length > 3) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.challan_list = [];
                    axios.get(`/store_inventory/challan-invoice-seach?search_text=${search}&unit_id=${this.fields.unit_id}`)
                        .then((response) => {
                            this.challan_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        onClickReqCreate() {
            $("#right_modal_common").modal('show')
        }
    },
};
</script>

<style scope>
    .top-right-btn{
        position: absolute;
        right: 20px;
        top: -55px;
    }
    .approval-list .row.mt-2 {
        margin-top: 0px !important;
    }
    .isseueslip {
        size: 78mm;
        width: 295px;
    }
    @media print {
        .isseueslip {
            size: 78mm;
            width: 295px;
            margin: 0;
        }
    }
</style>
