<template>
    <div>
        <div class="accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <div class="row">

                        <!-- Unit (Multiple) -->
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select multiple v-model="fields.unit_ids" :options="attributes.unit"
                                    label="hr_unit_short_name" :reduce="u => u.hr_unit_id" placeholder="Select Units" />
                                <label>Units</label>
                            </div>
                        </div>

                        <!-- Supplier -->
                        <div class="col-2 pb-0 pr-0">
                            <div class="form-group has-float-label select-search-group">
                                <v-select v-model="fields.local_supplier_id" :options="attributes.local_supplier"
                                    label="name" :reduce="s => s.id" placeholder="Select Supplier" />
                                <label>Local Supplier</label>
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
                        <div class="col-2 pb-0">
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

            <hr>

            <div v-if="showHeader" class="text-center mb-3">
                <h3 class="mb-0">
                    Ledger of {{ header.supplier }} | Units:
                    {{ header.units }}
                </h3>
                <h3>
                    {{ header.from }} to {{ header.to }}
                </h3>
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
                                    <thead class="bg-primary text-center text-white sticky-head">
                                        <tr>
                                            <th style="width: 120px">Date</th>
                                            <th>Note</th>
                                            <th style="width: 150px" class="text-center">Debit</th>
                                            <th style="width: 150px" class="text-center">Credit</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <!-- Always show grouped by unit if units are selected -->
                                        <template v-if="fields.unit_ids && fields.unit_ids.length > 0">
                                            <template v-for="(unitData, unitName) in groupedByUnit">
                                                <!-- Unit Header Row -->
                                                <tr class="font-weight-bold" style="background-color: #f0f8ff !important;">
                                                    <td colspan="4" class="text-left pl-3">
                                                        <i class="fa fa-building mr-2"></i>{{ unitName }}
                                                    </td>
                                                </tr>
                                                
                                                <!-- Unit Data Rows -->
                                                <tr v-for="(row, i) in unitData.rows" :key="`${unitName}-${i}`">
                                                    <td class="text-center">{{ row.date }}</td>
                                                    <td class="text-left">{{ row.note }}</td>
                                                    <td class="text-right">
                                                        <span v-if="row.debit">{{ formatNumber(row.debit) }}</span>
                                                        <span v-else>-</span>
                                                    </td>
                                                    <td class="text-right">
                                                        <span v-if="row.credit">{{ formatNumber(row.credit) }}</span>
                                                        <span v-else>-</span>
                                                    </td>
                                                </tr>
                                                
                                                <!-- Unit Subtotal Row -->
                                                <tr class="bg-light font-weight-bold">
                                                    <td colspan="2" class="text-right">Subtotal for {{ unitName }}</td>
                                                    <td class="text-right">
                                                        {{ formatNumber(unitData.totals.debit) }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ formatNumber(unitData.totals.credit) }}
                                                    </td>
                                                </tr>
                                                
                                                <!-- Empty spacer row -->
                                                <tr>
                                                    <td colspan="4" class="p-2"></td>
                                                </tr>
                                            </template>
                                        </template>
                                        
                                        <!-- If no units selected, show flat list -->
                                        <template v-else>
                                            <tr v-for="(row, i) in prodData" :key="i">
                                                <td class="text-center">{{ row.date }}</td>
                                                <td class="text-left">{{ row.note }}</td>
                                                <td class="text-right">
                                                    <span v-if="row.debit">{{ formatNumber(row.debit) }}</span>
                                                    <span v-else>-</span>
                                                </td>
                                                <td class="text-right">
                                                    <span v-if="row.credit">{{ formatNumber(row.credit) }}</span>
                                                    <span v-else>-</span>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>

                                    <tfoot class="font-weight-bold">
                                        <tr>
                                            <td colspan="2" class="text-right">GRAND TOTAL</td>
                                            <td class="text-right">
                                                {{ formatNumber(totalSummary.totalDebit) }}
                                            </td>
                                            <td class="text-right">
                                                {{ formatNumber(totalSummary.totalCredit) }}
                                            </td>
                                        </tr>
                                    </tfoot>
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
export default {
    name: "LocalSupplierLedger",

    props: ["attributes"],

    data() {
        return {
            url: window.location.origin,
            loading: false,

            fields: {
                unit_ids: [],
                local_supplier_id: null,
                from_date: null,
                to_date: null
            },

            prodData: [],
            showHeader: false,

            header: {
                supplier: "",
                units: "",
                from: "",
                to: ""
            },

            totalSummary: {
                totalDebit: 0,
                totalCredit: 0
            }
        };
    },

    computed: {
        // Group data by unit for display when units are selected
        groupedByUnit() {
            const grouped = {};
            
            // Group data by unit_name
            this.prodData.forEach(row => {
                const unitName = row.unit_name || 'Unknown Unit';
                
                if (!grouped[unitName]) {
                    grouped[unitName] = {
                        rows: [],
                        totals: {
                            debit: 0,
                            credit: 0
                        }
                    };
                }
                
                grouped[unitName].rows.push(row);
                grouped[unitName].totals.debit += Number(row.debit || 0);
                grouped[unitName].totals.credit += Number(row.credit || 0);
            });
            
            return grouped;
        }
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
                    `${this.url}/accounting/local-supplier-ledger-data`,
                    this.fields
                )
                .then(res => {
                    this.loading = false;
                    this.prodData = res.data.ledger || [];
                    
                    this.calculateTotals();
                    this.prepareHeader();
                })
                .catch(() => {
                    this.loading = false;
                    $.notify("Failed to load data", "error");
                });
        },

        prepareHeader() {
            const supplier = this.attributes.local_supplier.find(
                s => s.id === this.fields.local_supplier_id
            );

            const units = this.attributes.unit
                .filter(u => this.fields.unit_ids.includes(u.hr_unit_id))
                .map(u => u.hr_unit_short_name)
                .join(", ");

            this.header.supplier = supplier ? supplier.name : "";
            this.header.units = units;
            this.header.from = this.fields.from_date;
            this.header.to = this.fields.to_date;

            this.showHeader = true;
        },

        calculateTotals() {
            this.totalSummary.totalDebit = this.prodData.reduce(
                (sum, r) => sum + Number(r.debit || 0),
                0
            );

            this.totalSummary.totalCredit = this.prodData.reduce(
                (sum, r) => sum + Number(r.credit || 0),
                0
            );
        },

        formatNumber(value) {
            // Format number with commas for thousands
            return Number(value).toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        exportExcel() {
            if (!this.prodData.length) {
                $.notify("No data to export", "error");
                return;
            }

            const excelData = [];

            // Add header information as first rows
            excelData.push(['Ledger of ' + this.header.supplier + ' | Units: ' + this.header.units]);
            excelData.push([this.header.from + ' to ' + this.header.to]);
            excelData.push([]); // Empty row for spacing

            // Check if we need to group by unit in Excel (when units are selected)
            const shouldGroupByUnit = this.fields.unit_ids && this.fields.unit_ids.length > 0;
            
            if (shouldGroupByUnit) {
                // Add table headers
                excelData.push(['Date', 'Note', 'Debit', 'Credit']);
                
                // Add data grouped by unit
                Object.keys(this.groupedByUnit).forEach(unitName => {
                    // Add unit header row
                    excelData.push([unitName, '', '', '']);
                    
                    // Add unit data rows
                    let unitDebitTotal = 0;
                    let unitCreditTotal = 0;
                    
                    this.groupedByUnit[unitName].rows.forEach(row => {
                        excelData.push([
                            row.date || '',
                            row.note || '',
                            Number(row.debit || 0),
                            Number(row.credit || 0)
                        ]);
                        
                        unitDebitTotal += Number(row.debit || 0);
                        unitCreditTotal += Number(row.credit || 0);
                    });
                    
                    // Add unit subtotal row
                    excelData.push([
                        '',
                        'Subtotal for ' + unitName,
                        unitDebitTotal,
                        unitCreditTotal
                    ]);
                    
                    // Add empty row after each unit
                    excelData.push(['', '', '', '']);
                });
            } else {
                // Add table headers
                excelData.push(['Date', 'Note', 'Debit', 'Credit']);

                // Add data rows
                this.prodData.forEach(row => {
                    excelData.push([
                        row.date || '',
                        row.note || '',
                        Number(row.debit || 0),
                        Number(row.credit || 0)
                    ]);
                });

                // Add empty row
                excelData.push([]);
            }

            // Add grand total row
            excelData.push([
                '',
                'GRAND TOTAL',
                Number(this.totalSummary.totalDebit || 0),
                Number(this.totalSummary.totalCredit || 0)
            ]);

            // Create worksheet
            const ws = XLSX.utils.aoa_to_sheet(excelData);

            // Apply styles to header rows
            // Title row (row 0)
            const titleCell = ws['A1'];
            if (titleCell) {
                titleCell.s = {
                    font: { bold: true, size: 14 },
                    alignment: { horizontal: "center" }
                };
            }

            // Date range row (row 1)
            const dateCell = ws['A2'];
            if (dateCell) {
                dateCell.s = {
                    font: { bold: true },
                    alignment: { horizontal: "center" }
                };
            }

            // Table header row (row 3)
            const headerRowIndex = 3;
            for (let col = 0; col < 4; col++) {
                const cellRef = XLSX.utils.encode_cell({ r: headerRowIndex, c: col });
                if (ws[cellRef]) {
                    ws[cellRef].s = {
                        fill: { patternType: "solid", fgColor: { rgb: "007BFF" } },
                        font: { bold: true, color: { rgb: "FFFFFF" } },
                        alignment: { horizontal: "center" }
                    };
                }
            }

            if (shouldGroupByUnit) {
                // Style unit header rows and subtotal rows
                let currentRow = 4;
                Object.keys(this.groupedByUnit).forEach(unitName => {
                    // Unit header row
                    const unitHeaderCell = ws['A' + (currentRow + 1)];
                    if (unitHeaderCell) {
                        unitHeaderCell.s = {
                            fill: { patternType: "solid", fgColor: { rgb: "6C757D" } },
                            font: { bold: true, color: { rgb: "FFFFFF" } }
                        };
                    }
                    
                    // Merge unit header cells
                    if (!ws['!merges']) ws['!merges'] = [];
                    ws['!merges'].push({ 
                        s: { r: currentRow, c: 0 }, 
                        e: { r: currentRow, c: 3 } 
                    });
                    
                    // Calculate subtotal row position
                    const dataRowsCount = this.groupedByUnit[unitName].rows.length;
                    const subtotalRow = currentRow + dataRowsCount + 1;
                    
                    // Subtotal row styling
                    for (let col = 0; col < 4; col++) {
                        const cellRef = XLSX.utils.encode_cell({ r: subtotalRow, c: col });
                        if (ws[cellRef]) {
                            ws[cellRef].s = {
                                font: { bold: true },
                                fill: { patternType: "solid", fgColor: { rgb: "F8F9FA" } }
                            };
                        }
                    }
                    
                    // Move to next unit
                    currentRow = subtotalRow + 2; // +1 for subtotal, +1 for empty row
                });
            }

            // Style grand total row
            const grandTotalRow = excelData.length - 1;
            for (let col = 0; col < 4; col++) {
                const cellRef = XLSX.utils.encode_cell({ r: grandTotalRow, c: col });
                if (ws[cellRef]) {
                    ws[cellRef].s = {
                        fill: { patternType: "solid", fgColor: { rgb: "343A40" } },
                        font: { bold: true, color: { rgb: "FFFFFF" } }
                    };
                }
            }

            // Format numeric columns (Debit and Credit)
            const dataStartRow = headerRowIndex + 1;
            const dataEndRow = grandTotalRow - 1;
            for (let row = dataStartRow; row <= dataEndRow; row++) {
                // Skip unit header rows and empty rows
                const cellA = ws[XLSX.utils.encode_cell({ r: row, c: 0 })];
                if (cellA && (cellA.v === '' || cellA.v.includes('Subtotal'))) {
                    continue;
                }
                
                // Debit column (C)
                const debitCell = ws[XLSX.utils.encode_cell({ r: row, c: 2 })];
                if (debitCell && debitCell.v !== '') {
                    debitCell.t = 'n';
                    debitCell.z = '#,##0.00';
                }
                
                // Credit column (D)
                const creditCell = ws[XLSX.utils.encode_cell({ r: row, c: 3 })];
                if (creditCell && creditCell.v !== '') {
                    creditCell.t = 'n';
                    creditCell.z = '#,##0.00';
                }
            }

            // Set column widths
            ws['!cols'] = [
                { wch: 15 }, // Date
                { wch: 60 }, // Note
                { wch: 15 }, // Debit
                { wch: 15 }  // Credit
            ];

            // Merge title rows
            if (!ws['!merges']) ws['!merges'] = [];
            ws['!merges'].push(
                { s: { r: 0, c: 0 }, e: { r: 0, c: 3 } },
                { s: { r: 1, c: 0 }, e: { r: 1, c: 3 } }
            );

            // Create workbook and save
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Local Supplier Ledger");

            XLSX.writeFile(
                wb,
                `local_supplier_ledger_${this.fields.from_date || ''}_${this.fields.to_date || ''}.xlsx`
            );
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