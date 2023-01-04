<template>
    <div class="worker-list " style="">
        <!--        <table id="example" class="table table-striped table-bordered table-head"
                       style="display: block;overflow: auto;width: 100%; height: 75vh">
                    <thead class="shadow">
                    <tr>
                        <th width="2%">SL</th>
                        <th width="20%">Image</th>
                        <th width="8%">Category</th>
                        <th width="5%">Style Number</th>
                        <th width="5%">Original Style Number</th>
                        <th width="3%">End Customer</th>
                        <th width="8%">Description</th>
                        <th width="8%">Fabric Description</th>
                        <th width="2%">Fabric Price</th>
                        <th width="5%">Mill</th>
                        <th width="8%">Fabric COO</th>
                        &lt;!&ndash;                <th width="8%" v-if="styleInfoSamples.data.find(style=>style.market_place)">Marketplace</th>&ndash;&gt;
                        <th width="15%">Features</th>
                        <th width="8%">SAM</th>
                        <th width="8%">Min Value</th>
                        <th width="8%">CM</th>
                        <th width="8%">FOB</th>
                        <th width="8%">Action</th>

                    </tr>
                    </thead>
                    <tbody>
                    <tr v-if="styleInfoSamples.length" v-for="(styleInfoSample,index) in styleInfoSamples">
                        <td width="2%">{{ index + 1 }}</td>
                        <td width="20%"><img role="button" @click="showStyleSampleModal(styleInfoSample)"
                                             :src="styleInfoSample.image" width="80" height="90" alt=""></td>
                        <td width="8%">{{
                            styleInfoSample.category ?
                            (styleInfoSample.category.length > 5 ?
                            styleInfoSample.category.substring(0, 5) : styleInfoSample.category)
                            : ''
                            }}
                            <span v-if="styleInfoSample.category.length > 5" class="three-dot">...</span></td>
                        <td width="5%">{{ styleInfoSample.style_number ? styleInfoSample.style_number : '-' }}</td>
                        <td width="5%">{{
                            styleInfoSample.original_style_name ? styleInfoSample.original_style_name : '-'
                            }}
                        </td>
                        <td width="3%" data-toggle="tooltip" data-placement="bottom"
                            :title="styleInfoSample.end_customer">{{
                            styleInfoSample.end_customer ? (styleInfoSample.end_customer.length > 5 ?
                            styleInfoSample.end_customer.substring(0, 5) : styleInfoSample.end_customer) : '-'
                            }}
                            <span v-if="styleInfoSample.end_customer.length > 5" class="three-dot">...</span></td>
                        <td width="8%" data-toggle="tooltip" data-placement="bottom"
                            :title="styleInfoSample.description">
                            {{
                            styleInfoSample.description ? (styleInfoSample.description.length > 5 ?
                            styleInfoSample.description.substring(0, 5) : styleInfoSample.description) : '-'
                            }}
                            <span v-if="styleInfoSample.description.length > 5" class="three-dot">...</span>
                        </td>
                        <td width="8%" data-toggle="tooltip" data-placement="bottom"
                            :title="styleInfoSample.fabric_description">{{
                            styleInfoSample.fabric_description ?
                            (styleInfoSample.fabric_description.length > 8 ?
                            styleInfoSample.fabric_description.substring(0, 8) : styleInfoSample.fabric_description) : '-'
                            }}
                            <span v-if="styleInfoSample.fabric_description.length > 8" class="three-dot">...</span>
                        </td>
                        <td width="2%">{{ styleInfoSample.fabric_price ? styleInfoSample.fabric_price : '-' }}</td>
                        <td width="5%">{{ styleInfoSample.mill ? styleInfoSample.mill : '-' }}</td>
                        <td width="8%">{{ styleInfoSample.fabric_coo ? styleInfoSample.fabric_coo : '-' }}</td>
                        &lt;!&ndash;                <td width="8%" v-if="styleInfoSample.market_place">&ndash;&gt;
                        &lt;!&ndash;                    {{ styleInfoSample.market_place ? styleInfoSample.market_place : '-' }}&ndash;&gt;
                        &lt;!&ndash;                </td>&ndash;&gt;
                        <td width="15%" data-toggle="tooltip" data-placement="bottom"
                            :title="showData(styleInfoSample.style_info_sample_features)">
                            {{
                            styleInfoSample.style_info_sample_features[0].features.length > 6 ?
                            styleInfoSample.style_info_sample_features[0].features.substring(0, 6) :
                            styleInfoSample.style_info_sample_features[0].features
                            }}
                            <span v-if="styleInfoSample.style_info_sample_features[0].features.length > 6"
                                  class="three-dot">...</span>
                        </td>
                        <td width="8%">{{ styleInfoSample.sam ? styleInfoSample.sam : '-' }}</td>
                        <td width="8%">{{ styleInfoSample.min_value ? styleInfoSample.min_value : '-' }}</td>
                        <td width="8%">{{ styleInfoSample.cm ? styleInfoSample.cm : '-' }}</td>
                        <td width="8%">{{ styleInfoSample.fob ? styleInfoSample.fob : '-' }}</td>
                        <td width="8%"><i @click="deleteStyle(styleInfoSample.id)" role="button"
                                          class="fa fa-trash text-danger"></i></td>

                    </tr>
                    </tbody>
                </table>-->
        <div class="row">
            <div class="col-3">
                <label class="ml-3 font-weight-bold">Image</label>
            </div>
            <div class="col-9">
                <div class="row">
                    <div class="col-4">
                        <label class="ml-3 font-weight-bold">Style Number</label>
                    </div>
                    <div class="col-8">
                        <label class="font-weight-bold">Category</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="px-3 rounded"
             style="background-color: #eff7f8;width: 100%;max-height: 65vh;overflow-y: auto;overflow-x:hidden ">

            <div v-for="(styleInfoSample,index) in styleInfoSamples" class="card rounded shadow my-3 bordered">
                <div class="card-body row">
                    <div class="col-3 position-relative">
                        <img role="button" @click="showStyleSampleModal(styleInfoSample)"
                             :src="styleInfoSample.image" width="140" height="130" alt="">
                        <span role="button" @click="showStyleSampleUpdateModal(styleInfoSample)"
                              style="position: absolute;top: 0" v-if="attr"><i class="fa fa-edit"></i></span>
                    </div>
                    <div class="col-9">
                        <div class="row">
                            <div class="col-4">
                                <h3>{{ styleInfoSample.style_number ? styleInfoSample.style_number : '' }}</h3>
                            </div>
                            <div class="col-8">
                                <h3>{{ styleInfoSample.category ? styleInfoSample.category : '' }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <h5 v-if="!styleInfoSamples.length" class="text-muted text-center my-4">No Data Found...</h5>
        </div>

        <ShowSingleStyleSampleModal/>
        <UpdateStyleSampleImage/>
    </div><!-- /.col -->
</template>

<script>
import ShowSingleStyleSampleModal from "./components/ShowSingleStyleSampleModal.vue";
import UpdateStyleSampleImage from "./components/UpdateStyleSampleImage.vue";

export default {
    name: "StyleInfoSampleList",
    components: {UpdateStyleSampleImage, ShowSingleStyleSampleModal},
    props:['attr'],
    data() {
        return {
            url: window.location.origin,
            activeStyleInfo: {},
            // styleInfoSamples: [{image : 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Blue_Tshirt.jpg/220px-Blue_Tshirt.jpg',style_number :'8394',category : 't-shirt'}],
            styleInfoSamples: [],
            updateImage: {
                id: "",
                image: "",
            }
        }
    },
    created() {
        this.getStyleSample();
    },
    methods: {
        getStyleSample() {
            axios.get(this.url + '/mkt/style-sample/get').then(({data}) => {
                this.styleInfoSamples = data.data
            })
        },

        showStyleSampleModal(content) {
            this.activeStyleInfo = content;
            document.getElementById('style-sample-modal').click()
        },
        showStyleSampleUpdateModal(content) {
            this.updateImage.id = content.id;
            document.getElementById('update-style-sample-image-modal').click()
        },

        showData(style_info_sample_features) {
            return style_info_sample_features.map(style_info_sample_feature => style_info_sample_feature.features)
        },
        deleteStyle(id) {
            document.getElementById('loading').style.display = "block"
            axios.delete(this.url + '/mkt/style-sample/delete/' + id)
                .then(res => {
                    if (res.data.status == 200) {
                        this.getStyleSample()
                        $.notify(res.data.message, 'success');
                    }
                }).catch(error => {
                $.notify(error.response.message, 'error')
            }).finally(() => {
                    document.getElementById('loading').style.display = "none"
                }
            )
        }
    }
}
</script>

<style scoped>
table {
    position: relative;
    border-collapse: collapse;
}

th {
    background: white;
    position: fixed;
    top: 0;
    border-top: 0 !important;
    vertical-align: middle !important;
}

tr {
    text-align: center;
}

.three-dot {
    font-size: 18px;
    color: #ff9562;
}

</style>
