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
                                                    aria-selected="false" @click="step = 2;">Accessories Entry</a>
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
                                                aria-labelledby="pills-profile-tab">...</div>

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

            }

        },

    },
};
</script>

<style scoped>
.add-more-icon {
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
}
</style>
