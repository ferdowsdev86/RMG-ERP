<template>
  <div class="row">
    <div class="col-md-12">
      <div class="card card-info">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title mb-0"><i class="fa fa-users"></i> Customer List</h3>
          <div class="card-tool">
            <a class="btn btn-sm btn-primary text-white" @click.prevent="showCustomerModal()">
              <i class="fa fa-plus-circle"></i> Add New
            </a>
          </div>
        </div>

        <div class="card-body">
          <!-- Top Controls -->
          <div class="row filter-form-custom-container">
            <div class="col-md-3">
              <div class="form-group has-float-label">
                <label>Customer Name</label>
                <input class="form-control" type="text" placeholder="Customer Name" v-model.lazy="options.filter.name" />
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group has-float-label">
                <label>Mobile</label>
                <input class="form-control" type="text" placeholder="Mobile" v-model.lazy="options.filter.mobile" />
              </div>
            </div>
            <div class="col-md-6 text-right">
              <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                <div class="btn-group" role="group">
                  <button id="btnGroupDrop1" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                  </button>
                  <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                  </div>
                </div>
              </div>
              <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2">
                <i class="la la-refresh"></i> Refresh
              </a>
            </div>
          </div>

          <!-- Table -->
          <div class="row">
            <div class="col-lg-12">
              <table class="table table-bordered table-hover table-striped mb-0">
                <thead>
                  <tr class="text-center">
                    <th>Sl</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="text-center" v-if="dataLoading">
                    <th colspan="6">Data Loading. Please wait...</th>
                  </tr>
                  <tr v-else v-for="(customer, index) in rspData" :key="index" class="text-center">
                    <td>{{ index + 1 }}</td>
                    <td>{{ customer.name }}</td>
                    <td>{{ customer.email }}</td>
                    <td>{{ customer.mobile_no }}</td>
                    <td>{{ customer.address }}</td>
                    <td>
                      <a href="#" @click.prevent="showCustomerModal(customer, index)" class="btn btn-sm btn-primary">
                        <i class="las la-edit"></i>
                      </a>
                      <!-- <a href="#" @click.prevent="deleteCustomer(index)" class="btn btn-sm btn-danger">
                        <i class="las la-trash"></i>
                      </a> -->
                    </td>
                  </tr>
                  <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                    <th colspan="6"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer">
          <div class="row row-pagination pt-3" v-if="dataLoading === false">
            <div class="col-sm-12 col-md-12 d-flex justify-content-center">
              <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-end">
                  <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                    <a class="page-link" @click.prevent="getCategoryList(options.links.first)"> <i
                        class="las la-angle-double-left"></i> First </a>
                  </li>
                  <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                    <a class="page-link" @click.prevent="getCategoryList(options.links.prev)" title="Previous">
                      <i class="las la-angle-left"></i>
                    </a>
                  </li>

                  <tr v-for="(pagination, index) in options.links.pagination_links" :key="index" class="text-center">
                    <li class="page-item1"
                      :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                      <a class="page-link" @click.prevent="getCategoryList(pagination.url)">
                        {{ pagination.label }}
                      </a>
                    </li>
                  </tr>

                  <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                    <a class="page-link" title="Next" @click.prevent="getCategoryList(options.links.next)">
                      <i class="las la-angle-right"></i>
                    </a>
                  </li>
                  <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                    <a class="page-link" @click.prevent="getCategoryList(options.links.last)"> Last
                      <i class="las la-angle-double-right"></i> </a>
                  </li>
                </ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: customerModal }"
      :style="{ display: customerModal ? 'block' : 'none' }">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ isEditing ? 'Edit Customer' : 'Add New Customer' }}</h5>
            <button type="button" class="close" @click="customerModal = false">
              <span>&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="name" v-model="newCustomer.name" placeholder="Name"
                    autocomplete="off" />
                  <label for="name">Business/Trade Name</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="contact_person" v-model="newCustomer.owner_name"
                    placeholder="Contact Name" autocomplete="off" />
                  <label for="contact_person">Contact Person</label>
                </div>
              </div>  
            </div>            
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label" style="">
                  <input type="text" class="form-control" id="email" v-model="newCustomer.email" placeholder="Email"
                    autocomplete="off" />
                  <label for="email">Email</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required" style="">
                  <input type="text" class="form-control" id="mobile_no" v-model="newCustomer.mobile_no"
                    placeholder="Mobile" autocomplete="off" />
                  <label for="mobile_no">Mobile</label>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group has-float-label has-required">
                  <textarea class="form-control" id="address" v-model="newCustomer.address" placeholder="Address"
                    autocomplete="off" />
                  <label for="address">Address</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="customerModal = false">Close</button>
            <button type="button" class="btn btn-primary" @click="save" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-save"></i> Save</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'; // Add this import

export default {
  name: "CustomerList",
  data() {
    return {
      btnLoader: false,
      btnDisable: false,
      customerModal: false,
      dataLoading: false,
      isEditing: false,
      editIndex: null,
      newCustomer: {
        name: "",
        email: "",
        mobile_no: "",
        address: ""
      },
      checkPerPage: "",
      showPerPage: [10, 20, 30, 50, 100, "All"],
      options: {
        meta: {},
        links: {},
        request: {
          per_page: 10,
          search: "",
        },
        filter: {
          name: "",
          mobile: ""
        },
      },
      rspData: []
    };
  },
  mounted() {
    this.getCustomerList();
  },
  methods: {
    async getCustomerList(url) {
      this.dataLoading = true;
      this.rspData = [];
      await axios.get((url ? url : "/mcontrading/customerData"), {
        params: Object.assign(this.options.request, this.options.filter)
      })
        .then((rsp) => {
          console.log(rsp);
          this.dataLoading = false;
          this.rspData = rsp.data.data;
          this.options.links = rsp.data.links;
          this.options.meta = rsp.data.meta;
          console.log(this.rspData);
        })
    },
    showCustomerModal(customer = null, index = null) {
      this.isEditing = !!customer;
      this.editIndex = index;
      this.newCustomer = customer ? { ...customer } : { name: "", email: "", mobile_no: "", address: "" };
      this.customerModal = true;
    },
    async save() {
      this.btnDisable = this.btnLoader = true;
      if (!this.newCustomer.name || !this.newCustomer.mobile_no || !this.newCustomer.address) {
        alert("Please fill in all required fields.");
        return;
      }

      try {
        if (this.isEditing) {
          await axios.put(`/mcontrading/customers/${this.newCustomer.id}`, this.newCustomer);
        } else {
          await axios.post('/mcontrading/customers', this.newCustomer);
        }
        this.customerModal = false;
        this.btnDisable = this.btnLoader = false;
        this.getCustomerList(); // Refresh the list after saving
      } catch (error) {
        console.error("Error saving customer:", error);
        alert("An error occurred while saving the customer.");
      }
    },
    async deleteCustomer(index) {
      if (confirm("Are you sure you want to delete this customer?")) {
        try {
          await axios.delete(`/mcontrading/customers/${this.rspData[index].id}`);
          this.getCustomerList(); // Refresh the list after deletion
        } catch (error) {
          console.error("Error deleting customer:", error);
          alert("An error occurred while deleting the customer.");
        }
      }
    },
    loadPerPageData(value) {
      this.checkPerPage = value;
      this.options.request.per_page = value === "All" ? this.options.meta.total : value;
    },
    refreshTable() {
      this.options.request.search = "";
      this.options.filter = {
        name: "",
      },
        this.getCustomerList();
    },
  },
  watch: {
    'options.filter.name': function () {
      this.getCustomerList();
    },
    "options.request.per_page": function () {
      this.getCustomerList();
    },
  }
};
</script>

<style scoped>
.modal.show {
  display: block;
  background-color: rgba(0, 0, 0, 0.5);
}

.page-item1.active .page-link {
  z-index: 3;
  color: #fff;
  background-color: #089bab;
  border-color: #089bab;
}
</style>