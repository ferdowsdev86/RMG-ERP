<template>
    <div>
        <template v-if="Object.keys(value).length > 1">
            <center>
                <div class="dropdown-menu dropdown-menu-right" :id="'right-action-dropdown-'+row_index" x-placement="bottom-start">

                    <template v-for="(action, action_name) in Object.keys(value)">
                        <template v-if="action === 'show'">
                            <a :href="value[action]" class="dropdown-item btn btn-md iq-header popover-text">
                                <i class="la la-eye icon-color-edit"></i> Show
                            </a>
                        </template>
                        <template v-else-if="action === 'edit'">
                            <a :href="value[action]" class="dropdown-item btn btn-md iq-header popover-text">
                                <i class="las la-pencil-alt icon-color-edit"></i> Edit
                            </a>
                        </template>
                        <template v-else-if="action === 'delete'">
                            <a :href="value[action]" class="dropdown-item btn btn-md popover-text style-order">
                                <i class="la la-trash icon-color-edit"></i> Delete
                            </a>
                        </template>
                    </template>
                </div>
            </center>
        </template>
        <template v-else>
            <a class="btn btn-sm btn-primary">
                <i class="fa fa-edit"></i>
            </a>
        </template>
    </div>
</template>

<script>
export default {
    name: "RightButtonAction",
    props:["value", "row_index"],
    mounted() {

    },
}
</script>

<style scoped>
.dropdown-menu-right{
    position: fixed;
    z-index: 999;
    overflow: hidden;
    background: #FFF;
    border-radius: 4px;
    box-shadow: 0 1px 4px 0 #eee;
}
</style>
