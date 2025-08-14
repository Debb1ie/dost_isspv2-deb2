<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                             Office
                            <button @click="closeModal()">
                                <div>
                                    <font-awesome-icon icon="fa-solid fa-xmark" class="text-xl rounded-full"
                                        style="color: #000" />
                                </div>
                            </button>
                        </p>
                    </div>
                </div>
                <!-- form -->
                <div class="m-3 text-gray-700">
                    <form>
                        <div class="border-b border-gray-400"></div>
                        <div class="mt-6 mx-5">
                            <input type="hidden" v-model="frmModal.ofc_id"/>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Parent Office</span>
                                <v-select class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" id="ofc_parent" v-model="frmModal.ofc_parent" :options="officeList"
                                    label="ofc_name" :reduce="ofc_name => ofc_name.ofc_id" placeholder="Select Parent Office" @update:modelValue="clearError('ofc_parent')"></v-select>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Name of Office</span>
                            <TextInput id="ofc_name" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModal.ofc_name" @input="clearError('ofc_name')"/>
                                <p v-if="errors.ofc_name" class="text-red-500 text-sm text-error">{{ errors.ofc_name[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Alias <i>(short name)</i></span>
                            <TextInput id="ofc_code" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                    required v-model="frmModal.ofc_code" @input="clearError('ofc_code')"/>
                                <p v-if="errors.ofc_code" class="text-red-500 text-sm text-error">{{ errors.ofc_code[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Function</span>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <TextAreaInput id="ofc_function" type="text"
                                    class="mt-1 block w-full border-1 border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                    required v-model="frmModal.ofc_function" />
                                <p v-if="errors.ofc_function" class="text-red-500 text-sm text-error">{{ errors.ofc_function[0] }}</p>
                            </div>
                        </div>
                        <div class="flex justify-between mt-10 mx-5">
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row label-text">Name of Office Head</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="ofc_head_fname" type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none" required
                                        v-model="frmModal.ofc_head_fname" @input="clearError('ofc_head_fname')" placeholder="First Name"/>
                                </div>
                                <p v-if="errors.ofc_head_fname" class="text-red-500 text-sm text-error">{{ errors.ofc_head_fname[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="ofc_head_mi" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                    v-model="frmModal.ofc_head_mi" placeholder="M.I."/>
                                </div>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="ofc_head_lname" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModal.ofc_head_lname" @input="clearError('ofc_head_lname')" placeholder="Surname"/>
                                </div>
                                <p v-if="errors.ofc_head_lname" class="text-red-500 text-sm text-error">{{ errors.ofc_head_lname[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="ofc_head_sfx" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    v-model="frmModal.ofc_head_sfx" placeholder="Suffix"/>
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div class="flex flex-row gap-1" v-show="!editMode">
                                <SecondaryButton class="border-btn text-base no_spacing" @click="closeModal()">Cancel</SecondaryButton>
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton class="border-btn text-base no_spacing"
                                    @click="delRecord">
                                    Delete
                                </SecondaryButton>
                            </div>
                            <PrimaryButton type="button" class="bg-sidebar text-base no_spacing"
                                @click="saveOffice">
                                Save
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

        <div class="mt-6 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mb-4 mr-4 ml-4">
            <div class="">
                <div class="flex flex-row justify-between p-5">
                    <div class="relative">
                        <input @input="officeTable.search(searchQuery)" v-model="searchQuery" type="text" placeholder="Search..."
                            class="btn-circular h-10 px-5 pr-1 text-sm focus:outline-none square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] search-width" />
                        <button type="submit" class="absolute left-0 top-0 mt-2 ml-3 text-white">
                            <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="white" />
                        </button>
                    </div>

                    <button type="submit" class="btn-circular square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="openModal(true)">
                        <div class="flex flex-row justify-center items-center gap-2">
                            <font-awesome-icon icon="fa-solid fa-plus" class="text-xl" />
                            <span>Add New</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- table -->
            <div class = "max-h-[500px] overflow-y-auto mb-6 mr-6 " v-infinite-scroll="officeTable.loadMore">
                <table class="w-full table-auto border border-collapse">
                    <thead class="border bg-container  z-10 sticky top-[-1px]">
                        <tr class="border mx-5 text-left">
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                <div class="flex items-center">
                                    <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="officeTable.sortColumn('ofc_code')">
                                        <!-- Render both up and down arrows -->
                                        <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                        <span class="hover:text-gray-500">▼</span>
                                    </div>
                                    <div class="text-left">OFFICE CODE</div>
                                </div>
                            </td>
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                <div class="flex items-center">
                                    <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="officeTable.sortColumn('ofc_name')">
                                        <!-- Render both up and down arrows -->
                                        <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                        <span class="hover:text-gray-500">▼</span>
                                    </div>
                                    <div class="text-left">OFFICE</div>
                                </div>
                            </td>
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                OFFICE HEAD
                            </td>
                        </tr>
                    </thead>
                    <template v-if="officeTable.data.value.length > 0">
                        <tbody>
                            <tr v-for="(row,index) in officeTable.data.value" :key="row.ofc_id"
                                class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200 text-sm"
                                @click="edit_data(index)">
                                <td class="border px-4 py-2">
                                    {{ row.ofc_code }}
                                </td>
                                <td class="border px-4 py-2 truncate-text">
                                    {{ row.ofc_name }}
                                </td>
                                <td class="border px-4 py-2">
                                    {{ row.ofc_head_fname }} {{ row.ofc_head_mi }} {{ row.ofc_head_lname }} {{ row.ofc_head_sfx }}
                                </td>
                            </tr>
                        </tbody>
                    </template>
                    <template v-else-if="officeTable.checker.value == true && officeTable.loading_stat.value != ''">
                        <tr>
                            <td colspan="4"
                                class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                Loading data...</td>
                        </tr>
                    </template>
                    <template v-else-if="officeTable.checker.value == false">
                        <tr>
                            <td colspan="4"
                                class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                No data to display.</td>
                        </tr>
                    </template>
                </table>
            </div>
        </div>
        <!-- loading screen -->
        <div v-if="isLoading == true" class = "loading-screen">
            <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
                <div></div><div></div><div></div><div></div><div></div>
            </div></div>
        </div>
    </div>
</template>
<style>
@import "vue-select/dist/vue-select.css";
</style>
<script>
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import TextInput from "../TextInput.vue";
import Swal from "sweetalert2";
import VueSelect from "vue-select";

import { vInfiniteScroll } from '@vueuse/components'
import { useTableData } from "../composables/tables.js";


export default {
    setup(){
        const officeTable  = useTableData('/get-offices', 'ofc_code');
        return {officeTable};
    },
    directives: {
        'infinite-scroll': vInfiniteScroll
    },
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        Modal,
        'v-select': VueSelect,
    },
    props: ["data", "errors", "title"],
    beforeMount() {

    },
    data() {
        return {
            frmModal: {
                ofc_id: 0,
                ofc_parent: "",
                ofc_code: "",
                ofc_name: "",
                ofc_head_fname: "",
                ofc_head_mi: "",
                ofc_head_lname: "",
                ofc_head_sfx: "",
                ofc_function: "",
            },
            agencyList: [],
            officeList: [],
            errors: {},
            editMode: false,
            isOpen: false,
            tableData: [],
            sortBy: 'ofc_id',
            sortDir: 'asc',
            searchQuery: "",
            keyTable: 0,
            apiRoute: '/get-offices',
            columns: {
                'OFFICE CODE': 'ofc_code',
                'OFFICE': 'ofc_name',
                'OFFICE HEAD': [ 'ofc_head_fname' , 'ofc_head_mi' ,'ofc_head_lname' ,'ofc_head_sfx'],
            },
            sortableColumns: ['OFFICE CODE', 'OFFICE'],
            tableRowID: 'ofc_id',
            isLoading: true
        };
    },

    computed: {
        //
        filteredData() {
            if (!this.searchQuery) {
                return this.tableData;
            } else {
                const searchLower = this.searchQuery.toLowerCase();
                return this.tableData.filter(row =>
                    row.ofc_code.toLowerCase().includes(searchLower) ||
                    row.ofc_name.toLowerCase().includes(searchLower) ||
                    row.ofc_head_fname.toLowerCase().includes(searchLower) ||
                    row.ofc_head_lname.toLowerCase().includes(searchLower)
                );
            }
        },
    },
    methods: {
        getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        },
        openModal: function () {
            this.isOpen = true;
        },
        closeModal: function () {
            this.isOpen = false;
            this.reset();
            this.editMode = false;
        },
        reset(){
            this.frmModal = {
                ofc_id: 0,
                ofc_parent: "",
                ofc_code: "",
                ofc_name: "",
                ofc_head_fname: "",
                ofc_head_mi: "",
                ofc_head_lname: "",
                ofc_head_sfx: "",
                ofc_function: "",
            };
            this.errors = {};
            this.editMode = false;
        },
        sortColumn(column) {
            // Toggle sorting direction if sorting the same column
            if (this.sortBy === column) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                // Reset sorting direction when sorting a new column
                this.sortDir = 'asc';
            }
            // Set the column being sorted
            this.sortBy = column;

            this.tableData.sort((a, b) => {
                const aValue = a[column] || '';
                const bValue = b[column] || '';
                return this.sortDir === 'asc' ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
            });
        },
        filterTable() {
            this.keyTable += 1;
        },
        clearError(field) {
            // Check if the field is not empty
            if (this.frmModal[field]) {
                // Clear error for a specific field
                this.errors[field] = null;
            } else {
                // If the field is empty, show the error message again
                this.errors[field] = ['This field is required.'];
            }
        },
        //Edit agency record
        edit_data(index) {
            this.editMode = true;
            const record = this.officeTable.data.value[index];
            this.frmModal = {
                ofc_id : record.ofc_id,
                ofc_code : record.ofc_code,
                ofc_name : record.ofc_name,
                ofc_head_fname : record.ofc_head_fname,
                ofc_head_mi : record.ofc_head_mi,
                ofc_head_lname : record.ofc_head_lname,
                ofc_head_sfx : record.ofc_head_sfx,
                ofc_parent : record.ofc_ofc_id,
                ofc_function : record.ofc_function
            };
            this.isOpen = true;
        },
        //Save Office record
        async saveOffice() {
            try {
                this.isLoading = true;
                const msg = this.editMode === false ? 'added' : 'updated';
                const response = await axios.post('/store-office', this.frmModal, {
                    headers: {
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    }
                });
                if (response.data.status === 'validation') {
                    // Update errors object with validation errrs
                    this.errors = response.data.errors;
                    console.log(this.errors);
                }else if (response.data.status === 'failed') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.data.error,
                    });
                }else if (response.data.status === 'invalid') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Non-existing affiliated Agency!',
                        text: response.data.error,
                    }).then(() => {
                        this.closeModal();
                    });
                }else {
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: 'Office '+ msg +' successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal();
                        this.isLoading = true;
                         this.officeTable.resetTable();
                        this.loadOffices();
                        this.filterTable();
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
            finally {
                this.isLoading = false;
            }
        },
        //Delete agency record
        //Delete record for ICT Project
        delRecord(){
            Swal.fire({
                title: "Are you sure you want to delete this item?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#ea0606",
                cancelButtonColor: "#8392ab",
                confirmButtonText: "Delete",
                cancelButtonText: "Cancel",
                reverseButtons: true,
                focusCancel: true,
            }).then((result) => {
                if (result.isConfirmed == true) {
                    //Delete from the database if entry is from existing
                    if(this.frmModal.ofc_id){
                        try {
                            fetch('/del-office/' + this.frmModal.ofc_id, {
                                method: "DELETE",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": this.getCSRFToken(),
                                },
                            })
                            .then((response) => {
                                if (!response.ok) {
                                    throw new Error("Network response was not ok");
                                }
                                // return response.json();
                            })
                            .then((data) => {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Office deleted successfully.',
                                    confirmButtonColor: '#0c6bcb',
                                }).then(() => {
                                    this.closeModal();
                                    this.isLoading = true;
                                    this.officeTable.resetTable();
                                    this.loadOffices();
                                    this.filterTable();
                                });
                            })
                            .catch((error) => {
                                // Handle error
                                console.error("Failed to delete data:", error.message);
                            });
                        } catch (error) {
                            // Handle network errors or other unexpected errors
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'There was a problem with the form submission.',
                                });
                            console.error('There was a problem with the fetch operation:', error);
                        }
                    }
                }
            });
        },
        //Load items list
        async loadAgencies() {
            try {
                const response = await fetch("/get-agencies");
                const agnList = await response.json();
                // Map sysList to array of objects with label and value properties
                this.agencyList = agnList.map(item => ({
                    agn_id: item.agn_id,
                    agn_name: item.agn_name
                }));
            } catch (error) {
                console.error(error);
            }
        },
        //Load items list
        async loadOffices() {
            try {
                const response = await fetch("/get-officeList");
                const officeList = await response.json();
                // Map sysList to array of objects with label and value properties
                this.officeList = officeList.map(item => ({
                    ofc_id: item.ofc_id,
                    ofc_name: item.ofc_name
                }));
            } catch (error) {
                console.error(error);
            } finally {
                this.isLoading = false;
            }
        },
    },
    mounted(){
        this.loadAgencies();
        this.loadOffices();
    }
};
</script>
