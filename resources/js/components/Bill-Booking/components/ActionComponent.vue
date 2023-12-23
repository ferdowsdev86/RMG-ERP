<template>
    <div>
        <a v-if="(item.status == 0 || item.status == 4 || item.status == 5 || item.status == 7 || item.status == 9)"
           class="btn btn-xs btn-primary text-white"
           @click="$parent.confirmBillReceive(item, index)">
            <i class="fa fa-paper-plane-o bigger-120"></i>
        </a>
        <a v-if="(item.status != 1 && item.status != 2 && item.status != 3 && item.status != 6 && item.status != 8)"
           class="btn btn-xs btn-info text-white"
           @click="$parent.editbillReceive(item, index)">
            <i class="ace-icon fa fa-pencil bigger-120"></i>
        </a>
        <a  class="btn btn-xs btn-warning text-white"
           @click="$parent.viewbillReceive(item)">
            <i class="ace-icon fa fa-file-text bigger-120"></i>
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
            type="button"
            class="btn btn-xs text-white article-update btn-success hidden-print"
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
