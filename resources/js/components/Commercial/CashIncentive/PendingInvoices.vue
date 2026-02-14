<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
              <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
                  <div class="modal-content">
                      <div class="modal-header">
                          <div class="row">
                              <div class="col-md-8 text-left d-flex">
                                  <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                      <i class="las la-chevron-left"></i>
                                  </a>
                                  <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Pending Invoice List</h5>
                              </div>
                              <div class="col-md-4 text-right">
                                <button class="btn btn-success" @click="downloadExcel"><i class="fa fa-file-excel-o"></i></button>

                              </div>
                          </div>

                      </div>
                      <div class="modal-body">
                           <div class="tabs-wrapper">

                                <!-- Left Arrow -->
                                <button class="arrow left" @click="scrollLeft">
                                    <i class="fa fa-chevron-circle-left"></i>
                                </button>

                                <!-- Scrollable Tabs -->
                                <div class="tabs-scroll" ref="tabScroll" @wheel.prevent="onWheel">
                                    <div
                                    v-for="(tab, i) in item"
                                    :key="i"
                                    :class="['tab-item', { active: active === i }]"
                                    @click="active = i"
                                    >
                                    {{ i }} <span class="badge badge-danger">{{ Object.values(tab).length }}</span>
                                    </div>
                                </div>

                                <!-- Right Arrow -->
                                <button class="arrow right" @click="scrollRight">
                                    <i class="fa fa-chevron-circle-right"></i>
                                </button>

                            </div>


                            <div class="tab-content">
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm w-100" border="1">
                                        <thead>
                                            <tr class="text-center sticky-head">
                                                <th class="bg-primary">SL</th>
                                                <th class="bg-primary">Unit</th>
                                                <th class="bg-primary">Bank</th>
                                                <th class="bg-primary">File No.</th>
                                                <th class="bg-primary">Buyer</th>
                                                <th class="bg-primary">Exp No.</th>
                                                <th class="bg-primary">Contract No.</th>
                                                <th class="bg-primary">Country</th>
                                                <th class="bg-primary">Invoice No.</th>
                                                <th class="bg-primary">Invoice Value ($)</th>
                                                <th class="bg-primary">Realization Value ($)</th>
                                                <th class="bg-primary">Fread Value ($)</th>
                                                <th class="bg-primary">Insurance Value ($)</th>
                                                <th class="bg-primary">Realization Date</th>
                                                <th class="bg-primary">Shipment Date</th>
                                                <th class="bg-primary">Net FOB Value ($)</th>
                                                <th class="bg-primary">Tenor</th>
                                                <th class="bg-primary">Cash Incentive %</th>
                                                <th class="bg-primary">Incentive Amount ($)</th>
                                               
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(record,i) in item[active]">
                                            <tr v-for="(inv,j) in Object.values(record)" :key="`${i+'_'+j}`">
                                                <td v-if="j===0" :rowspan="Object.values(record).length" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ i+1 }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.unit }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.bank }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.file_no }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.buyer }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.exp_no }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.elc_no }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.country }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.invoice_no }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.invoice_value }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.rim_value }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.fread_amount }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.insurance_amount }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.rdt }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.vsl_sail }}</td>
                                                <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ parseFloat(inv.net_fob_value).toFixed(2)  }}</td>
                                                <td v-if="j===0" class="text-danger" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.tenor_days  }}</td>
                                            
                                                <td style="text-align: center;">{{ inv.incentive_type }}</td>
                                                <td style="text-align: right;">{{ parseFloat(inv.incentive_value).toFixed(2) }}</td>
                                                
                                            </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                      </div>
                  </div>
              </div>
          </div>
  </template>

<script>
import XLSX from "xlsx-js-style";
export default {
    name:"PendingInvoices",
    props:['item'],
    data(){
        return {
            active: null,
        }
    },
    created(){
        this.active = Object.keys(this.item)[0];
    },
    methods: {
        onWheel(e) {
            this.$refs.tabScroll.scrollLeft += e.deltaY;
        },
        scrollLeft() {
            this.$refs.tabScroll.scrollLeft -= 100;
        },
        scrollRight() {
            this.$refs.tabScroll.scrollLeft += 100;
        },
        downloadExcel() {
            const wb = XLSX.utils.book_new();

            const header = [
                "SL","Unit","Bank","File No","Buyer","Exp No","Contract No.","Country","Invoice No",
                "Invoice Value","Realization Value","Freight","Insurance",
                "Realization Date","Shipment Date","Net FOB","Tenor","Incentive %","Incentive Amount"
            ];

            const headerStyle = {
                font: { bold: true, color: { rgb: "FFFFFF" }},
                fill: { fgColor: { rgb: "1F4E78" }},
                alignment: { horizontal: "center", vertical: "center" },
                border: {
                top: { style: "thin" },
                bottom: { style: "thin" },
                left: { style: "thin" },
                right: { style: "thin" }
                }
            };

            Object.entries(this.item).forEach(([fileNo, tabData]) => {
                const sheetData = [];
                sheetData.push(header);

                // build rows
                tabData.forEach((record, i) => {
                Object.values(record).forEach(inv => {
                    sheetData.push([
                    i + 1,
                    inv.unit,
                    inv.bank,
                    inv.file_no,
                    inv.buyer,
                    inv.exp_no,
                    inv.elc_no,
                    inv.country,
                    inv.invoice_no,
                    inv.invoice_value,
                    inv.rim_value,
                    inv.fread_amount,
                    inv.insurance_amount,
                    inv.rdt,
                    inv.vsl_sail,
                    Number(inv.net_fob_value).toFixed(2),
                    inv.tenor_days,
                    inv.incentive_type,
                    Number(inv.incentive_value).toFixed(2)
                    ]);
                });
                });

                const ws = XLSX.utils.aoa_to_sheet(sheetData);

                // style header row
                const range = XLSX.utils.decode_range(ws["!ref"]);
                for (let C = range.s.c; C <= range.e.c; C++) {
                const cell = ws[XLSX.utils.encode_cell({ r: 0, c: C })];
                if (cell) cell.s = headerStyle;
                }

                // Excel sheet name rules: max 31 chars + no special chars
                const safeSheetName = fileNo.replace(/[\/\\\?\*\[\]]/g, "").substring(0, 31);

                XLSX.utils.book_append_sheet(wb, ws, safeSheetName || `Sheet`);
            });

            XLSX.writeFile(wb, "AllTabsReport.xlsx");
            }
    },


}
</script>

  <style scoped>
  .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
  }
  table {
      margin:0 !important;
      color: black !important;
  }
  .table-bordered{
      border: 0px !important;
  }
  .table-bordered th, .table-bordered td{
      border: 1px solid black;
  }
  .vertical-align-top{vertical-align: top;}

.tabs-wrapper {
  position: relative;
  width: 100%;
  margin: 0 auto;
}

.tabs-scroll {
  display: flex;
  justify-content: space-between;
  overflow-x: auto;
  white-space: nowrap;
  scrollbar-width: none;
}

.tabs-scroll::-webkit-scrollbar {
  display: none;
}

/* Tabs */
.tab-item {
  padding: 5px 10px !important;
margin-right: 8px;
border: 1px solid #0cafc1;
border-radius: 0px;
cursor: pointer;
}

.tab-item.active {
  background: #089bab;
  color: white;
}

/* Arrows Positioned inside tab bar */
.arrow {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  height: 34px;
  width: 25px;
  border: none;
  border-radius: 0;
  background: white;
  box-shadow: 0 0 5px rgba(0,0,0,.2);
  cursor: pointer;
}

.left { left: -18px; }
.right { right: -18px; }

/* Content below, separate */
.tab-content {
  margin-top: 20px;
}

  </style>
