<template>
    <!-- flash message -->
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert" v-if="$page.props.flash.message">
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ $page.props.flash.message }}
                    </p>
                </div>
            </div>
        </div>

        <!-- form -->
        <form @submit.prevent="submit">

            <!-- a.1 mandate -->
            <p class="font-bold bg-blue-700 text-white indent-3.5 py-3.5 px-3.5 mx-5 rounded-t-md">
                A.1. MANDATE
            </p>
            <div class="border-2 border-dotted mx-5 bg-gray-400">
                <i>
                    <p class="text-justify bg-gray-300 text-sm px-3.5 py-3.5">
                        Fill-in Instructions: <br />
                        - State the legal basis for the creation of the
                        organization and should likewise describe the major as
                        indicated/mandated in the legal basis.<br />
                        - Illustrate the agency and its linkages with its
                        clientele, stakeholders, beneficiaries and other
                        organizations/institutions whether in goverment, private
                        or non-government institutions that greatly
                        help/contribute in the attainment of the agency's MFOs.
                    </p>
                </i>
            </div>

            <div class="border-b-2 border-x-2 border-gray-300 pb-10 pt-5 mx-5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                
                <!-- legal basis -->
                <div class="mt-2 mx-5">
                    <span class="flex flex-row gap-2">
                        <InputLabel for="legal_basis" value="Legal Basis" />
                        <span class="text-red-700">*</span>
                    </span>
                    <TextAreaInput id="legal_basis" type="text" class="mt-1 block w-full border-1 border-gray-300 bg-white"
                        required v-model="form.legal_basis" />
                </div>

                <!-- functions -->
                <div class="mt-2 mx-5">
                    <span class="flex flex-row gap-2">
                        <InputLabel for="functions" value="Functions" />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextAreaInput id="functions" type="text" class="mt-1 block w-full border-1 border-gray-300 bg-white"
                        required v-model="form.functions" />
                </div>
            </div>

            <!-- a.2 vision -->
            <div class="mt-7 mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">
                    A.2. VISION
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <i>
                        <p class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5">
                            Fill-in Instructions: <br />
                            - State the wishful projection of the organizatin
                            into the future; a statement of what your
                            organization wants to become; an intuitive picture
                            of an end state.
                        </p>
                    </i>
                </div>
                <div class="border-b-2 border-x-2 border-gray-300 pt-5 pb-10 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                    <span class="flex flex-row gap-2 mt-2 mx-5">
                        <InputLabel for="vision" value="Vision Statement" />
                        <span class="text-red-700">*</span>
                    </span>

                    <div class="mt-2 mx-5">
                        <TextAreaInput id="vision" type="text" class="mt-1 block w-full border-1 border-gray-300 bg-white"
                            required v-model="form.vision" />
                    </div>
                </div>
            </div>

            <!-- a.3 mission -->
            <div class="mt-7 mx-5 mb-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">
                    A.3. MISSION
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <i>
                        <p class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5">
                            Fill-in Instructions: <br />
                            - State the organization's scope and operations that
                            assert its basic purpose, specify its principal
                            products/services that set it apart/distinguish it
                            from others.
                        </p>
                    </i>
                </div>
                <div class="border-b-2 border-x-2 pt-5 border-gray-300 pb-10 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                    <span class="flex flex-row gap-2 mt-2 ml-5">
                        <InputLabel for="mission" value="Mission Statement" />
                        <span class="text-red-700">*</span>
                    </span>
                    <div class="mt-2 mx-5">
                        <TextAreaInput id="mission" type="text" class="mt-1 block w-full border-1 border-gray-300 bg-white"
                            required v-model="form.mission" />
                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    </div>
                </div>
            </div>

            <!-- a.4 major final input -->
            <div class="mt-7 mx-5 mb-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">
                    A.4. Major Final Input
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <i>
                        <p class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5">
                            Fill-in Instructions: <br />
                            - Enumerate the MFOs as prescribed in the
                            Organizational Perfomance Indicator Framework
                            (OPIF). An MFO is a good or service that a
                            department/agency is mandated to deliver to external
                            through the implementation of programs, activities,
                            and projects. Emphasis should be on the MFOs that
                            are aligned with the Philippines Development Plan's
                            Key Result Areas and the critical indicators and
                            results presented in the PDP Result Matrices.
                        </p>
                    </i>
                </div>
                <div class="border-b-2 border-x-2 pt-5 border-gray-300 pb-10 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                    <span class="flex flex-row gap-2 mt-2 ml-5">
                        <InputLabel for="majorDescription" value="Major Final Input" />
                        <span class="text-red-700">*</span>
                    </span>
                    <div v-for="(item, index) in major" :key="item" class="flex justify-between">
                        <div class="mt-2 mx-5 flex-1 mr-3">
                            <TextAreaInput id="majorDescription" type="text"
                                class="mt-1 block w-full border-1 border-gray-300 bg-white" required
                                v-model="item.majorDescription" />
                        </div>
                        <div class="flex gap-2 mx-2 mt-2 ml-0">
                            <button>
                                <font-awesome-icon icon="fa-solid fa-circle-plus" class="bg-green-500 p-1 rounded-full"
                                    style="color: #ffffff" @click="addRow" />
                            </button>
                            <button>
                                <font-awesome-icon icon="fa-solid fa-circle-minus" class="bg-red-500 p-1 rounded-full"
                                    style="color: #ffffff" @click="removeRow1(index)" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end">
                <div class="flex flex-row gap-3">
                    <!-- <SecondaryButton>Cancel</SecondaryButton> -->
                    <!-- save2(major); -->
                    <button type="submit"
                        class="inline-flex items-center px-10 py-3 ml-5 mr-10 bg-blue-900 border border-transparent rounded-md font-semibold text-sm text-white capitalize tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                        wire:click.prevent="store(); storeMajor()" @click="save(form), save2(major)">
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
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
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
