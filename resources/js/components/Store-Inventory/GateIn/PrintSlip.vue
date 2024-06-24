<template>
    <div>
        <button
            :disabled="
                                                    item.challan_no == null
                                                        ? true
                                                        : false
                                                "
            @click="printSlip(item)"
            type="button"
            class="btn btn-sm"
            :class="
                                                    item.challan_no == null
                                                        ? 'btn-secondary'
                                                        : 'btn-info'
                                                "
        >
            <i class="fa fa-print f-25"></i>
        </button>
    </div>
</template>

<script>
export default {
    name: "PrintSlip",
    props:['item'],
    methods: {
        printSlip() {
            let x = confirm('Are you sure, you want to GATE IN the challan having Invoice No: `' + this.item.inv_no + '`?')

            if (x) {
                this.$parent.printSlip(this.item);
            }
        }
    }
}
</script>

<style scoped>

</style>
