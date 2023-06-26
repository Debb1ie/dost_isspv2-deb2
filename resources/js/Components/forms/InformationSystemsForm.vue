<template>
    <div class="mx-5 pt-5 text-gray-700 bg-white">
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
                        <p
                            class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between"
                        >
                            Proposed Information System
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
                            class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 mt-5 flex justify-evenly"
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
                                <div class="flex justify-between">
                                    <p class="font-bold">
                                        Name of Information System
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <p class="font-bold mr-36">
                                        Implementation Schedule
                                        <span class="text-red-700">*</span>
                                    </p>
                                </div>
                                <div class="mt-0 flex items-center">
                                    <TextAreaInput
                                        id="name_info_system"
                                        type="text"
                                        class="my-1 block w-4/6 h-10"
                                        required
                                        v-model="form.name_info_system"
                                    />
                                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    <Stepper />
                                    <button>
                                        <font-awesome-icon
                                            icon="fa-solid fa-circle-plus"
                                            class="bg-green-500 p-1 rounded-full"
                                            style="color: #ffffff"
                                        />
                                    </button>
                                </div>
                            </div>

                            <div class="m-3">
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
                                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                </div>
                            </div>

                            <div class="m-3">
                                <p class="font-bold">
                                    Description
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-0 flex justify-between">
                                    <TextAreaInput
                                        id="description"
                                        type="text"
                                        class="my-1 block w-full h-14"
                                        required
                                        v-model="form.description"
                                    />
                                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                </div>
                            </div>
                            <div class="m-3">
                                <div class="flex justify-between mb-2">
                                    <p class="font-bold">
                                        Status
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <p class="pl-16 ml-14 font-bold">
                                        Development Strategy
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <p class="pr-4 mr-10 font-bold">
                                        Computing Scheme
                                        <span class="text-red-700">*</span>
                                    </p>
                                </div>
                                <div class="flex justify-between">
                                    <select
                                        name="status"
                                        id="status"
                                        class="block w-4/12"
                                        v-model="form.status"
                                    >
                                        <option value="For Enhancement">
                                            For Enhancement
                                        </option>
                                        <option value="For Development">
                                            For Development
                                        </option>
                                    </select>

                                    <select
                                        name="dev_strategy"
                                        id="dev_strategy"
                                        class="mx-2 block w-4/12"
                                        v-model="form.dev_strategy"
                                    >
                                           <option value="In-house">
                                            In-house
                                        </option>
                                        <option value="Outsourced">
                                            Outsourced
                                        </option>
                                    </select>

                                    <select
                                        name="com_scheme"
                                        id="com_scheme"
                                        class="block w-4/12"
                                        v-model="form.com_scheme"
                                    >
                                        <option value="Web-based">
                                            Web-based
                                        </option>
                                        <option value="Client-Server">
                                            Client-Server
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="m-3">
                                <p class="font-bold">
                                    Internal Users
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-0 flex justify-between">
                                    <TextAreaInput
                                        id="internal_user"
                                        type="text"
                                        class="my-1 block w-full h-10"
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
                                        class="my-1 block w-full h-10"
                                        required
                                        v-model="form.external_user"
                                    />
                                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                </div>
                            </div>
                            <div class="m-3">
                                <p class="font-bold">
                                    Owners <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-0 flex justify-between">
                                    <TextAreaInput
                                        id="owners"
                                        type="text"
                                        class="my-1 mb-3 block w-full h-10"
                                        required
                                        v-model="form.owners"
                                    />
                                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 flex flex-row justify-end">
                            <div class="flex flex-row gap-3" v-show="!editMode">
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
            <thead class="border mx-5 text-white bg-blue-900">
                <tr class="border mx-5 p-3 text-left text-white">
                    <td class="mx-5 p-3 text-left text-white">
                        <b>Name of IS / Sub-System</b>
                    </td>
                    <td class="mx-5 p-3 text-left text-white"><b>Status</b></td>
                    <td class="mx-5 p-3 text-left text-white">
                        <b>Development Strategy</b>
                    </td>
                    <td class="mx-5 p-3 text-left text-white">
                        <b>Computing Scheme</b>
                    </td>
                    <td class="mx-5 p-3 text-left text-white"><b>Users</b></td>
                    <td class="mx-5 p-3 text-left text-white"><b>Owner</b></td>
                    <td class="mx-5 p-3 text-left text-white"><b>Action</b></td>
                </tr>
            </thead>
            <tbody>
                <tr
                    class="border-2 mx-5 text-left align-text-top"
                    v-for="row in tableData"
                    :key="row.id"
                >
                    <td
                        class="border-2 mx-5 px-5 pb-5 text-left align-text-top"
                    >
                        {{ row.name_info_system }}
                        {{ row.name_sub_system }}
                    </td>
                    <td class="border-2 mx-5 px-5 text-left align-text-top">
                        {{ row.status }}
                    </td>
                    <td class="border-2 mx-5 px-5 text-left align-text-top">
                        {{ row.dev_strategy }}
                    </td>
                    <td class="border-2 mx-5 px-5 text-left align-text-top">
                        {{ row.com_scheme }}
                    </td>
                    <td class="border-2 mx-5 px-5 text-left align-text-top">
                        {{ row.internal_user }}
                    </td>
                    <td class="border-2 mx-5 px-5 text-left align-text-top">
                        {{ row.owners }}
                    </td>
                    <td class="mx-5 px-5 text-left align-text-top">
                        <div
                            class="flex flex-row justify-between p-5 align-text-top"
                        >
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

        <div class="m-5 pb-5 text-gray-700 flex justify-between">
            <div>Showing 1 to 1 of 1 entries</div>
            <div>
                <button class="mx-5 border-2 bg-gray-200">Previous</button>
                <button class="mx-5 border-2 bg-gray-200">Next</button>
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
import Stepper from "../Stepper.vue";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        Modal,
        Stepper,
    },
    props: ["data", "errors", "title"],
    beforeMount() {
        this.getInfoSystem();
    },
    data() {
        return {
            editMode: false,
            isOpen: false,
            tableData: [],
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
            },
        };
    },
    methods: {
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
            this.$inertia.post("/store-infoSystem", data, {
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
            this.$inertia.post("/store-infoSystem", data);
            this.reset();
            this.closeModal();
            this.getInfoSystem();
        },
    },
};
</script>
