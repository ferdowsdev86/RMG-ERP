<template>
    <div
        id="right_modal_item"
        role="dialog"
        aria-labelledby="right_modal_item"
        class="modal right fade show"
        aria-modal="true"
        style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a
                        class="view prev_btn-job"
                        @click="$emit('hideModal')"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Back to List"
                    >
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5
                        class="modal-title right-modal-title text-center capitalize"
                        id="modal-title-right"
                    >
                        Packing View
                    </h5>
                    <button
                        type="button"
                        data-dismiss="modal"
                        aria-label="Close"
                        class="close"
                        @click="$emit('hideModal', '')"
                    >
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 10px">
                    <div class="row" v-if="loader">
                        <div class="col">
                            <div class="panel">
                                <div class="panel-body pt-5">
                                    <div class="pageload report-section-fixed">
                                        <div class="animationLoading">
                                            <div id="container-loader">
                                                <div id="one"></div>
                                                <div id="two"></div>
                                                <div id="three"></div>
                                            </div>
                                            <div id="four"></div>
                                            <div id="five"></div>
                                            <div id="six"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <div v-html="data.value"></div>
                    </div>
                </div>
            </div>
        </div>
        <v-app> </v-app>
    </div>
</template>

<script>
export default {
    name: "Packing_View",
    props: ["data"],
    data() {
        return {};
    },
    created() {
        this.loader = false;
    },
    computed: {},
    methods: {},
};
</script>

<style scoped></style>
