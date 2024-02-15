<template>
    <div class="">
        <Head :title="title" />
        <div class="w-full flex flex-row h-screen">
            <SystemSideBar :isHidden="isHiddenSidebar" :label="label" />

            <div class="w-full overflow-y-scroll h-full">
                <SystemNavBar :hide-sidebar="hideSidebar" />
                <div class="">
                    <main>
                        <slot />
                    </main>
                </div>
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
