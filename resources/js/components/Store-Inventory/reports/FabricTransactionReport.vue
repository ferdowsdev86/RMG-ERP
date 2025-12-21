<template>
    <div class="panel">
        <div class="panel-body" id="report-section">
            <div class="headline">
                <div class="row">
                    <div class="col-sm-3" style="width: 25%; float: left">
                        <button type="button" class="btn btn-sm btn-primary hidden-print" data-toggle="tooltip"
                            @click="printFunction()" data-placement="top" title="" data-original-title="Print Report"
                            style="font-size: 14px">
                            <i class="las la-print"></i>
                        </button>
                        <button 
                            type="button" 
                            style="font-size: 14px;"
                            class="btn btn-sm btn-success hidden-print" 
                            data-toggle="tooltip" 
                            data-placement="top"
                            title="Excel Export" 
                            data-original-title="Excel Export" 
                            @click="excelDownload">
                            <i class="las la-file-excel"></i>
                        </button>
                    </div>
                    <div class="col-sm-6" style="width: 50%; float: left">
                        <h4 style="
                                margin: 4px 10px;
                                font-weight: bold;
                                text-align: center;
                                text-transform: capitalize;
                            ">
                            Fabric Transaction Report
                        </h4>
                        <h5 style="text-align: center;">{{ fields.type == 'date_range' ? 'Date Range: ' + fields.from_date + ' to ' + fields.to_date : '' }}</h5>
                    </div>
                </div>
            </div>
            <div class="report-section-fixed" style="height: 90vh; width: 100%; overflow: auto; scroll-behavior: smooth; border: 1px solid #ccc; box-sizing: border-box;">
                <div id="printArea">
                    <table class="table table-sm table-bordered" border="1" style="border-collapse: collapse; min-width:  1200px; width: 100%;">
                        <thead style="background: #f8f8f8; position: sticky; top: 0; z-index: 2;">
                            <tr>
                                <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Serial</th>
                                <!-- <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">File No.</th>
                                <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Sales Contract</th> -->
                                <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Buyer</th>
                                <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Style</th>
                                <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Order</th>
                                <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Color</th>
                                <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Article</th>
                                <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Item</th>
                                <th style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Ex Fty Date</th>
                                <!-- <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Precosting</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Booking</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">PI Qty.</th> -->
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Opening</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Received</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Received From Other</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Receive (Via Transfer)</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Transfer (to Other Unit)</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Issue</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Disposal</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Closing</th>
                                <!-- <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">KEY</th> -->
                                <!-- <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Rate</th>
                                <th class="text-right" style="background: #089bab; color: #ffffff; border: 1px solid #ddd; padding: 8px 12px; text-align: left; white-space: nowrap;">Value</th> -->
                            </tr>
                            <tr>
                                <th colspan="8">&nbsp;</th>
                                <th class="text-right">{{ numberFormat(data.totals.opening, 2, '.', ',') }}</th>
                                <th class="text-right">{{ numberFormat(data.totals.received, 2, '.', ',') }}</th>
                                <th class="text-right">{{ numberFormat(data.totals.received_from_others, 2, '.', ',') }}</th>
                                <th class="text-right">{{ numberFormat(data.totals.receive_from, 2, '.', ',') }}</th>
                                <th class="text-right">{{ numberFormat(data.totals.transfer_to, 2, '.', ',') }}</th>
                                <th class="text-right">{{ numberFormat(data.totals.issue, 2, '.', ',') }}</th>
                                <th class="text-right">{{ numberFormat(data.totals.disposal, 2, '.', ',') }}</th>
                                <th class="text-right">{{ numberFormat(data.totals.closing, 2, '.', ',') }}</th>
                                <!-- <th>&nbsp;</th> -->
                                <!-- <th class="text-right">{{ numberFormat(data.totals.value, 2, '.', ',') }}</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, i) in displayedRecords" :key="i">
                                <td>{{ i + 1 }}</td>
                                <!-- <td>{{ item.file_no??'-' }}</td>
                                <td>{{ item.lc_contract_no??'-' }}</td> -->
                                <td>{{ item.b_shortname??'-' }}</td>
                                <td>{{ item.stl_no??'-' }}</td>
                                <td>{{ item.order_code??'-' }}</td>
                                <td>{{ item.clr_name }}</td>
                                <td>{{ item.art_name }}</td>
                                <td>{{ item.item_name }}</td>
                                <td>{{ item.order_delivery_date??'-' }}</td>
                                <!-- <td class="text-right">{{ numberFormat(item.precosting, 2, '.', ',') }}</td>
                                <td class="text-right">{{ numberFormat(item.booking, 2, '.', ',') }}</td>
                                <td class="text-right">{{ numberFormat(item.pi_qty, 2, '.', ',') }}</td> -->
                                <td class="text-right">{{ numberFormat(item.opening, 2, '.', ',') }}</td>
                                <td class="text-right">{{ numberFormat(item.received, 2, '.', ',') }}</td>
                                <td class="text-right">{{ numberFormat(item.received_from_others, 2, '.', ',') }}</td>
                                <td class="text-right">{{ numberFormat(item.receive_from, 2, '.', ',') }}</td>
                                <td class="text-right">{{ numberFormat(item.transfer_to, 2, '.', ',') }}</td>
                                <td class="text-right">{{ numberFormat(item.issue, 2, '.', ',') }}</td>
                                <td class="text-right">{{ numberFormat(item.disposal, 2, '.', ',') }}</td>
                                <td class="text-right">{{ numberFormat(item.closing, 2, '.', ',') }}</td>
                                <!-- <td class="text-right">{{ item.order_id + '-' + item.clr_id+ '-' + item.art_id+ '-' + item.item_id }}</td> -->
                                <!-- <td class="text-right">{{ item.rate??0 }}</td> -->
                                <!-- <td class="text-right">{{ numberFormat(item.value, 2, '.', ',') }}</td> -->
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>
</template>

<script>
    import * as XLSX from "xlsx";
    
    export default {
        name: "FabricTransactionReport",
        props: ['data', 'fields'],
        data() {
            return {
                allRecords: [], // Will be frozen after fetch
                displayedRecords: [], // Subset of records to render
                isLoading: true,
                chunkSize: 200, // Adjust based on testing (e.g., 200-1000)
                currentIndex: 0
            }
        },
        created() {
            this.allRecords = Object.freeze(this.data.data);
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
            printFunction() {
                let printWindow = window.open("", "PRINT", "height=600,width=800");

                var base_url = window.location.origin;
                var css = "";
                var bootstrap = base_url + "/assets/css/bootstrap-5-2-0.css";

                var myStylesLocation =
                    base_url + "/assets/css/print/merch/reports.css";

                $.ajax({
                    url: bootstrap,
                    type: "POST",
                    async: false,
                }).done(function (data) {
                    css += data;
                });

                $.ajax({
                    url: myStylesLocation,
                    type: "POST",
                    async: false,
                }).done(function (data) {
                    css += data;
                });

                printWindow.document.write(
                    "<html><head><title>" + document.title + "</title>"
                );
                printWindow.document.write(
                    '<style type="text/css">' + css + "</style>"
                );

                printWindow.document.write("</head><body >");
                //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
                // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
                printWindow.document.write(
                    document.getElementById("printArea").innerHTML
                );
                printWindow.document.write("</body></html>");

                printWindow.document.close(); // IE >= 10
                printWindow.focus(); //  IE >= 10*/

                printWindow.print();
                printWindow.close();

                return true;
            },
            exportTableToExcel() {
                this.$nextTick(() => {
                    const table = document.getElementById("printArea");
                    if (!table) return alert("Table not found!");

                    // Proper Excel HTML format (fully supported)
                    const html = `
                    <html xmlns:o="urn:schemas-microsoft-com:office:office"
                            xmlns:x="urn:schemas-microsoft-com:office:excel"
                            xmlns="http://www.w3.org/TR/REC-html40">
                    <head>
                        <meta charset="UTF-8">
                        <!--[if gte mso 9]>
                        <xml>
                        <x:ExcelWorkbook>
                            <x:ExcelWorksheets>
                            <x:ExcelWorksheet>
                                <x:Name>Sheet1</x:Name>
                                <x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions>
                            </x:ExcelWorksheet>
                            </x:ExcelWorksheets>
                        </x:ExcelWorkbook>
                        </xml>
                        <![endif]-->
                    </head>
                    <body>
                        ${table.outerHTML}
                    </body>
                    </html>
                    `;

                    // Create Blob and trigger download
                    const blob = new Blob([html], { type: "application/vnd.ms-excel" });
                    const url = URL.createObjectURL(blob);

                    const a = document.createElement("a");
                    a.href = url;
                    a.download = "fabric-transaction-report.xls"; // can also use .html
                    document.body.appendChild(a);
                    a.click();

                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                });
            },

            excelDownload() {
                const wb = XLSX.utils.book_new();

                // Table headers
                const headers = [
                    "Serial","Buyer","Style","Order","Color","Article","Item","Ex Fty Date",
                    "Opening","Received","Received From Other","Receive (Via Transfer)","Transfer (to Other Unit)","Issue","Disposal","Closing"
                ];

                const wsData = [headers];

                // Add total row first (optional, like your table)
                wsData.push([
                    "", "", "", "", "", "", "", "Total",
                    this.data.totals.opening,
                    this.data.totals.received,
                    this.data.totals.received_from_others,
                    this.data.totals.receive_from,
                    this.data.totals.transfer_to,
                    this.data.totals.issue,
                    this.data.totals.disposal,
                    this.data.totals.closing
                ]);

                // Flatten allRecords (item.invoices) for Excel
                this.data.data.forEach((item, i) => {
                    wsData.push([
                        i + 1,                      
                        item.b_shortname,                    
                        item.stl_no,                    
                        item.order_code,                 
                        item.clr_name,                   
                        item.art_name,                  
                        item.item_name,                 
                        item.order_delivery_date,              
                        item.opening,           
                        item.received,               
                        item.received_from_others,                     
                        item.receive_from,                     
                        item.transfer_to,                     
                        item.issue,                
                        item.disposal,                
                        item.closing,
                        // item.order_id + '-' + item.clr_id + '-' + item.art_id + '-' + item.item_id
                    ]);
                });

                // Convert array to worksheet
                const ws = XLSX.utils.aoa_to_sheet(wsData);

                // Add styling to header row (bold, center-aligned, teal background to match screenshot)
                for (let col = 0; col < headers.length; col++) {
                    const headerCellAddr = XLSX.utils.encode_cell({ r: 0, c: col });
                    if (ws[headerCellAddr]) {
                        ws[headerCellAddr].s = {
                            font: { bold: true },
                            alignment: { horizontal: 'center', vertical: 'center' },
                            fill: { patternType: 'solid', fgColor: { rgb: "FF00BCD4" } } // Teal/cyan background (ARGB format, matching screenshot)
                        };
                    }
                }

                // Add styling to total row (bold, right-aligned for numbers, no background fill to match white in screenshot)
                for (let col = 0; col < headers.length; col++) {
                    const totalCellAddr = XLSX.utils.encode_cell({ r: 1, c: col });
                    if (ws[totalCellAddr] && ws[totalCellAddr].v !== "") {
                        ws[totalCellAddr].s = {
                            font: { bold: true },
                            alignment: { horizontal: (col >= 8 ? 'right' : 'left'), vertical: 'center' } // Right-align numbers, left for "Total"
                        };
                    }
                }

                // Optional: Auto-adjust column widths based on content
                const colWidths = headers.map((_, col) => {
                    let maxWidth = 10; // Minimum width
                    for (let row = 0; row < wsData.length; row++) {
                        const cellValue = wsData[row][col] ? wsData[row][col].toString() : '';
                        maxWidth = Math.max(maxWidth, cellValue.length + 2); // Add padding
                    }
                    return { wch: maxWidth };
                });
                ws['!cols'] = colWidths;

                // Append worksheet to workbook
                XLSX.utils.book_append_sheet(wb, ws, "Fabric Transaction Report");

                // Export Excel
                XLSX.writeFile(wb, "fabric-transaction-report.xlsx");
            },

            // excelDownload() {
            //     const wb = XLSX.utils.book_new();

            //     // Table headers
            //     const headers = [
            //         "Serial","Buyer","Style","Order","Color","Article","Item","Ex Fty Date",
            //         "Opening","Received","Received From Other","Issue","Closing"
            //     ];

            //     const wsData = [headers];

            //     // Add total row first (optional, like your table)
            //     wsData.push([
            //         "", "", "", "", "", "", "", "Total",
            //         this.data.totals.opening,
            //         this.data.totals.received,
            //         this.data.totals.received_from_others,
            //         this.data.totals.issue,
            //         this.data.totals.closing
            //     ]);

            //     // Flatten allRecords (item.invoices) for Excel
            //     this.data.data.forEach((item, i) => {
            //         wsData.push([
            //             i + 1,                      
            //             item.b_shortname,                    
            //             item.stl_no,                    
            //             item.order_code,                 
            //             item.clr_name,                   
            //             item.art_name,                  
            //             item.item_name,                 
            //             item.order_delivery_date,              
            //             item.opening,           
            //             item.received,               
            //             item.received_from_others,                     
            //             item.issue,                
            //             item.closing
            //         ]);
            //     });

            //     // Convert array to worksheet
            //     const ws = XLSX.utils.aoa_to_sheet(wsData);

            //     // Append worksheet to workbook
            //     XLSX.utils.book_append_sheet(wb, ws, "Fabric Transaction Report");

            //     // Export Excel
            //     XLSX.writeFile(wb, "fabric-transaction-report.xlsx");
            // },
        }
    }
</script>