<template>
    <SystemLayout title="Dashboard" label="Dashboard">
        <div class="pb-10 bg-container border-container h-tab">
            <div class="mx-5 flex justify-between">
                <label class="mt-4">
                    <b>
                        <p class="page-title">Dashboard</p>
                    </b>
                </label>
                <div class="text-right w-full mt-6">
                    <!-- ISSP Submission of Agency Focal Person when record is in preparation -->
                    <button v-if="this.$page.props.auth.user.usr_level == 3 && this.$page.props.check_status !== null && this.$page.props.check_status.sts_stage !== null && (this.$page.props.check_status.sts_stage === 1 || this.$page.props.check_status.sts_stage === 3)" type="button" class="mx-2 btn-submit square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="updateRecord('2')">
                        <span>Submit</span>
                    </button>
                    <h1 v-else-if="this.$page.props.auth.user.usr_level == 3 && this.$page.props.check_status !== null && this.$page.props.check_status.sts_stage !== null && this.$page.props.check_status.sts_stage === 2" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                        For Review/Approval
                    </h1>
                    <h1 v-else-if="this.$page.props.auth.user.usr_level == 3 && this.$page.props.check_status !== null && this.$page.props.check_status.sts_stage !== null && (this.$page.props.check_status.sts_stage !== 1 || this.$page.props.check_status.sts_stage !== 2 || this.$page.props.check_status.sts_stage !== 3)" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                        Approved
                    </h1>
                    <!-- ISSP Review/Approval of ISP Planner when record is for review/approval -->
                    <h1 v-else-if="this.$page.props.auth.user.usr_level == 2 && this.$page.props.check_status !== null && this.$page.props.check_status.sts_stage !== null && this.$page.props.check_status.sts_stage === 1" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                        <span>For revision</span>
                    </h1>
                    <button v-if="this.$page.props.auth.user.usr_level == 2 && this.$page.props.check_status !== null && this.$page.props.check_status.sts_stage !== null && this.$page.props.check_status.sts_stage === 2" type="button" class="mx-2 btn-submit square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="updateRecord('4')">
                        <span>Approve</span>
                    </button>
                    <h1 v-else-if="this.$page.props.auth.user.usr_level == 2 && this.$page.props.check_status !== null && this.$page.props.check_status.sts_stage !== null && this.$page.props.check_status.sts_stage === 3" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                        <span>For revision</span>
                    </h1>
                    <h1 v-else-if="this.$page.props.auth.user.usr_level == 2 && this.$page.props.check_status !== null && this.$page.props.check_status.sts_stage !== null && (this.$page.props.check_status.sts_stage !== 1 || this.$page.props.check_status.sts_stage !== 2 || this.$page.props.check_status.sts_stage !== 3)" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                        <span>Approved</span>
                    </h1>
                </div>
            </div>
            <div class="mx-10 mt-2 grid grid-cols-4 gap-5">
                <div class="my-6 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-chart">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center px-7 py-7">Budget</h1>
                        <Chart :chartData="totalBudgetChartData">
                            <div>
                                <p>&#8369 {{ budgetTotal }}</p>
                            </div>
                        </Chart>
                    </div>
                </div>
                <div class="my-6 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-chart2">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center px-7 py-7" style="color:white !important">Human Resources</h1>
                        <Chart :chartData="totalHumanResourcesChartData">
                            <div>
                                <p class="text-white text-center">{{ totalHR }}</p>
                            </div>
                        </Chart>
                    </div>
                </div>
                <div class="my-6 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-chart">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center px-7 py-7">Information Systems</h1>
                        <Chart :chartData="totalInformationSystemsChartData">
                            <div>
                                <p>{{ totalIS }}</p>
                            </div>
                        </Chart>
                    </div>
                </div>
                <div class="my-6 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-chart2">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center text-white px-7 py-7" style="color:white !important">ICT Projects</h1>
                        <Chart :chartData="totalICTProjectsChartData">'
                            <div>
                                <p class="text-white text-center">{{ totalICTProjects }}</p>
                            </div>
                        </Chart>
                    </div>
                </div>
            </div>
            <div class="mx-5" v-if="this.$page.props.auth.user.usr_level == 1">
                <div class="my-2 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-sidebar">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                        <h1 class="font-bold text-2xl text-white px-7 py-7" v-if="this.$page.props.auth.user.usr_level == 1">ISSP Submission Status</h1>
                        <h1 class="font-bold text-2xl text-white px-7 py-7" v-if="this.$page.props.auth.user.usr_level != 1">Resource Requirements Submission Status</h1>
                        <!-- table -->
                        <table class="mx-2 w-full border-0 border-collapse">
                            <thead class="border-0 mx-5 text-white bg-sidebar">
                                <!-- columns (head) -->
                                <tr class="border-0 mx-5 p-3 text-white">
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <div class="flex items-center">
                                            <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="sortColumn('agn_name')">
                                                <!-- Render both up and down arrows -->
                                                <span style="margin-bottom: -4.9px;" class="hover:text-gray-500 text-xs">▲</span>
                                                <span class="hover:text-gray-500 text-xs">▼</span>
                                            </div>
                                            <div class="text-left"><b>Organizational Unit</b></div>
                                        </div>
                                    </td>
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <b>Focal Person </b>
                                    </td>
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <b>Contact Details </b>
                                    </td>
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <div class="flex items-center">
                                            <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="sortColumn('sts_stage')">
                                                <!-- Render both up and down arrows -->
                                                <span style="margin-bottom: -4.9px;" class="hover:text-gray-500 text-xs">▲</span>
                                                <span class="hover:text-gray-500 text-xs">▼</span>
                                            </div>
                                            <div class="text-left"><b>Submission Status</b></div>
                                        </div>
                                    </td>
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <b>Last Update </b>
                                    </td>
                                </tr>
                            </thead>
                            <tbody class="text-gray-300 bg-sidebar">
                                <tr v-for="agency in agencies" :key="agency.agn_id" class="hover:bg-gray-300 hover:text-gray-700">
                                    <td class="pt-2 px-5 text-left align-middle">{{ agency.agn_name }}</td>
                                    <td class="pt-2 px-5 text-left align-middle">
                                        {{ agency.agn_cntct_fname }} {{ agency.agn_cntct_mi }} {{ agency.agn_cntct_lname }}
                                    </td>
                                    <td class="pt-2 px-5 text-left align-middle text-sm">{{ agency.agn_cntct_email }}<br>{{ agency.agn_cntct_num }}</td>
                                    <td v-if="agency.sts_stage_desc === 'In Preparation' || agency.sts_stage === 'No Activity' " class="pt-2 px-5 text-left align-middle">{{ agency.sts_stage_desc }}</td>
                                    <select v-else-if = "agency.sts_stage !== 'In Preparation'" class="mt-1 py-2 sts-agn text-left" @change ="checkStatus($event.target.value, agency.sts_agn_id)" v-model = "agency.sts_stage">
                                        <option value="2"> For Review/Approval</option>
                                        <option value="3"> For Revision</option>
                                        <option value="4"> Approved</option>
                                        <option value="5"> Submitted</option>
                                        <option value="6"> Reviewed</option>
                                        <option value="7"> Submitted to DICT</option>
                                        <option value="8"> Completed</option>
                                    </select>
                                    <td class="pt-2 px-5 text-left align-middle">{{ agency.formatted_date }}</td>   
                                </tr>
                            </tbody>
                        </table>
                        <RemarksModal :show="isRemarks" @close="closeModal" @confirm = "submitRemarks">
                            <template #title>
                                Remarks
                            </template>
                        </RemarksModal>
                    </div>
                </div>
            </div>
            
        </div>
    </SystemLayout>
</template>

<script>
import { inject } from 'vue';
import SystemLayout from "../Layouts/SystemLayout.vue";
import Chart from "../Components/Chart.vue";
import axios from 'axios';
import Swal from "sweetalert2";
import { mapGetters } from 'vuex';
import RemarksModal from "../Components/RemarksModal.vue";

export default {
    components: {
        SystemLayout,
        Chart,
        Swal,
        RemarksModal
    },
    props: ["data", "errors"],
    data() {
        return {
            totalBudgetChartData: {
                labels: ['CO', 'MOOE', 'PS'],
                //labels: ['GIA', 'GAA'],
                datasets: [{
                    label: 'Budget',
                    data: [],
                    backgroundColor: [
                        '#1FF3E2',
                        '#A9F8A3',
                        '#9AE8FA'
                    ],
                    hoverOffset: 4
                }]
            },
            totalHumanResourcesChartData: {
                labels: ['Plantilla', 'COS', 'Non-Permanent'],

                datasets: [{
                    label: 'Human Resources',
                    data: [],
                    backgroundColor: [
                        '#38817B',
                        '#F68988',
                        '#249BE8'
                    ],
                    hoverOffset: 4
                }]
            },
            totalInformationSystemsChartData: {
                labels: ['For Development', 'For Enhancement'],
                datasets: [{
                    label: 'Information Systems',
                    data: [],
                    backgroundColor: [
                        '#9AE8FA',
                        '#A9F8A3'
                    ],
                    hoverOffset: 4
                }]
            },
            totalICTProjectsChartData: {
                labels: ['GAA', 'GIA', 'CA'],
                datasets: [{
                    label: 'ICT Projects',
                    data: [],
                    backgroundColor: [
                        'rgba(198,134,141,255)',
                        'rgba(56,129,123,255)',
                        'rgba(36,155,232,255)'
                    ],
                    hoverOffset: 4
                }]
            },
            budgetTotal: 0,
            totalHR: 0,
            totalIS: 0,
            totalICTProjects: 0,
            agencies: [],
            //selected calendar year
            startCY: null,
            endCY: null,
            isRemarks: false,
            selectedStatus: null,
            remarks: '',
            id: 0,
            status: 0,
        };
    },
    computed: {
        //listen to year changes from the side menu
        ...mapGetters(['startYear', 'endYear'])
    },
    created() {
        let start,end;

        if(this.startYear > 0 && this.endYear > 0){ //dynamic year value
            start = this.startYear;
            end = this.endYear;
        }else if(this.startCY > 0 && this.endCY > 0){ // initial year value if any
            start = this.startCY;
            end = this.endCY;
        }else{
            start = new Date().getFullYear();
            end = new Date().getFullYear();
        }
        this.fetchTotalBudgetData(start, end);
        this.fetchHRChartData(start, end);
        this.fetchInfoSystemsData(start, end);
        this.fetchICTProjectsData(start, end);
        this.fetchAgencyProfiles(start, end);
    },

    // created: function () {},
    methods: {
         getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        },
        fetchAgencyProfiles(start, end) {
            axios.get("/api/agency-profiles/" + start + "/" + end)
                .then(response => {
                    this.agencies = response.data;
                })
                .catch(error => {
                    console.error('Error fetching agency profiles:', error);
                });
        },
        fetchTotalBudgetData(start, end) {
            axios.get("/api/total-budget-data/" + start + "/" + end)
                .then(response => {
                    const totalBudgetData = response.data;
                    this.totalBudgetChartData.datasets[0].data = [
                        totalBudgetData.co,
                        totalBudgetData.mooe,
                        totalBudgetData.ps,
                    ];
                    this.budgetTotal = totalBudgetData.totalAmount;
                })
                .catch(error => {
                    console.error('Error fetching total budget data:', error);
                });
        },
        fetchHRChartData(start, end) {
            axios.get("/api/hr-data/" + start + "/" + end)
                .then(response => {
                    const hrData = response.data;
                    this.totalHumanResourcesChartData.datasets[0].data = [
                        hrData.plantilla,
                        hrData.contractOfService,
                        hrData.nonPermanent
                    ];
                    this.totalHR = hrData.totalHR;
                })
                .catch(error => {
                    console.error('Error fetching HR chart data:', error);
                });
        },
        fetchInfoSystemsData(start, end) {
            axios.get("/api/info-systems-data/" + start + "/" + end)
                .then(response => {
                    const infoSystemsData = response.data;
                    this.totalInformationSystemsChartData.datasets[0].data = [
                        infoSystemsData.forDevelopment,
                        infoSystemsData.forEnhancement
                    ];
                    this.totalIS = infoSystemsData.totalIS;
                })
                .catch(error => {
                    console.error('Error fetching Info Systems chart data:', error);
                });
        },
        fetchICTProjectsData(start, end) {
            axios.get("/api/ict-projects-data/" + start + "/" + end)
                .then(response => {
                    const ICTProjectsData = response.data;
                    this.totalICTProjectsChartData.datasets[0].data = [
                        ICTProjectsData.gaa,
                        ICTProjectsData.gia,
                        ICTProjectsData.ca
                    ];
                    this.totalICTProjects = ICTProjectsData.totalICTProjects;
                })
                .catch(error => {
                    console.error('Error fetching ICT Projects chart data:', error);
                });
        },
        async updateRecord(status){
            try {
                fetch('/update-status/' + status, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
                })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    // return response.json();
                })
                .then((data) => {
                    // Handle success
                    Swal.fire({
                        icon: 'success',
                        title: "ISSP record's status updated successfully.",
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        window.location.reload();
                    });
                })
                .catch((error) => {
                    // Handle error
                    console.error("Failed to delete data:", error.message);
                });
            } catch (error) {
                // Handle network errors or other unexpected errors
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was a problem with the form submission.',
                });
                console.error('There was a problem with the fetch operation:', error);
            }
        },
        checkYears() {
            if (this.startYear && this.endYear) {
                this.fetchTotalBudgetData(this.startYear, this.endYear);
                this.fetchHRChartData(this.startYear, this.endYear);
                this.fetchInfoSystemsData(this.startYear, this.endYear);
                this.fetchICTProjectsData(this.startYear, this.endYear);
                this.fetchAgencyProfiles(this.startYear, this.endYear);
            }
        },
        getSelCY() {
            const globalState = inject('globalState');
            this.startCY = globalState.globalStartCY;
            this.endCY = globalState.globalEndCY;
        },
        async updateRecordFromAdmin(status, id, remarks){
                try {
                fetch('/update-status-admin/' + status + '/' + id + '/' + remarks, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
                })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    // return response.json();
                })
                .then((data) => {
                    // Handle success
                    Swal.fire({
                        icon: 'success',
                        title: "ISSP record's status updated successfully.",
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        window.location.reload();
                    });
                })
                .catch((error) => {
                    // Handle error
                    console.error("Failed to delete data:", error.message);
                });
            } catch (error) {
                // Handle network errors or other unexpected errors
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was a problem with the form submission.',
                });
                console.error('There was a problem with the fetch operation:', error);
            }
        },
        closeModal(){
            this.isRemarks = false;
            window.location.reload();
        },
        submitRemarks(updatedRemarks) {
            this.remarks = updatedRemarks;
            this.updateRecordFromAdmin(this.status, this.id, this.remarks);
            this.isRemarks = false;
        },
        checkStatus(status, id) {
            if(status == '3'){
                    this.status = status;
                    this.id = id;
                    this.isRemarks = true;
            }
            else {
                this.updateRecordFromAdmin(status, id, null);
            }
        }
    },
    watch: {
        startYear: 'checkYears',
        endYear: 'checkYears',
    },
};
</script>
