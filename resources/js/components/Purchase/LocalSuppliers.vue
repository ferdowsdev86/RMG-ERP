<template>
  <div>
    <div class="page-content">
      <div class="table-responsive">
        <div class="card card-info">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0"><i class="fa fa-users"></i> Local Suppliers</h3>
            <div class="card-tools">
              <a class="btn btn-sm btn-primary" @click="add_edit()"
                ><i class="fa fa-plus-circle"></i
              ></a>
            </div>
          </div>
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-2">
                <div class="btn-group" role="group">
                  <button
                    id="per-page-dropdown"
                    type="button"
                    class="btn btn-outline-primary btn-sm dropdown-toggle"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                  >
                    {{ checkPerPage !== "" ? checkPerPage : options.request.per_page }}
                  </button>
                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                    <a
                      v-for="(show_per_page, show_per_page_index) in showPerPage"
                      :key="show_per_page_index"
                      class="dropdown-item"
                      @click.prevent="loadPerPageData(show_per_page)"
                      >{{ show_per_page }}</a
                    >
                  </div>
                  <div id="filter-button-div"></div>
                </div>
                <a
                  href="javascript:void(0)"
                  @click.prevent="refreshTable"
                  class="btn btn-danger btn-sm ml-2"
                >
                  <i class="la la-refresh"></i>
                </a>
              </div>
              <div class="col-lg-2 ml-auto">
                <input
                  type="text"
                  class="form-control"
                  placeholder="Search..."
                  v-model="options.request.search"
                />
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <table class="table table-bordered table-hover table-striped mb-0">
                  <thead>
                    <tr class="text-center">
                      <th>Sl</th>
                      <th></th>
                      <th>Name</th>
                      <th>Contact Person</th>
                      <th>Mobile</th>
                      <th>Category</th>
                      <th>Teritory</th>
                      <th>Status</th>
                      <th>Address</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-if="data_loading" class="text-center">
                      <th colspan="9">Data Loading. Please wait...</th>
                    </tr>
                    <template v-else>
                      <tr v-for="(dt, i) in rsp_data" :key="i">
                        <td class="text-center">{{ i + 1 }}</td>
                        <td class="text-center">
                          <a class="btn btn-sm btn-primary" @click="add_edit(dt)"
                            ><i class="fa fa-edit"></i
                          ></a>
                        </td>
                        <td>{{ dt.name }}</td>
                        <td>{{ dt.contact_person }}</td>
                        <td class="text-center">{{ dt.contact_no }}</td>
                        <td class="text-center">{{ dt.category }}</td>
                        <td class="text-center">{{ dt.teritory }}</td>
                        <td class="text-center">
                          <label class="label label-success" v-if="dt.status == 1"
                            >Active</label
                          >
                          <label class="label label-danger" v-else>Inactive</label>
                        </td>
                        <td>{{ dt.address }}</td>
                      </tr>
                    </template>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="card-footer">
            <div class="row row-pagination pt-3" v-if="data_loading === false">
              <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                <nav aria-label="Page navigation example">
                  <ul class="pagination justify-content-end">
                    <li
                      class="page-item"
                      :class="options.meta.current_page === 1 ? 'disabled' : ''"
                    >
                      <a
                        class="page-link"
                        @click.prevent="getEntryList(options.links.first)"
                      >
                        <i class="las la-angle-double-left"></i> First
                      </a>
                    </li>
                    <li
                      class="page-item"
                      :class="options.meta.current_page === 1 ? 'disabled' : ''"
                    >
                      <a
                        class="page-link"
                        @click.prevent="getEntryList(options.links.prev)"
                        title="Previous"
                      >
                        <i class="las la-angle-left"></i>
                      </a>
                    </li>

                    <template
                      v-for="(pagination, pagination_index) in options.links
                        .pagination_links"
                    >
                      <li
                        class="page-item"
                        :class="[
                          pagination.active === true
                            ? 'active'
                            : pagination.url === null
                            ? 'disabled'
                            : '',
                        ]"
                        :key="pagination_index"
                      >
                        <a
                          class="page-link"
                          @click.prevent="getEntryList(pagination.url)"
                        >
                          {{ pagination.label }}
                        </a>
                      </li>
                    </template>

                    <li
                      class="page-item"
                      :class="
                        options.meta.last_page === options.meta.current_page
                          ? 'disabled'
                          : ''
                      "
                    >
                      <a
                        class="page-link"
                        title="Next"
                        @click.prevent="getEntryList(options.links.next)"
                      >
                        <i class="las la-angle-right"></i>
                      </a>
                    </li>
                    <li
                      class="page-item"
                      :class="
                        options.meta.last_page === options.meta.current_page
                          ? 'disabled'
                          : ''
                      "
                    >
                      <a
                        class="page-link"
                        @click.prevent="getEntryList(options.links.last)"
                      >
                        Last <i class="las la-angle-double-right"></i>
                      </a>
                    </li>
                  </ul>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div
      v-if="add_edit_modal"
      class="custom-backdrop fade show"
      id="supplierUploadModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="myLargeModalLabel"
      aria-hidden="true"
      style="display: block"
    >
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="brandAddModalLabel">{{ modal_title }}</h5>
            <button
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
              @click="add_edit_modal = false"
            >
              <i class="fa fa-times-circle text-danger"></i>
            </button>
          </div>
          <div class="modal-body">
            <div class="row mb-4">
              <div class="col-lg-6">
                <div class="form-group has-float-label mb-0">
                  <input class="form-control" v-model="inputFields.name" />
                  <label>Trade/Business Name</label>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group has-float-label mb-0">
                  <input class="form-control" v-model="inputFields.contact_person" />
                  <label>Contact Person</label>
                </div>
              </div>
            </div>
            <div class="row mb-4">
              <div class="col-lg-6">
                <div class="form-group has-float-label mb-0">
                  <v-select
                    v-model="inputFields.category"
                    :options="categories"
                    label="category"
                    placeholder="Choose Category..."
                  >
                  </v-select>
                  <label>Category </label>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group has-float-label mb-0">
                  <v-select
                    v-model="inputFields.teritory"
                    :options="teritories"
                    label="teritory"
                    placeholder="Choose Teritory..."
                  >
                  </v-select>
                  <label>Teritory </label>
                </div>
              </div>
            </div>
            <div class="row mb-4">
              <div class="col-lg-6">
                <div class="form-group has-float-label mb-0">
                  <input class="form-control" v-model="inputFields.contact_no" />
                  <label>Mobile Number</label>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group has-float-label mb-0">
                  <textarea class="form-control" v-model="inputFields.address"></textarea>
                  <label>Address</label>
                </div>
              </div>
            </div>
            <div class="row mb-4">
              <div class="col-lg-12">
                <button class="btn btn-primary" @click="save" :disabled="btn_loader">
                  <i class="fa fa-spin fa-spinner" v-if="btn_loader"></i>
                  <i class="fa fa-save"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
export default {
  name: "LocalSupplier",
  components: {},
  data() {
    return {
      btn_loader: false,
      data_loading: false,
      add_edit_modal: false,
      modal_title: "Add New Supplier",
      rsp_data: [],
      categories: [],
      teritories: [],
      inputFields: {
        id: "",
        name: "",
        contact_no: "",
        contact_person: "",
        category: "",
        teritory: "",
        address: "",
      },
      checkPerPage: "",
      showPerPage: [100, 300, 800, 1500, 3500, "All"],
      options: {
        meta: {},
        links: {},
        request: {
          per_page: 100,
          search: "",
        },
      },
    };
  },
  props: ["attrs"],
  watch: {
    "options.request.per_page": function () {
      this.get_rsp_data();
    },
    "options.request.search": function () {
      this.get_rsp_data();
    },
  },
  created() {
    this.get_rsp_data();
    this.categories = Object.values(this.attrs.categories);
    this.teritories = Object.values(this.attrs.teritories);
    console.log(this.attrs.categories);
    console.log(this.categories);
  },
  methods: {
    async save() {
      this.btn_loader = true;
      await axios
        .post("/pms/local-supplier-store", { params: Object.assign(this.inputFields) })
        .then((rsp) => {
          console.log(rsp);
          this.btn_loader = false;
          if (rsp.data.error === true) {
            alert(rsp.data.message);
            return;
          }
          this.add_edit_modal = false;
          this.get_rsp_data();
          this.inputFields = {
            id: "",
            name: "",
            contact_no: "",
            contact_person: "",
            category: "",
            teritory: "",
            address: "",
          };
        });
    },
    add_edit(dt) {
      console.log(dt);
      this.inputFields = {
        id: "",
        name: "",
        contact_no: "",
        contact_person: "",
        category: "",
        teritory: "",
        address: "",
      };
      this.add_edit_modal = true;
      if (dt) {
        this.modal_title = "Update Local Supplier Info";
        this.inputFields = {
          id: dt.id,
          name: dt.name,
          contact_no: dt.contact_no,
          contact_person: dt.contact_person,
          category: dt.category,
          teritory: dt.teritory,
          address: dt.address,
        };
      }
    },
    async get_rsp_data(url) {
      this.data_loading = true;
      this.rsp_data = [];
      await axios
        .get(url ? url : "/pms/local-suppliers-data", {
          params: Object.assign(this.options.request),
        })
        .then((rsp) => {
          console.log(rsp);
          this.data_loading = false;
          this.rsp_data = rsp.data.data;
          this.options.links = rsp.data.links;
          this.options.meta = rsp.data.meta;
          console.log(this.rsp_data);
        });
    },
  },
  loadPerPageData(value) {
    this.checkPerPage = value;
    this.options.request.per_page = value === "All" ? this.options.meta.total : value;
  },
  refreshTable() {
    this.options.request.search = "";
    this.get_rsp_data();
  },
};
</script>
