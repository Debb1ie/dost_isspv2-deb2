<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <!-- modal -->
        <Modal :show="isOpen">
            <div class="border rounded-lg border-gray-500">
                <div>
                    <div>
                        <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                            ITEM EXPENSE
                            <button @click="closeModal()">
                                <div>
                                    <font-awesome-icon icon="fa-solid fa-circle-xmark" class="text-xl rounded-full"
                                        style="color: #ffffff" />
                                </div>
                            </button>
                        </p>
                    </div>
                </div>

                <!-- input form -->
                <div class="m-5 text-gray-700">
                    <form @submit.prevent="submit">
                        <div class="border-b border-gray-400">
                            <div class="grid grid-cols-2">

                                <!-- ICT Project / Office Productivity -->
                                <div class="m-6">
                                    <p class="font-bold">
                                        ICT Project / Office Productivity <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <select
                                            class="w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300"
                                            required v-model="form.ict_office">
                                            <option disabled>Select option</option>
                                            <option>ICT Project</option>
                                            <option>Office Productivity</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Internal/Cross-Agency -->
                                <div class="m-6">
                                    <p class="font-bold">
                                        Internal/Cross-Agency
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <select
                                            class="w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300"
                                            required v-model="form.internal_cross" disabled>
                                            <option disabled>Select option</option>
                                            <option>Internal</option>
                                            <option>Cross-Agency</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Item Expense -->
                            <div class="m-5">
                                <p class="font-bold">
                                    Item Expense
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-2">
                                    <TextInput id="item_expense" type="text" class="my-1 block w-full" required
                                        v-model="form.item_expense" />
                                </div>
                            </div>
                        </div>

                        <!-- save / update button -->
                        <div class="mt-5 flex flex-row justify-end">
                            <div class="flex flex-row gap-3" v-show="!editMode">
                                <PrimaryButton type="submit" class="bg-blue-600" wire:click.prevent="storeExpense()"
                                    @click="save(form)">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-3" v-show="editMode">
                                <SecondaryButton @click="closeModal()">Cancel</SecondaryButton>
                                <PrimaryButton type="submit" class="bg-blue-600" wire:click.prevent="storeExpense()"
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
                    <tr class="border mx-5 p-3 text-left">
                        <td class="mx-5 p-3 text-left">
                            <b>ICT PROJECT/OFFICE PRODUCTIVITY</b>
                        </td>
                        <td class="mx-5 p-3 text-left">
                            <b>ITEM EXPENSE</b>
                        </td>
                        <td class="mx-5 p-3 text-left">
                            <b>CO/MODE</b>
                        </td>
                        <td class="mx-5 p-3 text-left"><b>ACTION</b></td>
                    </tr>
                </thead>

                <!-- content -->
                <tbody>
                    <tr v-for="row in paginatedData" :key="row.id"
                        class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200"
                        @click="displayId(row.ict_office)">
                        <td class="mx-5 px-5 text-left align-text-top">
                            {{ row.item_expense }}
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            {{ row.co_mode }}
                        </td>
                        <td class="mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row align-text-top mt-2">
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
                    <!-- Sample Row -->
                    <tr class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200">
                        <td class="mx-5 px-5 text-left align-text-top">
                            Office Productivity
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Equipment
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            CO
                        </td>
                        <td class="mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row align-text-top mt-2">
                                <button type="button" @click="edit(sampleRow)">
                                    <div class="flex flex-row items-center">
                                        <font-awesome-icon icon="fa-solid fa-pen" class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff" />
                                    </div>
                                </button>
                                <button type="button" @click="deleteRow(sampleRow)">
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
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import TextInput from "../TextInput.vue";
export default {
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
        this.getExpense();
    },

    data() {
        return {
            // For Show Message
            show: false,
            // === END === For Show Message
            editMode: false,
            isOpen: false,
            tableData: [],
            pageSize: 10, // Number of rows per page
            currentPage: 1, // Current page number
            form: {
                ict_office: null,
                item_expense: null,
                co_mode: null,
            },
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
        getExpense: function () {
            axios
                .get("http://127.0.0.1:8000/get-Expense")
                .then((res) => {
                    this.tableData = res.data;
                    //console.log(this.tableData);
                    //console.log(res.data);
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
                ict_office: null,
                item_expense: null,
                co_mode: null,
            };
        },
        save: function (data) {
            this.$inertia.post("store-Expense", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.editMode = false;
                    this.getExpense();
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
            data.updates = true;
            this.$inertia.post("store-Expense", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getExpense();
                },
            });
        },
        deleteRow: function (data) {
            if (!confirm("Are you sure want to remove?")) return;
            data.delete = true;
            this.$inertia.post("store-Expense", data, {
                onSuccess: (res) => {
                    this.reset();
                    this.closeModal();
                    this.getExpense();
                    console.log(res);
                },
                onError: (err) => {
                    console.log(err);
                }
            });
        },
        displayId(id) {
            console.log(id);
        },
    },
};
</script>
