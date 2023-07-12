<template>
    <SystemLayout title="Library" label="Library">
        <div class="pb-10 bg-gray-100">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5">Library</p></b>
                <SystemBreadCrumbs :navitem="navList" />
            </div>
            <div class="mx-5 mt-3">
                <div class="text-sm font-medium text-center text-black-500">
                    <ul class="flex flex-wrap -mb-px">
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <p
                                :class="activeClassTab(0)"
                                @click="setPageOnClick(0)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-building-columns"
                                    class="text-xl"
                                />
                                Offices
                            </p>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <p
                                :class="activeClassTab(1)"
                                @click="setPageOnClick(1)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-user"
                                    class="text-xl"
                                />
                                Office Users
                            </p>
                        </li>

                        <!-- <li class="mr-0.5 rounded-t-lg bg-gray-200">
                                <p
                                    :class="activeClassTab(0)"
                                    @click="setPageOnClick(0)"
                                >   <font-awesome-icon
                                                icon="fa-solid fa-building-columns"
                                                class="text-xl"
                                    />
                                    Agency
                                </p>
                            </li>
                            <li class="mr-0.5 rounded-t-lg bg-gray-200">
                                <a
                                    :class="activeClassTab(1)"
                                    @click="setPageOnClick(1)"
                                >
                                    <font-awesome-icon
                                                icon="fa-solid fa-sack-dollar"
                                                class="text-xl"
                                    />
                                    Funding Source
                                </a>
                            </li>
                            <li class="mr-0.5 rounded-t-lg bg-gray-200">
                                <a
                                    :class="activeClassTab(2)"
                                    @click="setPageOnClick(2)"
                                >
                                    <font-awesome-icon
                                                icon="fa-solid fa-box-open"
                                                class="text-xl"
                                    />
                                    Item Type
                                </a>
                            </li>                    -->
                    </ul>
                </div>
            </div>

            <div class="" v-if="tabPage === 0">
                <LibraryOffice/>
            </div>
            <div v-if="tabPage === 1">
                <LibraryOfficeUsers />
            </div>

            <!-- <div class="" v-if="tabPage === 0">
                <AgencyForm />
            </div>
            <div v-if="tabPage === 1">
                <FundingSourceForm />
            </div>
            <div v-if="tabPage === 2">
                <ItemTypeForm />
            </div> -->
            <!-- <div class="pb-20 bg-gray-100"></div> -->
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
