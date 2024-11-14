<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body color-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                    />
                </div>
            </div>
        </div>
        <div class="modal fade" id="color-edit-modal" tabindex="-1" role="dialog"
            aria-labelledby="color-edit-modal" aria-hidden="true" data-backdrop="false">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                            title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="modal-title-right">Color Edit</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form @submit.prevent="updateColor">
                            <input type="hidden" v-model="fields.id">
                            
                            <div class="form-group">
                                <label for="mainReference">Main Reference</label>
                                <input type="text" v-model="fields.mainReference" class="form-control" id="mainReference" required>
                            </div>

                            <div class="form-group">
                                <label for="secondReference">Second Reference</label>
                                <input type="text" v-model="fields.secondReference" class="form-control" id="secondReference" required>
                            </div>

                            <div class="form-group">
                                <label for="additionalReference">Additional Reference</label>
                                <input type="text" v-model="fields.additionalReference" class="form-control" id="additionalReference">
                            </div>

                            <div class="form-group">
                                <label for="tapeColor">Tape Color</label>
                                <select v-model="fields.tapeColor" class="form-control" id="tapeColor">
                                    <option v-for="(label, value) in tapeColors" :key="value" :value="value">{{ label }}</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="article">Article</label>
                                <select v-model="fields.article" class="form-control" id="article">
                                    <option v-for="(label, value) in articles" :key="value" :value="value">{{ label }}</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success mt-3 text-white">Save</button>
                            <button type="button" class="btn btn-secondary mt-3 text-white" data-dismiss="modal" aria-label="Close">Cancel</button>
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
    name: "colorList",
    components: {
        DataTable
    },
    data() {
        return {
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            dataUrl: "/merch/setup/colors-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Main Reference",
                    type: "text",
                    key: "clr_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Second Reference",
                    type: "text",
                    key: "clr_code",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Additional Reference",
                    type: "text",
                    key: "clr_addt_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Tape Color",
                    type: "text",
                    key: "tape_clr_id",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Article",
                    type: "text",
                    key: "article",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Action",
                    type: "custom-link",
                    key: "actions",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: row => '<button type="button" class="btn btn-primary btn-sm"><i class="ace-icon fa fa-pencil bigger-120 text-white"></i></button>',
                    icon: row => 'ace-icon fa fa-pencil bigger-120',
                    action: row => this.editSupplierShade(row),
                },
            ],
            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },
            unitList: [],
            viewMenu: false,
            top: '0px',
            left: '0px',
            dialog: false,
            fields: {
                id: null,
                mainReference: "",
                secondReference: "",
                additionalReference: "",
                tapeColor: null,
                article: null
            },
            tapeColors: {
                1: 'Red',
                2: 'Green',
                3: 'Blue'
            },
            articles: {
                101: 'Article 101',
                102: 'Article 102',
                103: 'Article 103'
            }
        };
    },
    created() { },
    computed: { },
    methods: {
        editSupplierShade(row) {
            this.fields.id = row.clr_id;
            this.fields.mainReference = row.clr_name;
            this.fields.secondReference = row.clr_code;
            this.fields.additionalReference = row.clr_addt_name;
            this.fields.tapeColor = row.tape_clr_id;
            this.fields.article = row.article;
            $('#color-edit-modal').modal('show');
        },
        updateColor() {
            axios.post('/merch/setup/item_update-ajax', {
                clr_id: this.fields.id,
                main_reference: this.fields.mainReference,
                second_reference: this.fields.secondReference,
                additional_reference: this.fields.additionalReference,
                tape_color: this.fields.tapeColor,
                march_article: this.fields.article
            })
            .then(response => {
                $.notify(response.data.msg, response.data.type);
                if (response.data.type === 'success') {
                    $('#color-edit-modal').modal('show');
                }
            })
            .catch(error => {
                if (error.response && error.response.data.errors) {
                    Object.values(error.response.data.errors).forEach(errorMsg => {
                        $.notify( errorMsg, 'error');
                    });
                } else {
                    console.error(error);
                }
            });
        }
    }
};
</script>
<style>
    .color-list .col-sm-12.col-md-12 {
        padding-top: 0px;
    }
</style>