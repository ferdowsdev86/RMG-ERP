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
                            <span>&times;</span>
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
                                    <img class="image" :src="$parent.activeStyleInfo.image" alt=""
                                         style="width: 80%">
                                </div>
                            </div>
                            <div class="row border shadow">
                                <div class="col-12 col-sm-7">
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="py-5">
                                                <span><b>Features</b></span>
                                            </div>
                                        </div>
                                        <div class="col-8 border-left px-0 py-2">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item border-bottom-0 py-0"
                                                    v-for="(styleInfoSampleFeature, index) in $parent.activeStyleInfo.style_info_sample_features">
                                          <span>{{
                                                  styleInfoSampleFeature.features ? (index + 1) + '.  ' + styleInfoSampleFeature.features : '-'
                                              }}</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-5 feature"></div>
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
    }
}
</script>

<style lang="scss" scoped>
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

@media screen and (max-width: 480px) {
    img {
        width: 100px !important;
    }
}

</style>
