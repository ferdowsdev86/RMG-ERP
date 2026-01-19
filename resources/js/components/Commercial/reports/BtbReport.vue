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
                                        @click="printBtbCirtificate()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="downloadBtbCertificateDoc()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Word File Download"
                                        style="font-size: 14px"
                                    >
                                        <i class="fa fa-file-word-o"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center">BTB Certificate Report</h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea" :style="`background: url('https://erp.mbm.group/assets/letterheads/${data.unit.hr_unit_short_name.toLowerCase()}-letterhead.svg') repeat-y center top; width: 210mm; margin: 0 auto; border: 1px solid #efefef; padding-left: 5mm; padding-right: 5mm;`">
                            <div class="col" id="brac-bank-first-page" v-if="data.sales_contract[0].lc_open_bank_id == 16" style="padding-top: 0px; padding-bottom: 0px;">
                                <div class="row fixed-a4-height" id="firstPageOnly">
                                    <div class="col">
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px; margin-top: 100px;">{{ data.file.file_no }}/{{ data.sales_contract[0].b_shortname }}/{{ data.sales_contract[0].short_code }}/{{ new Date().getFullYear() }}</p>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px;">{{ month[date.getMonth()] }} {{ date.getDate() }}, {{ date.getFullYear() }}</p>
                                        <br>
                                        <br>
                                        <!-- <br>
                                        <br>
                                        <br/>
                                        <br/> -->
                                        <p style="font-weight: 600 !important; font-size: 12px; text-align: center; text-decoration: underline;">
                                            TO WHOM IT MAY CONCERN
                                        </p>
                                        <br>
                                        <br>
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px;">
                                            This is to certify that following Back-to-Back Letter of Credits has been opened under export LC/contract No.
                                            <span v-for="(gd, gd_key) in Object.values(
                                                    data.sales_contract
                                                )"
                                                :key="gd_key"
                                                style="font-size: 12px; font-weight: 600;"
                                            >
                                                #{{ gd.lc_contract_no }} dated
                                                {{ gd.contract_issue_date }}
                                                Value {{ gd.currency_name
                                                }}{{ gd.currency_symbol
                                                }}{{ gd.contract_value }}
                                                <span style="font-size: 12px; font-weight: 600;"
                                                    v-if="
                                                        gd_key !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length -
                                                                2 &&
                                                        gd_key + 1 !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length
                                                    "
                                                    >,
                                                </span>
                                                <span v-else style="font-size: 12px; font-weight: 600;">
                                                    <span style="font-size: 12px; font-weight: 600;"
                                                        v-if="
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length != 1 &&
                                                            gd_key + 1 !=
                                                                Object.keys(
                                                                    data.sales_contract
                                                                ).length
                                                        "
                                                    >
                                                        &
                                                    </span>
                                                </span>
                                            </span> for at the request of 
                                             {{ data.unit.hr_unit_name }} having address at , {{ data.unit.hr_unit_address }}: 
                                            
                                        </p>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <div class="w-100">
                                            <table
                                                class="table table-sm table-bordered "
                                                style="display: table"
                                            >
                                                <thead>
                                                    <tr style="border-color: black;">
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">Sl No.</th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">BBK No.</th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">DATE</th>
                                                        <!-- <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">ITEMS</th> -->
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">Present Value</th>                                                        
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">Beneficiary</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-if="data.btb.length == 0">
                                                        <td
                                                            colspan="5"
                                                            style="text-align: center; font-size: 12px;">
                                                            No L/C Found
                                                        </td>
                                                    </tr>
                                                    <tr
                                                        v-for="(
                                                            btb_item, index
                                                        ) in data.btb"
                                                        :key="index"
                                                    >
                                                        <td style="font-size: 12px;text-align: center;">{{ index + 1 }}</td>
                                                        <td style="font-size: 12px;text-align: center;">{{ btb_item.lc_number }}</td>
                                                        <td style="font-size: 12px;text-align: center;">{{ btb_item.lc_date }}</td>
                                                        <!-- <td style="font-size: 12px;text-align: center;">{{ btb_item.btb_item_name }}</td> -->
                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{ btb_item.currency_symbol }}
                                                            {{ btb_item.total_amend_amount }}
                                                        </td>                                                        
                                                        <td style="font-size: 12px;text-align: center;">{{ btb_item.sup_name }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <p style="font-weight: 600; font-size: 12px;">
                                            FOR <br/>{{ data.sales_contract[0].bank_name }}
                                        </p>

                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>

                                        <div>
                                            <table style="border: none; width: 100%">
                                                <tbody>
                                                    <td style="width: 30%; text-align: center;">
                                                        <div class="p-2" style="font-weight: 600; border-top: 2px dotted; font-size: 12px;">Authorized Signature</div>
                                                    </td>
                                                    <td style="min-width: 40%;">&nbsp;</td>
                                                    <td style="width: 30%; text-align: center;">
                                                        <div class="p-2" style="font-weight: 600; border-top: 2px dotted; font-size: 12px;">Authorized Signature</div>
                                                    </td>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col" id="brac-bank-first-page" v-else-if="data.sales_contract[0].lc_open_bank_id==37" style="padding-top: 0px; padding-bottom: 0px;">
                                <div class="row fixed-a4-height" id="firstPageOnly">
                                    <div class="col">
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px; margin-top: 100px;">REF NO:</p>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px;">DATE: {{ month[date.getMonth()] }} {{ date.getDate() }}, {{ date.getFullYear() }}</p>
                                        <br>
                                        <br>
                                        <!-- <br>
                                        <br>
                                        <br/>
                                        <br/> -->
                                        <p style="font-weight: 600 !important; font-size: 12px; text-align: center;">
                                            TO WHOM IT MAY CONCERN
                                        </p>
                                        <br>
                                        <br>
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px;">
                                            THIS IS TO CERTIFY THAT WE HAVE OPENED THE FOLLOWING BACK TO BACK L/C AT THE REQUEST OF {{ data.unit.hr_unit_name }}, {{ data.unit.hr_unit_address }} AGAINST LINE OF EXPORT L/C NO: 
                                            <span v-for="(gd, gd_key) in Object.values(
                                                    data.sales_contract
                                                )"
                                                :key="gd_key"
                                                style="font-size: 12px; font-weight: 600;"
                                            >
                                                #{{ gd.lc_contract_no }} dated
                                                {{ gd.contract_issue_date }}
                                                Value {{ gd.currency_name
                                                }}{{ gd.currency_symbol
                                                }}{{ gd.contract_value }}
                                                <span style="font-size: 12px; font-weight: 600;"
                                                    v-if="
                                                        gd_key !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length -
                                                                2 &&
                                                        gd_key + 1 !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length
                                                    "
                                                    >,
                                                </span>
                                                <span v-else style="font-size: 12px; font-weight: 600;">
                                                    <span style="font-size: 12px; font-weight: 600;"
                                                        v-if="
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length != 1 &&
                                                            gd_key + 1 !=
                                                                Object.keys(
                                                                    data.sales_contract
                                                                ).length
                                                        "
                                                    >
                                                        &
                                                    </span>
                                                </span>
                                            </span>.
                                        </p>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <div class="w-100">
                                            <table
                                                class="table table-sm table-bordered "
                                                style="display: table"
                                            >
                                                <thead>
                                                    <tr style="border-color: black;">
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">BBK NO</th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">LC DATE</th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">ITEMS</th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">VALUE</th>                                                        
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px; padding: 3px 10px;">SUPPLIER NAME</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-if="data.btb.length == 0">
                                                        <td
                                                            colspan="5"
                                                            style="text-align: center; font-size: 12px;">
                                                            No L/C Found
                                                        </td>
                                                    </tr>
                                                    <tr
                                                        v-for="(
                                                            btb_item, index
                                                        ) in data.btb"
                                                        :key="index"
                                                    >
                                                        <td style="font-size: 12px;text-align: center;">{{ btb_item.lc_number }}</td>
                                                        <td style="font-size: 12px;text-align: center;">{{ btb_item.lc_date }}</td>
                                                        <td style="font-size: 12px;text-align: center;">{{ btb_item.btb_item_name }}</td>
                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{ btb_item.currency_symbol }}
                                                            {{ btb_item.total_amend_amount }}
                                                        </td>
                                                        <td style="font-size: 12px;text-align: center;">{{ btb_item.sup_name }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <p style="font-weight: 600; font-size: 12px;">
                                            FOR {{ data.sales_contract[0].bank_name }}
                                        </p>

                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>

                                        <div>
                                            <table style="border: none; width: 100%">
                                                <tbody>
                                                    <td style="width: 30%; text-align: center;">
                                                        <div class="p-2" style="font-weight: 600; border-top: 2px dotted; font-size: 12px;">Authorized Signature</div>
                                                    </td>
                                                    <td style="min-width: 40%;">&nbsp;</td>
                                                    <td style="width: 30%; text-align: center;">
                                                        <div class="p-2" style="font-weight: 600; border-top: 2px dotted; font-size: 12px;">Authorized Signature</div>
                                                    </td>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col" id="mtb-first-page" v-else-if="data.sales_contract[0].lc_open_bank_id==41" style="padding-top: 0px; padding-bottom: 0px;">
                                <div class="row fixed-a4-height" id="firstPageOnly">
                                    <div class="col">
                                        <br>
                                        <br>
                                        <div class="d-flex justify-content-between" style="margin-top: 100px;">
                                            <div class="p-2" style="font-weight: 600; font-size: 12px;">REF NO:</div>
                                            <div class="py-2" style="padding-right: 100px; font-weight: 600; font-size: 12px;">DATE: {{ month[date.getMonth()] }} {{ date.getDate() }}, {{ date.getFullYear() }}</div>
                                        </div>
                                        <br>
                                        <br>
                                        <br>
                                        <br>
                                        <br/>
                                        <br/>
                                        <p style="font-weight: 600 !important; font-size: 12px; text-align: center;">
                                            <span style=" border-bottom: 2px solid black; font-size: 12px;">BACK TO BACK CERTIFICATE</span> 
                                        </p>
                                        <br>
                                        <br>
                                        <br>
                                        <br>
                                        <p style="font-weight: 600; font-size: 12px;">
                                            THIS IS TO CERTIFY THAT WE HAVE OPENED THE FOLLOWING BACK TO BACK L/C AT THE REQUEST OF {{ data.unit.hr_unit_name }}, {{ data.unit.hr_unit_address }} AGAINST LINE OF EXPORT L/C NO: 
                                            <span v-for="(gd, gd_key) in Object.values(
                                                    data.sales_contract
                                                )"
                                                :key="gd_key"
                                                style="font-size: 12px; font-weight: 600;"
                                            >
                                                #{{ gd.lc_contract_no }} dated
                                                {{ gd.contract_issue_date }}
                                                Value {{ gd.currency_name
                                                }}{{ gd.currency_symbol
                                                }}{{ gd.contract_value }}
                                                <span style="font-size: 12px; font-weight: 600;"
                                                    v-if="
                                                        gd_key !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length -
                                                                2 &&
                                                        gd_key + 1 !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length
                                                    "
                                                    >,
                                                </span>
                                                <span v-else style="font-size: 12px; font-weight: 600;">
                                                    <span style="font-size: 12px; font-weight: 600;"
                                                        v-if="
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length != 1 &&
                                                            gd_key + 1 !=
                                                                Object.keys(
                                                                    data.sales_contract
                                                                ).length
                                                        "
                                                    >
                                                        &
                                                    </span>
                                                </span>
                                            </span>.
                                            DETAILS ARE AS FOLLOWS:-
                                        </p>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <div class="w-100">
                                            <table
                                                class="table table-sm table-bordered "
                                                style="display: table"
                                            >
                                                <thead>
                                                    <tr style="border-color: black;">
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px;">BBK NO.</th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px;">DATE</th>

                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px;">
                                                            VALUE IN 
                                                            <span v-if="data.btb.length>0">
                                                                {{ data.btb[0].lc_currency }}
                                                                {{ data.btb[0].currency_symbol }}
                                                            </span>
                                                        </th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px;">
                                                            DESCRIPTION OF GOODS
                                                        </th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px;">
                                                            NAME OF SUPPLIER
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-if="data.btb.length == 0">
                                                        <td
                                                            colspan="5"
                                                            style="text-align: center;"
                                                        >
                                                            No L/C Found
                                                        </td>
                                                    </tr>
                                                    <tr
                                                        v-for="(
                                                            btb_item, index
                                                        ) in data.btb"
                                                        :key="index"
                                                    >
                                                        <td style="font-size: 12px;text-align: center;">{{ btb_item.lc_number }}</td>
                                                        <td style="font-size: 12px;text-align: center;">{{ btb_item.lc_date }}</td>
                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{ btb_item.currency_symbol }}
                                                            {{ btb_item.total_amend_amount }}
                                                        </td>
                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{
                                                                btb_item.btb_item_name
                                                            }}
                                                        </td>

                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{
                                                                btb_item.sup_name
                                                            }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <p style="font-weight: 600; font-size: 12px;">
                                            (This certificate has been issued at the request of the customer for his/her/their sole use. The responsibility of the bank and its officials are limited to the contents of this certificate only. Any liability, cost and consequences, misuse therefore by anyone will be borne by the customer only, Bank will not be held liable in any way.)
                                        </p>

                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <!-- <br/>
                                        <br/>
                                        <br/>
                                        <br/> -->


                                        <table style="border: none; width: 100%">
                                            <tbody>
                                                <td style="width: 30%; text-align: center;">
                                                    <div class="p-2" style="font-weight: 600; border-top: 2px dotted; font-size: 12px;">Authorized Signature</div>
                                                </td>
                                                <td style="min-width: 40%;">&nbsp;</td>
                                                <td style="width: 30%; text-align: center;">
                                                    <div class="p-2" style="font-weight: 600; border-top: 2px dotted; font-size: 12px;">Authorized Signature</div>
                                                </td>
                                            </tbody>
                                        </table>

                                        
                                    </div>
                                </div>
                            </div>
                            <div class="col" id="others-first-page" v-else style="padding-top: 0px; padding-bottom: 0px;">
                                <div class="row">
                                    <div class="col">
                                        <div
                                            style="text-align: right !important; min-height: 100px;"
                                        >
                                            <!-- <img class="" :src="image_src" alt="Image Not Found" style="max-height: 100px;margin-right: 20px;"/> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="row fixed-a4-height" id="firstPageOnly">
                                    <div class="col">
                                        <p style="font-weight: 600; font-size: 12px;">
                                            {{ data.file.file_no }}/{{ data.sales_contract[0].b_shortname }}/{{ data.sales_contract[0].short_code }}/{{ date.getFullYear() }}
                                        </p>
                                        <br />
                                        <p style="font-size: 12px;">{{ month[date.getMonth()] }} {{ date.getDate() }}, {{ date.getFullYear() }}
                                        </p>
                                        <br />
                                        <p style="font-size: 12px;">The Manager,</p>
                                        <p style="font-size: 12px;">{{ data.sales_contract[0].bank_name }}</p>

                                        <p style="font-size: 12px;" v-html="data.sales_contract[0].bank_address"></p>
                                        <br />
                                        <br />
                                        <p style="font-size: 12px; font-weight: 600 !important">Subject: BACK TO BACK CERTIFICATE.</p>
                                        <br />
                                        <br />
                                        <p style="font-size: 12px;">Dear Sir,</p>
                                        <br />
                                        <br />
                                        <p style="font-size: 12px;">
                                            We need a certificate on your letter
                                            head for obtaining UD Amendment from
                                            BGMEA. This certificate is against Export LC/Sales 
                                            contract number
                                            <span
                                                v-for="(
                                                    gd, gd_key
                                                ) in Object.values(
                                                    data.sales_contract
                                                )"
                                                :key="gd_key"
                                                style="font-size: 12px"
                                            >
                                                #{{ gd.lsa_status == 1 ? gd.ref_contract_no : gd.lc_contract_no }} dated
                                                {{ gd.lsa_status == 1 ? gd.apparel_issue_date : gd.contract_issue_date }}
                                                Value {{ gd.currency_name
                                                }}{{ gd.currency_symbol
                                                }}{{ gd.contract_value }}
                                                <span
                                                    style="font-size: 12px"
                                                    v-if="
                                                        gd_key !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length -
                                                                2 &&
                                                        gd_key + 1 !=
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length
                                                    "
                                                    >,
                                                </span>
                                                <span v-else>
                                                    <span
                                                        style="font-size: 12px"
                                                        v-if="
                                                            Object.keys(
                                                                data.sales_contract
                                                            ).length != 1 &&
                                                            gd_key + 1 !=
                                                                Object.keys(
                                                                    data.sales_contract
                                                                ).length
                                                        "
                                                    >
                                                        &
                                                    </span>
                                                </span>
                                            </span>
                                        </p>
                                        <br/>
                                        <div class="w-100">
                                            <table
                                                class="table table-sm table-bordered "
                                                style="display: table"
                                            >
                                                <thead>
                                                    <tr style="border-color: black;">
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px">S.L</th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px">
                                                            BBK NO. &<br />Date
                                                        </th>

                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px">
                                                            Previous Value
                                                        </th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px">
                                                            Present Value
                                                        </th>
                                                        <th scope="col" style="border-color: black;text-align: center; font-size: 12px">
                                                            Beneficiary
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-if="data.btb.length == 0">
                                                        <td
                                                            colspan="5"
                                                            style="
                                                                text-align: center; font-size: 12px
                                                            "
                                                            
                                                        >
                                                            No L/C Found
                                                        </td>
                                                    </tr>
                                                    <tr
                                                        v-for="(
                                                            btb_item, index
                                                        ) in data.btb"
                                                        :key="index"
                                                    >
                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{ index + 1 }}
                                                        </td>
                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{
                                                                btb_item.lc_number
                                                            }}<br />{{
                                                                btb_item.lc_date
                                                            }}
                                                        </td>

                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{
                                                                btb_item.previous_value != 'NA' ? btb_item.lc_currency : ''
                                                            }}
                                                            {{
                                                                btb_item.previous_value != 'NA' ? btb_item.currency_symbol : ''
                                                            }}
                                                            {{
                                                                btb_item.previous_value
                                                            }}
                                                        </td>
                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{
                                                                btb_item.lc_currency
                                                            }}
                                                            {{
                                                                btb_item.currency_symbol
                                                            }}
                                                            {{
                                                                btb_item.total_amend_amount
                                                            }}
                                                        </td>
                                                        <td style="font-size: 12px;text-align: center;">
                                                            {{
                                                                btb_item.sup_name
                                                            }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <br/>
                                        <p style="font-size: 12px">We shall appreciate if you kindly issue the same at the earliest.</p>
                                        <br />
                                        <br />
                                        <p style="font-size: 12px">Thanking you,</p>
                                        <br />
                                        <p style="font-size: 12px">Yours faithfully,</p>
                                        <p style="font-size: 12px">
                                            For
                                            {{ data.unit.hr_unit_name }}
                                        </p>
                                        <br />
                                        <br />
                                        <br />
                                        <br />

                                        <p style="font-size: 12px" class="bt-1">
                                            (Authorized Signature)
                                        </p>
                                        <p>&nbsp;</p>
                                    </div>
                                </div>
                                <!-- <div class="content-footer-part">
                                    <div
                                        class="row bb-2"
                                        style="font-style: italic"
                                    >
                                        <p>
                                            {{ data.unit.hr_unit_name }}
                                        </p>
                                    </div>
                                    <div class="row footer-address-section">
                                        <div class="col br-2">
                                            <p>
                                                Factory:{{
                                                    data.unit.hr_unit_address
                                                }}
                                            </p>
                                            <p>
                                                {{
                                                    data.unit.hr_unit_telephone
                                                }}
                                            </p>
                                            <p>Email:mbmcomm@mbmdhaka.com</p>
                                        </div>
                                        <div class="col">
                                            <p>
                                                Corporate Office: Plot: # 1358,
                                                Road # 50 (old),9 (new)
                                            </p>
                                            <p>
                                                Avenue # 11, Mirpur DOHS,Dhaka,
                                                PABX: +8809611 411 411
                                            </p>
                                            <p>Email:info@mbmdhaka.com</p>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                            <div class="col" style="page-break-before: always; border-top: 1px solid #efefef; min-height: 296mm; max-height: 296mm; padding-top: 0px; padding-bottom: 0px;">
                                <div class="row">
                                    <div class="col">
                                        <div
                                            style="text-align: right !important; min-height: 100px;"
                                        >
                                        </div>
                                    </div>
                                </div>
                                <div class="row fixed-a4-height">
                                    <div class="col">
                                        <p style="font-weight: 600; font-size: 12px;">{{ data.file.file_no }}/{{ data.sales_contract[0].b_shortname }}/{{ data.sales_contract[0].short_code }}/{{ date.getFullYear() }}</p>
                                        <br />
                                        <p style="font-size: 12px;">{{ month[date.getMonth()] }} {{ date.getDate() }}, {{ date.getFullYear() }}</p>
                                        <br />
                                        <p style="font-size: 12px;">The Manager,</p>
                                        <p style="font-size: 12px;">{{ data.sales_contract[0].bank_name }}</p>

                                        <p style="font-size: 12px;" v-html="data.sales_contract[0].bank_address"></p>
                                        <br />
                                        <br />
                                        <p style="font-weight: 600 !important; font-size: 12px;">Subject: Certification of Photocopy documents (Sales Contract).</p>
                                        <br />
                                        <br />
                                        <p style="font-size: 12px;">Dear Sir,</p>
                                        <br />
                                        <br/>
                                        
                                        <br/>
                                        <br />
                                        <p style="font-size: 12px;">Kindly certify the enclosed photocopy documents for BGMEA UD making purpose.</p>
                                        <br/>
                                        
                                        <br/>

                                      

                                        <br />
                                        <br />
                                        <p style="font-size: 12px;">Thanking you,</p>
                                        <br />
                                        <p style="font-size: 12px;">Yours faithfully,</p>
                                        <p style="font-size: 12px;">For {{ data.unit.hr_unit_name }}</p>
                                        <br />
                                        <br />
                                        <br />
                                        <br />

                                        <p style="font-size: 12px;" class="bt-1">(Authorized Signature)</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col" style="page-break-before: always; border-top: 1px solid #efefef; min-height: 295mm; max-height: 295mm; padding-top: 0px; padding-bottom: 0px;">
                                <div class="row">
                                    <div class="col">
                                        <div
                                            style="text-align: right !important; min-height: 100px;"
                                        >
                                        </div>
                                    </div>
                                </div>
                                <div class="row fixed-a4-height">
                                    <div class="col">
                                        <p style="font-weight: 600; font-size: 12px;">
                                            {{ data.file.file_no }}/{{ data.sales_contract[0].b_shortname }}/{{ data.sales_contract[0].short_code }}/{{ date.getFullYear() }}
                                        </p>
                                        <br />
                                        <p style="font-size: 12px;">{{ month[date.getMonth()] }} {{ date.getDate() }}, {{ date.getFullYear() }}</p>
                                        <br />
                                        <p style="font-size: 12px;">The Manager,</p>
                                        <p style="font-size: 12px;">{{ data.sales_contract[0].bank_name }}</p>

                                        <p style="font-size: 12px;" v-html="data.sales_contract[0].bank_address"></p>
                                        <br />
                                        <br />
                                        <p style="font-weight: 600 !important;font-size: 12px;">Subject: Certification of Photocopy documents (LC & PI).</p>
                                        <br />
                                        <br />
                                        <p style="font-size: 12px;">Dear Sir,</p>
                                        <br />
                                        <br/>
                                        
                                        <br/>
                                        <br />
                                        <p style="font-size: 12px;">Kindly certify the enclosed photocopy documents for BGMEA UD making purpose.</p>
                                        <br/>
                                        
                                        <br/>

                                      

                                        <br />
                                        <br />
                                        <p style="font-size: 12px;">Thanking you,</p>
                                        <br />
                                        <p style="font-size: 12px;">Yours faithfully,</p>
                                        <p style="font-size: 12px;">For {{ data.unit.hr_unit_name }}</p>
                                        <br />
                                        <br />
                                        <br />
                                        <br />

                                        <p style="font-size: 12px;" class="bt-1">(Authorized Signature)</p>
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
import { data } from 'jquery';

// import { data } from "jquery";
// import moment from "moment";
export default {
    name: "BTBCertificate",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
            image_src: "",
            month: [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December",
            ],
        };
    },
    props: ["data", "fields"],

    created() {
    },

    methods: {
        onScroll: function (event) {},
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
        printchCoO() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [base_url + "/assets/css/bootstrap-5-2-0.css"],
            });

            print.render(document.getElementById("printArea"));
        },
        excelDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        },

        // printBtbCirtificate() {
        //     var base_url = window.location.origin;
        //     let unitSpecificLetterheadCss = `${base_url}/assets/css/print/commercial/btb-cirtificate-report-${this.data.unit.hr_unit_short_name.toLowerCase()}.css`;
        //     var print = new SimplePrint({
        //         styles: [
        //             base_url + "/assets/css/bootstrap-5-2-0.css",
        //             // base_url +
        //             //     "/assets/css/print/commercial/btb-cirtificate-report.css",
        //             unitSpecificLetterheadCss,
        //         ],
        //     });

        //     print.render(document.getElementById("printArea"));
        // },
        printBtbCirtificate() {
            var base_url = window.location.origin;
            let unitSpecificLetterheadCss = `${base_url}/assets/css/print/commercial/btb-cirtificate-report-${this.data.unit.hr_unit_short_name.toLowerCase()}.css`;

            // Store the original title
            const originalTitle = document.title;

            // Set new title for printing
            document.title = `btb-certificate-${this.data.file.file_no}-${this.data.sales_contract[0].b_shortname}-${this.data.sales_contract[0].short_code}-${this.date.getFullYear()}`;

            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    unitSpecificLetterheadCss,
                ],
            });

            // let newWindow = window.open("", "_blank", "width=800,height=600");
            //     newWindow.document.write(document.getElementById("printArea").innerHTML);
            //     newWindow.document.close();

            print.render(document.getElementById("printArea"));

            // Restore original title after a short delay
            setTimeout(() => {
                document.title = originalTitle;
            }, 1000);
        },

        downloadBtbCertificateDoc(bank = 'others') {
            console.log(this.data.sales_contract[0].lc_open_bank_id)
            if (parseInt(this.data.sales_contract[0].lc_open_bank_id) == 37) {
                bank = 'brac';
            }

            if (parseInt(this.data.sales_contract[0].lc_open_bank_id) == 41) {
                bank = 'mtb';
            }

            if (parseInt(this.data.sales_contract[0].lc_open_bank_id) == 16) {
                bank = 'dbl';
            }

            let filename = `btb-certificate-${this.data.file.file_no}-${this.data.sales_contract[0].b_shortname}-${this.data.sales_contract[0].short_code}-${this.date.getFullYear()}.docx`;

            let formData = new FormData();
            formData.append('bank', bank);
            formData.append('filename', filename);
            formData.append('data', JSON.stringify(this.data)); // Convert object to JSON string

            axios.post('/commercial/generate-btb-certificate-docx', formData, { responseType: 'blob' })
            .then(response => {
                // Create a download link
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;

                // Extract filename if available
                const contentDisposition = response.headers['content-disposition'];
                if (contentDisposition) {
                    const matches = contentDisposition.match(/filename="(.+)"/);
                    if (matches && matches.length > 1) {
                        filename = matches[1];
                    }
                }

                link.setAttribute('download', filename);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            })
            .catch(error => {
                console.error('Error generating Word file:', error);
            });
        },


        // downloadBtbCertificateDoc() {
        //     var base_url = window.location.origin;
        //     // let unitSpecificLetterheadCss = `${base_url}/assets/css/print/commercial/btb-cirtificate-report-${this.data.unit.hr_unit_short_name.toLowerCase()}-word.css`;

        //     if (document.getElementById("firstPageOnly") != undefined) {
        //         let printAreaContent = document.getElementById("firstPageOnly").innerHTML;

        //         axios.post(base_url + "/generate-docx", {
        //             html: printAreaContent,
        //             filename: `btb-certificate-${this.data.file.file_no}-${this.data.sales_contract[0].b_shortname}-${this.data.sales_contract[0].short_code}-${this.date.getFullYear()}`,
        //         })  // Expecting file in response
        //         .then(response => {
        //             window.open(response.data, '_blank');
        //         })
        //         .catch(error => {
        //             console.error("Error generating DOCX:", error);
        //         });
        //     } else {
        //         console.error("No First Page Content Mentioned on the content.");
        //     }
            
        // }

        // downloadBtbCertificateDoc() {
        //     var bootstrap = window.location.origin + "/assets/css/bootstrap-5-2-0.css";
        //     var btb_certificate_css = `${window.location.origin}/assets/css/print/commercial/btb-cirtificate-report-${this.data.unit.hr_unit_short_name.toLowerCase()}-word.css`;
        //     var css = "";
        //     var btb_css = "";

        //     $.ajax({
        //         url: bootstrap,
        //         type: "GET",
        //         async: false
        //     }).done(function (data) {
        //         css += data;
        //     })
        //     $.ajax({
        //         url: btb_certificate_css,
        //         type: "GET",
        //         async: false
        //     }).done(function (data) {
        //         btb_css += data;
        //     })
        //     var preHtml = "<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'><head><meta charset='utf-8'><title>Export HTML To Doc</title></head><body>";
        //     preHtml += '<style type="text/css">' + css + '</style>'
        //     preHtml += '<style type="text/css">' + btb_css + '</style>'
        //     var postHtml = "</body></html>";
        //     var html = preHtml + document.getElementById("printArea").innerHTML + postHtml;

        //     // let newWindow = window.open("", "_blank", "width=800,height=600");
        //     // newWindow.document.write(html);
        //     // newWindow.document.close();

        //     var blob = new Blob(['\ufeff', html], {
        //         type: 'application/msword'
        //     });

        //     // Specify link url
        //     var url = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(html);

        //     // Specify file name
        //     var filename = 'btb_certificate.doc';

        //     // Create download link element
        //     var downloadLink = document.createElement("a");

        //     document.body.appendChild(downloadLink);

        //     if (navigator.msSaveOrOpenBlob) {
        //         navigator.msSaveOrOpenBlob(blob, filename);
        //     } else {
        //         // Create a link to the file
        //         downloadLink.href = url;

        //         // Setting the file name
        //         downloadLink.download = filename;

        //         //triggering the function
        //         downloadLink.click();
        //     }

        //     document.body.removeChild(downloadLink);
        // },
    },

    mounted() {
        this.image_src = window.location.origin + this.data.unit.hr_unit_logo;
    },
};
</script>
<style scoped>
.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
}
.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.modal-footer {
    position: sticky;
    bottom: 0;
    background-color: inherit; /* [1] */
    z-index: 1055; /* [2] */
}
span {
    font-size: 12px;
}

#brac-bank-first-page, #mtb-first-page, #others-first-page {
    min-height: 298mm; 
    max-height: 298mm;
    line-height: 15px;
}
</style>
