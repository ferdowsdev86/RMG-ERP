<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <v-app>
                    <v-main>
                        <v-row>
                            <v-col>
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                        Shade Shrinkage List
                                        <v-spacer></v-spacer>
                                        <v-text-field class="search-modify" v-model="search" append-icon="mdi-magnify"
                                            label="Search" single-line hide-details></v-text-field>

                                        <div class="col text-right">
                                            <a target="_blank" type="button" class="btn btn-sm btn-outline-primary" @click="modalVisible = true"> <i class="las la-file"></i> Create New</a>
                                        </div>
                                    </v-card-title>
                                </div>
                                <div class="panel-body">
                                    <table class="table table-bordered table-striped text-center">
                                        <thead>
                                            <tr>
                                                <th>Serial</th>
                                                <th>Inspection Date</th>
                                                <th>File Name</th>
                                                <th>Challans</th>
                                                <th>Colors</th>
                                                <th>Articles</th>
                                                <th>Inspected By</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="tableData.length == 0">
                                                <td colspan="8" rowspan="2" class="text-center" style="height: 60px;">No Record Found</td>
                                            </tr>
                                            <template v-else>
                                                <tr v-for="(data, key) in tableData" key="key">
                                                    <td>{{ data.serial }}</td>
                                                    <td>{{ data.created_at }}</td>
                                                    <td>{{ data.filename }}</td>
                                                    <td>{{ data.challans }}</td>
                                                    <td>{{ data.colors }}</td>
                                                    <td>{{ data.articles }}</td>
                                                    <td>{{ data.created_by }}</td>
                                                    <td></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </v-col>
                        </v-row>
                    </v-main>
                </v-app>
            </div>
        </div>
            
        <createShadeShrinkage v-if="modalVisible" :attributes="attributes" />
    </div>
    
</template>

<script>
    import createShadeShrinkage from './CreateShadeShrinkage.vue';

    export default {
        name: "ShadeShrinkage",
        props: ['attributes'],
        components: { createShadeShrinkage },
        data() {
            return {
                tableData: [],
                modalVisible: false,
                search: null,
            }
        }
    }
</script>