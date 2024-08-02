<template>
    <div
        v-if="!isHidden"
        class="hidden md:block w-3/10 bg-sidebar sb transition delay-300 duration-300 ease-in-out border-sidebar relative"
    >
        <a href="/dashboard">
            <div class="mx-6 mt-10 w-70 text-center">
                <img src="/storage/assets/dost_logo.png" class="sidebar_logo" alt="Logo">
            </div>
            <div class="text-white text-sm my-4 text-center">
                <label class="lbl_sidebar">D O S T</label>
                <br>
                <label class="lbl_sidebar_mini">ISSP Integrated System</label>
            </div>
        </a>
        <div class="mt-8 flex flex-col">
            <label v-if="this.$page.props.auth.user.usr_level != 1" class="text-center text-white lbl_sidebar-agency mt-2">{{ agn_code }}</label>
            <YearRange></YearRange>
            <!-- @input="handleCycleYear" -->
                <!-- <select for="cy" name="cy" id="cy"
                    class="border-gray-300 block shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] sel-cy mt-8">
                    <option class="strong" value="" selected>Select CY</option>
                </select> -->
            <div v-if="this.$page.props.auth.user.usr_level == 1">
                <Agency></Agency>
                <!-- <select for="agency" name="agency" id="agency" v-model="filterAgency"
                    class="mt-1 block w-full pl-3 pr-10 py-2 border-gray-300 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] sel-agn mt-3 strong">
                    <option value="all" selected>All Agencies</option>
                    <option v-for="agency in agencyList" :key="agency.agn_id" :value="agency.agn_id">{{ agency.agn_name }}</option>
                </select> -->
            </div>
            <ul
                class="text-sm text-white flex flex-col mx-8 gap-2 mt-6 cursor-pointer"
            >
                <template v-for="(item, index) in sidebarLinks" :key="index">
                    <li
                        :class="
                            item.hasOwnProperty('more') ? 'flex flex-col' : ''
                        "
                        v-if="item.hasOwnProperty('more') === false"
                    >
                        <a
                            :href="item.link"
                            :class="activeLink(item.label, label)"
                        >
                            <font-awesome-icon
                                :icon="item.icon"
                                color="#1FF3E2"
                                class="text-xl"
                            />
                            <p :class="{ 'sidebar-font': true }">{{ item.label }}</p>
                        </a>
                    </li>
                    <li
                        v-if="item.hasOwnProperty('more') === true"
                        class="flex flex-col"
                    >
                        <div class="flex flex-col">
                            <div :class="dropdownClassHover()">
                                <div class="flex flex-row gap-2">
                                    <font-awesome-icon
                                        icon="fa-solid fa-book"
                                        class="text-xl"
                                    />
                                    <span>{{ item.label }}</span>
                                </div>
                                <font-awesome-icon
                                    icon="fa-solid fa-caret-down"
                                />
                            </div>
                            <div v-if="isdropdown">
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
                <a href="/" class="flex items-center gap-1 hover:bg-gradient-menu hover:rounded-2xl hover:text-beige hover:p-3">
                    <font-awesome-icon icon="fa-solid fa-circle-question" color="#1FF3E2" class="text-xl"></font-awesome-icon>
                    <p class="text-white text-xs">Online Help</p>
                </a>
                <p class="text-white text-xl ml-4 mr-4">|</p> 
                <a href="/" class="flex items-center gap-1 hover:bg-gradient-menu hover:rounded-2xl hover:text-beige hover:p-3">
                    <font-awesome-icon icon="fa-solid fa-book-bookmark" color="#1FF3E2" class="text-xl"></font-awesome-icon>
                    <p class="text-white text-xs">FAQs</p>
                </a>
            </div>
        </div>
        <div v-if="isLoading == true" class = "loading-screen">
            <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
                <div></div><div></div><div></div><div></div><div></div>
            </div></div>
        </div>
        <div v-if="isLoading == true" class = "pls-wait">
            <h2>Pls wait...</h2>
        </div>
    </div>
</template>

<script>
import YearRange from "../YearRange.vue";
import Agency from "../Agency.vue";
export default {
    components: {
        YearRange,
        Agency
    },
    props: ["data", "errors", "title", "label", "isHidden"],
    data() {
        return {
            isdropdown: false,
            agn_code: '',
            sidebarLinks: [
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
            filterAgency: 'all',
            agencyList: [],
            isLoading: true
        };
    },
    created: function () {
        if (this.$page.props.auth.user.usr_level === 1 || this.$page.props.auth.user.usr_level === 3) {
            this.sidebarLinks.push({
                label: "Library",
                icon: "fa-solid fa-book",
                link: "/library",
            });
        }
    },
    methods: {
        // Tailwind class logics
        dropdownClassHover() {
            if (this.isdropdown === true) {
                return "text-white w-full px-3 py-4 flex flex-row gap-2 justify-between bg-gradient-menu rounded-lg";
            }
            return "hover:bg-white hover:rounded-lg hover:text-white w-full px-4 py-4 flex flex-row gap-2 justify-between ";
        },
        activeLink(label, activeLabel) {
            if (label !== activeLabel)
                return "hover:bg-gradient-menu hover:rounded-2xl hover:text-white w-full flex justify-start items-center px-4 py-4 flex-row gap-2";

            return "bg-gradient-menu rounded-2xl text-beige w-full flex justify-start items-center px-4 py-4 flex-row gap-2";
        },
        // Events
        setdropdown: function (value = false) {
            this.isdropdown = value;
        },

        handleCycleYear(yearRange) {
            console.log('Selected Year Range:', yearRange);
            // Handle the year range value as needed
        },

        //Load agency list
        async loadAgencies() {
            try {
                const response = await fetch("/get-agencies");
                const agnList = await response.json();
                // Map sysList to array of objects with label and value properties
                this.agencyList = agnList.map(item => ({
                    agn_id: item.agn_id,
                    agn_name: item.agn_name
                }));
            } catch (error) {
                console.error(error);
            }
        },
        async getAgencyCode(){
            const response = await axios.get('/get-agn-code/' + this.$page.props.auth.user.usr_agn_id);
            this.agn_code = response.data.agn_code;
        }
    },
    mounted(){
    setTimeout(() => {
        this.isLoading = false;
    }, 2000);
        this.getAgencyCode();
        this.loadAgencies();
    }
};
</script>
