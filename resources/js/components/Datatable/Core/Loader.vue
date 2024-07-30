<template>
        <tr :style="`height: ${boxHeight}`">
            <td :colspan="columns.length">
                <div class="d-flex justify-content-center">
                    <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </td>
        </tr>
</template>

<script>
export default {
    name: "loader",
    props:['columns', 'height'],
    computed: {
        boxHeight() {
            return parseInt(this.height) > 0 ? parseInt(this.height) + 'px' : 60;
        }
    }
}
</script>

<style scoped>

</style>
