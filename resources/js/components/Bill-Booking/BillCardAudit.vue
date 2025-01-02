<template>
    <div class="bill-card">
        <div class="row-container iq-card iq-card-body mb-3">
            <div class="row m-0 p-0">
                <div class="col text-left">
                    <strong>Unit:</strong>
                    {{ bill.subject?.unit?.hr_unit_short_name || 'N/A' }}
                </div>
                <div class="col text-right">
                    <strong>Department:</strong>
                    {{ bill.subject?.department?.hr_department_name || 'N/A' }}
                </div>
            </div>
            <div class="row m-0 p-0">
                <div class="col text-left">
                    <strong>Bill Type</strong>
                    {{ 
                        bill.subject.bill.bill_type + 
                        (bill.subject.tr_bill_type !== null ? ' ('+bill.subject.tr_bill_type?.name+')' : '') +
                        (([2,3]).includes(parseInt(bill.subject.tt_rtgs)) ? (parseInt(bill.subject.tt_rtgs) === 2 ? ' (TT Payment)' : ' (RTGS Payment)') : '') 
                    }}
                </div>
                <div class="col text-right">
                    <strong>Invoice No.:</strong>
                    {{ bill.subject.invoice_no }}
                </div>
            </div>
            <div class="row m-0 p-0">
                <div class="col text-left">
                    <strong>Amount</strong>
                    {{ 
                        bill.subject.currency_data.currency_symbol + ' ' +
                        new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(bill.subject.amount) 
                    }}
                </div>
                <div class="col text-right">
                    <strong>Supplier:</strong>
                    <template v-if="bill.subject.supplier_id">
                        <span v-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ bill.subject.supplier?.sup_name }}</span>
                        <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ bill.subject.supplier?.name  }}</span>
                        <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ bill.subject.supplier?.vehicle_no  }}</span>
                        <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ bill.subject.supplier?.ship_company_name }}</span>
                        <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ bill.subject.supplier?.name }}</span>
                        <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ bill.subject.supplier?.company_name }}</span>
                        <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ bill.subject.supplier?.agent_name }}</span>
                        <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Suppliers'">{{ bill.subject.supplier?.name }}</span>
                        <span v-else>{{ bill.subject.supplier_name }}</span>
                    </template>
                </div>
                
            </div>
            <div class="row m-0 p-0">
                <div class="col text-left">
                    <strong>Bill Sent By & Date:</strong>
                    <span 
                        v-html="`${bill.subject.author.name}<br> 
                        (${bill.subject.author.associate_id}) | ${ dateFormat(bill.subject.bill_of_date) }`"
                    >
                    </span>
                </div>
            </div>
            <div class="row m-0 p-0">
                <div class="col text-left">
                    <strong>Approved By & Date: </strong>
                    {{ dateFormat(bill.subject.bill_of_date) }}
                    <span v-html="`${bill.creator.name}<br>(${bill.creator.associate_id})<br>${bill.created_at ? dateFormat(bill.created_at) : ''}`"></span>
                </div>
            </div>
            <div class="row m-0 p-0">
                <div class="col text-left">
                    <strong>Audited by & Date:</strong>
                    <template v-if="bill.approver !== null">
                        <span v-html="`${bill.approver.name}<br>
                            (${bill.approver.associate_id})<br>
                            ${ bill.updated_at ? dateFormat(bill.updated_at) : '' }`"
                        >
                        </span>
                    </template>
                </div>
            </div>
            <div class="row m-0 p-0">
                <div class="col text-center d-flex justify-content-between">
                    <a v-if="parseInt(bill.status) === 0"
                        class="btn m-1 p-1 btn-lg btn-primary text-white flex-grow-1"
                        @click="confirmBillAudit(bill,  index)">
                        <i class="fa fa-paper-plane-o bigger-120"></i>
                    </a>
                    <a v-else-if="parseInt(bill.status) === 1"
                        class="btn m-1 p-1 btn-lg btn-success text-white flex-grow-1">
                        <i class="fa fa-check-circle-o bigger-120"></i>
                    </a>
                    <a v-else-if="parseInt(bill.status) === 2"
                        class="btn m-1 p-1 btn-lg btn-danger text-white flex-grow-1"><i
                            class="fa fa-times-circle-o bigger-120"></i></a>
                    <a @click="viewBillAudit(bill,  index)"
                        class="btn m-1 p-1 btn-lg text-white article-update btn-info flex-grow-1"><i
                            class="ace-icon fa fa-eye bigger-120"></i></a>
                    <a v-if="bill.subject.file_path" type="button"
                        class="btn m-1 p-1 btn-lg text-white article-update btn-success hidden-print flex-grow-1"
                        target="_blank"
                        :href="bill.subject.file_path ? '/billReceive/zipDownload/' +bill.subject.id : '#'">
                        <i class="ace-icon fa fa-download bigger-120"></i>
                    </a>
                    <a v-else type="button"
                        class="btn m-1 p-1 btn-lg text-white article-update btn-secondary hidden-print flex-grow-1"
                        disabled><i
                            class="ace-icon fa fa-download bigger-120"></i></a>

                    <a type="button" @click="billReceiveHistory(bill.subject.id)"
                        class="btn m-1 p-1 btn-lg text-white btn-warning hidden-print flex-grow-1" title="History"
                        ><i
                            class="ace-icon fa fa-history bigger-120"></i></a>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.row {
    display: flex;
    justify-content: space-between;
    line-height: 1.0rem;
}
.col {
    padding: 0;
    flex-grow: 1;
}
.bill-card
{
    box-shadow: 0px 0px 5px 0px rgba(0,0,0,0.2);
    border-radius: 10px;
}
</style>

<script>

    export default {
        name: "BillCardAudit",
        props: ['bill','dateFormat','confirmBillAudit','viewBillAudit','billReceiveHistory','index'],

    }
</script>