<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.invoice_no}} Invoice Details</h5>
                            </div>
                            <div class="col-md-4 text-right">

                            </div>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col form-horizontal">
                                <div class="row">
                                    <div class="col-md-10">
                                        <ul class="nav nav-pills mb-2 mt-2 d-flex" id="pills-tab" role="tablist">
                                            <li class="nav-item">
                                                <a data-toggle="tab" @click="active_report = 'printPLArea'" class="amend-active-tav nav-link active" role="tab" aria-controls="home" aria-selected="true" href="#tab_pl">PL</a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-toggle="tab" @click="active_report = 'printBCArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_bc">BC</a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-toggle="tab" @click="active_report = 'printDCArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_dc">DC</a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-toggle="tab" @click="active_report = 'printMCDArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_mcd">MCD</a>
                                            </li>
                                            <li class="nav-item">
                                                <a data-toggle="tab" @click="active_report = 'printCWMArea'" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true" href="#tab_cwm">CWM</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-2 text-right" style="padding-top: 25px;">
                                        <button
                                                type="button"
                                                class="btn btn-sm btn-primary hidden-print mr-3"
                                                @click="printReport()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Print Report"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-print"></i>
                                            </button>
                                        <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/excel`"
                                                target="_blank"
                                                class="btn btn-sm btn-info hidden-print"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                style="font-size: 14px"
                                            >
                                                <i class="fa fa-file-excel-o"></i>
                                            </a>
                                    </div>
                                </div>

                                <hr />
                                <div class="tabbable">
                                    <div class="tab-content no-border">
                                        <div id="tab_pl" class="tab-pane in active">
                                            <div style="width:100%" id="printPLArea" >
                                                <table class="table table-bordered custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="100%" colspan="2" style="text-transform:uppercase;text-align:center;position:relative;">
                                                                <h3 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size: 16px;">PACKING LIST</h3>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="100%" colspan="2" style="text-transform:uppercase;text-align:center;position:relative;">
                                                                <h4 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:15px;">MANUFACTURER'S NAME AND ADDRESS: {{ item.hr_unit_name }}</h4>
                                                                <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:12px;">{{ item.hr_unit_address }}</h5>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="30%" rowspan="2" style="vertical-align: top !important;padding:5px;"><b style="float: left;">S/C NO.:  {{ item.lc_contract_no }}</b><b style="float: right;">DATE: {{ item.contract_issue_date }}</b></td>
                                                            <td width="50%" style="padding:5px;"><b style="float: left;">INV NO.: {{ item.invoice_no }}</b><b style="float:right;">DATE: {{ item.invoice_date }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td width="50%" style="padding:5px;"><b style="float: left;">EXP NO.: {{ item.exp_no }}</b><b style="float: right;">DATE: {{ item.exp_date }}</b></td>
                                                        </tr>

                                                        <tr>
                                                            <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom: 1px solid white;padding:5px;">
                                                                <p style="text-decoration:underline;text-decoration-thickness: 1.2px;"><b>MARKS &amp; Number:</b></p>
                                                                <p style="margin:0;">VENDOR #</p>
                                                                <p style="margin:0;">PRODUCT ID</p>
                                                                <p style="margin:0;">MEAS : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; INCH</p>
                                                                <p style="margin:0;">G. W. : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; KGS</p>
                                                                <p style="margin:0;">N. W. : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; KGS</p>
                                                                <p style="margin:0;">CARTON COUNT : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; OF</p>
                                                                <p style="margin:0;">P.O. # :</p>
                                                                <p style="margin:0;">STYLE :</p>
                                                                <p style="margin:0;">COLOR :</p>
                                                                <p style="margin:0;">SIZE :</p>
                                                                <p style="margin:0;">QUANTITY : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; PCS</p>
                                                                <p style="margin:0;">MADE IN BANGLADESH</p>

                                                            </td>
                                                            <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom: 1px solid white;padding:5px;">
                                                                <p style="margin:0;margin-bottom:2px;">
                                                                    <b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Applicant:</b>
                                                                </p>
                                                                <div style="margin:5px 0 0 0;" v-html="item.address" class="custom-address"></div>
                                                                <p style="margin:10px 0 0 0;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify: {{ Object.values(item.notify_party_contacts).length > 0 ? 1 : '' }}</b></p>
                                                                <div style="margin:5px 0 0 0;" v-html="item.np_address" class="custom-address"></div>
                                                                <template v-if="Object.values(item.notify_party_contacts).length > 0">
                                                                    <template v-for="(party,i) in item.notify_party_contacts">
                                                                        <p :key="i+'1'" style="margin:10px 0 0 0;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Notify: {{ Object.values(item.notify_party_contacts).length > 1 ? i+1 : 2 }}</b></p>
                                                                        <div style="margin:5px 0;" v-html="party.address" class="custom-address"  :key="i+'2'"></div>
                                                                    </template>
                                                                </template>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom:1px solid white;padding:5px;">


                                                            </td>
                                                            <td width="50%" style="text-transform:uppercase;vertical-align:top !important;border-bottom:1px solid white;padding:5px;">
                                                                <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Advising Bank:</b></p>
                                                                <p style="margin:0;"> {{ item.negotiating_bank }}</p>
                                                                <p v-html="item.lc_bank_branch_address"></p>

                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <table class="table table-bordered custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50%" style="vertical-align: top !important;padding:5px;">
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Port of Loading</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: {{ item.port_of_loading }}, Bangladesh</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Ultimate Destination</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: {{ item.port_name }}</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Inco Term</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: {{ item.incoterm }}</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Country Of Origin</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: Bangladesh</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">Freight</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: Collect</div>
                                                                </div>
                                                                <div style="width:100%;">
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">MID Code Number</div>
                                                                    <div style="width:50%;text-transform:uppercase;float: left;font-weight: bold;">: BDCUTEDG1612GAZ</div>
                                                                </div>
                                                            </td>
                                                            <td width="50%" class="valign-middle" style="vertical-align: middle !important;padding:5px;">
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">TTL GROSS WEIGHT</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">: {{ parseFloat(item.total_gross_weight).toFixed(2) }} KGS</div>
                                                                </div>
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">TTL NET WEIGHT</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">: {{ parseFloat(item.total_net_weight).toFixed(2) }} KGS</div>
                                                                </div>
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">TOTAL CBM</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">: {{ parseFloat(item.total_cbm).toFixed(2) }} CBM</div>
                                                                </div>
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">CTN MEASUREMENT</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;display: flex;">: <span v-html="item.ctn_measurement" style="margin-left: 2px;"></span></div>
                                                                </div>
                                                                <div style="width:100%;display: flex;justify-content: center;">
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;">CONTAINER #</div>
                                                                    <div style="width:40%;text-transform:uppercase;float: left;font-weight: bold;display: flex;">: </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <table class="table table-borderless custom-table" width="100%">
                                                    <tbody>
                                                        <tr>
                                                            <td width="50%" colspan="2" style="padding:5px;vertical-align: top;border-left: 1px solid black !important;border-right: 1px solid black !important;border-bottom: 1px solid black !important;"><b>DESCRIPTION OF GOODS</b></td>
                                                            <td width="10%"  style="padding:5px;text-align: center;border-right: 1px solid black !important;border-bottom: 1px solid black !important;"><b>QUANTITY<br>PCS</b></td>
                                                            <td width="7%" style="padding:5px;text-align: center;border-right: 1px solid black !important;border-bottom: 1px solid black !important;"><b>CTN<br>QTY</b></td>

                                                        </tr>
                                                        <template v-for="(group,i) in item.export_po_list">
                                                            <tr :key="i+'_1'"><td width="100%" colspan="4" style="padding:5px;border-left: 1px solid black !important;border-right: 1px solid black !important;">{{ group.description }}</td></tr>
                                                            <tr>
                                                                <td width="25%" style="padding:5px;border-left: 1px solid black !important;border-right: 1px solid white;text-align: center;"><b style="text-decoration: underline;">PO.NO.</b></td>
                                                                <td width="25%" style="padding:5px;border-right: 1px solid white;text-align: center;"><b style="text-decoration: underline;">STYLE NO.</b></td>
                                                                <td width="50%" colspan="2" style="padding:5px;border-right: 1px solid black !important;"></td>
                                                            </tr>
                                                            <tr v-for="(po,j) in group.po_list" :key="i+'_'+j">
                                                                <td width="25%" style="padding:3px 5px;border-left: 1px solid black !important;border-right: 1px solid white;text-align: center;"><b>{{ po.po_no }}</b></td>
                                                                <td width="25%" style="padding:3px 5px;border-right: 1px solid white;text-align: center;"><b>{{ po.stl_no }}</b></td>
                                                                <td width="25%" style="padding:3px 5px;border-right: 1px solid white;text-align: center;"><b>{{ po.qty }}</b></td>
                                                                <td width="25%" style="padding:3px 5px;border-right: 1px solid black !important;text-align: center;"><b>{{ po.ctn_qty }}</b></td>
                                                            </tr>
                                                            <tr><td colspan="4" style="border-bottom: 1px solid black !important;border-left: 1px solid black !important;border-right: 1px solid black !important;"></td></tr>
                                                        </template>
                                                            <tr>
                                                                <td width="50%" colspan="2" style="padding:5px;border: 1px solid black !important;border-right: 1px solid white;"><b>TOTAL</b></td>
                                                                <td width="25%" style="padding:5px;border: 1px solid black;border-right: 1px solid white;text-align: center;"><b>{{ parseInt(item.total_invoice_qty) }}</b></td>
                                                                <td width="25%" style="padding:5px;border: 1px solid black;text-align: center;border-right: 1px solid black !important;"><b>{{ parseInt(item.total_ctn_qty) }}</b></td>
                                                            </tr>
                                                    </tbody>
                                                </table>


                                            </div>
                                        </div>
                                        <div id="tab_bc" class="tab-pane">
                                            <div style="width:100%" id="printBCArea" ></div>
                                        </div>
                                        <div id="tab_dc" class="tab-pane">
                                            <div style="width:100%" id="printDCArea" ></div>
                                        </div>
                                        <div id="tab_mcd" class="tab-pane">
                                            <div style="width:100%" id="printMCDArea" ></div>
                                        </div>
                                        <div id="tab_cwm" class="tab-pane">
                                            <div style="width:100%" id="printCWMArea" ></div>
                                        </div>
                                    </div>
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
    name:"SanmarReportModal",
    props:['item'],
    data(){
        return {
            active_report:"printPLArea"
        }
    },
    created(){
        // console.log(this.item);
    },
    methods: {
        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/export-invoice.css",
                ],
            });
            print.render(document.getElementById(this.active_report));
        },
        excelDownloadReport(){
            var url =
                    "data:application/vnd.ms-excel," +
                    encodeURIComponent($("#printArea").html());
                location.href = url;
                return false;
        },
        number_format(num=0){
            num = parseFloat(num);
            return num.toLocaleString('en-IN');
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
.c-table td{
    white-space:nowrap;
}
</style>
