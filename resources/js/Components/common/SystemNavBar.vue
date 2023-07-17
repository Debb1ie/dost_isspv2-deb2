<template>
    <div
        class="w-full bg-blue-600 p-3 sticky top-0 flex flex-row justify-between items-center text-white z-20"
    >
        <!--<div @click="logout">Logout</div>-->
        <div
            class="flex flex-row justify-between items-center text-2xl p-2"
            @click="hiddenSidebar"
        >
            <font-awesome-icon icon="fa-solid fa-bars" />
        </div>
        <div class="relative">
            <div @click="setDropdown(!isOpen)" :class="dropdownClassHover()">
                <div class="flex flex-row gap-2">
                    <span v-bind="$page">{{ $page.props.auth.user.name }}</span>
                    <span>
                        <font-awesome-icon icon="fa-solid fa-caret-down" />
                    </span>
                </div>
            </div>
            <div
                v-if="isOpen"
                class="absolute bg-white text-gray-800 w-full mt-1 rounded p-3 shadow-lg"
            >
                <ul class="text-center flex flex-col gap-2">
                    <li class="cursor-pointer hover:text-blue-800">
                        Other Options
                    </li>
                    <li
                        @click="logout()"
                        class="cursor-pointer hover:text-blue-800"
                    >
                        Logout
                    </li>
                </ul>
            </div>
        </div>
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
    props: ["data", "errors", "title", "hideSidebar"],
    data() {
        return {
            isOpen: false,
        };
    },
    created: function () {
        // console.log($attrs.user);
    },
    methods: {
        // Tailwind class logic
        dropdownClassHover() {
            if (this.isOpen === true) {
                return "px-3 py-1 bg-blue-800 rounded cursor-pointer duration-200";
            }
            return "px-3 py-1 hover:bg-blue-800 rounded cursor-pointer duration-200";
        },
        // Events
        logout: () => {
            router.post(route("logout"));
        },
        setDropdown: function (value) {
            this.isOpen = value;
        },
        hiddenSidebar: function () {
            this.hideSidebar();
        },
    },
};
</script>
