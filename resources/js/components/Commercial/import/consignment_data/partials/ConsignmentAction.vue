<template>
    <div>
        <template>
            <center>
                <div class="btn-group">
                    <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action">
                        <i class="las la-cog icon-action action-icon-group"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-start"
                         style=" position: absolute;  will-change: transform; top: -15px; left: 0px; transform: translate3d( -150px, -52px, 0px  ); ">
<!--                        <template v-for="(action, action_index) in value">
                        <a href="" class="dropdown-item text-left text-info">
                            <i class="la la-eye"></i> {{ action.name }}
                        </a>
                        </template>-->

<!--                        <a href="" class="dropdown-item text-left text-info">
                            <i class="la la-eye"></i> {{ value.assesment_purpose.name }}
                        </a>-->

                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top" title="Consignment View"
                           :href="value.view.url" ><i
                            class="ace-icon fa fa-eye bigger-120"></i>
                            <span class="text-black">{{ value.view.name }}</span>
                        </a>

                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top" title="Consignment Edit"
                           :href="value.edit.url" ><i
                            class="ace-icon fa fa-pencil bigger-12"></i>
                            <span class="text-black">{{ value.edit.name }}</span>
                        </a>

                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="Consignment on High Seas"
                           :href="value.consignment_on_high_seas.url"
                        >
                            <i
                                class="btn btn-xs btn-success text-white ace-icon fa fa-pencil bigger-120"></i>
                            <span class="text-black">{{ value.consignment_on_high_seas.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           :title="item.vsl_berth ? 'Consignment on Port' : 'Insert vsl berth first'"
                           :href="item.vsl_berth ? value.consignment_on_port.url: '#'"
                        >
                            <i class="btn btn-xs  text-white ace-icon fa fa-pencil bigger-120"
                               :class="item.vsl_berth ? 'btn-primary' : 'btn-secondary'"></i>
                            <span class="text-black">{{ value.consignment_on_port.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="High Seas/Port View"
                           :href="value.high_seas_port_view.url"
                        >
                            <i
                                class="btn btn-xs btn-warning text-white ace-icon fa fa-eye bigger-120"></i>
                            <span class="text-black">{{ value.high_seas_port_view.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="Original Document Latter"
                           @click="$parent.$parent.viewOriginalDocument(item)"><i
                            class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.original_document.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top" title="LTR"
                           @click="$parent.$parent.viewLtrDocument(item)"><i
                            class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.ltr.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           :title="item.cnf_agent_child_id && item.document_dsp ? 'C&F Forwarding Latter' : 'Insert C&F agent and dispatch DT first'"
                           @click="$parent.$parent.viewCFForwardingDocument(item)"><i
                            class="fa fa-file bigger-120"
                            :class="item.cnf_agent_child_id && item.document_dsp ? 'text-warning' : 'text-muted'"></i>
                            <span class="text-black">{{ value.c_and_f_forwarding_document.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="Original Document Latter"
                           @click="$parent.$parent.viewFreightCertificateDocument(item)"><i
                            class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.freight_certificate.name }}</span>
                        </a>

                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="Shipping Guarantee Latter"
                           @click="$parent.$parent.viewShippingGuarantee(item)">
                            <i class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.shipping_grantee.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="Indemnity Bonds Latter" @click="$parent.$parent.viewIndemnityBonds(item)">
                            <i class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.indemnity_bonds.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="Submission of Bank Guarantee"
                           @click="openDialog">
                            <i class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.submission_of_bank_guarantee.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="Indemnity for Shipping Guarantee"
                           @click="$parent.$parent.viewIndemnityForShippingGuarantee(item)">
                            <i class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.indemnity_for_shipping_guarantee.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="Inspection Certificate"
                           @click="$parent.$parent.viewInspectionCertificate(item)">
                            <i class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.inspection_certificate.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top"
                           title="Freight Charges Certificate"
                           @click="$parent.$parent.viewFreightchargesCertificate(item)">
                            <i class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.freight_charges_certificate.name }}</span>
                        </a>
                        <a type="button"
                           class="dropdown-item btn btn-sm btn-secondary hidden-print"
                           data-toggle="tooltip" data-placement="top" title="Assessment
                                                            Purpose Latter" @click="$parent.$parent.viewAssessmentPurpose(item)">
                            <i class="text-warning fa fa-file bigger-120"></i>
                            <span class="text-black">{{ value.assesment_purpose.name }}</span>
                        </a>

                    </div>
                </div>
            </center>
        </template>
    </div>
</template>

<script>
export default {
    name: "ConsignmentAction",
    props:['value', 'item'],
    data(){
      return {

      }
    },
    mounted() {
        console.log(this.value)
    },
    methods:{
        openDialog(){
            // 'dialog', 'selectedItemForSubmission'
            // dialog = true; selectedItemForSubmission = this.item;
            this.$emit(this.updatePatentDialogValue, {
                dialog: true,
                selectedItemForSubmission: true
            })
        }
    }
}
</script>

<style scoped>

</style>
