<template>
    <div>
        <div class="row">
            <div class="col-sm-12 col-md-10">
                <div class="btn-group" role="group">
                    <button id="per-page-dropdown" type="button"
                            class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        {{
                            checkPerPage !== '' ? checkPerPage : options.request.per_page
                        }}
                    </button>
                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                        <a
                            v-for="(show_per_page, show_per_page_index) in showPerPage"
                            :key="show_per_page_index"
                            class="dropdown-item"
                            @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                    </div>
                </div>
                <div class="btn-group column-hide-show" role="group">
                    <button id="per-page-dropdown" type="button"
                            class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="lar la-eye-slash"></i>
                    </button>
                    <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                         style="padding: 25px">
                        <div class="dropdown-item">
                            <h6 class="bold">
                                You can show or hide your specific column
                            </h6>
                        </div>
                        <hr>
                        <div class="dropdown-item scroll">
                            <div class="row pt-2">
                                <div class="col-12 d-flex justify-content-between"
                                     v-for="(column, column_index) in options.columns"
                                     :key="column_index"
                                     style="padding-bottom: 0px; padding-top: 3px">
                                    <h6>{{ column.title }}</h6>
                                    <div
                                        class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                        <input type="checkbox"
                                               class="custom-control-input bg-primary float-right"
                                               @change="column.isVisible = !column.isVisible"
                                               :id="column_index" :checked="column.isVisible">
                                        <label class="custom-control-label" style="min-width: 0px;"
                                               :for="column_index"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="dropdown-item">
                            <button class="btn btn-sm btn-default float-right" type="button"
                                    @click="resetColumnHide">Clear
                            </button>
                        </div>
                    </div>
                </div>
                <template v-for="(export_info, export_index) in Object.keys(options.exports)">
                    <a href="javascript:void(0)"
                       v-if="export_info === 'csv'"
                       @click="exportData(options.exports[export_info], export_info)"
                       class="btn btn-outline-success btn-sm rounded-pill mr-1 d-none">{{
                            export_info.toUpperCase()
                        }}</a>

                    <a href="javascript:void(0)"
                       v-else-if="export_info === 'excel'"
                       @click="exportData('excel')"
                       class="btn btn-outline-warning btn-sm rounded-pill mr-1">{{
                            export_info.toUpperCase()
                        }}</a>

                    <a href="javascript:void(0)"
                       v-else-if="export_info === 'pdf'"
                       @click="exportData('print')"
                       class="btn btn-outline-primary btn-sm rounded-pill mr-1 d-none">{{
                            export_info.toUpperCase()
                        }}</a>

                    <a href="javascript:void(0)"
                       v-else-if="export_info === 'print'"
                       @click="exportData('print')"
                       class="btn btn-outline-secondary btn-sm rounded-pill mr-1">{{
                            export_info.toUpperCase()
                        }}</a>

                    <a href="javascript:void(0)"
                       v-else
                       @click="exportData(options.exports[export_info], export_info)"
                       class="btn btn-outline-dark btn-sm rounded-pill mr-1">{{ export_info.toUpperCase() }}</a>
                </template>
                <a href="javascript:void(0)"
                   @click.prevent="refreshTable"
                   class="btn btn-primary btn-sm rounded-pill mr-1">
                    <i class="la la-refresh"></i> Refresh
                </a>
            </div>
            <div class="col-sm-12 col-md-2">
                <div class="form-group has-search">
                    <span class="fa fa-search form-control-feedback"></span>
                    <input type="search" class="form-control border-primary search-input clearable"
                           v-model.lazy="options.request.search"
                           autofocus
                           placeholder="Type here to search...">
                    <!--<span class="fa fa-times form-control-clear"></span>-->
                </div>
            </div>
        </div>
        <template>
            <div class="row">
                <div class="col-sm-12 col-md-12 pt-1">
                    <div class="table-container">
                        <table class="table table-striped table-hover table-bordered" id="app-table">
                            <thead>
                            <tr>
                                <th class="text-center table-title"
                                    v-for="(column, index) in options.columns"
                                    v-if="column.isVisible"
                                    :key="index">
                                    <template v-if="column.isFilter">
                                            <input
                                                v-if="column.type === 'text' || column.type === 'date'" 
                                                :type="column.type"
                                                :placeholder="column.title" 
                                                :style="{ width: column.width || '100%' }"
                                                class="bg-white filter-input" 
                                                @input="filter(column.key, $event.target.value)"
                                                ref="inputRef"
                                            />
                                            <input
                                                v-else-if="column.type === 'custom-html' || column.type === 'component'"
                                                type="text"
                                                :placeholder="column.title" 
                                                :style="{ width: column.width || '100%' }"
                                                class="bg-white filter-input" 
                                                @input="filter(column.key, $event.target.value)"
                                                ref="inputRef"
                                            />
                                            <v-select
                                                v-else-if="column.type === 'select'"
                                                :options="column.options"
                                                label="label"
                                                :placeholder="column.title"
                                                class="table-select text-custom text-black"
                                                @input="filter(column.key, $event ? $event.value : null)"
                                                :style="{ width: column.width || '100%' }"
                                                v-model="column.selectedValue"
                                            ></v-select>
                                            <div class="btn-group column-hide-show" role="group" v-else-if="column.type === 'daterange'">
                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                </a>
                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                                                    <div class="dropdown-item">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <label for="from" class="text-dark" style="font-weight: bold;">From:</label>
                                                            </div>
                                                            <div class="col-md-9 text-right">
                                                                <input type="date" id="from" name="from" v-model="daterange.from" @change="dateRangeFrom($event)">
                                                            </div>
                                                        </div>
                                                        <div class="row my-2">
                                                            <div class="col-md-3">
                                                                <label for="to" class="text-dark" style="font-weight: bold;">To:</label>
                                                            </div>
                                                            <div class="col-md-9 text-right">
                                                                <input type="date" id="to" name="to" v-model="daterange.to">
                                                            </div>
                                                        </div>
                                                        <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                        <button class="btn btn-sm btn-primary float-right" type="button" @click="filterRange(column.title)">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-else>
                                            {{ column.title }}
                                        </template>

                                    <template v-if="column.orderable">
                                            <span class="pull-right cursor-pointer"
                                                  v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                  @click.prevent="orderable(column)">
                                                &#8595;
                                            </span>
                                        <span class="pull-right cursor-pointer"
                                              v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                              @click.prevent="orderable(column)">
                                                &#8593;
                                            </span>
                                        <span class="pull-right cursor-pointer"
                                              v-else
                                              @click.prevent="orderable(column)">
                                                &#8593;
                                                &#8595;
                                            </span>
                                    </template>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <loader v-if="options.loader" :columns="options.columns"/>
                            <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index">
                                <td class="text-center"
                                    v-for="(column, column_index) in options.columns"
                                    v-if="column.isVisible"
                                    :key="column_index">

                                    <template v-if="column.type === 'sl'">
                                        {{ options.meta.current_page > 1 ? options.meta.per_page * (options.meta.current_page - 1) + row_index + 1 : row_index + 1 }}
                                    </template>
                                    <template v-else-if="column.type === 'text' || column.type === 'select' || column.type === 'date'">
                                        <span v-if="column.key == 'packing_status'">
                                            <span v-if="parseFloat(row[column.key]) === 2" class="btn btn-success btn-xs px-3 py-1">Complete</span>
                                            <span v-else-if="parseFloat(row[column.key]) === 1" class="btn btn-warning btn-xs px-3 py-1">Draft</span>
                                            <span v-else class="btn btn-danger btn-xs px-3 py-1">No</span>
                                        </span>
                                        <span v-else-if="column.key == 'bin_status'">
                                            <span v-if="parseFloat(row[column.key]) === 2" class="btn btn-success btn-xs px-3 py-1">Yes</span>
                                            <span v-else class="btn btn-danger btn-xs px-3 py-1">No</span>
                                        </span>
                                        <span v-else>{{ row[column.key] }}</span>
                                    </template>
                                    <template v-else-if="column.type === 'link'">
                                        <a :href="column.url">{{ row[column.key] }}</a>
                                    </template>
                                    <template v-else-if="column.type === 'object'">
                                        {{ column.modifier(row[column.key], row) }}
                                    </template>
                                    <template v-else-if="column.type === 'component'">
                                        <template v-if="column.rowValues">
                                            <component
                                                :is="column.componentName"
                                                :item="row"
                                                :value="row[column.key]"
                                            />
                                        </template>
                                        <template v-else>
                                            <component
                                                :is="column.componentName"
                                                :value="row[column.key]"
                                            />
                                        </template>
                                    </template>
                                    <template v-else-if="column.type === 'action'">
                                        <component
                                            :is="column.componentName"
                                            :item="row"
                                            :value="row[column.key]"
                                            :row_index="row_index"
                                        />
                                    </template>
                                    <template v-else-if="column.type === 'custom-html'">
                                            <span :class="column.className"
                                            v-html="column.render(row)"></span>
                                    </template>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row row-pagination pt-3" v-if="(pagination == undefined || pagination == true) && options.loader === false">
                <div class="col-sm-6 col-md-6">
                    <div class="dataTables_info" id="example_info" role="status" aria-live="polite">
                        Showing 
                        {{ (options.meta.current_page - 1) * options.meta.per_page + 1 }}
                        to 
                        {{ Math.min(options.meta.total, options.meta.current_page * options.meta.per_page) }}
                        of 
                        {{ options.meta.total }} entries
                    </div>
                </div>
                <div class="col-sm-6 col-md-6">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-end">
                            <li class="page-item"
                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                <a class="page-link" @click.prevent="$parent.getListData(options.links.first)">
                                    <i class="las la-angle-double-left"></i> First
                                </a>
                            </li>
                            <li class="page-item"
                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                <a class="page-link" @click.prevent="$parent.getListData(options.links.prev)"
                                   title="Previous">
                                    <i class="las la-angle-left"></i>
                                </a>
                            </li>

                            <template
                                v-for="(pagination, pagination_index) in options.links.pagination_links">
                                <li class="page-item"
                                    :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                    <a class="page-link" @click.prevent="$parent.getListData(pagination.url)">
                                        {{ pagination.label }}
                                    </a>
                                </li>
                            </template>


                            <li class="page-item"
                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                <a class="page-link" title="Next"
                                   @click.prevent="$parent.getListData(options.links.next)">
                                    <i class="las la-angle-right"></i>
                                </a>
                            </li>
                            <li class="page-item"
                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                <a class="page-link" @click.prevent="$parent.getListData(options.links.last)">
                                    Last <i class="las la-angle-double-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

        </template>

<!--        <div class="dropdown-menu text-left" id="dialog-box" style="position: absolute; transform: translate3d(-24px, 25px, 0px); top: 0px; left: 0px; will-change: transform;" x-placement="bottom-start">
        </div>-->

    </div>
</template>

<script>
$(document).on('contextmenu', '#app-table tr', function (event) {
    return false;
});

$(document).on('click', 'body', function (event) {
    if(event.target.id !== 'dialog-box'){
        $("#dialog-box").removeClass('show')
    }
});

$(document).on('contextmenu', '#app-table tr', function (e) {
    let htmldata = $(this).find('.dropdown-menu-right').html();
    $("#dialog-box").html(htmldata);
    $("#dialog-box").css({"left":e.pageX-210, 'top':e.pageY-100});
    $("#dialog-box").toggleClass('show');
    return false;
});

export default {
    name: "App-Datatable",
    props: ["options", "selectedItemForSubmission", "dialog","dataUrl", "pagination"],
    data() {
        return {
            viewMenu: false,
            top: '0px',
            left: '0px',
            defaultOrder: '',
            checkPerPage: '',
            oldRowIndex: '',
            showPerPage: [
                10, 20, 30, 50, 100, 'All'
            ],
        }
    },
    mounted() {
        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show",
                function (e) {
                    e.stopPropagation();
                }
            );
        })
    },
    watch: {
        'options.request.per_page': function () {
            this.$parent.getListData()
        },
        'options.request.search': function () {
            this.$parent.getListData()
        },
    },
    methods: {
        filter(name, value) {
            if (!this.options.request.filter) {
                this.options.request.filter = {};
            }
            this.options.request.filter[name] = value; 
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.$parent.getListData();
            }, 1000);
        },
        loadPerPageData(value) {
            this.checkPerPage = value
            this.options.request.per_page = (value === 'All' ? this.options.meta.total : value)
        },
        resetColumnHide() {
            this.options.columns.map(item => {
                return item.isVisible = true
            })
        },
        // async exportData(url, type) {
        //     let params = {
        //         columns: this.options.columns,
        //         filter: Object.assign(this.options.request, this.options.request.filter)
        //     };
        //     console.log(url + '?q=' + JSON.stringify(params));
        //     if (type === 'print') {
        //         this.printFunction(url + '?q=' + JSON.stringify(params))
        //     } else {
        //         window.open(url + '?q=' + JSON.stringify(params), '_blank')
        //     }
        // },
        async exportData(type) {
            const dataUrl = window.location.origin + this.dataUrl;
            let params = {};
            if(type == 'print'){
                params = Object.assign(this.options.request, this.options.filter, { export: type }, { columns: JSON.stringify(this.options.columns) });
            }else{
                params = Object.assign(this.options.request, this.options.filter, { export: type });
            }
            console.log('dataUrl', dataUrl);
            await axios
                .get(dataUrl, {
                    params: params
                })
                .then((res) => {
                    console.log("res", res);
                    if (res.data.download) {
                        window.open(res.data.download, '_blank');
                        // console.log("res.data.download", res.data.download);
                        // window.open(window.location.origin + '/' + res.data.download, '_blank');
                    }else if (res.data.html) {
                        const printWindow = window.open('', '_blank');
                        printWindow.document.write(res.data.html);
                        printWindow.document.close();
                        printWindow.print();
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request.search = "";
            this.options.request.per_page = 20;
            // for (let keyIndex in this.options.filter) {
            //     if (this.options.filter.hasOwnProperty(keyIndex)) {
            //         if (keyIndex === 'status') {
            //             this.options.filter[keyIndex] = 1;
            //         } else {
            //             this.options.filter[keyIndex] = '';
            //         }
            //     }
            // }
            this.$parent.options.request.filter = null;
            this.options.request.filter = null;
            let elements = document.getElementsByClassName("filter-input"); 
            for (let i = 0; i < elements.length; i++) {
                elements[i].value = "";
            }
            this.$parent.getListDataReset();
        },
        orderable(column) {
            if (this.defaultOrder === '') {
                this.defaultOrder = 'desc';
                this.$parent.setOrderable(column.key, this.defaultOrder)
            } else if (this.defaultOrder === 'desc') {
                this.defaultOrder = 'asc';
                this.$parent.setOrderable(column.key, this.defaultOrder)
            } else {
                this.defaultOrder = '';
                this.$parent.setOrderable(column.key, this.defaultOrder)
            }
        },


        openAction(row_index) {
            this.closeAction()
            let ele = document.getElementById('right-action-dropdown-' + row_index);
            let e = event
            let newLeft = (window.innerWidth - (e.pageX - 280)) < ele.offsetWidth ? e.pageX - ele.offsetWidth : (e.pageX - 280);
            ele.style.left = newLeft + 'px';

            let newTop = (window.innerHeight - e.pageY) < ele.offsetHeight ? e.pageY - ele.offsetHeight : (e.pageY - 280);
            ele.style.top = newTop + 'px';
            document.getElementById('right-action-dropdown-' + row_index).classList.toggle("show");
        },
        closeAction() {
            let dropdownCollection = document.getElementsByClassName('dropdown-menu-right');
            for (let i = 0; i < dropdownCollection.length; ++i) {
                let item = dropdownCollection[i];
                item.classList.remove('show')
            }
            // document.getElementsByClassName('dropdown-menu-right').classList.remove('show');
        },

    }
}
</script>

<style scoped>
.table-title {
    background-color: #089bab;
    color: #ffffff
}

.per_page {
    border: 1px solid #089bab;
}

.has-search {
    margin-bottom: -5px !important;
}

.has-search .form-control-feedback {
    position: absolute;
    z-index: 2;
    display: block;
    width: 1.5rem;
    height: 1.5rem;
    line-height: 1.5rem;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}
.pull-right.cursor-pointer {
  position: absolute;
  right: -2px;
}
.has-search .form-control-clear {
    position: relative;
    z-index: 2;
    display: block;
    width: 27.375rem;
    height: 0;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.search-input {
    border-radius: 20px !important;
    padding-left: 30px !important;
}

#per-page-dropdown:hover {
    background-color: #089bab !important;
    color: #ffffff !important;
}

.scroll {
    height: 140px;
    width: 100%;
    overflow-y: auto;
}

.scroll:active::-webkit-scrollbar-thumb,
.scroll:focus::-webkit-scrollbar-thumb,
.scroll:hover::-webkit-scrollbar-thumb {
    visibility: visible;
}
table#app-table tr th {
  padding: 8px 12px 8px 8px;
  line-height: 2.5em;
}
.scroll::-webkit-scrollbar-thumb {
    background-color: darkgrey;
    visibility: hidden;
}

.scroll::-webkit-scrollbar {
    width: 4px;
    height: 4px;
}

.row-pagination {
    margin-top: 0px
}




/*Scrollable and fixed column table*/

.table-container {
    width: 100%;
    height: 500px;
    overflow: scroll;
}

table th,
table td {
    white-space: nowrap;
}


table tr th {
    position: sticky;
    top: 0;
    z-index: 9;
    background: #089bab;
}

table tr th:last-child{
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
    background: #089bab;
}

table td:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 10;
    background: #fff;
}
</style>
