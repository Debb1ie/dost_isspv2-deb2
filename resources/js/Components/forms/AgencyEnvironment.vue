<template>
    <div class="mx-5 p-5 text-gray-700 bg-white">
        <div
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
        </div>

        <form @submit.prevent="submit">
            <div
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
            </div>
            <div class="">
                <div>
                    <p
                        class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5"
                    >
                        C.1. FUNCTIONAL INTERFACE CHART
                    </p>

                    <i
                        ><p
                            class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-3.5 px-3.5"
                        >
                            Fill-in Instructions: <br />
                            - Illustrate the agency and its linkages with its
                            clientele, stakeholders, beneficiaries and other
                            organizations/institutions whether in goverment,
                            private or non-government institutions that greatly
                            help/contribute in the attainment of the agency's
                            MFOs.
                        </p></i
                    >

                    <div class="border-gray-300 border-x-2 border-b-2 mb-10 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                        <div
                            class="flex flex-col bg-white py-6 px-6 text-sm  "
                        >
                            <div class="mt-2">
                                <span class="flex flex-row gap-2">
                                    <InputLabel
                                        for="functional_interaface"
                                        value="Functional Interface chart"
                                    />
                                    <span class="text-red-700">*</span>
                                </span>
                                <input
                                    type="file"
                                    class="mt-1 block w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-2 focus:ring-indigo-500 bg-white file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5"
                                    id="functional_interaface"
                                    ref="photo"
                                    @change="previewImage"
                                />
                            </div>
                            <div class="mt-2">
                                <span class="flex flex-row"
                                    >Description
                                    <span class="text-red-700">*</span></span
                                >
                                <TextInput
                                    id="legal-basis"
                                    type="text"
                                    class="mt-1 block w-full border-1 border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                    required
                                    v-model="form.numEmployees"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <button
                        type="submit"
                        class="inline-flex items-center px-10 py-3 ml-5 mr-10 bg-blue-900 border border-transparent rounded-md font-semibold text-sm text-white capitalize tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                        wire:click.prevent="storeOrgStruct(); storeISPlanner()"
                        @click="
                            save(form);
                            save2(planner);
                        "
                    >
                        Save
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="m-5 bg-white"></div>
</template>

<script>
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
import axios from "axios";
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            form: {
                numEmployees: "",
                orgChart: "",
            },
            planner: {
                nameIsPlanner: "",
                emailAdd: "",
                plantillaPosition: "",
                contactNum: "",
            },
        };
    },

    methods: {
        reset: function () {
            this.form = {
                numEmployees: "",
                orgChart: "",
            };
        },
        previewImage: function (e) {
            console.log(e.target.value);
            this.form.orgChart = e.target.files[0];
        },
        save: function (data) {
            let form = new FormData();
            form.append("numEmployees", this.form.numEmployees);
            form.append("orgChart", this.form.orgChart);
            axios
                .post("http://127.0.0.1:8000/store-orgstruct", form)
                .then((res) => {
                    console.log(res);
                    this.reset();
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        reset2: function () {
            this.planner = {
                nameIsPlanner: "",
                emailAdd: "",
                plantillaPosition: "",
                contactNum: "",
            };
        },

        save2: function (data) {
            axios
                .post("/store-isplanner", data)
                .then((res) => {
                    console.log(res);
                    this.reset2();
                })
                .catch((err) => {
                    console.log(err);
                });
        },
    },
};
</script>
