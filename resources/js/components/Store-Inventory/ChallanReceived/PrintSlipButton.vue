<template>
    <div>
        <button
            @click="$parent.$parent.printSlip(item)"
            type="button"
            class="btn btn-sm btn-info"
        >
            <i class="fa fa-print" aria-hidden="true"></i>
        </button>
    </div>
</template>

<script>
export default {
    name: "PrintSlipButton",
    props:['item']
}
</script>

<style scoped>

</style>
