<template>
    <div>
        <a
            v-if="item.status == 0"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Initial Stage"
            data-original-title="Initial Stage"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="las la-exclamation-triangle text-yellow f-25"></i>
        </a>

        <a
            v-if="item.status == 6"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Pending For Approval"
            data-original-title="Pending For Approval"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="las la-exclamation-triangle text-yellow f-25"></i>
        </a>
        <a
            v-if="item.status == 7"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Approval Cancel"
            data-original-title="Approval Cancel"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="las la-times-circle text-red f-25"></i>
        </a>
        <a
            v-if="item.status == 8"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Pending for grir pass"
            data-original-title="Pending for grir pass"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="las la-exclamation-triangle text-yellow f-25"></i>
        </a>
        <a
            v-if="item.status == 9"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Grir pass Cancel"
            data-original-title="Grir pass Cancel"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="las la-times-circle text-red f-25"></i>
        </a>
        <a
            v-else-if="item.status==2"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Audit process pending"
            data-original-title="Audit pending"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="las la-exclamation-triangle text-yellow f-25"></i>
        </a>
        <a
            v-else-if="item.status==3"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Finance process pending"
            data-original-title="Finance pending"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="las la-exclamation-triangle text-yellow f-25"></i>
        </a>
        <a
            v-else-if="item.status == 4"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Audit Return Bill"
            data-original-title="Audit Return Bill"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="lar la-times-circle text-red f-25"></i>
        </a>
        <a
            v-else-if="item.status == 5"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Finance Return Bill"
            data-original-title="Finance Return Bill"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="lar la-times-circle text-red f-25"></i>
        </a>
        <a
            v-else-if="item.status == 1"
            class="iq-waves-effect"
            data-toggle="tooltip"
            data-placement="top"
            title="Completed"
            data-original-title="Completed"
            @click="$parent.billReceiveHistory(item)"
        >
            <i class="las la-check-circle text-green f-25"></i>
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
