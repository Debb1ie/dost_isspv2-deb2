<template>
    <div class="bg-container sys-navbar border-navbar z-50">
        <!--<div @click="logout">Logout</div>-->
        <div class="flex flex-row justify-between items-center text-white z-20">
            <div
                class="flex flex-row justify-between items-center text-2xl p-2"
                
            >
            <div @click="hiddenSidebar" v-if="!isHide">
                    <font-awesome-icon icon="fa-solid fa-bars" color="#003548" />&emsp;
            </div>
                <label class="date-time border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click.stop>{{ timestamp }}</label>
            </div>
            <div class="flex gap-2">
                <div class="flex items-center justify-center">
                    <button v-if="this.notifications.length > 0 && this.$page.props.auth.user.usr_level !== 1  && stat_stage == 3" 
                            @click="setDropdownNotification(!isDropDownNotification)"
                            class="p-2 rounded-lg hover:scale-105 relative">
                        
                            <font-awesome-icon class="w-6 h-6" icon="fa-solid fa-inbox" color="black" />

                            <span class="absolute top-0 right-0 inline-flex items-center justify-center w-5 h-5 text-xs font-semibold text-white bg-red-500 rounded-full -mt-1 -mr-1l">
                                <span class="text-xs" style="font-weight: bold;">{{ this.notifications.length }}</span>
                            </span>
                    </button>
                </div>
                <div v-if="isDropDownNotification && stat_stage == 3" class="absolute bg-white text-gray-800 rounded p-3 shadow-lg notif-drp-dwn" style="width: 300px; max-width: none; margin: auto;">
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
                <div class="relative">
                    <div @click="setDropdown(!isOpen)" :class="dropdownClassHover()">
                        <div class="flex flex-row gap-2">
                            <span style="color: black;" class="nb-usr-name mt-3 font-bold" v-bind="$page">Hello <span class="nb-usr-name">{{ $page.props.auth.user.usr_fname }}!</span>
                                <hr class="nb-hr" style="width:90%" /><hr class="nb-hr mt-2" style="width:60%" />
                            </span>
                            <img :src="image_user" alt="Profile Image" class="rounded-full" style="width:50px;height:51.19px" />
                            <span class="mt-3">
                                <font-awesome-icon icon="fa-solid fa-caret-down" color="black"/>
                            </span>
                        </div>
                    </div>
                    <div
                        v-if="isOpen"
                        class="absolute bg-white text-gray-800 w-full mt-1 rounded p-3 shadow-lg"
                    >
                        <ul class="text-center flex flex-col gap-2 text-sm">
                            <li class="cursor-pointer hover:bg-container hover:text-white">
                                <font-awesome-icon icon="fa-solid fa-circle-info" color="#1FF3E2" /> Profile
                            </li>
                            <hr>
                            <!-- <li class="cursor-pointer hover:bg-container hover:text-white">
                                <font-awesome-icon icon="fa-solid fa-calendar-days" /> Calendar
                            </li>
                            <li class="cursor-pointer hover:bg-container hover:text-white">
                                <font-awesome-icon icon="fa-solid fa-circle-question" /> FAQ
                            </li>
                            <li class="cursor-pointer hover:bg-container hover:text-white">
                                <font-awesome-icon icon="fa-solid fa-circle-info" /> Online Help
                            </li> -->
                            <li
                                @click="logout()"
                                class="cursor-pointer hover:bg-container hover:text-white"
                            >
                                <font-awesome-icon icon="fa-solid fa-right-from-bracket" color="#1FF3E2" /> Log Out
                            </li>
                        </ul>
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
        <div class="mt-2"></div>
        <hr class="nav-hr" />
    </div>
</template>
<script>
import { Head, router } from "@inertiajs/vue3";
import Dropdown from "../Dropdown.vue";
import { inject } from 'vue';
import { mapGetters, mapActions } from 'vuex';
import axios from 'axios';
export default {
    components: {
        Head,
        Dropdown,
    },
    props: ["data", "errors", "title", "hideSidebar", "usrPhoto", "isHide"],
    data() {
        return {
            isOpen: false,
            timestamp: "",
            isLoading: false,
            image_user: this.$page.props.auth.user.usr_photo !== null && this.$page.props.auth.user.usr_photo !== ''
                            ? '/storage/user_photos/' + this.$page.props.auth.user.usr_photo : '/storage/user_photos/default-avatar.png',
            agency: '',
            startCY: null,
            endCY: null,
            stat_stage: 0,
            stat_remarks: '',
            notifications: [],
            isDropDownNotification: false,
            admin: '',
        };
    },
    created: function () {
        setInterval(() => {
            this.getTimeNow();
        }, 1000);
    },
    computed: {
        ...mapGetters('year', ['startYear', 'endYear']),
    },
    mounted(){
        this.getSelCY();
        this.loadValues();
    },
    methods: {
        ...mapActions("revision_data", ["storeIsspStatus"]),
        getSelCY() {
            const globalState = inject('globalState');
            this.startCY = globalState.globalStartCY;
            this.endCY = globalState.globalEndCY;
        },
        loadValues(){
            if(this.$page.props.auth.user.usr_level !== 1) {
                    this.agency = this.$page.props.auth.user.usr_agn_id;
            }
            else {
                this.agency = '';
            }
            this.fetchStatus(this.startCY, this.endCY, this.agency);
            this.getAdminName(1);
            // console.log(this.agency, this.startCY, this.endCY);
        },
        setDropdown: function (value) {
            this.isDropDown = value;
        },
        setDropdownNotification: function (value) {
            this.isDropDownNotification = value;
        },
        // Tailwind class logic
        dropdownClassHover() {
            if (this.isOpen === true) {
                return "px-3 py-1 bg-white rounded text-white cursor-pointer duration-200";
            }
            return "px-3 py-1 hover:bg-white rounded text-white cursor-pointer duration-200";
        },
        // Events
        // logout() {
        //     router.post(route('logout'));
        //     //window.location.reload();
        // },
        logout() {
            this.isLoading = true;

            // A special condition is required for the Dashboard page.
            if (this.$page.component === 'Dashboard') {
                
                // The Dashboard's rapid API calls can invalidate the CSRF token
                // before logout is clicked. This two-step process ensures a valid token.

                // Force a session/token refresh by making a preliminary GET request.
                axios.get(route('dashboard'))
                    .then(response => {
                        // Now that the token is fresh, send the actual logout request.
                        return axios.post(route('logout'));
                    })
                    .then(() => {
                        // A hard redirect is needed to cleanly exit the SPA state.
                        window.location.href = '/';
                    })
                    .catch(error => {
                        // As a last resort, force a page refresh to clear the broken state.
                        console.error("Dashboard logout failed, forcing page reload:", error);
                        window.location.reload();
                    });

            } else {
                
                router.post(route('logout'), {}, {
                    onSuccess: () => {
                        // Set a delay before reloading the page
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000); // Adjust the delay (in milliseconds) as needed
                    },
                    onError: (error) => {
                        console.error('Logout failed:', error);
                        this.isLoading = false; // Hide loading screen if there's an error
                    },
                    onFinish: () => {
                        // Ensure loading screen is hidden only after logout completes
                        this.isLoading = false;
                    }
                });

            }
        },
        setDropdown: function (value) {
            this.isOpen = value;
        },
        hiddenSidebar: function () {
            this.hideSidebar();
        },
        getTimeNow: function () {
            const today =
                this.getDateLocale("weekday", "long") +
                " " +
                this.getDateLocale("day", "numeric") +
                " " +
                this.getDateLocale("month", "long") +
                " " +
                this.getDateLocale("year", "numeric") +
                " | " +
                this.getDateLocale(null, null, {
                    hour: "numeric",
                    minute: "numeric",
                    second: "numeric",
                    hour12: true,
                });

            // const dateTime = date + " " + time;
            this.timestamp = today;
        },
        // reusable function
        getDateLocale: function (type, valueType, setTypes) {
            if (setTypes) return new Date().toLocaleString("en-US", setTypes);
            return new Date().toLocaleDateString("en-US", {
                [type]: valueType,
            });
        },
        fetchStatus(start, end, agency) {
            axios.get("/get-status/" + start + "/" + end + "/" + agency)
                .then(response => {
                    // console.log("🚀 ~ fetchStatus ~ response:", response)
                    
                    if(response.data.get_status){
                        //get issp status details
                        this.stat_remarks = response.data.get_status.sts_remarks ? response.data.get_status.sts_remarks : null;
                        this.stat_stage = response.data.get_status.sts_stage > 0 ? response.data.get_status.sts_stage : 0;
                        //get notifications
                        this.notifications = response.data.result;
                        this.storeIsspStatus(this.stat_stage);
                    }
                })
                .catch(error => {
                    console.error('Error fetching agency profiles:', error);
                });
        },
        isShowMore(remarks) {
            return remarks.length > 126 ? 'Click to show more...' : ''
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
        getAdminName(usr_lvl = 1) {
            axios.get("/get-admin/" + usr_lvl)
                .then(response => {
                    this.admin = response.data[0].usr_fname + ' ' + response.data[0].usr_mname + ' ' + response.data[0].usr_lname;
                })
                .catch(error => {
                    console.error('Error fetching agency profiles:', error);
                });
        },
    },
};
</script>
