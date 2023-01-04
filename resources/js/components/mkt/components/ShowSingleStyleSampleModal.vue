<template>
    <div class="">
        <!-- Button trigger modal -->
        <button id="style-sample-modal" hidden type="button" class="btn btn-primary" data-toggle="modal"
                data-target="#staticBackdrop"></button>

        <!-- Modal -->
        <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1"
             aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl shadow border-0" style="min-width: 1000px">
                <div class="modal-content">
                    <div class="modal-header bg-primary shadow">
                        <h5 class="modal-title text-white" id="staticBackdropLabel">DETAILS STYLE SAMPLE
                            INFORMATION</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span>Close</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="p-30">
                            <div class="row shadow">
                                <div class="col-12 col-sm-7 order-1 order-sm-0">
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>Category</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.category ? $parent.activeStyleInfo.category : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>Style Number</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.style_number ? $parent.activeStyleInfo.style_number : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>Original Style Number</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.original_style_name ? $parent.activeStyleInfo.original_style_name : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>End Customer</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.end_customer ? $parent.activeStyleInfo.end_customer : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>Description</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.description ? $parent.activeStyleInfo.description : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <div class="py-3">
                                                <span><b>Fabric Description</b></span>
                                            </div>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.fabric_price ? $parent.activeStyleInfo.fabric_description.trim() : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>Fabric Price</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.fabric_price ? '$ ' + $parent.activeStyleInfo.fabric_price + ' / Yds' : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>Mill</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.mill ? $parent.activeStyleInfo.mill : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>Fabric COO</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.fabric_coo ? $parent.activeStyleInfo.fabric_coo : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>Marketplace</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.market_place ? $parent.activeStyleInfo.market_place : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>SAM</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.sam ? $parent.activeStyleInfo.sam : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>Min Value</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.min_value ? '$ ' + $parent.activeStyleInfo.min_value : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>CM</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.cm ? '$ ' + $parent.activeStyleInfo.cm : '-'
                                          }}</span>
                                        </div>
                                    </div>
                                    <div class="row border">
                                        <div class="col-4">
                                            <span><b>FOB</b></span>
                                        </div>
                                        <div class="col-8 border-left">
                                      <span class=""> {{
                                              $parent.activeStyleInfo.fob ? '$ ' + $parent.activeStyleInfo.fob : '-'
                                          }}</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-12  col-sm-5 order-0 order-sm-1 text-center my-auto">
                                    <img role="button" @click="makeFullScreen()" id="theImage" class="image fullscreen" :src="$parent.activeStyleInfo.image"
                                         alt=""
                                         style="width: 90%">
                                </div>
                            </div>
                            <div class="row border">
                                <div style="min-width: 19.5%; background-color: #ceebee;">
                                    <div class="pl-3">
                                        <span><b>Features</b></span>
                                    </div>
                                </div>
                                <div class="border-left px-0 py-2" style="min-width: 80.5%">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item border-bottom-0 py-0"
                                            v-for="(styleInfoSampleFeature, index) in $parent.activeStyleInfo.style_info_sample_features">
                                          <span>{{
                                                  styleInfoSampleFeature.features ? styleInfoSampleFeature.features : '-'
                                              }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ShowSingleStyleSampleModal",
    data() {
        return {
            url: window.location.origin,
        }
    },
    methods: {
        makeFullScreen() {
            let divObj = document.getElementById("theImage");
            //Use the specification method before using prefixed versions
            if (divObj.requestFullscreen) {
                divObj.requestFullscreen();
            } else if (divObj.msRequestFullscreen) {
                divObj.msRequestFullscreen();
            } else if (divObj.mozRequestFullScreen) {
                divObj.mozRequestFullScreen();
            } else if (divObj.webkitRequestFullscreen) {
                divObj.webkitRequestFullscreen();
            } else {
                $.notify('Fullscreen API is not supported.', 'error');
            }

        }
    }
}
</script>

<style scoped>
span {
    font-size: 14px;
}

.col-4 {
    /*background-color: #f1f7f8;*/
    background-color: #ceebee;
}

.border-left, .list-group-item, .feature {
    background-color: #f5f4f4;
}

.image {
    max-width: 300px;
    max-height: 330px;
}


@media only screen and (max-width: 480px) {
    .modal-xl{
        max-width: 470px!important;
        min-width: 460px!important;
    }
}

@media only screen and (max-width: 900px) {
    .modal-xl{
        max-width: 850px!important;
        min-width: 780px!important;
    }
}


/*@media screen and (max-width: 1000px) {*/
/*    img {*/
/*        width: 400px !important;*/
/*    }*/
/*    .modal-xl{*/
/*        max-width: 200px!important;*/
/*    }*/
/*}*/


.fullscreen:-webkit-full-screen {
    width: auto !important;
    height: auto !important;
    margin: auto !important;
}

.fullscreen:-moz-full-screen {
    width: auto !important;
    height: auto !important;
    margin: auto !important;
}

.fullscreen:-ms-fullscreen {
    width: auto !important;
    height: auto !important;
    margin: auto !important;
}

</style>
