<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto">
                <div>
                    <div>
                        <p
                            class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between"
                        >
                            User Account
                            <button @click="closeModal()">
                                <div>
                                    <font-awesome-icon
                                        icon="fa-solid fa-xmark"
                                        class="text-xl rounded-full"
                                        style="color: #000"
                                    />
                                </div>
                            </button>
                        </p>
                    </div>
                </div>
                <!-- form -->
                <div class="m-3 text-gray-700">
                    <form>
                        <div class="border-b border-gray-400"></div>
                        <div class="flex justify-between mt-6 mx-5">
                            <div class="w-full md:w-3\/6">
                                <input
                                    type="hidden"
                                    v-model="frmModal.usr_id"
                                />
                                <span class="flex flex-row label-text"
                                    >Employee Name</span
                                >
                                <div class="mt-0 flex justify-between relative">
                                    <input
                                        id="usr_fname"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                        v-model="frmModal.usr_fname"
                                        @input="fetchSuggestions"
                                        @focus="showSuggestions = false"
                                        @blur="hideSuggestions"
                                        placeholder="First Name"
                                    />
                                    <ul
                                        v-if="
                                            showSuggestions &&
                                            suggestions.length > 0
                                        "
                                        class="suggestions-list"
                                    >
                                        <li
                                            v-for="(
                                                suggestion, index
                                            ) in suggestions"
                                            :key="index"
                                            @mousedown="
                                                selectSuggestion(
                                                    suggestion.head_id,
                                                    suggestion.head_fname,
                                                    suggestion.head_mi,
                                                    suggestion.head_lname,
                                                    suggestion.head_sfx
                                                )
                                            "
                                        >
                                            {{ suggestion.head_fname }}
                                        </li>
                                    </ul>
                                </div>
                                <p
                                    v-if="errors.usr_fname"
                                    class="text-red-500 text-sm text-error"
                                >
                                    {{ errors.usr_fname[0] }}
                                </p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span
                                    class="flex flex-row text-white label-text"
                                    >-</span
                                >
                                <div class="mt-0 flex justify-between">
                                    <TextInput
                                        id="usr_mname"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                        v-model="frmModal.usr_mname"
                                        placeholder="M.I."
                                    />
                                </div>
                                <p
                                    v-if="errors.usr_mname"
                                    class="text-red-500 text-sm text-error"
                                >
                                    {{ errors.usr_mname[0] }}
                                </p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span
                                    class="flex flex-row text-white label-text"
                                    >-</span
                                >
                                <div class="mt-0 flex justify-between">
                                    <TextInput
                                        id="usr_lname"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                        required
                                        v-model="frmModal.usr_lname"
                                        @input="clearError('usr_lname')"
                                        placeholder="Surname"
                                    />
                                </div>
                                <p
                                    v-if="errors.usr_lname"
                                    class="text-red-500 text-sm text-error"
                                >
                                    {{ errors.usr_lname[0] }}
                                </p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span
                                    class="flex flex-row text-white label-text"
                                    >-</span
                                >
                                <div class="mt-0 flex justify-between">
                                    <TextInput
                                        id="usr_sfx"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                        v-model="frmModal.usr_sfx"
                                        placeholder="Suffix"
                                    />
                                </div>
                                <p
                                    v-if="errors.usr_sfx"
                                    class="text-red-500 text-sm text-error"
                                >
                                    {{ errors.usr_sfx[0] }}
                                </p>
                            </div>
                        </div>
                        <div class="flex justify-between mt-5 mx-5">
                            <div class="w-full md:w-3\/6 mt-5">
                                <span class="flex flex-row label-text"
                                    >Email Address</span
                                >
                                <div class="mt-0 flex justify-between">
                                    <TextInput
                                        id="usr_email"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                        required
                                        v-model="frmModal.usr_email"
                                        @input="validateEmail('usr_email')"
                                    />
                                </div>
                                <p
                                    v-if="errors.usr_email"
                                    class="text-red-500 text-sm text-error"
                                >
                                    {{ errors.usr_email[0] }}
                                </p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6 mt-5">
                                <span class="flex flex-row label-text"
                                    >Contact Number</span
                                >
                                <TextAreaInput
                                    id="usr_contact"
                                    type="text"
                                    class="my-1 block w-full border-1 border-gray-400 rounded-md bxs-none"
                                    rows="1"
                                    required
                                    v-model="frmModal.usr_contact"
                                    @input="clearError('usr_contact')"
                                    placeholder="Mobile No., Landline No., etc."
                                />
                                <p
                                    v-if="errors.usr_contact"
                                    class="text-red-500 text-sm text-error"
                                >
                                    {{ errors.usr_contact[0] }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >Position</span
                            >
                            <TextInput
                                id="usr_position"
                                type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required
                                v-model="frmModal.usr_position"
                                @input="clearError('usr_position')"
                            />
                            <p
                                v-if="errors.usr_position"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors.usr_position[0] }}
                            </p>
                        </div>
                        <div
                            class="mt-5 mx-5"
                            v-if="this.$page.props.auth.user.usr_level != 3"
                        >
                            <span class="flex flex-row label-text"
                                >Access Level</span
                            >
                            <select
                                name="usr_level"
                                id="usr_level"
                                @change="clearError('usr_level')"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                v-model="frmModal.usr_level"
                            >
                                <option
                                    value="1"
                                    v-if="
                                        this.$page.props.auth.user.usr_level ===
                                        0
                                    "
                                >
                                    ISP Secretariat
                                </option>
                                <option
                                    value="2"
                                    v-if="
                                        this.$page.props.auth.user.usr_level ===
                                            1 ||
                                        this.$page.props.auth.user.usr_level ===
                                            0
                                    "
                                >
                                    IS Planner
                                </option>
                                <option
                                    value="3"
                                    v-if="
                                        this.$page.props.auth.user.usr_level ===
                                            1 ||
                                        this.$page.props.auth.user.usr_level ===
                                            0
                                    "
                                >
                                    Agency Focal Person
                                </option>
                                <option
                                    value="4"
                                    v-if="
                                        this.$page.props.auth.user.usr_level ===
                                            0 || this.level_onEdit === true
                                    "
                                >
                                    Office Focal Person
                                </option>
                            </select>
                            <p
                                v-if="errors.usr_level"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors.usr_level[0] }}
                            </p>
                        </div>
                        <div
                            class="mt-5 mx-5"
                            v-if="
                                this.$page.props.auth.user.usr_level === 1 ||
                                this.$page.props.auth.user.usr_level === 0
                            "
                        >
                            <span class="flex flex-row label-text">Agency</span>
                            <v-select
                                class="my-1 block border-gray-400 w-full rounded-md"
                                id="usr_agency"
                                v-model="frmModal.usr_agency"
                                :options="agencyList"
                                label="agn_name"
                                :reduce="(agn_name) => agn_name.agn_id"
                                placeholder="Select Agency"
                                @update:modelValue="changeAgency"
                            ></v-select>
                            <p
                                v-if="errors.usr_agency"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors.usr_agency[0] }}
                            </p>
                        </div>
                        <div
                            class="mt-5 mx-5"
                            v-if="
                                this.$page.props.auth.user.usr_level === 1 ||
                                this.$page.props.auth.user.usr_level === 0
                            "
                        >
                            <span class="flex flex-row label-text">Office</span>
                            <div class="flex justify-left gap-2">
                                <select
                                    id="usr_office"
                                    v-model="frmModal.usr_office"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                >
                                    <option value="" disabled selected>
                                        Select Office
                                    </option>
                                    <option
                                        v-for="office in officeList"
                                        :key="office.ofc_id"
                                        :value="office.ofc_id"
                                    >
                                        {{ office.ofc_name }}
                                    </option>
                                </select>
                            </div>
                            <p
                                v-if="errors.usr_office"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors.usr_office[0] }}
                            </p>
                        </div>

                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div class="flex flex-row gap-1" v-show="!editMode">
                                <SecondaryButton
                                    class="border-btn text-base"
                                    @click="closeModal()"
                                    >Cancel</SecondaryButton
                                >
                                <PrimaryButton
                                    type="button"
                                    class="bg-sidebar text-base no_spacing"
                                    @click="saveUserAccount"
                                >
                                    Invite
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton
                                    class="border-btn text-base no_spacing"
                                    @click="delRecord"
                                >
                                    Delete
                                </SecondaryButton>
                                <PrimaryButton
                                    type="button"
                                    class="bg-sidebar text-base no_spacing"
                                    @click="saveUserAccount"
                                >
                                    Save
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

        <div
            class="mt-6 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mb-4 mr-4 ml-4"
        >
            <div class="">
                <div class="flex flex-row justify-between p-5">
                    <div class="relative">
                        <!-- @input="filterTable" -->
                        <input
                            @input="userTable.search(searchQuery)"
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search..."
                            class="btn-circular h-10 px-5 pr-1 text-sm focus:outline-none square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] search-width"
                        />
                        <button
                            type="submit"
                            class="absolute left-0 top-0 mt-2 ml-3 text-white"
                        >
                            <font-awesome-icon
                                icon="fa-solid fa-magnifying-glass"
                                color="white"
                            />
                        </button>
                    </div>

                    <button
                        type="submit"
                        class="btn-circular square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                        @click="openModal(true)"
                    >
                        <div
                            class="flex flex-row justify-center items-center gap-2"
                        >
                            <font-awesome-icon
                                icon="fa-solid fa-plus"
                                class="text-xl"
                            />
                            <span>Add New</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- table -->
            <div
                class="max-h-[500px] overflow-y-auto mb-6 mr-6"
                v-infinite-scroll="userTable.loadMore"
            >
                <table class="w-full table-auto border border-collapse">
                    <thead class="border bg-container z-10 sticky top-[-1px]">
                        <tr class="border mx-5 text-left">
                            <td
                                class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title"
                            >
                                <div class="flex items-center">
                                    <div
                                        class="flex flex-col gap-0 mr-1"
                                        style="cursor: default"
                                        @click="
                                            userTable.sortColumn('usr_lname')
                                        "
                                    >
                                        <!-- Render both up and down arrows -->
                                        <span
                                            style="margin-bottom: -8px"
                                            class="hover:text-gray-500"
                                            >▲</span
                                        >
                                        <span class="hover:text-gray-500"
                                            >▼</span
                                        >
                                    </div>
                                    <div class="text-left">NAME</div>
                                </div>
                            </td>
                            <td
                                class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title"
                            >
                                AGENCY / OFFICE
                            </td>
                            <td
                                class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title"
                            >
                                <div class="flex items-center">
                                    <div
                                        class="flex flex-col gap-0 mr-1"
                                        style="cursor: default"
                                        @click="
                                            userTable.sortColumn('role_name')
                                        "
                                    >
                                        <!-- Render both up and down arrows -->
                                        <span
                                            style="margin-bottom: -8px"
                                            class="hover:text-gray-500"
                                            >▲</span
                                        >
                                        <span class="hover:text-gray-500"
                                            >▼</span
                                        >
                                    </div>
                                    <div class="text-left">ACCESS LEVEL</div>
                                </div>
                            </td>
                            <td
                                class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title"
                            >
                                EMAIL
                            </td>
                            <!-- <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                STATUS
                            </td> -->
                        </tr>
                    </thead>
                    <template v-if="userTable.data.value.length > 0">
                        <tbody>
                            <tr
                                v-for="(row, index) in userTable.data.value"
                                :key="row.usr_id"
                                class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200 text-sm"
                                @click="edit_data(row.usr_id)"
                            >
                                <td class="border px-4 py-2">
                                    {{ row.usr_lname }}, {{ row.usr_fname }}
                                    {{ row.usr_mname }} {{ row.usr_sfx }}
                                </td>
                                <td class="border px-4 py-2">
                                    <template v-if="row.agn_name">
                                        {{ row.agn_name }} ({{
                                            row.agn_code
                                        }})<br />
                                    </template>
                                    <template v-if="row.ofc_name">
                                        {{ row.ofc_name }} ({{ row.ofc_code }})
                                    </template>
                                </td>
                                <td class="border px-4 py-2">
                                    {{ row.role_name }}
                                </td>
                                <td class="border px-4 py-2">
                                    {{ row.email }}
                                </td>
                                <!-- <td class="border px-4 py-2">
                                    {{ row.usr_active }}
                                </td> -->
                            </tr>
                        </tbody>
                    </template>
                    <template
                        v-else-if="
                            userTable.checker.value == true &&
                            userTable.loading_stat.value != ''
                        "
                    >
                        <tr>
                            <td
                                colspan="4"
                                class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2"
                            >
                                Loading data...
                            </td>
                        </tr>
                    </template>
                    <template v-else-if="userTable.checker.value == false">
                        <tr>
                            <td
                                colspan="4"
                                class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2"
                            >
                                No data to display.
                            </td>
                        </tr>
                    </template>
                </table>
            </div>
        </div>
        <!-- Add Office Modal -->
        <Modal :show="isOpen_ofc">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto">
                <div>
                    <div>
                        <p
                            class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between"
                        >
                            Office
                            <button @click="closeModal_ofc()">
                                <div>
                                    <font-awesome-icon
                                        icon="fa-solid fa-xmark"
                                        class="text-xl rounded-full"
                                        style="color: #000"
                                    />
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
                            <input
                                type="hidden"
                                v-model="frmModal_ofc.ofc_id"
                            />
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >Parent Office</span
                            >
                            <v-select
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                id="ofc_parent"
                                v-model="frmModal_ofc.ofc_parent"
                                :options="officeList_pd"
                                label="ofc_name"
                                :reduce="(ofc_name) => ofc_name.ofc_id"
                                placeholder="Select Parent Office"
                                @update:modelValue="
                                    clearError_ofc('ofc_parent')
                                "
                            ></v-select>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >Name of Office</span
                            >
                            <TextInput
                                id="ofc_name"
                                type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required
                                v-model="frmModal_ofc.ofc_name"
                                @input="clearError_ofc('ofc_name')"
                            />
                            <p
                                v-if="errors_ofc.ofc_name"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_ofc.ofc_name[0] }}
                            </p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >Alias <i>(short name)</i></span
                            >
                            <TextInput
                                id="ofc_code"
                                type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                required
                                v-model="frmModal_ofc.ofc_code"
                                @input="clearError_ofc('ofc_code')"
                            />
                            <p
                                v-if="errors_ofc.ofc_code"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_ofc.ofc_code[0] }}
                            </p>
                        </div>
                        <div class="flex justify-between mt-10 mx-5">
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row label-text"
                                    >Name of Office Head</span
                                >
                                <div class="mt-0 flex justify-between">
                                    <TextInput
                                        id="ofc_head_fname"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                        required
                                        v-model="frmModal_ofc.ofc_head_fname"
                                        @input="
                                            clearError_ofc('ofc_head_fname')
                                        "
                                        placeholder="First Name"
                                    />
                                </div>
                                <p
                                    v-if="errors_ofc.ofc_head_fname"
                                    class="text-red-500 text-sm text-error"
                                >
                                    {{ errors_ofc.ofc_head_fname[0] }}
                                </p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span
                                    class="flex flex-row text-white label-text"
                                    >-</span
                                >
                                <div class="mt-0 flex justify-between">
                                    <TextInput
                                        id="ofc_head_mi"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                        v-model="frmModal_ofc.ofc_head_mi"
                                        placeholder="M.I."
                                    />
                                </div>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span
                                    class="flex flex-row text-white label-text"
                                    >-</span
                                >
                                <div class="mt-0 flex justify-between">
                                    <TextInput
                                        id="ofc_head_lname"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                        required
                                        v-model="frmModal_ofc.ofc_head_lname"
                                        @input="
                                            clearError_ofc('ofc_head_lname')
                                        "
                                        placeholder="Surname"
                                    />
                                </div>
                                <p
                                    v-if="errors_ofc.ofc_head_lname"
                                    class="text-red-500 text-sm text-error"
                                >
                                    {{ errors_ofc.ofc_head_lname[0] }}
                                </p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span
                                    class="flex flex-row text-white label-text"
                                    >-</span
                                >
                                <div class="mt-0 flex justify-between">
                                    <TextInput
                                        id="ofc_head_sfx"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                        v-model="frmModal_ofc.ofc_head_sfx"
                                        placeholder="Suffix"
                                    />
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div class="flex flex-row gap-1">
                                <SecondaryButton
                                    class="border-btn text-base no_spacing"
                                    @click="closeModal_ofc()"
                                    >Cancel</SecondaryButton
                                >
                            </div>
                            <PrimaryButton
                                type="button"
                                class="bg-sidebar text-base no_spacing"
                                @click="saveOffice"
                            >
                                Save
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>
        <!-- loading screen -->
        <div v-if="isLoading == true" class="loading-screen">
            <div class="loadingio-spinner-ellipsis-2by998twmg8">
                <div class="ldio-yzaezf3dcmj">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
            </div>
        </div>
    </div>
</template>
<style>
@import "vue-select/dist/vue-select.css";
</style>
<script>
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import TextInput from "../TextInput.vue";
import Swal from "sweetalert2";
import VueSelect from "vue-select";

import { vInfiniteScroll } from "@vueuse/components";
import { useTableData } from "../composables/tables.js";

export default {
    setup() {
        const userTable = useTableData("/get-users", "usr_lname");
        return { userTable };
    },
    directives: {
        "infinite-scroll": vInfiniteScroll,
    },
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextInput,
        Modal,
        TextAreaInput,
        "v-select": VueSelect,
    },
    props: ["data", "errors", "title"],
    beforeMount() {},
    data() {
        return {
            frmModal: {
                usr_id: 0,
                usr_level: "",
                usr_fname: "",
                usr_mname: "",
                usr_lname: "",
                usr_sfx: "",
                usr_agency: "",
                usr_office: "",
                usr_position: "",
                usr_contact: "",
                usr_email: "",
            },
            frmModal_ofc: {
                ofc_id: 0,
                ofc_parent: "",
                ofc_code: "",
                ofc_name: "",
                ofc_head_fname: "",
                ofc_head_mi: "",
                ofc_head_lname: "",
                ofc_head_sfx: "",
            },
            agencyList: [],
            officeList: [],
            officeList_pd: [],
            errors: {},
            errors_ofc: {},
            editMode: false,
            isOpen: false,
            isOpen_ofc: false,
            tableData: [],
            sortBy: "usr_id",
            sortDir: "asc",
            searchQuery: "",
            showAgency: true,
            keyTable: 0,
            suggestions: [],
            showSuggestions: false,
            apiRoute: "/get-users",
            columns: {
                NAME: (row) => {
                    const lname = row.usr_lname ? row.usr_lname : "";
                    const fname = row.usr_fname ? row.usr_fname : "";
                    const mname = row.usr_mname ? row.usr_mname : "";
                    const sfx = row.usr_sfx ? row.usr_sfx : "";
                    return `${lname}, ${fname} ${mname} ${sfx}`;
                },
                "AGENCY/OFFICE": (row) => {
                    const agn_name = row.agn_name
                        ? `${row.agn_name} (${row.agn_code})`
                        : "";
                    const ofc_name = row.ofc_name
                        ? `${row.ofc_name} (${row.ofc_code})`
                        : "";
                    return [agn_name, ofc_name];
                },
                "ACCESS LEVEL": "role_name",
                EMAIL: "email",
            },
            sortableColumns: ["NAME", "ACCESS LEVEL"],
            tableRowID: "ofc_id",
            isLoading: true,
            level_onEdit: false,
        };
    },

    computed: {
        //

        filteredData() {
            const searchLower = this.searchQuery.toLowerCase();
            return this.tableData.filter((row) => {
                const found =
                    row.usr_fname.toLowerCase().includes(searchLower) ||
                    row.usr_lname.toLowerCase().includes(searchLower) ||
                    row.agn_name.toLowerCase().includes(searchLower) ||
                    row.agn_code.toLowerCase().includes(searchLower) ||
                    (row.ofc_code &&
                        row.ofc_code.toLowerCase().includes(searchLower)) ||
                    (row.ofc_name &&
                        row.ofc_name.toLowerCase().includes(searchLower)) ||
                    row.role_name.toLowerCase().includes(searchLower) ||
                    row.email.toLowerCase().includes(searchLower);

                if (row.usr_active === 1 && searchLower == "") {
                    return found;
                } else if (searchLower != "") {
                    return found || (row.usr_active === 0 && found);
                }
            });
        },
    },
    methods: {
        doesRowMatchSearch(row, searchLower) {
            return (
                row.usr_fname.toLowerCase().includes(searchLower) ||
                row.usr_lname.toLowerCase().includes(searchLower) ||
                row.agn_name.toLowerCase().includes(searchLower) ||
                row.agn_code.toLowerCase().includes(searchLower) ||
                (row.ofc_code &&
                    row.ofc_code.toLowerCase().includes(searchLower)) ||
                (row.ofc_name &&
                    row.ofc_name.toLowerCase().includes(searchLower)) ||
                row.role_name.toLowerCase().includes(searchLower) ||
                row.email.toLowerCase().includes(searchLower)
            );
        },
        getCSRFToken() {
            return document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
        },
        async fetchSuggestions() {
            if (this.frmModal.usr_fname.length < 1) {
                this.suggestions = [];
                this.showSuggestions = false;
                return;
            }

            try {
                axios.defaults.headers.common["X-CSRF-TOKEN"] =
                    this.getCSRFToken();
                const response = await axios.get(
                    "/auto-suggest-user/" + this.frmModal.usr_fname
                );
                this.suggestions = response.data;
                this.showSuggestions = true;
            } catch (error) {
                console.error("Error fetching suggestions:", error);
            }
        },
        selectSuggestion(id, fname, mi, lname, sfx) {
            //Set the agency/office values
            this.frmModal.usr_fname = fname;
            this.frmModal.usr_mname = mi;
            this.frmModal.usr_lname = lname;
            this.frmModal.usr_sfx = sfx;
            if (
                this.$page.props.auth.user.usr_level == 0 ||
                this.$page.props.auth.user.usr_level == 1
            ) {
                this.frmModal.usr_agency = id;
            } else {
                this.frmModal.usr_office = id;
            }
            this.errors.usr_fname = null;
            this.errors.usr_lname = null;
            this.suggestions = [];
            this.showSuggestions = false;
        },
        hideSuggestions() {
            this.clearError("usr_fname");
            // Delay hiding suggestions to allow for click events
            setTimeout(() => {
                this.showSuggestions = false;
            }, 100);
        },
        openModal: function () {
            this.isOpen = true;
            if (
                this.$page.props.auth.user.usr_level === 0 ||
                this.$page.props.auth.user.usr_level === 3
            ) {
                this.frmModal.usr_agency =
                    this.$page.props.auth.user.usr_agn_id;
                this.loadOffices(this.$page.props.auth.user.usr_agn_id);
            }
        },
        closeModal: function () {
            this.isOpen = false;
            this.reset();
            this.editMode = false;
        },
        openModal_ofc: function () {
            this.isOpen_ofc = true;
        },
        closeModal_ofc: function () {
            this.isOpen_ofc = false;
            this.reset_ofc();
        },
        reset_ofc() {
            this.frmModal_ofc = {
                ofc_id: 0,
                ofc_parent: "",
                ofc_code: "",
                ofc_name: "",
                ofc_head_fname: "",
                ofc_head_mi: "",
                ofc_head_lname: "",
                ofc_head_sfx: "",
            };
            this.errors_ofc = {};
        },
        reset() {
            this.frmModal = {
                usr_id: 0,
                usr_level: "",
                usr_fname: "",
                usr_mname: "",
                usr_lname: "",
                usr_sfx: "",
                usr_agency: "",
                usr_office: "",
                usr_position: "",
                usr_contact: "",
                usr_email: "",
            };
            this.errors = {};
            this.editMode = false;
            this.level_onEdit = false;
        },
        sortColumn(column) {
            // Toggle sorting direction if sorting the same column
            if (this.sortBy === column) {
                this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
            } else {
                // Reset sorting direction when sorting a new column
                this.sortDir = "asc";
            }
            // Set the column being sorted
            this.sortBy = column;

            this.tableData.sort((a, b) => {
                const aValue = a[column] || "";
                const bValue = b[column] || "";
                return this.sortDir === "asc"
                    ? aValue.localeCompare(bValue)
                    : bValue.localeCompare(aValue);
            });
        },
        filterTable() {
            this.keyTable += 1;
        },
        clearError(field) {
            // Check if the field is not empty
            if (this.frmModal[field]) {
                // Clear error for a specific field
                this.errors[field] = null;
            } else {
                if (field == "usr_office") {
                    //alert(this.frmModal.usr_level);
                    if (this.frmModal.usr_level === 4) {
                        // If the field is empty, show the error message again
                        this.errors[field] = ["This field is required."];
                    } else {
                        this.errors[field] = [""];
                    }
                } else {
                    this.errors[field] = ["This field is required."];
                }
            }
        },
        clearError_ofc(field) {
            // Check if the field is not empty
            if (this.frmModal_ofc[field]) {
                // Clear error for a specific field
                this.errors_ofc[field] = null;
            } else {
                // If the field is empty, show the error message again
                this.errors_ofc[field] = ["This field is required."];
            }
        },
        validateEmail(field) {
            if (!this.frmModal[field]) {
                this.errors[field] = ["This field is required."];
            } else {
                // Clear previous error message
                this.errors[field] = null;
                // Validate email format
                if (!this.isValidEmail(this.frmModal[field])) {
                    this.errors[field] = [
                        "Please input a valid email address.",
                    ];
                }
            }
        },
        isValidEmail(email) {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Regular expression for basic email validation
            return regex.test(email);
        },
        changeAgency(value) {
            this.frmModal.usr_office = "";
            if (value !== null && value !== "null" && value !== "") {
                this.errors.usr_agency = [""];
            } else {
                this.errors.usr_agency = ["This field is required."];
                this.frmModal.usr_office = "";
            }
            //load offices based on selected Agency
            this.loadOffices(value);
        },
        makeDataDistinct(data) {
            // Convert the data array to a Map to automatically remove duplicates
            const uniqueMap = new Map();
            data.forEach((item) => {
                // Define a unique key based on the combination of properties
                const key = `${item.usr_fname}_${item.usr_lname}_${item.email}`;
                // Add the item to the map using the key
                uniqueMap.set(key, item);
            });

            // Convert the Map back to an array of objects
            const uniqueData = Array.from(uniqueMap.values());

            return uniqueData;
        },
        //Edit User Accounts record
        edit_data(id) {
            this.editMode = true;
            const record = this.userTable.data.value.find(
                (row) => row.usr_id === id
            );
            if (record.usr_level === 4) {
                this.level_onEdit = true;
            } else {
                this.level_onEdit = false;
            }

            this.frmModal = {
                usr_id: record.usr_id,
                usr_fname: record.usr_fname,
                usr_mname: record.usr_mname,
                usr_lname: record.usr_lname,
                usr_sfx: record.usr_sfx,
                usr_position: record.usr_position,
                usr_agency: record.usr_agn_id,
                usr_level: record.usr_level,
                usr_email: record.email,
                usr_contact: record.usr_contact,
            };
            //trigger Office change
            this.changeAgency(record.usr_agn_id);
            (this.frmModal.usr_office = record.usr_ofc_id),
                (this.isOpen = true);
        },
        //Load items list
        async loadAgencies() {
            try {
                const response = await fetch("/get-agencies");
                const agnList = await response.json();
                //Map sysList to array of objects with label and value properties
                this.agencyList = agnList.map((item) => ({
                    agn_id: item.agn_id,
                    agn_name: item.agn_name,
                }));
            } catch (error) {
                console.error(error);
            } finally {
                this.isLoading = false;
            }
        },
        async loadOffices(id) {
            try {
                const response = await fetch("/get-agency-offices/" + id);
                const ofcList = await response.json();
                // Check if usr_level is 3 and filter by ofc_agn_id = 1
                if (
                    this.$page.props.auth.user.usr_level === 0 ||
                    this.$page.props.auth.user.usr_level === 3
                ) {
                    this.officeList = ofcList
                        .filter(
                            (item) =>
                                item.ofc_agn_id ===
                                this.$page.props.auth.user.usr_agn_id
                        ) // Filter offices with ofc_agn_id = 1
                        .map((item) => ({
                            ofc_id: item.ofc_id,
                            ofc_name: item.ofc_name,
                        }));
                } else {
                    // If usr_level is not 3, simply map all offices
                    this.officeList = ofcList.map((item) => ({
                        ofc_id: item.ofc_id,
                        ofc_name: item.ofc_name,
                    }));
                }
            } catch (error) {
                console.error(error);
            } finally {
                this.isLoading = false;
            }
        },
        //Load items list
        async loadOfficeList() {
            try {
                const response = await fetch("/get-officeList");
                const officeList_pd = await response.json();
                // Map sysList to array of objects with label and value properties
                this.officeList_pd = officeList_pd.map((item) => ({
                    ofc_id: item.ofc_id,
                    ofc_name: item.ofc_name,
                }));
            } catch (error) {
                console.error(error);
            } finally {
                this.isLoading = false;
            }
        },
        //Save User Account record
        async saveUserAccount() {
            try {
                this.isLoading = true;
                const msg =
                    this.editMode === false
                        ? "User Account added successfully."
                        : "User Account updated successfully.";
                const invited =
                    this.editMode === false
                        ? "The invitation link has been successfully sent to the provided email address."
                        : "";
                const response = await axios.post(
                    "/store-user",
                    this.frmModal,
                    {
                        headers: {
                            "X-CSRF-TOKEN": this.getCSRFToken(),
                        },
                    }
                );
                if (response.data.status === "validation") {
                    // Update errors object with validation errors
                    this.errors = response.data.errors;
                    this.isLoading = false;
                } else if (response.data.status === "isExisting") {
                    // Update errors object with validation errors
                    //this.errors = response.data.errors;
                    Swal.fire({
                        icon: "warning",
                        title: response.data.errors,
                    });
                } else if (response.data.status === "failed") {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: response.data.error,
                    });
                } else {
                    try {
                        if (this.frmModal.usr_id === 0) {
                            // Send invitation email
                            await this.sendInvite();
                        }
                        // Success case
                        Swal.fire({
                            icon: "success",
                            title: msg,
                            text: invited,
                            confirmButtonColor: "#0c6bcb",
                        }).then(() => {
                            this.closeModal();
                            this.isLoading = true;
                            this.userTable.resetTable();
                            this.filterTable();
                            this.getUsers();
                        });
                    } catch (error) {
                        console.error("Error handling success:", error);
                    } finally {
                        this.isLoading = false;
                    }
                }
            } catch (error) {
                // Handle network errors or other unexpected errors
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "There was a problem with the form submission.",
                });
                console.error(
                    "There was a problem with the fetch operation:",
                    error
                );
            } finally {
                this.isLoading = false;
            }
        },
        //Get Item Category List
        async getUsers() {
            await axios
                .get("/get-users")
                .then((res) => {
                    this.tableData = res.data;
                    this.isLoading = false;
                })
                .catch();
        },
        //Send invite confirmation email
        async sendInvite() {
            this.isLoading = true;
            try {
                const response = await axios.post("/send-invite-confirmation", {
                    email: this.frmModal.usr_email,
                    form: this.frmModal,
                    url: route("login"),
                });
                this.message = response.data.message;
            } catch (error) {
                this.message = error.response
                    ? error.response.data.message
                    : "An error occurred";
            } finally {
                this.isLoading = false;
            }
        },
        //Delete record for User Account
        delRecord() {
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
                    if (this.frmModal.usr_id) {
                        this.isLoading = true;
                        try {
                            fetch("/del-user/" + this.frmModal.usr_id, {
                                method: "DELETE",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": this.getCSRFToken(),
                                },
                            })
                                .then((response) => {
                                    if (!response.ok) {
                                        throw new Error(
                                            "Network response was not ok"
                                        );
                                    }
                                    // return response.json();
                                })
                                .then((data) => {
                                    Swal.fire({
                                        icon: "success",
                                        title: "User Account deleted successfully.",
                                        confirmButtonColor: "#0c6bcb",
                                    }).then(() => {
                                        this.closeModal();
                                        this.isLoading = true;
                                        this.userTable.resetTable();
                                        this.filterTable();
                                        this.getUsers();
                                    });
                                })
                                .catch((error) => {
                                    // Handle error
                                    console.error(
                                        "Failed to delete data:",
                                        error.message
                                    );
                                });
                        } catch (error) {
                            // Handle network errors or other unexpected errors
                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "There was a problem with the form submission.",
                            });
                            console.error(
                                "There was a problem with the fetch operation:",
                                error
                            );
                        }
                    }
                }
            });
        },
        //Save Office record
        async saveOffice() {
            try {
                this.isLoading = true;
                const response = await axios.post(
                    "/store-office",
                    this.frmModal_ofc,
                    {
                        headers: {
                            "X-CSRF-TOKEN": this.getCSRFToken(),
                        },
                    }
                );
                if (response.data.status === "validation") {
                    // Update errors object with validation errrs
                    this.errors_ofc = response.data.errors;
                    console.log(this.errors);
                } else if (response.data.status === "failed") {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: response.data.error,
                    });
                } else if (response.data.status === "invalid") {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: "error",
                        title: "Non-existing affiliated Agency!",
                        text: response.data.error,
                    }).then(() => {
                        this.closeModal_ofc();
                    });
                } else {
                    // Success case
                    Swal.fire({
                        icon: "success",
                        title: "Office added successfully.",
                        confirmButtonColor: "#0c6bcb",
                    }).then(() => {
                        this.closeModal_ofc();
                        this.isLoading = true;
                        this.loadOffices(this.$page.props.auth.user.usr_agn_id);
                        this.frmModal.usr_office = response.data.officeID;
                    });
                }
            } catch (error) {
                // Handle network errors or other unexpected errors
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "There was a problem with the form submission.",
                });
                console.error(
                    "There was a problem with the fetch operation:",
                    error
                );
            } finally {
                this.isLoading = false;
            }
        },
    },
    mounted() {
        this.loadAgencies();
        this.loadOfficeList();
    },
};
</script>
