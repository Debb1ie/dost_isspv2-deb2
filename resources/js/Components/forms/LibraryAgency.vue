<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                             Agency / Institution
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
                            <input type="hidden" v-model="frmModal.agn_id"/>
                            <span class="flex flex-row label-text">Name of Agency</span>
                            <TextInput id="agn_name" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModal.agn_name" @input="clearError('agn_name')"/>
                                <p v-if="errors.agn_name" class="text-red-500 text-sm text-error">{{ errors.agn_name[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Alias <i>(short name)</i></span>
                            <TextInput id="agn_code" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                    required v-model="frmModal.agn_code" @input="clearError('agn_code')"/>
                                <p v-if="errors.agn_code" class="text-red-500 text-sm text-error">{{ errors.agn_code[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Agency Group</span>
                            <select name="agn_group" id="agn_group"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" v-model="frmModal.agn_group">
                                    <option value="0">
                                        Office of the Secretary
                                    </option>
                                    <option value="1">
                                        Regional Offices
                                    </option>
                                    <option value="2">
                                        Sectoral Planning Councils
                                    </option>
                                    <option value="3">
                                        Collegial Bodies
                                    </option>
                                    <option value="4">
                                       Research and Development Institutes
                                    </option>
                                    <option value="5">
                                        Scientific and Technical Service Institutes
                                    </option>
                            </select>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Agency Official Website Link</span>
                            <TextInput id="agn_website" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                    required v-model="frmModal.agn_website" @input="clearError('agn_website')"/>
                                <p v-if="errors.agn_website" class="text-red-500 text-sm text-error">{{ errors.agn_website[0] }}</p>
                        </div>
                        <div class="flex justify-between mt-10 mx-5">
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row label-text">Name of Agency Head</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_fname" type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" required
                                        v-model="frmModal.agn_head_fname" @input="clearError('agn_head_fname')" placeholder="First Name *"/>
                                </div>
                                <p v-if="errors.agn_head_fname" class="text-red-500 text-sm text-error">{{ errors.agn_head_fname[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_mi" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                    v-model="frmModal.agn_head_mi" placeholder="Middle Initial"/>
                                </div>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_lname" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                    required v-model="frmModal.agn_head_lname" @input="clearError('agn_head_lname')" placeholder="Surname *"/>
                                </div>
                                <p v-if="errors.agn_head_lname" class="text-red-500 text-sm text-error">{{ errors.agn_head_lname[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_sfx" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                    v-model="frmModal.agn_head_sfx" placeholder="Suffix"/>
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div class="flex flex-row gap-1" v-show="!editMode">
                                <SecondaryButton class="border-btn text-base" @click="closeModal()">Cancel</SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="saveAgency">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton class="border-del text-base"
                                    @click="delRecord('agency')">
                                    Delete
                                </SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="saveAgency">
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
            <table class="w-full table-auto border border-collapse mr-6">
                <thead class="border bg-container">
                    <tr class="border mx-5 text-left">
                        <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                            <div class="flex items-center">
                                <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="sortColumn('agn_code')">
                                    <!-- Render both up and down arrows -->
                                    <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                    <span class="hover:text-gray-500">▼</span>
                                </div>
                                <div class="text-left">AGENCY CODE</div>
                            </div>
                        </td>
                        <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                            AGENCY / INSTITUTION
                        </td>
                        <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                            AGENCY HEAD
                        </td>
                        <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                            OFFICIAL WEBSITE LINK
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in paginatedData" :key="row.id"
                        class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200"
                        @click="displayId(row.off_id)">
                        <td class="mx-5 px-5 text-left align-text-top">
                            {{ row.agn_code }}
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            {{ row.agn_name }}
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

    },

    data() {
        return {
            frmModal: {
                agn_id: "",
                agn_name: "",
                agn_alias: "",
                agn_group: "",
                agn_website: "",
                agn_head_fname: "",
                agn_head_mi: "",
                agn_head_lname: "",
                agn_head_sfx: ""
            },
            errors: {},
            editMode: false,
            isOpen: false,
        };
    },

    computed: {
        //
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
    },
};
</script>
