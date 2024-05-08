<template>
    <div>
        <a v-if="([0,2,4,6,8,12,15,18,20,23].includes(parseInt(item.status))) && (parseInt($parent.attributes.user_id) === parseInt(item.author_id))"
           class="btn btn-xs btn-primary text-white"
           @click="$parent.confirmBillReceive(item, index)" title="Send For Approval">
            <i class="fa fa-paper-plane-o bigger-120"></i>
        </a>
        <a v-else-if="([0,2,4,6,8,12,15,18,20,23].includes(parseInt(item.status))) && (parseInt(item.is_draft) === 1) && !item.author_id"
           class="btn btn-xs btn-primary text-white"
           @click="$parent.confirmBillReceive(item, index)" title="Send For Approval">
            <i class="fa fa-paper-plane-o bigger-120"></i>
        </a>
        <a v-if="([0,2,4,6,8,12,15,18,20,23].includes(parseInt(item.status))) && (parseInt($parent.attributes.user_id) === parseInt(item.created_by) || $parent.attributes.super_admin)"
           class="btn btn-xs btn-primary text-white"
           @click="$parent.editbillReceive(item, index)" title="Edit Bill">
            <i class="ace-icon fa fa-pencil bigger-120"></i>
        </a>
        <a  class="btn btn-xs btn-warning text-white"
           @click="$parent.viewbillReceive(item)" title="View Bill">
            <i class="ace-icon fa fa-eye bigger-120"></i>
        </a>
        <!-- <a v-if="(item.status != 1 && item.status != 2 && item.status != 3 && item.status != 6 && item.status != 8)"
           class="btn btn-xs btn-danger text-white"
           @click="$parent.deletebillReceive(item, index)">
            <i class="fa fa-trash"></i>
        </a> -->
        <!-- <a class="btn btn-xs btn-danger text-white" target="_blank" :href="'billReceive/jounal-report/'+item.id">
            <i class="fa fa-file-text"></i>
        </a> -->
        <button
            @click="item.id ?  downloadFile(item) : null"
            :disabled="!item.file_path"
            type="button" :class="!item.file_path ? 'btn-secondary' : 'btn-success'"
            class="btn btn-xs text-white article-update hidden-print" title="Download File"
        >
            <i class="ace-icon fa fa-download bigger-120"></i>
        </button>
    </div>
</template>

<script>
export default {
    name: "ActionComponent",
    props: ['item', 'index'],
    methods: {
        downloadFile(item) {
            window.open('/billReceive/zipDownload/' + item.id, '_blank');
        }
    }
}
</script>

<style scoped>

</style>
