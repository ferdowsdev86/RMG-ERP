<template>
    <div>
        <!-- Breadcrumb -->
        <div class="breadcrumbs ace-save-state top-nav-btn top-nav-adjust" id="breadcrumbs"></div>

        <!-- Page Loader -->
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading">
                        <div id="container-loader">
                            <div id="one"></div><div id="two"></div><div id="three"></div>
                        </div>
                        <div id="four"></div><div id="five"></div><div id="six"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Section -->
        <div v-else>
            <!-- Filter Section -->
            <div class="panel">
                <div class="panel-body pb-0">
                    <div class="filter-option row">
                        <!-- Unit -->
                        <div class="col-sm-3 pb-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select
                                    v-model="fields.unit_id"
                                    label="shortcode"
                                    :reduce="unit => unit.id"
                                    :options="attributes.unit_select_list"
                                    :filterable="true"
                                    id="unit"
                                    placeholder="Type to search unit..."
                                    @input="onChangeOperation"
                                />
                                <label for="unit">Unit</label>
                            </div>
                        </div>
                        <!-- GSL order -->
                        <div class="col-sm-3 pb-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select
                                    v-model="fields.id"
                                    label="os_order_code"
                                    :reduce="os_orders => os_orders.id"
                                    :options="attributes.os_orders"
                                    :filterable="true"
                                    id="os_orders"
                                    placeholder="Type to search order..."
                                    @input="onChangeOperation"
                                />
                                <label for="order">GSL Order</label>
                            </div>
                        </div>
                        <!-- color -->
                        <div class="col-sm-3 pb-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select
                                    v-model="fields.clr_id"
                                    label="clr_name"
                                    :reduce="clr => clr.clr_id"
                                    :options="attributes.clr"
                                    :filterable="true"
                                    id="clr"
                                    placeholder="Type to search color..."
                                    @input="onChangeOperation"
                                />
                                <label for="clr">Color</label>
                            </div>
                        </div>
                        <!-- style -->
                        <div class="col-sm-3 pb-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select
                                    v-model="fields.style"
                                    label="style"
                                    :reduce="os_styles => os_styles.style"
                                    :options="attributes.os_styles"
                                    :filterable="true"
                                    id="os_styles"
                                    placeholder="Type to search style..."
                                    @input="onChangeOperation"
                                />
                                <label for="os_styles">Style</label>
                            </div>
                        </div>
                        <!-- gsl color -->
                        <div class="col-sm-3 pb-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select
                                    v-model="fields.gsl_clr_name"
                                    label="gsl_clr_name"
                                    :reduce="gsl_clr => gsl_clr.gsl_clr_name"
                                    :options="attributes.gsl_clr"
                                    :filterable="true"
                                    id="gsl_clr"
                                    placeholder="Type to search gsl color..."
                                    @input="onChangeOperation"
                                />
                                <label for="gsl_clr">GSL Clr Name</label>
                            </div>
                        </div>

                        <!-- From Date -->
                        <div class="col-sm-2 pb-0 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.from_date" class="form-control" required />
                                <label>From Date</label>
                            </div>
                        </div>

                        <!-- To Date -->
                        <div class="col-sm-2 pb-0 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.to_date" class="form-control" required />
                                <label>To Date</label>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="col-sm-4 pb-0 pl-0 text-right">
                            <button type="button" class="btn btn-success mr-2" @click="loadOrderColorReport">
                                <i class="fa fa-search"></i> Search
                            </button>
                            <button
                                type="button"
                                class="btn btn-primary"
                                @click="exportToExcel"
                                :disabled="result_data.data.length === 0"
                            >
                                <i class="fa fa-file-excel-o"></i> Export Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Report Table -->
            <div v-if="resultLoader" class="panel panel-info">
                <div class="panel-body p-1" style="min-height:250px;">
                    <!-- Loader -->
                    <div v-if="loader" class="text-center py-5">
                        <div class="animationLoading">
                            <div id="container-loader">
                                <div id="one"></div><div id="two"></div><div id="three"></div>
                            </div>
                            <div id="four"></div><div id="five"></div><div id="six"></div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div v-else class="row mx-1" style="overflow-x:auto;">
                        <div class="col-md-12 px-0">
                            <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-sm custom-table">
                                    <thead>
                                        <tr class="bg-primary sticky-top text-center">
                                            <th>SL</th>
                                            <!-- <th>Delivery Date</th> -->
                                            <th>Unit</th>
                                            <th>GSL Order No</th>
                                            <th>MBM Order No</th>
                                            <!-- <th>Order Qty</th> -->
                                            <th>Style</th>
                                            <th>Original Style</th>
                                            <th>Original Clr Name</th>
                                            <th>GSL Clr Name</th>
                                            <th>Clr Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in result_data.data" :key="index">
                                            <td class="bg-custom">{{ index + 1 }}</td>
                                            <!-- <td class="bg-custom">{{ item.odd }}</td> -->
                                            <td class="bg-custom">{{ item.shortcode }}</td>
                                            <td class="bg-custom">{{ item.os_order_code }}</td>
                                            <td class="bg-custom">{{ item.mr_order_code }}</td>
                                            <!-- <td class="bg-custom">{{ item.order_qty }}</td> -->
                                            <td class="bg-custom">{{ item.style }}</td>
                                            <td class="bg-custom">{{ item.mr_style }}</td>
                                            <td class="bg-custom">{{ item.clr_name }}</td>
                                            <td class="bg-custom">{{ item.clr_id ?? '-' }}</td>
                                            <td class="bg-custom">{{ item.clr_qty }}</td>
                                        </tr>
                                        <tr v-if="result_data.data.length === 0">
                                            <td colspan="11" class="text-center">
                                                <h5>No records found</h5>
                                            </td>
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
import moment from "moment";
import axios from "axios";
import * as XLSX from "xlsx";

export default {
    name: "OsProductionReport",
    data() {
        return {
            base_url: window.location.origin,
            attributes: {
                unit_select_list: [],
                os_orders: [],
                clr: [],
                os_styles: [],
                gsl_clr: []
            },
            pageLoader: false,
            resultLoader: false,
            loader: false,
            result_data: { data: [] },
            fields: {
                unit_id: null,
                from_date: null,
                to_date: null
            }
        };
    },
    created() {
        const now = moment().format("YYYY-MM-DD");
        this.fields.from_date = now;
        this.fields.to_date = now;
        this.loadAttributes();
    },
    methods: {
        // Load dropdown data
        loadAttributes() {
            this.pageLoader = true;
            axios
                .get(`/os-production-entry-attributes`)
                .then((response) => {
                    if (response.data.type === "success") {
                        this.attributes = response.data.values;
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => console.error(error))
                .finally(() => {
                    this.pageLoader = false;
                });
        },

        // Load report
        loadOrderColorReport() {
            if (!this.fields.from_date || !this.fields.to_date) {
                $.notify("Please select required fields", "error");
                return;
            }

            this.result_data = { data: [] };
            this.loader = true;
            this.resultLoader = true;

            axios
                .get(`${this.base_url}/os-orders-color-report`, {
                    params: {
                        unit_id: this.fields.unit_id,
                        from_date: this.fields.from_date,
                        to_date: this.fields.to_date,
                        os_orders: this.fields.id,
                        clr: this.fields.clr_id,
                        style: this.fields.style,
                        gsl_clr: this.fields.gsl_clr_name
                    }
                })
                .then((response) => {
                    if (response.data.type === "success") {
                        this.result_data = response.data.values;
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    if (error.response && (error.response.status === 419 || error.response.status === 401)) {
                        $.notify("Your session has expired. Redirecting to login...", "error");
                        setTimeout(() => {
                            window.location.replace(`${window.location.origin}/login`);
                        }, 3000);
                    } else {
                        $.notify("An error occurred while fetching data.", "error");
                    }
                })
                .finally(() => {
                    this.loader = false;
                });
        },

        // Export Excel
        exportToExcel() {
            if (this.result_data.data.length === 0) {
                $.notify("No data to export", "error");
                return;
            }

            const worksheet = XLSX.utils.json_to_sheet(
                this.result_data.data.map((item, index) => ({
                    "SL": index + 1,
                    // "Delivery Date": item.odd,
                    "Unit": item.shortcode,
                    "GSL Order No": item.os_order_code,
                    "MBM Order No": item.mr_order_code,
                    // "Order Qty": item.order_qty,
                    "Style": item.style,
                    "Original Style": item.mr_style,
                    "Original Clr Name": item.clr_name,
                    "GSL Clr Name": item.clr_id || "-",
                    "Clr Qty": item.clr_qty
                }))
            );

            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Order Color Report");

            const filename = `Order_Color_Report_${moment().format("YYYYMMDD_HHmmss")}.xlsx`;
            XLSX.writeFile(workbook, filename);
        },

        onChangeOperation() {
            this.resultLoader = false;
        }
    }
};
</script>

<style scoped>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}

.bg-custom {
    padding: 5px;
    text-align: center;
    vertical-align: middle;
}
</style>
