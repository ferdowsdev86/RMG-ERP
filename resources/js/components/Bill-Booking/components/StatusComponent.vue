<template>
  <div>
    <span
      style="cursor: pointer"
      class="badge badge-warning"
      v-if="parseInt(item.status) === 0"
      @click="$parent.billReceiveHistory(item)"
      >Pending</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-danger"
      v-else-if="parseInt(item.status) === 2"
      @click="$parent.billReceiveHistory(item)"
    >
      Rejected</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-danger"
      v-else-if="parseInt(item.status) === 4"
      @click="$parent.billReceiveHistory(item)"
    >
      Rejected By Merchandiser</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-danger"
      v-else-if="parseInt(item.status) === 6"
      @click="$parent.billReceiveHistory(item)"
    >
      Rejected By Audit</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-danger"
      v-else-if="parseInt(item.status) === 8"
      @click="$parent.billReceiveHistory(item)"
    >
      Rejected By Finance</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 9"
      @click="$parent.billReceiveHistory(item)"
    >
      Sent For Settlement</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-danger"
      v-else-if="parseInt(item.status) === 12"
      @click="$parent.billReceiveHistory(item)"
    >
      Rejected By Bill Reviewer</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-danger"
      v-else-if="parseInt(item.status) === 15"
      @click="$parent.billReceiveHistory(item)"
    >
      Rejected By Finance Reviewer</span
    >

    <span
      style="cursor: pointer"
      class="badge badge-danger"
      v-else-if="parseInt(item.status) === 18"
      @click="$parent.billReceiveHistory(item)"
    >
      Rejected By Re Approver</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-danger"
      v-else-if="parseInt(item.status) === 20"
      @click="$parent.billReceiveHistory(item)"
    >
      Rejected By Management</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-danger"
      v-else-if="parseInt(item.status) === 23"
      @click="$parent.billReceiveHistory(item)"
    >
      Rejected By Final Approver</span
    >

    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 17"
      @click="$parent.billReceiveHistory(item)"
      >Sent To Re Approver</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 19"
      @click="$parent.billReceiveHistory(item)"
      >Sent To Management Approver</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 21"
      @click="$parent.billReceiveHistory(item)"
      >Sent To Final Approver</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-success"
      v-else-if="parseInt(item.status) === 22"
      @click="$parent.billReceiveHistory(item)"
      >Final Approver Approved</span
    >

    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 1"
      @click="$parent.billReceiveHistory(item)"
      >Sent For Approval</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 3"
      @click="$parent.billReceiveHistory(item)"
      >Sent To Merchandiser</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 5"
      @click="$parent.billReceiveHistory(item)"
      >Sent To Audit</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 7"
      @click="$parent.billReceiveHistory(item)"
      >Sent To Finance</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 10"
      @click="$parent.billReceiveHistory(item)"
      >Sent For Review</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 11"
      @click="$parent.billReceiveHistory(item)"
      >Reviewer Approved</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 13"
      @click="$parent.billReceiveHistory(item)"
      >Sent For Audit Reviewer</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-primary"
      v-else-if="parseInt(item.status) === 14"
      @click="$parent.billReceiveHistory(item)"
      >Finance Reviewer Approved</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-success"
      v-else-if="parseInt(item.status) === 16"
      @click="$parent.billReceiveHistory(item)"
    >
      Complete
    </span>

    <span
      style="cursor: pointer"
      class="badge badge-warning"
      v-else-if="parseInt(item.status) === 52"
      @click="$parent.billReceiveHistory(item)"
      >Management Pending</span
    >
    <span
      style="cursor: pointer"
      class="badge badge-warning"
      v-else-if="parseInt(item.status) === 53"
      @click="$parent.billReceiveHistory(item)"
      >Management Pending</span
    >
  </div>
</template>

<script>
export default {
  name: "StatusComponent",
  props: ["item", ""],
};
</script>

<style scoped></style>
