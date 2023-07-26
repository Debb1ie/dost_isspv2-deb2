<template>
    <SystemLayout title="Resource Requirements" label="Resource Requirements">
        <div class="pb-10 bg-gray-100">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5">Resource Requirements</p></b>
                <SystemBreadCrumbs :navitem="navList" />
            </div>
            <div class="mx-5 mt-3">
                <div
                    class="text-sm font-medium text-center text-black-500 flex justify-between"
                >
                    <ul class="flex flex-wrap">
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <p
                                :class="activeClassTab(0)"
                                @click="setPageOnClick(0)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-briefcase"
                                    class="text-xl"
                                />
                                Office Productivity
                            </p>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <a
                                :class="activeClassTab(1)"
                                @click="setPageOnClick(1)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-layer-group"
                                    class="text-xl"
                                />
                                Internal ICT
                            </a>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <a
                                :class="activeClassTab(2)"
                                @click="setPageOnClick(2)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-layer-group"
                                    class="text-xl"
                                />
                                Cross-Agency ICT
                            </a>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <a
                                :class="activeClassTab(3)"
                                @click="setPageOnClick(3)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-people-line"
                                    class="text-xl"
                                />
                                Organizational Structure
                            </a>
                        </li>
                    </ul>
                    <div id="stepper-id" class="z-10">
                        <StepperOutside />
                    </div>
                </div>
            </div>

            <div class="" v-if="tabPage === 0">
                <OfficeProductivity />
            </div>
            <div v-if="tabPage === 1">
                <ResourceICT />
            </div>
            <div v-if="tabPage === 2">
                <ResourceCrossICT />
            </div>
            <div v-if="tabPage === 3">
                <ResourceOrganizationalStructureForm />
            </div>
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
import AgencyForm from "../Components/forms/AgencyForm.vue";
import FundingSourceForm from "../Components/forms/FundingSourceForm.vue";
import ItemTypeForm from "../Components/forms/ItemTypeForm.vue";
import StepperOutside from "../Components/StepperOutside.vue";
import OfficeProductivity from "../Components/forms/OfficeProductivity.vue";
import ResourceICT from "../Components/forms/ResourceICT.vue";
import ResourceCrossICT from "../Components/forms/ResourceCrossICT.vue";
import ResourceOrganizationalStructureForm from "../Components/forms/ResourceOrganizationalStructureForm.vue";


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
    AgencyForm,
    FundingSourceForm,
    ItemTypeForm,
    StepperOutside,
    OfficeProductivity,
    ResourceICT,
    ResourceCrossICT,
    ResourceOrganizationalStructureForm,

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
                    label: "Resource Requirements",
                    link: "|",
                },
            ],
            tabPage: 0,
            // showStepper: false,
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
            // if (page === 1 || page === 2 || page === 3) {
            //     this.showStepper = true;
            // } else {
            //     this.showStepper = false;
            // }
        },
    },
};
</script>
