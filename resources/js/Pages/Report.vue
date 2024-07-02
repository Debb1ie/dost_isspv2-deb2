<template>
    <SystemLayout title="Report" label="Report">
        <div class="pb-10 bg-container border-container h-tab">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5 page-title">Report</p></b>
            </div>
            <div class="mx-5 mt-3 ">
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
                        <select name="rpt_cy" id="rpt_cy"
                                class="mt-6 mr-10 block w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                v-model="rpt_cy" required>
                            <option value="" selected disabled>Select CY</option>
                            <option value="2024-2026">CY 2024-2026</option>
                        </select>
`
`
                        <select name="rpt_section" id="rpt_section"
                                class="mt-6 mr-10 block w-full rounded-lg shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                v-model="selectedSection" required>
                            <option value="" selected>Select Section</option>
                            <option value="part1a">Part I. A. Department/Agency Vision/Mission Statement</option>
                            <option value="part1b">Part I. B. Department/Agency Profile</option>
                            <option value="part1c">Part I. C. The Department/Agency and Its Environment (Functional Interface Chart)</option>
                            <option value="part1d">Part I. D. Present ICT Situation (Strategic Challenges)</option>
                            <option value="part1e">Part I. E. Strategic Concerns for ICT Use</option>
                            <option value="part2a">Part II. A. Conceptual Framework for Information Systems (Diagram of IS Interface)</option>
                            <option value="part2b">Part II. B. Detailed Description of Proposed Information Systems</option>
                            <option value="part2c">Part II. C. Databases Required</option>
                            <option value="part2d">Part II. D. Network Layout</option>
                            <option value="part3a">Part III. A. Internal ICT Projects</option>
                            <option value="part3b">Part III. B. Cross-Agency ICT Projects</option>
                            <option value="part3c">Part III. C. Performance Measurement Framework</option>
                            <option value="part4a">Part IV. A. Deployment of ICT Equipment and Services</option>
                            <option value="part4b">Part IV. B. ICT Organizational Structure</option>
                            <option value="part5ab">Part V. A. ICT Projects Implementation Schedule</option>
                            <option value="part5ab">Part V. B. Information Systems (IS) Implementation Schedule</option>
                            <option value="part5c">Part V. C. Summary of Investments</option>
                            <option value="part5d">Part V. D. Year 1 Cost Breakdown</option>
                            <option value="part5d">Part V. D. Year 2 Cost Breakdown</option>
                            <option value="part5d">Part V. D. Year 3 Cost Breakdown</option>
                        </select>


                        <div class="w-full flex flex-row justify-end mt-12">
                            <div class="flex flex-row gap-3">
                                <button type="button"
                                    class="inline-flex items-center px-8 py-3 bg-white border border-btn rounded-lg font-semibold text-sm txt-btn capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                    @click="previewReport">
                                    <font-awesome-icon icon="fa-solid fa-print" color="#0C6787" class="text-xl mr-2"/> Preview
                                </button>
                            </div>
                        </div> 
                    </div>  
                </div>
            </div>
        </div>
    </SystemLayout>
</template>

<script>
import SystemLayout from "../Layouts/SystemLayout.vue";

export default {
  components: { SystemLayout },
  props: ["data", "errors"],
  data() {
    return {
      rpt_type: "Information Systems Strategic Plan",
      rpt_cy: "",
      selectedSection: "",
    };
  },
  methods: {
    previewReport() {
      if (this.selectedSection) {
        window.location.href = `/report/${this.selectedSection}`;
      } else {
        alert('Please select a report section to preview.');
      }
    },
  },
};
</script>
