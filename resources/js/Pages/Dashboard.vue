<template>
    <SystemLayout title="Dashboard" label="Dashboard">
        <div class="pb-10 bg-container border-container h-tab">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5 page-title">Dashboard</p></b>
            </div>
            <div class="mx-5 mt-3">
                
            </div>
        </div>
    </SystemLayout>
</template>

<script>
import SystemLayout from "../Layouts/SystemLayout.vue";

export default {
    components: { SystemLayout },
    props: ["data", "errors"],
    data() {
        return {};
    },
    // created: function () {},
    methods: {},
};
</script>
