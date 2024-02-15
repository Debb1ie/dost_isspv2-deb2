<template>
    <div class="mx-5 pt-5 text-gray-700 bg-white">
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
                            PROPOSED INFORMATION SYSTEM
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
                            class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex justify-evenly"
                        >
                            Fill-in Instructions:<br />
                            Fill out this form as many as there are ISs,
                            including its sub-systems (SSs).<br />
                            - List all ISs proposed for development or for
                            enhancement as shown in Conceptual Framework.<br />
                            - Describe each IS in terms of its performance
                            indicator/s in relation to relevant MFOs, salient
                            features and major information generated.<br />
                            - Write whether the identified IS is for development
                            or for enhancement.<br />
                            - Indicate whether the IS for in-house development,
                            outsourcing, or a combination of both. The use of
                            ready-made software or off-the-shelf software may
                            also be considered as another option.<br />
                            - State the proposed computing scheme for each
                            IS/SS.<br />
                            - Indicate the specific office/group/unit within the
                            organization that specifically use the IS (internal
                            user/s).<br />
                            - Indicate all entities that are outside of the
                            organization but make use of the system (external
                            user/s).<br />
                            - Indicate the organizational unit for which the IS
                            was developed (owner).
                        </p>
                    </i>
                </div>

                <div class="m-5 text-gray-700">
                    <form @submit.prevent="submit">
                        <div class="border-b border-gray-400">
                            <div class="m-3">
                                <!-- <div class="flex justify-between">
                                    <p class="font-bold">
                                        Name of Information System
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <p class="font-bold">
                                        Sub-System
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <p class="font-bold ">
                                        Parent Information System
                                        <span class="text-red-700">*</span>
                                    </p>

                                </div> -->
                                <div class="mt-0 flex items-center gap-5">
                                    <div>
                                        <p class="font-bold">
                                            Name of Information System
                                            <span class="text-red-700">*</span>
                                            <span class="ml-9">
                                                <input
                                                    id="checked-checkbox"
                                                    type="checkbox"
                                                    value=""
                                                    class="rounded-full w-4 h-4 mb-1 mr-2 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500"
                                                />
                                                <label for="web-based" class=""
                                                    >Sub System</label
                                                >
                                            </span>
                                        </p>
                                        <TextAreaInput
                                            id="name_info_system"
                                            type="text"
                                            class="my-1 block h-10 border border-gray-300"
                                            style="width: 35.5rem"
                                            required
                                            v-model="form.name_info_system"
                                        />
                                    </div>

                                    <div>
                                        <p class="font-bold">
                                            Parent Information System
                                            <span class="text-red-700">*</span>
                                        </p>

                                        <select
                                            name="calendar"
                                            id="calendar"
                                            style="width: 23rem"
                                            class="bg-gray-300 block shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300"
                                            disabled
                                            v-model="form.calendar"
                                        >
                                            <option value="For Enhancement">
                                                For Enhancement
                                            </option>
                                            <option value="For Development">
                                                For Development
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="m-3">
                                <p class="font-bold">
                                    Name of Sub-System
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-0 mr-4 flex justify-between">
                                    <TextAreaInput
                                        id="name_sub_system"
                                        type="text"
                                        style="width: 35.5rem"
                                        class="my-1 block h-10"
                                        required
                                        v-model="form.name_sub_system"
                                    />
                                </div>
                            </div> -->

                            <div class="m-3">
                                <p class="font-bold">
                                    Description
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-0 flex justify-between">
                                    <TextAreaInput
                                        id="description"
                                        type="text"
                                        class="my-1 block w-full h-14 border-gray-300"
                                        required
                                        v-model="form.description"
                                    />
                                </div>
                            </div>
                            <div class="m-3">
                                <div class="flex justify-between">
                                    <div>
                                        <p class="font-bold my-1">
                                            Status
                                            <span class="text-red-700">*</span>
                                        </p>
                                        <select
                                            name="status"
                                            id="status"
                                            class="block w-80 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300"
                                            v-model="form.status"
                                        >
                                            <option value="For Enhancement">
                                                For Enhancement
                                            </option>
                                            <option value="For Development">
                                                For Development
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <p class="font-bold my-1">
                                            Development Strategy
                                            <span class="text-red-700">*</span>
                                        </p>
                                        <select
                                            name="dev_strategy"
                                            id="dev_strategy"
                                            class="block w-80 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300"
                                            v-model="form.dev_strategy"
                                        >
                                            <option value="In-house">
                                                In-house
                                            </option>
                                            <option value="Outsourced">
                                                Outsourced
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <p class="font-bold my-1">
                                            Computing Scheme
                                            <span class="text-red-700">*</span>
                                        </p>
                                        <div
                                            class="flex flex-row gap-4 align-middle justify-center my-3"
                                        >
                                            <div class="">
                                                <input
                                                    type="radio"
                                                    class="h-3 w-3 mb-1"
                                                    name="com_scheme"
                                                    id="com_scheme"
                                                    value="Web Based"
                                                />
                                                <label for="web-based" class="">
                                                    Web Based</label
                                                >
                                            </div>
                                            <div class="">
                                                <input
                                                    type="radio"
                                                    class="h-3 w-3 mb-1"
                                                    name="com_scheme"
                                                    id="com_scheme"
                                                    value="Client Server"
                                                />
                                                <label
                                                    for="client-server"
                                                    class=""
                                                >
                                                    Client Server</label
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-between">
                                <div class="m-3">
                                    <p class="font-bold">
                                        Internal Users
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-0 flex justify-between">
                                        <TextAreaInput
                                            id="internal_user"
                                            type="text"
                                            class="my-1 block w-72 h-10 border-gray-300"
                                            required
                                            v-model="form.internal_user"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>
                                <div class="m-3">
                                    <p class="font-bold">
                                        External Users
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-0 flex justify-between">
                                        <TextAreaInput
                                            id="external_user"
                                            type="text"
                                            class="my-1 block w-72 h-10 border-gray-300"
                                            required
                                            v-model="form.external_user"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>
                                <div class="m-3">
                                    <p class="font-bold">
                                        Owners
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-0 flex justify-between">
                                        <TextAreaInput
                                            id="owners"
                                            type="text"
                                            class="my-1 mb-3 block w-72 h-10 border-gray-300"
                                            required
                                            v-model="form.owners"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-row justify-between">
                            <div>
                                <p class="font-bold">
                                    Implementation Schedule
                                    <span class="text-red-700">*</span>
                                </p>
                                <StepperOutside class="mt-5" />
                            </div>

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
                                    wire:click.prevent="storeInfoSystem()"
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
                                    wire:click.prevent="storeInfoSystem()"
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

        <table class="table-auto border m-5 border-collapse">
            <col />
            <colgroup span="2"></colgroup>
            <colgroup span="2"></colgroup>
            <thead class="border mx-5 text-white bg-blue-900">
                <tr class="border mx-5 p-3 text-white">
                    <th
                        rowspan="2"
                        scope="col"
                        class="border-r-2 border-white px-20 text-center"
                    >
                        NAME OF IS/SUB-SYSTEM
                    </th>
                    <th
                        rowspan="2"
                        scope="col"
                        class="border-r-2 border-white px-16"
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

                    <!-- <td rowspan="2"></td> -->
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
                    v-for="row in paginatedData"
                    :key="row.id"
                >
                    <td class="mx-5 px-5 text-left">
                        {{ row.name_info_system }}
                        {{ row.name_sub_system }}
                    </td>
                    <td class="mx-5 px-5 text-left">
                        {{ row.description }}
                    </td>
                    <td class="mx-5 px-5 text-left">
                        {{ row.status }}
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
import Stepper from "../Stepper.vue";
import StepperOutside from "../StepperOutside.vue";

// import verte from "verte";
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        Modal,
        Stepper,
        StepperOutside,
        // verte,
    },
    props: ["data", "errors", "title"],
    beforeMount() {
        this.getInfoSystem();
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
                name_info_system: "",
                name_sub_system: "",
                description: "",
                status: "",
                dev_strategy: "",
                com_scheme: "",
                internal_user: "",
                external_user: "",
                owners: "",
                calendar: "",
            },
            selectedColor: "#000000", // Initial color value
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

        handleCheckboxChange(event) {
            if (event.target.checked) {
                this.form.calendar = ""; // Reset the select value
            }
        },
        updateColor(event) {
            this.selectedColor = event.target.value;
        },
        getInfoSystem: function () {
            axios
                .get("http://127.0.0.1:8000/get-infosystem")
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
                name_info_system: "",
                name_sub_system: "",
                description: "",
                status: "",
                dev_strategy: "",
                com_scheme: "",
                internal_user: "",
                external_user: "",
                owners: "",
            };
        },
        save: function (data) {
            this.$inertia.post("store-infoSystem", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.editMode = false;
                    this.getInfoSystem();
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
            this.$inertia.post("store-infoSystem", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getInfoSystem();
                },
            });
        },
        deleteRow: function (data) {
            if (!confirm("Are you sure want to remove?")) return;
            data.delete = true;
            this.$inertia.post("store-infoSystem", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getInfoSystem();
                },
            });
            
        },
    },
};
</script>


