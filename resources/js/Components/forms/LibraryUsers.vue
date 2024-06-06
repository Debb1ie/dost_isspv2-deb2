<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                             User Account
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
                            <input type="hidden" v-model="frmModal.cat_id"/>
                            <span class="flex flex-row label-text">ICT Item Category</span>
                            <TextInput id="cat_name" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none" placeholder="ICT Equipment, Printing Equipment, etc."
                                    required v-model="frmModal.cat_name" @input="clearError"/>
                                <p v-if="errors.cat_name" class="text-red-500 text-sm text-error">{{ errors.cat_name[0] }}</p>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div class="flex flex-row gap-1" v-show="!editMode">
                                <SecondaryButton class="border-btn text-base" @click="closeModal()">Cancel</SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="saveUserAccount">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton class="border-btn text-base"
                                    @click="delRecord">
                                    Delete
                                </SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="saveUserAccount">
                                    Update
                                </PrimaryButton>
                            </div>
                        </div>
                    </form> 
                </div>
            </div>
        </Modal>

        <div class="mt-6 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mb-4 mr-4 ml-4">
            <div class="">
                <div class="flex flex-row justify-between p-5">
                    <div class="relative">
                        <input @input="filterTable" v-model="searchQuery" type="text" placeholder="Search..."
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
            <table class="w-full table-auto border border-collapse mr-6 mb-6">
                <thead class="border bg-container">
                    <tr class="border mx-5 text-left">
                        <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                            <div class="flex items-center">
                                <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="sortColumn('usr_lname')">
                                    <!-- Render both up and down arrows -->
                                    <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                    <span class="hover:text-gray-500">▼</span>
                                </div>
                                <div class="text-left">NAME</div>
                            </div>
                        </td>
                        <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                            AGENCY / OFFICE
                        </td>
                        <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                            <div class="flex items-center">
                                <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="sortColumn('usr_level')">
                                    <!-- Render both up and down arrows -->
                                    <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                    <span class="hover:text-gray-500">▼</span>
                                </div>
                                <div class="text-left">ACCESS LEVEL</div>
                            </div>
                        </td>
                        <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                            EMAIL
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(row,index) in filteredData" :key="row.usr_id"
                        class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200 text-sm"
                        @click="edit_data(index)">
                        <td class="border px-4 py-2">
                             {{ row.usr_fname }}
                        </td>
                    </tr>
                </tbody>
            </table>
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
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextInput,
        Modal,
    },
    props: ["data", "errors", "title"],
    beforeMount() {

    },
    data() {
        return {
            frmModal: {
                cat_id: 0,
                cat_name: "",
            },
            errors: {},
            editMode: false,
            isOpen: false,
            tableData: [],
            sortBy: '', 
            sortDir: 'asc', 
            searchQuery: "",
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
                    row.usr_fname.toLowerCase().includes(searchLower) ||
                    row.usr_lname.toLowerCase().includes(searchLower) ||
                    row.email.toLowerCase().includes(searchLower)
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
                cat_id: 0,
                cat_name: "",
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
            this.filteredData;
        },
        clearError() {
            // Check if the field is not empty
            if (this.frmModal.cat_name) {
                // Clear error for a specific field
                this.errors.cat_name = null;
            } else {
                // If the field is empty, show the error message again
                this.errors.cat_name = ['This field is required.'];
            }
        },
        
        //Get User Accounts List
        async getUserList() {
            await axios
                .get("/get-users")
                .then((res) => {
                    this.tableData = res.data;
                })
                .catch();
        },
        //Edit User Accounts record
        edit_data(index) {
            this.editMode = true;
            const record = this.tableData[index];
            this.frmModal = {
                cat_id : record.cat_id,
                cat_name : record.cat_name,
            };
            this.isOpen = true;
        },
        //Save User Account record
        async saveUserAccount() {
            try {
                const response = await axios.post('/store-user', this.frmModal, {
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
                        title: 'User Account added successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        //Display to table User Accounts
                        this.getUserList();
                        this.closeModal();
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
        //Delete record for User Account
        delRecord(){
            Swal.fire({
                title: "Are you sure you want to delete this record?",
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
                    if(this.frmModal.usr_id){
                        try {
                            fetch('/del-user/' + this.frmModal.usr_id, {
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
                                this.getUserList();
                                this.closeModal();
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
        this.getUserList();
    }
};
</script>
