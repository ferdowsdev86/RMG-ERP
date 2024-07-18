<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                        Challan {{item.code}} View
                    </h5>
                    <v-spacer></v-spacer>
                    <button type="button" class="btn btn-sm btn-primary" @click="printFunction()" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px">
                        <i class="las la-print"></i>
                    </button>

                    <button type="button" data-dismiss="modal" aria-label="Close" class="close"
                        @click="$emit('hideModal', '')">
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
                    <div class="px-4" v-else id="printArea">
                        <div class="d-flex flex-row-reverse">
                            <div>
                                <img class="unit-logo" style="height: 80px"
                                    :src="'../../..' + $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.wash_unit_id)).hr_unit_logo"
                                    :alt="$parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.wash_unit_id)).hr_unit_short_name" />
                            </div>
                        </div>

                        <table style="display: table; line-height: 19px; font-weight: 600; font-size: 14px;width:100%;">
                            <tr>
                                <template v-if="parseInt(item.type) === 1">
                                    <td style="width: 50%;vertical-align:top;">
                                        Factory Address :<br />
                                        {{
                                                $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.wash_unit_id)).hr_unit_name
                                        }}
                                        <br />
                                        {{
                                                $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.wash_unit_id)).hr_unit_address
                                        }}
                                        <br />
                                        {{
                                                $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.wash_unit_id)).hr_unit_telephone
                                        }}
                                    </td>
                                    <td style="
                                            width: 50%;
                                            border-left: 1px solid;
                                            padding-left: 35px;vertical-align:top;
                                        ">
                                            To Address : <br />
                                            {{
                                                $parent.factories.find(factory => parseInt(factory.id) === parseInt(item.scf_id)).name
                                        }}
                                        <br />
                                        {{
                                                $parent.factories.find(factory => parseInt(factory.id) === parseInt(item.scf_id)).address
                                        }}
                                    </td>
                                </template>
                                <template v-else>
                                    <td style="
                                            width: 50%;
                                            vertical-align:top;
                                        ">

                                            From Address : <br />
                                            {{
                                                $parent.factories.find(factory => parseInt(factory.id) === parseInt(item.scf_id)).name
                                        }}
                                        <br />
                                        {{
                                                $parent.factories.find(factory => parseInt(factory.id) === parseInt(item.scf_id)).address
                                        }}

                                    </td>
                                    <td style="width: 50%;vertical-align:top;border-left: 1px solid;
                                            padding-left: 35px;">
                                        Factory Address :<br />
                                        {{
                                                $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.wash_unit_id)).hr_unit_name
                                        }}
                                        <br />
                                        {{
                                                $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.wash_unit_id)).hr_unit_address
                                        }}
                                        <br />
                                        {{
                                                $parent.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(item.wash_unit_id)).hr_unit_telephone
                                        }}
                                    </td>
                                </template>
                            </tr>
                        </table>
                        <div id="excelArea">
                            <p style="text-align: center;margin-top: 12px;font-weight: 800;font-size: large;font-size:14px;">
                                {{ parseInt(item.type) === 1 ? 'Sub Contract Wash Delivery Challan' : 'Sub Contract  Wash Received Challan' }}
                            </p>

                            <table class="table table-borderless table-sm" style="width:100%;">
                                <tr>
                                    <td>
                                       <b> Challan No :</b>
                                        {{ item.code }}
                                    </td>
                                    <td style="text-align:right;">
                                        <b>Challan Date :</b>
                                    {{ $parent.dateFormat(item.date) }}
                                    </td>
                                </tr>
                            </table>

                            <table class="table table-sm table-bordered table-hover mt-2" style="display: table" >
                                <thead>
                                    <tr style="background: aliceblue">
                                        <th scope="col" style="text-align: center;">SL</th>
                                        <th scope="col" style="text-align: center;">Buyer</th>
                                        <th scope="col" style="text-align: center;">Item</th>
                                        <th scope="col" style="text-align: center;">Style</th>
                                        <th scope="col" style="text-align: center;">Color</th>
                                        <th scope="col" style="text-align: center;">Wash Type</th>
                                        <th scope="col" style="text-align: center;">Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="7" style="text-align: center"
                                            v-if="item.po_list.length == 0">
                                            No Po Found
                                        </td>
                                    </tr>
                                    <tr v-for="(po, i) in item.po_list" :key="i">
                                        <td style="text-align: center;">{{ i + 1 }}</td>
                                        <td style="text-align: center;"> {{ po.buyer }}</td>
                                        <td style="text-align: center;">{{ po.item }}</td>
                                        <td style="text-align: center;">{{ po.style }}</td>
                                        <td style="text-align: center;">{{ po.color }}</td>
                                        <td style="text-align: center;">{{ po.wash_category }}</td>
                                        <td style="text-align: center;">{{ $parent.numberFormat(po.qty) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: right;" colspan="6"><b>Total</b></td>
                                        <td style="text-align: center;"><b>{{ $parent.numberFormat(item.total_qty) }}</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import SimplePrint from "simple-print";

export default {
    name: "SubContractWashChallanView",
    props: ["item"],
    data() {
        return {
            loader: true,
            view_data:{}
        };
    },
    created() {
        this.getData();
    },
    computed: {},
    methods: {
        async getData()
        {
            this.loader = true;
            await axios.get(`/production/sub-contract-wash-challan/${this.item.id}`)
            .then(res => {
                this.item = {...this.item,po_list:res.data.po_list,creator:res.data.creator};
                this.item.type = parseInt(this.item.type);
                this.item.wash_unit_id = parseInt(this.item.wash_unit_id);
                this.item.scf_id = parseInt(this.item.scf_id);
                this.loader = false;
            })
            .catch(err=>{
                console.log(err);
            });
        },
        printFunction() {
            this.view_type= 'print';
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/fontawesome.css",
                    base_url + "/assets/css/print/production/challanview.css",
                ],
            });
            print.render(document.getElementById("printArea"));



        },


    },
};
</script>

<style scoped>
/* table.border-none {
    border-color: transparent; */
/* } */
</style>
