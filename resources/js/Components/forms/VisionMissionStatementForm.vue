<template>
    <!-- flash message -->
    <div class="mx-5 p-5 text-gray-700 bg-content border-content" v-if="$page.props.agency_profile2 !== undefined">
        <!-- form -->
        <form @submit.prevent="submit">
            <!-- A. Mandate -->
            <div class="mt-10 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">Mandate</p>
                <hr class="title-hr ml-5" />
                <p class="note-lbl mt-5 ml-5">
                    State the legal basis for the creation of the organization
                    and should likewise describe the major functions as
                    indicated/mandated in the legal basis.
                </p>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text">Legal Basis &nbsp;</span>
                    <TextAreaInput id="agn_legal_basis" type="text" rows="4"
                        class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md"
                        required v-model="form.agn_legal_basis" @input="clearError('agn_legal_basis')"
                        :readonly="isDisabled" :class="{ 'cursor-not-allowed': isDisabled }"
                        @blur="checkAndSaveDraft('mandate', 'agn_legal_basis')" />
                    <p v-if="errors.agn_legal_basis" class="text-red-500 text-sm text-error">
                        {{ errors.agn_legal_basis[0] }}
                    </p>

                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.agn_legal_basis" color="blue"
                            icon="fa-solid fa-arrows-rotate" /> {{ autosave_loading.agn_legal_basis }}

                        <font-awesome-icon v-if="autosave.agn_legal_basis" color="blue"
                            icon="fa-solid fa-floppy-disk" /> {{ autosave.agn_legal_basis }}
                    </p>
                </div>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text">Functions &nbsp;</span>
                    <TextAreaInput id="agn_functions" rows="4" type="text"
                        class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md"
                        required v-model="form.agn_functions" @input="clearError('agn_functions')"
                        :readonly="isDisabled" :class="{ 'cursor-not-allowed': isDisabled }"
                        @blur="checkAndSaveDraft('mandate', 'agn_functions')" />
                    <p v-if="errors.agn_functions" class="text-red-500 text-sm text-error">
                        {{ errors.agn_functions[0] }}
                    </p>

                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.agn_functions" color="blue"
                            icon="fa-solid fa-arrows-rotate" /> {{ autosave_loading.agn_functions }}

                        <font-awesome-icon v-if="autosave.agn_functions" color="blue" icon="fa-solid fa-floppy-disk" />
                        {{ autosave.agn_functions }}
                    </p>

                </div>
                <div class="mb-8"></div>
            </div>
            <!-- B. Vision Statement -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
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
                    <span class="flex flex-row label-text">Vision Statement &nbsp;</span>
                    <TextAreaInput id="agn_vision" rows="4" type="text"
                        class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md"
                        required v-model="form.agn_vision" @input="clearError('agn_vision')" :readonly="isDisabled"
                        :class="{ 'cursor-not-allowed': isDisabled }"
                        @blur="checkAndSaveDraft('mandate', 'agn_vision')" />
                    <p v-if="errors.agn_vision" class="text-red-500 text-sm text-error">
                        {{ errors.agn_vision[0] }}
                    </p>

                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.agn_vision" color="blue"
                            icon="fa-solid fa-arrows-rotate" /> {{ autosave_loading.agn_vision }}

                        <font-awesome-icon v-if="autosave.agn_vision" color="blue" icon="fa-solid fa-floppy-disk" /> {{
                            autosave.agn_vision }}
                    </p>
                </div>
                <div class="mb-8"></div>
            </div>
            <!-- C. Mission Statement -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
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
                    <span class="flex flex-row label-text">Mission Statement &nbsp;</span>
                    <TextAreaInput id="agn_mission" rows="4" type="text"
                        class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md"
                        required v-model="form.agn_mission" @input="clearError('agn_mission')" :readonly="isDisabled"
                        :class="{ 'cursor-not-allowed': isDisabled }"
                        @blur="checkAndSaveDraft('mandate', 'agn_mission')" />
                    <p v-if="errors.agn_mission" class="text-red-500 text-sm text-error">
                        {{ errors.agn_mission[0] }}
                    </p>

                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.agn_mission" color="blue"
                            icon="fa-solid fa-arrows-rotate" /> {{ autosave_loading.agn_mission }}

                        <font-awesome-icon v-if="autosave.agn_mission" color="blue" icon="fa-solid fa-floppy-disk" /> {{
                            autosave.agn_mission }}
                    </p>
                </div>
                <div class="mb-8"></div>
            </div>
            <!-- D. Functional Interface Chart -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Agency and its Environment (Functional Interface Chart)
                </p>
                <hr class="title-hr ml-5" style="height: 3px !important;" />
                <p class="note-lbl mt-5 ml-5">
                    Illustrate the agency and its clientele, stakeholders,
                    beneficiaries, and other organizations/institutions whether
                    in government , private or non-government institutions that
                    greatly help/contribute in the attainment of the agency’s
                    MFOs.
                </p>
                <div class="mt-4 mx-5">
                    <FileUpload ref="img_file" class="bg-transparent overflow-hidden" :disabled="isDisabled"
                        :initial-value="file_func_chart" @file-selected="handleFileSelected" @error-message="error_msg"
                        @clear-error="clearErrorChart" @mouseleave="
                            checkAndSaveDraft('mandate', 'file_func_chart')
                            " />
                    <p v-if="errors.file_func_chart" class="text-red-500 text-sm text-error">
                        {{ errors.file_func_chart[0] }}
                    </p>

                    <p class="text-gray-500 font-semibold text-sm mt-1">
                        <font-awesome-icon v-if="autosave_loading.file_func_chart" color="blue"
                            icon="fa-solid fa-arrows-rotate" /> {{ autosave_loading.file_func_chart }}

                        <font-awesome-icon v-if="autosave.file_func_chart" color="blue"
                            icon="fa-solid fa-floppy-disk" /> {{ autosave.file_func_chart }}
                    </p>
                </div>
                <div class="mb-8"></div>
            </div>

            <!-- E. Organizational Outcome -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <div class="flex items-center justify-between">
                    <!-- Title -->
                    <p class="font-bold text-black card-title mt-5 ml-5">
                        Organizational Outcome
                    </p>

                    <!-- Add New Button -->
                    <div class="flex items-center">
                        <button type="button" @click="openOrgOutcomeModal(true)" :disabled="isDisabled"
                            :class="{ 'cursor-not-allowed': isDisabled }"
                            class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto">
                            <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                        </button>
                    </div>
                </div>

                <hr class="title-hr ml-5" style="margin-top:-6px" />

                <p class="note-lbl mt-5 ml-5">
                    State the organization’s scope and operations that assert its basic purpose, specify its principal
                    products/services that set it apart/distinguish it from others.
                </p>

                <!-- Table -->
                <div class="m-4 max-h-[500px] overflow-y-auto" v-infinite-scroll="orgOutcomeTable.loadMore">
                    <table class="w-full border-2 border-collapse border-gray-300 mt-6">
                        <thead class="border bg-container">
                            <tr class="border mx-5 p-3 text-white">
                                <td class="mx-5 py-2 pl-5 border-r-2 border-white thead-title text-left">
                                    <div class="flex items-center justify-left">
                                        <div class="flex flex-col gap-0 mr-1" style="cursor:default"
                                            @click="orgOutcomeTable.sortColumn('org_scope')">
                                            <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                            <span class="hover:text-gray-500">▼</span>
                                        </div>
                                        <div class="text-left">Office</div>
                                    </div>
                                </td>
                                <td class="mx-5 py-2 border-r-2 border-white thead-title text-center">
                                    Outcome
                                </td>
                                <td class="mx-5 py-2 border-r-2 border-white thead-title text-center">
                                    Information
                                </td>
                            </tr>
                        </thead>

                        <!-- Table Body -->
                        <template v-if="orgOutcomeTable.data.value.length > 0">
                            <tbody class="text-sm">
                                <tr v-for="row in orgOutcomeTable.data.value" :key="row.org_outcome_id"
                                    @click="editOrgOutcome(row.org_outcome_id, row.outcome_title, row.outcome_body)"
                                    class="border mx-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200 italic">

                                    <td class="border px-4 py-2 align-text-top">
                                        {{ row.ofc_name ?? '—' }}
                                    </td>
                                    <td class="border px-4 py-2 align-text-top">
                                        {{ row.outcome_title || '[No Title]' }}
                                    </td>
                                    <td class="border px-4 py-2 align-text-top">
                                        {{ stripHtml(row.outcome_body) || '[No Body]' }}
                                    </td>
                                </tr>
                            </tbody>

                        </template>

                        <!-- Loading -->
                        <template
                            v-else-if="orgOutcomeTable.checker.value == true && orgOutcomeTable.loading_stat.value != ''">
                            <tr>
                                <td colspan="2"
                                    class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                    Loading data...
                                </td>
                            </tr>
                        </template>

                        <!-- No Data -->
                        <template v-else-if="orgOutcomeTable.checker.value == false">
                            <tr>
                                <td colspan="3"
                                    class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                    No data to display.
                                </td>

                            </tr>
                        </template>
                    </table>
                </div>
                <div class="mb-6"></div>
            </div>

            <!-- Modal -->
            <div v-if="isOrgOutcomeModalOpen"
                class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                <div class="bg-white p-8 rounded shadow-md w-1/2">
                    <h2 class="text-xl font-bold mb-4">Add New Organizational Outcome</h2>
                    <!-- Form fields go here -->
                    <form>
                        <!-- Organizational Outcome Dropdown -->
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Organizational Outcome</span>
                            <p class="note-lbl mt-2">
                                Select the organizational outcome that you wish to add.
                            </p>
                            <select v-model="orgOutcome" id="orgOutcome"
                                class="mt-1 block w-full border-1 border-gray-400 rounded-md">
                                <option v-for="option in orgOutcomeOptions" :key="option.value" :value="option.value">
                                    {{ option.label }}
                                </option>
                            </select>
                            <p v-if="errors.orgOutcome" class="text-red-500 text-sm text-error">{{ errors.orgOutcome[0]
                            }}</p>
                        </div>

                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Informations</span>
                            <p class="note-lbl mt-2">
                                Describe your outcome.
                            </p>
                            <TextEditor v-model="orgOutcomeInfo" @update:modelValue="getValue" class="w-full"
                                :readonly="isDisabled" id="textEditororgOutcomeInfo"
                                :key="isOrgOutcomeModalOpen ? 'open' : 'closed'"
                                @mouseleave="checkAndSaveDraft('orgOutcome', 'orgOutcomeInfo', '')" />
                            <p v-if="errors.orgOutcomeInfo" class="text-red-500 text-sm mt-1 text-error">{{
                                errors.orgOutcomeInfo[0]
                            }}</p>
                        </div>


                        <div class="mt-8 flex justify-end">
                            <button type="button" class="px-4 py-2 bg-blue-500 text-white rounded"
                                @click="saveOrgOutcome">
                                Save
                            </button>
                            <button type="button" class="ml-4 px-4 py-2 bg-red-500 text-white rounded"
                                @click="openOrgOutcomeModal(false)">
                                Close
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="flex flex-row justify-end mt-12">
                <div class="flex flex-row gap-3">
                    <button type="button"
                        class="disabled:cursor-not-allowed inline-flex items-center px-10 py-3 bg-white border border-black rounded-lg font-semibold text-sm text-black capitalize hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150"
                        @click="saveVisionMission" :disabled="isDisabled" :class="{ 'cursor-not-allowed': isDisabled }">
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
import TextInput from "../TextInput.vue";
import TextEditor from "../TextEditor.vue";
import FileUpload from "../FileUpload.vue";
import axios from "axios";
import Swal from "sweetalert2";
import { mapGetters, mapState } from 'vuex';
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        FileUpload,
        TextEditor,
    },
    mixins: [disableMixin],
    props: ["data", "errors", "title"],

    data() {
        return {
            orgOutcomeOptions: [
                { value: '', label: 'Select Outcome' },
                { value: 'Strategic Science and Technology (S&T) Program', label: 'Strategic Science and Technology (S&T) Program' },
                { value: 'S&T Program for Regional and Countryside Development', label: 'S&T Program for Regional and Countryside Development' },
            ],
            orgOutcome: '',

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
            isOrgOutcomeModalOpen: false,

            // Define the new fields for organizational outcome modal
            orgOutcome: '', // Text field for organizational outcome
            orgOutcomeInfo: '', // Text area for critical management/operating systems
            ictUse: [{ problem: '', intended: '' }], // Array for multiple ICT use cases, each having problem and intended ICT solution


            orgOutcomeTable: {
                data: {
                    value: []  // Array of organizational outcomes
                },
                checker: {
                    value: false  // Flag to show "No record found"
                },
                loading_stat: {
                    value: false  // Flag for loading state
                },
                sortColumn(column) {
                    // Optional: sort logic
                    console.log("Sorting by:", column);
                },
                loadMore() {
                    // Optional: pagination logic
                    console.log("Loading more...");
                }
            },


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
            revisionsCopy: [],
        };
    },
    computed: {
        //listen to year changes from the side menu
        ...mapGetters("year", ["startYear", "endYear"]),
        ...mapGetters("agency", ["agencyID"]),
        // listen to changes in revision data and revision number
        ...mapGetters('revision_data', ['allRevisions', 'revisions', 'isspStatus', 'latRevNo']),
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

                    if (targetField) { // Ensure mapping exists
                        if (targetField == 'file_func_chart') {
                            this.file_func_chart = revision.log_new_value;
                        } else {
                            this.form[targetField] = revision.log_new_value; // Otherwise, use new value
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

            if (this.statusStage == 2 || this.statusStage == 5) {
                return;
            }

            if (this.file_fic) {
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

        getValue(newValue) {
            console.log('Editor value updated:', newValue);
        },

        checkAndSaveDraft(module, field, value) {
        if (field === 'file_org_chart' && this.errors.file_org_chart?.[0]) {
            return;
        }


            // Logic for auto-saving the draft, or perform actions when the user leaves the editor
            console.log('Checking and saving draft:', module, field, value);
        },

        openOrgOutcomeModal(isOpen) {
            console.log("Modal opened:", isOpen);
            this.isOrgOutcomeModalOpen = isOpen;

            // If closing the modal, reset the form fields
            if (!isOpen) {
                this.resetForm();
            }
        },

        // Add a new method to reset form fields
        resetForm() {
            this.orgOutcome = ''; // Reset the organizational outcome text field
            this.orgOutcomeInfo = ''; // Reset the outcome body
            this.ictUse = [{ problem: '', intended: '' }]; // Reset the ICT use array with one empty item
        },

        editOrgOutcome(id, scope, services) {
            console.log("Editing row", id, scope, services);
        },

        fetchData() {
            this.orgOutcomeTable.loading_stat.value = true;

            // Use Promise.all to wait for both requests
            Promise.all([
                axios.get('/org-outcome'),
                axios.get('/office-name')
            ])
                .then(([orgOutcomeResponse, officeNameResponse]) => {
                    // Log the fetched data to verify it
                    console.log('Fetched Org Outcome Data:', orgOutcomeResponse.data);
                    console.log('Fetched Office Names:', officeNameResponse.data);

                    // Assign the fetched data to the component state
                    this.orgOutcomeTable.data.value = orgOutcomeResponse.data.data; // Org Outcome Data
                    this.officeNames = officeNameResponse.data.data; // Office Names

                    // You can now merge or manipulate the data if necessary
                    // Example: You can match `ofc_name` with the `orgOutcomeTable` data
                    this.mergeOfficeNamesWithOutcomes();

                    // Set the checker to true once both requests are complete
                    this.orgOutcomeTable.checker.value = true;
                })
                .catch((error) => {
                    console.error('Error fetching data:', error);
                })
                .finally(() => {
                    this.orgOutcomeTable.loading_stat.value = false;
                });
        },

        // Optional: Method to merge or manipulate data if needed
        mergeOfficeNamesWithOutcomes() {
            if (this.officeNames.length > 0) {
                // Get the first office name (assuming there's only one)
                const officeName = this.officeNames[0].ofc_name;

                // Directly assign the office name to every row in the outcome data
                this.orgOutcomeTable.data.value.forEach(row => {
                    row.ofc_name = officeName;  // Assign the office name directly to each row
                });
            }

            console.log('Merged Org Outcomes with Office Names:', this.orgOutcomeTable.data.value);
        },





        async saveOrgOutcome() {
            try {
                const formData = new FormData();

                formData.append('outcome_title', this.orgOutcome); // Map to outcome_title
                formData.append('outcome_body', this.stripPTags(this.orgOutcomeInfo)); // Map to outcome_body

                // Send the data to the Laravel backend
                const response = await axios.post('/store-org-outcome', formData, {
                    headers: {
                        "X-CSRF-TOKEN": this.getCSRFToken(), // CSRF token for security
                    }
                });

                // Handle the response from the backend
                if (response.data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Organizational Outcome saved successfully!',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.fetchOrgOutcomes(); // Reload the table data if necessary
                        this.openOrgOutcomeModal(false); // Close the modal
                    });
                } else {
                    // Handle failure, possibly validation errors
                    this.errors = response.data.errors || {};
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'There was an issue saving the outcome.',
                    });
                }
            } catch (error) {
                console.error('Error saving outcome:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was an error while saving.',
                });
            } finally {
                this.isLoading = false;
            }
        },

        stripPTags(html) {
            // Remove wrapping <p> tags
            return html.replace(/^<p[^>]*>/i, '').replace(/<\/p>$/i, '');
        },

        async saveAsDraft(module, field, updatedValue) {

            // display saving label
            if (this.enable_autosave) {
                this.autosave_loading = { ...this.autosave_loading, [field]: 'Saving...' };
                this.autosave = { ...this.autosave, [field]: '' };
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

            if (this.enable_autosave) {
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
                this.autosave_loading = { ...this.autosave_loading, [field]: '' };
                this.autosave = { ...this.autosave, [field]: 'Saved.' };
            }, 3000);

            // hide saved label
            setTimeout(() => {
                // this.autosave = false;
                this.autosave = { ...this.autosave, [field]: '' };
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
        stripHtml(html) {
            if (!html) return '';

            // Step 1: Replace <br> and closing paragraph/div tags with a space.
            // This preserves the separation between blocks of text.
            let text = html.replace(/<br\s*\/?>/gi, ' ');
            text = text.replace(/<\/p>|<\/div>/gi, ' ');

            // Step 2: Now, remove all remaining HTML tags.
            text = text.replace(/<[^>]+>/g, '');

            // Step 3: Replace non-breaking spaces with regular spaces and clean up multiple spaces.
            text = text.replace(/&nbsp;/gi, ' ');
            text = text.replace(/\s+/g, ' ').trim();

            return text;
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
        this.fetchData();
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
        allRevisions(data) {
            this.revisionsCopy = data;
            // console.log("🚀 ~ allRevisions ~ this.revisionsCopy:", this.revisionsCopy)
        },
    },
};
</script>
