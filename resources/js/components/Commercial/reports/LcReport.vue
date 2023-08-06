<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">

                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 50%; float: left">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printLc()"
                                        data-toggle="tooltip" data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                </div>

                            </div>
                        </div>
                        <h4 class="text-center">LC Report</h4>
                        <hr>
                        <div class="report-lcaf-fixed" id="printArea" v-if="fields.lc_app_type == 0 && fields.lc_app_bank == 0">
                            <table class="table table-borderless branchAddress" style="margin-top: 34mm;margin-left: 5mm;">
                                <tr>
                                    <th class="lcaf-th" style="font-size: 10px;font-weight: 900;">
                                        <br>
                                        {{ data.branch != null ? data.branch.branch_name : '' }}
                                        <br>
                                        <br>
                                        {{ data.branch != null ? data.branch.address : '' }}
                                    </th>
                                </tr>
                            </table>

                            <table class="table table-borderless beneficiaryAddress"
                                style="margin-top: 42mm;margin-left: 5mm;">
                                <tr>
                                    <th class="lcaf-th"
                                        style="font-size: 8px; line-height: 1;font-weight: 900;height: 10mm;">{{
                                            data.supplier.sup_name
                                        }}
                                        <br>{{
                                            data.supplier_address
                                        }}
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless openersAddress" style="margin-top: 13mm;margin-left: 5mm;">
                                <tr>
                                    <th class="lcaf-th" style="font-size: 8px; line-height: 1;font-weight: 900;">
                                        {{ data.unit.hr_unit_name }}
                                        <br>
                                        {{ data.unit.hr_unit_address }}
                                    </th>
                                </tr>
                            </table>

                            <table class="table table-borderless draftUnit" style="margin-top: 6mm;margin-left: 5mm;">
                                <tr>
                                    <th class="lcaf-th"
                                        style="font-size: 10px; line-height: 1;font-weight: 900;width: 40mm;">US$ {{
                                            data.total_amend_amount
                                        }}</th>
                                    <th class="lcaf-th draftMid"
                                        style="font-size: 8px; line-height: 1;font-weight: 900;width: 50mm;">
                                        U.S.Dollars {{ data.amount_word }} only</th>
                                    <th class="lcaf-th draftLas"
                                        style="font-size: 8px; line-height: 1;font-weight: 900;padding-left: 10mm;">{{
                                            data.lc_period
                                        }} Day {{ data.lc_type_name }} <br> {{ data.from_date_name }}</th>
                                    <th class="lcaf-th ">&nbsp;</th>
                                </tr>
                            </table>
                            <table class="table table-borderless shipmentOfAddress"
                                style="margin-top: 10mm;margin-left: 5mm; margin-right: 5mm;">
                                <tr>
                                    <th class="lcaf-th">
                                        <p class="lcaf-th" v-if="data.lc_status == 'Foreign'"
                                            style="font-size: 10px; line-height: 1;font-weight: 900;padding-right: 10mm;text-transform:uppercase;text-align: end ;">
                                            {{ fields.from_address }}
                                        </p>
                                        <p class="lcaf-th" v-if="data.lc_status == 'Local'"
                                            style="font-size: 10px; line-height: 1;font-weight: 900;padding-right: 10mm;text-transform:uppercase;text-align: end ;">
                                            Bangladesh
                                        </p>
                                        <br>
                                        <p
                                            style="font-size: 10px; line-height: 1;font-weight: 900;padding-right: 10mm;text-transform:uppercase;height: 22mm;">
                                            <span>SHIPMENT OF {{ data.btb_item }} FOR 100% EXPORT ORIENTED READYMADE
                                                GARMENTS AS PER
                                                PROFORMA
                                                INVOICE NOS.</span><span v-for="(pi, pi_index) in data.pi_info">{{
                                                    pi.pi_no
                                                }} DT-{{ pi.pi_date }} <span
                                                    v-if="pi_index !== Object.keys(data.pi_info).length - 1">,
                                                </span></span><span>OF THE BENEFICIARY.</span>
                                        </p>
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless " style="margin-top: 7mm; margin-right: 5mm;">
                                <tr>
                                    <th class="lcaf-th">
                                        <div class="d-flex flex-row" style="justify-content: space-between;">
                                            <div>
                                                <p
                                                    style="font-size: 8px; line-height: 1;font-weight: 600;padding-left: 8mm;padding-top: 2mm;">
                                                    <span class="lcaf-th border text-center"
                                                        style="text-transform:uppercase; border: 1px solid black!important;">x</span>
                                                    <span>
                                                        PACKING LIST IN SEXTUPLICATE
                                                    </span>
                                                </p>
                                            </div>
                                            <div>
                                                <p
                                                    style="text-align: end;font-size: 8px; line-height: 1;font-weight: 900;padding-right: 10mm;">
                                                    <span class="lcaf-th" style="text-transform:uppercase">
                                                        {{ data.lc_contract_no }}
                                                        <br>
                                                        {{ data.contract_issue_date }}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>

                                        <p
                                            style="text-align: end;font-size: 8px; line-height: 1;font-weight: 900;padding-top:4mm;padding-right: 10mm;">
                                            <span class="lcaf-th" style="text-transform:uppercase">
                                                {{ data.irc_no }}
                                            </span>
                                        </p>
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless portOfCountryDes" style="margin-top: 22mm;">
                                <tr>
                                    <th style="padding-left: 25mm;    width: 90mm;">

                                        <p class="lcaf-th" v-if="data.lc_status == 'Foreign'"
                                            style="text-transform:uppercase;font-size: 8px; line-height: 1;font-weight: 900;">
                                            ANY PORT OF {{ fields.from_address }}
                                        </p>
                                        <p class="lcaf-th" v-if="data.lc_status == 'Local'"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;">
                                            BENEFICIARY'S FACTORY PREMISES
                                        </p>

                                    </th>
                                    <th>
                                        <p class="lcaf-th" v-if="data.lc_status == 'Foreign'"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;">
                                            {{ fields.to_address }}
                                        </p>
                                        <p class="lcaf-th" v-if="data.lc_status == 'Local'"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;">
                                            APPLICANT'S FACTORY PREMISES
                                        </p>
                                    </th>
                                </tr>

                            </table>
                            <table class="table table-borderless coverPolicyAmount" style="margin-top: 10mm;">
                                <tr>
                                    <th>
                                        <div class="d-flex flex-row" style="justify-content: space-between;height: 10mm;">
                                            <div style="    width: 108mm;">
                                                <p style="font-size: 8px; line-height: 1;font-weight: 900;padding-left: 24mm;padding-top: 3mm;"
                                                    v-if="data.lc_status == 'Foreign'">
                                                    {{ data.btb_info !== null ? data.btb_info.marine_cover_no : '' }} {{
                                                        data.btb_info !==
                                                        null ? 'DT. ' + data.btb_info.marine_cover_date : ''
                                                    }}
                                                </p>
                                                <p style="font-size: 8px; line-height: 1;font-weight: 900;padding-left: 24mm;padding-top: 3mm;"
                                                    v-else>
                                                    N/A
                                                </p>
                                            </div>
                                            <div>
                                                <p style="font-size: 8px; line-height: 1;font-weight: 900; padding-right: 8mm;padding-top: 3mm;"
                                                    v-if="data.lc_status == 'Foreign'">
                                                    {{ data.insurance_company != null ? data.insurance_company : 'N/A' }}
                                                    <br>
                                                    {{ data.insurance_company_address != null ?
                                                        data.insurance_company_address : '' }}
                                                </p>
                                                <p style="font-size: 8px; line-height: 1;font-weight: 900;padding-right: 8mm;padding-top: 3mm;"
                                                    v-else>
                                                    N/A
                                                </p>
                                            </div>
                                        </div>

                                    </th>
                                </tr>

                            </table>
                            <table class="table table-borderless lastShipNnegDate" style="margin-top: 10mm;">
                                <tr>
                                    <th>
                                        <span class="lcaf-th"
                                            style="text-transform:uppercase;font-size: 8px; line-height: 1;font-weight: 900;padding-left: 50mm; ">
                                            {{ data.btb_info !== null ? data.btb_info.last_ship_date : '' }}
                                        </span>
                                        <span class="lcaf-th"
                                            style="text-transform:uppercase;margin-left: 300px !important;font-size: 8px; line-height: 1;font-weight: 900;">
                                            {{ data.btb_info !== null ? data.btb_info.expiry_date : '' }}
                                        </span>
                                    </th>
                                </tr>

                            </table>
                            <table class="table table-borderless lastShipNnegDate" style="margin-top: 10mm;">
                                <tr>
                                    <th>
                                        <span class="lcaf-th"
                                            style="text-transform:uppercase;font-size: 10px;line-height: 1;font-weight: 900; padding-left: 20mm;">
                                            {{ data.file_no }}/{{ data.buyer }}/{{ data.supplier.sup_name }}
                                        </span>

                                    </th>
                                </tr>

                            </table>
                        </div>
                        <div class="report-lcaf-fixed" id="printArea" v-else-if="fields.lc_app_type == 0 && fields.lc_app_bank == 1">
                            <table class="table table-borderless openersAddress" style="margin-top: 48mm;margin-left: 3mm;">
                                <tr style="height: 20mm;">
                                    <th class="lcaf-th" style="font-size: 8px; line-height: 1;font-weight: 900;width: 100mm;vertical-align: baseline;">
                                        {{ data.unit.hr_unit_name }}
                                        <br>
                                        {{ data.unit.hr_unit_address }}
                                    </th>
                                    <th class="lcaf-th"
                                        style="font-size: 8px; line-height: 1;font-weight: 900;height: 10mm;vertical-align: baseline;">{{
                                            data.supplier.sup_name
                                        }}
                                        <br>{{
                                            data.supplier_address
                                        }}
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless openersAddress" style="margin-top: 10mm;margin-left: 15mm;">
                                <tr style="height: 10mm;">
                                    <th class="lcaf-th"
                                        style="font-size: 10px; line-height: 1;font-weight: 900;width: 90mm;vertical-align: baseline;">US$ {{
                                            data.total_amend_amount
                                        }}</th>
                                    <th class="lcaf-th draftLas"
                                        style="font-size: 8px; line-height: 1;font-weight: 900;padding-left: 10mm;vertical-align: baseline;padding-top: 5mm;">{{
                                            data.lc_period
                                        }} Day {{ data.lc_type_name }} </th>
                                </tr>
                            </table>
                            <table class="table table-borderless portOfCountryDes" style="margin-top: 14mm;margin-bottom: 2mm;">
                                <tr style="height: 5mm;">
                                    <th style="padding-left: 45mm; width: 90mm; vertical-align: baseline;padding-bottom: 0;">

                                        <p class="lcaf-th" v-if="data.lc_status == 'Foreign'"
                                            style="text-transform:uppercase;font-size: 8px; line-height: 1;font-weight: 900;">
                                            ANY PORT OF {{ fields.from_address }}
                                        </p>
                                        <p class="lcaf-th" v-if="data.lc_status == 'Local'"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;">
                                            BENEFICIARY'S FACTORY PREMISES
                                        </p>

                                    </th>
                                    <th style="padding-left: 50mm; vertical-align: baseline;padding-bottom: 0;">
                                        <p class="lcaf-th"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;vertical-align: baseline;">
                                            {{ data.btb_info.expiry_date }}
                                        </p>
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless portOfCountryDes" style="margin-bottom: 0;">
                                <tr style="height: 5mm;">
                                    <th style="padding-left: 15mm; width: 60mm; vertical-align: baseline;padding-top: 0;">

                                        <p class="lcaf-th" v-if="data.lc_status == 'Foreign'"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;">
                                            {{ fields.to_address }}
                                        </p>
                                        <p class="lcaf-th" v-if="data.lc_status == 'Local'"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;">
                                            APPLICANT'S FACTORY PREMISES
                                        </p>

                                    </th>
                                    <th style="padding-left: 10mm; vertical-align: baseline;padding-top: 0;">
                                        <p class="lcaf-th"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;vertical-align: baseline;">
                                            SEA/ AIR
                                        </p>
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless openersAddress" >
                                <tr style="height: 5mm;">
                                    <th class="lcaf-th"
                                        style="padding-top: 0; padding-left: 125mm;font-size: 10px; line-height: 1;font-weight: 900;width: 90mm;vertical-align: baseline;">{{
                                            data.btb_info.dif_exp_to_last
                                        }}
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless shipmentOfAddress"
                                style="margin-top: 10mm;margin-left: 5mm; margin-right: 5mm;">
                                <tr style="height: 45mm;">
                                    <th class="lcaf-th">
                                        <p
                                            style="font-size: 10px; line-height: 1;font-weight: 900;padding-right: 10mm;text-transform:uppercase;height: 22mm;">
                                            <span>SHIPMENT OF {{ data.btb_item }} FOR 100% EXPORT ORIENTED READYMADE
                                                GARMENTS AS PER
                                                PROFORMA
                                                INVOICE NOS.</span><span v-for="(pi, pi_index) in data.pi_info">{{
                                                    pi.pi_no
                                                }} DT-{{ pi.pi_date }} <span
                                                    v-if="pi_index !== Object.keys(data.pi_info).length - 1">,
                                                </span></span><span>OF THE BENEFICIARY.</span>
                                        </p>
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless lastShipNnegDate" style="margin-top: 40mm;">
                                <tr>
                                    <th>
                                        <span class="lcaf-th"
                                            style="padding-left: 125mm;text-transform:uppercase;font-size: 10px;line-height: 1;font-weight: 900; ">
                                            {{ data.file_no }}/{{ data.supplier.sup_name }}
                                        </span>

                                    </th>
                                </tr>

                            </table>
                            <!-- <table class="table table-borderless branchAddress" style="margin-top: 34mm;margin-left: 5mm;">
                                <tr>
                                    <th class="lcaf-th" style="font-size: 10px;font-weight: 900;">
                                        <br>
                                        {{ data.branch != null ? data.branch.branch_name : '' }}
                                        <br>
                                        <br>
                                        {{ data.branch != null ? data.branch.address : '' }}
                                    </th>
                                </tr>
                            </table>
                            

                            <table class="table table-borderless draftUnit" style="margin-top: 6mm;margin-left: 5mm;">
                                <tr>
                                    
                                    <th class="lcaf-th draftMid"
                                        style="font-size: 8px; line-height: 1;font-weight: 900;width: 50mm;">
                                        U.S.Dollars {{ data.amount_word }} only</th>
                                    <th class="lcaf-th draftLas"
                                        style="font-size: 8px; line-height: 1;font-weight: 900;padding-left: 10mm;">{{
                                            data.lc_period
                                        }} Day {{ data.lc_type_name }} <br> {{ data.from_date_name }}</th>
                                    <th class="lcaf-th ">&nbsp;</th>
                                </tr>
                            </table>
                            
                            <table class="table table-borderless " style="margin-top: 7mm; margin-right: 5mm;">
                                <tr>
                                    <th class="lcaf-th">
                                        <div class="d-flex flex-row" style="justify-content: space-between;">
                                            <div>
                                                <p
                                                    style="font-size: 8px; line-height: 1;font-weight: 600;padding-left: 8mm;padding-top: 2mm;">
                                                    <span class="lcaf-th border text-center"
                                                        style="text-transform:uppercase; border: 1px solid black!important;">x</span>
                                                    <span>
                                                        PACKING LIST IN SEXTUPLICATE
                                                    </span>
                                                </p>
                                            </div>
                                            <div>
                                                <p
                                                    style="text-align: end;font-size: 8px; line-height: 1;font-weight: 900;padding-right: 10mm;">
                                                    <span class="lcaf-th" style="text-transform:uppercase">
                                                        {{ data.lc_contract_no }}
                                                        <br>
                                                        {{ data.contract_issue_date }}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>

                                        <p
                                            style="text-align: end;font-size: 8px; line-height: 1;font-weight: 900;padding-top:4mm;padding-right: 10mm;">
                                            <span class="lcaf-th" style="text-transform:uppercase">
                                                {{ data.irc_no }}
                                            </span>
                                        </p>
                                    </th>
                                </tr>
                            </table>
                            <table class="table table-borderless portOfCountryDes" style="margin-top: 22mm;">
                                <tr>
                                    <th style="padding-left: 25mm;    width: 90mm;">

                                        <p class="lcaf-th" v-if="data.lc_status == 'Foreign'"
                                            style="text-transform:uppercase;font-size: 8px; line-height: 1;font-weight: 900;">
                                            ANY PORT OF {{ fields.from_address }}
                                        </p>
                                        <p class="lcaf-th" v-if="data.lc_status == 'Local'"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;">
                                            BENEFICIARY'S FACTORY PREMISES
                                        </p>

                                    </th>
                                    <th>
                                        <p class="lcaf-th" v-if="data.lc_status == 'Foreign'"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;">
                                            {{ fields.to_address }}
                                        </p>
                                        <p class="lcaf-th" v-if="data.lc_status == 'Local'"
                                            style="text-transform:uppercase ;font-size: 8px; line-height: 1;font-weight: 900;">
                                            APPLICANT'S FACTORY PREMISES
                                        </p>
                                    </th>
                                </tr>

                            </table>
                            <table class="table table-borderless coverPolicyAmount" style="margin-top: 10mm;">
                                <tr>
                                    <th>
                                        <div class="d-flex flex-row" style="justify-content: space-between;height: 10mm;">
                                            <div style="    width: 108mm;">
                                                <p style="font-size: 8px; line-height: 1;font-weight: 900;padding-left: 24mm;padding-top: 3mm;"
                                                    v-if="data.lc_status == 'Foreign'">
                                                    {{ data.btb_info !== null ? data.btb_info.marine_cover_no : '' }} {{
                                                        data.btb_info !==
                                                        null ? 'DT. ' + data.btb_info.marine_cover_date : ''
                                                    }}
                                                </p>
                                                <p style="font-size: 8px; line-height: 1;font-weight: 900;padding-left: 24mm;padding-top: 3mm;"
                                                    v-else>
                                                    N/A
                                                </p>
                                            </div>
                                            <div>
                                                <p style="font-size: 8px; line-height: 1;font-weight: 900; padding-right: 8mm;padding-top: 3mm;"
                                                    v-if="data.lc_status == 'Foreign'">
                                                    {{ data.insurance_company != null ? data.insurance_company : 'N/A' }}
                                                    <br>
                                                    {{ data.insurance_company_address != null ?
                                                        data.insurance_company_address : '' }}
                                                </p>
                                                <p style="font-size: 8px; line-height: 1;font-weight: 900;padding-right: 8mm;padding-top: 3mm;"
                                                    v-else>
                                                    N/A
                                                </p>
                                            </div>
                                        </div>

                                    </th>
                                </tr>

                            </table>
                            <table class="table table-borderless lastShipNnegDate" style="margin-top: 10mm;">
                                <tr>
                                    <th>
                                        <span class="lcaf-th"
                                            style="text-transform:uppercase;font-size: 8px; line-height: 1;font-weight: 900;padding-left: 50mm; ">
                                            {{ data.btb_info !== null ? data.btb_info.last_ship_date : '' }}
                                        </span>
                                        <span class="lcaf-th"
                                            style="text-transform:uppercase;margin-left: 300px !important;font-size: 8px; line-height: 1;font-weight: 900;">
                                            {{ data.btb_info !== null ? data.btb_info.expiry_date : '' }}
                                        </span>
                                    </th>
                                </tr>

                            </table>
                             -->
                        </div>
                        <div class="report-lcaf-fixed" id="printArea" v-else>
                            <div class="container"
                                style="padding-top: 70px; padding-left: 70px; padding-right: 70px; line-height: 1;">
                                <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;font-weight: 900;">
                                    CONTINUATION SHEET TO OUR L/C APPLICATION DATED {{ data.lc_date }} FOR US${{
                                        data.total_amend_amount }} FAVOURING: {{ data.supplier.sup_name }},
                                    <span v-if="data.lc_status == 'Foreign'"
                                        style="text-transform:uppercase ;font-size: 12px; line-height: 1;font-weight: 900;">
                                        {{ fields.from_address }}
                                    </span>
                                    <span v-if="data.lc_status == 'Local'"
                                        style="text-transform:uppercase ;font-size: 12px; line-height: 1;font-weight: 900;">
                                        BANGLADESH
                                    </span> .
                                </p>
                                <hr style="border: 1px solid black; margin: 0;">
                                <br>
                                <div v-if="data.lc_status == 'Foreign'">
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + THIS L/C SHOULD BE {{ data.lc_period }} DAYS FROM THE DATE OF {{
                                            data.from_date_name }} UNDER {{ data.lc_type_name }} FACILITY
                                    </p>
                                    <div v-if="data.lc_type_name == 'Mixed UPAS' || data.lc_type_name == 'UPAS'">
                                        <br>
                                        <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                            + DESPITE THE DC TENOR BEING {{ data.lc_period }} DAYS {{ data.lc_type_name }}
                                            FACILITY, BENEFICIARY WILL BE PAID {{ data.supplier_period }} DAYS {{
                                                data.from_date_name }} BY DHAKA (EXPORT DEPARTMENT), DHAKA, BANGLADESH THROUGH
                                            SPECIAL ARRANGEMENT WITH ISSUING BANK (DHAKA BANK , DHAKA BANGLADESH) UPON
                                            PRESENTATION OF DC COMPLIED DOCUMENTS.
                                        </p>
                                    </div>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + FOR SEA SHIPMENT FULL SET OF ORIGINAL 'SHIPPED ON BOARD' OCEAN 'BILL OF LADING'
                                        CONSIGNED TO THE ORDER OF 'DHAKA BANK LTD.,CPC TRADE OPERATION, DHAKA, BANGLADESH'
                                        MARKED 'FREIGHT PREPAID' AND NOTIFY L/C APPLICANT AND 'DHAKA BANK LTD.,CPC TRADE
                                        OPERATION, DHAKA, BANGLADESH'. FULL NAME, ADDRESS AND TELEPHONE NO. OF THE SHIPPING
                                        AGENT IN BANGLADESH MUST BE MENTIONED IN THE BILL OF LADING.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + FOR AIRSHIPMENT ORIGINAL 'AIRWAY BILL' CONSIGNED TO 'DHAKA BANK LTD.,CPCTRADE
                                        OPERATION, DHAKA, BANGLADESH' MARKED 'FREIGHT PREPAID' AND NOTIFY L/C APPLICANT AND
                                        'DHAKA BANK LTD., CPC-TRADE OPERATION, DHAKA, BANGLADESH'. AIRWAY BILL MUST INDICATE
                                        FLIGHT NO., DATE AND NAME OF THE CARRIER.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + BENEFICIARY'S SIGNED COMMERCIAL INVOICE IN 03 ORIGINALS PLUS 03 COPIES. COMMERCIAL
                                        INVOICE MUST CLEARLY SHOW THE 'GOODS VALUE' AND 'FREIGHT CHARGES' SEPARATELY.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + DETAILS PACKING LIST IN 03 ORIGINALS PLUS 03 COPIES.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + DATED SHIPMENT ADVICE SHOWING THE NAME OF CARRYING VESSEL/FLIGHT DETAILS, DATE OF
                                        SHIPMENT, BILL AMOUNT, NO. AND DATE OF THIS DC MUST BE SENT BY E-MAIL TO THE
                                        APPLICANT (E-MAIL:
                                        <span
                                            style="text-transform:lowercase ;font-size: 12px; line-height: 1;">import@mbmdhaka.com</span>)
                                        AND TO {{ data.insurance_company != null ? data.insurance_company : 'N/A' }}, {{
                                            data.insurance_branch_name != null ? data.insurance_branch_name : '' }}: {{
        data.insurance_company_address != null ? data.insurance_company_address : '' }}
                                        (E-MAIL:<span style="text-transform:lowercase ;font-size: 12px; line-height: 1;">{{
                                            data.insurance_email != null ? data.insurance_email : '' }}</span>) MENTIONING
                                        INSURANCE COVER NOTE NO.
                                        <span style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                            {{ data.btb_info !== null ? data.btb_info.marine_cover_no : '' }}
                                            {{ data.btb_info !== null ? 'DATED. ' + data.btb_info.marine_cover_date : '' }}
                                        </span>
                                        WITHIN 05 (FIVE) WORKING DAYS AFTER SHIPMENT. E-MAIL COPY AND BENEFICIARY'S
                                        COMPLIANCE CERTIFICATE TO THIS EFFECT REQUIRED.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        +SHIPMENT/TRANSHIPMENT IN ISRAELI FLAG VESSEL/CARRIER AND/OR VESSEL/CARRIER CALLING
                                        AT ANY PORT OF ISRAEL IS STRICTLY PROHIBITED. A CERTIFICATE IN THIS REGARD ISSUED BY
                                        THE SHIPPING/AIRLINE COMPANY OR THEIR AGENT MUST ACCOMPANY THE ORIGINAL DOCUMENTS.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + BENEFICIARY SHOULD SEND A SHIPMENT ADVICE WITHIN 5 (FIVE) DAYS OF TRANSPORT
                                        DOCUMENT DATE TO THE APPLICANT AT E-MAIL-<span
                                            style="text-transform:lowercase ;font-size: 12px; line-height: 1;">import@mbmdhaka.com</span>
                                        ADVISING SHIPMENT DETAILS INCLUDING:
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        A) NAME OF SHIPPING LINE,B/L NUMBER,CONTAINER NUMBER, CONTAINER SIZE,VESSEL
                                        NAME,VOYAGE NUMBER OR NAME OF THE AIRLINE,AWB NBR,FLIGHT NUMBERS AND DATE.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        B) THE ABOVE MESSAGE SHOULD INVARIABLY CONTAIN ITEM AND QUANTITY/IES SHIPPED NUMBER
                                        OF PCKAGE,TOATL GROSS WEIGHT,TOTAL CBM,SHIPPING MARKS,INVOICE VALUE L/C
                                        NUMBER,ACTUAL DATE OF DEPARTURE FROM PORT/AIRPORT OF SHIPMENT AND EXPECTED DATE OF
                                        ARRIVAL AT PORT/AIRPORT OF DESTINATION.E-MAIL COPY SHOULD ACCOMPANY THE NEGOTIATING
                                        DOCUMENTS.
                                    </p>
                                    <br>
                                    <p
                                        style="text-transform:uppercase ;font-size: 12px; line-height: 1;page-break-after: always;">
                                        + CERTIFICATE OF ORIGIN ISSUED BY BENEFICIARY ALSO ACCEPTABLE.
                                    </p>
                                    <!-- 2nd page -->
                                    <p
                                        style="text-transform:uppercase ;font-size: 12px; line-height: 1;font-weight: 900;padding-top: 70px;">
                                        CONTINUATION SHEET TO OUR L/C APPLICATION DATED {{ data.lc_date }} FOR US${{
                                            data.total_amend_amount }} FAVOURING: {{ data.supplier.sup_name }}, {{
        fields.from_address }}
                                    </p>
                                    <hr style="border: 1px solid black; margin: 0;">
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + ONE FULL SET OF NON- NEGOTIABLE SHIPPING DOCUMENTS TO BE SENT TO THE APPLICANT BY
                                        ANY INTERNATION COURER / E-MAIL- IMPORT(AT)MBMDHAKA.COM. WITHIN FIVE WORKING DAYS
                                        AFTER SHIPMENT. BENEFICIARY'S STATEMENT TO THIS EFFECT MUST ACCOMPANY THE ORIGINAL
                                        DOCUMENTS.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + EACH ROLL/THAN MUST NOT LESS THAN 20 YDS/MTRS. BENEFICIARY'S CERTIFICATE TO THIS
                                        EFFECT MUST ACCOMPANY THE ORIGINAL DOCUMENTS.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + IMPORT AGAINST EXPORT LC/CONTRACT NO. {{ data.lc_contract_no }}
                                        DATED {{ data.contract_issue_date }}, H.S. CODE
                                        NO.{{ data.hs_code }} , APPLICANT'S FULL NAME, ADDRESS, TIN NO.{{ data.cm_unit !==
                                            null ? data.cm_unit.tin_no : '' }}, BIN/VAT REGISTRATION NO. BIN NO. {{ data.cm_unit
        !== null ? data.cm_unit.bin_no : '' }} , IRC
                                        NO.{{ data.cm_unit !== null ? data.cm_unit.irc_no : '' }} AND ISSUING BANK'S BIN/VAT
                                        REGISTRATION NO.
                                        {{ data.cm_unit !== null ? data.cm_unit.issue_bank_bin_no : '' }} MUST APPEAR
                                        IN ALL DOCUMENTS EXCEPT BILL OF EXCHANGE.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + FABRIC COMPOSITION, CONSTRUCTION AND WIDTH MUST APPEAR ON THE INVOICE AND THE
                                        PACKING LIST.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + B/L SHOULD SHOW TOTAL GROSS WEIGHT AND CUBIC MEASUREMENT OF THE CONSIGNMENT.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + CONTAINER NUMBER AND CONTAINER SIZE IN WHICH THE CARGO IS STUFFED SHOULD APPEAR ON
                                        THE B/L.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + THIRD PARTY SHIPPER/DOCUMENTS ARE ACCEPTABLE EXCEPT DRAFT AND INVOICE.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + SHIPPING MARKS:<br>
                                        {{ data.unit.hr_unit_name }} <br>
                                        {{ data.file_no }}/{{ data.buyer }}/DBM <br>
                                        {{ data.pi_info !== null ? data.gmt_qty : '' }} - {{ data.sup_name }} <br>
                                        DHAKA
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        + ADVISING BNAK: {{ data.sup_bank_name }}, {{ data.sup_bnk_br_address }}, SEWIFT
                                        CODE
                                        : {{ data.sup_swift_code }}.
                                    </p>
                                </div>
                                <div v-if="data.lc_status == 'Local'">
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        1. ORIGINAL 'DELIVERY CHALLAN/TRUCK RECEIPT MARKED 'FREIGHT PREPAID' AND NOTIFY L/C
                                        APPLICANT AND ISSUING BANK, DULY SEALED AND SIGNED BY THE NOMINATED PERSON OF THE
                                        L/C
                                        APPLICANT EVIDENCING GOODS HAVE BEEN RECEIVED IN GOOD CONDITION AND ORDER.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        2. BENEFICIARY'S SIGNED COMMERCIAL INVOICE IN 06 (SIX) COPIES INCLUDING 02 (TWO)
                                        ORIGINAL MENTIONING H.S. CODE, QUANTITY AND UNIT PRICE OF EACH GOODS SEPARATELY.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        3. DETAILS PACKING LIST IN 06 (SIX) COPIES INCLUDING 02 (TWO) ORIGINAL.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        4. INSPECTION CERTIFICATE OF GOODS DULY SEALED AND SIGNED BY THE NOMINATED PERSON OF
                                        THE L/C APPLICANT SHOULD ACCOMPANY THE ORIGINAL DOCUMENTS.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        5. MATURITY DATE WILL BE COUNTED FROM THE DATE OF {{ data.from_date_name }}.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        6. CERTIFICATE OF ORIGIN IN DUPLICATE ISSUED BY THE BENEFICIARY CERTIFYING THAT THE
                                        GOODS ARE OF 'BANGLADESH' ORIGIN.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        7. PRODUCTION CERTIFICATE ISSUED BY BANGLADESH TEXTILE MILLS ASSOCIATION (BTMA)
                                        ALONG WITH GP-2 ARE REQUIRED FOR NEGOTIATION. BTMA CERTIFICATE MUST MENTION (+/-5
                                        PCT) ACCEPTABLE IN GARMENTS QUANTITY AND AMOUNTS.THE BTMA SHOULD ALSO MENTION TOTAL
                                        WEIGHT OF GOODS IN KILOGRAM SHOULD ALSO MENTION TOTAL WEIGHT OF GOODS IN KILOGRAM
                                        ORIGINAL COPY OF THE BTMA CERTIFICATE TO BE SUBMITTED WITH THE LC APPLICANT
                                        NEGOTIATING DOCUMENT.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        8. MUSHAK 6.3 FORM OF VAT OFFICE DULY FILLEDUP MUST BE SUBMITTED WITH THE
                                        NEGOTIATION
                                        DOCUMENTS. ORIGINAL COPY OF THE MUSHAK- 6.3 TO BE SUBMITTED WITH THE LC APPLICANT
                                        ALONG
                                        WITH DELIVERY CHALLAN AND A COPY OF THE SAME SHOULD BE SUBMITTED WITH THE
                                        NEGOTIATING
                                        DOCUMENT.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        9. IMPORT AGAINST EXPORT SALES CONTRACT NO. {{ data.lc_contract_no }} DATED {{
                                            data.contract_issue_date }}, H.S. CODE NO.{{ data.hs_code }}, APPLICANT'S FULL NAME
                                        AND ADDRESS, IRC NO. {{ data.cm_unit !== null ? data.cm_unit.irc_no : '' }}, TIN: {{
                                            data.cm_unit !== null ? data.cm_unit.tin_no : '' }}, VAT / BIN: {{ data.cm_unit !==
        null ? data.cm_unit.bin_no : '' }} AND ISSUING BANK'S BIN: {{ data.cm_unit !== null
        ? data.cm_unit.issue_bank_bin_no : '' }} MUST APPEAR IN ALL DOCUMENTS EXCEPT DRAFT
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        10. THE L/C APPLICANT IS EXPECTED TO PRODUCE {{ data.total_po_qty }} PCS

                                        <span v-for="(val, key) of data.style">
                                            {{ val.stl_garment_description }}
                                            <span v-if="key != Object.keys(data.style).length - 1">, </span>
                                        </span>.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        11. FABRIC COMPOSITION, CONSTRUCTION AND WIDTH MUST APPEAR ON THE
                                        INVOICE AND THE PACKING LIST
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        12. CASH INCENTIVE WILL BE CLAIMED BY {{ data.supplier.sup_name }} ,
                                        BANGLADESH AS PER F.E CIRCULAR NO: 09, DATED 05-03- 01 OF BANGLADESH BANK.
                                    </p>
                                    <br>
                                    <p style="text-transform:uppercase ;font-size: 12px; line-height: 1;">
                                        13. ADVISING BANK: {{ data.sup_bank_name }}, {{ data.sup_bnk_br_address }} SWIFT: {{ data.sup_swift_code }}.
                                    </p>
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
import moment from "moment";
export default {
    name: "filterLCReport",
    data() {
        return {
            base_url: window.location.origin,
            alphabets: ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I']
        };
    },
    props: ["data", "fields"],

    methods: {

        onScroll: function (event) {

        },
        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },


        excelDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        },

        printLc() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    // base_url +
                    //     "/assets/css/print/commercial/gsp-print-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
    },
    mounted() {

    },
};
</script>
<style scoped>
table,
th,
tr,
td {
    border: 1px solid black;
}

.empty-cell {
    border: none;
    background: white;
}

.total {
    background: yellow;
}

.delivery_date {
    width: 100px !important;
}

.custom-control-label {
    min-width: 45px;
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

.custom-control {
    padding-top: 4px;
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

@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }

    .total {
        background: yellow;
    }

    .delivery_date {
        width: 100px !important;
    }

    .empty-cell {
        border: none;
    }
}

.text-block {
    white-space: nowrap;
    width: 80px;
}

.text-block-extra {
    width: 200px;
}

.bg-yellow {
    background: yellow;
}

.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}

.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
}

.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
</style>
