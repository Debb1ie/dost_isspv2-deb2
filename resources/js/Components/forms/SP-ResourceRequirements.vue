<template>
    <!-- flash message -->
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar">
        <form @submit.prevent="submit">
            <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8 "
                role="alert" v-bind="$page" v-if="$page.props.flash.message">
                <div class="flex">
                    <div>
                        <p class="text-sm">
                            {{ $page.props.flash.message }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- office productivity -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <div class="flex items-center justify-between">

                        <!-- Text -->
                        <p class="font-bold text-blue text-lg pt-5 pb-1 px-5">
                            OFFICE PRODUCTIVITY
                        </p>

                        <div class="flex items-end justify-between">

                            <!-- search icon -->
                            <button @click="" type="" class="flex-shrink-0 py-2">
                                <font-awesome-icon icon="fa-solid fa-magnifying-glass" style="color: #0B6687" />
                            </button>

                            <!-- add new internal ict projects -->
                            <button @click="openModal(true)" type="submit"
                                class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-xl">
                                <font-awesome-icon icon="fa-solid fa-plus pr" style="color: #ffffff" /> Add New
                            </button>

                        </div>
                    </div>

                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-5">
                            <!-- table -->
                            <table class="w-full border-2 border-collapse border-gray-300">
                                <thead class="border mx-5 text-white bg-sidebar">
                                    <!-- columns (head) -->
                                    <tr class="border mx-5 p-3 text-white">
                                        <td rowspan="2" scope="col"
                                            class="mx-5 pl-5 text-white border-white border-r-2 border-b-2">
                                            <b>ITEM (Allotment Class / Object of Expenditures)</b>
                                        </td>
                                        <td rowspan="2" scope="col"
                                            class="mx-5 pl-5 text-left text-white border-r-2 border-white">
                                            <b>NAME OF OFFICE / ORGANIZATIONAL UNITS</b>
                                        </td>
                                        <td colspan="3" scope="colgroup" class="mx-5 p-3 text-center text-white">
                                            <b>PROPOSED NUMBER OF UNITS</b>
                                        </td>
                                    </tr>
                                    <tr class="border mx-5 p-3 text-black text-center bg-container">
                                        <td scope="col"
                                            class="mx-5border-white text-black text-center border-r-2 border-b-2">
                                            Year 1
                                        </td>
                                        <td scope="col"
                                            class="mx-5 border-white text-black text-center border-r-2 border-b-2">
                                            Year 2
                                        </td>
                                        <td scope="col"
                                            class="mx-5 border-white text-black text-center border-r-2 border-b-2">
                                            Year 3
                                        </td>
                                    </tr>
                                </thead>


                                <tbody>
                                    <tr>
                                        <td rowspan="3"
                                            class="py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                            sAMPLE
                                        </td>
                                        <td rowspan="3"
                                            class="py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                            sAMPLE
                                        </td>
                                        <td
                                            class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                            <!-- Content for Year 1 -->
                                            1
                                        </td>
                                        <td
                                            class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                            <!-- Content for Year 2 -->
                                            1
                                        </td>
                                        <td
                                            class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                            <!-- Content for Year 3 -->
                                            2
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ict organizational structure -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <p class="font-bold text-blue text-lg pt-5 pb-1 px-5 ">
                        ICT ORGANIZATIONAL STRUCTURE
                    </p>

                    <!-- existing ict organizational structure -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-sm">Existing ICT Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Draw your existing ICT Organizational Structure.
                            Indicate number of permanent, contractual,
                            outsourced, or project-based manpower by position.
                        </p>

                        <FileUpload class="bg-transparent overflow-hidden" />

                    </div>

                    <!-- proposed ict organizational structure -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-sm">Proposed ICT Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Illustrate your proposed ICT Organizational
                            Structure. Indicate number of permanent,
                            contractual, outsourced, or project-based manpower
                            by position.
                        </p>

                        <FileUpload class="bg-transparent overflow-hidden" />

                    </div>

                    <!-- placement of the proposed ict organizational structure in the agency organizational chart -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-sm">Placement of the Proposed ICT Organizational Structure in the
                            Agency Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Show how your proposed ICT organizational
                            structure will be placed in the Organizational
                            Chart. Specify what office will have direct
                            supervision and control over it.
                        </p>

                        <FileUpload class="bg-transparent overflow-hidden" />

                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end">

                <!-- Cancel button -->
                <button type="button"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-2 bg-container border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-white focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    @click="cancel">
                    Cancel
                </button>

                <!-- Save button -->
                <button type="submit"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-5 bg-white border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-teal-100 focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    wire:click.prevent="storeOrgStruct(); storeISnetwork()" @click="save(form); save2(network);">
                    Save
                </button>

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
import TextInput from "../TextInput.vue";
import TextEditor from "../TextEditor.vue";
import FileUpload from "../FileUpload.vue";
import axios from "axios";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        TextEditor,
        FileUpload,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            form: {
                numEmployees: "",
                orgChart: "",
            },
            network: {
                nameIsnetwork: "",
                emailAdd: "",
                plantillaPosition: "",
                contactNum: "",
            },
        };
    },

    setup() {
        const services = reactive([
            {
                status: "",
                calendar: "",

            },
        ]);

        const addRow = () => {
            services.push({ status: "", calendar: "" });
        };
        const removeRow = (index) => {
            if (services.length > 1) {
                services.splice(index, 1);
            }
        };
        return {
            services,
            addRow,
            removeRow,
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
                    this.$page.props.flash.message = "Successfully added!";
                    setTimeout(() => {
                        this.$page.props.flash.message = '';
                    }, 7000);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        reset2: function () {
            this.network = {
                nameIsnetwork: "",
                emailAdd: "",
                plantillaPosition: "",
                contactNum: "",
                organiUnit: "",
            };
        },

        save2: function (data) {
            axios
                .post("/store-isnetwork", data)
                .then((res) => {
                    console.log(res);
                    this.reset2();
                    this.$page.props.flash.message = "Successfully added!";
                    setTimeout(() => {
                        this.$page.props.flash.message = '';
                    }, 7000);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
    },
};
</script>