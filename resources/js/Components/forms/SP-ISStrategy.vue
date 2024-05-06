<template>
    <!-- flash message -->
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <form @submit.prevent="submit">
            <!-- IS Interface -->
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-8">
                <p class="font-bold text-black card-title mt-5 ml-5">
                    IS Interface
                    <hr class="title-hr" />
                </p>
                <p class="note-lbl mt-5 ml-5">
                    Present the general design of all ISs showing subsystems, linkages, source of data or
                    information and databases. Use red symbols for ISs that are for development, blue
                    symbols for ISs that are for enhancement, black symbols for ISs that are operational and
                    green symbols for ISs/applications that will be availed from iGovPhil Program and other
                    cross-agency ICT projects.
                </p>
                <div class="mt-4 mx-5">
                    <FileUpload class="bg-transparent overflow-hidden"  :initial-value="file_is_interface_chart" @file-selected="handleFileSelected"  @error-message="clearError_chart" />
                    <p v-if="errors.file_is_interface_chart" class="text-red-500 text-sm mt-1 text-error">{{ errors.file_is_interface_chart[0] }}</p>
                </div>
                <div class="mb-8"></div>
            </div>
            <!-- Proposed Information Systems -->
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12">
                <div class="flex items-center justify-between">
                    <!-- Text -->
                    <p class="font-bold text-black card-title mt-5 ml-5">
                        Proposed Information Systems
                    </p>
                    <!-- Button -->
                    <button type="button" @click="openModal_prop(true)" class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4">
                        <font-awesome-icon icon="fa-solid fa-plus pr" style="color: #ffffff" /> Add New
                    </button>
                </div>
                <hr class="title-hr ml-5" style="margin-top:-6px" />
                <table class="w-full border-2 border-collapse border-gray-300 mt-6">
                    <thead class="border bg-container">
                        <!-- columns (head) -->
                        <tr class="border mx-5 p-3 text-white">
                            <td class="mx-5 py-3 pl-5 text-left border-r-2 border-white thead-title">
                                NAME OF IS / SUB-SYSTEM
                            </td>
                            <td class="mx-5 py-3 pl-5 text-left border-r-2 border-white thead-title">
                                STATUS
                            </td>
                            <td class="mx-5 py-3 pl-5 text-left border-r-2 border-white thead-title">
                                DEV. STRATEGY
                            </td>
                            <td class="mx-5 py-3 pl-5 text-left border-r-2 border-white thead-title">
                                SYSTEM OWNER
                            </td>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="row in paginatedData_prop" :key="row.id"
                            class="border mx-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200">
                            <td class="border px-4 py-2">
                                <!-- {{ row.usr_fname }} {{ row.usr_mname }} {{ row.usr_lname }} -->
                            </td>
                            <td class="border px-4 py-2">
                                <!-- {{ row.agn_name }} ({{ row.agn_code }}) -->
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
                <div class="mt-4 flex justify-between p-5">
                    <p class="text-center ml-4">
                        Showing
                        {{
                        Math.min(
                            paginatedData_prop.length,
                            pageSize * (currentPage - 1) + 1
                        )
                    }}
                        to
                        {{ Math.min(pageSize * currentPage, paginatedData_prop.length) }} of
                        {{ paginatedData_prop.length }} entries
                    </p>
                    <nav>
                        <ul class="pagination">
                            <div class="flex justify-end px-6">
                                <li class="page-item" :class="{ disabled: currentPage === 1 }">
                                    <a class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                        @click="prevPage">Previous</a>
                                </li>
                                <li class="page-item" v-for="pageNumber in totalPages_prop" :key="pageNumber"
                                    :class="{ active: pageNumber === currentPage }">
                                    <a class="page-link bg-container text-black  p-2 border-black border cursor-pointer"
                                        @click="changePage(pageNumber)">{{ pageNumber }}</a>
                                </li>
                                <li class="page-item" :class="{ disabled: currentPage === totalPages_prop }">
                                    <a class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                        @click="nextPage('totalPages_prop')">Next</a>
                                </li>
                            </div>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- Database Required -->
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12">
                <div class="flex items-center justify-between">
                    <!-- Text -->
                    <p class="font-bold text-black card-title mt-5 ml-5">
                        Database Required
                    </p>
                    <!-- Button -->
                    <button type="button" @click="openModal_dr(true)" class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4">
                        <font-awesome-icon icon="fa-solid fa-plus pr" style="color: #ffffff" /> Add New
                    </button>
                </div>
                <hr class="title-hr ml-5" style="margin-top:-6px" />
                <table class="w-full border-2 border-collapse border-gray-300 mt-6">
                    <thead class="border bg-container">
                        <!-- columns (head) -->
                        <tr class="border mx-5 p-3 text-white">
                            <td class="mx-5 py-3 pl-5 text-left border-r-2 border-white thead-title">
                                NAME OF DATABASE
                            </td>
                            <td class="mx-5 py-3 pl-5 text-left border-r-2 border-white thead-title">
                                IS SERVED
                            </td>
                            <td class="mx-5 py-3 pl-5 text-left border-r-2 border-white thead-title">
                                STATUS
                            </td>
                            <td class="mx-5 py-3 pl-5 text-left border-r-2 border-white thead-title">
                                OWNER
                            </td>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr v-for="row in paginatedData_dr" :key="row.id"
                            class="border mx-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200">
                            <td class="border px-4 py-2">
                                <!-- {{ row.usr_fname }} {{ row.usr_mname }} {{ row.usr_lname }} -->
                            </td>
                            <td class="border px-4 py-2">
                                <!-- {{ row.agn_name }} ({{ row.agn_code }}) -->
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
                <div class="mt-4 flex justify-between p-5">
                    <p class="text-center ml-4">
                        Showing
                        {{
                        Math.min(
                            paginatedData_dr.length,
                            pageSize * (currentPage - 1) + 1
                        )
                    }}
                        to
                        {{ Math.min(pageSize * currentPage, paginatedData_dr.length) }} of
                        {{ paginatedData_dr.length }} entries
                    </p>
                    <nav>
                        <ul class="pagination">
                            <div class="flex justify-end px-6">
                                <li class="page-item" :class="{ disabled: currentPage === 1 }">
                                    <a class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                        @click="prevPage">Previous</a>
                                </li>
                                <li class="page-item" v-for="pageNumber in totalPages_dr" :key="pageNumber"
                                    :class="{ active: pageNumber === currentPage }">
                                    <a class="page-link bg-container text-black  p-2 border-black border cursor-pointer"
                                        @click="changePage(pageNumber)">{{ pageNumber }}</a>
                                </li>
                                <li class="page-item" :class="{ disabled: currentPage === totalPages_dr }">
                                    <a class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                        @click="nextPage('totalPages_dr')">Next</a>
                                </li>
                            </div>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- Network Layout -->
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12">
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Network Layout
                    <hr class="title-hr" />
                </p>
                <div class="mt-6">
                    <p class="note-lbl mt-5 ml-5">
                        Present the general design of proposed network architecture showing the retained and proposed infrastructure including the number of data centers, 
                        servers and capacity requirements (e.g. bandwidth requirement per site). 
                        Use red symbols if for development, blue symbols if for enhancement, black symbols if operational and continuing and green symbols if will be 
                        availed from iGovPhil Program and other cross-agency ICT projects. (Please see <b>Annex A-3</b> for the Catalogue of Shared Services that will be provided by 
                        iGovPhil and other cross-agency projects.) Refer to <b>Annex A-4.1</b> and <b>Annex A-4.2</b> for examples of a cross-agency and internal network layouts, respectively.
                    </p>
                    <p class="mt-4 ml-5">
                        <span class="flex flex-row label-text">Proposed Network Layout
                                &nbsp;<span class="text-red-500">*</span></span>
                    </p>
                    <div class="mt-2 mx-5">
                        <FileUpload class="bg-transparent overflow-hidden"  :initial-value="proposed_ntwrk_layout_chart" @file-selected="handleFileSelected"  @error-message="clearError_chart" />
                        <p v-if="errors.proposed_ntwrk_layout_chart" class="text-red-500 text-sm mt-1 text-error">{{ errors.proposed_ntwrk_layout_chart[0] }}</p>
                    </div>
                    <div class="mb-8"></div>
                </div> 
            </div>
            <div class="mb-6"></div>
            <div class="flex flex-row justify-end mt-12">
                <div class="flex flex-row gap-3">
                    <button type="button"
                        class="inline-flex items-center px-10 py-3 bg-container border border-black rounded-lg font-semibold text-sm text-black capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150" 
                        @click=" reset(); ">
                        Cancel
                    </button>
                    <button type="button"
                        class="inline-flex items-center px-10 py-3 bg-white border border-black rounded-lg font-semibold text-sm text-black capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150"
                        @click="saveISStrategy">
                        Save
                    </button>
                </div>
            </div>
        </form>
         <!-- modal for proposed IS -->
        <Modal :show="isOpen_prop">
            <div class="rounded-pnl sm\:max-w-4xl">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            Proposed IS
                            <button @click="closeModal_prop()">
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
                    <form @submit.prevent="submit">
                        <div class="border-b border-gray-400"></div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Parent Information System
                                &nbsp;<span class="text-red-500">*</span></span>
                                <v-select @update:modelValue="checkSelectedValue('is_parent_name')" class="my-1 block h-10 border-gray-400 w-full rounded-md" id="is_parent_name" v-model="frmModalProp.is_parent_name" :options="islistArray" label="sys_name" placeholder="Select IS" required></v-select>
                                <!-- <select v-model="frmModalProp.is_parent_name" class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" placeholder="Select IS" required></select> -->
                                <p v-if="errors.is_parent_name" class="text-red-500 text-sm text-error">{{ errors.is_parent_name[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Name of Information System / Sub-System
                                &nbsp;<span class="text-red-500">*</span></span>
                                <TextInput id="is_name" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModalProp.is_name" />
                                <p v-if="errors.is_name" class="text-red-500 text-sm text-error">{{ errors.is_name[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Database Required
                                &nbsp;<span class="text-red-500">*</span></span>
                            <div class="flex justify-left gap-2 pb-2">
                                <!-- <select v-model="frmModalProp.is_db_required" class="my-1 block h-10 border-gray-400 w-full rounded-md" placeholder="Select IS" required></select> -->
                                <v-select multiple  @update:modelValue="checkSelectedValue('is_db_required')" class="my-1 block h-10 border-gray-400 w-full rounded-md" id="is_db_required" v-model="frmModalProp.is_db_required" :options="dbreqsArray" label="db_name" placeholder="Select Database" required></v-select>
                                <button type="button" title="Add New Database">
                                    <font-awesome-icon icon="fa-solid fa-circle-plus" class="mt-1"
                                        style="color: #0B6687" @click="openModal_dr(true)" />
                                </button>
                                <p v-if="errors.is_db_required" class="text-red-500 text-sm text-error">{{ errors.is_db_required[0] }}</p>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Description
                                &nbsp;<span class="text-red-500">*</span></span>
                            <TextAreaInput id="is_name" rows="4" type="text" class="mt-1 block w-full border-1 border-gray-400 rounded-md bxs-none"
                                required v-model="frmModalProp.is_description" @input="clearError('is_name')"/>
                                <p v-if="errors.is_description" class="text-red-500 text-sm text-error">{{ errors.is_description[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <div class="flex justify-left gap-6 pb-4">
                                <!-- isp -->
                                <div class="flex-grow md:w-3\/8 relative">
                                    <span class="flex flex-row label-text">Implementation Schedule
                                        &nbsp;<span class="text-red-500">*</span></span>
                                    <div class="relative">
                                        <input id="is_sched_from" type="date" :year="true"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                        v-model="frmModalProp.is_sched_from" placeholder="From" />
                                        <!-- Font Awesome icon with absolute positioning -->
                                        <span class="absolute inset-y-0 right-0 flex items-center pr-4">
                                            <font-awesome-icon icon="fa-solid fa-calendar-days" />
                                        </span>
                                    </div>
                                    <p v-if="errors.is_sched_from" class="text-red-500 text-sm text-error">{{ errors.is_sched_from[0] }}</p>
                                </div>
                                <!-- internet bandwidth -->
                                <div class="flex-grow md:w-3\/6 relative">
                                    <span class="flex flex-row gap-2">
                                        <span class="flex flex-row label-text text-white">-</span>
                                    </span>
                                    <div class="relative">
                                        <TextInput id="is_sched_to" type="date" :year="true"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                        v-model="frmModalProp.is_sched_to" placeholder="To" />
                                        <!-- Font Awesome icon with absolute positioning -->
                                        <span class="absolute inset-y-0 right-0 flex items-center pr-4">
                                            <font-awesome-icon icon="fa-solid fa-calendar-days" />
                                        </span>
                                    </div>
                                    <p v-if="errors.is_sched_to" class="text-red-500 text-sm text-error">{{ errors.is_sched_to[0] }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <div class="flex justify-left gap-6 pb-4">
                                <!-- status -->
                                <div class="flex-grow md:w-3\/8">
                                    <span class="flex flex-row label-text">Status
                                    &nbsp;<span class="text-red-500">*</span></span>
                                    <select name="is_status" id="is_status"
                                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" placeholder="Select Status"
                                            v-model="frmModalProp.is_status">
                                            <option value="0">
                                                For Development
                                            </option>
                                            <option value="1">
                                                For Enhancement 
                                            </option>
                                    </select>
                                    <p v-if="errors.is_status" class="text-red-500 text-sm text-error">{{ errors.is_status[0] }}</p>
                                </div>
                                <!-- development strategy -->
                                <div class="flex-grow md:w-3\/6">
                                    <span class="flex flex-row label-text">Development Strategy
                                    &nbsp;<span class="text-red-500">*</span></span>
                                    <select name="is_dev_strat" id="is_dev_strat"
                                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" placeholder="Select Strategy"
                                            v-model="frmModalProp.is_dev_strat">
                                            <option value="0">
                                                Adopt
                                            </option>
                                            <option value="1">
                                                In-House
                                            </option>
                                            <option value="2">
                                                Outsource
                                            </option>
                                            <option value="3">
                                                In-House and Outsource
                                            </option>
                                    </select>
                                    <p v-if="errors.is_dev_strat" class="text-red-500 text-sm text-error">{{ errors.is_dev_strat[0] }}</p>
                                </div>
                                <!-- computing scheme -->
                                <div class="flex-grow md:w-3\/8">
                                    <span class="flex flex-row label-text">Computing Scheme
                                    &nbsp;<span class="text-red-500">*</span></span>
                                    <TextInput id="is_comp_scheme" type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                        v-model="frmModalProp.is_comp_scheme" />
                                    <p v-if="errors.is_comp_scheme" class="text-red-500 text-sm text-error">{{ errors.is_comp_scheme[0] }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Internal Users</span>
                                <TextInput id="is_int_users" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModalProp.is_int_users" />
                                <p v-if="errors.is_int_users" class="text-red-500 text-sm text-error">{{ errors.is_int_users[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">External Users</span>
                                <TextInput id="is_ext_users" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModalProp.is_ext_users" />
                                <p v-if="errors.is_ext_users" class="text-red-500 text-sm text-error">{{ errors.is_ext_users[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">System Owner
                                &nbsp;<span class="text-red-500">*</span>
                            </span>
                            <TextInput id="is_sys_owner" type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required v-model="frmModalProp.is_sys_owner" />
                            <p v-if="errors.is_sys_owner" class="text-red-500 text-sm text-error">{{ errors.is_sys_owner[0] }}</p>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div class="flex flex-row gap-2" v-show="!editMode">
                                <SecondaryButton class="border-btn text-base" @click="closeModal_prop()">Cancel</SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base" wire:click.prevent="storeOffices()"
                                    @click="saveModProp">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-2" v-show="editMode">
                                <SecondaryButton class="border-btn text-base" @click="closeModal_prop()">Cancel</SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base" wire:click.prevent="storeOffices()"
                                    @click="updateModProp">
                                    Update
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>
         <!-- modal for database required -->
         <Modal :show="isOpen_dr">
            <div class="rounded-pnl sm\:max-w-4xl">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            Database Required
                            <button @click="closeModal_dr()">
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
                    <form @submit.prevent="submit">
                        <div class="border-b border-gray-400"> </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Name of Database
                            &nbsp;<span class="text-red-500">*</span></span>
                            <TextInput id="is_db_name" type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required v-model="frmModalDR.is_db_name" />
                            <p v-if="errors.is_db_name" class="text-red-500 text-sm text-error">{{ errors.is_db_name[0] }}</p>  
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Description
                            &nbsp;<span class="text-red-500">*</span></span>
                            <TextAreaInput id="is_db_description" rows="4" type="text" class="mt-1 block w-full border-1 border-gray-400 rounded-md bxs-none"
                            required v-model="frmModalDR.is_db_description" @input="clearError('is_name')"/>
                            <p v-if="errors.is_db_description" class="text-red-500 text-sm text-error">{{ errors.is_db_description[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Information System/s Served
                                &nbsp;<span class="text-red-500">*</span></span>
                            <div class="flex justify-left gap-2 pb-2">
                                <select v-model="frmModalDR.is_db_served" class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" placeholder="Select IS Served" required></select>
                                
                                <button type="button" title="Add New IS">
                                    <font-awesome-icon icon="fa-solid fa-circle-plus" class="mt-1"
                                        style="color: #0B6687" @click="openModal_prop(true)" />
                                </button>
                                <p v-if="errors.is_db_served" class="text-red-500 text-sm text-error">{{ errors.is_db_served[0] }}</p>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <div class="flex justify-left gap-6 pb-4">
                                <!-- status -->
                                <div class="md:w-3\/8">
                                    <span class="flex flex-row label-text">Status
                                    &nbsp;<span class="text-red-500">*</span></span>
                                    <select name="is_status" id="is_status"
                                        class="my-1 block w-72 h-10 border-gray-400 rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" placeholder="Select Status"
                                        v-model="frmModalDR.is_db_status">
                                        <option value="0">
                                            For Build-up
                                        </option>
                                        <option value="1">
                                            For Conversion
                                        </option>
                                        <option value="2">
                                            For Migration
                                        </option>
                                    </select>
                                    <p v-if="errors.is_db_status" class="text-red-500 text-sm text-error">{{ errors.is_db_status[0] }}</p>
                                </div>
                                <!-- data archiving / storage media -->
                                <div class="flex-grow md:w-3\/8">
                                    <span class="flex flex-row label-text">Data Archiving / Storage Media
                                    &nbsp;<span class="text-red-500">*</span></span>
                                    <TextInput id="is_db_data_archiving" type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                        v-model="frmModalDR.is_db_data_archiving" />
                                    <p v-if="errors.is_db_data_archiving" class="text-red-500 text-sm text-error">{{ errors.is_db_data_archiving[0] }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Owner
                                &nbsp;<span class="text-red-500">*</span>
                            </span>
                            <TextInput id="is_db_owner" type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required v-model="frmModalDR.is_db_owner" />
                            <p v-if="errors.is_db_owner" class="text-red-500 text-sm text-error">{{ errors.is_db_owner[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Internal Users</span>
                                <TextInput id="is_db_int_users" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModalDR.is_db_int_users" />
                                <p v-if="errors.is_db_int_users" class="text-red-500 text-sm text-error">{{ errors.is_db_int_users[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">External Users</span>
                                <TextInput id="is_db_ext_users" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModalDR.is_db_ext_users" />
                                <p v-if="errors.is_db_ext_users" class="text-red-500 text-sm text-error">{{ errors.is_db_ext_users[0] }}</p>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div class="flex flex-row gap-2" v-show="!editMode">
                                <SecondaryButton class="border-btn text-base" @click="closeModal_dr()">Cancel</SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="saveModDR">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-2" v-show="editMode">
                                <SecondaryButton class="border-btn text-base" @click="closeModal_dr()">Cancel</SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="updateModDR">
                                    Update
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>  
            </div>
        </Modal>
    </div>
</template>
<style>
@import "vue-select/dist/vue-select.css";
</style>
<script>
import { reactive } from "vue";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
import TextEditor from "../TextEditor.vue";
import FileUpload from "../FileUpload.vue";
import axios from "axios";
import Modal from "../Modal.vue";
import Swal from "sweetalert2";
import VueSelect from "vue-select";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        TextEditor,
        FileUpload,
        Modal,
        'v-select': VueSelect,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            frmModalProp: {
                is_parent_name: "",
                is_name: "",
                is_db_required: [],
                is_description: "",
                is_sched_from: "",
                is_sched_to: "",
                is_status: "",
                is_dev_strat: "",
                is_comp_scheme: "",
                is_int_users: "",
                is_ext_users: "",
                is_sys_owner: "",
            },
            frmModalDR: {
                is_db_name: "",
                is_db_description: "",
                is_db_served:[],
                is_db_status: "",
                is_db_data_archiving: "",
                is_db_owner: "",
                is_db_int_users: "",
                is_db_ext_users: "",
            },
            item_is: {
                is_isp : "",
                is_net_bandwidth: ""
            },
            file_is_interface_chart: "",
            proposed_ntwrk_layout_chart: "",
            errors: {},
            tableData1: [],
            tableData2: [],
            pageSize: 10, // Number of rows per page
            currentPage: 1, // Current page number
            editMode: false,
            isOpen_prop: false,
            isOpen_dr: false,
            dbreqsArray: [],
            islistArray: [],
        };
    },

    setup() {
        const services = reactive([
            {
                status: "",
                calendar: "",

            },
        ]);

        const addRow = () => {
            services.push({ status: "", calendar: "" });
        };
        const removeRow = (index) => {
            if (services.length > 1) {
                services.splice(index, 1);
            }
        };
        return {
            services,
            addRow,
            removeRow,
        };
    },

    computed: {
        totalPages_prop() {
            return Math.ceil(this.tableData1.length / this.pageSize);
        },
        paginatedData_prop() {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = startIndex + this.pageSize;
            return this.tableData1.slice(startIndex, endIndex);
        },
        totalPages_dr() {
            return Math.ceil(this.tableData2.length / this.pageSize);
        },
        paginatedData_dr() {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = startIndex + this.pageSize;
            return this.tableData2.slice(startIndex, endIndex);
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
        nextPage(ttl_page) {
            if (this.currentPage < ttl_page) {
                this.currentPage++;
            }
        },

        openModal_prop: function () {
            this.isOpen_prop = true;
        },
        closeModal_prop: function () {
            this.isOpen_prop = false;
            //this.reset();
            this.editMode = false;
        },

        openModal_dr: function () {
            this.isOpen_dr = true;
        },
        closeModal_dr: function () {
            this.isOpen_dr = false;
            //this.reset();
            this.editMode = false;
        },

        reset: function () {
            //
        },
        checkSelectedValue(value, field) {
            if (value === '' || value === null) {
                this.errors[field]= ['This field is required.'];
            } else {
                this.errors[field] = [''];
            }
        },
        //load database required list
        async loadDbReqs() {
            try {
                const response = await fetch("/get-sel-dbreq");
                const db_names = await response.json();
                // Create a Set to store unique database required names
                const uniqueNames = new Set(db_names.map(db_name => db_name.db_name));

                // Convert the Set back to an array and sort it
                this.dbreqsArray = Array.from(uniqueNames).sort((a, b) => a.toLowerCase().localeCompare(b.toLowerCase()));
                console.log(this.dbreqsArray);
            } catch (error) {
                console.error(error);
            }
        },
        //load proposed IS list
        async loadISList() {
            try {
                const response = await fetch("/get-sel-is");
                const sys_names = await response.json();
                // Create a Set to store unique database required names
                const uniqueNames = new Set(sys_names.map(sys_name => sys_name.sys_name));

                // Convert the Set back to an array and sort it
                this.islistArray = Array.from(uniqueNames).sort((a, b) => a.toLowerCase().localeCompare(b.toLowerCase()));
            } catch (error) {
                console.error(error);
            }
        },
        //Save Agency Profile Information  
        async saveISStrategy() {
            try {
                //append the 2 image files
                // Create a FormData object
                const formData = new FormData();
                
                //formData.append('file_org_chart', this.file_oc === undefined || this.file_oc === 'null' || this.file_oc === '' ? '' : this.file_oc);
                const response = await axios.post('/store-agency-profile', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });
                console.log(response.data);
                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
                    //this.clearError_oc();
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
                        title: 'Successfully Saved Agency Profile.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        window.location.reload();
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
    },
    mounted() {
        this.loadDbReqs();
        this.loadISList();
        // If there's an initial value, set it to the file property
        // if (this.file_org_chart) {
        //     this.file_oc = this.file_org_chart;
        // }
    }
};
</script>