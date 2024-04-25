<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <!-- modal -->
        <Modal :show="isOpen">
            <div class="border rounded-lg border-gray-500">
                <div>
                    <div>
                        <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                            ISSP Cycle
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

                            <!-- ISSP -->
                            <div class="m-5">
                                <p class="font-bold">
                                    ISSP
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-2">
                                    <TextInput id="issp" type="text" class="my-1 block w-full" required
                                        v-model="form.issp" />
                                </div>
                            </div>

                            <!-- Year -->
                            <div class="flex flex-row justify-between">
                                <!-- Start Year -->
                                <div class="m-5 flex-1">
                                    <p class="font-bold">
                                        Start Year
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <input id="cycle_start" type="date" class="my-1 block w-full border-gray-300"
                                            required v-model="form.cycle_start" />
                                    </div>
                                </div>

                                <!-- End Year -->
                                <div class="m-5 flex-1">
                                    <p class="font-bold">
                                        End Year
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <input id="cycle_end" type="date" class="my-1 block w-full border-gray-300"
                                            required v-model="form.cycle_end" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- save / update button -->
                        <div class="mt-5 flex flex-row justify-end">
                            <div class="flex flex-row gap-3" v-show="!editMode">
                                <PrimaryButton type="submit" class="bg-blue-600" wire:click.prevent="storeCycle()"
                                    @click="save(form)">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-3" v-show="editMode">
                                <SecondaryButton @click="closeModal()">Cancel</SecondaryButton>
                                <PrimaryButton type="submit" class="bg-blue-600" wire:click.prevent="storeCycle()"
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
                            <b>NAME</b>
                        </td>
                        <td class="mx-5 p-3 text-left">
                            <b>START YEAR</b>
                        </td>
                        <td class="mx-5 p-3 text-left">
                            <b>END YEAR</b>
                        </td>
                        <td class="mx-5 p-3 text-left"><b>ACTION</b></td>
                    </tr>
                </thead>

                <!-- content -->
                <tbody>
                    <tr v-for="row in paginatedData" :key="row.id"
                        class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200"
                        @click="displayId(row.issp)">
                        <td class="mx-5 px-5 text-left align-text-top">
                            {{ row.cycle_start }}
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            {{ row.cycle_end }}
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
                            Sample ISSP
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            2022
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            2024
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
        this.getCycle();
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
                issp: null,
                cycle_start: null,
                cycle_end: null,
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
        getCycle: function () {
            axios
                .get("http://127.0.0.1:8000/get-cycle")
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
                issp: null,
                cycle_start: null,
                cycle_end: null,
            };
        },
        save: function (data) {
            this.$inertia.post("store-cycle", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.editMode = false;
                    this.getCycle();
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
            this.$inertia.post("store-cycle", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getCycle();
                },
            });
        },
        deleteRow: function (data) {
            if (!confirm("Are you sure want to remove?")) return;
            data.delete = true;
            this.$inertia.post("store-cycle", data, {
                onSuccess: (res) => {
                    this.reset();
                    this.closeModal();
                    this.getCycle();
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
