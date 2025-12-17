<template>
    <div>
        <a
            @click="$parent.$parent.openWarehouseModal(item)"
            style="color: #3490dc; cursor: pointer;"
        >
            {{ item.challan_no }}
        </a>
    </div>
</template>

<script>
export default {
    name: "SetWarehouse",
    props:["item"],
    created() {
        console.log(this.item);
    }
}
</script>

<style scoped>

</style>
