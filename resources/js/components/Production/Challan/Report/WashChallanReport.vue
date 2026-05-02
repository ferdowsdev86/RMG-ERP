<template>
    <div class="row">
        <div class="col-sm-12" id="printarea">
            <div class="panel">
                <div class="panel-body" id="report-section">
                    <div class="headline">
                        <div class="row">
                            <div class="col-sm-3" style="width: 25%; float: left">
                                <button type="button" class="btn btn-sm btn-warning hidden-print" data-toggle="tooltip"
                                    data-placement="top" title="" data-original-title="Print Report"
                                    style="font-size: 14px">
                                    <i class="las la-print"></i>
                                </button>
                                <button @click="excelDownload()" type="button"
                                    class="btn btn-sm btn-success hidden-print" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                                <button @click="pdfDownload()" type="button" class="btn btn-sm btn-danger hidden-print"
                                    style="font-size: 14px">
                                    <i :class="pdfLoading ? 'fa fa-spinner fa-spin' : 'fa fa-file-pdf-o'"></i>
                                </button>
                            </div>
                            <div class="col-sm-6" style="width: 50%; float: left;text-align: center;">
                                <h4 style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            ">
                                    Wash Challan Monitoring Report
                                </h4>
                                <strong>Date: {{ fields.from_date }} To {{ fields.to_date }}</strong>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </div>
                    <div class="report-section-fixed">
                        <table class="table table-bordered table-sm w-100" border="1">
                            <thead>
                                <tr class="text-center bg-primary sticky-head">
                                    <th class="bg-primary">SL</th>
                                    <th class="bg-primary">From Unit</th>
                                    <th class="bg-primary">To Unit</th>
                                    <th class="bg-primary">Challan No</th>
                                    <th class="bg-primary">Challan Date</th>
                                    <th class="bg-primary"></th>
                                    <th class="bg-primary">Buyer</th>
                                    <th class="bg-primary">Style</th>
                                    <th class="bg-primary">Order No.</th>
                                    <th class="bg-primary">PO No</th>
                                    <th class="bg-primary">Country</th>
                                    <th class="bg-primary">Color</th>
                                    <th class="bg-primary">Ex-Fty</th>
                                    <th class="bg-primary">PO Qty</th>
                                    <th class="bg-primary">Transfer Qty</th>
                                    <th class="bg-primary">Receive Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-warning sticky-head2">
                                    <th colspan="14" style="text-align: right;"><b>Grand Total</b></th>
                                    <th style="text-align: right;">{{ totalSendQty }}</th>
                                    <th style="text-align: right;">{{ totalReceiveQty }}</th>
                                </tr>
                                <template v-for="(record,i) in displayedRecords">
                                    <tr v-for="(inv,j) in Object.values(record.po_data)" :key="`${i+'_'+j}`">
                                        <td v-if="j===0" :rowspan="Object.values(record.po_data).length"
                                            :style="Object.values(record.po_data).length > 1 ? 'vertical-align:top;':''">
                                            {{ i+1 }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record.po_data).length"
                                            style="text-align: center;"
                                            :style="Object.values(record.po_data).length > 1 ? 'vertical-align:top;':''">
                                            {{ record.from_unit }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record.po_data).length"
                                            style="text-align: center;"
                                            :style="Object.values(record.po_data).length > 1 ? 'vertical-align:top;':''">
                                            {{ record.to_unit }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record.po_data).length"
                                            style="text-align: center;"
                                            :style="Object.values(record.po_data).length > 1 ? 'vertical-align:top;':''">
                                            {{ record.challan_no }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record.po_data).length"
                                            style="text-align: center;"
                                            :style="Object.values(record.po_data).length > 1 ? 'vertical-align:top;':''">
                                            {{ record.challan_date }}</td>

                                        <td style="text-align: center;">{{ j+1 }}</td>
                                        <td style="text-align: center;">{{ inv.b_name }}</td>
                                        <td style="text-align: center;">{{ inv.stl_no }}</td>
                                        <td style="text-align: center;">{{ inv.order_code }}</td>
                                        <td style="text-align: center;">{{ inv.po_no }}</td>
                                        <td style="text-align: center;">{{ inv.cnt_name }}</td>
                                        <td style="text-align: center;">{{ inv.clr_name }}</td>
                                        <td style="text-align: center;">{{ inv.po_ex_fty }}</td>
                                        <td style="text-align: right;">{{ inv.po_qty }}</td>
                                        <td style="text-align: right;">{{ inv.shift_qty }}</td>
                                        <td style="text-align: right;">{{ inv.received_qty }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="14" style="text-align: right;"><strong>{{ record.challan_no }}
                                                Total</strong></td>
                                        <td style="text-align: right;"><strong>{{ record.total_send }}</strong></td>
                                        <td style="text-align: right;"><strong>{{ record.total_receive }}</strong></td>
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
</template>

<script>
import * as XLSX from "xlsx-js-style";
export default {
    name:"WashChallanReport",
    props: ["item", "fields"],
    data() {
        return {
            base_url: window.location.origin,
            allRecords: [], // Will be frozen after fetch
            displayedRecords: [], // Subset of records to render
            isLoading: true,
            chunkSize: 100, // Adjust based on testing (e.g., 200-1000)
            currentIndex: 0,
            pdfLoading:false
        };
    },
    created() {
        this.allRecords = Object.freeze(this.item);
        this.loadChunk();
    },
    computed:{
        totalSendQty()
        {
            return this.item.reduce((total,{total_send}) => Number(total)+Number(total_send||0),0);
        },
        totalReceiveQty()
        {
            return this.item.reduce((total,{total_receive}) => Number(total)+Number(total_receive||0),0);
        }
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
        
        excelDownload() {
            const rows = [];

            rows.push([
                'SL',
                'From Unit',
                'To Unit',
                'Challan No',
                'Challan Date',
                '',
                'Buyer',
                'Style',
                'Order No.',
                'PO No',
                'Country',
                'Color',
                'Ex-Fty',
                'PO Qty',
                'Transfer Qty',
                'Receive Qty'
            ]);

            rows.push([
                'Grand Total',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                this.totalSendQty,
                this.totalReceiveQty
            ]);

            this.allRecords.forEach((record, i) => {
                const poData = Object.values(record.po_data || []);

                poData.forEach((inv, j) => {
                    rows.push([
                        j === 0 ? i + 1 : '',
                        j === 0 ? record.from_unit : '',
                        j === 0 ? record.to_unit : '',
                        j === 0 ? record.challan_no : '',
                        j === 0 ? record.challan_date : '',
                        j + 1,
                        inv.b_name,
                        inv.stl_no,
                        inv.order_code,
                        inv.po_no,
                        inv.cnt_name,
                        inv.clr_name,
                        inv.po_ex_fty,
                        inv.po_qty,
                        inv.shift_qty,
                        inv.received_qty
                    ]);
                });

                rows.push([
                    `${record.challan_no} Total`,
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    record.total_send,
                    record.total_receive
                ]);
            });

            const ws = XLSX.utils.aoa_to_sheet(rows);

            const merge = [];

            merge.push({
                s: { r: 1, c: 0 },
                e: { r: 1, c: 13 }
            });

            let rowIndex = 2;

            this.allRecords.forEach((record) => {
                const poData = Object.values(record.po_data || []);
                const length = poData.length;

                if (length > 1) {
                    for (let c = 0; c <= 4; c++) {
                        merge.push({
                            s: { r: rowIndex, c },
                            e: { r: rowIndex + length - 1, c }
                        });
                    }
                }

                rowIndex += length;

                merge.push({
                    s: { r: rowIndex, c: 0 },
                    e: { r: rowIndex, c: 13 }
                });

                rowIndex++;
            });

            ws['!merges'] = merge;

            ws['!cols'] = [
                { wch: 8 },
                { wch: 14 },
                { wch: 14 },
                { wch: 20 },
                { wch: 15 },
                { wch: 8 },
                { wch: 18 },
                { wch: 16 },
                { wch: 18 },
                { wch: 18 },
                { wch: 14 },
                { wch: 22 },
                { wch: 15 },
                { wch: 12 },
                { wch: 14 },
                { wch: 14 }
            ];

            const range = XLSX.utils.decode_range(ws['!ref']);

            for (let R = range.s.r; R <= range.e.r; R++) {
                const firstCellValue = String(ws[XLSX.utils.encode_cell({ r: R, c: 0 })]?.v || '');
                const isHeadingRow = R === 0;
                const isGrandTotalRow = R === 1;
                const isTotalRow = firstCellValue.includes('Total');

                for (let C = range.s.c; C <= range.e.c; C++) {
                    const cellRef = XLSX.utils.encode_cell({ r: R, c: C });

                    if (!ws[cellRef]) {
                        ws[cellRef] = { t: 's', v: '' };
                    }

                    ws[cellRef].s = {
                        alignment: {
                            horizontal: 'center',
                            vertical: 'center',
                            wrapText: true
                        },
                        border: {
                            top: { style: 'thin', color: { rgb: '000000' } },
                            bottom: { style: 'thin', color: { rgb: '000000' } },
                            left: { style: 'thin', color: { rgb: '000000' } },
                            right: { style: 'thin', color: { rgb: '000000' } }
                        },
                        font: {
                            bold: isHeadingRow || isGrandTotalRow || isTotalRow
                        }
                    };

                    if (isHeadingRow) {
                        ws[cellRef].s.fill = {
                            fgColor: { rgb: '089BAB' }
                        };

                        ws[cellRef].s.font = {
                            bold: true,
                            color: { rgb: 'FFFFFF' }
                        };
                    }
                }
            }

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Wash Challan Report');

            XLSX.writeFile(wb, 'wash_challan_report.xlsx');
        },

        async pdfDownload() {
            this.fields.download = 'pdf';
            this.pdfLoading = true;
            axios.get('/production/newchallan/report/get_challan_data', {
                params: {
                    fields: JSON.stringify(this.fields)
                },
                responseType: 'blob'
            })
            .then((response) => {
                this.pdfLoading = false;
                const blob = new Blob([response.data], {
                    type: 'application/pdf'
                });

                const url = window.URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.setAttribute('download', 'wash_challan_report.pdf');
                document.body.appendChild(link);
                link.click();

                link.remove();
                window.URL.revokeObjectURL(url);
            })
            .catch((error) => {
                console.log(error);
                this.pdfLoading = false;
                $.notify('PDF download failed', 'error');
            });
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
