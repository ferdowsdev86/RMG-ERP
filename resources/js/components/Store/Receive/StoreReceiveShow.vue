<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel">
                <div class="panel-body">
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
                    <!-- custom invoice -->
                    <div id="printExcell" class="page-content container">
                        <div class="container px-0">
                            <div class="row">
                                <div class="col-12 col-lg-12">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div>
                                                <span
                                                    class="text-150 align-middle"
                                                >
                                                    {{
                                                        tableData.supplier
                                                            .sup_name
                                                    }}</span
                                                >
                                            </div>

                                            <div class="my-1">
                                                <span class="align-middle"
                                                    ><i
                                                        class="fa fa-map-marker"
                                                        aria-hidden="true"
                                                    ></i>
                                                </span>
                                                <span class="align-middle">
                                                    {{
                                                        tableData.supplier
                                                            .sup_address
                                                    }}</span
                                                >
                                            </div>
                                            <div class="my-1">
                                                <span class="align-middle"
                                                    ><i
                                                        class="fa fa-light fa-globe"
                                                    ></i
                                                ></span>
                                                <span class="align-middle">
                                                    {{
                                                        tableData.supplier
                                                            .sup_type
                                                    }}</span
                                                >
                                            </div>
                                            <div class="my-1">
                                                <span class="align-middle"
                                                    ><i
                                                        class="fa fa-phone"
                                                        aria-hidden="true"
                                                    ></i
                                                ></span>
                                                <span class="align-middle">
                                                    {{
                                                        tableData.supplier.phone
                                                    }}</span
                                                >
                                            </div>
                                            <div class="my-1">
                                                <span class="align-middle"
                                                    ><i
                                                        class="fa fa-envelope-o"
                                                        aria-hidden="true"
                                                    ></i>
                                                </span>
                                                <span class="align-middle">
                                                    {{
                                                        tableData.supplier.email
                                                    }}</span
                                                >
                                            </div>
                                        </div>
                                        <!-- /.col -->

                                        <div
                                            class="col-sm-6 align-self-start d-sm-flex justify-content-end ml-n1"
                                        >
                                            <div>
                                                <div class="my-1">
                                                    <!-- <span class="text-150"
                                                        >Unit:
                                                        {{
                                                            tableData.unit_name
                                                        }}</span
                                                    > -->
                                                    <img
                                                        class="unit-logo"
                                                        :src="
                                                            '../..' +
                                                            tableData.unit_logo
                                                        "
                                                        alt="Unit Logo"
                                                    />
                                                </div>

                                                <div class="my-1">
                                                    Challan No:
                                                    {{ tableData.challan_no }}
                                                </div>
                                                <div class="my-1">
                                                    <span>GRN No:</span>
                                                    {{ tableData.grn_no }}
                                                </div>
                                                <div class="my-1">
                                                    <span>Invoice NO:</span>

                                                    {{ tableData.invoice_no }}
                                                </div>
                                                <div class="my-1">
                                                    <span>Invoice Date:</span>

                                                    {{ tableData.invoice_date }}
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.col -->
                                    </div>

                                    <div class="mt-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead
                                                    class="bg-none table-dark"
                                                >
                                                    <tr class="">
                                                        <th class="text-110">
                                                            SL No
                                                        </th>
                                                        <th class="text-110">
                                                            Description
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
                                                            <h4
                                                                class="text-center"
                                                            >
                                                                No Data Found
                                                            </h4>
                                                        </td>
                                                    </tr>
                                                    <tr
                                                        v-for="(
                                                            data, k
                                                        ) in items"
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
                                                            colspan="5"
                                                            class="border-none text-600 text-110"
                                                        ></td>
                                                        <td
                                                            class="text-150 text-600"
                                                        >
                                                            TOTAL
                                                        </td>
                                                        <td
                                                            class="text-150 text-600 text-right"
                                                        >
                                                            {{
                                                                this.fields
                                                                    .total
                                                            }}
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
                                    </div>
                                    <div class="print-bottom-part">
                                        <div class="row mt-5 mr-3 float-right">
                                            <div class="my-1 text-center">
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
                                                <b>Received By</b>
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
        console.log(this.dbdata);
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
            let printWindow = window.open("", "PRINT", "height=600,width=800");
            printWindow.document.write("<html><head>");
            printWindow.document.write(
                '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"/>'
            );
            printWindow.document.write("</head><body >");
            // printWindow.document.write("<h1>" + document.title + "</h1>");
            printWindow.document.write(
                "<style>.bg-white {background-color: white !important;}.text-secondary-d1{color: #728299 !important;}.page-header {margin: 0 0 1rem;padding-bottom: 1rem; padding-top: 0.5rem; border-bottom: 1px dotted #e2e2e2; display: -ms-flexbox; display: flex; -ms-flex-pack: justify; justify-content: space-between; -ms-flex-align: center; align-items: center; } .page-title { padding: 0; margin: 0; font-size: 1.75rem; font-weight: 300; } .brc-default-l1 { border-color: #dce9f0 !important; } .ml-n1, .mx-n1 { margin-left: -0.75rem !important; } .mr-n1, .mx-n1 {  margin-right: -0.25rem !important; } .mb-4, .my-4 {     margin-bottom: 1.5rem !important; } .text-grey-m2 { color: #888a8d !important; } .text-success-m2 { color: #86bd68 !important; } .font-bolder, .text-600 { font-weight: 600 !important; } .text-110 {    font-size: 110% !important;}.text-blue {    color: #478fcc!important;}.pb-25,.py-25 {    padding-bottom: 0.75rem !important;}.pt-25,.py-25 {    padding-top: 0.75rem !important;}.bgc-default-tp1 {    /* background-color: rgba(121, 169, 197, 0.92) !important; */    background-color: #15aebf !important;}.bgc-default-l4,.bgc-h-default-l4:hover {    /* background-color: #f3f8fa !important; */    background-color: #edfbfd !important;}.page-header .page-tools {    -ms-flex-item-align: end;    align-self: flex-end;}.btn-light {    color: #757984;    background-color: #f5f6f9;    border-color: #dddfe4;}.w-2 {    width: 1rem;}.text-120 {    font-size: 120% !important;}.text-primary-m1 {    color: #4087d4 !important;}.text-danger-m1 {    color: #dd4949 !important;}.text-blue-m2 {    color: #68a3d5 !important;}.text-150 {    font-size: 150% !important;}.text-60 {    font-size: 60% !important;}.text-grey-m1 {    color: #7b7d81 !important;}.align-bottom {    vertical-align: bottom !important;}.border-none {    border: none !important;}.unit-logo {    height: 60px;} .print-bottom-part{position: fixed; bottom: 0;}.print-bottom-part {    position: fixed;    bottom: 0;    right: 0;}</style>"
            );
            printWindow.document.write(
                document.getElementById("printExcell").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();

            printWindow.close();
            return true;
        },
    },
};
</script>

<style>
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
