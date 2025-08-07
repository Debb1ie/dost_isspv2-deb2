/**
* System Name: ISSP Integrated System
* Module Name: System Navigation Bar
*
* Purpose of this file:
* This Vue component serves as the main top navigation bar for the application.
* It displays the current date and time, user information, notifications for
* status updates, and provides a logout functionality. It also includes a
* button to toggle the visibility of the main sidebar.
*/
<template>
    <div class="bg-container sys-navbar border-navbar z-50">
        <div class="flex flex-row justify-between items-center text-white z-20">
            <div
                class="flex flex-row justify-between items-center text-2xl p-2"
            >
                <div @click="hiddenSidebar" v-if="blnIsHide === false">
                    <font-awesome-icon icon="fa-solid fa-bars" color="#003548" />&emsp;
                </div>
                <label class="date-time border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click.stop>{{ strTimestamp }}</label>
            </div>

            <div class="flex gap-2">
                <div class="flex items-center justify-center">
                    <button v-if="showNotificationBell === true" 
                            @click="setDropdownNotification(!blnIsDropDownNotification)"
                            class="p-2 rounded-lg hover:scale-105 relative">
                        
                            <font-awesome-icon class="w-6 h-6" icon="fa-solid fa-inbox" color="black" />

                            <span class="absolute top-0 right-0 inline-flex items-center justify-center w-5 h-5 text-xs font-semibold text-white bg-red-500 rounded-full -mt-1 -mr-1l">
                                <span class="text-xs" style="font-weight: bold;">{{ this.arrNotifications.length }}</span>
                            </span>
                    </button>
                </div>
                <div v-if="blnIsDropDownNotification === true && intStatusStage === 3" class="absolute bg-white text-gray-800 rounded p-3 shadow-lg notif-drp-dwn" style="width: 300px; max-width: none; margin: auto;">
                        <div class="overflow-auto max-h-64" style="max-height: 16rem; padding-right: 10px;">
                            <h2 class="border-b border-gray-400" style="color: #0C6787; font-weight: bolder;">Notifications</h2>
                            <ul v-for="objNotification in arrNotifications" class="text-left flex flex-col gap-2 text-sm" style="display: flex; flex-wrap:wrap">
                                <li class="block px-4 py-2 text-sm text-gray-700 border-b border-gray-300" role="menuitem">
                                    <font-awesome-icon icon="fa-circle-user"/>
                                    <span class="text-black" style="font-weight:bolder; font-size: 16px;">{{ ' ' + this.strAdminName }}</span> <br>
                                    <span :title="isShowMore(objNotification.sts_remarks)"
                                        :style="getStyle(objNotification.sts_remarks)" 
                                        style="padding-left: 20px; display: inline-block; max-width: 100%; word-break: break-word;"
                                        @click="expand"
                                    >{{ ellipse(objNotification.sts_remarks) }}</span><br>
                                    <font-awesome-icon icon="fa-calendar-days"/>
                                    <span class="text-blue-500">{{ ' ' + objNotification.formatted_date }}</span><br>
                                </li>
                            </ul>
                        </div>
                </div>
                <div class="relative">
                    <div @click="setDropdown(!blnIsOpen)" :class="dropdownClassHover()">
                        <div class="flex flex-row gap-2">
                            <span style="color: black;" class="nb-usr-name mt-3 font-bold" v-bind="$page">Hello <span class="nb-usr-name">{{ $page.props.auth.user.usr_fname }}!</span>
                                <hr class="nb-hr" style="width:90%" /><hr class="nb-hr mt-2" style="width:60%" />
                            </span>
                            <img :src="strImageUser" alt="Profile Image" class="rounded-full" style="width:50px;height:51.19px" />
                            <span class="mt-3">
                                <font-awesome-icon icon="fa-solid fa-caret-down" color="black"/>
                            </span>
                        </div>
                    </div>
                    <div
                        v-if="blnIsOpen === true"
                        class="absolute bg-white text-gray-800 w-full mt-1 rounded p-3 shadow-lg"
                    >
                        <ul class="text-center flex flex-col gap-2 text-sm">
                            <li class="cursor-pointer hover:bg-container hover:text-white">
                                <font-awesome-icon icon="fa-solid fa-circle-info" color="#1FF3E2" /> Profile
                            </li>
                            <hr>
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
            <div v-if="blnIsLoading === true" class = "loading-screen">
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

// Constants defined as per the standards to avoid "magic numbers".
const ADMIN_USER_LEVEL = 1;
const REQUIRED_STATUS_STAGE = 3;
const REMARKS_MAX_LENGTH = 126;
const LOGOUT_DELAY_MS = 1000;

export default {
    components: {
        Head,
        Dropdown,
    },


    props: ["data", "errors", "title", "hideSidebar", "usrPhoto", "isHide"],


    data()
    {
        return {
            blnIsOpen               : false,
            blnIsDropDownNotification: false,
            blnIsLoading            : false,
            blnIsExpand             : false,
            strTimestamp            : "",
            strAgency               : '',
            strStatusRemarks        : '',
            strAdminName            : '',
            intStartCY              : null,
            intEndCY                : null,
            intStatusStage          : 0,
            arrNotifications        : [],
            strImageUser            : ((this.$page.props.auth.user.usr_photo !== null) && (this.$page.props.auth.user.usr_photo !== ''))
                                        ? '/storage/user_photos/' + this.$page.props.auth.user.usr_photo 
                                        : '/storage/user_photos/default-avatar.png',
        };
    }, // end of data


    created: function ()
    {
        // This sets up an interval to update the displayed time every second.
        setInterval(() => {
            this.getTimeNow();
        }, 1000);
    }, // end of created


    computed: {
        ...mapGetters('year', ['startYear', 'endYear']),

        /**
        * Determines if the notification bell should be displayed based on multiple conditions.
        * This improves readability in the template by avoiding complex conditional expressions.
        * @returns {boolean} - TRUE if notifications should be shown, otherwise FALSE.
        */
        showNotificationBell()
        {
            const blnHasNotifications   = (this.arrNotifications.length > 0);
            const blnIsAdmin            = (this.$page.props.auth.user.usr_level === ADMIN_USER_LEVEL);
            const blnIsRequiredStage    = (this.intStatusStage === REQUIRED_STATUS_STAGE);

            return blnHasNotifications && !blnIsAdmin && blnIsRequiredStage;
        } // end of showNotificationBell
    }, // end of computed


    mounted()
    {
        this.getSelCY();
        this.loadValues();
    }, // end of mounted


    methods: {
        ...mapActions("revision_data", ["storeIsspStatus"]),

        /**
        * Injects and retrieves the globally selected Calendar Year from the application state.
        */
        getSelCY()
        {
            const globalState = inject('globalState');
            this.intStartCY = globalState.globalStartCY;
            this.intEndCY = globalState.globalEndCY;
        }, // end of getSelCY


        /**
        * Loads initial values required for the component, such as the user's agency,
        * status notifications, and the admin user's name.
        */
        loadValues()
        {
            if (this.$page.props.auth.user.usr_level !== ADMIN_USER_LEVEL)
            {
                this.strAgency = this.$page.props.auth.user.usr_agn_id;
            }
            else
            {
                this.strAgency = '';
            }

            this.fetchStatus(this.intStartCY, this.intEndCY, this.strAgency);
            this.getAdminName(ADMIN_USER_LEVEL);
        }, // end of loadValues


        /**
        * Sets the state for the user profile dropdown menu.
        * @param {boolean} blnValue - The new state for the dropdown (true for open, false for closed).
        */
        setDropdown(blnValue)
        {
            this.blnIsOpen = blnValue;
        }, // end of setDropdown


        /**
        * Sets the state for the notifications dropdown menu.
        * @param {boolean} blnValue - The new state for the dropdown (true for open, false for closed).
        */
        setDropdownNotification(blnValue)
        {
            this.blnIsDropDownNotification = blnValue;
        }, // end of setDropdownNotification


        /**
        * Returns the appropriate Tailwind CSS classes for the user profile dropdown trigger
        * based on whether it is currently open or closed.
        * @returns {string} - The CSS class string.
        */
        dropdownClassHover()
        {
            if (this.blnIsOpen === true)
            {
                return "px-3 py-1 bg-white rounded text-white cursor-pointer duration-200";
            }

            return "px-3 py-1 hover:bg-white rounded text-white cursor-pointer duration-200";
        }, // end of dropdownClassHover


        /**
        * Logs the user out of the system.
        * It shows a loading screen during the router POST request and reloads the page on success.
        */
        logout()
        {
            this.blnIsLoading = true; // Show loading screen
            
            router.post(route('logout'), {}, {
                onSuccess: () =>
                {
                    // A delay is added to ensure the session is fully processed on the server before reload.
                    setTimeout(() =>
                    {
                        window.location.reload();
                    }, LOGOUT_DELAY_MS);
                },
                onError: (objError) =>
                {
                    console.error('Logout failed:', objError);
                    this.blnIsLoading = false; // Hide loading screen on error
                },
                onFinish: () =>
                {
                    // Ensures the loading screen is hidden after the operation completes,
                    // aligning with the original code's behavior.
                    this.blnIsLoading = false;
                }
            });
        }, // end of logout


        /**
        * Emits an event to the parent component to hide the main sidebar.
        */
        hiddenSidebar()
        {
            this.hideSidebar();
        }, // end of hiddenSidebar


        /**
        * Updates the timestamp with the current formatted date and time.
        */
        getTimeNow()
        {
            const strWeekDay  = this.getDateLocale("weekday", "long");
            const strDay      = this.getDateLocale("day", "numeric");
            const strMonth    = this.getDateLocale("month", "long");
            const strYear     = this.getDateLocale("year", "numeric");
            const strTime     = this.getDateLocale(null, null, {
                                    hour: "numeric",
                                    minute: "numeric",
                                    second: "numeric",
                                    hour12: true,
                                });
            
            this.strTimestamp = strWeekDay + " " + strDay + " " + strMonth + " " + strYear + " | " + strTime;
        }, // end of getTimeNow


        /**
        * A reusable function to get parts of a localized date string.
        * @param {string|null} strType - The type of date part (e.g., "weekday", "month").
        * @param {string|null} strValueType - The format of the date part (e.g., "long", "numeric").
        * @param {object|null} objSetTypes - A full options object for `toLocaleString`.
        * @returns {string} - The formatted date/time string part.
        */
        getDateLocale(strType, strValueType, objSetTypes)
        {
            if (objSetTypes)
            {
                return new Date().toLocaleString("en-US", objSetTypes);
            }

            return new Date().toLocaleDateString("en-US", {
                [strType]: strValueType,
            });
        }, // end of getDateLocale


        /**
        * Fetches the ISSP status and notifications for the specified period and agency.
        * @param {number} intStart - The starting calendar year.
        * @param {number} intEnd - The ending calendar year.
        * @param {string} strAgency - The agency ID.
        */
        fetchStatus(intStart, intEnd, strAgency)
        {
            // The try-catch block for promises is handled by .then() and .catch().
            axios.get("/get-status/" + intStart + "/" + intEnd + "/" + strAgency)
                .then(objResponse => {
                    if (objResponse.data.get_status)
                    {
                        // Set the ISSP status details from the response.
                        this.strStatusRemarks = objResponse.data.get_status.sts_remarks ? objResponse.data.get_status.sts_remarks : null;
                        this.intStatusStage = objResponse.data.get_status.sts_stage > 0 ? objResponse.data.get_status.sts_stage : 0;
                        
                        // Set notifications and update the central store (Vuex).
                        this.arrNotifications = objResponse.data.result;
                        this.storeIsspStatus(this.intStatusStage);
                    }
                })
                .catch(objError => {
                    console.error('Error fetching status and notifications:', objError);
                });
        }, // end of fetchStatus


        /**
        * Returns a title hint if the remark text is long.
        * @param {string} strRemarks - The remark text.
        * @returns {string} - A "click to show" message or an empty string.
        */
        isShowMore(strRemarks)
        {
            return (strRemarks.length > REMARKS_MAX_LENGTH) ? 'Click to show more...' : '';
        }, // end of isShowMore


        /**
        * Gets the inline style for a remark, applying text-overflow if it is long and not expanded.
        * @param {string} strRemarks - The remark text.
        * @returns {string} - The CSS style string.
        */
        getStyle(strRemarks)
        {
            if (strRemarks.length > REMARKS_MAX_LENGTH)
            {
                return this.blnIsExpand
                    ? ''
                    : ' max-height: 100px; overflow: hidden; text-overflow: ellipsis;';
            }

            return 'display: inline-block; max-width: 150px;';
        }, // end of getStyle


        /**
        * Truncates long remark text if it is not expanded.
        * @param {string} strRemarks - The remark text.
        * @returns {string} - The original or truncated remark.
        */
        ellipse(strRemarks)
        {
            if ((strRemarks.length > REMARKS_MAX_LENGTH) && (this.blnIsExpand === false))
            {
                return strRemarks.substring(0, REMARKS_MAX_LENGTH) + '...';
            }

            return strRemarks;
        }, // end of ellipse


        /**
        * Toggles the expand state for long notification remarks.
        */
        expand()
        {
            this.blnIsExpand = !this.blnIsExpand;
        }, // end of expand


        /**
        * Fetches the full name of the administrator.
        * @param {number} intUserLevel - The user level for an admin (default is 1).
        */
        getAdminName(intUserLevel = ADMIN_USER_LEVEL)
        {
            axios.get("/get-admin/" + intUserLevel)
                .then(objResponse => {
                    this.strAdminName = objResponse.data[0].usr_fname + ' ' + objResponse.data[0].usr_mname + ' ' + objResponse.data[0].usr_lname;
                })
                .catch(objError => {
                    console.error('Error fetching admin name:', objError);
                });
        }, // end of getAdminName
    }, // end of methods
};
</script>