<template>
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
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
        <Modal :show="isOpen">
            <div class="border rounded-lg border-gray-500">
                <div>
                    <div>
                        <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                            USER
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
                                            id="lib_office"
                                            required
                                            v-model="form.off_id"
                                        >
                                            <option
                                                v-for="row in tbl_library_offices"
                                                :key="row.off_id"
                                                :value="row.off_id"
                                            >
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
                                            required
                                            v-model="form.access_lvl"
                                        >
                                            <option></option>
                                            <option>Admin</option>
                                            <option>Agency/Office</option>
                                            <option>Super Admin</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">
                                        Designation<span class="text-red-700"
                                            >*</span
                                        >
                                    </p>
                                    <div class="mt-2">
                                        <TextInput
                                            id="designation"
                                            type="text"
                                            class="my-1 block w-full"
                                            required
                                            v-model="form.designation"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-4">
                                <div class="m-3">
                                    <p class="font-bold">
                                        First Name<span class="text-red-700"
                                            >*</span
                                        >
                                    </p>
                                    <div class="mt-2">
                                        <TextInput
                                            id="fn_name"
                                            type="text"
                                            class="my-1 block w-full"
                                            required
                                            v-model="form.fn_name"
                                        />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">Middle Name</p>
                                    <div class="mt-2">
                                        <TextInput
                                            id="md_name"
                                            type="text"
                                            class="my-1 block w-full"
                                            v-model="form.md_name"
                                        />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">
                                        Last Name<span class="text-red-700"
                                            >*</span
                                        >
                                    </p>
                                    <div class="mt-2">
                                        <TextInput
                                            id="ln_name"
                                            type="text"
                                            class="my-1 block w-full"
                                            required
                                            v-model="form.ln_name"
                                        />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">Suffix Name</p>
                                    <div class="mt-2">
                                        <TextInput
                                            id="sx_name"
                                            type="text"
                                            class="my-1 block w-full"
                                            v-model="form.sx_name"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2">
                                <div class="m-3">
                                    <p class="font-bold">
                                        Email Address<span class="text-red-700"
                                            >*</span
                                        >
                                    </p>
                                    <div class="mt-2">
                                        <TextInput
                                            id="email"
                                            type="email"
                                            class="my-1 block w-full"
                                            required
                                            v-model="form.email"
                                        />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">
                                        Contact Number/s<span
                                            class="text-red-700"
                                            >*</span
                                        >
                                    </p>
                                    <div class="mt-2">
                                        <TextInput
                                            id="contact_no"
                                            type="text"
                                            class="my-1 block w-full"
                                            maxlength="11"
                                            required
                                            v-model="form.contact_no"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2">
                                <div class="m-3">
                                    <p class="font-bold">
                                        Username<span class="text-red-700"
                                            >*</span
                                        >
                                    </p>
                                    <div class="mt-2">
                                        <TextInput
                                            id="username"
                                            type="text"
                                            class="my-1 block w-full"
                                            required
                                            v-model="form.username"
                                        />
                                    </div>
                                </div>

                                <div class="m-3">
                                    <p class="font-bold">
                                        Password<span class="text-red-700"
                                            >*</span
                                        >
                                    </p>
                                    <div class="mt-2">
                                        <TextInput
                                            id="password"
                                            type="password"
                                            class="my-1 block w-full"
                                            required
                                            v-model="form.password"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 flex flex-row justify-end">
                            <div class="flex flex-row gap-3" v-show="!editMode">
                                <!-- <SecondaryButton @click="closeModal()"
                                    >Cancel</SecondaryButton
                                > -->
                                <PrimaryButton
                                    type="submit"
                                    class="bg-blue-600"
                                    wire:click.prevent="storeFunding()"
                                    @click="save(form)"
                                >
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-3" v-show="editMode">
                                <SecondaryButton @click="closeModal()"
                                    >Cancel</SecondaryButton
                                >
                                <PrimaryButton
                                    type="submit"
                                    class="bg-blue-600"
                                    wire:click.prevent="storeFunding()"
                                    @click="update(form)"
                                >
                                    Update
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

        <div class="mx-5">
            <div class="flex flex-row justify-between p-5">
                <PrimaryButton
                    type="submit"
                    style="color: none"
                    @click="openModal(true)"
                >
                    <div
                        class="flex flex-row justify-center items-center gap-2"
                    >
                        <font-awesome-icon icon="fa-solid fa-square-plus" />
                        <span>Add New</span>
                    </div>
                </PrimaryButton>

                <div class="relative text-gray-600">
                    <input
                        type="search"
                        name="search"
                        placeholder="Search"
                        class="bg-white h-10 px-5 pr-10 rounded-full text-sm focus:outline-none"
                    />
                    <button
                        type="submit"
                        class="absolute right-0 top-0 mt-3 mr-4"
                    >
                        <svg
                            class="h-4 w-4 fill-current"
                            xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink"
                            version="1.1"
                            id="Capa_1"
                            x="0px"
                            y="0px"
                            viewBox="0 0 56.966 56.966"
                            style="enable-background: new 0 0 56.966 56.966"
                            xml:space="preserve"
                            width="512px"
                            height="512px"
                        >
                            <path
                                d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23  s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92  c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17  s-17-7.626-17-17S14.61,6,23.984,6z"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <table class="ml-11 table-auto border m-3 border-collapse w-11/12">
            <thead class="border text-white bg-blue-900">
                <tr class="border p-3 text-center text-white">
                    <td class="p-3 text-white"><b>OFFICE</b></td>
                    <td class="p-3 text-white"><b>NAME</b></td>
                    <td class="p-3 text-white">
                        <b>EMAIL ADDRESS</b>
                    </td>
                    <td class="p-3 text-white">
                        <b>ACCESS LEVEL</b>
                    </td>
                    <td class="p-3 text-white"><b>ACTION</b></td>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="row in paginatedData"
                    :key="row.id"
                    class="border mx-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200"
                >
                    <td class="border px-4 py-2">
                        {{ row.offc_name }} ({{ row.offc_code }})
                    </td>

                    <td class="border px-4 py-2">
                        {{ row.fn_name }} {{ row.md_name }} {{ row.ln_name }}
                        {{ row.sx_name }}
                    </td>
                    <td class="border px-4 py-2">{{ row.email }}</td>
                    <td class="border px-4 py-2">{{ row.access_lvl }}</td>
                    <td class="border px-4 text-left align-text-top">
                        <div
                            class="flex flex-row justify-center align-text-top mt-2"
                        >
                            <button type="button" @click="edit(row)">
                                <div class="flex flex-row items-center">
                                    <font-awesome-icon
                                        icon="fa-solid fa-pen"
                                        class="bg-blue-500 p-1 m-2 rounded-full"
                                        style="color: #ffffff"
                                    />
                                </div>
                            </button>
                            <button type="button" @click="deleteRow(row)">
                                <div class="flex flex-row items-center">
                                    <font-awesome-icon
                                        icon="fa-solid fa-trash-can"
                                        class="bg-red-500 p-1 m-2 rounded-full"
                                        style="color: #ffffff"
                                    />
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
                        <li
                            class="page-item"
                            :class="{ disabled: currentPage === 1 }"
                        >
                            <a
                                class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                @click="prevPage"
                                >Previous</a
                            >
                        </li>
                        <li
                            class="page-item"
                            v-for="pageNumber in totalPages"
                            :key="pageNumber"
                            :class="{ active: pageNumber === currentPage }"
                        >
                            <a
                                class="page-link bg-blue-600 text-white p-2 border-black border cursor-pointer"
                                @click="changePage(pageNumber)"
                                >{{ pageNumber }}</a
                            >
                        </li>
                        <li
                            class="page-item"
                            :class="{ disabled: currentPage === totalPages }"
                        >
                            <a
                                class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                @click="nextPage"
                                >Next</a
                            >
                        </li>
                    </div>
                </ul>
            </nav>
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
