<template>
    <!-- flash message -->
    <div
        class="mx-5 p-5 text-gray-700 bg-content border-content"
        v-if="$page.props.agency_profile2 !== undefined"
    >
        <!-- form -->
        <form @submit.prevent="submit">
            <!-- A. Mandate -->
            <div
                class="mt-10 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">Mandate</p>
                <hr class="title-hr ml-5" />
                <p class="note-lbl mt-5 ml-5">
                    State the legal basis for the creation of the organization
                    and should likewise describe the major functions as
                    indicated/mandated in the legal basis.
                </p>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text"
                        >Legal Basis &nbsp;</span
                    >
                    <TextAreaInput
                        id="agn_legal_basis"
                        type="text"
                        rows="4"
                        class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md"
                        required
                        v-model="form.agn_legal_basis"
                        @input="clearError('agn_legal_basis')"
                        :readonly="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                        @blur="checkAndSaveDraft('mandate', 'agn_legal_basis')"
                    />
                    <p
                        v-if="errors.agn_legal_basis"
                        class="text-red-500 text-sm text-error"
                    >
                        {{ errors.agn_legal_basis[0] }}
                    </p>

                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.agn_legal_basis"
                            color="blue"
                            icon="fa-solid fa-arrows-rotate"
                        /> {{ autosave_loading.agn_legal_basis }}

                        <font-awesome-icon v-if="autosave.agn_legal_basis"
                            color="blue"
                            icon="fa-solid fa-floppy-disk"
                        /> {{ autosave.agn_legal_basis }}
                    </p>
                </div>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text"
                        >Functions &nbsp;</span
                    >
                    <TextAreaInput
                        id="agn_functions"
                        rows="4"
                        type="text"
                        class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md"
                        required
                        v-model="form.agn_functions"
                        @input="clearError('agn_functions')"
                        :readonly="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                        @blur="checkAndSaveDraft('mandate', 'agn_functions')"
                    />
                    <p
                        v-if="errors.agn_functions"
                        class="text-red-500 text-sm text-error"
                    >
                        {{ errors.agn_functions[0] }}
                    </p>

                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.agn_functions"
                            color="blue"
                            icon="fa-solid fa-arrows-rotate"
                        /> {{ autosave_loading.agn_functions }}

                        <font-awesome-icon v-if="autosave.agn_functions"
                            color="blue"
                            icon="fa-solid fa-floppy-disk"
                        /> {{ autosave.agn_functions }}
                    </p>

                </div>
                <div class="mb-8"></div>
            </div>
            <!-- B. Vision Statement -->
            <div
                class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Vision Statement
                </p>
                <hr class="title-hr ml-5" style="height: 3px !important" />
                <p class="note-lbl mt-5 ml-5">
                    State the wishful projection of the organization into the
                    future; a statement of what your organization wants to
                    become; an intuitive picture of an end state.
                </p>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text"
                        >Vision Statement &nbsp;</span
                    >
                    <TextAreaInput
                        id="agn_vision"
                        rows="4"
                        type="text"
                        class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md"
                        required
                        v-model="form.agn_vision"
                        @input="clearError('agn_vision')"
                        :readonly="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                        @blur="checkAndSaveDraft('mandate', 'agn_vision')"
                    />
                    <p
                        v-if="errors.agn_vision"
                        class="text-red-500 text-sm text-error"
                    >
                        {{ errors.agn_vision[0] }}
                    </p>

                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.agn_vision"
                            color="blue"
                            icon="fa-solid fa-arrows-rotate"
                        /> {{ autosave_loading.agn_vision }}

                        <font-awesome-icon v-if="autosave.agn_vision"
                            color="blue"
                            icon="fa-solid fa-floppy-disk"
                        /> {{ autosave.agn_vision }}
                    </p>
                </div>
                <div class="mb-8"></div>
            </div>
            <!-- C. Mission Statement -->
            <div
                class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Mission Statement
                </p>
                <hr class="title-hr ml-5" />
                <p class="note-lbl mt-5 ml-5">
                    State the organization’s scope and operations that assert
                    its basic purpose, specify its principal products/services
                    that set it apart/distinguish it from others.
                </p>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text"
                        >Mission Statement &nbsp;</span
                    >
                    <TextAreaInput
                        id="agn_mission"
                        rows="4"
                        type="text"
                        class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md"
                        required
                        v-model="form.agn_mission"
                        @input="clearError('agn_mission')"
                        :readonly="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                        @blur="checkAndSaveDraft('mandate', 'agn_mission')"
                    />
                    <p
                        v-if="errors.agn_mission"
                        class="text-red-500 text-sm text-error"
                    >
                        {{ errors.agn_mission[0] }}
                    </p>
                    
                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.agn_mission"
                            color="blue"
                            icon="fa-solid fa-arrows-rotate"
                        /> {{ autosave_loading.agn_mission }}

                        <font-awesome-icon v-if="autosave.agn_mission"
                            color="blue"
                            icon="fa-solid fa-floppy-disk"
                        /> {{ autosave.agn_mission }}
                    </p>
                </div>
                <div class="mb-8"></div>
            </div>
            <!-- D. Functional Interface Chart -->
            <div
                class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Agency and its Environment (Functional Interface Chart)
                </p>
                <hr class="title-hr ml-5" style="height: 3px !important;"/>
                <p class="note-lbl mt-5 ml-5">
                    Illustrate the agency and its clientele, stakeholders,
                    beneficiaries, and other organizations/institutions whether
                    in government , private or non-government institutions that
                    greatly help/contribute in the attainment of the agency’s
                    MFOs.
                </p>
                <div class="mt-4 mx-5">
                    <FileUpload
                        ref="img_file"
                        class="bg-transparent overflow-hidden"
                        :disabled="isDisabled"
                        :initial-value="file_func_chart"
                        @file-selected="handleFileSelected"
                        @error-message="error_msg"
                        @clear-error="clearErrorChart"
                        @mouseleave="
                            checkAndSaveDraft('mandate', 'file_func_chart')
                        "
                    />
                    <p
                        v-if="errors.file_func_chart"
                        class="text-red-500 text-sm text-error"
                    >
                        {{ errors.file_func_chart[0] }}
                    </p>

                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.file_func_chart"
                            color="blue"
                            icon="fa-solid fa-arrows-rotate"
                        /> {{ autosave_loading.file_func_chart }}

                        <font-awesome-icon v-if="autosave.file_func_chart"
                            color="blue"
                            icon="fa-solid fa-floppy-disk"
                        /> {{ autosave.file_func_chart }}
                    </p>
                </div>
                <div class="mb-8"></div>
            </div>
            <div class="flex flex-row justify-end mt-12">
                <div class="flex flex-row gap-3">
                    <button
                        type="button"
                        class="disabled:cursor-not-allowed inline-flex items-center px-10 py-3 bg-white border border-black rounded-lg font-semibold text-sm text-black capitalize hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150"
                        @click="saveVisionMission"
                        :disabled="isDisabled"
                        :class="{ 'cursor-not-allowed': isDisabled }"
                    >
                        Save
                    </button>
                </div>
            </div>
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
        </form>
    </div>
</template>

<script>
import { inject } from "vue";
import disableMixin from "../mixin/disableFormMixin.js";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import FileUpload from "../FileUpload.vue";
import axios from "axios";
import Swal from "sweetalert2";
import { mapGetters, mapState, mapActions } from "vuex";
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        FileUpload,
    },
    mixins: [disableMixin],
    props: ["data", "errors", "title"],

    data() {
        return {
            form: this.initializeForm(),
            file_fic: null,
            file_func_chart: "",
            errors: {},
            enable_autosave: true,
            autosave: {}, //Successfully saved draft as of current date & time
            autosave_loading: {}, //Saving label
            //selected agency
            initialAgencyID: 0,
            isLoading: true,
            start: 0,
            end: 0,

            //Initial Values for auto save comparison later on
            initialField: {
                agn_legal_basis: "",
                agn_functions: "",
                agn_vision: "",
                agn_mission: "",
                file_func_chart: "",
            },
            revNo: 0,
            statusStage: '',
        };
    },
    computed: {
        //listen to year changes from the side menu
        ...mapGetters("year", ["startYear", "endYear"]),
        ...mapGetters("agency", ["agencyID"]),
        ...mapState('revision_data', ['revisions', 'latRevNo','isspStatus']),
        ...mapState("sel_version", ["selectedVersion"]),
    },
    methods: {
        handleRevisionsUpdate(newRevisions) {
            // Handle the updated revisions data here
            // console.log("Handling revisions update:", newRevisions);
            // console.log("Handling revision number:", this.revNo);

            if (newRevisions && typeof newRevisions === "object") {
                const firstKey = Object.keys(newRevisions)[0];
                const revisionsArray = newRevisions[firstKey]; // Get the corresponding array

                const fieldMappings = {
                    "agn_mndt_legal": "agn_legal_basis",
                    "agn_mndt_func": "agn_functions",
                    "agn_vision": "agn_vision",
                    "agn_mission": "agn_mission",
                    "agn_func_chart": "file_func_chart",
                };

                revisionsArray.forEach(revision => {
                    // Directly get the corresponding field
                    const targetField = fieldMappings[revision.log_mod_field];

                
                    console.log(targetField, revision.log_old_value, revision.log_new_value);
                    if (targetField) { // Ensure mapping exists
                        if(targetField == 'file_func_chart'){
                            this.file_func_chart = (this.revNo == 0)
                                ?  revision.log_old_value
                                :  revision.log_new_value;
                        }else{
                            this.form[targetField] = (this.revNo == 0) 
                                ? revision.log_old_value  // If revNo is 0, use old value
                                : revision.log_new_value; // Otherwise, use new value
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
            this.file_fic = file; // Store the selected file in the parent component
        },
        //Save Agency Profile Information
        async saveVisionMission() {
            try {
                this.isLoading = true;
                const formData = new FormData();

                // Append additional fields from frmAgency object
                for (const key in this.form) {
                    formData.append(key, this.form[key]);
                }
                let agency =
                    this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
                formData.append("agencyID", agency);
                formData.append(
                    "file_func_chart",
                    this.file_fic === undefined ||
                        this.file_fic === null ||
                        this.file_fic === ""
                        ? ""
                        : this.file_fic
                );
                formData.append("verifyStartYear", this.start);
                formData.append("verifyEndYear", this.end);
                const response = await axios.post(
                    "/store-vision-mission",
                    formData,
                    {
                        headers: {
                            "X-CSRF-TOKEN": this.getCSRFToken(),
                        },
                    }
                );
                // console.log(response.data);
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
                        title: "Agency Mandate saved successfully.",
                        confirmButtonColor: "#0c6bcb",
                    }).then(() => {
                        this.getVisionMission();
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
            if (this.form[field]) {
                // Clear error for a specific field
                this.errors[field] = null;
            } else {
                // If the field is empty, show the error message again
                this.errors[field] = ["This field is required."];
            }
        },
        error_msg(value) {
            if (value == true) {
                this.errors.file_func_chart = ["This field is required."];
            } else {
                this.errors.file_func_chart = [""];
            }
        },
        clearErrorChart() {
            if (
                this.file_fic instanceof File &&
                this.file_fic.type.startsWith("image/")
            ) {
                // Valid image file
                this.errors.file_func_chart = [""];
            } else {
                // Not a valid image file
                this.error_msg();
            }
        },
        callDeleteImage() {
            // Call deleteImage() from the imported component FileUpload.vue
            this.$refs.img_file.deleteImage();
        },
        //call autosave data per field
        checkAndSaveDraft(module, field) {

            if(this.statusStage == 2 || this.statusStage == 5){
                return;
            }

            if(this.file_fic){
                this.enable_autosave = true;
                this.errors.file_func_chart = [""];
            }
            
            // else{
            //     this.enable_autosave = false;
            // }

            // Check if the value has changed
            const newValue =
                field == "file_func_chart" ? this.file_fic : this.form[field];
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
            if(this.enable_autosave){
                this.autosave_loading = { ...this.autosave_loading, [field] : 'Saving...'};
                this.autosave = { ...this.autosave, [field] : ''};
            }
            
            let agencyID =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            const formData = new FormData();
            formData.append("agencyID", agencyID);
            formData.append("module", module);
            formData.append("field", field);
            formData.append("start", this.start);
            formData.append("end", this.end);

            if (field == "file_func_chart") {
                formData.append(
                    "file_func_chart",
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
                this.handleAutoSave(field);
            }

            
            //Set the initial value to the latest one
            this.initialField[field] =
                field == "file_func_chart" ? updatedValue : this.form[field];
        },
        handleAutoSave(field) {
              // display saved label and hide loading label
              setTimeout(() => {
                    // this.autosave_message = response.data;
                    this.autosave_loading = { ...this.autosave_loading, [field] : ''};
                    this.autosave = { ...this.autosave, [field] : 'Saved.'};
                }, 3000);

                // hide saved label
                setTimeout(() => {
                    // this.autosave = false;
                    this.autosave = { ...this.autosave, [field] : ''};
                }, 7000);
        },
        async getVisionMission() {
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
                    "/get-vision-mission/" +
                        this.start +
                        "/" +
                        this.end +
                        "/" +
                        agency
                );
                this.$page.props.agency_profile2 = response.data;
                this.updateForm(); // Update the form with the fetched data
            } catch (error) {
                console.error(
                    "There was a problem with the fetch operation:",
                    error
                );
            } finally {
                this.isLoading = false;
            }
        },
        initializeForm() {
            // Initialize form with default values or with values from agency_profile2
            this.isLoading = false;
            return {
                agn_legal_basis:
                    this.$page.props.agency_profile2 &&
                    this.$page.props.agency_profile2.agn_mndt_legal
                        ? this.$page.props.agency_profile2.agn_mndt_legal
                        : "",
                agn_functions:
                    this.$page.props.agency_profile2 &&
                    this.$page.props.agency_profile2.agn_mndt_func
                        ? this.$page.props.agency_profile2.agn_mndt_func
                        : "",
                agn_vision:
                    this.$page.props.agency_profile2 &&
                    this.$page.props.agency_profile2.agn_vision
                        ? this.$page.props.agency_profile2.agn_vision
                        : "",
                agn_mission:
                    this.$page.props.agency_profile2 &&
                    this.$page.props.agency_profile2.agn_mission
                        ? this.$page.props.agency_profile2.agn_mission
                        : "",
            };
        },
        updateForm() {
            // Update form and file_func_chart with the new data
            this.form = this.initializeForm();
            this.file_func_chart =
                this.$page.props.agency_profile2 &&
                this.$page.props.agency_profile2.agn_func_chart
                    ? this.$page.props.agency_profile2.agn_func_chart
                    : "";
            this.initialValues();
        },
        initialValues() {
            this.initialField = {
                agn_legal_basis: this.form.agn_legal_basis,
                agn_functions: this.form.agn_functions,
                agn_vision: this.form.agn_vision,
                agn_mission: this.form.agn_mission,
                file_func_chart: this.file_func_chart,
            };
        },
        getSelAgency() {
            const globalStateAgency = inject("globalStateAgency");
            this.initialAgencyID = globalStateAgency.globalAgencyID;
        },
        getSelCY() {
            const globalState = inject("globalState");
            this.startCY = globalState.globalStartCY;
            this.endCY = globalState.globalEndCY;
        },
        //function to be call if agency changes
        checkYears() {
            this.getVisionMission();
            //validation to check for editable fields
            const agency =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            this.fetchUserData(agency, this.start, this.end);
            this.errors = {};
        },
        checkAgency() {
            this.getVisionMission();
            //validation to check for editable fields
            const agency =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            this.fetchUserData(agency, this.start, this.end);
            this.errors = {};
        },
    },
    mounted() {
        this.getSelCY();
        this.getSelAgency();
        this.getVisionMission();
        // If there's an initial value, set it to the file property
        if (this.file_func_chart) {
            this.file_fic = this.file_func_chart;
        }
        this.statusStage = this.isspStatus;
    },
    watch: {
        startYear: "checkYears",
        endYear: "checkYears",
        agencyID: "checkAgency",
        // apply past revisions data
        revisions(newRevisions) {
            this.handleRevisionsUpdate(newRevisions);
        },
        // get selected revision number
        selectedVersion(newValue) {
            this.revNo = newValue;
        },
        // isspStatus(newValue) {
        //     console.log("🚀 ~ isspStatus ~ newValue:", newValue)
        //     this.statusStage = newValue;
        // },
    },
};
</script>
