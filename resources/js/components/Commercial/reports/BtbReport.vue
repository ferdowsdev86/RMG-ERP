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
                        <div class="report-gsp-fixed" id="printArea" :style="`background: url('http://localhost:8000/assets/letterheads/${data.unit.hr_unit_short_name.toLowerCase()}-letterhead.svg') repeat-y center top; width: 210mm; margin: 0 auto; border: 1px solid #efefef; padding-left: 5mm; padding-right: 5mm;`">
                            <div class="col" v-if="data.sales_contract[0].lc_open_bank_id==37" style="min-height: 297mm; max-height: 297mm; padding-top: 0px; padding-bottom: 0px;">
                                <div class="row fixed-a4-height">
                                    <div class="col">
                                        <br>
                                        <br>
                                        <p style="font-weight: 600;">REF NO:</p>
                                        <br>
                                        <p style="font-weight: 600;">DATE:</p>
                                        <br>
                                        <br>
                                        <br>
                                        <br>
                                        <br/>
                                        <br/>
                                        <p style="font-weight: 600 !important; text-align: center;">
                                            TO WHOM IT MAY CONCERN
                                        </p>
                                        <br>
                                        <br>
                                        <br>
                                        <br>
                                        <p style="font-weight: 600;">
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
                                                        <th scope="col" style="border-color: black;">LC NO</th>
                                                        <th scope="col" style="border-color: black;">LC DATE</th>
                                                        <th scope="col" style="border-color: black;">ITEMS</th>
                                                        <th scope="col" style="border-color: black;">VALUE</th>                                                        
                                                        <th scope="col" style="border-color: black;">SUPPLIER NAME</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td
                                                            colspan="5"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            v-if="
                                                                data.btb
                                                                    .length == 0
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
                                                        <td>{{ btb_item.lc_number }}</td>
                                                        <td>{{ btb_item.lc_date }}</td>
                                                        <td>{{ btb_item.btb_item_name }}</td>
                                                        <td>
                                                            {{ btb_item.currency_symbol }}
                                                            {{ btb_item.total_amend_amount }}
                                                        </td>                                                        
                                                        <td>{{ btb_item.sup_name }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <p style="font-weight: 600">
                                            FOR {{ data.unit.hr_unit_name }}
                                        </p>

                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>


                                        <div class="d-flex justify-content-between">
                                            <div class="p-2" style="font-weight: 600; border-top: 2px dotted;">Authorized Signature</div>
                                            <div class="p-2" style="font-weight: 600; border-top: 2px dotted;">Authorized Signature</div>
                                        </div>


                                        
                                    </div>
                                </div>
                                
                            </div>
                            <div class="col" v-else-if="data.sales_contract[0].lc_open_bank_id==41" style="min-height: 297mm; max-height: 297mm; padding-top: 0px; padding-bottom: 0px;">
                                <div class="row fixed-a4-height">
                                    <div class="col">
                                        <br>
                                        <br>
                                        <div class="d-flex justify-content-between">
                                            <div class="p-2" style="font-weight: 600;">REF NO:</div>
                                            <div class="py-2" style="padding-right: 100px; font-weight: 600;">DATE:</div>
                                        </div>
                                        <br>
                                        <br>
                                        <br>
                                        <br>
                                        <br/>
                                        <br/>
                                        <p style="font-weight: 600 !important; text-align: center;">
                                            <span style=" border-bottom: 2px solid black;">BACK TO BACK CERTIFICATE</span> 
                                        </p>
                                        <br>
                                        <br>
                                        <br>
                                        <br>
                                        <p style="font-weight: 600;">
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
                                                        <th scope="col" style="border-color: black;">BB L/C</th>
                                                        <th scope="col" style="border-color: black;">DATE</th>

                                                        <th scope="col" style="border-color: black;">
                                                            VALUE IN 
                                                            <span v-if="data.btb.length>0">
                                                                {{ data.btb[0].lc_currency }}
                                                                {{ data.btb[0].currency_symbol }}
                                                            </span>
                                                        </th>
                                                        <th scope="col" style="border-color: black;">
                                                            DESCRIPTION OF GOODS
                                                        </th>
                                                        <th scope="col" style="border-color: black;">
                                                            NAME OF SUPPLIER
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td
                                                            colspan="5"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            v-if="
                                                                data.btb
                                                                    .length == 0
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
                                                        <td>{{ btb_item.lc_number }}</td>
                                                        <td>{{ btb_item.lc_date }}</td>
                                                        <td>
                                                            {{ btb_item.currency_symbol }}
                                                            {{ btb_item.total_amend_amount }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                btb_item.btb_item_name
                                                            }}
                                                        </td>
                                                        
                                                        <td>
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
                                        <p style="font-weight: 600">
                                            (This certificate has been issued at the request of the customer for his/her/their sole use. The responsibility of the bank and its officials are limited to the contents of this certificate only. Any liability, cost and consequences, misuse therefore by anyone will be borne by the customer only, Bank will not be held liable in any way.)
                                        </p>

                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>
                                        <br/>


                                        <div class="d-flex justify-content-between">
                                            <div class="p-2" style="font-weight: 600; border-top: 2px dotted;">Authorized Signature</div>
                                            <div class="p-2" style="font-weight: 600; border-top: 2px dotted;">Authorized Signature</div>
                                        </div>


                                        
                                    </div>
                                </div>
                                
                            </div>
                            <div class="col" v-else style="min-height: 297mm; max-height: 297mm; padding-top: 0px; padding-bottom: 0px;">
                                <div class="row">
                                    <div class="col">
                                        <div
                                            style="text-align: right !important; min-height: 100px;"
                                        >
                                            <!-- <img class="" :src="image_src" alt="Image Not Found" style="max-height: 100px;margin-right: 20px;"/> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="row fixed-a4-height">
                                    <div class="col">
                                        <p style="font-weight: 600">
                                            {{
                                                data.file.file_no
                                            }}
                                            /{{
                                                data.sales_contract[0]
                                                    .b_shortname
                                            }}
                                            /{{
                                                data.sales_contract[0]
                                                    .short_code
                                            }}/{{
                                                date
                                                    .getFullYear()
                                                    
                                            }}
                                        </p>
                                        <br />
                                        <p>
                                            {{ month[date.getMonth()] }}
                                            {{ date.getDate() }} ,
                                            {{ date.getFullYear() }}
                                        </p>
                                        <br />
                                        <p>The Manager,</p>
                                        <p>
                                            {{
                                                data.sales_contract[0].bank_name
                                            }}
                                        </p>

                                        <p v-html="data.sales_contract[0].bank_address"></p>
                                        <br />
                                        <br />
                                        <p style="font-weight: 600 !important">
                                            Subject: BACK TO BACK CERTIFICATE.
                                        </p>
                                        <br />
                                        <br />
                                        <p>Dear Sir,</p>
                                        <br />
                                        <br />
                                        <p>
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
                                                #{{ gd.lc_contract_no }} dated
                                                {{ gd.contract_issue_date }}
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
                                                        <th scope="col" style="border-color: black;">S.L</th>
                                                        <th scope="col" style="border-color: black;">
                                                            BB L/C NO. &<br />Date
                                                        </th>

                                                        <th scope="col" style="border-color: black;">
                                                            Previous Value
                                                        </th>
                                                        <th scope="col" style="border-color: black;">
                                                            Present Value
                                                        </th>
                                                        <th scope="col" style="border-color: black;">
                                                            Beneficiary
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td
                                                            colspan="5"
                                                            style="
                                                                text-align: center;
                                                            "
                                                            v-if="
                                                                data.btb
                                                                    .length == 0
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
                                                        <td>
                                                            {{ index + 1 }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                btb_item.lc_number
                                                            }}<br />{{
                                                                btb_item.lc_date
                                                            }}
                                                        </td>

                                                        <td>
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
                                                        <td>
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
                                                        <td>
                                                            {{
                                                                btb_item.sup_name
                                                            }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <br/>

                                       We shall appreciate if you kindly issue the same at the earliest.

                                        <br />
                                        <br />
                                        <p>Thanking you,</p>
                                        <br />
                                        <p>Yours faithfully,</p>
                                        <p>
                                            For
                                            {{ data.unit.hr_unit_name }}
                                        </p>
                                        <br />
                                        <br />
                                        <br />
                                        <br />

                                        <p class="bt-1">
                                            (Authorized Signature)
                                        </p>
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
                            <div class="col" style="page-break-before: always; border-top: 1px solid #efefef; min-height: 297mm; max-height: 297mm; padding-top: 0px; padding-bottom: 0px;">
                                <div class="row">
                                    <div class="col">
                                        <div
                                            style="text-align: right !important; min-height: 100px;"
                                        >
                                            <!-- <img class="" :src="image_src" alt="Image Not Found" style="max-height: 100px;margin-right: 20px;"/> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="row fixed-a4-height">
                                    <div class="col">
                                        <p style="font-weight: 600">
                                            {{
                                                data.file.file_no
                                            }}
                                            /{{
                                                data.sales_contract[0]
                                                    .b_shortname
                                            }}
                                            /{{
                                                data.sales_contract[0]
                                                    .short_code
                                            }}/{{
                                                date
                                                    .getFullYear()
                                                    
                                            }}
                                        </p>
                                        <br />
                                        <p>
                                            {{ month[date.getMonth()] }}
                                            {{ date.getDate() }} ,
                                            {{ date.getFullYear() }}
                                        </p>
                                        <br />
                                        <p>The Manager,</p>
                                        <p>
                                            {{
                                                data.sales_contract[0].bank_name
                                            }}
                                        </p>

                                        <p v-html="data.sales_contract[0].bank_address"></p>
                                        <br />
                                        <br />
                                        <p style="font-weight: 600 !important">
                                            Subject: Certification of Photocopy documents (Sales Contract).
                                        </p>
                                        <br />
                                        <br />
                                        <p>Dear Sir,</p>
                                        <br />
                                        <br/>
                                        
                                        <br/>
                                        <br />
                                        <p>
                                            Kindly certify the enclosed photocopy documents for BGMEA UD making purpose.
                                            
                                        </p>
                                        <br/>
                                        
                                        <br/>

                                      

                                        <br />
                                        <br />
                                        <p>Thanking you,</p>
                                        <br />
                                        <p>Yours faithfully,</p>
                                        <p>
                                            For
                                            {{ data.unit.hr_unit_name }}
                                        </p>
                                        <br />
                                        <br />
                                        <br />
                                        <br />

                                        <p class="bt-1">
                                            (Authorized Signature)
                                        </p>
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
                            <div class="col" style="page-break-before: always; border-top: 1px solid #efefef; min-height: 297mm; max-height: 297mm; padding-top: 0px; padding-bottom: 0px;">
                                <div class="row">
                                    <div class="col">
                                        <div
                                            style="text-align: right !important; min-height: 100px;"
                                        >
                                            <!-- <img class="" :src="image_src" alt="Image Not Found" style="max-height: 100px;margin-right: 20px;"/> -->
                                        </div>
                                    </div>
                                </div>
                                <div class="row fixed-a4-height">
                                    <div class="col">
                                        <p style="font-weight: 600">
                                            {{
                                                data.file.file_no
                                            }}
                                            /{{
                                                data.sales_contract[0]
                                                    .b_shortname
                                            }}
                                            /{{
                                                data.sales_contract[0]
                                                    .short_code
                                            }}/{{
                                                date
                                                    .getFullYear()
                                                    
                                            }}
                                        </p>
                                        <br />
                                        <p>
                                            {{ month[date.getMonth()] }}
                                            {{ date.getDate() }} ,
                                            {{ date.getFullYear() }}
                                        </p>
                                        <br />
                                        <p>The Manager,</p>
                                        <p>
                                            {{
                                                data.sales_contract[0].bank_name
                                            }}
                                        </p>

                                        <p v-html="data.sales_contract[0].bank_address"></p>
                                        <br />
                                        <br />
                                        <p style="font-weight: 600 !important">
                                            Subject: Certification of Photocopy documents (LC & PI).
                                        </p>
                                        <br />
                                        <br />
                                        <p>Dear Sir,</p>
                                        <br />
                                        <br/>
                                        
                                        <br/>
                                        <br />
                                        <p>
                                            Kindly certify the enclosed photocopy documents for BGMEA UD making purpose.
                                            
                                        </p>
                                        <br/>
                                        
                                        <br/>

                                      

                                        <br />
                                        <br />
                                        <p>Thanking you,</p>
                                        <br />
                                        <p>Yours faithfully,</p>
                                        <p>
                                            For
                                            {{ data.unit.hr_unit_name }}
                                        </p>
                                        <br />
                                        <br />
                                        <br />
                                        <br />

                                        <p class="bt-1">
                                            (Authorized Signature)
                                        </p>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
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

        printBtbCirtificate() {
            var base_url = window.location.origin;
            let unitSpecificLetterheadCss = `${base_url}/assets/css/print/commercial/btb-cirtificate-report-${this.data.unit.hr_unit_short_name.toLowerCase()}.css`;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    // base_url +
                    //     "/assets/css/print/commercial/btb-cirtificate-report.css",
                    unitSpecificLetterheadCss,
                ],
            });

            print.render(document.getElementById("printArea"));
        },
        downloadBtbCertificateDoc() {
            var bootstrap = window.location.origin + "/assets/css/bootstrap-5-2-0.css";
            var btb_certificate_css = window.location.origin + "/assets/css/print/commercial/btb-cirtificate-report.css";
            var css = "";
            var btb_css = "";

            $.ajax({
                url: bootstrap,
                type: "GET",
                async: false
            }).done(function (data) {
                css += data;
            })
            $.ajax({
                url: btb_certificate_css,
                type: "GET",
                async: false
            }).done(function (data) {
                btb_css += data;
            })
            var preHtml = "<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'><head><meta charset='utf-8'><title>Export HTML To Doc</title></head><body>";
            preHtml += '<style type="text/css">' + css + '</style>'
            preHtml += '<style type="text/css">' + btb_css + '</style>'
            var postHtml = "</body></html>";
            var html = preHtml + document.getElementById("printArea").innerHTML + postHtml;

            var blob = new Blob(['\ufeff', html], {
                type: 'application/msword'
            });

            // Specify link url
            var url = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(html);

            // Specify file name
            var filename = 'btb_certificate.doc';

            // Create download link element
            var downloadLink = document.createElement("a");

            document.body.appendChild(downloadLink);

            if (navigator.msSaveOrOpenBlob) {
                navigator.msSaveOrOpenBlob(blob, filename);
            } else {
                // Create a link to the file
                downloadLink.href = url;

                // Setting the file name
                downloadLink.download = filename;

                //triggering the function
                downloadLink.click();
            }

            document.body.removeChild(downloadLink);
        },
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
</style>
