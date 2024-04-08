<template>
    <div>
        <!-- <a @click="$parent.$parent.addFinalInventory(item, row_index)" data-toggle="tooltip" data-placement="top" title="" data-original-title="Add To Final Inventory">
            <i class="las la-plus-square text-yellow f-25"></i>
        </a> -->
    </div>
</template>

<script>
export default {
    name: "action",
    props:['item', 'row_index']
}
</script>

<style scoped>

</style>
