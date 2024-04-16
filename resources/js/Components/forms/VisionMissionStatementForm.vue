<template>
    <!-- flash message -->
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <!-- form -->
        <form @submit.prevent="submit">
            <!-- A. Mandate -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Mandate
                    <hr class="title-hr" />
                </p>
                <p class="note-lbl mt-5 ml-5">
                    State the legal basis for the creation of the organization and should likewise describe the major functions as indicated/mandated in the legal basis.
                </p>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text">Legal Basis
                        &nbsp;<span class="text-red-500">*</span></span>
                    <TextAreaInput id="legal_basis" type="text" class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                        required v-model="form.legal_basis" />
                </div>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text">Functions
                        &nbsp;<span class="text-red-500">*</span></span>
                    <TextAreaInput id="md_functions" rows="4" type="text" class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                        required v-model="form.md_functions" />
                </div>
                <div class="mb-8"></div>
            </div>
            <!-- B. Vision Statement -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Vision Statement
                    <hr class="title-hr" />
                </p>
                <p class="note-lbl mt-5 ml-5">
                    State the wishful projection of the organization into the future; a statement of what your organization wants to become; an intuitive picture of an end state.
                </p>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text">Vision Statement
                        &nbsp;<span class="text-red-500">*</span></span>
                    <TextAreaInput id="vision_statement" rows="4" type="text" class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                        required v-model="form.vision_statement" />
                </div>
                <div class="mb-8"></div>
            </div>
            <!-- C. Mission Statement -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Mission Statement
                    <hr class="title-hr" />
                </p>
                <p class="note-lbl mt-5 ml-5">
                    State the organization’s scope and operations that assert its basic purpose, specify its principal products/services that set it apart/distinguish it from others.
                </p>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text">Mission Statement
                        &nbsp;<span class="text-red-500">*</span></span>
                    <TextAreaInput id="mission_statement" rows="4" type="text" class="mt-1 block w-full border-1 border-gray-400 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                        required v-model="form.mission_statement" />
                </div>
                <div class="mb-8"></div>
            </div>
            <div class="flex flex-row justify-end mt-12">
                <div class="flex flex-row gap-3">
                    <button type="button"
                        class="inline-flex items-center px-10 py-3 bg-container border border-black rounded-lg font-semibold text-sm text-black capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150" 
                        @click=" cancel(); ">
                        Cancel
                    </button>
                    <button type="submit"
                        class="inline-flex items-center px-10 py-3 bg-white border border-black rounded-lg font-semibold text-sm text-black capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150"
                        wire:click.prevent="saveVisionMission()" 
                        @click=" saveVisionMission(form); ">
                        Save
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
import { reactive } from "vue";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import axios from "axios";
import { quillEditor } from 'vue-quill-editor';
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        quillEditor,
    },
    props: ["data", "errors", "title"],

    data() {
        return {
            formData: [],
            form: {
                legal_basis: null,
                functions: null,
                mission: null,
                vision: null,
            },
            successCount: 0,
        };
    },
    setup() {
        const major = reactive([{ majorDescription: "" }]);
        const addRow = () => {
            major.push({ majorDescription: "" });
        };
        const removeRow1 = (index) => {
            if (major.length > 1) {
                major.splice(index, 1);
            }
        };
        return {
            major,
            addRow,
            removeRow1,
        };
    },

    methods: {
        reset: function () {
            this.form = {
                legal_basis: null,
                functions: null,
                mission: null,
                vision: null,
            };
        },

        getVisMission: function () {
            axios
                .get("http://127.0.0.1:8000/get-vis-mission")
                .then((res) => {
                    this.formData = res.data;
                    console.log(this.formData);
                    console.log(res.data);
                })
                .catch((error) => {
                    console.error(
                        "Error fetching vision and mission data:",
                        error
                    );
                });
        },

        save: function (data) {
            axios
                .post("/store-org", data)
                .then((res) => {
                    this.form = { ...data };
                    this.successCount++; // Increment success counter
                    this.checkSuccess(); // Check if both operations are successful
                    this.reset(); // Reset form data
                })
                .catch((err) => {
                    console.error("Error saving form data:", err);
                });
        },

        reset2: function () {
            this.major.splice(0, this.major.length); // Clear the 'major' reactive variable
            this.major.push({ majorDescription: "" }); // Add an empty description
        },

        save2: function (setup) {
            let test = { setup };
            this.$inertia.post("/store-major", test, {
                onSuccess: () => {
                    this.successCount++; // Increment success counter
                    this.checkSuccess(); // Check if both operations are successful
                    this.reset2(); // Reset major data
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },

        checkSuccess: function () {
            if (this.successCount === 2) { // Check if both save and save2 are successful
                // Wait for scrolling to complete before displaying the message
                setTimeout(() => {
                    // Set flash message for success
                    this.$page.props.flash.message = "Successfully added!";
                    // Clear flash message after 3 seconds
                    setTimeout(() => {
                        this.$page.props.flash.message = '';
                    }, 7000);
                    this.successCount = 0; // Reset success counter
                }, 500); // Adjust the delay as needed
            }
        }

    },
};
</script>
