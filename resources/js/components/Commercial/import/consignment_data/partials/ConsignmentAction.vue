<template>
    <div>
        <template>
            <center>
                <div class="btn-group">
                    <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action">
                        <i class="las la-cog icon-action action-icon-group"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-start">
                        <template v-for="(action, action_index) in value">
                        <a href="" class="dropdown-item text-left text-info">
                            <i class="la la-eye"></i> {{ action.name }}
                        </a>
                        </template>

<!--                        <a href="" class="dropdown-item text-left text-info">-->
<!--                            <i class="la la-eye"></i> {{ value.assesment_purpose.name }}-->
<!--                        </a>-->
                    </div>
                </div>
            </center>
        </template>
    </div>
</template>

<script>
export default {
    name: "ConsignmentAction",
    props:['value'],
    mounted() {
        console.log(this.value)
    }
}
</script>

<style scoped>

</style>
