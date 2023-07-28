<template>
    <SystemLayout title="IS Strategy" label="IS Strategy">
        <div class="pb-10 bg-gray-100">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5">IS Strategy</p></b>
                <SystemBreadCrumbs :navitem="navList" />
            </div>
            <div class="mx-5 mt-3">
                <div
                    class="text-sm font-medium text-center text-black-500 flex justify-between"
                >
                    <ul class="flex">
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <p
                                :class="activeClassTab(0)"
                                @click="setPageOnClick(0)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-gears"
                                    class="text-xl"
                                />
                                Conceptual Framework
                            </p>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <a
                                :class="activeClassTab(1)"
                                @click="setPageOnClick(1)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-desktop"
                                    class="text-xl"
                                />
                                Detailed IS
                            </a>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <a
                                :class="activeClassTab(2)"
                                @click="setPageOnClick(2)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-database"
                                    class="text-xl"
                                />
                                Databases
                            </a>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <a
                                :class="activeClassTab(3)"
                                @click="setPageOnClick(3)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-folder-tree"
                                    class="text-xl"
                                />
                                Network Layout
                            </a>
                        </li>
                    </ul>
                    <div class="flex justify-between">
                        <div id="stepper-id" v-if="showStepper" class="z-10">
                            <StepperOutside />
                        </div>
                        <div class="px-2 mt-4">
                            <font-awesome-icon
                                icon="fa-solid fa-print"
                                class="text-2xl text-blue-900 cursor-pointer"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="tabPage === 0">
                <ConceptualFrameWorkForm />
            </div>
            <div v-if="tabPage === 1">
                <InformationSystemsForm />
            </div>
            <div v-if="tabPage === 2">
                <DatabaseRequiredForm />
            </div>
            <div v-if="tabPage === 3">
                <NetworkLayoutForm />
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
import ConceptualFrameWorkForm from "../Components/forms/ConceptualFrameWorkForm.vue";
import InformationSystemsForm from "../Components/forms/InformationSystemsForm.vue";
import DatabaseRequiredForm from "../Components/forms/DatabaseRequiredForm.vue";
import NetworkLayoutForm from "../Components/forms/NetworkLayoutForm.vue";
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
        ConceptualFrameWorkForm,
        InformationSystemsForm,
        DatabaseRequiredForm,
        NetworkLayoutForm,
        StepperOutside,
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
                    label: "IS Strategy",
                    link: "|",
                },
            ],
            tabPage: 0,
            showStepper: false,
        };
    },
    methods: {
        activeClassTab(page) {
            if (page === this.tabPage) {
                return "inline-block p-4 text-blue-800 bg-white rounded-t-lg active cursor-pointer";
            }
            return "inline-block p-4 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 cursor-pointer";
        },
        setPageOnClick: function (page = 0) {
            this.tabPage = page;
            if (page === 1 || page === 2 || page === 3) {
                this.showStepper = true;
            } else {
                this.showStepper = false;
            }
        },
    },
};
</script>
