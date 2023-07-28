<template>
    <!-- <div>
        <p class="text-black px-5 pt-3 pb-3">
            Implementation Schedule
            <span class="text-red-700">*</span>
        </p>
    </div> -->
    <Modal :show="isOpen">
        <!-- <div>
                <div class="">
                    <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                        Performance Measurement Framework
                        <button
                            @click="closeModal()">
                            <div>
                                <font-awesome-icon 
                                    icon="fa-solid fa-circle-xmark"
                                    class="text-xl rounded-full"
                                    style="color:#ffffff"
                                />
                            </div>
                        </button>
                    </p>
                </div>
                <i>
                 <p class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex justify-evenly">
                         Fill-in Instructions:<br>
                         Considering all the ICT Projects, complete the information required below on the outcome or result that the agency wants to attain.<br>
                         - Write the hierarchy of outcomes of the ICT Project clustered required below based on the outcome or result that the agency wants to attain. <br>
                         - List measurable indicators that will prove that the outcomes and outputs mentioned in column 1 have been achieved. <br>
                         - Enumerate targets of the project for each OVI in column 2 prior to the implementation of the ICT project.<br>
                         - Identify data collection method for gathering the required data. <br>
                         - Identify the Unit, internal or external to the agenchy, responsible for collecting the data. Information will have to be analyzed and submitted by M&E Teams to ICTO.

                 </p>
                </i>
            
            <div class="flex row-span-1 border-b  border-gray-400">
                <table class="table-auto border-2 m-3 border-collapse">
                    <thead class="border-2 mx-5 text-white bg-blue-500">
                            <tr class="border-2 mx-5 p-3 text-left ">
                            <th class="border-2 mx-5 p-3 text-left border-gray-400">Hierarchy of Targeted Results</th>
                            <th class="border-2 mx-5 p-3 text-left border-gray-400">Objectives Verifiable Indicators</th>
                            <th class="border-2 mx-5 p-3 text-left border-gray-400">Baseline Data</th>
                            <th class="border-2 mx-5 p-3 text-left border-gray-400">Target</th>
                            <th class="border-2 mx-5 p-3 text-left border-gray-400">Data Collection Method</th>
                            <th class="border-2 mx-5 p-3 text-left border-gray-400">Responsibility to collect data</th>
                        </tr>
                    </thead>
                    <tbody v-for="item,index in form" :key="item">
                        <tr class="pt-5">
                            
                            <td class="border-2 text-center">
                                <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                       id="hierarchy" v-model="item.hierarchy" >
                            </td>
                            <td class="border-2 text-center">
                                <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                       id="objectives" v-model="item.objectives" >
                            </td>
                            <td class="border-2 text-center">
                                <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                       id="baseline" v-model="item.baseline" >
                            </td>
                            <td class="border-2 text-center">
                                <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                       id="target" v-model="item.target" >
                            </td>
                            <td class="border-2 text-center">
                                <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                       id="dataCollection" v-model="item.dataCollection" >
                            </td>
                            <td class="border-2 text-center">
                                <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                       id="responsibility" v-model="item.responsibility" >
                            </td>
                            
                        </tr>     
                    </tbody>
                </table>
                <div class="mt-32 flex row m-1">
                    <button>
                        <font-awesome-icon 
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 rounded-full"
                            @click="addRow"
                            style="color:#ffffff"
                        />
                    </button>
                    <button class="pl-1">
                        <font-awesome-icon 
                            icon="fa-solid fa-circle-minus"
                            class="bg-red-500 p-1 rounded-full"
                            style="color:#ffffff"
                            @click="removeRow(index)"
                        />
                    </button>
                </div>
            </div>
            <div class="flex justify-end pr-7 pt-5 pb-5 text-orange-500">
                    <i @click="openModal2(true)">continuation....
                        <font-awesome-icon 
                            icon="fa-solid fa-arrow-right-long"
                            class="pl-2"
                            style="color:#cd7018"/>
                    </i>
            </div>
        </div>  -->
    </Modal>

    <Modal :show="isOpen2">
        <div class="pb-3">
            <p
                class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between"
            >
                Deployment of ICT Equipment and Services
                <button @click="closeModal2()">
                    <div>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-xmark"
                            class="text-xl rounded-full"
                            style="color: #ffffff"
                        />
                    </div>
                </button>
            </p>
        </div>
        <p
            class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex justify-evenly"
        >
            - Specify the ICT equipment to be deployed.<br />
            - Indicate the location where the ICT equipment will be deployed.<br />
            - Specify the number of units to be deployed corresponding the year
            you intent to develop the proposed ICT Projects, IS, sub-systems or
            modules.<br />
            - Include continuing costs of existing operational
            applications/information systems/databases.<br />
            - Indicate the physical targets and corresponding estimated cost
            needed for each budget item.<br />
        </p>
        <p class="text-black px-5 pt-3 pb-3">
            Type of Item
            <span class="text-red-700">*</span>
        </p>
        <div class="mt-1 ml-4 mb-3 flex justify-between">
            <select class="w-10/12 bg-gray-200" id="typeItem">
                <option value="ICT Equipment">ICT Equipment</option>
            </select>
            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
            <PrimaryButton
                type="submit"
                style="color: none"
                class="h-10 rounded-full text-sm"
            >
                <span>Add New</span>
            </PrimaryButton>
        </div>
        <div class="flex row-span-1 border-b border-gray-400 pb-20">
            <table
                class="table-auto border-2 mx-5 mb-5 mt-2 border-collapse border-b border-gray-400"
            >
                <thead class="border-2 mx-1 text-white bg-blue-500">
                    <tr class="border-2 mx-5 p-3 text-center">
                        <td
                            class="border-2 mx-5 p-3 border-gray-400"
                            rowspan="2"
                        >
                            Item
                        </td>
                        <td
                            class="border-2 mx-5 p-3 border-gray-400"
                            rowspan="2"
                        >
                            Unit Cost
                        </td>
                        <td
                            class="border-2 mx-5 p-3 border-gray-400"
                            rowspan="2"
                        >
                            CO/MOOE
                        </td>
                        <td
                            class="border-2 mx-5 p-3 border-gray-400"
                            colspan="2"
                        >
                            2024
                        </td>
                        <td
                            class="border-2 mx-5 p-3 border-gray-400"
                            colspan="2"
                        >
                            2025
                        </td>
                        <td
                            class="border-2 mx-5 p-3 border-gray-400"
                            colspan="2"
                        >
                            2026
                        </td>
                    </tr>
                    <tr>
                        <td
                            class="border-2 mx-5 p-3 text-center border-gray-400"
                        >
                            Quantity
                        </td>
                        <td
                            class="border-2 mx-5 p-3 text-center border-gray-400"
                        >
                            Unit cost
                        </td>
                        <td
                            class="border-2 mx-5 p-3 text-center border-gray-400"
                        >
                            Quantity
                        </td>
                        <td
                            class="border-2 mx-5 p-3 text-center border-gray-400"
                        >
                            Unit cost
                        </td>
                        <td
                            class="border-2 mx-5 p-3 text-center border-gray-400"
                        >
                            Quantity
                        </td>
                        <td
                            class="border-2 mx-5 p-3 text-center border-gray-400"
                        >
                            Total Cost
                        </td>
                    </tr>
                </thead>
                <tbody
                    v-for="(item, index) in form"
                    :key="item"
                    class="border-2 border-gray-400"
                >
                    <td class="border-2 text-center">
                        <input
                            type="text"
                            class="border-transparent rounded text-center w-11/12 bg-gray-100"
                            id="baseline"
                            v-model="item.baseline"
                        />
                    </td>
                    <td class="border-2 text-center">
                        <input
                            type="text"
                            class="border-transparent rounded text-center w-11/12 bg-gray-100"
                            id="baseline"
                            v-model="item.baseline"
                        />
                    </td>
                    <td class="border-2 text-center">
                        <input
                            type="text"
                            class="border-transparent rounded text-center w-11/12 bg-gray-100"
                            id="baseline"
                            v-model="item.baseline"
                        />
                    </td>
                    <td class="border-2 text-center">
                        <input
                            type="text"
                            class="border-transparent rounded text-center w-11/12 bg-gray-100"
                            id="baseline"
                            v-model="item.baseline"
                        />
                    </td>
                    <td class="border-2 text-center">
                        <input
                            type="text"
                            class="border-transparent rounded text-center w-11/12 bg-gray-100"
                            id="baseline"
                            v-model="item.baseline"
                        />
                    </td>
                    <td class="border-2 text-center">
                        <input
                            type="text"
                            class="border-transparent rounded text-center w-11/12 bg-gray-100"
                            id="baseline"
                            v-model="item.baseline"
                        />
                    </td>
                    <td class="border-2 text-center">
                        <input
                            type="text"
                            class="border-transparent rounded text-center w-11/12 bg-gray-100"
                            id="baseline"
                            v-model="item.baseline"
                        />
                    </td>
                    <td class="border-2 text-center">
                        <input
                            type="text"
                            class="border-transparent rounded text-center w-11/12 bg-gray-100"
                            id="baseline"
                            v-model="item.baseline"
                        />
                    </td>
                    <td class="border-2 text-center">
                        <input
                            type="text"
                            class="border-transparent rounded text-center w-11/12 bg-gray-100"
                            id="baseline"
                            v-model="item.baseline"
                        />
                    </td>
                </tbody>
            </table>
            <div class="mt-32 flex row m-1">
                <button>
                    <font-awesome-icon
                        icon="fa-solid fa-circle-plus"
                        class="bg-green-500 p-1 rounded-full"
                        @click="addRow"
                        style="color: #ffffff"
                    />
                </button>
                <button class="pl-1">
                    <font-awesome-icon
                        icon="fa-solid fa-circle-minus"
                        class="bg-red-500 p-1 rounded-full"
                        style="color: #ffffff"
                        @click="removeRow(index)"
                    />
                </button>
            </div>
        </div>
        <!-- <div class="p-5">
            <p class="flex font-bold">Total Cost: 0.00</p>
            <div class="flex justify-end gap-2">
                <SecondaryButton
                    @click="
                        closeModal2();
                        closeModal();
                    "
                    >Cancel</SecondaryButton
                >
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
        </div> -->
</Modal>
    <i>
        <p
            class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5"
        >
            Fill-in Instructions:<br />
            - Write the name/title of the ICT project to be described.<br />
            - List specific objectives.<br />
            - Indication duration of project. <br />
            - List deliverables (e.g. for issuance, trainings to be conducted,
            covered ISs and DBs identified in IS strategy, infrastructure, etc.)
        </p>
    </i>

    <div class="m-5 text-gray-700">
        <form @submit.prevent="submit">
            <div class="">
                <div class="m-5">
                    <p class="font-bold">
                        Name/Title <span class="text-red-700">*</span>
                    </p>
                    <div class="mt-2">
                        <TextAreaInput
                            id="legal-basis"
                            type="text"
                            class="my-1 block w-11/12"
                            required
                        />
                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    </div>
                </div>
                
                <div class="m-5">
                    <p class="font-bold">
                        Objectives
                        <span class="text-red-700">*</span>
                    </p>
                    <div class="mt-2 flex justify-between">
                        <TextAreaInput
                            id="legal-basis"
                            type="text"
                            class="my-1 block w-11/12 "
                            required
                        />
                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    </div>
                </div>

                

                <div class="m-5">
                    <p class="font-bold">
                        Duration <span class="text-red-700">*</span>
                    </p>
                    <div class="mt-2" >
                        <label for="from" class="pr-2">From: </label>
                        <input type="date" id="from"  name="from" class="pr-7" style="width: 23rem"  />
                        <label for="to" class="pl-12 pr-2">To: </label>
                        <input type="date" id="to"  name="to" class="pr-5" style="width: 23rem" />
                    </div>
                </div>
                <div class="m-5">
                    <p class="font-bold">
                        Deliverables <span class="text-red-700">*</span>
                    </p>
                    <div class="mt-2 flex justify-between">
                        <TextAreaInput
                            id="legal-basis"
                            type="text"
                            class="my-1 block w-11/12 "
                            required
                        />
                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        <button>
                            <font-awesome-icon
                                icon="fa-solid fa-circle-plus"
                                class="bg-green-500 p-1 mr-5 2xl rounded-full"
                                style="color: #ffffff"
                            />
                        </button>
                    </div>
                </div>
                <div class="m-5">
                    <p class="font-bold">
                        Funding Source
                        <span class="text-red-700">*</span>
                    </p>
                    <div class="mt-2 flex justify-between">
                        <select
                                class="w-full bg-gray-200"
                                id="other_source_fund"
                                v-model="form.other_source_fund"
                            >
                                <option
                                    v-for="row in funding_source"
                                    :key="row.id"
                                    :value="row.id"
                                >
                                    {{ row.funding_code }}
                                </option>
                            </select>
                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    </div>
                </div>
            </div>
            
            <!-- <div class="flex justify-end pr-7 pt-5 text-orange-500">
                    <i @click="openModal(true)">continuation...
                        <font-awesome-icon 
                            icon="fa-solid fa-arrow-right-long"
                            class="pl-2"
                            style="color:#cd7018"/>
                    </i>
                </div> -->
        </form>
    </div>

    <div>
        <!-- <div class="">
            <p
                class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between"
            >
                Performance Measurement Framework
                <button @click="closeModal()">
                    <div>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-xmark"
                            class="text-xl rounded-full"
                            style="color: #ffffff"
                        />
                    </div>
                </button>
            </p>
        </div> -->
        <!-- <i>
            <p
                class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex justify-evenly"
            >
                Fill-in Instructions:<br />
                Considering all the ICT Projects, complete the information
                required below on the outcome or result that the agency wants to
                attain.<br />
                - Write the hierarchy of outcomes of the ICT Project clustered
                required below based on the outcome or result that the agency
                wants to attain. <br />
                - List measurable indicators that will prove that the outcomes
                and outputs mentioned in column 1 have been achieved. <br />
                - Enumerate targets of the project for each OVI in column 2
                prior to the implementation of the ICT project.<br />
                - Identify data collection method for gathering the required
                data. <br />
                - Identify the Unit, internal or external to the agenchy,
                responsible for collecting the data. Information will have to be
                analyzed and submitted by M&E Teams to ICTO.
            </p>
        </i> -->

        <!-- <div class="flex row-span-1 border-b border-gray-400">
            <table class="table-auto border-2 m-3 border-collapse">
                <thead class="border-2 mx-5 text-white bg-blue-500">
                    <tr class="border-2 mx-5 p-3 text-center">
                        <th class="border-2 mx-5 p-3  border-gray-400">
                            Hierarchy of Targeted Results
                        </th>
                        <th class="border-2 mx-5 p-3  border-gray-400">
                            Objectives Verifiable Indicators
                        </th>
                        <th class="border-2 mx-5 p-3 border-gray-400">
                            Baseline Data
                        </th>
                        <th class="border-2 mx-5 p-3  border-gray-400">
                            Target
                        </th>
                        <th class="border-2 mx-5 p-3  border-gray-400">
                            Data Collection Method
                        </th>
                        <th class="border-2 mx-5 p-3  border-gray-400">
                            Responsibility to collect data
                        </th>
                    </tr>
                </thead>
                <tbody v-for="(item, index) in form" :key="item">
                    <tr class="pt-5">
                        <td class="border-2 text-center">
                            <input
                                type="text"
                                class="border-transparent rounded text-center w-11/12 bg-gray-100"
                                id="hierarchy"
                                v-model="item.hierarchy"
                            />
                        </td>
                        <td class="border-2 text-center">
                            <input
                                type="text"
                                class="border-transparent rounded text-center w-11/12 bg-gray-100"
                                id="objectives"
                                v-model="item.objectives"
                            />
                        </td>
                        <td class="border-2 text-center">
                            <input
                                type="text"
                                class="border-transparent rounded text-center w-11/12 bg-gray-100"
                                id="baseline"
                                v-model="item.baseline"
                            />
                        </td>
                        <td class="border-2 text-center">
                            <input
                                type="text"
                                class="border-transparent rounded text-center w-11/12 bg-gray-100"
                                id="target"
                                v-model="item.target"
                            />
                        </td>
                        <td class="border-2 text-center">
                            <input
                                type="text"
                                class="border-transparent rounded text-center w-11/12 bg-gray-100"
                                id="dataCollection"
                                v-model="item.dataCollection"
                            />
                        </td>
                        <td class="border-2 text-center">
                            <input
                                type="text"
                                class="border-transparent rounded text-center w-11/12 bg-gray-100"
                                id="responsibility"
                                v-model="item.responsibility"
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-32 flex row m-1">
                <button>
                    <font-awesome-icon
                        icon="fa-solid fa-circle-plus"
                        class="bg-green-500 p-1 rounded-full"
                        @click="addRow"
                        style="color: #ffffff"
                    />
                </button>
                <button class="pl-1">
                    <font-awesome-icon
                        icon="fa-solid fa-circle-minus"
                        class="bg-red-500 p-1 rounded-full"
                        style="color: #ffffff"
                        @click="removeRow(index)"
                    />
                </button>
            </div>
        </div> -->
        <!-- <div class="flex justify-end pr-7 pt-5 pb-5 text-orange-500">
            <i @click="openModal2(true)"
                >continuation....
                <font-awesome-icon
                    icon="fa-solid fa-arrow-right-long"
                    class="pl-2"
                    style="color: #cd7018"
                />
            </i>
        </div> -->
        <div class="p-5">
            <div class="flex justify-end gap-2">
                <SecondaryButton
                    @click="
                        closeModal2();
                        closeModal();
                    "
                    >Cancel</SecondaryButton
                >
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
    </div>
</template>
<script>
import { reactive } from "vue";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextAreaInput.vue";
import Checkbox from "../Checkbox.vue";
import Modal from "../Modal.vue";
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        Modal,
        Checkbox,
        TextInput,
    },
    name: "AddRemove",
    props: ["data", "errors", "title"],
    data() {
        return {
            isOpen: false,
            isOpen2: false,
            funding_source: [],
        };
    },
    beforeMount() {
        this.getFundingSource();
    },
    setup() {
        const form = reactive([
            {
                hierarchy: "",
                objectives: "",
                baseline: "",
                target: "",
                dataCollection: "",
                responsibility: "",
            },
        ]);
        const form2 = reactive([
            {
                item: "",
                objectives: "",
                baseline: "",
                target: "",
                dataCollection: "",
                responsibility: "",
            },
        ]);

        const addRow = () => {
            form.push({
                hierarchy: "",
                objectives: "",
                baseline: "",
                target: "",
                dataCollection: "",
                responsibility: "",
            }),
                form2.push({});
        };
        const removeRow = (index) => {
            if (form.length > 1) {
                form.splice(index, 1);
            }
        };
        return {
            form,
            addRow,
            removeRow,
        };
    },

    methods: {
        getFundingSource: function () {
            axios
                .get("http://127.0.0.1:8000/get-funding")
                .then((res) => {
                    this.funding_source = res.data;
                    console.log(this.tableData);
                    console.log(res.data);
                })
                .catch();
        },
        openModal: function (value) {
            this.isOpen = value;
        },
        openModal2: function (value2) {
            this.isOpen2 = value2;
        },
        closeModal: function () {
            this.isOpen = false;
        },
        closeModal2: function () {
            this.isOpen2 = false;
        },
    },
};
</script>
