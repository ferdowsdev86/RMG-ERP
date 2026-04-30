<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-3"
                                    style="width: 50%; float: left"
                                >
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printCo()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                    <a
                                        @click="downloadExcel"
                                        class="btn btn-sm btn-info hidden-print"
                                        id="excel"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download 1"

                                        ><i class="fa fa-file-excel-o"></i
                                    ></a>
                                </div>
                            </div>
                        </div>
                        <div id="printArea">
                            <table class="table table-borderless table-sm" style="width: 100%;">
                                <tbody>
                                    <tr>
                                        <td :colspan="8" style="text-align: center;font-weight: 16px;">
                                            <b>{{ item.summary.unit_name }}</b>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td :colspan="8" style="text-align: center;font-weight: 16px;">
                                            <b>{{ item.summary.unit_address }}</b>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td :colspan="8" style="text-align: center;font-weight: 14px;">
                                            <b>Fabric Current Inventory</b>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td :colspan="8"  style="text-align: center;font-weight: 10px;">
                                            <b>Roll Count: {{ item.summary.roll_count }} | Roll Yds: {{ item.summary.total_yds }}</b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="report-section-fixed">
                                <table class="table table-bordered table-sm" border="1">
                                    <thead class="bg-primary">
                                        <tr class="text-center sticky-head">
                                            <th class="bg-primary text-white">Serial</th>
                                            <th class="bg-primary text-white">Item</th>
                                            <th class="bg-primary text-white">Challan</th>
                                            <th class="bg-primary text-white">Buyer</th>
                                            <th class="bg-primary text-white">Supplier</th>
                                            <th class="bg-primary text-white">Article</th>
                                            <th class="bg-primary text-white">Color</th>
                                            <th class="bg-primary text-white">ERP ROLL</th>
                                            <th class="bg-primary text-white">Sup Roll</th>
                                            <th class="bg-primary text-white">Invoice Yds</th>
                                            <th class="bg-primary text-white">Invoice Mtr</th>
                                            <th class="bg-primary text-white">Actual Width</th>
                                            <th class="bg-primary text-white">Bin</th>
                                            <th class="bg-primary text-white">Received Date</th>
                                            <th class="bg-primary text-white">Inv Date</th>
                                            <th class="bg-primary text-white">Inv Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="displayedRecords.length === 0">
                                            <tr><td colspan="15" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                        </template>
                                        <template v-else>
                                            <tr v-for="(item,i) in displayedRecords" :key="`${i}`">
                                                <td style="text-align: center;">{{ i + 1 }}</td>
                                                <td style="text-align: center;">{{ item.item }}</td>
                                                <td style="text-align: center;">{{ item.challan }}</td>
                                                <td style="text-align: center;">{{ item.buyer }}</td>
                                                <td style="text-align: center;">{{ item.supplier }}</td>
                                                <td style="text-align: center;">{{ item.article }}</td>
                                                <td style="text-align: center;">{{ item.clr_name??item.clr_addt_name }}</td>
                                                <td style="text-align: center;">{{ item.roll_no }}</td>
                                                <td style="text-align: center;">{{ item.sup_roll_no }}</td>
                                                <td style="text-align: center;">{{ item.yds }}</td>
                                                <td style="text-align: center;">{{ item.mtr }}</td>
                                                <td style="text-align: center;" :class="item.act_width == null ? 'text-danger' : ''">{{ item.act_width ?? "N/a"}}</td>
                                                <td style="text-align: center;" :class="item.bin == null ? 'text-danger' : ''">{{ item.bin ?? "N/a" }}</td>
                                                <td style="text-align: center;">{{ item.receive_date }}</td>
                                                <td style="text-align: center;" :class="item.headcut_date == null ? 'text-danger' : ''">{{ item.headcut_date ?? "N/a" }}</td>
                                                <td style="text-align: center;">{{ item.headcut_status }}</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                                <div v-if="isLoading">Loading...</div>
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
export default {
    name: "FabricInventoryNInspectionStatus",
    data() {
        return {
            allRecords: [], // Will be frozen after fetch
            displayedRecords: [], // Subset of records to render
            isLoading: true,
            chunkSize: 200, // Adjust based on testing (e.g., 200-1000)
            currentIndex: 0
        };
    },
    props: ["item", "fields", "download"],

    created() {
        this.allRecords = Object.freeze(this.item.details)
        this.loadChunk();
    },

    mounted() {
        const container = this.$el.querySelector('.report-section-fixed');
        container.addEventListener('scroll', this.handleScroll);
        
    },

    methods: {
        loadChunk() {
            const start = this.currentIndex;
            const end = Math.min(start + this.chunkSize, this.allRecords.length);

            // Append, don't replace
            this.displayedRecords = [
                ...this.displayedRecords,
                ...this.allRecords.slice(start, end)
            ];

            this.currentIndex = end;
            this.isLoading = false;
        },

        handleScroll() {
            console.log('scrolling');
            const container = this.$el.querySelector('.report-section-fixed'); // the scrollable container
            if (container.scrollHeight - container.scrollTop - container.clientHeight < 100) {
                if (this.currentIndex < this.allRecords.length) {
                    this.isLoading = true;
                    setTimeout(() => this.loadChunk(), 50); // small delay to prevent blocking
                }
            }
        },

        printCo() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/certificate-of-origin.css",
                ],
            });

            print.render(document.getElementById("printArea"));

            // window.print(document.getElementById("printArea"));
        },

        async downloadExcel() {
            try {
                this.loading = true;

                const res = await axios.get(this.download, {
                    responseType: 'blob'
                });
                console.log(res);

                let filename = 'download.xlsx';

                const disposition = res.headers['content-disposition'];

                if (disposition) {
                    const match = disposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
                    if (match && match[1]) {
                        filename = match[1].replace(/['"]/g, '');
                    }
                }

                const blob = new Blob([res.data], {
                    type: res.headers['content-type']
                });

                const url = window.URL.createObjectURL(blob);

                const link = document.createElement('a');
                link.href = url;
                link.download = filename;
                document.body.appendChild(link);
                link.click();

                link.remove();
                window.URL.revokeObjectURL(url);

            } catch (err) {
                console.log(err)
                $.notify('Excel download failed.', 'error');
            } finally {
                this.loading = false;
            }
        }

    },


};
</script>
<style scoped>
.report-gsp-fixed th, .report-gsp-fixed td {
    text-wrap: nowrap;
}
.table-container {
    overflow-x: auto; /* Enable horizontal scroll */
    width: 100%;
}

table.table.table-bordered.table-sm {
    width: 100%;
    min-width: 800px; /* Adjust this value based on your table's content */
    /* Optional for a cleaner UI */
    table-layout: auto; /* Or fixed, depending on your content */
    white-space: nowrap; /* Prevent text wrapping */
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
</style>
