<template>
    <SystemLayout title="IS Strategy" label="IS Strategy">
        <div class="pb-10 bg-container">
            <div class="mx-5 flex justify-between text-2xl">
                <b>
                    <p class="mt-5">Strategic Plan</p>
                </b>
            </div>
            <div class="mx-5 mt-3">
                <div class="text-m font-m text-center flex justify-between">
                    <ul class="flex">
                        <li class="rounded-t-lg bg-container">
                            <p :class="activeClassTab(0)" @click="setPageOnClick(0)" class="flex items-center">
                                <font-awesome-icon icon="fa-solid fa-users-viewfinder" class="text-m mr-1" />
                                Organizational Structure
                            </p>
                        </li>
                        <li class="rounded-t-lg bg-container ">
                            <a :class="activeClassTab(1)" @click="setPageOnClick(1)">
                                <div class=" bg-gradient-to-t from-gray-200 to-transparent rounded-t-lg"></div>
                                <font-awesome-icon icon="fa-solid fa-laptop" class="text-m mr-1" />
                                IS Strategy
                            </a>
                        </li>
                        <li class="rounded-t-lg bg-container border-">
                            <a :class="activeClassTab(2)" @click="setPageOnClick(2)">
                                <font-awesome-icon icon="fa-solid fa-layer-group" class="text-m mr-1" />
                                ICT Projects
                            </a>
                        </li>
                        <li class="rounded-t-lg bg-container">
                            <a :class="activeClassTab(3)" @click="setPageOnClick(3)">
                                <font-awesome-icon icon="fa-solid fa-square" class="text-m mr-1" />
                                Resource Requirements
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            
            <div v-if="tabPage === 0">
                <OrganizationalStructureForm />
            </div>
            <div v-if="tabPage === 1">
                <ISStrategyForm />
            </div>
            <div v-if="tabPage === 2">
                <ICTProjectsForm />
            </div>
            <div v-if="tabPage === 3">
                <ResourceRequirementsForm />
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
import StepperOutside from "../Components/StepperOutside.vue";

import OrganizationalStructureForm from "../Components/forms/SP-OrganizationalStructure.vue";
import ISStrategyForm from "../Components/forms/SP-ISStrategy.vue";
import ICTProjectsForm from "../Components/forms/SP-ICTProjects.vue";
import ResourceRequirementsForm from "../Components/forms/SP-ResourceRequirements.vue";

import ConceptualFrameWorkForm from "../Components/forms/ConceptualFrameWorkForm.vue";
import InformationSystemsForm from "../Components/forms/InformationSystemsForm.vue";
import DatabaseRequiredForm from "../Components/forms/DatabaseRequiredForm.vue";
import NetworkLayoutForm from "../Components/forms/NetworkLayoutForm.vue";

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
        OrganizationalStructureForm,
        ISStrategyForm,
        ICTProjectsForm,
        ResourceRequirementsForm,
    },
    props: ["data", "errors"],
    data() {
        return {
            navList: [
                {
                    
                },
                {
                    
                },
            ],
            tabPage: 0,
            showStepper: false,
        };
    },
    methods: {
        activeClassTab(page) {
            if (page === this.tabPage) {
                return "inline-block py-4 px-6 bg-sidebar rounded-t-lg text-white active cursor-pointer border-t border-transparent  shadow-inner"; 
            }
            return "inline-block py-4 px-6 rounded-t-lg hover:text-gray-600 hover:border-gray-500 cursor-pointer border-t border-x border-gray-400  shadow-inner";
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
