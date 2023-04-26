<template>
    <SystemLayout title="Part1" label="Part I">
        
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

        <div class="pb-10 bg-gray-100">

              
                <div class="mx-5">
                    <SystemBreadCrumbs :navitem="navList" />
                </div>
                <div class="mx-5 mt-3">
                    <div
                        class="text-sm font-medium text-center text-black-500"
                    >
                        <ul class="flex flex-wrap -mb-px">
                            <li class="mr-0.5 rounded-t-lg bg-gray-200">
                                <p
                                    :class="activeClassTab(0)"
                                    @click="setPageOnClick(0)"
                                >   <font-awesome-icon
                                                icon="fa-solid fa-circle-user"
                                                class="text-xl"
                                    />
                                    Profile
                                </p>
                            </li>
                            <li class="mr-0.5 rounded-t-lg bg-gray-200">
                                <a
                                    :class="activeClassTab(1)"
                                    @click="setPageOnClick(1)"
                                >
                                    <font-awesome-icon
                                                icon="fa-solid fa-people-line"
                                                class="text-xl"
                                    />
                                    Organizational Structure
                                </a>
                            </li>
                            <!-- <li class="mr-2">
                                <a
                                    :class="activeClassTab(2)"
                                    @click="setPageOnClick(2)"
                                >
                                    Agency Environment
                                </a>
                            </li> -->
                            <li class="mr-0.5 rounded-t-lg bg-gray-200">
                                <a
                                    :class="activeClassTab(3)"
                                    @click="setPageOnClick(3)"
                                >
                                    <font-awesome-icon icon="fa-solid fa-computer-mouse"
                                                       class="text-xl"
                                    />
                                    Present ICT Situation
                                </a>
                            </li>
                            <li class="mr-0.5 rounded-t-lg bg-gray-200">
                                <p
                                    :class="activeClassTab(4)"
                                    @click="setPageOnClick(4)"
                                >
                                    <font-awesome-icon
                                                icon="fa-solid fa-chart-line"
                                                class="text-xl"
                                    />
                                    Strategic Concerns
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
         

            <div class="" v-if="tabPage === 0">
                <VisionMissionStatementForm />
            </div>
            <div v-if="tabPage === 1">
                <AgencyProfileForm />
            </div>
            <div v-if="tabPage === 3">
                <PresentICTSituationForm />
            </div>
            <div v-if="tabPage === 4">
                <StrategicConcerns />
            </div>
            </div>
    </SystemLayout>
</template>

<script>
import SystemLayout from "../Layouts/SystemLayout.vue";
import SystemBreadCrumbs from "../Components/common/SystemBreadCrumbs.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import PrimaryButton from "../Components/PrimaryButton.vue";
import SecondaryButton from "../Components/SecondaryButton.vue";
import TextAreaInput from "../Components/TextAreaInput.vue";
import VisionMissionStatementForm from "../Components/forms/VisionMissionStatementForm.vue";
import AgencyProfileForm from "../Components/forms/AgencyProfileForm.vue";
import StrategicConcerns from "../Components/forms/StrategicConcerns.vue";
import PresentICTSituationForm from "../Components/forms/PresentICTSituationForm.vue";

export default {
    components: {
        SystemLayout,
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
        PresentICTSituationForm,
    },
    props: ["data", "errors"],
    data() {
        return {
            navList: [
                {
                    label: "Home",
                    link: "/dashboard",
                },
                {
                    label: "Organizational Profile",
                    link: "|",
                },
            ],
            tabPage: 0, // 0 - Vision/Mission Statement / 1 - Agency Profile/ 2 - Agency Environment/ 3 - Present ICT Situation/ 4 - Strategic Concerns
        };
    },
    // created: function () {
    //     console.log(this.user);
    // },
    methods: {
        activeClassTab(page) {
            if (page === this.tabPage) {
                return "inline-block p-4 text-blue-800 bg-white rounded-t-lg active cursor-pointer";
            }
            return "inline-block p-4 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 cursor-pointer";
        },
        setPageOnClick: function (page = 0) {
            this.tabPage = page;
        },
    },
};
</script>
