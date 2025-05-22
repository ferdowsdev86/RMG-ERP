<template>
    <div>
        <div class="modal fade show" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #00000090;">
            <div class="modal-dialog modal-dialog-scrollable" style="background-color: white;">
                <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">PO Closing...</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" style="font-size: 22px;">
                        <thead>
                            <tr>
                                <th colspan="2" style="font-size: 22px;">Style</th>
                                <td colspan="2" style="font-size: 22px;">: {{ data.style_no }}</td>
                            </tr>
                            <tr>
                                <th colspan="2" style="font-size: 22px;">Order Code</th>
                                <td colspan="2" style="font-size: 22px;">: {{ data.order_code }}</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>&nbsp;</td>
                                <th>PO No.</th>
                                <th>PO Qty</th>
                                <th>PO Ex Fty Date</th>
                            </tr>
                            <!-- <tr>
                                <th style="font-size: 22px;" v-for="n in 12" :key="'h' + n">{{ n }}{{ n == 1 ? 'st' : n == 2 ? 'nd' : n == 3 ? 'rd' : 'th' }}</th>
                            </tr> -->
                            <tr v-for="(_data, _d) in data.values" :key="'v' + _d">
                                <th>
                                    <label class="custom-checkbox">
                                        <input type="checkbox" v-model="_data.is_close">
                                        <span class="checkmark"></span>
                                    </label>
                                </th>
                                <th style="font-size: 22px;">{{ _data.po_no }}</th>
                                <th style="font-size: 22px;">{{ _data.po_qty }}</th>
                                <th style="font-size: 22px;">{{ _data.po_ex_fty }}</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer" style="position: relative;">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" @click="$emit('closeModal')">Close</button>
                    <button type="button" class="btn btn-success" @click="savePoClosingRecord">
                        <i v-if="saving" class="las la-spinner la-spin"></i>
                        Save Changes
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>

export default {
    'name': 'PoClosingModal',
    props: ['data', 'opr_id'],
    data() {
        return {
            saving: false,
        }
    },

    mounted() {
        this.saving = false;
    },
    methods: {
   
        async savePoClosingRecord() {
            try {
                const payload = {
                    data: this.data,
                    opr_id: this.opr_id
                };

                this.saving = true;
                const response = await axios.post('/production-tracking/save-po-closeing-record', payload);
                if (response.data.status === 'success') {
                    this.saving = false;
                    // this.$emit('saveSuccess', response.data.data);
                    $.notify('PO closing status updated successfully!', 'success');
                } else {
                    $.notify(response.data.message || 'Something went wrong', 'error');
                }
            } catch (error) {
                this.saving = false;
                console.error(error);
                $.notify('Failed to close po from production', 'error');
            }
        }
    }

}
</script>

<style scoped>
.custom-checkbox {
    position: relative;
    width: 24px;
    height: 24px;
    border: 2px solid #444;
    cursor: pointer;
    display: inline-block;
}

.custom-checkbox input {
    opacity: 0;
    width: 0;
    height: 0;
    position: absolute;
}

.custom-checkbox::after {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 30px;
    color: #e00;
    display: none;

}

.custom-checkbox input:checked + .checkmark::after {
    content: "×";
    display: block;
}

.checkmark {
    width: 100%;
    height: 100%;
    position: relative;
}

.custom-checkbox input:checked + .checkmark[data-v-590dfc3b]::after {
    color: red;
    font-size: 30px;
    line-height: 23px;
}
</style>