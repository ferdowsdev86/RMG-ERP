<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pi-list">
                <div class="panel">
                    <div class="panel-body">
                        <DataTable
                            :dataUrl="dataUrl"
                            :columns="columns"
                            ref="inside"
                            :exports="exports"
                            @clicked="handleClickConsumption"
                        />
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade apps-modal unlock-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
          <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content" style="height:auto;width: 45%;left: 15%; background: #fff;border-radius: 10px;min-height: 100px;">
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                  <div class="content-area p-2">
                        <div class="text-center">
                            <h5 class="font-weight-bold">Style: {{ row_data?.stl_no }}</h5>
                        </div>
                        <hr>
                        <p>Style Costing Consumption: {{ row_data?.costing_consumption }}</p>

                        <div class="form-group has-float-label">
                            <input type="text" class="form-control" id="consumption" placeholder="Costing Consumption" v-model="style_consumption" autocomplete="off" />
                            <label for="consumption" >Consumption </label>
                        </div>
                        <hr>
                        <div class="submit-invoice invoice-save-btn text-center">
                            <button type="button" onclick="$('.unlock-modal').modal('hide');" class="btn btn-sm btn-outline-danger mr-3"> <i class="lar la-times-circle"></i> Cancel</button>
                            <button type="button" @click="updateConsumption" class="btn btn-sm btn-outline-success"> <i class="las la-check-circle"></i> Update</button>
                        </div>

                    </form>
                  </div>

              </div>
          </div>
        </div>
    </div>
</template>
<script>
import DataTable from '../../DataTable.vue';
export default {
    name: "CadBulkConsumption",
    components: {
        DataTable
    },
    props: [
        'unit_list',
        'buyer_list',
        'brand_list',
        'season_list'
    ],
    data() {
        return {
            base_url: window.location.origin,
            row_data: null,
            style_consumption: null,
            loader: false,
            dialog: false,
            btnDisable: false,
            btnLoader: false,
            modalType:'Add',
            modalTitle:'',
            selectedOrderID:'',
            fields: {sizes:[],bulk_consumption:''},
            dataUrl: "/production/cad-style-costing-consumption-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: false,
                    textAlign: 'center'
                },
                {
                    title: "Res. IE Unit",
                    type: "select",
                    options: [],
                    key: "ie_unit_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '100px',
                    render: row => row.ie_unit_id ? this.unit_list[row.ie_unit_id]?.hr_unit_short_name : null
                },
                {
                    title: "Type",
                    type: "text",
                    key: "stl_type",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '80px',
                },
                {
                    title: "Style",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                },
                {
                    title: "Style Ref 2",
                    type: "text",
                    key: "stl_product_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                },
                {
                    title: "Buyer",
                    type: "select",
                    options: [],
                    key: "mr_buyer_b_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.buyer_list[row.mr_buyer_b_id]?.b_name
                },
                {
                    title: "Brand",
                    type: "select",
                    options: [],
                    key: "mr_brand_br_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.brand_list[row.mr_brand_br_id]?.br_name
                },
                {
                    title: "Season",
                    type: "select",
                    options: [],
                    key: "mr_season_se_id",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '100px',
                    render: row => this.season_list[row.mr_season_se_id]?.se_name
                },
                {
                    title: "Consumption",
                    type: "text",
                    key: "costing_consumption",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '90px',
                },
                
                {
                    title: "Product",
                    type: "text",
                    key: "product_type",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '80px',
                },{
                    title: "Garments",
                    type: "text",
                    key: "garment_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '80px',
                },
                {
                    title: "Year",
                    type: "text",
                    key: "stl_year",
                    isVisible: true,
                    isFilter: true,
                    orderable: false,
                    textAlign: 'center',
                    width: '80px',
                },
                {
                    title: "SMV",
                    type: "text",
                    key: "stl_smv",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '80px',
                },
                {
                    title: "Status",
                    type: "custom-click",
                    key: "status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '90px',
                    render: this.renderStatus,
                    stickyRight: true,
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            viewMenu: false,
            top: '0px',
            left: '0px',
            index:''

        };
    },
    created() {
        const unitOptions = Object.values(this.unit_list).map((item) => ({ value: item.hr_unit_id, label: item.hr_unit_short_name }));
        const buyerOptions = Object.values(this.buyer_list).map((item) => ({ value: item.b_id, label: item.b_name }));
        const brandOptions = Object.values(this.brand_list).map((item) => ({ value: item.br_id, label: item.br_name }));
        const seasonOptions = Object.values(this.season_list).map((item) => ({ value: item.se_id, label: item.se_name }));
        const unitColumn = this.columns.find(column => column.key === 'ie_unit_id');
        const buyerUnitColumn = this.columns.find(column => column.key === 'mr_buyer_b_id');
        const brandUnitColumn = this.columns.find(column => column.key === 'mr_brand_br_id');
        const seasonUnitColumn = this.columns.find(column => column.key === 'mr_season_se_id');
        if (unitColumn) {
            unitColumn.options = unitOptions;
        }
        
        if (buyerUnitColumn) {
            buyerUnitColumn.options = buyerOptions;
        }
        if (brandUnitColumn) {
            brandUnitColumn.options = brandOptions;
        }
        if (seasonUnitColumn) {
            seasonUnitColumn.options = seasonOptions;
        }
    },
    computed: {
        avgBulkConumption()
        {
            const total = this.fields.colors.filter(item => parseFloat(item.bulk_consumption) > 0).length;
            if(total > 0)
            {
                let total_clr_qty = 0, total_fab_qty = 0;
                this.fields.colors.filter(item => parseFloat(item.bulk_consumption) > 0).forEach(color => {
                    let clr_qty = parseInt(color.sizes.reduce((total,{size_order_qty}) => parseInt(total) + parseInt(size_order_qty||0),0));
                    total_clr_qty += parseInt(clr_qty);
                    total_fab_qty += parseInt(Math.round(parseInt(clr_qty) * parseFloat(color.bulk_consumption||0)));
                });
                console.log(total_clr_qty,total_fab_qty);

                this.fields.bulk_consumption = parseInt(total_fab_qty) > 0 && parseInt(total_clr_qty) > 0 ? (parseInt(total_fab_qty)/parseInt(total_clr_qty)).toFixed(3) : 0;
                return this.fields.bulk_consumption;
            }
            return 0;
        }
    },
    methods: {
        renderStatus(row) {
            if (row?.costing_consumption?.length > 0) {
                return `<a class="tooltip-container">
                    <span class="badge badge-success">Complete</span>
                </a>`
            } else {
                return `<a class="tooltip-container">
                    <span class="badge badge-warning">Pending</span>
                </a>`
            }
        },
        handleClickConsumption(row) {
            console.log(row)
            this.style_consumption = null;
            this.row_data = row;
            $("#operationModal").modal('show')
        },
        async updateConsumption()
        {
            $('.app-loader').show();
            await axios
                .post(`/production/cad-style-costing-consumption-update`,{stl_id: this.row_data.stl_id, costing_consumption: this.style_consumption})
                .then((response) => {
                    $('.app-loader').hide();
                    $.notify(response.data.message,response.data.type);
                    if(response.data.type === 'success')
                    {
                        this.row_data.costing_consumption = this.style_consumption;
                        $("#operationModal").modal('hide')
                    }
                });

        }
    }
};
</script>
<style scoped>
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
    .card {
        flex: 1 1 auto;
        margin: 10px;
    }
    #cut-table th,
        #cut-table td,
        #cut-table th b,
        #cut-table td b{font-size: 10px;}
        .floating-title{
        position: absolute;
        top: -13px;
        left: 15px;
        background: #723131;
        padding: 0px 5px;
        color: white;
        border-radius: 3px;
    }
    .modal-open .apps-modal .close {
        top: 10px;
    }
</style>
