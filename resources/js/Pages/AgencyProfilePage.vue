<template>
    <SystemLayout title="Agency Profile" label="Agency Profile">
        <div class="pb-10 bg-container border-container h-tab">
            <div class="mx-5 flex justify-between">
                <b><p class="mt-5 page-title">Agency Profile</p></b>
                <!-- <SystemBreadCrumbs :navitem="navList" /> -->
            </div>
            <div class="mx-10 mt-3">
                <div class="flex justify-between items-center text-sm font-medium text-black-500">
                    <ul class="flex flex-wrap -mb-px">
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <p
                                :class="activeClassTab(0)"
                                @click="setPageOnClick(0)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-users"
                                    class="text-xl"
                                />
                                Profile
                            </p>
                        </li>
                        <li class="mr-0.5 rounded-t-lg tab-border">
                            <a
                                :class="activeClassTab(1)"
                                @click="setPageOnClick(1)"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-rectangle-list"
                                    class="text-xl"
                                />
                                Mandate
                            </a>
                        </li>
                    </ul>
                    <div v-if="statusStage != 3 && statusStage != 1">
                        <RevisionModal :section="currentSection"></RevisionModal>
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
                <AgencyProfileForm />
            </div>
            <div v-if="!isLoading && tabPage === 1" class="ml-5 mr-2">
                <VisionMissionStatementForm />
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
import RevisionModal from "../Components/RevisionModal.vue";
import { mapGetters, mapState, mapActions } from "vuex";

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
        RevisionModal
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
            isLoading: false,
            currentSection: 'Agency',
            statusStage: '',
        };
    },
    mounted() {
        localStorage.setItem("versionNo", 'Profile');
    },
    computed: {
        ...mapState('revision_data', [ 'isspStatus']),
    },
    methods: {
        ...mapActions("revision_data", ["setDefaultRevisionData"]),
        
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
                return "inline-block p-4 text-white bg-content rounded-t-lg active cursor-pointer";
            }
            return "inline-block p-4 border-transparent rounded-t-lg hover:text-blue-800 hover:border-gray-300 cursor-pointer";
        },
        async setPageOnClick(page = 0) {
            this.isLoading = true;
            this.tabPage = page;
            
            await this.fetchTabData();
            
            this.isLoading = false;

            if(this.tabPage == 0){
                localStorage.setItem("versionNo", 'Profile');
            }else{
                localStorage.setItem("versionNo", 'Mandate');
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
    watch: { 
        isspStatus(newValue) {
            this.statusStage = newValue;
        },
    }
};
</script>
