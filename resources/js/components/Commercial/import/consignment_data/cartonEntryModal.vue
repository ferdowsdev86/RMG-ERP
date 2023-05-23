<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
        aria-modal="true" style="display: block">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                        data-placement="top" title="" data-original-title="Back to Consignment List">
                        <i class="las la-chevron-right"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ data.inv_no
                    }}</h5>
                    <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result content-result" id="body_result_section">
                        <form>
                            <div class="panel p-0">
                                <div class="panel-body p-0">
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
                                    <div class="container-fluid" v-else>
                                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="pills-home-tab" data-toggle="pill"
                                                    href="#pills-home" role="tab" aria-controls="pills-home"
                                                    aria-selected="true" @click="step = 1;">Initial Inventory</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="pills-profile-tab" data-toggle="pill"
                                                    href="#pills-profile" role="tab" aria-controls="pills-profile"
                                                    aria-selected="false" @click="get_accessories_entry_data();">Accessories
                                                    Entry</a>
                                            </li>

                                        </ul>
                                        <div class="tab-content" id="pills-tabContent">
                                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                                aria-labelledby="pills-home-tab">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="w-100 table-responsive">
                                                            <table class="table table-sm table-bordered table-hover"
                                                                style="display: table; margin-bottom: 0rem;">
                                                                <thead>
                                                                    <tr class="sticky-top" style="background: aliceblue;">
                                                                        <th scope="col" class="text-center">
                                                                            PI NO
                                                                        </th>
                                                                        <th scope="col" class="text-center">
                                                                            Item
                                                                        </th>
                                                                        <th scope="col" class="text-center">
                                                                            Color
                                                                        </th>
                                                                        <th scope="col" class="text-center">
                                                                            Article
                                                                        </th>
                                                                        <th scope="col" class="text-center">
                                                                            Challan Qty
                                                                        </th>

                                                                        <th scope="col" class="text-center">
                                                                            UOM
                                                                        </th>
                                                                        <th scope="col" style="width: 105px;"
                                                                            class="text-center">
                                                                            Qty
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>

                                                                    <tr v-for="(item, j) in fields.pi_data" :key="j">
                                                                        <td class="text-center">{{ item.pi_no }}
                                                                        </td>
                                                                        <td class="text-center">{{ item.item_name }}
                                                                        </td>
                                                                        <td class="text-center"> {{ item.clr_name }}
                                                                        </td>
                                                                        <td class="text-center"> {{
                                                                            item.article_name }}</td>
                                                                        <td class="text-center"> {{ item.qty }}</td>

                                                                        <td class="text-center">{{ item.pi_uom }}
                                                                        </td>
                                                                        <td
                                                                            :class="item.receive_qty ? 'table-warning' : 'table-danger'">
                                                                            <input type="text" v-model="item.receive_qty"
                                                                                class="form-control text-center bg-white"
                                                                                autocomplete="off"
                                                                                style="text-align: center;" />
                                                                        </td>
                                                                    </tr>

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                                aria-labelledby="pills-profile-tab">
                                                <div class="panel">
                                                    <div class="panel-body">
                                                        <div class="w-100 table-responsive" style="
                                                                max-height: calc(100vh - 268px);
                                                                z-index: 0;
                                                            ">
                                                            <form>
                                                                <template v-for="(item, i) in acc_data">
                                                                    <template
                                                                        v-if="item.item_name == 'Zipper' || item.item_name == 'Hidden Zipper'">

                                                                        <table
                                                                            class="table table-sm table-bordered table-hover"
                                                                            style="display: table" :key="i">
                                                                            <thead>
                                                                                <tr class="sticky-top">
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">Tape
                                                                                        Color</th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">Size
                                                                                        Measurement</th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">Teeth
                                                                                        Color</th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">
                                                                                        Puller Color</th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">Qty
                                                                                    </th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center"
                                                                                        style="width: 105px"> Receive Qty
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template
                                                                                    v-for="(d, dk) in item.size_details">
                                                                                    <tr :key="dk" class="sticky-heading-2">
                                                                                        <td colspan="7"
                                                                                            style="vertical-align: top !important;baclground:#ceebee;">
                                                                                            <span
                                                                                                v-if="item.mr_buyer_b_id === '68'">{{
                                                                                                    d.clr_name }} | {{ d.pc_nine
    }}</span> <span v-else>{{
    d.clr_name }}</span> | PI
                                                                                            NO: {{ d.tape[0].sizes[0].pi_no
                                                                                                ?? null }}</td>
                                                                                    </tr>
                                                                                    <template v-for="(t, tk) in d.tape">
                                                                                        <template
                                                                                            v-for="(s, sk) in t.sizes">
                                                                                            <tr :key="dk + '_' + tk + '_' + sk">
                                                                                                <td v-if="sk === 0"
                                                                                                    :rowspan="t.rowSpan"
                                                                                                    style="vertical-align: top !important;padding-top: 15px;">
                                                                                                    {{ t.tape_color }}
                                                                                                </td>
                                                                                                <td class="text-center">
                                                                                                    {{ s.size_length }}</td>
                                                                                                <td>{{ s.teeth_color }}</td>
                                                                                                <td>{{ s.puller_color }}</td>
                                                                                                <td class="text-center">
                                                                                                    {{ s.pi_qty }}</td>
                                                                                                <td
                                                                                                    :class="s.receive_qty ? 'table-warning' : 'table-danger'">
                                                                                                    <input type="text"
                                                                                                        class="form-control text-center bg-white"
                                                                                                        @keydown.enter="focusNext"
                                                                                                        @keydown.down="focusNext"
                                                                                                        @keydown.up="focusPrevious"
                                                                                                        style="width:100px;"
                                                                                                        v-model="s.receive_qty"
                                                                                                        :id="`receive_qty_${dk}_${tk}_${sk}`">
                                                                                                </td>
                                                                                            </tr>
                                                                                        </template>
                                                                                    </template>
                                                                                </template>

                                                                            </tbody>
                                                                        </table>
                                                                        <!-- <table class="table table-bordered table-sm" :key="i+'_'+1">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td @click="printSlip(item.acc_code)" class="text-center">
                                                                                    <barcode :value="item.acc_code" tag="svg" :options="{height: 25,width: 0.8,displayValue: false,}"></barcode>
                                                                                    <p>{{item.acc_code}}</p>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table> -->
                                                                    </template>
                                                                    <template v-else-if="item.item_name == 'Thread'">
                                                                        <table
                                                                            class="table table-sm table-bordered table-hover"
                                                                            style="display: table" :key="i">
                                                                            <thead>
                                                                                <tr class="sticky-top">
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">Color
                                                                                    </th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">Shade
                                                                                    </th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">
                                                                                        Remarks</th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">Brand
                                                                                    </th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">Tex
                                                                                    </th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center">Qty
                                                                                    </th>
                                                                                    <th scope="col"
                                                                                        class="bg-primary text-center"
                                                                                        style="width: 105px"> Receive Qty
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template
                                                                                    v-for="(d, dk) in item.size_details">
                                                                                    <template v-for="(t, tk) in d.shades">
                                                                                        <template
                                                                                            v-for="(s, sk) in t.texes">
                                                                                            <tr :key="dk + '_' + tk + '_' + sk">
                                                                                                <td v-if="sk === 0 && tk === 0"
                                                                                                    :rowspan="d.rowSpan"
                                                                                                    style="vertical-align: top !important;baclground:#ceebee;">
                                                                                                    <template
                                                                                                        v-if="d.clr_name">
                                                                                                        <span
                                                                                                            v-if="item.mr_buyer_b_id === '68'">{{
                                                                                                                d.clr_name }} |
                                                                                                            {{ d.pc_nine
                                                                                                            }}</span>
                                                                                                        <span v-else>{{
                                                                                                            d.clr_name
                                                                                                        }}</span>
                                                                                                    </template>

                                                                                                </td>
                                                                                                <td class="text-center"
                                                                                                    v-if="sk === 0"
                                                                                                    :rowspan="t.rowSpan"
                                                                                                    style="vertical-align: top !important;padding-top: 15px;">
                                                                                                    {{ t.shade_name }}
                                                                                                </td>
                                                                                                <td class="text-center"
                                                                                                    v-if="sk === 0"
                                                                                                    :rowspan="t.rowSpan"
                                                                                                    style="vertical-align: top !important;padding-top: 15px;">
                                                                                                    {{ t.remarks }}
                                                                                                </td>

                                                                                                <td class="text-center">
                                                                                                    {{ s.brand }}</td>
                                                                                                <td class="text-center">
                                                                                                    {{ s.tex_name }}
                                                                                                    ({{ s.length }}M)</td>
                                                                                                <td class="text-center">
                                                                                                    {{ s.pi_qty }}</td>
                                                                                                <td
                                                                                                    :class="s.receive_qty ? 'table-warning' : 'table-danger'">
                                                                                                    <input type="text"
                                                                                                        class="form-control text-center bg-white"
                                                                                                        @keydown.enter="focusNext"
                                                                                                        @keydown.down="focusNext"
                                                                                                        @keydown.up="focusPrevious"
                                                                                                        style="width:100px;"
                                                                                                        v-model="s.receive_qty"
                                                                                                        :id="`receive_qty_${dk}_${tk}_${sk}`">
                                                                                                </td>
                                                                                            </tr>
                                                                                        </template>
                                                                                    </template>
                                                                                </template>

                                                                            </tbody>
                                                                        </table>
                                                                        <!-- <table class="table table-bordered table-sm" :key="i+'_'+1">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td @click="printSlip(item.acc_code)" class="text-center">
                                                                                    <barcode :value="item.acc_code" tag="svg" :options="{height: 25,width: 0.8,displayValue: false,}"></barcode>
                                                                                    <p>{{item.acc_code}}</p>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table> -->
                                                                    </template>
                                                                    <template v-else>
                                                                        <template v-if="item.size_details.length">
                                                                            <table
                                                                                class="table table-sm table-bordered table-hover m-0"
                                                                                style="display: table" :key="i">
                                                                                <thead v-if="i === 0">
                                                                                    <tr class="sticky-top">
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center">
                                                                                            Item</th>
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center"
                                                                                            v-if="parseInt(item.depends_on) == 1 || parseInt(item.depends_on) == 3">
                                                                                            Color</th>
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center"
                                                                                            v-if="parseInt(item.depends_on) == 2 || parseInt(item.depends_on) == 3">
                                                                                            Size</th>
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center">
                                                                                            UOM</th>
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center">
                                                                                            Qty</th>
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center">
                                                                                            Receive Qty</th>
                                                                                        <!-- <th scope="col" class="bg-primary text-center" width="15%"> Barcode</th> -->
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr v-for="(s, sk)  in item.size_details"
                                                                                        :key="sk">
                                                                                        <td v-if="sk === 0"
                                                                                            :rowspan="item.rowSpan"
                                                                                            style="vertical-align: top !important;">
                                                                                            {{ item.item_name }}</td>
                                                                                        <td
                                                                                            v-if="parseInt(item.depends_on) == 1 || parseInt(item.depends_on) == 3">
                                                                                            <template v-if="s.clr_name">
                                                                                                <span
                                                                                                    v-if="item.mr_buyer_b_id === '68'">{{
                                                                                                        s.clr_name }} | {{
        s.pc_nine }}</span>
                                                                                                <span v-else>{{ s.clr_name
                                                                                                }}</span>
                                                                                            </template>
                                                                                        </td>
                                                                                        <td class="text-center"
                                                                                            v-if="parseInt(item.depends_on) == 2 || parseInt(item.depends_on) == 3">
                                                                                            {{ s.size_name }}</td>
                                                                                        <td class="text-center">
                                                                                            {{ s.uom_name }}</td>
                                                                                        <td class="text-center">{{ s.pi_qty }}
                                                                                        </td>
                                                                                        <td
                                                                                            :class="s.receive_qty ? 'table-warning' : 'table-danger'">
                                                                                            <input type="text"
                                                                                                class="form-control text-center bg-white"
                                                                                                @keydown.enter="focusNext"
                                                                                                @keydown.down="focusNext"
                                                                                                @keydown.up="focusPrevious"
                                                                                                v-model="s.receive_qty"
                                                                                                :id="`receive_qty_${i}`">
                                                                                        </td>
                                                                                        <!-- <td width="15%"  v-if="sk === 0" :rowspan="item.rowSpan" style="vertical-align: top !important;" @click="printSlip(item.acc_code)" class="text-center">
                                                                                        <barcode :value="item.acc_code" tag="svg" :options="{height: 25,width: 0.8,displayValue: false,}"></barcode>
                                                                                        <p>{{item.acc_code}}</p>
                                                                                    </td> -->
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </template>
                                                                        <template v-else>
                                                                            <table
                                                                                class="table table-sm table-bordered table-hover m-0"
                                                                                style="display: table" :key="i">
                                                                                <thead v-if="i === 0">
                                                                                    <tr class="sticky-top">
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center">
                                                                                            Item</th>
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center">
                                                                                            UOM</th>
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center">
                                                                                            Qty</th>
                                                                                        <th scope="col"
                                                                                            class="bg-primary text-center">
                                                                                            Receive Qty</th>
                                                                                        <!-- <th scope="col" class="bg-primary text-center" width="15%"> Barcode</th> -->
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>{{ item.item_name }}</td>
                                                                                        <td class="text-center">
                                                                                            {{ item.uom_name }}</td>
                                                                                        <td class="text-center">
                                                                                            {{ item.pi_qty }}</td>
                                                                                        <td
                                                                                            :class="item.receive_qty ? 'table-warning' : 'table-danger'">
                                                                                            <input type="text"
                                                                                                class="form-control text-center bg-white"
                                                                                                @keydown.enter="focusNext"
                                                                                                @keydown.down="focusNext"
                                                                                                @keydown.up="focusPrevious"
                                                                                                v-model="item.receive_qty"
                                                                                                :id="`receive_qty_${i}`">
                                                                                        </td>
                                                                                        <!-- <td width="15%" @click="printSlip(item.acc_code)" class="text-center">
                                                                                        <barcode :value="item.acc_code" tag="svg" :options="{height: 25,width: 0.8,displayValue: false,}"></barcode>
                                                                                        <p>{{item.acc_code}}</p>
                                                                                    </td> -->
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </template>
                                                                    </template>
                                                                </template>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">

                    <button class="btn btn-danger btn-sm mr-2" data-toggle="tooltip" data-dismiss="modal"
                        @click="$emit('hideModal')"><i class="las la-times"></i> Close
                    </button>
                    <button class="btb btn-sm btn-success mr-2" @click="save">
                        <i class="fa fa-save" v-if="!btn_loader"></i>
                        <i class="fa fa-spinner fa-spin" v-else></i> Save
                    </button>
                    <!-- <button class="btb btn-sm btn-info">

                        <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
                        Next

                    </button> -->

                </div>
            </div>
        </div>



    </div>
</template>

<script>
export default {
    name: "packing_entry",
    data() {
        return {
            data: null,
            loader: false,
            fields: {},
            step: 1,
            btn_loader: false,
            acc_data: {}
        };
    },

    props: ["row_data"],

    mounted() {
    },
    created() {
        this.data = this.row_data;
        this.get_packing_data();

    },
    computed: {

    },
    methods: {
        async get_packing_data() {
            this.loader = true;
            await axios
                .get(
                    "/commercial/import/local_chalan/carton/create",
                    {
                        params: {
                            import_id: this.data.id,
                        },
                    }
                )
                .then((response) => {
                    this.loader = false;
                    if (response.data.type === "success") {
                        console.log(response.data);
                        this.fields = response.data;

                    } else {
                        this.fields = {};
                    }
                });
        },
        async get_accessories_entry_data() {
            this.step = 2;
            this.acc_data = {};
            await axios
                .get(
                    "/commercial/import/local_chalan/get_carton_accessories_entry_data",
                    {
                        params: {
                            import_id: this.data.id,
                        },
                    }
                )
                .then((response) => {
                    this.loader = false;
                    if (response.data.type === "success") {
                        this.acc_data = response.data.items;
                    }
                });
        },
        save() {
            this.btn_loader = true;
            if (this.step == 1) {
                axios
                    .post("/commercial/import/local_chalan/carton", { pi_data: this.fields.pi_data, import_master: this.fields.import_master })
                    .then((response) => {
                        this.btn_loader = false;
                        if (response.data.type === "success") {

                        }
                        $.notify(response.data.message, response.data.type);
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            } else if (this.step == 2) {
                axios
                    .post("/commercial/import/local_chalan/carton_accessories_data_store", { data: this.acc_data, import_master: this.fields.import_master })
                    .then((response) => {
                        this.btn_loader = false;
                        if (response.data.type === "success") {

                        }
                        $.notify(response.data.message, response.data.type);
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },

    },
};
</script>

<style scoped>.add-more-icon {
    position: absolute;
    top: 35%;
    left: 3px;
    font-size: 20px;
}

.sticky-top1 {
    position: -webkit-sticky;
    position: sticky;
    top: 55px;
    z-index: 4;
    background: white;
}

.sticky-top2 {
    position: -webkit-sticky;
    position: sticky;
    top: 127px;
    z-index: 3;
    background: white;
}

.sticky-top3 {
    position: -webkit-sticky;
    position: sticky;
    top: 200px;
    z-index: 1;
}

.sticky-top4 {
    position: sticky;
    bottom: 0;
    left: 0;
    background: white;
    width: 100%;
    z-index: 2;
}

.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}

.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}</style>
