<template>
    <SystemLayout title="Library" label="Library">
        <div class="pb-10 bg-container border-container h-tab">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5 page-title">Library</p></b>
                <!-- <SystemBreadCrumbs :navitem="navList" /> -->
            </div>
            <div class="mx-5 mt-3">
                <div class="text-sm font-medium text-center text-black-500 flex justify-between">
                    <ul class="flex flex-wrap -mb-px">
                        <!-- Offices Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(0)" @click="setPageOnClick(0)">
                                <font-awesome-icon icon="fa-solid fa-user" class="text-xl" />
                                User Accounts  
                            </p>
                        </li>
                        <!-- Office Users Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(1)" @click="setPageOnClick(1)">
                                <font-awesome-icon icon="fa-solid fa-building-columns" class="text-xl" />
                                Offices
                            </p>
                        </li>
                        <!-- Cycle Year Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(2)" @click="setPageOnClick(2)">
                                <font-awesome-icon :icon="['fas', 'clock']" class="text-xl" />
                                Cycle Year
                            </p>
                        </li>
                        <!-- Agency Users Tab -->
                        <!-- <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(3)" @click="setPageOnClick(3)">
                                <font-awesome-icon icon="fa-solid fa-user" class="text-xl" />
                                Agency Users
                            </p>
                        </li> -->
                        <!-- Item Expenses Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(3)" @click="setPageOnClick(3)">
                                <font-awesome-icon icon="fa-solid fa-box-open" class="text-xl" />
                                Item Expenses
                            </p>
                        </li>
                        <!-- Item Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(4)" @click="setPageOnClick(4)">
                                <font-awesome-icon icon="fa-solid fa-cube" class="text-xl" />
                                Item
                            </p>
                        </li>
                        <!-- Status Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(5)" @click="setPageOnClick(5)">
                                <font-awesome-icon icon="fa-solid fa-circle-check" class="text-xl" />
                                Status
                            </p>
                        </li>
                        <!-- Funding Source Tab -->
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p :class="activeClassTab(6)" @click="setPageOnClick(6)">
                                <font-awesome-icon icon="fa-solid fa-wallet" class="text-xl" />
                                Funding Source
                            </p>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Content for each tab -->
            <div class="" v-if="tabPage === 0">
                <LibraryOfficeUsers />
            </div>
            <div v-if="tabPage === 1">
                <LibraryOffice />
            </div>
            <div v-if="tabPage === 2">
                <LibraryCycleYear />
            </div>
            <!-- <div v-if="tabPage === 3">
                <LibraryAgencyUsers />
            </div> -->
            <div v-if="tabPage === 3">
                <LibraryItemExpenses />
            </div>
            <div v-if="tabPage === 4">
                <LibraryItem />
            </div>
            <div v-if="tabPage === 5">
                <LibraryStatus />
            </div>
            <div v-if="tabPage === 6">
                <LibraryFundingSource />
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
// import AgencyForm from "../Components/forms/AgencyForm.vue";
import FundingSourceForm from "../Components/forms/FundingSourceForm.vue";
import ItemTypeForm from "../Components/forms/ItemTypeForm.vue";
import LibraryOffice from "../Components/forms/LibraryOffice.vue";
import LibraryOfficeUsers from "../Components/forms/LibraryOfficeUsers.vue";
import LibraryCycleYear from "../Components/forms/LibraryCycleYear.vue";
import LibraryAgencyUsers from "../Components/forms/LibraryAgencyUsers.vue";
import LibraryItemExpenses from "../Components/forms/LibraryItemExpenses.vue";
import LibraryItem from "../Components/forms/LibraryItem.vue";
import LibraryStatus from "../Components/forms/LibraryStatus.vue";
import LibraryFundingSource from "../Components/forms/LibraryFundingSource.vue";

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
        // AgencyForm,
        FundingSourceForm,
        ItemTypeForm,
        LibraryOffice,
        LibraryOfficeUsers,
        LibraryCycleYear,
        LibraryAgencyUsers,
        LibraryItemExpenses,
        LibraryItem,
        LibraryStatus,
        LibraryFundingSource,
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
            tabPage: 0, // 0 - Vision/Mission Statement / 1 - Agency Profile/ 2 - Agency Environment/ 3 - Present ICT Situation/ 4 - Strategic Concerns
        };
    },
    // created: function () {
    //     console.log(this.user);
    // },
    methods: {
        activeClassTab(page) {
            if (page === this.tabPage) {
                return "inline-block p-4 text-white bg-content rounded-t-lg active cursor-pointer";
            }
            return "inline-block p-4 border-transparent rounded-t-lg hover:text-blue-800 hover:border-gray-300 cursor-pointer";
        },
        setPageOnClick: function (page = 0) {
            this.tabPage = page;
        },
    },
};
</script>
