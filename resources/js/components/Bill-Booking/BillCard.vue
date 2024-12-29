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
                    <strong>Sent By:</strong>
                    <span 
                        v-html="`${bill.subject.author.name} 
                        (${bill.subject.author.associate_id})`"
                    >
                    </span>
                </div>
            </div>
            <div class="row m-0 p-0">
                <div class="col text-left">
                    <strong>Invoice Date:</strong>
                    {{ dateFormat(bill.subject.bill_of_date) }}
                </div>
                <div class="col text-right">
                    <strong>Supplier:</strong>
                    <span v-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ bill.subject.supplier?.sup_name }}</span>
                    <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ bill.subject.supplier?.name  }}</span>
                    <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ bill.subject.supplier?.vehicle_no  }}</span>
                    <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ bill.subject.supplier?.ship_company_name }}</span>
                    <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ bill.subject.supplier?.name }}</span>
                    <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ bill.subject.supplier?.company_name }}</span>
                    <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ bill.subject.supplier?.agent_name }}</span>
                    <span v-else-if="(bill.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Suppliers'">{{ bill.subject.supplier?.name }}</span>
                    <span v-else>{{ bill.subject.supplier_name }}</span>
                </div>
            </div>

            <div class="row m-0 p-0">
                <div class="col text-center d-flex justify-content-between">
                    <a 
                        class="btn btn-lg btn-primary m-1 p-1 text-white flex-grow-1" 
                        @click="confirmBillReceive(bill,  index)">
                        <i class="fa fa-paper-plane-o bigger-120"></i>
                    </a>
                    
                    <a 
                        @click="viewBillReceive(bill,  index)" 
                        class="btn btn-lg text-white m-1 p-1 article-update btn-info flex-grow-1">
                        <i class="ace-icon fa fa-eye bigger-120"></i>
                    </a>
                                                    
                    <a  
                        v-if="bill.subject.file_path" 
                        type="button" 
                        class="btn btn-lg text-white m-1 p-1 article-update btn-success hidden-print flex-grow-1"
                        target="_blank" :href="bill.subject.file_path ? '/billReceive/zipDownload/' +bill.subject.id : '#'">
                        <i class="ace-icon fa fa-download bigger-120"></i>
                    </a>
                                                    
                    <a v-else 
                        type="button" 
                        class="btn btn-lg text-white m-1 p-1 article-update btn-secondary hidden-print flex-grow-1" 
                        disabled>
                        <i class="ace-icon fa fa-download bigger-120"></i>
                    </a>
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
        name: "BillCard",
        props: ['bill','dateFormat','viewBillReceive','confirmBillReceive','index'],

    }
</script>