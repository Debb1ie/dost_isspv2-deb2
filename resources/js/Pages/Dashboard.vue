<template>
    <SystemLayout title="Dashboard" label="Dashboard">
        <div>
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <Welcome />
                </div>
            </div>
        </div>
    </SystemLayout>
</template>

<script>
import SystemLayout from "../Layouts/SystemLayout.vue";
import Welcome from "../Components/Welcome.vue";

export default {
    components: { SystemLayout, Welcome },
    props: ["data", "errors"],
    data() {
        return {};
    },
    // created: function () {},
    methods: {},
};
</script>
