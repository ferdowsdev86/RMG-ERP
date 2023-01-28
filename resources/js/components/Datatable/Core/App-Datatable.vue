<template>
<!--    <div class="col-sm-12">-->
<!--        <div class="panel">-->
<!--            <div class="panel-body">-->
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
                               class="btn btn-outline-success btn-sm rounded-pill mr-1">{{
                                    export_info.toUpperCase()
                                }}</a>

                            <a href="javascript:void(0)"
                               v-else-if="export_info === 'excel'"
                               @click="exportData(options.exports[export_info], export_info)"
                               class="btn btn-outline-warning btn-sm rounded-pill mr-1">{{
                                    export_info.toUpperCase()
                                }}</a>

                            <a href="javascript:void(0)"
                               v-else-if="export_info === 'pdf'"
                               @click="exportData(options.exports[export_info], export_info)"
                               class="btn btn-outline-primary btn-sm rounded-pill mr-1">{{
                                    export_info.toUpperCase()
                                }}</a>

                            <a href="javascript:void(0)"
                               v-else-if="export_info === 'print'"
                               @click="exportData(options.exports[export_info], export_info)"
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
                        <div class="col-sm-12 col-md-12">
                            <table class="table table-striped table-hover table-bordered">
                                <thead>
                                <tr>
                                    <th class="text-center table-title"
                                        v-for="(column, index) in options.columns"
                                        v-if="column.isVisible"
                                        :key="index">
                                        {{ column.title }}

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
                                        @contextmenu.prevent="openAction(row_index)"
                                        @click="closeAction"
                                        :key="column_index">
                                        <right-button-action
                                            :value="row.actions"
                                            :row_index="row_index"
                                        />
                                        <template v-if="column.type === 'sl'">
                                            {{ (row_index + 1) }}
                                        </template>
                                        <template v-else-if="column.type === 'text'">
                                            {{ row[column.key] }}
                                        </template>
                                        <template v-else-if="column.type === 'link'">
                                            <a :href="column.url">{{ row[column.key] }}</a>
                                        </template>
                                        <template v-else-if="column.type === 'object'">
                                            {{ column.modifier(row[column.key], row) }}
                                        </template>
                                        <template v-else-if="column.type === 'component'">
                                            <component
                                                :is="column.componentName"
                                                :value="row[column.key]"
                                            />
                                        </template>
                                        <template v-else-if="column.type === 'action'">
                                            <component
                                                :is="column.componentName"
                                                :value="row[column.key]"
                                                :row_index="row_index"
                                            />
                                        </template>
                                        <template v-else-if="column.type === 'custom-html'">
                                            <span :class="column.className"
                                                  v-html="column.modifier(row[column.key], row)"></span>
                                        </template>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                    <div class="row row-pagination" v-if="options.loader === false">
                        <div class="col-sm-12 col-md-12">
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
            </div>

<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
</template>

<script>
export default {
    name: "App-Datatable",
    props: ["options"],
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
        loadPerPageData(value) {
            this.checkPerPage = value
            this.options.request.per_page = (value === 'All' ? this.options.meta.total : value)
        },
        resetColumnHide() {
            this.options.columns.map(item => {
                return item.isVisible = true
            })
        },
        async exportData(url, type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request)
            };

            if (type === 'print') {
                this.printFunction(url + '?q=' + JSON.stringify(params))
            } else {
                window.open(url + '?q=' + JSON.stringify(params), '_blank')
            }
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    if (keyIndex === 'status') {
                        this.options.filter[keyIndex] = 1;
                    } else {
                        this.options.filter[keyIndex] = '';
                    }
                }
            }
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

       /* setMenu: function(top, left) {

            let largestHeight = window.innerHeight - this.$$.right.offsetHeight - 25;
            let largestWidth = window.innerWidth - this.$$.right.offsetWidth - 25;

            if (top > largestHeight) top = largestHeight;

            if (left > largestWidth) left = largestWidth;

            this.top = top + 'px';
            this.left = left + 'px';
        },

        closeMenu: function() {
            this.viewMenu = false;
        },

        openMenu: function(e) {
            this.viewMenu = true;

            Vue.nextTick(function() {
                this.$$.right.focus();

                this.setMenu(e.y, e.x)
            }.bind(this));
            e.preventDefault();
        }*/

        openAction(row_index){
            this.closeAction()
            let ele = document.getElementById('right-action-dropdown-'+row_index);
            let e = event
            let newLeft = (window.innerWidth - (e.pageX - 280)) < ele.offsetWidth ? e.pageX - ele.offsetWidth : (e.pageX - 280);
            ele.style.left = newLeft + 'px';

            let newTop = (window.innerHeight - e.pageY) < ele.offsetHeight ? e.pageY - ele.offsetHeight : (e.pageY - 280);
            ele.style.top = newTop + 'px';
            document.getElementById('right-action-dropdown-'+row_index).classList.toggle("show");
        },
        closeAction(){
            let dropdownCollection = document.getElementsByClassName('dropdown-menu-right');
            for (let i = 0; i < dropdownCollection.length; ++i) {
                let item = dropdownCollection[i];
                item.classList.remove('show')
            }
            // document.getElementsByClassName('dropdown-menu-right').classList.remove('show');
        }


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
    width: 2.375rem;
    height: 2.375rem;
    line-height: 2.2rem;
    text-align: center;
    pointer-events: none;
    color: #aaa;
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


/*for right button menu*/
/*
#right_button_menu{
    background: #FAFAFA;
    border: 1px solid #BDBDBD;
    box-shadow: 0 2px 2px 0 rgba(0,0,0,.14),0 3px 1px -2px rgba(0,0,0,.2),0 1px 5px 0 rgba(0,0,0,.12);
    display: block;
    list-style: none;
    margin: 0;
    padding: 0;
    position: absolute;
    width: 250px;
    z-index: 999999;
}

#right_button_menu li {
    border-bottom: 1px solid #E0E0E0;
    margin: 0;
    padding: 5px 35px;
}

#right_button_menu li:last-child {
    border-bottom: none;
}

#right_button_menu li:hover {
    background: #1E88E5;
    color: #FAFAFA;
}*/

</style>
