<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col">
                            <button type="button" onclick="printDiv('printBarcode')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Barcode" class="btn btn-sm btn-success hidden-print float-right" id="barcode-print"><i class="las la-print"></i></button>
                            &nbsp;
                            <button
                                type="button"
                                class="btn btn-sm btn-primary hidden-print float-right"
                                @click="printFunction()"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Print Report"
                                style="font-size: 14px; margin-right:5px;">
                                <i class="las la-print"></i>
                            </button>

                        </div>
                    </div>
                    <!-- custom invoice -->
                    <div id="printArea" class="row">
                        <div class="container px-4">
                            <div class="row">
                                <div class="col">
                                    <img
                                        class="unit-logo"
                                        style="height: 80px"
                                        :src="'../..' + tableData.unit_logo"
                                        alt="Unit Logo"
                                    />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <table
                                        class="table table-bordered table-head"
                                    >
                                        <tr>
                                            <td
                                                class="font-weight-bold"
                                                style="width: 20%"
                                            >
                                                <p v-if="tableData.type === 1">Supplier</p>
                                                <p v-else>Loan Company</p>
                                            </td>
                                            <td style="width: 30%">
                                                {{
                                                    tableData.supplier.sup_name
                                                }}
                                            </td>
                                            <td
                                                class="font-weight-bold"
                                                style="width: 20%"
                                            >
                                                Challan No
                                            </td>
                                            <td>
                                                {{ tableData.challan_no }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">
                                                Address
                                            </td>
                                            <td>
                                                {{
                                                    tableData.supplier
                                                        .sup_address
                                                }}
                                            </td>
                                            <td class="font-weight-bold">
                                                GRN No
                                            </td>
                                            <td>
                                                {{ tableData.grn_no }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">
                                                Location
                                            </td>
                                            <td>
                                                {{
                                                    tableData.supplier.sup_type
                                                }}
                                            </td>
                                            <td class="font-weight-bold">
                                                Invoice NO
                                            </td>
                                            <td>
                                                {{ tableData.invoice_no }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">
                                                Phone
                                            </td>
                                            <td>
                                                {{ tableData.supplier.phone }}
                                            </td>
                                            <td class="font-weight-bold">
                                                Invoice Date
                                            </td>
                                            <td>
                                                {{ tableData.invoice_date }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">
                                                Mail
                                            </td>
                                            <td>
                                                {{ tableData.supplier.email }}
                                            </td>
                                            <td class="font-weight-bold"></td>
                                            <td></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col mt-1">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-head">
                                                <tr class="">
                                                    <th class="text-110">
                                                        SL No
                                                    </th>
                                                    <th class="text-110">
                                                        Description
                                                    </th>
                                                    <th class="text-110">
                                                        Barcode
                                                    </th>
                                                    <th class="text-110">
                                                        Expire Date
                                                    </th>
                                                    <th class="text-110">
                                                        Rack No
                                                    </th>
                                                    <th class="text-110">
                                                        UOM
                                                    </th>
                                                    <th class="text-110">
                                                        Qty
                                                    </th>
                                                    <th class="text-110">
                                                        Unit Price
                                                    </th>
                                                    <th
                                                        class="text-110"
                                                        width="140"
                                                    >
                                                        Amount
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
                                                            items.indexOf(
                                                                data
                                                            ) + 1
                                                        }}
                                                    </td>
                                                    <td>
                                                        {{ data.item_name }}
                                                    </td>
                                                    <td class="text-center">
                                                        <barcode
                                                            style="
                                                                height: 100px !important;
                                                            "
                                                            :value="
                                                                data.item_code
                                                            "
                                                            tag="svg"
                                                            :options="{
                                                                height: 20,
                                                                width: 1,
                                                                displayValue: false,
                                                            }"
                                                        ></barcode>
                                                    </td>
                                                    <td>
                                                        {{ data.expire_date }}
                                                    </td>
                                                    <td>
                                                        {{ data.rack_name }}
                                                    </td>
                                                    <td>
                                                        {{ data.uom_name }}
                                                    </td>
                                                    <td>{{ data.qty }}</td>
                                                    <td>
                                                        {{ data.price }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{
                                                            data.qty *
                                                            data.price
                                                        }}
                                                    </td>
                                                </tr>
                                                <tr class="">
                                                    <td
                                                        colspan="7"
                                                        class="text-600 text-110"
                                                    ></td>
                                                    <td
                                                        class="text-150 text-600"
                                                    >
                                                        TOTAL
                                                    </td>
                                                    <td
                                                        class="text-150 text-600 text-right"
                                                    >
                                                        {{ this.fields.total }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="row mt-2">
                                        <div
                                            class="col-12 col-sm-7 text-grey-d2 text-95 mt-2 mt-lg-0"
                                        >
                                            {{ tableData.total_in_word }}
                                        </div>
                                    </div>

                                    <div class="print-bottom-part">
                                        <div class="row mt-5 mr-3">
                                            <div class="col-4"></div>
                                            <div class="col-4"></div>
                                            <div class="col-4 text-center">
                                                {{ tableData.received_by.name }}
                                                <br />
                                                {{
                                                    tableData.received_by
                                                        .designation_name
                                                }}
                                                <span
                                                    v-if="
                                                        tableData.received_by
                                                            .department_name
                                                    "
                                                >
                                                    ({{
                                                        tableData.received_by
                                                            .department_name
                                                    }})
                                                </span>

                                                <hr />
                                                <b>Received&nbsp;By</b>
                                            </div>
                                        </div>
                                        <div
                                            style="border-top: 3px solid black"
                                            class="row mt-2 print_footer_address"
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

                    <!-- custom invoice -->
                    <!-- end row -->

                    <div
                        v-if="fields.isHidden"
                        id="printBarcode"
                        class="row"
                        style="display: none"
                    >
                        <div class="col-md-12">
                            <!-- Basic Information -->
                            <div class="panel panel-default printArea">
                                <div class="panel-collapse" style="">
                                    <div class="table-responsive">
                                        <div
                                            style="
                                                border-radius: 5px;
                                                width: 100%;
                                            "
                                        >
                                            <table
                                                class="custom-font-table table table-bordered"
                                            >
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <barcode
                                                                v-for="(
                                                                    data, k
                                                                ) in items"
                                                                :key="k"
                                                                :value="
                                                                    data.item_code
                                                                "
                                                                tag="svg"
                                                            ></barcode>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- /.col -->
                                    </div>
                                </div>
                            </div>

                            <!-- Advance Information -->
                        </div>
                        <!-- END col md 12 -->
                    </div>
                    <!-- end row -->
                </div>
                <!-- panel body  -->
            </div>
            <!-- panel  -->
        </div>
    </div>
    <!-- /.page-content -->
</template>

<script>
import SimplePrint from "simple-print";

export default {
    name: "StoreReceiveShow",
    data() {
        return {
            fields: {
                total: 0,
                isHidden: true,
            },
            table_length: "",
            tableData: "",
        };
    },
    props: ["dbdata"],
    mounted() {
        // setTimeout(() => $("#barcode-print").click(), 500);
        
    },
    created() {
        this.tableData = this.dbdata;
        this.table_length = this.tableData.details.length;
        this.items = this.tableData.details;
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
        printBarcode() {
            let prtContent = document.getElementById("printBarcode");
        },
        printFunction() {
            var base_url = window.location.origin;
            console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store/receiveview.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
};
</script>

<style scoped>
.bg-white {
    background-color: white !important;
}
.text-secondary-d1 {
    color: #728299 !important;
}
.page-header {
    margin: 0 0 1rem;
    padding-bottom: 1rem;
    padding-top: 0.5rem;
    border-bottom: 1px dotted #e2e2e2;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-pack: justify;
    justify-content: space-between;
    -ms-flex-align: center;
    align-items: center;
}
.page-title {
    padding: 0;
    margin: 0;
    font-size: 1.75rem;
    font-weight: 300;
}
.brc-default-l1 {
    border-color: #dce9f0 !important;
}

.ml-n1,
.mx-n1 {
    margin-left: -0.75rem !important;
}
.mr-n1,
.mx-n1 {
    margin-right: -0.25rem !important;
}
.mb-4,
.my-4 {
    margin-bottom: 1.5rem !important;
}

.text-grey-m2 {
    color: #888a8d !important;
}

.text-success-m2 {
    color: #86bd68 !important;
}

.font-bolder,
.text-600 {
    font-weight: 600 !important;
}

.text-110 {
    font-size: 110% !important;
}
.text-blue {
    color: #478fcc !important;
}
.pb-25,
.py-25 {
    padding-bottom: 0.75rem !important;
}

.pt-25,
.py-25 {
    padding-top: 0.75rem !important;
}
.bgc-default-tp1 {
    /* background-color: rgba(121, 169, 197, 0.92) !important; */
    background-color: #15aebf !important;
}
.bgc-default-l4,
.bgc-h-default-l4:hover {
    /* background-color: #f3f8fa !important; */
    background-color: #edfbfd !important;
}
.page-header .page-tools {
    -ms-flex-item-align: end;
    align-self: flex-end;
}

.btn-light {
    color: #757984;
    background-color: #f5f6f9;
    border-color: #dddfe4;
}
.w-2 {
    width: 1rem;
}

.text-120 {
    font-size: 120% !important;
}
.text-primary-m1 {
    color: #4087d4 !important;
}

.text-danger-m1 {
    color: #dd4949 !important;
}
.text-blue-m2 {
    color: #68a3d5 !important;
}
.text-150 {
    font-size: 150% !important;
}
.text-60 {
    font-size: 60% !important;
}
.text-grey-m1 {
    color: #7b7d81 !important;
}
.align-bottom {
    vertical-align: bottom !important;
}
.border-none {
    border: none !important;
}
.unit-logo {
    height: 60px;
}
</style>