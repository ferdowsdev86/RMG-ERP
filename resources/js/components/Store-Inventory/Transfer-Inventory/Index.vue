<template>
    <div class="panel panel-info">
        <div v-if="pageLoader">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>  
        </div>
        <div v-else class="row">
            <div class="col-md-12">
                <!-- <div class="panel panel-info"> -->
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">

                            <div class="col-sm-12 col-md-10">
                                <div class="btn-group" role="group">
                                    
                                    <!-- <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div> -->
                                </div>
                                
                                <a class="btn btn-success btn-sm" href="/production/newchallan/list">Create</a>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm"> <i class="la la-refresh"></i> Refresh </a>

                                <a href="javascript:void(0)" @click.prevent="excelDownload" class="btn btn-primary btn-sm"> <i class="las la-file-excel"></i> Export Excel </a>
                            </div>
                            <!-- <div class="col-md-12 text-right">
                                <a class="btn btn-primary btn-sm" @click="create"> <i class="las la-plus-circle"></i> Add New </a>
                            </div> -->

                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input" v-model="search" autofocus placeholder="Store Challan or Transfer Challan" />
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
                                </div>
                            </div>
                        </div>
                        <br />
                        <template>
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="table-container">
                                        <!-- <table class="table table-bordered table-sm" id="app-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                        <template v-if="column.orderable && index == 1">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.challan_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                            <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span>
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 3">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.destination" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                            <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span>
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 4">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.gate_in_challan" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                            <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span>
                                                        </template>
                                                        <template v-else-if="column.orderable">
                                                            {{ column.title }}
                                                            <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span>
                                                        </template>
                                                        <template v-else>
                                                            {{ column.title }}
                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key == 'unit_name'">
                                                                {{ attributes.units.find(item => parseInt(item.hr_unit_id) == parseInt(row.unit_id)).hr_unit_short_name }}
                                                            </template>
                                                            <template>
                                                                {{ row[column.key] }}
                                                            </template>

                                                        </template>
                                                        <template v-else-if="column.type === 'link'">
                                                            <a :href="column.url">{{ row[column.key] }}</a>
                                                        </template>
                                                        <template v-else-if="column.type === 'object'">
                                                            {{ column.modifier(row[column.key], row) }}
                                                        </template>

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <button  class="dropdown-item btn btn-sm btn-secondary hidden-print" style="cursor: pointer;" @click="viewChallanModal(row.id)">
                                                                        <i class="ace-icon fa fa-eye bigger-120"></i>
                                                                        <span class="text-black">View </span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template v-else-if="column.type === 'custom-html'">
                                                            <span :class="column.className" v-html="column.modifier(row[column.key], row)"></span>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table> -->
                                        <table class="table table-bordered table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Serial</th>
                                                    <th>Transfer Challan No</th>
                                                    <th>Date</th>
                                                    <th>Transfering Unit</th>
                                                    <th>Destination Unit</th>
                                                    <th>Store Challan</th>
                                                    <th>Package</th>
                                                    <th>Number of Rolls</th>
                                                    <th>Total Yds.</th>
                                                    <th>Raw Material</th>
                                                    <th>Input Time</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="loadingData">
                                                <tr>
                                                    <td colspan="11" rowspan="3">
                                                        <Loader :visible="true"></Loader>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr v-for="(data, key) in tableData" :key="key">
                                                    <td>{{ (meta.current_page * meta.per_page - meta.per_page) + key + 1 }}</td>
                                                    <td>{{ data.challan_no }}</td>
                                                    <td>{{ data.challan_date }}</td>
                                                    <td>{{ data.from_unit }}</td>
                                                    <td>{{ data.to_unit }}</td>
                                                    <td>{{ data.gate_in_challan_no }}</td>
                                                    <td>{{ data.package }}</td>
                                                    <td>{{ data.total_rolls }}</td>
                                                    <td>{{ data.total_roll_qty }}</td>
                                                    <td>{{ data.raw_material_type }}</td>
                                                    <td>{{ data.created_at }}</td>
                                                    <td>
                                                        <span v-if="data.is_floating == 1" class="mt-2 badge border border-primary text-primary mt-2">Floating</span>
                                                        <span v-if="data.is_received == 1" class="mt-2 badge border border-success text-success mt-2">Received</span>
                                                        <span v-if="data.is_rejected == 1" class="mt-2 badge border border-danger text-danger mt-2">Rejected</span>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-xs btn-info" @click="viewData = data, viewChallanId = data.id, viewModal = true">View</button>
                                                        <template v-if="data.is_floating == 1 && unitPermission.includes(data.to_unit_id)">
                                                            <template v-if="Number(data.unit_id) > 0">
                                                                <button 
                                                                    v-if="data.unit_id" @click="[2, 3].includes(parseInt(data.to_unit_id)) 
                                                                        ? displayReceiveModal(data.id, data.to_unit_id, key) 
                                                                        : receiveStoreChallan(data.id, key)" 
                                                                    type="button" 
                                                                    class="btn btn-xs btn-outline-success" 
                                                                    :class="[2, 3].includes(parseInt(data.to_unit_id)) 
                                                                        ? 'btn-success text-white' 
                                                                        : 'btn-outline-success'"
                                                                    >Receive</button>
                                                                <button @click="rejectStoreChallan(data.id, key)" type="button" class="btn btn-xs btn-outline-danger">Reject</button>
                                                            </template> 
                                                            <template v-else-if="data.os_unit_id">
                                                                <button @click="receiveGSLChallan(data.id, key)" type="button" class="btn btn-xs btn-outline-success">Receive</button>
                                                            </template>
                                                            
                                                        </template>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        
                                        <pagination v-if="tableData.length > 0" v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getTransferList"/>
                                    </div>
                                </div>
                            </div>

                        </template>
                    </div>
                </div>
                
                <ViewModal v-if="viewModal" :data="viewData" :challan_id="viewChallanId" @hideModal="viewModal = false" />
                <ReceiveModal v-if="receiveModal" :receiving_id="receivingId" :receiving_unit_id="receivingUnit" :challan_key="challanKey" @hideModal="receiveModal = false"></ReceiveModal>
                <div id="right_modal_item" v-if="editModal" aria-labelledby="right_modal_item" class="modal right fade show"
                    aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
                    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <a class="view prev_btn-job" @click="editModal = false" data-toggle="tooltip" data-dismiss="modal"
                                    data-placement="top" title="" data-original-title="Back to List">
                                    <i class="las la-chevron-right"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                    Challan Details
                                </h5>
                                <v-spacer></v-spacer>
                                <template v-if="master_data && master_data.receive_status != 1">
                                <button :disabled="master_data ? (parseInt(totalReceivedQty) > 0 ? btnLoader : true) : false" type="button" class="btn btn-sm btn-primary" @click="save()" data-toggle="tooltip"
                                    data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px">
                                    <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Save
                                </button>
                                </template>
                            </div>
                            <div class="modal-body" style="padding-top: 10px">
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
                                <div class="px-4" v-else id="printArea">

                                    <table class="table table-bordered table-sm w-100" >
                                        <tr>
                                            <th>
                                                From Unit :
                                                {{ master_data.from_unit }}
                                            </th>
                                            <th>
                                                To Unit :
                                                {{ master_data.to_unit }}
                                            </th>

                                            <th>
                                                Challan No :
                                                {{ master_data.challan_no }}
                                            </th>
                                            <th>
                                                Challan Date :
                                            {{ master_data.challan_date }}
                                            </th>
                                        

                                        </tr>
                                        <tr>
                                            <th>
                                                Driver Name :
                                                {{ master_data.driver_name }}
                                            </th>
                                            <th>
                                                Transport Name :
                                                {{ master_data.transport_name }}
                                            </th>
                                            <th>
                                                Lock No :
                                                {{ master_data.lock_no }}
                                            </th>
                                            <th>
                                                Driver Contact No :
                                                {{ master_data.contact }}
                                            </th>

                                        </tr>
                                        <tr>
                                            <th>
                                                Vechicle No  :
                                                {{ master_data.vehicle_no }}
                                            </th>
                                        </tr>
                                    </table>
                                    <div class="col-md-12 table-responsive p-0" v-if="master_data.rolls.length" style="max-height: calc(80vh - 150px);">
                                        <table class="table table-sm table-bordered table-hover mt-2" style="display: table" >
                                            <thead>
                                                <tr class="sticky-head bg-primary text-center fabric-table">
                                                    <th>Sl</th>
                                                    <th class="bg-primary sticky-head text-center">Challan No.</th>
                                                    <th class="bg-primary sticky-head text-center">Roll No.</th>
                                                    <th class="bg-primary sticky-head text-center">Supplier Roll No.</th>
                                                    <th class="bg-primary sticky-head text-center">GSL Order</th>
                                                    <th class="bg-primary sticky-head text-center">GSL Style</th>
                                                    <th class="bg-primary sticky-head text-center">Order</th>
                                                    <th class="bg-primary sticky-head text-center">Style</th>
                                                    <th class="bg-primary sticky-head text-center">Color</th>
                                                    <th class="bg-primary sticky-head text-center">Article</th>
                                                    <th class="bg-primary sticky-head text-center">Pkg</th>
                                                    <th class="bg-primary sticky-head text-center" style="overflow: visible !important;">Sent Qty (Yds)</th>
                                                    <th class="bg-primary sticky-head text-center" style="overflow: visible !important;">Return Qty (Yds)</th>
                                                    <th  style="overflow: visible !important;">Receive Qty <button v-if="master_data.receive_status != 1 && unitPermission.includes(master_data.to_unit_id)" type="button" class="btn btn-sm btn-warning" @click="copyAllReceiveQty()"><i class="fa fa-clone"></i></button></th>
                                                    <th class="bg-primary sticky-head text-center">Shade</th>
                                                    <th class="bg-primary sticky-head text-center">Pattern</th>
                                                    
                                                </tr>
                                                <tr class="sticky-head2">
                                                    <td style="font-weight: 600 !important;text-align: right;" :colspan="11">Total</td>
                                                    <td style="font-weight: 600 !important;text-align: center;">{{ master_data.rolls.reduce((total,item) => parseInt(total)+parseInt(item.sent_qty||0),0) }}</td>
                                                    <td style="font-weight: 600 !important;text-align: center;">{{ master_data.rolls.reduce((total,item) => parseInt(total)+parseInt(item.transfer_qty||0),0) }}</td>
                                                    <td style="font-weight: 600 !important;text-align: center;">{{ totalReceivedQty }}</td>
                                                    <td colspan="2"></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(roll, index) in master_data.rolls" :key="index">
                                                    <td style="text-align: center;">{{ index + 1 }}</td>
                                                    <td class="text-center">{{ roll.challan_no }}</td>
                                                    <td class="text-center">{{ roll.roll_no+(roll.ref_roll_no ? `(New Roll: ${roll.ref_roll_no})` : '') }}</td>
                                                    <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                    <td class="text-center">{{ roll.os_order_code }}</td>
                                                    <td class="text-center">{{ roll.style }}</td>
                                                    <td class="text-center">{{ roll.order_code }}</td>
                                                    <td class="text-center">{{ roll.stl_no }}</td>
                                                    <td class="text-center">{{ roll.clr_name }}</td>
                                                    <td class="text-center">{{ roll.art_name }}</td>
                                                    <td class="text-center">{{ roll.package }}</td>
                                                    <td  class="text-center">{{ roll.sent_qty }}</td>
                                                    <td  class="text-center">{{ roll.transfer_qty }}</td>
                                                    <td class="text-center" :class="Number(roll.receive_qty) > 0 ? 'table-success' : 'table-danger'">
                                                        <template v-if="master_data.receive_status != 1 && unitPermission.includes(master_data.to_unit_id)">
                                                            <input type="text" v-model="roll.receive_qty" style="min-width:100px;" :ref="`roll_receive_qty_${index}`" @input="validateReceiveQty(roll)"
                                                        @keydown.enter.prevent="focusNext('roll_receive_qty',index)"
                                                        @keydown.up.prevent="focusPrev('roll_receive_qty', index)"
                                                        @keydown.down.prevent="focusNext('roll_receive_qty', index)"
                                                        :id="`roll_receive_qty_${index}`" class="form-control form-control-sm text-center bg-white" />
                                                        </template>
                                                        <template v-else>
                                                            {{ roll.receive_qty }}
                                                        </template>
                                                    
                                                    </td>
                                                    <td class="text-center">{{ roll.shade }}</td>
                                                    <td class="text-center">{{ roll.shrinkage_group }}</td>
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
        <!-- /.page-content -->
    </div>
</template>

<script>
    import ViewModal from "@/components/Production/NewChallan/View";
    import ReceiveModal from "@/components/Store-Inventory/Transfer-Inventory/Receive"
    import Pagination from 'vue-pagination-2';
    import Loader from '@/components/Loader';
    import { http } from '@/http';

    export default {
        name: "TransferInventoryList",
        components: { ViewModal, ReceiveModal, Pagination, Loader },
        // props: [ 'attributes' ],
        data() {
            return {
                attributes: [],
                pageLoader: false,
                viewChallanId: null,
                receiveModal: false,
                viewModal: false,
                editModal:false,
                btnLoader:false,
                viewId: null,
                createModal: false,
                createData: {},
                filterPoNOInput: "",
                search: "",
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                challan_types:[{key:'Export', value:0},{key:'General',value:1}],
                showPerPage: [10, 20, 30, 50, 100, "All"],
                dataUrl: window.location.origin + "/store_inventory/transfer-inventory-data",

                tableData: [],
                isReqActive: false,
                page: 1,
                loadingData: false,
                search: null,
                unitPermission: [],
                master_data: {},
                receivingId: null,
                receivingUnit: null,
                challanKey: null,
            };
        },

        mounted() {
            this.getTransferList();
            // this.getListData();
            
            this.$nextTick(() => {
                $(document).on("click.bs.dropdown", ".column-hide-show", function (e) {
                    e.stopPropagation();
                });
            });
        },
        computed: {
            totalReceivedQty(){
                if(this.master_data && this.master_data.rolls){
                    return this.master_data.rolls.reduce((total,item) => parseInt(total)+parseInt(item.receive_qty||0),0);
                }
                return 0;
            }
        },
        watch: {
           search(p, n) {
                if (this.search == '') {
                    this.search = null;
                }
                this.page = 1;
                this.refreshTable();
           }
        },

        methods: {
            displayReceiveModal(id, receivingUnit, sKey) {
                this.receivingId = id;
                this.receivingUnit = receivingUnit;
                this.challanKey = sKey;
                this.receiveModal = true;
            },
            copyAllReceiveQty()
            {
                if(this.master_data && this.master_data.rolls){
                    this.master_data.rolls.forEach(acc => {
                        acc.receive_qty = acc.transfer_qty;
                    });
                }
            },
            validateReceiveQty(roll)
            {
                if(Number(roll.receive_qty) > Number(roll.transfer_qty))
                {
                    roll.receive_qty = roll.transfer_qty;
                    $.notify("Receive quantity cannot be greater than return quantity.", "error");
                }
                else if(Number(roll.receive_qty) < 0)
                {
                    roll.receive_qty = 0;
                    $.notify("Receive quantity cannot be negative.", "error");
                }
            },
            async receiveGSLChallan(id,index)
            {
                this.editModal = true;
                this.loader = true;
                this.master_data = {};
                await axios
                .get("/store_inventory/gsl-fabric-return-challan-data/" + id)
                .then((response) => {
                    this.loader = false;
                    this.master_data = response.data;

                });
            },
            save() {
                if(this.btnLoader)
                {
                    return;
                }
                if(confirm("Are you sure to receive the rolls?"))
                {
                    this.btnLoader = true;
                    axios.post("/store_inventory/gsl-fabric-return-challan-data-update", this.master_data)
                    .then((response) => {
                        this.btnLoader = false;
                        $.notify(response.data.message, response.data.status);
                        if (response.data.status === "success") {
                            
                            this.editModal = false;
                            this.getTransferList();
                        }
                    }).catch((error) => {
                        this.btnLoader = false;
                        $.notify("Something went wrong!", "error");
                        console.log(error);
                    });
                }
                
            },
            async receiveStoreChallan(id, sKey) {
                if (confirm("Are you sure you want to receive the transfer challan?")) {
                    await http.patch(`/store_inventory/receive-store-challan/${id}`)
                        .then(res => {
                            if (res.status == 200) {
                                this.tableData[sKey].is_floating = "0";
                                this.tableData[sKey].is_received = "1";

                                $.notify(res.data.message, res.data.status);
                            }
                        })
                }
            },
            async rejectStoreChallan(id, sKey) {
                if (confirm("Are you sure you want to reject the transfer challan?")) {
                    await http.patch(`/store_inventory/reject-store-challan/${id}`)
                        .then(res => {
                            if (res.status == 200) {
                                this.tableData[sKey].is_floating = "0";
                                this.tableData[sKey].is_rejected = "1";

                                $.notify(res.data.message, res.data.status);
                            }
                        })
                }
            },
            excelDownload() {
                window.open(`/store_inventory/raw-material-transfer-list?action=excel&search=${this.search}`, '_blank');
            },
            async getTransferList() {
                this.loadingData = true;
                await axios.get(`/store_inventory/raw-material-transfer-list?page=${this.page}&search=${this.search}`)
                    .then(response => {
                        this.loadingData = false;
                        this.unitPermission = response.data.unit_permission;
                        this.tableData = response.data.data;
                        this.meta = response.data.meta;
                        this.link = response.data.link
                        this.page = this.meta.current_page;
                    })
            },
            async refreshTable() {
                this.page = 1;
                await this.getTransferList();
            }
        },
    };
</script>
<style scoped>
    .report-header {
        display: none;
    }
    .wd100 {
        width: 100px !important;
    }
    .form-control {
        height: 35px !important;
    }
    .form-group label {
        color: black !important;
    }

    .vs__search {
        height: 16px !important;
    }
    .modal-header {
        position: sticky;
        top: 0;
        background-color: inherit;
        z-index: 1055;
    }
    .modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 1rem 1rem;
        border-bottom: 1px solid #dee2e6;
        border-top-left-radius: calc(0.3rem - 1px);
        border-top-right-radius: calc(0.3rem - 1px);
    }
    .modal-footer {
        position: fixed;
        bottom: 0;
        right: 0;
        width: 100%;
        background-color: inherit;
        z-index: 1055;
        background: #fff;
        z-index: 99999;
    }
    .modal-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
        border-bottom-right-radius: calc(0.3rem - 1px);
        border-bottom-left-radius: calc(0.3rem - 1px);
    }
    #amendment_section td {
        vertical-align: middle !important;
    }
    #amendment_section th,
    #amendment_section td {
        font-size: 11px;
    }
    #amendment_section th,
    #charge_section td {
        vertical-align: baseline !important;
    }
    .cancel_section {
        border: 1px solid #eee;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .font12 {
        font-size: 12px !important;
    }
    .v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
    .v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
    .v-data-table > .v-data-table__wrapper > table > thead > tr > td {
        font-size: 12px !important;
    }
    .delete_title {
        width: 400px;
        margin: 0 auto;
        font-weight: bold;
    }
    .action-btn::after {
        display: none !important;
    }
    .card {
        z-index: 0;
        border: none;
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border-radius: 0.25rem;
    }
    .card-body {
        flex: 1 1 auto;
        min-height: 1px;
        padding-top: 20px !important;
        padding-bottom: 0px !important;
    }
    .bordered {
        border: 1px #ccc solid;
    }
    .floating-title {
        position: absolute;
        top: -13px;
        left: 15px;
        background: white;
        padding: 0px 5px 5px 5px;
        font-weight: 500;
    }
    .form-group {
        margin-bottom: 0px !important;
    }
    .float-span {
        position: absolute;
        top: 0px;
        right: 16px;
        background: white;
        width: 35px;
        height: 35px;
        border-radius: 0 6px 6px 0;
        padding: 9px 0;
        font-size: 10px;
        text-align: center;
        border: 1px solid #d7dbda;
    }
    .w-80px {
        width: 80px !important;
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
    .remove-icon {
        position: absolute;
        left: -5px;
        top: -5px;
        z-index: 99;
        font-size: 17px;
        color: red;
        background: white;
        border-radius: 50%;
    }

    /* This bridges the gap so you can mouse into the tooltip without it disappearing */
    .tooltip-wrapper {
        position: relative;
    }

    .tooltip-wrapper .toolTip {
        background: #ff6f00;
        bottom: 100%;
        color: #fff;
        display: block;
        left: -65px;
        margin-bottom: 5px;
        opacity: 0;
        padding: 5px;
        pointer-events: none;
        position: absolute;
        width: 250px;
        transform: translateY(10px);
        transition: all 0.25s ease-out;
        -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        border-radius: 5px;
        text-align: center;
        z-index: 999;
    }

    .tooltip-wrapper .toolTip:before {
        bottom: -20px;
        content: " ";
        display: block;
        height: 20px;
        left: 0;
        position: absolute;
        width: 100%;
    }

    /* CSS Triangles - see Trevor's post */
    .tooltip-wrapper .toolTip:after {
        border-left: solid transparent 10px;
        border-right: solid transparent 10px;
        border-top: solid #ff6f00 10px;
        bottom: -10px;
        content: " ";
        height: 0;
        left: 50%;
        margin-left: -13px;
        position: absolute;
        width: 0;
    }

    .tooltip-wrapper:hover .toolTip {
        opacity: 1;
        pointer-events: auto;
        -webkit-transform: translateY(0px);
        -moz-transform: translateY(0px);
        -ms-transform: translateY(0px);
        -o-transform: translateY(0px);
        transform: translateY(0px);
    }
    .custom-bg {
        background: #e9ecef;
    }
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .c-table td {
        white-space: nowrap;
    }
    .custom-input-div {
        border: 1px solid #d7dbda;
        height: 35px;
        border-radius: 5px;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        padding-left: 10px;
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
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .table-title {
        background-color: #089bab;
        color: #ffffff;
    }

    .per_page {
        border: 1px solid #089bab;
    }

    .has-search {
        margin-bottom: -5px !important;
    }

    .has-search .form-control-feedback {
        position: absolute;
        width: 25px;
        height: 25px;
        pointer-events: none;
        color: #aaa;
        background: white;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 5px;
        margin-left: 2px;
        border-radius: 50%;
    }

    .has-search .form-control-clear {
        position: relative;
        /*z-index: 2;*/
        display: block;
        width: 27.375rem;
        height: 0;
        text-align: center;
        pointer-events: none;
        color: #aaa;
    }

    .search-input {
        border-radius: 5px !important;
        padding-left: 30px !important;
    }

    #per-page-dropdown:hover {
        background-color: #089bab !important;
        color: #ffffff !important;
    }

    .scroll {
        height: 140px;
        width: 100%;
        overflow-y: auto;
    }

    .scroll:active::-webkit-scrollbar-thumb,
    .scroll:focus::-webkit-scrollbar-thumb,
    .scroll:hover::-webkit-scrollbar-thumb {
        visibility: visible;
    }

    .scroll::-webkit-scrollbar-thumb {
        background-color: darkgrey;
        visibility: hidden;
    }

    .scroll::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }

    .row-pagination {
        margin-top: 0px;
    }

    .dropdown-button-menu {
        left: -50px !important;
    }

    /*Scrollable and fixed column table*/
    .table-container {
        width: 100%;
        height: 550px;
        overflow: scroll;
    }

    table#app-table th,
    table#app-table td {
        white-space: nowrap;
    }

    table#app-table tr th:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 11;
        /* background: #089bab; */
    }

    table#app-table td:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 10;
        background: #fff;
    }

    table#app-table tr th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #089bab;
    }
    .custom-label-warning {
        background: orange !important;
        color: #fff !important;
    }
    .custom-label-success {
        background: #2fa360 !important;
        color: #fff !important;
    }
    .sticky-head2{
        position: sticky;
        top: 25px;
        z-index: 999;
        background-color: #fff;
    }

    table.c-table thead th {
        white-space: nowrap !important;
        vertical-align: middle !important;
    }

    table.c-table thead th span {
        position: absolute;
        right: 0;
    }

    th {
        white-space: nowrap !important;
    }
    td {
        white-space: nowrap !important;
    }
    span.pull-right.cursor-pointer {
        position: absolute;
        right: 0;
    }
    th.text-center.table-title {
        vertical-align: middle;
    }
    table th input {
        width: 100%;
    }
    div#challan_type_name div#vs1__combobox {
        padding: 0px !important;
    }
    .form-control-sm{
    height: 25px !important;
    border-radius: 4px;
}
.fabric-table th,
.fabric-table td{
    white-space: nowrap;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
}
</style>
