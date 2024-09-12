<template>
    <div>
        <div class="row" v-if="loader">

            <div class="col">
                <div class="panel">
                    <div class="panel-body pt-5">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else>
            <!-- Start :: Four Point Inspection Report (Arman) -->
            <div v-if="fields.report_type === 'four_point_inspection'">
                <div class="row" v-if="loader">
                    <div class="col">
                        <div class="panel">
                            <div class="panel-body pt-5">
                                <div class="pageload report-section-fixed">
                                    <div class="animationLoading">
                                        <div id="container-loader">
                                            <div id="one"></div>
                                            <div id="two"></div>
                                            <div id="three"></div>
                                        </div>
                                        <div id="four"></div>
                                        <div id="five"></div>
                                        <div id="six"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="row">
                    <div class="col-sm-12" id="printarea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">

                                    <table class="table table-borderless table-sm" style="width:100%">
                                        <tbody>
                                            <tr>
                                                <td width="25%">
                                                    <!-- <button
                                                    type="button"
                                                    class="btn btn-sm btn-warning hidden-print"
                                                    @click="printFourPointInspectionFunction()"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title=""
                                                    data-original-title="Print Report"
                                                    style="font-size: 14px"
                                                >
                                                    <i class="las la-print"></i>
                                                </button> -->
                                                <div class="row">
                                                    <div class="col">
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-warning hidden-print"
                                                            @click="printFourPointInspectionFunction()"
                                                            data-toggle="tooltip"
                                                            data-placement="top"
                                                            title=""
                                                            data-original-title="Print Report"
                                                            style="font-size: 14px"
                                                        >
                                                            <i class="las la-print"></i>
                                                        </button>

                                                    </div>
                                                    <div class="col hidden-print">
                                                        <label style="font-weight: 700; padding-top: 10px;" for="print_date">Print Date</label>
                                                    </div>

                                                    <div class="col hidden-print">
                                                        <input type="date" name="print_date" style="width: 150px;" class="form-control" v-model="getData.date" />
                                                    </div>

                                                    <div class="col hidden-print">
                                                        <label style="font-weight: 700; padding-top: 10px;" for="inspection_date">Inspection Date</label>
                                                    </div>

                                                    <div class="col hidden-print">
                                                        <input type="date" name="inspection_date" style="width: 150px;" class="form-control" v-model="getData.first_inspection_date" />
                                                    </div>
                                                </div>

                                                </td>
                                                <!-- <td width="50%" style="text-align:center;">
                                                    <h4 style="font-weight:bold;margin:0;">{{ resultData.hr_unit_name }}</h4>
                                                    <p style="margin:0;" class="small-text">Fabric Inspection Report | Date: {{ getData.date }}</p>
                                                </td> -->
                                                <td width="25%" style="text-align: right;">
                                                    <button
                                                        v-if="resultData.direct_status=='1' && resultData.inspection_result =='1'"
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="store_receive_pi_goods"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Store Received"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="ace-icon las la-boxes text-success"></i> Store Received
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <table class="table table-borderless table-sm mb-0 mt-0 pb-0 pt-0" style="width 100vw;">
                                        <tbody>
                                            <tr>
                                                <td colspan="2" rowspan="4" style="vertical-align: top;min-width: 200px; padding-top: 0; padding-bottom: 0;">
                                                    <h4 style="font-weight:bold;margin:0;">{{ resultData.hr_unit_name }}</h4>
                                                    <p style="margin:0;" class="small-text">Fabric Inspection Report | Printed Date: {{ getData.date }}</p>
                                                    <p style="margin:0;" class="small-text">Inspection Date: {{ getData.first_inspection_date }}</p>
                                                </td>
                                                <td colspan="2" rowspan="4" style="white-space: nowrap; padding-top: 0; padding-bottom: 0;">&nbsp;</td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">Challan No.</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ resultData.challan_no }}</td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-left: 10px; padding-top: 0; padding-bottom: 0;">Mill</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ resultData.sup_name }}</td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-left: 10px; padding-top: 0; padding-bottom: 0;">Total Rolls</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ resultData.total_rolls }} Rolls</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">Buyer</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ resultData.b_shortname }}</td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-left: 10px; padding-top: 0; padding-bottom: 0;">Style No.</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ getData.styles }}</td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-left: 10px; padding-top: 0; padding-bottom: 0;">Total Yds</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ resultData.total_yds }} Yds</td>
                                            </tr>
                                            <tr>

                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">Fabric Construction</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ getData.construction }}</td>
                                                <!-- <td><b>Finishing Width</b></td>
                                                <td><b>: </b>{{ resultData.width }}</td> -->
                                                <template v-if="getData.input.clr_id">
                                                    <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-left: 10px; padding-top: 0; padding-bottom: 0;">Color Wise Rolls </b></td>
                                                    <td style="font-size: 7pt; font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: {{ getData.color_wise_roll_count }} Rolls</td>
                                                </template>
                                                <template v-else>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                </template>

                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-left: 10px; padding-top: 0; padding-bottom: 0;">Sample Roll</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ resultData.total_inspected_rolls }} Rolls {{ sampleLength }} Yds</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">Fabric Content</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ getData.composition }}</td>
                                                <!-- <td><b>Finishing Weight</b></td>
                                                <td><b>: </b>{{ resultData.weight }}</td> -->
                                                <template v-if="getData.input.clr_id">
                                                    <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-left: 10px; padding-top: 0; padding-bottom: 0;">Color Wise Yds </b></td>
                                                    <td style="font-size: 7pt; font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: {{ getData.color_wise_yds }} Yds</td>
                                                </template>
                                                <template v-else>
                                                    <td>&nbsp;</td>
                                                    <td>&nbsp;</td>
                                                </template>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap;padding-left: 10px; padding-top: 0; padding-bottom: 0;">Defect Point/100sq. yds</b></td>
                                                <td style="font-size: 7pt;"><b style="font-size: 7pt; white-space: nowrap; padding-top: 0; padding-bottom: 0;">: </b>{{ resultData.total_point }}%</td>
                                            </tr>
                                                <!-- <td>
                                                    <table class="" style="width:100%">
                                                        <tbody>
                                                            <tr>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Challan No.</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.challan_no }}</td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Mill</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.sup_name }}</td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Total Rolls</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.total_rolls }} Rolls</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Buyer</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.b_shortname }}</td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Style No.</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.stl_no }}</td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Total Yds</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.total_yds }} Yds</td>
                                                            </tr>
                                                            <tr>

                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Fabric Construction</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.construction }}</td>
                                                                <td>&nbsp;</td>
                                                                <td>&nbsp;</td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Sample Roll</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.total_inspected_rolls }} Rolls {{ resultData.total_inspected_yds }} Yds</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Fabric Content</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.stl_description }}</td>
                                                                <td>&nbsp;</td>
                                                                <td>&nbsp;</td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">Defect Point/100sq. yds</b></td>
                                                                <td style="font-size: 10px;"><b style="font-size: 10px; min-width: 150px;">: </b>{{ resultData.total_point }}%</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr> -->
                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-md-12 pt-0 pb-0">

                                    <template v-for="(fabric,i) in resultData.fabric_inspection">
                                        <table class="table table-bordered table-sm fabric-table pt-0 pb-0" style="width:100%;" :style="(parseInt(resultData.fabric_inspection.length) - 1) !== i ? 'page-break-after: always;' : ''" :key="i">
                                            <tbody>
                                                <tr :key="i">
                                                    <template v-for="(roll,r) in fabric">
                                                        <td :key="`${i}_${r}`" style="padding:0px !important;vertical-align: top !important;">
                                                            <table class="table table-bordered roll-table mb-0" style="width:100%">
                                                                <tbody>
                                                                    <tr :key="`${i}_${r}_one`">
                                                                        <td style="font-weight:bold;border-top:1px solid white;line-height: 10px;" width="9.23%" v-if="parseInt(r) === 0" class="fp-label">Color</td>
                                                                        <td colspan="4" style="border-top:1px solid white;font-size: 10px;line-height: 10px;" class="fp-4" width="18.15%">
                                                                            {{ roll.clr_name }} <br />
                                                                            <span style="font-size: 7pt;line-height: 10px;" v-if="roll.clr_code">({{ roll.clr_code }})</span>
                                                                            <template v-else>
                                                                                <span style="font-size: 7pt;line-height: 10px;" v-if="roll.clr_addt_name">({{ roll.clr_addt_name }})</span>
                                                                            </template>
                                                                        </td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_two`">
                                                                        <td style="font-weight:bold;font-size: 7pt;" width="9.23%" v-if="parseInt(r) === 0" class="fp-label">Lot No</td>
                                                                        <td colspan="4" class="text-right fp-4" width="18.15%">{{ roll.lot_no }}</td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_three`">
                                                                        <td style="font-weight:bold;font-size: 7pt;" width="9.23%" v-if="parseInt(r) === 0" class="fp-label">Roll/ Sup Roll</td>
                                                                        <td colspan="4" class="text-right fp-4" width="18.15%">{{ roll.roll_no }} / <b>{{ roll.sup_roll_no }}</b></td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_four`">
                                                                        <td style="font-weight:bold;font-size: 7pt;" width="9.23%" v-if="parseInt(r) === 0" class="fp-label">Invoice</td>
                                                                        <td colspan="2" class="text-right fp-2" width="9.0768%">{{ numberFormat(roll.inv_yds, 2, '.', ',') }} y</td>
                                                                        <td colspan="2" class="text-right fp-2" width="9.0768%">{{ numberFormat(roll.inv_width, 2, '.', ',') }}<i v-if="roll.inv_width">"</i></td>
                                                                    </tr>

                                                                    <tr :key="`${i}_${r}_five`">
                                                                        <td style="font-weight:bold;font-size: 7pt;" width="9.23%" v-if="parseInt(r) === 0" class="fp-label">Actual</td>
                                                                        <td colspan="2" class="text-right fp-2" width="9.0768%">{{ numberFormat(roll.act_yds, 2, '.', ',') }} y</td>
                                                                        <td colspan="2" class="text-right fp-2" width="9.0768%">{{ numberFormat(roll.fabric_width_avg, 2, '.', ',') }}<i v-if="roll.fabric_width_avg">"</i> w</td>
                                                                    </tr>

                                                                    <tr :key="`${i}_${r}_six`">
                                                                        <td v-if="parseInt(r) === 0" width="9.23%" style="font-weight:bold;font-size: 7pt;" class="fp-label">Cuttable Width</td>
                                                                        <td class="text-center fp-1" width="4.538%"></td>
                                                                        <td class="text-right fp-1" width="4.538%">{{ numberFormat(roll.fabric_width_first, 2, '.', ',') }} w</td>
                                                                        <td class="text-right fp-1" width="4.538%">{{ numberFormat(roll.fabric_width_middle, 2, '.', ',') }} w</td>
                                                                        <td class="text-right fp-1" width="4.538%">{{ numberFormat(roll.fabric_width_last, 2, '.', ',') }} w</td>
                                                                    </tr>

                                                                    <tr :key="`${i}_${r}_seven`">
                                                                        <td class="font-weight-bold fp-label" width="9.23%" v-if="parseInt(r) === 0">Inspected By</td>
                                                                        <td class="text-right font-weight-bold fp-4" colspan="4" width="18.15%">{{ roll.inspected_by }}</td>
                                                                    </tr>

                                                                    <tr :key="`${i}_${r}_eight`">
                                                                        <td v-if="parseInt(r) === 0" rowspan="2" width="9.23%" class="text-left font-weight-bold fp-label">Defect Point</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">0-3"</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">3-6"</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">6-9"</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">9-A"</td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_nine`">
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">1p</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">2p</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">3p</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">4p</td>
                                                                    </tr>
                                                                    <tr v-for="(dp,d) in roll.defect_points" :key="`${i}_${r}_${d}`">
                                                                        <td v-if="parseInt(r) === 0" class="fp-label" width="9.23%">{{ dp.name }}</td>
                                                                        <td class="text-center fp-1" width="4.538%">{{ parseInt(dp.first_point) !== 0 ? dp.first_point : '' }}</td>
                                                                        <td class="text-center fp-1" width="4.538%">{{ parseInt(dp.second_point) !== 0 ? dp.second_point : '' }}</td>
                                                                        <td class="text-center fp-1" width="4.538%">{{ parseInt(dp.third_point) !== 0 ? dp.third_point : '' }}</td>
                                                                        <td class="text-center fp-1" width="4.538%">{{ parseInt(dp.fourth_point) !== 0 ? dp.fourth_point : '' }}</td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_ten`">
                                                                        <td class="font-weight-bold fp-label" width="9.23%" v-if="parseInt(r) === 0">Sub Total</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">{{ parseInt(roll.total_first_pt) !== 0 ? roll.total_first_pt : '' }}</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">{{ parseInt(roll.total_second_pt) !== 0 ? roll.total_second_pt : '' }}</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">{{ parseInt(roll.total_third_pt) !== 0 ? roll.total_third_pt : '' }}</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">{{ parseInt(roll.total_fourth_pt) !== 0 ? roll.total_fourth_pt : '' }}</td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_eleven`">
                                                                        <td class="font-weight-bold fp-label" width="9.23%" v-if="parseInt(r) === 0">Total Point</td>
                                                                        <td class="text-center font-weight-bold fp-4" colspan="4" width="18.15%">{{ roll.total_point }}</td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_twelve`">
                                                                        <td class="font-weight-bold fp-label" width="9.23%" v-if="parseInt(r) === 0">Point/100sq.yds</td>
                                                                        <td class="text-center font-weight-bold fp-4" colspan="4" width="18.15%">{{ roll.avg_point }}%</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </template>
                                                    <template v-if="fabric.length < 5"> <!-- this part is for filling up the remaining space -->
                                                        <td :key="`${i}_${r}_second`" v-for="(l,r) in (5 - parseInt(fabric.length))" style="padding:0px !important;vertical-align: top !important;">
                                                            <table class="table table-bordered roll-table mb-0" style="width:100%">
                                                                <tbody>
                                                                    <tr :key="`${i}_${r}_one`">
                                                                        <td colspan="4" class="fp-4" width="18.15%" style="border-top:1px solid white; line-height: 10px;">&nbsp; <br /> &nbsp;</td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_two`">
                                                                        <td colspan="4" class="text-right fp-4" width="18.15%"></td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_three`">
                                                                        <td colspan="4" class="text-right fp-4" width="18.15%"></td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_four`">
                                                                        <td colspan="2" class="text-right fp-2" width="9.0768%"> y</td>
                                                                        <td colspan="2" class="text-right fp-2" width="9.0768%"> width</td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_five`">
                                                                        <td colspan="2" class="text-right fp-2" width="9.0768%"> y</td>
                                                                        <td colspan="2" class="text-right fp-2" width="9.0768%"> width</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="4">&nbsp;</td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_six`">
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">0-3"</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">3-6"</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">6-9"</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">9-A"</td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_seven`">
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">1p</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">2p</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">3p</td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%">4p</td>
                                                                    </tr>
                                                                    <tr v-for="(dp,d) in fabric[0].defect_points" :key="`${i}_${r}_${d}`">
                                                                        <td class="text-center fp-1" width="4.538%"></td>
                                                                        <td class="text-center fp-1" width="4.538%"></td>
                                                                        <td class="text-center fp-1" width="4.538%"></td>
                                                                        <td class="text-center fp-1" width="4.538%"></td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_eight`">
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%"></td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%"></td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%"></td>
                                                                        <td class="text-center font-weight-bold fp-1" width="4.538%"></td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_nine`">
                                                                        <td class="text-center font-weight-bold fp-4" colspan="4" width="18.15%"></td>
                                                                    </tr>
                                                                    <tr :key="`${i}_${r}_ten`">
                                                                        <td class="text-center font-weight-bold fp-4" style="border-bottom:1px solid white;" colspan="4" width="18.15%"></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </td>
                                                    </template>
                                                </tr>
                                                <tr>
                                                    <td colspan="5">
                                                        <div style="display:flex;justify-content: space-between;">
                                                            <ul style="list-style:none;margin-right:10px;">
                                                                <li><strong>TTL Fab. Insp:</strong> mtr/{{ summary.total_col_grp }}</li>
                                                            </ul>

                                                            <ul style="list-style:none;margin-right:10px;" class="mb-0">
                                                                <li style="text-align:center; font-size: 7pt;"><strong>Rolls:</strong> ({{ numberFormat(summary.total_yds, 2, '.', ',') }} yds) Found Fab.</li>
                                                            </ul>
                                                            <ul style="list-style:none;" class="mb-0">
                                                                <li style="text-align:center; font-size: 7pt;"><strong>Defect Point:</strong> {{ numberFormat(summary.defect_point, 2, '.', ',') }}</li>
                                                            </ul>
                                                            <ul style="list-style:none;padding-top: 10px;margin-left: 10px; font-size: 7pt;" class="mb-0">
                                                                <li><strong>Average Cut Width:</strong> {{ summary.avg_cut_width.toFixed(2) }}</li>
                                                            </ul>
                                                            <ul style="list-style:none;padding-top: 9px;margin-left: 10px; font-size: 7pt;" class="mb-0">
                                                                <li style="display: flex;align-items: center; font-size: 7pt;"><strong>Shipment Point:</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Per 100 sq. yds</li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="5">
                                                        <div style="display:flex;justify-content: space-between;">
                                                            <ul style="list-style:none;margin-right:10px;">
                                                                <li><b>Action:</b></li>
                                                            </ul>

                                                            <ul style="list-style:none;margin-right:10px;" class="mb-0">
                                                                <li style="border-bottom:1px solid black;text-align:center; font-size: 7pt;">Total Defect Point X 36 X 100 :</li>
                                                                <li style="text-align:center; font-size: 7pt;">Sample Yds X Cuttable Width:</li>
                                                            </ul>
                                                            <ul style="list-style:none;" class="mb-0">
                                                                <li style="border-bottom:1px solid black;text-align:center; font-size: 7pt;">{{ resultData.total_defect_points }} X 3600</li>
                                                                <li style="text-align:center; font-size: 7pt;">{{ resultData.total_inspected_yds }} X {{ resultData.total_avg_width }}<i v-if="resultData.total_avg_width">"</i></li>
                                                            </ul>
                                                            <ul style="list-style:none;padding-top: 10px;margin-left: 10px; font-size: 7pt;" class="mb-0">
                                                                <li> = {{ resultData.total_point }}% <span style="margin-left:10px; font-size: 7pt;">Average defect point per 100 square yds</span></li>
                                                            </ul>
                                                            <ul style="list-style:none;padding-top: 9px;margin-left: 10px; font-size: 7pt;" class="mb-0">
                                                                <!-- <li style="display: flex;align-items: center; font-size: 7pt;">
                                                                    <template v-if="printResult">
                                                                        <span v-html="printResult"></span>
                                                                    </template>
                                                                </li> -->
                                                                <template v-if="results.length == 1">
                                                                    <li v-if="results[0].is_passed == 1">
                                                                        <span style="width:50px;height:20px;display:flex;justify-content:center;align-items:center;border:2px solid green;color:green; font-size: 7pt;">Pass</span>
                                                                    </li>
                                                                    <li v-if="results[0].is_passed == 0">
                                                                        <span style="width:50px;height:20px;display:flex;justify-content:center;align-items:center;border:2px solid red;color:red; font-size: 7pt;">Fail</span>
                                                                    </li>
                                                                    <!-- <li v-if="parseInt(resultData.inspection_result) === 1" >
                                                                        <span style="width:50px;height:20px;display:flex;justify-content:center;align-items:center;border:2px solid green;color:green; font-size: 7pt;">Pass</span>
                                                                    </li>
                                                                    <li v-if="parseInt(resultData.inspection_result) === 2" style="display: flex;align-items: center; font-size: 7pt;">
                                                                        <span style="width:50px;height:20px;display:flex;justify-content:center;align-items:center;border:2px solid red;color:red; font-size: 7pt;">Fail</span>
                                                                    </li> -->
                                                                </template>

                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </template>

                                </div>

                                <!-- <div class="col-md-12 pt-0 pb-0">
                                    <table class="table table-borderless footer-table pt-0 pb-0">
                                        <tbody>
                                            <tr>
                                                <td width="10%" style="font-size: 7pt;"><b style="font-size: 7pt;">Action:</b></td>
                                                <td width="90%">
                                                    <div style="display:flex;justify-content: space-between;">
                                                        <ul style="list-style:none;width:225px;margin-right:10px;" class="mb-0">
                                                            <li style="border-bottom:1px solid black;text-align:center; font-size: 7pt;">Total Defect Point X 36 X 100 :</li>
                                                            <li style="text-align:center; font-size: 7pt;">Sample Yds X Sample Width:</li>
                                                        </ul>
                                                        <ul style="list-style:none;width:125px;" class="mb-0">
                                                            <li style="border-bottom:1px solid black;text-align:center; font-size: 7pt;">{{ resultData.total_defect_points }} X 3600</li>
                                                            <li style="text-align:center; font-size: 7pt;">{{ resultData.total_inspected_yds }} X {{ resultData.total_avg_width }}<i v-if="resultData.total_avg_width">"</i></li>
                                                        </ul>
                                                        <ul style="list-style:none;padding-top: 10px;margin-left: 10px;width:315px; font-size: 7pt;" class="mb-0">
                                                            <li> = {{ resultData.total_point }}% <span style="margin-left:10px; font-size: 7pt;">Average defect point per 100 square yds</span></li>
                                                        </ul>
                                                        <ul style="list-style:none;width:115px;padding-top: 9px;margin-left: 10px; font-size: 7pt;" class="mb-0">
                                                            <li style="display: flex;align-items: center; font-size: 7pt;">
                                                                <template v-if="printResult">
                                                                    <span v-html="printResult"></span>
                                                                </template>
                                                            </li>
                                                            <li v-if="parseInt(resultData.inspection_result) === 1" >
                                                                <span style="width:50px;height:20px;display:flex;justify-content:center;align-items:center;border:2px solid green;color:green; font-size: 7pt;">Pass</span>
                                                            </li>
                                                            <li v-if="parseInt(resultData.inspection_result) === 2" style="display: flex;align-items: center; font-size: 7pt;">
                                                                <span style="width:50px;height:20px;display:flex;justify-content:center;align-items:center;border:2px solid red;color:red; font-size: 7pt;">Fail</span>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div> -->

                                <div class="col-md-12 pt-0 pb-0">
                                    <table class="table table-bordered page-break-here" style="width: 100%;" :class="results.length == 1 ? 'hidden-print' : ''">
                                        <template v-if="results.length > 0">
                                            <thead>
                                                <tr>
                                                    <th colspan="3"><h4>Result</h4></th>
                                                </tr>
                                                <tr>
                                                    <th colspan="1">Color</th>
                                                    <th colspan="1">Result</th>
                                                    <th colspan="1">Binable</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(result, k) in results" :key="k">
                                                    <td colspan="1" style="border: 1px solid #ccc;">{{ result.clr_addt_name }} ({{ result.clr_name }})</td>
                                                    <td colspan="1" style="border: 1px solid #ccc;">
                                                        <div>
                                                            <div>{{ result.result }}</div>
                                                            <template v-if="result.id == null">
                                                                <div style="display: inline-flex;">
                                                                    <div style="padding: 0 10px;">
                                                                        <input type="radio" :id="`pass_${k}`" :name="`result_${k}`" v-model="results[k].is_passed" value="1" checked />
                                                                        <label :for="`pass_${k}`">Pass</label>
                                                                    </div>

                                                                    <div>
                                                                        <input type="radio" :id="`fail_${k}`" :name="`result_${k}`" v-model="results[k].is_passed" value="0" />
                                                                        <label :for="`fail_${k}`">Fail</label>
                                                                    </div>
                                                                </div>
                                                                <div>
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-sm btn-primary hidden-print"
                                                                        @click="passThisChallanByClr(k)"
                                                                        data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title=""
                                                                        :data-original-title="getData.input.clr_id == null ? 'Pass This Challan' : 'Pass This Color'"
                                                                        style="font-size: 14px"
                                                                    >
                                                                        Generate Result
                                                                    </button>
                                                                </div>
                                                            </template>
                                                        </div>

                                                        <!-- <template v-if="result.id == null">
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-primary hidden-print"
                                                                @click="passThisChallanByClr(result.clr_id)"
                                                                data-toggle="tooltip"
                                                                data-placement="top"
                                                                title=""
                                                                :data-original-title="getData.input.clr_id == null ? 'Pass This Challan' : 'Pass This Color'"
                                                                style="font-size: 14px"
                                                            >
                                                                Generate Result
                                                            </button>
                                                        </template> -->
                                                    </td>
                                                    <td colspan="1">
                                                        <template v-if="result.binable_status == 'non binable'">
                                                            <button class="btn btn-sm btn-warning" @click="markAsBinable(result.id)">Mark as Binable</button>
                                                        </template>
                                                        <template v-else-if="result.binable_status == 'binable'">
                                                            <span class="badge badge-sm badge-success">Binable</span>
                                                        </template>
                                                        <template v-else>
                                                            <span class="badge badge-sm badge-default">N/a</span>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </template>
                                    </table>
                                    <table class="table table-borderless footer-table pt-0 pb-0">
                                        <tbody>

                                            <tr style="align-items: center;">
                                                <template v-if="results.length > 1">
                                                    <td width="10%" style="font-size: 7pt;"><b style="font-size: 7pt;">Comment:</b></td>
                                                    <td width="25%" style="font-size: 7pt;">

                                                            <span>{{ resultData.comment }}</span>
                                                        <!-- <template v-if="results.length == 1">
                                                            <span>{{ results[0].notes }}</span>
                                                        </template> -->
                                                    </td>
                                                </template>
                                                <template v-else>
                                                    <td colspan="2"></td>
                                                </template>
                                                <template v-if="results.length == 1">
                                                    <td class="pb-1" width="5%" style="font-size: 7pt;padding-top: 0px;"><b style="font-size: 7pt;">Remarks:</b></td>
                                                    <td width="60%" style="font-size: 7pt;margin-left:15px;">
                                                        <div class="form-group row mb-0" v-if="!editing">
                                                            <div class="col-md-9" style="padding-left: 20px;">
                                                                <p class="form-control border-1" style="align-items: center;border-radius: 5px;background-color: #d7dbda;margin-top: 0px;">
                                                                    {{ editedRemarks != null && editedRemarks.length > 0 ? editedRemarks : results[0].notes ? results[0].notes : ' ' }}
                                                                </p>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <button type="button" class="btn btn-primary btn-sm ml-2 hidden-print" @click="startEditing" style="height: fit-content;">Edit</button>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row mb-0" v-else>
                                                            <div class="col-md-9">
                                                                <input type="text" v-model="editedRemarks" class="form-control" />
                                                            </div>
                                                            <div class="col-md-3">
                                                                <button type="button" class="btn btn-success btn-sm ml-2 hidden-print" @click="editComment" style="height: fit-content;" :disabled="updating">{{updating ? 'Saving ...' : 'Save'}}</button>
                                                                <button type="button" class="btn btn-secondary btn-sm ml-2 hidden-print" @click="cancelEdit" style="height: fit-content;">Cancel</button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </template>
                                                <template v-else>
                                                    <td colspan="2"></td>
                                                </template>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Four Point Inspection Report -->
            <!-- Start :: ERP Issue -->
            <div v-else-if="fields.report_type === 'erp_issue'">
                <ERPIssueReport
                    :data="getData.data"
                    :fields="fields"
                ></ERPIssueReport>
            </div>
            <!-- End :: ERP Issue -->
             <!-- Start :: ERP Received -->
             <div v-else-if="fields.report_type === 'erp_received'">
                <ERPReceiveReport
                    :data="getData.data"
                    :fields="fields"
                ></ERPReceiveReport>
            </div>
            <!-- End :: ERP Received -->
            <!-- Start :: Direct Issue -->
            <div v-else-if="fields.report_type === 'direct_issue'">
                <DirectIssueReport
                    :data="getData.data"
                    :fields="fields"
                ></DirectIssueReport>
            </div>
            <!-- End :: Direct Issue -->
            <!-- Start :: Direct Received -->
            <div v-else-if="fields.report_type === 'direct_received'">
                <DirectReceiveReport
                    :data="getData.data"
                    :fields="fields"
                ></DirectReceiveReport>
            </div>
            <!-- End :: Direct Received -->

            <!-- Start :: fabric_inspection -->
            <div v-else-if="fields.report_type === 'fabric_inspection'">
                <Fabric_inspection_Report
                    :data="getData.data"
                    :fields="fields"
                ></Fabric_inspection_Report>
            </div>
            <!-- End :: fabric_inspection -->

            <!-- Start :: Order Status -->
                <div v-else-if="fields.report_type === 'order_status'">
                <Order_Status_Report
                    :data="getData.data"
                    :fields="fields"
                ></Order_Status_Report>
            </div>
            <!-- End :: Order Status -->
            <!-- Start :: accessories_status -->
            <div v-else-if="fields.report_type === 'accessories_status'">
                <Accessories_status_Report
                    :data="getData.data"
                    :fields="fields"
                ></Accessories_status_Report>
            </div>
            <!-- End :: accessories_status -->
            <!-- Start :: initial_inventory -->
            <div v-else-if="fields.report_type === 'initial_inventory'">
                <InitialInventoryReport
                    :data="getData.data"
                    :fields="fields"
                    :attributes="attributes"
                ></InitialInventoryReport>
            </div>
            <!-- End :: initial_inventory -->
            <!-- Start :: challan_received -->
            <div v-else-if="fields.report_type === 'challan_received'">
                <ChallanReceivedReport
                    :data="getData.data"
                    :fields="fields"
                    :attributes="attributes"
                ></ChallanReceivedReport>
            </div>
            <!-- End :: challan_received -->

            <!-- Start :: Updated Roll Details -->
            <div v-else-if="fields.report_type === 'updated_roll_details'">
                <UpdatedRollDetailsReport
                    :items="getData.data"
                    :fields="fields"
                    :attributes="attributes"
                ></UpdatedRollDetailsReport>
            </div>
            <!-- End :: Updated Roll Details -->

            <div v-else-if="fields.report_type === 'erp_stock'">
                <div class="row" v-if="loader">
                    <div class="col">
                        <div class="panel">
                            <div class="panel-body pt-5">
                                <div class="pageload report-section-fixed">
                                    <div class="animationLoading">
                                        <div id="container-loader">
                                            <div id="one"></div>
                                            <div id="two"></div>
                                            <div id="three"></div>
                                        </div>
                                        <div id="four"></div>
                                        <div id="five"></div>
                                        <div id="six"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="row">
                    <div class="col-sm-12">
                        <ERPStock :resultData="resultData"/>
                    </div>
                </div>
            </div>

            <!-- Start :: Dynamic Report Builder (Arman)-->
            <div v-else>
                <div class="row" v-if="loader">
                    <div class="col">
                        <div class="panel">
                            <div class="panel-body pt-5">
                                <div class="pageload report-section-fixed">
                                    <div class="animationLoading">
                                        <div id="container-loader">
                                            <div id="one"></div>
                                            <div id="two"></div>
                                            <div id="three"></div>
                                        </div>
                                        <div id="four"></div>
                                        <div id="five"></div>
                                        <div id="six"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else class="row">
                    <div
                        class="pr-0"
                        :class="
                            availableColumnSection === true ? 'col-md-2' : ''
                        "
                        v-if="availableColumnSection"
                    >
                        <div class="panel" style="height: 98%">
                            <div class="panel-body">
                                <div
                                    class="form-group mb-2 report-section-fixed"
                                >
                                    <label for="" class="m-0 fwb"
                                        ><h5>Available Column</h5></label
                                    >
                                    <hr class="mt-2" />
                                    <div
                                        class="custom-control custom-checkbox custom-checkbox-color-check"
                                        v-for="column in availcolumn"
                                        :key="column.sl"
                                    >
                                        <input
                                            type="checkbox"
                                            v-model="fields.columns"
                                            :value="column"
                                            :id="column.sl"
                                            checked="checked"
                                            class="custom-control-input bg-primary sta"
                                            @change="availableColumnChagne"
                                        />
                                        <label
                                            :for="column.sl"
                                            class="custom-control-label capitalize"
                                            v-html="columnName(column)"
                                        ></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        :class="
                            availableColumnSection === true
                                ? 'col-md-10'
                                : 'col-md-12'
                        "
                    >
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">
                                    <div class="row">
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success hidden-print"
                                                @click="
                                                    availableColumnSection =
                                                        !availableColumnSection
                                                "
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Available Column"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-bars"></i>
                                            </button>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-primary hidden-print"
                                                onclick="printDiv('report-section')"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Print Report"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-print"></i>
                                            </button>

                                            <a
                                                :href="urldata"
                                                target="_blank"
                                                class="btn btn-sm btn-info hidden-print"
                                                id="excel"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                ><i
                                                    class="fa fa-file-excel-o"
                                                ></i
                                            ></a>
                                        </div>
                                        <div
                                            class="col-sm-6"
                                            style="width: 50%; float: left"
                                        >
                                            <h4
                                                style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                                {{ reportName }} Report
                                            </h4>
                                            <h5
                                                v-if="
                                                    fields.report_type ===
                                                    'bill_receive'
                                                "
                                                style="text-align: center"
                                            >
                                                Total Bill Amount:
                                                    {{ getData.total_amount }}
                                            </h5>
                                            <h5 v-if="getData.date" style="text-align: center">Date: {{ getData.date }}</h5>
                                        </div>
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        ></div>
                                    </div>
                                </div>

                                <div
                                    class="report-section-fixed"
                                    v-on:scroll="onScroll"
                                >
                                    <table
                                        class="table table-bordered table-hover table-head"
                                        style="
                                            width: 100%;
                                            border: 0 !important;
                                            margin-bottom: 0;
                                            font-size: 14px;
                                            text-align: left;
                                        "
                                        border="1"
                                        cellpadding="5"
                                    >
                                        <thead>
                                            <tr>
                                                <th
                                                    v-for="(
                                                        col, key
                                                    ) in columnSequence"
                                                    :key="key"
                                                    class="capitalize cursor-pointer text-center"
                                                    @click="sortBy(col.name)"
                                                >
                                                    <span
                                                        v-html="columnName(col)"
                                                    ></span>
                                                    <span
                                                        class="dataTables_filter"
                                                    >
                                                        <i
                                                            :class="
                                                                sort.field ===
                                                                    col.name &&
                                                                sort.desc
                                                                    ? 'las la-sort-amount-down'
                                                                    : 'las la-sort-amount-up'
                                                            "
                                                        ></i>
                                                    </span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(d, key) in sortedData"
                                                :key="key"
                                            >
                                                <td
                                                    v-for="(
                                                        col, key2
                                                    ) in columnSequence"
                                                    :key="key2"
                                                >
                                                    <p v-if="fields.report_type === 'bill_receive' && col.name == 'amount'" style="text-align:right;">
                                                        {{ parseFloat(d[col.name]) }}.toFixed(2)
                                                    </p>
                                                    <p v-else>{{ d[col.name] }}</p>
                                                </td>
                                            </tr>
                                            <tr v-if="resultData.length === 0">
                                                <td
                                                    :colspan="
                                                        fields.columns.length
                                                    "
                                                >
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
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
            <!-- End :: Dynamic Report Builder-->
        </div>
    </div>
</template>
<script>

import moment from "moment";
import Fabric_inspection_Report from "./Fabric_inspection";
import Order_Status_Report from "./Order_status";
import Accessories_status_Report from "./Accessories_status_Report";
import ERPIssueReport from "./ERPIssueReport";
import ERPReceiveReport from "./ERPReceiveReport";
import DirectIssueReport from "./DirectIssueReport";
import DirectReceiveReport from "./DirectReceiveReport";
import InitialInventoryReport from "./InitialInventoryReport";
import ChallanReceivedReport from "./ChallanReceivedReport";
import UpdatedRollDetailsReport from "./UpdatedRollDetailsReport";
import ERPStock from "./ERPStock";

export default {
    name: "filterReport",
    components: {
        Fabric_inspection_Report,
        Order_Status_Report,
        Accessories_status_Report,
        ERPIssueReport,
        ERPReceiveReport,
        DirectIssueReport,
        DirectReceiveReport,
        InitialInventoryReport,
        ChallanReceivedReport,
        UpdatedRollDetailsReport,
        ERPStock,
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            availableColumnSection: false,
            // resultData: [],
            summary: {},
            getData: [],
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
            searchValue: "",
            urldata: "",
            staticReports: ['four_point_inspection','fabric_inspection','accessories_status','erp_issue','erp_received',
            'direct_issue','direct_received', 'initial_inventory','challan_received','updated_roll_details'],
            passChallanLoading:false,
            resultData: {
                fabric_inspection: [
                    [
                        {
                            remarks: ""
                        }
                    ]
                ]
            },
            results: [],
            editing: false,
            editedRemarks: "",
            // apiUrl: window.location.origin + "/store_inventory/inspection/four-point-inspection-comment-update",
            updating: false
        };
    },
    props: ["attributes", "fields", "availcolumn"],

    computed: {
        sampleLength() {
            let totalSampleYds = 0;
            this.resultData.fabric_inspection.map(row => {
                row.map(col => {
                    totalSampleYds += parseFloat(col.act_yds)
                })
            });

            return totalSampleYds;
        },

        columnSequence() {
            $(".app-loader").hide();
            return _.orderBy(this.fields.columns, "sl", "asc");
        },

        sortedData: function () {
            let self = this;
            let field = self.sort.field;
            // if (field === "designation") {
            //   field = "grade_sequence";
            // } else if (field === "unit") {
            //   field = "unit_sequence";
            // } else if (field === "service_length") {
            //   field = "service_count";
            // }
            $(".app-loader").hide();
            this.$nextTick(() => {
                $('[data-toggle="tooltip"]').tooltip();
            });
            try {
                let resultArray = $.map(
                    self.resultData,
                    function (value, index) {
                        return [value];
                    }
                );

                $(".app-loader").hide();
                return resultArray.sort((a, b) => {
                    let modifier = 1;
                    if (self.sort.desc) modifier = -1;
                    if (self.sort.format === "digit") {
                        if (self.sort.desc) {
                            return a[field] - b[field];
                        } else {
                            return b[field] - a[field];
                        }
                    } else {
                        if (a[field] < b[field]) return -1 * modifier;
                        if (a[field] > b[field]) return 1 * modifier;
                        return 0;
                    }
                });
            } catch (error) {
                console.log(error);
            }
        },
        reportName() {
            return this.fields.report_type.replace(/(?:_)/g, " ");
        },

        displayResultRenerateBtn() {
            let index = this.results.findIndex(result => result.id == null);

            return index == -1 ? false : true;
            // return false;
        },
        printResult() {
            return this.results.length > 1 ? false : this.results.length == 1 && this.results[0].result == 'Pass' ? '<span style="width:50px;height:20px;display:flex;justify-content:center;align-items:center;border:2px solid green;color:green; font-size: 7pt;">Pass</span>' : this.results.length == 1 && this.results[0].result == 'Fail' ? '<span style="width:50px;height:20px;display:flex;justify-content:center;align-items:center;border:2px solid red;color:red; font-size: 7pt;">Fail</span>' : '';
        }
    },

    methods: {
        markAsBinable(resultId) {

            axios.patch(`${window.location.origin}/store_inventory/reports/four-point-inspection/mark-as-binable`, { result_id: resultId })
                .then(response => {
                    let res = response.data.data;
                    console.log(res);

                    let index = this.results.findIndex(result => parseInt(result.id) == parseInt(res.id));

                    console.log(index)
                    if (index != -1) {
                        this.results[index].is_passed = res.is_passed;
                        this.results[index].result = "Pass";
                        this.results[index].binable = "1";
                        this.results[index].binable_status = "binable";
                    }

                    this.$emit('fetch-again');

                    $.notify(response.data.message, response.data.type);
                })
                .catch(error => {
                    console.log(error)
                });
        },
        startEditing() {
            this.editing = true;
            this.editedRemarks = this.resultData.fabric_inspection[0][0].remarks ?? response.data.data.fabric_inspection[0][0].comment;
        },
        async editComment() {
            // console.log(this.results.length);
            if (this.results.length == 1) {
                try {
                    this.updating = true;
                    const inspectionIds = this.resultData.fabric_inspection[0].map(item => item.id);
                    const response = await axios.post(`${window.location.origin}/store_inventory/inspection/four-point-inspection-comment-update`, {
                        inspectionIds: inspectionIds,
                        remarks: this.editedRemarks,
                        clr_id: this.results[0].clr_id
                    });
                    this.resultData.fabric_inspection[0][0].remarks = this.editedRemarks;
                    this.editing = false;
                    $.notify(response.data.message, response.data.type);
                    this.updating = false;
                } catch (error) {
                    console.error("Error saving comment:", error);
                    $.notify('Update Failed!.', 'danger');
                    this.updating = false;
                }
            }

        },
        cancelEdit() {
            this.editing = false;
        },
        reportOrderStatus() {

            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );

            let self = this;
            self.fields.export = "";
            self.reportShow = true;
            self.loader = true;

            axios
                .get("/store_inventory/reports/builder/data", {
                    params: self.fields,
                })
                .then((response) => {
                    // console.log("response.data.data", response.data.data);
                    self.resultData = [];
                    if (response.data.type === "success") {
                        $(".app-loader").hide();
                        setTimeout(function () {
                            self.availableColumnChagne();
                            self.getData = response.data;

                            self.resultData = response.data.data;

                            self.loader = false;
                            self.dataCount = self.dataLimit;

                            $(".app-loader").hide();

                            if (
                                self.staticReports.includes(
                                    self.getData.input.report_type
                                )
                            ) {
                                //Check report name exist
                                $(".app-loader").hide();
                            }
                        }, 1000);
                    } else {
                        $.notify(response.data.message, response.data.type);
                        self.loader = false;
                        $(".app-loader").hide();
                    }
                })
                .catch((error) => {
                    console.log(error);
                    self.loader = false;
                    $(".app-loader").hide();
                });


        },
        reportPreview() {

            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );

            let self = this;
            self.fields.export = "";
            self.reportShow = true;
            self.loader = true;

            axios
                .get("/store_inventory/reports/builder/data", {
                    params: self.fields,
                })
                .then((response) => {
                    self.resultData = [];
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.availableColumnChagne();
                            self.getData = response.data;
                            self.resultData = response.data.data;
                            self.summary = response.data.summary;
                            let results = response.data.results;
                            self.results = response.data.results; //response.data.results;
                            self.loader = false;
                            self.dataCount = self.dataLimit;
                            // console.log(self.results);
                            if (self.attributes.input.report_type == 'four_point_inspection') {
                                console.log(self.attributes.input.report_type)
                                self.editedRemarks = response.data.data.fabric_inspection[0][0].remarks ?? response.data.data.fabric_inspection[0][0].comment;
                            }

                            // this.editedRemarks = self.getData && self.getData.data && self.getData.data.fabric_inspection && self.getData.data.fabric_inspection.length > 0 && self.getData.data.fabric_inspection[0].length > 0 && self.getData.data.fabric_inspection[0][0] && self.getData.data.fabric_inspection[0][0].comment ? self.getData.data.fabric_inspection[0][0].comment : ""

                            if (self.staticReports.includes(self.getData.input.report_type)) {
                                //Check report name exist
                                $(".app-loader").hide();
                            }
                        }, 1000);
                    } else {
                        $.notify(response.data.message, response.data.type);
                        self.loader = false;
                        $(".app-loader").hide();
                    }
                })
                .catch((error) => {
                    console.log(error);
                    self.loader = false;
                    $(".app-loader").hide();
                });
        },
        availableColumnChagne() {
            // $(".app-loader").show();
            let self = this;
            var query = $.param(self.fields);
            self.urldata =
                "/store_inventory/reports/builder/data?" +
                query +
                "&export=excel";
        },
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },
        sortBy: function (field) {
            $(".app-loader").show();
            if (field == this.sort.field) {
                this.sort.desc = !this.sort.desc;
            } else {
                this.sort.field = field;
                this.sort.desc = true;
            }
        },
        onScroll: function (event) {
            // let content = event.target;
            // let st = content.scrollTop;
            // let sh = content.scrollHeight;
            // let ch = content.clientHeight;
            // let scrollHeight = Math.ceil(st + ch);
            // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
            //     this.clientHeight = scrollHeight;
            //     this.infinityScroll();
            // }
        },
        dateFormat(date = null) {
            let formatedDate = "";
            if (date) {
                var datePart = date.match(/\d+/g),
                    year = datePart[0],
                    month = datePart[1],
                    day = datePart[2];
                formatedDate = day + "-" + month + "-" + year;
            }
            return formatedDate;
        },
        printFourPointInspectionFunction()
        {
            var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store_inventory/four-point-inspection.css",
                ],
            });
            print.render(document.getElementById("printarea"));
        },

        async passThisChallanByClr(resultKey) {
            if (confirm(`Are you sure to generate four point inspection result for this color challan?`)) {
                this.passChallanLoading = true;
                let url = window.location.origin + '/store_inventory/reports/four-point-inspection/pass-this-challan'
                // this.$parent.fields.clr_id = clr
                let fields = this.fields;
                // fields.clr_id = clr
                let result = this.results[resultKey];
                await axios.post(url, { ...fields, ...{result: result}})
                    .then(res => {
                        $.notify(res.data.message, res.data.type);
                        this.results = this.results.map(result => {
                            if(result.clr_id == res.data.data.results[0].clr_id) {
                                result.binable = res.data.data.results[0].binable;
                                result.binable_status = res.data.data.results[0].binable_status;
                                result.id = res.data.data.results[0].id;
                                result.is_passed = res.data.data.results[0].is_passed;
                                result.result = res.data.data.results[0].result;
                            }

                            return result;
                        });
                        // let index = this.results.findIndex(r => r.clr_id = res.data.data.results[0].clr_id);
                        // this.results[index] = res.data.data.results[0];
                        // // this.results = res.data.data.results;
                        this.passChallanLoading = false;
                        this.getData.data.inspection_result = res.data.data.report.inspection_result;

                        this.$emit('fetch-again');
                    })
                    .catch(err => {
                        console.error(err)
                    })
            }
        },

        async passThisChallan() {
            // let confirmMsg = this.getData.input.clr_id != null ? ``

            if (confirm(`Are you sure to generate four point inspection result for this ${this.resultData.challan_no} challan?`)) {
                this.passChallanLoading = true;
                let url = window.location.origin + '/store_inventory/reports/four-point-inspection/pass-this-challan'
                await axios.post(url, this.fields)
                    .then(res => {
                        $.notify(res.data.message, res.data.type);
                        this.results = res.data.data.results;
                        this.passChallanLoading = false;
                        this.getData.data.inspection_result = res.data.data.report.inspection_result;
                        // if(parseInt(res.data.report.inspection_result) === 1 || parseInt(res.data.report.inspection_result) === 2)
                        // {
                        //     this.getData.data.inspection_result = res.data.data.report.inspection_result;
                        //     $.notify('This challan all Fabric inspection done.', 'success');
                        // }
                        this.$emit('fetch-again');
                    })
                    .catch(err => {
                        console.error(err)
                    })
            }

        },

        async store_receive_pi_goods() {
            if (confirm("Are you sure you received all the products?")) {

                let url = window.location.origin + '/store_inventory/reports/store_receive_pi_goods'
                await axios.post(url, this.fields)
                    .then(res => {
                        if (res.data.type === 'success') {
                            // this.passChallanLoading = false
                        }
                        $.notify(res.data.message, res.data.type)

                    })
                    .catch(err => {
                        console.error(err)
                    })
            }
        }


    },
    mounted() {
        this.loader = true;
        if(this.fields.report_type === 'order_status')
        {
            this.reportOrderStatus();
        }
        else
        {
            this.reportPreview();
        }
    },
};
</script>
<style scoped>

.empty-cell {
    border: none;
    background: white;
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
    background: white;
}

#printArea table thead tr th {
    border-bottom: none !important;
}


.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}

.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.roll-table tr td{
    height: 28px !important;padding:2px !important;font-size:10px;
}
.border-1 {
    border: 1px solid #d7dbda;
    padding: 5px 10px;
    line-height: 24px;
}
.col-md-9 {
    padding-bottom: 0px;
}
</style>
