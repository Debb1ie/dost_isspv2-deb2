/**
* System Name: ISSP Integrated System
* Module Name: System Side Bar
*
* Purpose of this file:
* This component renders the main navigation sidebar for the application. It includes the logo,
* system name, year and agency filter components, navigation links, and help/FAQ links.
* It is designed to be responsive, with a compact view for narrower widths.
*/
<template>
    <div
        v-if="blnIsHidden === false"
        class="hidden md:block bg-sidebar sb transition-none duration-300 ease-in-out border-sidebar relative"
    >
        <a href="/dashboard">
            <div class="mx-6 mt-10 w-70 text-center">
                <img src="/storage/assets/dost_logo.png" class="sidebar_logo" alt="Logo">
            </div>
            <div v-if="blnIsCompact === false" class="text-white text-sm my-4 text-center">
                <div class="lbl_sidebar">D O S T</div>
                <br>
                <div class="lbl_sidebar_mini">ISSP Integrated System</div>
            </div>
        </a>
        <div class="mt-8 flex flex-col">
            <div v-if="this.$page.props.auth.user.usr_level != 1" class="text-center text-white lbl_sidebar-agency mt-2">{{ strAgencyCode }}</div>
            
            <YearRange></YearRange>

            <div v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1">
                <Agency></Agency>
            </div>

            <ul class="text-sm text-white flex flex-col mx-8 gap-2 mt-6 cursor-pointer">
                <template v-for="(objItem, intIndex) in arrSidebarLinks" :key="intIndex">
                    <li
                        :class="
                            objItem.hasOwnProperty('more') ? 'flex flex-col' : ''
                        "
                        v-if="objItem.hasOwnProperty('more') === false"
                    >
                        <a
                            :href="objItem.link"
                            :class="[activeLink(objItem.label, label), blnIsCompact ? 'justify-center' : '']"
                            :title="blnIsCompact ? objItem.label : null"
                        >
                            <font-awesome-icon
                                :icon="objItem.icon"
                                color="#1FF3E2"
                                class="text-xl"
                            />
                            <p v-if="blnIsCompact === false" :class="{ 'sidebar-font': true }">{{ objItem.label }}</p>
                        </a>
                    </li>
                    <li
                        v-if="objItem.hasOwnProperty('more') === true"
                        class="flex flex-col"
                    >
                        <div class="flex flex-col">
                            <div :class="dropdownClassHover()">
                                <div class="flex flex-row gap-2">
                                    <font-awesome-icon
                                        icon="fa-solid fa-book"
                                        class="text-xl"
                                    />
                                    <span v-if="blnIsCompact === false">{{ objItem.label }}</span>
                                </div>
                                <font-awesome-icon
                                    icon="fa-solid fa-caret-down"
                                />
                            </div>
                            <div v-if="blnIsDropdown === true">
                                <ul
                                    class="w-full flex px-3 py-2 flex-col bg-gray-200 text-black rounded-b-lg"
                                >
                                    <li class="p-1">test</li>
                                    <li class="p-1">test2</li>
                                    <li class="p-1">test2</li>
                                </ul>
                            </div>
                        </div>
                    </li>
                </template>
            </ul>

            <div class="absolute bottom-14 flex justify-center ml-6 m4-6 items-center">
                <div :class="['flex items-center', blnIsCompact ? 'flex-col gap-2' : 'flex-row']">
                    <a href="/" class="flex items-center gap-1 hover:bg-gradient-menu hover:rounded-2xl hover:text-beige hover:p-3" :title="blnIsCompact ? 'Online Help' : null">
                        <font-awesome-icon icon="fa-solid fa-circle-question" color="#1FF3E2" class="text-xl"></font-awesome-icon>
                        <p v-if="blnIsCompact === false" class="text-white text-xs">Online Help</p>
                    </a>
                    <p v-if="blnIsCompact === false" class="text-white text-xl ml-4 mr-4">|</p> 
                    <a href="/" class="flex items-center gap-1 hover:bg-gradient-menu hover:rounded-2xl hover:text-beige hover:p-3" :title="blnIsCompact ? 'FAQs' : null">
                        <font-awesome-icon icon="fa-solid fa-book-bookmark" color="#1FF3E2" class="text-xl"></font-awesome-icon>
                        <p v-if="blnIsCompact === false" class="text-white text-xs">FAQs</p>
                    </a>
                </div>
            </div>
        </div>

        <div v-if="blnIsLoading === true" class = "loading-screen">
            <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
                <div></div><div></div><div></div><div></div><div></div>
            </div></div>
        </div>
    </div>
</template>

<script>
import YearRange from "../YearRange.vue";
import Agency from "../Agency.vue";

// Constants defined as per standards to avoid "magic numbers".
const USER_LEVEL_AGENCY       = 0;
const USER_LEVEL_ADMIN        = 1;
const USER_LEVEL_SUPER_ADMIN  = 3; // Assumed level from logic
const COMPACT_WIDTH_THRESHOLD = 200;
const LOADING_SCREEN_DELAY_MS = 2000;
const API_URL_GET_AGENCIES    = "/get-agencies";
const API_URL_GET_AGN_CODE    = "/get-agn-code/";

export default {
    components: {
        YearRange,
        Agency,
    },


    props: ["data", "errors", "title", "label", "isHidden", "width"],
    

    data()
    {
        return {
            blnIsDropdown   : false,
            blnIsLoading    : false,
            strAgencyCode   : '',
            strFilterAgency : 'all',
            arrAgencyList   : [],
            arrSidebarLinks : [
                {
                    label: "Dashboard",
                    icon: "fa-solid fa-chart-line",
                    link: "/dashboard",
                },
                {
                    label: "Agency Profile",
                    icon: "fa-solid fa-user-group",
                    link: "/agency-profile",
                },
                {
                    label: "Strategic Plan",
                    icon: "fa-solid fa-bullseye",
                    link: "/strategic-plan",
                },
                {
                    label: "Report",
                    icon: "fa-solid fa-file-lines",
                    link: "/report",
                },
            ],
        };
    }, // end of data


    computed: {
        /**
        * Determines if the sidebar should be in a compact state based on its width.
        * This uses a temporary boolean variable for clarity.
        * @returns {boolean} - TRUE if the sidebar width is below the threshold, otherwise FALSE.
        */
        blnIsCompact()
        {
            const blnIsBelowThreshold = (this.width < COMPACT_WIDTH_THRESHOLD);
            return blnIsBelowThreshold;
        } // end of isCompact
    }, // end of computed


    created()
    {
        // Add "Library" link for users with appropriate access levels.
        const intUserLevel = this.$page.props.auth.user.usr_level;
        const blnIsAgencyUser = (intUserLevel === USER_LEVEL_AGENCY);
        const blnIsAdminUser = (intUserLevel === USER_LEVEL_ADMIN);
        const blnIsSuperAdminUser = (intUserLevel === USER_LEVEL_SUPER_ADMIN);

        if (blnIsAgencyUser || blnIsAdminUser || blnIsSuperAdminUser)
        {
            this.arrSidebarLinks.push({
                label: "Library",
                icon: "fa-solid fa-book",
                link: "/library",
            });
        }
    }, // end of created


    mounted()
    {
        setTimeout(() => {
            this.blnIsLoading = false;
        }, LOADING_SCREEN_DELAY_MS);
        this.getAgencyCode();
        this.loadAgencies();
    }, // end of mounted


    methods: {
        /**
        * Dynamically returns CSS classes for a dropdown item based on its hover state.
        * @returns {string} - The string of CSS classes.
        */
        dropdownClassHover()
        {
            if (this.blnIsDropdown === true)
            {
                return "text-white w-full px-3 py-4 flex flex-row gap-2 justify-between bg-gradient-menu rounded-lg";
            }
            return "hover:bg-white hover:rounded-lg hover:text-white w-full px-4 py-4 flex flex-row gap-2 justify-between ";
        }, // end of dropdownClassHover


        /**
        * Returns CSS classes to highlight the currently active navigation link.
        * @param {string} strLabel - The label of the link being rendered.
        * @param {string} strActiveLabel - The label of the currently active page.
        * @returns {string} - The string of CSS classes.
        */
        activeLink(strLabel, strActiveLabel)
        {
            const blnIsActive = (strLabel === strActiveLabel);
            
            if (blnIsActive === false)
            {
                return "hover:bg-gradient-menu hover:rounded-2xl hover:text-white w-full flex justify-start items-center px-4 py-4 flex-row gap-2";
            }

            return "bg-gradient-menu rounded-2xl text-beige w-full flex justify-start items-center px-4 py-4 flex-row gap-2";
        }, // end of activeLink


        /**
        * Sets the state of the dropdown menu.
        * @param {boolean} blnValue - The new state for the dropdown (true for open, false for closed).
        */
        setDropdown(blnValue = false)
        {
            this.blnIsDropdown = blnValue;
        }, // end of setDropdown

        
        /**
        * Handles the emitted year range data from the child component.
        * @param {object} objYearRange - The selected year range object.
        */
        handleCycleYear(objYearRange)
        {
            console.log('Selected Year Range:', objYearRange);
        }, // end of handleCycleYear

        
        /**
        * Asynchronously fetches the list of agencies from the server.
        * This uses a try-catch block for robust error handling.
        */
        async loadAgencies()
        {
            try 
            {
                const objResponse = await fetch(API_URL_GET_AGENCIES);
                const arrAgnList = await objResponse.json();
                this.arrAgencyList = arrAgnList.map(objItem => ({
                    agn_id: objItem.agn_id,
                    agn_name: objItem.agn_name
                }));
            }
            catch (objError)
            {
                console.error("Failed to load agencies:", objError);
            }
        }, // end of loadAgencies

        
        /**
        * Asynchronously fetches the agency code for the currently logged-in user.
        * This uses a try-catch block for robust error handling.
        */
        async getAgencyCode()
        {
            try
            {
                const strUrl = API_URL_GET_AGN_CODE + this.$page.props.auth.user.usr_agn_id;
                const objResponse = await axios.get(strUrl);
                this.strAgencyCode = objResponse.data.agn_code;
            }
            catch (objError)
            {
                console.error("Failed to get agency code:", objError);
            }
        } // end of getAgencyCode
    }, // end of methods
};
</script>