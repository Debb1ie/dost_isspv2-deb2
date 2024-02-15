<template>
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <div
            class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
            id="successMessage"
            v-if="$page.props.flash.message && show"
            x-data="{shown: false, timeout: null}"
					x-init="clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000);"
        >   
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ showMessage.message }}
                    </p>
                </div>
            </div>
        </div>
        <div
            class="bg-red-100 border-t-4 border-red-500 rounded-b text-red-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
            id="deleteMessage"
            v-if="$page.props.flash.delete && show"
            x-data="{shown: false, timeout: null}"
            x-init="clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000);"
        >
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ showMessage.delete }}
                    </p>
                </div>
            </div>
        </div>
        <Modal :show="isOpen">
            <div class="border rounded-lg border-gray-500">
                <div>
                    <div>
                        <p
                            class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between"
                        >
                            Database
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

                    <i>
                        <p
                            class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex text-left"
                        >
                            Fill-in Instructions:<br />
                            Describe all databases to be created or enhanced as
                            shown in Conceptual Framework. Create a table for
                            each database.<br />
                            - Identify the IS that will make use of the database
                            identified.<br />
                            - Write the name of the database. <br />
                            - Identify how or in what form you intend to
                            store/preserve the data.
                        </p>
                    </i>
                </div>

                <div class="m-5 text-gray-700">
                    <form @submit.prevent="submit">
                        <div class="border-b border-gray-400">
                            <!-- <div class="m-5">
                                <p class="font-bold">
                                    Information System(s) Served
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-2">
                                    <TextAreaInput
                                        id="legal-basis"
                                        type="text"
                                        class="my-1 block w-11/12 bg-gray-100"
                                        required
                                    />
                                </div>
                            </div> -->
                            <div class="m-8">
                                <p class="font-bold my-1">
                                    Information System(s) Served
                                    <span class="text-red-700">*</span>
                                </p>
                                <!-- <select
                                    name="status"
                                    id="status"
                                    class="block shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300"
                                    style="width: 54rem"
                                >
                                    <option value=""></option>
                                    <option value="For Enhancement">
                                        For Enhancement
                                    </option>
                                    <option value="For Development">
                                        For Development
                                    </option>
                                </select> -->
                                <select
                                        id = "information_id"
                                        class="w-full bg-gray-200"
                                        v-model="form.information_id"
                                    >
                                        <option
                                            v-for="row in information_system"
                                            :key="row.id"
                                            :value="row.information_system_id"
                                        >
                                            {{ row.name_info_system }}
                                        </option>
                                    </select>
                            </div>

                            <div class="m-8">
                                <p class="font-bold">
                                    Name of Database
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-2 flex justify-between">
                                    <TextAreaInput
                                        id="dbname"
                                        type="text"
                                        class="mt-1 block w-11/12 border-1 border-gray-300 bg-white"
                                        required
                                        v-model="form.dbname"
                                    />
                                    <!-- <button>
                                        <font-awesome-icon
                                            icon="fa-solid fa-circle-plus"
                                            class="bg-green-500 p-1 ml-6 rounded-full"
                                            style="color: #ffffff"
                                        />
                                    </button> -->
                                </div>
                            </div>
                            <div class="mt-2 m-8">
                                <span class="flex flex-row font-bold"
                                    >Description
                                    <span class="text-red-700">*</span></span
                                >
                                <TextAreaInput
                                    id="info_system_serve"
                                    type="text"
                                    class="mt-1 block w-11/12 border-1 border-gray-300 bg-white"
                                    required
                                    v-model="form.info_system_serve"
                                />
                            </div>

                            <div class="m-8">
                                <p class="font-bold">
                                    Data Archiving / Storage Media
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-2 flex justify-between">
                                    <TextAreaInput
                                        id="data_archiving"
                                        type="text"
                                        class="mt-1 block w-11/12 border-1 border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                        required
                                        v-model="form.data_archiving"
                                    />
                                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 flex flex-row justify-end">
                            <div
                                class="flex flex-row gap-3 my-5"
                                v-show="!editMode"
                            >
                                <SecondaryButton @click="closeModal()"
                                    >Cancel</SecondaryButton
                                >
                                <PrimaryButton
                                    type="submit"
                                    class="bg-blue-600"
                                    wire:click.prevent="storeDatabase()"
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
                                    wire:click.prevent="storeDatabase()"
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

        <!-- <table class="table-auto border m-5 border-collapse">
                <thead class="border mx-5 text-white bg-blue-900">
                    <tr class="border mx-5 p-3 text-left text-white">
                        <td class="mx-5 p-3 text-left text-white"><b>Database Name</b></td>
                        <td class="mx-5 p-3 text-left text-white"><b>Status</b></td>
                        <td class="mx-5 p-3 text-left text-white"><b>Information Systems Served</b></td>
                        <td class="mx-5 p-3 text-left text-white"><b>Data Archiving / Storage Media</b></td>
                        <td class="mx-5 p-3 text-left text-white"><b>Users</b></td>
                        <td class="mx-5 p-3 text-left text-white"><b>Owner</b></td>
                        <td class="mx-5 p-3 text-left text-white"><b>Action</b></td>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200">
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            HDRP Database
                        </td>
                        <td class="mx-5 px-5 text-left align-text-top">
                            For Build-up
                        </td>
                        <td class="mx-5 px-5 text-left align-text-top">
                            <li>HDRP Online Portal</li>
                        </td>
                        <td class="mx-5 px-5 text-left align-text-top">
                            MySQL Database
                        </td>
                        <td class="mx-5 px-5 text-left align-text-top">
                            DOST Personnel
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            DOST Central Office
                        </td>
                        <td class="mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-between p-5 align-text-top">
                                <button>
                                <div class="flex flex-row items-center gap-2">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center gap-2">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table> -->

        <table class="table-auto border m-5 border-collapse">
            <col />
            <colgroup span="2"></colgroup>
            <colgroup span="2"></colgroup>
            <thead class="border mx-5 text-white bg-blue-900">
                <tr
                   
                    class="border mx-5 p-3 text-white"
                >
                    <th
                        rowspan="2"
                        scope="col"
                        class="border-r-2 border-white px-10 text-center"
                    >
                        NAME OF DATABASE
                    </th>
                    <th
                        rowspan="2"
                        scope="col"
                        class="border-r-2 border-white px-10"
                    >
                        DESCRIPTION
                    </th>
                    <th
                        rowspan="2"
                        scope="col"
                        class="border-r-2 border-white px-10"
                    >
                        STATUS
                    </th>

                    <th
                        rowspan="2"
                        scope="col"
                        class="border-r-2 border-white px-10"
                    >
                        INFORMATION SYSTEMS SERVED
                    </th>

                    <th
                        colspan="2"
                        scope="colgroup"
                        class="border-r-2 border-white px-5"
                    >
                        USERS
                    </th>
                    <th
                        rowspan="2"
                        scope="col"
                        class="border-r-2 border-white px-8"
                    >
                        OWNER
                    </th>
                    <th
                        rowspan="2"
                        scope="col"
                        class="border-r-2 border-white px-8"
                    >
                        ACTION
                    </th>
                </tr>
                <tr>
                    <th scope="col" class="border-r-2 border-white p-2">
                        INTERNAL
                    </th>
                    <th scope="col" class="border-r-2 border-white p-2">
                        EXTERNAL
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr
                    class="mx-5 text-left"
                    v-for="row in tableData"
                    :key="row.id"
                >
                    <td class="mx-5 px-5 text-left">
                        {{ row.dbname }}
                    </td>
                    <td class="mx-5 px-5 text-left">
                        {{ row.info_system_serve }}
                    </td>
                    <td class="mx-5 px-5 text-left">
                        {{ row.status }}
                    </td>
                    <td class="mx-5 px-5 text-left">
                        {{ row.name_info_system }}
                    </td>
                    <td class="mx-5 px-5 text-left">
                        {{ row.internal_user }}
                    </td>

                    <td class="mx-5 px-5 text-left">
                        {{ row.external_user }}
                    </td>
                    <td class="mx-5 px-5 text-left">
                        {{ row.owners }}
                    </td>

                    <td class="mx-5 px-5 text-left">
                        <div class="flex flex-row justify-between p-5">
                            <button type="button" @click="edit(row)">
                                <div class="flex flex-row items-center gap-2">
                                    <font-awesome-icon
                                        icon="fa-solid fa-pen"
                                        class="bg-blue-500 p-1 m-2 rounded-full"
                                        style="color: #ffffff"
                                    />
                                </div>
                            </button>
                            <button type="button" @click="deleteRow(row)">
                                <div class="flex flex-row items-center gap-2">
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
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import axios from "axios";
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        Modal,
    },
    props: ["data", "errors", "title"],
    beforeMount() {
        this.getInfoSystem();
        this.getDatabase();
    },
    data() {
        return {
            // For Show Message
            show: false,
            // === END === For Show Message
            editMode: false,
            isOpen: false,
            information_system: [], // Define the information_system variable as an empty array
            is_strategy_database:[],
            tableData: [],
            pageSize: 10,
            currentPage: 1,
            form:{
                dbname: "",
                info_system_serve: "",
                data_archiving: "",
                information_id:"",
            },
            selectedColor: "#000000",
        };
    },
    // For Show Message
    watch: {
        '$page.props.flash': {
            handler() {
                this.show = true
				// this.success = this.$page.props.flash.success
				// this.error = this.$page.props.flash.error
                if (this.timeOut) {
                    clearTimeout(this.timeOut)
                }
                this.hide()
            },
            deep: true
        },
    },
    // === END === For Show Message
    computed: {
        isSelectDisabled() {
            return this.form.calendar === "";
        },

        totalPages() {
            return Math.ceil(this.tableData.length / this.pageSize);
        },
        paginatedData() {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = startIndex + this.pageSize;
            return this.tableData.slice(startIndex, endIndex);
        },
        // For Show Message
        showMessage() {
            return this.$page.props.flash
        },
        // === END === For Show Message
    },
    methods: {
        // For Show Message
        showData() {
            this.show = true;
        },
        hide() {
            this.timeOut = setTimeout(() => {
                this.show = false
            }, 3000)
        },
        // === END === For Show Message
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

        getInfoSystem() {
            axios
            .get("http://127.0.0.1:8000/get-infosystem")
            .then((res) => {
                this.information_system = res.data; // Assign the fetched data to the information_system variable
                console.log(this.tableData);
                console.log(res.data);
            })
            .catch((error) => {
                console.error(error);
            });
        },

        getDatabase: function () {
            axios
                .get("http://127.0.0.1:8000/get-database")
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
                dbname: "",
                info_system_serve: "",
                data_archiving: "",
                information_id:"",
            };
        },
        save: function (data) {
            console.log('Data: '.data);
            this.$inertia.post("/store-database", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.editMode = false;
                    this.getInfoSystem();
                    this.getDatabase();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
        /*save: function (data) {
            axios
                .post("http://127.0.0.1:8000/store-database", data)
                .then((res) => {
                    this.reset();
                    this.closeModal();
                    this.editMode = false;
                    this.getInfoSystem();
                    this.getDatabase();
                    console.log(res);
                })
                .catch((err) => {
                    console.log(err);
                });
        },*/
        edit: function (data) {
            this.form = Object.assign({}, data);
            this.editMode = true;
            this.openModal();
        },
        update: function (data) {
            data.updates = true;
            this.$inertia.post("store-database", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getInfoSystem();
                    this.getDatabase();
                },
            });
        },
        deleteRow: function (data) {
            if (!confirm("Are you sure want to remove?")) return;
            data.delete = true;
            this.$inertia.post("store-database", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getInfoSystem();
                    this.getDatabase();
                }
            });
            
        },

    },
};
</script>
