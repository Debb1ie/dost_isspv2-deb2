<template>
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar">
        <form @submit.prevent="submit">

            <!-- Flash Message -->
            <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
                role="alert" v-bind="$page" v-if="$page.props.flash.message">
                <div class="flex">
                    <div>
                        <p class="text-sm">
                            {{ $page.props.flash.message }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Internal Ict Projects -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <div class="flex items-center justify-between">

                        <!-- Text -->
                        <p class="font-bold text-blue text-lg pt-5 pb-1 px-5">
                            INTERNAL ICT PROJECTS
                        </p>

                        <div class="flex items-end justify-between">
                            
                            <!-- Search Bar and Icon -->
                            <div class="relative flex items-center">
                                <input
                                    v-show="searchExpanded"
                                    v-model="searchQuery"
                                    @input="filterTable"
                                    type="text"
                                    class="rounded-lg px-4 py-2 border border-gray-300 transition-all duration-300 ease-in-out flex-grow"
                                    placeholder="Search..."
                                />
                                <button @click="toggleSearch" class="p-2 rounded-lg">
                                    <font-awesome-icon :icon="['fas', 'search']" style="color: #0B6687" />
                                </button>
                            </div>

                            <!-- Add New Internal ICT Projects -->
                            <button @click="openModal(true)" type="submit"
                                class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-xl">
                                <font-awesome-icon icon="fa-solid fa-plus pr" style="color: #ffffff" /> Add New
                            </button>

                        </div>
                    </div>

                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-5">
                            <table class="w-full border-2 border-collapse border-gray-300">
                                <thead class="border mx-5 text-white bg-sidebar">
                                    <tr class="border mx-5 p-3 text-white">
                                        <td class="mx-5 pl-5 text-white border-white border-r-2 border-b-2">
                                            <b>NAME / TITLE OF ICT PROJECT</b>
                                        </td>
                                        <td class="mx-5 pl-5 text-left text-white border-r-2 border-white">
                                            <b>DURATION</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-white border-r-2 border-white">
                                            <b>RESOURCES</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-white">
                                            <b>PMF</b>
                                        </td>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr
                                        v-for="(item, index) in filteredData"
                                        :key="index"
                                        @click="openModal(true, index)"
                                        class="hover:bg-gray-100 cursor-pointer"
                                    >
                                        <td class="py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                            {{ item.name }}
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                            {{ item.duration }}
                                        </td>
                                        <td class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                            <button class="bg-sidebar rounded-full px-3 mx-2" @click.stop="viewResources(item)">
                                                <!-- <font-awesome-icon :icon="['fas', 'toolbox']" class="" style="color: #0B6687" /> -->
                                                <font-awesome-icon icon="fa-solid fa-code-branch" class="ml-2 mr-2 text-sm mt-1 cust-bg2" color="#0B6687" />
                                            </button>
                                        </td>
                                        <td class="py-3 px-5 text-center text-md align-text-top align-center border-gray-300 border-b-2 border-r-2">
                                            <div class="flex justify-center items-center">
                                                <!-- PMF Collapse/Expand Icon -->
                                                <button class="bg-sidebar rounded-full px-3 mx-2">
                                                <font-awesome-icon :icon="['fas', 'caret-up']" class="" style="color: #ffffff" @click="addRow(index)" />
                                                </button>
                                                <!-- Add Icon -->
                                                <button class="text-lg">
                                                <font-awesome-icon :icon="['fas', 'circle-plus']" class="" style="color: #0B6687" @click="addRow(index)" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-5">
                            <!-- Table -->
                            <table class="w-full border-2 border-collapse border-gray-300">
                                <thead class="border mx-5 bg-container">
                                    <!-- Table Header -->
                                    <tr class="border mx-5 p-3 text-white">
                                        <td class="mx-5 pl-5 text-center text-black border-r-2 border-white">
                                            <b>HIERARCHY OF TARGETED RESULTS</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-black border-r-2 border-white">
                                            <b>OBJECTIVELY VERIFIABLE INDICATORS (OVI)</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-black border-r-2 border-white">
                                            <b>BASELINE DATA</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-black border-r-2 border-white">
                                            <b>TARGETS</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-black border-r-2 border-white">
                                            <b>DATA COLLECTION METHODS</b>
                                        </td>
                                        <td class="mx-5 p-3 text-center text-black">
                                            <b>RESPONSIBILITY TO COLLECT DATA</b>
                                        </td>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            Intermediate Outcome <br> High System availability of ICT services
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            % online access of ICT services
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            90% service availability
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            90% service availability
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            Mandatory reporting of concerned functional units

                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            Planning and Evaluation Service - Information Technology Division
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
            </div>

            <!-- Grants-in-Aid (GIA) Projects -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <div class="flex items-center justify-between">

                        <!-- Text -->
                        <p class="font-bold text-blue text-lg pt-5 pb-1 px-5">
                            GRANTS-IN-AID (GIA) PROJECTS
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

                        </div>
                    </div>

                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-5">
                            <!-- table -->

                        </div>
                    </div>
                </div>
            </div>

            <!-- Cross-Agency Projects -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <div class="flex items-center justify-between">

                        <!-- Text -->
                        <p class="font-bold text-blue text-lg pt-5 pb-1 px-5">
                            CROSS-AGENCY PROJECTS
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

                        </div>
                    </div>

                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-5">
                            <!-- table -->

                        </div>
                    </div>
                </div>
            </div>

            <!-- Cancel and Save Button -->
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

        <!-- Internal ICT Projects Modal -->
        <Modal :show="isOpen">
            <div class="border rounded-xl p-5">
                <div>
                <div class="mb-1">
                    <!-- Modal title and close button -->
                    <p class="font-bold text-xl bg-white rounded-t-md text-black px-5 pt-5 pb-3 flex justify-between">Internal ICT Project
                    <button @click="closeModal()">
                        <div>
                        <font-awesome-icon :icon="['fas', 'xmark']" class="text-xl rounded-full" />
                        </div>
                    </button>
                    </p>
                    <hr class="border-gray-400 border-3 rounded-xl mx-5 ">
                </div>
                </div>
                <div class="text-gray-700">
                <form @submit.prevent="saveRecord">
                    <div class="">
                    <!-- Name/Title of ICT Project -->
                    <div class="m-5">
                        <p class="font-bold">Name/Title of ICT Project<span class="text-red-700">*</span></p>
                        <div class="mt-2">
                        <TextInput type="text" class="w-full" required v-model="projectName" />
                        </div>
                    </div>

                    <!-- Duration -->
                    <div class="m-5">
                        <p class="font-bold">Duration<span class="text-red-700">*</span></p>
                        <div class="flex">
                        <div class="w-1/2 pr-2">
                            <p  class="bg-white text-sm py-1 pb-2">From</p>
                            <input type="date" class="w-full" placeholder="From" v-model="startDate" required />
                        </div>
                        <div class="w-1/2 pl-2">
                            <p  class="bg-white text-sm py-1 pb-2">To</p>
                            <input type="date" class="w-full" placeholder="To" v-model="endDate" required />
                        </div>
                        </div>
                    </div>

                    <!-- Objectives -->
                    <div class="m-5">
                        <p class="font-bold">Objectives<span class="text-red-700">*</span></p>
                        <p class="bg-white text-sm py-1 pb-2">List specific objectives.</p>
                        <div class="mt-2">
                        <TextAreaInput type="text" class="w-full" required v-model="objectives" />
                        </div>
                    </div>

                    <!-- Deliverables -->
                    <div class="m-5">
                        <p class="font-bold">Deliverables<span class="text-red-700">*</span></p>
                        <p class="bg-white text-sm py-1 pb-2">List deliverables (e.g. policies for insurance, trainings to be conducted, covered ISs and DBs, intrastructure, etc.)</p>
                        <div class="mt-2">
                        <TextAreaInput type="text" class="w-full" required v-model="deliverables" />
                        </div>
                    </div>

                    <!-- Save and Cancel buttons -->
                    <div class="mt-5 flex flex-row justify-end">
                        <SecondaryButton @click="closeModal()" class="border rounded-xl px-4 py-2 text-sm">Cancel</SecondaryButton>
                        <PrimaryButton type="submit" class="bg-sidebar border rounded-xl px-4 py-2 text-sm">
                        {{ editMode ? 'Update' : 'Save' }}
                        </PrimaryButton>
                    </div>
                    </div>
                </form>
                </div>
            </div>
        </Modal>
        <!-- Resource Requirements Modal -->
        <Modal :show="isOpen_rr" maxWidth="custom">
            <div class="w-full rounded-lg mx-auto bg-content">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md mod-title-text px-5 pt-5 pb-3 flex items-center w-full">
                            <span class="flex-grow text-center">Resource Requirements</span>
                            <button @click="closeModal_rr()">
                                <font-awesome-icon icon="fa-solid fa-xmark" class="text-2xl rounded-full" color="#fff" />
                            </button>
                        </p>
                    </div>
                </div>
                <div class="mt-3 text-gray-700">
                    <form>
                        <div class="border-b border-white"></div>
                        <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12 ml-10 mr-10 mb-8">
                            <div class="flex items-center justify-between">
                                <!-- Text -->
                                <p class="font-bold text-black mt-5 ml-5">
                                    =Title=
                                </p>
                                <!-- Button -->
                                <div class="flex items-center">
                                    <!-- Input Box -->
                                    <button type="button" @click="openModal(true)" class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto">
                                        <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                                    </button>
                                </div>
                            </div>
                            <span class="flex-grow text-center">Resource Requirements</span>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

    </div>
</template>

<script>
import { reactive } from "vue";
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { faToolbox, faCaretUp, faCirclePlus, faSearch, faXmark } from "@fortawesome/free-solid-svg-icons";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
import Modal from "../Modal.vue";

library.add(faToolbox, faCaretUp, faCirclePlus, faSearch, faXmark);

export default {
  components: {
    PrimaryButton,
    SecondaryButton,
    TextAreaInput,
    TextInput,
    Modal,
    FontAwesomeIcon,
  },
  data() {
    return {
      isOpen: false,
      isOpen_rr: false,
      editMode: false,
      tableData: [
        { name: "Project 1", duration: "2024-01-01 to 2024-03-01", objectives: "Objective 1", deliverables: "Deliverable 1" },
        { name: "Project 2", duration: "2024-03-01 to 2024-06-01", objectives: "Objective 2", deliverables: "Deliverable 2" },
      ],
      projectName: "",
      startDate: "",
      endDate: "",
      objectives: "",
      deliverables: "",
      editedIndex: -1,
      searchQuery: "",
      searchExpanded: false,
      filteredData: [],
    };
  },
  computed: {
    filteredData() {
      if (this.searchQuery.trim() === "") {
        return this.tableData;
      }
      return this.tableData.filter((item) => {
        return (
          item.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
          item.duration.toLowerCase().includes(this.searchQuery.toLowerCase())
        );
      });
    },
  },
  methods: {
    openModal(editMode, index = -1) {
      this.isOpen = true;
      this.editMode = editMode;
      if (editMode && index > -1) {
        const record = this.tableData[index];
        this.projectName = record.name;
        this.startDate = record.duration.split(" to ")[0];
        this.endDate = record.duration.split(" to ")[1];
        this.objectives = record.objectives;
        this.deliverables = record.deliverables;
        this.editedIndex = index;
      } else {
        this.resetModalFields();
      }
    },
    closeModal() {
      this.isOpen = false;
      this.resetModalFields();
    },
    closeModal_rr() {
      this.isOpen_rr = false;
    },
    resetModalFields() {
      this.projectName = "";
      this.startDate = "";
      this.endDate = "";
      this.objectives = "";
      this.deliverables = "";
      this.editedIndex = -1;
      this.editMode = false;
    },
    saveRecord() {
        const startYear = this.startDate.split("-")[0];
        const endYear = this.endDate.split("-")[0];
        const newRecord = {
            name: this.projectName,
            duration: `${startYear} to ${endYear}`,
            objectives: this.objectives,
            deliverables: this.deliverables,
        };
        if (this.editMode && this.editedIndex > -1) {
            this.tableData.splice(this.editedIndex, 1, newRecord);
        } else {
            this.tableData.push(newRecord);
        }
        this.closeModal();
    },
    //View Resources upon click of icon
    viewResources(item) {
        //console.log("View Resources for:", item);
        this.isOpen_rr = true;
    },
    toggleSearch() {
      this.searchExpanded = !this.searchExpanded;
    },
    filterTable() {
      const query = this.searchQuery.toLowerCase();
      this.filteredData = this.tableData.filter((item) => item.name.toLowerCase().includes(query));
    },
  },
  created() {
    this.filteredData = this.tableData;
  },
};
</script>

<style>
    .bg-sidebar {
    background-color: #0B6687;
    }
</style>