<template>
    <SystemLayout title="Organizational Profile" label="Organizational Profile">
        <!-- <div
            class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
            v-bind="$page"
            v-if="$page.props.flash.message"
        >
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ $page.props.flash.message }}
                    </p>
                </div>
            </div>
        </div> -->
        <div class="pb-10 bg-container">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5">Organizational Profile</p></b>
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
                                    icon="fa-solid fa-circle-user"
                                    class="text-xl"
                                />
                                Vision And Mission Statement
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
                                Agency Profile
                            </a>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <a
                                :class="activeClassTab(2)"
                                @click="setPageOnClick(2)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-people-group"
                                    class="text-xl"
                                />
                                Agency Environment
                            </a>
                        </li>
                        <li class="mr-0.5 rounded-t-lg bg-gray-200">
                            <a
                                :class="activeClassTab(3)"
                                @click="setPageOnClick(3)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-computer-mouse"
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
                    <div class="px-2 mt-4 pdf">
                        <font-awesome-icon
                            @click="viewPDF"
                            icon="fa-solid fa-print"
                            class="text-2xl text-blue-900 cursor-pointer"
                        />
                    </div>
                </div>
            </div>

            <div class="" v-if="tabPage === 0">
                <VisionMissionStatementForm />
            </div>
            <div v-if="tabPage === 1">
                <AgencyProfileForm />
            </div>
            <div v-if="tabPage === 2">
                <AgencyEnvironment />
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
import StrategicConcerns from "../Components/forms/StrategicConcerns.vue";
import PresentICTSituationForm from "../Components/forms/PresentICTSituationForm.vue";
import AgencyProfileForm from "../Components/forms/AgencyProfileForm.vue";
import AgencyEnvironment from "../Components/forms/AgencyEnvironment.vue";

import jsPDF from "jspdf";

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
        PresentICTSituationForm,
        StrategicConcerns,
        AgencyEnvironment,
        name: "pdf",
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

    methods: {
        // downloadPDF() {
        //     var pdf = new jsPDF();

        //     pdf.text("Hellow", 10, 10);
        //     pdf.save("info.pdf");
        // },

        // viewPDF() {
        //     var pdf = new jsPDF("landscape");

        //     pdf.text("Hello", 10, 10);
        //     var pdfDataUri = pdf.output("datauristring");
        //     var newTab = window.open();
        //     newTab.document.write(
        //         '<iframe width="100%" height="100%" src="' +
        //             pdfDataUri +
        //             '"></iframe>'
        //     );
        // },

        viewPDF() {
            var pdf = new jsPDF("landscape");

            pdf.text("Hello", 10, 10);

            // Save the PDF content to a variable
            var pdfContent = pdf.output();

            // Generate the data URI from the saved PDF content
            var pdfDataUri = "data:application/pdf;base64," + btoa(pdfContent);

            var newTab = window.open();
            newTab.document.open();
            newTab.document.write(
                '<iframe width="100%" height="100%" src="' +
                    pdfDataUri +
                    '"></iframe>'
            );
            newTab.document.close();
        },

        // viewPDF() {
        //     var pdf = new jsPDF("landscape");

        //     // Add a border around the content
        //     const borderWidth = 5; // Adjust the border width as needed

        //     pdf.text("Hello", 10 + borderWidth, 10 + borderWidth); // Adjust the coordinates to leave space for the border
        //     // pdf.rect(10,10,pdf.internal.pageSize.width - 20,pdf.internal.pageSize.height - 20,"stroke");

        //     var pdfDataUri = pdf.output("datauristring");
        //     var newTab = window.open();
        //     newTab.document.write(
        //         '<iframe width="100%" height="100%" src="' +
        //             pdfDataUri +
        //             '"></iframe>'
        //     );
        // },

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
