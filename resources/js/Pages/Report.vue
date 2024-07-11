<template>
  <SystemLayout title="Report" label="Report">
    <div class="pb-10 bg-container border-container h-tab">
      <div class="mx-5 flex justify-between">
        <b><p class="mt-5 page-title">Report</p></b>
      </div>
      <div class="mx-5 mt-3">
        <div class="mt-4 bg-content rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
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
              <!-- <select name="rpt_cy_start" id="rpt_cy_start"
                      class="mt-6 mr-10 w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                      v-model="rpt_cy_start" required>
                <option value="" selected disabled>CY Start</option>
                <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
              </select>
              <select name="rpt_cy_end" id="rpt_cy_end"
                      class="mt-6 mr-10 w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                      :disabled="!rpt_cy_start"
                      v-model="rpt_cy_end" required>
                <option value="" selected disabled>CY End</option>
                <option v-for="year in cyEndOptions" :key="year" :value="year">{{ year }}</option>
              </select> -->
            </div>
            <select name="rpt_section" id="rpt_section"
                    class="mt-6 mr-10 block w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                    :disabled="!rpt_cy_end"
                    v-model="selectedSection">
              <option value="null" selected disabled>Select Section</option>
              <option value="Part I. A.">Part I. A. Department/Agency Vision/Mission Statement</option>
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
              <option value="Part V. D. Year 1">Part V. D. Year 1 Cost Breakdown</option>
              <option value="Part V. D. Year 2">Part V. D. Year 2 Cost Breakdown</option>
              <option value="Part V. D. Year 3">Part V. D. Year 3 Cost Breakdown</option>
            </select>
            <div class="w-full flex flex-row justify-end mt-12">
              <div class="flex flex-row gap-3">
                <button type="button"
                        class="inline-flex items-center px-8 py-3 bg-white border border-btn rounded-lg font-semibold text-sm txt-btn capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                        @click="previewSpecificPage">
                  <font-awesome-icon icon="fa-solid fa-print" color="#0C6787" class="text-xl mr-2"/> Preview
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="isModalVisible" class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
      <div class="bg-white w-3/4 h-3/4 p-5 rounded shadow-lg">
        <button @click="closeModal" class="float-right mb-2 text-black px-4 py-2 rounded font-semibold">X</button>
        <iframe :src="pdfUrl" width="100%" height="90%" class="border-0"></iframe>
      </div>
    </div>
  </SystemLayout>
</template>

<script>
import axios from 'axios';
import SystemLayout from "../Layouts/SystemLayout.vue";
import YearPicker from "../Components/YearPicker.vue";
import Swal from "sweetalert2";

export default {
  components: { 
    YearPicker,
    SystemLayout
  },
  data() {
    return {
      rpt_type: 'Information Systems Strategic Plan',
      rpt_cy_start: "",
      rpt_cy_end: "",
      years: [],
      selectedSection: null,
      isModalVisible: false,
      pdfUrl: ''
    };
  },
  mounted() {
    this.populateYears();
  },
  methods: {
    previewSpecificPage() {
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
        'Part V. D. Year 1': 18,
        'Part V. D. Year 2': 19,
        'Part V. D. Year 3': 20
      };

      const pdfNumber = sectionPageMap[this.selectedSection] || null;
      // window.location.href = '/report/pdf/' + pdfNumber;

       // Post data to the route
       axios.post('/report/pdf', {
        rpt_type: this.rpt_type,
        rpt_cy_start: this.rpt_cy_start,
        rpt_cy_end: this.rpt_cy_end,
        selectedSection: pdfNumber,
        pdfNumber: pdfNumber
      }, {
        responseType: 'blob'
      })
      .then(response => {
        this.isModalVisible = true;
        const url = window.URL.createObjectURL(new Blob([response.data], { type: 'application/pdf' }));
        this.pdfUrl = url;
      })
      .catch(error => {
        let message = 'There was an error';
        if(this.rpt_cy_start == '') {
          message = 'CY Start is required';
        } else if (this.rpt_cy_end == '') {
          message = 'CY End is required';
        } else if (!(pdfNumber > 0)) {
          message = 'Select a section first';
        }
        if(error.response.status == 404) {
          message = 'There is no data to output.';
        }
        Swal.fire({
                title: message,
                icon: 'error',
                confirmButtonText: 'OK'
            }); 
        console.error("There was an error posting the data:", error);
      });
    },
    closeModal() {
      this.isModalVisible = false;
    },
    handleYearUpdate(data) {
      this.rpt_cy_start = data['startYear'];
      this.rpt_cy_end = data['endYear'];
    },  
    populateYears() {
        const latestYear = (new Date().getFullYear()) + 5;
        const earliestYear = 2020;
        for (let year = latestYear; year >= earliestYear; year--) {
          this.years.push(year);
        }
    },
    updateCyEndOptions() {
      if (this.rpt_cy_start) {
        this.cyEndOptions = this.years.filter(year => year >= this.rpt_cy_start);
      } else {
        this.cyEndOptions = [];
      }
    },
  },
  computed: {
    cyEndOptions() {
      return this.rpt_cy_start ? this.years.filter(year => year >= this.rpt_cy_start) : this.years;
    },
  }
};
</script>

<style scoped>
.modal-content {
  padding: 10px;
}
</style>
