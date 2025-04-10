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
                    <RevisionModal :section="currentSection"></RevisionModal>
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
import RevisionModal from "../Components/RevisionModal.vue";

import { mapGetters, mapState, mapActions } from "vuex";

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
        RevisionModal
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
            isLoading: false,
            currentSection: 'Strategic Plan'
        };
    },
    created(){
        localStorage.setItem("versionNo", 'Organizational Structure');
    },
    methods: {
        ...mapActions("revision_data", ["setDefaultRevisionData"]),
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
            if(this.tabPage == 0){
                localStorage.setItem("versionNo", 'Organizational Structure');
            }else if(this.tabPage == 1){
                localStorage.setItem("versionNo", 'IS Strategy');
            }else if(this.tabPage == 2){
                localStorage.setItem("versionNo", 'ICT Projects');
            }else{
                localStorage.setItem("versionNo", 'Resource Requirements');
            }

            
            this.setDefaultRevisionData(true);
            setTimeout(() => {
                this.setDefaultRevisionData(false);
            }, 500);
 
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
