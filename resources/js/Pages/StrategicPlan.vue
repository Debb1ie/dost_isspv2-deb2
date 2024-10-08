<template>
    <SystemLayout title="Strategic Plan" label="Strategic Plan">
        <div class="pb-10 bg-container border-container h-tab">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5 page-title">Strategic Plan</p></b>
                <!-- <SystemBreadCrumbs :navitem="navList" /> -->
            </div>
            <div class="mx-10 mt-3">
                <div class="text-sm font-medium text-center text-black-500 flex justify-between">
                    <ul class="flex flex-wrap -mb-px">
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(0)" @click="setPageOnClick(0)">
                                <font-awesome-icon icon="fa-solid fa-users-viewfinder" class="text-m mr-1" />
                                Organizational Structure
                            </p>
                        </li>
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(1)" @click="setPageOnClick(1)">
                                <font-awesome-icon icon="fa-solid fa-laptop" class="text-m mr-1" />
                                IS Strategy
                            </p>
                        </li>
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(2)" @click="setPageOnClick(2)">
                                <font-awesome-icon icon="fa-solid fa-layer-group" class="text-m mr-1" />
                                ICT Projects
                            </p>
                        </li>
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(3)" @click="setPageOnClick(3)">
                                <font-awesome-icon icon="fa-solid fa-code-branch" class="text-m mr-1" />
                                Resource Requirements
                            </p>
                        </li>
                        <!-- <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(4)" @click="setPageOnClick(4)">
                                <font-awesome-icon icon="fa-solid fa-cart-flatbed" class="text-m mr-1"/>
                                Infrastructure Inventory
                            </p>
                        </li> -->
                    </ul>
                    <!-- <Versioning /> -->
                    <div class="relative inline-block text-left">
                        <button
                            @click="toggleDropdown"
                            class="inline-flex justify-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-100 focus:ring-indigo-500"
                        >
                            Actions
                            <svg class="-mr-1 ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06 0L10 10.64l3.71-3.43a.75.75 0 111.04 1.08l-4.25 3.88a.75.75 0 01-1.04 0l-4.25-3.88a.75.75 0 010-1.08z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div v-if="isDropdownOpen" class="absolute right-0 z-10 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical">
                            <div class="py-1" role="none">
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" @click.prevent="optionSelected('Option 1')">Option 1</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" @click.prevent="optionSelected('Option 2')">Option 2</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" @click.prevent="optionSelected('Option 3')">Option 3</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- loading screen -->
            <div v-if="isLoading == true" class = "loading-screen">
                <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
                    <div></div><div></div><div></div><div></div><div></div>
                </div></div>
            </div>
            
            <div v-if="!isLoading && tabPage === 0" class="ml-5 mr-2">
                <OrganizationalStructureForm />
            </div>
            <div v-if="!isLoading && tabPage === 1" class="ml-5 mr-2">
                <ISStrategyForm />
            </div>
            <div v-if="!isLoading && tabPage === 2" class="ml-5 mr-2">
                <ICTProjectsForm />
            </div>
            <div v-if="!isLoading && tabPage === 3" class="ml-5 mr-2">
                <ResourceRequirementsForm />
            </div>
            <!-- <div v-if="!isLoading && tabPage === 4" class="ml-5 mr-2">
                <InfrastructureInventoryForm />
            </div> -->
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
import InfrastructureInventoryForm from "../Components/forms/SP-InfrastructureInventory.vue";
import Versioning from "../Components/Versioning.vue";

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
        StepperOutside,
        OrganizationalStructureForm,
        ISStrategyForm,
        ICTProjectsForm,
        ResourceRequirementsForm,
        InfrastructureInventoryForm,
        Versioning
    },
    props: ["data", "errors"],
    data() {
        return {
            isDropdownOpen: false,
            navList: [
                {
                    
                },
                {
                    
                },
            ],
            tabPage: 0,
            showStepper: false,
            isLoading: false
        };
    },
    methods: {
        toggleDropdown() {
            this.isDropdownOpen = !this.isDropdownOpen;
        },
        optionSelected(option) {
            // Handle the selected option
            console.log('Selected:', option);
            this.isDropdownOpen = false; // Close the dropdown after selection
        },
        activeClassTab(page) {
            if (page === this.tabPage) {
                return "inline-block py-5 px-6 bg-sidebar rounded-t-lg text-white active cursor-pointer border-t border-transparent  shadow-inner"; 
            }
            return "inline-block py-5 px-6 rounded-t-lg hover:text-blue-800 hover:border-gray-500 cursor-pointer border-t border-x border-gray-400  shadow-inner";
        },
        async setPageOnClick(page = 0) {
            this.tabPage = page;
            this.isLoading = true;
            await this.fetchTabData();
            
            this.isLoading = false;
            if (page === 1 || page === 2 || page === 3) {
                this.showStepper = true;
            } else {
                this.showStepper = false;
            }
        },
        async fetchTabData() {
            return new Promise(resolve => {
                setTimeout(() => {
                    resolve();
                }, 500);
            });
        }
    },
};
</script>
