<template>
    <div>
        <button
            :disabled="parseInt(item.is_received) == 1 ? true : false"
            @click="receive(item)"
            type="button"
            class="btn btn-sm"
            :class="parseInt(item.is_received) == 1 ? 'btn-secondary' : 'btn-info'"
        >
        <i class="las la-sign-in-alt f-25"></i>
        <!-- <i class="fa-regular fa-arrow-right-to-bracket"></i> -->
        </button>
    </div>
</template>

<script>
export default {
    name: "TransferReceivePrintSlip",
    props:['item'],
    methods: {
        receive() {
            let x = confirm('Are you sure, you want to GATE IN the challan having Invoice No: `' + this.item.transfer_challan_no + '`?')

            if (x) {
                this.$parent.receive(this.item);
            }
        }
    }
}
</script>

<style scoped>

</style>
