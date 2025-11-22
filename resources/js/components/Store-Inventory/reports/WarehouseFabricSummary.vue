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
                                        @click="printIssueReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                    <a
                                        @click="excelDownload"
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

                        <!-- <h6 style=" font-weight: bold; text-align: center;" v-if="fields.from_date">
                            From {{ fields.from_date }} to {{ fields.to_date }}
                        </h6>
                        <h6 style=" font-weight: bold; text-align: center; text-transform: capitalize;" >
                            Total Received Qty: {{ new Intl.NumberFormat('en-IN').format(item.total_received_qty) }} &nbsp;&nbsp;&nbsp;&nbsp;
                            Total Issued Qty: {{ new Intl.NumberFormat('en-IN').format(item.total_issued_qty) }}
                        </h6> -->
                        <table class="table table-borderless table-sm" style="width: 100%;">
                            <tbody>
                                <tr>
                                    <td :colspan="8" style="text-align: center;font-weight: 16px;">
                                        <b>{{ units[item.input.unit[0]] }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td :colspan="8" style="text-align: center;font-weight: 14px;">
                                        <b>Warehouse Fabric Summary</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td :colspan="8"  style="text-align: center;font-weight: 10px;">
                                        <b>Date: {{ item.input.date }}</b>
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                        <div class="report-section-fixed table-container" id="printArea">
                            <table class="table table-bordered table-sm" border="1">
                                <thead class="bg-primary">
                                    <tr class="text-center sticky-head">
                                        <th class="bg-primary text-white" rowspan="3">Warehouse</th>
                                        <th class="bg-primary text-white" rowspan="3">Buyer</th>
                                        <th class="bg-primary text-white" style="text-wrap: auto;" rowspan="3">Opening Roll Count</th>
                                        <th class="bg-primary text-white" colspan="4">Opening Yds</th>
                                        <th class="bg-primary text-white" colspan="3">Day Fabric Received Yds</th>
                                        <th class="bg-primary text-white" colspan="3">Day Cutting Issue Yds</th>
                                        <th class="bg-primary text-white" colspan="3">Day GSL Issue Yds</th>
                                        <th class="bg-primary text-white" colspan="3">Total Day Issue Yds</th>
                                        <th class="bg-primary text-white" colspan="3">Cutting Return</th>
                                        <th class="bg-primary text-white" colspan="9">Transfer From (this)</th>
                                        <th class="bg-primary text-white" colspan="9">Receive Into (this)</th>
                                        <th class="bg-primary text-white" style="text-wrap: auto;" rowspan="3">Closing Roll Count</th>
                                        <th class="bg-primary text-white" colspan="4">Closing Yds</th>
                                    </tr>
                                    <tr class="text-center sticky-head" style="top: 32px;">
                                        <th class="bg-primary text-white" rowspan="2">Total</th>
                                        <th class="bg-primary text-white" rowspan="2">Fabric</th>
                                        <th class="bg-primary text-white" rowspan="2">Pocketing</th>
                                        <th class="bg-primary text-white" rowspan="2">Interlining</th>

                                        <!-- <th class="bg-primary text-white">Total</th> -->
                                        <th class="bg-primary text-white" rowspan="2">Fabric</th>
                                        <th class="bg-primary text-white" rowspan="2">Pocketing</th>
                                        <th class="bg-primary text-white" rowspan="2">Interlining</th>

                                        <!-- <th class="bg-primary text-white">Total</th> -->
                                        <th class="bg-primary text-white" rowspan="2">Fabric</th>
                                        <th class="bg-primary text-white" rowspan="2">Pocketing</th>
                                        <th class="bg-primary text-white" rowspan="2">Interlining</th>

                                        <!-- <th class="bg-primary text-white">Total</th> -->
                                        <th class="bg-primary text-white" rowspan="2">Fabric</th>
                                        <th class="bg-primary text-white" rowspan="2">Pocketing</th>
                                        <th class="bg-primary text-white" rowspan="2">Interlining</th>

                                        <!-- <th class="bg-primary text-white">Total</th> -->
                                        <th class="bg-primary text-white" rowspan="2">Fabric</th>
                                        <th class="bg-primary text-white" rowspan="2">Pocketing</th>
                                        <th class="bg-primary text-white" rowspan="2">Interlining</th>

                                        <th class="bg-primary text-white" rowspan="2">Fabric</th>
                                        <th class="bg-primary text-white" rowspan="2">Pocketing</th>
                                        <th class="bg-primary text-white" rowspan="2">Interlining</th>

                                        <th class="bg-primary text-white" colspan="3">Fabric</th>
                                        <th class="bg-primary text-white" colspan="3">Pocketing</th>
                                        <th class="bg-primary text-white" colspan="3">Interlining</th>

                                        <th class="bg-primary text-white" colspan="3">Fabric</th>
                                        <th class="bg-primary text-white" colspan="3">Pocketing</th>
                                        <th class="bg-primary text-white" colspan="3">Interlining</th>

                                        <th class="bg-primary text-white" rowspan="2">Total</th>
                                        <th class="bg-primary text-white" rowspan="2">Fabric</th>
                                        <th class="bg-primary text-white" rowspan="2">Pocketing</th>
                                        <th class="bg-primary text-white" rowspan="2">Interlining</th>
                                    </tr>
                                    <tr class="text-center sticky-head" style="top: 65px;">
                                        <!-- Fabric -->
                                        <th class="bg-primary text-white">Floating</th>
                                        <th class="bg-primary text-white">Receive</th>
                                        <th class="bg-primary text-white">Reject</th>
                                        
                                        <!-- Pocketing -->
                                        <th class="bg-primary text-white">Floating</th>
                                        <th class="bg-primary text-white">Receive</th>
                                        <th class="bg-primary text-white">Reject</th>
                                        
                                        <!-- Interlining -->
                                        <th class="bg-primary text-white">Floating</th>
                                        <th class="bg-primary text-white">Receive</th>
                                        <th class="bg-primary text-white">Reject</th>

                                        <!-- Fabric -->
                                        <th class="bg-primary text-white">Floating</th>
                                        <th class="bg-primary text-white">Receive</th>
                                        <th class="bg-primary text-white">Reject</th>
                                        
                                        <!-- Pocketing -->
                                        <th class="bg-primary text-white">Floating</th>
                                        <th class="bg-primary text-white">Receive</th>
                                        <th class="bg-primary text-white">Reject</th>
                                        
                                        <!-- Interlining -->
                                        <th class="bg-primary text-white">Floating</th>
                                        <th class="bg-primary text-white">Receive</th>
                                        <th class="bg-primary text-white">Reject</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="item.data.length === 0">
                                        <tr><td colspan="8" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                    </template>
                                    <template v-else>
                                        <template v-for="(warehouse,i) in item.data">
                                            <tr v-for="(byr,j) in Object.values(warehouse.buyers)" :key="`${i}_${j}`">
                                                <td style="text-align: center;" :rowspan="Object.values(warehouse.buyers).length" v-if="j===0">{{ warehouse.name }}</td>
                                                <td style="text-align: center;">{{ byr.b_name }}</td>
                                                <td style="text-align: center; background-color: lightgoldenrodyellow;">{{ byr.opening_count }}</td>
                                                <template v-if="byr.opening > 0">
                                                    <td style="text-align: center; background-color: lightgoldenrodyellow; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('opening', -1, byr.b_id, warehouse.id)">{{ numberFormat(byr.opening) }}</td>
                                                </template>
                                                <template v-else>
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.opening) }}</td>
                                                </template>
                                                <!-- <template v-if="byr.opening_fabric > 0">
                                                    <td style="text-align: center; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('opening', 23, byr.b_id, warehouse.id)">{{ numberFormat(byr.opening_fabric) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.opening_fabric) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.opening_pocketing > 0">
                                                    <td style="text-align: center; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('opening', 24, byr.b_id, warehouse.id)">{{ numberFormat(byr.opening_pocketing) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.opening_pocketing) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.opening_interlining > 0">
                                                    <td style="text-align: center; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('opening', 58, byr.b_id, warehouse.id)">{{ numberFormat(byr.opening_interlining) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.opening_interlining) }}</td>
                                                <!-- </template> -->
                                                <!-- <td style="text-align: center; font-size: 11px;" @click="openDetailsModal('opening', 23, byr.b_id, warehouse.id)">{{ numberFormat(byr.opening_fabric) }}</td> -->
                                                <!-- <td style="text-align: center; font-size: 11px;" @click="openDetailsModal('opening', 24, byr.b_id, warehouse.id)">{{ numberFormat(byr.opening_pocketing) }}</td> -->
                                                <!-- <td style="text-align: center; font-size: 11px;" @click="openDetailsModal('opening', 58, byr.b_id, warehouse.id)">{{ numberFormat(byr.opening_interlining) }}</td> -->
                                                <!-- <td style="text-align: center; background-color: lightgoldenrodyellow;">{{ numberFormat(byr.received) }}</td> -->
                                                <!-- <template v-if="byr.received_fabric > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('received', 23, byr.b_id, warehouse.id)">{{ numberFormat(byr.received_fabric) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.received_fabric) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.received_pocketing > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('received', 24, byr.b_id, warehouse.id)">{{ numberFormat(byr.received_pocketing) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.received_pocketing) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.received_interlining > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('received', 58, byr.b_id, warehouse.id)">{{ numberFormat(byr.received_interlining) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.received_interlining) }}</td>
                                                <!-- </template> -->

                                                <!-- <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.received_fabric) }}</td> -->
                                                <!-- <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.received_pocketing) }}</td> -->
                                                <!-- <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.received_interlining) }}</td> -->
                                                <!-- <td style="text-align: center; background-color: lightgoldenrodyellow;">{{ numberFormat(byr.issued) }}</td> -->
                                                 
                                                <!-- <template v-if="byr.issued_fabric > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('issue', 23, byr.b_id, warehouse.id)">{{ numberFormat(byr.issued_fabric) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.issued_fabric) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.issued_pocketing > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('issue', 24, byr.b_id, warehouse.id)">{{ numberFormat(byr.issued_pocketing) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.issued_pocketing) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.issued_interlining > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('issue', 58, byr.b_id, warehouse.id)">{{ numberFormat(byr.issued_interlining) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.issued_interlining) }}</td>
                                                <!-- </template> -->
                                                <!-- <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.issued_fabric) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.issued_pocketing) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.issued_interlining) }}</td> -->
                                                <!-- <td style="text-align: center; background-color: lightgoldenrodyellow;">{{ numberFormat(byr.gsl_issued) }}</td> -->
                                                 
                                                <!-- <template v-if="byr.gsl_issued_fabric > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('gsl_issue', 23, byr.b_id, warehouse.id)">{{ numberFormat(byr.gsl_issued_fabric) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.gsl_issued_fabric) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.gsl_issued_pocketing > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('gsl_issue', 24, byr.b_id, warehouse.id)">{{ numberFormat(byr.gsl_issued_pocketing) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.gsl_issued_pocketing) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.gsl_issued_interlining > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('gsl_issue', 58, byr.b_id, warehouse.id)">{{ numberFormat(byr.gsl_issued_interlining) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.gsl_issued_interlining) }}</td>
                                                <!-- </template> -->
                                                <!-- <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.gsl_issued_fabric) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.gsl_issued_pocketing) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.gsl_issued_interlining) }}</td> -->
                                                <!-- <td style="text-align: center; background-color: lightgoldenrodyellow;">{{ numberFormat(byr.total_day_issued) }}</td> -->
                                                
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.fabric_issue_return) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.pocketing_issue_return) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.interlining_issue_return) }}</td>

                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.total_day_issued_fabric) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.total_day_issued_pocketing) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.total_day_issued_interlining) }}</td>

                                                <!-- Transfer from Request unit like ceil -->
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_from_floating_fabric) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_from_received_fabric) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_from_rejected_fabric) }}</td>

                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_from_floating_pocketing) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_from_received_pocketing) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_from_rejected_pocketing) }}</td>

                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_from_floating_interlining) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_from_received_interlining) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_from_rejected_interlining) }}</td>
                                                
                                                <!-- End: Transfer from Request unit like ceil -->
                                                
                                                <!-- Receive init Request unit like ceil -->
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_to_floating_fabric) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_to_received_fabric) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_to_rejected_fabric) }}</td>

                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_to_floating_pocketing) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_to_received_pocketing) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_to_rejected_pocketing) }}</td>

                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_to_floating_interlining) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_to_received_interlining) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.transfer_to_rejected_interlining) }}</td>
                                                
                                                <!-- End: Receive into Request unit like ceil -->
                                                
                                                <td style="text-align: center; background-color: lightgoldenrodyellow;">{{ byr.closing_count }}</td>
                                                <template v-if="byr.closing > 0">
                                                    <td style="text-align: center; background-color: lightgoldenrodyellow; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('closing', -1, byr.b_id, warehouse.id)">{{ numberFormat(byr.closing) }}</td>
                                                </template>
                                                <template v-else>
                                                    <td style="text-align: center; background-color: lightgoldenrodyellow;">{{ numberFormat(byr.closing) }}</td>
                                                </template>
                                                <!-- <template v-if="byr.closing_fabric > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('closing', 23, byr.b_id, warehouse.id)">{{ numberFormat(byr.closing_fabric) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.closing_fabric) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.closing_pocketing > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('closing', 24, byr.b_id, warehouse.id)">{{ numberFormat(byr.closing_pocketing) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.closing_pocketing) }}</td>
                                                <!-- </template> -->
                                                <!-- <template v-if="byr.closing_interlining > 0">
                                                    <td style="text-align: center; font-size: 11px; cursor: pointer; color:cornflowerblue;" @click="openDetailsModal('closing', 58, byr.b_id, warehouse.id)">{{ numberFormat(byr.closing_interlining) }}</td>
                                                </template>
                                                <template v-else> -->
                                                    <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.closing_interlining) }}</td>
                                                <!-- </template> -->
                                                <!-- <td style="text-align: center; background-color: lightgoldenrodyellow;">{{ numberFormat(byr.closing) }}</td> -->
                                                <!-- <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.closing_fabric) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.closing_pocketing) }}</td>
                                                <td style="text-align: center; font-size: 11px;">{{ numberFormat(byr.closing_interlining) }}</td> -->
                                                <!-- <td class="text-primary" style="text-align: center;cursor: pointer;" @click="rollInformation(warehouse.name,byr)">{{ numberFormat(byr.inv_roll) }}</td>
                                                <td style="text-align: center;cursor: pointer;" @click="rollInformation(warehouse.name,byr)">{{ numberFormat(byr.inv_yds) }}</td> -->
                                            </tr>
                                            <tr :key="i" style="background: #ffebcc;">
                                                <td colspan="2" style="text-align: center;"><b>{{ warehouse.name }} Total</b></td>
                                                <td style="text-align: center;"><b>{{ warehouse.opening_count }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_opening) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_opening_fabric) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_opening_pocketing) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_opening_interlining) }}</b></td>
                                                <!-- <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_received) }}</b></td> -->
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_received_fabric) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_received_pocketing) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_received_interlining) }}</b></td>
                                                <!-- <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_issued) }}</b></td> -->
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_issued_fabric) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_issued_pocketing) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_issued_interlining) }}</b></td>
                                                <!-- <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_gsl_issued) }}</b></td> -->
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_gsl_issued_fabric) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_gsl_issued_pocketing) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_gsl_issued_interlining) }}</b></td>
                                                <!-- <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_day_issued) }}</b></td> -->
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_day_issued_fabric) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_day_issued_pocketing) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_day_issued_interlining) }}</b></td>
                                                
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>

                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td>-</td>
                                                <td style="text-align: center;"><b>{{ warehouse.closing_count }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_closing) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_closing_fabric) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_closing_pocketing) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(warehouse.total_closing_interlining) }}</b></td>
                                            </tr>
                                        </template>
                                        <tr style="background: #d5ffd6;">
                                            <td colspan="2" style="text-align: center;"><b>Grand Total</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{opening_count}) => parseFloat(total)+parseFloat(opening_count||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_opening}) => parseFloat(total)+parseFloat(total_opening||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_opening_fabric}) => parseFloat(total)+parseFloat(total_opening_fabric||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_opening_pocketing}) => parseFloat(total)+parseFloat(total_opening_pocketing||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_opening_interlining}) => parseFloat(total)+parseFloat(total_opening_interlining||0),0)) }}</b></td>
                                            <!-- <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_received}) => parseFloat(total)+parseFloat(total_received||0),0)) }}</b></td> -->
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_received_fabric}) => parseFloat(total)+parseFloat(total_received_fabric||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_received_pocketing}) => parseFloat(total)+parseFloat(total_received_pocketing||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_received_interlining}) => parseFloat(total)+parseFloat(total_received_interlining||0),0)) }}</b></td>
                                            <!-- <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_issued}) => parseFloat(total)+parseFloat(total_issued||0),0)) }}</b></td> -->
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_issued_fabric}) => parseFloat(total)+parseFloat(total_issued_fabric||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_issued_pocketing}) => parseFloat(total)+parseFloat(total_issued_pocketing||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_issued_interlining}) => parseFloat(total)+parseFloat(total_issued_interlining||0),0)) }}</b></td>
                                            <!-- <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_gsl_issued}) => parseFloat(total)+parseFloat(total_gsl_issued||0),0)) }}</b></td> -->
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_gsl_issued_fabric}) => parseFloat(total)+parseFloat(total_gsl_issued_fabric||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_gsl_issued_pocketing}) => parseFloat(total)+parseFloat(total_gsl_issued_pocketing||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_gsl_issued_interlining}) => parseFloat(total)+parseFloat(total_gsl_issued_interlining||0),0)) }}</b></td>
                                            <!-- <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_day_issued}) => parseFloat(total)+parseFloat(total_day_issued||0),0)) }}</b></td> -->
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_day_issued_fabric}) => parseFloat(total)+parseFloat(total_day_issued_fabric||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_day_issued_pocketing}) => parseFloat(total)+parseFloat(total_day_issued_pocketing||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_day_issued_interlining}) => parseFloat(total)+parseFloat(total_day_issued_interlining||0),0)) }}</b></td>
                                            
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>

                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{closing_count}) => parseFloat(total)+parseFloat(closing_count||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_closing}) => parseFloat(total)+parseFloat(total_closing||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_closing_fabric}) => parseFloat(total)+parseFloat(total_closing_fabric||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_closing_pocketing}) => parseFloat(total)+parseFloat(total_closing_pocketing||0),0)) }}</b></td>
                                            <td style="text-align: center;"><b>{{ numberFormat(item.data.reduce((total,{total_closing_interlining}) => parseFloat(total)+parseFloat(total_closing_interlining||0),0)) }}</b></td>
                                        </tr>

                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-4 d-flex">
                                 <a class="view prev_btn-job" @click="dialog=false" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                    Roll Information
                                </h5>
                            </div>
                            <div class="col-md-8 text-right">

                                <button type="button" class="btn btn-sm btn-success" @click="rollExcelDownload()" data-toggle="tooltip"
                                    data-placement="top" title="Print Excel Report" data-original-title="Print Excel Report" style="font-size: 14px; margin-left: 6px;">
                                    <i class="las la-file-excel"></i>
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 20px">
                        <template v-if="table_loader">
                            <div class="row">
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
                        </template>
                        <template v-else>
                            <div class="col-md-12" id="roll-section">
                                <table class="table table-sm table-bordered" border="1">
                                    <thead>
                                        <tr class="text-center bg-primary">
                                            <th style="text-align: center;">Sl</th>
                                            <th style="text-align: center;">Challan No</th>
                                            <th style="text-align: center;">Gate In Code</th>
                                            <th style="text-align: center;">Receive Date</th>
                                            <th style="text-align: center;">Buyer</th>
                                            <th style="text-align: center;">Warehouse</th>
                                            <th style="text-align: center;">Bin</th>
                                            <th style="text-align: center;">Stage</th>
                                            <th style="text-align: center;">Roll</th>
                                            <th style="text-align: center;">Qty (Yds)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="Object.values(roll_data.rolls).length">
                                            <tr>
                                                <td style="text-align: right;" colspan="9"><b>Total</b></td>
                                                <td style="text-align: center;">{{ numberFormat(Object.values(roll_data.rolls).reduce((total,{qty}) => parseFloat(total)+parseFloat(qty||0),0)) }}</td>
                                            </tr>
                                            <tr v-for="(roll,i) in Object.values(roll_data.rolls)" :key="i">
                                                <td style="text-align: center;">{{ i+1 }}</td>
                                                <td style="text-align: center;">{{ roll.challan_no }}</td>
                                                <td style="text-align: center;">{{ roll.gate_in_code }}</td>
                                                <td style="text-align: center;">{{ roll.receive_date }}</td>
                                                <td style="text-align: center;">{{ roll_data.buyer }}</td>
                                                <td style="text-align: center;">{{ roll_data.warehouse }}</td>
                                                <td style="text-align: center;">{{ roll.bin_name }}</td>
                                                <td style="text-align: center;">{{ rollStatusMap[parseInt(roll.roll_stage)] }}</td>
                                                <td style="text-align: center;">{{ roll.roll_no }}</td>
                                                <td style="text-align: center;">{{ roll.qty }}</td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr><td colspan="10" class="text-center text-danger">No Data Available</td></tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="modal right fade"
            id="right_modal_common"
            tabindex="-1"
            role="dialog"
            aria-labelledby="right_modal_common"
            data-backdrop="false"
            aria-hidden="true"
            >
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content" v-if="this.responseData != null">
                    <!-- HEADER -->
                    <div class="modal-header">
                        <div class="row w-100 align-items-center">
                        <div class="col-md-4 d-flex align-items-center">
                            <a
                            class="view prev_btn-job"
                            data-toggle="tooltip"
                            data-dismiss="modal"
                            data-placement="top"
                            title="Back to Report"
                            >
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5> {{ responseData.data.title }}</h5>
                        </div>
                        <div class="col-4 p-0 text-center"></div>
                        <div class="col-md-4 d-flex justify-content-end">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        </div>
                    </div>

                    <!-- BODY -->
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                        <div class="modal-content-result" id="content-result-common">
                            <!-- Loading -->
                            <div v-if="loading" class="animationLoading text-center py-5">
                            <div id="container-loader">
                                <div id="one"></div>
                                <div id="two"></div>
                                <div id="three"></div>
                            </div>
                            <div id="four"></div>
                            <div id="five"></div>
                            <div id="six"></div>
                            </div>

                            <!-- Content -->
                            <div v-else class="item_section">
                            <div class="panel">
                                <div class="panel-body pl-0 pr-0" style="position: relative;">
                                    <template>
                                        <div class="table-container">
                                            <!-- ACTION BUTTONS -->
                                            <div class="action-buttons mb-2">
                                            <button @click="collapseAll" class="btn btn-sm btn-outline-secondary mr-2">
                                                <i class="fa fa-compress"></i> Collapse All
                                            </button>
                                            <button @click="expandAll" class="btn btn-sm btn-outline-secondary mr-2">
                                                <i class="fa fa-expand"></i> Expand All
                                            </button>
                                            <button @click="downloadExcel" class="btn btn-sm btn-success">
                                                <i class="fa fa-file-excel-o"></i> Download All
                                            </button>
                                            </div>

                                            <!-- TABLE -->
                                            <table class="table table-sm table-bordered sticky-table">
                                            <!-- FIXED HEADER -->
                                                <thead class="sticky-header">
                                                    <tr>
                                                    <th class="header-cell">Serial</th>
                                                    <th class="header-cell">Challan No</th>
                                                    <th class="header-cell">Gate In Code</th>
                                                    <th class="header-cell">Package</th>
                                                    <th class="header-cell">Receive Date</th>
                                                    <th class="header-cell">Buyer</th>
                                                    <th class="header-cell">Warehouse</th>
                                                    <th class="header-cell">Bin</th>
                                                    <th class="header-cell">Item</th>
                                                    <th class="header-cell">Order</th>
                                                    <th class="header-cell">Color</th>
                                                    <th class="header-cell">Article</th>
                                                    <th class="header-cell">Roll</th>
                                                    <th class="header-cell">Yds</th>
                                                    </tr>
                                                </thead>

                                                <!-- DYNAMIC BODY -->
                                                <tbody v-for="(rolls, stage) in responseData.data.details" :key="stage">
                                                    <template v-if="rolls && rolls.length > 0">
                                                        <!-- STICKY SUMMARY ROW -->
                                                        <tr class="sticky-summary" @click="toggleCollapse(stage)" style="cursor: pointer;">
                                                            <th class="summary-cell" colspan="9">
                                                            <i :class="collapsed[stage] ? 'fa fa-chevron-right' : 'fa fa-chevron-down'"></i>
                                                            {{ stage.charAt(0).toUpperCase() + stage.slice(1).toLowerCase() }}
                                                            </th>
                                                            <th class="summary-cell text-right" colspan="2">Number of Rolls: </th>
                                                            <th class="summary-cell text-left">
                                                            {{ responseData.data.summary.details.count[stage] || 0 }}
                                                            </th>
                                                            <th class="summary-cell text-right">Total: </th>
                                                            <th class="summary-cell text-right">
                                                            {{ (responseData.data.summary.details.total[stage]||0).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g,',') }}
                                                            </th>
                                                        </tr>

                                                        <!-- DATA ROWS -->
                                                        <template v-if="!collapsed[stage]">
                                                            <tr v-for="(data, i) in rolls" :key="stage+'_'+i">
                                                            <td class="data-cell">{{ i+1 }}</td>
                                                            <td class="data-cell">{{ data.challan }}</td>
                                                            <td class="data-cell">{{ data.gate_in_code }}</td>
                                                            <td class="data-cell">{{ data.package }}</td>
                                                            <td class="data-cell">
                                                                {{ data.receive_date ? new Date(data.receive_date).toLocaleDateString('en-GB') : '-' }}
                                                            </td>
                                                            <td class="data-cell">{{ data.buyer }}</td>
                                                            <td class="data-cell">{{ data.warehouse }}</td>
                                                            <td class="data-cell">{{ data.bin }}</td>
                                                            <td class="data-cell">{{ data.item }}</td>
                                                            <td class="data-cell">{{ data.order }}</td>
                                                            <td class="data-cell">{{ data.aw_clr_name }}</td>
                                                            <td class="data-cell">{{ data.article }}</td>
                                                            <td class="data-cell">{{ data.roll }}</td>
                                                            <td class="data-cell text-right">
                                                                {{ parseFloat(data.qty||0).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g,',') }}
                                                            </td>
                                                            </tr>
                                                        </template>
                                                    </template>
                                                </tbody>

                                                <!-- EMPTY STATE -->
                                                <tbody v-if="!responseData.data.details || Object.keys(responseData.data.details).length === 0">
                                                    <tr>
                                                    <td colspan="14" class="text-center py-4 data-cell">
                                                        <em>No roll data available</em>
                                                    </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="d-flex justify-content-center w-100">
                        
                        </div>
                    </div>
                </div>
            </div>
            </div>
    </div>
</template>
<script>

import * as XLSX from 'xlsx'

export default {
    name: "FabricWarehouseReport",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
            units:{
                1:"MBM GARMENTS LTD.",
                2:"CUTTING EDGE INDUSTRIES LTD.",
                3:"ABSOLUTE QUALITYWEAR LTD."
            },
            roll_data:{
                warehouse:null,
                buyer:null,
                rolls:[]
            },
            table_loader:false,
            dialog:false,
            rollStatusMap:{
                0: 'In Process',
                1: 'Inventory',
                2: 'Stock',
                3: 'Leftover',
                4: 'Rejected',
                5: 'Stock Booked',
                6: 'Mark as zero due to unbin and create roll'
            },
            rollModalOpened: false,
            passedDataToModal: null,
            loading: false,
            responseData: null,
            collapsed: {} // Tracks collapsed state per stage
        };
    },
    props: ["item", "fields"],

    created() {},

    computed: {

    },

    methods: {
        toggleCollapse(stage) {
            this.$set(this.collapsed, stage, !this.collapsed[stage])
        },
        collapseAll() {
            Object.keys(this.responseData.data.details).forEach(stage => {
                this.$set(this.collapsed, stage, true)
            })
        },
        expandAll() {
            Object.keys(this.responseData.data.details).forEach(stage => {
                this.$set(this.collapsed, stage, false)
            })
        },
        // downloadExcel() {
        // // Open all first
        //     this.expandAll()

        //     // Wait for DOM update
        //     this.$nextTick(() => {
        //         const wb = XLSX.utils.book_new()
        //         const allData = []

        //         // Add each stage
        //         Object.entries(this.responseData.data.details).forEach(([stage, rolls]) => {
        //         if (rolls && rolls.length > 0) {
        //             // Summary row
        //             allData.push([
        //             `${stage.toUpperCase()} - Count: ${this.responseData.data.summary.details.count[stage] || 0}`,
        //             `Total Yds: ${(this.responseData.data.summary.details.total[stage]||0).toFixed(2)}`,
        //             '', '', '', '', '', '', '', '', '', '', '', ''
        //             ])

        //             // Header
        //             allData.push([
        //             'Serial', 'Challan No', 'Gate In Code', 'Package', 'Receive Date',
        //             'Buyer', 'Warehouse', 'Bin', 'Item', 'Order', 'Color', 'Article', 'Roll', 'Yds'
        //             ])

        //             // Data rows
        //             rolls.forEach((data, i) => {
        //             allData.push([
        //                 i + 1,
        //                 data.challan || '',
        //                 data.gate_in_code || '',
        //                 data.package || '',
        //                 data.receive_date ? new Date(data.receive_date).toLocaleDateString('en-GB') : '',
        //                 data.buyer || '',
        //                 data.warehouse || '',
        //                 data.bin || '',
        //                 data.item || '',
        //                 data.order || '',
        //                 data.aw_clr_name || '',
        //                 data.article || '',
        //                 data.roll || '',
        //                 parseFloat(data.qty || 0).toFixed(2)
        //             ])
        //             })

        //             // Spacer
        //             allData.push([])
        //         }
        //         })

        //         const ws = XLSX.utils.aoa_to_sheet(allData)
        //         XLSX.utils.book_append_sheet(wb, ws, 'Roll Details')

        //         // Generate blob and download
        //         const wbout = XLSX.write(wb, { bookType: 'xlsx', type: 'array' })
        //         const blob = new Blob([wbout], { type: 'application/octet-stream' })
        //         const url = window.URL.createObjectURL(blob)
        //         const a = document.createElement('a')
        //         a.href = url
        //         a.download = `Roll_Report_${new Date().toLocaleDateString('en-GB').replace(/\//g, '-')}.xlsx`
        //         a.click()
        //         window.URL.revokeObjectURL(url)
        //     })
        // },
            
        downloadExcel() {
    // --------------------------------------------------------------
    // 1. SAFETY GUARD – wait for data
    // --------------------------------------------------------------
    if (!this.responseData || !this.responseData.data || !this.responseData.data.details) {
        this.$toast.error('Please wait until the report is loaded.');
        return;
    }

    const wb = XLSX.utils.book_new();

    // --------------------------------------------------------------
    // 2. Summary Sheet (Grand Total of all stages)
    // --------------------------------------------------------------
    const summary = this.responseData.data.summary.details;
    const totalRolls = Object.values(summary.count || {}).reduce((a, b) => a + b, 0);
    const totalYds = Object.values(summary.total || {}).reduce((a, b) => a + b, 0);

    const summaryRow = [
        "Grand Total", totalRolls, totalYds.toFixed(2)
    ];

    const summaryWs = XLSX.utils.aoa_to_sheet([
        ['Roll Summary Report'],
        [],
        ['Stage', 'Number of Rolls', 'Total Yds'],
        ...Object.keys(summary.count || {}).map(stage => [
            stage.charAt(0).toUpperCase() + stage.slice(1).toLowerCase(),
            summary.count[stage] || 0,
            (summary.total[stage] || 0).toFixed(2)
        ]),
        [],
        summaryRow
    ]);

    // Style header
    const headerAddr = XLSX.utils.encode_cell({ r: 0, c: 0 });
    if (summaryWs[headerAddr]) {
        summaryWs[headerAddr].s = { font: { bold: true, sz: 14 } };
    }

    // Style table headers
    for (let c = 0; c < 3; c++) {
        const addr = XLSX.utils.encode_cell({ r: 2, c });
        if (summaryWs[addr]) {
            summaryWs[addr].s = {
                font: { bold: true },
                fill: { patternType: 'solid', fgColor: { rgb: 'FF00BCD4' } },
                font: { color: { rgb: 'FFFFFFFF' } }
            };
        }
    }

    // Style grand total
    const grandTotalRow = Object.keys(summary.count || {}).length + 4;
    for (let c = 8; c < 14; c++) {
        const addr = XLSX.utils.encode_cell({ r: grandTotalRow, c });
        if (summaryWs[addr]) {
            summaryWs[addr].s = { font: { bold: true }, alignment: { horizontal: 'right' } };
        }
    }

    summaryWs['!cols'] = this._colWidths([summaryRow]);
    XLSX.utils.book_append_sheet(wb, summaryWs, 'Summary');

    // --------------------------------------------------------------
    // 3. One Sheet Per Stage
    // --------------------------------------------------------------
    const headers = [
        'Serial', 'Challan No', 'Gate In Code', 'Package', 'Receive Date',
        'Buyer', 'Warehouse', 'Bin', 'Item', 'Order', 'Color', 'Article', 'Roll', 'Yds'
    ];

    Object.entries(this.responseData.data.details).forEach(([stage, rolls], idx) => {
        if (!rolls || rolls.length === 0) return;

        const sheetData = [headers];

        // Stage Summary Row
        sheetData.push([
            '', '', '', '', '', '', '', '',
            'Stage Total',
            '', '', '',
            summary.count[stage] || 0,
            (summary.total[stage] || 0).toFixed(2)
        ]);

        // Data Rows
        rolls.forEach((data, i) => {
            sheetData.push([
                i + 1,
                data.challan || '',
                data.gate_in_code || '',
                data.package || '',
                data.receive_date ? new Date(data.receive_date).toLocaleDateString('en-GB') : '',
                data.buyer || '',
                data.warehouse || '',
                data.bin || '',
                data.item || '',
                data.order || '',
                data.aw_clr_name || '',
                data.article || '',
                data.roll || '',
                parseFloat(data.qty || 0).toFixed(2)
            ]);
        });

        const ws = XLSX.utils.aoa_to_sheet(sheetData);

        // Header: Teal + White Text
        headers.forEach((_, c) => {
            const addr = XLSX.utils.encode_cell({ r: 0, c });
            if (ws[addr]) {
                ws[addr].s = {
                    font: { bold: true, color: { rgb: 'FFFFFFFF' } },
                    alignment: { horizontal: 'center', vertical: 'center' },
                    fill: { patternType: 'solid', fgColor: { rgb: 'FF00BCD4' } }
                };
            }
        });

        // Stage Total Row: Bold, right-aligned
        for (let c = 0; c < headers.length; c++) {
            const addr = XLSX.utils.encode_cell({ r: 1, c });
            if (ws[addr] && ws[addr].v !== '') {
                ws[addr].s = {
                    font: { bold: true },
                    alignment: { horizontal: c >= 12 ? 'right' : 'left' }
                };
            }
        }

        ws['!cols'] = this._colWidths(sheetData);
        const safeName = this._safeSheetName(stage, idx);
        XLSX.utils.book_append_sheet(wb, ws, safeName);
    });

    // --------------------------------------------------------------
    // 4. Export
    // --------------------------------------------------------------
    XLSX.writeFile(wb, `Roll_Report_${new Date().toLocaleDateString('en-GB').replace(/\//g, '-')}.xlsx`);
},

_colWidths(data) {
    return data[0].map((_, i) => {
        let max = 10;
        for (const row of data) {
            const v = row[i] ? row[i].toString() : '';
            max = Math.max(max, v.length + 2);
        }
        return { wch: max };
    });
},
_safeSheetName(name, idx) {
    let s = (name || '').replace(/[\\\/*\[\]:?]/g, '').trim().substring(0, 28);
    return s || `Stage${idx + 1}`;
},
        openDetailsModal(type, item, buyer, warehouse, rolls = null) { // type -> opening, received, issue, gsl_issue, total_issue, closing
            console.log(type, buyer, warehouse, rolls);
            
            let params =  { params : {
                    fields: this.fields,
                    type: type,
                    buyer: buyer,
                    warehouse: warehouse,
                    item: item,
                    rolls: rolls
                }
            };

            this.rollModalOpened = true;

            $("#right_modal_common").modal('show');

            this.loading = true;
            axios.get("/store_inventory/reports/get-roll-informations", params)
                .then(res => {
                    this.responseData = res.data
                    this.loading = false;
                    console.log(res.data);
                })
        },
        rollInformation(warehouse_name,buyer_data)
        {
            this.roll_data.warehouse = warehouse_name;
            this.roll_data.buyer = buyer_data.b_name;
            this.roll_data.rolls = [];
            this.table_loader = true;
            this.dialog=true;
            axios.post("/store_inventory/reports/roll-informations",{ rolls:buyer_data.rolls, unit:this.fields.unit})
            .then(response => {
                this.table_loader = false;
                this.roll_data.rolls = response.data;
            })
            .catch(error => {
                this.roll_data.rolls = [];
            });
        },
        onScroll: function (event) {},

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

        // excelDownload() {
        //     var location = 'data:application/vnd.ms-excel;base64,';
        //     var excelTemplate = '<html> ' +
        //         '<head> ' +
        //         '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
        //         '</head> ' +
        //         '<body> ' +
        //         document.getElementById("printArea").innerHTML +
        //         '</body> ' +
        //         '</html>'
        //     window.location.href = location + window.btoa(excelTemplate);
        //     return false;
        // },
        excelDownload() {
            var excelTemplate = '<html> ' +
                '<head> ' +
                '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
                '</head> ' +
                '<body> ' +
                document.getElementById("report-section").innerHTML +
                '</body> ' +
                '</html>';

            // Create a Blob with the HTML content
            var blob = new Blob([excelTemplate], { type: 'application/vnd.ms-excel' });

            // Create a download link
            var link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'warehouse-fabric-summary.xls';

            // Trigger download
            link.click();

            return false;
        },
        rollExcelDownload() {
            var excelTemplate = '<html> ' +
                '<head> ' +
                '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/> ' +
                '</head> ' +
                '<body> ' +
                document.getElementById("roll-section").innerHTML +
                '</body> ' +
                '</html>';

            // Create a Blob with the HTML content
            var blob = new Blob([excelTemplate], { type: 'application/vnd.ms-excel' });

            // Create a download link
            var link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'rolls.xls';

            // Trigger download
            link.click();

            return false;
        },

        // Helper function to convert a UTF-8 string to a binary string
        utf8ToBinaryString(str) {
            var utf8Bytes = new TextEncoder().encode(str);
            let binary = '';
            for (let i = 0; i < utf8Bytes.length; i++) {
                binary += String.fromCharCode(utf8Bytes[i]);
            }
            return binary;
        },

        printIssueReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/btb-cirtificate-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },

        numberFormat(value) {
            return new Intl.NumberFormat('en-BD', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(value);
        }

    },

    mounted() {
        // this.image_src = window.location.origin + this.item.unit.hr_unit_logo;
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

.table-container {
  max-height: 70vh;
  overflow-y: auto;
  /* border: 1px solid #ddd; */
  border-radius: 4px;
}

/* TABLE */
.sticky-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
}

/* FIXED HEADER */
.sticky-header {
  position: sticky;
  top: 0;
  z-index: 10;
  background: #0baabb;
}

/* FIXED SUMMARY ROW */
.sticky-summary {
  position: sticky;
  top: 55px; /* Height of <thead> row */
  z-index: 9;
  background: cornsilk !important;
}

/* CELL STYLING */
.header-cell,
.summary-cell,
.data-cell {
  max-width: 130px !important;
  width: 130px !important;
  white-space: normal !important;
  word-wrap: break-word;
  overflow-wrap: break-word;
  padding: 8px 6px !important;
  font-size: 13px;
  line-height: 1.4;
  vertical-align: middle;
}

.header-cell {
  background: #0baabb;
  color: white;
  text-align: center;
  font-weight: 600;
}

.summary-cell {
  background: cornsilk;
  font-weight: 600;
}

.summary-cell:hover {
  background: #f0e68c !important;
}

tr:nth-child(even) td.data-cell {
  background-color: #f9f9f9;
}

i.fa {
  margin-right: 6px;
  font-size: 12px;
}
</style>
