<template>
    <div class="col-sm-12" id="printarea">
        <div class="panel">
            <div class="panel-body" id="report-section">
                <div class="headline">
                    <div class="row">
                        <div class="col-sm-3" style="width: 25%; float: left">
                            <button type="button" class="btn btn-sm btn-warning hidden-print"
                             @click="printDynamicReport()"    data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 14px">
                                <i class="las la-print"></i>
                            </button>
                            <button @click="excelDownload()"
                                        type="button"
                                        class="btn btn-sm btn-success hidden-print"
                                        
                                        style="font-size: 14px"
                                    >
                                        <i class="fa fa-file-excel-o"></i>
                                    </button>
                        </div>
                        <div class="col-sm-6" style="width: 50%; float: left;font-weight: bold;text-align: center;">
                            <h4 style="
                                            margin: 4px 10px;
                                            font-weight: bold;
                                            text-align: center;
                                            text-transform: capitalize;
                                        ">
                                ERP ACCESSORIES ITEMS RECEIVED REPORT
                            </h4>
                            <p>Date: {{ dateFormat(item.from_date) }} To {{ dateFormat(item.to_date) }}</p>
                            <p>Total Received Qty: {{ numberFormat(item.total_qty) }}</p>
                        </div>
                        <div class="col-md-3"></div>
                    </div>
                </div>
                <div class="report-section-fixed">
                    <table class="table table-bordered table-sm w-100" border="1">
                        <thead class="bg-primary">
                            <tr class="sticky-head">
                            <th>SL</th>
                            <th>Receive Date</th>
                            <th>Unit</th>
                            <th>Supplier</th>
                            <th>Buyer</th>
                            <th>Invoice/Challan</th>
                            <th>Pkg</th>
                            <th>Style</th>
                            <th>Season</th>
                            <th>Order</th>
                            <th>Garments Qty</th>
                            <th>PCD</th>
                            <th>DCD</th>
                            <th>PI No.</th>
                            <th>Booking No.</th>
                            <th>LC No.</th>
                            <th>File No</th>
                            <th>Item</th>
                            <th>Booking Qty</th>
                            <th>Receive Qty</th>
                            <th>Article</th>
                            <th>PO</th>
                            <th>Country</th>
                            <th>Color</th>
                            <th>Tape Color</th>
                            <th>Size</th>
                            <th>Length</th>
                            <th>Shade</th>
                            <th>Tex</th>
                            <th>Brand</th>
                            <th>UOM</th>
                            <th>Bin No</th>
                            <th>Warehouse</th>
                            </tr>
                        </thead>
                    <tbody>
                        <template v-if="item.total_qty === 0">
                            <tr><td colspan="32" class="text-center text-danger"><b>No Data Found</b></td></tr>
                        </template>
                        <template v-else>
                                <tr v-for="(record,i) in displayedRecords":key="`${i}`">
                                    <td class="text-center">{{ i+1 }}</td>
                                    <td class="text-center">{{ record.receive_date }}</td>
                                    <td class="text-center">{{ item.values.unit[record.unit_id]?.hr_unit_short_name ?? null }}</td>
                                    <td class="text-center">{{ item.values.supplier_data[record.mr_supplier_id] ?? null }}</td>
                                    <td class="text-center">{{ item.values.buyer_data[record.mr_buyer_b_id] ?? null }}</td>
                                    <td class="text-center">{{ record.challan_no }}</td>
                                    <td class="text-center">{{ record.package }}</td>
                                    <td class="text-center">{{ item.values.stl_data[record.stl_id]?.stl_no ?? null }}</td>
                                    <td class="text-center">{{ item.values.stl_data[record.stl_id]?.se_name ?? null }}</td>
                                    <td class="text-center">{{ item.values.order_data[record.order_id]?.order_code ?? null }}</td>
                                    <td class="text-center">{{ item.values.order_data[record.order_id]?.order_qty ?? null }}</td>
                                    <td class="text-center">{{ item.values.order_data[record.order_id]?.pcd ?? null }}</td>
                                    <td class="text-center">{{ item.values.order_data[record.order_id]?.order_delivery_date ?? null }}</td>
                                    <td class="text-center">{{ record.pi_no ?? '-' }}</td>
                                    <td class="text-center">{{ record.booking_no ?? '-' }}</td>
                                    <td class="text-center">{{ record.import_master_id ? item.values.lc_data[record.import_master_id]?.lc_number : null }}</td>
                                    <td class="text-center">{{ record.import_master_id ? item.values.lc_data[record.import_master_id]?.file_no : null }}</td>
                                    <td class="text-center">{{ item.values.item_data[record.mr_cat_item_id] ?? null }}</td>
                                    <td class="text-center">{{ record.qty }}</td>
                                    <td class="text-center">{{ record.receive_qty }}</td>
                                    <td class="text-center">{{ item.values.art_data[record.art_id] ?? null }}</td>
                                    <td class="text-center">{{ item.values.po_data[record.po_id] ?? null }}</td>
                                    <td class="text-center">{{ item.values.cnt_data[record.cnt_id] ?? null }}</td>
                                    <td class="text-center">{{ item.values.clr_data[record.clr_id] ?? null }}</td>
                                    <td class="text-center">{{ item.values.tape_clr_data[record.tape_id] ?? null }}</td>
                                    <td class="text-center">{{ item.values.size_data[record.size_id] ?? null }}</td>
                                    <td class="text-center">{{ record.tex_id ? '' : record.size_length }}</td>
                                    <td class="text-center">{{ item.values.shade_data[record.shade_id] ?? null }}</td>
                                    <td class="text-center">{{ item.values.tex_data[record.tex_id] ?? null }}</td>
                                    <td class="text-center">{{ item.values.brand_data[record.brand] ?? null }}</td>
                                    <td class="text-center">{{ item.values.uom[record.pi_uom_id]?.measurement_name ?? null }}</td>
                                    <td class="text-center">{{ item.values.bin_data[record.bin_id]?.bin_name ?? null }}</td>
                                    <td class="text-center">{{ item.values.bin_data[record.bin_id]?.warehouse_name ?? null }}</td>

                                </tr>
                        </template>
                    </tbody>
                    </table>
                    <div v-if="isLoading">Loading...</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import * as XLSX from "xlsx-js-style";
    export default {
        name:"ERPAccReceiveReport",
        props: ["item", "fields"],
        data() {
            return {
                base_url: window.location.origin,
                allRecords: [], // Will be frozen after fetch
                displayedRecords: [], // Subset of records to render
                isLoading: true,
                chunkSize: 500, // Adjust based on testing (e.g., 200-1000)
                currentIndex: 0
            };
        },
        created() {
            this.allRecords = Number(this.item.total_qty) > 0 ? Object.freeze(this.item.values.items) : [];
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
                const container = this.$el.querySelector('.report-section-fixed'); // the scrollable container
                if (container.scrollHeight - container.scrollTop - container.clientHeight < 100) {
                    if (this.currentIndex < this.allRecords.length) {
                        this.isLoading = true;
                        setTimeout(() => this.loadChunk(), 50); // small delay to prevent blocking
                    }
                }
            },
            printDynamicReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
            excelDownload(item) {
    const headers = [
        "SL","Unit", "Receive Date", "Supplier", "Buyer", "Invoice/Challan", "Pkg",
        "Style", "Season", "Order", "Garments Qty", "PCD", "DCD",
        "PI No.", "Booking No.", "LC No.", "File No", "Item",
        "Booking Qty", "Receive Qty", "Article", "PO", "Country", "Color",
        "Tape Color", "Size", "Length", "Shade", "Tex", "Brand", "UOM",
        "Bin No", "Warehouse"
    ];

    const rows = this.item.values.items.map((record, i) => [
        i + 1,
        record.receive_date,
        this.item.values.unit[record.unit_id]?.hr_unit_short_name ?? null,
        this.item.values.supplier_data[record.mr_supplier_id] ?? null,
        this.item.values.buyer_data[record.mr_buyer_b_id] ?? null,
        record.challan_no,
        record.package,
        this.item.values.stl_data[record.stl_id]?.stl_no ?? null,
        this.item.values.stl_data[record.stl_id]?.se_name ?? null,
        this.item.values.order_data[record.order_id]?.order_code ?? null,
        this.item.values.order_data[record.order_id]?.order_qty ?? null,
        this.item.values.order_data[record.order_id]?.pcd ?? null,
        this.item.values.order_data[record.order_id]?.order_delivery_date ?? null,
        record.pi_no ?? "-",
        record.booking_no ?? "-",
        record.import_master_id ? this.item.values.lc_data[record.import_master_id]?.lc_number : null,
        record.import_master_id ? this.item.values.lc_data[record.import_master_id]?.file_no : null,
        this.item.values.item_data[record.mr_cat_item_id] ?? null,
        record.qty,
        record.receive_qty,
        this.item.values.art_data[record.art_id] ?? null,
        this.item.values.po_data[record.po_id] ?? null,
        this.item.values.cnt_data[record.cnt_id] ?? null,
        this.item.values.clr_data[record.clr_id] ?? null,
        this.item.values.tape_clr_data[record.tape_id] ?? null,
        this.item.values.size_data[record.size_id] ?? null,
        record.tex_id ? "" : record.size_length,
        this.item.values.shade_data[record.shade_id] ?? null,
        this.item.values.tex_data[record.tex_id] ?? null,
        this.item.values.brand_data[record.brand] ?? null,
        this.item.values.uom[record.pi_uom_id]?.measurement_name ?? null,
        this.item.values.bin_data[record.bin_id]?.bin_name ?? null,
        this.item.values.bin_data[record.bin_id]?.warehouse_name ?? null,
    ]);

    const grandTotalRow = Array(headers.length).fill("");
    grandTotalRow[0] = "Grand Total";
    grandTotalRow[19] = this.numberFormat(this.item.total_qty || 0); // Receive Qty column

    const worksheetData = [
        headers,
        grandTotalRow,
        ...rows
    ];

    const ws = XLSX.utils.aoa_to_sheet(worksheetData);

    // Grand Total colspan: A2:R2
    ws["!merges"] = [
        {
            s: { r: 1, c: 0 },
            e: { r: 1, c: 17 }
        }
    ];

    const border = {
        top: { style: "thin" },
        bottom: { style: "thin" },
        left: { style: "thin" },
        right: { style: "thin" },
    };

    const headerStyle = {
        font: { bold: true, color: { rgb: "FFFFFF" } },
        fill: { fgColor: { rgb: "089BAB" } },
        alignment: { horizontal: "center", vertical: "center", wrapText: true },
        border,
    };

    const centerStyle = {
        alignment: { horizontal: "center", vertical: "center", wrapText: true },
        border,
    };

    const totalStyle = {
        font: { bold: true },
        alignment: { horizontal: "center", vertical: "center", wrapText: true },
        border,
    };

    const range = XLSX.utils.decode_range(ws["!ref"]);

    for (let R = range.s.r; R <= range.e.r; R++) {
        for (let C = range.s.c; C <= range.e.c; C++) {
            const cellRef = XLSX.utils.encode_cell({ r: R, c: C });

            if (!ws[cellRef]) {
                ws[cellRef] = { t: "s", v: "" };
            }

            if (R === 0) {
                ws[cellRef].s = headerStyle;
            } else if (R === 1) {
                ws[cellRef].s = totalStyle;
            } else {
                ws[cellRef].s = centerStyle;
            }
        }
    }

    ws["!cols"] = headers.map(() => ({ wch: 18 }));

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Accessories Report");

    XLSX.writeFile(wb, "accessories_received_report.xlsx");
},
            numberFormat(value)
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(value);
            },
            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            }
        },
    }
</script>

<style scoped>
.table th{text-align: center;}
.table th,.table td{white-space: nowrap;}
.vertical-align-top{vertical-align: top;}
.sticky-head2{
    position: sticky;
    top: 30px;
    z-index: 999;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}
.sticky-head {
    position: sticky;
    top: 0;
    background: #089bab;
}

</style>
