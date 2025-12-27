<template>
    <div class="container-fluid">
        <div class="panel">
            <div class="panel-body">
                <!-- Report Header (Omee) -->
                <div class="row">
                    <div class="col-sm-12">
                        <h4 class="text-center" ref="reportHeader">Purchase Tracking Report</h4>
                        <div class="text-right">
                            <button
                                class="btn btn-primary btn-sm"
                                @click="exportToExcel"
                                :disabled="exportLoading"
                            >
                                <span v-if="exportLoading">
                                    <i class="fa fa-spinner fa-spin"></i> Exporting...
                                </span>
                                <span v-else>
                                    <i class="fa fa-file-excel"></i> Export Excel
                                </span>
                            </button>

                            <!-- <button class="btn btn-danger btn-sm" @click="exportToPDF">
                                <i class="fa fa-file-pdf"></i> Export PDF
                            </button> -->
                            <button class="btn btn-secondary btn-sm" @click="goBack">
                                <i class="fa fa-arrow-left"></i> Back
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Report Data Table -->
                <div class="row mt-5">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr class="text-white bg-primary">
                                        <th nowrap rowspan="2">SL</th>
                                        <th nowrap rowspan="2" class="text-center">Unit</th>
                                        <th nowrap colspan="2" class="text-center">M.Requisition</th>
                                        <th nowrap colspan="2" class="text-center">Requisition</th>
                                        <th nowrap colspan="2" class="text-center">Purchase Order</th>
                                        <th nowrap colspan="3" class="text-center">Gate In</th>
                                        <th nowrap colspan="2" class="text-center">Bill</th>
                                        <th nowrap rowspan="2" class="text-center">Product</th>
                                        <th nowrap rowspan="2" class="text-center">Supplier</th>
                                        <th nowrap rowspan="2" class="text-center">Local Supplier</th>
                                        <th nowrap rowspan="2" class="text-center">UOM</th>
                                        <th nowrap rowspan="2" class="text-center">Unit Amount</th>
                                        <th nowrap rowspan="2" class="text-center">Received Qty</th>
                                        <th nowrap rowspan="2" class="text-center">Sub Total</th>
                                        <th nowrap rowspan="2" class="text-center">Total Amount</th>
                                        <th nowrap rowspan="2" class="text-center">GRN Complete</th>
                                        <th nowrap colspan="5" class="text-center">Created By</th>
                                    </tr>
                                    <tr class="text-white bg-primary">
                                        <th nowrap class="text-center">No</th>
                                        <th nowrap class="text-center">Date</th>
                                        <th nowrap class="text-center">No</th>
                                        <th nowrap class="text-center">Date</th>
                                        <th nowrap class="text-center">No</th>
                                        <th nowrap class="text-center">Date</th>
                                        <th nowrap class="text-center">No</th>
                                        <th nowrap class="text-center">Date</th>
                                        <th nowrap class="text-center">Challan</th>
                                        <th nowrap class="text-center">No</th>
                                        <th nowrap class="text-center">Date</th>
                                        <th nowrap class="text-center">M.Requisition</th>
                                        <th nowrap class="text-center">Requisition</th>
                                        <th nowrap class="text-center">Po/IJO</th>
                                        <th nowrap class="text-center">Gate In</th>
                                        <th nowrap class="text-center">Bill</th>
                                    </tr>
                                </thead>
                                <tbody v-if="loading">
                                    <tr>
                                        <td colspan="33" class="text-center">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <tbody v-else-if="reportData.length === 0">
                                    <tr>
                                        <td colspan="33" class="text-center text-muted">
                                            No data found
                                        </td>
                                    </tr>
                                </tbody>
                                <tbody v-else>
                                    <tr v-for="(item, index) in reportData" :key="index">
                                        <td nowrap>{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</td>
                                        <td nowrap>{{ item.unit || '-' }}</td>
                                        <!--M.Requisition -->
                                        <td nowrap>{{ item.mre_reference_no || '-' }}</td>
                                        <td nowrap>{{ formatDate(item.mre_created_at) }}</td>
                                        <!-- Requisition -->
                                        <td nowrap>{{ item.requisition || '-' }}</td>
                                        <td nowrap>{{ formatDate(item.requisition_created_at) }}</td>
                                        <!-- Purchase Order -->
                                        <td nowrap>{{ item.po || '-' }}</td>
                                        <td nowrap>{{ formatDate(item.po_created_at) }}</td>
                                        <!-- Gate In -->
                                        <td nowrap>{{ item.gate_in || '-' }}</td>
                                        <td nowrap>{{ formatDate(item.grn_created_at) }}</td>
                                        <td nowrap>{{ item.challan || '-' }}</td>
                                        <!-- Billing -->
                                        <td nowrap>{{ item.bill_no || '-' }}</td>
                                        <td nowrap>{{ formatDate(item.bill_date) }}</td>
                                        <!-- Product & Supplier -->
                                        <td nowrap>{{ item.product_name || '-' }}</td>
                                        <td nowrap>{{ item.sup_name || '-' }}</td>
                                        <td nowrap>{{ item.local_supplier_name || '-' }}</td>
                                        <!-- Quantity & Amount -->
                                        <td nowrap>{{ item.uom || '-' }}</td>
                                        <td class="text-right" nowrap>{{ formatCurrency(item.unit_amount) }}</td>
                                        <td class="text-right" nowrap>{{ formatNumber(item.received_qty) }}</td>
                                        <td class="text-right" nowrap>{{ formatCurrency(item.sub_total) }}</td>
                                        <td class="text-right" nowrap>{{ formatCurrency(item.total_amount) }}</td>
                                        <!-- GRN Status -->
                                        <td nowrap>
                                            <span :class="`badge badge-${item.grn_status == 1 ? 'success' : 'warning'}`">
                                                {{ item.grn_status == 1 ? 'Complete' : 'Incomplete' }}
                                            </span>
                                        </td>
                                        <!-- Created By Users -->
                                        <td nowrap>{{ item.mre_created_user || '-' }}</td>
                                        <td nowrap>{{ item.requisition_created_user || '-' }}</td>
                                        <td nowrap>{{ item.po_created_user || '-' }}</td>
                                        <td nowrap>{{ item.grn_created_user || '-' }}</td>
                                        <td nowrap>{{ item.bill_created_user || '-' }}</td>
                                    </tr>
                                    <!-- Summary Row -->
                                    <!-- <tr v-if="reportData.length > 0" class="bg-light">
                                        <td colspan="18" class="text-right"><strong>Total:</strong></td>
                                        <td class="text-right"><strong>{{ formatCurrency(totalUnitAmount) }}</strong></td>
                                        <td class="text-right"><strong>{{ formatNumber(totalReceivedQty) }}</strong></td>
                                        <td class="text-right"><strong>{{ formatCurrency(totalSubTotal) }}</strong></td>
                                        <td class="text-right"><strong>{{ formatCurrency(totalAmount) }}</strong></td>
                                        <td colspan="7"></td>
                                    </tr> -->
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="row mt-3" v-if="pagination.total > pagination.per_page">
                            <div class="col-sm-12">
                                <nav aria-label="Page navigation">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item" :class="{ disabled: pagination.current_page === 1 }">
                                            <a class="page-link" href="#" @click.prevent="changePage(pagination.current_page - 1)">
                                                Previous
                                            </a>
                                        </li>
                                        <li v-for="page in pages" :key="page" class="page-item" :class="{ active: page === pagination.current_page }">
                                            <a class="page-link" href="#" @click.prevent="changePage(page)">
                                                {{ page }}
                                            </a>
                                        </li>
                                        <li class="page-item" :class="{ disabled: pagination.current_page === pagination.last_page }">
                                            <a class="page-link" href="#" @click.prevent="changePage(pagination.current_page + 1)">
                                                Next
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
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
    name: "PurchaseTrackingReport",
    props: {
        attributes: Object,
        fields: Object
    },
    data() {
        return {
            reportData: [],
            loading: false,
            exportLoading: false,
            pagination: {
                current_page: 1,
                last_page: 1,
                per_page: 50,
                total: 0
            },
            filters: {}
        };
    },
    computed: {
        hasFilters() {
            return this.filters && Object.keys(this.filters).length > 0;
        },
        totalUnitAmount() {
            return this.reportData.reduce((sum, item) => sum + (parseFloat(item.unit_amount) || 0), 0);
        },
        totalReceivedQty() {
            return this.reportData.reduce((sum, item) => sum + (parseFloat(item.received_qty) || 0), 0);
        },
        totalSubTotal() {
            return this.reportData.reduce((sum, item) => sum + (parseFloat(item.sub_total) || 0), 0);
        },
        totalAmount() {
            return this.reportData.reduce((sum, item) => sum + (parseFloat(item.total_amount) || 0), 0);
        },
        pages() {
            let pages = [];
            let from = Math.max(1, this.pagination.current_page - 2);
            let to = Math.min(this.pagination.last_page, this.pagination.current_page + 2);
            
            for (let page = from; page <= to; page++) {
                pages.push(page);
            }
            return pages;
        }
    },
    mounted() {
        // Parse query parameters
        this.parseQueryParams();
        this.fetchReportData();
    },
    watch: {
        '$route.query': {
            handler(newQuery) {
                this.parseQueryParams();
                this.pagination.current_page = 1;
                this.fetchReportData();
            },
            deep: true,
            immediate: true
        }
    },
    methods: {
        parseQueryParams() {
            const q = this.$route.query;

            this.filters = {
                unit: q.unit ? JSON.parse(q.unit) : [],
                selectedPoIds: q.selectedPoIds ? JSON.parse(q.selectedPoIds) : [],
                product_id: q.product_id || null,
                gate_in: q.gate_in || null,
                from_date: q.from_date || null,
                to_date: q.to_date || null,
                bill_id: q.bill_id || null,
                user_id: q.user_id || null,
                supplier_id: q.supplier_id || null,
                local_supplier_id: q.local_supplier_id || null
            };
        },
        
        fetchReportData() {
            this.loading = true;

            axios.post('/pms/reports/purchase-tracking', {
                ...this.filters,
                page: this.pagination.current_page,
                per_page: this.pagination.per_page
            })
            .then(res => {
                this.reportData = res.data.data;
                this.pagination = res.data.meta;
                this.totals = res.data.totals;

                this.$nextTick(() => {
                    setTimeout(() => {
                        this.scrollToReport();
                    }, 150);
                });
            })
            .finally(() => this.loading = false);
        },

        scrollToReport() {
            const el = this.$refs.reportHeader;
            if (!el) return;

            const y =
                el.getBoundingClientRect().top +
                window.pageYOffset -
                80; // navbar offset

            window.scrollTo({
                top: y,
                behavior: 'smooth'
            });
        },

        
        changePage(page) {
            if (page >= 1 && page <= this.pagination.last_page) {
                this.pagination.current_page = page;
                this.fetchReportData();
            }
        },
        
        formatDate(date) {
            if (!date) return '-';
            try {
                return moment(date).format('DD-MM-YYYY');
            } catch (e) {
                return date;
            }
        },
        
        formatNumber(value) {
            if (!value && value !== 0) return '0';
            const num = parseFloat(value);
            return isNaN(num) ? '0' : num.toLocaleString('en-IN', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            });
        },
        
        formatCurrency(value) {
            if (!value && value !== 0) return '0.00';
            const num = parseFloat(value);
            return isNaN(num) ? '0.00' : num.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },
        
        goBack() {
            this.$router.go(-1);
        },
        
        exportToExcel() {
            if (this.exportLoading) return;

            this.exportLoading = true;

            const data = {
                ...this.filters,
                export_type: 'excel',
                page: 1,
                per_page: 10000
            };

            axios.post('/pms/reports/purchase-tracking/export', data, {
                responseType: 'blob'
            })
            .then(response => {
                const blob = new Blob([response.data], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });

                const url = window.URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = `Purchase_Tracking_Report_${moment().format('YYYYMMDD_HHmmss')}.xlsx`;

                document.body.appendChild(link);
                link.click();

                document.body.removeChild(link);
                window.URL.revokeObjectURL(url);
            })
            .catch(error => {
                console.error(error);
                $.notify('Failed to export Excel file', 'error');
            })
            .finally(() => {
                this.exportLoading = false; // ✅ STOP LOADING
            });
        },

        
        exportToPDF() {
            const data = {
                ...this.filters,
                export_type: 'pdf',
                page: 1,
                per_page: 10000 // Get all data for export
            };
            
            axios.post('/pms/reports/purchase-tracking/export', data, {
                responseType: 'blob'
            })
            .then(response => {
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', `Purchase_Tracking_Report_${moment().format('YYYYMMDD_HHmmss')}.pdf`);
                document.body.appendChild(link);
                link.click();
                link.remove();
            })
            .catch(error => {
                console.error('Error exporting to PDF:', error);
                $.notify('Failed to export PDF file', 'error');
            });
        }
    }
};
</script>

<style scoped>
.table th {
    font-weight: 600;
    font-size: 12px;
    padding: 8px;
    vertical-align: middle;
}

.table td {
    font-size: 12px;
    padding: 6px;
    vertical-align: middle;
}

.badge {
    font-size: 11px;
    padding: 4px 8px;
}

.text-right {
    text-align: right;
}

.spinner-border {
    width: 2rem;
    height: 2rem;
}

.pagination {
    margin-bottom: 0;
}

.page-link {
    padding: 6px 12px;
    font-size: 12px;
}

/* For table header with rowspan/colspan */
.table thead tr:first-child th {
    border-bottom: 2px solid #dee2e6;
}

</style>