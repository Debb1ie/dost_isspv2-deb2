<template>
    <!-- flash message -->
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <form @submit.prevent="submit">
            <!-- A. Regional Office Details -->
            <div
                class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-8 mb-6"
                v-if="$page.props.agency_profile1 !== undefined"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">
                    <!-- *Name of Agency* -->
                    {{ agn_name }}
                </p>
                <hr
                    class="mx-5 w-20 title-hr"
                    style="height: 3px !important"
                />
                <div class="flex justify-between mt-8 mx-4">
                    <div class="w-full md:w-3\/6">
                        <font-awesome-icon
                            icon="fa-solid fa-circle"
                            class="text-sm"
                            color="#0C6787"
                        />
                        <span class="ml-4 profile-label">Agency Head</span>
                        <div class="mt-0 flex justify-between">
                            <hr class="ml-1 vertical-hr" />
                            <TextInput
                                id="agn_head_fname"
                                class="my-3 mx-6 block w-72 h-10 border-gray-400 w-full rounded-full"
                                v-model="frmAgency.agn_head_name"
                                readonly
                            />
                        </div>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <font-awesome-icon
                            icon="fa-solid fa-circle"
                            class="text-sm"
                            color="#0C6787"
                        />
                        <span class="ml-4 profile-label"
                            >Agency Official Website Link</span
                        >
                        <div class="mt-0 flex justify-between">
                            <hr class="ml-1 vertical-hr" />
                            <TextInput
                                id="agn_head_fname"
                                class="my-3 mx-6 block w-72 h-10 border-gray-400 w-full rounded-full"
                                v-model="frmAgency.agn_web_link"
                                readonly
                            />
                        </div>
                    </div>
                </div>
                <div class="mb-6"></div>
            </div>
            <!-- A.1. Focal Person/s -->
            <div
                class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mb-6"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Focal Person/s
                </p>
                <hr class="mx-5 w-20 title-hr" />
                <div
                    class="flex justify-between mt-8 mx-5"
                    v-for="(item, index) in get_focal_persons"
                    :key="item.agn_contact_email || index"
                >
                    <div class="w-full md:w-3\/6">
                        <font-awesome-icon
                            icon="fa-solid fa-circle"
                            class="text-sm"
                            color="#0C6787"
                        />
                        <span class="ml-4 profile-label">Name</span>
                        <div class="mt-0 flex justify-between">
                            <hr class="ml-1 vertical-hr" />
                            <TextInput
                                id="agn_head_fname"
                                class="my-3 mx-6 block w-72 h-10 border-gray-400 w-full rounded-full"
                                readonly
                                v-model="item.agn_contact_name"
                            />
                        </div>
                    </div>
                    <div class="w-14"></div>
                    <div class="w-full md:w-3\/6">
                        <font-awesome-icon
                            icon="fa-solid fa-circle"
                            class="text-sm"
                            color="#0C6787"
                        />
                        <span class="ml-4 profile-label">Email Address</span>
                        <div class="mt-0 flex justify-left">
                            <hr class="ml-1 vertical-hr" />
                            <div class="my-3 mx-6 w-full relative">
                                <font-awesome-icon
                                    class="absolute top-1/2 transform -translate-y-1/2 ml-4"
                                    icon="fa-solid fa-envelope"
                                    color="#9ca3af"
                                />
                                <TextInput
                                    class="block w-full h-10 pl-10 border-gray-400 rounded-full"
                                    readonly
                                    v-model="item.agn_contact_email"
                                />
                            </div>
                        </div>
                    </div>
                    <div class="w-14"></div>
                    <div class="w-full md:w-3\/6">
                        <font-awesome-icon
                            icon="fa-solid fa-circle"
                            class="text-sm"
                            color="#0C6787"
                        />
                        <span class="ml-4 profile-label">Contact Number</span>
                        <div class="mt-0 flex justify-left">
                            <hr class="ml-1 vertical-hr" />
                            <div class="my-3 mx-6 w-full relative">
                                <font-awesome-icon
                                    class="absolute top-1/2 transform -translate-y-1/2 ml-4"
                                    icon="fa-solid fa-phone"
                                    color="#9ca3af"
                                />
                                <TextInput
                                    class="block w-full h-10 pl-10 border-gray-400 rounded-full"
                                    readonly
                                    v-model="item.agn_contact_number"
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-6"></div>
            </div>
            <!-- B. IS Planner -->
            <div
                class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mb-6"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">
                    IS Planner
                </p>
                <hr class="mx-5 w-20 title-hr" />
                <div class="flex justify-between mt-8 mx-5">
                    <div class="w-full md:w-3\/6">
                        <font-awesome-icon
                            icon="fa-solid fa-circle"
                            class="text-sm"
                            color="#0C6787"
                        />
                        <span class="ml-4 profile-label"
                            >Designated IS Planner</span
                        >
                        <div class="mt-0 flex justify-between">
                            <hr class="ml-1 vertical-hr" />
                            <TextInput
                                id="agn_head_fname"
                                class="my-3 mx-6 block w-72 h-10 border-gray-400 w-full rounded-full"
                                v-model="frmAgency.agn_isp_name"
                                readonly
                            />
                        </div>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <font-awesome-icon
                            icon="fa-solid fa-circle"
                            class="text-sm"
                            color="#0C6787"
                        />
                        <span class="ml-4 profile-label">Email Address</span>
                        <div class="mt-0 flex justify-left">
                            <hr class="ml-1 vertical-hr" />
                            <div class="my-3 mx-6 w-full relative">
                                <font-awesome-icon
                                    class="absolute top-1/2 transform -translate-y-1/2 ml-4"
                                    icon="fa-solid fa-envelope"
                                    color="#9ca3af"
                                />
                                <TextInput
                                    class="block w-full h-10 pl-10 border-gray-400 rounded-full"
                                    v-model="frmAgency.agn_isp_email"
                                    readonly
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-6 mx-5">
                    <div class="w-full md:w-3\/6">
                        <font-awesome-icon
                            icon="fa-solid fa-circle"
                            class="text-sm"
                            color="#0C6787"
                        />
                        <span class="ml-4 profile-label"
                            >Plantilla Position</span
                        >
                        <div class="mt-0 flex justify-between">
                            <hr class="ml-1 vertical-hr" />
                            <TextInput
                                id="agn_head_fname"
                                class="my-3 mx-6 block w-72 h-10 border-gray-400 w-full rounded-full"
                                v-model="frmAgency.agn_isp_position"
                                readonly
                            />
                        </div>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <font-awesome-icon
                            icon="fa-solid fa-circle"
                            class="text-sm"
                            color="#0C6787"
                        />
                        <span class="ml-4 profile-label">Contact Number</span>
                        <div class="mt-0 flex justify-left">
                            <hr class="ml-1 vertical-hr" />
                            <div class="my-3 mx-6 w-full relative">
                                <font-awesome-icon
                                    class="absolute top-1/2 transform -translate-y-1/2 ml-4"
                                    icon="fa-solid fa-phone"
                                    color="#9ca3af"
                                />
                                <TextInput
                                    class="block w-full h-10 pl-10 border-gray-400 rounded-full"
                                    v-model="frmAgency.agn_isp_contact"
                                    readonly
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-6"></div>
            </div>

            <!-- C. Organizational Chart -->
            <div
                class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
            >
                <p class="font-bold text-black card-title mt-5 mx-5">
                    Organizational Chart
                </p>
                <hr class="mx-5 w-20 title-hr" />
                <p class="note-lbl mt-5 ml-5">
                    Indicate the number of regional offices, provincial offices,
                    and other offices, if any. Indicate the total number of
                    actual plantilla positions.
                </p>
                <div class="mt-4 mx-5">
                    <FileUpload
                        ref="img_file"
                        class="bg-transparent overflow-hidden"
                        :initial-value="file_org_chart"
                        :disabled="isDisabled"
                        @file-selected="handleFileSelected"
                        @error-message="error_msg"
                        @clear-error="clearErrorChart"
                        @mouseleave="
                            checkAndSaveDraft('agency', 'file_org_chart')
                        "
                    />
                    <p
                        v-if="errors.file_org_chart"
                        class="text-red-500 text-sm mt-1 text-error"
                    >
                        {{ errors.file_org_chart[0] }}
                    </p>
                    <div>
                        <p class="text-gray-500 font-semibold text-sm mt-1">
                            <font-awesome-icon v-if="autosave_loading.file_org_chart"
                                color="blue"
                                icon="fa-solid fa-arrows-rotate"
                            /> {{ autosave_loading.file_org_chart }}

                            <font-awesome-icon v-if="autosave.file_org_chart"
                                color="blue"
                                icon="fa-solid fa-floppy-disk"
                            /> {{ autosave.file_org_chart }}
                        </p>
                    </div>
                </div>
                <div class="flex gap-4 mt-10 mx-5 mb-10">
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text"
                            >No. of Regional/Extension Offices</span
                        >
                        <div class="mt-0 flex justify-between">
                            <input
                                @input="
                                    validateNumber($event, 'oc_no_reg_offices')
                                "
                                v-model="frmAgency.oc_no_reg_offices"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300 bg-white block w-full rounded-md"
                                :readonly="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                                @blur="
                                    checkAndSaveDraft(
                                        'agency',
                                        'oc_no_reg_offices'
                                    )
                                "
                            />
                        </div>
                        <p
                            v-if="errors.oc_no_reg_offices"
                            class="text-red-500 text-sm text-error"
                        >
                            {{ errors.oc_no_reg_offices[0] }}
                        </p>
                        <div>
                            <p class="text-gray-500 font-semibold text-sm mt-1">
                                <font-awesome-icon v-if="autosave_loading.others"
                                    color="blue"
                                    icon="fa-solid fa-arrows-rotate"
                                /> {{ autosave_loading.others }}

                                <font-awesome-icon v-if="autosave.others"
                                    color="blue"
                                    icon="fa-solid fa-floppy-disk"
                                /> {{ autosave.others }}
                            </p>
                        </div>
                    </div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text"
                            >No. of Provincial Offices</span
                        >
                        <div class="mt-0 flex justify-between">
                            <input
                                @input="
                                    validateNumber($event, 'oc_no_prov_offices')
                                "
                                v-model="frmAgency.oc_no_prov_offices"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300 bg-white block w-full rounded-md"
                                :readonly="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                                @blur="
                                    checkAndSaveDraft(
                                        'agency',
                                        'oc_no_prov_offices'
                                    )
                                "
                            />
                        </div>
                        <p
                            v-if="errors.oc_no_prov_offices"
                            class="text-red-500 text-sm text-error"
                        >
                            {{ errors.oc_no_prov_offices[0] }}
                        </p>
                    </div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text"
                            >No. of Other Offices</span
                        >
                        <div class="mt-0 flex justify-between">
                            <input
                                @input="
                                    validateNumber(
                                        $event,
                                        'oc_no_other_offices'
                                    )
                                "
                                v-model="frmAgency.oc_no_other_offices"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300 bg-white block w-full rounded-md"
                                :readonly="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                                placeholder="e.g. District, Field, etc."
                                @blur="
                                    checkAndSaveDraft(
                                        'agency',
                                        'oc_no_other_offices'
                                    )
                                "
                            />
                        </div>
                        <p
                            v-if="errors.oc_no_other_offices"
                            class="text-red-500 text-sm text-error"
                        >
                            {{ errors.oc_no_other_offices[0] }}
                        </p>
                    </div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text"
                            >No. of Actual Plantilla Positions</span
                        >
                        <div class="mt-0 flex justify-between">
                            <input
                                @input="
                                    validateNumber(
                                        $event,
                                        'oc_no_actual_plntlla_pos'
                                    )
                                "
                                v-model="frmAgency.oc_no_actual_plntlla_pos"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300 bg-white block w-full rounded-md"
                                :readonly="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                                @blur="
                                    checkAndSaveDraft(
                                        'agency',
                                        'oc_no_actual_plntlla_pos'
                                    )
                                "
                            />
                        </div>
                        <p
                            v-if="errors.oc_no_actual_plntlla_pos"
                            class="text-red-500 text-sm text-error"
                        >
                            {{ errors.oc_no_actual_plntlla_pos[0] }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex flex-row justify-end mt-12">
                <div class="flex flex-row gap-3">
                    <button
                        type="button"
                        class="disabled:cursor-not-allowed inline-flex items-center px-10 py-3 bg-white border border-black rounded-lg font-semibold text-sm text-black capitalize hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150"
                        @click="saveAgencyProfile"
                        :disabled="isDisabled"
                        :class="{ 'cursor-not-allowed': isDisabled }"
                    >
                        Save
                    </button>
                </div>
            </div>
        </form>
        <div v-if="isLoading == true" class="loading-screen">
            <div class="loadingio-spinner-ellipsis-2by998twmg8">
                <div class="ldio-yzaezf3dcmj">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
            </div>
        </div>
    </div>
</template>
<style>
@import "vue-select/dist/vue-select.css";
</style>
<script>
import { inject } from "vue";
import disableMixin from "../mixin/disableFormMixin.js";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
import FileUpload from "../FileUpload.vue";
import axios from "axios";
import Swal from "sweetalert2";
import VueSelect from "vue-select";
import { mapGetters, mapState, mapActions } from "vuex";
import { faListSquares } from "@fortawesome/free-solid-svg-icons/faListSquares";
import { first } from "ckeditor5";
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        "v-select": VueSelect,
        FileUpload,
    },
    mixins: [disableMixin],
    props: ["data", "errors", "title"],
    data() {
        return {
            agn_name: "-",
            frmAgency: this.initializeForm(),
            file_oc: null,
            file_org_chart: "",
            errors: {},
            enable_autosave: true,
            autosave: {}, //Successfully saved draft as of current date & time
            autosave_loading: {}, //Saving label
            positionApiArray: [],
            get_focal_persons: [
                {
                    agn_contact_name: "",
                    agn_contact_email: "",
                    agn_contact_number: "",
                },
            ],
            //selected agency
            initialAgencyID: 0,
            start: 0,
            end: 0,
            isLoading: true,

            //Initial Values for auto save comparison later on
            initialField: {
                oc_no_reg_offices: "",
                oc_no_prov_offices: "",
                oc_no_other_offices: "",
                oc_no_actual_plntlla_pos: "",
                file_org_chart: "",
            },
            revNo: '',
            statusStage:'',
            revisionsCopy: []
        };
    },
    computed: {
        //listen to year changes from the side menu
        ...mapGetters("year", ["startYear", "endYear"]),
        ...mapGetters("agency", ["agencyID"]),
        // listen to changes in revision data and revision number
        ...mapGetters("revision_data", ["allRevisions",'revisions', 'isspStatus']),
        // ...mapState("sel_version", ["selectedVersion"]),
    },
    methods: {
        handleRevisionsUpdate(newRevisions) {
            // Handle the updated revisions data here
            // console.log("Handling revisions update:", newRevisions);
            // console.log("Handling revision number:", this.revNo);
            // console.log("🚀 ~ mounted ~ revisionsCopy:", this.revisionsCopy)

            if (newRevisions && typeof newRevisions === "object") {
                const firstKey = Object.keys(newRevisions)[0];
                const revisionsArray = newRevisions[firstKey]; // Get the corresponding array
                // const revisionsArray = newRevisions; // Get the corresponding array
                console.log("🚀 ~ handleRevisionsUpdate ~ revisionsArray:", revisionsArray)


                const fieldMappings = {
                    "agn_regional": "oc_no_reg_offices",
                    "agn_provincial": "oc_no_prov_offices",
                    "agn_other_offices": "oc_no_other_offices",
                    "agn_plantilla": "oc_no_actual_plntlla_pos",
                    "agn_org_chart": "file_org_chart",
                };

                revisionsArray.forEach(revision => {
                    // Directly get the corresponding field
                    const targetField = fieldMappings[revision.log_mod_field];

                    if (targetField) { // Ensure mapping exists
                        if(targetField == 'file_org_chart'){
                            this.file_org_chart = revision.log_new_value;
                        }else{
                            this.frmAgency[targetField] = revision.log_new_value; // Otherwise, use new value
                        }

                    }
                });

            } else {
                console.error("newRevisions is null or undefined!", newRevisions);
            }
        },
        getCSRFToken() {
            return document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
        },
        handleFileSelected(file) {
            this.file_oc = file; // Store the selected file in the parent component
        },
        //Validations
        validateNumber: function (event, field) {
            if (!this.frmAgency[field]) {
                this.errors[field] =
                    field === "oc_no_actual_plntlla_pos"
                        ? ["This field is required."]
                        : [""];
            } else {
                this.errors[field] = isNaN(this.frmAgency[field])
                    ? ["This field only accepts numeric values."]
                    : [""];
            }
            this.frmAgency[field] = event.target.value.replace(/[^\d]/g, "");
        },
        //Save Agency Profile Information
        async saveAgencyProfile() {
            try {
                console.log(this.start, this.end);
                //append the 2 image files
                // Create a FormData object
                this.isLoading = true;
                const formData = new FormData();

                // Append additional fields from frmAgency object
                for (const key in this.frmAgency) {
                    formData.append(key, this.frmAgency[key]);
                }
                let agency =
                    this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
                formData.append("agencyID", agency);
                formData.append(
                    "file_org_chart",
                    this.file_oc === undefined ||
                        this.file_oc === null ||
                        this.file_oc === ""
                        ? ""
                        : this.file_oc
                );
                formData.append("verifyStartYear", this.start);
                formData.append("verifyEndYear", this.end);
                const response = await axios.post(
                    "/store-agency-profile",
                    formData,
                    {
                        headers: {
                            "Content-Type": "multipart/form-data",
                            "X-CSRF-TOKEN": this.getCSRFToken(),
                        },
                    }
                );
                console.log(response.data);
                if (response.data.status === "validation") {
                    // Update errors object with validation errors
                    this.errors = response.data.errors;
                } else if (response.data.status === "failed") {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: response.data.error,
                    });
                } else if (response.data.status === "invalid") {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: "error",
                        title: "Non-existing affiliated Agency!",
                        text: response.data.error,
                    });
                } else {
                    // Success case
                    Swal.fire({
                        icon: "success",
                        title: "Agency Profile saved successfully.",
                        confirmButtonColor: "#0c6bcb",
                    }).then(() => {
                        this.getAgencyProfile();
                    });
                }
            } catch (error) {
                // Handle network errors or other unexpected errors
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "There was a problem with the form submission.",
                });
                console.error(
                    "There was a problem with the fetch operation:",
                    error
                );
            } finally {
                this.isLoading = false;
            }
        },
        clearError(field) {
            // Check if the field is not empty
            if (this.frmAgency[field]) {
                // Clear error for a specific field
                this.errors[field] = null;
            } else {
                // If the field is empty, show the error message again
                this.errors[field] = ["This field is required."];
            }
        },
        error_msg(message) {
        if (message) {
            this.errors.file_org_chart = [message];
        }
        },
        clearErrorChart() {
            if (
                this.file_oc instanceof File &&
                this.file_oc.type.startsWith("image/")
            ) {
                // Valid image file
                this.errors.file_org_chart = [];
            } else {
                // Not a valid image file
                this.error_msg();
            }
        },
        callDeleteImage() {
            // Call deleteImage() from the imported component FileUpload.vue
            this.$refs.img_file.deleteImage();
        },
        async getAgencyProfile() {
            try {
                this.isLoading = true;
                if (this.startYear > 0 && this.endYear > 0) {
                    //dynamic year value
                    this.start = this.startYear;
                    this.end = this.endYear;
                } else if (this.startCY > 0 && this.endCY > 0) {
                    // initial year value if any
                    this.start = this.startCY;
                    this.end = this.endCY;
                } else {
                    this.start = new Date().getFullYear();
                    this.end = new Date().getFullYear();
                }
                let agency =
                    this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
                const response = await axios.get(
                    "/get-agency-profile/" +
                        this.start +
                        "/" +
                        this.end +
                        "/" +
                        agency
                );
                this.$page.props.agency_profile1 = response.data.agency_data;
                this.updateForm(); // Update the form with the fetched data

                // --- TEMPORARY DUMMY DATA FOR TESTING ---
                // const dummyFocalPersons = [
                //     {
                //         agn_contact_name: "Juan Dela Cruz",
                //         agn_contact_email: "juan.cruz@agency.gov.ph",
                //         agn_contact_number: "0917-123-4567",
                //     },
                //     {
                //         agn_contact_name: "Maria Clara Santos",
                //         agn_contact_email: "maria.santos@agency.gov.ph",
                //         agn_contact_number: "0928-234-5678",
                //     },
                //     {
                //         agn_contact_name: "Andres Bonifacio Reyes",
                //         agn_contact_email: "andres.reyes@agency.gov.ph",
                //         agn_contact_number: "0999-345-6789",
                //     },
                // ];
                // this.get_focal_persons = dummyFocalPersons;
                // --- END OF DUMMY DATA ---

                //Display all focal person/s
                if (response.data.agency_focal_persons.length > 0) {
                    this.get_focal_persons.splice(0);
                    response.data.agency_focal_persons.forEach(
                        (item, index) => {
                            // Map each item to a new object with desired property names
                            const newItem = {
                                agn_contact_name:
                                    item.usr_fname !== null &&
                                    item.usr_fname !== "undefined"
                                        ? item.usr_fname +
                                          " " +
                                          (item.usr_mname
                                              ? item.usr_mname + " "
                                              : "") +
                                          item.usr_lname +
                                          " " +
                                          (item.usr_sfx ? item.usr_sfx : "")
                                        : "",
                                agn_contact_email: item.email,
                                agn_contact_number: this.trimValues(
                                    item.usr_contact
                                ),
                            };
                            this.get_focal_persons.push(newItem); // Assign each mapped item to budget using the index
                        }
                    );
                } else {
                    this.get_focal_persons.splice(0);
                    this.get_focal_persons.push({
                        agn_contact_name: "",
                        agn_contact_email: "",
                        agn_contact_number: "",
                    });
                }
                this.errors.oc_no_actual_plntlla_pos = [""];
                if (this.file_org_chart) {
                    this.file_oc = this.file_org_chart;
                }
            } catch (error) {
                console.error(
                    "There was a problem with the fetch operation:",
                    error
                );
            } finally {
                this.isLoading = false;
            }
        },
        //call autosave data per field
        checkAndSaveDraft(module, field) {

        if (field === 'file_org_chart' && this.errors.file_org_chart?.[0]) {
            return;
        }


            if(this.statusStage == 2 || this.statusStage == 5){
                return;
            }

            if(this.file_oc){
                this.enable_autosave = true;
                this.errors.file_org_chart = [""];
            }else{
                this.enable_autosave = false;
            }
      
            // Check if the value has changed
            const newValue =
                field == "file_org_chart"
                    ? this.file_oc
                    : this.frmAgency[field];
            if (newValue !== this.initialField[field]) {
                // If the value has changed, save the draft
                this.saveAsDraft(module, field, newValue);
            } else {
                this.enable_autosave = false;
                // this.autosave_loading = { ...this.autosave_loading, [field] : ''};
                // this.autosave = { ...this.autosave, [field] : ''};
            }
        },
        async saveAsDraft(module, field, updatedValue) {
            
            // display saving label
            let autosave_field = field;

            if(autosave_field != 'file_org_chart'){
                autosave_field = 'others';
            }

            if(this.enable_autosave){
                this.autosave_loading = { ...this.autosave_loading, [autosave_field] : 'Saving...'};
                this.autosave = { ...this.autosave, [autosave_field] : ''};
            }

            let agencyID =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            const formData = new FormData();
            formData.append("agencyID", agencyID);
            formData.append("module", module);
            formData.append("field", field);
            formData.append("start", this.start);
            formData.append("end", this.end);
            if (field == "file_org_chart") {
                formData.append(
                    "file_org_chart",
                    updatedValue === undefined ||
                        updatedValue === null ||
                        updatedValue === ""
                        ? ""
                        : updatedValue
                );
           
            } else {
                formData.append("updatedValue", updatedValue);
            }
            const response = await axios.post(
                "/save-as-draft-agency",
                formData,
                {
                    headers: {
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
                }
            );

            if(this.enable_autosave){
                this.handleAutoSave(autosave_field);
            }

            //Set the initial value to the latest one
            this.initialField[field] =
                field == "file_org_chart"
                    ? updatedValue
                    : this.frmAgency[field];
        },
        handleAutoSave(autosave_field) {
              // display saved label and hide loading label
              setTimeout(() => {
                    // this.autosave_message = response.data;
                    this.autosave_loading = { ...this.autosave_loading, [autosave_field] : ''};
                    this.autosave = { ...this.autosave, [autosave_field] : 'Saved.'};
                }, 3000);

                // hide saved label
                setTimeout(() => {
                    // this.autosave = false;
                    this.autosave = { ...this.autosave, [autosave_field] : ''};
                }, 7000);
        },
        initializeForm() {
            // Initialize form with default values or with values from agency_profile1
            this.isLoading = false;
            return {
                agn_head_name:
                    this.$page.props.agency_profile1 &&
                    this.$page.props.agency_profile1.agn_head_fname
                        ? this.$page.props.agency_profile1.agn_head_fname +
                          " " +
                          (this.$page.props.agency_profile1.agn_head_mi
                              ? this.$page.props.agency_profile1.agn_head_mi +
                                " "
                              : "") +
                          this.$page.props.agency_profile1.agn_head_lname +
                          " " +
                          (this.$page.props.agency_profile1.agn_head_sfx
                              ? this.$page.props.agency_profile1.agn_head_sfx
                              : "")
                        : "",
                agn_isp_name:
                    this.$page.props.agency_profile1 &&
                    this.$page.props.agency_profile1.agn_isp_fname
                        ? this.$page.props.agency_profile1.agn_isp_fname +
                          " " +
                          (this.$page.props.agency_profile1.agn_isp_mi
                              ? this.$page.props.agency_profile1.agn_isp_mi +
                                " "
                              : "") +
                          this.$page.props.agency_profile1.agn_isp_lname +
                          " " +
                          (this.$page.props.agency_profile1.agn_isp_sfx
                              ? this.$page.props.agency_profile1.agn_isp_sfx
                              : "")
                        : "",
                agn_web_link:
                    this.$page.props.agency_profile1.agn_website ?? "",
                agn_isp_position:
                    this.$page.props.agency_profile1 &&
                    this.$page.props.agency_profile1.agn_isp_position !== null
                        ? this.$page.props.agency_profile1.agn_isp_position
                        : "",
                agn_isp_email:
                    this.$page.props.agency_profile1 &&
                    this.$page.props.agency_profile1.agn_isp_email !== null
                        ? this.$page.props.agency_profile1.agn_isp_email
                        : "",
                agn_isp_contact:
                    this.$page.props.agency_profile1 &&
                    this.$page.props.agency_profile1.agn_isp_contact !== null
                        ? this.$page.props.agency_profile1.agn_isp_contact
                        : "",
                oc_no_reg_offices:
                    this.$page.props.agency_profile1 &&
                    this.$page.props.agency_profile1.agn_regional > 0
                        ? this.$page.props.agency_profile1.agn_regional
                        : "",
                oc_no_prov_offices:
                    this.$page.props.agency_profile1 &&
                    this.$page.props.agency_profile1.agn_provincial > 0
                        ? this.$page.props.agency_profile1.agn_provincial
                        : "",
                oc_no_other_offices:
                    this.$page.props.agency_profile1 &&
                    this.$page.props.agency_profile1.agn_other_offices > 0
                        ? this.$page.props.agency_profile1.agn_other_offices
                        : "",
                oc_no_actual_plntlla_pos:
                    this.$page.props.agency_profile1 &&
                    this.$page.props.agency_profile1.agn_plantilla > 0
                        ? this.$page.props.agency_profile1.agn_plantilla
                        : "",
            };
        },
        updateForm() {
            // Update form and file_func_chart with the new data
            this.frmAgency = this.initializeForm();
            this.agn_name =
                this.$page.props.agency_profile1 != null &&
                this.$page.props.agency_profile1.agn_name !== null
                    ? this.$page.props.agency_profile1.agn_name
                    : "-";
            this.file_org_chart =
                this.$page.props.agency_profile1 != null &&
                this.$page.props.agency_profile1.agn_org_chart !== null
                    ? this.$page.props.agency_profile1.agn_org_chart
                    : "";
            //this.file_oc = this.file_org_chart;
            if (this.frmAgency.agn_isp_contact) {
                // Split into characters and join with commas
                this.frmAgency.agn_isp_contact = this.trimValues(
                    this.frmAgency.agn_isp_contact
                );
            }
            this.initialValues();
        },
        initialValues() {
            this.initialField = {
                oc_no_reg_offices: this.frmAgency.oc_no_reg_offices,
                oc_no_prov_offices: this.frmAgency.oc_no_prov_offices,
                oc_no_other_offices: this.frmAgency.oc_no_other_offices,
                oc_no_actual_plntlla_pos:
                    this.frmAgency.oc_no_actual_plntlla_pos,
                file_org_chart: this.file_org_chart,
            };
        },
        trimValues(field) {
            // Remove leading and trailing whitespace from originalValues
            let trimmedValues = field.trim();
            // Split into characters and join with commas
            const value = trimmedValues.replace(/\n/g, ", ");

            return value;
        },
        getSelAgency() {
            const globalStateAgency = inject("globalStateAgency");
            this.initialAgencyID = globalStateAgency.globalAgencyID;
        },
        //function to be call if agency changes
        checkAgency() {
            this.getAgencyProfile();
            //validation to check for editable fields
            const agency =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            this.fetchUserData(agency, this.start, this.end);
            this.errors = {};
        },
        checkYears() {
            this.getAgencyProfile();
            //validation to check for editable fields
            const agency =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            this.fetchUserData(agency, this.start, this.end);
            this.errors = {};
        },
        getSelCY() {
            const globalState = inject("globalState");
            this.startCY = globalState.globalStartCY;
            this.endCY = globalState.globalEndCY;
        },
    },
    mounted() {
        this.getSelCY();
        this.getSelAgency();
        this.getAgencyProfile();
        // If there's an initial value, set it to the file property
        if (this.file_org_chart) {
            this.file_oc = this.file_org_chart;
        }
    },
    watch: {
        agencyID: "checkAgency",
        startYear: "checkYears",
        endYear: "checkYears",
        // apply past revisions data
        revisions(data) {
            this.handleRevisionsUpdate(data);
        },
        allRevisions(data) {
            this.revisionsCopy = data;
            // console.log("🚀 ~ allRevisions ~ this.revisionsCopy:", this.revisionsCopy)
        },
        isspStatus(data) {
            this.statusStage = data;
        },
    },
};
</script>
