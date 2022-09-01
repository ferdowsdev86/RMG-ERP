<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <button
                                type="button"
                                class="btn btn-sm btn-primary hidden-print float-right"
                                @click="printFunction()"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Print Report"
                                style="font-size: 14px"
                            >
                                <i class="las la-print"></i>
                            </button>
                        </div>
                    </div>
                    <div class="row" id="printArea">
                        <div class="container px-4">
                            <div class="row mb-2">
                                <div class="col">
                                    <img
                                        class="unit-logo"
                                        style="height: 80px"
                                        :src="'../../..' + tableData.unit_logo"
                                        alt="Unit Logo"
                                    />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <table class="table table-bordered">
                                        <tr>
                                            <td style="width: 20%">
                                                Requisition No
                                            </td>
                                            <td>
                                                {{ tableData.requisition_no }}
                                            </td>
                                            <td  class="web-view"
                                                rowspan="3"
                                                style="
                                                    width: 50%;
                                                    text-align: end;
                                                "
                                            >
                                                <barcode
                                                    style="
                                                        height: 100px !important;
                                                    "
                                                    :value="
                                                        tableData.requisition_no
                                                    "
                                                    tag="svg"
                                                    :options="{
                                                        height: 30,
                                                        displayValue: false,
                                                    }"
                                                ></barcode>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Requisition Date</td>
                                            <td>
                                                {{ tableData.requisition_date }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Department</td>
                                            <td>
                                                {{ tableData.department_name }}
                                            </td>
                                        </tr>
                                    </table>
                                    <!-- /.col -->
                                </div>
                            </div>
							
								
                            <div class="row mobile-view" style="display:none ;">
                                <div class="col">
                                    <!-- <div class="table-responsive" > -->
                                    <table class="table table-bordered ">
                                        <thead class="table-head">
                                            <tr>
                                              
                                                <th
                                                    class="text-110 text-center"
                                                >
                                                    Item
                                                </th>
                                                <th
                                                    class="text-110 text-center"
                                                >
                                                    Machine
                                                </th>
                                                 <th
                                                    class="text-110 text-center"
                                                >
                                                    Machine&nbsp;No
                                                </th>
                                              
                                                <th
                                                    class="text-110 text-center"
                                                    style="width: 30px"
                                                >
                                                    Quantity
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody
                                            class="text-95 text-secondary-d3"
                                        >
                                            <tr></tr>
                                            <tr v-if="table_length < 1">
                                                <td colspan="7">
                                                    <h4 class="text-center">
                                                        No Data Found
                                                    </h4>
                                                </td>
                                            </tr>
                                            <tr
                                                v-for="(data, k) in items"
                                                :key="k"
                                                v-else
                                            >
                                               
                                                <td>
                                                    {{ data.item_name }}
                                                </td>
                                                <td>
                                                    {{ data.machine_name }}
                                                </td>
                                                <td>
                                                    {{ data.machine_no }}
                                                </td>
                                           
                                                <td>
                                                    {{ data.qty }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
							
							
                            <div class="row web-view">
                                <div class="col">
                                    <!-- <div class="table-responsive" > -->
                                    <table class="table table-bordered ">
                                        <thead class="table-head">
                                            <tr>
                                                <th
                                                    class="text-110 text-center"
                                                    style="width: 30px"
                                                >
                                                    SL&nbsp;No
                                                </th>
                                                <th
                                                    class="text-110 text-center"
                                                >
                                                    Item
                                                </th>
                                                <th
                                                    class="text-110 text-center"
                                                >
                                                    Machine
                                                </th>
                                                 <th
                                                    class="text-110 text-center"
                                                >
                                                    Machine&nbsp;No
                                                </th>
                                                <th
                                                    class="text-110 text-center"
                                                >
                                                    UOM
                                                </th>
                                                <th
                                                    class="text-110 text-center"
                                                    style="width: 30px"
                                                >
                                                    Quantity
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody
                                            class="text-95 text-secondary-d3"
                                        >
                                            <tr></tr>
                                            <tr v-if="table_length < 1">
                                                <td colspan="7">
                                                    <h4 class="text-center">
                                                        No Data Found
                                                    </h4>
                                                </td>
                                            </tr>
                                            <tr
                                                v-for="(data, k) in items"
                                                :key="k"
                                                v-else
                                            >
                                                <td>
                                                    {{
                                                        items.indexOf(data) + 1
                                                    }}
                                                </td>
                                                <td>
                                                    {{ data.item_name }}
                                                </td>
                                                <td>
                                                    {{ data.machine_name }}
                                                </td>
                                                <td>
                                                    {{ data.machine_no }}
                                                </td>
                                                <td>
                                                    {{ data.uom_name }}
                                                </td>
                                                <td>
                                                    {{ data.qty }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
							
							
                            <div class="row">
                                <div class="col">
                                    <div class="print-bottom-part">
                                        <div
                                            class="row mt-5 d-flex justify-content-between"
                                        >
                                            <div class="col-4 text-center">
                                                <div
                                                    class="border-bottom"
                                                    v-if="tableData.created_by"
                                                >
                                                    <template
                                                        v-if="
                                                            !tableData
                                                                .created_by
                                                                .designation_name
                                                        "
                                                    >
                                                        <br />
                                                    </template>
                                                    {{
                                                        tableData.created_by
                                                            .name
                                                    }}
                                                    <br />
                                                    <template
                                                        v-if="
                                                            tableData.created_by
                                                                .designation_name
                                                        "
                                                    >
                                                        {{
                                                            tableData.created_by
                                                                .designation_name
                                                        }}
                                                        <template
                                                            v-if="
                                                                tableData
                                                                    .created_by
                                                                    .department_name
                                                            "
                                                            >({{
                                                                tableData
                                                                    .created_by
                                                                    .department_name
                                                            }})</template
                                                        >
                                                    </template>
                                                </div>
                                                <div
                                                    class="border-bottom"
                                                    v-else
                                                >
                                                    <br />
                                                    <br />
                                                </div>
                                                <b>Requisition&nbsp;By</b>
                                            </div>
                                            <div
                                                v-if="
                                                    request_send_from ===
                                                        'approval' ||
                                                    request_send_from ===
                                                        'issue'
                                                "
                                                class="col-4 text-center"
                                            >
                                                <div
                                                    class="border-bottom"
                                                    v-if="tableData.approve_by"
                                                >
                                                    <template
                                                        v-if="
                                                            !tableData
                                                                .approve_by
                                                                .designation_name
                                                        "
                                                    >
                                                        <br />
                                                    </template>
                                                    {{
                                                        tableData.approve_by
                                                            .name
                                                    }}
                                                    <br />
                                                    <template
                                                        v-if="
                                                            tableData.approve_by
                                                                .designation_name
                                                        "
                                                    >
                                                        {{
                                                            tableData.approve_by
                                                                .designation_name
                                                        }}
                                                        <template
                                                            v-if="
                                                                tableData
                                                                    .approve_by
                                                                    .department_name
                                                            "
                                                            >({{
                                                                tableData
                                                                    .approve_by
                                                                    .department_name
                                                            }})</template
                                                        >
                                                    </template>
                                                </div>
                                                <div
                                                    class="border-bottom"
                                                    v-else
                                                >
                                                    <br />
                                                    <br />
                                                </div>

                                                <b>Approved&nbsp;By</b>
                                            </div>
                                            <div
                                                v-if="
                                                    request_send_from ===
                                                    'issue'
                                                "
                                                class="col-4 text-center"
                                            >
                                                <div
                                                    class="border-bottom"
                                                    v-if="tableData.issued_by"
                                                >
                                                    <template
                                                        v-if="
                                                            !tableData.issued_by
                                                                .designation_name
                                                        "
                                                    >
                                                        <br />
                                                    </template>
                                                    {{
                                                        tableData.issued_by.name
                                                    }}
                                                    <br />
                                                    <template
                                                        v-if="
                                                            tableData.issued_by
                                                                .designation_name
                                                        "
                                                    >
                                                        {{
                                                            tableData.issued_by
                                                                .designation_name
                                                        }}
                                                        <template
                                                            v-if="
                                                                tableData
                                                                    .issued_by
                                                                    .department_name
                                                            "
                                                            >({{
                                                                tableData
                                                                    .issued_by
                                                                    .department_name
                                                            }})</template
                                                        >
                                                    </template>
                                                </div>
                                                <div
                                                    class="border-bottom"
                                                    v-else
                                                >
                                                    <br />
                                                    <br />
                                                </div>

                                                <b>Issued&nbsp;By</b>
                                            </div>
                                        </div>
                                        <div
                                            style="border-top: 3px solid black"
                                            class="mt-5 print_footer_address"
                                        >
                                            <div class="row mt-1">
                                                <div
                                                    class="col-6"
                                                    style="
                                                        border-right: 3px solid
                                                            black;
                                                    "
                                                >
                                                    {{ tableData.unit_address }}
                                                    <br />
                                                    Phone:
                                                    {{
                                                        tableData.unit_telephone
                                                    }}
                                                </div>
                                                <div class="col-6">
                                                    Corporate Office: Plot:
                                                    1358, Road: 50 (Old), 9
                                                    (New)
                                                    <br />
                                                    Avenue: 11, DOHS, Mirpur-12,
                                                    Dhaka-1216
                                                    <br />
                                                    Website: www.mbm.group
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
							
                        </div>
                    </div>
                </div>
                <!-- panel body  -->
            </div>
            <!-- panel  -->
        </div>
    </div>
    <!-- /.page-content -->
</template>
<style>
.unit-logo {
    height: 60px;
}
.print_footer_address {
    display: none;
}
</style>
<script>
import SimplePrint from "simple-print";
export default {
    name: "StoreRequisitionShow",
    data() {
        return {
            fields: {
                total: 0,
            },
            table_length: "",
            tableData: "",
            items: [],
            request_send_from: "",
        };
    },
    props: ["dbdata"],

    mounted() {
        console.log(this.request_send_from);
        // console.log(this.dbdata);
    },
    created() {
        const queryString = window.location.search;
        const urlParams = new URLSearchParams(queryString);
        this.request_send_from = urlParams.get("send");

        this.tableData = this.dbdata;
        this.table_length = this.tableData.details.length;
        this.items = this.tableData.details;
        // calculate total
        let total = 0;
        $.each(this.items, function (index, val) {
            if (val.value !== "") {
                total += val.qty * val.price;
            }
        });

        this.fields.total = total;
    },
    computed: {},
    methods: {
        printFunction() {
            var base_url = window.location.origin;
            console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store/requisitionview.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
};
</script>
