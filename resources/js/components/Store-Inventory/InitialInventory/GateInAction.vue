<template>
    <div>
        <a
            @click="$parent.$parent.color_wise_insertion(item)"
            style="color: #3490dc;"
        >
            {{ item.gate_in_code }}
        </a>
    </div>
</template>

<script>
export default {
    name: "GateInAction",
    props:["item"]
}
</script>

<style scoped>

</style>
