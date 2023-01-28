<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="col-md-12 text-right">
                    <a class="btn btn-primary btn-sm" :href="`entry`" >
                        <i class="las la-plus-circle"></i> Add New
                    </a>
                </div>
                <app-datatable :options="options" />
            </div>
            <ShippingGuaranteeModal v-if="ShippingGuaranteeModal" :item="viewShippingGuaranteeData"
                                    @hideModal="ShippingGuaranteeModal = false" />
            <IndemnityBondsModal v-if="IndemnityBondsModal" :item="viewIndemnityBondsData"
                                 @hideModal="IndemnityBondsModal = false" />
            <SubmissionOfBankGuaranteeModal v-if="SubmissionOfBankGuaranteeModal" :item="viewSubmissionOfBankGuaranteeData"
                                            :inputData="submissionOfBankGuaranteeInput" @hideModal="SubmissionOfBankGuaranteeModal = false" />
            <IndemnityForShippingGuaranteeModal v-if="IndemnityForShippingGuaranteeModal"
                                                :item="viewIndemnityForShippingGuaranteeData" @hideModal="IndemnityForShippingGuaranteeModal = false" />
            <InspectionCertificateModal v-if="InspectionCertificateModal" :item="viewInspectionCertificateData"
                                        @hideModal="InspectionCertificateModal = false" />
            <freightchargesCertificateModal v-if="freightchargesCertificateModal" :item="viewFreightchargesCertificateData"
                                            @hideModal="freightchargesCertificateModal = false" />
            <FreightCertificate v-if="freightCertificateModal" :item="freightCertificateData"
                                @hideModal="freightCertificateModal = false" />
            <CFForwardingDocument v-if="cfForwardingModal" :item="cfForwardingData"
                                  @hideModal="cfForwardingModal = false" />
            <OriginalDocumentModal v-if="originalDocumentModal" :item="viewOriginalDocumentData"
                                   @hideModal="originalDocumentModal = false" />
            <LtrDocumentModal v-if="ltrDocumentModal" :item="viewLtrDocumentData" @hideModal="ltrDocumentModal = false" />
            <AssessmentPurposeModal v-if="assessmentPurposeModal" :item="viewAssessmentPurposeData"
                                    @hideModal="assessmentPurposeModal = false" />
        </div>
    </div>
</template>

<script>
import ShippingGuaranteeModal from "./ShippingGuaranteeModal";
import OriginalDocumentModal from "./OriginalDocumentModal";
import LtrDocumentModal from "./LtrDocumentModal";
import AssessmentPurposeModal from "./AssessmentPurposeModal";
import FreightCertificate from "./FreightCertificate";
import CFForwardingDocument from "./CFForwardingDocument";
import IndemnityBondsModal from "./IndemnityBondsModal";
import SubmissionOfBankGuaranteeModal from "./SubmissionOfBankGuaranteeModal";
import IndemnityForShippingGuaranteeModal from "./IndemnityForShippingGuaranteeModal";
import InspectionCertificateModal from "./InspectionCertificateModal";
import freightchargesCertificateModal from "./freightchargesCertificateModal";

export default {
    name: "Consignment_Data_List",
    components: {
        ShippingGuaranteeModal,
        OriginalDocumentModal,
        AssessmentPurposeModal,
        FreightCertificate,
        CFForwardingDocument,
        IndemnityBondsModal,
        SubmissionOfBankGuaranteeModal,
        IndemnityForShippingGuaranteeModal,
        InspectionCertificateModal,
        freightchargesCertificateModal,
        LtrDocumentModal,
    },
    data() {
        return {
            dialog: false,
            filterIlcNbrInput: "",
            ShippingGuaranteeModal: false,
            IndemnityBondsModal: false,
            SubmissionOfBankGuaranteeModal: false,
            originalDocumentModal: false,
            ltrDocumentModal: false,
            assessmentPurposeModal: false,
            freightCertificateModal: false,
            InspectionCertificateModal: false,
            IndemnityForShippingGuaranteeModal: false,
            freightchargesCertificateModal: false,
            cfForwardingModal: false,
            viewShippingGuaranteeData: [],
            viewOriginalDocumentData: [],
            viewLtrDocumentData: [],
            freightCertificateData: [],
            cfForwardingData: [],
            viewIndemnityBondsData: [],
            viewSubmissionOfBankGuaranteeData: [],
            selectedItemForSubmission: null,
            viewInspectionCertificateData: [],
            viewIndemnityForShippingGuaranteeData: [],
            viewFreightchargesCertificateData: [],
            viewAssessmentPurposeData: [],
            submissionOfBankGuaranteeInput: {
                attn: "",
                type: "",
            },

            dataUrl: "/commercial/import/local_chalan/list-data-get",
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: false,
                        orderable:false
                    },
                    {
                        title: 'File No',
                        type: 'text',
                        key: 'file_no',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'ILC No',
                        type: 'text',
                        key: 'lc_number',
                        isVisible: true,
                        orderable:true
                    },
                    {
                        title: 'Type',
                        type: 'text',
                        key: 'lc_status',
                        isVisible: true,
                        orderable:false,
                    },
                    {
                        title: 'Ship Mode',
                        type: 'text',
                        key: 'shipping_mode_name',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'S. G. Invoice No',
                        type: 'text',
                        key: 'imp_code',
                        isVisible: true,
                        orderable:false,
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'inv_no',
                        isVisible: true,
                        orderable:false,
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'transp_doc_no1',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'House BL',
                        type: 'text',
                        key: 'transp_doc_no2',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'BL Date',
                        type: 'text',
                        key: 'transp_doc_date',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'pkg',
                        type: 'text',
                        key: 'package',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'Value',
                        type: 'text',
                        key: 'pkg_value',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'Bill Of Entry Bank Sub Date',
                        type: 'text',
                        key: 'control_bank_sub_date',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'Delivery Date',
                        type: 'text',
                        key: 'delivery',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'Supplier',
                        type: 'text',
                        key: 'sup_name',
                        isVisible: true,
                        orderable:true,
                    },
                    {
                        title: 'Action',
                        type: 'action',
                        key: 'actions',
                        isVisible: true,
                        orderable:false,
                        componentName: 'consignment-action'
                    }
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 30,
                    search: "",
                    orderBy: "",
                    orderDir: ""
                },
                exports: {
                    csv: '/export-csv',
                    excel: '/export-excel',
                    pdf: '/export-pdf',
                    print: '/export-print',
                },
                filter:{
                    department_id:'',
                    designation_id:'',
                    section_id:'',
                    line_id:'',
                    name:'',
                    contact:'',
                    status: 1,
                },
            },
        }
    },
    mounted() {
        this.getListData()
    },
    watch:{
        "options.filter.department_id" : function (){
            this.getListData()
        },
        "options.filter.designation_id" : function (){
            this.getListData()
        },
        "options.filter.section_id" : function (){
            this.getListData()
        },
        "options.filter.line_id" : function (){
            this.getListData()
        },
        "options.filter.name" : function (){
            this.getListData()
        },
        "options.filter.contact" : function (){
            this.getListData()
        },
        "options.filter.status" : function (){
            this.getListData()
        },
    },
    methods: {
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios.get(url ?? this.dataUrl, {params: Object.assign(this.options.request, this.options.filter)})
                .then(res => {
                    this.options.responseData = res.data.data
                    this.options.links = res.data.links
                    this.options.meta = res.data.meta
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData()
        }
    },
};
</script>
<style >
.consignment-delivery-date {
    background-color: #ceebee;
}
</style>
