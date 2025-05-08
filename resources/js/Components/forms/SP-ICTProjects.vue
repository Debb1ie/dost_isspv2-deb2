<template>
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar" v-disable-all="isDisabled">
        <form>
            <!-- ICT Projects -->
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-11 mb-10">
                <div class="flex items-center justify-between">
                    <!-- ICT Project options -->
                    <select name="ict_project" id="ict_project" @change="triggerSelectChange"
                        class="uppercase mt-4 ml-4 my-1 block w-80 border-gray-400 bg-sidebar text-white rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] never-disable"
                        v-model="ict_project" ref="ictProjectSelect">
                        <option value="1">
                            Internal ICT Projects
                        </option>
                        <option value="2">
                            Grants-In-Aid (GIA) Projects
                        </option>
                        <option value="3">
                            Cross-Agency ICT Projects
                        </option>
                        <option value="4">
                            General Appropriations Act (GAA) Projects
                        </option>
                    </select>
                    <!-- Button -->
                    <div class="flex items-center">
                        <!-- Input Box -->
                        <input @input="ictTable.search(searchQuery)" v-show="searchExpanded" type="text" v-model="searchQuery"
                            placeholder="Search..."
                            class="mt-4 mr-1 border border-gray-400 rounded px-3 py-1 transition-width duration-300 search-input never-disable" />
                        <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="#0C6787" class="text-xl mt-4 mr-3"
                            @click="toggleSearch" />
                        <button type="button" @click="openModal(true)" :disabled="isDisabled"
                            :class="{'cursor-not-allowed': isDisabled}"
                            class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto">
                            <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                        </button>
                    </div>
                </div>
                <div class="m-4 max-h-[500px] overflow-y-auto" v-infinite-scroll="ictTable.loadMore">
                    <table class="w-full border-2 border-collapse border-gray-300 mb-5">
                        <thead class="border bg-content text-white z-10 sticky top-[-1px]">
                            <!-- columns (head) -->
                            <tr class="border mx-5 p-3 text-white">
                                <td class="prj_id"></td>
                                <td class="d-none"></td>
                                <td class="mx-5 py-2 pl-5 text-left border-r-2 border-white thead-title text-white"
                                    style="width: 65%;color:white !important">
                                    <div class="flex items-center">
                                        <div class="flex flex-col gap-0 mr-1" style="cursor:default"
                                            @click="ictTable.sortColumn('prj_name')">
                                            <!-- Render both up and down arrows -->
                                            <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                            <span class="hover:text-gray-500">▼</span>
                                        </div>
                                        <div class="text-center">NAME / TITLE OF ICT PROJECT</div>
                                    </div>
                                </td>
                                <td class="py-2 border-r-2 border-white thead-title text-white text-center"
                                    style="width: 15%;color:white !important">
                                    DURATION
                                </td>
                                <td class="py-2 border-r-2 border-white thead-title text-white text-center"
                                    style="width: 10%;color:white !important">
                                    RESOURCES
                                </td>
                                <td class="py-2 border-r-2 border-white thead-title text-white text-center"
                                    style="width: 10%;color:white !important">
                                    PMF
                                </td>
                            </tr>
                        </thead>
                        <template v-if="ictTable.data.value.length > 0">
                            <draggable v-model="ictTable.data.value" tag="tbody" item-key="prj_id"
                                ghost-class="ghost-class" @end="updateProjRank">
                                <template #item="{ element, index }">
                                    <tr
                                        class="border text-sm mx-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200 cursor-pointer mb-10">
                                        <td scope="row" class="px-2 text-center drag-cursor"><font-awesome-icon
                                                icon="fa-solid fa-grip-vertical" class="text-xl drag-cursor"
                                                color="#9ca3af" /></td>
                                        <td class="d-none">{{ element.prj_category }}</td>
                                        <td @click="edit_data(element.prj_id)" class="border px-4 py-2">
                                            {{ element.prj_name }}
                                        </td>
                                        <td @click="edit_data(element.prj_id)" class="border px-4 py-2">
                                            {{ element.prj_yr_start }} - {{ element.prj_yr_end }}
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            <button type="button" class="bg-sidebar rounded-full px-3 mx-2 never-disable"
                                                @click="openModal_rr(index, element.prj_id, element.prj_category, element.prj_name, element.prj_yr_start, element.prj_yr_end, true)">
                                                <font-awesome-icon icon="fa-solid fa-code-branch"
                                                    class="ml-2 mr-2 text-sm mt-1 cust-bg2" color="#0B6687" />
                                            </button>
                                        </td>
                                        <td class="border px-4 py-2 text-center">
                                            <button type="button" class="bg-sidebar rounded-full px-3 mx-2 never-disable"
                                                @click="openModal_pmf(index, element.prj_id, element.prj_category, element.prj_name, true)">
                                                <font-awesome-icon icon="fa-solid fa-gauge-high"
                                                    class="ml-2 mr-2 text-sm mt-1 cust-bg2" color="#0B6687" />
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </draggable>
                        </template>
                        <template v-else-if="ictTable.checker.value == true && ictTable.loading_stat.value != ''">
                            <tr>
                                <td colspan="6"
                                    class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                    Loading data...</td>
                            </tr>
                        </template>
                        <template v-else-if="ictTable.checker.value == false">
                            <tr>
                                <td colspan="6"
                                    class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                    No data to display.</td>
                            </tr>
                        </template>
                    </table>
                </div>
                <p class="text-left text-sm italic d-none" id="msg-rank"></p>
                <p class="text-center text-sm" v-if="showNoRecord">***No record/s found***</p>
            </div>
        </form>
        <!-- modal -->
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto" v-disable-all="isDisabled">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            <!-- <label id="ict_proj_type"></label>   -->{{ ict_project_name }}
                            <button @click="closeModal()" class="never-disable">
                                <div>
                                    <font-awesome-icon icon="fa-solid fa-xmark" class="text-xl rounded-full"
                                        style="color: #000" />
                                </div>
                            </button>
                        </p>
                    </div>
                </div>
                <div class="m-3 text-gray-700">
                    <form>
                        <input type="hidden" v-model="frmModICT.ict_proj_id" />
                        <div class="border-b border-gray-400"></div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Name / Title of ICT Project</span>
                            <TextAreaInput id="ict_proj_name" rows="4" type="text"
                                class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none" required maxlength="500"
                                v-model="frmModICT.ict_proj_name" @input="clearError('ict_proj_name', 'ict_proj')" :readonly="isDisabled"/>
                                <p v-if="frmModICT.ict_proj_name.length > 0" class="text-gray-500 text-xs">
                                    <span>{{ frmModICT.ict_proj_name.length }}</span> / 500 characters
                                </p>
                            <p v-if="errors_ict.ict_proj_name" class="text-red-500 text-sm text-error">{{
                                errors_ict.ict_proj_name[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <div class="flex justify-left gap-6 pb-4">
                                <!-- Year From -->
                                <div class="flex-grow md:w-3\/8 relative">
                                    <span class="flex flex-row label-text">Duration</span>
                                    <div class="relative">
                                        <VueDatePicker
                                            :startDate = "startDate"
                                            :config="datepickerConfig"
                                            text-input
                                            year-picker
                                            hide-input-icon
                                            auto-apply
                                            v-model="frmModICT.ict_yr_from"
                                            class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                            ref="datepicker" @closed="checkDateFrom('ict_yr_from', 'ict_yr_to')" :disabled="isDisabled" placeholder="From">
                                            <template #clear-icon="">
                                                <font-awesome-icon icon="fa-solid fa-calendar-days"
                                                    class="input-slot-image mt-1" />
                                            </template>
                                        </VueDatePicker>
                                    </div>
                                    <p v-if="errors_ict.ict_yr_from" class="text-red-500 text-sm text-error">{{
                                        errors_ict.ict_yr_from[0] }}</p>
                                </div>
                                <!-- Year To -->
                                <div class="flex-grow md:w-3\/6 relative">
                                    <span class="flex flex-row gap-2">
                                        <span class="flex flex-row label-text text-white">-</span>
                                    </span>
                                    <div class="relative">
                                        <VueDatePicker
                                            :startDate = "startDate"
                                            :config="datepickerConfig"
                                            text-input
                                            year-picker
                                            hide-input-icon
                                            auto-apply
                                            v-model="frmModICT.ict_yr_to"
                                            class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                            ref="datepicker" @closed="checkDateTo('ict_yr_from', 'ict_yr_to')" :disabled="isDisabled" placeholder="To">
                                            <template #clear-icon="">
                                                <font-awesome-icon icon="fa-solid fa-calendar-days"
                                                    class="input-slot-image mt-1" />
                                            </template>
                                        </VueDatePicker>
                                    </div>
                                    <p v-if="errors_ict.ict_yr_to" class="text-red-500 text-sm text-error">{{
                                        errors_ict.ict_yr_to[0] }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Objectives</span>
                            <p class="note-lbl mt-2">
                                List specific objectives.
                            </p>
                            <TextAreaInput id="ict_objectives" rows="4" type="text"
                                class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none" required
                                v-model="frmModICT.ict_objectives" @input="clearError('ict_objectives', 'ict_proj')" :readonly="isDisabled"/>
                            <p v-if="errors_ict.ict_objectives" class="text-red-500 text-sm text-error">{{ errors_ict.ict_objectives[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Deliverables</span>
                            <p class="note-lbl mt-2">
                                List deliverables (e.g. policies for issuance, trainings to be conducted, covered ISs
                                and DBs, infrastructure, etc.)
                            </p>
                            <TextAreaInput id="ict_deliverables" rows="4" type="text"
                                class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none" required
                                v-model="frmModICT.ict_deliverables" @input="clearError('ict_deliverables', 'ict_proj')"
                                @keydown.enter.prevent="addBullet" :readonly="isDisabled"/>
                            <p v-if="errors_ict.ict_deliverables" class="text-red-500 text-sm text-error">{{
                                errors_ict.ict_deliverables[0] }}</p>
                        </div>
                        <div v-show="isCrossAgency">
                            <!-- Lead Agency -->
                            <div class="mt-6 mx-5">
                                <span class="flex flex-row label-text">Lead Agency</span>
                                <v-select class="my-1 block border-gray-400 w-full rounded-md" id="ict_lead_agency"
                                    v-model="frmModICT.ict_lead_agency" :options="agenciesArray" label="agn_name"
                                    :reduce="agn_name => agn_name.agn_id" placeholder="Select Lead Agency"
                                    @update:modelValue="clearError('ict_lead_agency', 'ict_proj')" @keyup.enter="openModal_agn" :disabled="isDisabled"></v-select>
                                <p v-if="errors_ict.ict_lead_agency" class="text-red-500 text-sm text-error">{{
                                    errors_ict.ict_lead_agency[0] }}</p>
                            </div>
                            <!-- Implementing Agencies -->
                            <div class="mt-6 mx-5">
                                <span class="flex flex-row label-text">Implementing Agencies</span>
                                <v-select v-bind="$attrs" multiple class="my-1 block border-gray-400 w-full rounded-md"
                                    id="ict_imp_agencies" :modelValue="frmModICT.ict_imp_agencies" :options="agenciesArray"
                                    label="agn_name" :reduce="agn_name => agn_name.agn_id"
                                    placeholder="Select Implementing Agency"
                                    @update:modelValue="checkSelectedValue" @keyup.enter="openModal_agn" :disabled="isDisabled"></v-select>
                                <p v-if="errors_ict.ict_imp_agencies" class="text-red-500 text-sm text-error">{{
                                    errors_ict.ict_imp_agencies[0] }}</p>
                            </div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div v-show="!editMode">
                                <SecondaryButton class="border-btn text-base no_spacing never-disable" @click="closeModal()">Cancel</SecondaryButton>
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton class="border-btn text-base no_spacing" @click="delRecord('ict_proj')" :disabled="isDisabled">
                                    Delete
                                </SecondaryButton>
                            </div>
                            <PrimaryButton type="button" class="bg-sidebar text-base no_spacing"
                                @click="saveICTProject" :disabled="isDisabled">
                                Save
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

        <!-- Resource Requirements Modal -->
        <Modal :show="isOpen_rr" maxWidth="custom" bgColor="custom">
            <div class="w-full rounded-lg mx-auto" v-disable-all="isDisabled">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md mod-title-text px-5 pt-5 pb-3 flex items-center w-full">
                            <span class="flex-grow text-center">Resource Requirements</span>
                            <button @click="closeModal_rr()" class="never-disable">
                                <font-awesome-icon icon="fa-solid fa-xmark" class="text-2xl rounded-full"
                                    color="#fff" />
                            </button>
                        </p>
                    </div>
                </div>
                <div class="mt-3 text-gray-700">
                    <form>
                        <div class="border-b border-white"></div>
                        <div
                            class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12 ml-10 mr-10 mb-8">
                            <!-- Text -->
                            <div class="items-center justify-between">
                                <p class="font-bold text-black mt-5 ml-5 mr-4">
                                    {{ ict_proj_name_rr }}
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center justify-between mt-2">
                                <!-- Filter Section -->
                                <div class="flex flex-wrap items-center">
                                    <p class="font-bold text-black text-sm mr-1 ml-4">
                                        <font-awesome-icon icon="fa-solid fa-filter" />Filter by:
                                    </p>
                                     <!-- Allotment Class -->
                                    <select
                                        class="never-disable my-1 w-56 border-gray-400 rounded-md text-sm mr-2"
                                        v-model="filterByAllotmentClass" @change="triggerFilterByClass" ref="allotmentClassSelect"
                                    >
                                        <option value="0">Allotment Class</option>
                                        <option value="1">Capital Outlay</option>
                                        <option value="2">Maintenance and Other Operating Expenses</option>
                                    </select>
                                    <!-- Item Category -->
                                    <select
                                        class="never-disable my-1 w-56 border-gray-400 rounded-md text-sm mr-2"
                                        v-model="filterByItemCategory" @change="triggerFilterByCategory" ref="itemCategorySelect"
                                    >
                                        <option value="0">Item Category</option>
                                        <!-- Dynamically generated options -->
                                        <option
                                            v-for="category in itemCategories"
                                            :key="category.value"
                                            :value="category.value"
                                        >
                                            {{ category.label }}
                                        </option>
                                    </select>
                                </div>
                                <!-- Search and Button Section -->
                                <div class="flex items-center mt-2 sm:mt-0 ml-auto mr-5">
                                    <input
                                        ref="inputElement_rr"
                                        @input="filterTable"
                                        v-show="searchExpanded_rr"
                                        type="text"
                                        v-model="searchQuery_rr"
                                        placeholder="Search..."
                                        class="never-disable w-72 border border-gray-400 rounded px-3 py-1 mr-2 transition-width duration-300"
                                    />
                                    <font-awesome-icon
                                        icon="fa-solid fa-magnifying-glass"
                                        color="#0C6787"
                                        class="text-xl mr-3"
                                        @click="toggleSearch_rr"
                                    />
                                    <button
                                        type="button"
                                        @click="openModal_add_rr(true)"
                                        :disabled="isDisabled"
                                        :class="{'cursor-not-allowed': isDisabled}"
                                        class="flex-shrink-0 px-5 py-2 bg-sidebar text-white rounded-2xl"
                                    >
                                        <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                                    </button>
                                </div>
                            </div>
                            <div class="bg-white text-sm mt-4">
                                <div class="flex justify-center px-5 max-h-98 overflow-y-auto">
                                    <!-- table -->
                                    <table class="min-w-full divide-y w-full border-2 border-collapse border-gray-300">
                                        <thead class="border mx-5 text-white bg-sidebar">
                                            <!-- columns (head) -->
                                            <tr class="border mx-5 p-3 text-white">
                                                <td rowspan="2" scope="col"
                                                    class="mx-5 pl-5 text-white border-white border-r-2 border-b-2">
                                                    <b>ITEM (Allotment Class / Object of Expenditures)</b>
                                                </td>
                                                <td rowspan="2" scope="col"
                                                    class="mx-5 pl-5 text-left text-white border-r-2 border-white">
                                                    <b>NAME OF OFFICE / ORGANIZATIONAL UNITS</b>
                                                </td>
                                                <template v-if="res_years_val.length > 0">
                                                    <td v-for="yrVal in res_years_val" :key="yrVal" colspan="2" class="mx-5 p-3 text-center text-white border-r-2 border-white text-base">
                                                        <b>{{ yrVal }}</b>
                                                    </td>
                                                </template>
                                                <template v-else>
                                                    <template v-for="year_n in res_years" :key="year_n">
                                                        <td colspan="2" class="mx-5 p-3 text-center text-white border-r-2 border-white text-base">
                                                            Year <b>{{ year_n }}</b>
                                                        </td>
                                                    </template>
                                                </template>
                                            </tr>
                                            <tr class="border mx-5 p-3 text-black text-center bg-sky-100">
                                                <template v-for="n in res_years" :key="n">
                                                    <td class="mx-5 border-white text-black text-center border-r-2 border-b-2 text-sm px-1 font-bold">
                                                        Physical<br>Targets
                                                    </td>
                                                    <td class="mx-5 border-white text-black text-center border-r-2 border-b-2 text-sm font-bold">
                                                        Cost
                                                    </td>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="resources.length == 0">
                                                <tr>
                                                    <td :colspan="(res_years*2) + 3"
                                                        class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                                        {{  data_status }}
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <template v-for="(subCategories, category) in resources" :key="category">
                                                    <!-- Row for Category -->
                                                    <tr>
                                                        <td :colspan="res_years + 3"
                                                            class="py-1 px-5 text-left align-text-top">{{ category }}</td>
                                                    </tr>
                                                    <!-- Rows for Sub-Category-->
                                                    <template v-for="(items, subCategory) in subCategories"
                                                        :key="subCategory">
                                                        <tr>
                                                            <td :colspan="res_years + 3"
                                                                class="indent-7 py-1 italic font-bold px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                                {{ subCategory }}</td>
                                                        </tr>
                                                        <!-- Rows for Items -->
                                                        <template v-for="(offices, item) in items" :key="item">
                                                            <template v-for="(row, index) in offices">
                                                                <tr class="bg-sky-100 hover:bg-gray-100 hover:cursor-pointer"
                                                                    @click="editResReq(row.res_id)">
                                                                    <td
                                                                        class="py-3 px-5 font-extrabold text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                                        <span v-if="index == 0">
                                                                            <ul class="list-disc pl-16">
                                                                                <li>{{ row.item }}</li>
                                                                            </ul>
                                                                        </span>
                                                                    </td>
                                                                    <td
                                                                        class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                                        {{ row.office }}</td>
                                                                        <!-- Dynamic cells for each year with Cost and Value columns -->
                                                                        <template v-for="(unit, unitIndex) in row.years"  :key="unitIndex" >
                                                                            <td class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                                                                {{ unit.value }}
                                                                            </td>
                                                                            <td class="py-3 px-5 text-right align-text-top border-gray-300 border-b-2 border-r-2">
                                                                                {{ formatCurrency(unit.cost) }}
                                                                            </td>
                                                                        </template>

                                                                </tr>
                                                            </template>
                                                        </template>
                                                    </template>
                                                </template>
                                                <!-- Display CO total     -->
                                                <template v-if="res_co_total && Object.keys(res_co_total).length > 0">
                                                    <tr class="bg-sky-100">
                                                        <td colspan="2"
                                                            class="font-bold text-right py-3 px-5 align-text-top border-gray-300 border-b-2 border-r-2">
                                                            Total CO</td>
                                                        <td v-for="(total, year) in res_co_total " :key="'co-' + year" colspan="2"
                                                            class="font-bold py-3 px-5 text-right align-text-top border-gray-300 border-b-2 border-r-2">
                                                            {{ total === 0 ? '-' : formatCurrency(total) }}
                                                        </td>
                                                    </tr>
                                                </template>
                                                <!-- Display MOOE total     -->
                                                <template v-if="res_mooe_total && Object.keys(res_mooe_total).length > 0">
                                                    <tr class="bg-sky-100">
                                                        <td colspan="2"
                                                            class="font-bold text-right py-3 px-5 align-text-top border-gray-300 border-b-2 border-r-2">
                                                            Total MOOE</td>
                                                        <td v-for="(total, year) in res_mooe_total" :key="'mooe-' + year" colspan="2"
                                                            class="font-bold py-3 px-5 text-right align-text-top border-gray-300 border-b-2 border-r-2">
                                                            {{ total === 0 ? '-' : formatCurrency(total) }}
                                                        </td>
                                                    </tr>
                                                </template>
                                                <!-- Display grand total     -->
                                                <template v-if="res_grand_total && Object.keys(res_grand_total).length > 0 > 0">
                                                    <tr class="bg-sky-100">
                                                        <td colspan="2"
                                                            class="font-bold text-right py-3 px-5 align-text-top border-gray-300 border-b-2 border-r-2 uppercase">
                                                            Total</td>
                                                        <td v-for="(total, year) in res_grand_total" :key="'total-' + year" colspan="2"
                                                            class="font-bold py-3 px-5 text-right align-text-top border-gray-300 border-b-2 border-r-2">
                                                            {{ total === "0.00" ? '-' : formatCurrency(total) }}
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

        <!-- Add Resource Requirements Modal -->
        <Modal :show="isOpen_add_rr">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto" v-disable-all="isDisabled">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            <label>Resource Requirements</label>
                            <button @click="closeModal_add_rr()" class="never-disable">
                                <div>
                                    <font-awesome-icon icon="fa-solid fa-xmark" class="text-xl rounded-full"
                                        style="color: #000" />
                                </div>
                            </button>
                        </p>
                    </div>
                </div>
                <div class="m-3 text-gray-700">
                    <form>
                        <div class="border-b border-gray-400"></div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">ICT Item</span>
                            <p class="text-xs text-gray-500 mb-2">Indicate the ICT item to be dsiplayed</p>
                            <v-select :options="ictOptions" v-model="frmResReq.rr_ict_item"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_ict_item" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_ict_item')" :disabled="isDisabled"
                                >
                            </v-select>
                            <p v-if="errors_rr.rr_ict_item" class="text-red-500 text-sm text-error">{{
                                errors_rr.rr_ict_item[0]
                                }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Allotment Class</span>
                            <p class="text-xs text-gray-500 mb-2">Classify the item into Allotment Class</p>
                            <select name="rr_allot_class" id="rr_allot_class" disabled
                                    class="my-1 block w-72 border-gray-400 w-full rounded-md"
                                    v-model="frmResReq.rr_allot_class">
                                    <option value="1">
                                        Capital Outlay
                                    </option>
                                    <option value="2">
                                        Maintenance and Other Operating Expenses
                                    </option>
                            </select>
                            <p v-if="errors_rr.rr_allot_class" class="text-red-500 text-sm text-error">{{
                                errors_rr.rr_allot_class[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Office</span>
                            <p class="text-xs text-gray-500 mb-2">Indicate the location where the ICT items will be
                                displayed
                            </p>
                            <v-select v-model="frmResReq.rr_office" :options="officeOptions"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_office" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_office')" :disabled="isDisabled"
                                ></v-select>
                            <p v-if="errors_rr.rr_office" class="text-red-500 text-sm text-error">{{
                                errors_rr.rr_office[0] }}
                            </p>
                        </div>
                        <div class="mt-6 mx-5">
                            <div class="flex space-x-4 mt-4">
                                <div class="flex-1">
                                    <span class="flex flex-row label-text mb-1">Proposed Number of Units to be Deployed
                                        per
                                        Year</span>
                                    <p class="text-xs text-gray-500 mb-1">Specfiy the number of units to be deployed</p>
                                </div>
                                <div class="w-40 pl-14">
                                    Total: <span class="font-bold text-lg" style="color: #0B6687">{{
                                        formatCurrency(totalCost)
                                        }}</span></div>
                            </div>

                            <div class="flex space-x-4 mt-4">
                                <div class="flex-1">
                                    <span class="flex flex-row label-text mb-1">Year</span>
                                </div>
                                <div class="flex-1">
                                    <span class="flex flex-row label-text mb-1">Number of Units</span>
                                </div>
                                <div class="flex-1">
                                    <span class="flex flex-row label-text mb-1 pl-3">Cost</span>
                                </div>
                                <div class="w-7"></div>
                            </div>

                            <div v-for="(item, index) in units" :key="index" class="mt-1">
                                <div class="flex space-x-4">
                                    <div class="flex-1">
                                        <div class="relative">
                                            <VueDatePicker
                                                :config="datepickerConfig"
                                                text-input
                                                year-picker
                                                hide-input-icon
                                                :year-range="yearRange"
                                                auto-apply
                                                :min-date="minDate"
                                                :max-date="maxDate"
                                                v-model="item.rr_prop_year"
                                                class="my-1 block border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                                                <template #clear-icon="">
                                                    <font-awesome-icon icon="fa-solid fa-calendar-days"
                                                        class="input-slot-image mt-1" />
                                                </template>
                                            </VueDatePicker>
                                            <p v-if="errors_rr[`units.${index}.rr_prop_year`]"
                                                class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors_rr[`units.${index}.rr_prop_year`][0] }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <TextInput v-model="item.rr_prop_unit"
                                            @input="handleInput($event, item, `units.${index}.rr_prop_unit`, 'rr_prop_unit', 'frm', index)"
                                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white block w-full rounded-md" :readonly="isDisabled"/>
                                        <p v-if="errors_rr[`units.${index}.rr_prop_unit`]"
                                            class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors_rr[`units.${index}.rr_prop_unit`][0] }}
                                        </p>
                                    </div>
                                    <div class="flex-1">
                                        <TextInput v-model="item.rr_prop_cost"
                                            class="focus:outline-none focus:ring-0 border-0 border-gray-300 square-md shadow-none  bg-white w-full block rounded-md"
                                            placeholder="Amount in Peso (₱)"
                                            @input="handleInput($event, item, `units.${index}.rr_prop_cost`, 'rr_prop_cost', 'frm')"
                                            readonly />
                                        <!-- @blur="formatAmount(item, 'rr_prop_cost')" -->
                                        <p v-if="errors_rr[`units.${index}.rr_prop_cost`]"
                                            class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors_rr[`units.${index}.rr_prop_cost`][0] }} </p>
                                    </div>
                                    <div class="w-7 flex items-center justify-center h-auto">
                                        <!-- Button add and minus -->
                                        <div v-if="index === units.length - 1">
                                            <font-awesome-icon icon="fa-solid fa-circle-plus"
                                            :class="['text-xl', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                               style="color: #0B6687"
                                                @click="!isDisabled && addRowUnit(index)" />
                                        </div>
                                        <div v-if="index < units.length - 1">
                                            <font-awesome-icon icon="fa-solid fa-circle-minus"
                                            :class="['text-xl', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                               style="color: #0B6687"
                                                @click="!isDisabled && removeRowUnit(index)" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-6"></div>
                        </div>

                        <div class="border-b border-gray-400 mt-8"></div>

                        <!-- save and update button -->
                        <div class="footer flex justify-between items-center px-4 py-2">
                            <div class="footer-start">
                                <p v-if="errors_rr.ict_exist" class="text-red-500 text-sm text-error">{{
                                errors_rr.ict_exist[0] }}
                            </p>
                            </div>
                            <div class="footer-end">
                                <div class="mt-8  flex flex-row justify-end">
                                    <div v-show="!editMode">
                                        <SecondaryButton class="border-btn text-base mr-2 never-disable" @click="closeModal_add_rr()">Cancel
                                        </SecondaryButton>
                                        <PrimaryButton type="button" class="bg-sidebar text-base"
                                            @click="saveResourceRequirements" v-show="!editMode" :disabled="isDisabled">
                                            Save
                                        </PrimaryButton>
                                    </div>
                                    <div class="flex flex-row gap-1" v-show="editMode">
                                        <SecondaryButton class="border-btn text-base" @click="delResReq()" :disabled="isDisabled">
                                            Delete
                                        </SecondaryButton>
                                        <PrimaryButton type="button" class="bg-sidebar text-base"
                                            @click="saveResourceRequirements" :disabled="isDisabled">
                                            Update
                                        </PrimaryButton>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

        <!-- Performance Measurement Framework Modal -->
        <Modal :show="isOpen_pmf" maxWidth="custom" bgColor="custom">
            <div class="w-full rounded-lg mx-auto" v-disable-all="isDisabled">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md mod-title-text px-5 pt-5 pb-3 flex items-center w-full">
                            <span class="flex-grow text-center">Performance Measurement Framework</span>
                            <button @click="closeModal_pmf()" class="never-disable">
                                <font-awesome-icon icon="fa-solid fa-xmark" class="text-2xl rounded-full"
                                    color="#fff" />
                            </button>
                        </p>
                    </div>
                </div>
                <div class="mt-3 text-gray-700">
                    <form>
                        <div class="border-b border-white"></div>
                        <div
                            class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12 ml-10 mr-10 mb-8">
                            <!-- Text -->
                            <div class="items-center justify-between">
                                <p class="font-bold text-black mt-5 ml-5 mr-4">
                                    {{ ict_proj_name_pmf }}
                                </p>
                            </div>
                            <div class="flex items-center justify-between">
                                <!-- Text -->
                                <p class="font-bold text-black mt-4 ml-5"></p>
                                <!-- Button -->
                                <div class="flex items-center mt-4">
                                    <!-- Input Box -->
                                    <input ref="inputElement_pmf" @input="filterTable_pmf" v-show="searchExpanded_pmf" type="text"  v-model="searchQuery_pmf" placeholder="Search..." class="never-disable mr-1 border border-gray-400 rounded px-3 py-1 transition-width duration-300 search-input" />
                                    <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="#0C6787" class="text-xl mr-3" @click="toggleSearch_pmf"/>
                                    <button type="button" @click="openModal_add_pmf(true)" :disabled="isDisabled"
                                    :class="{'cursor-not-allowed': isDisabled}"
                                        class="flex-shrink-0 px-5 mr-8 py-2 bg-sidebar text-white rounded-2xl ml-auto">
                                        <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                                    </button>
                                </div>
                            </div>
                            <div class="bg-white text-sm mt-4">
                                <div class="flex justify-center px-5 max-h-98 overflow-y-auto">
                                    <!-- table -->
                                    <table class="min-w-full divide-y w-full border-2 border-collapse border-gray-300">
                                        <thead class="border mx-5 text-white bg-sidebar">
                                            <!-- columns (head) -->
                                            <tr>
                                                <th scope="col"
                                                    class="text-center p-4 text-white border-white border-r-2 border-b-2 font-bold uppercase">
                                                    hierarchy of targeted results
                                                </th>
                                                <th scope="col"
                                                    class="text-center p-4 text-white border-r-2 border-white font-bold uppercase">
                                                    objectively verifiable indicators (ovi)
                                                </th>
                                                <th scope="col"
                                                    class="text-center p-4 text-white border-r-2 border-white font-bold uppercase">
                                                    baseline data
                                                </th>
                                                <th scope="col"
                                                    class="text-center p-4 text-white border-r-2 border-white font-bold uppercase">
                                                    targets
                                                </th>
                                                <th scope="col"
                                                    class="text-center p-4 text-white border-r-2 border-white font-bold uppercase">
                                                    data collection methods
                                                </th>
                                                <th scope="col"
                                                    class="text-center p-4 text-white border-r-2 border-white font-bold uppercase">
                                                    responsible to collect data
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="pmfs.length == 0">
                                                <tr>
                                                    <td colspan="6"
                                                        class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                                        {{ data_status_pmf }}
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr v-for="(row, index) in pmfs" :key="index"
                                                    class="border text-sm mx-5 text-left bg-white hover:bg-gray-200 cursor-pointer"
                                                    @click="editPMF(row.id)">
                                                    <td
                                                        class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                        <span class="font-bold mb-3 block"
                                                            v-if="index === 0 || row.hierarchy !== pmfs[index - 1].hierarchy">{{
                                                            row.hierarchy }}</span>
                                                        {{ row.outcome }}
                                                    </td>
                                                    <td class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                        <ul v-for="(rovi, iovi) in row.ovis" :key="iovi">
                                                            <li class="mb-2">{{ rovi.indicator }}</li>
                                                        </ul>
                                                    </td>

                                                    <td class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                        <ul v-for="(rovi, iovi) in row.ovis" :key="iovi">
                                                            <li class="mb-2">{{ rovi.baseline }}</li>
                                                        </ul>
                                                    </td>

                                                    <td class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                        <ul v-for="(rovi, iovi) in row.ovis" :key="iovi">
                                                            <li class="mb-2">{{ rovi.target }}</li>
                                                        </ul>
                                                    </td>
                                                    <td
                                                        class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                        {{ row.methods }}</td>
                                                    <td
                                                        class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                        {{ row.responsible }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

        <!-- Add Performance Measurement Framework Modal -->
        <Modal :show="isOpen_add_pmf">
            <div class="rounded-pnl sm\:max-w-4xl" v-disable-all="isDisabled">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            <label>Performance Measurement Framework</label>
                            <button @click="closeModal_add_pmf()" class="never-disable">
                                <div>
                                    <font-awesome-icon icon="fa-solid fa-xmark" class="text-xl rounded-full"
                                        style="color: #000" />
                                </div>
                            </button>
                        </p>
                    </div>
                </div>
                <div class="m-3 text-gray-700">
                    <form>
                        <div class="border-b border-gray-400"></div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Hierarchy Type</span>
                            <v-select :options="hTypeOptions" v-model="frmPMF.pmf_type"
                                class="my-1 block border-gray-400 w-full rounded-md" id="pmf_type" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'pmf_type')"
                                placeholder="Select Hierarchy Type" :disabled="isDisabled">
                            </v-select>
                            <p v-if="errors_pmf.pmf_type" class="text-red-500 text-sm text-error">{{
                                errors_pmf.pmf_type[0] }}
                            </p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Hierarchy of Targeted Results</span>
                            <p class="text-xs text-gray-500 mb-2">Write the hierarchy of outcomes of the ICT Project</p>
                            <TextAreaInput id="pmf_target" rows="4" type="text"
                                class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none" required
                                v-model="frmPMF.pmf_target" @input="clearError('pmf_target', 'ict_pmf')" :readonly="isDisabled"/>
                            <p v-if="errors_pmf.pmf_target" class="text-red-500 text-sm text-error">{{
                                errors_pmf.pmf_target[0]
                                }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Data Collection Methods</span>
                            <p class="text-xs text-gray-500 mb-2">Identify data collection method for gathering the
                                requried
                                data</p>
                            <TextAreaInput id="pmf_methods" rows="4" type="text"
                                class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none" required
                                v-model="frmPMF.pmf_methods" @input="clearError('pmf_methods', 'ict_pmf')" :readonly="isDisabled"/>
                            <p v-if="errors_pmf.pmf_methods" class="text-red-500 text-sm text-error">{{
                                errors_pmf.pmf_methods[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Responsible to Collect Data</span>
                            <p class="text-xs text-gray-500 mb-2">Identify the Unit. Internal or external to the agency,
                                responsible for collecting the data</p>
                            <TextInput id="pmf_resp_coll_data" type="text"
                                class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none" required
                                v-model="frmPMF.pmf_resp_coll_data"
                                @input="clearError('pmf_resp_coll_data', 'ict_pmf')" :readonly="isDisabled"/>
                            <p v-if="errors_pmf.pmf_resp_coll_data" class="text-red-500 text-sm text-error">{{
                                errors_pmf.pmf_resp_coll_data[0] }}</p>
                        </div>

                        <div class="mt-6 mx-5">

                            <div class="flex space-x-4">
                                <div class="flex-1">
                                    <span class="flex flex-row label-text mb-1">OVI</span>
                                    <p class="text-xs text-gray-500 mb-1">Measurable indicators that will prove that the
                                        outcomes and outputs have been achieved</p>
                                </div>
                                <div class="flex-1">
                                    <span class="flex flex-row label-text mb-1">Baseline Data</span>
                                    <p class="text-xs text-gray-500 mb-1">Stat corresponding baseline data</p>
                                </div>
                                <div class="flex-1">
                                    <span class="flex flex-row label-text mb-1">Targets</span>
                                    <p class="text-xs text-gray-500 mb-1">Enumerate targets of the project for each OVI
                                        using
                                        the baseline data</p>
                                </div>
                                <div class="w-7"></div>
                            </div>

                            <div v-for="(item, index) in ovis" :key="index" class="mt-3">
                                <input type="hidden" v-model="item.pmf_ovi_id"/>
                                <div class="flex space-x-4 mt-6">
                                    <div class="flex-1">
                                        <TextAreaInput rows="4" v-model="item.pmf_indicator"
                                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white block w-full rounded-md"
                                            @input="clearError(`ovis.${index}.pmf_indicator`, 'ict_pmf')" :readonly="isDisabled"/>
                                        <p v-if="errors_pmf[`ovis.${index}.pmf_indicator`]"
                                            class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors_pmf[`ovis.${index}.pmf_indicator`][0] }}
                                        </p>
                                    </div>
                                    <div class="flex-1">
                                        <TextAreaInput rows="4" v-model="item.pmf_base_data"
                                            class=" border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white block w-full rounded-md"
                                            @input="clearError(`ovis.${index}.pmf_base_data`, 'ict_pmf')" :readonly="isDisabled"/>
                                        <p v-if="errors_pmf[`ovis.${index}.pmf_base_data`]"
                                            class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors_pmf[`ovis.${index}.pmf_base_data`][0] }} </p>
                                    </div>
                                    <div class="flex-1">
                                        <TextAreaInput rows="4" v-model="item.pmf_targets"
                                            class=" border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white block w-full rounded-md"
                                            @input="clearError(`ovis.${index}.pmf_targets`, 'ict_pmf')" :readonly="isDisabled"/>
                                        <p v-if="errors_pmf[`ovis.${index}.pmf_targets`]"
                                            class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors_pmf[`ovis.${index}.pmf_targets`][0] }} </p>
                                    </div>
                                    <div class="w-7 flex items-center justify-center h-auto">
                                        <!-- Button add and minus -->
                                        <div v-if="index === ovis.length - 1">
                                            <font-awesome-icon icon="fa-solid fa-circle-plus"
                                            :class="['text-xl', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                               style="color: #0B6687"
                                                @click="!isDisabled && addRowPMF(index)"/>
                                        </div>
                                        <div v-if="index < ovis.length - 1">
                                            <font-awesome-icon icon="fa-solid fa-circle-minus"
                                            :class="['text-xl', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                               style="color: #0B6687"
                                                @click="!isDisabled && removeRowPMF(index)"/>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div v-show="!editMode">
                                <SecondaryButton class="border-btn text-base mr-2 no_spacing never-disable" @click="closeModal_add_pmf()">Cancel</SecondaryButton>
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton class="border-btn text-base no_spacing" @click="delPMF()" :disabled="isDisabled">
                                    Delete
                                </SecondaryButton>
                            </div>
                            <PrimaryButton type="button" class="bg-sidebar text-base no_spacing"
                                @click="savePMF" :disabled="isDisabled">
                                Save
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

        <!-- Agency Modal -->
        <Modal :show="isOpen_agn">
            <div class="rounded-pnl sm\:max-w-4xl" v-disable-all="isDisabled">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                             Agency / Institution
                            <button @click="closeModal_agn()" class="never-disable">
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
                                    required v-model="frmModal.agn_name" @input="clearError('agn_name','agn')" :readonly="isDisabled"/>
                                <p v-if="errors.agn_name" class="text-red-500 text-sm text-error">{{ errors.agn_name[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Alias <i>(short name)</i></span>
                            <TextInput id="agn_code" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                    required v-model="frmModal.agn_code" @input="clearError('agn_code','agn')" :readonly="isDisabled"/>
                                <p v-if="errors.agn_code" class="text-red-500 text-sm text-error">{{ errors.agn_code[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Agency Group</span>
                            <select name="agn_group" id="agn_group" @change="clearError('agn_group','agn')"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" v-model="frmModal.agn_group" :disabled="isDisabled">
                                    <option value="1">Office of the Secretary</option>
                                    <option value="2">Regional Offices</option>
                                    <option value="3">Sectoral Planning Councils</option>
                                    <option value="4">Collegial Bodies</option>
                                    <option value="5">Research and Development Institutes</option>
                                    <option value="6">Scientific and Technical Service Institutes</option>
                            </select>
                            <p v-if="errors.agn_group" class="text-red-500 text-sm text-error">{{ errors.agn_group[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Agency Official Website Link</span>
                            <TextInput id="agn_website" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModal.agn_website" @input="isValidUrl" :readonly="isDisabled"/>
                                <p v-if="errors.agn_website" class="text-red-500 text-sm text-error">{{ errors.agn_website[0] }}</p>
                        </div>
                        <div class="flex justify-between mt-10 mx-5">
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row label-text">Name of Agency Head</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_fname" type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none" required
                                        v-model="frmModal.agn_head_fname" @input="clearError('agn_head_fname','agn')" placeholder="First Name" :readonly="isDisabled"/>
                                </div>
                                <p v-if="errors.agn_head_fname" class="text-red-500 text-sm text-error">{{ errors.agn_head_fname[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_mi" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                    max:8 v-model="frmModal.agn_head_mi" placeholder="M.I." :readonly="isDisabled"/>
                                </div>
                                <p v-if="errors.agn_head_mi" class="text-red-500 text-sm text-error">{{ errors.agn_head_mi[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_lname" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModal.agn_head_lname" @input="clearError('agn_head_lname','agn')" placeholder="Surname" :readonly="isDisabled"/>
                                </div>
                                <p v-if="errors.agn_head_lname" class="text-red-500 text-sm text-error">{{ errors.agn_head_lname[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_sfx" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    v-model="frmModal.agn_head_sfx" placeholder="Suffix" :readonly="isDisabled"/>
                                </div>
                                <p v-if="errors.agn_head_sfx" class="text-red-500 text-sm text-error">{{ errors.agn_head_sfx[0] }}</p>
                            </div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div class="flex flex-row gap-1">
                                <SecondaryButton class="border-btn text-base no_spacing never-disable" @click="closeModal_agn()">Cancel</SecondaryButton>
                            </div>
                            <PrimaryButton type="button" class="bg-sidebar text-base no_spacing"
                                @click="saveAgency" :disabled="isDisabled">
                                Save
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>
        <!-- loading screen -->
        <div v-if="isLoading == true" class = "loading-screen">
            <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
                <div></div><div></div><div></div><div></div><div></div>
            </div></div>
        </div>
    </div>
</template>

<style>
@import "vue-select/dist/vue-select.css";
</style>

<script>
import disableMixin from "../mixin/disableFormMixin.js";
import { reactive, ref, toHandlers, inject,computed } from "vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
import Modal from "../Modal.vue";
import Swal from "sweetalert2";
import VueSelect from "vue-select";
import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css'
import draggable from "vuedraggable";
// import { extractIdentifiers } from "vue/compiler-sfc";

import { mapGetters, useStore, mapState, mapActions } from 'vuex';

import { vInfiniteScroll } from '@vueuse/components';
import { useTableData } from "../composables/tables.js";


import { toRaw } from 'vue';

export default {
    setup(){
        const config = {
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
        }
        const store = useStore();

        const startYear = computed(() => store.getters['year/startYear']);
        const endYear = computed(() => store.getters['year/endYear']);
        let agencyID = store.getters['agency/agencyID'];

        const start = ref(null);
        const end = ref(null);
        const globalState = inject('globalState');
        const startCY = globalState.globalStartCY;
        const endCY = globalState.globalEndCY;

        //console.log("🚀 ~ setup ~ startCY:", startCY)
        //console.log("🚀 ~ setup ~ ${endCY}:", endCY)
        if(startYear > 0 && endYear > 0){ //dynamic year value
            start.value = startYear;
            end.value = endYear;
        }else if(startCY > 0 && endCY > 0){ // initial year value if any
            start.value = startCY;
            end.value = endCY;
        }else{
            start.value = new Date().getFullYear();
            end.value = new Date().getFullYear();
        }

        const globalStateAgency = inject('globalStateAgency');
        const initialAgencyID = globalStateAgency.globalAgencyID;

        agencyID = (agencyID > 0) ? agencyID : initialAgencyID;

        const ictTable = useTableData(`/get-ict-projects-with-pagination/${start.value}/${end.value}/${agencyID}`, 'prj_category');

        const defaultICTCateg = 1;
        const defaultRevNo = store.getters['revision_data/latRevNo'];
        ictTable.customParameters({
            category: defaultICTCateg,
            revision_no: defaultRevNo
        });

        const ictTableInitial = null;

        return {ictTable};

    },
    directives: {
        'infinite-scroll': vInfiniteScroll
    },
    components: {
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        Modal,
        'v-select': VueSelect,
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
            yearRange: [1990, new Date().getFullYear() + 10],

            ict_project: 1,
            ict_project_name: "Internal ICT Projects",
            ict_proj_name_rr: "",
            ict_proj_name_pmf: "",
            ict_proj_id: 0,

            frmModICT: {
                ict_proj_id: 0,
                ict_proj_name: "",
                ict_yr_from: null,
                ict_yr_to: null,
                ict_objectives: "",
                ict_deliverables: "",
                ict_lead_agency: "",
                ict_imp_agencies: [],
            },
            //Agency
            frmModal: {
                agn_id: 0,
                agn_name: "",
                agn_alias: "",
                agn_group: "",
                agn_website: "",
                agn_head_fname: "",
                agn_head_mi: "",
                agn_head_lname: "",
                agn_head_sfx: ""
            },

            //Resource Requirements variables
            frmResReq: {
                rr_id: 0,
                rr_ict_item: "",
                rr_allot_class: "",
                rr_office: "",
            },
            resources: [],
            res_years: 1,
            res_years_val: [],
            resources_units: [],
            res_co_total: [],
            res_mooe_total: [],
            res_grand_total: [],
            ict_start_year: null,
            ict_end_year: null,
            year: null,
            minDate: null,
            maxDate: null,
            ict_item_name: "",
            ict_item_cost: 0,
            officeOptions: [],
            ictOptions: [],
            itemCategories: [],
            allotmentOptions: [
                { value: 1, label: 'Capital Outlay' },
                { value: 2, label: 'Maintenance and Other Operating Expenses' }
            ],
            units: reactive([{ rr_prop_year: "", rr_prop_unit: "", rr_prop_unit_cost: "", rr_prop_cost: "" }]),
            totalCost: 0,

            //Performance Measurement Frameworks variables
            frmPMF: {
                pmf_id: 0,
                pmf_type: "",
                pmf_target: "",
                pmf_methods: "",
                pmf_resp_coll_data: "",
            },

            pmfs: [],
            pmf_ovi: [],
            hTypeOptions: [
                { value: 1, label: 'Intermediate Outcome' },
                { value: 2, label: 'Immediate Outcome' },
                { value: 3, label: 'Outputs' }
            ],
            ovis: reactive([{ pmf_ovi_id: "", pmf_indicator: "", pmf_base_data: "", pmf_targets: "" }]),


            //Modal and validations
            isOpen: false,
            isOpen_rr: false,
            isOpen_add_rr: false,
            rr_startCY: 0,
            rr_endCY: 0,
            isOpen_pmf: false,
            isOpen_add_pmf: false,
            isOpen_agn: false,
            editMode: false,
            isCrossAgency: false,
            tableData: [],
            editedIndex: -1,
            searchQuery: "",
            searchQuery_rr: "",
            searchQuery_pmf: "",
            searchExpanded: false,
            searchExpanded_rr: false,
            searchExpanded_pmf: false,
            filteredDataProj: [],
            filteredData: [],
            errors: {},
            errors_ict: {},
            errors_rr: {},
            errors_pmf: {},
            agenciesArray: [],
            sortBy: '',
            sortDir: 'asc',
            showNoRecord: false,
            prevAgnVals: [],
            data_status: '',
            data_status_pmf: '',
            isLoading: true,
            //initial selected calendar year
            startCY: null,
            endCY: null,

            //selected agency for admin account
            initialAgencyID: 0,
            startDate: new Date().getFullYear().toString(),
            filterByAllotmentClass: 0,
            filterByItemCategory: 0,

            revisionsCopy : [],
            selectedVer: 0,
        };
    },
    computed: {
        filteredDataComp() {
            if (!this.searchQuery) {
                this.tableData;
                return this.tableData.filter(item => item.prj_category == this.ict_project);
                //return this.getICTProjects();
            } else {
                const searchLower = this.searchQuery.toLowerCase();
                return this.tableData.filter(row =>
                    row.prj_name.toLowerCase().includes(searchLower) ||
                    row.prj_yr_start.toLowerCase().includes(searchLower) ||
                    row.prj_yr_end.toLowerCase().includes(searchLower) &&
                    row.prj_category == this.ict_project
                );
            }
        },
        filterbyType() {
            return this.tableData.filter(item => item.prj_category == this.ict_project);
        },
        //listen to year changes from the side menu
        ...mapGetters('year', ['startYear', 'endYear']),
        ...mapGetters('agency', ['agencyID']),
        ...mapState("sel_version", ["selectedVersion"]),
        ...mapState("revision_data", ["latRevNo"]),
        // listen to changes in revision data and revision number
        ...mapGetters('revision_data', ['allRevisions','revisions', 'isspStatus']),
        //...mapGetters('category_data', ['latICTCategory']),
    },
    mounted() {
        //Get selected calendar year if has selected value initially
        this.getSelCY();
        //Get selected agency if has selected value initially
        this.getSelAgency();

        this.loadAgencies();
        this.getICTProjects();
        this.def_del();
        this.filteredData = this.tableData;
        this.filteredDataProj = this.filterbyType;

        //Resource Requirements
        this.fetchOfficeOptions();
        this.fetchIctOptions();
        this.fetchItemCategories();
    },
    methods: {
        ...mapActions("category_data", ["storeLatestICTProjCategory"]),
        //TODO:: adjust table display based on selected project type
        // handleRevisionsUpdate(newRevisions) {
        //     // Handle the updated revisions data here

        //     if (newRevisions && typeof newRevisions === "object") {

        //         // display versions of databases
        //         const filteredDatabaseData = this.ictTableInitial.filter(item =>
        //             this.revisionsCopy.some(revision => revision.log_mod_id == item.prj_id && revision.log_action.includes('Added <b>Internal ICT') && revision.log_ssp_revision <= this.selectedVer)
        //         );

        //         this.ictTable.data.value = filteredDatabaseData;
        //         console.log("🚀 ~ handleRevisionsUpdate ~ this.ictTable:", this.ictTable)

        //     } else {
        //         console.error("newRevisions is null or undefined!", newRevisions);
        //     }
        // },
        getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        },
        async fetchItemCategories(){
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-item-categories');
                this.itemCategories = response.data.map(category => ({
                    value: category.cat_id,
                    label: category.cat_name,
                }));
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        //function to be call if year changes
        async checkYears() {
            console.log('checkYears triggered')
            let start,end;
            if(this.startYear > 0 && this.endYear > 0){ //dynamic year value
                start = this.startYear;
                end = this.endYear;
            }else if(this.startCY > 0 && this.endCY > 0){ // initial year value if any
                start = this.startCY;
                end = this.endCY;
            }else{
                start = new Date().getFullYear();
                end = new Date().getFullYear();
            }
            let agency = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;

            await this.loadData(start, end, agency);
            //this.loadData(start, end, agency);
            //validation to check for editable fields
            this.fetchUserData(agency, start, end);
            this.clearErrors();
        },
        clearErrors(){
            this.errors = {};
            this.errors_ict = {};
            this.errors_rr = {};
            this.errors_pmf = {};
        },
        async loadData(start, end, agencyID) {
            this.isLoading = true;
            try {
                console.log('Start loadData:', { start, end, agencyID });
                this.ictTable.data.value = [];
                this.ictTable.checker.value = true;
                // Execute the data fetching
                await this.ictTable.changeRoute("/get-ict-projects-with-pagination/" + start + "/" + end + "/" + agencyID, 'prj_category');
                //const ictTable = useTableData(`/get-ict-projects-with-pagination/${start.value}/${end.value}/${agencyID}`, 'prj_category');
                this.ictTable.customParameters({
                    category: this.ict_project,
                    revision_no: this.latRevNo
                });

            } catch (error) {
                console.error('There was a problem with the fetch operation:', error);
            } finally {
                // Ensure the loading indicator is hidden after the minimum display time
                await new Promise(resolve => setTimeout(resolve, 1000));
                this.isLoading = false;
            }
        },
        //function to be call if agency changes
        async checkAgency() {
            let start,end;
            if(this.startYear > 0 && this.endYear > 0){ //dynamic year value
                start = this.startYear;
                end = this.endYear;
            }else if(this.startCY > 0 && this.endCY > 0){ // initial year value if any
                start = this.startCY;
                end = this.endCY;
            }else{
                start = new Date().getFullYear();
                end = new Date().getFullYear();
            }
            const agency =  this.agencyID > 0 ? this.agencyID : this.initialAgencyID;
            await this.loadData(start, end, agency);
            //validation to check for editable fields
            this.fetchUserData(agency, start, end);
            this.clearErrors();
        },
        //get initial global value of start and end year
        getSelCY() {
            const globalState = inject('globalState');
            this.startCY = globalState.globalStartCY;
            this.endCY = globalState.globalEndCY;
        },
        //get initial global value of agency id
        getSelAgency() {
            const globalStateAgency = inject('globalStateAgency');
            this.initialAgencyID = globalStateAgency.globalAgencyID;
        },
        formatCurrency(value) {
             // If value is already a string like "₱1,234.56", return it as-is
            if (typeof value === 'string' && /^₱\d{1,3}(,\d{3})*(\.\d{2})?$/.test(value)) {
                return '₱' + value;
            }

            // Parse the value to a float
            const numberValue = parseFloat(value);

            // Handle invalid numbers
            if (isNaN(numberValue)) {
                return '₱0.00';
            }

            if (value === 0) {
                return '₱0.00';
            }

            return '₱' + numberValue.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },

        //ICT Projects functions
        updateFilteredDataProj() {
            this.filteredDataProj = this.filteredDataComp;
        },
        checkDateFrom(start, end) {
            if (this.frmModICT[start] > this.frmModICT[end]) {
                this.errors_ict[start] = ['Start Year should be earlier than or equal to End Year.'];
            } else {
                this.errors_ict[start] = [''];
                this.errors_ict[end] = [''];
            }
        },
        checkDateTo(start, end) {
            if (this.frmModICT[end] < this.frmModICT[start]) {
                this.errors_ict[end] = ['End Year should be later than or equal to Start Year.'];
            } else {
                this.errors_ict[start] = [''];
                this.errors_ict[end] = [''];
            }
        },
        async changeICTProject(e) {
             // Show loading indicator
             this.isLoading = true;
            try {
                var selectedOption = e.target.options[e.target.options.selectedIndex];

                var name = selectedOption.text;
                var value = selectedOption.value;

                //Save ICT project Category to mapAction
                await this.storeLatestICTProjCategory({
                    latICTCategory : value
                });
                //console.log('Revision No:' + this.selectedVer + ' | Category: ' + this.latICTCategory);

                await this.ictTable.customParameters({
                    category: value,
                    revision_no: this.latRevNo
                });

                // Update data and state after successful operation
                this.ict_project_name = name;
                this.filteredDataProj = this.filterbyType;
                this.showNoRecord = false;
            } catch (error) {
                // Handle any errors that occur during the asynchronous operation
                console.error('Error fetching data:', error);
            } finally {
                // Hide loading indicator
                //console.log('Loading started...');
                // Simulate an async operation with a timeout
                await new Promise(resolve => setTimeout(resolve, 1000));
                //console.log('Loading finished.');
                this.isLoading = false;
            }
        },
        // on change event of filter by ICT Project type
        triggerSelectChange() {
            const selectElement = this.$refs.ictProjectSelect;

            //Create a mock event object to pass to the method
            const event = {
                target: selectElement
            };

            // Call the changeICTProject method directly
            this.changeICTProject(event);
        },
        // on change event of filter by allotment class
        triggerFilterByClass() {
            this.getResourceRequirements(this.ict_proj_id,  this.rr_startCY, this.rr_endCY);
        },
        // on change event of filter by allotment class
        triggerFilterByCategory() {
            this.getResourceRequirements(this.ict_proj_id,  this.rr_startCY, this.rr_endCY);
        },
        incrementYear: function (yr) {
            return yr;
        },
        //Fetch details of ICT project to be updated
        edit_data: function (id) {
            this.editMode = true;

            // Get the project data from the already loaded ictTable
            const item = this.ictTable.data.value.find(el => el.prj_id === id);

            if (!item) {
                console.warn('Project not found in ictTable.data');
                return;
            }

            this.frmModICT = {
                ict_proj_id: id,
                ict_proj_name: item.prj_name,
                ict_yr_from: item.prj_yr_start,
                ict_yr_to: item.prj_yr_end,
                ict_objectives: item.prj_objectives,
                ict_deliverables: item.prj_deliverables,
                ict_lead_agency: item.prj_lead_agn_id,
                ict_imp_agencies: []
            };

            // Split implementers and map with agency names
            const imp_agns = item.prj_implmnt_agncy?.split(',') || [];
            this.frmModICT.ict_imp_agencies = imp_agns
                .map(agn_id => {
                    const agency = this.agenciesArray.find(agn => agn.agn_id === parseInt(agn_id));
                    return agency ? { agn_id: agency.agn_id, agn_name: agency.agn_name } : null;
                })
                .filter(Boolean);

            this.check_type(item.prj_category);
            this.showHiddenFields(item.prj_category);
            this.isOpen = true;
        },
        //Show hidden fields if ICT Project is Cross Agency
        showHiddenFields(value) {
            if (value == 3) {
                return this.isCrossAgency = true;
            } else {
                return this.isCrossAgency = false;
            }
        },
        closeModal() {
            this.isOpen = false;
            this.resetModalFields();
            this.editMode = false;
            this.prevAgnVals = [];
        },
        resetModalFields() {
            this.frmModICT = {
                ict_proj_id: 0,
                ict_proj_name: "",
                ict_yr_from: null,
                ict_yr_to: null,
                ict_objectives: "",
                ict_deliverables: "",
                ict_lead_agency: "",
                ict_imp_agencies: [],
            }
            this.errors_ict = {};
            this.isCrossAgency = false;
            this.editedIndex = -1;
            this.editMode = false;
        },
        openModal_agn: function () {
            this.isOpen_agn = true;
        },
        closeModal_agn: function () {
            this.isOpen_agn = false;
            this.reset_agn();
        },
        reset_agn(){
            this.frmModal = {
                agn_id: 0,
                agn_name: "",
                agn_alias: "",
                agn_group: "",
                agn_website: "",
                agn_head_fname: "",
                agn_head_mi: "",
                agn_head_lname: "",
                agn_head_sfx: ""
            };
            this.errors = {};
        },
        //Check ICT Project type
        check_type(value) {
            return this.ict_project_name = (value == '1') ? 'Internal ICT Projects' : (value == '2') ? 'Grants-In-Aid (GIA) Projects' : (value == '3') ? 'Cross-Agency ICT Projects' : 'General Appropriations Act (GAA) Projects';
        },
        addBullet() {
            // Add a bullet point at the end of the current text followed by a newline
            this.frmModICT.ict_deliverables += '\n\u2022 ';
        },
        async saveICTProject() {
            try {
                this.isLoading = true;
                const msg = this.editMode === false ? 'added' : 'updated';
                this.frmModICT.ict_imp_agencies.map(item => {
                    if (item && typeof item === 'object') {
                        return item.agn_id; // Adjust this based on the actual structure of the item
                    }
                    return item; // Return as-is if not an object
                });
                this.frmModICT.ict_yr_from = this.frmModICT.ict_yr_from ? parseInt(this.frmModICT.ict_yr_from) : "";
                this.frmModICT.ict_yr_to = this.frmModICT.ict_yr_to ? parseInt(this.frmModICT.ict_yr_to) : "";
                const formData = new FormData();
                for (const key in this.frmModICT) {
                    if(this.frmModICT[key]){
                        formData.append(key, this.frmModICT[key]);
                    }
                }
                formData.append('ict_proj_id', this.frmModICT.ict_proj_id ?? 0);
                formData.append('ict_project', this.ict_project);
                formData.append('agencyID', (this.agencyID > 0) ? this.agencyID : this.initialAgencyID);
                formData.append('verifyStartYear', (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear());
                formData.append('verifyEndYear', (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear());
                const response = await axios.post('/store-ict-project', formData, {
                    headers: {
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    }
                });
                //console.log(formData.toString());
                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
                    this.errors_ict = response.data.errors;
                }else if (response.data.status === 'failed') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.data.error,
                    });
                }else if (response.data.status === 'invalid') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Non-existing affiliated Agency!',
                        text: response.data.error,
                    }).then(() => {
                        this.closeModal();
                    });
                }else {
                    //ICT Project type
                    const proj_type = (this.ict_project == '1') ? 'Internal' : (this.ict_project == '2') ? 'Grants-In-Aid (GIA)' : (this.ict_project == '3') ? 'Cross-Agency' : 'General Appropriations Act (GAA)';
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: proj_type + ' ICT Project '+ msg +' successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal();
                        this.isLoading = true;
                        //Display to table ict projects
                        this.ictTable.resetTable();
                        this.getICTProjects();
                        this.filteredDataProj = this.filterbyType;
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
            finally {
                this.isLoading = false;
            }
        },
        //Get ICT PRojects List
        async getICTProjects() {
            let start,end;
            //check if initial or dynamic year variables has value
            if(this.startYear > 0 && this.endYear > 0){ //dynamic year value
               start = this.startYear;
               end = this.endYear;
            }else if(this.startCY > 0 && this.endCY > 0){ // initial year value if any
                start = this.startCY;
                end = this.endCY;
            }else{ // initial year value if any
                start = new Date().getFullYear();
                end = new Date().getFullYear();
            }
            //check if initial or dynamic agency id variables has value
            let agency = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
            try{
                await axios
                .get("/get-ict-projects/" + start + "/" + end + "/" + agency)
                .then((res) => {
                    // console.log(res);
                    this.tableData = res.data;
                })
                .catch();

                setTimeout(() => {
                    this.ictTableInitial = JSON.parse(JSON.stringify(toRaw(this.ictTable.data.value)));
                    console.log("🚀 ~ setTimeout ~ ictTableInitial:", this.ictTableInitial)
                }, 1000);
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.isLoading = false;
            }
        },

        //Load agencies
        async loadAgencies() {
            try {
                const response = await fetch("/get-agencies");
                const agnList = await response.json();
                // Map sysList to array of objects with label and value properties
                this.agenciesArray = agnList.map(agn => ({
                    agn_id: agn.agn_id,
                    agn_name: agn.agn_name
                }));
            } catch (error) {
                console.error(error);
            }
        },
        sortColumn(column) {
            // Toggle sorting direction if sorting the same column
            if (this.sortBy === column) {
                this.sortDir = this.sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                // Reset sorting direction when sorting a new column
                this.sortDir = 'asc';
            }
            // Set the column being sorted
            this.sortBy = column;

            this.tableData.sort((a, b) => {
                const aValue = a[column] || '';
                const bValue = b[column] || '';
                return this.sortDir === 'asc' ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
            });
        },
        toggleSearch() {
            this.searchExpanded = !this.searchExpanded;
        },
        filterTable() {
            this.getResourceRequirements(this.ict_proj_id,  this.rr_startCY, this.rr_endCY);
        },
        toggleSearch_rr() {
            if(this.searchQuery_rr != null){
                this.searchQuery_rr = null;
                this.getResourceRequirements(this.ict_proj_id,  this.rr_startCY, this.rr_endCY);
            }
            if(this.filterByAllotmentClass > 0 || this.filterByItemCategory > 0){
                this.getResourceRequirements(this.ict_proj_id,  this.rr_startCY, this.rr_endCY);
            }
            this.searchExpanded_rr = !this.searchExpanded_rr;

            setTimeout(() => {
                    this.$refs.inputElement_rr.focus();
            }, 100);
        },
        filterTable_pmf() {
            this.getPMF(this.ict_proj_id);
        },
        toggleSearch_pmf() {
            if(this.searchQuery_pmf != null){
                this.searchQuery_pmf = null;
                this.getPMF(this.ict_proj_id);
            }
            this.searchExpanded_pmf = !this.searchExpanded_pmf;

            setTimeout(() => {
                    this.$refs.inputElement_pmf.focus();
            }, 100);
        },
        clearError(field, frm) {
            if (frm == 'ict_proj') {
                // Check if the field is not empty
                if (this.frmModICT[field]) {
                    // Clear error for a specific field
                    this.errors_ict[field] = null;
                } else {
                    // If the field is empty, show the error message again
                    this.errors_ict[field] = ['This field is required.'];
                }
            } else if (frm == 'ict_pmf') {
                // Check if the field is not empty
                if (this.ovis.length > 0) {
                    // Clear error for a specific field
                    this.errors_pmf[field] = null;
                } else {
                    // If the field is empty, show the error message again
                    this.errors_pmf[field] = ['This field is required.'];
                }
            }else{
                if (this.frmModal[field]) {
                    // Clear error for a specific field
                    this.errors[field] = null;
                } else {
                    // If the field is empty, show the error message again
                    this.errors[field] = ['This field is required.'];
                }
            }
        },
        async checkSelectedValue(value) {
            // Ensure `value` is an array and has the expected structure
            let tempValue = value.map(item => {
                if (item && typeof item === 'object') {
                    return item.agn_id; // Adjust this based on the actual structure of the item
                }
                return item; // Return as-is if not an object
            });
            tempValue = [...new Set(tempValue)];
            if (this.prevAgnVals.length === 0 && this.frmModICT.ict_imp_agencies !== null) {
                this.prevAgnVals = [...this.frmModICT.ict_imp_agencies];
            }
            if(tempValue.length < this.frmModICT.ict_imp_agencies.length) {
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
                    this.frmModICT.ict_imp_agencies = [...this.prevAgnVals];
                    tempValue = this.prevAgnVals.map(item => item.agn_id);
                    this.prevAgnVals = [];
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: 'Implementing Agency deleted successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        console.log('Deleted');
                        this.prevAgnVals = value.map(item => {
                            if (item && typeof item === 'object' && item.agn_id) {
                                return { agn_id: item.agn_id };
                            }
                                return { agn_id: item }; // Fallback if item is not an object
                        });
                        this.frmModICT.ict_imp_agencies = tempValue;
                    });
                }
            } else {
                this.prevAgnVals =  tempValue.map(name => ({ agn_id: name }));
                this.frmModICT.ict_imp_agencies = tempValue;
            }
            if (tempValue.length > 0) {
                this.errors_ict.ict_imp_agencies = [''];
            }
            console.log(this.frmModICT.ict_imp_agencies);
        },
        //Validate if Website is a valid URL
        isValidUrl() {
            // Regular expression for URL validation
            const urlRegex = new RegExp('^(https?:\\/\\/)?' + // Protocol
                '((([a-z\\d]([a-z\\d-]*[a-z\\d])*)\\.)+[a-z]{2,}|' + // Domain name
                '((\\d{1,3}\\.){3}\\d{1,3}))' + // OR IP (v4) address
                '(\\:\\d+)?(\\/[-a-z\\d%_.~+]*)*' + // Port and path
                '(\\?[;&a-z\\d%_.~+=-]*)?' + // Query string
                '(\\#[-a-z\\d_]*)?$', 'i'); // Fragment locator

            if(this.frmModal.agn_website){
                if(urlRegex.test(this.frmModal.agn_website)){
                    this.errors.agn_website = [''];
                }else{
                    this.errors.agn_website = ['Please enter a valid website URL.'];
                }
            }else{
                this.clearError('agn_website','agn');
            }
        },
        //Delete record for ICT Project
        delRecord(type) {
            const val_id = type === 'ict_proj' ? this.frmModICT.ict_proj_id : 0;//insert other id values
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
                    if (val_id) {
                        try {
                            fetch('/del-ict_proj/' + val_id + '/' + type, {
                                method: "DELETE",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": this.getCSRFToken(),
                                },
                            })
                                .then((response) => {
                                    if (!response.ok) {
                                        throw new Error("Network response was not ok");
                                    }
                                    // return response.json();
                                })
                                .then((data) => {
                                    const proj_type = (this.ict_project == '1') ? 'Internal' : (this.ict_project == '2') ? 'Grants-In-Aid (GIA)' : 'Cross-Agency';
                                    Swal.fire({
                                        icon: 'success',
                                        title: proj_type + ' ICT Project deleted successfully.',
                                        confirmButtonColor: '#0c6bcb',
                                    }).then(() => {
                                        this.closeModal();
                                        this.isLoading = true;
                                        this.ictTable.resetTable();
                                        this.getICTProjects();
                                    });
                                })
                                .catch((error) => {
                                    // Handle error
                                    console.error("Failed to delete data:", error.message);
                                });
                        } catch (error) {
                            // Handle network errors or other unexpected errors
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'There was a problem with the form submission.',
                            });
                            console.error('There was a problem with the fetch operation:', error);
                        }
                    }
                }
            });
        },
        def_del() {
            if (this.frmModICT.ict_deliverables == "") {
                this.frmModICT.ict_deliverables = '\u2022 ';
            }
        },
        // Function to get current date and time
        getCurrentDateTime() {
            const now = new Date();
            // Define options for formatting
            const options = {
                weekday: 'short',  // Mon, Tue, etc.
                day: '2-digit',    // 01, 02, etc.
                month: 'long',     // January, February, etc.
                year: 'numeric',   // 2024
                hour: '2-digit',   // 01, 02, etc.
                minute: '2-digit', // 01, 02, etc.
                second: '2-digit', // 01, 02, etc.
                hour12: true       // AM/PM format
            };
            // Format date and time separately
            const dttimeString = now.toLocaleTimeString('en-US', options);
            // Combine the formatted dateString and timeString
            return `${dttimeString}`;
        },
        // Function to hide the message after 5 seconds
        hideMessageAfterDelay(element, delay) {
            setTimeout(() => {
                element.style.display = 'none';
                this.filteredDataProj = this.filterbyType;
            }, delay);
        },
        //Update ICT project Rank
        async updateProjRank() {
            try {
                //get table rows from ICT Projects
                const tableRowValues = this.ictTable.data.value.map((row, index) => ({
                    ranking: index + 1,
                    prj_id: row.prj_id,
                }));
                const formData = new FormData();
                formData.append('type', 'ict_project');
                formData.append('tableDataProj', JSON.stringify(tableRowValues));
                const response = await axios.post('/update-rank', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    }
                });
                if (response.data.status === 'success') {
                    const msg = document.getElementById('msg-rank');
                    const currentDateTime = this.getCurrentDateTime();
                    msg.innerText = `***Successfully updated Ranking as of: ${currentDateTime}***`;
                    msg.style.display = 'block'; // Ensure the message is visible
                    this.getICTProjects();
                    this.hideMessageAfterDelay(msg, 3000); // Hide the message after 5 seconds
                }
            } catch (error) {
                console.error('There was a problem with the fetch operation:', error);
            }
        },

        //Resoure Requirements functions
        // Validate select elements in add resource requirements
        handleSelectChange: function (value, id) {
            if (typeof value === 'object' && value !== null) {

                this.errors_rr[id] = [''];
                if (id == "rr_ict_item") {
                    this.ict_item_name = value.label;
                    this.getItemCost(value.value);
                } else if (id == "pmf_type") {
                    this.errors_pmf[id] = [''];
                }
            } else {
                this.errors_rr[id] = ['This field is required.'];
            }
        },
        openModal: function () {
            this.def_del();
            this.showHiddenFields(this.ict_project);
            this.isOpen = true;
        },
        openModal_add_rr: function () {
            this.isOpen_add_rr = true;
            this.frmResReq.rr_id = 0;
        },
        addRowUnit: function (index) {
            if(this.units[index].rr_prop_unit && parseInt(this.units[index].rr_prop_cost.replace(/[₱,]/g, '')) > 0){
                if (this.year == null) {
                    this.year = this.ict_start_year;
                }

                if (this.year != null && this.year < this.ict_end_year) {
                    const unitsLength = this.units.length;
                    this.year = parseInt(this.units[unitsLength - 1].rr_prop_year) + 1;

                    if (this.ict_item_cost > 0) {
                        const percentagePerYear = 0.2;
                        let cost = parseFloat(this.ict_item_cost);

                        // Calculate the new cost with 20% increment
                        const newCost = cost + (cost * percentagePerYear);
                        // Store the result as a number, formatted to two decimal places
                        this.ict_item_cost = parseFloat(newCost);
                        this.totalCost += parseFloat(this.ict_item_cost);
                    }

                    this.units.push({ rr_prop_year: this.year, rr_prop_unit: "", rr_prop_unit_cost: this.ict_item_cost ,rr_prop_cost: this.formatCurrency(this.ict_item_cost) });
                }
            }else{
                this.errors_rr[`units.${index}.rr_prop_unit`] = ['This field is required.'];
                if(this.frmResReq.rr_ict_item){
                    this.errors_rr[`rr_ict_item`] = [''];
                }else{
                    this.errors_rr[`rr_ict_item`] = ['This field is required.'];
                }
            }

        },
        removeRowUnit: function (index) {
            if (this.units.length > 1) {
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
                        Swal.fire({
                            icon: 'success',
                            title: 'Proposed Number of Units to be Deployed per Year deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            const removePesoComma = this.units[index].rr_prop_cost.replace(/[₱,]/g, '');
                            // const removePesoCommaLastUnit = this.units[this.units.length - 2].rr_prop_cost.replace(/[₱,]/g, '');
                            this.totalCost = this.totalCost - parseFloat(removePesoComma);
                            // this.ict_item_cost = parseFloat(removePesoCommaLastUnit);
                            this.units.splice(index, 1);
                            const unitsLength = this.units.length;
                            this.year = this.units[unitsLength - 1].rr_prop_year;
                            this.errors_rr[`units.${index}.rr_prop_year`] = [''];
                        });
                    }
                });
            }
        },
        openModal_rr: function (index, proj_id, proj_cty, prj_name, prj_start, prj_end) {
            //const record = this.tableData[index];
            const prj_category = this.check_type(proj_cty);
            this.ict_proj_name_rr = prj_category.slice(0, -1) + ': ' + prj_name;
            this.ict_proj_id = proj_id;
            this.isOpen_rr = true;
            this.rr_startCY = prj_start;
            this.rr_endCY = prj_end;
            this.searchExpanded_rr = false;
            this.filterByAllotmentClass = 0;
            this.filterByItemCategory = 0;
            this.getICTProjectData();
            this.getResourceRequirements(proj_id, prj_start, prj_end);
        },
        closeModal_rr() {
            this.isOpen_rr = false;
            this.editMode = false;
            this.resources = [];
            this.res_co_total = [];
            this.res_mooe_total = [];
            this.res_grand_total = [];
            this.ict_item_cost = 0;
            this.rr_startCY = 0;
            this.rr_endCY = 0;
            this.errors_rr = [];
        },
        closeModal_add_rr() {
            this.isOpen_add_rr = false;
            this.editMode = false;
            //reset add resource requirements modal form
            this.year = null;
            this.units.splice(0); // Clear existing data
            this.units = reactive([{ rr_prop_year: this.ict_start_year, rr_prop_unit: "", rr_prop_unit_cost: "", rr_prop_cost: this.ict_item_cost }]);
            this.frmResReq.rr_ict_item = null;
            this.frmResReq.rr_allot_class = "";
            this.frmResReq.rr_office = null;
            this.ict_item_cost = 0;
            this.totalCost = 0;
            this.errors_rr = [];
        },
        handleDatePicker(index) {

            const value = this.units[index].rr_prop_year;

            //display validations
            for (let i = 0; i < this.units.length; i++) {
                if (i != index && this.units[i].rr_prop_year == value) {
                    this.errors_rr[`units.${index}.rr_prop_year`] = ['Selected Year already exists.'];
                    break;
                } else {
                    if (i != index && this.units[i].rr_prop_year < value) {
                        this.errors_rr[`units.${index}.rr_prop_year`] = ['Selected Year must be earlier than end year.'];
                    } else {
                        this.errors_rr[`units.${index}.rr_prop_year`] = [''];
                    }
                }
            }

            //clear error for selected year that is later than end year
            if ((this.units.length - 1) == index) {
                for (let i = 0; i < this.units.length; i++) {
                    if (this.units[i].rr_prop_year < value) {
                        this.errors_rr[`units.${i}.rr_prop_year`] = [''];
                    }
                }
            }

            //validate if selected year is earlier than previous year
            if (this.units[index - 1].rr_prop_year > value) {
                this.errors_rr[`units.${index}.rr_prop_year`] = ['Selected Year must be later than previous year.']
            }

            //Calculate total cost
            if (this.ict_item_cost > 0) {
                const yearDiff = value - this.units[0].rr_prop_year;

                let percentagePerYear = 0.2;
                let initialCost = this.units[0].rr_prop_cost;
                let cost = parseFloat(initialCost.replace(/[₱,]/g, ''));

                for (let i = 0; i < yearDiff; i++) {
                    cost = cost + (cost * percentagePerYear);
                }
                this.ict_item_cost = parseFloat(cost);
                this.units[index].rr_prop_cost = this.formatCurrency(cost);

                let total = 0;
                for (let i = 0; i < this.units.length; i++) {
                    const unitCost = this.units[i].rr_prop_cost;
                    total = total + parseFloat(unitCost.replace(/[₱,]/g, ''));
                }

                this.totalCost = total;
            }
        },
        // Validate input in proposed deployed units per year in add resource requirements
        handleInput(event, item, err, field, type, index) {
            item[field] = event.target.value; // Ensure v-model binding

            if (type === 'frm') {
                if (field === 'rr_allot_class' || !item[field]) {
                    this.errors_rr[err] = item[field] ? null : ['This field is required.'];
                    this.getItemCost(this.frmResReq.rr_ict_item.value);
                } else {
                    this.errors_rr[err] = isNaN(item[field]) ? ['This field only accepts numeric values.'] : [''];
                    item[field] = event.target.value.replace(/[^0-9.]/g, '');

                    const cost = this.units[index].rr_prop_unit_cost;
                    const qty = this.units[index].rr_prop_unit;
                    const computed = qty * cost;
                    this.units[index].rr_prop_cost = this.formatCurrency(computed);

                    let total = 0;
                    for (let i = 0; i < this.units.length; i++) {
                        let val = this.units[i].rr_prop_cost;
                        total += parseFloat(val.replace(/[₱,]/g, ''));
                    }

                    this.totalCost = total;

                }
            }
        },
        formatAmount(item, field) {

            if (!item[field]) {
                const value = parseFloat(item.replace(/,/g, ''));
                const roundedValue = value.toFixed(2);
                const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                return formattedValue;
            } else {
                const value = parseFloat(item[field].replace(/,/g, ''));
                const roundedValue = value.toFixed(2);
                const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                item[field] = formattedValue;
            }
        },
        //Delete resource requirement
        delResReq() {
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
                    try {
                        axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                        const response = axios.delete('/delete-ict-resource/' + this.frmResReq.rr_id);
                        Swal.fire({
                            icon: 'success',
                            title: 'Resource Requirements deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            this.closeModal_add_rr();
                            this.isLoading = true;
                            this.getResourceRequirements(this.ict_proj_id, this.rr_startCY, this.rr_endCY);
                            console.log('Item deleted:', response.data);
                        });
                    } catch (error) {
                        console.error('Error deleting item:', error);
                    }
                }
            });
        },
        //Get ICT equipment cost
        async getItemCost(id) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
                .get("/get-item-cost/" + id)
                .then((res) => {
                    this.totalCost = 0;
                    const formattedCost = this.formatCurrency(parseFloat(res.data.itm_cost));
                    this.frmResReq.rr_allot_class = res.data.itm_class;
                    if (this.units.length > 0) {
                        let percentagePerYear = 0.2;
                        let cost = parseFloat(res.data.itm_cost);
                        let unitCosts = ref([]);
                        let duration = parseInt(this.maxDate.getFullYear()) - parseInt(this.minDate) + 1;
                        let minDate = parseInt(this.minDate);

                        //create complete list of year with 20% increment per year
                        for (let i = 0; i < duration; i++) {
                            const newItem = { year: minDate++, value: cost };
                            unitCosts.value.push(newItem);
                            cost = cost + (cost * percentagePerYear);
                        }

                        //display cost if input year matched in complete list
                        this.units.forEach((item1, index) => {
                            const match = unitCosts.value.find(item2 => item2.year === parseInt(item1.rr_prop_year));

                            if (match) {
                                let newCost;
                                if(this.units[index].rr_prop_unit > 1){
                                    newCost = this.units[index].rr_prop_unit * match.value;
                                }else{
                                    newCost = match.value;
                                }
                                this.units[index].rr_prop_cost = this.formatCurrency(newCost);
                                this.units[index].rr_prop_unit_cost = match.value;
                                this.totalCost = this.totalCost + newCost;
                                this.ict_item_cost = match.value;
                            } else {
                                console.log(`No match found for item: ${item1.rr_prop_year}`);
                            }
                        });
                    } else {
                        this.ict_item_cost = res.data.itm_cost;
                        this.totalCost = parseFloat(res.data);
                        this.units[0].rr_prop_cost = formattedCost;
                    }
                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
        },
        //Get ICT project info for add/edit resource requirements
        async getICTProjectData() {
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                await axios
                    .get('/get-project-duration/' + this.ict_proj_id)
                    .then((res) => {
                        // console.log(res);
                        res.data.forEach((item) => {
                            this.res_years = parseInt(item.prj_yr_end) - parseInt(item.prj_yr_start) + 1;
                            this.ict_start_year = item.prj_yr_start;
                            this.ict_end_year = item.prj_yr_end;
                            this.minDate = item.prj_yr_start;
                            this.maxDate = new Date(item.prj_yr_end, 11, 31);
                        });
                        this.units.splice(0); // Clear existing data
                        this.units = reactive([{ rr_prop_year: this.ict_start_year, rr_prop_unit: "", rr_prop_unit_cost: "", rr_prop_cost: this.formatCurrency(0) }]);
                    })
                    .catch((error) => {
                        console.error('Error fetching IS data:', error);
                    });
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.isLoading = false;
            }
        },
        //Save resource requirements
        async saveResourceRequirements() {
            try {
                this.isLoading = true;
                const formData = new FormData();

                // Append units data
                this.units.forEach((unitsItem, index) => {
                    for (const key in unitsItem) {
                        if (unitsItem.hasOwnProperty(key)) {
                            formData.append(`units[${index}][${key}]`, unitsItem[key]);
                        }
                    }
                });

                formData.append('rr_id', this.frmResReq.rr_id ?? 0);
                formData.append('rr_proj_cat', this.ict_project);
                formData.append('rr_item_name', this.ict_item_name);
                formData.append('rr_proj_id', this.ict_proj_id);

                if (this.frmResReq.rr_ict_item) {
                    formData.append('rr_ict_item', this.frmResReq.rr_ict_item.value);
                }
                if (this.frmResReq.rr_allot_class) {
                    formData.append('rr_allot_class', this.frmResReq.rr_allot_class);
                }
                if (this.frmResReq.rr_office) {
                    formData.append('rr_office', this.frmResReq.rr_office.value);
                }
                formData.append('agencyID', (this.agencyID > 0) ? this.agencyID : this.initialAgencyID);
                formData.append('verifyStartYear', (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear());
                formData.append('verifyEndYear', (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear());
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.post('/store-ict-resource', formData);

                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
                    this.errors_rr = response.data.errors;
                }else if (response.data.status === 'failed') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.data.error,
                    });
                } else {
                    const title = (this.editMode == true) ? 'Resource Requirements successfully updated.' : 'Resource Requirements added successfully.';
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: title,
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal_add_rr();
                        this.isLoading = true;
                        this.getResourceRequirements(this.ict_proj_id,0,0);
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
            finally {
                this.isLoading = false;
            }
        },
        //Get resource requirements
        async getResourceRequirements(proj_id, start, end) {
            this.isLoading = true;
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                this.searchQuery_rr = this.searchQuery_rr ? this.searchQuery_rr : null;
                this.filterByAllotmentClass = this.filterByAllotmentClass ? this.filterByAllotmentClass : 0;
                this.filterByItemCategory = this.filterByItemCategory ? this.filterByItemCategory : 0;
                await axios
                .get("/get-project-resources/" + proj_id + "/" + this.searchQuery_rr + "/" + this.filterByAllotmentClass + "/" + this.filterByItemCategory + "/" + this.latRevNo + "/" + this.ict_project)
                .then((res) => {
                    this.resources = res.data;
                    this.res_co_total = {};
                    this.res_mooe_total = {};
                    this.res_grand_total = {};
                    this.res_years_val = [];

                    if (res.data.length == 0) {
                        // this.res_years = 0;
                        this.data_status = 'No data to display.';
                        this.res_years = (parseInt(end) - parseInt(start)) + 1;
                    } else {
                        this.data_status = 'Loading data...';
                        Object.entries(res.data).forEach(([category, subCategories]) => {
                            // Initialize the category if not already initialized
                            let categoryTotalsByYear = {};
                            // Iterate over each subcategory
                            Object.entries(subCategories).forEach(([subCategory, items]) => {
                                Object.entries(items).forEach(([item, office]) => {
                                    office.forEach((row, index) => {
                                        this.res_years = (parseInt(row.end) - parseInt(row.start)) + 1;
                                        const years = row.years.map(yearObj => yearObj.year);
                                        this.res_years_val = [...new Set([...this.res_years_val, ...years])];
                                        // Sum up the costs for this row (item per year)
                                        row.years.forEach((yearData) => {
                                            const year = yearData.year;
                                            const cost = parseFloat(yearData.cost);

                                            // Always ensure the year exists in category and grand total
                                            if (!categoryTotalsByYear[year]) {
                                                categoryTotalsByYear[year] = 0;
                                            }
                                            if (!this.res_grand_total[year]) {
                                                this.res_grand_total[year] = 0;
                                            }

                                            // If the cost is a valid number, accumulate it, otherwise, leave as 0
                                            if (!isNaN(cost)) {
                                                categoryTotalsByYear[year] += cost;
                                                this.res_grand_total[year] += cost;
                                            }
                                        });
                                    });
                                });
                            });
                            // Based on the category, store the totals in the appropriate arrays
                            if(category === "A. Capital Outlay") {
                                this.res_co_total = categoryTotalsByYear;
                            } else if (category === "B. Maintenance and Other Operating Expenses") {
                                this.res_mooe_total = categoryTotalsByYear;
                            }
                        });
                    }
                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.isLoading = false;
            }
        },
        getItemClass(clsID){
            return clsID == 1 ? '(CO)' : '(MOOE)';
        },
        async fetchIctOptions() {
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-ict-items');
                // Step 1: Map itm_name frequencies to identify duplicates
                const nameCounts = response.data.reduce((acc, item) => {
                    acc[item.itm_name] = (acc[item.itm_name] || 0) + 1;
                    return acc;
                }, {});

                // Step 2: Build the options with conditional itm_class inclusion
                this.ictOptions = response.data.map(item => ({
                    value: item.itm_id,
                    label: item.itm_name + (nameCounts[item.itm_name] > 1 ? ' ' + this.getItemClass(item.itm_class) : ''),
                }));
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.isLoading = false;
            }
        },
        async fetchOfficeOptions() {
            try {
                let agencyID = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-agency-offices/' + agencyID);
                this.officeOptions = response.data.map(item => ({
                    value: item.ofc_id,
                    label: item.ofc_name,
                }));
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        async editResReq(id) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
                .get("/get-item-info/" + id + "/" + this.latRevNo)
                .then((res) => {
                    //display data
                    const items = [res.data.item]; // wrap in array
                    items.forEach((row) => {
                        this.ict_item_cost = parseFloat(row.itm_cost);
                        this.frmResReq.rr_id = row.ict_id;
                        this.ict_item_name = row.ict_name;
                        const option = this.ictOptions.find(option => option.value === row.ict_itm_id);
                        if (option) {
                            this.frmResReq.rr_ict_item = option;
                        } else {
                            console.warn(`Option not found`);
                        }

                        this.frmResReq.rr_allot_class = row.ict_aclass;

                        const option3 = this.officeOptions.find(option => option.value === row.ict_ofc_id);
                        if (option3) {
                            this.frmResReq.rr_office = option3;
                        } else {
                            console.warn(`Option not found`);
                        }

                    });

                    //display list of proposed units per year
                    this.units.splice(0)
                    res.data["units"].forEach((row) => {
                        this.units.push({ rr_prop_year: row.dst_year, rr_prop_unit: row.dst_qty, rr_prop_unit_cost: this.ict_item_cost ,rr_prop_cost: this.formatCurrency(row.dst_cost) });
                        this.totalCost += parseFloat(row.dst_cost);
                        this.ict_item_cost = this.ict_item_cost + (this.ict_item_cost * .2);
                        this.year = row.dst_year;
                    });
                    this.ict_item_cost = this.units[this.units.length - 1].rr_prop_unit_cost;

                    this.isOpen_add_rr = true;
                    let total = 0;
                    for (let i = 0; i < this.units.length; i++) {
                        let val = this.units[i].rr_prop_cost;
                        total += parseFloat(val.replace(/[₱,]/g, ''));
                    }
                    this.totalCost = total;
                    this.editMode = true;
                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
        },
        //Performance Measurement Framework functions
        openModal_pmf: function (index, proj_id, proj_cty, prj_name) {
            //const record = this.ictTable[index];
            const prj_category = this.check_type(proj_cty);
            this.ict_proj_name_pmf = prj_category.slice(0, -1) + ': ' + prj_name;
            this.ict_proj_id = proj_id;
            this.isOpen_pmf = true;
            this.searchExpanded_pmf = false;
            this.getPMF(proj_id);
        },
        closeModal_pmf() {
            this.isOpen_pmf = false;
            this.editMode = false;
        },
        closeModal_add_pmf() {
            this.errors_pmf = [];
            this.isOpen_add_pmf = false;
            this.editMode = false;
            //reset add pmf modal form
            this.ovis.splice(0); // Clear existing data
            this.ovis = reactive([{ pmf_ovi_id: "", pmf_indicator: "", pmf_baselinse: "", pmf_targets: "" }]);
            this.frmPMF.pmf_type = "";
            this.frmPMF.pmf_target = "";
            this.frmPMF.pmf_methods = "";
            this.frmPMF.pmf_resp_coll_data = "";
        },
        openModal_add_pmf: function () {
            this.isOpen_add_pmf = true;
            this.frmResReq.pmf_id = 0;
        },
        addRowPMF: function (index) {
            if(this.ovis[index].pmf_ovi_id && this.ovis[index].pmf_indicator && this.ovis[index].pmf_base_data && this.ovis[index].pmf_targets){
                this.ovis.push({ pmf_indicator: "", pmf_base_data: "", pmf_targets: "" });
            }else{
                if(this.ovis[index].pmf_indicator == ''){
                    this.errors_pmf[`ovis.${index}.pmf_indicator`] = ['This field is required.'];
                }
                if(this.ovis[index].pmf_base_data == ''){
                    this.errors_pmf[`ovis.${index}.pmf_base_data`] = ['This field is required.'];
                }
                if(this.ovis[index].pmf_targets == ''){
                    this.errors_pmf[`ovis.${index}.pmf_targets`] = ['This field is required.'];
                }
            }
        },
        removeRowPMF: function (index) {
            if (this.ovis.length > 1) {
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
                        Swal.fire({
                            icon: 'success',
                            title: 'OVI, Baseline Date and Targets deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            this.ovis.splice(index, 1);
                        });
                    }
                });
            }
        },
        //Save PMF
        async savePMF() {
            try {
                this.isLoading = true;
                const formData = new FormData();
                // Append ovi, baseline data, targets
                this.ovis.forEach((ovisItem, index) => {
                    for (const key in ovisItem) {
                        if (ovisItem.hasOwnProperty(key)) {
                            formData.append(`ovis[${index}][${key}]`, ovisItem[key]);
                        }
                    }
                });

                formData.append('pmf_id', this.frmPMF.pmf_id ?? 0);
                formData.append('pmf_prj_id', this.ict_proj_id);
                formData.append('pmf_proj_cat', this.ict_project);
                if (this.frmPMF.pmf_type) {
                    formData.append('pmf_type', this.frmPMF.pmf_type.value);
                }

                formData.append('pmf_target', this.frmPMF.pmf_target);
                formData.append('pmf_methods', this.frmPMF.pmf_methods);
                formData.append('pmf_resp_coll_data', this.frmPMF.pmf_resp_coll_data);

                formData.append('agencyID', (this.agencyID > 0) ? this.agencyID : this.initialAgencyID);
                formData.append('verifyStartYear', (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear());
                formData.append('verifyEndYear', (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear());
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.post('/store-pmf', formData);

                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
                    this.errors_pmf = response.data.errors;
                } else if (response.data.status === 'failed') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.data.error,
                    });
                } else {
                    const msg = (this.editMode == true) ? 'updated' : 'added';
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: 'Performance Measurement Framework ' + msg + ' successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal_add_pmf();
                        this.isLoading = true;
                        this.getPMF(this.ict_proj_id);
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
            finally {
                this.isLoading = false;
            }
        },
        //Get PMF
        async getPMF(proj_id) {
            try {
                this.isLoading = true;
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                this.searchQuery_pmf = this.searchQuery_pmf ? this.searchQuery_pmf : null;
                await axios
                    .get("/get-pmf/" + proj_id + "/" + this.searchQuery_pmf + "/" + this.latRevNo + "/" + this.ict_project)
                    .then((res) => {
                        this.pmfs = res.data;
                        if (res.data.length == 0) {
                            this.data_status_pmf = 'No data to display.';
                        } else {
                            this.data_status_pmf = 'Loading data...';
                        }
                    })
                    .catch((error) => {
                        console.error('Error fetching IS data:', error);
                    });
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.isLoading = false;
            }
        },
        //Edit PMF
        async editPMF(id) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
                .get("/get-pmf-info/" + id + "/" + this.latRevNo)
                .then((res) => {

                    //display datacon
                    const pmf_items = [res.data.pmf]; // wrap in array
                    pmf_items.forEach((row) => {
                        this.frmPMF.pmf_id = row.msm_id;
                        const option = this.hTypeOptions.find(option => option.value === parseInt(row.msm_hierarchy));
                        if (option) {
                            this.frmPMF.pmf_type = option;
                        } else {
                            console.warn(`Option not found`);
                        }

                        this.frmPMF.pmf_target = row.msm_outcome;
                        this.frmPMF.pmf_methods = row.msm_method;
                        this.frmPMF.pmf_resp_coll_data = row.msm_rspnsble;
                    });

                    //display list of proposed units per year
                    this.ovis.splice(0)
                    res.data["ovis"].forEach((row) => {
                        this.ovis.push({ pmf_ovi_id: row.ovi_id, pmf_indicator: row.ovi_indicator, pmf_base_data: row.ovi_baseline, pmf_targets: row.ovi_target });
                    });

                    this.openModal_add_pmf();
                    this.editMode = true;

                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
        },
        //Delete resource requirement
        delPMF() {
            Swal.fire({
                title: "Are you sure you want to delete this record?",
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
                    try {
                        axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                        const response = axios.delete('/delete-pmf/' + this.frmPMF.pmf_id);
                        Swal.fire({
                            icon: 'success',
                            title: 'Performance Measurement Framework deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            this.closeModal_add_pmf();
                            this.getPMF(this.ict_proj_id);
                            console.log('Item deleted:', response.data);
                        });
                    } catch (error) {
                        console.error('Error deleting item:', error);
                    }
                }
            });
        },
        //Save new Agency record
        async saveAgency() {
            try {
                this.isLoading = true;
                const response = await axios.post('/store-agency', this.frmModal, {
                    headers: {
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    }
                });
                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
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
                        title: 'Agency / Institution added successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal_agn();
                        this.isLoading = true;
                        this.loadAgencies();
                        this.frmModICT.ict_imp_agencies.push(response.data.agencyID);
                        this.errors_ict.ict_imp_agencies = [''];
                        console.log(this.frmModICT.ict_imp_agencies);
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
            finally {
                this.isLoading = false;
            }
        },
    },
    watch: {
        filteredDataComp(newVal) {
            this.filteredDataProj = newVal;
        },
        // apply past revisions data
        async revisions() {
            if (this.latRevNo || this.latRevNo == '') {
                await this.checkYears();
            }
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
        async startYear() {
            if (this.latRevNo || this.latRevNo == '') {
                await this.checkYears();
            }
        },
        async latRevNo(newVal) {
            if (this.startYear > 0 && this.endYear > 0 && (newVal || newVal == '')) {
                await this.checkYears();
            }
        },
        async endYear() {
            if (this.latRevNo || this.latRevNo == '') {
                await this.checkYears();
            }
        },
        async agencyID() {
            if (this.latRevNo) {
                await this.checkAgency();
            }
        },
    },
};

</script>
