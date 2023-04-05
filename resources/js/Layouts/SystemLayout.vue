<template>
    <div>
        <Head :title="title" />
        <div class="w-full flex flex-row h-screen">
            <SystemSideBar title="SideBar"> </SystemSideBar>
            <div class="w-full overflow-y-scroll h-full">
                <SystemNavBar title="NavBar"> </SystemNavBar>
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
    props: ["data", "errors", "title"],
    // data() {
    //     return {};
    // },
    methods: {
        logout: () => {
            router.post(route("logout"));
        },
    },
};
</script>
