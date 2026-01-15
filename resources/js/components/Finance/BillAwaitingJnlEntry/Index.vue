<template>
    <div>
        <div class="accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">

                        <!-- Unit (Multiple) -->
                        <div class="col-1 pb-0 pr-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select multiple v-model="fields.unit_ids" :options="attributes.unit"
                                    label="hr_unit_short_name" :reduce="u => u.hr_unit_id" placeholder="Select Units" />
                                <label>Units</label>
                            </div>
                        </div>

                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text"
                                    class="form-control"
                                    v-model="fields.invoice_no"
                                    placeholder="Invoice No" />
                                <label>Invoice No</label>
                            </div>
                        </div>

                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text"
                                    class="form-control"
                                    v-model="fields.supplier"
                                    placeholder="Supplier" />
                                <label>Supplier</label>
                            </div>
                        </div>

                        <!-- From Date -->
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label">
                                <input type="date" class="form-control" v-model="fields.from_date" />
                                <label>From Date</label>
                            </div>
                        </div>

                        <!-- To Date -->
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label">
                                <input type="date" class="form-control" v-model="fields.to_date" />
                                <label>To Date</label>
                            </div>
                        </div>

                        <!-- Search Button -->
                        <div class="col-1 pb-0">
                            <button class="btn btn-success" @click="searchDataHistory">
                                <i class="fa fa-search"></i> Search
                            </button>
                        </div>

                        <div class="pb-0 ml-1 align-items-end"
                            v-if="prodData.length > 0">
                            <button type="button" class="btn btn-md btn-primary pull-right" @click="exportExcel">
                                <i class="fa fa-file-excel-o"></i> Export Excel
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <div class="accordion-details">
                <div class="panel">

                    <!-- MAIN LOADER (full data fetch) -->
                    <div v-if="loading" class="animationLoading">
                        <div id="container-loader">
                            <div id="one"></div>
                            <div id="two"></div>
                            <div id="three"></div>
                        </div>
                        <div id="four"></div>
                        <div id="five"></div>
                        <div id="six"></div>
                        <div id="seven"></div>
                    </div>

                    <!-- Table -->
                    <div v-else class="panel-body pt-0">
                        <div v-if="prodData.length" class="text-center my-2">
                            <div class="cost_making">
                                <table class="table table-bordered table-sm">
                                        <thead class="bg-primary text-white text-center sticky-head">
                                            <tr>
                                                <th>Bill of Date</th>
                                                <th>Unit</th>
                                                <th>Bill Type</th>
                                                <th>Invoice No</th>
                                                <th>Code</th>
                                                <th>Supplier</th>
                                                <th>Transport Type</th>
                                                <th>Amount</th>
                                                <th>Created By</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr v-for="(row, index) in prodData" :key="index">
                                                <td>{{ row.bill_of_date ? row.bill_of_date : '-' }}</td>
                                                <td>{{ row.hr_unit_short_name ? row.hr_unit_short_name : '-' }}</td>
                                                <td>{{ row.bill_type ? row.bill_type : '-' }}</td>
                                                <td>{{ row.invoice_no ? row.invoice_no : '-' }}</td>
                                                <td>{{ row.code ? row.code : '-' }}</td>
                                                <td>{{ row.supplier_name ? row.supplier_name : '-' }}</td>
                                                <td>{{ row.tr_type ? row.tr_type : '-' }}</td>
                                                <td class="text-right">
                                                    {{ row.currency_symbol }} {{ Number(row.amount).toFixed(2) }}
                                                </td>
                                                <td>{{ row.created_by_name ? row.created_by_name : '-' }}</td>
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
</template>

<script>
import * as XLSX from "xlsx";
export default {
    name: "BillAwaitingJnlEntry",

    props: ["attributes"],

    data() {
        return {
            url: window.location.origin,
            loading: false,

            fields: {
                unit_ids: [],
                from_date: null,
                to_date: null,
                invoice_no: "",
                supplier: ""
            },

            prodData: [],
            showHeader: false,

            header: {
                invoice_no: "",
                supplier: "",
                units: "",
                from: "",
                to: ""
            }
        };
    },

    mounted() {
        const today = new Date();

        // First day of current month (local date)
        const firstDayOfMonth = new Date(
            today.getFullYear(),
            today.getMonth(),
            1
        );

        const formatDate = (date) => {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        };

        this.fields.from_date = formatDate(firstDayOfMonth); // 01-01-2026
        this.fields.to_date   = formatDate(today);
    },

    methods: {
        searchDataHistory() {
            // Validation
            if (
                this.fields.from_date &&
                this.fields.to_date &&
                this.fields.from_date > this.fields.to_date
            ) {
                $.notify("From Date cannot be greater than To Date", "error");
                return;
            }

            this.loading = true;
            this.prodData = [];
            this.showHeader = false;

            axios
                .post(
                    `${this.url}/accounting/bill-awaiting-jnl-entry-data`,
                    this.fields
                )
                .then(res => {
                    this.loading = false;
                    this.prodData = res.data.ledger || [];
                    })
                .catch(() => {
                    this.loading = false;
                    $.notify("Failed to load data", "error");
                });
        },

        exportExcel() {
            if (!this.prodData.length) {
                $.notify("No data to export", "error");
                return;
            }

            const excelData = this.prodData.map(row => ({
                "Bill of Date": row.bill_of_date || "-",
                "Unit": row.hr_unit_short_name || "-",
                "Bill Type": row.bill_type || "-",
                "Invoice No": row.invoice_no || "-",
                "Code": row.code || "-",
                "Supplier": row.supplier_name || "-",
                "Transport Type": row.tr_type || "-",
                "Amount": Number(row.amount || 0).toFixed(2),
                "Created By": row.created_by_name || "-"
            }));

            const worksheet = XLSX.utils.json_to_sheet(excelData);

            worksheet["!cols"] = [
                { wch: 15 },
                { wch: 12 },
                { wch: 15 },
                { wch: 18 },
                { wch: 12 },
                { wch: 20 },
                { wch: 18 },
                { wch: 15 },
                { wch: 18 }
            ];

            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Bill Awaiting JNL");

            const fileName =
                `Bill_Awaiting_JNL_Entry_${this.fields.from_date}_to_${this.fields.to_date}.xlsx`;

            XLSX.writeFile(workbook, fileName);
        }
    }
};
</script>

<style scoped>
.sticky-head {
    position: sticky;
    top: 0;
    z-index: 5;
}

.has-float-label label {
    font-size: 12px;
}

.bg-light {
    background-color: #f8f9fa !important;
}

.text-right {
    text-align: right !important;
}
</style>