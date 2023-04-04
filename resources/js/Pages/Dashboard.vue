<template>
    <SystemLayout title="Dashboard">
        <div class="mx-5">
            <system-bread-crumbs :navitem="navList" />
        </div>

        <!-- <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <Welcome />
                </div>
            </div>
        </div> -->
    </SystemLayout>
</template>

<script>
import SystemLayout from "../Layouts/SystemLayout.vue";
import SystemBreadCrumbs from "../Components/common/SystemBreadCrumbs.vue";
export default {
    components: {
        SystemLayout,
        SystemBreadCrumbs,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            navList: [
                {
                    label: "Home",
                    link: "/dashboard",
                },
                {
                    label: "Part 1",
                    link: "|",
                },
            ],
        };
    },
    methods: {},
};
</script>
