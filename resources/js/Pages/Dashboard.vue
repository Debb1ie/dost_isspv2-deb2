<template>
    <SystemLayout title="Dashboard" label="Dashboard">
        <div class="pb-10 bg-container border-container h-tab">
            <div class="mx-5 flex justify-between">
                <label class="mt-4">
                    <b>
                        <p class="page-title">Dashboard</p>
                    </b>
                </label>
                <div class="mt-6 relative inline-flex items-center justify-center">
                    <div v-if="this.notifications.length > 0 && this.$page.props.auth.user.usr_level !== 1" 
                            class="inline-block bg-red-500 rounded-full w-6 h-6 absolute top-0 right-3 flex justify-center cursor-pointer hover:text-red-500" 
                            @click="setDropdown(!isDropDown)" 
                            :class="dropdownClassHover()"
                        >
                            <span class="text-xs" style="font-weight: bold;">{{ this.notifications.length }}</span>
                        </div>
                    <!-- ISSP Submission of Agency Focal Person when record is in preparation -->
                    <button v-if="this.$page.props.auth.user.usr_level == 3 && (stat_stage === 0 || stat_stage === 1 || stat_stage === 3)" type="button" class="mx-2 btn-submit square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="updateRecord('2')">
                        <span>For Approval</span>
                    </button>
                    <h1 v-else-if="this.$page.props.auth.user.usr_level == 3 && stat_stage === 2" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                        For Review/Approval
                    </h1>
                    <div v-else-if="this.$page.props.auth.user.usr_level == 3 && stat_stage > 3" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                            <span>Submitted</span>
                    </div>
                    <!-- ISSP Review/Approval of ISP Planner when record is for review/approval -->
                    <h1 v-if="this.$page.props.auth.user.usr_level == 2 && (stat_stage === 0 || stat_stage === 1)" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                        <span>For Review/Approval</span>
                    </h1>
                    <h1 v-else-if="this.$page.props.auth.user.usr_level == 2 && stat_stage === 3" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                        <span>For Revision</span>
                    </h1>
                    <button v-else-if="this.$page.props.auth.user.usr_level == 2 && stat_stage === 2" type="button" class="mx-2 btn-submit square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="updateRecord('5')">
                        <span>Submit</span>
                    </button>
                    <h1 v-else-if="this.$page.props.auth.user.usr_level == 2 && stat_stage > 3" class="chart-title text-right ml-4 mr-6 px-3 py-3.5" style="color:black; font-size: medium;">
                        <span>Submitted</span>
                    </h1>
                    <div v-if="isDropDown && stat_stage > 0" class="absolute bg-white text-gray-800 rounded p-3 shadow-lg notif-drp-dwn" style="width: 300px; max-width: none; margin: auto;">
                        <div class="overflow-auto max-h-64" style="max-height: 16rem; padding-right: 10px;">
                            <h2 class="border-b border-gray-400" style="color: #0C6787; font-weight: bolder;">Notifications</h2>
                            <ul v-for="notif in notifications" class="text-left flex flex-col gap-2 text-sm" style="display: flex; flex-wrap:wrap">
                                <li class="block px-4 py-2 text-sm text-gray-700 border-b border-gray-300" role="menuitem">
                                    <font-awesome-icon icon="fa-circle-user"/>
                                    <span class="text-black" style="font-weight:bolder; font-size: 16px;">{{ ' ' + this.admin }}</span> <br>
                                    <span :title="isShowMore(notif.sts_remarks)"
                                        :style="getStyle(notif.sts_remarks)" 
                                        style="padding-left: 20px; display: inline-block; max-width: 100%; word-break: break-word;"
                                        @click="expand"
                                    >{{ ellipse(notif.sts_remarks) }}</span><br>
                                    <font-awesome-icon icon="fa-calendar-days"/>
                                    <span class="text-blue-500">{{ ' ' + notif.formatted_date }}</span><br>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mx-10 mt-2 grid grid-cols-4 gap-5">
                <div class="my-6 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-chart">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center px-7 py-7">Budget</h1>
                        <Highchart ref="highchartsRef1" :chartData="totalBudgetChartData" @point-click="fetchDrilldownDataBudget">
                        </Highchart>
                    </div>
                </div>
                <div class="my-6 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-chart2">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden" style="position: relative;">
                        <h1 class="chart-title text-center px-7 py-7" style="color:white">Human Resources</h1>
                        <Highchart ref="highchartsRef2" :chartData="totalHumanResourcesChartData" @point-click="fetchDrilldownData">
                        </Highchart>
                    </div>
                </div>
                <div class="my-6 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-chart">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center px-7 py-7">Information Systems</h1>
                        <Highchart ref="highchartsRef3" :chartData="totalInformationSystemsChartData">
                        </Highchart>
                    </div>
                </div>
                <div class="my-6 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-chart2">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center text-white px-7 py-7" style="color:white !important">ICT Projects</h1>
                        <Highchart ref="highchartsRef4" :chartData="totalICTProjectsChartData">
                        </Highchart>
                    </div>
                </div>
            </div>
            <div class="mx-5" v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level == 1">
                <div class="my-2 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-sidebar">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                        <div class="flex justify-content items-center">
                            <h1 class="font-bold text-2xl text-white px-7 py-7" v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level == 1">ISSP Submission Status</h1>
                            <h1 class="font-bold text-2xl text-white px-7 py-7" v-if="this.$page.props.auth.user.usr_level != 1">Resource Requirements Submission Status</h1>
                            <button class="sel-rmrk mr-6" @click="notifyAll">
                                <font-awesome-icon icon="fa-solid fa-bell"/><b> Notification</b>
                            </button>
                        </div>
                        <!-- table -->
                        <div v-infinite-scroll="loadMore" infinite-scroll-disabled="loading" class = "scroll-table">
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
                            <template v-if="displayedAgencies.length > 0">
                                <tr v-for="agency in displayedAgencies" :key="agency.agn_id" class="hover:bg-gray-300 hover:text-gray-700" @click="chooseAgency(agency.agn_id, agency.agn_name)">
                                    <td class="pt-2 px-5 text-left align-middle">{{ agency.agn_name }}</td>
                                    <td class="pt-2 px-5 text-left align-middle">
                                    {{ agency.agn_cntct_fname }} {{ agency.agn_cntct_mi }} {{ agency.agn_cntct_lname }} {{ agency.agn_cntct_sfx }}
                                    </td>
                                    <td class="pt-2 px-5 text-left align-middle text-sm">{{ agency.agn_cntct_email }}<br>{{ agency.agn_cntct_num }}</td>
                                    <td class="pt-2 px-5 text-left align-middle">
                                    <span class="inline-block">
                                        {{ agency.sts_stage_desc }}
                                    </span>
                                    <label v-if = "agency.sts_stage === '5'" class="inline-block ml-2 btm-5">
                                        <input
                                        class="input"
                                        type="checkbox"
                                        :checked="isChecked"
                                        :value = "[agency.agn_id, agency.sts_ssp_id]"
                                        v-model="checked[agency.agn_id]"
                                        @change="toggleSwitch(agency.sts_agn_id, agency.sts_ssp_id)"
                                        />
                                        <span class="switch-admin" data-tooltip ="For Revision" title = "For revision"></span>
                                    </label>
                                    <label v-else></label>
                                    </td>
                                    <td v-if = "agency.sts_stage > '3'" class="pt-2 px-5 text-left align-middle">{{ agency.formatted_date }}</td>
                                    <td v-else class="pt-2 px-5 text-left align-middle">-</td>
                                </tr>
                            </template>
                            <template v-else-if="checker == false">
                                <tr>
                                    <td colspan="4"
                                        class="py-3 px-5 text-center align-text-top border-gray-300" style="padding-left: 20%;">
                                        Loading data...</td>
                                </tr>
                            </template>
                            <template  v-else-if="checker == true && displayedAgencies.length == 0">
                                <tr>
                                    <td colspan="5"
                                        class="py-3 px-5 text-center align-text-top border-gray-300">
                                        No data to display.</td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                    </div>
                        <RemarksModal :show="isRemarks" @close="closeModal" @confirm = "submitRemarks">
                            <template #title>
                                Remarks
                            </template>
                        </RemarksModal>
                        <RemarksModal :show="isNotify" @close="closeModalNotify" @confirm = "submitNotif">
                            <template #title>
                                Remarks
                            </template>
                        </RemarksModal>
                    </div>
                </div>
            </div>
            <div v-if="isLoading == true || checker == false" class = "loading-screen">
                <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
                    <div></div><div></div><div></div><div></div><div></div>
                </div></div>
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
import Dropdown from "../Components/Dropdown.vue";
import { mapActions } from 'vuex';
import Highchart from '../Components/Highchart.vue';
import { vInfiniteScroll } from '@vueuse/components';

export default {
    directives: {
        infiniteScroll: vInfiniteScroll,
    },
    components: {
        SystemLayout,
        Chart,
        Swal,
        RemarksModal,
        Dropdown,
        Highchart
    },
    props: ["data", "errors"],
    data() {
        return {
            totalBudgetChartData: {
                prefix: '₱',
                numColor: '#003548',
                legendColor: '#003446',
                title: 'Budget',
                legend: ['CO', 'MOOE'],
                mainData: [],
                drilldownData: [],
                backgroundColor: [
                        '#1FF3E2',
                        '#A9F8A3'
                    ],
                total: 0,
                isDrilldown: 0 // change to 0 when drilldown is applicable
            },
            totalHumanResourcesChartData: {
                prefix: '',
                numColor: '#B8D6E1',
                legendColor: '#B8D6E1',
                title: 'Human Resources',
                legend: ['Plantilla', 'Non-Permanent', 'COS'],
                mainData: [],
                drilldownData: [],
                backgroundColor: [
                        '#3a9142',
                        '#F68988',
                        '#249BE8'
                    ],
                total: 0,
                isDrilldown: 0
            },
            totalInformationSystemsChartData: {
                prefix: '',
                numColor: '#003548',
                legendColor: '#003446',
                title: 'Information System',
                legend: ['For Development', 'For Enhancement'],
                mainData: [],
                drilldownData: [],
                backgroundColor: [
                        '#1FF3E2',
                        '#A9F8A3',
                        '#9AE8FA'
                    ],
                total: 0,
                isDrilldown: 1
            },
            totalICTProjectsChartData: {
                prefix: '',
                numColor: '#B8D6E1',
                legendColor: '#B8D6E1',
                title: 'ICT Projects',
                legend: ['GAA', 'GIA', 'CA'],
                mainData: [],
                drilldownData: [],
                backgroundColor: [
                        '#3a9142',
                        '#F68988',
                        '#249BE8'
                    ],
                total: 0,
                isDrilldown: 1
            },
            stat_stage: 0,
            stat_remarks: '',
            budgetTotal: 0,
            totalHR: 0,
            totalIS: 0,
            totalICTProjects: 0,
            agencies: [],
            //selected calendar year
            startCY: null,
            endCY: null,
            isRemarks: false,
            isNotify: false,
            isDropDown: false,
            selectedStatus: null,
            remarks: '',
            notifications: [],
            isExpand: false,
            admin: '',
            id: 0,
            status: 0,
            checked: {},
            sortBy: '', 
            sortDir: 'asc',
            start:'',
            end:'',
            agency: '',
            isChecked: false,
            //selected agency for admin account
            initialAgencyID: 0,
            displayedCount: 5, // change the amount to adjust the number of rows shown in the IISP Table
            loading: false,
            isClick: false,
            isLoading: false,
            checker: false,
            // Define the colors array
            colors: [
                '#4379F2', '#5DEBD7', '#C5FF95', '#59B4C3', '#74E291',
                '#EFF396', '#40A2E3', '#BBE2EC', '#0D9276', '#7BD3EA',
                '#A1EEBD', '#F6F7C4', '#29ADB2', '#C5E898', '#61A3BA',
                '#FFFFDD', '#D2E0FB', '#F9F3CC', '#D7E5CA', '#8EACCD',
                '#78C1F3', '#9BE8D8', '#4FC0D0', '#A0D995', '#6FB2D2',
                '#28ABB9', '#16C79A', '#7FDBDA', '#ADE498', '#A7E9AF'
            ],
        };
    },
    computed: {
        //listen to year changes from the side menu
        ...mapGetters('year', ['startYear', 'endYear']),
        ...mapGetters('agency', ['agencyID']),
        displayedAgencies() {
            return this.agencies.slice(0, this.displayedCount);
        },
        getUniqueColor() {
            return this.getUniqueColorGenerator(this.colors);
        }
    },
    mounted(){
        this.getSelAgency();
        this.getSelCY();
        this.loadValues();
        document.body.style.overflowY = 'hidden';
        //console.log(this.displayedAgencies);
    },
    // created: function () {},
    methods: {
        ...mapActions('agency', ['updateAgency']),
        loadValues(){
            try{
                if(this.startYear > 0 && this.endYear > 0){ //dynamic year value
                    this.start = this.startYear;
                    this.end = this.endYear;
                }else if(this.startCY > 0 && this.endCY > 0){ // initial year value if any
                    this.start = this.startCY;
                    this.end = this.endCY;
                }else{
                    this.start = new Date().getFullYear();
                    this.end = new Date().getFullYear();
                }
                //check if initial or dynamic agency id variables has value
                if(this.$page.props.auth.user.usr_level !== 1) {
                    this.agency = this.$page.props.auth.user.usr_agn_id;
                }
                else {
                    this.agency = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
                }
                this.fetchStatus(this.start, this.end, this.agency);
                this.fetchTotalBudgetData(this.start, this.end, this.agency);
                this.fetchHRChartData(this.start, this.end, this.agency);
                this.fetchInfoSystemsData(this.start, this.end, this.agency);
                this.fetchICTProjectsData(this.start, this.end, this.agency);
                this.fetchAgencyProfiles(this.start, this.end, this.agency);
                this.getAdminName('1');
                console.log(this.agencies);
            }catch (error) {
                console.error('There was a problem with the fetch operation:', error);
            }
            finally {
                this.isLoading = false;
            }
        },
         getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        },
        fetchAgencyProfiles(start, end, agency) {
            axios.get("/api/agency-profiles/" + start + "/" + end + "/" + agency)
                .then(response => {
                    this.agencies = response.data;
                    this.checker = true;
                    if (response.data == null) {
                        this.checker = false;
                    }
                })
                .catch(error => {
                    console.error('Error fetching agency profiles:', error);
                });
        },
        fetchTotalBudgetData(start, end, agency) {
            axios.get("/api/total-budget-data/" + start + "/" + end + "/" + agency)
                .then(response => {
                    const totalBudgetData = response.data;
                    this.totalBudgetChartData.mainData = [
                        {
                            name: 'CO',
                            y: totalBudgetData.totalAmount > 0 ? Math.round((Number(totalBudgetData.co)/totalBudgetData.totalAmount) * 100) : 0,
                            value: '₱' + totalBudgetData.co.toLocaleString(),
                            drilldown: 'CO',
                            subtotal: Number(totalBudgetData.co)
                        },
                        {
                            name: 'MOOE',
                            y: totalBudgetData.totalAmount > 0 ? Math.round((Number(totalBudgetData.mooe)/totalBudgetData.totalAmount) * 100) : 0,
                            value: '₱' + totalBudgetData.mooe.toLocaleString(),
                            drilldown: 'MOOE',
                            subtotal: Number(totalBudgetData.mooe)
                        }
                    ];
                    this.totalBudgetChartData.total = totalBudgetData.totalAmount;
                    this.budgetTotal = totalBudgetData.totalAmount;
                })
                .catch(error => {
                    console.error('Error fetching total budget data:', error);
                });
        },
        fetchHRChartData(start, end, agency) {
            axios.get("/api/hr-data/" + start + "/" + end + "/" + agency)
            .then(response => {
                const hrData = response.data;
                this.totalHumanResourcesChartData.mainData = [
                    {
                        name: 'Plantilla',
                        y: hrData.totalHR > 0 ? Math.round((Number(hrData.plantilla)/hrData.totalHR) * 100) : 0,
                        value: hrData.plantilla.toLocaleString(),
                        drilldown: 'Plantilla',
                        subtotal: Number(hrData.plantilla)
                    },
                    {
                        name: 'COS',
                        y: hrData.totalHR > 0 ? Math.round((Number(hrData.contractOfService)/hrData.totalHR) * 100) : 0,
                        value: hrData.contractOfService.toLocaleString(),
                        drilldown: 'COS',
                        subtotal: Number(hrData.contractOfService)
                    },
                    {
                        name: 'Non-Permanent',
                        y: hrData.totalHR > 0 ? Math.round((Number(hrData.nonPermanent)/hrData.totalHR) * 100) : 0,
                        value: hrData.nonPermanent.toLocaleString(),
                        drilldown: 'Non-Permanent',
                        subtotal: Number(hrData.nonPermanent)
                    }
                ];
                this.totalHumanResourcesChartData.total = hrData.totalHR;
                this.totalHR = hrData.totalHR;
            })
                .catch(error => {
                console.error('Error fetching HR chart data:', error);
            });
        },
        fetchDrilldownData(category) {
            if(this.isClick) return;

            this.isClick = true;
            axios.get("/api/hr-drilldown/" + category + "/" + this.start + "/" + this.end + "/" + this.agency)
                .then(response => {
                    const drilldownData = response.data.map(item => ({
                        name: item[0], // Assuming item[0] is the name
                        y: Number(item[1]), // Assuming item[1] is the percentage
                        value: Number(item[2]).toLocaleString(), // Assuming item[2] is the value
                    }));
                    
                    const totalVal = drilldownData.reduce((acc, item) => acc + item.y, 0); // Calculate total percentage
                    
                    this.totalHumanResourcesChartData.drilldownData = [
                        {
                        name: category,
                        id: category,
                        data: drilldownData,
                        total: totalVal,
                        tooltip: {
                            headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                            pointFormat: '<span style="color:{point.color}">{point.name}</span>: ' +
                            '({point.y}%)&nbsp;<b>{point.value}</b> of total<br/>'
                        }
                        }
                    ];  

                    if (this.$refs.highchartsRef2) {
                        this.$refs.highchartsRef2.updateChartData();
                        this.isClick = false;
                    }
                })
                .catch(error => {
                console.error('Error fetching drilldown data:', error);
            });
        },
        fetchDrilldownDataBudget(category) {
            if(this.isClick) return;

            this.isClick = true;
            axios.get("/api/budget-drilldown/" + category + "/" + this.start + "/" + this.end + "/" + this.agency)
                .then(response => {
                    const drilldownData = response.data.map(item => ({
                        name: item[0], // Assuming item[0] is the name
                        y: Number(item[1]), // Assuming item[1] is the percentage
                        value: '₱' + Number(item[2]).toLocaleString(), // Assuming item[2] is the value
                    }));
                    
                    const totalVal = drilldownData.reduce((acc, item) => acc + item.y, 0); // Calculate total percentage
                    
                    this.totalBudgetChartData.drilldownData = [
                        {
                        name: category,
                        id: category,
                        data: drilldownData,
                        total: totalVal,
                        tooltip: {
                            headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                            pointFormat: '<span style="color:{point.color}">{point.name}</span>: ' +
                            '({point.y}%)&nbsp;<b>{point.value}</b> of total<br/>'
                            },
                        colors: this.colors.map(() => this.getUniqueColor())
                        }
                    ];  

                if (this.$refs.highchartsRef1) {
                    this.$refs.highchartsRef1.updateChartData();
                    this.isClick = false;
                }
                })
                .catch(error => {
                console.error('Error fetching drilldown data:', error);
            });
        },
        fetchInfoSystemsData(start, end, agency) {
            axios.get("/api/info-systems-data/" + start + "/" + end + "/" + agency)
                .then(response => {
                    const infoSystemsData = response.data;
                    this.totalInformationSystemsChartData.mainData = [
                        {
                            name: 'For Development',
                            y: infoSystemsData.totalIS > 0 ? Math.round((Number(infoSystemsData.forDevelopment)/infoSystemsData.totalIS) * 100) : 0,
                            value: infoSystemsData.forDevelopment,
                        },
                        {
                            name: 'For Enhancement',
                            y: infoSystemsData.totalIS > 0 ? Math.round((Number(infoSystemsData.forEnhancement)/infoSystemsData.totalIS) * 100) : 0,
                            value: infoSystemsData.forEnhancement,
                        }
                    ];
                    this.totalInformationSystemsChartData.total = infoSystemsData.totalIS;
                    this.totalIS = infoSystemsData.totalIS;
                })
                .catch(error => {
                    console.error('Error fetching Info Systems chart data:', error);
                });
        },
        fetchICTProjectsData(start, end, agency) {
            axios.get("/api/ict-projects-data/" + start + "/" + end + "/" + agency)
                .then(response => {
                    const ICTProjectsData = response.data;
                    this.totalICTProjectsChartData.mainData = [
                        {
                            name: 'GAA',
                            y: ICTProjectsData.totalICTProjects > 0 ? Math.round((Number(ICTProjectsData.gaa)/ICTProjectsData.totalICTProjects) * 100) : 0,
                            value: ICTProjectsData.gaa,
                        },
                        {
                            name: 'GIA',
                            y: ICTProjectsData.totalICTProjects > 0 ? Math.round((Number(ICTProjectsData.gia)/ICTProjectsData.totalICTProjects) * 100) : 0,
                            value: ICTProjectsData.gia,
                        },
                        {
                            name: 'CA',
                            y: ICTProjectsData.totalICTProjects > 0 ? Math.round((Number(ICTProjectsData.ca)/ICTProjectsData.totalICTProjects) * 100) : 0,
                            value: ICTProjectsData.ca,
                        }
                    ];
                    this.totalICTProjectsChartData.total = ICTProjectsData.totalICTProjects;
                    this.totalICTProjects = ICTProjectsData.totalICTProjects;
                })
                .catch(error => {
                    console.error('Error fetching ICT Projects chart data:', error);
                });
        },
        fetchStatus(start, end, agency) {
            axios.get("/get-status/" + start + "/" + end + "/" + agency)
                .then(response => {
                    //get issp status details
                    this.stat_remarks = response.data.get_status.sts_remarks ? response.data.get_status.sts_remarks : null;
                    this.stat_stage = response.data.get_status.sts_stage > 0 ? response.data.get_status.sts_stage : 0;
                    //get notifications
                    this.notifications = response.data.result;
                })
                .catch(error => {
                    console.error('Error fetching agency profiles:', error);
                });
        },
        async updateRecord(status){
            this.isLoading = true;
            try {
                const response  = await axios.post('/update-status/' + status + "/" + this.start + "/" + this.end, {
                    headers: {
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    }
                });
                // console.log(response);
                if (response.data.status === 'error') {
                    // Update errors object with validation errors
                    Swal.fire({
                        icon: 'warning',
                        title: 'Report is incomplete.',
                        html: 'Please review the form/s and ensure that all required fields are provided before submitting.'
                        //html: 'Please review the form and ensure that all required fields are provided before submitting.<br><hr><br>The following fields are required: ' + response.data.errors.map(error => `<div class="mb-1">${error}</div>`).join(''), // Format errors with line breaks
                    });
                } else{
                    Swal.fire({
                        icon: 'success',
                        title: "ISSP submitted successfully.",
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        // this.isLoading = true;
                        // this.loadValues();
                        window.location.reload();
                    });
                }
            } catch (error) {
                // Handle network errors or other unexpected errors
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was a problem with the form submission.',
                });
                console.error('There was a problem with the fetch operation:', error);
            }
            finally {
                this.isLoading = false;
            }
        },
        async loadData(){
            this.isLoading = true;
            // Define the minimum loading time
            const minLoadingTime = 1500; // 1.5 seconds

            // Start the timer
            const startTime = Date.now();

            // Function to handle hiding the loading indicator
            const hideLoading = () => {
                const elapsedTime = Date.now() - startTime;
                const delay = Math.max(0, minLoadingTime - elapsedTime);
                
                // Ensure that `this.isLoading` is set to false after the minimum time
                setTimeout(() => {
                    this.isLoading = false;
                }, delay);
            };
            try {
                // Introduce a delay for minimum loading time
                await new Promise(resolve => setTimeout(resolve, minLoadingTime));
         
                await this.loadValues();
                this.$refs.highchartsRef1.renderChart();
                this.$refs.highchartsRef2.renderChart();
            } catch (error) {
                console.error('There was a problem with the fetch operation:', error);
            } finally {
                // Ensure the loading indicator is hidden after the minimum display time
                hideLoading();
            }
        },
        checkYears() {
            if (this.start && this.end) {
                this.loadData();
            }
        },
        checkAgency() {
            if (this.agencyID) {
                this.loadData();
            }
        },
        //get initial global value of agency id
        getSelAgency() {
            const globalStateAgency = inject('globalStateAgency');
            this.initialAgencyID = globalStateAgency.globalAgencyID;
        },
        getSelCY() {
            const globalState = inject('globalState');
            this.startCY = globalState.globalStartCY;
            this.endCY = globalState.globalEndCY;
        },
        updateRecordFromAdmin(status, agencyID, sspID, remarks) {
            try {
                axios.post('/update-status-admin/' + status + '/' + agencyID + '/' + sspID + '/' + remarks, {
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
            })
                // Handle success
            } catch (error) {
                console.error('There was a problem with the fetch operation:', error);
            }
        },
        closeModal() {
            this.isChecked = false;
            this.isRemarks = false;
            this.remarks = null;
            this.checked = {};
        },
        async submitNotif(updatedRemarks) {
            this.remarks = updatedRemarks;
            this.isLoading = true;
            
            const promises = this.agencies.map(agn => {
                if(agn.sts_stage < 9 && agn.sts_stage > 0) {
                    return this.updateRecordFromAdmin(agn.sts_stage, agn.agn_id, agn.sts_ssp_id, this.remarks);
                }
            })
            try {
                await Promise.all(promises);
                Swal.fire({
                    icon: 'success',
                    title: 'Notification remarks added successfully.',
                    confirmButtonColor: '#0c6bcb',
                }).then(() => {
                    this.fetchAgencyProfiles(this.start, this.end);
                });
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was a problem with the form submission.',
                });
            }
            finally {
                this.isLoading = false;
            }
            this.isNotify = false;
        },
        async submitRemarks(updatedRemarks) {
            this.remarks = updatedRemarks;
            this.isLoading = true;
            const promises = Object.keys(this.checked).map(agn_id => {
                // Access agn_id and ssp_id from the checked object
                const ssp_id = this.checked[agn_id].ssp_id;  // If using Option 1 (Object)
                // Or:

                // Pass both agn_id and ssp_id to updateRecordFromAdmin
                return this.updateRecordFromAdmin(3, agn_id, ssp_id, this.remarks);
            });
            try {
                await Promise.all(promises);
                Swal.fire({
                    icon: 'success',
                    title: 'Remarks added successfully.',
                    confirmButtonColor: '#0c6bcb',
                }).then(() => {
                    this.fetchAgencyProfiles(this.start, this.end);
                });
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was a problem with the form submission.',
                });
            }
            finally {
                this.isLoading = false;
            }
            this.isRemarks = false;
        },
        openModal() {
            this.isRemarks = true;
            this.remarks = 'Your ISSP is now open for Revision.';
        },
        openModalNotify() {
            this.isNotify = true;
            this.remarks = '';
        },
        closeModalNotify() {
            this.isNotify = false;
        },
        toggleSwitch(agn_id, ssp_id) {
            this.checked[agn_id] = { agn_id: agn_id, ssp_id: ssp_id };
            this.isChecked = true;
            if (this.checked[agn_id]) {
                this.openModal();
            }
        },
        notifyAll() {
            this.openModalNotify();
        },
        checkSts(){
            let submitted = false;
            this.agencies.forEach(agency => {
                if(agency.sts_stage === '5'){
                    submitted = true;
                    return submitted;
                }
            })
            return submitted;
        },
        sortColumn(column) {
            // Toggle sorting direction if sorting the same column

            this.sortBy = column;
            if (this.sortBy === column) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                // Reset sorting direction when sorting a new column
                this.sortDir = 'asc';
            }

            this.agencies.sort((a, b) => {
                const aValue = a[column] || '';
                const bValue = b[column] || '';
                return this.sortDir === 'asc' ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
            });
        },
        async chooseAgency(agncyId, agnName) {
            this.isLoading = true;
            try {
                await axios.get('/get-agency-id-admin/' + agncyId, {
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
                })
                localStorage.setItem("agencyID", agncyId);
                localStorage.setItem("agencyName", agnName);
                this.updateAgency(agncyId);
                // Handle success
            } catch (error) {
                console.error('There was a problem with the fetch operation:', error);
            }finally {
                this.isLoading = false;
            }
        },
        setDropdown: function (value) {
            this.isDropDown = value;
        },
        dropdownClassHover() {
            if (this.isDropDown === true) {
                return "px-3 py-1 bg-white rounded text-red-500 cursor-pointer duration-200";
            }
            return "px-3 py-1 hover:bg-white rounded text-white cursor-pointer duration-200";
        },
        expand(){
            this.isExpand = !this.isExpand;
        },
        getStyle(remarks) {
        if (remarks.length > 126) {
            return this.isExpand
            ? ''
            : ' max-height: 100px; overflow: hidden; text-overflow: ellipsis;';
        }
            return 'display: inline-block; max-width: 150px;';
        },
        ellipse(remarks) {
        if (remarks.length > 126 && !this.isExpand) {
            return remarks.substring(0, 126) + '...';
        }
            return remarks;
        },
        isShowMore(remarks) {
            return remarks.length > 126 ? 'Click to show more...' : ''
        },
        getAdminName(usr_lvl) {
            axios.get("/get-admin/" + usr_lvl)
                .then(response => {
                    this.admin = response.data[0].usr_fname + ' ' + response.data[0].usr_mname + ' ' + response.data[0].usr_lname;
                })
                .catch(error => {
                    console.error('Error fetching agency profiles:', error);
                });
        },
        loadMore() {
            if (this.displayedCount < this.agencies.length) {
                this.displayedCount += 5; // change the amount to adjust the number of rows added whenever scroll reached the bottom
            }
        },
        getUniqueColorGenerator(colors) {
            let availableColors = [...colors];
            let usedColors = [];

            function getRandomColor() {
                if (availableColors.length === 0) {
                    availableColors = [...usedColors];
                    usedColors = [];
                }

                const randomIndex = Math.floor(Math.random() * availableColors.length);
                const color = availableColors.splice(randomIndex, 1)[0];
                usedColors.push(color);
                return color;
            }

            return getRandomColor;
        }
    },

    watch: {
        startYear: 'checkYears',
        endYear: 'checkYears',
        agencyID: 'checkAgency',
    },
};
</script>
