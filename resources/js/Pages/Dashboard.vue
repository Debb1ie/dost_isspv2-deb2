<template>
    <SystemLayout title="Dashboard" label="Dashboard">
        <!-- Main container with responsive padding -->
        <div class="pb-10 bg-container border-container h-tab">
            <!-- Header section with responsive layout and text size -->
            <div class="mx-4 md:mx-5 flex flex-wrap justify-between items-center">
                <label class="mt-4">
                    <b>
                        <!-- Responsive page title size -->
                        <p class="page-title text-2xl lg:text-3xl">Dashboard</p>
                    </b>
                </label>
                <!-- Right-aligned buttons/status area -->
                <div class="mt-4 md:mt-6 relative inline-flex items-center justify-center">
                    <!-- Note: The v-if logic for different user roles is kept as is -->
                    <button
                        v-if="$page.props.auth.user.usr_level == 3 && (stat_stage === 0 || stat_stage === 1 || stat_stage === 3)"
                        type="button" class="mx-2 btn-submit square-md shadow-lg" @click="updateRecord('2')">
                        <span>For Approval</span>
                    </button>
                    <h1 v-else-if="$page.props.auth.user.usr_level == 3 && stat_stage === 2"
                        class="chart-title text-right px-3 py-3.5 text-sm md:text-base font-semibold">
                        For Review/Approval
                    </h1>
                    <div v-else-if="$page.props.auth.user.usr_level == 3 && stat_stage > 3"
                        class="chart-title text-right px-3 py-3.5 text-sm md:text-base font-semibold">
                        <span>Submitted</span>
                    </div>

                    <h1 v-if="$page.props.auth.user.usr_level == 2 && (stat_stage === 0 || stat_stage === 1)"
                        class="chart-title text-right px-3 py-3.5 text-sm md:text-base font-semibold">
                        <span>For Review/Approval</span>
                    </h1>
                    <h1 v-else-if="$page.props.auth.user.usr_level == 2 && stat_stage === 3"
                        class="chart-title text-right px-3 py-3.5 text-sm md:text-base font-semibold">
                        <span>For Revision</span>
                    </h1>
                    <button v-else-if="$page.props.auth.user.usr_level == 2 && stat_stage === 2" type="button"
                        class="mx-2 btn-submit square-md shadow-lg" @click="updateRecord('5')">
                        <span>Submit</span>
                    </button>
                    <h1 v-else-if="$page.props.auth.user.usr_level == 2 && stat_stage > 3"
                        class="chart-title text-right px-3 py-3.5 text-sm md:text-base font-semibold">
                        <span>Submitted</span>
                    </h1>

                    <!-- Notification dropdown positioning remains the same, which is generally fine -->
                    <div v-if="isDropDown && stat_stage > 0"
                        class="absolute right-0 top-full mt-2 bg-white text-gray-800 rounded-lg p-3 shadow-lg z-10 notif-drp-dwn"
                        style="width: 300px;">
                        <div class="overflow-auto max-h-64 pr-2">
                            <h2 class="border-b border-gray-400 text-[#0C6787] font-extrabold pb-1 mb-2">Notifications
                            </h2>
                            <ul class="flex flex-col gap-2 text-sm">
                                <li v-for="notif in notifications" :key="notif.id"
                                    class="block px-2 py-2 text-gray-700 border-b border-gray-300" role="menuitem">
                                    <font-awesome-icon icon="fa-circle-user" />
                                    <span class="text-black font-bold text-base">{{ ' ' + admin }}</span> <br>
                                    <span :title="isShowMore(notif.sts_remarks)" :style="getStyle(notif.sts_remarks)"
                                        class="pl-5 inline-block max-w-full break-words" @click="expand">
                                        {{ ellipse(notif.sts_remarks) }}
                                    </span><br>
                                    <font-awesome-icon icon="fa-calendar-days" />
                                    <span class="text-blue-500">{{ ' ' + notif.formatted_date }}</span><br>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CHANGE: Responsive grid for the four main stat cards. 
                 - 1 column on small screens (default)
                 - 2 columns on medium screens (md:)
                 - 4 columns on extra-large screens (xl:)
            -->
            <div class="mx-4 lg:mx-10 mt-2 grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-4 gap-6">
                <!-- Budget Card -->
                <div class="my-4 rounded-2xl shadow-lg bg-gradient-chart">
                    <div class="rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center p-5 md:p-7">Budget</h1>
                        <Highchart ref="highchartsRef1" :chartData="totalBudgetChartData"
                            @point-click="fetchDrilldownDataBudget"></Highchart>
                    </div>
                </div>
                <!-- Human Resources Card -->
                <div class="my-4 rounded-2xl shadow-lg bg-gradient-chart2">
                    <div class="rounded-2xl pb-3 overflow-hidden relative">
                        <h1 class="chart-title text-center text-white p-5 md:p-7 !text-white">Human Resources</h1>
                        <Highchart ref="highchartsRef2" :chartData="totalHumanResourcesChartData"
                            @point-click="fetchDrilldownData"></Highchart>
                    </div>
                </div>
                <!-- Information Systems Card -->
                <div class="my-4 rounded-2xl shadow-lg bg-gradient-chart">
                    <div class="rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center p-5 md:p-7">Information Systems</h1>
                        <Highchart ref="highchartsRef3" :chartData="totalInformationSystemsChartData"></Highchart>
                    </div>
                </div>
                <!-- ICT Projects Card -->
                <div class="my-4 rounded-2xl shadow-lg bg-gradient-chart2">
                    <div class="rounded-2xl pb-3 overflow-hidden">
                        <h1 class="chart-title text-center text-white p-5 md:p-7 !text-white">ICT Projects</h1>
                        <Highchart ref="highchartsRef4" :chartData="totalICTProjectsChartData"></Highchart>
                    </div>
                </div>
            </div>

            <!-- Submission Status Section -->
            <div class="mx-4 md:mx-5"
                v-if="$page.props.auth.user.usr_level === 0 || $page.props.auth.user.usr_level == 1">
                <div class="my-2 mx-auto max-w-full rounded-2xl shadow-lg bg-sidebar overflow-hidden">
                    <div class="p-5 md:p-7">
                        <!-- CHANGE: Header inside the status section now stacks on mobile and is side-by-side on larger screens -->
                        <div class="flex flex-col md:flex-row justify-between items-center mb-4">
                            <h1 class="font-bold text-xl md:text-2xl text-white text-center md:text-left">
                                <span
                                    v-if="$page.props.auth.user.usr_level === 0 || $page.props.auth.user.usr_level == 1">ISSP
                                    Submission Status</span>
                                <span v-if="$page.props.auth.user.usr_level != 1">Resource Requirements Submission
                                    Status</span>
                            </h1>
                            <button
                                class="min-w-[90px] sel-rmrk mt-4 md:mt-0 flex items-center justify-center transition-all rounded-lg p-2 md:py-2 md:px-3"
                                @click="notifyAll">
                                <!-- Icon is always visible -->
                                <font-awesome-icon icon="fa-solid fa-bell" />

                                <!-- 
        The text "Notification" is now in a span with more specific responsive classes.
        - hidden: Hidden by default (mobile view).
        - md:inline: Becomes visible on medium screens and up.
        - md:ml-2: Gets a margin from the icon only when visible.
        - md:text-xs lg:text-sm: This is the key change.
            - `md:text-xs`: On medium screens, the font size is extra-small.
            - `lg:text-sm`: On large screens, it increases to the "small" size.
    -->
                                <b class="inline text-xs font-semibold whitespace-nowrap">
                                    Notification
                                </b>
                            </button>
                        </div>

                        <!-- CHANGE: The div wrapping the table now enables horizontal scrolling on small viewports. -->
                        <div v-infinite-scroll="loadMore" infinite-scroll-disabled="loading" class="overflow-x-auto">
                            <!-- A min-width on the table prevents content from squishing before scrolling begins. -->
                            <table class="w-full border-0 border-collapse" style="min-width: 800px;">
                                <thead class="border-0 text-white bg-sidebar">
                                    <tr class="border-0">
                                        <!-- CHANGE: Added whitespace-nowrap to prevent header text from wrapping awkwardly -->
                                        <td rowspan="2" scope="col" class="pl-5 py-3 text-white whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex flex-col gap-0 mr-1 cursor-pointer"
                                                    @click="sortColumn('agn_name')">
                                                    <span style="margin-bottom: -4.9px;"
                                                        class="hover:text-gray-400 text-xs">▲</span>
                                                    <span class="hover:text-gray-400 text-xs">▼</span>
                                                </div>
                                                <div class="text-left"><b>Organizational Unit</b></div>
                                            </div>
                                        </td>
                                        <td rowspan="2" scope="col" class="pl-5 py-3 text-white whitespace-nowrap">
                                            <b>Focal Person</b>
                                        </td>
                                        <td rowspan="2" scope="col" class="pl-5 py-3 text-white whitespace-nowrap">
                                            <b>Contact Details</b>
                                        </td>
                                        <td rowspan="2" scope="col" class="pl-5 py-3 text-white whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex flex-col gap-0 mr-1 cursor-pointer"
                                                    @click="sortColumn('sts_stage')">
                                                    <span style="margin-bottom: -4.9px;"
                                                        class="hover:text-gray-400 text-xs">▲</span>
                                                    <span class="hover:text-gray-400 text-xs">▼</span>
                                                </div>
                                                <div class="text-left"><b>Submission Status</b></div>
                                            </div>
                                        </td>
                                        <td rowspan="2" scope="col" class="pl-5 py-3 text-white whitespace-nowrap">
                                            <b>Last Update</b>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-300 bg-sidebar">
                                    <template v-if="displayedAgencies.length > 0">
                                        <tr v-for="agency in displayedAgencies" :key="agency.agn_id"
                                            class="hover:bg-gray-300/10"
                                            @click="chooseAgency(agency.agn_id, agency.agn_name, agency.sts_ssp_id)">
                                            <!-- CHANGE: whitespace-nowrap keeps content on one line for better horizontal scrolling. -->
                                            <td class="pt-2 px-5 text-left align-middle whitespace-nowrap">{{
                                                agency.agn_name }}</td>
                                            <td class="pt-2 px-5 text-left align-middle whitespace-nowrap">{{
                                                agency.agn_cntct_fname }} {{ agency.agn_cntct_mi }} {{
                                                    agency.agn_cntct_lname }} {{ agency.agn_cntct_sfx }}</td>
                                            <td class="pt-2 px-5 text-left align-middle text-sm whitespace-nowrap">{{
                                                agency.agn_cntct_email }}<br>{{ agency.agn_cntct_num }}</td>
                                            <td class="pt-2 px-5 text-left align-middle whitespace-nowrap" @click.stop>
                                                <span class="inline-block">
                                                    {{ agency.sts_stage_desc }}
                                                    <span v-if="agency.sts_stage == 5">{{
                                                        getRevision(agency.ssp_revision) }}</span>
                                                </span>
                                                <label v-if="agency.sts_stage === '5'" class="inline-block ml-2 btm-5">
                                                    <input class="input" type="checkbox" :checked="isChecked"
                                                        :value="[agency.agn_id, agency.sts_ssp_id]"
                                                        v-model="checked[agency.agn_id]"
                                                        @change="toggleSwitch(agency.sts_agn_id, agency.sts_ssp_id)" />
                                                    <span class="switch-admin" data-tooltip="For Revision"
                                                        title="For revision"></span>
                                                </label>
                                            </td>
                                            <td v-if="agency.sts_stage > '3'"
                                                class="pt-2 px-5 text-left align-middle whitespace-nowrap">{{
                                                    agency.formatted_date }}</td>
                                            <td v-else class="pt-2 px-5 text-left align-middle">-</td>
                                        </tr>
                                    </template>
                                    <template v-else-if="!checker">
                                        <tr>
                                            <td colspan="5" class="py-3 px-5 text-center">Loading data...</td>
                                        </tr>
                                    </template>
                                    <template v-else-if="checker && displayedAgencies.length == 0">
                                        <tr>
                                            <td colspan="5" class="py-3 px-5 text-center">No data to display.</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <RemarksModal :show="isRemarks" @close="closeModal" @confirm="submitRemarks">
                            <template #title>Remarks</template>
                        </RemarksModal>
                        <RemarksModal :show="isNotify" @close="closeModalNotify" @confirm="submitNotif">
                            <template #title>Remarks</template>
                        </RemarksModal>
                    </div>
                </div>
            </div>

            <!-- Loading Spinner - No changes needed -->
            <div v-if="isLoading || !checker" class="loading-screen">
                <div class="loadingio-spinner-ellipsis-2by998twmg8">
                    <div class="ldio-yzaezf3dcmj">
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revision History Modal - Minor responsive tweaks -->
        <Modal :show="isOpen_Revision">
            <div class="rounded-pnl sm:max-w-4xl w-full"> <!-- Ensure modal is not overly wide on small screens -->
                <div>
                    <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between items-center">
                        Revision History
                        <button @click="closeRevModal()" class="never-disable">
                            <font-awesome-icon icon="fa-solid fa-xmark" class="text-xl rounded-full text-black" />
                        </button>
                    </p>
                </div>

                <div class="m-3 text-gray-700">
                    <div class="border-b border-gray-400"></div>
                    <p class="note-lbl mt-3">The revision history is listed as individual items, starting with the most
                        recent.
                    </p>

                    <div v-for="(dateGroups, revNo) in isspRevisions" :key="revNo" class="mb-6">
                        <div class="mb-2">
                            <div @click="toggleCollapse(revNo)"
                                class="flex items-center cursor-pointer p-3 bg-blue-600 text-white rounded-lg">
                                <h4 class="font-semibold text-base"><font-awesome-icon
                                        icon="fa-solid fa-clock-rotate-left" color="white" /> Revision {{ revNo }}.0
                                </h4>
                                <svg v-if="isCollapsed(revNo)" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor"
                                    class="w-5 h-5 ml-auto transition-transform">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7">
                                    </path>
                                </svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" class="w-5 h-5 ml-auto transition-transform">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 15l7-7 7 7">
                                    </path>
                                </svg>
                            </div>

                            <div v-show="!collapsed[revNo]" class="bg-gray-100 p-2 md:p-4 rounded-b-lg">
                                <div v-for="(logModules, date) in dateGroups" :key="date" class="mb-4">
                                    <div class="flex items-center justify-center my-2">
                                        <div class="flex-grow border-t border-gray-300"></div>
                                        <h5 class="font-semibold text-sm mx-4">{{ formatDate(date) }}</h5>
                                        <div class="flex-grow border-t border-gray-300"></div>
                                    </div>
                                    <div v-for="(dateGroup, logModule) in logModules" :key="logModule"
                                        class="mb-2 mt-1 mx-0 md:mx-4 overflow-auto scrlbr-size rounded-lg">
                                        <h3 class="revision-lbl text-md mt-2">{{ logModule }}</h3>
                                        <!-- CHANGE: Stacks user info and log table on mobile for better readability -->
                                        <div v-for="(userGroup, userId) in dateGroup" :key="userId"
                                            class="flex flex-col sm:flex-row ml-2 mb-2 mt-2 gap-4">
                                            <div
                                                class="flex items-center sm:flex-col sm:items-center space-x-4 sm:space-x-0">
                                                <div class="flex-shrink-0 flex flex-col items-center text-center">
                                                    <img :src="showImage(userGroup.usr_photo)" alt="User"
                                                        class="w-10 h-10 rounded-full" />
                                                    <span class="text-xs font-semibold mt-1">{{ userGroup.usr_fname
                                                        }}</span>
                                                </div>
                                            </div>
                                            <div class="w-full">
                                                <ul class="list-disc pl-4 ml-2">
                                                    <li class="text-sm">Added/Updated details on the following data as
                                                        shown
                                                        below:</li>
                                                </ul>
                                                <!-- CHANGE: Made inner table scrollable too -->
                                                <div class="overflow-x-auto">
                                                    <table class="w-full mt-2" style="min-width: 450px;">
                                                        <thead class="bg-gray-200 text-sm">
                                                            <tr>
                                                                <th class="border px-2 py-2 whitespace-nowrap">Time</th>
                                                                <th class="border px-2 py-2 whitespace-nowrap">Activity
                                                                </th>
                                                                <th class="border px-2 py-2 whitespace-nowrap">New Value
                                                                </th>
                                                                <th class="border px-2 py-2 whitespace-nowrap">Old Value
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(log, index) in userGroup.logs" :key="index"
                                                                class="text-sm">
                                                                <td class="text-xs border px-2 py-2 whitespace-nowrap">
                                                                    {{
                                                                        formatTime(log.log_date) }}</td>
                                                                <template v-if="log.log_action == 'Update'">
                                                                    <td class="border px-2 py-2">Updated: {{
                                                                        log.log_mod_field }}</td>
                                                                    <td class="border px-2 py-2"><img
                                                                            v-if="isSpecialModule(log.log_module)"
                                                                            :src="showUploadedImage(log.log_new_value)"
                                                                            alt="New"
                                                                            class="w-20 h-16 rounded-md" /><span v-else
                                                                            v-html="log.log_new_value"></span></td>
                                                                    <td class="border px-2 py-2"><img
                                                                            v-if="isSpecialModule(log.log_module)"
                                                                            :src="showUploadedImage(log.log_old_value)"
                                                                            alt="Old"
                                                                            class="w-20 h-16 rounded-md" /><span v-else
                                                                            v-html="log.log_old_value"></span></td>
                                                                </template>
                                                                <template v-else>
                                                                    <td class="border px-2 py-2" colspan="3"
                                                                        v-html="log.log_action"></td>
                                                                </template>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-4" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </Modal>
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
import Modal from "../Components/Modal.vue";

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
        Highchart,
        Modal
    },
    props: ["data", "errors"],
    data() {
        return {
            totalBudgetChartData: {
                prefix: '₱',
                numColor: '#003548',
                legendColor: '#003446',
                title: 'Budget',
                useSmartDecimals: true,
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
            start: '',
            end: '',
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
            isOpen_Revision: false,
            isspRevisions: [],
            collapsed: {}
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
    mounted() {
        this.getSelAgency();
        this.getSelCY();
        this.loadValues();
        document.body.style.overflowY = 'hidden';
        // console.log(this.displayedAgencies);
    },
    // created: function () {},
    methods: {
        ...mapActions('agency', ['updateAgency']),
        loadValues() {
            try {
                if (this.startYear > 0 && this.endYear > 0) { //dynamic year value
                    this.start = this.startYear;
                    this.end = this.endYear;
                } else if (this.startCY > 0 && this.endCY > 0) { // initial year value if any
                    this.start = this.startCY;
                    this.end = this.endCY;
                } else {
                    this.start = new Date().getFullYear();
                    this.end = new Date().getFullYear();
                }
                //check if initial or dynamic agency id variables has value
                if (this.$page.props.auth.user.usr_level !== 1) {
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
                // console.log(this.agencies);
            } catch (error) {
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
                    const total = totalBudgetData.totalAmount;

                    let coPercent = total > 0 ? (Number(totalBudgetData.co) / total) * 100 : 0;
                    let mooePercent = total > 0 ? (Number(totalBudgetData.mooe) / total) * 100 : 0;

                    let finalCoPercent, finalMooePercent;

                    // --- The Smart Rounding Logic ---
                    if (coPercent > mooePercent) {
                        // If CO is bigger, round it down and give the remainder to MOOE
                        finalCoPercent = Math.floor(coPercent);
                        finalMooePercent = Math.ceil(mooePercent);
                    } else {
                        // If MOOE is bigger, round it down and give the remainder to CO
                        finalMooePercent = Math.floor(mooePercent);
                        finalCoPercent = Math.ceil(coPercent);
                    }
                    // This ensures a value like 0.497 becomes 1, and 99.5 becomes 99.
                    // --- End of Logic ---

                    this.totalBudgetChartData.mainData = [
                        {
                            name: 'CO',
                            y: finalCoPercent, // Use the new, robust percentage
                            value: '₱' + Number(totalBudgetData.co).toLocaleString(),
                            drilldown: 'CO',
                            subtotal: Number(totalBudgetData.co)
                        },
                        {
                            name: 'MOOE',
                            y: finalMooePercent, // Use the new, robust percentage
                            value: '₱' + Number(totalBudgetData.mooe).toLocaleString(),
                            drilldown: 'MOOE',
                            subtotal: Number(totalBudgetData.mooe)
                        }
                    ];
                    this.totalBudgetChartData.total = total;
                    this.budgetTotal = total;
                })
                .catch(error => {
                    console.error('Error fetching total budget data:', error);
                });
        },
        fetchHRChartData(start, end, agency) {
            axios.get("/api/hr-data/" + start + "/" + end + "/" + agency)
                .then(response => {
                    const hrData = response.data;
                    const total = hrData.totalHR;

                    // This calculates the three percentages
                    let plantillaPercent = total > 0 ? (Number(hrData.plantilla) / total) * 100 : 0;
                    let cosPercent = total > 0 ? (Number(hrData.contractOfService) / total) * 100 : 0;
                    let nonPermPercent = total > 0 ? (Number(hrData.nonPermanent) / total) * 100 : 0;

                    this.totalHumanResourcesChartData.mainData = [
                        {
                            name: 'Plantilla',
                            y: Math.round(plantillaPercent),
                            value: hrData.plantilla.toLocaleString(),
                            drilldown: 'Plantilla',
                            subtotal: Number(hrData.plantilla)
                        },
                        {
                            name: 'COS',
                            y: Math.round(cosPercent),
                            value: hrData.contractOfService.toLocaleString(),
                            drilldown: 'COS',
                            subtotal: Number(hrData.contractOfService)
                        },
                        {
                            name: 'Non-Permanent',
                            y: Math.round(nonPermPercent),
                            value: hrData.nonPermanent.toLocaleString(),
                            drilldown: 'Non-Permanent',
                            subtotal: Number(hrData.nonPermanent)
                        }
                    ];
                    this.totalHumanResourcesChartData.total = total;
                    this.totalHR = total;
                })
                .catch(error => {
                    console.error('Error fetching HR chart data:', error);
                });
        },
        fetchDrilldownData(category) {
            if (this.isClick) return;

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
            if (this.isClick) return;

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
                            y: infoSystemsData.totalIS > 0 ? Math.round((Number(infoSystemsData.forDevelopment) / infoSystemsData.totalIS) * 100) : 0,
                            value: infoSystemsData.forDevelopment,
                        },
                        {
                            name: 'For Enhancement',
                            y: infoSystemsData.totalIS > 0 ? Math.round((Number(infoSystemsData.forEnhancement) / infoSystemsData.totalIS) * 100) : 0,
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
                            y: ICTProjectsData.totalICTProjects > 0 ? Math.round((Number(ICTProjectsData.gaa) / ICTProjectsData.totalICTProjects) * 100) : 0,
                            value: ICTProjectsData.gaa,
                        },
                        {
                            name: 'GIA',
                            y: ICTProjectsData.totalICTProjects > 0 ? Math.round((Number(ICTProjectsData.gia) / ICTProjectsData.totalICTProjects) * 100) : 0,
                            value: ICTProjectsData.gia,
                        },
                        {
                            name: 'CA',
                            y: ICTProjectsData.totalICTProjects > 0 ? Math.round((Number(ICTProjectsData.ca) / ICTProjectsData.totalICTProjects) * 100) : 0,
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
                    // let data =  response.data
                    // console.log(data);
                    // if(data.result.length > 0){
                    //get issp status details
                    this.stat_remarks = response.data.get_status.sts_remarks ? response.data.get_status.sts_remarks : null;
                    this.stat_stage = response.data.get_status.sts_stage > 0 ? response.data.get_status.sts_stage : 0;
                    //get notifications
                    this.notifications = response.data.result;
                    // }
                })
                .catch(error => {
                    console.error('Error fetching agency profiles:', error);
                });
        },
        async updateRecord(status) {
            this.isLoading = true;
            try {
                const response = await axios.post('/update-status/' + status + "/" + this.start + "/" + this.end,
                    // {}, // Empty object if no body payload is needed
                    {
                        headers: {
                            "X-CSRF-TOKEN": this.getCSRFToken(),
                        }
                    }
                );

                if (response.data.status === 'error') {
                    // Update errors object with validation errors
                    Swal.fire({
                        icon: 'warning',
                        title: 'Report is incomplete.',
                        html: 'Please review the form/s and ensure that all required fields are provided before submitting.'
                        //html: 'Please review the form and ensure that all required fields are provided before submitting.<br><hr><br>The following fields are required: ' + response.data.errors.map(error => `<div class="mb-1">${error}</div>`).join(''), // Format errors with line breaks
                    });
                } else {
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
                console.error('Error Message:', error.message);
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
        async loadData() {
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
                if (agn.sts_stage < 9 && agn.sts_stage > 0) {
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
        checkSts() {
            let submitted = false;
            this.agencies.forEach(agency => {
                if (agency.sts_stage === '5') {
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
        async chooseAgency(agncyId, agnName, sspID) {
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
                this.fetchRevisions(agncyId, sspID);
                // Handle success
            } catch (error) {
                console.error('There was a problem with the fetch operation:', error);
            } finally {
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
        expand() {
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
        },
        closeRevModal() {
            this.isOpen_Revision = false;
        },
        showImage(image) {
            return image ? '/storage/user_photos/' + image : '/storage/user_photos/default-avatar.png';
        },
        // Function to toggle the collapse state of a revision number
        toggleCollapse(revNo) {
            // Directly modify the collapsed state using Vue's reactivity system
            this.collapsed[revNo] = !this.collapsed[revNo];
        },
        // Function to check if a revision number is collapsed
        isCollapsed(revNo) {
            return this.collapsed[revNo] || false;  // Default to false if not defined
        },
        showUploadedImage(image) {
            return image ? '/storage/file_uploads/' + image : 'https://www.flaticon.com/free-icons/image-comics';
        },
        isSpecialModule(logModule) {
            const specialModules = [
                'IS Interface',
                'Network Layout',
                'ICT Organizational Structure',
                'Proposed ICT Org. Structure',
                'Replacement ICT Org. Structure'
            ];
            return specialModules.includes(logModule);
        },
        getRevision(revision) {
            if (revision) {
                return "(Revision " + revision.split("-")[0] + ")";// Splits at "-" and takes the first part
            } else {
                return "(Revision 1)";// Splits at "-" and takes the first part
            }
        },
        async fetchRevisions(agencyID, sspID) {
            this.isOpen_Revision = true;
            this.isLoading = true;
            this.isspRevisions = [];
            try {
                const startYear = 0;
                const endYear = 0;
                const selectedTab = 'all';
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-revisions/' + agencyID + '/' + startYear + '/' + endYear + '/' + selectedTab + '/' + sspID);
                console.log("🚀 ~ fetchRevisions ~ response:", response)

                //check array result
                if (response.data && typeof response.data === 'object' && Object.keys(response.data).length > 0) {
                    this.isspRevisions = response.data;
                } else {
                    this.isspRevisions = [];
                    console.log('Unexpected response format', response.data);
                }
                //console.log(this.isspRevisions);
                //this.hasRevision = this.isspRevisions.length > 0 ? true : false;
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                // Ensure the loading indicator is hidden after the minimum display time
                await new Promise(resolve => setTimeout(resolve, 1000));
                this.isLoading = false;
            }
        },
        formatDate(date) {
            const optionsDate = { year: 'numeric', month: 'short', day: 'numeric' };

            const formattedDate = new Date(date).toLocaleDateString('en-US', optionsDate);

            return `${formattedDate}`;
        },
        formatTime(date) {
            const optionsTime = { hour: 'numeric', minute: 'numeric', hour12: true };

            const formattedTime = new Date(date).toLocaleTimeString('en-US', optionsTime);

            return `${formattedTime}`;
        },
    },

    watch: {
        startYear: 'checkYears',
        endYear: 'checkYears',
        agencyID: 'checkAgency',
    },
};
</script>
