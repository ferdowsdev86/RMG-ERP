<template>
    <div class="row">
        <div class="col-sm-5">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h6>Category</h6>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-12">
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <input
                                    type="text"
                                    id="category_name"
                                    placeholder="Enter Category Name"
                                    class="form-control"
                                    v-model="fields.category_name"
                                    autocomplete="off"
                                    required
                                />
                                <label for="category_name">
                                    Category Name
                                </label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group has-float-label">
                                <input
                                    type="text"
                                    id="category_remarks"
                                    placeholder="Enter Remarks Name"
                                    class="form-control"
                                    v-model="fields.category_remarks"
                                    autocomplete="off"
                                />
                                <label for="category_remarks">Remarks</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div
                                class="form-group has-required has-float-label"
                            >
                                <v-select
                                    :options="[
                                        { label: 'Active', value: 1 },
                                        { label: 'InActive', value: 0 },
                                    ]"
                                    v-model="fields.category_status"
                                    autocomplete="off"
                                    placeholder="Select Status"
                                    label="label"
                                    :reduce="(label) => label.value"
                                ></v-select>
                                <label for="status">Status</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <button class="btn btn-outline-success" @click="save">
                            <i class="fa fa-save"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-7">
            <div class="panel panel-info"></div>
        </div>
    </div>
    <!-- /.page-content -->
</template>
<script>
export default {
    name: "Category",
    data() {
        return {
            fields: {
                category_name: "",
                category_remarks: "",
                category_status: "",
            },
        };
    },

    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();
    },
    created() {
        //this.bank_account = this.bank;
        // console.log(this.bank_account);
    },

    methods: {
        save() {
            try {
                axios
                    .post("compliance-category", this.fields)

                    .then((response) => {
                        console.log(response.data);
                        if (response.data.type === "success") {
                            //this.filteredData.unshift(response.data.value)
                            this.fields = {
                                category_name: "",
                                category_remarks: "",
                                category_status: "",
                            };
                        }
                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
    },
};
</script>

<style></style>
