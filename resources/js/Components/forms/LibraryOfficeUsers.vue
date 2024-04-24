<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
         <!-- modal -->
        <Modal :show="isOpen">
            <div class="border rounded-lg border-gray-500">
                <div>
                    <div>
                        <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                            USER
                            <button @click="closeModal()">
                                <div>
                                    <font-awesome-icon icon="fa-solid fa-circle-xmark" class="text-xl rounded-full"
                                        style="color: #ffffff" />
                                </div>
                            </button>
                        </p>
                    </div>
                </div>

                <div class="m-3 text-gray-700">
                    <form @submit.prevent="submit">
                        <div class="border-b border-gray-400">
                            <div class="grid grid-cols-3">
                                <div class="m-3">
                                    <p class="font-bold">
                                        Office
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <select
                                            class="w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300"
                                            id="lib_office" required v-model="form.off_id">
                                            <option v-for="row in tbl_library_offices" :key="row.off_id"
                                                :value="row.off_id">
                                                {{ row.offc_code }}
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">
                                        Access Level
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <select
                                            class="w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300"
                                            required v-model="form.access_lvl">
                                            <option></option>
                                            <option>Admin</option>
                                            <option>Agency/Office</option>
                                            <option>Super Admin</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">
                                        Designation<span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <TextInput id="designation" type="text" class="my-1 block w-full" required
                                            v-model="form.designation" />
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-4">
                                <div class="m-3">
                                    <p class="font-bold">
                                        First Name<span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <TextInput id="fn_name" type="text" class="my-1 block w-full" required
                                            v-model="form.fn_name" />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">Middle Name</p>
                                    <div class="mt-2">
                                        <TextInput id="md_name" type="text" class="my-1 block w-full"
                                            v-model="form.md_name" />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">
                                        Last Name<span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <TextInput id="ln_name" type="text" class="my-1 block w-full" required
                                            v-model="form.ln_name" />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">Suffix Name</p>
                                    <div class="mt-2">
                                        <TextInput id="sx_name" type="text" class="my-1 block w-full"
                                            v-model="form.sx_name" />
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2">
                                <div class="m-3">
                                    <p class="font-bold">
                                        Email Address<span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <TextInput id="email" type="email" class="my-1 block w-full" required
                                            v-model="form.email" />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">
                                        Contact Number/s<span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <TextInput id="contact_no" type="text" class="my-1 block w-full" maxlength="11"
                                            required v-model="form.contact_no" />
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2">
                                <div class="m-3">
                                    <p class="font-bold">
                                        Username<span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <TextInput id="username" type="text" class="my-1 block w-full" required
                                            v-model="form.username" />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">
                                        Password<span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <TextInput id="password" type="password" class="my-1 block w-full" required
                                            v-model="form.password" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 flex flex-row justify-end">
                            <div class="flex flex-row gap-3" v-show="!editMode">
                                <!-- <SecondaryButton @click="closeModal()"
                                    >Cancel</SecondaryButton
                                > -->
                                <PrimaryButton type="submit" class="bg-blue-600" wire:click.prevent="storeFunding()"
                                    @click="save(form)">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-3" v-show="editMode">
                                <SecondaryButton @click="closeModal()">Cancel</SecondaryButton>
                                <PrimaryButton type="submit" class="bg-blue-600" wire:click.prevent="storeFunding()"
                                    @click="update(form)">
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
                        <input type="search" name="search" placeholder="Search..."
                            class="btn-circular h-10 px-5 pr-1 text-sm focus:outline-none square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" />
                        <button type="submit" class="absolute left-0 top-0 mt-2 ml-3 text-white">
                            <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="white" />
                        </button>
                    </div>

                    <button type="submit" class="btn-circular square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="openModal(true)">
                        <div class="flex flex-row justify-center items-center gap-2">
                            <font-awesome-icon icon="fa-solid fa-square-plus" />
                            <span>Add New</span>
                        </div>
                    </button>
                </div>
            </div>

            <table class="w-full table-auto border border-collapse mr-6">
                <thead class="border mx-5 bg-container">
                    <tr class="border p-3 text-center">
                        <td class="p-3"><b>NAME</b></td>
                        <td class="p-3"><b>AGENCY / OFFICE</b></td>
                        <td class="p-3">
                            <b>ACCESS LEVEL</b>
                        </td>
                        <td class="p-3">
                            <b>EMAIL ADDRESS</b>
                        </td>
                        <td class="p-3"><b>ACTION</b></td>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in paginatedData" :key="row.id"
                        class="border mx-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200">
                        <td class="border px-4 py-2">
                            {{ row.usr_fname }} {{ row.usr_mname }} {{ row.usr_lname }}
                        </td>
                        <td class="border px-4 py-2">
                            {{ row.agn_name }} ({{ row.agn_code }})
                        </td>
                        
                        <td class="border px-4 py-2">{{ row.role_name }}</td>
                        <td class="border px-4 py-2">{{ row.email }}</td>
                        <td class="border px-4 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button type="button" @click="edit(row)">
                                    <div class="flex flex-row items-center">
                                        <font-awesome-icon icon="fa-solid fa-pen" class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff" />
                                    </div>
                                </button>
                                <button type="button" @click="deleteRow(row)">
                                    <div class="flex flex-row items-center">
                                        <font-awesome-icon icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full" style="color: #ffffff" />
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- <div class="m-3 pb-5 text-gray-700 flex justify-between">
                <div>Showing 1 to 10 of 3 entries</div>
                <div>
                    <button class="mx-5 border-2 bg-gray-200">Previous</button>
                    <button class="mx-5 border-2 bg-gray-200">Next</button>
                </div>
            </div> -->
            <!-- <Pagination /> -->

            <div class="mt-6 flex justify-between p-5">
                <p class="text-center ml-6">
                    Showing
                    {{
                    Math.min(
                        paginatedData.length,
                        pageSize * (currentPage - 1) + 1
                    )
                }}
                    to
                    {{ Math.min(pageSize * currentPage, paginatedData.length) }} of
                    {{ paginatedData.length }} entries
                </p>
                <nav>
                    <ul class="pagination">
                        <div class="flex justify-end px-6">
                            <li class="page-item" :class="{ disabled: currentPage === 1 }">
                                <a class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                    @click="prevPage">Previous</a>
                            </li>
                            <li class="page-item" v-for="pageNumber in totalPages" :key="pageNumber"
                                :class="{ active: pageNumber === currentPage }">
                                <a class="page-link bg-container text-black p-2 border-black border cursor-pointer"
                                    @click="changePage(pageNumber)">{{ pageNumber }}</a>
                            </li>
                            <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                                <a class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                    @click="nextPage">Next</a>
                            </li>
                        </div>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</template>

<script>
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextInput from "../TextInput.vue";
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import axios from "axios";
import Pagination from "../Pagination.vue";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        Modal,
        Pagination,
    },
    props: ["data", "errors", "title"],

    beforeMount() {
        this.getOfficeUsers();
        this.getOffice();
    },

    data() {
        return {
            editMode: false,
            isOpen: false,
            tableData: [],
            tbl_library_offices: [],
            pageSize: 10, // Number of rows per page
            currentPage: 1, // Current page number
            form: {
                off_id: null,
                access_lvl: null,
                designation: null,
                fn_name: null,
                md_name: null,
                ln_name: null,
                sx_name: null,
                email: null,
                password: null,
            },
        };
    },

    computed: {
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
        changePage(pageNumber) {
            this.currentPage = pageNumber;
        },
        prevPage() {
            if (this.currentPage > 1) {
                this.currentPage--;
            }
        },
        nextPage() {
            if (this.currentPage < this.totalPages) {
                this.currentPage++;
            }
        },

        getOffice: function () {
            axios
                .get("http://127.0.0.1:8000/get-office")
                .then((res) => {
                    this.tbl_library_offices = res.data;
                    console.log(this.tableData);
                    console.log(res.data);
                })
                .catch();
        },

        getOfficeUsers: function () {
            axios
                .get("http://127.0.0.1:8000/get-office-user")
                .then((res) => {
                    this.tableData = res.data;
                    console.log(this.tableData);
                    console.log(res.data);
                })
                .catch();
        },
        openModal: function () {
            this.isOpen = true;
        },
        closeModal: function () {
            this.isOpen = false;
            this.reset();
            this.editMode = false;
        },
        reset: function () {
            this.form = {
                off_id: null,
                access_lvl: null,
                designation: null,
                fn_name: null,
                md_name: null,
                ln_name: null,
                sx_name: null,
                email: null,
                password: null,
            };
        },
        save: function (data) {
            this.$inertia.post("/store-offices-users", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.editMode = false;
                    this.getOfficeUsers();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
        edit: function (data) {
            this.form = Object.assign({}, data);
            this.editMode = true;
            this.openModal();
        },

        update: function (data) {
            this.$inertia.post("store-offices-users", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getOfficeUsers();
                },
            });
        },
        deleteRow: function (data) {
            if (!confirm("Are you sure want to remove?")) return;
            data.delete = true;
            this.$inertia.post("/store-offices-users", data);
            this.reset();
            this.closeModal();
            this.getOfficeUsers();
        },
    },
};
</script>
