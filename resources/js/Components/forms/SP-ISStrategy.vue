<template>
    <div
        class="mx-5 p-5 text-gray-700 bg-content border-content"
        v-disable-all="isDisabled"
    >
        <form @submit.prevent="submit">
            <!-- IS Interface -->
            <div
                class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-8"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">
                    IS Interface
                </p>
                <hr class="title-hr ml-5" />
                <p class="note-lbl mt-5 ml-5">
                    Present the general design of all ISs showing subsystems,
                    linkages, source of data or information and databases. Use
                    red symbols for ISs that are for development, blue symbols
                    for ISs that are for enhancement, black symbols for ISs that
                    are operational and green symbols for ISs/applications that
                    will be availed from iGovPhil Program and other cross-agency
                    ICT projects.
                </p>
                <div class="mt-4 mx-5">
                    <FileUpload
                        :disabled="isDisabled"
                        ref="img_file1"
                        class="bg-transparent overflow-hidden"
                        :initial-value="file_is_interface_chart"
                        @file-selected="handleFileSelected_ic"
                        @error-message="error_msg_is"
                        @clear-error="clearErrorChart('is')"
                        @mouseleave="
                            checkAndSaveDraft('file_is_interface_chart')
                        "
                    />
                    <p
                        v-if="errors.file_is_interface_chart"
                        class="text-red-500 text-sm mt-1 text-error"
                    >
                        {{ errors.file_is_interface_chart[0] }}
                    </p>
                </div>
                
                <p class="text-gray-500 font-semibold text-sm mt-1 ml-6">
                    <font-awesome-icon v-if="autosave_loading.file_is_interface_chart"
                        color="blue"
                        icon="fa-solid fa-arrows-rotate"
                    /> {{ autosave_loading.file_is_interface_chart }}

                    <font-awesome-icon v-if="autosave.file_is_interface_chart"
                        color="blue"
                        icon="fa-solid fa-floppy-disk"
                    /> {{ autosave.file_is_interface_chart }}
                </p>

                <div class="mb-8"></div>
            </div>
            <!-- Proposed Information Systems -->
            <div
                class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12"
            >
                <div class="flex items-center justify-between">
                    <!-- Text -->
                    <p class="font-bold text-black card-title mt-5 ml-5">
                        Proposed Information Systems
                    </p>
                    <!-- Button -->
                    <div class="flex items-center">
                        <!-- Input Box -->
                        <input
                            @input="proposedISTable.search(searchInput_prop)"
                            v-if="showSearchInput_is"
                            type="text"
                            v-model="searchInput_prop"
                            placeholder="Search..."
                            class="never-disable mt-4 mr-1 border border-gray-400 rounded px-3 py-1 transition-width duration-300 search-input"
                        />
                        <font-awesome-icon
                            icon="fa-solid fa-magnifying-glass"
                            color="#0C6787"
                            class="text-xl mt-4 mr-3"
                            @click="toggleExpanded('is')"
                        />
                        <button
                            type="button"
                            @click="openModal_prop(true)"
                            :class="{ 'cursor-not-allowed': isDisabled }"
                            :disabled="isDisabled"
                            class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto"
                        >
                            <font-awesome-icon
                                icon="fa-solid fa-plus pr"
                                color="#ffffff"
                            />
                            Add New
                        </button>
                    </div>
                </div>
                <hr
                    class="title-hr ml-5"
                    style="margin-top: -6px; height: 3px !important"
                />
                <div
                    class="max-h-[500px] overflow-y-auto m-6"
                    v-infinite-scroll="proposedISTable.loadMore"
                >
                    <table
                        class="w-full border-2 border-collapse border-gray-300"
                    >
                        <thead
                            class="border bg-container z-10 sticky top-[-1px]"
                        >
                            <!-- columns (head) -->
                            <tr class="border mx-5 p-3 text-white">
                                <td class="d-none"></td>
                                <td class="sys_id"></td>
                                <td
                                    class="mx-5 py-2 pl-5 text-left border-r-2 thead-title"
                                >
                                    <div class="flex items-center">
                                        <div
                                            class="flex flex-col gap-0 mr-1"
                                            style="cursor: default"
                                            @click="
                                                proposedISTable.sortColumn(
                                                    'sys_name'
                                                )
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
                                        <div class="text-center">
                                            NAME OF IS / SUB-SYSTEM
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="mx-5 py-2 pl-5 text-left border-r-2 border-white thead-title"
                                >
                                    STATUS
                                </td>
                                <td
                                    class="mx-5 py-2 pl-5 text-left border-r-2 border-white thead-title"
                                >
                                    DEV. STRATEGY
                                </td>
                                <td
                                    class="mx-5 py-2 pl-5 text-left border-r-2 border-white thead-title"
                                >
                                    SYSTEM OWNER
                                </td>
                            </tr>
                        </thead>
                        <draggable
                            v-if="proposedISTable.data.value.length > 0"
                            v-model="proposedISTable.data.value"
                            tag="tbody"
                            item-key="sys_id"
                            ghost-class="ghost-class"
                            @end="updatePropISRank"
                        >
                            <template #item="{ element, index }">
                                <tr
                                    class="border mx-5 text-sm text-left odd:white even:bg-gray-100 hover:bg-gray-200"
                                    @click="edit_data(element.sys_id, 'is')"
                                >
                                    <td class="d-none">{{ element.sys_id }}</td>
                                    <td
                                        scope="row"
                                        class="text-center drag-cursor"
                                    >
                                        <font-awesome-icon
                                            icon="fa-solid fa-grip-vertical"
                                            class="text-xl drag-cursor"
                                            color="#9ca3af"
                                        />
                                    </td>
                                    <!-- <td class="border text-center">{{ index + 1 }}</td> -->
                                    <td class="border px-4 py-2">
                                        {{ element.sys_name }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ check_status(element.sys_status) }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ check_strat(element.sys_strategy) }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ element.sys_owner }}
                                    </td>
                                </tr>
                            </template>
                        </draggable>
                        <template
                            v-else-if="
                                proposedISTable.checker.value == true &&
                                proposedISTable.loading_stat.value != ''
                            "
                        >
                            <tr>
                                <td
                                    colspan="6"
                                    class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2"
                                >
                                    Loading data...
                                </td>
                            </tr>
                        </template>
                        <template
                            v-else-if="proposedISTable.checker.value == false"
                        >
                            <tr>
                                <td
                                    colspan="6"
                                    class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2"
                                >
                                    No data to display.
                                </td>
                            </tr>
                        </template>
                    </table>
                </div>
                <p class="text-left text-sm italic d-none" id="msg-rank"></p>
                <p class="text-center text-sm" v-if="showNoRecord_is">
                    ***No record/s found***
                </p>
            </div>
            <!-- Database Required -->
            <div
                class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12"
            >
                <div class="flex items-center justify-between">
                    <!-- Text -->
                    <p class="font-bold text-black card-title mt-5 ml-5">
                        Database Required
                    </p>
                    <!-- Button -->
                    <div class="flex items-center">
                        <!-- Input Box -->
                        <input
                            @input="databaseTable.search(searchInput_db)"
                            v-if="showSearchInput_db"
                            type="text"
                            v-model="searchInput_db"
                            placeholder="Search..."
                            class="never-disable mt-4 mr-1 border border-gray-400 rounded px-3 py-1 transition-width duration-300 search-input"
                        />
                        <font-awesome-icon
                            icon="fa-solid fa-magnifying-glass"
                            color="#0C6787"
                            class="text-xl mt-4 mr-3"
                            @click="toggleExpanded('db')"
                        />
                        <button
                            type="button"
                            @click="openModal_dr(true)"
                            :class="{ 'cursor-not-allowed': isDisabled }"
                            :disabled="isDisabled"
                            class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto"
                        >
                            <font-awesome-icon
                                icon="fa-solid fa-plus pr"
                                color="#ffffff"
                            />
                            Add New
                        </button>
                    </div>
                </div>
                <hr class="title-hr ml-5" style="margin-top: -6px" />
                <div
                    class="max-h-[500px] overflow-y-auto m-6"
                    v-infinite-scroll="databaseTable.loadMore"
                >
                    <table
                        class="w-full border-2 border-collapse border-gray-300"
                    >
                        <thead
                            class="border bg-container z-10 sticky top-[-1px]"
                        >
                            <!-- columns (head) -->
                            <tr class="border mx-5 p-3 text-white">
                                <td
                                    class="mx-5 py-2 pl-5 text-left border-r-2 border-white thead-title"
                                >
                                    <div class="flex items-center">
                                        <div
                                            class="flex flex-col gap-0 mr-1"
                                            style="cursor: default"
                                            @click="
                                                databaseTable.sortColumn(
                                                    'db_name'
                                                )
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
                                        <div class="text-center">
                                            NAME OF DATABASE
                                        </div>
                                    </div>
                                </td>
                                <td
                                    class="mx-5 py-2 pl-5 text-left border-r-2 border-white thead-title"
                                >
                                    IS SERVED
                                </td>
                                <td
                                    class="mx-5 py-2 pl-5 text-left border-r-2 border-white thead-title"
                                >
                                    STATUS
                                </td>
                                <td
                                    class="mx-5 py-2 pl-5 text-left border-r-2 border-white thead-title"
                                >
                                    OWNER
                                </td>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <template
                                v-if="databaseTable.data.value.length > 0"
                            >
                                <tr
                                    v-for="row in databaseTable.data.value"
                                    :key="row.db_id"
                                    @click="edit_data(row.db_id, 'db')"
                                    class="border mx-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200"
                                >
                                    <td class="border px-4 py-2">
                                        {{ row.db_name }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        <ul>
                                            <li
                                                class="li-blt"
                                                v-for="item in row.db_infosys
                                                    .split(',')
                                                    .filter(
                                                        (i) => i.trim() !== ''
                                                    )"
                                            >
                                                {{ item.trim() }}
                                            </li>
                                        </ul>
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ check_stat_db(row.db_status) }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ row.db_owner }}
                                    </td>
                                </tr>
                            </template>
                            <template
                                v-else-if="
                                    databaseTable.checker.value == true &&
                                    databaseTable.loading_stat.value != ''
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
                            <template
                                v-else-if="databaseTable.checker.value == false"
                            >
                                <tr>
                                    <td
                                        colspan="4"
                                        class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2"
                                    >
                                        No data to display.
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <p class="text-center text-sm" v-if="showNoRecord_db">
                    ***No record/s found***
                </p>
            </div>

            <!-- Existing Network Layout -->
            <div
                class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Existing Network Layout
                </p>
                <hr class="title-hr ml-5" />
                <div class="mt-6">
                    <p class="note-lbl mt-5 ml-5">
                        Present the general design of existing network
                        architecture showing the retained and existing
                        infrastructure including the number of data centers,
                        servers and capacity requirements (e.g. bandwidth
                        requirement per site). Use red symbols if for
                        development, blue symbols if for enhancement, black
                        symbols if operational and continuing and green symbols
                        if will be availed from iGovPhil Program and other
                        cross-agency ICT projects.
                    </p>
                    <div class="mt-2 mx-5">
                        <FileUpload
                            :disabled="isDisabled"
                            ref="img_file3"
                            class="bg-transparent overflow-hidden"
                            :initial-value="existing_ntwrk_layout_chart"
                            @file-selected="handleFileSelected_enl"
                            @error-message="error_msg_enl"
                            @clear-error="clearErrorChart('enl')"
                            @mouseleave="
                                checkAndSaveDraft('existing_ntwrk_layout_chart')
                            "
                        />
                        <p
                            v-if="errors.existing_ntwrk_layout"
                            class="text-red-500 text-sm mt-1 text-error"
                        >
                            {{ errors.existing_ntwrk_layout[0] }}
                        </p>
                    </div>
                
                    <p class="text-gray-500 font-semibold text-sm mt-1 ml-6">
                        <font-awesome-icon v-if="autosave_loading.existing_ntwrk_layout_chart"
                            color="blue"
                            icon="fa-solid fa-arrows-rotate"
                        /> {{ autosave_loading.existing_ntwrk_layout_chart }}

                        <font-awesome-icon v-if="autosave.existing_ntwrk_layout_chart"
                            color="blue"
                            icon="fa-solid fa-floppy-disk"
                        /> {{ autosave.existing_ntwrk_layout_chart }}
                    </p>
                    <div class="mb-8"></div>
                </div>
            </div>

            <!-- Proposed Network Layout -->
            <div
                class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12"
            >
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Proposed Network Layout
                </p>
                <hr class="title-hr ml-5" />
                <div class="mt-6">
                    <p class="note-lbl mt-5 ml-5">
                        Present the general design of proposed network
                        architecture showing the retained and proposed
                        infrastructure including the number of data centers,
                        servers and capacity requirements (e.g. bandwidth
                        requirement per site). Use red symbols if for
                        development, blue symbols if for enhancement, black
                        symbols if operational and continuing and green symbols
                        if will be availed from iGovPhil Program and other
                        cross-agency ICT projects.
                    </p>
                    <div class="mt-2 mx-5">
                        <FileUpload
                            :disabled="isDisabled"
                            ref="img_file2"
                            class="bg-transparent overflow-hidden"
                            :initial-value="proposed_ntwrk_layout_chart"
                            @file-selected="handleFileSelected_nl"
                            @error-message="error_msg_nl"
                            @clear-error="clearErrorChart('nl')"
                            @mouseleave="
                                checkAndSaveDraft('proposed_ntwrk_layout_chart')
                            "
                        />
                        <p
                            v-if="errors.proposed_ntwrk_layout_chart"
                            class="text-red-500 text-sm mt-1 text-error"
                        >
                            {{ errors.proposed_ntwrk_layout_chart[0] }}
                        </p>
                    </div>
                    
                    <p class="text-gray-500 font-semibold text-sm mt-1 ml-6">
                        <font-awesome-icon v-if="autosave_loading.proposed_ntwrk_layout_chart"
                            color="blue"
                            icon="fa-solid fa-arrows-rotate"
                        /> {{ autosave_loading.proposed_ntwrk_layout_chart }}

                        <font-awesome-icon v-if="autosave.proposed_ntwrk_layout_chart"
                            color="blue"
                            icon="fa-solid fa-floppy-disk"
                        /> {{ autosave.proposed_ntwrk_layout_chart }}
                    </p>
                    <div class="mb-8"></div>
                </div>
            </div>
            <div class="mb-6"></div>
            <div class="flex flex-row justify-end mt-12">
                <div class="flex flex-row gap-3">
                    <button
                        type="button"
                        :class="{ 'cursor-not-allowed': isDisabled }"
                        :disabled="isDisabled"
                        class="inline-flex items-center px-10 py-3 bg-white border border-black rounded-lg font-semibold text-sm text-black capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150"
                        @click="saveISStrategy"
                    >
                        Save
                    </button>
                </div>
            </div>
        </form>
        <!-- modal for proposed IS -->
        <Modal :show="isOpen_prop">
            <div
                class="rounded-pnl sm\:max-w-4xl overflow-auto"
                v-disable-all="isDisabled"
            >
                <div>
                    <div>
                        <p
                            class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between"
                        >
                            Proposed IS
                            <button
                                @click="closeModal_prop()"
                                class="never-disable"
                            >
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
                    <form @submit.prevent="submit">
                        <div class="border-b border-gray-400"></div>
                        <div class="mt-6 mx-5">
                            <input
                                type="hidden"
                                v-model="frmModalProp.sys_id"
                            />
                            <span class="flex flex-row label-text"
                                >Parent Information System</span
                            >
                            <v-select
                                :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md"
                                id="is_parent_name"
                                v-model="frmModalProp.is_parent_name"
                                :options="islistArray"
                                label="sys_name"
                                :reduce="(sys_name) => sys_name.sys_id"
                                placeholder="Select Parent IS"
                            ></v-select>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text"
                                >Name of Information System / Sub-System</span
                            >
                            <TextInput
                                id="is_name"
                                type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required
                                v-model="frmModalProp.is_name"
                                @input="clearError('is_name', 'prop')"
                            />
                            <p
                                v-if="errors_prop.is_name"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_prop.is_name[0] }}
                            </p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text"
                                >IS Classification</span
                            >
                            <v-select
                                :disabled="isDisabled"
                                @update:modelValue="checkSelectedClass"
                                class="my-1 block border-gray-400 w-full rounded-md"
                                id="sys_class"
                                v-model="frmModalProp.is_class"
                                :options="isClassList"
                                label="cls_desc"
                                :reduce="(cls_desc) => cls_desc.cls_id"
                                placeholder="Select IS Classification"
                            ></v-select>
                            <p
                                v-if="errors_prop.is_class"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_prop.is_class[0] }}
                            </p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text"
                                >Database Required</span
                            >
                            <div class="flex justify-left gap-2">
                                <v-select
                                    :disabled="isDisabled"
                                    multiple
                                    @update:modelValue="checkSelectedValue"
                                    class="my-1 block border-gray-400 w-full rounded-md"
                                    id="is_db_required"
                                    :modelValue="frmModalProp.is_db_required"
                                    :options="dbreqsArray"
                                    label="db_name"
                                    placeholder="Select Database"
                                    required
                                ></v-select>
                                <button type="button" title="Add New Database">
                                    <font-awesome-icon
                                        icon="fa-solid fa-circle-plus"
                                        class="mt-1"
                                        style="color: #0b6687"
                                        @click="!isDisabled && addNewDR_field()"
                                        :class="{
                                            'cursor-not-allowed': isDisabled,
                                        }"
                                        :disabled="isDisabled"
                                    />
                                </button>
                            </div>
                            <p
                                v-if="errors_prop.is_db_required"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_prop.is_db_required[0] }}
                            </p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >Description</span
                            >
                            <p class="note-lbl mt-2">
                                Describe IS in terms of its salient features,
                                functionalities, and major information
                                generated.
                            </p>
                            <TextAreaInput
                                id="is_description"
                                rows="4"
                                type="text"
                                class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none"
                                required
                                v-model="frmModalProp.is_description"
                                @input="clearError('is_description', 'prop')"
                            />
                            <p
                                v-if="errors_prop.is_description"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_prop.is_description[0] }}
                            </p>
                        </div>
                        <div class="mt-5 mx-5">
                            <div class="flex justify-between gap-6 pb-4">
                                <!-- isp -->
                                <div
                                    class="flex-grow md:flex-shrink-0 w-30 relative"
                                >
                                    <span class="flex flex-row label-text"
                                        >Implementation Schedule</span
                                    >
                                    <p class="note-lbl mt-2">
                                        Indicate the year you intend to develop
                                        the IS, sub-system or module.
                                    </p>
                                    <div class="relative date-picker-group">
                                        <VueDatePicker
                                            :startDate="startDate"
                                            :config="datepickerConfig"
                                            text-input
                                            year-picker
                                            hide-input-icon
                                            auto-apply
                                            v-model="frmModalProp.is_sched_from"
                                            class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                            ref="datepicker"
                                            @closed="
                                                checkDateFrom(
                                                    'frmModalProp',
                                                    'is_sched_from',
                                                    'is_sched_to'
                                                )
                                            "
                                            :disabled="isDisabled"
                                            placeholder="From"
                                        >
                                            <template #clear-icon="">
                                                <font-awesome-icon
                                                    icon="fa-solid fa-calendar-days"
                                                    class="input-slot-image mt-1"
                                                />
                                            </template>
                                        </VueDatePicker>
                                        <font-awesome-icon
                                            icon="fa-solid fa-calendar-days"
                                            class="input-slot-image absolute right-0 top-0 mr-2 mt-2 cursor-pointer"
                                            @click="triggerDatePicker"
                                        />
                                    </div>
                                    <p
                                        v-if="errors_prop.is_sched_from"
                                        class="text-red-500 text-sm text-error"
                                    >
                                        {{ errors_prop.is_sched_from[0] }}
                                    </p>
                                </div>
                                <!-- internet bandwidth -->
                                <div
                                    class="flex-grow md:flex-shrink-0 relative"
                                >
                                    <span class="flex flex-row gap-2">
                                        <span
                                            class="flex flex-row label-text text-white"
                                            >-</span
                                        >
                                    </span>
                                    <p class="note-lbl mt-2 text-white">-</p>
                                    <div class="relative date-picker-group">
                                        <VueDatePicker
                                            :startDate="startDate"
                                            :config="datepickerConfig"
                                            text-input
                                            year-picker
                                            hide-input-icon
                                            auto-apply
                                            v-model="frmModalProp.is_sched_to"
                                            class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                            ref="datepicker"
                                            @closed="
                                                checkDateTo(
                                                    'frmModalProp',
                                                    'is_sched_from',
                                                    'is_sched_to'
                                                )
                                            "
                                            :disabled="isDisabled"
                                            placeholder="To"
                                        >
                                            <template #clear-icon="">
                                                <font-awesome-icon
                                                    icon="fa-solid fa-calendar-days"
                                                    class="input-slot-image mt-1"
                                                />
                                            </template>
                                        </VueDatePicker>
                                        <font-awesome-icon
                                            icon="fa-solid fa-calendar-days"
                                            class="input-slot-image absolute right-0 top-0 mr-2 mt-2 cursor-pointer"
                                            @click="triggerDatePicker"
                                        />
                                    </div>
                                    <p
                                        v-if="errors_prop.is_sched_to"
                                        class="text-red-500 text-sm text-error"
                                    >
                                        {{ errors_prop.is_sched_to[0] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <div class="flex justify-left gap-6 pb-4">
                                <!-- status -->
                                <div class="flex-grow md:w-3\/8">
                                    <span class="flex flex-row label-text"
                                        >Status</span
                                    >
                                    <select
                                        name="is_status"
                                        id="is_status"
                                        class="my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                        placeholder="Select Status"
                                        v-model="frmModalProp.is_status"
                                        @change="
                                            clearError('is_status', 'prop')
                                        "
                                    >
                                        <option value="1">
                                            For Development
                                        </option>
                                        <option value="2">
                                            For Enhancement
                                        </option>
                                    </select>
                                    <p
                                        v-if="errors_prop.is_status"
                                        class="text-red-500 text-sm text-error"
                                    >
                                        {{ errors_prop.is_status[0] }}
                                    </p>
                                </div>
                                <!-- development strategy -->
                                <div class="flex-grow md:w-3\/6">
                                    <span class="flex flex-row label-text"
                                        >Development Strategy</span
                                    >
                                    <select
                                        name="is_dev_strat"
                                        id="is_dev_strat"
                                        class="my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                        placeholder="Select Strategy"
                                        v-model="frmModalProp.is_dev_strat"
                                        @change="
                                            clearError('is_dev_strat', 'prop')
                                        "
                                    >
                                        <option value="1">Adopt</option>
                                        <option value="2">In-House</option>
                                        <option value="3">Outsource</option>
                                        <option value="4">
                                            In-House and Outsource
                                        </option>
                                    </select>
                                    <p
                                        v-if="errors_prop.is_dev_strat"
                                        class="text-red-500 text-sm text-error"
                                    >
                                        {{ errors_prop.is_dev_strat[0] }}
                                    </p>
                                </div>
                                <!-- computing scheme -->
                                <div class="flex-grow md:w-3\/8">
                                    <span class="flex flex-row label-text"
                                        >Computing Scheme</span
                                    >
                                    <TextInput
                                        id="is_comp_scheme"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                        v-model="frmModalProp.is_comp_scheme"
                                        @input="
                                            clearError('is_comp_scheme', 'prop')
                                        "
                                    />
                                    <p
                                        v-if="errors_prop.is_comp_scheme"
                                        class="text-red-500 text-sm text-error"
                                    >
                                        {{ errors_prop.is_comp_scheme[0] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >Internal Users</span
                            >
                            <p class="note-lbl mt-2">
                                Indicate the specific office/group/unit within
                                the organization that specifically use the IS.
                            </p>
                            <TextInput
                                id="is_int_users"
                                type="text"
                                class="mt-2 my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required
                                v-model="frmModalProp.is_int_users"
                            />
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >External Users</span
                            >
                            <p class="note-lbl mt-2">
                                Indicate all entities that are outside of the
                                organization but make use of the system.
                            </p>
                            <TextInput
                                id="is_ext_users"
                                type="text"
                                class="mt-2 my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required
                                v-model="frmModalProp.is_ext_users"
                            />
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >System Owner</span
                            >
                            <p class="note-lbl mt-2">
                                Indicate the organizational unit for which the
                                IS was developed (owner) and for which it is
                                accountable for its continuous maintenance and
                                administration.
                            </p>
                            <TextInput
                                id="is_sys_owner"
                                type="text"
                                class="mt-2 my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required
                                v-model="frmModalProp.is_sys_owner"
                                @input="clearError('is_sys_owner', 'prop')"
                            />
                            <p
                                v-if="errors_prop.is_sys_owner"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_prop.is_sys_owner[0] }}
                            </p>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save, delete and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div v-show="!editMode">
                                <SecondaryButton
                                    class="border-btn text-base no_spacing"
                                    @click="closeModal_prop()"
                                    >Cancel</SecondaryButton
                                >
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton
                                    class="border-btn text-base no_spacing"
                                    @click="delRecord('is')"
                                >
                                    Delete
                                </SecondaryButton>
                            </div>
                            <PrimaryButton
                                type="button"
                                class="bg-sidebar text-base no_spacing"
                                @click="saveModProp"
                            >
                                Save
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>
        <!-- modal for database required -->
        <Modal :show="isOpen_dr">
            <div
                class="rounded-pnl sm\:max-w-4xl overflow-auto"
                v-disable-all="isDisabled"
            >
                <div>
                    <div>
                        <p
                            class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between"
                        >
                            Database Required
                            <button
                                @click="closeModal_dr()"
                                class="never-disable"
                            >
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
                    <form @submit.prevent="submit">
                        <input type="hidden" v-model="frmModalDR.db_id" />
                        <div class="border-b border-gray-400"></div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text"
                                >Name of Database</span
                            >
                            <TextInput
                                id="is_db_name"
                                type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required
                                v-model="frmModalDR.is_db_name"
                                @input="clearError('is_db_name', 'db')"
                            />
                            <p
                                v-if="errors_dr.is_db_name"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_dr.is_db_name[0] }}
                            </p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >Description</span
                            >
                            <p class="note-lbl mt-2">
                                Describe database in terms of its purpose and
                                content in general. Provide samples of datasets.
                            </p>
                            <TextAreaInput
                                id="is_db_description"
                                rows="4"
                                type="text"
                                class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none"
                                required
                                v-model="frmModalDR.is_db_description"
                                @input="clearError('is_db_description', 'db')"
                            />
                            <p
                                v-if="errors_dr.is_db_description"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_dr.is_db_description[0] }}
                            </p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >Information System/s Served</span
                            >
                            <p class="note-lbl mt-2">
                                Identify the IS that will make use of the
                                database identified. Press "Enter" to add
                                record.
                            </p>
                            <!-- Display list of IS under this Database when in Edit Mode  -->
                            <div class="relative">
                                <div v-show="editMode" class="item-container">
                                    <span
                                        v-for="(item, index) in db_is_served"
                                        :key="index"
                                        class="span-is-served text-sm item-pos"
                                        >{{ item.sys_name }}</span
                                    >
                                </div>
                                <v-select
                                    :disabled="isDisabled"
                                    v-bind="$attrs"
                                    multiple
                                    taggable
                                    push-tags
                                    id="is_db_served"
                                    class="my-1 block border-gray-400 w-full rounded-md select-overlay"
                                    :modelValue="frmModalDR.is_db_served"
                                    :noDrop="true"
                                    @update:modelValue="handleNewTag"
                                ></v-select>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <div class="flex justify-between gap-6 pb-4">
                                <!-- Year From -->
                                <div
                                    class="flex-grow md:flex-shrink-0 w-30 relative"
                                >
                                    <span class="flex flex-row label-text"
                                        >Implementation Schedule</span
                                    >
                                    <p class="note-lbl mt-2">
                                        Indicate the year you intend to develop
                                        the IS, sub-system or module.
                                    </p>
                                    <div class="relative date-picker-group">
                                        <VueDatePicker
                                            :startDate="startDate"
                                            :config="datepickerConfig"
                                            text-input
                                            year-picker
                                            hide-input-icon
                                            auto-apply
                                            v-model="frmModalDR.db_sched_from"
                                            class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                            ref="datepicker"
                                            @closed="
                                                checkDateFrom(
                                                    'frmModalDR',
                                                    'db_sched_from',
                                                    'db_sched_to'
                                                )
                                            "
                                            :disabled="isDisabled"
                                            placeholder="From"
                                        >
                                            <template #clear-icon="">
                                                <font-awesome-icon
                                                    icon="fa-solid fa-calendar-days"
                                                    class="input-slot-image mt-1"
                                                />
                                            </template>
                                        </VueDatePicker>
                                        <font-awesome-icon
                                            icon="fa-solid fa-calendar-days"
                                            class="input-slot-image absolute right-0 top-0 mr-2 mt-2 cursor-pointer"
                                            @click="triggerDatePicker"
                                        />
                                    </div>
                                    <p
                                        v-if="errors_dr.db_sched_from"
                                        class="text-red-500 text-sm text-error"
                                    >
                                        {{ errors_dr.db_sched_from[0] }}
                                    </p>
                                </div>
                                <!-- Year To -->
                                <div
                                    class="flex-grow md:flex-shrink-0 relative"
                                >
                                    <span class="flex flex-row gap-2">
                                        <span
                                            class="flex flex-row label-text text-white"
                                            >-</span
                                        >
                                    </span>
                                    <p class="note-lbl mt-2 text-white">-</p>
                                    <div class="relative date-picker-group">
                                        <VueDatePicker
                                            :startDate="startDate"
                                            :config="datepickerConfig"
                                            text-input
                                            year-picker
                                            hide-input-icon
                                            auto-apply
                                            v-model="frmModalDR.db_sched_to"
                                            class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                            ref="datepicker"
                                            @closed="
                                                checkDateTo(
                                                    'frmModalDR',
                                                    'db_sched_from',
                                                    'db_sched_to'
                                                )
                                            "
                                            :disabled="isDisabled"
                                            placeholder="To"
                                        >
                                            <template #clear-icon="">
                                                <font-awesome-icon
                                                    icon="fa-solid fa-calendar-days"
                                                    class="input-slot-image mt-1"
                                                />
                                            </template>
                                        </VueDatePicker>
                                        <font-awesome-icon
                                            icon="fa-solid fa-calendar-days"
                                            class="input-slot-image absolute right-0 top-0 mr-2 mt-2 cursor-pointer"
                                            @click="triggerDatePicker"
                                        />
                                    </div>
                                    <p
                                        v-if="errors_dr.db_sched_to"
                                        class="text-red-500 text-sm text-error"
                                    >
                                        {{ errors_dr.db_sched_to[0] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 mx-5">
                            <div class="flex justify-left gap-6 pb-4">
                                <!-- status -->
                                <div class="md:w-3\/8">
                                    <span class="flex flex-row label-text"
                                        >Status</span
                                    >
                                    <select
                                        name="is_db_status"
                                        id="is_db_status"
                                        class="my-1 block w-72 h-10 border-gray-400 rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                        placeholder="Select Status"
                                        v-model="frmModalDR.is_db_status"
                                        @change="
                                            clearError('is_db_status', 'db')
                                        "
                                    >
                                        <option value="1">For Build-up</option>
                                        <option value="2">
                                            For Conversion
                                        </option>
                                        <option value="3">For Migration</option>
                                    </select>
                                    <p
                                        v-if="errors_dr.is_db_status"
                                        class="text-red-500 text-sm text-error"
                                    >
                                        {{ errors_dr.is_db_status[0] }}
                                    </p>
                                </div>
                                <!-- data archiving / storage media -->
                                <div class="flex-grow md:w-3\/8">
                                    <span class="flex flex-row label-text"
                                        >Data Archiving / Storage Media</span
                                    >
                                    <TextInput
                                        id="is_db_data_archiving"
                                        type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                                        v-model="
                                            frmModalDR.is_db_data_archiving
                                        "
                                        @input="
                                            clearError(
                                                'is_db_data_archiving',
                                                'db'
                                            )
                                        "
                                    />
                                    <p
                                        v-if="errors_dr.is_db_data_archiving"
                                        class="text-red-500 text-sm text-error"
                                    >
                                        {{ errors_dr.is_db_data_archiving[0] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Owner</span>
                            <p class="note-lbl mt-2">
                                Indicate the organizational unit that will
                                manage the database.
                            </p>
                            <TextInput
                                id="is_db_owner"
                                type="text"
                                class="mt-2 my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                required
                                v-model="frmModalDR.is_db_owner"
                                @input="clearError('is_db_owner', 'db')"
                            />
                            <p
                                v-if="errors_dr.is_db_owner"
                                class="text-red-500 text-sm text-error"
                            >
                                {{ errors_dr.is_db_owner[0] }}
                            </p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >Internal Users</span
                            >
                            <p class="note-lbl mt-2">
                                Indicate the specific office/group/unit within
                                the organization that specifically uses the
                                database.
                            </p>
                            <TextInput
                                id="is_db_int_users"
                                type="text"
                                class="mt-2 my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                v-model="frmModalDR.is_db_int_users"
                            />
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text"
                                >External Users</span
                            >
                            <p class="note-lbl mt-2">
                                Indicate all entities that are outside of the
                                organization but make use of the database.
                            </p>
                            <TextInput
                                id="is_db_ext_users"
                                type="text"
                                class="mt-2 my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                v-model="frmModalDR.is_db_ext_users"
                            />
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save, delete and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div v-show="!editMode">
                                <SecondaryButton
                                    class="border-btn text-base no_spacing never-disable"
                                    @click="closeModal_dr()"
                                    >Cancel</SecondaryButton
                                >
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton
                                    class="border-btn text-base no_spacing"
                                    @click="delRecord('db')"
                                >
                                    Delete
                                </SecondaryButton>
                            </div>
                            <PrimaryButton
                                type="button"
                                class="bg-sidebar text-base no_spacing"
                                @click="saveModDR"
                            >
                                Save
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>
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
import disableMixin from "../mixin/disableFormMixin.js";
import { inject, computed, watch, ref } from "vue";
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
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import draggable from "vuedraggable";

import { mapGetters, useStore, mapState } from "vuex";

import { vInfiniteScroll } from "@vueuse/components";
import { useTableData } from "../composables/tables.js";

import { toRaw } from 'vue';


export default {
    setup() {
        const store = useStore();

        const startYear = computed(() => store.getters["year/startYear"]);
        const endYear = computed(() => store.getters["year/endYear"]);
        let agencyID = store.getters["agency/agencyID"];

        const start = ref(null);
        const end = ref(null);
        const globalState = inject("globalState");
        const startCY = globalState.globalStartCY;
        const endCY = globalState.globalEndCY;

        if (startYear > 0 && endYear > 0) {
            //dynamic year value
            start.value = startYear;
            end.value = endYear;
        } else if (startCY > 0 && endCY > 0) {
            // initial year value if any
            start.value = startCY;
            end.value = endCY;
        } else {
            start.value = new Date().getFullYear();
            end.value = new Date().getFullYear();
        }
        const globalStateAgency = inject("globalStateAgency");
        const initialAgencyID = globalStateAgency.globalAgencyID;

        agencyID = agencyID > 0 ? agencyID : initialAgencyID;

        const proposedISTable = useTableData(
            `/get-is-list/${start.value}/${end.value}/${agencyID}`,
            null
        );
        const databaseTable = useTableData(
            `/get-dbreq-list/${start.value}/${end.value}/${agencyID}`,
            "db_name"
        );
        
        const proposedISTableInitial = null;
        const databaseTableInitial = null;

        return { proposedISTable, databaseTable };
    },
    directives: {
        "infinite-scroll": vInfiniteScroll,
    },
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        TextEditor,
        FileUpload,
        Modal,
        "v-select": VueSelect,
        VueDatePicker,
        draggable,
    },
    mixins: [disableMixin],
    props: ["data", "errors", "title"],
    data() {
        return {
            datepickerConfig: {
                allowStopPropagation: true,
                closeOnScroll: false,
                modeHeight: 255,
                allowPreventDefault: false,
                closeOnClearValue: true,
                closeOnAutoApply: true,
                noSwipe: false,
                keepActionRow: false,
                onClickOutside: undefined,
                tabOutClosesMenu: true,
                arrowLeft: undefined,
                keepViewOnOffsetClick: false,
                timeArrowHoldThreshold: 0,
                shadowDom: false,
            },
            frmModalProp: {
                sys_id: 0,
                is_parent_name: "",
                is_name: "",
                is_class: "",
                is_db_required: [],
                is_description: "",
                is_sched_from: null,
                is_sched_to: null,
                is_status: "",
                is_dev_strat: "",
                is_comp_scheme: "",
                is_int_users: "",
                is_ext_users: "",
                is_sys_owner: "",
            },
            frmModalDR: {
                db_id: 0,
                is_db_name: "",
                is_db_description: "",
                db_sched_from: null,
                db_sched_to: null,
                is_db_served: [],
                is_db_status: 0,
                is_db_data_archiving: "",
                is_db_owner: "",
                is_db_int_users: "",
                is_db_ext_users: "",
            },
            item_is: {
                is_isp: "",
                is_net_bandwidth: "",
            },
            //Initial Values for auto save comparison later on
            initialField: {
                file_is_interface_chart: "",
                proposed_ntwrk_layout_chart: "",
                existing_ntwrk_layout_chart: "", //add this for initial in existing network layout
            },
            tagsISServed: [],
            file_is: null,
            file_nl: null,
            ssp_id: 0,
            file_is_interface_chart: "",
            proposed_ntwrk_layout_chart: "",
            existing_ntwrk_layout_chart: "", // for existing network layout
            errors: {},
            errors_prop: {},
            errors_dr: {},
            enable_autosave: true,
            autosave: {}, //Successfully saved draft as of current date & time
            autosave_loading: {}, //Saving label
            tableData_prop: [],
            tableData_db: [],
            pageSize: 50, // Number of rows per page
            currentPage: 1, // Current page number
            editMode: false,
            isOpen_prop: false,
            isOpen_dr: false,
            dbreqsArray: [],
            islistArray: [],
            isClassList: [],
            db_is_served: [],
            filteredDataIS: [],
            is_status: "",
            dev_strat: "",
            db_status: "",
            sortBy: "",
            sortDir: "asc",
            showSearchInput_is: false,
            searchInput_prop: "",
            showSearchInput_db: false,
            searchInput_db: "",
            showNoRecord_is: false,
            showNoRecord_db: false,
            prevdbVals: [],
            previsVals: [],
            startDate: new Date().getFullYear().toString(),
            new_added_db: 0,
            isLoading: true,
            //selected calendar year
            startCY: null,
            endCY: null,
            //selected agency for admin account
            initialAgencyID: 0,
            
            statusStage:'',
            revisionsCopy : [],
            selectedVer: 0,
        };
    },

    computed: {
        totalPages_prop() {
            return Math.ceil(this.tableData_prop.length / this.pageSize);
        },
        paginatedData_prop() {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = startIndex + this.pageSize;
            return this.tableData_prop.slice(startIndex, endIndex);
        },
        totalPages_dr() {
            return Math.ceil(this.tableData_db.length / this.pageSize);
        },
        paginatedData_dr() {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = startIndex + this.pageSize;
            return this.tableData_db.slice(startIndex, endIndex);
        },
        filteredData_prop() {
            if (!this.searchInput_prop) {
                return this.tableData_prop;
            } else {
                const searchLower = this.searchInput_prop.toLowerCase();
                const filteredData = this.tableData_prop.filter(
                    (row) =>
                        row.sys_name.toLowerCase().includes(searchLower) ||
                        this.check_status(row.sys_status)
                            .toLowerCase()
                            .includes(searchLower) ||
                        this.check_strat(row.sys_strategy)
                            .toLowerCase()
                            .includes(searchLower) ||
                        row.sys_owner.toLowerCase().includes(searchLower)
                );

                // Calculate pagination for the filtered data
                const startIndex = (this.currentPage - 1) * this.pageSize;
                const endIndex = startIndex + this.pageSize;
                return filteredData.slice(startIndex, endIndex);
            }
        },
        filteredAndPaginatedData2() {
            return this.filteredData_db();
        },
        //listen to year changes from the side menu
        ...mapGetters("year", ["startYear", "endYear"]),
        ...mapGetters("agency", ["agencyID"]),
        ...mapState("sel_version", ["selectedVersion"]),
        ...mapGetters('revision_data', ['allRevisions']),
        // listen to changes in revision data and revision number
        ...mapState('revision_data', ['revisions', 'isspStatus']),
    },
    mounted() {
        //Get selected agency / years if has selected value initially
        this.getSelCY();
        this.getSelAgency();
        this.getISStratData()
            .then(() => {
                // After getISStratData() completes
                // Assign values based on fetched data
                if (this.file_is_interface_chart) {
                    this.file_is = this.file_is_interface_chart;
                }
                if (this.proposed_ntwrk_layout_chart) {
                    this.file_nl = this.proposed_ntwrk_layout_chart;
                }

                //add this for existing network layout
                if (this.existing_ntwrk_layout_chart){
                    this.file_enl = this.existing_ntwrk_layout_chart
                }
                // Other synchronous operations
                this.loadISClass();
                this.loadDbReqs();
                this.loadISList();
                this.getPropISList();
                this.getDBReqList();
            })
            .catch((error) => {
                console.error("Error fetching initial data:", error);
            });
        this.statusStage = this.isspStatus;
    },
    methods: {
        handleRevisionsUpdate(newRevisions) {
            // Handle the updated revisions data here
            // console.log("Handling revisions update:", newRevisions);
            // return false;
            // console.log("Handling revision number:", this.revNo);
            // console.log('budget: ', this.budget);
            
            if (newRevisions && typeof newRevisions === "object") {
                const firstKey = Object.keys(newRevisions)[0];
                const revisionsArray = newRevisions[firstKey]; // Get the corresponding array

                const fieldMappings = {
                    "ssp_isdiagram": "file_is_interface_chart",
                    "ssp_existing_ntwrklayout": "existing_ntwrk_layout_chart",
                    "ssp_ntwrklayout": "proposed_ntwrk_layout_chart",
                };

                revisionsArray.forEach(revision => {
                    // Directly get the corresponding field
                    const targetField = fieldMappings[revision.log_mod_field];
                
                    if (targetField) { // Ensure mapping exists
                        this[targetField] = revision.log_new_value;
                    }
                });

                // display version of proposed is
                const filteredProposedData = this.proposedISTableInitial.filter(item =>
                    this.revisionsCopy.some(revision => revision.log_mod_id == item.sys_id && revision.log_action.includes('Added Proposed IS') && revision.log_ssp_revision <= this.selectedVer)
                );

                this.proposedISTable.data.value = filteredProposedData;
                // console.log("🚀 ~ handleRevisionsUpdate ~ this.proposedISTable:", this.proposedISTable.data.value)
   
                
                // display versions of databases
                const filteredDatabaseData = this.databaseTableInitial.filter(item =>
                this.revisionsCopy.some(revision => revision.log_mod_id == item.db_id && revision.log_action.includes('Added Database') && revision.log_ssp_revision <= this.selectedVer)
                );

                this.databaseTable.data.value = filteredDatabaseData;
                // console.log("🚀 ~ handleRevisionsUpdate ~ this.databaseTable:", this.databaseTable)


                // Concatenate new values into mfoTableCombined
                // this.mfoTableCombined = JSON.parse(JSON.stringify(toRaw(this.mfoTableCombined))).concat(filteredData);
                // TODO: combine all revision data
               


            } else {
                console.error("newRevisions is null or undefined!", newRevisions);
            }
        },
        getCSRFToken() {
            return document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
        },
        clearErrors() {
            this.errors = {};
            this.errors_prop = {};
            this.errors_dr = {};
        },
        //search-filter data
        triggerSearch(field) {
            if (field === "is") {
                this.filteredData_prop();
                this.showNoRecord_is = this.filteredData_prop().length === 0;
            } else {
                this.filteredData_db();
                this.showNoRecord_db = this.filteredData_db().length === 0;
            }
        },
        triggerDatePicker(event) {
            // Find the nearest .date-picker-group container
            const container = event.target.closest(".date-picker-group");
            if (!container) return;

            // Find the input within this container and click it to trigger the date picker
            const input = container.querySelector("input");
            if (input) input.click();
        },
        updateFilteredDataIS() {
            this.filteredDataIS = this.filteredData_prop;
        },
        filteredData_db() {
            if (!this.searchInput_db) {
                return this.paginatedData_dr;
            } else {
                const searchLower = this.searchInput_db.toLowerCase();
                const filteredData = this.tableData_db.filter(
                    (row) =>
                        row.db_name.toLowerCase().includes(searchLower) ||
                        row.db_infosys.toLowerCase().includes(searchLower) ||
                        this.check_stat_db(row.db_status)
                            .toLowerCase()
                            .includes(searchLower) ||
                        row.db_owner.toLowerCase().includes(searchLower)
                );

                // Calculate pagination for the filtered data
                const startIndex = (this.currentPage - 1) * this.pageSize;
                const endIndex = startIndex + this.pageSize;
                return filteredData.slice(startIndex, endIndex);
            }
        },
        toggleExpanded(field) {
            if (field == "is") {
                this.showSearchInput_is = !this.showSearchInput_is;
                if (!this.showSearchInput_is) {
                    this.searchInput_prop = ""; // Clear search input when hiding
                }
            } else {
                this.showSearchInput_db = !this.showSearchInput_db;
                if (!this.showSearchInput_db) {
                    this.searchInput_db = ""; // Clear search input when hiding
                }
            }
        },
        handleFileSelected_ic(file) {
            this.file_is = file; // Store the selected file in the parent component
        },
        handleFileSelected_nl(file) {
            this.file_nl = file; // Store the selected file in the parent component
        },
        handleFileSelected_enl(file) {
            this.file_enl = file; // Store the selected file in the parent component
        },
        checkDateTo(form, start, end) {
            const formData =
                form === "frmModalProp" ? this.frmModalProp : this.frmModalDR;
            const errors =
                form === "frmModalProp" ? this.errors_prop : this.errors_dr;

            if (!(form === "frmModalProp") && !(formData[end] == "")) {
                const validDateRange = this.getValidDateRangeIS();

                for (let i = 0; i < validDateRange.length; i++) {
                    const formDataEnd = formData[end];
                    const range = validDateRange[i];
                    const rangeStart = parseInt(range.sys_yr_start, 10);
                    const rangeEnd = parseInt(range.sys_yr_end, 10);
                    if (formDataEnd < rangeStart || formDataEnd > rangeEnd) {
                        errors[end] = [
                            "End Year should be within the valid date range of the IS system/s.",
                        ];
                        return;
                    } else {
                        errors[end] = [""];
                    }
                }
            }
            if (formData[end] < formData[start]) {
                errors[end] = [
                    "End Year should be later than or equal to Start Year.",
                ];
            } else {
                errors[start] = [""];
                errors[end] = [""];
            }
        },
        checkDateFrom(form, start, end) {
            const formData =
                form === "frmModalProp" ? this.frmModalProp : this.frmModalDR;
            const errors =
                form === "frmModalProp" ? this.errors_prop : this.errors_dr;

            if (!(form === "frmModalProp") && !(formData[start] == "")) {
                const validDateRange = this.getValidDateRangeIS();
                // console.log(validDateRange);
                for (let i = 0; i < validDateRange.length; i++) {
                    const formDataStart = formData[start];
                    const range = validDateRange[i];
                    const rangeStart = parseInt(range.sys_yr_start, 10);
                    const rangeEnd = parseInt(range.sys_yr_end, 10);
                    if (
                        formDataStart < rangeStart ||
                        formDataStart > rangeEnd
                    ) {
                        errors[start] = [
                            "Start Year should be within the valid date range of the IS system/s.",
                        ];
                        return;
                    } else {
                        errors[start] = [""];
                    }
                }
            }
            if (formData[start] > formData[end]) {
                errors[start] = [
                    "Start Year should be earlier than or equal to End Year.",
                ];
            } else {
                errors[start] = [""];
                errors[end] = [""];
            }
        },
        checkSelectedClass(value) {
            if (value !== null && value !== "null" && value !== "") {
                this.errors_prop.is_class = [""];
                this.frmModalProp.is_class = value;
            } else {
                this.frmModalProp.is_class = "";
                this.errors_prop.is_class = ["This field is required."];
            }
        },
        getValidDateRangeIS() {
            let validDateRange = [];
            this.tagsISServed.forEach((item) => {
                // this.frmModalDR.is_db_served.forEach((item) => {
                const is = this.tableData_prop.find((is) => is.sys_id === item);
                if (is) {
                    validDateRange.push({
                        sys_id: is.sys_id,
                        sys_name: is.sys_name,
                        sys_yr_start: is.sys_yr_start,
                        sys_yr_end: is.sys_yr_end,
                    });
                }
            });
            return validDateRange;
        },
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
            this.resetProp();
            this.editMode = false;
            this.prevdbVals = [];
        },

        openModal_dr: function () {
            this.isOpen_dr = true;
        },
        closeModal_dr: function () {
            this.isOpen_dr = false;
            this.tagsISServed = [];
            this.frmModalDR.is_db_served = [];
            this.resetDR();
            this.editMode = false;
        },

        addNewDR_field() {
            this.new_added_db = 1;
            this.frmModalDR.db_id = 0;
            this.openModal_dr(true);
        },

        resetProp: function () {
            (this.frmModalProp = {
                sys_id: 0,
                is_parent_name: "",
                is_name: "",
                is_class: "",
                is_db_required: [],
                is_description: "",
                is_sched_from: null,
                is_sched_to: null,
                is_status: "",
                is_dev_strat: "",
                is_comp_scheme: "",
                is_int_users: "",
                is_ext_users: "",
                is_sys_owner: "",
            }),
                (this.errors_prop = {});
        },
        resetDR: function () {
            (this.frmModalDR = {
                db_id: 0,
                is_db_name: "",
                is_db_description: "",
                db_sched_from: null,
                db_sched_to: null,
                is_db_served: [],
                is_db_status: 0,
                is_db_data_archiving: "",
                is_db_owner: "",
                is_db_int_users: "",
                is_db_ext_users: "",
            }),
                (this.errors_dr = {});
        },
        async checkSelectedValue(value) {
            // Ensure `value` is an array and has the expected structure
            let tempValue = value.map((item) => {
                if (item && typeof item === "object") {
                    return item.db_name; // Adjust this based on the actual structure of the item
                }
                return item; // Return as-is if not an object
            });
            // Remove duplicates from tempValue
            tempValue = [...new Set(tempValue)];
            if (
                this.prevdbVals.length === 0 &&
                this.frmModalProp.is_db_required !== null
            ) {
                this.prevdbVals = this.frmModalProp.is_db_required;
            }
            if (tempValue.length < this.frmModalProp.is_db_required.length) {
                const result = await Swal.fire({
                    title: "Are you sure you want to delete this item?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#ea0606",
                    cancelButtonColor: "#8392ab",
                    confirmButtonText: "Delete",
                    cancelButtonText: "Cancel",
                    reverseButtons: true,
                    focusCancel: true,
                });

                if (result.dismiss === Swal.DismissReason.cancel) {
                    this.frmModalProp.is_db_required = [...this.prevdbVals];
                    tempValue = this.prevdbVals.map((item) => item.db_name);
                    this.prevdbVals = [];
                } else {
                    Swal.fire({
                        icon: "success",
                        title: "Database Required deleted successfully.",
                        confirmButtonColor: "#0c6bcb",
                    }).then(() => {
                        console.log("Deleted");
                        this.prevdbVals = value.map((item) => {
                            if (
                                item &&
                                typeof item === "object" &&
                                item.db_name
                            ) {
                                return { db_name: item.db_name };
                            }
                            return { db_name: item }; // Fallback if item is not an object
                        });
                        this.frmModalProp.is_db_required = tempValue;
                    });
                }
            } else {
                this.prevdbVals = tempValue.map((name) => ({ db_name: name }));
                this.frmModalProp.is_db_required = tempValue;
            }
            if (tempValue.length > 0) {
                this.errors_prop.is_db_required = [""];
            }
            console.log(this.frmModalProp.is_db_required);
        },
        //check Proposed IS Status
        check_status(value) {
            return (this.is_status =
                value == "1" ? "For Development" : "For Enhancement");
        },

        //check Dev. Strategy
        check_strat(value) {
            return (this.dev_strat =
                value == "1"
                    ? "Adopt"
                    : value == "2"
                    ? "In-House"
                    : value == "3"
                    ? "Outsource"
                    : "In-House and Outsource");
        },

        //check DB Status
        check_stat_db(value) {
            return (this.db_status =
                value == "1"
                    ? "For Build-up"
                    : value == "2"
                    ? "For Conversion"
                    : "For Migration");
        },

        //load database required list
        async loadDbReqs() {
            try {
                let agency =
                    this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
                const response = await fetch("/get-sel-dbreq/" + agency);
                const dbList = await response.json();
                // Map sysList to array of objects with label and value properties
                this.dbreqsArray = dbList.map((db) => ({
                    db_name: db.db_name,
                }));
            } catch (error) {
                console.error(error);
            } finally {
                this.isLoading = false;
            }
        },
        //load proposed IS list
        async loadISList() {
            try {
                let agency =
                    this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
                const response = await fetch("/get-sel-is/" + agency);
                const sysList = await response.json();
                // Map sysList to array of objects with label and value properties
                this.islistArray = sysList.map((sys) => ({
                    sys_name: sys.sys_name,
                    sys_id: sys.sys_id,
                }));
                console.log(this.islistArray);
            } catch (error) {
                console.error(error);
            } finally {
                this.isLoading = false;
            }
        },
        //Load IS classifications list
        async loadISClass() {
            try {
                const response = await fetch("/get-is-class");
                const isClasses = await response.json();
                // Map sysList to array of objects with label and value properties
                this.isClassList = isClasses.map((item) => ({
                    cls_id: item.cls_id,
                    cls_desc: item.cls_desc,
                }));
            } catch (error) {
                console.error(error);
            }
        },
        //Save Modal Proposed IS
        async saveModProp() {
            this.isLoading = true;
            const msg = this.editMode === false ? "added" : "updated";
            //validate values and heck for any empty or invalid inputs
            try {
                this.frmModalProp.is_sched_from = this.frmModalProp
                    .is_sched_from
                    ? parseInt(this.frmModalProp.is_sched_from)
                    : "";
                this.frmModalProp.is_sched_to = this.frmModalProp.is_sched_to
                    ? parseInt(this.frmModalProp.is_sched_to)
                    : "";

                const formData = new FormData();
                for (const key in this.frmModalProp) {
                    if (this.frmModalProp[key]) {
                        formData.append(key, this.frmModalProp[key]);
                    }
                }
                formData.append(
                    "agencyID",
                    this.agencyID > 0 ? this.agencyID : this.initialAgencyID
                );
                formData.append("ssp_id", this.ssp_id);
                formData.append(
                    "verifyStartYear",
                    this.startYear > 0
                        ? this.startYear
                        : this.startCY > 0
                        ? this.startCY
                        : new Date().getFullYear()
                );
                formData.append(
                    "verifyEndYear",
                    this.endYear > 0
                        ? this.endYear
                        : this.endCY > 0
                        ? this.endCY
                        : new Date().getFullYear()
                );
                const response = await axios.post(
                    "/store-proposed-is",
                    formData,
                    {
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": this.getCSRFToken(),
                        },
                    }
                );
                console.log(response.data);
                if (response.data.status === "validation") {
                    // Update errors object with validation errors
                    this.errors_prop = response.data.errors;
                } else {
                    // Success case
                    Swal.fire({
                        icon: "success",
                        title: "Proposed IS " + msg + " successfully.",
                        confirmButtonColor: "#0c6bcb",
                    }).then(() => {
                        this.closeModal_prop();
                        this.isLoading = true;
                        //Display to table proposed IS
                        this.loadISList();
                        this.loadDbReqs();
                        this.proposedISTable.resetTable();
                        this.databaseTable.resetTable();
                        this.getPropISList();
                        this.getDBReqList();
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
        async saveModDR() {
            const msg = this.editMode === false ? "added" : "updated";
            try {
                this.isLoading = true;
                this.tagsISServed = this.frmModalDR.is_db_served.filter(
                    (tag) =>
                        !this.db_is_served
                            .map((item) => item.sys_name)
                            .includes(tag)
                );
                this.frmModalDR.db_sched_from = this.frmModalDR.db_sched_from
                    ? parseInt(this.frmModalDR.db_sched_from)
                    : "";
                this.frmModalDR.db_sched_to = this.frmModalDR.db_sched_to
                    ? parseInt(this.frmModalDR.db_sched_to)
                    : "";

                const formData = new FormData();
                for (const key in this.frmModalDR) {
                    if (key == "is_db_served") {
                        formData.append(key, this.tagsISServed);
                    } else {
                        formData.append(key, this.frmModalDR[key]);
                    }
                }
                //formData.append('db_id', (this.frmModalDR.db_id > 0) ? this.frmModalDR.db_id : 0);
                formData.append(
                    "agencyID",
                    this.agencyID > 0 ? this.agencyID : this.initialAgencyID
                );
                formData.append("ssp_id", this.ssp_id);
                formData.append(
                    "verifyStartYear",
                    this.startYear > 0
                        ? this.startYear
                        : this.startCY > 0
                        ? this.startCY
                        : new Date().getFullYear()
                );
                formData.append(
                    "verifyEndYear",
                    this.endYear > 0
                        ? this.endYear
                        : this.endCY > 0
                        ? this.endCY
                        : new Date().getFullYear()
                );
                const response = await axios.post("/store-db-req", formData, {
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
                });
                console.log(response.data);
                if (response.data.status === "validation") {
                    // Update errors object with validation errors
                    this.errors_dr = response.data.errors;
                } else {
                    // Success case
                    Swal.fire({
                        icon: "success",
                        title: "Database Required " + msg + " successfully.",
                        confirmButtonColor: "#0c6bcb",
                    }).then(() => {
                        //push the nwely added entry to Proposed IS databaswe required field, if any
                        if (this.new_added_db > 0) {
                            this.frmModalProp.is_db_required.push(
                                this.frmModalDR.is_db_name
                            );
                            this.errors_prop.is_db_required = [""];
                        }
                        this.closeModal_dr();
                        this.isLoading = true;
                        //Display to table database required
                        this.loadDbReqs();
                        this.databaseTable.resetTable();
                        this.getDBReqList();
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
        //Get Oranizational Structure data
        async getISStratData() {
            let start, end;

            if (this.startYear > 0 && this.endYear > 0) {
                //dynamic year value
                start = this.startYear;
                end = this.endYear;
            } else if (this.startCY > 0 && this.endCY > 0) {
                // initial year value if any
                start = this.startCY;
                end = this.endCY;
            } else {
                start = new Date().getFullYear();
                end = new Date().getFullYear();
            }
            //check if initial or dynamic agency id variables has value
            let agency =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            try {
                const response = await fetch(
                    "/get-org-structure/" + start + "/" + end + "/" + agency
                );
                const data = await response.json();
                // Save received data into state variables
                this.ssp_id = data.ssp_id ?? 0;
                this.file_is_interface_chart = data.ssp_isdiagram ?? "";
                this.proposed_ntwrk_layout_chart = data.ssp_ntwrklayout ?? "";
                this.existing_ntwrk_layout_chart = data.ssp_existing_ntwrklayout ?? "";
                // Display images if needed
                this.$refs.img_file1.displayImage(this.file_is_interface_chart);
                this.$refs.img_file2.displayImage(
                    this.proposed_ntwrk_layout_chart
                );
                this.$refs.img_file3.displayImage(
                    this.existing_ntwrk_layout_chart
                );
                // Initialize the initial field data for comparison
                this.initialField = {
                    file_is_interface_chart: data.ssp_isdiagram ?? "",
                    proposed_ntwrk_layout_chart: data.ssp_ntwrklayout ?? "",
                    existing_ntwrk_layout_chart: data.ssp_existing_ntwrklayout ?? "",
                };

                setTimeout(() => {
                    console.log('timeout: ', this.proposedISTable.data.value);
                    this.proposedISTableInitial = JSON.parse(JSON.stringify(toRaw(this.proposedISTable.data.value)));
                    this.databaseTableInitial = JSON.parse(JSON.stringify(toRaw(this.databaseTable.data.value)));
                }, 1000);

            } catch (error) {
                console.error("Error fetching data:", error);
            } finally {
                this.isLoading = false;
            }
        },
        //call autosave data per field
        checkAndSaveDraft(field) {

            if(this.statusStage == 2 || this.statusStage == 5){
                return;
            }

            // Check if the value has changed
            let newValue;
            if (field === "file_is_interface_chart") {
                newValue = this.file_is;
                if(newValue){
                    this.errors.file_is_interface_chart = [""];
                }
            } else if (field === "proposed_ntwrk_layout_chart") {
                newValue = this.file_nl; 
                if(newValue){
                    this.errors.proposed_ntwrk_layout_chart = [""];
                }
            } else if (field === "existing_ntwrk_layout_chart") {
                newValue = this.file_enl;
                if(newValue){
                    this.errors.existing_ntwrk_layout_chart = [""];
                }
            }

            this.enable_autosave = !!newValue;

            if (newValue !== this.initialField[field]) {
                // If the value has changed, save the draft
                this.saveAsDraft(field, newValue);
            } else {
                this.enable_autosave = false;
                // this.autosave_loading = { ...this.autosave_loading, [field] : ''};
                // this.autosave = { ...this.autosave, [field] : ''};
            }
        },
        async saveAsDraft(field, updatedValue) {

            // display saving label
            if(this.enable_autosave){
                this.autosave_loading = { ...this.autosave_loading, [field] : 'Saving...'};
                this.autosave = { ...this.autosave, [field] : ''};
            }
            

            let agencyID =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            const startYear =
                this.startYear > 0
                    ? this.startYear
                    : this.startCY > 0
                    ? this.startCY
                    : new Date().getFullYear();
            const endYear =
                this.endYear > 0
                    ? this.endYear
                    : this.endCY > 0
                    ? this.endCY
                    : new Date().getFullYear();
            const formData = new FormData();
            // Prepare the form data
            formData.append("agencyID", agencyID);
            formData.append("sspID", this.ssp_id);
            formData.append("field", field);
            formData.append("startYear", startYear);
            formData.append("endYear", endYear);
            // Append the correct field data based on the field being saved
            updatedValue =
                updatedValue === undefined ||
                updatedValue === null ||
                updatedValue === ""
                    ? ""
                    : updatedValue;
            formData.append(field, updatedValue);
            try {
                // Make the API request to save the draft
                const response = await axios.post(
                    "/save-as-draft-is-strat",
                    formData,
                    {
                        headers: {
                            "X-CSRF-TOKEN": this.getCSRFToken(),
                        },
                    }
                );

                // Handle autosave success
                // this.autosave = response.data["updatedField"]; // Assuming `response.data.success` indicates success
                this.ssp_id = response.data["sspID"];
                // Update the initialField with the new value only after saving
                if (this.autosave) {
                    this.initialField[field] = updatedValue; // Update the initial value after save
                }

                if(this.enable_autosave){
                    this.handleAutoSave(field);
                }

            } catch (error) {
                console.error("Error saving draft:", error);
            }
        },
        handleAutoSave(autosave_field) {
              // display saved label and hide loading label
              setTimeout(() => {
                    // this.autosave_message = response.data;
                    this.autosave_loading = { ...this.autosave_loading, [autosave_field] : ''};
                    this.autosave = { ...this.autosave, [autosave_field] : 'Saved.'};
                }, 3000);

                // hide saved label
                setTimeout(() => {
                    // this.autosave = false;
                    this.autosave = { ...this.autosave, [autosave_field] : ''};
                }, 7000);
        },
        //get proposed is list
        getPropISList: function () {
            let start, end;

            if (this.startYear > 0 && this.endYear > 0) {
                //dynamic year value
                start = this.startYear;
                end = this.endYear;
            } else if (this.startCY > 0 && this.endCY > 0) {
                // initial year value if any
                start = this.startCY;
                end = this.endCY;
            } else {
                start = new Date().getFullYear();
                end = new Date().getFullYear();
            }
            //check if initial or dynamic agency id variables has value
            let agency =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            try {
                axios
                    .get("/get-is-list/" + start + "/" + end + "/" + agency)
                    .then((res) => {
                        this.tableData_prop = res.data.data;
                        // console.log(res.data);
                    })
                    .catch();
            } catch (error) {
                console.error("Error fetching data:", error);
            } finally {
                this.isLoading = false;
            }
        },
        //get database required list
        getDBReqList: function () {
            let start, end;

            if (this.startYear > 0 && this.endYear > 0) {
                //dynamic year value
                start = this.startYear;
                end = this.endYear;
            } else if (this.startCY > 0 && this.endCY > 0) {
                // initial year value if any
                start = this.startCY;
                end = this.endCY;
            } else {
                start = new Date().getFullYear();
                end = new Date().getFullYear();
            }
            //check if initial or dynamic agency id variables has value
            let agency =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            try {
                axios
                    .get("/get-dbreq-list/" + start + "/" + end + "/" + agency)
                    .then((res) => {
                        this.tableData_db = res.data.data;
                        // console.log(res.data);
                    })
                    .catch();
            } catch (error) {
                console.error("Error fetching data:", error);
            } finally {
                this.isLoading = false;
            }
        },
        sortColumn(tbl, column) {
            // Toggle sorting direction if sorting the same column
            if (this.sortBy === column) {
                this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
            } else {
                // Reset sorting direction when sorting a new column
                this.sortDir = "asc";
            }
            // Set the column being sorted
            this.sortBy = column;

            // Sorting logic for table data Proposed IS or DB required
            const dataTable =
                tbl === "is" ? this.tableData_prop : this.tableData_db;

            dataTable.sort((a, b) => {
                const aValue = a[column] || "";
                const bValue = b[column] || "";
                return this.sortDir === "asc"
                    ? aValue.localeCompare(bValue)
                    : bValue.localeCompare(aValue);
            });
        },
        //Save Agency Profile Information
        async saveISStrategy() {
            try {
                this.isLoading = true;
                // Create a FormData object
                const formData = new FormData();
                const startYear =
                    this.startYear > 0
                        ? this.startYear
                        : this.startCY > 0
                        ? this.startCY
                        : new Date().getFullYear();
                const endYear =
                    this.endYear > 0
                        ? this.endYear
                        : this.endCY > 0
                        ? this.endCY
                        : new Date().getFullYear();
                const agency =
                    this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
                formData.append("ssp_id", this.ssp_id);
                formData.append("ssp_startYear", startYear);
                formData.append("ssp_endYear", endYear);
                formData.append("ssp_agency", agency);
                formData.append(
                    "file_is_interface_chart",
                    this.file_is === undefined ||
                        this.file_is === null ||
                        this.file_is === ""
                        ? ""
                        : this.file_is
                );
                formData.append(
                    "proposed_ntwrk_layout_chart",
                    this.file_nl === undefined ||
                        this.file_nl === null ||
                        this.file_nl === ""
                        ? ""
                        : this.file_nl
                );
                formData.append(
                    "existing_ntwrk_layout_chart",
                    this.file_enl === undefined ||
                        this.file_enl === null ||
                        this.file_enl === ""
                        ? ""
                        : this.file_enl
                );
                formData.append("agencyID", agency);
                formData.append("verifyStartYear", startYear);
                formData.append("verifyEndYear", endYear);
                console.log(formData.toString());
                const response = await axios.post("/store-is-strat", formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
                });
                console.log(response.data);
                if (response.data.status === "validation") {
                    // Update errors object with validation errors
                    this.errors = response.data.errors;
                } else if (response.data.status === "failed") {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: response.data.error,
                    });
                } else {
                    // Success case
                    Swal.fire({
                        icon: "success",
                        title: "IS Strategy saved successfully.",
                        confirmButtonColor: "#0c6bcb",
                    }).then(() => {
                        this.isLoading = true;
                        this.getISStratData();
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
        clearError(field, frm) {
            if (frm == "prop") {
                // Check if the field is not empty
                if (this.frmModalProp[field]) {
                    // Clear error for a specific field
                    this.errors_prop[field] = null;
                } else {
                    // If the field is empty, show the error message again
                    this.errors_prop[field] = ["This field is required."];
                }
            } else {
                // Check if the field is not empty
                if (this.frmModalDR[field]) {
                    // Clear error for a specific field
                    this.errors_dr[field] = null;
                } else {
                    // If the field is empty, show the error message again
                    this.errors_dr[field] = ["This field is required."];
                }
            }
        },
        clearErrorChart(field) {
            if (field === "is") {
                if (
                    this.file_is instanceof File &&
                    this.file_is.type.startsWith("image/")
                ) {
                    // Valid image file
                    this.errors.file_is_interface_chart = [""];
                } else {
                    // Not a valid image file 
                    this.error_msg_is();
                }
            } else if (field === "nl") {
                if (
                    this.file_nl instanceof File &&
                    this.file_nl.type.startsWith("image/")
                ) {
                    // Valid image file
                    this.errors.proposed_ntwrk_layout_chart = [""];
                } else {
                    // Not a valid image file
                    this.error_msg_nl();
                }
            } else if (field === "enl") {
                if (
                    this.file_nl instanceof File && 
                    this.file_nl.type.startsWith("image/")
                ) {
                    // Valid image file
                    this.errors.existing_ntwrk_layout_chart = [""];
                } else {
                    // Not a valid image file
                    this.error_msg_enl();
                }
            }
        },
        error_msg_is(value) {
            if (value == true) {
                this.errors.file_is_interface_chart = [
                    "This field is required.",
                ];
            } else {
                this.errors.file_is_interface_chart = [""];
            }
        },
        error_msg_nl(value) {
            if (value == true) {
                this.errors.proposed_ntwrk_layout_chart = [
                    "This field is required.",
                ];
            } else {
                this.errors.proposed_ntwrk_layout_chart = [""];
            }
        },
        error_msg_enl(value) {
            if (value == true) {
                this.errors.existing_ntwrk_layout_chart = [
                    "This field is required.",
                ];
            } else {
                this.errors.existing_ntwrk_layout_chart = [""];
            }
        },
        callDeleteImage() {
            // Call deleteImage() from the imported component FileUpload.vue
            this.$refs.img_file1.deleteImage();
            this.$refs.img_file2.deleteImage();
            this.$refs.img_file3.deleteImage();
        },
        //Update record for Proposed IS and Db required
        edit_data: function (val_id, type) {
            this.editMode = true;
            if (type == "is") {
                this.isLoading = true;
                this.openModal_prop();
                this.getInfoSys(val_id);
            } else {
                this.isLoading = true;
                this.openModal_dr();
                this.getDBReqs(val_id);
            }
        },
        //Fetch details information system to be updated
        getInfoSys(id) {
            axios
                .get("/get-info-sys/" + id)
                .then((res) => {
                    this.resetProp(); // Clear existing data
                    res.data.forEach((item) => {
                        // Map each item to a new object with desired property names
                        this.frmModalProp = {
                            sys_id: id,
                            is_parent_name: item.sys_parent,
                            is_name: item.sys_name,
                            is_class: item.sys_class,
                            is_description: item.sys_desc,
                            is_sched_from: item.sys_yr_start,
                            is_sched_to: item.sys_yr_end,
                            is_status: item.sys_status,
                            is_dev_strat: item.sys_strategy,
                            is_comp_scheme: item.sys_scheme,
                            is_int_users: item.sys_int_user,
                            is_ext_users: item.sys_ext_user,
                            is_sys_owner: item.sys_owner,
                        };
                        //console.log(item.sys_dbname);
                        if (item.sys_dbname && item.sys_dbname != "|") {
                            const db_names = item.sys_dbname.split("|");
                            this.frmModalProp.is_db_required = db_names.map(
                                (db) => db
                            );
                        } else {
                            this.frmModalProp.is_db_required = null;
                        }
                    });
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.error("Error fetching IS data:", error);
                });
        },
        //Fetch details information system to be updated
        getDBReqs(id) {
            axios
                .get("/get-db-req/" + id)
                .then((res) => {
                    //Fetch Database required data
                    this.resetDR(); // Clear existing data
                    res.data.database_required.forEach((item) => {
                        // Map each item to a new object with desired property names
                        this.frmModalDR = {
                            db_id: id,
                            is_db_name: item.db_name,
                            is_db_description: item.db_desc,
                            db_sched_from: item.db_yr_start,
                            db_sched_to: item.db_yr_end,
                            is_db_status: item.db_status,
                            is_db_data_archiving: item.db_storage,
                            is_db_owner: item.db_owner,
                            is_db_int_users: item.db_int_user,
                            is_db_ext_users: item.db_ext_user,
                            is_db_served: res.data.proposed_is_served
                                .map((item) => item.sys_name)
                                .concat(
                                    item.db_infosys
                                        ? item.db_infosys
                                              .split(",")
                                              .map((tag) => tag.trim())
                                        : []
                                ),
                        };
                        //console.log(this.frmModalDR.is_db_served);
                        //console.log(res.data.proposed_is_served);
                    });
                    this.isLoading = false;
                    //Fetch Proposed IS Served
                    this.db_is_served = res.data.proposed_is_served;
                })
                .catch((error) => {
                    console.error("Error fetching DB Required data:", error);
                });
        },
        //Delete record for Proposed IS or Database Required
        delRecord(type) {
            const msg = type === "is" ? "Proposed IS" : "Database Required";
            const val_id =
                type === "is"
                    ? this.frmModalProp.sys_id
                    : this.frmModalDR.db_id;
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
                    console.log("loading");
                    console.log(this.isLoading);
                    if (val_id) {
                        this.isLoading = true;
                        try {
                            fetch("/del-is_strat/" + val_id + "/" + type, {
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
                                    // Handle success
                                    Swal.fire({
                                        icon: "success",
                                        title: msg + " deleted successfully.",
                                        confirmButtonColor: "#0c6bcb",
                                    }).then(() => {
                                        if (type == "is") {
                                            this.closeModal_prop();
                                            this.isLoading = true;
                                            this.loadISList();
                                            this.proposedISTable.resetTable();
                                            this.getPropISList();
                                        } else {
                                            this.closeModal_dr();
                                            this.isLoading = true;
                                            this.loadDbReqs();
                                            this.databaseTable.resetTable();
                                            this.getDBReqList();
                                        }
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
                        } finally {
                            this.isLoading = false;
                            console.log("loading1");
                            console.log(this.isLoading);
                        }
                    }
                }
            });
        },
        // Function to get current date and time
        getCurrentDateTime() {
            const now = new Date();
            // Define options for formatting
            const options = {
                weekday: "short", // Mon, Tue, etc.
                day: "2-digit", // 01, 02, etc.
                month: "long", // January, February, etc.
                year: "numeric", // 2024
                hour: "2-digit", // 01, 02, etc.
                minute: "2-digit", // 01, 02, etc.
                second: "2-digit", // 01, 02, etc.
                hour12: true, // AM/PM format
            };
            // Format date and time separately
            const dttimeString = now.toLocaleTimeString("en-US", options);
            // Combine the formatted dateString and timeString
            return `${dttimeString}`;
        },
        // Function to hide the message after 5 seconds
        hideMessageAfterDelay(element, delay) {
            setTimeout(() => {
                element.style.display = "none";
            }, delay);
        },
        //Update Proposed IS
        async updatePropISRank() {
            try {
                //get table rows from ICT Projects
                const tableRowValues = this.proposedISTable.data.value.map(
                    (row, index) => ({
                        ranking: index + 1,
                        sys_id: row.sys_id,
                    })
                );
                const formData = new FormData();
                formData.append("type", "prop_is");
                formData.append("tableDataIS", JSON.stringify(tableRowValues));
                const response = await axios.post("/update-rank", formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
                });
                if (response.data.status === "success") {
                    const msg = document.getElementById("msg-rank");
                    const currentDateTime = this.getCurrentDateTime();
                    msg.innerText = `***Successfully updated Ranking as of: ${currentDateTime}***`;
                    msg.style.display = "block"; // Ensure the message is visible
                    this.proposedISTable.resetTable();
                    this.getPropISList();
                    this.hideMessageAfterDelay(msg, 3000); // Hide the message after 5 seconds
                }
            } catch (error) {
                console.error(
                    "There was a problem with the fetch operation:",
                    error
                );
            }
        },
        async handleNewTag(value) {
            let tempValue = value;
            let newTags = this.frmModalDR.is_db_served;

            if (this.previsVals.length === 0) {
                this.previsVals = newTags;
            }

            const tagsToDelete = this.previsVals.filter(
                (tag) => !tempValue.includes(tag)
            );
            const nonDeletableTags = tagsToDelete.filter((tag) =>
                this.db_is_served.map((item) => item.sys_name).includes(tag)
            );

            if (nonDeletableTags.length > 0) {
                Swal.fire({
                    title: "This item can't be deleted as it is connected to the Proposed IS table.",
                    //text: nonDeletableTags.join(', '),
                    icon: "info",
                    confirmButtonColor: "#0c6bcb",
                });

                this.frmModalDR.is_db_served = [...newTags];
                this.previsVals = [];
            } else {
                if (tempValue.length < newTags.length) {
                    const result = await Swal.fire({
                        title: "Are you sure you want to delete this item?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#ea0606",
                        cancelButtonColor: "#8392ab",
                        confirmButtonText: "Delete",
                        cancelButtonText: "Cancel",
                        reverseButtons: true,
                        focusCancel: true,
                    });

                    if (result.dismiss === Swal.DismissReason.cancel) {
                        this.frmModalDR.is_db_served = [...newTags];
                        this.previsVals = [];
                    } else {
                        Swal.fire({
                            icon: "success",
                            title: "Information System/s Served deleted successfully.",
                            confirmButtonColor: "#0c6bcb",
                        }).then(() => {
                            this.frmModalDR.is_db_served = tempValue;
                        });
                    }
                } else {
                    this.previsVals = this.frmModalDR.is_db_served;
                    this.frmModalDR.is_db_served = tempValue;
                }

                this.tagsISServed = this.frmModalDR.is_db_served.filter(
                    (tag) =>
                        !this.db_is_served
                            .map((item) => item.sys_name)
                            .includes(tag)
                );
            }
        },
        removeTag(index) {
            // Remove tag from tags array
            this.tagsISServed.splice(index, 1);
        },
        checkYears() {
            let start, end;
            if (this.startYear > 0 && this.endYear > 0) {
                //dynamic year value
                start = this.startYear;
                end = this.endYear;
            } else if (this.startCY > 0 && this.endCY > 0) {
                // initial year value if any
                start = this.startCY;
                end = this.endCY;
            } else {
                start = new Date().getFullYear();
                end = new Date().getFullYear();
            }
            const agency =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            this.loadData(start, end, agency);
            //validation to check for editable fields
            this.fetchUserData(agency, start, end);
            this.clearErrors();
        },
        //function to be call if agency changes
        checkAgency() {
            let start, end;
            if (this.startYear > 0 && this.endYear > 0) {
                //dynamic year value
                start = this.startYear;
                end = this.endYear;
            } else if (this.startCY > 0 && this.endCY > 0) {
                // initial year value if any
                start = this.startCY;
                end = this.endCY;
            } else {
                start = new Date().getFullYear();
                end = new Date().getFullYear();
            }
            const agency =
                this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            this.loadData(start, end, agency);
            //validation to check for editable fields
            this.fetchUserData(agency, start, end);
            this.clearErrors();
        },
        async loadData(start, end, agencyID) {
            this.isLoading = true;
            // Execute the data fetching
            await this.getISStratData();
            this.proposedISTable.changeRoute(
                "/get-is-list/" + start + "/" + end + "/" + agencyID
            );
            this.databaseTable.changeRoute(
                "/get-dbreq-list/" + start + "/" + end + "/" + agencyID
            );
        },
        getSelCY() {
            const globalState = inject("globalState");
            this.startCY = globalState.globalStartCY;
            this.endCY = globalState.globalEndCY;
        },
        //get initial global value of agency id
        getSelAgency() {
            const globalStateAgency = inject("globalStateAgency");
            this.initialAgencyID = globalStateAgency.globalAgencyID;
        },
        // async getSelVersion(version) {
        //     this.selVersion = version;
        //     this.isLoading = true;
        //     // Execute the data fetching
        //     await this.getISStratData();
        //     //console.log('Method called with value:', version);
        // },
    },
    // created(){
    //     this.selVersion = localStorage.getItem("versionNo");
    // },
    watch: {
        filteredData_prop(newVal) {
            this.filteredDataIS = newVal;
        },
        startYear: "checkYears",
        endYear: "checkYears",
        agencyID: "checkAgency",
        // apply past revisions data
        revisions(newRevisions) {
            this.handleRevisionsUpdate(newRevisions);
        },
        isspStatus(newValue) {
            this.statusStage = newValue;
        },
        allRevisions(data) {
            this.revisionsCopy = data;
        },
        selectedVersion(data) {
            this.selectedVer = data;
        },
    },
};
</script>
