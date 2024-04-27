<template>
    <div>
        <a class="btn btn-sm btn-warning" v-if="parseInt(item.status) === 0" @click="$parent.billReceiveHistory(item)">Pending</a>
        <a class="btn btn-sm btn-danger" v-else-if="parseInt(item.status) === 2" @click="$parent.billReceiveHistory(item)"> Rejected</a>
        <a class="btn btn-sm btn-danger" v-else-if="parseInt(item.status) === 4" @click="$parent.billReceiveHistory(item)"> Rejected By Merchandiser</a>
        <a class="btn btn-sm btn-danger" v-else-if="parseInt(item.status) === 6" @click="$parent.billReceiveHistory(item)"> Rejected By  Audit</a>
        <a class="btn btn-sm btn-danger" v-else-if="parseInt(item.status) === 8" @click="$parent.billReceiveHistory(item)"> Rejected By  Finance</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 9" @click="$parent.billReceiveHistory(item)"> Sent For Settlement</a>
        <a class="btn btn-sm btn-danger" v-else-if="parseInt(item.status) === 12" @click="$parent.billReceiveHistory(item)"> Rejected By Bill Reviewer</a>
        <a class="btn btn-sm btn-danger" v-else-if="parseInt(item.status) === 15" @click="$parent.billReceiveHistory(item)"> Rejected By Finance Reviewer</a>

        <a class="btn btn-sm btn-danger" v-else-if="parseInt(item.status) === 18" @click="$parent.billReceiveHistory(item)"> Rejected By Re Approver</a>
        <a class="btn btn-sm btn-danger" v-else-if="parseInt(item.status) === 20" @click="$parent.billReceiveHistory(item)"> Rejected By Management</a>
        <a class="btn btn-sm btn-danger" v-else-if="parseInt(item.status) === 23" @click="$parent.billReceiveHistory(item)"> Rejected By Final Approver</a>

        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 17" @click="$parent.billReceiveHistory(item)">Sent To Re Approver</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 19" @click="$parent.billReceiveHistory(item)">Sent To Management Approver</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 21" @click="$parent.billReceiveHistory(item)">Sent To Final Approver</a>
        <a class="btn btn-sm btn-success" v-else-if="parseInt(item.status) === 22" @click="$parent.billReceiveHistory(item)">Final Approver Approved</a>

        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 1" @click="$parent.billReceiveHistory(item)">Sent For Approval</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 3" @click="$parent.billReceiveHistory(item)">Sent To Merchandiser</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 5" @click="$parent.billReceiveHistory(item)">Sent To Audit</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 7" @click="$parent.billReceiveHistory(item)">Sent To Finance</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 10" @click="$parent.billReceiveHistory(item)">Sent For Review</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 11" @click="$parent.billReceiveHistory(item)">Reviewer Approved</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 13" @click="$parent.billReceiveHistory(item)">Sent For Audit Reviewer</a>
        <a class="btn btn-sm btn-primary" v-else-if="parseInt(item.status) === 14" @click="$parent.billReceiveHistory(item)">Finance Reviewer Approved</a>
        <a class="btn btn-sm btn-success" v-else-if="parseInt(item.status) === 16" @click="$parent.billReceiveHistory(item)">
            <i class="fa fa-check-circle"></i>
        </a>
    </div>
</template>

<script>
export default {
    name: "StatusComponent",
    props : ['item','']
}
</script>

<style scoped>

</style>
