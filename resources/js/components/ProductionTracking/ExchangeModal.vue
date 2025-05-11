<!-- <template>
    <div>
        <div class="modal fade show" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #00000090;">
            <div class="modal-dialog modal-dialog-scrollable" style="background-color: white;">
                <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Exchange In Qty Between Lines</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" style="font-size: 22px;">
                        <thead>
                            <tr>
                                <th style="font-size: 22px;">PO</th>
                                <td style="font-size: 22px;">: {{ data.po_no }}</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th style="font-size: 22px;">LINE</th>
                                <th style="font-size: 22px;">IN QTY. <span style="font-size: 22px; float: right;">Total In: {{ data.total_in }}</span></th>
                            </tr>
                            <tr v-for="(_data, k) in data.data" :key="k">
                                <th style="font-size: 22px;">{{ _data.hr_line_name }}</th>
                                <td style="font-size: 22px;">
                                    <input
                                        style="font-size: 22px;"
                                        type="number"
                                        class="form-control form-control-sm"
                                        v-model="_data.prod_qty"
                                        :placeholder="`production qty on line ${_data.hr_line_name}`"
                                        />
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer" style="position: relative;">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal" @click="$emit('closeModal')">Close</button>
                    <button type="button" class="btn btn-success" @click="saveExchangeData">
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
        props: ['data'],
        methods: {
            saveExchangeData() {

            }
        }
    }
</script> -->

<template>
    <div>
        <div class="modal fade show" tabindex="-1" aria-modal="true" role="dialog"
            style="display: block; background-color: #00000090;">
            <div class="modal-dialog modal-dialog-scrollable" style="background-color: white;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title">Exchange In Qty Between Lines</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                            @click="$emit('closeModal')">
                        </button>
                    </div>

                    <div class="modal-body">
                        <table class="table table-bordered" style="font-size: 22px;">
                            <thead>
                                <tr>
                                    <th>PO</th>
                                    <td>: {{ localData.po_no }}</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th>LINE</th>
                                    <th>
                                        IN QTY.
                                        <span style="float: right;">
                                            Total In: {{ localData.total_in }} |
                                            Remaining: {{ remainingQty }}
                                        </span>
                                    </th>
                                </tr>
                                <tr v-for="(_data, k) in localData.data" :key="k">
                                    <th>{{ _data.hr_line_name }}</th>
                                    <td>
                                        <input type="number" class="form-control form-control-sm"
                                            v-model.number="_data.prod_qty" @input="validateQty(_data)"
                                            :placeholder="`Production qty on line ${_data.hr_line_name}`" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="modal-footer" style="position: relative;">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            @click="$emit('closeModal')">Close</button>
                        <button type="button" class="btn btn-success" @click="saveExchangeData" :disabled="remainingQty > 0">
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
    props: ['data'],
    data() {
        return {
            localData: JSON.parse(JSON.stringify(this.data)), // Clone prop into reactive state
            saving: false,
        };
    },
    computed: {
        totalEnteredQty() {
            return this.localData.data.reduce((sum, item) => {
                return sum + Number(item.prod_qty || 0);
            }, 0);
        },
        remainingQty() {
            return this.localData.total_in - this.totalEnteredQty;
        }
    },
    methods: {
        validateQty(item) {
            const total = this.totalEnteredQty;
            const allowed = this.localData.total_in;

            if (total > allowed) {
                const excess = total - allowed;
                item.prod_qty = Math.max(0, item.prod_qty - excess); // Correct the value
            }
        },
        saveExchangeData() {
            if (this.remainingQty == 0) {
                this.saving = true;

                axios.post('/production-tracking/save-exchange-data', {
                        data: this.localData.data
                    })
                        .then(response => {
                            if (response.data.status === 'success') {
                                $.notify(response.data.message, 'success');
                                this.$emit('closeModalWithSuccess');
                                this.$emit('closeModal');
                            }
                        })
                        .catch(error => {
                            console.error(error);
                            $.notify("Something went wrong", 'error');
                        })
                        .finally(() => {
                            this.saving = false;
                        });
            }
        }
    }
};
</script>

<style scoped>
.modal-dialog {
    max-width: 600px;
}
</style>
