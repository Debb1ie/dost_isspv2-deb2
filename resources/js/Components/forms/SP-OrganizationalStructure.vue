<template>
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar">
        <form @submit.prevent="submit">

            <!-- flash message -->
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
                                        <td class="mx-5 pl-5 text-white border-white border-r-2 border-b-2"
                                            style="width: 800px">
                                            <b>DOST REGIONAL OFFICE NO. II</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-white border-r-2 border-white"
                                            style="width: 150px">
                                            <b>MALE</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-white border-r-2 border-white"
                                            style="width: 150px">
                                            <b>FEMALE</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-white" style="width: 150px">
                                            <b>TOTAL</b>
                                        </td>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                            FILLED-UP PLANTILLA POSITIONS
                                        </td>
                                        <td class="text-center w-1/6 border-gray-300 border-2">
                                            <input type="number"
                                                class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees">
                                        </td>
                                        <td class="text-center w-1/6 border-gray-300 border-2">
                                            <input type="number"
                                                class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees">
                                        </td>
                                        <td class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2">

                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                            CONTRACTUAL
                                        </td>
                                        <td class="text-center w-1/6 border-gray-300 border-2">
                                            <input type="number"
                                                class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees">
                                        </td>
                                        <td class="text-center w-1/6 border-gray-300 border-2">
                                            <input type="number"
                                                class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees">
                                        </td>
                                        <td class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2">

                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                            NON-PERMANENT
                                        </td>
                                        <td class="text-center w-1/6 border-gray-300 border-2">
                                            <input type="number"
                                                class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees">
                                        </td>
                                        <td class="text-center w-1/6 border-gray-300 border-2">
                                            <input type="number"
                                                class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                                placeholder="Number of Employees">
                                        </td>
                                        <td class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2">

                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-sidebar border-2 py-3 px-5 text-white font-bold">
                                            TOTAL NUMBER OF EMPLOYEES
                                        </td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2">

                                        </td>
                                        <td
                                            class="px-5 text-right align-text-top border-gray-300 border-r-2 border-b-2">

                                        </td>
                                        <td class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2">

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
                        <button @click="addRow(index)"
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
                    <div v-for="(item, index) in services" :key="item">
                        <div class="bg-white text-sm">
                            <div class="flex justify-left px-5 gap-5 py-5">
                                <!-- source fund  -->
                                <div class="flex-grow">
                                    <span class="flex flex-row gap-2">
                                        <InputLabel for="status" value="Source Fund " />
                                        <span class="text-red-700">*</span>
                                    </span>
                                    <select for="status" name="status" id="status"
                                        class="border-gray-300 block w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                        v-model="item.status">
                                        <option value="For Enhancement">
                                            For Enhancement
                                        </option>
                                        <option value="For Development">
                                            For Development
                                        </option>
                                    </select>
                                </div>

                                <!-- amount -->
                                <div class="flex-grow">
                                    <span class="flex flex-row gap-2">
                                        <InputLabel for="amount" value="Amount(P)" />
                                        <span class="text-red-700">*</span>
                                    </span>
                                    <TextInput id="amount" type="text" class="border-gray-300 bg-white block w-full"
                                        v-model="item.amount" />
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

                        <TextEditor class="" />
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
                    @click="cancel">
                    Cancel
                </button>

                <!-- Save button -->
                <button type="submit"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-5 bg-white border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-teal-100 focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    wire:click.prevent="storeOrgStruct(); storeISPlanner()" @click="save(form); save2(planner);">
                    Save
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
                    <form @submit.prevent="submit">
                        <div class="">
                            <div class="m-5">
                                <p class="font-bold">
                                    Major Final Output
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-2">
                                    <select class="w-full" id="major_final_input" v-model="major">
                                        <option v-for="row in major_final_input" :key="row.id"
                                            :value="row.majorDescription">
                                            {{ row.majorDescription }}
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
                                        <option v-for="row in intended" :key="row.id"
                                            :value="row.intended">
                                            {{ row.intended }}
                                        </option>
                                    </select>
                                    <button>
                                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="text-xl ml-5"
                                            style="color: #0B6687" @click="addRow3" />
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
                                            style="color: #0B6687" @click="addRow2" />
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
            isOpen: false,
            editMode: false,
            major_final_input: [],
            critical: [],
            problem: [],
            intended: [],
            major: "",
            tableData: [],
            pageSize: 10, // Number of rows per page
            currentPage: 1, // Current page number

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