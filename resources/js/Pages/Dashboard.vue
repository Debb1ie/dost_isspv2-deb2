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
                    <!-- ISSP Submission of Agency Focal Person -->
                    <button v-if="this.$page.props.auth.user.usr_level == 3" type="button" class="mx-2 btn-submit square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="updateRecord('1')">
                        <span>Submit</span>
                    </button>
                    <!-- ISSP Review/Approval of ISP Planner -->
                    <button v-if="this.$page.props.auth.user.usr_level == 2" type="button" class="mx-2 btn-submit square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="updateRecord('3')">
                        <span>Approve</span>
                    </button>
                </div>
            </div>

            <div class="mx-10 mt-3 grid grid-cols-4 gap-5">
                <div class="mt-3">
                    <div
                        class="my-10 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-to-b from-container to-container">

                        <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                            <h1 class="font-bold text-2xl text-center px-7 py-7">Total Budget</h1>
                            <Chart :chartData="totalBudgetChartData">
                                <div>
                                    <p>&#8369 {{ budgetTotal }}</p>
                                </div>
                            </Chart>

                        </div>
                    </div>
                </div>
                <div class="mt-3 m-0">
                    <div class="my-10 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-sidebar">
                        <div class="mb-6 rounded-2xl pb-3 overflow-hidden">
                            <h1 class="font-bold text-2xl text-center text-white px-7 py-7">Human Resources</h1>
                            <Chart :chartData="totalHumanResourcesChartData">
                                <div>
                                    <p class="text-white text-center">{{ totalHR }}</p>
                                </div>
                            </Chart>
                        </div>
                    </div>
                </div>
                <div class="mt-3 m-0">
                    <div
                        class="my-10 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-gradient-to-b from-container to-container">
                        <div class="mb-6 rounded-2xl pb-3 overflow-hidden">

                            <h1 class="font-bold text-2xl text-center px-7 py-7">Information Systems</h1>
                            <Chart :chartData="totalInformationSystemsChartData">
                                <div>
                                    <p>{{ totalIS }}</p>
                                </div>
                            </Chart>
                        </div>
                    </div>
                </div>
                <div class="mt-3 m-0">
                    <div class="my-10 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-sidebar">
                        <div class="mb-6 rounded-2xl pb-3 overflow-hidden">

                            <h1 class="font-bold text-2xl text-center text-white px-7 py-7">ICT Projects</h1>
                            <Chart :chartData="totalICTProjectsChartData">'
                                <div>
                                    <p class="text-white text-center">{{ totalICTProjects }}</p>
                                </div>
                            </Chart>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mx-5 mt-3">
                <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-sidebar">
                    <div class="mb-6 rounded-2xl pb-3 overflow-hidden">

                        <h1 class="font-bold text-2xl text-white px-7 py-7">ISSP Submission Status</h1>

                        <!-- table -->
                        <table class="mx-5 w-full border-0 border-collapse">
                            <thead class="border-0 mx-5 text-white bg-sidebar">
                                <!-- columns (head) -->
                                <tr class="border-0 mx-5 p-3 text-white">
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <b>Organizational Unit </b>
                                    </td>
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <b>Contact Person </b>
                                    </td>
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <b>Contact Details </b>
                                    </td>
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <b>Submission Status </b>
                                    </td>
                                    <td rowspan="2" scope="col" class="mx-5 pl-5 text-white">
                                        <b>Last Update </b>
                                    </td>


                                </tr>
                            </thead>
                            <tbody class="text-white bg-sidebar">
                                <tr v-for="agency in agencies" :key="agency.agn_id">
                                    <td class="pt-2 px-5 text-left align-text-top">{{ agency.agn_name }}</td>
                                    <td class="pt-2 px-5 text-left align-text-top">
                                        {{ agency.agn_cntct_fname }} {{ agency.agn_cntct_mi }} {{ agency.agn_cntct_lname
                                        }}
                                    </td>
                                    <td class="pt-2 px-5 text-left align-text-top">{{ agency.agn_cntct_email }}</td>
                                    <td class="pt-2 px-5 text-left align-text-top">Progress</td>
                                    <td class="pt-2 px-5 text-left align-text-top">Date</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </SystemLayout>
</template>

<script>
import SystemLayout from "../Layouts/SystemLayout.vue";
import Chart from "../Components/Chart.vue";
import axios from 'axios';
import Swal from "sweetalert2";

export default {
    components: {
        SystemLayout,
        Chart,
        Swal
    },
    props: ["data", "errors"],
    data() {
        return {
            totalBudgetChartData: {
                //labels: ['CO', 'MOOE', 'PS'],
                labels: ['GIA', 'GAA'],
                datasets: [{
                    label: 'Total Budget',
                    data: [],
                    backgroundColor: [
                        'rgba(31,243,226,255)',
                        'rgba(154,232,250,255)',
                        //'rgba(169,248,163,255)'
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
                        'rgba(198,134,141,255)',
                        'rgba(56,129,123,255)',
                        'rgba(36,155,232,255)'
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
                        'rgba(154,232,250,255)',
                        'rgba(169,248,163,255)'
                    ],
                    hoverOffset: 4
                }]
            },
            totalICTProjectsChartData: {
                labels: ['IP', 'GIA', 'CA'],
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
        };
    },

    created() {
        this.fetchTotalBudgetData();
        this.fetchHRChartData();
        this.fetchInfoSystemsData();
        this.fetchICTProjectsData();
        this.fetchAgencyProfiles();
    },

    // created: function () {},
    methods: {
         getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        },
        fetchAgencyProfiles() {
            axios.get('/api/agency-profiles')
                .then(response => {
                    this.agencies = response.data;
                })
                .catch(error => {
                    console.error('Error fetching agency profiles:', error);
                });
        },
        fetchTotalBudgetData() {
            axios.get('/api/total-budget-data')
                .then(response => {
                    const totalBudgetData = response.data;
                    this.totalBudgetChartData.datasets[0].data = [
                        totalBudgetData.gia,
                        totalBudgetData.gaa
                    ];
                    this.budgetTotal = totalBudgetData.budgetTotal;
                })
                .catch(error => {
                    console.error('Error fetching total budget data:', error);
                });
        },
        fetchHRChartData() {
            axios.get('/api/hr-data')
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
        fetchInfoSystemsData() {
            axios.get('/api/info-systems-data')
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
        fetchICTProjectsData() {
            axios.get('/api/ict-projects-data')
                .then(response => {
                    const ICTProjectsData = response.data;
                    this.totalICTProjectsChartData.datasets[0].data = [
                        ICTProjectsData.ip,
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
        }

    },
};
</script>
