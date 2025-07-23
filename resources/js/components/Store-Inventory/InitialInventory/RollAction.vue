<template>
    <div>
        <button  @click="$parent.$parent.grn_modal(item.gi_id,item.challan_no)" class="btn btn-sm btn-warning" v-if="parseInt(item.grn_status) !== 1">
           <i class="fa fa-spinner fa-spin" v-if="$parent.$parent.grn_btn_loader === true && parseInt($parent.$parent.grn_id) === parseInt(item.gi_id)"></i>
           <i v-else class="fa fa-exclamation-circle"></i>
           GRN PENDING
        </button>
        <button type="button" disabled class="btn btn-success" v-else><i class="fa fa-check-circle"></i>GRN DONE</button>
        <!-- <button
            v-if="item.mr_cat_id.split(',').includes('1')"
            :disabled="
                                                    item.gate_in_status < 2
                                                        ? true
                                                        : false
                                                "
            @click="$parent.$parent.roll_entry_modal(item.gate_in_id)"
            type="button"
            class="btn btn-sm"
            :class="
                                                    item.gate_in_status < 2
                                                        ? 'btn-secondary'
                                                        : 'btn-info'
                                                "
            data-toggle="tooltip"
            data-placement="top"
            title="Fabric Roll Entry"
        >
            <i class="las la-list-ul"></i>
        </button>
        <button
            v-if="item.mr_cat_id.split(',').includes('2')||item.mr_cat_id.split(',').includes('3')"
            :disabled="
                                                    item.gate_in_status < 2
                                                        ? true
                                                        : false
                                                "
            @click="$parent.$parent.acc_entry_modal(item.gate_in_id)"
            type="button"
            class="btn btn-sm"
            :class="
                                                    item.gate_in_status < 2
                                                        ? 'btn-secondary'
                                                        : 'btn-info'
                                                "
            data-toggle="tooltip"
            data-placement="top"
            title="Accessories Entry"
        >
            <i class="fa fa-tasks" aria-hidden="true"></i>
        </button> -->
    </div>
</template>

<script>
export default {
    name: "RollAction",
    props:['item']
}
</script>

<style scoped>

</style>
