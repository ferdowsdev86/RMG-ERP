<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-4 text-left d-flex py-0 align-items-center">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                Log Details
                            </h5>
                        </div>
                        <div class="col-md-8 text-right d-flex py-0">
                            <div class="col">
                                <div class="form-group mb-0 has-float-label">
                                    <input type="date" v-model="search.from_date"
                                        class="form-control"
                                        id="from_date"
                                        readonly
                                    />
                                    <label for="from_date">From Expected Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group mb-0 has-float-label">
                                    <input type="date" v-model="search.to_date"
                                        class="form-control"
                                        id="to_date"
                                        readonly
                                    />
                                    <label for="to_date">To Expected Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group mb-0 has-float-label">
                                    <v-select
                                        v-model="search.log_date_id"
                                        :options="log_dates" id="log_date"
                                        label="snap_date"
                                        :reduce="(dt) => dt.id"
                                        placeholder="Choose Log Date..."
                                    ></v-select>
                                    <label for="log_date">Log Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary"
                                    @click="logFilter()" :disabled="btnLoader"
                                >
                                    <i :class="btnLoader ? 'fa fa-spinner fa-spin' : 'fa fa-search'"></i> Generate
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-body" id="printNotReceivedData">
                    <template  v-if="Object.keys(report_data).length">
                         <table class="table table-sm table-bordered" style="width: 50%;margin: auto;">
                            <thead>
                                <tr class="text-center">
                                    <th>Log Date</th>
                                    <th>Month</th>
                                    <th class="table-info">Previous Total ($)</th>
                                    <th class="table-success">Current Total ($)</th>
                                    <th class="table-warning">Difference ($)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                 <tr  class="text-center" v-for="(month,i) in report_data.month_wise_data" :key="i">
                                    <th>{{ month.snap_date }}</th>
                                    <th>{{ month.month+'-'+month.year }}</th>
                                    <th><span>$</span>{{ numberFormat(month.total_prev_value,2) }} ({{ toMillion(month.total_prev_value) }}M)</th>
                                    <th><span>$</span>{{ numberFormat(month.total_current_value,2) }} ({{ toMillion(month.total_current_value) }}M)</th>
                                    <th  :class="Number(month.total_difference) < 0 ? 'text-danger' : ''"><span>$</span>{{ numberFormat(Math.abs(month.total_difference),2) }} ({{ numberFormat(Math.abs(toMillion(month.total_current_value)-toMillion(month.total_prev_value)),2) }}M)</th>
                                    <th><span :class="month.total_status === 'Increase' ? 'badge badge-success' : month.total_status === 'Decrease' ? 'badge badge-danger' : 'badge badge-warning'">{{ month.total_status}}</span></th>
                                </tr>
                            </tbody>
                        </table>
                        <div class="row px-5 mt-3 border mx-5">
                            <div class="col-md-12"  v-for="(month,i) in report_data.month_wise_data" :key="`${i}_summary`">
                                <div class="py-2 font-weight-bold text-center">{{ month.month+'-'+month.year }} Summary</div>
                                <div class="pt-0 pb-2">
                                    <table class="table-bordered table-sm" style="margin: 0 auto;width: auto;">
                                        <thead>
                                            <tr class="text-center">
                                                <th rowspan="2">Stage</th>
                                                <th rowspan="2">Total Qty</th>
                                                <th rowspan="2">Total Value ($)</th>
                                                <th>Months</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(stage,i) in month.all_stage_summary">
                                                <template v-if="Number(stage.qty) > 0">
                                                    <tr class="font-weight-bold">
                                                        <td>{{ i }}</td>
                                                        <td class="text-center">{{ stage.qty }}</td>
                                                        <td class="text-center">{{ stage.value }}</td>
                                                        <td>
                                                            <template v-if="stage.month_summary.length > 0">
                                                                <table class="table table-bordered table-sm w-100" style="width: auto;margin: 0 auto;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td v-for="(sum,month) in stage.month_summary" :key="month" class="text-center" colspan="2">{{ sum.month }}</td>
                                                                        </tr>
                                                                    
                                                                        <tr class="text-center">
                                                                            <template v-for="(sum,month) in stage.month_summary">
                                                                            <td>Qty</td>
                                                                            <td>Value ($)</td>
                                                                            </template>
                                                                        </tr>
                                                                        <tr class="text-center">
                                                                            <template v-for="(sum,month) in stage.month_summary">
                                                                            <td>{{ sum.qty }}</td>
                                                                            <td>{{ sum.value }}</td>
                                                                            </template>
                                                                        </tr>
                                                                        
                                                                        
                                                                    </tbody>
                                                                </table>
                                                            </template>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="card mb-3 booking-card border-dashed mt-3" >

                            <div class="card-body pt-0 pb-2">
                                <div class="col-md-12 text-right">
                                     <button @click="downloadExcel()"
                                                type="button"
                                                class="btn btn-sm btn-success hidden-print"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                style="font-size: 14px"
                                            >
                                                <i class="fa fa-file-excel-o"></i>
                                            </button>
                                </div>
                                <div class="col-md-12 p-0 my-scroll" style="max-height: 500px;">
                                    <table class="table table-sm table-bordered po-table">
                                        <thead>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Unit</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">File No</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">As Unit</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Contract No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Country</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Export Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Short Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Excess Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Stage</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             <template v-if="Object.values(report_data.remove_stage).length">
                                                <tr><td colspan="24" class="table-danger"><b>Drop</b></td></tr>
                                                <tr v-for="(po,j) in report_data.remove_stage" :key="`invoice_${j}`">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ j+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.short_qty || 0 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.selling_fob }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ parseFloat(po.value).toFixed(2) }} </td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :title="`Old Ex-Fty: ${po.old_po_ex_fty}`">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_receivable_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.current_receivable_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage_status }}</td>
                                                </tr>
                                            </template>
                                            <template v-if="Object.values(report_data.all_stage_added).length">
                                                <template v-for="(stage,i) in report_data.all_stage_added">

                                                <tr><td colspan="24" :class="i==='Early' ? 'table-info' : (i==='New' ? 'table-success' : 'table-warning')"><b>{{ i }} Receivable</b></td></tr>
                                                <tr v-for="(po,j) in stage" :key="`invoice_${i}_${j}`">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ j+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.short_qty || 0 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.selling_fob }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ parseFloat(po.value).toFixed(2) }} </td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_receivable_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.current_receivable_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage_status }}</td>
                                                </tr>
                                                </template>
                                            </template>
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div> -->



                       
                    </template>
                    
                       
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from "moment";
import XLSX from "xlsx-js-style";
export default {
    name: "MonthlyReceivableLogComparison",
    props:['fields','resultData'],
    data() {
        return {
            btnLoader:false,
            order_stage_expand:false,
            po_stage_expand:false,
            inv_stage_expand:false,
            bl_stage_expand:false,
            rcv_stage_expand:false,
            order_po_stage:false,
            inv_bl_rim_stage:false,
            inv_bl_rim_stage_expand:false,
            order_po_stage_expand:false,
            search:{
                from_date:null,
                to_date:null,
                log_date_id:null,
            },
            report_data:{},
            log_dates:[],
            stages:{
                'order_stage': 'Order',
                'po_stage': 'PO',
                'inv_stage': 'Invoice',
                'bl_stage': 'BL',
                'rim_stage': 'Received',
                'courier_stage': 'Courier',
            }
        };
    },
    methods: {
        toMillion(value, decimals = 2)
        {
            if (!value) return '0.00' + suffix;
            return (value / 1000000).toFixed(decimals);
        },
        async fetchLogDates()
        {
            await axios
                .get("/commercial/management-reports/monthly-receivable-log-dates", {params:this.search})
                .then((res) => {
                    this.log_dates = res.data;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        logFilter()
        {
            if(this.btnLoader) return;
            if(!this.search.log_date_id)
            {
                $.notify("Please select log date","warning");
                return;
            }
            this.report_data = {};
            this.btnLoader = true;
            this.order_po_stage =false;
            this.inv_bl_rim_stage =false;
            this.inv_bl_rim_stage_expand =false;
            this.order_po_stage_expand =false;
            axios
                .post("/commercial/management-reports/monthly-receivable-log-data", {
                    from_date:this.search.from_date,
                    to_date:this.search.to_date,
                    log_date_id:this.search.log_date_id,
                    details_data: this.resultData.details_data,
                    master_data: this.resultData.master_data,
                    po_confirm_data: this.resultData.po_confirm_data,
                    summary: this.resultData.summary,
                })
                .then((res) => {
                    this.btnLoader = false;
                    this.report_data = res.data;
                })
                .catch((error) => {
                    this.btnLoader = false;
                    console.log(error);
                });
        },
        numberFormat(value,decimal=0,locale = 'en-IN') {
            if (value === null || value === undefined || isNaN(value)) return '';
            return new Intl.NumberFormat(locale, {minimumFractionDigits: decimal}).format(value); // optional custom symbol
        },
        downloadExcel(){

    const wb = XLSX.utils.book_new();
    const wsData = [];
    const merges = [];

    const headers = [
        "SL","Unit","Buyer","Bank","File No","As Unit","Contract No",
        "Order No","PO No","Country","PO Qty","Export Qty","Short Qty",
        "Excess Qty","Price","Value","PO Ex-Fty Date","Prev Expected Date",
        "Current Expected Date","BL Date","RDT","Invoice No","Buyer Ageing","Stage"
    ];

    wsData.push(headers);

    let rowIndex = 1;

    /* ---------- DROP SECTION ---------- */

    if(this.report_data.remove_stage?.length){

        wsData.push(Array(headers.length).fill(""));
        wsData[rowIndex][0] = "Drop";

        merges.push({s:{r:rowIndex,c:0},e:{r:rowIndex,c:headers.length-1}});
        rowIndex++;

        this.report_data.remove_stage.forEach((po,i)=>{

            wsData.push([
                i+1,
                po.unit,
                po.buyer,
                po.bank,
                po.file_no,
                po.file_unit,
                po.contract_no,
                po.order_code,
                po.po_no,
                po.cnt_name,
                Number(po.actual_po_qty),
                Number(po.po_qty),
                Number(po.short_qty || 0),
                Number(po.po_qty),
                Number(po.selling_fob),
                Number(po.value),
                po.po_ex_fty,
                po.actual_receivable_date,
                po.current_receivable_date,
                po.bl_date,
                po.rdt,
                po.invoice_no,
                po.buyer_ageing,
                po.stage_status
            ]);

            rowIndex++;

        });

    }

    /* ---------- STAGE SECTIONS ---------- */

    Object.entries(this.report_data.all_stage_added || {}).forEach(([stage,data])=>{

        wsData.push(Array(headers.length).fill(""));
        wsData[rowIndex][0] = `${stage} Receivable`;

        merges.push({s:{r:rowIndex,c:0},e:{r:rowIndex,c:headers.length-1}});
        rowIndex++;

        data.forEach((po,i)=>{

            wsData.push([
                i+1,
                po.unit,
                po.buyer,
                po.bank,
                po.file_no,
                po.file_unit,
                po.contract_no,
                po.order_code,
                po.po_no,
                po.cnt_name,
                Number(po.actual_po_qty),
                Number(po.po_qty),
                Number(po.short_qty || 0),
                Number(po.po_qty),
                Number(po.selling_fob),
                Number(po.value),
                po.po_ex_fty,
                po.actual_receivable_date,
                po.current_receivable_date,
                po.bl_date,
                po.rdt,
                po.invoice_no,
                po.buyer_ageing,
                po.stage_status
            ]);

            rowIndex++;

        });

    });

    const ws = XLSX.utils.aoa_to_sheet(wsData);

    ws["!merges"] = merges;

    /* ---------- AUTO FILTER ---------- */

    ws["!autofilter"] = { ref:`A1:X1` };

    /* ---------- FREEZE HEADER ---------- */

    ws["!freeze"] = { xSplit:0, ySplit:1 };

    /* ---------- STYLES ---------- */

    const border = {
        top:{style:"thin",color:{rgb:"000000"}},
        bottom:{style:"thin",color:{rgb:"000000"}},
        left:{style:"thin",color:{rgb:"000000"}},
        right:{style:"thin",color:{rgb:"000000"}}
    };

    const headerStyle = {
        font:{bold:true,color:{rgb:"FFFFFF"}},
        fill:{fgColor:{rgb:"089BAB"}},
        alignment:{horizontal:"center",vertical:"center"},
        border
    };

    const dropStyle = {
        font:{bold:true},
        fill:{fgColor:{rgb:"FFEBEE"}},
        alignment:{horizontal:"center"},
        border
    };

    const earlyStyle = {
        font:{bold:true},
        fill:{fgColor:{rgb:"C0FAFF"}},
        alignment:{horizontal:"center"},
        border
    };

    const newStyle = {
        font:{bold:true},
        fill:{fgColor:{rgb:"D7F3E3"}},
        alignment:{horizontal:"center"},
        border
    };

    const delayStyle = {
        font:{bold:true},
        fill:{fgColor:{rgb:"FFFACC"}},
        alignment:{horizontal:"center"},
        border
    };

    const range = XLSX.utils.decode_range(ws["!ref"]);

    for(let r=0;r<=range.e.r;r++){

        for(let c=0;c<=range.e.c;c++){

            const ref = XLSX.utils.encode_cell({r,c});
            let cell = ws[ref];

            /* ensure cell exists so border applies */
            if(!cell){
                ws[ref] = {t:"s",v:""};
                cell = ws[ref];
            }

            /* HEADER */

            if(r===0){
                cell.s = headerStyle;
                continue;
            }

            /* STAGE ROW */

            if(c===0 && typeof cell.v==="string" && (cell.v.includes("Receivable") || cell.v==="Drop")){

                let style = dropStyle;

                if(cell.v.includes("Early")) style = earlyStyle;
                else if(cell.v.includes("New")) style = newStyle;
                else if(cell.v.includes("Delay")) style = delayStyle;

                for(let col=0;col<=range.e.c;col++){

                    const stageCellRef = XLSX.utils.encode_cell({r,c:col});
                    let stageCell = ws[stageCellRef];

                    if(!stageCell){
                        ws[stageCellRef] = {t:"s",v:""};
                        stageCell = ws[stageCellRef];
                    }

                    stageCell.s = style;
                }

                break;
            }

            /* SL COLUMN */

            if(c===0){
                cell.s = {alignment:{horizontal:"center"},border};
                continue;
            }

            /* NUMBERS */

            if(typeof cell.v==="number"){
                cell.t="n";
                cell.z="#,##0.00";
                cell.s={alignment:{horizontal:"right"},border};
            }
            else{
                cell.s={alignment:{horizontal:"left"},border};
            }

        }

    }

    /* ---------- COLUMN WIDTH ---------- */

    ws["!cols"] = headers.map(()=>({wch:14}));

    XLSX.utils.book_append_sheet(wb,ws,"Receivable Report");

    XLSX.writeFile(wb,"Receivable_Log_Report.xlsx");
}
    },
    created()  {
        this.search.from_date = this.fields.from_date;
        this.search.to_date   = this.fields.to_date;
        this.fetchLogDates();
    },
}
</script>

<style scoped>
  .sticky-head2{
    position: sticky;
    top:30px;
    z-index: 999;
    background: white;
  }
  .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.table-success {
    background-color: #c7eed8;
}
.po-table th,.po-table td{white-space: nowrap;}
.border-dashed {
  border: 1px dashed #d8d8d8 !important;
}
.border-bottom-dashed{
  border-bottom: 1px dashed #d8d8d8 !important;
}

.border-top-dashed{
  border-top: 1px dashed #d8d8d8 !important;
}
.card-header{
  background: #fff;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
}
.booking-card {
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
.fade-enter-active,
.fade-leave-active {
  transition: all 0.3s ease;
}
.fade-enter,
.fade-leave-to {
  opacity: 0;
  max-height: 0;
}
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
.summary-info {
  font-size: 0.9rem;
}

@media (max-width: 768px) {
  .summary-info span {
    display: block;
    margin-right: 0 !important;
    margin-bottom: 2px;
  }
}
.table-info{
    background: #c0faff !important;
}
.table-warning{
    background: #fffacc !important;;
}
</style>
