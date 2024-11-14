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
                                            label="Search" single-line hide-details @keyup="searchResults()"></v-text-field>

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
                                                <tr v-for="(data, key) in tableData" :key="meta.current_page + '_' + key">
                                                    <td>{{ (meta.current_page * meta.per_page) - meta.per_page + key + 1 }}</td>
                                                    <td>{{ data.created_at }}</td>
                                                    <td>{{ data.name }}</td>
                                                    <td>{{ data.challans }}</td>
                                                    <td>{{ data.colors }}</td>
                                                    <td>{{ data.articles }}</td>
                                                    <td>{{ data.created_by }}</td>
                                                    <td style="width: 220px;">
                                                        <a :href="getOpenLink(data)" target="_blank" class="btn btn-sm btn-info text-white"><i class="las la-book-open"></i> Open</a>
                                                        <a v-if="!data.rolls" :href="downloadableLink + data.hash + '.xslx'" target="_blank" class="btn btn-sm btn-warning text-white"><i class="las la-cloud-download-alt"></i> Snapshot</a>
                                                        <a v-if="data.rolls" :href="getDownloadLink(data)" target="_blank" class="btn btn-sm btn-primary text-white"><i class="las la-cloud-download-alt"></i> Download</a>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>

                                    <pagination v-if="tableData.length > 0" v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="paginate(page)"/>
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
    import { http } from '@/http';
    import createShadeShrinkage from './CreateShadeShrinkage.vue';
    import Pagination from 'vue-pagination-2';

    export default {
        name: "ShadeShrinkage",
        props: ['attributes'],
        components: { createShadeShrinkage, Pagination },
        data() {
            return {
                tableData: [],
                links: {
                    first: null,
                    last: null,
                    next: null,
                    prev: null,
                },
                meta: {
                    current_page: null,
                    from: null,
                    last_page: null,
                    path: null,
                    per_page: 10,
                    to: null,
                    total: null
                },
                modalVisible: false,
                search: null,
                downloadableLink: null,
                openLink: null,
                page: 1,
            }
        },
        mounted() {
            this.tableData = this.attributes.data.data;
            this.meta = this.attributes.data.meta;

            this.links = this.attributes.data.links;

            this.downloadableLink = window.location.href + '/download/';
            this.openLink = window.location.href;
        },
        methods: {
            getDownloadLink(data) {
                return `${this.openLink}/download?rolls=${encodeURI(data.rolls)}&unit=${data.unit_id}`;
            },
            getOpenLink(data) {
                return this.openLink + '/create?' + $.param({'unit_id': data.unit_id, 'challan_id': data._challans, 'color_id': data._colors, 'article_id': data._articles, 'rolls': data.rolls})
            },
            async paginate(page) {
                await http.get(`${window.location.href}?page=${page}`)
                            .then(res => {
                                if (res.status == 200) {
                                    this.tableData = res.data.data;
                                    this.meta = res.data.meta;
                                    this.links = res.data.links;
                                }
                            })
            },

            async searchResults() {
                if (this.search.length > 3 || this.search.length == 0) {
                    await http.get(`${window.location.href}?search=${this.search}`)
                                .then(res => {
                                    if (res.status == 200) {
                                        this.tableData = res.data.data;
                                        this.meta = res.data.meta;
                                        this.links = res.data.links;
                                    }
                                })
                }
            }
        }
    }
</script>