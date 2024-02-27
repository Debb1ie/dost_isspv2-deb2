<!-- <template>
    <div class="mx-5 pt-5 pb-10 text-gray-700 bg-white">
        <div
            class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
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
            <div class="">
                <div class="mx-5">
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

                    <div
                        class="border-gray-300 border-x-2 border-b-2 mb-10 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                    >
                        <div class="flex flex-col bg-white py-6 px-6 text-sm">
                            <div class="mt-2">
                                <input
                                    type="file"
                                    class="mt-1 block w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-2 focus:ring-indigo-500 bg-white file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5"
                                    id="chart_name"
                                    ref="photo"
                                    @change="previewImage"
                                />
                            </div>
                            <div class="mt-2">
                                <span class="flex flex-row"
                                    >Description
                                    <span class="text-red-700">*</span></span
                                >
                                <TextAreaInput
                                    id="chartDesc"
                                    type="text"
                                    class="mt-1 block w-full border-1 border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                    required
                                    v-model="form.chartDesc"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <PrimaryButton
                        type="submit"
                        wire:click.prevent="storeFunctional();"
                        @click="save(form)"
                    >
                        Save
                    </PrimaryButton>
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
        Modal,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            isOpen: false,
            form: {
                chart_name: null,
                chartDesc: null,
            },
        };
    },

    methods: {
        openModal: function (value) {
            this.isOpen = value;
        },
        reset: function () {
            this.form = {
                chart_name: null,
                chartDesc: null,
            };
        },
        previewImage: function (e) {
            console.log(e.target.value);
            this.form.chart_name = e.target.files[0];
        },
        save: function (data) {
            this.$inertia.post("/store-functionalChart", data, {
                onSuccess: () => {
                    this.reset();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
    },
};
</script> -->

-------------------------------------------------------------------

<template>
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
        <form @submit.prevent="submit">
            <div class="mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">
                    C.1. FUNCTIONAL INTERFACE CHART
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5">
                        <i>Fill-in Instructions: <br />
                            - Illustrate the agency and its linkages with its
                            clientele, stakeholders, beneficiaries and other
                            organizations/institutions whether in goverment,
                            private or non-government institutions that greatly
                            help/contribute in the attainment of the agency's
                            MFOs...
                        </i>
                    </p>
                </div>
                <div class="border-b-2 border-x-2 pb-8 pt-5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                    <div class="mt-2 mx-5">
                        <input type="file"
                            class="shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-1 block w-full bg-gray-100 file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5"
                            id="chart_name" ref="photo" @change="previewImage" />
                    </div>
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row">Description
                            <span class="text-red-700">*</span></span>
                        <TextAreaInput id="chartDesc" type="text"
                            class="mt-1 block w-full border-1 border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            required v-model="form.chartDesc" />
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end mt-5">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <PrimaryButton type="submit" wire:click.prevent="storeFunctional();" @click="save(form); updateUI()">
                        Save
                    </PrimaryButton>
                </div>
            </div>
        </form>
    </div>
</template>
<script>
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import axios from "axios";
export default {

    mounted() {
        // Call $forceUpdate() in the mounted hook
        this.$forceUpdate();
    },

    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        Modal,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            isOpen: false,

            form: {
                chart_name: null,
                chartDesc: null,
            },

            dummy: true, // Add dummy property

        };
    },
    methods: {
        openModal: function (value) {
            this.isOpen = value;
        },
        previewImage: function (e) {
            console.log(e.target.value);
            this.form.chart_name = e.target.files[0];
        },
        reset: function () {
            this.form = {
                chart_name: null,
                chartDesc: null,
            };
        },

        save: function (data) {
            this.$forceUpdate();
            this.$inertia.post("/store-functionalChart", data, {
                onSuccess: () => {
                    this.reset();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },

        updateUI() {
            this.$forceUpdate();

            // Toggle dummy property to force re-render
            this.dummy = !this.dummy;
        },
    },
};
</script>
