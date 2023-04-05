<template>
    <SystemLayout title="Dashboard" :user="user">
        <div class="mx-5">
            <SystemBreadCrumbs :navitem="navList" />
        </div>
        <div class="mx-5 mt-3">
            <div
                class="text-sm font-medium text-center text-gray-500 border-b border-gray-200"
            >
                <ul class="flex flex-wrap -mb-px">
                    <li class="mr-2">
                        <p
                            :class="activeClassTab(0)"
                            @click="setPageOnClick(0)"
                        >
                            Vision/Mission Statement
                        </p>
                    </li>
                    <li class="mr-2">
                        <a
                            :class="activeClassTab(1)"
                            @click="setPageOnClick(1)"
                        >
                            Agency Profile
                        </a>
                    </li>
                    <li class="mr-2">
                        <a
                            :class="activeClassTab(2)"
                            @click="setPageOnClick(2)"
                        >
                            Agency Environment
                        </a>
                    </li>
                    <li class="mr-2">
                        <a
                            :class="activeClassTab(3)"
                            @click="setPageOnClick(3)"
                        >
                            Present ICT Situation
                        </a>
                    </li>
                    <li class="mr-2">
                        <a
                            :class="activeClassTab(4)"
                            @click="setPageOnClick(4)"
                        >
                            Strategic Concerns
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div v-if="tabPage === 0">
            <VisionMissionStatementForm />
        </div>
        <div v-if="tabPage === 1">
            <AgencyProfileForm />
        </div>

        <div v-if="tabPage === 4">
            <StrategicConcerns />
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
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
// import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import PrimaryButton from "../Components/PrimaryButton.vue";
import SecondaryButton from "../Components/SecondaryButton.vue";
import TextAreaInput from "../Components/TextAreaInput.vue";
import VisionMissionStatementForm from "../Components/forms/VisionMissionStatementForm.vue";
import AgencyProfileForm from "../Components/forms/AgencyProfileForm.vue";
import StrategicConcerns from "../Components/forms/StrategicConcerns.vue";
export default {
    components: {
        SystemLayout,
        SystemBreadCrumbs,
        InputError,
        InputLabel,
        TextInput,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        VisionMissionStatementForm,
        AgencyProfileForm,
        StrategicConcerns,
    },
    props: ["data", "errors", "user"],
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
            tabPage: 0, // 0 - Vision/Mission Statement / 1 - Agency Profile/ 2 - Agency Environment/ 3 - Present ICT Situation/ 4 - Strategic Concerns
        };
    },
    // created: function () {},
    methods: {
        activeClassTab(page) {
            if (page === this.tabPage) {
                return "inline-block p-4 text-blue-800 border-b-2 border-blue-800 rounded-t-lg active cursor-pointer";
            }
            return "inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 cursor-pointer";
        },
        setPageOnClick: function (page = 0) {
            this.tabPage = page;
        },
    },
};
</script>
