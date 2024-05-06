<template>
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar">
        <form @submit.prevent="submit">

            <!-- human resource -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <p class="font-bold text-blue text-lg pt-5 pb-1 px-5 ">
                        HUMAN RESOURCE
                    </p>

                    <div class="bg-white text-sm">
                        <i>
                            <p class="py-3 px-5 text-sm py-3 px-3.5 p-3">
                                Indicate the total number of employees including those
                                on part-time or full-time basis, regular, contractual,
                                and casual employees and those assigned to
                                regional/extension, provincial, and other offices.
                            </p>
                        </i>
                        <div class="flex justify-center py-5 px-5">
                            <!-- table -->
                            <table class="w-full border-2 border-collapse border-gray-300">
                                <thead class="border mx-5 text-white bg-sidebar">
                                    <!-- columns (head) -->
                                    <tr class="border mx-5 p-3 text-white">
                                        <td class="mx-5 pl-5 text-white border-white border-r-2 border-b-2">
                                            <b>DOST REGIONAL OFFICE NO. II</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-white border-r-2 border-white">
                                            <b>MALE</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-white border-r-2 border-white">
                                            <b>FEMALE</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-white">
                                            <b>TOTAL</b>
                                        </td>
                                    </tr>
                                </thead>

                                <tbody>
                                    <!-- For the input fields -->
                                    <tr>
                                        <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                            FILLED-UP PLANTILLA POSITIONS
                                        </td>

                                        <!-- Male Filled Up Input -->
                                        <td class="text-center w-1/6 border-gray-300 border-2"><input type="number"
                                                min="0" @input="onInputChange" v-model="formOrgStructure.male_filled_up"
                                                class="male-filled-up-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees"></td>

                                        <!-- Female Filled Up Input -->
                                        <td class="text-center w-1/6 border-gray-300 border-2"><input type="number"
                                                min="0" @input="onInputChange"
                                                v-model="formOrgStructure.female_filled_up"
                                                class="female-filled-up-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees"></td>

                                        <!-- total filled up -->
                                        <td id="total-filled-up"
                                            class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-b-2">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                            CONTRACTUAL
                                        </td>
                                        <!-- Male Contractual Input -->
                                        <td class="text-center w-1/6 border-gray-300 border-2"><input type="number"
                                                min="0" @input="onInputChange"
                                                v-model="formOrgStructure.male_contractual"
                                                class="male-contractual-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees"></td>

                                        <!-- Female Contractual Input -->
                                        <td class="text-center w-1/6 border-gray-300 border-2"><input type="number"
                                                min="0" @input="onInputChange"
                                                v-model="formOrgStructure.female_contractual"
                                                class="female-contractual-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees"></td>

                                        <!-- total contractual -->
                                        <td id="total-contractual"
                                            class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-b-2">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                            NON-PERMANENT
                                        </td>
                                        <!-- Male NonPermanent Input -->
                                        <td class="text-center w-1/6 border-gray-300 border-2"><input type="number"
                                                min="0" @input="onInputChange"
                                                v-model="formOrgStructure.male_non_permanent"
                                                class="male-non-permanent-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees"></td>

                                        <!-- Female Filled Up Input -->
                                        <td class="text-center w-1/6 border-gray-300 border-2"><input type="number"
                                                min="0" @input="onInputChange"
                                                v-model="formOrgStructure.female_non_permanent"
                                                class="female-non-permanent-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees"></td>

                                        <!-- total non-permanent -->
                                        <td id="total-non-permanent"
                                            class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-b-2">
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-sidebar border-2 py-3 px-5 text-white font-bold">
                                            TOTAL NUMBER OF EMPLOYEES
                                        </td>
                                        <!-- total male -->
                                        <td id="total-male"
                                            class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-r-2 border-b-2">
                                        </td>
                                        <!-- total female -->
                                        <td id="total-female"
                                            class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-r-2 border-b-2">
                                        </td>
                                        <!-- total overall -->
                                        <td id="total-employees"
                                            class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-b-2">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- current annual ict budget -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- Shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <div class="flex items-center justify-between">

                        <!-- Text -->
                        <p class="font-bold text-blue text-lg pt-5 pb-1 px-5">
                            CURRENT ANNUAL ICT BUDGET
                        </p>

                        <!-- Button -->
                        <button @click="addRowBudget(index)"
                            class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-xl">
                            <font-awesome-icon icon="fa-solid fa-plus pr" style="color: #ffffff" /> Add New
                        </button>
                    </div>

                    <div class="bg-white text-sm">
                        <i>
                            <p class="py-3 px-5 text-sm py-3 px-3.5 p-3">
                                Indicate the Total Annual ICT Budget for the current
                                fiscal year. Other possible sources of funds should be
                                indicated separately.
                            </p>
                        </i>
                    </div>
                    <div v-for="(item, index) in budget" :key="index">
                        <div class="bg-white text-sm">
                            <div class="flex justify-left px-5 gap-5 py-5">
                                <!-- source fund  -->
                                <div class="flex-grow">
                                    <span class="flex flex-row gap-2">
                                        <InputLabel for="status" value="Source Fund " />
                                        <span class="text-red-700">*</span>
                                    </span>

                                    <select v-model="item.budget_src_fund" name="budget_src_fund" id="budget_src_fund"
                                        class="border-gray-300 block w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                                        <option value="GAA"> General Appropriations Act (GAA) </option>
                                        <option value="GIA"> Grants-In-Aid (GIA) </option>
                                        <option value="OTH"> Others </option>
                                    </select>
                                </div>
                                <p v-if="errors.budget_src_fund" class="text-red-500 text-xs text-error">{{
            errors.budget_src_fund[0] }}</p>

                                <!-- amount -->
                                <div class="flex-grow">
                                    <span class="flex flex-row gap-2">
                                        <InputLabel for="amount" value="Amount(P)" />
                                        <span class="text-red-700">*</span>
                                    </span>
                                    <TextInput v-model="item.budget_amount"
                                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300 bg-white block w-full"
                                        id="budget_amount" type="number" min="0" />
                                    <p v-if="errors.budget_amount" class="text-red-500 text-xs text-error">{{
            errors.budget_amount[0] }}</p>
                                </div>

                                <button>
                                    <font-awesome-icon icon="fa-solid fa-trash" class="mt-6" style="color: #0B6687"
                                        @click="removeRow(index)" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- present ict situation -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <p class="font-bold text-blue text-lg pt-5 pb-1 px-5 ">
                        PRESENT ICT SITUATION (STRATEGIC CHALLENGES)
                    </p>

                    <div class="bg-white text-sm">
                        <i>
                            <p class="py-3 px-5 text-sm py-3 px-3.5 p-3">
                                Briefly describe in narrative form the current level of computerization of the agency in
                                terms of <strong>(1) mission critical/ frontline services, (2) office
                                    automation,</strong> and <strong>(3) web
                                    presence.</strong> Agency should be able to assess the ectent of ICT use within the
                                organization,
                                indicate percentage (5) of computer literacy and computer ratio. The narrative
                                descrription presents the macro view of business operations and ICT situation (e.g.
                                inter-agency applications, interoperability, standards, etc.)
                            </p>
                        </i>
                    </div>

                    <!-- text editor -->
                    <div class="px-5 static">

                        <!-- <TextEditor class="" /> -->

                        <TextAreaInput id="present_ict_situation" class="w-full" />
                    </div>
                </div>
            </div>


            <!-- strategic concerns for ICT use -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <div class="flex items-center justify-between">

                        <!-- Text -->
                        <p class="font-bold text-blue text-lg pt-5 pb-1 px-5">
                            STRATEGIC CONCERNS FOR ICT USE
                        </p>

                        <!-- Button -->
                        <button @click="openModal(true)" type="submit"
                            class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-xl">
                            <font-awesome-icon icon="fa-solid fa-plus pr" style="color: #ffffff" /> Add New
                        </button>
                    </div>

                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-5">
                            <!-- table -->
                            <table class="w-full border-2 border-collapse border-gray-300">
                                <thead class="border mx-5 bg-container">
                                    <!-- columns (head) -->
                                    <tr class="border mx-5 p-3 text-white">
                                        <td class="mx-5 pl-5 text-center text-black border-r-2 border-white"
                                            style="width: 250px ">
                                            <b>MAJOR FINAL OUTPUT (MFO)</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-black border-r-2 border-white"
                                            style="width: 250px ">
                                            <b>CRITICAL MANAGEMENT / OPERATING / BUSINESS SYSTEMS</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-black border-r-2 border-white"
                                            style="width: 250px">
                                            <b>PROBLEMS</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-black" style="width: 250px">
                                            <b>INTENDED USE OF ICT</b>
                                        </td>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td class="bg-white border-2 py-3 px-5 text text-center">
                                            sample
                                        </td>
                                        <td class="py-3 px-5 text-center align-text-top border-2">

                                        </td>
                                        <td class="py-3 px-5 text-center align-text-top border-2">

                                        </td>
                                        <td class="py-3 px-5 text-center align-text-top border-2">

                                        </td>
                                    </tr>

                                    <template v-for="(rows, input) in groupedRows" :key="input">
                                        <tr class="border mx-5 py-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200"
                                            @click="displayId(rows)">
                                            <td class="px-4 border-gray-300 border-r-2">
                                                {{ input }}
                                            </td>
                                            <td class="px-4 border-gray-300 border-r-2"
                                                v-if="hasStratConcernType(rows, 'critical')">
                                                <ul>
                                                    <li v-for="row in getRowsByStratConcernType(rows, 'critical')"
                                                        :key="row.id">
                                                        <p>{{ row.description }}</p>
                                                    </li>
                                                </ul>
                                            </td>
                                            <td class="px-4 border-gray-300 border-r-2" v-else>
                                                -
                                            </td>
                                            <td class="px-4 border-gray-300 border-r-2"
                                                v-if="hasStratConcernType(rows, 'problem')">
                                                <ul>
                                                    <li v-for="row in getRowsByStratConcernType(rows, 'problem')"
                                                        :key="row.id">
                                                        <p>&bull;{{ row.description }}</p>
                                                    </li>
                                                </ul>
                                            </td>
                                            <td class="px-4 border-gray-300 border-r-2" v-else>
                                                -
                                            </td>
                                            <td class="px-4 border-gray-300 border-r-2"
                                                v-if="hasStratConcernType(rows, 'intended')">
                                                <ul>
                                                    <li v-for="row in getRowsByStratConcernType(rows, 'intended')"
                                                        :key="row.id">
                                                        <p>&bull;{{ row.description }}</p>
                                                    </li>
                                                </ul>
                                            </td>
                                            <td class="px-4" v-else>-</td>

                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


            <div class="flex flex-row justify-end">

                <!-- Cancel button -->
                <button type="button"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-2 bg-container border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-white focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    @click="">
                    Cancel
                </button>

                <!-- Save button -->
                <button type="button"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-5 bg-white border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-teal-100 focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    @click="saveOrgStructure">
                    Saves
                </button>

            </div>
        </form>

        <!-- modal -->
        <Modal :show="isOpen">
            <div class="border rounded-xl p-5">
                <div>
                    <div class="mb-1">
                        <p
                            class="font-bold text-xl bg-white rounded-t-md text-black px-5 pt-5 pb-3 flex justify-between">
                            Strategic Concerns for ICT Use
                            <button @click="closeModal()">
                                <div>
                                    <font-awesome-icon icon="fa-solid fa-xmark" class="text-xl rounded-full" />
                                </div>
                            </button>
                        </p>
                        <hr class="border-gray-400 border-3 rounded-xl mx-5 ">
                    </div>
                    <p class="bg-white text-sm py-5 px-5 pb-2 flex justify-evenly">
                        Fill-in Instructions:<br />
                        - List each MFO which can be enhanced or facilitated
                        by the adoption of ICT in case the MFO approved by
                        DBM is too broad, please cite the specific product
                        or service under each MFO that can be enhanced or
                        facilitated through ICT. <br />
                        - Describe the actual business operations/activities
                        performed by the organization in relation to Item
                        #1.<br />
                        - Refer to the barriers/obstacles that hinder or
                        cause delay in the performance of the business
                        operations/activities identified in Item #2.<br />
                        - Indicate the intended ICT solution to address the
                        problems cited in Item #3.
                    </p>
                </div>
                <div class="text-gray-700">
                    <form @submit.prevent="onSubmit">
                        <div class="">
                            <div class="m-5">
                                <p class="font-bold">
                                    Major Final Output
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-2">
                                    <select class="w-full" id="major_final_input" v-model="major">
                                        <!-- <option v-for="row in major_final_input" :key="row.id"
                                            :value="row.majorDescription">
                                            {{ row.majorDescription }}
                                        </option> -->
                                        
                                        <option v-for="row in major_final_input" :key="row.id" :value="row.majorDescription">
                                            option 1
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Critical Management / Operating / Business Systems  -->
                            <div class="m-5">
                                <p class="font-bold">
                                    Critical Management / Operating / Business
                                    Systems
                                    <span class="text-red-700">*</span>
                                </p>
                                <div v-for="(item, index) in critical" :key="item" id="critical"
                                    class="mt-2 flex justify-between">
                                    <input type="hidden" id="stratType" class="form-control" :value="critical" />
                                    <TextAreaInput type="text" class="critical my-1 block w-full pr-5 bg-white" required
                                        v-model="item.critical" />
                                </div>
                            </div>

                            <!-- intended use of ict -->
                            <div class="m-5">
                                <p class="font-bold">
                                    Intended Use of ICT
                                    <span class="text-red-700">*</span>
                                </p>
                                <div v-for="(item, index) in intended" :key="item" class="mt-2 flex justify-between">
                                    <input type="hidden" id="stratType" class="form-control" :value="intended" />
                                    <select class="w-full" id="intended" v-model="item.intended">
                                        <option v-for="row in intended" :key="row.id" :value="row.intended">
                                            {{ row.intended }}
                                        </option>
                                        <option v-for="row in intended" :key="row.id" :value="row.intended">
                                            option 1
                                        </option>
                                    </select>
                                    <button>
                                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="text-xl ml-5"
                                            style="color: #0B6687" @click="addRowIntended" />
                                    </button>
                                </div>
                            </div>

                            <!-- problems -->
                            <div class="m-5">
                                <p class="font-bold">
                                    Problems <span class="text-red-700">*</span>
                                </p>
                                <div v-for="(item, index) in problem" :key="item" class="mt-2 flex justify-between">
                                    <TextAreaInput type="text" class="problem my-1 block w-full" required
                                        v-model="item.problem" />
                                    <button>
                                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="text-xl ml-5"
                                            style="color: #0B6687" @click="addRowProblems" />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-400 border-3 rounded-xl my-4 mx-5 ">

                        <!-- modal save and update buttons -->
                        <div class="mt-5 flex flex-row justify-end">
                            <div class="flex flex-row gap-3">
                                <SecondaryButton @click="closeModal()" class="border border-sidebar rounded-xl px-10">
                                    Cancel</SecondaryButton>
                                <PrimaryButton type="submit" class="bg-sidebar border rounded-xl px-10 ml-0 mr-0"
                                    wire:click.prevent="storeMajorInput(); storeCriticalManagement(); storeProblem();storeIntended()"
                                    @click="save(major, critical, problem, intended)">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-3" v-show="editMode">
                                <SecondaryButton @click="closeModal()" class="border border-sidebar rounded-xl px-10">
                                    Cancel</SecondaryButton>
                                <PrimaryButton type="submit" class="bg-sidebar border rounded-xl px-10 ml-0 mr-0"
                                    wire:click.prevent="storeMajorInput(); storeCriticalManagement(); storeProblem();storeIntended()"
                                    @click="update(major, critical, problem, intended, updates)">
                                    Update
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>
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
import Modal from "../Modal.vue";
import axios from "axios";
import Swal from "sweetalert2";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        TextEditor,
        Modal,
    },
    props: ["data", "errors", "title"],
    data() {
        return {

            // modal
            isOpen: false,
            editMode: false,

            // strat concerns
            major_final_input: [],
            critical: [],
            problem: [],
            intended: [],
            major: "",

            addRowIntended: () => {
                this.intended.push({ intended: "" });
            },

            addRowProblems: () => {
                this.problem.push({ problem: "" });
            },

            // pagination
            tableData: [],
            pageSize: 10, // Number of rows per page
            currentPage: 1, // Current page number

            formOrgStructure: {
                male_filled_up: null,
                female_filled_up: null,
                male_contractual: null,
                female_contractual: null,
                male_non_permanent: null,
                female_non_permanent: null,
            },

            // budget: [
            //     { budget_src_fund: "", budget_amount: "" }
            // ],

            errors: {},

        };
    },

    setup() {

        const budget = reactive([{ budget_src_fund: "", budget_amount: "" }]);

        const addRowBudget = () => {
            budget.push({ budget_src_fund: "", budget_amount: "" });
        };
        const removeRow = (index) => {
            if (budget.length > 1) {
                budget.splice(index, 1);
            }
        };
        return {
            budget,
            addRowBudget,
            removeRow,
        };
    },

    computed: {
        groupedRows() {
            const grouped = {};
            for (const row of this.tableData) {
                if (!grouped[row.major_final_input]) {
                    grouped[row.major_final_input] = [];
                }
                grouped[row.major_final_input].push(row);
            }
            return grouped;
        },

        totalPages() {
            return Math.ceil(this.tableData.length / this.pageSize);
        },
        paginatedData() {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = startIndex + this.pageSize;
            return this.tableData.slice(startIndex, endIndex);
        },
    },

    methods: {

        submit() {
            this.saveOrgStructure();
        },

        getMajorInput: function () {
            axios
                .get("http://127.0.0.1:8000/get-major")
                .then((res) => {
                    this.major_final_input = res.data;
                })
                .catch();
        },

        getStrategicConcerns: function () {
            axios
                .get("http://127.0.0.1:8000/get-strategic-concerns")
                .then((res) => {
                    this.tableData = res.data;
                    //console.log(this.tableData);
                    //console.log(res.data);
                })
                .catch();
        },

        hasStratConcernType(rows, type) {
            return rows.some((row) => row.strat_concern_type === type);
        },
        getRowsByStratConcernType(rows, type) {
            return rows.filter((row) => row.strat_concern_type === type);
        },

        // save organizational structure
        async saveOrgStructure() {
            try {
                const response = await axios.post('/store-org-struct', {
                    formOrgStructure: this.formOrgStructure,
                    budget: this.budget
                }
                );
                console.log(response.data);
                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
                    this.errors = response.data.errors;
                } else if (response.data.status === 'failed') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.data.error,
                    });
                } else {
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: 'Successfully Saved Organizational Structure.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        window.location.reload();
                    });
                }
            } catch (error) {
                // Handle network errors or other unexpected errors
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was a problem with the form submission.',
                });
                console.error('There was a problem with the fetch operation:', error);

            }

        },

        calculateTotals: function () {
            // input fields and elements for totals
            const maleFilledUpInputs = document.querySelectorAll('.male-filled-up-input');
            const femaleFilledUpInputs = document.querySelectorAll('.female-filled-up-input');
            const maleContractualInputs = document.querySelectorAll('.male-contractual-input');
            const femaleContractualInputs = document.querySelectorAll('.female-contractual-input');
            const maleNonPermanentInputs = document.querySelectorAll('.male-non-permanent-input');
            const femaleNonPermanentInputs = document.querySelectorAll('.female-non-permanent-input');

            const totalFilledUpElement = document.getElementById('total-filled-up');
            const totalContractualElement = document.getElementById('total-contractual');
            const totalNonPermanentElement = document.getElementById('total-non-permanent');
            const totalMaleElement = document.getElementById('total-male');
            const totalFemaleElement = document.getElementById('total-female');
            const totalEmployeesElement = document.getElementById('total-employees');

            // variables to store totals
            let totalFilledUp = 0;
            let totalContractual = 0;
            let totalNonPermanent = 0;
            let totalMale = 0;
            let totalFemale = 0;
            let totalEmployees = 0;

            // calculating total for male employees
            maleFilledUpInputs.forEach(input => {
                totalMale += parseInt(input.value) || 0;
            });
            maleContractualInputs.forEach(input => {
                totalMale += parseInt(input.value) || 0;
            });
            maleNonPermanentInputs.forEach(input => {
                totalMale += parseInt(input.value) || 0;
            });

            // calculating total for female employees
            femaleFilledUpInputs.forEach(input => {
                totalFemale += parseInt(input.value) || 0;
            });
            femaleContractualInputs.forEach(input => {
                totalFemale += parseInt(input.value) || 0;
            });
            femaleNonPermanentInputs.forEach(input => {
                totalFemale += parseInt(input.value) || 0;
            });

            // calculating total for filled up positions
            maleFilledUpInputs.forEach(input => {
                totalFilledUp += parseInt(input.value) || 0;
            });
            femaleFilledUpInputs.forEach(input => {
                totalFilledUp += parseInt(input.value) || 0;
            });

            // calculating total for contractual positions
            maleContractualInputs.forEach(input => {
                totalContractual += parseInt(input.value) || 0;
            });
            femaleContractualInputs.forEach(input => {
                totalContractual += parseInt(input.value) || 0;
            });

            // calculating totals for non-permanent positions
            maleNonPermanentInputs.forEach(input => {
                totalNonPermanent += parseInt(input.value) || 0;
            });
            femaleNonPermanentInputs.forEach(input => {
                totalNonPermanent += parseInt(input.value) || 0;
            });

            // calculating total employees
            totalEmployees = totalMale + totalFemale;

            // updating the HTML elements with calculated totals
            totalFilledUpElement.textContent = totalFilledUp.toString();
            totalContractualElement.textContent = totalContractual.toString();
            totalNonPermanentElement.textContent = totalNonPermanent.toString();
            totalMaleElement.textContent = totalMale.toString();
            totalFemaleElement.textContent = totalFemale.toString();
            totalEmployeesElement.textContent = totalEmployees.toString();
        },

        // call method whenever an input field value changes
        onInputChange: function () {
            this.calculateTotals();
        },

        // call method before submitting the form
        onSubmit: function () {
            this.calculateTotals();
            // submit form data
        },

        // modal
        openModal: function () {
            this.isOpen = true;
            if (this.editMode == false) {
                this.critical = reactive([{ critical: '' }]);
                this.problem = reactive([{ problem: '' }]);
                this.intended = reactive([{ intended: '' }]);
            }
        },
        editModal: function () {
            this.isOpen = true;
        },
        closeModal: function () {
            this.editMode = false;
            this.isOpen = false;
            this.reset();
        },

        reset: function () {
            this.formOrgStructure = {
                male_filled_up: null,
                female_filled_up: null,
                male_contractual: null,
                female_contractual: null,
                male_non_permanent: null,
                female_non_permanent: null,
            };

            this.major = {
                major: "",
            };
            this.problem = reactive([{ problem: '' }]);
            this.intended = reactive([{ intended: '' }]);
        },

        save: function (major, critical, problem, intended) {
            const data = {
                major,
                critical,
                problem,
                intended,
            }
            this.$inertia.post("store-stratConcern", data, {
                onSuccess: () => {
                    this.reset();
                    this.editMode = false;
                    this.closeModal();
                    this.getStrategicConcerns();
                },
                onError: (err) => {
                    console.log(err);
                }
            });
        },

        edit: function (rows) {
            this.major = rows[0].major_final_input;
            this.critical = rows.filter(item => item.strat_concern_type === 'critical').map(item => ({ critical: item.description }));
            this.problem = rows.filter(item => item.strat_concern_type === 'problem').map(item => ({ problem: item.description }));
            this.intended = rows.filter(item => item.strat_concern_type === 'intended').map(item => ({ intended: item.description }));
            this.editMode = true;
            this.openModal(true);
        },

        update: function (major, critical, problem, intended, updates) {
            const data = {
                major: major,
                critical: critical,
                problem: problem,
                intended: intended,
                updates: true,
            }
            this.$inertia.post("store-stratConcern", data, {
                onSuccess: () => {
                    this.reset();
                    this.editMode = false;
                    this.closeModal();
                    this.getStrategicConcerns();
                },
                onError: (err) => {
                    console.log(err);
                }
            });
            console.log(data);
        },

        displayId: function (data) {
            console.log(data[0].major_final_input);
        },
    },
};
</script>