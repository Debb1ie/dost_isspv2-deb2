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
        };
    },
    created: function () {
        setInterval(() => {
            this.getTimeNow();
        }, 1000);
    },
    methods: {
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
            this.isLoading = true; // Show loading screen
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
            }).finally(() => {
                // Ensure loading screen is hidden only after logout completes
                this.isLoading = false;
            });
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
    },
};
</script>
