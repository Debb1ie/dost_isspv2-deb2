<template>
    <SystemLayout title="Library" label="Library">
        <div class="pb-10 bg-container border-container h-tab">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5 page-title">Library</p></b>
                <!-- <SystemBreadCrumbs :navitem="navList" /> -->
            </div>
            <div class="mx-10 mt-3">
                <div class="text-sm font-medium text-center text-black-500 flex justify-between">
                    <ul class="flex flex-wrap -mb-px">
                        <!-- Agency / Institution Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(0)" @click="setPageOnClick(0)" v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1">
                                <font-awesome-icon icon="fa-solid fa-building-columns" class="text-xl" />
                                Agency / Institution
                            </p>
                        </li>
                        <!-- Office Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border" v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 3">
                            <p :class="activeClassTab(1)" @click="setPageOnClick(1)">
                                <font-awesome-icon icon="fa-solid fa-briefcase" class="text-xl ml-6" />
                                <label class="mr-6">&nbsp;Office</label>
                            </p>
                        </li>
                        <!-- Funding Source Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border" v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1">
                            <p :class="activeClassTab(2)" @click="setPageOnClick(2)">
                                <font-awesome-icon icon="fa-solid fa-peso-sign" class="text-xl" />
                                Funding Source
                            </p>
                        </li>
                        <!-- ICT Categories Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border" v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1">
                            <p :class="activeClassTab(3)" @click="setPageOnClick(3)">
                                <font-awesome-icon icon="fa-solid fa-square-caret-down" class="text-xl" />
                               ICT Categories
                            </p>
                        </li>
                        <!-- ICT Items Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border" v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1">
                            <p :class="activeClassTab(4)" @click="setPageOnClick(4)">
                                <font-awesome-icon icon="fa-solid fa-tv" class="text-xl ml-4" />
                                <label class="mr-4">&nbsp;ICT Items</label>
                            </p>
                        </li>
                         <!-- IS Classification -->
                         <li class="mr-0.5 rounded-t-lg tab-border" v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1">
                            <p :class="activeClassTab(5)" @click="setPageOnClick(5)">
                                <font-awesome-icon icon="fa-solid fa-layer-group" class="text-xl" />
                                IS Classification
                            </p>
                        </li>
                        <!-- User Accounts Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border" v-if="this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1 || this.$page.props.auth.user.usr_level === 3">
                            <p :class="activeClassTab(6)" @click="setPageOnClick(6)">
                                <font-awesome-icon icon="fa-solid fa-user-gear" class="text-xl" />
                                User Accounts  
                            </p>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- loading screen -->
            <div v-if="isLoading == true" class = "loading-screen">
                <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
                    <div></div><div></div><div></div><div></div><div></div>
                </div></div>
            </div>

            <!-- Content for each tab -->
            <div v-if="!isLoading && tabPage === 0" class="ml-5 mr-2">
                <LibraryAgency />
            </div>
            <div v-if="!isLoading && tabPage === 1" class="ml-5 mr-2">
                <LibraryOffice />
            </div>
            <div v-if="!isLoading && tabPage === 2" class="ml-5 mr-2" >
                <LibraryFundingSource />
            </div>
            <div v-if="!isLoading && tabPage === 3" class="ml-5 mr-2" >
                <LibraryICTCategories />
            </div>
            <div v-if="!isLoading && tabPage === 4" class="ml-5 mr-2" >
                <LibraryICTItems />
            </div>
            <div v-if="!isLoading && tabPage === 5" class="ml-5 mr-2" >
                <LibraryISClassification />
            </div>
            <div v-if="!isLoading && tabPage === 6" class="ml-5 mr-2" >
                <LibraryUsers />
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
import LibraryOffice from "../Components/forms/LibraryOffice.vue";
import LibraryUsers from "../Components/forms/LibraryUsers.vue";
import LibraryICTCategories from "../Components/forms/LibraryICTCategories.vue";
import LibraryAgency from "../Components/forms/LibraryAgency.vue";
import LibraryICTItems from "../Components/forms/LibraryICTItems.vue";
import LibraryFundingSource from "../Components/forms/LibraryFundingSource.vue";
import LibraryISClassification from "../Components/forms/LibraryISClassification.vue";

export default {
    components: {
        InputError,
        InputLabel,
        TextInput,
        SystemLayout,
        SystemLayout,
        SystemBreadCrumbs,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        LibraryAgency,
        LibraryOffice,
        LibraryUsers,
        LibraryICTCategories,
        LibraryICTItems,
        LibraryFundingSource,
        LibraryISClassification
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
                    label: "Library",
                    link: "|",
                },
            ],
            tabPage: this.$page.props.auth.user.usr_level === 0 || this.$page.props.auth.user.usr_level === 1  ? 0 : 1, // 
            isLoading: false
        };
    },
    methods: {
        activeClassTab(page) {
            if (page === this.tabPage) {
                return "inline-block p-4 text-white bg-content rounded-t-lg active cursor-pointer";
            }
            return "inline-block p-4 border-transparent rounded-t-lg hover:text-blue-800 hover:border-gray-300 cursor-pointer";
        },
        async setPageOnClick(page = 0) {
            this.isLoading = true;
            this.tabPage = page;
            
            await this.fetchTabData();
            
            this.isLoading = false;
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
