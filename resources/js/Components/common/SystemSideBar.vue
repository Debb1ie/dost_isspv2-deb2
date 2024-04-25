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
        <div class="">
            <select for="cy" name="cy" id="cy"
                class="border-gray-300 block shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] sel-cy">
                <option value="" selected>Select CY</option>
            </select>
        </div>
        <!-- <hr class="h-0.5 bg-white sm:m-1" /> -->
        <!-- <div class="text-white text-sm my-4 text-center">
             Thursday 04 April 2023 | 01:57:00 PM 
            {{ timestamp }}
        </div> -->
        <!-- <hr class="h-px bg-white w-90 mx-4" /> -->
        <div class="mt-12">
            <ul
                class="text-sm text-white flex flex-col mx-8 gap-2 cursor-pointer"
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
        </div>
    </div>
</template>

<script>
export default {
    // components: {},
    props: ["data", "errors", "title", "label", "isHidden"],
    data() {
        return {
            isdropdown: false,
            sidebarLinks: [
                {
                    label: "Dashboard",
                    icon: "fa-solid fa-chart-line",
                    link: "/dashboard",
                    style: {
                        fontFamily: "Rubik, sans-serif" 
                    }
                },
                {
                    label: "Agency Profile",
                    icon: "fa-solid fa-user-group",
                    link: "/agency-profile",
                },
                {
                    label: "Strategic Plan",
                    icon: "fa-solid fa-bullseye",
                    link: "/part-two",
                },
                // {
                //     label: "ICT Projects",
                //     icon: "fa-solid fa-file-lines",
                //     link: "/part-three",
                // },
                // {
                //     label: "Resource Requirements",
                //     icon: "fa-solid fa-file-lines",
                //     link: "/part-four",
                // },
                // {
                //     label: "Investments",
                //     icon: "fa-solid fa-file-lines",
                //     link: "#",
                // },
                {
                    label: "Report",
                    icon: "fa-solid fa-file-lines",
                    link: "/report",
                    
                },
                {
                    label: "Library",
                    icon: "fa-solid fa-book",
                    link: "/library",
                    
                },
            ],
        };
    },
    created: function () {
        //
    },
    methods: {
        // Tailwind class logics
        dropdownClassHover() {
            if (this.isdropdown === true) {
                return "text-white w-full px-3 py-4 flex flex-row gap-2 justify-between bg-gradient-menu rounded-t";
            }
            return "hover:bg-white hover:rounded hover:text-white w-full px-3 py-4 flex flex-row gap-2 justify-between ";
        },
        activeLink(label, activeLabel) {
            if (label !== activeLabel)
                return "hover:bg-gradient-menu hover:rounded hover:text-white w-full flex justify-start items-center px-3 py-3 flex-row gap-2";

            return "bg-gradient-menu rounded text-beige w-full flex justify-start items-center px-3 py-3 flex-row gap-2";
        },
        // Events
        setdropdown: function (value = false) {
            this.isdropdown = value;
        },
    },
};
</script>
