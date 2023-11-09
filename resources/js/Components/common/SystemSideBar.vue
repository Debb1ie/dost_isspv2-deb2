<template>
    <div
        v-if="!isHidden"
        class="hidden md:block w-3/12 bg-blue-900 transition delay-300 duration-300 ease-in-out"
    >
        <div class="mx-6 my-4 w-70">
            <img src="http://10.10.99.39:8082/ISSP_Banner.PNG" />
        </div>
        <hr class="h-0.5 bg-white sm:m-1" />
        <div class="text-white text-sm my-4 text-center">
            <!-- Thursday 04 April 2023 | 01:57:00 PM -->
            {{ timestamp }}
        </div>
        <hr class="h-px bg-white w-90 mx-4" />
        <div class="mt-4">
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
                                class="text-xl"
                            />
                            <p>{{ item.label }}</p>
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
            timestamp: "",
            sidebarLinks: [
                {
                    label: "Dashboard",
                    icon: "fa-solid fa-gauge-high",
                    link: "/dashboard",
                },
                {
                    label: "Organizational Profile",
                    icon: "fa-solid fa-file-lines",
                    link: "/part-one",
                },
                {
                    label: "IS Strategy",
                    icon: "fa-solid fa-file-lines",
                    link: "/part-two",
                },
                {
                    label: "ICT Projects",
                    icon: "fa-solid fa-file-lines",
                    link: "/part-three",
                },
                {
                    label: "Resource Requirements",
                    icon: "fa-solid fa-file-lines",
                    link: "/part-four",
                },
                {
                    label: "Investments",
                    icon: "fa-solid fa-file-lines",
                    link: "#",
                },
                {
                    label: "Library",
                    icon: "fa-solid fa-book",
                    link: "/part-six",
                    
                },
                {
                    label: "Reports",
                    icon: "fa-solid fa-file-lines",
                    link: "#",
                    
                },
            ],
        };
    },
    created: function () {
        setInterval(() => {
            this.getTimeNow();
        }, 1000);
    },
    methods: {
        // Tailwind class logics
        dropdownClassHover() {
            if (this.isdropdown === true) {
                return "text-black w-full px-3 py-2 flex flex-row gap-2 justify-between bg-white rounded-t";
            }
            return "hover:bg-white hover:rounded hover:text-black w-full px-3 py-2 flex flex-row gap-2 justify-between ";
        },
        activeLink(label, activeLabel) {
            if (label !== activeLabel)
                return "hover:bg-white hover:rounded hover:text-black w-full flex justify-start items-center px-3 py-2 flex-row gap-2";

            return "bg-white rounded text-black w-full flex justify-start items-center px-3 py-2 flex-row gap-2";
        },
        // Events
        setdropdown: function (value = false) {
            this.isdropdown = value;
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
    },
};
</script>
