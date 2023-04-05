<template>
    <div>
        <Head :title="title" />
        <div class="w-full flex flex-row h-screen">
            <SystemSideBar />
            <div class="w-full overflow-y-scroll h-full">
                <SystemNavBar :user="user" />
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
    props: ["data", "errors", "title", "user"],
    // data() {
    //     return {};
    // },
    // created: function () {
    //     console.log(this.user);
    // },
    methods: {
        logout: () => {
            router.post(route("logout"));
        },
    },
};
</script>
