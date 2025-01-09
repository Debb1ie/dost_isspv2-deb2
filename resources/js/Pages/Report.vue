<template>
  <SystemLayout title="Report" label="Report">
    <div class="pb-10 bg-container border-container h-tab">
      <div class="mx-5 flex justify-between">
        <b><p class="mt-5 page-title">Report</p></b>
      </div>
      <div class="mx-5 mt-3">
        <div class="mt-4 mx-5 bg-content rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
          <div class="mt-16 mx-5 p-10 px-24">
            <input
              id="rpt_type"
              v-model="rpt_type"
              type="text"
              class="mr-10 block w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
              maxlength="50"
              required
              autofocus
            />
            <div class="mt-6 space-x-4">
              <YearPicker @years-updated="handleYearUpdate"></YearPicker>
            </div>
            <p v-if="error_cy" class="text-red-500 text-sm text-error">{{ error_cy[0] }}</p>
            <select name="rpt_section" id="rpt_section"
                    class="mt-6 mr-10 block w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                    :disabled="!rpt_cy_end"
                    v-model="selectedSection">
              <option value="null">Select Section</option>
              <!-- <option value="Cover Page">Cover Page</option>-->
              <option v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1" value="Table of Contents">Table of Contents</option>
              <!-- <option v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1" value="Definition of Terms">Definition of Terms</option>  -->
              <option value="Part I. A." selected>Part I. A. Department/Agency Vision/Mission Statement</option>
              <option value="Part I. B.">Part I. B. Department/Agency Profile</option>
              <option value="Part I. C.">Part I. C. The Department/Agency and Its Environment (Functional Interface Chart)</option>
              <option value="Part I. D.">Part I. D. Present ICT Situation (Strategic Challenges)</option>
              <option value="Part I. E.">Part I. E. Strategic Concerns for ICT Use</option>
              <option value="Part II. A.">Part II. A. Conceptual Framework for Information Systems (Diagram of IS Interface)</option>
              <option value="Part II. B.">Part II. B. Detailed Description of Proposed Information Systems</option>
              <option value="Part II. C.">Part II. C. Databases Required</option>
              <option value="Part II. D.">Part II. D. Network Layout</option>
              <option value="Part III. A.">Part III. A. Internal ICT Projects</option>
              <option value="Part III. B.">Part III. B. Cross-Agency ICT Projects</option>
              <option value="Part III. C.">Part III. C. Performance Measurement Framework</option>
              <option value="Part IV. A.">Part IV. A. Deployment of ICT Equipment and Services</option>
              <option value="Part IV. B.">Part IV. B. ICT Organizational Structure</option>
              <option value="Part V. A.">Part V. A. ICT Projects Implementation Schedule</option>
              <option value="Part V. B.">Part V. B. Information Systems (IS) Implementation Schedule</option>
              <option value="Part V. C.">Part V. C. Summary of Investments</option>
              <option value="Part V. D.">Part V. D. Cost Breakdown</option>
            </select>
            <div class="w-full flex flex-row justify-end mt-12">
              <div class="flex flex-row gap-3">
                <button type="button" v-if="this.selectedSection == 'Table of Contents'"
                        class="inline-flex items-center px-8 py-3 bg-white border border-btn rounded-lg font-semibold text-sm txt-btn capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                        @click="openModal_page">
                  <font-awesome-icon icon="fa-solid fa-pen" color="#0C6787" class="text-xl mr-2"/> Page Setting
                </button>
                <button v-else type="button" 
                        class="inline-flex items-center px-8 py-3 bg-white border border-btn rounded-lg font-semibold text-sm txt-btn capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                        @click="previewSpecificPage">
                  <font-awesome-icon icon="fa-solid fa-print" color="#0C6787" class="text-xl mr-2"/> Preview
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
        <!-- loading screen -->
      <div v-if="isLoading == true" class = "loading-screen">
          <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
              <div></div><div></div><div></div><div></div><div></div>
          </div></div>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="isModalVisible" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
      <div class="bg-white w-3/4 h-3/4 p-5 rounded shadow-lg">
        <button @click="closeModal" class="float-right mb-2 text-black px-4 py-2 rounded font-semibold">X</button>
        <iframe :src="pdfUrl" width="100%" height="90%" class="border-0"></iframe>
      </div>
    </div>

      <!-- Modal Page Setting -->
      <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            Table of Contents
                            <button @click="closeModal_page()" class="never-disable">
                                <div>
                                    <font-awesome-icon icon="fa-solid fa-xmark" class="text-xl rounded-full"
                                        style="color: #000" />
                                </div>
                            </button>
                        </p>
                    </div>
                </div>
                <!-- form -->
                <div class="m-3 text-gray-700">
                  <div class="border-b border-gray-400"></div>
                  <table class="table-auto w-full">
                      <thead>
                          <tr>
                              <th class="px-4 py-2"><b>SECTION</b></th>
                              <th class="px-4 py-2"><b>PAGE/s</b></th>
                          </tr>
                      </thead>
                      <tbody>
                          <!-- Loop through rows using Vue.js -->
                          <tr v-for="(row, index) in page_rows" :key="index">
                              <td class="px-4 border-t border-r border-gray-400">{{ row.column1 }}</td>
                              <td class="px-4 border-t border-gray-400">
                                  <input v-model="row.column2" class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm" type="text" placeholder="Enter page here" />
                              </td>
                          </tr>
                      </tbody>
                  </table>  
                  <div class="border-b border-gray-400 mt-8"></div>
                  <!-- save and update button -->
                  <div class="footer-end flex justify-end w-full mt-8">
                      <SecondaryButton class="border-btn text-base mr-2 never-disable" @click="closeModal_page()">Cancel</SecondaryButton>
                      <PrimaryButton type="button" class="bg-sidebar text-base" @click="savePageSetting">Save</PrimaryButton>
                  </div>
                </div>
            </div>
      </Modal>
  </SystemLayout>
</template>

<script>
import { inject } from 'vue';
import { mapActions, mapGetters } from 'vuex';
import axios from 'axios';
import SystemLayout from "../Layouts/SystemLayout.vue";
import YearPicker from "../Components/YearPicker.vue";
import Modal from "../Components/Modal.vue";
import PrimaryButton from "../Components/PrimaryButton.vue";
import SecondaryButton from "../Components/SecondaryButton.vue";
import Swal from "sweetalert2";

export default {
  components: { 
    YearPicker,
    SystemLayout,
    Modal,
    PrimaryButton,
    SecondaryButton
  },
  data() {
    return {
      rpt_type: 'Information Systems Strategic Plan',
      page_rows: [
          { column1: 'Part I. A. Department/Agency Vision/Mission Statement', column2: '' },
          { column1: 'Part I. B. Department/Agency Profile', column2: '' },
          { column1: 'Part I. C. The Department/Agency and Its Environment (Functional Interface Chart)', column2: '' },
          { column1: 'Part I. D. Present ICT Situation (Strategic Challenges)', column2: '' },
          { column1: 'Part I. E. Strategic Concerns for ICT Use', column2: '' },
          { column1: 'Part II. A. Conceptual Framework for Information Systems (Diagram of IS Interface)', column2: '' },
          { column1: 'Part II. B. Detailed Description of Proposed Information Systems', column2: '' },
          { column1: 'Part II. C. Databases Required', column2: '' },
          { column1: 'Part II. D. Network Layout', column2: '' },
          { column1: 'Part III. A. Internal ICT Projects', column2: '' },
          { column1: 'Part III. B. Cross-Agency ICT Projects', column2: '' },
          { column1: 'Part III. C. Performance Measurement Framework', column2: '' },
          { column1: 'Part IV. A. Deployment of ICT Equipment and Services', column2: '' },
          { column1: 'Part IV. B. ICT Organizational Structure', column2: '' },
          { column1: 'Part V. A. ICT Projects Implementation Schedule', column2: '' },
          { column1: 'Part V. B. Information Systems (IS) Implementation Schedule', column2: '' },
          { column1: 'Part V. C. Summary of Investments', column2: '' },
          { column1: 'Part V. D. Cost Breakdown', column2: '' },
      ],
      rpt_cy_start: "",
      rpt_cy_end: "",
      years: [],
      // selectedSection: null,
      selectedSection: 'Part I. A.',
      isModalVisible: false,
      agency: '',
      initialAgencyID: 0,
      pdfUrl: '',
      isLoading: false,
      error_cy: '',
      isOpen: false
    };
    
  },
  computed: {
        ...mapGetters('agency', ['agencyID'])
  },
  mounted(){
    this.getSelAgency();
    this.loadValues();
  },
  computed: {
        ...mapGetters('agency', ['agencyID'])
  },
  mounted(){
    this.getSelAgency();
    this.loadValues();
  },
  methods: {
    ...mapActions('agency', ['updateAgency']),
    loadValues(){
        this.agency = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
    },
    previewSpecificPage() {
      try {
        if(this.selectedSection == 'Table of Contents'){
          this.openModal_page(true);
        }else{
          const sectionPageMap = {
            'Part I. A.': 1,
            'Part I. B.': 2,
            'Part I. C.': 3,
            'Part I. D.': 4,
            'Part I. E.': 5,
            'Part II. A.': 6,
            'Part II. B.': 7,
            'Part II. C.': 8,
            'Part II. D.': 9,
            'Part III. A.': 10,
            'Part III. B.': 11,
            'Part III. C.': 12,
            'Part IV. A.': 13,
            'Part IV. B.': 14,
            'Part V. A.': 15,
            'Part V. B.': 16,
            'Part V. C.': 17,
            'Part V. D.': 18,
          };
          if(this.rpt_cy_start && this.rpt_cy_end){
            const pdfNumber = sectionPageMap[this.selectedSection] || null;
            // window.location.href = '/report/pdf/' + pdfNumber;
              // Post data to the route
              axios.post('/report/store-pdf', {
                rpt_type: this.rpt_type,
                rpt_cy_start: this.rpt_cy_start,
                rpt_cy_end: this.rpt_cy_end,
                selectedSection: pdfNumber,
                selectedAgency:  this.agency,
                pdfNumber: pdfNumber
              })
              .then(response => {
                this.isLoading = true;
                const routeData = '/report/generate-pdf/' + pdfNumber;
                axios.get(routeData)
                .then(response => {
                    this.isModalVisible = true;
                    this.pdfUrl = routeData;
                    this.isLoading = false;
                })
                .catch(error => {
                  console.error('Error fetching PDF:', error);
                  Swal.fire({
                      title: error.response.data.message || 'An unexpected error occurred',
                      icon: 'error',
                      confirmButtonText: 'OK'
                  }).then(() => {
                      this.isLoading = false;
                  });
                });
              })
              .catch(error => {
                  console.error('There was a problem with the fetch operation:', error);
              });
              this.error_cy = [''];
          }else{
            this.error_cy = ['This field is required.'];
          }
        }
      }catch (error) {
        console.error('There was a problem with the fetch operation:', error);
      } finally {
        this.isLoading = false;
      }
    },
    openModal_page(){
        this.isOpen = true;
    },
    closeModal_page(){
        this.isOpen = false;
    },
    closeModal() {
      this.isModalVisible = false;
    },
    handleYearUpdate(data) {
      this.rpt_cy_start = data['startYear'];
      this.rpt_cy_end = data['endYear'];
      this.error_cy = [''];
    },
    getSelAgency() {
      const globalStateAgency = inject('globalStateAgency');
      this.initialAgencyID = globalStateAgency.globalAgencyID;
    },
    checkAgency() {
      if (this.agencyID) {
        this.loadValues();
      }
    },
  },
  watch: {
        agencyID: 'checkAgency',
    },
};

</script>

<style scoped>
.modal-content {
  padding: 10px;
}
</style>
