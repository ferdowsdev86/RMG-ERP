<template>
    <div>
        <span class="badge badge-success" v-if="value === '1'">Active</span>
        <span class="badge badge-danger" v-else-if="value === '2'">Resign</span>
        <span class="badge badge-secondary" v-else-if="value === '3'">Terminate</span>
        <span class="badge badge-warning" v-else-if="value === '4'">Suspend</span>
        <span class="badge badge-dark" v-else-if="value === '5'">Left</span>
        <span class="badge badge-light" v-else-if="value === '6'">Maternity</span>
    </div>
</template>

<script>
export default {
    name: "Status",
    props:["value"]
}
</script>

<style scoped>

</style>
