<template>
    <div class="w-3/12 bg-blue-900">
        <div class="w-full bg-blue-900 fixed"></div>
        <!--<div @click="logout">Logout</div>-->
    </div>
</template>
<script>
import { Head, router } from "@inertiajs/vue3";
export default {
    components: {
        Head,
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
