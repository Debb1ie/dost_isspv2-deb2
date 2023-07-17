<template>
    <SystemLayout title="ICT Projects" label="ICT Projects">
        <div class="pb-10 bg-gray-100">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5">ICT Projects</p></b>
                <SystemBreadCrumbs :navitem="navList" />
            </div>
            <div class="mx-5 mt-3">
                <div
                    class="text-sm font-medium text-center text-black-500 flex justify-between"
                >
                    <ul class="flex flex-wrap -mb-px">
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <p
                                :class="activeClassTab(0)"
                                @click="setPageOnClick(0)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-file-lines"
                                    class="text-xl"
                                />
                                Internal ICT Projects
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
                                Cross-Agency ICT Projects
                            </a>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <a
                                :class="activeClassTab(2)"
                                @click="setPageOnClick(2)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-people-line"
                                    class="text-xl"
                                />
                                Performance Measurement Framework
                            </a>
                        </li>
                    </ul>
                    <div id="stepper-id" class="z-10">
                        <StepperOutside />
                    </div>
                </div>
            </div>

            <div class="" v-if="tabPage === 0">
                <ICTDeploymentForm />
            </div>
            <div v-if="tabPage === 1">
                <CrossICTProject />
            </div>
            <div v-if="tabPage === 2">
                <PmfForm />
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
import ICTDeploymentForm from "../Components/forms/ICTDeploymentForm.vue";
import CrossICTProject from "../Components/forms/CrossICTProject.vue";
import PmfForm from "../Components/forms/PmfForm.vue";
import ICTOrganizationalStructureForm from "../Components/forms/ICTOrganizationalStructureForm.vue";
import StepperOutside from "../Components/StepperOutside.vue";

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
        ICTDeploymentForm,
        CrossICTProject,
        ICTOrganizationalStructureForm,
        StepperOutside,
        PmfForm,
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
                    label: "ICT Projects",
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
