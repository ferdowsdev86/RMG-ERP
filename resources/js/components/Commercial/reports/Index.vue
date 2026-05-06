<template>
    <div>
        <div class="panel">
            <div class="panel-body pb-0">
                <div class="row">
                    <!-- Left Side Start:: Search Input Fileds -->
                    <div class="col-sm-8 report-top-section" >
                        <div class="row" v-if="fields.report_type === 'ud_amendment_certificate' && fields.ud_report_type === 'erp_amend'">

                        </div>

                        <template v-else>
                             <!-- Start :: File No. Select Box -->
                            <div class="row"
                                v-if="
                                    fields.report_type !==
                                        'certificate_of_origin' &&
                                    fields.report_type !== 'dad_transaction' && fields.report_type !== 'fcy_transaction' &&
                                    fields.report_type !==
                                        'chiles_certificate_of_origin' &&
                                    fields.report_type !== 'lc' &&
                                    fields.report_type !== 'lcaf' &&
                                    fields.report_type !== 'payment_statement_gsl' &&
                                    fields.report_type !== 'GSP' &&
                                    fields.report_type !== 'B255E' &&
                                    fields.report_type !==
                                        'manufacturers_decleration' &&
                                    fields.report_type !== 'ldc' &&  fields.report_type !== 'budgeting_and_forcasting' && fields.report_type !== 'canada_customs_invoice'
                                    && fields.report_type !== 'export_monitoring'
                                    && fields.report_type !== 'sales_contract_monitoring'
                                    && fields.report_type !== 'export_prc'
                                    && fields.report_type !== 'export_apparel_payment_monitoring'
                                    && fields.report_type !== 'import_vat_report'
                                    && fields.report_type !== 'export_vat_report'
                                "
                            >
                                <div class="col-sm-3">
                                    <button
                                        class="btn btn-sm w-100p btn-outline-primary"
                                        @click="openNav('file_no', 'click')"
                                        @mouseover="openNav('file_no', 'mouseover')"
                                        @mouseleave="
                                            openNav('file_no', 'mouseleave')
                                        "
                                    >
                                        File No.
                                    </button>
                                </div>
                                <div class="col-sm-9 input-col z-index-2">
                                    <div
                                        class="form-group has-float-label"
                                        v-if="showAttributes.file_no.show"
                                    >
                                        <v-select
                                            v-if="
                                                fields.report_type ===
                                                'dad_transaction' || fields.report_type === 'import_vat_return'
                                                || fields.report_type === 'import_monitoring' || fields.report_type === 'po_wise_ex_fty'
                                                || fields.report_type === 'po_wise_ex_bd'
                                                || fields.report_type === 'consignment_import_monitoring'
                                                || fields.report_type === 'export_elc_monitoring'
                                                || fields.report_type === 'import_payment_monitoring'
                                                || fields.report_type === 'import_export_performance'
                                                || fields.report_type === 'ud_accessories_import_summary'
                                                || fields.report_type === 'import_bank_charge_monitoring'
                                                || fields.report_type === 'import_history'
                                                || fields.report_type === 'import_delivery_not_done'
                                                || fields.report_type === 'export_apparel_history'
                                                || fields.report_type === 'import_acceptance_monitoring'
                                                || fields.report_type === 'import_outstanding'

                                            "
                                            v-model="fields.file_no"
                                            multiple
                                            :options="attributes.erp_files"
                                            label="file_no"
                                            :reduce="(file) => file.id"
                                            placeholder="Type To Search File No. ..."
                                        >
                                            <template slot="no-options">Type To Search File No. ...</template>
                                        </v-select>
                                        <v-select
                                            v-else-if="
                                                fields.report_type === 'btb_certificate' ||
                                                fields.report_type === 'Shipping_Guarantee_Submission' ||
                                                fields.report_type === 'main_ud_forwarding' ||
                                                (fields.report_type === 'ud_amendment_certificate' && fields.ud_report_type == 'custom_amend')
                                            "
                                            v-model="fields.file_no"
                                            :options="attributes.erp_files"
                                            @input="select_btb_lc"
                                            label="file_no"
                                            :reduce="(file) => file.id"
                                            placeholder="Type To Search File No. ..."
                                        >
                                            <template slot="no-options"
                                                >Type To Search File No.
                                                ...</template
                                            >
                                        </v-select>
                                        <v-select
                                            v-else-if="fields.report_type === 'proceeds_realization_certificate' || fields.report_type === 'file_wise_export_monitoring' || fields.report_type === 'file_wise_import_monitoring' || fields.report_type === 'file_wise_sales_contract_monitoring' || fields.report_type === 'cash_incentive_monitoring'"
                                            v-model="fields.file_id"
                                            :options="attributes.erp_files"
                                            label="file_no"
                                            :reduce="(file) => file.id"
                                            placeholder="Type To Search File No. ..."
                                        >
                                            <template slot="no-options"
                                                >Type To Search File No.
                                                ...</template
                                            >
                                        </v-select>
                                        <v-select
                                            v-else
                                            v-model="fields.file_no"
                                            multiple
                                            :options="attributes.oracle_files"
                                            label="fno"
                                            :reduce="(file) => file.fno"
                                            placeholder="Type To Search File No. ..."
                                        >
                                            <template slot="no-options"
                                                >Type To Search File No.
                                                ...</template
                                            >
                                        </v-select>
                                    </div>
                                </div>
                            </div>
                            <!-- End :: File No. Select Box -->
                            <!-- Start :: BTB List -->
                            <div class="row" v-if="fields.report_type === 'btb_certificate'||fields.report_type === 'Shipping_Guarantee_Submission'||fields.report_type === 'main_ud_forwarding'||(fields.report_type === 'ud_amendment_certificate' && fields.ud_report_type === 'custom_amend')">
                                <div
                                    class="w-100 px-3 table-responsive"
                                    style="height: 200px; z-index: 0;"
                                >
                                    <table
                                        class="table table-sm table-bordered table-hover"
                                        style="display: table"
                                    >
                                        <thead>
                                            <tr
                                                class="sticky-top"
                                                style="background: aliceblue"
                                            >
                                                <th scope="col">L/C Number</th>
                                                <th scope="col">Status</th>
                                                <th scope="col" style="width: 95px">
                                                    Date
                                                </th>
                                                <th scope="col">Currency</th>
                                                <th scope="col">Previous Value</th>
                                                <th scope="col">Present Value</th>
                                                <th scope="col">Bank</th>
                                                <th scope="col">Beneficiary</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td
                                                    colspan="8"
                                                    style="text-align: center"
                                                    v-if="btb_certificate_btb.length == 0"
                                                >
                                                    No L/C Found
                                                </td>
                                            </tr>
                                            <tr
                                                v-for="(
                                                    btb_item, index
                                                ) in btb_certificate_btb"
                                                :key="index"
                                            >
                                                <td>{{ btb_item.lc_number }}</td>
                                                <td>{{ btb_item.lc_status }}</td>
                                                <td>{{ btb_item.lc_date }}</td>
                                                <td>
                                                    {{ btb_item.lc_currency }}
                                                </td>
                                                <td>{{ btb_item.previous_value }}</td>
                                                <td>{{ btb_item.total_amend_amount }}</td>
                                                <td>{{ btb_item.bank_short_code }}</td>
                                                <td>{{ btb_item.sup_name }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- End :: BTB List -->
                            <!-- Start :: Bank Select Box -->

                            <div class="row"
                                v-if="
                                    fields.report_type !==
                                        'certificate_of_origin' &&
                                    fields.report_type !==
                                        'chiles_certificate_of_origin' &&
                                    fields.report_type !== 'lc' &&
                                    fields.report_type !== 'lcaf' &&
                                    fields.report_type !== 'payment_statement_gsl' &&
                                    fields.report_type !== 'GSP' &&
                                    fields.report_type !== 'B255E' &&
                                    fields.report_type !==
                                        'manufacturers_decleration' &&
                                    fields.report_type !== 'ldc' &&
                                    fields.report_type !== 'btb_certificate' &&
                                    fields.report_type !== 'main_ud_forwarding' &&
                                    fields.report_type !== 'ud_amendment_certificate' &&
                                    fields.report_type !== 'Shipping_Guarantee_Submission' &&
                                    fields.report_type !== 'budgeting_and_forcasting' &&
                                    fields.report_type !== 'import_vat_return'&&
                                    fields.report_type !== 'canada_customs_invoice' &&
                                    fields.report_type !== 'file_wise_export_monitoring' &&
                                    fields.report_type !== 'proceeds_realization_certificate' && fields.report_type !== 'export_monitoring'
                                    && fields.report_type !== 'file_wise_sales_contract_monitoring'
                                    && fields.report_type !== 'file_wise_import_monitoring'
                                    // && fields.report_type !== 'cash_incentive_monitoring'
                                    && fields.report_type !== 'sales_contract_monitoring'
                                    && fields.report_type !== 'import_export_performance'
                                    && fields.report_type !== 'ud_accessories_import_summary'
                                    && fields.report_type !== 'export_apparel_payment_monitoring'
                                    && fields.report_type !== 'import_vat_report'
                                    && fields.report_type !== 'export_vat_report'
                                "
                            >
                                <div class="col-sm-3">
                                    <button
                                        class="btn btn-sm w-100p btn-outline-primary"
                                        @click="openNav('bank', 'click')"
                                        @mouseover="openNav('bank', 'mouseover')"
                                        @mouseleave="openNav('bank', 'mouseleave')"
                                    >
                                        Bank
                                    </button>
                                </div>
                                <div class="col-sm-9 input-col z-index-2">
                                    <div
                                        class="form-group has-float-label"
                                        v-if="showAttributes.bank.show"
                                    >
                                        <v-select
                                            v-if="
                                                fields.report_type ===
                                                'dad_transaction' || fields.report_type === 'import_vat_return' ||
                                                fields.report_type === 'fcy_transaction'
                                                || fields.report_type === 'po_wise_ex_fty'
                                                || fields.report_type === 'import_history'
                                                || fields.report_type === 'import_delivery_not_done'
                                                || fields.report_type === 'po_wise_ex_bd'
                                                || fields.report_type === 'cash_incentive_monitoring'
                                                || fields.report_type === 'consignment_import_monitoring'"

                                            v-model="fields.bank"
                                            :options="attributes.erp_banks"
                                            label="bank_name"
                                            :reduce="(bank) => bank.id"
                                            placeholder="Choose Banks..."
                                        ></v-select>

                                        <v-select
                                            v-else-if="['import_acceptance_monitoring','import_outstanding','import_monitoring','export_commercial_history','export_history','export_xbd_not_done','export_apparel_history','export_hub_monitoring','import_payment_monitoring','export_epp_charge','export_outstanding','erp_oracle_export_monitoring','export_prc','export_sms_and_photo_sample_history','export_elc_monitoring','import_bank_charge_monitoring'].includes(fields.report_type)"
                                            v-model="fields.bank" multiple
                                            :options="attributes.erp_banks"
                                            label="bank_name"
                                            :reduce="(bank) => bank.id"
                                            placeholder="Choose Banks..."
                                        ></v-select>

                                        <v-select
                                            v-else
                                            v-model="fields.bank"
                                            multiple
                                            :options="attributes.banks"
                                            label="bnk"
                                            :reduce="(bank) => bank.bnk"
                                            placeholder="Choose Banks..."
                                        ></v-select>
                                    </div>
                                </div>
                            </div>
                            <!-- End :: File No. Select Box -->

                            <!-- Start :: Invoice No. Select Box -->
                            <div class="row" v-if="['export_commercial_history','export_history','export_apparel_history','export_xbd_not_done','export_hub_monitoring','export_epp_charge','export_outstanding','erp_oracle_export_monitoring','export_sms_and_photo_sample_history', 'payment_statement_gsl'].includes(fields.report_type)">
                                <div class="col-sm-3">
                                    <button
                                        class="btn btn-sm w-100p btn-outline-primary"
                                        @click="openNav('export_invoice', 'click')"
                                        @mouseover="openNav('export_invoice', 'mouseover')"
                                        @mouseleave="openNav('export_invoice', 'mouseleave')"
                                    >
                                        Invoice No.
                                    </button>
                                </div>
                                <div class="col-sm-9 input-col z-index-1">
                                    <div
                                        class="form-group has-float-label"
                                        v-if="showAttributes.export_invoice.show"
                                    >
                                    <input type="text" class="form-control" v-model="fields.export_invoices" />
                                        <!-- <v-select
                                            v-model="fields.export_invoices" multiple
                                            :options="export_invoices" @search="onSearchExportInvoice"
                                            label="invoice_no"
                                            :reduce="(invoice) => invoice.id"
                                            placeholder="Search Invoices..."
                                        ></v-select> -->
                                    </div>
                                </div>
                            </div>
                            <!-- End :: Invoice No. Select Box -->

                            <!-- Start :: Apparel Reference Code -->
                            <div class="row" v-if="['export_apparel_payment_monitoring','export_apparel_history'].includes(fields.report_type)">
                                <div class="col-sm-3">
                                    <button
                                        class="btn btn-sm w-100p btn-outline-primary"
                                        @click="openNav('reference_code', 'click')"
                                        @mouseover="openNav('reference_code', 'mouseover')"
                                        @mouseleave="openNav('reference_code', 'mouseleave')"
                                    >
                                        Ref. Code
                                    </button>
                                </div>
                                <div class="col-sm-9 input-col z-index-1">
                                    <div
                                        class="form-group has-float-label"
                                        v-if="showAttributes.reference_code.show"
                                    >
                                    <input type="text" class="form-control" v-model="fields.reference_code" />
                                    </div>
                                </div>
                            </div>
                            <!-- End :: Apparel Reference Code -->
                        </template>
                    </div>

                    <!-- Left Side End:: Search Input Fileds -->

                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                    <div class="col-sm-4">
                        <!-- Start :: Report Type Select Box -->
                        <div
                            v-if="attributes.lastSegment === 'builder'"
                            class="form-group has-float-label select-search-group capitalize"
                        >
                            <v-select
                                v-model="fields.report_type"
                                :options="getType"
                                label="key"
                                :reduce="(report_type) => report_type.value"
                                placeholder="Choose report type..."
                                @input="reportChange"
                            >
                            </v-select>
                            <label for="report_type">Report Type </label>
                        </div>
                        <!-- End :: Report Type Select Box -->

                        <div v-if="fields.report_type === 'ud_amendment_certificate'" class="form-group has-float-label select-search-group capitalize">
                            <v-select
                                id="ud_report_type"
                                v-model="fields.ud_report_type"
                                :options="[{'label': 'ERP Amend', 'value': 'erp_amend'}, {'label': 'Custom Amend', 'value': 'custom_amend'}]"
                                label="label"
                                :reduce="(item) => item.value"
                                placeholder="Chose UD Report Type"
                            ></v-select>
                            <label for="ud_report_type">UD Report Type</label>
                        </div>

                        <div v-if="fields.report_type === 'ud_amendment_certificate' && fields.ud_report_type == 'erp_amend'" class="form-group has-float-label select-search-group capitalize">
                            <v-select
                                id="ud"
                                v-model="fields.ud_id"
                                :options="uds"
                                label="label"
                                :reduce="(item) => item.value"
                                placeholder="Chose an UD"
                                @input="udChange"
                            ></v-select>
                            <label for="ud">UD</label>
                        </div>

                        <div v-if="fields.report_type === 'ud_amendment_certificate' && fields.ud_report_type == 'erp_amend'" class="form-group has-float-label select-search-group capitalize">
                            <v-select
                                id="ud"
                                v-model="fields.ud_amendment_id"
                                :options="udAmendments"
                                label="label"
                                :reduce="(item) => item.value"
                                placeholder="Chose an Amendment"
                            ></v-select>
                            <label for="ud">UD Amendment</label>
                        </div>

                        <div v-if="fields.report_type === 'ud_amendment_certificate' && fields.ud_report_type == 'custom_amend'" class="form-group has-float-label select-search-group capitalize">
                            <input type="text" id="custom_ud_no" v-model="fields.custom_ud_no" class="form-control" placeholder="UD NO.">
                            <label for="custom_ud_no">UD No.</label>
                        </div>

                        <div v-if="fields.report_type === 'ud_amendment_certificate' && fields.ud_report_type == 'custom_amend'" class="form-group has-float-label select-search-group capitalize">
                            <input type="date" id="custom_ud_date" v-model="fields.custom_ud_date" class="form-control">
                            <label for="custom_ud_date">UD Date</label>
                        </div>

                        <!-- Start :: Export Invoice Type Select Box -->
                        <div v-if="fields.report_type === 'export_monitoring'" class="form-group has-float-label select-search-group capitalize">
                            <v-select
                                v-model="fields.export_invoice_type"
                                :options="export_invoice_types"
                                label="key"
                                :reduce="(report_type) => report_type.value"
                                placeholder="Choose invoice type..."
                            >
                            </v-select>
                            <label for="report_type">Invoice Type </label>
                        </div>

                        <div v-if="(['po_wise_ex_fty','po_wise_ex_bd']).includes(fields.report_type)" class="form-group has-float-label select-search-group capitalize">
                            <v-select
                                v-model="fields.order_id"
                                :options="order_list"
                                label="order_code" @search="onOrderSearch"
                                :reduce="(ord) => ord.order_id"
                                placeholder="Choose Order No..."
                            >
                            </v-select>
                            <label for="order_code">Order No </label>
                        </div>
                        <div v-if="(['po_wise_ex_fty','po_wise_ex_bd']).includes(fields.report_type)" class="form-group has-float-label select-search-group capitalize">
                            <v-select
                                v-model="fields.po_id"
                                :options="po_list" @search="onPOSearch"
                                label="po_no"
                                :reduce="(po) => po.po_id"
                                placeholder="Choose PO No..."
                            >
                            </v-select>
                            <label for="order_code">PO No </label>
                        </div>
                        <!-- End :: Export Invoice Type Select Box -->

                        <!-- Start :: Available Columns Checkbox -->
                        <div class="report_format_section">
                            <hr />
                            <template v-if="fields.report_type === 'consignment_import_monitoring'">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.monitoring_type"
                                        label="key"
                                        :options="monitor_type"
                                        :reduce="(monitor) => monitor.value"
                                        placeholder="Choose Monitoring Type..."
                                        @input="reportChange"
                                    ></v-select>
                                    <label for="unit"> Monitoring Type </label>
                                </div>

                                <div class="form-group has-float-label select-search-group">
                                    <v-select
                                        v-model="fields.delivery_date"
                                        label="key"
                                        :options="delivery_dates"
                                        :reduce="(delivery_date) => delivery_date.value"
                                        placeholder="Choose Delivery Date..."
                                        @input="reportChange"
                                    ></v-select>
                                    <label for="unit"> Delivery Date </label>
                                </div>
                                <div class="form-group has-float-label">
                                    <v-select class="select-data" v-model="fields.lc_type" :options="['Foreign','Local']"
                                        placeholder="Choose LC Type..."></v-select>

                                    <label for="lc_type"> LC Type </label>
                                </div>
                                <div  class="form-group has-float-label">
                                    <v-select class="select-data" v-model="fields.freight" :options="['Collect', 'Prepaid']"
                                        placeholder="Choose Freight..."></v-select>

                                    <label for="freight"> Freight </label>
                                </div>
                            </template>
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'fund_position_summary'"
                            >
                                <v-select
                                    v-model="fields.unit"
                                    multiple
                                    :options="['MBM', 'CEIL', 'AQL', 'HO']"
                                    placeholder="Choose Unit..."
                                ></v-select>
                                <label for="unit"> Unit </label>
                            </div>
                            <div
                                class="form-group has-float-label select-search-group"
                                :class="fields.report_type === 'dad_transaction' || fields.report_type === 'fcy_transaction'
                                        ? 'has-required' : ''"
                                v-if="fields.report_type === 'dad_transaction' || fields.report_type === 'fcy_transaction' ||
                                fields.report_type === 'po_wise_ex_fty'
                                 || fields.report_type === 'po_wise_ex_bd'
                                 || fields.report_type === 'sales_contract_monitoring'
                                 || fields.report_type === 'export_prc'
                                 || fields.report_type === 'import_payment_monitoring'
                                 || fields.report_type === 'import_monitoring'
                                 || fields.report_type === 'export_commercial_history'
                                 || fields.report_type === 'export_history'
                                 || fields.report_type === 'export_hub_monitoring'
                                 || fields.report_type === 'export_outstanding'
                                 || fields.report_type === 'export_xbd_not_done'
                                 || fields.report_type === 'export_sms_and_photo_sample_history'
                                 || fields.report_type === 'export_epp_charge'
                                 || fields.report_type === 'import_vat_report'
                                 || fields.report_type === 'export_vat_report'
                                 || fields.report_type === 'import_history'
                                 || fields.report_type === 'import_delivery_not_done'
                                 || fields.report_type === 'import_acceptance_monitoring'
                                 || fields.report_type === 'import_outstanding'
                                 || fields.report_type === 'cash_incentive_monitoring'
                                  "
                            >
                                <v-select
                                    v-model="fields.unit"
                                    :options="attributes.units"
                                    label="hr_unit_short_name"
                                    :reduce="(unit) => unit.hr_unit_id"
                                    placeholder="Choose Unit..."
                                ></v-select>
                                <label for="unit"> Unit </label>
                            </div>
                            
                            <div class="form-group has-float-label has-required" v-if="['po_wise_ex_fty','po_wise_ex_bd'].includes(fields.report_type) && fields.unit.length">
                                <label for="unit"> Unit Type</label>
                                <div class="custom-input-div">
                                    <input type="radio" id="unit_type_1" class="custom-input" v-model="fields.unit_type" value="1" /> Contract Unit
                                    <input type="radio" id="unit_type_2" class="custom-input ml-3" v-model="fields.unit_type" value="2" /> Production Unit
                                    <input type="radio" id="unit_type_2" class="custom-input ml-3" v-model="fields.unit_type" value="3" /> Factory Unit
                                </div>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'payment_statement_gsl'"
                            >
                                <v-select v-model="fields.invoices" :filterable="false" :options="invoice_list" label="label"
                                    :reduce="(item) =>item.value" id="invoice_id" @search="onInvoiceSearch" @input="setData()" placeholder="Search invoice No. ..." multiple>
                                    <template slot="no-options">
                                        Type to search Invoice No. ...
                                    </template>
                                </v-select>
                                <label for="invoice_id">Invoice No.</label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'import_monitoring' || fields.report_type === 'po_wise_ex_fty'
                                 || fields.report_type === 'po_wise_ex_bd'
                                  || fields.report_type === 'export_commercial_history'
                                  || fields.report_type === 'export_history'
                                  || fields.report_type === 'export_hub_monitoring'
                                  || fields.report_type === 'export_epp_charge'
                                  || fields.report_type === 'export_outstanding'
                                  || fields.report_type === 'export_xbd_not_done'
                                  || fields.report_type === 'erp_oracle_export_monitoring'
                                  || fields.report_type === 'export_sms_and_photo_sample_history'
                                  || fields.report_type === 'sales_contract_monitoring'
                                  || fields.report_type === 'export_prc'
                                  || fields.report_type === 'export_elc_monitoring'
                                  "
                            >
                                <v-select
                                    v-model="fields.erp_buyers" multiple
                                    :options="Object.values(attributes.buyers)"
                                    label="b_shortname"
                                    :reduce="(b) => b.b_id"
                                    placeholder="Choose Buyer..."
                                ></v-select>
                                <label for="buyer"> Buyer </label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'import_monitoring' || fields.report_type === 'import_payment_monitoring'
                                || fields.report_type === 'import_history'
                                || fields.report_type === 'import_delivery_not_done'
                                || fields.report_type === 'import_acceptance_monitoring'
                                || fields.report_type === 'import_outstanding'
                                "
                            >
                                <v-select
                                    v-model="fields.erp_suppliers" multiple
                                    :options="Object.values(attributes.suppliers)"
                                    label="sup_name"
                                    :reduce="(sup) => sup.sup_id"
                                    placeholder="Choose Supplier..."
                                ></v-select>
                                <label for="supplier"> Supplier </label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'consignment_import_monitoring'"
                            >
                                <v-select
                                    v-model="fields.shipping_company_id" multiple
                                    :options="Object.values(attributes.shipping_companies)" id="shipping_company_id"
                                    label="name"
                                    :reduce="(sup) => sup.id"
                                    placeholder="Select Please..."
                                ></v-select>
                                <label for="shipping_company_id"> Shipping Company </label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="['import_monitoring','import_acceptance_monitoring'].includes(fields.report_type)"
                            >
                                <v-select
                                    v-model="fields.item"
                                    :options="Object.values(items)"
                                    label="key"
                                    :reduce="(item) => item.value"
                                    placeholder="Choose Item..."
                                ></v-select>
                                <label for="item"> Item </label>
                            </div>
                            <div class="form-group has-float-label select-search-group"
                                v-if="supplierSection">
                                <v-select
                                    v-model="fields.supplier"
                                    multiple
                                    :filterable="false"
                                    @search="onSearchSupplier"
                                    :options="suppliers"
                                    label="cod" id="supplier"
                                    :reduce="(supplier) => supplier.cod"
                                    placeholder="Type To Search Supplier ...">
                                    <template slot="no-options">Type To Search Supplier ...</template>
                                </v-select>
                                <label for="supplier">Supplier</label>
                            </div>
                            <div class="col-md-12 p-0" v-if="fields.report_type === 'import_history'">
                                <div class="form-group has-float-label">
                                    <label>Type</label>
                                    <div style="border: 1px solid #d7dbda;display: flex;padding: 5px;border-radius: 5px;">
                                        <input type="radio" name="import_date_type" id="import_date_type_1" v-model="fields.import_date_type" value="1"> BL Date
                                        <input type="radio" class="ml-3" name="import_date_type" id="import_date_type_2" v-model="fields.import_date_type" value="2"> Delivery Date
                                    </div>
                                </div>
                            </div>

                            <div
                                class="form-group has-float-label select-search-group" :class="fields.report_type !== 'file_wise_export_monitoring' ? ' has-required' : ''"
                                v-if="
                                    fields.report_type ===
                                        'certificate_of_origin' ||
                                    fields.report_type ===
                                        'chiles_certificate_of_origin' ||
                                    fields.report_type === 'GSP' ||
                                    fields.report_type === 'B255E' ||
                                    fields.report_type === 'canada_customs_invoice' ||
                                    fields.report_type ===
                                        'manufacturers_decleration' ||
                                    fields.report_type === 'ldc' || fields.report_type === 'file_wise_export_monitoring'
                                "
                            >
                                <v-select
                                    v-model="fields.export_master_id"
                                    :options="attributes.export_master"
                                    label="invoice_no"
                                    :reduce="
                                        (export_master) => export_master.id
                                    "
                                    placeholder="Choose Invoice..."
                                ></v-select>

                                <label for="invoice_no">Invoice </label>
                            </div>
                            <div
                                class="form-group has-float-label select-search-group"
                                v-if="fields.report_type === 'B255E'"
                            >
                                <v-select
                                    id="preference_criterion"
                                    v-model="fields.preference_criterion"
                                    :options="['E','I']"
                                    placeholder="Choose Preference Criterion..."
                                ></v-select>

                                <label for="preference_criterion">Preference Criterion </label>
                            </div>
                            <div class="form-group has-float-label select-search-group"  :class="!(['import_bank_charge_monitoring','import_payment_monitoring','import_acceptance_monitoring','import_outstanding' ]).includes(fields.report_type) ? 'has-required' : ''"
                            v-if="(['lcaf','lc','import_payment_monitoring','import_bank_charge_monitoring','import_acceptance_monitoring','import_outstanding']).includes(fields.report_type)">
                                <v-select
                                    v-model="fields.lc_no"
                                    :options="attributes.lc_no"
                                    label="lc_number"
                                    :reduce="
                                        (lc_number) => lc_number.id
                                    "
                                    placeholder="Choose LC No..."
                                ></v-select>

                                <label for="lc_no">L/C No </label>
                            </div>

                            <div class="form-group has-float-label select-search-group" v-if="fields.report_type === 'export_elc_monitoring'">
                                <v-select v-model="fields.elc_id" :filterable="false" :options="elc_list" label="elc_no"
                                    :reduce="elc=>elc.id" @search="onSearchELC" id="elc_id" placeholder="Type to search ELC No. ...">
                                <template slot="no-options">
                                Type to search ELC No. ...
                                </template>
                                </v-select>
                                <label for="elc_id" >ELC No.</label>
                            </div>
                            <div class="form-group has-float-label select-search-group" v-if="fields.report_type === 'export_apparel_history'">
                                <v-select
                                    v-model="fields.sc_id"
                                    :options="attributes.apparel_contract"
                                    label="lc_contract_no"
                                    id="sc_id"
                                    :reduce="
                                        (sc) => sc.id
                                    "
                                    placeholder="Choose Contract..."
                                ></v-select>
                                <label for="lc_app_bank">Sales Contract</label>
                            </div>
                            <div class="form-group has-float-label select-search-group has-required" v-if="fields.report_type === 'lc'">
                                <v-select
                                    v-model="fields.lc_app_bank"
                                    :options="[{key:0, value:'DHAKA'}, {key:1, value:'BRAC'}, {key:2, value:'Mutual Trust Bank'}]"
                                    label="value"
                                    id="lc_app_bank"
                                    :reduce="
                                        (type) => type.key
                                    "
                                    placeholder="Choose Bank..."
                                ></v-select>
                                <label for="lc_app_bank">Bank</label>
                            </div>
                            <div class="form-group has-float-label select-search-group has-required" v-if="fields.report_type === 'lc'">
                                <v-select
                                    v-model="fields.lc_app_type"
                                    :options="[{key:0, value:'Application'},{key:1, value:'Terms & Conditions'}]"
                                    label="value"
                                    id="lc_app_type"
                                    :reduce="
                                        (type) => type.key
                                    "
                                    placeholder="Choose Type..."
                                ></v-select>
                                <label for="lc_app_type">Type</label>
                            </div>
                            <div class="form-group has-float-label select-search-group" v-if="fields.report_type === 'lc'">
                                <input type="text" v-model="fields.from_address" class="form-control" id="from_address" autocomplete="off" />
                                <label for="from_address">From Address </label>
                            </div>
                            <div class="form-group has-float-label select-search-group" v-if="fields.report_type === 'lc'">
                                <input type="text" v-model="fields.to_address" class="form-control" id="to_address" autocomplete="off" />
                                <label for="to_address">To Address </label>
                            </div>
                            <div class="col-md-12 p-0" v-if="fields.report_type === 'import_vat_return'">
                                <div class="form-group has-float-label">
                                    <label>Type</label>
                                    <div style="border: 1px solid #d7dbda;display: flex;padding: 5px;border-radius: 5px;">
                                        <input type="radio" name="consignment_type" id="consignment_type_1" v-model="fields.consignment_type" value="1"> Local
                                        <input type="radio" class="ml-3" name="consignment_type" id="consignment_type_2" v-model="fields.consignment_type" value="2"> Foreign
                                    </div>
                                </div>
                            </div>
                            <div
                                class="row mt-2"
                                id="range-form"
                                v-if="
                                    fields.report_type ===
                                        'export_bill_receive' ||
                                    fields.report_type ===
                                        'export_bill_receive_summary'
                                "
                            >
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.from_bill_date"
                                            @change="setFromBillDate"
                                            class="report_date datepicker form-control"
                                            id="from_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="from_bill_date"
                                            >From Bill Date</label
                                        >
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.to_bill_date"
                                            @change="setToBillDate"
                                            class="report_date datepicker form-control"
                                            id="to_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="to_bill_date"
                                            >To Bill Date</label
                                        >
                                    </div>
                                </div>
                            </div>
                            <div class="form-inline" v-if="fields.report_type === 'export_prc'">
                                <div class="custom-control custom-radio custom-control-inline" >
                                    <input type="radio" id="amount_rim_type" class=" custom-control-input" v-model="fields.amount_type" value="1"/>
                                    <label class="custom-control-label cursor-pointer" for="amount_rim_type"> Invoice Value </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="amount_invoice_type" class=" custom-control-input" v-model="fields.amount_type" value="2" />
                                    <label class="custom-control-label cursor-pointer" for="amount_invoice_type"> RIM Value </label>
                                </div>
                            </div>
                            <div class="form-inline mt-2 mb-2" v-if="fields.report_type === 'export_prc'">
                                <div class="custom-control custom-radio custom-control-inline" >
                                    <input type="radio" id="invoice_date_type" class=" custom-control-input" v-model="fields.prc_date_type" value="1"/>
                                    <label class="custom-control-label cursor-pointer" for="invoice_date_type"> Invoice Date </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="bl_date_type" class=" custom-control-input" v-model="fields.prc_date_type" value="2" />
                                    <label class="custom-control-label cursor-pointer" for="bl_date_type"> BL Date </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="rdt_type" class=" custom-control-input" v-model="fields.prc_date_type" value="3" />
                                    <label class="custom-control-label cursor-pointer" for="rdt_type"> RDT </label>
                                </div>
                            </div>
                            <div class="row" v-if="fields.report_type === 'import_export_performance'">
                                <div class="col-md-6" >
                                    <div class="form-group has-float-label" >
                                        <input type="date" class="form-control" v-model="fields.ie_from_date"/>
                                        <label for="ie_from_date"> From Date </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" v-model="fields.ie_to_date" />
                                        <label for="ie_to_date">To Date </label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group has-float-label">
                                        <input type="text" class="form-control" v-model="fields.licence_no" />
                                        <label for="licence_no">Licence No </label>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="row"
                                id="range-form"
                                v-if="
                                    fields.report_type !==
                                        'certificate_of_origin' &&
                                    fields.report_type !==
                                        'chiles_certificate_of_origin' &&
                                    fields.report_type !== 'lc' &&
                                    fields.report_type !== 'lcaf' &&
                                    fields.report_type !== 'payment_statement_gsl' &&
                                    fields.report_type !== 'GSP' &&
                                    fields.report_type !== 'B255E' &&
                                    fields.report_type !== 'canada_customs_invoice' &&
                                    fields.report_type !==
                                        'manufacturers_decleration' &&
                                    fields.report_type !== 'ldc' &&
                                    fields.report_type !== 'btb_certificate' &&
                                    fields.report_type !== 'main_ud_forwarding' &&
                                    fields.report_type !== 'ud_amendment_certificate' &&
                                fields.report_type !== 'Shipping_Guarantee_Submission' &&  fields.report_type !== 'budgeting_and_forcasting' && fields.report_type != 'fund_position_summary' &&
                                fields.report_type !== 'consignment_import_monitoring' && fields.report_type !== 'import_monitoring' && fields.report_type !== 'proceeds_realization_certificate'
                                && fields.report_type !== 'export_monitoring' && fields.report_type !== 'file_wise_export_monitoring'
                                 && fields.report_type !== 'export_commercial_history'
                                 && fields.report_type !== 'export_history'
                                 && fields.report_type !== 'export_hub_monitoring'
                                 && fields.report_type !== 'export_epp_charge'
                                 && fields.report_type !== 'export_outstanding'
                                 && fields.report_type !== 'erp_oracle_export_monitoring'
                                 && fields.report_type !== 'export_sms_and_photo_sample_history'
                                 && fields.report_type !== 'file_wise_sales_contract_monitoring'
                                 && fields.report_type !== 'file_wise_import_monitoring'
                                 && fields.report_type !== 'cash_incentive_monitoring'
                                 && fields.report_type !== 'sales_contract_monitoring'
                                 && fields.report_type !== 'export_elc_monitoring'
                                 && fields.report_type !== 'import_payment_monitoring'
                                 && fields.report_type !== 'import_export_performance'
                                 && fields.report_type !== 'ud_accessories_import_summary'
                                 && fields.report_type !== 'export_apparel_history'
                                 && fields.report_type !== 'import_acceptance_monitoring'
                                 && fields.report_type !== 'import_outstanding'
                                "
                            >
                                <div class="col">
                                    <div class="form-group has-float-label" :class="fields.report_type === 'export_prc' ? 'has-required' : ''">
                                        <input
                                            type="date"
                                            v-model="fields.from_date"
                                            @change="setFromDate"
                                            class="report_date datepicker form-control"
                                            id="from_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <template
                                            v-if="
                                                fields.report_type ===
                                                    'import_bill_due_monitoring' ||
                                                fields.report_type ===
                                                    'import_bill_due_summary'
                                            "
                                        >
                                            <label for="from_date"
                                                >From Accept Date</label
                                            >
                                        </template>
                                        <template
                                            v-else-if="
                                                fields.report_type ===
                                                    'export_bill_receive' ||
                                                fields.report_type ===
                                                    'export_bill_receive_summary'
                                            "
                                        >
                                            <label for="from_date"
                                                >From Expected Date</label
                                            >
                                        </template>
                                        <template
                                            v-else-if="
                                                fields.report_type ===
                                                    'export_xbd_not_done'"
                                        >
                                            <label for="from_date"
                                                >Date</label
                                            >
                                        </template>
                                        <template
                                            v-else-if="
                                                fields.report_type ===
                                                    'import_delivery_not_done'"
                                        >
                                            <label for="from_date"
                                                >Date</label
                                            >
                                        </template>
                                        <template v-else>
                                            <label for="from_date"
                                                >From Date</label
                                            >
                                        </template>
                                    </div>
                                </div>
                                <div class="col" v-if="!['export_xbd_not_done','import_delivery_not_done'].includes(fields.report_type)">
                                    <div class="form-group has-float-label" :class="fields.report_type === 'export_prc' ? 'has-required' : ''">
                                        <input
                                            type="date"
                                            v-model="fields.to_date"
                                            @change="setToDate"
                                            class="report_date datepicker form-control"
                                            id="to_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <template
                                            v-if="
                                                fields.report_type ===
                                                    'import_bill_due_monitoring' ||
                                                fields.report_type ===
                                                    'import_bill_due_summary'
                                            "
                                        >
                                            <label for="to_date"
                                                >To Accept Date</label
                                            >
                                        </template>
                                        <template
                                            v-else-if="
                                                fields.report_type ===
                                                    'export_bill_receive' ||
                                                fields.report_type ===
                                                    'export_bill_receive_summary'
                                            "
                                        >
                                            <label for="to_date"
                                                >To Expected Date</label
                                            >
                                        </template>


                                        <template v-else>
                                            <label for="to_date">To Date</label>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2" id="range-form" v-if="fields.report_type === 'import_bill_due_summary'">
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.from_due_date"
                                            @change="setFromDueDate"
                                            class="report_date datepicker form-control"
                                            id="from_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="from_due_date"
                                            >From Due Date</label
                                        >
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input
                                            type="date"
                                            v-model="fields.to_due_date"
                                            @change="setToDueDate"
                                            class="report_date datepicker form-control"
                                            id="to_due_date"
                                            placeholder="Y-m-d"
                                            autocomplete="off"
                                        />
                                        <label for="to_due_date"
                                            >To Due Date</label
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2" id="range-form" v-if="fields.report_type === 'budgeting_and_forcasting' || fields.report_type === 'consignment_import_monitoring'">
                                    <div class="col">
                                        <div class="form-group has-float-label " :class="fields.report_type == 'consignment_import_monitoring' ? '' : 'has-required'">
                                            <input
                                                type="date"
                                                v-model="fields.from_month_year" @change="setFromMonthDate"
                                                class="report_date datepicker form-control"
                                                id="from_month_year"
                                                autocomplete="off"
                                            />
                                            <label for="from_month_year"
                                                >{{ fields.report_type === 'consignment_import_monitoring' ? 'BL From Date' : 'From Date' }}</label
                                            >
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label" :class="fields.report_type == 'consignment_import_monitoring' ? '' : 'has-required'">
                                            <input
                                                type="date"
                                                v-model="fields.to_month_year" @change="setToMonthDate"
                                                class="report_date datepicker form-control"
                                                id="to_month_year"
                                                autocomplete="off"
                                            />
                                            <label for="to_month_year"
                                                >{{ fields.report_type === 'consignment_import_monitoring' ? 'BL To Date' : 'To Date' }}</label
                                            >
                                        </div>
                                    </div>
                                </div>
                            <div class="row mt-2" id="range-form" v-if="fields.report_type === 'proceeds_realization_certificate'">
                                <div class="col">
                                    <div class="form-group has-float-label has-required">
                                        <input
                                            type="date"
                                            v-model="fields.to_month_year" @change="setToMonthDate"
                                            class="report_date datepicker form-control"
                                            id="to_month_year"
                                            autocomplete="off"
                                        />
                                        <label for="to_month_year"
                                            >To Date</label
                                        >
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="row mt-2" id="range-form" v-if="fields.report_type === 'proceeds_realization_certificate'">
                                <div class="col">

                                </div>
                                <div class="col">

                                </div>
                            </div> -->
                            <div class="form-group has-float-label select-search-group" v-if="fields.report_type === 'file_wise_export_monitoring' ||
                            fields.report_type === 'export_commercial_history' ||
                            fields.report_type === 'export_history' ||
                            fields.report_type === 'export_epp_charge' ||
                            fields.report_type === 'export_outstanding' ||
                            fields.report_type === 'export_apparel_history' ||
                            fields.report_type === 'cash_incentive_monitoring' ||
                            fields.report_type === 'erp_oracle_export_monitoring' || fields.report_type === 'export_sms_and_photo_sample_history'">
                                <v-select v-model="export_dates_checked" multiple @input="setExportSearchDates"
                                    :options="fields.report_type === 'export_apparel_history' ? export_search_dates.filter(dt =>
                                        ['ex_factory_date','vessel_sail','apparel_dad_date','paid_date','rdt'].includes(dt.value)) : (
                                            fields.report_type === 'cash_incentive_monitoring' ? export_search_dates.filter(dt =>
                                        ['vessel_sail','rdt'].includes(dt.value)) :
                                            export_search_dates)" label="key"
                                    :reduce="
                                        (dates) => dates.value
                                    " id="dates"
                                    placeholder="Choose Dates..."
                                ></v-select>
                                <label for="dates">Dates</label>
                            </div>
                            <div class="row mt-2" id="range-form" v-if="fields.report_type === 'file_wise_export_monitoring' ||
                            fields.report_type === 'export_commercial_history' ||
                            fields.report_type === 'export_history' ||
                            fields.report_type === 'export_epp_charge' ||
                            fields.report_type === 'export_outstanding' ||
                            fields.report_type === 'export_apparel_history' ||
                            fields.report_type === 'erp_oracle_export_monitoring' ||
                            fields.report_type === 'cash_incentive_monitoring' ||
                            fields.report_type === 'export_sms_and_photo_sample_history'">
                                <template v-for="(dates,i) in fields.export_search_dates">
                                    <div class="col-md-12" :key="i">
                                        <template v-if="fields.report_type === 'export_outstanding'">
                                            <div class="form-group has-float-label">
                                                        <input
                                                            type="date"
                                                            v-model="dates.from_value"
                                                            @change="setExportFromDate(i)"
                                                            class="report_date datepicker form-control"
                                                            :id="dates.from_value"
                                                            placeholder="Y-m-d"
                                                            autocomplete="off"
                                                        />
                                                        <label :for="dates.from_value">{{ dates.from_key.replace('From','') }}</label>
                                                    </div>
                                        </template>
                                        <template v-else>
                                            <div class="row">
                                                <div class="col py-0">
                                                    <div class="form-group has-float-label">
                                                        <input
                                                            type="date"
                                                            v-model="dates.from_value"
                                                            @change="setExportFromDate(i)"
                                                            class="report_date datepicker form-control"
                                                            :id="dates.from_value"
                                                            placeholder="Y-m-d"
                                                            autocomplete="off"
                                                        />
                                                        <label :for="dates.from_value">{{ dates.from_key }}</label>
                                                    </div>
                                                </div>
                                                <div class="col py-0">
                                                    <div class="form-group has-float-label">
                                                        <input
                                                            type="date"
                                                            v-model="dates.to_value"
                                                            @change="setExportToDate(i)"
                                                            class="report_date datepicker form-control"
                                                            :id="dates.to_value"
                                                            placeholder="Y-m-d"
                                                            autocomplete="off"
                                                        />
                                                        <label :for="dates.to_value">{{ dates.to_key }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                            <div class="form-group has-float-label select-search-group" v-if="['import_outstanding'].includes(fields.report_type)">
                                <input type="date" v-model="fields.acceptance_date" class="form-control text-right">
                                <label for="dates">Acceptance Date</label>
                            </div>
                            <div class="form-group has-float-label select-search-group" v-if="['import_payment_monitoring','import_acceptance_monitoring'].includes(fields.report_type)">
                                <v-select v-model="import_dates_checked" multiple @input="setImportSearchDates"
                                    :options="import_search_dates" label="key"
                                    :reduce="
                                        (dates) => dates.value
                                    " id="dates"
                                    placeholder="Choose Dates..."
                                ></v-select>
                                <label for="dates">Dates</label>
                            </div>
                            <div class="row mt-2" id="range-form" v-if="['import_payment_monitoring','import_acceptance_monitoring'].includes(fields.report_type)">
                                <template v-for="(dates,i) in fields.import_search_dates">
                                    <div class="col-md-12" :key="i">
                                        <div class="row">
                                            <div class="col py-0">
                                                <div class="form-group has-float-label">
                                                    <input
                                                        type="date"
                                                        v-model="dates.from_value"
                                                        @change="setImportFromDate(i)"
                                                        class="report_date datepicker form-control"
                                                        :id="dates.from_value"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <label :for="dates.from_value">{{ dates.from_key }}</label>
                                                </div>
                                            </div>
                                            <div class="col py-0">
                                                <div class="form-group has-float-label">
                                                    <input
                                                        type="date"
                                                        v-model="dates.to_value"
                                                        @change="setImportToDate(i)"
                                                        class="report_date datepicker form-control"
                                                        :id="dates.to_value"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <label :for="dates.to_value">{{ dates.to_key }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <div class="column_section" v-if="columnSection && (fields.report_type != 'import_vat_report' || fields.report_type != 'export_vat_report')">
                                <div class="form-group has-float-label has-required" v-if="['po_wise_ex_fty','po_wise_ex_bd'].includes(fields.report_type)">
                                    <input type="radio" id="commercial" v-model="fields.factory_commercial" value="1" class="" /> Commercial
                                    <input type="radio" id="factory" v-model="fields.factory_commercial" value="2" class="ml-3" /> Factory
                                    
                                </div>
                                <div class="column_section" v-if="columnSection">
                                    <hr class="mt-2" />
                                    <v-expansion-panels>
                                        <v-expansion-panel>
                                            <v-expansion-panel-header>AvailableColumn</v-expansion-panel-header
                                            >
                                            <v-expansion-panel-content>
                                                <div
                                                    class="custom-control custom-checkbox custom-checkbox-color-check pl-2"
                                                    v-for="column in availableColumn"
                                                    :key="column.sl"
                                                >
                                                    <input
                                                        type="checkbox"
                                                        v-model="fields.columns"
                                                        :value="column"
                                                        :id="'top-' + column.sl"
                                                        checked="checked"
                                                        class="custom-control-input bg-primary sta"
                                                    />
                                                    <label
                                                        :for="'top-' + column.sl"
                                                        class="custom-control-label capitalize"
                                                        v-html="columnName(column)"
                                                    ></label>
                                                </div>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                    </v-expansion-panels>
                                </div>
                            </div>
                        <!-- End :: Available Columns Checkbox -->

                        <div class="form-group text-center pull-right mt-5">
                            <button
                                type="button"
                                class="btn btn-primary"
                                @click="filter()"
                            >
                                <i class="fa fa-search"></i> Generate
                            </button>
                        </div>
                    </div>
                    <!-- Right Side Start:: Report Type & Table Column Selection -->
                </div>
            </div>
        </div>
        <v-app>
            <!-- start BTB modal -->
            <v-dialog v-model="dialog" persistent max-width="800px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <div
                            class="d-flex justify-content-between"
                            style="
                                align-items: center;
                                padding-bottom: 5px;
                                width: 100%;
                            "
                        >
                            <div>
                                <h6>BTB List</h6>
                            </div>
                            <div>
                                <input
                                    v-model="filter_lc_no"
                                    type="text"
                                    name="filter"
                                    id="filter_lc_no"
                                    class="form-control"
                                    autocomplete="off"
                                    placeholder="Filter L/C No"
                                />
                            </div>
                        </div>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container class="px-0"
                            ><div
                                class="w-100 table-responsive"
                                style="height: 385px"
                            >
                                <table
                                    class="table table-sm table-bordered table-hover"
                                    style="display: table"
                                >
                                    <thead>
                                        <tr
                                            class="sticky-top"
                                            style="background: aliceblue"
                                        >
                                            <th
                                                scope="col"
                                                style="width: 12px"
                                            ></th>
                                            <th scope="col">L/C Number</th>
                                            <th scope="col">Status</th>
                                            <th scope="col" style="width: 95px">
                                                Date
                                            </th>
                                            <th scope="col">Currency</th>
                                            <th scope="col">Previous Value</th>
                                            <th scope="col">Present Value</th>
                                            <th scope="col">Bank</th>
                                            <th scope="col">Beneficiary</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td
                                                colspan="9"
                                                style="text-align: center"
                                                v-if="btb.length == 0"
                                            >
                                                No L/C Found
                                            </td>
                                        </tr>
                                        <tr
                                            v-for="(
                                                btb_item, index
                                            ) in filteredLcData"
                                            :key="index"
                                        >
                                            <td style="width: 12px">
                                                <input
                                                    style="width: 12px"
                                                    type="checkbox"
                                                    v-model="btb_item.check"
                                                />
                                            </td>
                                            <td>{{ btb_item.lc_number }}</td>
                                            <td>{{ btb_item.lc_status }}</td>
                                            <td>{{ btb_item.lc_date }}</td>
                                            <td>
                                                {{ btb_item.lc_currency }}
                                            </td>
                                            <td>{{ btb_item.previous_value }}</td>
                                            <td>{{ btb_item.total_amend_amount }}</td>
                                            <td>{{ btb_item.bank_short_code }}</td>
                                            <td>{{ btb_item.sup_name }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialog = false"
                        >
                            Close
                        </v-btn>
                        <v-btn
                            color="blue darken-1"
                            style="color: white"
                            @click="selected_lc"
                        >
                            Done
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
            <!-- end BTB modal -->
        </v-app>
        </div>
        <div class="report-section" id="report-section-container">
            <router-view
                :key="$route.path"
                :attributes="attributes"
                :fields="fields"
                :availcolumn="availableColumn"
                :focColumn="focColumn"
                v-if="reportShow">
            </router-view>
        </div>
    </div>
    <!-- </div> -->
</template>
<script>
import VueRouter from "vue-router";
import Report from "./Report";
const router = new VueRouter({
    mode: "history",
    routes: [
        {
            path: "?:report_type",
            name: "filterCommercialReport",
            component: Report,
            props: true,
        },
    ],
    linkActiveClass: "active",
});
const originalPush = VueRouter.prototype.push;
VueRouter.prototype.push = function push(location) {
    return originalPush.call(this, location).catch((err) => err);
};
export default {
    name: "CommercialReport",
    data() {
        return {
            btb_certificate_btb: [],
            base_url: window.location.origin,
            errors: [],
            reportShow: true,
            monthSection: false,
            yearSection: true,
            supplierSection: false,
            columnSection: true,
            showAttributes: {
                file_no: { show: false },
                supplier: { show: false },
                bank: { show: false },
                export_invoice: { show: false },
                reference_code: { show: false },
            },
            files: [],
            suppliers: [],
            btb: [],
            dialog:false,
            filter_lc_no: "",
            items:[{key:'Fabric',value:'FAB'},{key:'Accessories',value:'ACC'},{key:'Fabric & Accessories',value:'FAB & ACC'},{key:'Chemical',value:'Chemical'},{key:'Machinaries',value:'Machinaries'}],
            export_invoice_types:[{key:'Bulk',value:1},{key:'SMS',value:2},{key:'Photo Sample',value:3},{key:'SMS & Photo Sample',value:4}],
            uds: [],
            udAmendments: [],
            export_invoices:[],
            elc_list:[],
            order_list:[],
            po_list:[],
            delayTimeout:null,
            fields: {
                preference_criterion: null,
                report_type: "import_bill_due_monitoring",
                file_no: [],
                file_id:'',
                erp_suppliers:[],
                erp_buyers:[],
                supplier: [],
                bank: [],
                unit: [],
                btb:[],
                elc_id:'',
                sc_id:'',
                order_id:'',
                po_id:'',
                export_master_id: "",
                export_invoice_type: 1,
                shipping_company_id:[],
                amount_type: 2,
                prc_date_type: 3,
                from_date: "",
                to_date: "",
                from_due_date: "",
                to_due_date: "",
                from_bill_date: "",
                to_bill_date: "",
                from_month_year: "",
                to_month_year: "",
                date_type: "year",
                item:"",
                lc_app_type: 0,
                lc_app_bank: 0,
                consignment_type:1,
                import_date_type:2,
                export_invoices:"",
                ie_from_date:"",
                ie_to_date:"",
                licence_no:"",
                reference_code:"",
                acceptance_date:"",
                columns: [
                    { sl: 1, name: "file_no" },
                    { sl: 2, name: "import_l_c_number" },
                    { sl: 3, name: "supplier" },
                    { sl: 4, name: "value" },
                    { sl: 5, name: "item" },
                    { sl: 6, name: "fab_qty" },
                    { sl: 7, name: "inv_no" },
                    { sl: 8, name: "pkg" },
                    { sl: 9, name: "ship_date" },
                    { sl: 10, name: "f_acv_dt" },
                    { sl: 11, name: "mod" },
                    { sl: 12, name: "acpt_date" },
                    { sl: 13, name: "up" },
                    { sl: 14, name: "due_date" },
                ],
                focColumns: [
                    { sl: 1, name: "file_no" },
                    { sl: 2, name: "buyer_name" },
                    { sl: 3, name: "age" },
                    { sl: 4, name: "sup_name" },
                    { sl: 5, name: "country" },
                    { sl: 6, name: "item" },
                    { sl: 7, name: "package" },
                    { sl: 8, name: "value" },
                    { sl: 9, name: "weight" },
                    { sl: 10, name: "quantity" },
                    { sl: 11, name: "bl_no" },
                    { sl: 12, name: "hbl_no" },
                    { sl: 13, name: "bl_date" },
                    { sl: 14, name: "doc_type" },
                    // { sl: 15, name: "doc_recv_date" },
                    { sl: 16, name: "doc_entry_date" },
                    { sl: 17, name: "doc_dispatch_date" },
                    { sl: 18, name: "bank_sub_date" },
                    { sl: 19, name: "cargo_arrive_date" }, // fac_arrive_date
                    { sl: 20, name: "berth_date" },
                    { sl: 21, name: "noting_date" },
                    { sl: 22, name: "assesment_date" },
                    { sl: 23, name: "examine_date" },
                    { sl: 24, name: "delivery_date" },
                    { sl: 29, name: "doc_date" },
                ],
                export_search_dates:[],
                import_search_dates:[],
                monitoring_type:"",
                delivery_date:"",
                lc_type: "",
                freight: "",
                ud_id: "",
                ud_amendment_id: "",
                ud_report_type: "",
                custom_ud_no: "",
                custom_ud_date: "",
                factory_commercial: 1,
                unit_type:1,
                invoices:[],
            },
            export_dates_checked:[],
            export_search_dates:[
                {key:'Invoice Date',value:'invoice_date'},
                {key:'Exp Date',value:'exp_date'},
                {key:'Ex Factory Date',value:'ex_factory_date'},
                {key:'Vsl Sail',value:'vessel_sail'},
                {key:'BL Date',value:'bl_date'},
                {key:'Shipping Bill Date',value:'shipping_bill_date'},
                {key:'Staffing Date',value:'staffing_date'},
                {key:'Vsl Berth',value:'vessel_berth'},
                {key:'Doc Sub To Buyer',value:'doc_sub_buyer_date'},
                {key:'Bl Surrender Date',value:'bl_surrender_date'},
                {key:'Payment Sub Date',value:'payment_inv_sd_date'},
                {key:'Bank Sub Date',value:'bank_sub_date'},
                {key:'ETA Destination Date',value:'eta_destination_date'},
                {key:'Apparel Received Date',value:'apparel_dad_date'},
                {key:'Apparel Payment Release Date',value:'paid_date'},
                {key:'RDT',value:'rdt'}
            ],
            import_dates_checked:[],
            import_search_dates:[
                {key:'Acceptance Date',value:'acceptance_date'},
                {key:'Due Date',value:'due_date'},
                {key:'Supplier Due Date',value:'supplier_due_date'},
                {key:'Payment Date',value:'dad_date'},
            ],
            availableColumn: [
                { sl: 1, name: "file_no" },
                { sl: 2, name: "import_l_c_number" },
                { sl: 3, name: "supplier" },
                { sl: 4, name: "value" },
                { sl: 5, name: "item" },
                { sl: 6, name: "fab_qty" },
                { sl: 7, name: "inv_no" },
                { sl: 8, name: "pkg" },
                { sl: 9, name: "ship_date" },
                { sl: 10, name: "f_acv_dt" },
                { sl: 11, name: "mod" },
                { sl: 12, name: "acpt_date" },
                { sl: 13, name: "up" },
                { sl: 14, name: "due_date" },
            ],
            focColumn: [
                { sl: 1, name: "file_no" },
                { sl: 2, name: "buyer_name" },
                { sl: 3, name: "age" },
                { sl: 4, name: "sup_name" },
                { sl: 5, name: "country" },
                { sl: 6, name: "item" },
                { sl: 7, name: "package" },
                { sl: 8, name: "value" },
                { sl: 9, name: "weight" },
                { sl: 10, name: "quantity" },
                { sl: 11, name: "bl_no" },
                { sl: 12, name: "hbl_no" },
                { sl: 13, name: "bl_date" },
                { sl: 14, name: "doc_type" },
                { sl: 15, name: "doc_recv_date" },
                { sl: 16, name: "doc_entry_date" },
                { sl: 17, name: "doc_dispatch_date" },
                { sl: 18, name: "bank_sub_date" },
                { sl: 19, name: "cargo_arrive_date" }, // fac_arrive_date
                { sl: 20, name: "berth_date" },
                { sl: 21, name: "noting_date" },
                { sl: 22, name: "assesment_date" },
                { sl: 23, name: "examine_date" },
                { sl: 24, name: "delivery_date" },
                { sl: 25, name: "eta_ctg" },
                { sl: 26, name: "outer_vsl" },
                { sl: 27, name: "container_unstuff_date" },
                { sl: 28, name: "goods_unstuff_date" },
                { sl: 29, name: "doc_date" },
                { sl: 30, name: "freight" },
                { sl: 31, name: "invoice_date" },
                { sl: 32, name: "invoice_no" },
                { sl: 33, name: "feede_vessel_name" },
                { sl: 34, name: "feeder_voyage_no" },
                { sl: 35, name: "mother_vessel_name" },
                { sl: 36, name: "mother_voyage_no" },
                { sl: 37, name: "vsl_berth" },
                { sl: 38, name: "loading_port" },
                { sl: 39, name: "currency" }
            ],
            reportWiseColumn: [],
            getType: [
                { key: "Budgeting And Forecasting", value: "budgeting_and_forcasting" },
                { key: "Sales Contract Monitoring", value: "sales_contract_monitoring" },
                { key: "File Wise Sales Contract Monitoring", value: "file_wise_sales_contract_monitoring" },
               
                { key: "Import History", value: "import_history" },
                { key: "Import Monitoring", value: "import_monitoring" },
                { key: "Import Delivery Not Done", value: "import_delivery_not_done" },
                { key: "File Wise Import Monitoring", value: "file_wise_import_monitoring" },
                { key: "Import Payment Monitoring", value: "import_payment_monitoring" },
                { key: "Import Bank Charge Monitoring", value: "import_bank_charge_monitoring" },
                { key: "Import VAT Report", value: "import_vat_report" },
                 { key: "Import Acceptance Monitoring", value: "import_acceptance_monitoring" },
                 { key: "Import Outstanding", value: "import_outstanding" },
                { key: "Export VAT Report", value: "export_vat_report" },
                // { key: "Import Bill Due Monitoring", value: "import_bill_due_monitoring" },
                // { key: "Import Bill Due Summary", value: "import_bill_due_summary" },
                // { key: "Export Bill Receive", value: "export_bill_receive" },
                { key: "Export PRC", value: "export_prc" },
                { key: "Export Monitoring", value: "export_monitoring" },
                { key: "Export HUB Monitoring", value: "export_hub_monitoring" },
                { key: "Export ELC Monitoring", value: "export_elc_monitoring" },
                { key: "ERP & Oracle Export Monitoring", value: "erp_oracle_export_monitoring" },
                { key: "Export History", value: "export_history" },
                { key: "Export History (Commercial)", value: "export_commercial_history" },
                { key: "Export History (Apparel)", value: "export_apparel_history" },
                { key: "Export Outstanding", value: "export_outstanding" },
                { key: "Export XBD Not Done", value: "export_xbd_not_done" },
                { key: "Export SMS And Photo Sample History", value: "export_sms_and_photo_sample_history" },
                { key: "File Wise Export Monitoring", value: "file_wise_export_monitoring" },
                { key: "Export EPP Charge", value: "export_epp_charge" },
                { key: "PO Wise Ex-Fty", value: "po_wise_ex_fty" },
                { key: "PO Wise Vessel Sail (Ex-BD)", value: "po_wise_ex_bd" },
                { key: "Cash Incentive Monitoring", value: "cash_incentive_monitoring" },
                { key: "Import & Export Performance", value: "import_export_performance" },
                { key: "UD Accessories Import Summary", value: "ud_accessories_import_summary" },
                { key: "Export Apparel Payment Monitoring ", value: "export_apparel_payment_monitoring" },
                // { key: "Export Bill Receive Summary", value: "export_bill_receive_summary" },
                { key: "Bank Advise Monitoring", value: "bank_advise_monitoring" },
                { key: "Fund Position Summary", value: "fund_position_summary" },
                { key: "DAD Transaction", value: "dad_transaction" },
                { key: "FCY Transaction", value: "fcy_transaction" },
                { key: "Import VAT Return", value: "import_vat_return" },
                { key: "LCAF", value: "lcaf" },
                { key: "Application for L/C", value: "lc"},
                { key: "Certificate Of Origin", value: "certificate_of_origin" },
                { key: "Chile's Certificate Of Origin", value: "chiles_certificate_of_origin" },
                { key: "GSP", value: "GSP" },
                { key: "B255E", value: "B255E" },
                { key: "Canada Customs Invoice", value: "canada_customs_invoice" },
                { key: "Manufacturer's Decleration", value: "manufacturers_decleration" },
                { key: "LDC", value: "ldc"},
                { key: "BTB Certificate", value: "btb_certificate" },
                { key: "Main UD Forwarding", value: "main_ud_forwarding" },
                { key: "UD Amendment Certificate", value: "ud_amendment_certificate" },
                { key: "Shipping Guarantee Submission", value: "Shipping_Guarantee_Submission" },
                { key: "Consignment monitoring Report", value: "consignment_import_monitoring" },
                { key: "Proceeds Realization Certificate", value: "proceeds_realization_certificate" },
                { key: "Payment Statement of Great Synergy Ltd", value: "payment_statement_gsl" },
                // { key: "Fund Position Details", value: "fund_position_details" },
            ],
            monitor_type:[
                /*{
                    key: "Ship Mode wise report",
                    value: "ship_mode_wise_report"
                },*/
                {
                    key: "Sea/Ship wise report",
                    value: "sea_ship_wise_report"
                },
                {
                    key: "Air wise report",
                    value: "air_wise_report"
                },
                {
                    key: "Land/Road wise report",
                    value: "land_road_wise_report"
                },
                {
                    key: "EPZ wise report",
                    value: "epz_wise_report"
                },
                {
                    key: "Buyer wise report",
                    value: "buyer_wise_report"
                }
            ],
            delivery_dates:[
                {
                    key: "Already Delivered",
                    value: "already_delivered"
                },
                {
                    key: "Not Delivered",
                    value: "not_delivered"
                },
                {
                    key: "All",
                    value: "all"
                }
            ],
            invoice_list: [],
            
        };
    },
    props: ["attributes"],
    router,
    created() {
        this.uds = this.attributes.uds;
    },
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        filteredLcData: function () {
            let filteredLc = this.btb;
            if (this.filter_lc_no && this.filter_lc_no.lenght != 0) {
                filteredLc = filteredLc.filter((value) => {
                    return value.lc_number.search(this.filter_lc_no.trim()) != -1;
                });
            }

            return filteredLc;
        },
    },
    methods: {
        onInvoiceSearch(search, loading) {
            // if(this.fields.unit_id == null){
            //     $.notify('Unit can not be null', 'error');
            //     return ;
            // }
            if (search.length && search.length > 3) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.invoice_list = [];
                    axios.get(`/commercial/export-invoice-search?search_text=${search}&buyer=44`)
                        .then((response) => {
                            this.invoice_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        setData()
        {
            // this.fields.gate_in_ids = this.challan.gi_id;
            // this.fields.challan_no = this.challan.challan_no;
        },
        udChange() {
            axios.get(`/commercial/import/ud/get-amendment-list/${this.fields.ud_id}`)
                .then(response => {
                    this.udAmendments = response.data
                })
                .error(err => {
                    console.log(err)
                })
        },
        //On Click, Mouse Over and Mouse Leave Show Hide Search Input Fields
        openNav(type, category) {
            let flag = 0;
            let set = 0;
            if (category === "click") {
                flag = 1;
            }
            if (this.showAttributes[type].flag === 1) {
                set = 1;
            }
            if (flag === 1 || set === 0) {
                if (flag === 1 && set === 0) {
                    this.showAttributes[type].show = true;
                } else {
                    if (category === "mouseover") {
                        this.showAttributes[type].show = true;
                    } else if (category === "mouseleave") {
                        this.showAttributes[type].show = false;
                    } else {
                        this.showAttributes[type].show = this.showAttributes[
                            type
                        ].show
                            ? false
                            : true;
                    }
                }

                if (category === "click") {
                    this.showAttributes[type].flag = this.showAttributes[type]
                        .show
                        ? 1
                        : 0;
                }
            }
        },
        //Available Columns Name Replace Special Characters with Space
        //Available Columns Name Replace Special Characters with Space
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },
        setExportSearchDates(){
            this.fields.export_search_dates = [];
            Object.values(this.export_dates_checked).forEach((item) => {
                let date = this.export_search_dates.filter((date) => {
                        return (date.value === item);
                    })[0];
                let from_date_key = 'From '+date.key;
                let to_date_key = 'To '+date.key;
                this.fields.export_search_dates.push({search_key:date.value,from_key:from_date_key,to_key:to_date_key,from_value:'',to_value:''});
            });
        },
        setImportSearchDates(){
            this.fields.import_search_dates = [];
            Object.values(this.import_dates_checked).forEach((item) => {
                let date = this.import_search_dates.filter((date) => {
                        return (date.value === item);
                    })[0];
                let from_date_key = 'From '+date.key;
                let to_date_key = 'To '+date.key;
                this.fields.import_search_dates.push({search_key:date.value,from_key:from_date_key,to_key:to_date_key,from_value:'',to_value:''});
            });
        },
        filter() {
            let data = $.param(this.fields);
            // console.log(data);
            let flag = true;

            if (this.fields.report_type === "dad_transaction" || this.fields.report_type === 'fcy_transaction') {
                if (!this.fields.unit) {
                    flag = false;
                    $.notify("Unit Field Is Required!", "error");
                } else if (!this.fields.bank) {
                    flag = false;
                    $.notify("Bank Field Is Required!", "error");
                } else {
                    flag = true;
                }
            }
            if (this.fields.report_type === "proceeds_realization_certificate" || this.fields.report_type === 'file_wise_export_monitoring'  || this.fields.report_type === 'file_wise_import_monitoring' || this.fields.report_type === 'file_wise_sales_contract_monitoring') {
                if (!this.fields.file_id) {
                    flag = false;
                    $.notify("File Field Is Required!", "error");
                }else {
                    flag = true;
                }
            }
            if (this.fields.report_type === 'export_monitoring') {
                if (!this.fields.export_invoice_type) {
                    flag = false;
                    $.notify("Invoice type is required!", "error");
                }else {
                    flag = true;
                }
            }

            if (this.fields.report_type === "export_prc") {
                if (!this.fields.from_date) {
                    flag = false;
                    $.notify("From Date Field Is Required!", "error");
                } else if (!this.fields.to_date) {
                    flag = false;
                    $.notify("To Date Field Is Required!", "error");
                } else {
                    flag = true;
                }
            }
            if (
                this.fields.report_type === "certificate_of_origin" ||
                this.fields.report_type === "chiles_certificate_of_origin" ||
                this.fields.report_type === "GSP" ||
                this.fields.report_type === "manufacturers_decleration" ||
                this.fields.report_type === "B255E" ||
                this.fields.report_type === "canada_customs_invoice" ||
                this.fields.report_type === "ldc"
            ) {
                if (!this.fields.export_master_id) {
                    flag = false;
                    $.notify("Invoice No. Is Required!", "error");
                } else {
                    flag = true;
                }
            }
            if (this.fields.report_type === "lcaf") {
                if (!this.fields.lc_no) {
                    flag = false;
                    $.notify("L/C No. Is Required!", "error");
                } else {
                    flag = true;
                }
            }
            if (this.fields.report_type === 'lc') {
                if (!this.fields.lc_no) {
                    flag = false;
                    $.notify("L/C No. Is Required!", "error");
                } else if (this.fields.lc_app_type == null) {
                    flag = false;
                    $.notify("L/C Type Is Required!", "error");
                } else if (this.fields.lc_app_bank == null) {
                    flag = false;
                    $.notify("Bank Is Required!", "error");
                } else {
                    flag = true;
                }
            }
            if (
                this.fields.report_type === "btb_certificate" ||
                this.fields.report_type === "Shipping_Guarantee_Submission" ||
                this.fields.report_type === "main_ud_forwarding" ||
                (this.fields.report_type === "ud_amendment_certificate" && this.fields.ud_report_type === 'custom_amend')
            ) {
                this.fields.btb = this.btb_certificate_btb;
                if (this.fields.btb.length == 0) {
                    flag = false;
                    $.notify("L/C Is Required!", "error");
                } else {
                    this.fields.btb_id = this.fields.btb.map(o => o['id']);
                    this.fields.btb = [];
                    flag = true;
                }
            }
            if (this.fields.report_type === 'consignment_import_monitoring'){
                flag = true
                if (!this.fields.monitoring_type){
                    $.notify("Monitoring Type is Required!", "error");
                }
            }
            // if (this.fields.report_type === "export_bill_receive")
            // {
            //   let fromDate = new Date(this.formatDate(this.fields.from_date));
            //   let toDate = new Date(this.formatDate(this.fields.to_date));
            //   let diff = toDate.getTime() - fromDate.getTime();
            //   diff = diff / (1000 * 60 * 60 * 24 * 30);
            //   if(diff > 6)
            //   {
            //     flag = false;
            //     $.notify('Date difference not more than six month!');
            //   }else{
            //     flag = true;
            //   }
            // }
            if (flag) {
                this.reportShow = true;
                this.$router.push({
                    name: "filterCommercialReport",
                    params: { report_type: data },
                });
            }
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange() {
            this.reportShow = false;
            this.monthSection = false;
            this.yearSection = false;
            this.supplierSection = false;
            this.columnSection = true;
            this.files = [];
            this.btb = [];
            this.fields.unit = [];
            this.fields.buyer = [];

            this.fields.file_no = [];
            this.fields.btb = [];
            this.fields.supplier = [];
            this.fields.bank = [];
            this.fields.unit = [];
            this.fields.year = "";
            this.fields.year_month = "";
            this.fields.from_date = "";
            this.fields.to_date = "";
            this.fields.from_month_year = "";
            this.fields.to_month_year = "";
            this.fields.date_type = "year";

            if (this.fields.report_type === "import_bill_due_monitoring") {
                // this.brandSection         = true;
                // this.productTypeSection   = true;
                // this.garmentTypeSection   = true;
                // this.styleSection         = true;
                // this.yearSection          = true;
                // this.styles = styles;
                // this.orders = orders;
                this.supplierSection = true;

                this.fields.columns = [
                    { sl: 1, name: "file_no" },
                    { sl: 2, name: "import_l_c_number" },
                    { sl: 3, name: "supplier" },
                    { sl: 4, name: "bank" },
                    { sl: 5, name: "value" },
                    { sl: 6, name: "item" },
                    { sl: 7, name: "fab_qty" },
                    { sl: 8, name: "inv_no" },
                    { sl: 9, name: "pkg" },
                    { sl: 10, name: "ship_date" },
                    { sl: 11, name: "f_acv_dt" },
                    { sl: 12, name: "mod" },
                    { sl: 13, name: "acpt_date" },
                    { sl: 14, name: "up" },
                    { sl: 15, name: "due_date" },
                ];
            } else if (this.fields.report_type === "export_bill_receive") {
                // this.brandSection = true;
                // this.styleSection = true;
                // this.orderSection = true;
                // this.monthSection = true;
                // this.exFactoryDateSection = true;
                // this.styles = styles;
                // this.orders = orders;
                this.files = this.attributes.export_files;

                // this.fields.from_date = this.attributes.export_report_from_date;
                // this.fields.to_date = this.attributes.export_report_to_date;
                this.fields.columns = [
                    { sl: 1, name: "file_no" },
                    { sl: 2, name: "inv_no" },
                    { sl: 3, name: "elc_no" },
                    { sl: 4, name: "inv_dt" },
                    { sl: 5, name: "exp_no" },
                    { sl: 6, name: "exp_dt" },
                    { sl: 7, name: "buyer" },
                    { sl: 8, name: "bank" },
                    { sl: 9, name: "value" },
                    { sl: 10, name: "item" },
                    { sl: 11, name: "qty" },
                    { sl: 12, name: "pkg" },
                    { sl: 13, name: "mode" },
                    { sl: 14, name: "ship_bill_no" },
                    { sl: 15, name: "ship_bill_dt" },
                    { sl: 50, name: "bl_date" },
                    { sl: 51, name: "expected_estimate_date" },
                ];

                this.availableColumn = [
                    { sl: 1, name: "file_no" },
                    { sl: 2, name: "inv_no" },
                    { sl: 3, name: "elc_no" },
                    { sl: 4, name: "inv_dt" },
                    { sl: 5, name: "exp_no" },
                    { sl: 6, name: "exp_dt" },
                    { sl: 7, name: "buyer" },
                    { sl: 8, name: "bank" },
                    { sl: 9, name: "value" },
                    { sl: 10, name: "item" },
                    { sl: 11, name: "qty" },
                    { sl: 12, name: "pkg" },
                    { sl: 13, name: "mode" },
                    { sl: 14, name: "ship_bill_no" },
                    { sl: 15, name: "ship_bill_dt" },
                    { sl: 16, name: "qy" },
                    { sl: 17, name: "q_cat" },
                    { sl: 18, name: "gdes" },
                    { sl: 19, name: "fb_des" },
                    { sl: 20, name: "weight" },
                    { sl: 21, name: "cbm" },
                    { sl: 22, name: "dest" },
                    { sl: 23, name: "ex_fty" },
                    { sl: 24, name: "stfg" },
                    { sl: 25, name: "vsl1" },
                    { sl: 26, name: "eta_bd" },
                    { sl: 27, name: "etd_bd" },
                    { sl: 28, name: "sco1" },
                    { sl: 29, name: "tdn1" },
                    { sl: 30, name: "td1dt" },
                    { sl: 31, name: "sco2" },
                    { sl: 32, name: "tdn2" },
                    { sl: 33, name: "td2_dt" },
                    { sl: 34, name: "hub" },
                    { sl: 35, name: "vsl2" },
                    { sl: 36, name: "etd_hub" },
                    { sl: 37, name: "eta_dest" },
                    { sl: 38, name: "doc2consol" },
                    { sl: 39, name: "tdrdt" },
                    { sl: 40, name: "icrd" },
                    { sl: 41, name: "ds_la" },
                    { sl: 42, name: "la_rd" },
                    { sl: 43, name: "vrd" },
                    { sl: 44, name: "visa_no" },
                    { sl: 45, name: "bsd" },
                    { sl: 46, name: "input_dt" },
                    { sl: 47, name: "user_id" },
                    { sl: 48, name: "cus_noting" },
                    { sl: 49, name: "vsl_berth" },
                    { sl: 50, name: "bl_date" },
                    { sl: 51, name: "expected_estimate_date" },
                    { sl: 52, name: "shp_dt" },
                    { sl: 53, name: "shpline" },
                    { sl: 54, name: "pb_pg_no" },
                    { sl: 55, name: "pb_vl_no" },
                    { sl: 56, name: "doc_sub_2_byr" },
                    { sl: 57, name: "ex_dt" },
                    { sl: 58, name: "cnf_bill_rcv_dt" },
                    { sl: 59, name: "billno" },
                    { sl: 60, name: "neg_col_dt" },
                    { sl: 61, name: "dhl_no_bnk" },
                    { sl: 62, name: "dhl_dt_bnk" },
                    { sl: 63, name: "discrp_dt" },
                    { sl: 64, name: "rdt" },
                    { sl: 65, name: "ram" },
                    { sl: 66, name: "exrate" },
                    { sl: 67, name: "fc_amt" },
                    { sl: 68, name: "st_dt" },
                    { sl: 69, name: "epz" },
                    { sl: 70, name: "remrks" },
                ];
            } else if (this.fields.report_type === "import_acceptance_monitoring") {
                this.columnSection = false;
                this.supplierSection = false;
            } else if (this.fields.report_type === "import_bill_due_summary") {
                this.columnSection = false;
                this.supplierSection = true;
            } else if (this.fields.report_type === "import_export_performance") {
                this.columnSection = false;
            } else if (this.fields.report_type === "ud_accessories_import_summary") {
                this.columnSection = false;
            } else if (
                this.fields.report_type === "export_bill_receive_summary"
            ) {
                this.files = this.attributes.export_files;
                this.columnSection = false;
            } else if (this.fields.report_type === "bank_advise_monitoring") {
                this.columnSection = false;
                this.supplierSection = true;
            } else if (this.fields.report_type === "fund_position_summary") {
                this.columnSection = false;
            } else if (this.fields.report_type === "export_apparel_history") {
                this.columnSection = false;
            } else if (this.fields.report_type === "budgeting_and_forcasting") {
                this.fields.from_month_year = this.attributes.from_month_year;
                this.fields.to_month_year = this.attributes.to_month_year;
                this.columnSection = false;
            } else if (this.fields.report_type === "certificate_of_origin") {
                this.columnSection = false;
            } else if (
                this.fields.report_type === "chiles_certificate_of_origin"
            ) {
                this.columnSection = false;
            } else if (this.fields.report_type === "lcaf" || this.fields.report_type === 'lc') {
                this.columnSection = false;
            } else if (this.fields.report_type === "GSP") {
                this.columnSection = false;
            } else if (this.fields.report_type === "payment_statement_gsl") {
                this.columnSection = false;
            } else if (this.fields.report_type === "B255E") {
                this.columnSection = false;
            } else if (this.fields.report_type === "canada_customs_invoice") {
                this.columnSection = false;
            } else if (
                this.fields.report_type === "manufacturers_decleration"
            ) {
                this.columnSection = false;
            } else if (this.fields.report_type === "dad_transaction") {
                this.columnSection = false;
                this.supplierSection = false;
            } else if (this.fields.report_type === "fcy_transaction") {
                this.columnSection = false;
                this.supplierSection = false;
            } else if (this.fields.report_type === "ldc") {
                this.columnSection = false;
            } else if (this.fields.report_type === "btb_certificate") {
                this.columnSection = false;
            } else if (this.fields.report_type === "main_ud_forwarding") {
                this.columnSection = false;
            } else if (this.fields.report_type === "ud_amendment_certificate") {
                this.columnSection = false;
            }
            else if (this.fields.report_type === "Shipping_Guarantee_Submission") {
                this.columnSection = false;
            }
            else if (this.fields.report_type === "import_history") {
                this.columnSection = false;
            }
            else if (this.fields.report_type === "import_delivery_not_done") {
                this.columnSection = false;
            }
            else if (this.fields.report_type === "proceeds_realization_certificate") {
                this.columnSection = false;
            }
            if (this.fields.report_type !== "export_bill_receive") {
                this.availableColumn = this.fields.columns;
            }
            if (this.fields.report_type === "consignment_import_monitoring") {
                this.availableColumn = [
                        { sl: 1, name: "file_no" },
                        { sl: 2, name: "buyer" },
                        { sl: 3, name: "package" },
                        { sl: 4, name: "age" },
                        { sl: 5, name: "supplier" },
                        { sl: 6, name: "country" },
                        { sl: 7, name: "l_c_number" },
                        { sl: 8, name: "item" },
                        { sl: 9, name: "value" },
                        { sl: 10, name: "doc_type" },
                        { sl: 11, name: "doc_recv_date" },
                        { sl: 12, name: "doc_entry_date" },
                        { sl: 13, name: "container" },//---
                        { sl: 14, name: "freight" },
                        { sl: 15, name: "master_bl" },//delivery_challan_no
                        { sl: 16, name: "bl_date" },//challan_date
                        { sl: 17, name: "hbl" },
                        { sl: 18, name: "fcl_lcl" },
                        { sl: 19, name: "cbm" },
                        { sl: 20, name: "weight" },
                        { sl: 21, name: "mother_vessel" },
                        { sl: 22, name: "feeder_vessel" },
                        { sl: 23, name: "doc_dispatch_date" },
                        { sl: 24, name: "eta" },
                        { sl: 25, name: "arriving_date" },
                        { sl: 26, name: "outer" },//---
                        { sl: 27, name: "vsl_berth" },
                        { sl: 28, name: "container_unload_date" },
                        { sl: 29, name: "goods_unstuff_date" },
                        { sl: 30, name: "noting_date" },
                        { sl: 31, name: "assesment_date" },
                        { sl: 32, name: "examine_date" },
                        { sl: 33, name: "delivery_date" },

                        { sl: 34, name: "quantity" },
                        { sl: 35, name: "bank_sub_date" },
                        { sl: 36, name: "outer_vsl" },
                        { sl: 37, name: "doc_date" },
                        { sl: 38, name: "invoice_date" },
                        { sl: 39, name: "invoice_no" },
                        { sl: 40, name: "feeder_voyage_no" },
                        { sl: 41, name: "mother_voyage_no" },
                        { sl: 42, name: "epz" },
                        { sl: 43, name: "loading_port" },
                        { sl: 44, name: "currency" },
                        { sl: 45, name: "shipping_company" }
                    ];
                    this.focColumn = [
                        { sl: 1, name: "file_no" },
                        { sl: 2, name: "buyer" },
                        { sl: 3, name: "package" },
                        { sl: 4, name: "age" },
                        { sl: 5, name: "supplier" },
                        { sl: 6, name: "country" },
                        { sl: 7, name: "foc_no" },
                        { sl: 8, name: "item" },
                        { sl: 9, name: "value" },
                        { sl: 10, name: "doc_type" },
                        { sl: 11, name: "doc_recv_date" },
                        { sl: 12, name: "doc_entry_date" },
                        { sl: 13, name: "container" },//---
                        { sl: 14, name: "freight" },
                        { sl: 15, name: "master_bl" },//delivery_challan_no
                        { sl: 16, name: "bl_date" },//challan_date
                        { sl: 17, name: "hbl" },
                        { sl: 18, name: "fcl_lcl" },
                        { sl: 19, name: "cbm" },
                        { sl: 20, name: "weight" },
                        { sl: 21, name: "mother_vessel" },
                        { sl: 22, name: "feeder_vessel" },
                        { sl: 23, name: "doc_dispatch_date" },
                        { sl: 24, name: "eta" },
                        { sl: 25, name: "arriving_date" },
                        { sl: 26, name: "outer" },//---
                        { sl: 27, name: "vsl_berth" },
                        { sl: 28, name: "container_unload_date" },
                        { sl: 29, name: "goods_unstuff_date" },
                        { sl: 30, name: "noting_date" },
                        { sl: 31, name: "assesment_date" },
                        { sl: 32, name: "examine_date" },
                        { sl: 33, name: "delivery_date" },
                        { sl: 34, name: "quantity" },
                        { sl: 35, name: "bank_sub_date" },
                        { sl: 36, name: "doc_date" },
                        { sl: 37, name: "invoice_date" },
                        { sl: 38, name: "invoice_no" },
                        { sl: 39, name: "feeder_voyage_no" },
                        { sl: 40, name: "mother_voyage_no" },
                        { sl: 41, name: "epz" },
                        { sl: 42, name: "loading_port" },
                        { sl: 43, name: "currency" },
                        { sl: 44, name: "delivery_point"},
                        { sl: 45, name: "shipping_company" }
                    ];
                    if(this.fields.monitoring_type === 'air_wise_report')
                    {
                        this.fields.columns = this.availableColumn.filter(column => ![6,13,18,19,21,22,24,26,27,28,29,34,35,36,37,38,39,40,41,42,43,44].includes(column.sl));
                        this.fields.focColumns = this.focColumn.filter(column => ![6,13,18,19,21,22,24,26,27,28,29,34,35,36,37,38,39,40,41,42,43].includes(column.sl));
                    }else if (this.fields.monitoring_type === 'sea_ship_wise_report'){
                        this.fields.columns = this.availableColumn.filter(column => ![6,14,17,25,34,35,36,37,38,39,40,41,42,43,44].includes(column.sl));
                        this.fields.focColumns = this.focColumn.filter(column => ![6,14,17,25,34,35,36,37,38,39,40,41,42,43,44].includes(column.sl));
                    }else if (this.fields.monitoring_type === 'land_road_wise_report'){
                        this.fields.columns = this.availableColumn.filter(column => ![6,13,14,17,18,19,21,22,24,26,34,35,36,37,38,39,40,41,42,43,44].includes(column.sl));
                        this.fields.focColumns = this.focColumn.filter(column => ![6,13,14,17,18,19,21,22,24,26,34,35,36,37,38,39,40,41,42,43,44].includes(column.sl));
                    }else if (this.fields.monitoring_type === 'epz_wise_report'){
                        this.availableColumn[this.availableColumn.findIndex(item => item.name === 'master_bl')].name = "delivery_challan_no";
                        this.availableColumn[this.availableColumn.findIndex(item => item.name === 'bl_date')].name = "challan_date";
                        this.fields.columns = this.availableColumn.filter(column => ![6,13,14,17,18,19,21,22,24,25,26,27,28,29,34,35,36,37,38,39,40,41,43,44].includes(column.sl));
                        this.focColumn[this.focColumn.findIndex(item => item.name === 'master_bl')].name = "delivery_challan_no";
                        this.focColumn[this.focColumn.findIndex(item => item.name === 'bl_date')].name = "challan_date";
                        this.fields.focColumns = this.focColumn.filter(column => ![6,13,14,17,18,19,21,22,24,25,26,27,28,29,34,35,36,37,38,39,40,41,43].includes(column.sl));
                    }else if (this.fields.monitoring_type === "buyer_wise_report") {
                        this.availableColumn = [
                            { sl: 1, name: "file_no" },
                            { sl: 2, name: "bank" },
                            { sl: 3, name: "lc_number" },
                            { sl: 4, name: "supplier" },
                            { sl: 5, name: "consignment_value" },
                            { sl: 6, name: "item" },
                            { sl: 7, name: "pkg" },
                            { sl: 8, name: "mother_vessel" },
                            { sl: 9, name: "container_and_size" },
                            { sl: 10, name: "bl" },
                            { sl: 11, name: "bl_date" },
                            { sl: 12, name: "feeder_vessel" },
                            { sl: 13, name: "eta" },
                            { sl: 14, name: "outer" },
                            { sl: 15, name: "cbm" },
                            { sl: 16, name: "weight" },
                            { sl: 17, name: "document_dispatch"},
                            { sl: 18, name: "delivery_date"}
                        ];
                        this.fields.columns = this.availableColumn;
                        this.focColumn = [
                        { sl: 1, name: "file_no" },
                        { sl: 2, name: "buyer_name" },
                        { sl: 3, name: "age" },
                        { sl: 4, name: "sup_name" },
                        { sl: 5, name: "country" },
                        { sl: 6, name: "item" },
                        { sl: 7, name: "package" },
                        { sl: 8, name: "value" },
                        { sl: 9, name: "weight" },
                        { sl: 10, name: "quantity" },
                        { sl: 11, name: "bl_no" },
                        { sl: 12, name: "hbl_no" },
                        { sl: 13, name: "bl_date" },
                        { sl: 14, name: "doc_type" },
                        { sl: 15, name: "doc_recv_date" },
                        { sl: 16, name: "doc_entry_date" },
                        { sl: 17, name: "doc_dispatch_date" },
                        { sl: 18, name: "bank_sub_date" },
                        { sl: 19, name: "cargo_arrive_date" }, // fac_arrive_date
                        { sl: 20, name: "berth_date" },
                        { sl: 21, name: "noting_date" },
                        { sl: 22, name: "assesment_date" },
                        { sl: 23, name: "examine_date" },
                        { sl: 24, name: "delivery_date" },
                        { sl: 25, name: "eta_ctg" },
                        { sl: 26, name: "outer_vsl" },
                        { sl: 27, name: "container_unstuff_date" },
                        { sl: 28, name: "goods_unstuff_date" },
                        { sl: 29, name: "doc_date" },
                        { sl: 30, name: "freight" },
                        { sl: 31, name: "invoice_date" },
                        { sl: 32, name: "invoice_no" },
                        { sl: 33, name: "feede_vessel_name" },
                        { sl: 34, name: "feeder_voyage_no" },
                        { sl: 35, name: "mother_vessel_name" },
                        { sl: 36, name: "mother_voyage_no" },
                        { sl: 37, name: "vsl_berth" },
                        { sl: 38, name: "loading_port" },
                        { sl: 39, name: "currency" },
                        { sl: 40, name: "delivery_point" },
                        { sl: 41, name: "shipping_company" }
                        ];
                        this.fields.focColumns = [
                        { sl: 1, name: "file_no" },
                        { sl: 2, name: "buyer_name" },
                        { sl: 3, name: "age" },
                        { sl: 4, name: "sup_name" },
                        { sl: 5, name: "country" },
                        { sl: 6, name: "item" },
                        { sl: 7, name: "package" },
                        { sl: 8, name: "value" },
                        { sl: 9, name: "weight" },
                        { sl: 10, name: "quantity" },
                        { sl: 11, name: "bl_no" },
                        { sl: 12, name: "hbl_no" },
                        { sl: 13, name: "bl_date" },
                        { sl: 14, name: "doc_type" },
                        { sl: 16, name: "doc_entry_date" },
                        { sl: 17, name: "doc_dispatch_date" },
                        { sl: 18, name: "bank_sub_date" },
                        { sl: 19, name: "cargo_arrive_date" }, // fac_arrive_date
                        { sl: 20, name: "berth_date" },
                        { sl: 21, name: "noting_date" },
                        { sl: 22, name: "assesment_date" },
                        { sl: 23, name: "examine_date" },
                        { sl: 24, name: "delivery_date" },
                        { sl: 29, name: "doc_date" },
                        { sl: 30, name: "delivery_point" },
                        { sl: 31, name: "shipping_company" },
                        ];
                    }
            }
            if(this.fields.report_type ==='import_vat_return')
            {
                this.availableColumn = [
                        { sl: 1, name: "file_no" },
                        { sl: 2, name: "bl_no" },
                        { sl: 3, name: "bl_date" },
                        { sl: 4, name: "buyer" },
                        { sl: 5, name: "ship_mode" },
                        { sl: 6, name: "ilc_number" },
                        { sl: 7, name: "item" },
                        { sl: 8, name: "fabric_qty" },
                        { sl: 9, name: "invoice_no" },
                        { sl: 10, name: "invoice_date" },
                        { sl: 11, name: "value" },
                        { sl: 12, name: "supplier_name" },
                        { sl: 13, name: "company" },
                        { sl: 14, name: "bank" },
                        { sl: 15, name: "pkg" },
                        { sl: 16, name: "assesment_date" },
                        { sl: 17, name: "ben" },
                        { sl: 18, name: "bed" },
                        { sl: 19, name: "hs_code" },
                    ];
                this.fields.columns = this.availableColumn;
            }
            if(this.fields.report_type ==='import_monitoring')
            {
                this.availableColumn = [
                        { sl: 1, name: "unit" },
                        { sl: 2, name: "buyer" },
                        { sl: 3, name: "bank" },
                        { sl: 4, name: "file_no" },
                        { sl: 5, name: "btb_type" },
                        { sl: 6, name: "lc_number" },
                        { sl: 7, name: "lc_date" },
                        { sl: 8, name: "status" },
                        { sl: 9, name: "type" },
                        { sl: 10, name: "supplier_name" },
                        { sl: 11, name: "country" },
                        { sl: 12, name: "item" },
                        { sl: 13, name: "supplier_payment_term" },
                        { sl: 14, name: "applicant_payment_term_at_bank" },
                        { sl: 15, name: "tenor" },
                        { sl: 16, name: "currency" },
                        { sl: 17, name: "lc_value" },
                        { sl: 18, name: "fabric_qty" },
                        { sl: 19, name: "consignment_value" },
                        { sl: 20, name: "acceptance_value" },
                        { sl: 21, name: "paid_amount" },
                        { sl: 22, name: "payment_date" },

                    ];
                this.fields.columns = this.availableColumn;
            }
            if(this.fields.report_type ==='export_apparel_payment_monitoring')
            {
                this.columnSection = false;
                this.showAttributes.reference_code.show = true;
            }
            if(this.fields.report_type ==='import_bank_charge_monitoring')
            {
                this.columnSection = false;
            }
            if(this.fields.report_type ==='export_apparel_payment_monitoring')
            {
                this.columnSection = false;
                this.showAttributes.reference_code.show = true;
            }
            if(this.fields.report_type ==='export_monitoring')
            {
                this.fields.export_invoice_type = 1;
                this.columnSection = false;
            }
            if(this.fields.report_type ==='export_hub_monitoring')
            {
                this.columnSection = false;
            }
            if(this.fields.report_type ==='import_payment_monitoring')
            {
                this.columnSection = false;
            }
            if(this.fields.report_type ==='file_wise_export_monitoring')
            {
                this.columnSection = false;
            }
            if(this.fields.report_type ==='sales_contract_monitoring')
            {
                this.columnSection = false;
            }
            if(this.fields.report_type ==='file_wise_sales_contract_monitoring')
            {
                this.columnSection = false;
            }
            if(this.fields.report_type ==='file_wise_import_monitoring')
            {
                this.columnSection = false;
            }
            if(this.fields.report_type ==='cash_incentive_monitoring')
            {
                this.columnSection = false;
            }
            if(this.fields.report_type === 'export_prc')
            {
                this.columnSection = false;
                this.fields.from_date = this.attributes.export_prc_from_date;
                this.fields.to_date = this.attributes.export_prc_to_date;
            }
            if(this.fields.report_type === 'export_elc_monitoring' || this.fields.report_type === 'erp_oracle_export_monitoring')
            {
                this.columnSection = false;
            }
            if(['export_commercial_history','export_sms_and_photo_sample_history','export_outstanding','export_xbd_not_done'].includes(this.fields.report_type))
            {
                this.columnSection = true;
                this.availableColumn = [
                        { sl: 1, name: "unit" },
                        { sl: 2, name: "file_no" },
                        { sl: 3, name: "buyer" },
                        { sl: 4, name: "bank" },
                        { sl: 5, name: "invoice_no" },
                        { sl: 6, name: "invoice_date" },
                        { sl: 7, name: "exp_no" },
                        { sl: 8, name: "exp_date" },
                        { sl: 9, name: "elc_no" },
                        { sl: 10, name: "item" },
                        { sl: 11, name: "garment_description" },
                        { sl: 12, name: "fabric_description" },
                        { sl: 13, name: "hs_code" },
                        { sl: 14, name: "pkg" },
                        { sl: 15, name: "cbm" },
                        { sl: 16, name: "gross_weight" },
                        { sl: 17, name: "net_weight" },
                        { sl: 18, name: "qty" },
                        { sl: 19, name: "value" },
                        { sl: 20, name: "actual_value" },
                        { sl: 21, name: "shipping_mode" },
                        { sl: 22, name: "destination" },
                        { sl: 23, name: "ex_factory_date" },
                        { sl: 24, name: "vessel_sail" },
                        { sl: 25, name: "staffing_date" },
                        { sl: 26, name: "eta_bd" },
                        { sl: 27, name: "etd_bd" },
                        { sl: 28, name: "mother_voyage_no" },
                        { sl: 29, name: "mother_vessel" },
                        { sl: 30, name: "feeder_voyage_no" },
                        { sl: 31, name: "feeder_vessel" },
                        { sl: 32, name: "forwarder_name" },
                        { sl: 33, name: "shipping_company" },
                        { sl: 34, name: "examine_date" },
                        { sl: 35, name: "assessment_date" },
                        { sl: 36, name: "bl_no" },
                        { sl: 37, name: "bl_date" },
                        { sl: 38, name: "freight_mode" },
                        { sl: 39, name: "hub" },
                        { sl: 40, name: "etd_hub" },
                        { sl: 41, name: "eta_dest" },
                        { sl: 42, name: "cus_noting" },
                        { sl: 43, name: "vessel_berth" },
                        { sl: 44, name: "ship_bill_no" },
                        { sl: 45, name: "ship_bill_date" },
                        { sl: 46, name: "fcr_no" },
                        { sl: 47, name: "fcr_date" },
                        { sl: 48, name: "courier_no" },
                        { sl: 49, name: "courier_date" },
                        { sl: 50, name: "doc_sub_to_buyer" },
                        { sl: 51, name: "payment_sub_date" },
                        { sl: 52, name: "bl_surrender_date" },
                        { sl: 53, name: "bank_sub_date" },
                        { sl: 54, name: "bank_bill_no" },
                        { sl: 55, name: "payment_due_date" },
                        { sl: 56, name: "statement_date" },
                        { sl: 57, name: "freight_charge_bdt" },
                        { sl: 58, name: "freight_exc_rate" },
                        { sl: 59, name: "freight_charge_usd" },
                        { sl: 60, name: "insurance_no" },
                        { sl: 61, name: "insurance_charge_bdt" },
                        { sl: 62, name: "insurance_exc_rate" },
                        { sl: 63, name: "insurance_charge_usd" },
                        { sl: 64, name: "ram" },
                        { sl: 65, name: "fc_amount" },
                        { sl: 66, name: "cd_amount" },
                        { sl: 67, name: "fcy_amount" },
                        { sl: 68, name: "fcc_charge" },
                        { sl: 69, name: "tax_at_source" },
                        { sl: 70, name: "rmg_fund" },
                        { sl: 71, name: "dad" },
                        { sl: 72, name: "ex_rate" },
                        { sl: 73, name: "rdt" },
                        { sl: 74, name: "certificate_origin_date" },
                    ];
                this.fields.columns = this.availableColumn.filter(column => [1,2,3,4,5,6,14,18,19,20,21,22,23,24,35,36,37,40,49,50,51,52,63,64,65,66,67,68,69,70,71,72,73,74].includes(column.sl));
            }
            if(this.fields.report_type === 'export_history')
            {
                this.columnSection = true;
                this.availableColumn = [
                        { sl: 1, name: "unit" },
                        { sl: 2, name: "file_no" },
                        { sl: 3, name: "buyer" },
                        { sl: 4, name: "bank" },
                        { sl: 5, name: "invoice_no" },
                        { sl: 6, name: "invoice_date" },
                        { sl: 7, name: "gs_invoice_no" },
                        { sl: 8, name: "exp_no" },
                        { sl: 9, name: "exp_date" },
                        { sl: 10, name: "elc_no" },
                        { sl: 11, name: "item" },
                        { sl: 12, name: "garment_description" },
                        { sl: 13, name: "fabric_description" },
                        { sl: 14, name: "hs_code" },
                        { sl: 15, name: "pkg" },
                        { sl: 16, name: "cbm" },
                        { sl: 17, name: "gross_weight" },
                        { sl: 18, name: "net_weight" },
                        { sl: 19, name: "hub_qty" },
                        { sl: 20, name: "export_qty" },
                        { sl: 21, name: "hub_export_qty" },
                        { sl: 22, name: "hub_remaining_qty" },
                        { sl: 23, name: "hub_value" },
                        { sl: 24, name: "export_value" },
                        { sl: 25, name: "hub_export_value" },
                        { sl: 26, name: "hub_remaining_value" },
                        { sl: 27, name: "hub_invoice_no" },
                        { sl: 28, name: "actual_value" },
                        { sl: 29, name: "shipping_mode" },
                        { sl: 30, name: "destination" },
                        { sl: 31, name: "ex_factory_date" },
                        { sl: 32, name: "vessel_sail" },
                        { sl: 33, name: "staffing_date" },
                        { sl: 34, name: "eta_bd" },
                        { sl: 35, name: "etd_bd" },
                        { sl: 36, name: "mother_voyage_no" },
                        { sl: 37, name: "mother_vessel" },
                        { sl: 38, name: "feeder_voyage_no" },
                        { sl: 39, name: "feeder_vessel" },
                        { sl: 40, name: "forwarder_name" },
                        { sl: 41, name: "shipping_company" },
                        { sl: 42, name: "examine_date" },
                        { sl: 43, name: "assessment_date" },
                        { sl: 44, name: "bl_no" },
                        { sl: 45, name: "bl_date" },
                        { sl: 46, name: "feeder_mode" },
                        { sl: 47, name: "hub" },
                        { sl: 48, name: "etd_hub" },
                        { sl: 49, name: "eta_dest" },
                        { sl: 50, name: "cus_noting" },
                        { sl: 51, name: "vessel_berth" },
                        { sl: 52, name: "ship_bill_no" },
                        { sl: 53, name: "ship_bill_date" },
                        { sl: 54, name: "fcr_no" },
                        { sl: 55, name: "fcr_date" },
                        { sl: 56, name: "courier_no" },
                        { sl: 57, name: "courier_date" },
                        { sl: 58, name: "doc_sub_to_buyer" },
                        { sl: 59, name: "payment_sub_date" },
                        { sl: 60, name: "bl_surrender_date" },
                        { sl: 61, name: "bank_sub_date" },
                        { sl: 62, name: "bank_bill_no" },
                        { sl: 63, name: "payment_due_date" },
                        { sl: 64, name: "statement_date" },
                        { sl: 65, name: "freight_charge_bdt" },
                        { sl: 66, name: "freight_exc_rate" },
                        { sl: 67, name: "freight_charge_usd" },
                        { sl: 68, name: "insurance_no" },
                        { sl: 69, name: "insurance_charge_bdt" },
                        { sl: 70, name: "insurance_exc_rate" },
                        { sl: 71, name: "insurance_charge_usd" },
                        { sl: 72, name: "ram" },
                        { sl: 73, name: "fc_amount" },
                        { sl: 74, name: "cd_amount" },
                        { sl: 75, name: "fcy_amount" },
                        { sl: 76, name: "fcc_charge" },
                        { sl: 77, name: "tax_at_source" },
                        { sl: 78, name: "rmg_fund" },
                        { sl: 79, name: "dad" },
                        { sl: 80, name: "ex_rate" },
                        { sl: 81, name: "rdt" },
                        { sl: 82, name: "certificate_origin_date" },
                    ];
                this.fields.columns = this.availableColumn.filter(column => [1,2,3,4,5,6,10,11,15,19,20,21,22,23,24,25,26,27,28,29,30,31,48,57,58,59,60,61,62,74,75,76,77,78,79,80,81,82].includes(column.sl));
            }
            if(['export_epp_charge'].includes(this.fields.report_type))
            {
                this.columnSection = true;
                this.availableColumn = [
                        { sl: 1, name: "unit" },
                        { sl: 2, name: "buyer" },
                        { sl: 3, name: "bank" },
                        { sl: 4, name: "file_no" },
                        { sl: 5, name: "invoice_no" },
                        { sl: 6, name: "invoice_date" },
                        { sl: 7, name: "elc_no" },
                        { sl: 8, name: "country" },
                        { sl: 9, name: "ex_factory_date" },
                        { sl: 10, name: "vessel_sail" },
                        { sl: 11, name: "qty" },
                        { sl: 12, name: "value" },
                        { sl: 13, name: "ram" },
                        { sl: 14, name: "epp_charge" },
                        { sl: 15, name: "fcc_charge" },
                        { sl: 18, name: "rdt" },
                    ];
                this.fields.columns = this.availableColumn;
            }
            if(this.fields.report_type ==='po_wise_ex_fty' || this.fields.report_type ==='po_wise_ex_bd')
            {
                this.columnSection = true;
                this.availableColumn = [
                        { sl: 1, name: "contract_unit" },
                        { sl: 2, name: "production_unit" },
                        { sl: 3, name: "factory_unit" },
                        { sl: 4, name: "file_no" },
                        { sl: 5, name: "buyer" },
                        { sl: 6, name: "bank" },
                        { sl: 7, name: "elc_no" },
                        { sl: 8, name: "invoice_no" },
                        { sl: 9, name: "gs_invoice_no" },
                        { sl: 10, name: "actual_ex_fty" },
                        { sl: 11, name: "ex_fty" },
                        { sl: 12, name: "vessel_sail" },
                        { sl: 12, name: "finance_vessel_sail" },
                        { sl: 13, name: "item" },
                        { sl: 14, name: "style" },
                        { sl: 15, name: "season" },
                        { sl: 16, name: "brand" },
                        { sl: 17, name: "pc9" },
                        { sl: 18, name: "order_no" },
                        { sl: 19, name: "po_no" },
                        { sl: 20, name: "status" },
                        { sl: 21, name: "post_cm" },
                        { sl: 21, name: "ship_cm" },
                        { sl: 22, name: "ship_qty" },
                        { sl: 23, name: "ship_value" },
                        { sl: 24, name: "po_qty" },
                        { sl: 25, name: "po_value" },
                        { sl: 26, name: "excess_short" },
                        { sl: 27, name: "excess_short_value" },
                        { sl: 28, name: "destination" },
                        { sl: 29, name: "actual_fob" },
                        { sl: 30, name: "discount_fob" },
                        { sl: 31, name: "gs_fob" },
                        { sl: 32, name: "after_discount_ship_value" },
                        { sl: 33, name: "gs_value" },
                        { sl: 34, name: "fabric_description" },
                        { sl: 35, name: "garment_description" },
                        { sl: 36, name: "hs_code" }
                    ];
                this.fields.columns = this.availableColumn;
            }

        },
        setFromDate() {
            if (this.fields.from_date) {
                this.fields.to_date = this.fields.from_date;
            }
        },
        setToDate() {
            if (this.fields.from_date && this.fields.to_date) {
                if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        setExportFromDate(i) {
            if (this.fields.export_search_dates[i].from_value) {
                this.fields.export_search_dates[i].to_value = this.fields.export_search_dates[i].from_value;
            }
        },
        setExportToDate(i) {
            if (this.fields.export_search_dates[i].from_value && this.fields.export_search_dates[i].to_value) {
                if (
                    Date.parse(this.fields.export_search_dates[i].to_value) <
                    Date.parse(this.fields.export_search_dates[i].from_value)
                ) {
                    $.notify(`${fields.export_search_dates[i].to_key} must be greater than or equal ${fields.export_search_dates[i].from_key}`,"error");
                }
            }
        },
        setImportFromDate(i) {
            if (this.fields.import_search_dates[i].from_value) {
                this.fields.import_search_dates[i].to_value = this.fields.import_search_dates[i].from_value;
            }
        },
        setImportToDate(i) {
            if (this.fields.import_search_dates[i].from_value && this.fields.import_search_dates[i].to_value) {
                if (
                    Date.parse(this.fields.import_search_dates[i].to_value) <
                    Date.parse(this.fields.import_search_dates[i].from_value)
                ) {
                    $.notify(`${fields.import_search_dates[i].to_key} must be greater than or equal ${fields.import_search_dates[i].from_key}`,"error");
                }
            }
        },
        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                            this.order_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        onPOSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.po_list = [];
                    axios.get(`/production/po-list?search_text=${search}`)
                        .then((response) => {
                            this.po_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        setFromDueDate() {
            if (this.fields.from_due_date) {
                this.fields.to_due_date = this.fields.from_due_date;
            }
        },
        setToDueDate() {
            if (this.fields.from_due_date && this.fields.to_due_date) {
                if (
                    Date.parse(this.fields.to_due_date) <
                    Date.parse(this.fields.from_due_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from due date",
                        "error"
                    );
                }
            }
        },
        setFromBillDate() {
            if (this.fields.from_bill_date) {
                this.fields.to_bill_date = this.fields.from_bill_date;
            }
        },
        setToBillDate() {
            if (this.fields.from_bill_date && this.fields.to_bill_date) {
                if (
                    Date.parse(this.fields.to_bill_date) <
                    Date.parse(this.fields.from_bill_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from bill date",
                        "error"
                    );
                }
            }
        },
        setFromMonthYear() {
            if (this.fields.from_month_year) {
                this.fields.to_month_year = this.fields.from_month_year;
            }
        },
        setToMonthYear() {
            if (this.fields.from_month_year && this.fields.to_month_year) {
                if (
                    Date.parse(this.fields.to_month_year+'-01') <
                    Date.parse(this.fields.from_month_year+'-01')
                ) {
                    $.notify(
                        "To month must be greater than or equal from month",
                        "error"
                    );
                    this.setFromMonthYear();
                }
            }
        },
        setFromMonthDate() {
            if (this.fields.from_month_year) {

                this.fields.to_month_year = moment(moment(this.fields.from_month_year).add(4, 'M').format('YYYY-MM-DD')).subtract(1,'d').format('YYYY-MM-DD');
                // console.log(moment(moment(this.fields.from_month_year).add(4, 'M').format('YYYY-MM-DD')).subtract(1,'d').format('YYYY-MM-DD'));
                // this.fields.to_month_year = this.fields.from_month_year;
            }
        },
        setToMonthDate() {
            if (this.fields.from_month_year && this.fields.to_month_year) {
                if (
                    Date.parse(this.fields.to_month_year) <
                    Date.parse(this.fields.from_month_year)
                ) {
                    $.notify(
                        "To month must be greater than or equal from month",
                        "error"
                    );
                    this.setFromMonthDate();
                }
            }
        },
        formatDate(input) {
            var datePart = input.match(/\d+/g),
                year = datePart[0], // get only two digits
                month = datePart[1],
                day = datePart[2];
            // console.log(month + "/" + day + "/" + year);
            return month + "/" + day + "/" + year;
        },
        onSearchSupplier(search, loading) {
            if(search.length > 0)
            {
                loading(true);
                axios
                    .get(
                        `/commercial/reports/supplier-list/oracle?search_text=${search}`
                    )
                    .then((response) => {
                        this.suppliers = [];
                        this.suppliers = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            }

        },

        onSearchFile(search, loading) {
            loading(true);
            let type = "eoracle";
            if (
                this.fields.report_type === "import_bill_due_monitoring" ||
                this.fields.report_type === "import_bill_due_summary" ||
                this.fields.report_type === "bank_advise_monitoring" ||
                this.fields.report_type === "fund_position_summary"
            ) {
                type = "ioracle";
            } else if (
                this.fields.report_type === "dad_transaction" ||
                this.fields.report_type === "btb_certificate" ||
                this.fields.report_type === "Shipping_Guarantee_Submission" ||
                this.fields.report_type === "main_ud_forwarding" ||
                this.fields.report_type === "ud_amendment_certificate"
            ) {
                type = "erp";
            }
            axios
                .get(
                    `/commercial/reports/file-list/${type}?search_text=${search}`
                )
                .then((response) => {
                    this.files = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },
        select_btb_lc() {
            this.fields.btb=[];
            if (this.fields.file_no) {
                // loading(true);
                axios
                    .get(
                        `/commercial/reports/btb-list/${this.fields.file_no}`
                    )
                    .then((response) => {
                        this.btb = response.data;
                        this.dialog = true;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        // loading(false);
                    });
            }
        },
        onSearchELC(search, loading) {

            loading(true);
            axios
                .get(
                    `/commercial/reports/elc-list/${search}`
                )
                .then((response) => {
                    this.elc_list=[];
                    this.elc_list = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },
        selected_lc() {
            this.fields.btb = [];
            Object.values(this.btb).forEach((item) => {
                if (item.check == true) {
                    this.fields.btb.push(item);
                }
            });
            this.btb_certificate_btb = this.fields.btb;
            this.files.find((value, index) => {
                if (value.id == this.fields.file_no) {
                    this.fields.selected_file = value
                }
            });
            this.dialog = false;
        }
    },

    mounted() {
        // this.fields.year = this.attributes.year;
        // this.fields.year_month    = this.attributes.yearMonth;
        // this.brands               = this.attributes.brands;
        this.files = this.attributes.oracle_files;
        // this.styles               = this.attributes.styles;
        // this.orders               = this.attributes.orders;
        // this.fields.ex_factory_date = this.attributes.date;
        if (
            this.attributes.input.report_type !== undefined &&
            this.attributes.input.report_type !== ""
        ) {
            this.fields.report_type = this.attributes.input.report_type;
            this.reportChange();
            if(this.fields.report_type === 'budgeting_and_forcasting' || this.fields.report_type === 'import_monitoring'){
                this.fields.from_month_year = this.attributes.from_month_year;
                this.fields.to_month_year = this.attributes.to_month_year;
                this.filter();
            }
            if(this.fields.report_type === 'export_prc')
            {
                this.fields.amount_type = 2;
                this.fields.prc_date_type = 3;
                this.fields.from_date = this.attributes.export_prc_from_date;
                this.fields.to_date = this.attributes.export_prc_to_date;
            }
            // this.filter();
            // console.log(this.fields);
        } else {
            this.fields.report_type = this.getType[0]["value"];
            this.reportChange();
        }
        // this.supplier_list();
        // this.import_file_list();
    },
};
</script>
<style scoped>
.custom-control-label {
    min-width: 45px;
}
.sidepanel {
    width: auto;
    position: absolute;
    z-index: 1;
    height: auto;
    top: 0;
    left: 0;
    display: inline-block;
}
.form-control {
    height: 28px;
}
.custom-control {
    padding-top: 4px;
}
.report-top-section {
    border-right: 1px solid #ccc;
}
.input-col {
    z-index: 0;
}
.z-index-1 {
    z-index: 1;
}
.z-index-2 {
    z-index: 2;
}
.z-index-3 {
    z-index: 3;
}
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}
.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}
.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 10px;
}
.form-group.required label::after {
    content: "*";
    color: red;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
</style>
