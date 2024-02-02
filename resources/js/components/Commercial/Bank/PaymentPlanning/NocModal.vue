<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Back to BTB List"
                    >
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Bank NOC - {{ item.master_data.payment_code }}</h5>
                    <button
                        type="button"
                        class="close"
                        @click="$emit('hideModal')"
                        data-dismiss="modal"
                        aria-label="Close"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div
                        class="modal-content-result content-result"
                        id="body_result_section"
                    >
                        <div class="panel">
                            <div class="panel-body">
                                <table class="table table-sm table-borderless">
                                   <tbody>
                                    <tr>
                                        <td><b>Unit</b></td>
                                        <td><b>:</b>{{ item.master_data.hr_unit_name }}</td>
                                        <td><b>Bank</b></td>
                                        <td><b>:</b>{{ item.master_data.bank_name }}</td>
                                        <td><b>File</b></td>
                                        <td><b>:</b>{{ item.master_data.file_no }}</td>
                                    </tr>
                                   </tbody>
                                </table>
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center">
                                                <input type="checkbox" v-model="check_all" @click="checkAll">
                                            </th>
                                            <th class="text-center">Invoice No & Date</th>
                                            <th class="text-center">S/C No & Date</th>
                                            <th class="text-center">Exp No & Date</th>
                                            <th class="text-center">BL No & Date</th>
                                            <th class="text-center">Shipping Company</th>
                                            <th class="text-center">Notify Party</th>
                                            <th class="text-center">Country</th>
                                            <th class="text-center">Ship Mode</th>
                                        </tr>
                                    </thead>
                                   <tbody>
                                    <template v-for="(child,i) in item.child_data">
                                        <tr v-for="(inv,j) in child" :key="i+'_'+j">
                                            <td class="text-center">
                                                <input type="checkbox" v-model="invoice_id" :value="inv.id" @change="updateCheckAll">
                                            </td>
                                            <td class="text-center">{{ inv.invoice_no }}<br>{{ inv.invoice_date }}</td>
                                            <td class="text-center">{{ inv.elc_no }}<br>{{ inv.elc_date }}</td>
                                            <td class="text-center">{{ inv.exp_no }}<br>{{ inv.exp_date }}</td>
                                            <td class="text-center">{{ inv.bl_no }}<br>{{ inv.bl_date }}</td>
                                            <td class="text-center">{{ inv.ship_company_name }}</td>
                                            <td class="text-center">{{ inv.np_name }}</td>
                                            <td class="text-center">{{ inv.cnt_name }}</td>
                                            <td class="text-center">{{ inv.shipping_mode_name }}</td>
                                        </tr>
                                    </template>

                                   </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a
                        class="prev_btn btn btn-danger btn-sm"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        style="color: white"
                        @click="$emit('hideModal')"
                        ><i class="las la-times"></i> Close
                    </a>
                    <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        @click="generateNOC()"
                        tabindex="0" :disabled="btnDisable"
                    >
                    <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-refresh"></i> Generate NOC
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "NocModal",
    data() {
        return {
            invoice_id:[],
            check_all:false,
            btnLoader:false,
            btnDisable:false,
        };
    },

    props: ["item"],

    mounted() {

    },

    created() {

    },
    computed: {},
    methods: {
        checkAll()
        {
            this.check_all = !this.check_all;
            this.invoice_id = [];
            if(this.check_all === true)
            {
                Object.values(this.item.child_data).forEach(child => {
                    Object.values(child).forEach(item => {
                        this.invoice_id.push(item.id);
                    });
                });
            }

        },
        updateCheckAll()
        {
            if(this.invoice_id.length === parseInt(this.item.total_invoice))
            {
                this.check_all = true;
            }else{
                this.check_all = false;
            }
        },
        generateNOC() {
            if(this.invoice_id.length > 0)
            {
                if(this.btnLoader)
                {
                    return;
                }
                this.btnDisable = true;
                this.btnLoader = true;
                try {
                    axios
                        .get("/commercial/bank/payment_planning/bank-noc",{
                            params: {
                                id:this.item.master_data.id,
                                invoices:this.invoice_id
                            },
                            responseType: 'blob'
                        })
                        .then((response) => {
                            this.btnDisable = false;
                            this.btnLoader = false;
                             // Create a Blob from the response data
                            const blob = new Blob([response.data], { type: 'application/zip' });

                            // Create a link element
                            const link = document.createElement('a');

                            // Set the download attribute and the href
                            link.download = (this.item.master_data.bank_name).replace(' ','-').toLowerCase()+'-noc.zip';
                            link.href = window.URL.createObjectURL(blob);

                            // Append the link to the document
                            document.body.appendChild(link);

                            // Trigger a click on the link to start the download
                            link.click();

                            // Remove the link from the document
                            document.body.removeChild(link);
                        });
                } catch (e) {
                    console.log(e);
                }
            }else{
                $.notify('Please checked at least on invoice','error');
            }
        },
    },
};
</script>

<style scoped>
p {
    margin: 0;
}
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
    /* height: 800px !important;
    min-height: 800px !important; */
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
