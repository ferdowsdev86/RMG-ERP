<template>
    <div>
        <button
            :disabled="
                                                    item.challan_no == null
                                                        ? true
                                                        : false
                                                "
            @click="$parent.printSlip(item)"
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
    props:['item']
}
</script>

<style scoped>

</style>
