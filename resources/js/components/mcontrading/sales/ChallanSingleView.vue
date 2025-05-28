<template>
    <div>
        <transition name="slide">

            <div class="custom-offcanvas">
                <!-- Header -->
                <div class="offcanvas-header d-flex justify-between items-center p-3 border-bottom">
                    <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                        title="" data-original-title="Back to Report" @click="$emit('close-modal')">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 style="margin-top: 6px;margin-left: 12px;" class="offcanvas-title">Challan View
                    </h5>
                    <button type="button" class="btn btn-sm btn-primary hidden-print pull-right" @click="printReport()"
                        data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                        style="font-size: 14px;margin-left: 10px;margin-right: 10px;position:absolute; right:0;">
                        <i class="las la-print"></i>
                    </button>
                </div>
                <!-- Body -->
                <!-- Header -->
                <div v-if="pageLoader" class="panel">
                    <div class="panel-body">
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
                <div v-else class="container1 bg-white pt-0 pr-5 pl-5" id="printArea">
                    <div class="container-fluid py-3" style="margin-bottom:10px;">

                        <div class="row align-items-start">
                            <!-- Left: Logo and Purchase Order -->
                            <div class="col-sm-6 " style="width:49%; float: left;">
                                <div>
                                    <img :src="base_url + '/images/mconlogo.png'" alt="MCon Logo" style="height: 48px;"
                                        class="mb-1" />

                                </div>
                            </div>
                            <!-- Right: Company Info -->
                            <div class="col-sm-6" style="width:50%; float: left;">
                                <div class="">
                                    <!-- Vertical line using Bootstrap utility (or use a border) -->
                                    <div>
                                        <div class="fw-bold">MCon Trading Ltd.</div>
                                        <div class="small">
                                            <div><span class="text-muted">&#128222;</span> +88 096 7841 1412 (Ext. –
                                                1131)</div>
                                            <div><span class="text-primary">&#128231;</span> info@mconbd.com</div>
                                            <div><span class="text-primary">&#128279;</span> www.mconbd.com</div>
                                            <div><span class="text-primary">&#128205;</span> M-19 & M-14, Section–14,
                                                Mirpur, Dhaka–1216, Bangladesh.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h4 style="marging-top:10px; text-align:center; font-weight:600">Delivery Challan</h4>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Challan No.: </strong>{{`MTL-${challan.challan_code}`.toUpperCase()}}</p>
                            <p class="mb-1"><strong>Challan Date: </strong> {{ challan.challan_date }}</p> 
                            <p class="mb-1"><strong>PO No :</strong> {{ challan.po_code }}</p> 
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Customer Name: </strong>{{`MTL-${challan.challan_code}`.toUpperCase()}}</p>
                            <p class="mb-1"><strong>Delivery Address: </strong>{{ challan.delivery_address }}</p>
                        </div>
                    </div>
                    
                    <table class="table table-bordered align-middle mt-3 w-100" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%; background: #e4e4e4; border: 1px solid #ccc;">
                                    SL</th>
                                <th class="text-center"
                                    style="width: 10%; background: #e4e4e4; border: 1px solid #ccc;">
                                    Category</th>
                                <th style="width: 35%; background: #e4e4e4; border: 1px solid #ccc;">Item
                                    Description</th>
                                <th class="text-center"
                                    style="width: 10%; background: #e4e4e4; border: 1px solid #ccc;">Unit
                                </th>
                                <th class="text-center"
                                    style="width: 10%; background: #e4e4e4; border: 1px solid #ccc;">Qty
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, k) in challan_details">
                                <td class="text-center">{{ ++k }}</td>
                                <td class="text-center">{{ item.category_name }}</td>
                                <td>{{ item.product_name }}</td>
                                <td class="text-center">{{ item.unit_name }}</td>
                                <td class="text-right">{{ item.ch_qty }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="mt-3"><strong>Remarks: {{ challan.remarks }}</strong> </div>

                    <div class="row mt-5">
                        <div class="col-md-4 text-center">
                            <div class="border-top border-dark d-inline-block" style="width: 150px;">
                            </div>
                            <p class="mt-2 mb-0">Receive By</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="border-top border-dark d-inline-block" style="width: 150px;">
                            </div>
                            <p class="mt-2 mb-0">Check By</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="border-top border-dark d-inline-block" style="width: 150px;">
                            </div>
                            <p class="mt-2 mb-0">Authorised By</p>
                        </div>
                    </div>
                    <div class="text-right mt-5">
                        <strong>Challan Issued by {{ challan.created_by }}</strong>
                    </div>
                </div>

            </div>
        </transition>
    </div>
</template>
<script>
import { http } from "@/http";
export default {
    name: "ChallanSingleView",
    components: {

    },
    data() {
        return {
            base_url: window.location.origin,
            pageLoader: false,
            challan_details: []
        };
    },
    props: ['challan'],

    created() {
        this.previewChallanData();
    },
    computed: {},
    methods: {
        previewChallanData() {
            this.pageLoader = true;
            axios.get(this.base_url + '/mcontrading/sales/challan/' + this.challan.id)
                .then(res => {
                    if (res.data.type == 'success') {
                        this.challan_details = res.data.values;
                        this.pageLoader = false;
                    } else {
                        $.notify(res.data.message, res.data.type);
                    }
                })
                .catch(err => {
                    console.log(err);
                });
        },
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/production/bundle_slip2.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        }
    }
};
</script>
<style>
.color-list .col-sm-12.col-md-12 {
    padding-top: 0px;
}

/* Slide from right */
.slide-enter-active,
.slide-leave-active {
    transition: transform 0.3s ease;
}

.slide-enter-from,
.slide-leave-to {
    transform: translateX(100%);
}

.slide-enter-to,
.slide-leave-from {
    transform: translateX(0);
}

/* Optional styling for offcanvas */
.custom-offcanvas {
    position: fixed;
    top: 0;
    right: 0;
    height: 100%;
    width: 70%;
    background: #fff;
    z-index: 1050;
    box-shadow: -2px 0 5px rgba(0, 0, 0, 0.3);
    overflow-y: auto;
}
</style>
