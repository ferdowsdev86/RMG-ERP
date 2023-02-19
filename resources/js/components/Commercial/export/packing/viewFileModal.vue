<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to BTB List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"></h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding: 10px;">
                    <iframe :src="item.path" width="100%" height="100%"></iframe>
                </div>
                <div class="modal-footer">
                    <a class=" btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="$emit('hideModal')"
                        style="color: white;"><i class="las la-times"></i> Cancel
                    </a>

                    <a :href="'/production/packing/downloadFile/' + item.id" class="btn btn-primary btn-sm" tabindex="0"
                        style="color: white;">
                        <i class="fa fa-download" aria-hidden="true"></i> Download
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Packing_File",
    data() {
        return {

        };
    },

    props: ["item"],


    created() { },
    computed: {},

};
</script>


