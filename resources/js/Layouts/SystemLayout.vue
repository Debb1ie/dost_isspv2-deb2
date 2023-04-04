<template>
    <div>
        <Head :title="title" />
        <div class="w-full flex flex-row">
            <div class="w-96">Sidebar</div>
            <div class="w-full">
                <div class="">
                    Navbar
                    <div @click="logout">logout</div>
                </div>
                <div>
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
