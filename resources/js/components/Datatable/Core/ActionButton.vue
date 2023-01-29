<template>
    <div>
        <template v-if="Object.keys(value).length > 1">
            <center>
                <div class="btn-group">
                    <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action">
                        <i class="las la-cog icon-action action-icon-group"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" :id="'action-dropdown-'+row_index" x-placement="bottom-start">
                        <template v-for="(action, action_name) in Object.keys(value)">
                            <template v-if="action === 'show'">
                                <a :href="value[action]" class="dropdown-item text-left text-info">
                                    <i class="la la-eye"></i> Show
                                </a>
                            </template>
                            <template v-else-if="action === 'edit'">
                                <a :href="value[action]" class="dropdown-item text-left text-primary">
                                    <i class="las la-pencil-alt"></i> Edit
                                </a>
                            </template>
                            <template v-else-if="action === 'delete'">
                                <a :href="value[action]" class="dropdown-item text-left text-danger">
                                    <i class="la la-trash"></i> Delete
                                </a>
                            </template>
                        </template>
                    </div>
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
    name: "ActionButton",
    props:["value", "row_index"],
    mounted() {

    },
}
</script>

<style scoped>

</style>
