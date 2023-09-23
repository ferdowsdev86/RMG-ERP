<template>
    <tr>
        <td v-text="index+1"></td>
        <td v-text="rowData.nth_hour">
        </td>
        <td :class="rowData.prod_qty >= target ? 'text-success-40' : 'text-danger-40'">
            <input ref="output" type="number" step="any" :disabled="!editMode" class="form-control" v-model="prod_qty">
           
        </td>
        <td>
            <template v-if="!editMode">
                <a @click="edit" class="btn btn-xs btn-secondary text-white" title="Edit hourly output">
                    <i class="ace-icon fa fa-pencil bigger-120"></i>
                </a>
            </template>
            <template v-else>
                <a @click="saveRow" href="javascript:void(0)" title="Save" class="btn btn-sm btn-primary">
                    Save
                </a>
                <a href="javascript:void(0)" @click="cancel" title="Cancel" class="btn btn-sm btn-danger">
                    Cancel
                </a>
            </template>
        </td>
    </tr>
</template>

<script>
export default {
    props: ['rowData', 'index', 'target'],
    data() {
        return {
            editMode: false,
            prod_qty: 0
        }
    },
    mounted() {
        this.prod_qty = this.rowData.prod_qty
    },
    methods: {
        edit() {
            this.editMode = true;
            this.$refs.output.focus();
        },
        saveRow() {
            axios.put(`/production-tracking/hourly-production-outputs/${this.rowData.id}`, { prod_qty: this.prod_qty })
                .then(response => {
                    this.editMode = false;
                    this.$emit('update-total', response.data.data.daily_data.prod_qty);
                    
                    // this.prod_qty = 0;
                })
                .catch((error) => {
                    if (error && error.response && error.response.status == 422) {
                        if (error.response.data.errors.nth_hour) {
                            $.notify(error.response.data.errors.nth_hour[0], 'error');
                        }
                        if (error.response.data.errors.prod_qty) {
                            $.notify(error.response.data.errors.prod_qty[0], 'error');
                        }
                    }
                    if (error && error.response && error.response.status == 400) {
                        $.notify(error.response.data.message, error.response.data.error);
                    }
                    if (error && error.response && error.response.status == 500) {
                        $.notify(error.response.data.message, error.response.data.error);
                    }
                })
        },
        cancel() {
            this.editMode = false;
            this.prod_qty = this.rowData.prod_qty;
        }
    }
}
</script>