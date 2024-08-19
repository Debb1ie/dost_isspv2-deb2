<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                             Funding Source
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
                            <input type="hidden" v-model="frmModal.fnd_id"/>
                            <span class="flex flex-row label-text">Funding Source Code</span>
                            <TextInput id="fnd_code" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                    required v-model="frmModal.fnd_code" @input="clearError('fnd_code')"/>
                                <p v-if="errors.fnd_code" class="text-red-500 text-sm text-error">{{ errors.fnd_code[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Funding Source Name</span>
                            <TextInput id="fnd_name" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModal.fnd_name" @input="clearError('fnd_name')"/>
                                <p v-if="errors.fnd_name" class="text-red-500 text-sm text-error">{{ errors.fnd_name[0] }}</p>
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
                                @click="saveFunding">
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
                        <input @input="fundingSourceTable.search(searchQuery)" v-model="searchQuery" type="text" placeholder="Search..."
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
            <div class= "max-h-[500px] overflow-y-auto mb-6 mr-6 " v-infinite-scroll="fundingSourceTable.loadMore">
                <table class="w-full table-auto border border-collapse ">
                    <thead class="border bg-container  z-10 sticky top-[-1px]">
                        <tr class="border mx-5 text-left">
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                <div class="flex items-center">
                                    <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="fundingSourceTable.sortColumn('fnd_code')">
                                        <!-- Render both up and down arrows -->
                                        <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                        <span class="hover:text-gray-500">▼</span>
                                    </div>
                                    <div class="text-left">FUNDING SOURCE CODE</div>
                                </div>
                            </td>
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                <div class="flex items-center">
                                    <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="fundingSourceTable.sortColumn('fnd_name')">
                                        <!-- Render both up and down arrows -->
                                        <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                        <span class="hover:text-gray-500">▼</span>
                                    </div>
                                    <div class="text-left">FUNDING SOURCE</div>
                                </div>
                            </td>
                        </tr>
                    </thead>
                    <template v-if="fundingSourceTable.data.value.length > 0">
                        <tbody>
                            <tr v-for="(row,index) in fundingSourceTable.data.value" :key="row.fnd_id"
                                class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200 text-sm"
                                @click="edit_data(index)">
                                <td class="border px-4 py-2">
                                    {{ row.fnd_code }}
                                </td>
                                <td class="border px-4 py-2 truncate-text">
                                    {{ row.fnd_name }}
                                </td>
                            </tr>
                        </tbody>
                    </template>
                    <template v-else-if="fundingSourceTable.checker.value == true && fundingSourceTable.loading_stat.value != ''">
                        <tr>
                            <td colspan="4"
                                class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                Loading data...</td>
                        </tr>
                    </template>
                    <template v-else-if="fundingSourceTable.checker.value == false">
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
<script>
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import TextInput from "../TextInput.vue";
import Swal from "sweetalert2";

import { vInfiniteScroll } from '@vueuse/components'
import { useTableData } from "../composables/tables.js";

export default {
    setup(){
        const fundingSourceTable  = useTableData('/get-funding-with-pagination', 'fnd_id');
        return {fundingSourceTable};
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
    },
    props: ["data", "errors", "title"],
    beforeMount() {

    },
    data() {
        return {
            frmModal: {
                fnd_id: 0,
                fnd_code: "",
                fnd_name: "",
            },
            errors: {},
            editMode: false,
            isOpen: false,
            tableData: [],
            sortBy: 'fnd_id', 
            sortDir: 'asc', 
            searchQuery: "",
            keyTable: 0,
            apiRoute: '/get-funding',
            columns: {
                'FUNDING SOURCE CODE': 'fnd_code',
                'FUNDING SOURCE': 'fnd_name',
            },
            sortableColumns: ['FUNDING SOURCE CODE', 'FUNDING SOURCE'],
            tableRowID: 'fnd_id',
            isLoading: true,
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
                    row.fnd_code.toLowerCase().includes(searchLower) ||
                    row.fnd_name.toLowerCase().includes(searchLower) 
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
                fnd_id: 0,
                fnd_code: "",
                fnd_name: "",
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
            this.keyTable++;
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
        
        //Get Funding Source List
        async getFundingSources() {
            await axios
                .get("/get-funding")
                .then((res) => {
                    this.tableData = res.data;
                    this.isLoading = false;
                })
                .catch();
        },
        //Edit funding source record
        edit_data(index) {
            this.editMode = true;

            const record = this.fundingSourceTable.data.value[index];

            this.frmModal = {
                fnd_id : record.fnd_id,
                fnd_code : record.fnd_code,
                fnd_name : record.fnd_name
            };
            this.isOpen = true;
        },
        //Save Funding Source record
        async saveFunding() {
            try {
                this.isLoading = true;
                const msg = this.editMode === false ? 'added' : 'updated';
                const response = await axios.post('/store-funding', this.frmModal, {
                    headers: {
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    }
                });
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
                        title: 'Funding Source '+ msg +' successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal();
                        this.isLoading = true;
                        //Display to table ict projects
                        this.getFundingSources();
                        this.fundingSourceTable.resetTable();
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
        //Delete record for Funding Source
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
                    if(this.frmModal.fnd_id){
                        try {
                            fetch('/del-funding/' + this.frmModal.fnd_id, {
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
                                    title: 'Funding Source deleted successfully.',
                                    confirmButtonColor: '#0c6bcb',
                                }).then(() => {
                                    this.closeModal();
                                    this.isLoading = true;
                                    this.getFundingSources();
                                    this.fundingSourceTable.resetTable();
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
    },
    mounted(){
        this.getFundingSources();
    }
};
</script>
