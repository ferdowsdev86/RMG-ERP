<template>
    <div>
        <h3>
            <span v-if="this.value === '1'" class="badge badge-success">Pass</span>
            <span v-else-if="this.value === '2'" class="badge badge-danger">Fail</span>
        </h3>
    </div>
</template>

<script>
export default {
    name: "ChallanReceiveStatus",
    props:['value'],
    mounted() {

    }
}
</script>

<style scoped>

</style>
