<template>
<div>
    <div class="panel panel-info border-panel">
        <div class="panel-body">
            <div class="panel panel-info border-panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2 pr-0">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.unit_id" :options="attributes.unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit" @input="onChangeType();getFloors();getEmployees();"></v-select>
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-2 pr-0">
                            <div class="form-group has-float-label">
                                <v-select required v-model="fields.floor_id" :options="floors" label="hr_floor_name" @input="getFloorLines" :reduce="(floor) => floor.hr_floor_id" id="unit_floor" placeholder="Type to search unit floor ...">
                                    <template slot="no-options">
                                        Type to search unit floor ...
                                    </template>
                                </v-select>
                                <label for="unit_floor">Unit Floors
                                    <span class="text-danger">*</span>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-2 pr-0">
                            <div class="form-group has-float-label">
                                <v-select required v-model="fields.line_id" :options="lines" label="hr_line_name" :reduce="(line) => line.hr_line_id" id="unit_lines" placeholder="Type to search unit lines ...">
                                    <template slot="no-options">
                                        Type to search unit lines ...
                                    </template>
                                </v-select>
                                <label for="unit_lines">Unit lines
                                    <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-2 pr-0">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="fields.department_id" :options="departments" label="hr_department_name" :reduce="department=>department.hr_department_id" id="department_id" @search="onSearch" placeholder="Type to search department ...">
                                        <template slot="no-options">
                                        Type to search department ...
                                        </template>
                                    </v-select>
                                    <label for="department_id">Department</label>
                                </div>
                            </div>
                        <div class="col-md-2 pr-0">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="fields.employee_id" :options="employees" label="name" :reduce="(employee) => employee.id" id="employee_id" placeholder="Type to search employee ...">
                                    <template slot="no-options">
                                        Type to search employee ...
                                    </template>
                                </v-select>
                                <label for="employee_id">Employee ID<span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-2 pr-0">
                            <div class="form-group has-float-label">
                                <v-select disabled v-model="fields.type" :options="item_type" label="key" :reduce="(type) => type.value" placeholder="Choose Type..." id="item_type" @input="onChangeType"></v-select>
                                <label for="item_type">Type</label>
                            </div>
                        </div>
                        <div class="col-md-2 pr-0" v-if="fields.type === 1 || fields.type === 2">
                            <div class="form-group has-float-label">
                                <v-select disabled v-model="fields.buyer_id" :options="buyerList" label="b_name" :reduce="(buyer) => buyer.b_id" @input="dataChange(1)" placeholder="Choose buyer..." id="buyer"></v-select>
                                <label for="buyer">Buyer</label>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12 pr-0" v-if="fields.type === 1 || fields.type === 2">
                            <div class="form-group has-float-label">
                                <v-select disabled v-model="fields.style_no" :options="styleList" label="label" @input="onChangeStyle()" placeholder="Choose Style..."></v-select>
                                <label for="from_date">Style</label>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-12 pr-0" v-if="fields.type === 4">
                            <div class="form-group has-float-label">
                                <v-select disabled v-model="fields.category" :options="categoryList" label="label" @input="onChangeCategory" placeholder="Choose Category..."></v-select>
                                <label for="category">Category</label>
                            </div>
                        </div>
                        <!-- <div class="col-md-3 col-sm-12 pr-0" v-if="search_flag">
                            <div class="form-group has-float-label">
                                <input type="text" class="form-control" @click="chooseItem" readonly placeholder="Choose Item ... " id="choose_item" />
                                <label for="choose_item">Choose Item</label>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
            <!-- show po modal -->
            <div class="modal fade apps-modal" id="itemsModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height: auto; width: 60%; left: 10%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-times"></i>
                        </button>
                        <div class="content-area p-4">
                            <div class="search_box">
                                <div class="row">
                                    <div class="col">
                                        Total :
                                        <b> {{ selected_items.length }}</b>
                                    </div>
                                    <div class="col">
                                        <input type="text" autofocus class="form-control" ref="search_item" v-model="search_item" placeholder="search item..." @input="dataChange(2)" />
                                    </div>
                                    <div class="col"></div>
                                </div>
                            </div>
                            <hr />
                            <div class="item_section quick-bom-table">
                                <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList" style="width: 100%">
                                    <thead>
                                        <tr class="text-center active">
                                            <th width="250" class="vertical-align">
                                                Item Description
                                            </th>
                                            <th width="80" class="vertical-align">
                                                Stock Qty
                                            </th>
                                            <th style="width: 2% !important"></th>
                                        </tr>
                                    </thead>
                                    <template v-if="loading">
                                        <tr>
                                            <td colspan="3" class="text-center" style="font-size: 30px">
                                                <i class="fa fa-spinner fa-spin fa-fw text-center"></i>
                                            </td>
                                        </tr>
                                    </template>
                                    <tbody v-else class="xyz-body">
                                        <tr class="text-center" v-for="item in loadItems">
                                            <td>
                                                {{ item.item_description }}
                                            </td>
                                            <td>{{ item.stock_qty }}</td>
                                            <td>
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                    <input type="checkbox" class="custom-control-input" :id="'item-' + item.id" v-model="selected_items" :value="item" @change="itemOnChange(item, $event)"/>
                                                    <label class="custom-control-label control-labelbox" :for="'item-' +item.id"></label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="loadItems.length === 0">
                                            <td class="text-center" colspan="3">
                                                No item found!
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row" style="margin-top: 20px !important">
                                <div class="col-sm-8"></div>
                                <div class="col-sm-2"></div>
                                <div class="col-sm-2">
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success" @click="okModal()">
                                            <i class="fa fa-check"></i> OK
                                            &nbsp;
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel panel-info border-panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="item_section">
                                <table class="table table-bordered table-hover table-fixed table-head item-table-head" id="itemList">
                                    <thead>
                                        <tr class="text-center active">
                                            <!-- <th width="5%"></th> -->
                                            <th class="vertical-align">
                                                SL
                                            </th>

                                            <th class="vertical-align">
                                                Item Description
                                            </th>
                                            <th class="vertical-align">
                                                UOM
                                            </th>
                                            <th class="vertical-align">
                                                Available Qty
                                            </th>
                                            <th class="vertical-align">
                                                Issue Qty
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="xyz-body">
                                        <tr v-for="(
                                                    item, i
                                                ) in selected_items" :key="i" class="active">
                                            <!-- <td>
                                                <button class="btn btn-xs btn-outline-danger" @click="removeItemRow(i)">
                                                    <i class="ace-icon fa fa-trash"></i>
                                                </button>
                                            </td> -->
                                            <td style="width: 10px">
                                                {{ i + 1 }}
                                            </td>
                                            <td class="">
                                                {{ item.item_description }}
                                            </td>
                                            <td style="width: 60px">
                                                {{ item.uom }}
                                            </td>
                                            <td style="width: 150px" class="text-center">
                                                {{
                                                        parseFloat(
                                                            item.stock_qty
                                                        )
                                                    }}
                                            </td>
                                            <td style="width: 150px">
                                                <input type="number" class="form-control bg-white" readonly v-model="item.issue_qty" @input="
                                                            qtyCheck(i, item)
                                                        " />
                                                <input type="hidden" v-model="
                                                            item.unit_price
                                                        " />
                                            </td>
                                        </tr>
                                        <tr v-if="
                                                    selected_items.length === 0
                                                ">
                                            <td colspan="6" class="text-center">
                                                No Item Select!
                                            </td>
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
                        <div class="col-3">
                            <div class="form-group has-float-label mb-0">
                                <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                <label for="remarks">Remarks</label>
                            </div>
                        </div>
                        <div class="col-9">
                            <div class="row">
                                <div class="col pr-0">
                                    <div class="form-group has-float-label has-required" v-if="displayOrderField">
                                        <v-select v-model="fields.order" :options="orderOptions" label="label" :reduce="(order) => order" @search="onSearchOrder" placeholder="Choose Order..." id="order"></v-select>
                                        <label for="order">Order</label>
                                    </div>
                                </div>
                                <div class="col pr-0">
                                    <div class="form-group has-float-label" v-if="displayPOField">
                                        <v-select v-model="fields.po" :options="poOptions" label="label" :reduce="(po) => po" @search="onSearchPO" placeholder="Choose PO..." id="po"></v-select>
                                        <label for="po">PO</label>
                                    </div>
                                </div>
                                <div class="col pr-0">
                                    <div class="form-group has-float-label mb-0 has-required">
                                        <input type="number" class="form-control bg-white" v-model="fields.requisition_no" required />
                                        <label for="remarks">Requisition No</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label has-required mb-0">
                                        <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.issue_date" required />
                                        <label for="issueDate">
                                            Issue Date</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-0">
                                <div class="col pr0">
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success pull-right" @click="updateInvoice">
                                            <i class="fa fa-save"></i> Update
                                            <i v-if="loading" class="fa fa-spinner fa-spin fa-fw text-white"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slip modal -->
    <div class="modal fade apps-modal" id="slipModal" tabindex="-1" role="dialog" aria-labelledby="appsSlipModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="
                        height: auto;
                        width: 60%;
                        left: 10%;
                        background: #fff;
                        box-shadow: rgb(71 70 70) 0px 0px 5px 2px;
                        border-radius: 10px;
                        min-height: 100px;
                    ">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i class="fa fa-times"></i>
                </button>
                <div class="content-area pt-4 pl-4 pb-0">
                    <h4 class="font-weight-bold text-left">
                        Issue Details
                        <button type="button" class="btn btn-xs btn-primary" @click="printFunction" tabindex="0">
                            <i class="fa fa-print"></i> Print
                        </button>
                        <!-- print area -->
                    </h4>
                </div>
                <hr />
                <div class="modal-body-content" id="printId"></div>
            </div>
        </div>
    </div>
</div>
</template>

<script>
export default {
    name: "StDirectIssueEdit",
    data() {
        return {
            url: window.location.origin,
            search_flag: false,
            search_item: null,
            loadItems: [],
            selected_items: [],
            total_item: 0,
            fields: {
                id: null,
                type: null,
                style_no: "",
                requisition_no: "",
                buyer_id: "",
                floor_id: "",
                line_id: "",
                employee_id: "",
                department_id: "",
                order: {},
                po: {},
                remarks: "",
                unit_id: null,
                category: null,
                stock_data: {},
            },
            employees: [],
            departments: [],
            lines: [],
            floors: [],
            buyerList: [],
            styleList: [],
            itemList: [],
            uomList: [],
            item_type: [{
                    key: "Fabric",
                    value: 1,
                },
                {
                    key: "Accessories",
                    value: 2,
                },
                {
                    key: "General Store",
                    value: 3,
                },
                {
                    key: "Maintenance",
                    value: 4,
                },
            ],
            categoryList: ["niddle", "electric", "spare"],
            loading: false,
            displayOrderField: false,
            displayPOField: false,
            orderOptions: [],
            poOptions: [],
            allowedTypeForDisplayOrderField: [1, 2],
            allowedTypeForDisplayPOField: [1, 2],
        };
    },
    props: ["attributes"],
    created() {
        this.buyerList = this.attributes.buyer_list;
        this.uomList = this.attributes.uom_list;
        this.departments = this.attributes.departments;

        this.fields.stock_data = this.attributes.issue.stock_data;
        this.fields.id = parseInt(this.attributes.issue.id);
        this.fields.unit_id = parseInt(this.attributes.issue.unit_id);
        this.fields.issue_date = this.attributes.issue.issue_date;
        this.fields.requisition_no = this.attributes.issue.requisition_no;
        this.getFloors();
        this.fields.floor_id = parseInt(this.attributes.issue.floor_id);
        this.getFloorLines();
        this.fields.line_id = parseInt(this.attributes.issue.line_id);
        this.getEmployees();
        this.fields.employee_id = this.attributes.issue.employee_id;
        this.fields.department_id = this.attributes.issue.department_id;
        this.fields.type = parseInt(this.attributes.issue.type);
        this.onChangeType();
        if (this.fields.type === 1 || this.fields.type === 2) {
            this.fields.buyer_id = this.attributes.issue.buyer_id;
            this.dataChange(1);
            this.fields.style_no = this.attributes.issue.style_no;
            this.onChangeStyle();
        }
        if (this.fields.type === 4) {
            this.fields.category = this.attributes.issue.stock_data.category;
            this.onChangeCategory();
        }
        this.selected_items = this.attributes.issue.issue_details;
        this.fields.remarks = this.attributes.issue.remarks;
        if (this.displayOrderField) {
            this.orderOptions = this.attributes.orderLists;
            this.fields.order = this.attributes.orderLists[0];
        }
        if (this.displayPOField) {
            this.poOptions = this.attributes.poLists;
            this.fields.po = this.attributes.poLists[0];
            if (
                this.fields.order.order_id == undefined &&
                this.poOptions.length > 0
            ) {
                this.fields.order = Object.assign({}, {
                    label: this.poOptions[0].order_code,
                    value: this.poOptions[0].order_id,
                    order_id: this.poOptions[0].order_id,
                    order_code: this.poOptions[0].order_code,
                });
            }
        }
    },

    methods: {
        displayOrderFieldCond() {
            this.displayOrderField = false;
            this.orderOptions = [];

            if (
                (parseInt(this.fields.type) == 1 ||
                    parseInt(this.fields.type) == 2) &&
                parseInt(this.fields.buyer_id) > 0
            ) {
                this.displayOrderField = true;
            }
        },

        displayPOFieldCond() {
            this.displayPOField = false;
            this.poOptions = [];

            if (
                (parseInt(this.fields.type) == 1 ||
                    parseInt(this.fields.type) == 2) &&
                parseInt(this.fields.buyer_id) > 0
            ) {
                this.displayPOField = true;
            }
        },

        onSearchOrder(search, loading) {
            if (search.length) {
                this.orderOptions = [];
                loading(true);
                axios
                    .post(this.url + "/store_inventory/get-order-with-buyer", {
                        buyer_id: this.fields.buyer_id,
                        limit: 20,
                        search: search
                    })
                    .then(response => {
                        this.orderOptions = response.data;
                    })
                    .catch(error => {
                        console.log(error)
                    })
                    .finally(() => {
                        loading(false);
                    })
            }
        },

        onSearchPO(search, loading) {
            if (search.length) {
                this.poOptions = [];
                loading(true);
                axios
                    .post(
                        this.url + "/store_inventory/get-po-with-buyer-n-order", {
                            buyer_id: this.fields.buyer_id,
                            order_id: this.fields.order.value,
                            limit: 20,
                            search: search,
                        }
                    )
                    .then((response) => {
                        this.poOptions = response.data;
                        // console.log('i');
                        // console.log(this.fields.order.order_id);
                        // console.log('j');
                        // console.log(response.data.length)
                        if (
                            this.fields.order.order_id == undefined &&
                            response.data.length > 0
                        ) {
                            this.fields.order = Object.assign({}, {
                                label: response.data[0].order_code,
                                value: response.data[0].order_id,
                                order_id: response.data[0].order_id,
                                order_code: response.data[0].order_code,
                            });
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    })
                    .finally(() => {
                        loading(false);
                    });
            }
        },

        qtyCheck(i, item) {
            if (parseFloat(item.issue_qty) > parseFloat(item.stock_qty)) {
                $.notify(
                    "Issue quantity can not exists stock quantity!",
                    "error"
                );
                item.issue_qty = parseFloat(item.stock_qty);
            }
            if (parseFloat(item.issue_qty) < 0) {
                $.notify(
                    "Requisition quantity must be greater than 0!",
                    "error"
                );
                item.issue_qty = 0;
            }
        },
        removeItemRow(index) {
            this.selected_items.splice(index, 1);
            /*if (this.selected_items.length !== 1) {
                this.selected_items.splice(index, 1);
            }else{
                $.notify('First Item Can not be remove', 'error');
            }*/
        },
        onChangeType() {
            if (this.fields.type === 3) {
                this.search_flag = true;
            } else {
                this.search_flag = false;
            }
            this.fields.buyer_id = "";
            this.fields.style_no = "";
            this.selected_items = [];
            this.orderOptions = [];
            this.poOptions = [];
            this.displayOrderFieldCond();
            this.displayPOFieldCond();
        },
        dataChange(stage) {
            this.displayOrderFieldCond();
            this.displayPOFieldCond();

            let flag = 0;
            if (this.fields.unit_id === null) {
                flag = 1;
                $.notify("Unit field are required", "error");
            }
            if (stage === 2) {
                this.loading = true;
                /*if(this.search_item.length < 1){
                    flag = 1;
                }*/
                /*if(this.search_item.length === 0){
                    this.loadItems = [];
                    this.loading = false;
                }*/
            }
            if (flag === 0) {
                axios
                    .get(this.url + "/store_inventory/direct-issue-filter", {
                        params: {
                            unit_id: this.fields.unit_id,
                            buyer_id: this.fields.buyer_id,
                            style_no: this.fields.style_no,
                            type: this.fields.type,
                            category: this.fields.category,
                            search_item: this.search_item,
                            stage: stage,
                        },
                    })
                    .then((response) => {
                        this.loading = false;
                        let data = response.data;
                        // console.log(response.data);
                        if (stage == 1) {
                            this.styleList = [];
                            this.styleList = response.data;
                        } else if (stage == 2) {
                            this.loadItems = [];
                            this.loadItems = response.data;
                        }
                    })
                    .catch((error) => {
                        // $.notify("Something wrong, please try again!", "error");
                        // console.log(error);
                    });
            }
        },
        onChangeStyle() {
            this.search_flag = false;
            if (this.fields.style_no !== null) {
                this.search_flag = true;
            }
        },
        onChangeCategory() {
            this.search_flag = false;
            if (this.fields.category !== null) {
                this.search_flag = true;
            }
        },
        itemOnChange(item, event) {},
        okModal() {
            $("#itemsModal").modal("hide");
        },
        updateInvoice() {
            if (this.selected_items.length > 0) {
                let count = 0;
                Object.values(this.selected_items).forEach((item) => {
                    if (!item.issue_qty) {
                        count++;
                    }
                });
                if (count === 0) {
                    $(".app-loader").show();
                    this.fields.items = this.selected_items;
                    axios
                        .put(
                            this.url + "/store_inventory/direct-issue/" + this.fields.id,
                            this.fields
                        )
                        .then((response) => {
                            $(".app-loader").hide();
                            if (response.data.type === "success") {
                                window.location.href = response.data.url;
                            }
                            $.notify(response.data.message, response.data.type);
                        })
                        .catch((error) => {
                            $.notify(
                                "Something wrong, please try again!",
                                "error"
                            );
                        });
                } else {
                    $.notify(
                        "Please insert item requisition quantity!",
                        "error"
                    );
                }
            } else {
                $.notify("Please select item!", "error");
            }
        },
        chooseItem() {
            $("#itemsModal").modal("show");
            this.$refs.search_item.focus();
            this.dataChange(2);
        },
        previewSlip(issueId) {
            $("#slipModal").modal("show");
            console.log(issueId);
            $(".modal-body-content").html(
                '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>'
            );
            axios
                .get(this.url + "/store_inventory/direct-issue/" + issueId)
                .then((response) => {
                    $(".modal-body-content").html(response.data);
                })
                .catch((error) => {
                    //
                });
        },
        printFunction() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                    "/assets/css/print/store/direct-issue-report.css",
                ],
            });

            print.render(document.getElementById("printId"));
        },
        getEmployees() {
            let unit_id = this.fields.unit_id;
            this.employees = [];
            this.fields.employee_id = "";
            if (unit_id !== null) {
                axios
                    .get(
                        "/store_inventory/direct-issue-employees?unit_id=" +
                        unit_id
                    )
                    .then((response) => {
                        this.employees = response.data;
                    })
                    .catch((err) => {
                        console.error(err);
                    });
            }
        },
        getFloors() {
            let unit_id = this.fields.unit_id;
            this.floors = [];
            this.lines = [];
            this.fields.floor_id = "";
            this.fields.line_id = "";
            if (unit_id !== null) {
                axios
                    .get("/production-tracking/floors?unit_id=" + unit_id)
                    .then((response) => {
                        this.floors = response.data;
                    })
                    .catch((err) => {
                        console.error(err);
                    });
            }
        },
        getFloorLines() {
            let floor_id = this.fields.floor_id;
            this.lines = [];
            axios
                .get("/production-tracking/floor-lines?floor_id=" + floor_id)
                .then((response) => {
                    this.lines = response.data;
                })
                .catch((err) => {
                    console.error(err);
                });
        },
        currentDate() {
            const current = new Date();
            const month = ("0" + (current.getMonth() + 1)).slice(-2);
            const day = ("0" + (current.getDate() + 1)).slice(-2);
            const date = current.getFullYear() + "-" + month + "-" + day;
            return date;
        },
    },
    mounted() {
        if (typeof this.attributes.issue_id !== "undefined") {
            this.previewSlip(this.attributes.issue_id);
        }
    },
};
</script>

<style scoped>
.table.item-table-head th {
    background: #b3d7f5;
    border-color: #b1b1b1;
}
</style>
