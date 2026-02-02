<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel">
                <div class="panel-body" id="PrintArea">
                    <div class="row">
                        <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px; position: relative;">
							<img :src="master_data.hr_unit_logo"
								:alt="master_data.hr_unit_name || 'Company Logo'"
								style="max-height: 70px; position: absolute; left: 20px; top: 20px;">

                            <table class="table table-borderless">
                                <tr>
                                    <td style="text-align: center; padding-top: 0px; padding-bottom: 0px;">
                                        <h3 style="margin: 0; text-align: center; font-weight: 600;">
                                            {{ master_data.hr_unit_name }}
                                        </h3>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; padding-top: 0px; padding-bottom: 0px;">
                                        <h6
                                            style="margin: 0; text-align: center; font-weight: 600; padding-top: 0px; padding-bottom: 0px;">
                                            {{ master_data.hr_unit_address }}
                                        </h6>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; padding-top: 0px; padding-bottom: 0px;">
                                        <h6
                                            style="margin: 0; text-align: center; font-weight: 600; padding-top: 0px; padding-bottom: 0px;">
                                            Email: support@mbmdhaka.com; Tel: {{ master_data.hr_unit_telephone }}
                                        </h6>
                                    </td>
                                </tr>
                            </table>
						</div>
                    </div><!-- Header -->
                    <div class="row">
                        <div class="col-md-12" style="padding: 0px 20px;">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th>Unit</th>
                                        <td>{{ master_data.hr_unit_name }}</td>
                                        <th>Sales Contract No</th>
                                        <td>{{ master_data.lc_contract_no }}</td>
                                    </tr>
                                    <tr>
                                        <th>Buyer</th>
                                        <td>{{ master_data.b_name }}</td>
                                        <th>File No</th>
                                        <td>{{ master_data.file_no }}</td>
                                    </tr>
                                    <tr>
                                        <th>Supplier</th>
                                        <td>{{ master_data.sup_name }}</td>
                                        <th>Booking No</th>
                                        <td>{{ master_data.booking_no }}</td>
                                    </tr>
                                    <tr>
                                        <th>Style</th>
                                        <td>{{ details_data_meta_first.stl_no }}</td>
                                        <th>PI No</th>
                                        <td>{{ master_data.pi_no }}</td>
                                    </tr>
                                    <tr>
                                        <th>Season</th>
                                        <td>{{ details_data_meta_first.se_name }}</td>
                                        <th>PI Quantity</th>
                                        <td>{{ master_data.total_pi_qty }}</td>
                                    </tr>
                                    <tr>
                                        <th>Garment Qty</th>
                                        <td>{{ details_data_meta_first.order_qty }}</td>
                                        <th>PI Value</th>
                                        <td>{{ master_data.total_pi_value }}</td>
                                    </tr>
                                    <tr>
                                        <th>Garment Ex Factory</th>
                                        <td>{{ details_data_meta_first.order_delivery_date }}</td>
                                        <th>PI Date</th>
                                        <td>{{ master_data.pi_date }}</td>
                                    </tr>
                                    <tr>
                                        <th>Last Shipment Date</th>
                                        <td>{{ master_data.last_shipment_date }}</td>
                                        <th>HS Code</th>
                                        <td>{{ master_data.hs_code }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div><!-- PI Info -->
                    <div class="row">
                        <ZipperItem v-if="data.zipper_data.length > 0" :data="data.zipper_data" />
						<ThreadItem v-if="data.thread_data.length > 0" :data="data.thread_data" />
                        <OthersItem v-if="data.other_data.length > 0" :data="data.other_data" />
                    </div><!-- Grouped Data -->
                    <div class="row">
                        <div class="col-md-12" style="padding: 0px 20px;">
                            <p>(ORDER DETAILS):</p>
                        </div>
                        
                        <ZippierItemDetails v-if="data.zipper_data.length > 0" :data="data.zipper_data" :request="request" />
                        <ThreadItemDetails v-if="data.thread_data.length > 0" :data="data.thread_data" :request="request" />
                        <OtherItemDetails v-if="data.other_data.length > 0" :data="data.other_data" :request="request" />
                    </div> <!-- Orders Details -->
                    <div class="row" v-if="master_data.remarks != null">
                        <h6 class="p-3" style="font-size: 14px !important; font-weight:700 !important;">Remarks: {{ master_data.remarks }}</h6>
                    </div><!-- Order Details -->
                    <div class="row" style="padding: 0px 20px;">
                        <h4>Terms & Conditions:</h4>
                        <div v-html="terms"></div>
                    </div><!-- Terms & Conditions -->
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import ZipperItem from './ZipperItem.vue';
    import ThreadItem from './ThreadItem.vue';
    import OthersItem from './OthersItem.vue';
    import ZippierItemDetails from './ZippierItemDetails.vue';
    import ThreadItemDetails from './ThreadItemDetails.vue';
    import OtherItemDetails from './OtherItemDetails.vue';

    export default {
        name: 'NewPiViewIndex',
        props: [ 'master_data', 'details_data_meta_first', 'data', 'terms', 'request'],
        components: {
            OthersItem,
            ZipperItem,
            ThreadItem,
            ZippierItemDetails,
            ThreadItemDetails,
            OtherItemDetails
        },
        data() {
            return {

            };
        },
        created() {
            console.log(typeof(this.request))
        },
        methods: {

        }
    }
</script>

<style scoped>
    /* @media print{
        .order-d-title {
            text-align: center;
        }
    } */
</style>