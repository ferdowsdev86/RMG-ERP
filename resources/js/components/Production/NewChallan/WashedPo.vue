<template>
    <div>
        <div id="po-modal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                    class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll; z-index:1056" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg fixed-modal">
                <div class="modal-content">
                    <div class="modal-header pb-0">
                        <div class="col-md-5 d-flex pt-0">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Challan List">
                            <i class="las la-chevron-right"></i>
                        </a>
                            <h4 class="modal-title text-primary ml-2">Size Segregation</h4>
                        </div>
                        <div class="col-md-7">
                            
                        </div>

                    </div>
                    <div class="modal-body" style="padding: 0px 5px;position: relative;">
                        <div class="container-fluid">
                            <div class="col-md-12 pt-3" style="padding-bottom: 60px;">
                                <div class="row">
                                </div>

                                <div class="w-100 table-responsive mt-4" style="height: 500px;">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th colspan="2">&nbsp;</th>
                                                <th><input type="text" v-model="fields.style" placeholder="Please enter style"></th>
                                                <th><input type="text" v-model="fields.order" placeholder="Please enter order"></th>
                                                <th><input type="text" v-model="fields.po" placeholder="Please enter po"></th>
                                                <th><input type="text" v-model="fields.color" placeholder="Please enter color"></th>
                                                <th><button class="btn btn-sm btn-primary" @click="getWashedGarmentsPo">Search</button></th>
                                            </tr>
                                            <tr>
                                                <th>&nbsp;</th>
                                                <th>Serial</th>
                                                <th>Style</th>
                                                <th>Order</th>
                                                <th>PO</th>
                                                <th>Color</th>
                                                <th>PO Qty</th>
                                                <!-- <th>Check</th> -->
                                                <!-- <th>Size</th>
                                                <th>Size Qty.</th> -->
                                                <!-- <th>Line</th>
                                                <th>Prodtion Qty.</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12"  style=" position: fixed;bottom: 0;left: 0;width: 100%;text-align: right;background: white;">
                                <button @click="$parent.washedPoModal = false" type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2">
                                    <i class="fa fa-times-circle"></i> Close
                                </button>
                                <button type="button" class="btn btn-primary btn-sm text-white">
                                    <i class="fa fa-check-circle"></i> Done
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>