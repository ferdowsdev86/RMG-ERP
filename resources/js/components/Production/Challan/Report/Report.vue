<template>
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
    <div v-else class="row">
        <div class="col">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm">
                    <thead>
                        <tr style="background: aliceblue;">
                            <th scope="col">S.L</th>
                            <th scope="col">Date</th>
                            <th scope="col">Challan&nbsp;#</th>
                            <th scope="col">Vehicle&nbsp;#</th>
                            <th scope="col">LOCK&nbsp;#</th>
                            <th scope="col">Buyer</th>
                            <th scope="col">Mode Of Shipment</th>
                            <th scope="col">Invoice&nbsp;#</th>
                            <th scope="col">Style&nbsp;#</th>
                            <th scope="col">Order&nbsp;#</th>
                            <th scope="col">Country</th>
                            <th scope="col">Color&nbsp;#</th>
                            <th scope="col">PO&nbsp;#</th>
                            <th scope="col">Shipped&nbsp;Qty</th>
                            <th scope="col">CTN&nbsp;Qty</th>
                            <th scope="col">Remarks</th>


                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="Object.values(challan_data).length == 0">

                            <td colspan="4">No Data Found!</td>

                        </tr>

                        <template v-for="(cd, ck) in challan_data">
                            <template v-if="cd.no_of_data == 0">
                                <tr>
                                    <th scope="row">{{ ck + 1 }}</th>
                                    <td style="white-space: nowrap;">
                                        {{
                                                cd.challan_date
                                        }}</td>
                                    <td>{{ cd.challan_no }}</td>
                                    <td>{{ cd.vehicle_no }}</td>
                                    <td>{{ cd.lock_no }}</td>
                                    <td>{{ cd.b_shortname }}</td>
                                    <td>{{ cd.shipping_mode_name }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>




                            </template>
                            <template v-else>
                                <template v-for="(ch_d, ch_k) in cd.child_data">

                                    <tr v-if="ch_k == 0">
                                        <th :rowspan="cd.no_of_data" scope="row">{{ ck + 1 }}
                                        </th>
                                        <td :rowspan="cd.no_of_data" style="white-space: nowrap;">
                                            {{
                                                    cd.challan_date
                                            }} </td>
                                        <td :rowspan="cd.no_of_data"> {{ cd.challan_no }} </td>
                                        <td :rowspan="cd.no_of_data"> {{ cd.vehicle_no }} </td>
                                        <td :rowspan="cd.no_of_data"> {{ cd.lock_no }} </td>
                                        <td :rowspan="cd.no_of_data"> {{ cd.b_shortname }} </td>
                                        <td :rowspan="cd.no_of_data"> {{ cd.shipping_mode_name }} </td>

                                        <td> {{ ch_d.invoice }} </td>
                                        <td> {{ ch_d.stl_no }} </td>
                                        <td> {{ ch_d.order_code }} </td>
                                        <td> {{ ch_d.cnt_name }} </td>
                                        <td> {{ ch_d.clr_name }} </td>
                                        <td> {{ ch_d.po_no }} </td>
                                        <td> {{ ch_d.shift_qty }} </td>
                                        <td> {{ ch_d.carton_qty }} </td>
                                        <td> {{ ch_d.remarks }} </td>

                                    </tr>
                                    <tr v-else>
                                        <td> {{ ch_d.invoice }} </td>
                                        <td> {{ ch_d.stl_no }} </td>
                                        <td> {{ ch_d.order_code }} </td>
                                        <td> {{ ch_d.cnt_name }} </td>
                                        <td> {{ ch_d.clr_name }} </td>
                                        <td> {{ ch_d.po_no }} </td>
                                        <td> {{ ch_d.shift_qty }} </td>
                                        <td> {{ ch_d.carton_qty }} </td>
                                        <td> {{ ch_d.remarks }} </td>
                                    </tr>

                                </template>
                            </template>

                        </template>





                        <!-- <tr v-for="(cd, ck) in this.challan_data">
                            <th :rowspan="cd.no_of_data == 0 ? 1 : cd.no_of_data" scope="row">{{ ck + 1 }}</th>
                            <td :rowspan="cd.no_of_data == 0 ? 1 : cd.no_of_data" style="white-space: nowrap;">{{
                                    cd.challan_date
                            }}</td>
                            <td :rowspan="cd.no_of_data == 0 ? 1 : cd.no_of_data">{{ cd.challan_no }}</td>
                            <td :rowspan="cd.no_of_data == 0 ? 1 : cd.no_of_data">{{ cd.vehicle_no }}</td>
                            <td :rowspan="cd.no_of_data == 0 ? 1 : cd.no_of_data">{{ cd.b_shortname }}</td>

                           


                            <td>{{ cd.child_data }}</td>
                            <td>{{ cd }}</td>



                        </tr> -->
                    </tbody>
                </table>
            </div>



        </div>

    </div>

</template>
<script>




export default {
    name: "Report",
    data() {
        return {
            base_url: window.location.origin,

        };
    },
    props: ["challan_data", 'loader'],


    methods: {

    },
    mounted() {
        console.log(this.challan_data, typeof this.challan_data);
    },
};

</script>
<style scoped>

</style>
