<template>
    <div>
        <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">

            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                
                <div class="modal-content">
                    <div class="modal-header py-1">
                        <div class="col-md-2 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Challan List">
                                <i class="las la-chevron-right"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                Challan Create
                            </h5>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">&nbsp;</div>
                            <div class="col">&nbsp;</div>
                            <div class="col">
                                <button class="btn btn-sm btn-success pull-right">Select Washed Garments</button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <WashedPo v-if="washedPoModal" />
        
    </div>
</template>

<script>
    import WashedPo from './WashedPo.vue';

    export default {
        name: 'SegregationModal',
        components: { WashedPo },
        data () {
            return {
                fields: {
                    style: null,
                    order: null,
                    po: null,
                    color: null,
                },
                segregables: [],
                washedPoModal: false,
            }
        },
        methods: {
            getWashedGarmentsPo() {
                axios.get('/production/newchallan/get-washed-garments', {
                        params: this.fields
                    })
                    .then(res => {
                        console.log(res.data);
                    })
            }
        }
    }
</script>