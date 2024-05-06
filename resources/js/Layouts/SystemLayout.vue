<template>
    <div class="">
        <Head :title="title" />
        <div class="w-full flex flex-row h-screen bg-main">
            <SystemSideBar :isHidden="isHiddenSidebar" :label="label" />

            <div class="w-full h-full overflow-y-hidden flex flex-col">
                <SystemNavBar :hide-sidebar="hideSidebar" />
                <div class="scroll-adjust">
                    <main class="h-full">
                        <slot />
                    </main>
                </div>
            </div>
            <div class="absolute note-footer bottom-2 ml-10">
                <p class="text-white">Copyright 2024 DOST. All rights reserved.</p>
            </div>
        </div>
    </div>
</template>

<script>
import { Head, router } from "@inertiajs/vue3";
import SystemNavBar from "../Components/common/SystemNavBar.vue";
import SystemSideBar from "../Components/common/SystemSideBar.vue";

export default {
    components: {
        Head,
        SystemNavBar,
        SystemSideBar,
    },
    props: ["data", "errors", "title", "label"],
    data() {
        return {
            isHiddenSidebar: false,
        };
    },
    // created: function () {
    //     console.log(this.user);
    // },
    methods: {
        logout: () => {
            router.post(route("logout"));
        },
        hideSidebar: function () {
            this.isHiddenSidebar = !this.isHiddenSidebar;
        },
    },
};
</script>
