<template>
    <div class="worker-list">
        <table id="example" class="table table-striped table-bordered table-head"
               style="display: block;overflow: auto;width: 100%; height: 75vh">
            <thead class="shadow">
            <tr>
                <th width="2%">SL</th>
                <th width="20%">Image</th>
                <th width="8%">Category</th>
                <th width="5%">Style Number</th>
                <th width="5%">Original Style</th>
                <th width="3%">End Customer</th>
                <th width="8%">Description</th>
                <th width="8%">Fabric Description</th>
                <th width="2%">Fabric Price</th>
                <th width="5%">Mill</th>
                <th width="8%">Fabric COO</th>
                <!--                <th width="8%" v-if="style_info_samples.data.find(style=>style.market_place)">Marketplace</th>-->
                <th width="15%">Features</th>
                <th width="8%">SAM</th>
                <th width="8%">Min Value</th>
                <th width="8%">CM</th>
                <th width="8%">FOB</th>

            </tr>
            </thead>
            <tbody>
            <tr v-for="(styleInfoSample,index) in style_info_samples.data">
                <td width="2%">{{ index + 1 }}</td>
                <td width="20%"><img role="button" @click="showStyleSampleModal(styleInfoSample)"
                                     :src="styleInfoSample.image" width="80" height="90" alt=""></td>
                <td width="8%">{{ styleInfoSample.category ? styleInfoSample.category : '' }}</td>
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
                <td width="8%">{{ styleInfoSample.description ? styleInfoSample.description : '-' }}</td>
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
                <!--                <td width="8%" v-if="styleInfoSample.market_place">-->
                <!--                    {{ styleInfoSample.market_place ? styleInfoSample.market_place : '-' }}-->
                <!--                </td>-->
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

            </tr>
            </tbody>
        </table>
        <ShowSingleStyleSampleModal/>
    </div><!-- /.col -->
</template>

<script>
import ShowSingleStyleSampleModal from "./components/ShowSingleStyleSampleModal.vue";

export default {
    name: "StyleInfoSampleList",
    components: {ShowSingleStyleSampleModal},
    props: ['style_info_samples'],
    data() {
        return {
            url: window.location.origin,
            activeStyleInfo: {},
            threeDot: ''
        }
    },
    methods: {
        showStyleSampleModal(content) {
            this.activeStyleInfo = content;
            document.getElementById('style-sample-modal').click()
        },
        showData(style_info_sample_features) {
            return style_info_sample_features.map(style_info_sample_feature => style_info_sample_feature.features)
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
        border-top: 0!important;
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
