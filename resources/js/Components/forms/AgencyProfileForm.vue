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

            <div>
                <p
                    class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5"
                >
                    B.1. IS PLANNER
                </p>
                <i
                    ><p
                        class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-3.5 px-3.5"
                    >
                        Fill-in Instructions:<br />
                        - Indicate the complete name of the designated IS
                        Planner, their respective plantilla position, e-mail
                        address, and contact number/s.
                    </p>
                </i>
                <div
                    class="border-gray-300 border-b-2 border-x-2 py-4 w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                >
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row gap-2">
                            <InputLabel
                                for="namePlanner"
                                value="Name of Designated IS Planner"
                            />
                            <span class="text-red-700">*</span>
                        </span>
                        <TextInput
                            id="nameIsPlanner"
                            type="text"
                            class="mt-1 border-gray-300 block w-full"
                            v-model="planner.nameIsPlanner"
                        />
                    </div>

                    <!-- <div class="mt-2 mx-5 shadow-xl" >
                        <span class="flex flex-row gap-2">
                            <InputLabel for="legal_basis" value="Legal Basis" />
                            <span class="text-red-700">*</span>
                        </span>
                        <TextAreaInput
                            id="legal-basis"
                            type="text"
                            class="mt-1 block w-full border-1 border-gray-300 bg-white"
                             
                            v-model="form.legal_basis"
                        />
                       
                  
                    </div> -->

                    <div
                        class="grid grid-cols-2 gap-4 place-content-center h-48 bg-white px-6 text-sm mt-6"
                    >
                        <div class="">
                            <span class="flex flex-row gap-2">
                                <InputLabel
                                    for="plantillaPosition"
                                    value="Plantilla Position"
                                />
                                <span class="text-red-700">*</span>
                            </span>

                            <TextInput
                                id="plt-position"
                                type="text"
                                class="mt-1 block w-full"
                                 
                                v-model="planner.plantillaPosition"
                            />
                        </div>

                        <div class="">
                            <span class="flex flex-row gap-2">
                                <InputLabel
                                    for="organizational-unit"
                                    value="Organization Unit"
                                />
                                <span class="text-red-700">*</span>
                            </span>

                            <TextInput
                                id="orgUnit"
                                type="text"
                                class="mt-1 mb-5 block w-full"
                                 
                                v-model="planner.organiUnit"
                            />
                        </div>

                        <div class="">
                            <span class="flex flex-row gap-2">
                                <InputLabel for="email" value="Email Address" />
                                <span class="text-red-700">*</span>
                            </span>

                            <TextInput
                                id="emailAdd"
                                type="email"
                                class="mt-1 block w-full"
                                 
                                v-model="planner.emailAdd"
                            />
                        </div>

                        <div class="">
                            <span class="flex flex-row gap-2">
                                <InputLabel
                                    for="contact"
                                    value="Contact Number/s"
                                />
                                <span class="text-red-700">*</span>
                            </span>

                            <TextInput
                                id="contactNum"
                                type="text"
                                class="mt-1 mb-5 block w-full"
                                 
                                v-model="planner.contactNum"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p
                    class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5"
                >
                    B.2. CURRENT ANNUAL ICT PROJECT
                </p>
                <i>
                    <p
                        class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-3.5 px-3.5"
                    >
                        Fill-in Instructions:<br />
                        - Indicate the Total Annual ICT Budget for the current
                        fiscal year. Other possible sources of funds should be
                        indicated separately.
                    </p>
                </i>
                <div class="border-gray-300 border-b-2 border-x-2 mb-6">
                    <div class="bg-white text-sm">
                        <div class="flex justify-left px-10 gap-5 py-8">
                            <div class="">
                                <span class="flex flex-row  mx-5">
                                    <InputLabel
                                        for="status"
                                        value="Status"
                                    />
                                    <span class="text-red-700">*</span>
                                </span>
                                <select
                                    for="status"
                                    name="status"
                                    id="status"
                                    class="border-gray-300 block w-72 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                    v-model="form.status"
                                >
                                    <option value="For Enhancement">
                                        For Enhancement
                                    </option>
                                    <option value="For Development">
                                        For Development
                                    </option>
                                </select>
                            </div>

                            <div>
                                <span class="flex flex-row  mx-5">
                                    <InputLabel
                                        for="calendar"
                                        value="Calendar Year"
                                    />
                                    <span class="text-red-700">*</span>
                                </span>
                                <select
                                    name="calendar"
                                    id="calendar"
                                    class="border-gray-300 block w-72 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                    v-model="form.calendar"
                                >
                                    <option value="For Enhancement">
                                        For Enhancement
                                    </option>
                                    <option value="For Development">
                                        For Development
                                    </option>
                                </select>
                            </div>

                            <div class="">
                                <span class="flex flex-row gap-2">
                                    <InputLabel
                                        for="namePlanner"
                                        value="Amount(P)"
                                    />
                                    <span class="text-red-700">*</span>
                                </span>
                                <TextInput
                                    id="nameIsPlanner"
                                    type="text"
                                    class="border-gray-300 bg-white block w-96"
                                     
                                    v-model="planner.nameIsPlanner"
                                />
                            </div>
                            <button>
                                <font-awesome-icon
                                    icon="fa-solid fa-circle-plus"
                                    class="bg-green-500 p-1 rounded-full mt-5"
                                    style="color: #ffffff"
                                    @click="addRow(index)"
                                />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p
                    class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5"
                >
                    B.3. ORGANIZATIONAL STRUCTURE
                </p>
                <i>
                    <p
                        class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-3.5 px-3.5"
                    >
                        Fill-in Instructions:<br />
                        - Indicate the total number of employees including thos
                        on part-time or full-time basis, regular, contractual,
                        and casual employees and those assigned to
                        regional/extension, provincial, and other offices.
                    </p>
                </i>
                <div class="border-gray-300 border-b-2 border-x-2 mb-6">
                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-4">
                            <table
                                class="border-2 border-collapse border-gray-300"
                            >
                                <thead
                                    class="border mx-5 text-white bg-blue-900"
                                >
                                    <tr
                                        class="border mx-5 p-3 text-center text-white"
                                    >
                                        <td
                                            class="mx-5 p-3 text-white border-white border-r-2 border-b-2"
                                            style="width: 800px"
                                        >
                                            <b>AGENCY/OFFICE</b>
                                        </td>
                                        <td
                                            class="mx-5 p-3 text-white border-r-2 border-white"
                                            style="width: 150px"
                                        >
                                            <b>MALE</b>
                                        </td>
                                        <td
                                            class="mx-5 p-3 text-white border-r-2 border-white"
                                            style="width: 150px"
                                        >
                                            <b>FEMALE</b>
                                        </td>
                                        <td
                                            class="mx-5 p-3 text-white"
                                            style="width: 150px"
                                        >
                                            <b>TOTAL</b>
                                        </td>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td
                                            class="bg-blue-900 border-2 py-3 px-5 text-left text-white font-bold"
                                        >
                                            ACTUAL PLANTILLA POSITIONS
                                        </td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        ></td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        ></td>
                                        <td
                                            class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2"
                                        >
                                            185
                                        </td>
                                    </tr>

                                    <tr>
                                        <td
                                            class="bg-blue-900 border-2 py-3 px-5 text-left text-white font-bold"
                                        >
                                            FILLED-UP PLANTILLA POSITIONS
                                        </td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        ></td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        >
                                            96
                                        </td>
                                        <td
                                            class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2"
                                        >
                                            96
                                        </td>
                                    </tr>

                                    <tr>
                                        <td
                                            class="bg-blue-900 border-2 py-3 px-5 text-left text-white font-bold"
                                        >
                                            CONTRACTUAL
                                        </td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        >
                                            41
                                        </td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        ></td>
                                        <td
                                            class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2"
                                        >
                                            41
                                        </td>
                                    </tr>

                                    <tr>
                                        <td
                                            class="bg-blue-900 border-2 py-3 px-5 text-left text-white font-bold"
                                        >
                                            NON-PERMANENT
                                        </td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        ></td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        >
                                            7
                                        </td>
                                        <td
                                            class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2"
                                        >
                                            7
                                        </td>
                                    </tr>

                                    <tr>
                                        <td
                                            class="bg-blue-900 border-2 py-3 px-5 text-center text-white font-bold"
                                        >
                                            TOTAL NUMBER OF EMPLOYEES
                                        </td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        >
                                            41
                                        </td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2"
                                        >
                                            103
                                        </td>
                                        <td
                                            class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2"
                                        >
                                            329
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex justify-left px-10 gap-5 mb-8">
                            <div class="">
                                <span class="flex flex-row gap-2">
                                    <InputLabel
                                        for="namePlanner"
                                        value="No. of Regional/Extension Offices (if any)"
                                    />
                                </span>
                                <TextInput
                                    id="nameIsPlanner"
                                    type="text"
                                    class="border-gray-300 bg-white block w-80"
                                     
                                    v-model="planner.nameIsPlanner"
                                />
                            </div>

                            <div class="">
                                <span class="flex flex-row gap-2">
                                    <InputLabel
                                        for="namePlanner"
                                        value="No. of Provincial Offices (if any)"
                                    />
                                </span>
                                <TextInput
                                    id="nameIsPlanner"
                                    type="text"
                                    class="border-gray-300 bg-white block w-80"
                                     
                                    v-model="planner.nameIsPlanner"
                                />
                            </div>

                            <div class="">
                                <span class="flex flex-row gap-2">
                                    <InputLabel
                                        for="namePlanner"
                                        value="No. of Other Offices (e.g. District, Field, etc.)"
                                    />
                                </span>
                                <TextInput
                                    id="nameIsPlanner"
                                    type="text"
                                    class="border-gray-300 bg-white block w-80"
                                     
                                    v-model="planner.nameIsPlanner"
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

    <!-- <div class="m-5 bg-white"></div> -->
</template>

<script>
import { reactive } from "vue";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
// import Dropdown from "../Dropdown.vue";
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
                organiUnit: "",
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
