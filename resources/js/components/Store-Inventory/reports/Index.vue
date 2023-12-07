<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <!-- Left Side Start:: Search Input Fileds -->
                    <div class="col-sm-8 report-top-section">
                        <div class="row"  v-if="fields.report_type !== 'accessories_status'">
                            <div class="col-sm-3">
                                <button class="btn btn-sm w-100p" :class="fields.unit.length > 0?'btn-outline-success':'btn-outline-primary'" @click="openNav('unit', 'click')" @mouseover="openNav('unit', 'mouseover')" @mouseleave="openNav('unit', 'mouseleave')">Unit</button>
                            </div>
                            <div class="col-sm-9 input-col">
                                <div id="unitShow" class="sidepanel">

                                    <div class="row">
                                        <div class="col p-0 pr-1" v-for="(unit, key) in attributes.unitList" v-if="showAttributes.unit.show">
                                          <div class="custom-control custom-checkbox custom-checkbox-color-check text-left">
                                            <input type="checkbox" class="custom-control-input bg-primary unit" :id="'unit-'+key" v-model="fields.unit" :value="key">
                                            <label class="custom-control-label" :for="'unit-'+key"> <p>{{ unit }}</p></label>
                                          </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- Left Side End:: Search Input Fields -->

                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                    <div class="col-sm-4">
                        <!-- Start :: Report Type Select Box -->
                        <div class="form-group has-float-label select-search-group capitalize has-required">
                            <v-select v-model="fields.report_type" :options="getType" label="key" :reduce="(report_type) => report_type.value" placeholder="Choose report type..." @input="reportChange" required></v-select>
                            <label for="to_designation">Report Type </label>
                        </div>
                        <!-- End :: Report Type Select Box -->

                        <!-- Start :: Available Columns Checkbox -->
                        <div class="report_format_section">
                            <hr />

                            <div  v-if="fields.report_type != 'order_status'" class="form-group has-float-label select-search-group capitalize has-required">
                                <v-select v-model="fields.challans"
                                    :options="challans"
                                    :filterable="false"
                                    @search="onSearchInvoice"
                                    @input="getClrs()"
                                    label="challan_no"
                                    :reduce="(challan) => challan.id"
                                    placeholder="Type To Search Challan No. ...">
                                    <template slot="no-options"
                                        >Type To Search Challan No.
                                        ...</template>
                                </v-select>
                                <label for="challan_no">Challan No.</label>
                            </div>

                            <div v-if="fields.report_type === 'four_point_inspection'" class="form-group has-float-label select-search-group capitalize has-required">
                                <v-select v-model="fields.clr_id"
                                    :options="clrs"
                                    :filterable="false"
                                    label="label"
                                    :reduce="(clr) => clr.value"
                                    id="clr_no"
                                    placeholder="Type To Search Color">
                                    <template slot="no-options"
                                        >Type to Search Color</template>
                                </v-select>
                                <label for="clr_no">Color no.</label>
                            </div>

                            <div v-if="fields.report_type === 'order_status'" class="form-group has-float-label select-search-group capitalize has-required">
                                <v-select v-model="fields.order_id"
                                    :options="order_list"
                                    :filterable="false"
                                    @search="onSearchOrder"
                                    label="order_code"
                                    :reduce="(order) => order.order_id"
                                    placeholder="Type To Search Order No. ...">
                                    <template slot="no-options"
                                        >Type To Search Order No.
                                        ...</template>
                                </v-select>
                                <label for="challan_no">Order No.</label>
                            </div>
                            <!-- <div v-if="fields.report_type === 'order_status'" class="form-group has-float-label select-search-group capitalize has-required">
                                <v-select v-model="fields.po_id"
                                    :options="po_list"
                                    :filterable="false"
                                    @search="onSearchPO"
                                    label="po_no"
                                    :reduce="(po) => po.po_id"
                                    placeholder="Type To Search PO No. ...">
                                    <template slot="no-options"
                                        >Type To Search PO No.
                                        ...</template>
                                </v-select>
                                <label for="challan_no">PO No.</label>
                            </div> -->

                            <div class="row mt-2" id="range-form" v-if="fields.report_type !== 'order_status' && fields.report_type !== 'accessories_status'">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.from_date"
                                            @change="setFromDate"
                                            class="report_date datepicker form-control"
                                            id="from_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="from_bill_date"
                                            >From Date</label
                                        >
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.to_date"
                                            @change="setToDate"
                                            class="report_date datepicker form-control"
                                            id="to_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="to_bill_date"
                                            >To Date</label
                                        >
                                    </div>
                                </div>
                            </div>
<!--
                            <div class="form-group has-float-label" v-if="fields.report_type == 'four_point_inspection'">
                                <textarea class="form-control" id="comment" style="min-height:100px;" v-model="fields.comment"></textarea>
                                <label for="challan_no">Comment</label>
                            </div> -->

                            <div class="column_section" v-if="columnSection && fields.report_type !== 'four_point_inspection'">
                                <hr class="mt-2" />
                                <v-expansion-panels>
                                    <v-expansion-panel>
                                        <v-expansion-panel-header
                                            >Available
                                            Column</v-expansion-panel-header
                                        >
                                        <v-expansion-panel-content>
                                            <div
                                                class="custom-control custom-checkbox custom-checkbox-color-check pl-2"
                                                v-for="column in availableColumn"
                                                :key="column.sl"
                                            >
                                                <input
                                                    type="checkbox"
                                                    v-model="fields.columns"
                                                    :value="column"
                                                    :id="'top-' + column.sl"
                                                    checked="checked"
                                                    class="custom-control-input bg-primary sta"
                                                />
                                                <label
                                                    :for="'top-' + column.sl"
                                                    class="custom-control-label capitalize"
                                                    v-html="columnName(column)"
                                                ></label>
                                            </div>
                                        </v-expansion-panel-content>
                                    </v-expansion-panel>
                                </v-expansion-panels>
                            </div>
                        </div>
                        <!-- End :: Available Columns Checkbox -->

                        <div class="form-group text-center pull-right mt-5">
                            <button
                                type="button"
                                class="btn btn-success"
                                @click="filter()"
                            >
                                <i class="fa fa-search"></i> Generate
                            </button>
                        </div>
                    </div>
                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                </div>
            </div>
        </div>

        <div class="report-section" id="report-section-container">
           
            <router-view
                :key="$route.path"
                :attributes="attributes"
                :fields="fields"
                :availcolumn="availableColumn"
                v-if="reportShow"
            >
            </router-view>
        </div>
    </div>
</template>
<script>

import VueRouter from "vue-router";
import Report from "./Report";
const router = new VueRouter({
    mode: "history",
    routes: [
        {
            path: "?:report_type",
            name: "filterStoreInventoryReport",
            component: Report,
            props: true,
        },
    ],
    linkActiveClass: "active",
});
const originalPush = VueRouter.prototype.push;
VueRouter.prototype.push = function push(location) {
    return originalPush.call(this, location).catch((err) => err);
};
export default {
    name: "StoreInventoryReport",
    data() {
        return {
            base_url: window.location.origin,
            errors: [],
            reportShow:false,
            columnSection: true,
            showAttributes:{
                unit:{'show':false},
            },
            challans: [],
            order_list: [],
            clrs: [],
            po_list: [],
            dialog:false,
            fields: {
                report_type: null,
                challans: null,
                unit: [],
                from_date: "",
                order_id: "",
                clr_id: "",
                po_id: "",
                to_date: "",
                // comment:"",
                columns: [

                ],
            },
            availableColumn: [

            ],
            reportWiseColumn: [],
            getType: [
                { key: "Fabric Inventory & Inspection Status", value: "fabric_inspection" },
                {
                    key: "Four Point Inspection",
                    value: "four_point_inspection",
                },
                {
                    key: "Order Status",
                    value: "order_status",
                },
                { key: "Accessories Status", value: "accessories_status" },

            ],
        };
    },
    props: ["attributes"],
    router,
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        filteredLcData: function () {
            let filteredLc = this.btb;
            if (this.filter_lc_no && this.filter_lc_no.lenght != 0) {
                filteredLc = filteredLc.filter((value) => {
                    return value.lc_number.search(this.filter_lc_no.trim()) != -1;
                });
            }

            return filteredLc;
        },
    },
    created() {
        // console.log()
    },
    mounted() {
        if (window.location.search.split('?')[1] != undefined) {
            if (window.location.search.split('?')[1].split("&")[0].split('=')[1] == 'four_point_inspection') {
                this.fields.report_type = 'four_point_inspection';
            }
        }
        if (
            this.attributes.input.report_type !== undefined &&
            this.attributes.input.report_type !== ""
        ) {
            this.reportChange();

        } else {
            this.fields.report_type = this.getType[0]["value"];
            this.reportChange();
        }

    },
    methods: {
        getClrs() {
            axios
                .get(`/store_inventory/reports/get-color-by-challan`, {
                    params: {
                        "gate_in_id": this.fields.challans,
                    }
                })
                .then((response) => {
                    this.clrs = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
        },
        //On Click, Mouse Over and Mouse Leave Show Hide Search Input Fields
        openNav(type, category) {
            let flag = 0;
            let set = 0;
            if (category === "click") {
                flag = 1;
            }
            if (this.showAttributes[type].flag === 1) {
                set = 1;
            }
            if (flag === 1 || set === 0) {
                if (flag === 1 && set === 0) {
                    this.showAttributes[type].show = true;
                } else {
                    if (category === "mouseover") {
                        this.showAttributes[type].show = true;
                    } else if (category === "mouseleave") {
                        this.showAttributes[type].show = false;
                    } else {
                        this.showAttributes[type].show = this.showAttributes[
                            type
                        ].show
                            ? false
                            : true;
                    }
                }

                if (category === "click") {
                    this.showAttributes[type].flag = this.showAttributes[type]
                        .show
                        ? 1
                        : 0;
                }
            }
        },
        //Available Columns Name Replace Special Characters with Space
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },

        filter() {
            let data = $.param(this.fields);
            let flag = true;
            let message = '';
          
            // if(this.fields.report_type == 'four_point_inspection')
            // {
                if(this.fields.report_type !== 'order_status' && !this.fields.challans){
                    flag = false;
                    message = "Challan No required!";
                }
            // }else{
            //     if(!this.fields.challans.length){
            //         flag = false;
            //         message = "Challan No required!";
            //     }
            // }

            if (this.fields.report_type == "four_point_inspection" && this.fields.clr_id == null || this.fields.clr_id == "") {
                flag = false;
                message = "Please select a color";
            }
           
            if (flag) {
              
                this.reportShow = true;
                this.$router.push({
                    name: "filterStoreInventoryReport",
                    params: { report_type: data },
                });
            
            }else{
                $.notify(message, "error");
            }
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange() {
            this.reportShow = false;
            this.columnSection = false;
            this.challans = [];
            this.fields.challans = null;
            this.fields.from_date = "";
            this.fields.to_date = "";
            this.availableColumn = this.fields.columns;
        },
        setFromDate() {
            if (this.fields.from_date) {
                this.fields.to_date = this.fields.from_date;
            }
        },
        setToDate() {
            if (this.fields.from_date && this.fields.to_date) {
                if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    $.notify(
                        "To bill date must be greater than or equal from bill date",
                        "error"
                    );
                }
            }
        },


        formatDate(input) {
            var datePart = input.match(/\d+/g),
                year = datePart[0], // get only two digits
                month = datePart[1],
                day = datePart[2];
            console.log(month + "/" + day + "/" + year);
            return month + "/" + day + "/" + year;
        },
        onSearchInvoice(search, loading) {
            loading(true);
            axios
                .get(
                    `/store_inventory/reports/invoices?search_text=${search}`
                )
                .then((response) => {
                    this.challans = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },
        onSearchPO(search, loading) {

            loading(true);
            axios
                .get(
                    `/store_inventory/reports/po-search?search_text=${search}`
                )
                .then((response) => {
                    this.po_list = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });

        },
        onSearchOrder(search, loading) {
            loading(true);
            axios
                .get(
                    `/store_inventory/reports/order-search?search_text=${search}`
                )
                .then((response) => {
                    this.order_list = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },
        onSearchInvoice(search, loading) {
            loading(true);
            axios
                .get(
                    `/store_inventory/reports/invoices?search_text=${search}`
                )
                .then((response) => {
                    this.challans = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },


    },
};
</script>
<style scoped>
.custom-control-label {
    min-width: 45px;
}
.sidepanel {
    width: auto;
    position: absolute;
    z-index: 1;
    height: auto;
    top: 20px;
    left: 0;
    display: inline-block;
}
.form-control {
    height: 28px;
}
.custom-control {
    padding-top: 4px;
}
.report-top-section {
    border-right: 1px solid #ccc;
}
.input-col {
    z-index: 0;
}
.z-index-1 {
    z-index: 1;
}
.z-index-2 {
    z-index: 2;
}
.z-index-3 {
    z-index: 3;
}
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}
.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}
.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 10px;
}
.form-group.required label::after {
    content: "*";
    color: red;
}
</style>
